@extends('layout.app1')
@section('title')
@endsection
@section('content')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Items / Service</h3>
                        
                        
                            <div class="btn-group">
                                @can('Item-Add')
                                <button type="button" class="btn btn-info btn-sm waves-effect waves-float waves-light addbutton">Add</button>
                                @endcan
                                @if(auth()->user()->can('Multiple-Price-Update-Local')||auth()->user()->can('Multpile-Price-Update-Import'))
                                    <button type="button" class="btn btn-info btn-sm dropdown-toggle dropdown-toggle-split waves-effect waves-float waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" style="">
                                        <a class="dropdown-item batchupdate">Multiple price update</a>
                                    </div>
                                    @endif
                                    <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="refreshtbl()"><i data-feather='refresh-ccw'></i></button>
                                </div>
                                
                                
                                <input type="hidden" class="form-control" name="wholesalefeaturetable" id="wholesalefeaturetable" value="{{ $setings->wholesalefeature }}" readonly/>
                                <input type="hidden" class="form-control" name="costtype" id="costtype" value="{{ $setings->costType }}" readonly/>
                                <input type="hidden" class="form-control" name="ItemCodeType" id="ItemCodeType" value="{{ $setings->ItemCodeType }}" readonly/>
                        </div>

                        <div class="card-datatable" id="table-block">
                            <div style="width:98%; margin-left:1%;">
                                <div class="table-responsive">
                                    @can('Item-View')
                                        <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                            style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th>id</th>
                                                    <th>#</th>
                                                    <th>Code</th>
                                                    <th>Name</th>
                                                    <th>SKU #</th>                                              
                                                    <th>Group</th>
                                                    <th>Category</th>
                                                    <th>UOM</th>
                                                    <th>Retail Price</th>
                                                    <th>Wholesale Price</th>
                                                    <th>Wholesale Min Qty</th>
                                                    <th>Wholesale Max Qty</th>
                                                    <th>Balance</th>
                                                    <th>Pending</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            
                                        </table>
                                    @endcan
                                </div>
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
    <div class="modal fade text-left" id="batchupdateformodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Multiple price update </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closebatchModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="batchupdateform">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        
                            <div class="col-md-12">
                                <div class="row">

                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="GroupDiv">
                                        <label strong style="font-size: 14px;">Group <b style="color:red;">*</b> </label>
                                    
                                            <select class="selectpicker form-control" name="itemGroup[]" id="batchgroup" multiple data-live-search="true" title="Select item group" data-style="btn btn-outline-secondary waves-effect">
                                                @can('Multiple-Price-Update-Local')
                                                <option value='Local'>Local</option>
                                                @endcan
                                                @can('Multpile-Price-Update-Import')
                                                <option value='Imported'>Imported</option>
                                                @endcan
                                                
                                            </select>
                                        
                                        <span class="text-danger">
                                            <strong id="batchgroup-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="">
                                        <label strong style="font-size: 14px;">Category <b style="color:red;">*</b> </label>
                                        
                                            <select class="selectpicker form-control" name="category[]" id="batchcategory" multiple data-live-search="true" title="Select category" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Selected category ({0})">
                                            
                                                @foreach ($category as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->Name }}</option>
                                                @endforeach
                                            </select>
                                        
                                        <span class="text-danger">
                                            <strong id="batchcategory-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="">
                                        <label strong style="font-size: 14px;">Item <b style="color:red;">*</b> </label>
                                        
                                            <select class="selectpicker form-control" name="item[]" id="batchitem" multiple data-actions-box="true" data-live-search="true"  title="Select items" data-style="btn btn-outline-secondary waves-effect" data-selected-text-format="count" data-count-selected-text="Selected items ({0})">
                                            
                                            </select>
                                        
                                        <span class="text-danger">
                                            <strong id="batchitem-error"></strong>
                                        </span>
                                    </div>
                                    
                                    <div class="col-xl-2 col-md-12 col-sm-12 mb-2" id="">
                                        <label strong style="font-size: 14px;">Plus/Minus <b style="color:red;">*</b></label>
                                        <select class="selectpicker  form-control" name="increaseDescrease" id="increaseDescrease" title="Select values" data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-show-subtext="true" >
                                            <option value="1" data-content="<i class='fa fa-plus'></i> Plus">Plus</option>
                                            <option value="2" data-content="<i class='fa fa-minus'></i> Minus">Minus</option>
                                            
                                        </select>
                                        <span class="text-danger">
                                            <strong id="increaseDescrease-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-1 col-md-12 col-sm-12 mb-2" id="">
                                        <label strong style="font-size: 14px;">%<b style="color:red;">*</b></label>
                                        <input type="number" placeholder="Enter percent to discount" class="form-control" name="percent" id="percent" onkeypress="clearpercernterror()"  autofocus />
                                        <span class="text-danger">
                                            <strong id="batchpercent-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-12 col-sm-12 mb-2" id="">
                                        <div class="demo-inline-spacing">
                                            <button type="button" id="batchupadtepreviewbutton" class="btn btn-info btn-sm waves-effect waves-float waves-light">
                                                <i data-feather='eye'></i>
                                                <span id="loadid"></span>
                                                <span id="saveid">View</span>
                                            </button>
                                        
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="card-block">
                                    <div class="col-xl-12 col-md-12 col-sm-12" id="dividerdiv">
                                        <div class="divider">
                                            <div class="divider-text">Selection item list </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive" id="batchupdatedatablediv">
                                            <table id="batchupdatedatable" class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                                style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Group</th>
                                                        <th>Code</th>
                                                        <th>Name</th>
                                                        <th>SKU #</th>                                              
                                                        <th>Category</th>
                                                        <th>UOM</th>
                                                        <th>Cost</th>
                                                        <th>Ret Price</th>
                                                        <th>Ws Price</th>
                                                        <th>New Ret price</th>
                                                        <th>New Ws Price</th>
                                                    </tr>
                                                </thead>
                                                
                                            </table>
                                        
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                
                        <button id="batchupadtesavebutton" type="button" class="btn btn-info">Save</button>
                        <button id="closebutton1" type="button" class="btn btn-danger" data-dismiss="modal" onclick="closebatchModalWithClearValidation()">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade text-left" id="batchupdateformodal" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel1414">Batch update item</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="batchupdateform">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <!-- Input Mask start -->
                        
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="">
                                            <label strong style="font-size: 14px;">Category <b style="color:red;">*</b> </label>
                                            
                                                <select class="select2 form-control" name="category">
                                                    <option value="" disabled selected></option>
                                                    @foreach ($category as $cat)
                                                        <option value="{{ $cat->id }}">{{ $cat->Name }}</option>
                                                    @endforeach
                                                </select>
                                            
                                            <span class="text-danger">
                                                <strong id="batchcategory-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="GroupDiv">
                                            <label strong style="font-size: 14px;">Group <b style="color:red;">*</b> </label>
                                        
                                                <select class="select2 form-control" name="itemGroup" id="batchgroup">
                                                    <option value="" disabled selected></option>
                                                    <option value='Local'>Local</option>
                                                    <option value='Imported'>Imported</option>
                                                </select>
                                            
                                            <span class="text-danger">
                                                <strong id="batchgroup-error"></strong>
                                            </span>
                                        </div>
                                        
                                        <div class="col-xl-1 col-md-6 col-sm-12 mb-2" id="">
                                            <label strong style="font-size: 14px;">Percent % <b style="color:red;">*</b></label>
                                            <input type="text" placeholder="Enter percent to discount" class="form-control" name="percent" autofocus />
                                            <span class="text-danger">
                                                <strong id="name-error"></strong>
                                            </span>
                                        </div>

                                    </div>
                                </div>
                        
                    </div>
                    <div class="modal-footer">
                
                        <button id="batchupadtesavebutton" type="button" class="btn btn-info">Save</button>
                        <button id="closebutton1" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}

    {{-- //  item register modal-body --}}

    <div class="modal fade text-left" id="addItemForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel333">Register Item</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="RegisterItem" enctype="multipart/form-data" class="mt-2">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <!-- Input Mask start -->
                        <section id="section-block">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-xl-1 col-md-6 col-sm-12 mb-2" id="withDiv">
                                            <label strong style="font-size: 14px;">Type </label>
                                            <input type="hidden" placeholder="Item ID" class="form-control" name="id" id="ids" />
                                            <input type="hidden" class="form-control" name="notifiablemaxcostid" id="notifiablemaxcostid" />
                                            <input type="hidden" class="form-control" name="notifiablereailerpriceid" id="notifiablereailerpriceid" />
                                            <input type="hidden" class="form-control" name="notifiablewholesellerpriceid" id="notifiablewholesellerpriceid" />
                                            <input type="hidden" class="form-control" name="itmcodetype" id="itmcodetype" />
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="TypeId" id="TypeId">
                                                    <option value="Goods">Goods</option>
                                                    <option value="Service">Service</option>
                                                    <option value="Consumption">Consumption</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="type-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-1 col-md-6 col-sm-12 mb-2" id="GroupDiv">
                                            <label strong style="font-size: 14px;">Group </label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="group" id="igroup">
                                                    <option value="Local">Local</option>
                                                    <option value="Imported">Imported</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="group-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="codeDiv">
                                            <label strong style="font-size: 14px;">Code</label><label style="color: red; font-size:16px;">*</label><button type="button" class="btn btn-flat-success btn-sm" id="newcodegenerate" onclick="generatecode()">Get new code</button>
                                            <input type="text" placeholder="Code" class="form-control" name="code" id="code" onkeyup="removeCodeValidation()" ondblclick="codeActive()" onkeypress="return ValidateCode(event);" />
                                            <span class="text-danger">
                                                <strong id="code-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="nameDiv">
                                            <label strong style="font-size: 14px;">Name</label><label style="color: red; font-size:16px;">*</label>

                                            <input type="text" placeholder="Enter item name" class="form-control" name="name" id="name" onkeypress="removeNameValidation()" autofocus />
                                            <span class="text-danger">
                                                <strong id="name-error"></strong>
                                            </span>
                                        </div>


                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="uomDiv">
                                            <label strong style="font-size: 14px;">UOM</label><label style="color: red; font-size:16px;">*</label>
                                            <div>
                                                <select class="selectpicker form-control" data-live-search="true" data-title="Select UOM" data-style="btn btn-outline-secondary waves-effect" name="Uom" id="Uom" onchange="uomValidation()">
                                                    <option value="" disabled selected></option>
                                                    @foreach ($uom as $um)
                                                        <option value="{{ $um->id }}">{{ $um->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="uom-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="categoryDiv">
                                            <label strong style="font-size: 14px;">Category</label><label style="color: red; font-size:16px;">*</label>
                                            <div>
                                                <select class="selectpicker form-control" data-live-search="true" data-title="Select Category" data-style="btn btn-outline-secondary waves-effect" name="Category" id="Category" onchange="categoryValidation()">
                                                    <option value="" disabled selected></option>
                                                    @foreach ($category as $cat)
                                                        <option value="{{ $cat->id }}">{{ $cat->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="category-error"></strong>
                                            </span>
                                        </div>
                                        @can('Max-cost')
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="maxCostDiv">
                                            <label strong style="font-size: 14px;text-align:center;" id="mincostlabel">Min Cost</label>
                                            <div class="input-group">
                                                <input type="number" step="any" placeholder="Before VAT" class="form-control" name="mincostbv" id="mincostbv" onkeyup="copyMinCostBv()" onkeypress="return ValidateNum(event);" style="color:black;font-weight:bold; border-style:solid;" readonly />
                                                <input type="number" step="any" placeholder="After VAT" class="form-control" name="mincost" id="mincost" onkeyup="copyMinCost()" onkeypress="return ValidateNum(event);" readonly/>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="maxcost-error"></strong>
                                            </span>
                                        </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="maxCostDiv">
                                                <label strong style="font-size: 14px;text-align:center;" id="maxcostlabel">Max Cost</label>
                                                <div class="input-group">
                                                    <input type="number" step="any" placeholder="Before VAT" class="form-control" name="maxcostbv" id="maxcostbv" onkeyup="copyMaxCostBv()" onkeypress="return ValidateNum(event);"  @if($setings->costType==0) style="color:green;font-weight:bold; border-style:solid;border-color:green" @else style="color:black;font-weight:bold; border-style:solid;" @endif  readonly />
                                                    <input type="number" step="any" placeholder="After VAT" class="form-control" name="maxcost" id="maxcost" onkeyup="copyMaxCost()" onkeypress="return ValidateNum(event);" @if($setings->costType==0) style="color:green;border-color:green" @endif readonly/>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="maxcost-error"></strong>
                                                </span>
                                            </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="maxCostDiv">
                                            <label strong style="font-size: 14px;text-align:center;" id="averagecostlabel">Average Cost</label>
                                            <div class="input-group">
                                                <input type="number" step="any" placeholder="Before VAT" class="form-control" name="averagecostbv" id="averagecostbv" onkeyup="copyAverageCostBv()" onkeypress="return ValidateNum(event);"  @if($setings->costType==1) style="color:green;font-weight:bold; border-style:solid;border-color:green;" @else style="color:black;font-weight:bold; border-style:solid;" @endif  readonly/>
                                                <input type="number" step="any" placeholder="After VAT" class="form-control" name="averagecost" id="averagecost" onkeyup="copyAverageCost()" onkeypress="return ValidateNum(event);" @if($setings->costType==1) style="color:green;border-color:green;" @endif  readonly/>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="maxcost-error"></strong>
                                            </span>
                                        </div>
                                        @endcan
                                        @can('Price-update')
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="retailerDiv">
                                                <label strong style="font-size: 14px;" id="lblretailprice">Retail Price</label>
                                                <div class="input-group">
                                                    <input type="number" step="any" placeholder="Before VAT" class="form-control" name="retailPricebv" id="retailPricebv" onkeyup="retailerPriceValidationbv()" onkeypress="return ValidateNum(event);" style="color:black;font-weight:bold; border-style:solid;" />
                                                    <input type="number" step="any" placeholder="After VAT" class="form-control" name="retailPrice" id="retailPrice"  onkeyup="retailerPriceValidation()" onkeypress="return ValidateNum(event);" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="retailPrice-error"></strong>
                                                </span>
                                            </div>
                                            @if($setings->wholesalefeature==1)
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="wholesellerDiv">
                                                <label strong style="font-size: 14px;">Wholesale Price</label>
                                                <div class="input-group">
                                                    <input type="number" step="any" placeholder="Before VAT" class="form-control" name="wholeSellerPricebv" id="wholeSellerPricebv" onkeyup="wholesellerPriceValidationBv()" onkeypress="return ValidateNum(event);" style="color:black;font-weight:bold; border-style:solid;" />
                                                    <input type="number" step="any" placeholder="After VAT" class="form-control" name="wholeSellerPrice" id="wholeSellerPrice" onkeyup="wholesellerPriceValidation()" onkeypress="return ValidateNum(event);" />
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><b>Min</b></span>
                                                    </div>
                                                    <input type="number" step="any" placeholder="Min qty" class="form-control" name="wholeSellerMinAmount" id="wholeSellerMinAmount" onkeyup="wholeSellerMinAmountValidation()" onkeypress="return ValidateNum(event);" readonly />
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><b>Max</b></span>
                                                    </div>
                                                    <input type="number" step="any" placeholder="Max qty" class="form-control" name="wholeSellerMaxAmount" id="wholeSellerMaxAmount" onkeyup="wholeSellerMaxAmountValidation()" onkeypress="return ValidateNum(event);" readonly />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="wholeSellerPrice-error"></strong>
                                                </span>
                                                <span class="text-danger">
                                                    <strong id="wholeSellerMinAmount-error"></strong>
                                                </span>
                                            </div>
                                            @endif
                                        @endcan
                                        
                                        @can('Price-update')
                                            <div class="col-xl-1 col-md-6 col-sm-12 mb-2" id="taxtypeDiv">
                                                <label strong style="font-size: 14px;">Tax Type</label>
                                                <div>
                                                    <select class="form-control" name="TaxType" id="TaxType" onchange="taxTypeValidation()">
                                                        @foreach ($taxtypes as $tx)
                                                            <option value="{{ $tx->Value }}">{{ $tx->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="taxType-error"></strong>
                                                </span>
                                            </div>
                                        @endcan
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="lowStockDiv">
                                            <label strong style="font-size: 14px;">Reorder Value</label>
                                            <input type="number" placeholder="Reorder Value" class="form-control" name="lowStock" id="lowStock" onkeyup="lowStockValidation()" onkeypress="return ValidateNum(event);" />
                                            <span class="text-danger">
                                                <strong id="lowStock-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="serialNumDiv">
                                            <label strong style="font-size: 14px;"> Serial No</label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="ReqSerialNumber" id="ReqSerialNumber" onchange="reqSerialNumValidation()">
                                                    <option value="Not-Require">Not-Require</option>
                                                    <option value="Require">Require</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="requireSerialNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="expireDateDiv">
                                            <label strong style="font-size: 14px;"> Expire Date|Batch No </label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="ReqExpireDate"
                                                    id="ReqExpireDate" onchange="reqExpDateValidation()">
                                                    <option value="Not-Require">Not-Require</option>
                                                    <option value="Require-ExpireDate">Require-ExpireDate</option>
                                                    <option value="Require-BatchNumber">Require-BatchNumber</option>
                                                    <option value="Require-Both">Require-Both</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="requireExpireDate-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="partNumDiv">
                                            <label strong style="font-size: 14px;">Part#</label>
                                            <input type="text" placeholder="Part Number" class="form-control" name="partNumber"
                                                id="partNumber" onkeypress="partNumberValidation()" />
                                            <span class="text-danger">
                                                <strong id="partNumber-error"></strong>
                                            </span>
                                        </div>
                                        @can('Store-Min-Quantity')
                                        @if($setings->wholesalefeature==1)
                                            <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="minimumstockdiv">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 14px;">Avalibale Stock</label>
                                                        </td>
                                                        <td>
                                                            <label strong style="font-size: 14px;">Minimum Stock</label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">
                                                            <div class="input-group">
                                                                <input type="number" step="any" placeholder="" class="form-control" name="balance" id="balance" onkeyup="minimumstockValidation()" onkeypress="return ValidateNum(event);" readonly />
                                                                <input type="number" step="any" placeholder="" class="form-control" name="minimumstock" id="minimumstock" onkeyup="minimumstockValidation()" onkeypress="return ValidateNum(event);" />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>
                                                            <span class="text-danger">
                                                                <strong id="minimumstock-error"></strong>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            @endif
                                        @endcan
                                        @php
                                            $sk = $setings->prefix . $setings->skunumber;
                                        @endphp
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="skuNumberDiv">
                                            <label strong style="font-size: 14px;">SKU Number </label>
                                            <button type="button" class="btn btn-flat-success btn-sm" id="readBtn"
                                                onclick="ReadBarcode()">R</button>
                                            <button type="button" class="btn btn-flat-success btn-sm" id="generateBtn"
                                                onclick="GenerateBarcode()">G</button>
                                            <button type="button" class="btn btn-flat-danger btn-sm" id="closeGenBtn"
                                                onclick="closeBarcode()">C</button>
                                            <input type="hidden" class="form-control" name="skupdate" id="skupdate"
                                                value="" />
                                            {{-- <input type="text" class="form-control" name="skupdate" id="skupdate"/> --}}
                                            <input type="text" placeholder="SKU Number" class="form-control"
                                                name="skuNumber" id="skuNumber" onkeyup="removeSknumbervalidation()" />
                                            <input type="hidden" class="form-control" name="BarcodeTypes" id="BarcodeTypes" value="None" />
                                            {{-- <input type="text" class="form-control" name="skgenerate" id="skgenerate" value="{{$sk}}"/> --}}
                                            <input type="hidden" class="form-control" name="skgenerate" id="skgenerate" />
                                            <input type="hidden" class="form-control" name="lastbarcode" id="lastbarcode" value="" />
                                            <input type="hidden" class="form-control" name="barcoderequire" id="barcoderequire" value="{{ $setings->BarcodeRequire }}" readonly/>
                                            <div id="barcodeDiv">
                                                <div style="" class="text-center">
                                                    <b><label id="barcodeCode"></label></b>
                                                </div>
                                                <!-- barcodec images -->
                                                <div id="barcodeimages" class="text-center">
                                                </div>
                                                <div class="form-check form-check-inline" id="printbardiv">
                                                    <label class="form-check-label" for="printbar">Print Barcode : </label>
                                                    <input class="form-check-input" name="printBar" type="checkbox" id="printBar" />
                                                    <input type="hidden" class="form-control" name="checkboxVali" id="checkboxVali" readonly/>
                                                </div>
                                                <div style="padding-left: 20%">
                                                    <b><label id="barcodeNumberss"></label></b>
                                                    <b><label id="barcodeNumber"></label></b>
                                                </div>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="skuNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="statusDiv">
                                            <label strong style="font-size: 14px;">Status</label>
                                            <select class="form-control" name="status" id="status"  onchange="removeStatusValidation()">
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="activeStatus-error"></strong>
                                            </span>
                                        </div>                                 
                                        
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="descriptionDiv">
                                            <label strong style="font-size: 14px;"> Description </label>
                                            <textarea type="text" placeholder="Write Description here..." class="form-control" rows="3" name="description" id="description"> </textarea>
                                            <span class="text-danger">
                                                <strong id="description-error"></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="max cost" class="form-control" name="maxcosti" id="maxcosti" />
                        
                        <button type="button" id="savebutton" class="btn btn-info waves-effect waves-float waves-light">
                            <span id="saveloadid"></span>
                            <span id="savesaveid">Save</span>
                        </button>
                        <button id="closebutton1" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    {{-- end of item Register --}}


    <div class="modal fade text-left" id="deleteitem" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Item Delete </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="itemdeleteform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;">Are you sure you want to delete</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="did" id="did">
                            <span class="text-danger">
                                <strong id="uname-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletebtnitem" type="button" class="btn btn-info">Delete</button>
                        <button id="closebutton" type="button" class="btn btn-danger"
                            onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade text-left" id="docInfoModal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel334">Info</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="holdInfo">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-4 col-lg-12" id="iteminfo">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Item Info</h6>

                                        </div>
                                        <div class="card-body" id="itemInfoCardDiv">
                                            <table>

                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Item Code: </label></td>
                                                    <td> <label id="itemcodeInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Item Type: </label></td>
                                                    <td> <label id="itemtypeInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Item Group: </label></td>
                                                    <td> <label id="itemgroupInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Item Name: </label></td>
                                                    <td> <label id="itemInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">UOM: </label></td>
                                                    <td> <label id="uomInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Category: </label></td>
                                                    <td> <label id="itemCategoryInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <!-- @can('Max-cost') -->
                                                    @if (auth()->user()->can('Max-cost') && auth()->user()->can('Item-Edit-Imported'))
                                                        <tr id="importmaxcost">
                                                            <td><label strong style="font-size: 12px;">Max Cost: </label></td>
                                                            <td> <label id="maxcostInfoLbli" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                        </tr>
                                                    @endif

                                                    @if (auth()->user()->can('Max-cost'))
                                                    <tr id="localmincost">
                                                        <td><label strong style="font-size: 12px;">Min Cost: </label></td>
                                                        <td> <label id="mincostInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                    </tr>
                                                        <tr id="localmaxcost">
                                                            <td><label strong style="font-size: 12px;">Max Cost: </label></td>
                                                            <td> <label id="maxcostInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                        </tr>
                                                        <tr id="localaveragecost">
                                                            <td><label strong style="font-size: 12px;">Average Cost: </label></td>
                                                            <td> <label id="averageInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                        </tr>
                                                    @endif
                                                <!-- @endcan -->
                                                @if (auth()->user()->can('Price-update'))
                                                    <tr>
                                                        <td><label strong style="font-size: 12px;">Retailer Price: </label>
                                                        </td>
                                                        <td> <label id="rpInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                    </tr>
                                                @endif
                                                @if($setings->wholesalefeature==1)
                                                @if (auth()->user()->can('Price-update'))
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Wholeseller Price:
                                                        </label></td>
                                                    <td> <label id="wsInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label></td>
                                                </tr>
                                            @endif
                                            @if (auth()->user()->can('Price-update'))
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Wholeseller Min Q:
                                                        </label></td>
                                                    <td> <label id="wsminInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                            @endif
                                                @endif

                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Tax: </label></td>
                                                    <td> <label id="taxInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">SKU: </label></td>
                                                    <td> <label id="skuInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Reorder Value: </label></td>
                                                    <td> <label id="reorderInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label strong style="font-size: 12px;">Part Number: </label></td>
                                                    <td> <label id="partnumberInfoLbl" strong style="font-size: 12px;"
                                                            class="badge badge-warning"></label></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-12" id="barcodeimage">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Barcode</h6>
                                        </div>
                                        <div class="card-body" id="itemInfoCardDiv">
                                            <div id="barcodeinfo" class="text-center">
                                                <b><label id="barcodeinfocode"></label></b>
                                                <div id="barcodeinfoimages">
                                                </div>
                                                <b><label id="barcodeskuNumber"></label></b>
                                            </div>
                                            <input type="hidden" name="printid" id="printid" />
                                            <button id="printbutton" type="button" class="btn btn-info">Print</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-5 col-lg-12" id="productimage">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Item Image</h6>
                                        </div>
                                        <div class="card-img-top" id="imageloadss">
                                            <iframe src="" id="itemimageframe" title="description" width="550" height="400" ></iframe>
                                        </div>
                                        <div style="overflow-y:scroll;">
                                            <span id='imagedescription' class=""></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script type="text/javascript">
        
        //start checkbox change function
        $(function() {
            tableSection = $('#table-block');
            sectionBlock=$('#section-block');
            $("#printBar").click(function() {
                if ($(this).is(":checked")) {
                    $('#checkboxVali').val('1');

                } else {
                    $('#checkboxVali').val('0');
                }
            });
        });
        function refreshtbl()
    {
        var tabletr = $('#laravel-datatable-crud').DataTable(); 
        tabletr.search('');
        var oTable = $('#laravel-datatable-crud').dataTable(); 
        oTable.fnDraw(false);
    }
        function clearpercernterror(){
            $('#batchpercent-error').html('');
            $('#batchupadtepreviewbutton').show();
        
        }
        //end checkbox change function
        $('#batchgroup').on ('change', function () {
            $('#batchgroup-error').html('');
            $("#batchcategory").attr('disabled',false);
            $('#batchcategory').selectpicker('refresh');
        });
        $('#batchitem').on ('change', function () {
            $('#batchitem-error').html('');
        
            $('#increaseDescrease').attr("disabled", false);
            $('#increaseDescrease').selectpicker('refresh'); 
            
        });
        $('#increaseDescrease').on ('change', function () {
            $('#increaseDescrease-error').html('');
            $('#percent').attr("disabled", false);
            var incr=$('#increaseDescrease').val()||0;
            if(incr==1){
                
                $("#percent").attr({ style: "color:green;font-weight:bold;border-style:solid;border-color:green;" });
            }
            else if(incr==2){
                $("#percent").attr({ style: "color:#ff9f43;font-weight:bold;border-style:solid;border-color:#ff9f43;" });
            }
        });
        $('#batchcategory').on ('change', function () {
            $('#batchcategory-error').html('');
            $("#batchitem").attr('disabled',false);
            $('#batchitem').selectpicker('refresh');
            var cate=$('#batchcategory').val()||0;
        
            $('#batchitem').empty();
            var registerForm = $("#batchupdateform");
            var formData = registerForm.serialize();
            if(cate!=0){
                $.ajax({
                    type: "POST",
                    url: "getbatchitem",
                    data: formData,
                    dataType: "json",
                    success: function (response) {
                        if(response.errors){
                            if(response.errors.itemGroup){
                                $('#batchgroup-error').html(response.errors.itemGroup[0]);
                                $('#batchcategory').val(null).trigger('change');
                            }
                        }else{
                            $.each(response.items, function (index, value) { 
                            var optionedit = "<option value='"+value.id+"'>"+value.Code+","+value.Name+","+value.SKUNumber+"</option>";
                            $("#batchitem").append(optionedit);
                        });
                        $('#batchitem').selectpicker('refresh');
                        }
                        
                    }
                });
            }
                
            
        });

        $(document).ready(function() {

        
            // $('#batchitem').multiselect({
            //     placeholder: 'Select category',
            //     search: true,
            //     selectAll: true
            // });
            // $('#batchgroup').multiselect({
                
            //     placeholder: 'Select group',
            //     search: true,
            //     selectAll: true
            // });
            
            $("#newcodegenerate").hide();
            $("#skuNumber").attr("readonly", true);
            $("#barcodeDiv").hide();
            $("#imagepreview").hide();
            var itcodetype= $('#ItemCodeType').val();
            if(parseFloat(itcodetype)==1){
                $('#code').prop('readonly', true);
            }
            else{
                $('#code').prop('readonly', false);
            }
            $(".selectpicker").selectpicker({
                noneSelectedText: ''
            });

            var itemtable=$('#laravel-datatable-crud').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "lengthMenu": [[50, 100], [50, 100]],
                language: {
                    search: '',
                    searchPlaceholder: "Search here",
                },
                    "dom": "<'row'<'col-lg-10 col-md-10 col-xs-1'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-4'i><'col-sm-12 col-md-5'p>>",
                    "order": [[0, "desc"]],
                    ajax: {
                        url: "{{ url('itemdata') }}",
                        type: 'DELETE',
                        beforeSend: function () {
                        tableSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                        tableSection.block({
                            message:'',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                },
                            
                    });
                    },
                    },

                    
                columns: [
                    {
                    data:'id',visible:false,
                    },
                    {
                    data:'DT_RowIndex'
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
                        data: 'itemGroup',
                        name: 'itemGroup'
                    },
                    {
                        data: 'Category',
                        name: 'Category'
                    },
                    {
                        data: 'UOM',
                        name: 'UOM'
                    },
                
                    {
                        data: 'RetailerPrice',
                        name: 'RetailerPrice',
                    },
                    {
                        data: 'WholesellerPrice',
                        name: 'WholesellerPrice',
                        
                    },
                    {
                        data: 'wholeSellerMinAmount',
                        name: 'wholeSellerMinAmount'
                    },
                    {
                        data: 'MinimumStock',
                        name: 'MinimumStock',
                    },
                    {
                        data: 'Balance',
                        name: 'Balance',
                        'visible': false
                    },
                    {
                        data: 'PendingQuantity',
                        name: 'PendingQuantity',
                        'visible': false
                    },
                    {
                        data: 'ActiveStatus',
                        name: 'ActiveStatus'
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'MaxCost',name: 'MaxCost','visible': false
                    }
                ],
                columnDefs: [
                        {
                            targets:8,
                            render: function(data,type,row,meta){
                                var numberendering = $.fn.dataTable.render.number( ',', '.', 2,).display;
                                var maximum=0;
                                var balance=row.Balance||0;
                                var pending=row.PendingQuantity;
                                var minstock=row.MinimumStock||0;
                                var maxc=parseFloat(balance)-parseFloat(minstock);
                                maximum=maxc>=0?maxc:0;
                                var minimumstock= row.MinimumStock||0;
                                var allBalance=parseFloat(balance)-parseFloat(pending);
                                var wholesalefeaturetable=$('#wholesalefeaturetable').val();
                                if(data!=null){
                                    if(parseFloat(data)<parseFloat(row.MaxCost)){
                                    return '<span class="badge badge-light-danger">unc</span>';
                                    }
                                    else{
                                        if(allBalance<=0){
                                            return "<p style='text-decoration:line-through;text-decoration-color:red;'>"+data+"</p>";  
                                        } else{
                                            return numberendering(data);
                                        }
                                        
                                    }
                                }
                                else{
                                    return data;
                                }
                                
                            } 
                        },
                        {
                            targets:9,
                            render: function(data,type,row,meta){
                                var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                var maximum=0;
                                var balance=row.Balance||0;
                                var pending=row.PendingQuantity;
                                var minstock=row.MinimumStock||0;
                                var wholesaleminamount=row.wholeSellerMinAmount||0;
                                var maxc=parseFloat(balance)-parseFloat(minstock);
                                maximum=maxc>=0?maxc:0;
                                var minimumstock= row.MinimumStock||0;
                                var allBalance=parseFloat(balance)-parseFloat(pending);
                                
                                var wholesalefeaturetable=$('#wholesalefeaturetable').val();
                                
                            if(data!=null){
                                if(parseFloat(data)<parseFloat(row.MaxCost)){
                                    return '<span class="badge badge-light-danger">unc</span>';
                                }
                                else{
                                    if(parseFloat(allBalance)<=0 || parseFloat(allBalance)<parseFloat(minimumstock) || parseFloat(allBalance)<parseFloat(wholesaleminamount) || parseFloat(allBalance)-parseFloat(minimumstock)<parseFloat(wholesaleminamount) || parseFloat(allBalance)-parseFloat(minimumstock)<=0 || parseFloat(maximum)< parseFloat(wholesaleminamount)  ){
                                        return "<p style='text-decoration:line-through;text-decoration-color:red;'>"+data+"</p>";
                                    }
                                    else{
                                        return numberendering(data);
                                    }
                                }
                            }
                            else{
                                return data;
                            }
                            
                                
                            } 
                        },
                        {
                            targets:10,
                            render: function (data,type,row,meta){
                                var maximum=0;
                                var balance=row.Balance||0;
                                var pending=row.PendingQuantity;
                                var minstock=row.MinimumStock||0;
                                var wholesaleminamount=row.wholeSellerMinAmount||0;
                                var maxc=parseFloat(balance)-parseFloat(minstock);
                                maximum=maxc>=0?maxc:0;
                                var minimumstock= row.MinimumStock||0;
                                var allBalance=parseFloat(balance)-parseFloat(pending);
                                var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                if(data!=null){
                                    if(parseFloat(allBalance)<=0 || parseFloat(allBalance)<parseFloat(minimumstock) || parseFloat(allBalance)<parseFloat(wholesaleminamount) || parseFloat(allBalance)-parseFloat(minimumstock)<parseFloat(wholesaleminamount) || parseFloat(allBalance)-parseFloat(minimumstock)<=0 || parseFloat(maximum)< parseFloat(wholesaleminamount)  ){
                                        return "<p style='text-decoration:line-through;text-decoration-color:red;'>"+data+"</p>";
                                    }
                                    else{
                                        return numberendering(data);
                                    }
                                }
                                else{
                                    return '';
                                }
                                
                            } 
                        },
                    {
                        targets:11,
                        render: function ( data, type, row, meta ) {
                            var maximum=0;
                            var maxreturn='';
                            var balance=row.Balance||0;
                            var pending=row.PendingQuantity;
                            var minimumstock=row.MinimumStock||0;
                            var wholesaleminamount=row.wholeSellerMinAmount||0;
                            var allBalance=parseFloat(balance)-parseFloat(pending);
                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                            if(minimumstock>0){
                                var maxc=parseFloat(balance)-parseFloat(minimumstock)-parseFloat(pending);
                                maximum=maxc>0?maxc:0;
                                maxreturn=maximum>=row.wholeSellerMinAmount?maximum:0;
                            }
                            if(parseFloat(allBalance)<=0 || parseFloat(allBalance)<parseFloat(minimumstock) || parseFloat(allBalance)<parseFloat(wholesaleminamount) || parseFloat(allBalance)-parseFloat(minimumstock)<parseFloat(wholesaleminamount) || parseFloat(allBalance)-parseFloat(minimumstock)<=0 || parseFloat(maxreturn)< parseFloat(wholesaleminamount)){
                                return "<p style='text-decoration:line-through;text-decoration-color:red;'>"+maxreturn+"</p>";
                            }
                            else{
                                return numberendering(maxreturn);
                            }
                        }
                },
                {
                    targets: 14,
                    render: function ( data, type, row, meta ) {
                        if(data=="Active"){
                        var x="<span style='color:#4CAF50;font-weight:bold;text-shadow:1px 1px 10px #4CAF50'>"+data+ "</span>"
                            return x;
                            
                        }
                        else{
                            var y="<span style='color:#f44336;font-weight:bold;text-shadow:1px 1px 10px #f44336'>"+data+ "</span>"
                            return y;
                        }
                    }
                },
                {
                targets: 15,
                data: "",
                render: function ( data, type, row, meta ) {
                var itemeditlink='';
                var itedeletelink='';
                var maxreturn='';
                var balance=row.Balance||0;
                var minimumstock=row.MinimumStock||0;
                var pendingquantity=row.PendingQuantity||0;
                if(minimumstock>0){
                    var maxc=parseFloat(balance)-parseFloat(minimumstock)-parseFloat(pendingquantity);
                maximum=maxc>=0?maxc:0;
                maxreturn=maximum>=row.wholeSellerMinAmount?maximum:0;
                }
                
                if(row.itemGroup=='Local'){
                    itemeditlink='@can("Item-Edit")<a class="dropdown-item editItem" href="javascript:void(0)" data-toggle="modal"  data-id="'+data+'" data-type="'+row.Type+'" data-max="'+maxreturn+'" data-pending="'+row.PendingQuantity+'" data-original-title="Edit" title="Edit Record"><i class="fa fa-edit"></i><span> Edit</span></a>@endcan';
                }
                if(row.itemGroup=='Imported'){
                    itemeditlink='@can("Item-Edit-Imported")<a class="dropdown-item editItem" href="javascript:void(0)" data-toggle="modal"  data-id="'+data+'" data-type="'+row.Type+'" data-max="'+maxreturn+'" data-pending="'+row.PendingQuantity+'" data-original-title="Edit" title="Edit Record"><i class="fa fa-edit"></i><span> Edit</span></a>@endcan';
                }

                itedeletelink='@can("Item-Delete")<a class="dropdown-item deleteItem" data-id="'+data+'" data-status="" data-toggle="modal" id="smallButton"  data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Delete</span></a>@endcan';
                var btn='<div class="btn-group dropleft">'+
                '<button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'+
                    '<i class="fa fa-ellipsis-v"></i>'+
                '</button>'+
                '<div class="dropdown-menu">'+
                '<a class="dropdown-item showItem" data-id="'+data+'"  data-uom="'+row.UOM+'" data-category="'+row.Category+'"  data-toggle="modal" id="smallButton" data-target="#MRCRegModal" title="Show item info">'+
                    '<i class="fa fa-info"></i><span> Info</span>'+
                    '</a>'+
                    itemeditlink+
                    itedeletelink+
                '</div>'+
            '</div>';
            return btn;
                }
            } ],
            fixedHeader: {
                        //header: true,
                       // headerOffset: $('.header-navbar').outerHeight(),
                    },
                    "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    var api = this.api();
                    var maximum=0;
                    var balance=aData.Balance||0;
                    var minstock=aData.MinimumStock||0;
                    var maxc=parseFloat(balance)-parseFloat(minstock);
                    maximum=maxc>=0?maxc:0;
                    var minimumstock= aData.MinimumStock||0;     
                    var balancewithpending=parseFloat(balance)-parseFloat(aData.PendingQuantity);
                    var wholesalefeaturetable=$('#wholesalefeaturetable').val();
                    
                }
            });
            
        });

        function codeActive(){
            $('#code').prop('readonly', false);
        }
        function generatecode(){

            var itcodetype=null;
            $.get("getitemcodes",function (data, textStatus, jqXHR) {
                    $.each(data.setings, function (index, value) {
                        
                        itcodetype=value.ItemCodeType;
                    });
                    //console.log('doc='+data.docNumber+'ff='+itcodetype);
                    if(parseFloat(itcodetype)==1){
                        $('#code').val(data.docNumber);
                        $('#code').prop('readonly', true);
                    }
                    else{
                        //$('#code').val('');
                        $('#code').prop('readonly', false);
                    }
                });
                $("#newcodegenerate").hide();
                $('#code-error').html('');
        }
        

        $('body').on('click', '.batchupdate', function() {
            $("#batchupdateformodal").modal('show');
            $('#batchcategory').attr("disabled", true); 
            $('#batchcategory').selectpicker('refresh');
            $('#increaseDescrease').attr("disabled", true); 
            $('#increaseDescrease').selectpicker("refresh");
            $('#percent').attr("disabled", true); 
            $('#batchitem').attr("disabled", true); 
            $('#batchitem').selectpicker('refresh');
            $('#batchupadtepreviewbutton').hide();
            $('#batchupdatedatablediv').hide();
            $('#dividerdiv').hide();
            $('#batchupadtesavebutton').hide();

        });

        $('body').on('click', '.addbutton', function() {


                var itcodetype=null;
                var wholesalefeature=null;
                $("#minimumstock").prop("readonly", true);
                
                $.get("getitemcodes",function (data, textStatus, jqXHR) {
                    $.each(data.setings, function (index, value) {
                        itcodetype=value.ItemCodeType;
                        $('#itmcodetype').val(itcodetype);
                    });
                    if(parseFloat(itcodetype)==1){
                        $('#code').val(data.docNumber);
                        $('#code').prop('readonly', true);
                    }
                    else{
                        $('#code').prop('readonly', false);
                    }
                });
            $('#ids').val('');
            $('#notifiablemaxcostid').val('');
            $('#notifiablereailerpriceid').val('');
            $('#notifiablewholesellerpriceid').val('');
            $("#RegisterItem")[0].reset();
            $('#lblretailprice').html('Retail Price');
            $("#addItemForm").modal('show');
            $("#savebutton").show();
            $('#closeGenBtn').hide();
            $("#itemupdatebutton").hide();
            $('#barcodeNumberss').show();
            $('#barcodeNumber').hide();
            $("#imageloads").hide();
            $("#barcodeDiv").hide();
            $("#imageresetbutton").hide();
            $("#wholeSellerMinAmount").prop("readonly", true);
            $("#wholeSellerMaxAmount").prop("readonly", true);
            $('#skuNumber').val('');
            $("#checkboxVali").val('0');
        });
        $('body').on('click', '.deleteItem', function() {
            $('#deleteitem').modal('show');
            var item_id = $(this).data('id');
            $('#did').val(item_id);
        });
        $('body').on('click', '.showItem', function() {
            var item_id = $(this).data('id');
            var uom = $(this).data('uom');
            var category = $(this).data('category');
            $("#printid").val(item_id);
            $('#Category').val(category);
            $('#Uom').val(uom);
            $('#docInfoModal').modal('show');
            $('#s').hide(); // hide save buttoon
            $('#itemupdatebutton').hide(); // show update button
            $('#myModalLabel334').html("Item Information");
            $.get("/showitem" + '/' + item_id, function(data) {
                var len = data.length;
                $.each(data, function (index, value) {
                    $('#ids').val(value.id);
                    $('#itemtypeInfoLbl').text(value.Type);
                    $('#itemgroupInfoLbl').text(value.itemGroup);
                    $('#itemInfoLbl').text(value.Name);
                    $('#itemcodeInfoLbl').text(value.Code);
                    $('#itemCategoryInfoLbl').text(category);
                    $('#uomInfoLbl').text(uom);
                    $('#maxcostInfoLbli').text(value.MaxCost);
                    $('#maxcostInfoLbl').text(value.MaxCost);
                    $('#mincostInfoLbl').text(value.minCost);
                    $('#averageInfoLbl').text(value.averageCost);
                    $('#rpInfoLbl').text(value.RetailerPrice);
                    $('#wsInfoLbl').text(value.WholesellerPrice);
                    $('#wsminInfoLbl').text(value.wholeSellerMinAmount);
                    $('#taxInfoLbl').text(value.TaxTypeId);
                    $('#partnumberInfoLbl').text(value.PartNumber);
                    $('#reorderInfoLbl').text(value.LowStock);
                    $('#skuInfoLbl').text(value.SKUNumber);
                    $('#barcodeinfocode').text(value.Code);
                    var itemdescription = value.Description;
                    // var x=editor.setData(itemdescription);
                    $('#itemimageframe').attr('src',value.path);
                    var img='<img class="card-img-top" src="'+value.imageName+'" alt="barcode not found"  />';
                    $("#barcodeinfoimages").html(img);

                    $('#imagedescription').html(itemdescription);
                    var bt = value.BarcodeType;
                    var itemgrioup = value.itemGroup;
                    if (itemgrioup == "Local") {
                        $('#localmaxcost').show();
                        $('#importmaxcost').hide();
                    }
                    if (itemgrioup == "Imported") {
                        $('#localmaxcost').hide();
                        $('#importmaxcost').show();
                    }
                    if (bt == "Generate") {
                        $('#barcodeDiv').show();
                    } else {
                        $('#barcodeDiv').hide();
                    }
                });

            });


        });

        $('body').on('click', '.editItem', function() {

            var item_id = $(this).data('id');
            var ItemType = $(this).data('type');
            var wsalemax =$(this).data('max');
            var pending=$(this).data('pending');
            var wholesalefeaturetable=$('#wholesalefeaturetable').val();
            $('#addItemForm').modal('show');
            $("#imagepreview").hide();
            $("#imageresetbutton").show();
            $('#closeGenBtn').hide();
            $("#imageload").show();
            $("#imageloads").show();
            $("#savebutton").show(); // hide save buttoon
            $('#itemupdatebutton').show();
            $('#barcodeNumberss').hide();
            $('#barcodeNumber').show();
            $("#wholeSellerMinAmount").prop("readonly", false);
            $("#wholeSellerMaxAmount").prop("readonly", false);
            $("#minimumstock").prop("readonly", false);
            
            $("#checkboxVali").val('0');
            $('#myModalLabel333').html("Item Update");
            $.get("/itemedit" + '/' + item_id, function(data) {
                var len = data.length;
                $.each(data, function (index, value) {
                    $('#ids').val(value.id);
                    $('#name').val(value.Name);
                    $('#igroup').val(value.itemGroup);
                    $('#code').val(value.Code);
                    $('#Category').selectpicker('val', value.CategoryId);
                    $('#Uom').selectpicker('val', value.MeasurementId);
                    $('#retailPrice').val(value.RetailerPrice);
                    $('#wholeSellerPrice').val(value.WholesellerPrice);
                    $('#wholeSellerMinAmount').val(value.wholeSellerMinAmount);
                    $('#minimumstock').val(value.MinimumStock);
                    $('#TaxType').val(value.TaxTypeId);
                    $('#ReqSerialNumber').val(value.RequireSerialNumber);
                    $('#ReqExpireDate').val(value.RequireExpireDate);
                    $('#partNumber').val(value.PartNumber);
                    $('#lowStock').val(value.LowStock);
                    $('#skuNumber').val(value.SKUNumber);
                    var mxnc=value.MaxCost>0?value.MaxCost:'';
                    $('#maxcost').val(mxnc);
                    var mnc=value.minCost>0?value.minCost:'';
                    $('#mincost').val(mnc);
                    var avc=value.averageCost>0?value.averageCost:'';
                    $('#averagecost').val(avc);
                    $('#maxcosti').val(value.MaxCost);
                    $('#notifiablemaxcostid').val(value.MaxCost);
                    $('#notifiablereailerpriceid').val(value.RetailerPrice);
                    $('#notifiablewholesellerpriceid').val(value.WholesellerPrice);
                    $('#itemimageupdate').val(value.path);
                    $('#barcodeCode').html(value.Code);
                    $('#BarcodeTypes').val(value.BarcodeType);
                    $('#lastbarcode').val(value.id);
                    $('#status').val(value.ActiveStatus);
                    $('#description').val(value.Description);
                    
                    var retail = value.RetailerPrice;
                    var wholesell = value.WholesellerPrice;
                    var max = value.MaxCost;
                    var avalableqty=value.AvailableQuantity||0;
                    var minstock=value.MinimumStock||0;
                    var wsmin=value.wholeSellerMinAmount||0;
                    var maxws=parseFloat(avalableqty)-parseFloat(minstock);
                    maxws=maxws>0?maxws:0;
                    var rresult = (parseFloat(retail) / 1.15).toFixed(2);
                    var wresult = (parseFloat(wholesell) / 1.15).toFixed(2);
                    var mresult = (parseFloat(max) / 1.15).toFixed(2);
                    var mincostbv=(value.minCost/1.15).toFixed(2);
                    var avresult=(parseFloat(value.averageCost)/1.15).toFixed(2);
                    mresult=mresult>0?mresult:'';
                    avresult=avresult>0?avresult:'';
                    mresult=mresult>0?mresult:'';
                    mincostbv=mincostbv>0?mincostbv:'';
                    var itemdescription = value.Description;
                    var bt = value.BarcodeType;
                    var balance=value.AvailableQuantity-pending;
                    $('#balance').val(balance);
                    $('#wholeSellerMaxAmount').val(wsalemax);
                    $('#retailPricebv').val(rresult);
                    $('#wholeSellerPricebv').val(wresult);
                    $('#maxcostbv').val(mresult);
                    $('#averagecostbv').val(avresult);
                    $('#mincostbv').val(mincostbv);
                    if(wsmin>0){
                        $("#minimumstock").prop("readonly", false);
                        }
                        if(wsmin==0){
                            $("#minimumstock").prop("readonly", true);
                        }
                        if(wholesalefeaturetable==0){
                        $('#wholesellerDiv').hide();
                    }
                    if(wholesalefeaturetable==1){
                        $('#wholesellerDiv').show();
                    }
                    if (bt == "Generate") {
                        $('#barcodeDiv').show();
                        $('#BarcodeTypes').val(bt);
                        var img='<img class="card-img-top" src="'+value.imageName+'" alt="barcode not found"  />';
                        $("#barcodeimages").html(img);
                    } else {
                        $('#barcodeDiv').hide();
                        $('#BarcodeTypes').val(bt);
                    }
                    if (ItemType == 'Service') {
                        $('#lblretailprice').html('Price');
                        $('#TypeId').val(value.Type);
                        $('#serialNumDiv').hide();
                        $('#expireDateDiv').hide();
                        $('#partNumDiv').hide();
                        $('#lowStockDiv').hide();
                        $('#skuNumberDiv').hide();
                        
                        $('#wholesellerDiv').hide();
                        $('#wholesellerMinAmounDiv').hide();
                        $("#ReqSerialNumber").val("Not-Require");
                        $("#ReqExpireDate").val("Not-Require");
                        $("#partNumber").val("");
                        $("#lowStock").val("");
                        $("#skuNumber").val("");
                        $('#requireSerialNumber-error').html("");
                        $('#requireExpireDate-error').html("");
                        $('#partNumber-error').html("");
                        $('#lowStock-error').html("");
                        $('#skuNumber-error').html("");
                    }
                    if (ItemType == 'Goods') {
                        $('#TypeId').val(value.Type);
                        $('#lblretailprice').html('Retail Price');
                        $('#nameDiv').show();
                        $('#codeDiv').show();
                        $('#categoryDiv').show();
                        $('#uomDiv').show();
                        $('#retailerDiv').show();
                        $('#wholesellerDiv').show();
                        $('#wholesellerMinAmounDiv').show();
                        $('#minimumstockdiv').show();
                        $('#taxtypeDiv').show();
                        $('#serialNumDiv').show();
                        $('#expireDateDiv').show();
                        $('#partNumDiv').show();
                        $('#lowStockDiv').show();
                        $('#skuNumberDiv').show();
                        
                        $('#statusDiv').show();
                        
                    }
                    if (ItemType == 'Consumption') {
                        $('#TypeId').val(value.Type);
                        $('#retailerDiv').hide();
                        $('#wholesellerDiv').hide();
                        $('#wholesellerMinAmounDiv').hide();
                        $('#minimumstockdiv').hide();
                        $('#taxtypeDiv').hide();
                        $('#serialNumDiv').show();
                        $('#expireDateDiv').show();
                        $('#partNumDiv').show();
                        $('#lowStockDiv').show();
                        $('#skuNumberDiv').show();
                        
                    }
                    
                });
            });

        });


        $('#printbutton').click(function() {
            var cid = document.forms['holdInfo'].elements['printid'].value;
            console.log('print id=' + cid);
            var link = '/printbarcodes/' + cid;
            window.open(link, 'Barcodes', 'width=1200,height=800,scrollbars=yes');
        });

        $('#deletebtnitem').click(function() {
            var cid = document.forms['itemdeleteform'].elements['did'].value;
            var registerForm = $("#itemdeleteform");
            var formData = registerForm.serialize();
            console.log('ccid==' + cid)
            $.ajax({
                url: '/itemdelete/' + cid,
                type: 'DELETE',
                data: formData,
                beforeSend: function() {
                    $('#deletebtnitem').text('Deleting Item...');
                },
                success: function(data) {
                    if (data.success) {
                        toastrMessage('success',data.success,'Delete');
                        $('#deletebtnitem').text('Delete');
                        $('#deleteitem').modal('hide');
                        $('#deletebtnconversion').text('Delete');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                    if (data.deleteErrors) {
                        toastrMessage('error','This Item Can not be Deleted, There is data with these items on other tables','Error');
                        $('#deletebtnitem').text('Delete');
                        $('#deleteitem').modal('hide');
                        $('#deletebtnconversion').text('Delete');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                    if(data.errors){
                        toastrMessage('error',data.errors,'Error');
                        $('#deletebtnitem').text('Delete');
                        $('#deleteitem').modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }

                }
            })
        });
        
        function makebatchupdaterequest(){
            var registerForm = $("#batchupdateform");
            var formData = registerForm.serialize();
            return $.ajax({
                type: "POST",
                url: "batchupdate",
                data: formData,
                dataType: "json",
                beforeSend: function() {
                    $('#batchupadtesavebutton').text('Saving...');
                    $('#batchupadtesavebutton').prop('disabled',true);
            },
                
            });
        }
        $('#batchupadtesavebutton').click(function() {
            $.when(makebatchupdaterequest()).then(function successHandler(response){
                if(response.errors){
                        if(response.errors.category){
                            $('#batchcategory-error').html(response.errors.category[0]);
                        }
                        if(response.errors.itemGroup){
                            $('#batchgroup-error').html(response.errors.itemGroup[0]);
                        }
                        if(response.errors.percent){
                            $('#batchpercent-error').html(response.errors.percent[0]);
                        }
                        if(response.errors.item){
                            $('#batchitem-error').html(response.errors.item[0]);
                        }
                        if(response.errors.increaseDescrease){
                            var text=response.errors.increaseDescrease[0];
                                text = text.replace("increase descrease", "plus or minus");
                                $('#increaseDescrease-error').html(text);
                        }
                    }
                    if(response.success){
                        $('#batchupadtesavebutton').text('Save');
                        $('#batchupadtesavebutton').prop('disabled',false);  
                        toastrMessage('success','Successfully update the price','Multiple price update')
                    $("#batchupdateformodal").modal('hide');
                    $("#batchupdateform")[0].reset();
                    var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    closebatchModalWithClearValidation();
                        console.log('complete ajax');

                        //console.log('below request');
                    }
                
            },function errorHandler(){
                console.log('error occured');
                toastrMessage('error','Error is occured','Error');
            })
            
            return false;
            

        });
        $(function () {
            cardSection = $('#card-block');
        });
        $('#batchupadtepreviewbutton').click(function() {
            $('#batchupdatedatablediv').show();
            $('#dividerdiv').show();
            $('#batchupadtesavebutton').show();
            var registerForm = $("#batchupdateform");
            var formData = registerForm.serialize();
            var item=$('#batchitem').val();
            
                    var itemtable=$('#batchupdatedatable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    destroy:true,
                    "lengthMenu": [[50, 100], [50, 100]],
                    language: {
                        search: '',
                        searchPlaceholder: "Search here",
                    
                    },
                    "dom": "<'row'<'col-lg-10 col-md-10 col-xs-1'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-3'i><'col-sm-12 col-md-5'p>>",
                    
                            ajax: {
                            async:true,
                            url: "{{ url('batchupdatepreview') }}/"+item,
                            type: 'DELETE',
                        
                            beforeSend: function () {
                            $('#batchupadtepreviewbutton').prop('disabled',true);
                            $('#loadid').addClass('spinner-border spinner-border-sm');
                            $('#saveid').addClass('sml-25 align-middle').text('Please wait...');

                            cardSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                                //timeout: 1000,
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
                        $('#batchupadtepreviewbutton').prop('disabled',false);
                        $('#loadid').removeClass('spinner-border spinner-border-sm');
                        $('#saveid').text('View');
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

                
                columns: [
                {
                    data:'DT_RowIndex'
                    },
                    {
                        data: 'itemGroup',
                        name: 'itemGroup'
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
                        data: 'category',
                        name: 'category'
                    },
                    {
                        data: 'UOM',
                        name: 'UOM'
                    },
                    {
                        data: 'MaxCost',
                        render: $.fn.dataTable.render.number( ',', '.', 2) 
                    
                    },
                    {
                        data: 'RetailerPrice',
                        name: 'RetailerPrice',
                        render: $.fn.dataTable.render.number( ',', '.', 2) 
                    },
                    {
                        data: 'WholesellerPrice',
                        name: 'WholesellerPrice',
                        render: $.fn.dataTable.render.number( ',', '.', 2) 
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                
                ],
                columnDefs: [ {
                    targets: 10,
                    render: function ( data, type, row, meta ) {
                        var percent =$('#percent').val();
                        var incrdecr=$('#increaseDescrease').val();
                        var percentoadd=parseFloat(percent/100)+1;
                        
                        if(incrdecr==1){

                            var newprice=row.RetailerPrice*percentoadd;
                            var num = $.fn.dataTable.render.number(',', '.', 2).display(newprice);
                            return "<span class='badge badge-light-success'>"+num+"</span>";
                        }
                        else if(incrdecr==2){
                            var newprice=row.RetailerPrice/percentoadd;
                            if(newprice>row.MaxCost){
                                var num = $.fn.dataTable.render.number(',', '.', 2).display(newprice);
                                return "<span class='badge badge-light-warning'>"+num+"</span>";
                            }
                            else{
                                var num = $.fn.dataTable.render.number(',', '.', 2).display(row.RetailerPrice);
                                return "<span class='badge badge-light-danger'>"+num+"</span>";
                            }
                        
                        }
                        
                    }
                },{
                    targets: 11,
                    render: function ( data, type, row, meta ) {
                        var percent =$('#percent').val();
                        var incrdecr=$('#increaseDescrease').val();
                        var percentoadd=parseFloat(percent/100)+1;
                        
                        if(incrdecr==1){

                            var newprice=row.WholesellerPrice*percentoadd;
                            var num = $.fn.dataTable.render.number(',', '.', 2).display(newprice);
                            return "<span class='badge badge-light-success'>"+num+"</span>";
                        }
                        else if(incrdecr==2){
                            var newprice=row.WholesellerPrice/percentoadd;
                            var retprice=row.RetailerPrice/percentoadd;
                            if(retprice>row.MaxCost){
                                var num = $.fn.dataTable.render.number(',', '.', 2).display(newprice);
                                return "<span class='badge badge-light-warning'>"+num+"</span>";
                            }
                            else{
                                var num = $.fn.dataTable.render.number(',', '.', 2).display(row.WholesellerPrice);
                                return "<span class='badge badge-light-danger'>"+num+"</span>";
                            }
                        
                        }
                        
                }
            }
            ]
                
            
            
            });
            itemtable.on( 'draw', function () {
            var body = $( itemtable.table().body() );
            body.unhighlight();
            body.highlight( itemtable.search() );
            });
        });
        $('#savebutton').click(function(){
            var wholesalVal = parseFloat($('#wholeSellerPrice').val()||0);
            var wholesalMinVal = parseFloat($('#wholeSellerMinAmount').val());
            var maxCostValue = parseFloat($('#maxcosti').val());
            var averagcost=parseFloat($('#averagecost').val());
            var retailval = parseFloat($('#retailPrice').val()||0);
            var costType=$('#costtype').val();
            maxCostVal = costType == 0 ? maxCostValue: averagcost;
            var msg=costType == 0 ? 'The selling price is less than max cost': 'The selling price is less than average cost';
            if (retailval<wholesalVal)
            {
                toastrMessage('error','Invalid input','Error');
                $('#retailPrice-error').html('Retail price is required');
            } 
            else if (maxCostVal != '' && retailval!=0 && retailval < maxCostVal) {
                    toastrMessage('error',msg,'Error');
            }
            else{
                var registerForm = $("#RegisterItem");
                var formData = registerForm.serialize();
                $.ajax({
                    type: "POST",
                    url: "{{ url('saveitems') }}",
                    data: formData,
                    dataType: "json",
                    beforeSend: function () {
                        $('#savebutton').prop('disabled',true);
                        $('#saveloadid').addClass('spinner-border spinner-border-sm');
                        $('#savesaveid').addClass('sml-25 align-middle').text('Please wait...');
                        sectionBlock.block({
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
                        $('#savesaveid').text('Save');
                            sectionBlock.block({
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
                        if(data.errors){
                            if (data.errors.name) {
                                $('#name-error').html(data.errors.name[0]);
                            }
                            if (data.errors.code) {
                                $('#code-error').html(data.errors.code[0]);
                                var itmcodetype=$('#itmcodetype').val();
                                if(parseFloat(itmcodetype)==1){
                                    $("#newcodegenerate").show();
                                }
                                else{
                                    $("#newcodegenerate").hide();
                                }
                            }
                            if (data.errors.Category) {
                                $('#category-error').html(data.errors.Category[0]);
                            }
                            if (data.errors.Uom) {
                                $('#uom-error').html(data.errors.Uom[0]);
                            }
                            if (data.errors.skuNumber) {
                                $('#skuNumber-error').html(data.errors.skuNumber[0]);
                            }
                            if (data.errors.wholeSellerPrice) {
                                var text=data.errors.wholeSellerPrice[0];
                                text = text.replace("whole seller", "Whole sale");
                                $('#wholeSellerPrice-error').html(text);
                            }
                            if (data.errors.wholeSellerMinAmount) {
                                $('#wholeSellerMinAmount-error').html(data.errors.wholeSellerMinAmount[0]);
                            }
                        }
                        if(data.success){
                            toastrMessage('success','Item Saved Successfully','Success');
                            $("#addItemForm").modal('hide');
                            $("#RegisterItem")[0].reset();
                            $('#Category').val(null).trigger('change');
                            $('#Uom').val(null).trigger('change');
                            var oTable = $('#laravel-datatable-crud').dataTable();
                            oTable.fnDraw(false);
                            //$('#laravel-datatable-crud').DataTable().ajax.reload();
                            closeModalWithClearValidation();
                        
                        }
                    }
                });
            }
        });
        
            function copyAverageCostBv(){
                var averagcost=$('#averagecostbv').val();
                var result=parseFloat(averagcost)*1.15;
                $('#averagecost').val(result.toFixed(2));
            }
            function copyAverageCost(){
                var averagcost=$('#averagecost').val();
                var result=parseFloat(averagcost)/1.15;
                $('#averagecostbv').val(result.toFixed(2));
            }
        function copyMaxCost() {
            var mx = $('#maxcost').val();
            $('#maxcosti').val(mx);
            var max = $('#maxcost').val();
            var result = parseFloat(max) / 1.15;
            $('#maxcostbv').val(result.toFixed(2));
        }

        function copyMaxCostBv() {
            var maxc = $('#maxcostbv').val();
            var result = parseFloat(maxc) * 1.15;
            $('#maxcost').val(result.toFixed(2));
            $('#maxcosti').val(result.toFixed(2));
        }
        
        function removeNameValidation() {
            $('#name-error').html("");
        }
        function removeCodeValidation() {
            $('#code-error').html("");
            var code = $('#code').val();
            $('#barcodeCode').html(code);
        }
        function categoryValidation() {
            $('#category-error').html("");
        }

        function uomValidation() {
            $('#uom-error').html("");
        }

        function retailerPriceValidation() {
            $('#retailPrice-error').html("");
            var retail = $('#retailPrice').val();
            var result = parseFloat(retail) / 1.15;
            $('#retailPricebv').val(result.toFixed(2));
        }

        function retailerPriceValidationbv() {
            var retail = $('#retailPricebv').val();
            var result = parseFloat(retail) * 1.15;
            $('#retailPrice').val(result.toFixed(2));
        }

        function wholesellerPriceValidation() {
            $('#wholeSellerPrice-error').html("");
            var wholesell = $('#wholeSellerPrice').val()||0;
            var result = parseFloat(wholesell) / 1.15;
            if(result==0){
                    $('#wholeSellerMinAmount').val('');
                    $('#wholeSellerMaxAmount').val('');
                    $('#minimumstock').val('');
                    $('#wholeSellerPricebv').val('');
            }
            else{
                $('#wholeSellerPricebv').val(result.toFixed(2));
                $("#wholeSellerMinAmount").prop("readonly", false);
            }
        }

        function wholesellerPriceValidationBv() {
            $('#wholeSellerPrice-error').html("");
            var wholesell = $('#wholeSellerPricebv').val()||0;
            var result = parseFloat(wholesell) * 1.15;
            if(result==0){
                    $('#wholeSellerMinAmount').val('');
                    $('#wholeSellerMaxAmount').val('');
                    $('#minimumstock').val('');
                    $('#wholeSellerPrice').val('');
            }
            else{
                $('#wholeSellerPrice').val(result.toFixed(2));
                $("#wholeSellerMinAmount").prop("readonly", false);
            }
        }

        function wholeSellerMaxAmountValidation() {
            var max=$('#wholeSellerMaxAmount').val();
            var alablestock=$('#balance').val()||0;
            var minstock=parseFloat(alablestock)-parseFloat(max);
            minstock=minstock>0?minstock:0;
            $('#minimumstock').val(minstock);
            $("#minimumstock").prop("readonly", false);
        }
        function wholeSellerMinAmountValidation() {
            $("#minimumstock").prop("readonly", false);
            $('#wholeSellerMinAmount-error').html("");
            $("#wholeSellerMaxAmount").prop("readonly", false);
        }

        function taxTypeValidation() {
            $('#taxType-error').html("");
        }

        function reqSerialNumValidation() {
            $('#requireSerialNumber-error').html("");
        }

        function reqExpDateValidation() {
            $('#requireExpireDate-error').html("");
        }

        function partNumberValidation() {
            $('#partNumber-error').html("");
        }

        function lowStockValidation() {
            $('#lowStock-error').html("");
        }

        function skuValidation() {
            $('#skuNumber-error').html("");
        }

        function removeStatusValidation() {
            $('#activeStatus-error').html("");
        }

        function removeSknumbervalidation() {
            $('#skuNumber-error').html("");
        }

        function descriptionValidation() {
            $('#description-error').html("");
        }
        // end of show items

        //Start dropdown features
        $(function() {
            $('#TypeId').change(function() {
                $('#type-error').html("");
                if ($(this).val() == "Goods") {
                    $('#lblretailprice').html('Retail Price');
                    $('#retailPrice').val('');
                    $('#nameDiv').show();
                    $('#codeDiv').show();
                    $('#categoryDiv').show();
                    $('#uomDiv').show();
                    $('#retailerDiv').show();
                    $('#wholesellerDiv').show();
                    $('#wholesellerMinAmounDiv').show();
                    $('#minimumstockdiv').hide();
                    $('#taxtypeDiv').show();
                    $('#serialNumDiv').show();
                    $('#expireDateDiv').show();
                    $('#partNumDiv').show();
                    $('#lowStockDiv').show();
                    $('#skuNumberDiv').show();
                    $('#statusDiv').show();
                } else if ($(this).val() == "Consumption") {
                    $('#retailPrice').val('');
                    $('#wholeSellerPrice').val('');
                    $('#retailerDiv').hide();
                    $('#wholesellerDiv').hide();
                    $('#wholesellerMinAmounDiv').hide();
                    $('#minimumstockdiv').hide();
                    $('#taxtypeDiv').hide();
                    $('#serialNumDiv').show();
                    $('#expireDateDiv').show();
                    $('#partNumDiv').show();
                    $('#lowStockDiv').show();
                    $('#skuNumberDiv').show();
                    $('#barcodeDiv').hide();
                    $('#generateBtn').show();
                    $('#readBtn').show();
                    $('#closeGenBtn').hide();
                } else {
                    $('#lblretailprice').html('Price');
                    $('#retailerDiv').show();
                    $('#wholesellerDiv').hide();
                    $('#wholesellerMinAmounDiv').hide();
                    $('#serialNumDiv').hide();
                    $('#expireDateDiv').hide();
                    $('#partNumDiv').hide();
                    $('#lowStockDiv').hide();
                    $('#skuNumberDiv').hide();
                    $("#ReqSerialNumber").val("Not-Require");
                    $("#ReqExpireDate").val("Not-Require");
                    $("#partNumber").val("");
                    $("#lowStock").val("");
                    $("#skuNumber").val("");
                    $('#requireSerialNumber-error').html("");
                    $('#requireExpireDate-error').html("");
                    $('#partNumber-error').html("");
                    $('#lowStock-error').html("");
                    $('#skuNumber-error').html("");
                }
            });
        });
        //End dropdown features

        //Start Close modal with clear validations
        function closebatchModalWithClearValidation(){
            $('#batchcategory-error').html('');
            $('#batchgroup-error').html('');
            $('#batchpercent-error').html('');
            $('#batchitem-error').html('');
            $('#increaseDescrease-error').html('');
            $('#batchgroup').val(null).trigger('change');
            $('#batchcategory').val(null).trigger('change');
            $('#batchitem').val(null).trigger('change');
            $('#increaseDescrease').val(null).trigger('change');
            $("#batchupdateform")[0].reset();
            $("#percent").attr({ style: "" });

            
        }
        function closeModalWithClearValidation() {
            $("#RegisterItem")[0].reset();
            $('#nameDiv').show();
            $('#codeDiv').show();
            $('#categoryDiv').show();
            $('#uomDiv').show();
            $('#retailerDiv').show();
            $('#wholesellerDiv').show();
            $('#wholesellerMinAmounDiv').show();
            $('#taxtypeDiv').show();
            $('#serialNumDiv').show();
            $('#expireDateDiv').show();
            $('#partNumDiv').show();
            $('#lowStockDiv').show();
            $('#skuNumberDiv').show();
            $('#statusDiv').show();
            $('#Category').val(null).trigger('change');
            $('#Uom').val(null).trigger('change');
            $('#name-error').html("");
            $('#code-error').html("");
            $('#category-error').html("");
            $('#uom-error').html("");
            $('#retailPrice-error').html("");
            $('#wholeSellerPrice-error').html("");
            $('#wholeSellerMinAmount-error').html("");
            $('#taxType-error').html("");
            $('#requireSerialNumber-error').html("");
            $('#requireExpireDate-error').html("");
            $('#partNumber-error').html("");
            $('#lowStock-error').html("");
            $('#skuNumber-error').html("");
            $('#activeStatus-error').html("");
            $('#description-error').html("");
            $('#image-error').html("");
            $('#barcodeDiv').hide();
            $("#skuNumber").attr("readonly", true); //disable sku number
            $('#BarcodeTypes').val("None");
            $('#closeGenBtn').hide();
            $('#generateBtn').show();
            $('#readBtn').show();
            $('#retailPricebv').val("");
            $('#wholeSellerPricebv').val("");
            $('#maxcostbv').val("");
            $("#newcodegenerate").hide();
            var itcodetype= $('#ItemCodeType').val();
            if(parseFloat(itcodetype)==1){
                $('#code').prop('readonly', true);
            }
            else{
                $('#code').prop('readonly', false);
            }
            
        }
        //End Close modal with clear validations
        //Start Generate barcode
        function GenerateBarcode() {
            $("#skuNumber").attr("readonly", true); //enable sku number
            $('#skuNumber-error').html("");
            if ($('#code').val().length === 0) {
                $('#code-error').html("Code is required");
                toastrMessage('error','Code is required','Error');
            
            } else {

                $('#BarcodeTypes').val("Generate");
                $.get("/getsknumber", function(data) {
                    if(data.maxerror){
                        toastrMessage('error',data.maxerror,"Error");
                    }
                    else if(data.minierror){
                        toastrMessage('error',data.minierror,"Error");
                    }
                    else if(data.systemerror){
                        toastrMessage('error',data.minierror,"Error");
                    }
                    else if(data.success) {
                        $("#skupdate").val(data.setting.skunumber);
                        $("#skuNumber").val(data.setting.prefix + data.numberpaddging);
                        $.get("/getgeneratebarcode", function(data) {
                            $("#barcodeimages").html(data.generated_barcodeimage);
                        });
                    }
                });
                var skupdate = $("#skupdate").val();
                var barCodeCodeTxt = $("#code");
                var barCodeCodeLbl = $("#barcodeCode");
                $('#closeGenBtn').show();
                $('#generateBtn').hide();
                $('#readBtn').hide();
                barCodeCodeLbl.html(barCodeCodeTxt.val());
                $("#barcodeDiv").show();
            }

        }
        //End Generate barcode

        //Start Read barcode
        function ReadBarcode() {
            $("#skuNumber").val('');
            $("#skuNumber").focus();
            $('#barcodeDiv').hide();
            $("#skuNumber").attr("readonly", false); //enable sku number
            $('#BarcodeTypes').val("Read");
            $('#closeGenBtn').show();
            $('#generateBtn').hide();
            $('#readBtn').hide();
        }
        //End read barcode

        //Start barcode close
        function closeBarcode() {
            $('#barcodeDiv').hide();
            $("#skuNumber").attr("readonly", true); //disable sku number
            $('#BarcodeTypes').val("None");
            $('#closeGenBtn').hide();
            $('#generateBtn').show();
            $('#readBtn').show();
            $("#skuNumber").val('');
        }
        //End barcode close
        function minimumstockValidation() {
            var minstock = $("#minimumstock").val()||0;
            var alablestock=$('#balance').val()||0;
            var maxvalue=parseFloat(alablestock)-parseFloat(minstock);
            maxvalue=maxvalue>0?maxvalue:0;
            $('#wholeSellerMaxAmount').val(maxvalue);
        }
    </script>

@endsection
