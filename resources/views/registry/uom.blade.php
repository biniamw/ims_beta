@extends('layout.app1')
@section('title')
@endsection
@section('content')
<div class="app-content content" id="loadme">
    <section id="responsive-datatable">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h3 class="card-title">UOM (Unit Of Measurement)</h3>

                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                            @can('UOM-View')
                                <a class="nav-link active" id="uom-tab" data-toggle="tab" href="#uom-content" aria-controls="home" role="tab" aria-selected="true" onclick="uomButtonOpen()">UOM</a>
                           @endcan
                            </li>
                            <li class="nav-item">
                            @can('Conversion-view')
                                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#conversion-content" aria-controls="profile" role="tab" aria-selected="true" onclick="conversioButtonOpen()">Conversion</a>
                            @endcan
                            </li>
                        </ul>
                        @can('UOM-Add')
                        <button  id='uombutton' type="button" class="btn btn-gradient-info btn-sm" data-toggle="modal" data-target="#inlineForm">Add</button>
                        @endcan
                        @can('Conversion-add')
                        <button id='convertbutton' type="button" class="btn btn-gradient-info btn-sm addconversion" data-toggle="modal" style="display: none;">Add</button>
                      @endcan
                       </div>
                    <div class="card-datatable">
                        <div class="tab-content">
                            <div class="tab-pane active" id="uom-content" aria-labelledby="home-tab" role="tabpanel">
                                <div style="width:98%; margin-left:1%;">
                                    <div class="table-responsive">
                                    @can('UOM-View')
                                        <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th style="width:7%;">#</th>
                                                    <th>Id</th>
                                                    <th>Name</th>
                                                    <th>Status</th>
                                                    <th style="width:7%;">Action</th>
                                                </tr>
                                            </thead>
                                        </table>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="conversion-content" aria-labelledby="profile-tab" role="tabpanel">
                                <div style="width:98%; margin-left:1%;">
                                    <div class="table-responsive">
                                    @can('Conversion-view')
                                        <table id="laravel-datatable-conversion" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Id</th>
                                                    <th>From</th>
                                                    <th>To</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th style="width:7%;">Action</th>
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
<div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert" style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
    <div class="toast-body">
        <strong id="toast-massages"></strong>
        <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
</div>
<!--Toast End-->


<!--Registration Modal -->
<div class="modal fade text-left" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Register UOM</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="Register">
                {{ csrf_field() }}
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Name</label><label style="color: red; font-size:16px;">*</label>
                    <div class="form-group">
                        <input type="text" placeholder="UOM Name" class="form-control" name="name" id='NameFocus' onclick="removeNameValidation()" autofocus/>
                        <span class="text-danger">
                            <strong id="name-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">Status</label><label style="color: red; font-size:16px;">*</label>
                    <div class="form-group">
                        <div class="invoice-customer">
                        <select class="invoiceto form-control" name="status" onchange="removeStatusValidation()">

                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <span class="text-danger">
                            <strong id="status-error"></strong>
                        </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="savenewbutton" type="button" class="btn btn-info">Save & New</button>
                    <button id="savebutton" type="button" class="btn btn-info">Save & Close</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--End Registation Modal -->

<!--- Start Update Modal -->
<div class="modal fade text-left" id="examplemodal-edit" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Edit UOM Informatoin</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="updateregisterform">
                {{ csrf_field() }}
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Name</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="id" class="form-control" name="id" id="id">
                        <input type="text" placeholder="Category Name" class="form-control" name="name" id="name" onclick="removeNameValidation()"/>
                        <span class="text-danger">
                            <strong id="uname-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">Status</label>
                    <div class="form-group">
                        <div class="invoice-customer">
                        <select class="invoiceto form-control" name="status" id="status" onchange="removeStatusValidation()">
                            <option value="" disabled selected>Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <span class="text-danger">
                            <strong id="ustatus-error"></strong>
                        </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="updatebutton1" type="button" class="btn btn-info">Update</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!---End Update Modal -->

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
                        <input type="hidden" placeholder="id" class="form-control" name="id" id="did">
                        <span class="text-danger">
                            <strong id="uname-error"></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="deletebtn" type="button" class="btn btn-info">Delete</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Delete Modal -->

{{-- conversion modal-body --}}
<div class="modal fade text-left" id="CoversionForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Register Coverstion</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="Registerconversion">
                {{ csrf_field() }}
                <div class="modal-body">
                    <label strong style="font-size: 16px;">From</label><label style="color: red; font-size:16px;">*</label>
                    <div class="form-group">
                        <section class="basic-select2">

                        <select class="selectpicker form-control uomfrom" data-live-search="true" data-style="btn btn-outline-secondary waves-effect" name="from" id="from" onchange="removeFromValidation()">

                            <option></option>

                        </select>
                        </section>

                        <span class="text-danger">
                            <strong id="from-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">To</label><label style="color: red; font-size:16px;">*</label>
                    <div class="form-group">
                        <div class="invoice-customer">
                        <select class="selectpicker form-control uomto" data-live-search="true" data-style="btn btn-outline-secondary waves-effect" name="to" id="to" onchange="removeToValidation()">
                            <option></option>
                        </select>
                        <span class="text-danger">
                            <strong id="to-error"></strong>
                        </span>
                        </div>
                    </div>

                    <label strong style="font-size: 16px;">Amount</label><label style="color: red; font-size:16px;">*</label>
                    <div class="form-group">
                        <input type="number" placeholder="Amount" class="form-control" name="amount" id="amount" onclick="removeAmountValidation()"/>
                        <span class="text-danger">
                            <strong id="amount-error"></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label strong style="font-size: 16px;">Status</label><label style="color: red; font-size:16px;">*</label>
                        <div class="invoice-customer">
                        <select class="invoiceto form-control" name="cstatus" id="cstatus" onchange="removeStatusValidation()">

                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <span class="text-danger">
                            <strong id="cs-error"></strong>
                        </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="savenewbuttonconvnew" type="button" class="btn btn-info">Save & New</button>
                    <button id="savebuttonconvclose" type="button" class="btn btn-info">Save & Close</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- end of conversion modal --}}

{{-- conversiom modal update --}}

<div class="modal fade text-left" id="examplemodalEditConversion" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="updatemodal-title">Register Coverstion updates</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="updateconversion">
                {{ csrf_field() }}
                <div class="modal-body">
                    <label strong style="font-size: 16px;">From</label>
                    <div class="form-group">
                        <section class="basic-select2">
                            <input type="hidden" placeholder="" class="form-control" name="uid" id="uid" onkeypress="removeNameValidation()"/>
                            <select class="selectpicker form-control" data-live-search="true" data-style="btn btn-outline-secondary waves-effect" name="from" id="ufrom" onchange="removeStatusValidation()">

                            @foreach ($uoms as $uom)

                            <option value="{{$uom->id}}">{{$uom->Name}}</option>

                            @endforeach
                        </select>
                        </section>

                        <span class="text-danger">
                            <strong id="ufrom-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">To</label>
                    <div class="form-group">
                        <div class="invoice-customer">
                        <select class="selectpicker form-control" data-live-search="true" data-style="btn btn-outline-secondary waves-effect" name="to" id="uto" onchange="removeStatusValidation()">

                            @foreach ($uoms as $uom)

                            <option value="{{$uom->id}}">{{$uom->Name}}</option>

                            @endforeach
                        </select>
                        <span class="text-danger">
                            <strong id="uto-error"></strong>
                        </span>
                        </div>
                    </div>

                    <label strong style="font-size: 16px;">Amount</label>
                    <div class="form-group">
                        <input type="number" placeholder="Amount" class="form-control" name="amount" id="uamount" onkeypress="removeNameValidation()"/>
                        <span class="text-danger">
                            <strong id="uamount-error"></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label strong style="font-size: 16px;">Status</label>
                        <div class="invoice-customer">
                        <select class="invoiceto form-control" name="cstatus" id="ucstatus" onchange="removeStatusValidation()">
                            <option value="" disabled selected>Select To</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <span class="text-danger">
                            <strong id="ucs-error"></strong>
                        </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="savenewbuttonupdateconvnew" type="button" class="btn btn-info">Update</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- end of conversion modal update --}}

{{-- // conversion modal delete start --}}

<div class="modal fade text-left" id="examplemodalConversiondelete" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Confirmation Delete </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form  id="conversiondeletform" >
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
                    <button id="deletebtnconversion" type="button" class="btn btn-info">Delete</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- end of conversiom modal delete --}}


@endsection

@section('scripts')
<script>
    $(document).on('shown.bs.modal', '.modal', function ()
    {
        $(this).find('[autofocus]').focus();
    });

    function closeModalWithClearValidation()
    {
        $("#Register")[0].reset();
        $("#Registerconversion")[0].reset();
        $( '#amount' ).val("");
        $( '#name-error' ).html("");
        $( '#status-error' ).html("");
        $( '#uname-error' ).html("");
        $( '#ustatus-error' ).html("");
        $( '#amount-error' ).html("");
        $( '#from-error' ).html("");
        $( '#to-error' ).html("");
    }

    function removeNameValidation()
    {
        $( '#name-error' ).html("");
        $( '#uname-error' ).html("");
        $( '#amount-error' ).html("");

    }

    function removeAmountValidation()
    {
        $( '#amount-error' ).html("");
    }
function removeToValidation()
{

        $( '#to-error' ).html("");
}
function removeFromValidation()
{
    $( '#from-error' ).html("");
}

    function removeStatusValidation()
    {
        $( '#status-error' ).html("");
        $( '#ustatus-error' ).html("");
        $( '#from-error' ).html("");
        $( '#to-error' ).html("");
        $( '#cs-error' ).html("");



    }

    $(document).ready( function ()
    {

        $('#convertbutton').hide();
        $(".selectpicker").selectpicker({
        noneSelectedText : ''
        });
       var uomtable= $('#laravel-datatable-crud').DataTable(
        {
            processing: true,
            serverSide: true,
            "order": [[ 1, "desc" ]],
            "pagingType": "simple",
            language: { search: '', searchPlaceholder: "Search here"},
            "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
            ajax:
            {
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '/uomdata',
                type: 'DELETE',
            },
            columns: [
                {data:'DT_RowIndex'},
                { data: 'id', name: 'id', 'visible': false },
                { data: 'Name', name: 'Name' },
                { data: 'ActiveStatus', name: 'ActiveStatus'},
                { data: 'action', name: 'action' }
            ],
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
            {
                if (aData.ActiveStatus == "Active")
                {
                    $(nRow).find('td:eq(2)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                }
                else if (aData.ActiveStatus == "Inactive")
                {
                    $(nRow).find('td:eq(2)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                }
            }
        });
                uomtable.on( 'draw', function () {
                var body = $(uomtable.table().body());
                body.unhighlight();
                body.highlight(uomtable.search());
                });
    });


    //conversin show data ajax
    $(document).ready( function ()
    {
        var ctable=$('#laravel-datatable-conversion').DataTable(
        {
            processing: true,
            serverSide: true,
            "order": [[ 1, "desc" ]],
            "pagingType": "simple",
            language: { search: '', searchPlaceholder: "Search here"},
            "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
            ajax:
            {
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '/conversiondata',
                type: 'DELETE',
            },
            columns: [{data:'DT_RowIndex'},
                { data: 'id', name: 'id', 'visible': false },
                { data: 'fromunit', name: 'fromunit' },
                { data: 'tounit', name: 'tounit' },
                { data: 'Amount', name: 'Amount' },
                { data: 'ActiveStatus', name: 'ActiveStatus'},
                { data: 'action', name: 'action' }
            ],
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
            {
                if (aData.ActiveStatus == "Active")
                {
                    $(nRow).find('td:eq(4)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                }
                else if (aData.ActiveStatus == "Inactive")
                {
                    $(nRow).find('td:eq(4)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                }
            }
        });
        ctable.on( 'draw', function () {
                var body = $(ctable.table().body());
                body.unhighlight();
                body.highlight(ctable.search());
                });
    });


    // end of conversion show data

    $('body').on('click', '#savebutton', function()
    {
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        $( '#name-error' ).html( "" );
        $( '#status-error' ).html( "" );
        $.ajax({
           url:'/saveuom',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savebutton').text('Saving...');},
            success:function(data) {
                if(data.errors)
                {
                    if(data.errors.name){
                        $( '#name-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.status){
                        $( '#status-error' ).html( data.errors.status[0] );
                    }
                    $('#savebutton').text('Save & Close');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success)
                {
                    $('#savebutton').text('Save & Close');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("UOM Saved Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#inlineForm").modal('hide');
                    $("#Register")[0].reset();
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });

    $('body').on('click', '#savenewbutton', function()
    {
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        $( '#name-error' ).html( "" );
        $( '#status-error' ).html( "" );
        $.ajax({
           url:'/saveuom',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savenewbutton').text('Saving...');},
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.name){
                        $( '#name-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.status){
                        $( '#status-error' ).html( data.errors.status[0] );
                    }
                    $('#savenewbutton').text('Save & New');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success)
                {
                    $('#savenewbutton').text('Save & New');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("UOM Saved Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#Register")[0].reset();
                    $('#NameFocus').focus();

                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });


//conversion save and new


$('body').on('click', '#savebuttonconvclose', function()
    {
        var registerForm = $("#Registerconversion");
        var formData = registerForm.serialize();
        $( '#from-error' ).html( "" );
        $( '#to-error' ).html( "" );
        $( '#amount-error' ).html( "" );
        $( '#cs-error' ).html( "" );
        $.ajax({
           url:'/saveconversion',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savebuttonconvclose').text('Saving...');},
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.from){
                        $( '#from-error' ).html( data.errors.from[0] );
                    }
                    if(data.errors.to){
                        $( '#to-error' ).html( data.errors.to[0] );
                    }
                    if(data.errors.amount){
                        $( '#amount-error' ).html( data.errors.amount[0] );
                    }
                    if(data.errors.cstatus){
                        $( '#cs-error' ).html( data.errors.cstatus[0] );
                    }

                    $('#savebuttonconvclose').text('Save & Close');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.converror)
                {
                    $( '#from-error' ).html("The from field is already taken");
                    $( '#to-error' ).html( "The to field is already taken");
                    $('#savebuttonconvclose').text('Save & Close');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success)
                {

                    $('#savebuttonconvclose').text('Save & Close');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Convertion Saved Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#Registerconversion")[0].reset();
                    $("#CoversionForm").modal('hide');
                    var oTable = $('#laravel-datatable-conversion').dataTable();
                    oTable.fnDraw(false);
                    $('#from').val(null).trigger('change');
                    $('#to').val(null).trigger('change');
                }
            },
        });
    });

$('body').on('click', '#savenewbuttonconvnew', function()
    {
        var registerForm = $("#Registerconversion");
        var formData = registerForm.serialize();
        $( '#from-error' ).html( "" );
        $( '#to-error' ).html( "" );
        $( '#amount-error' ).html( "" );
        $( '#cs-error' ).html( "" );
        $.ajax({
           url:'/saveconversion',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savenewbuttonconvnew').text('Saving...');},
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.from){
                        $( '#from-error' ).html( data.errors.from[0] );
                    }
                    if(data.errors.to){
                        $( '#to-error' ).html( data.errors.to[0] );
                    }
                    if(data.errors.amount){
                        $( '#amount-error' ).html( data.errors.amount[0] );
                    }
                    if(data.errors.cstatus){
                        $( '#cs-error' ).html( data.errors.cstatus[0] );
                    }

                    $('#savenewbuttonconvnew').text('Save & New');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.converror)
                {
                    $( '#from-error' ).html("The from field is already taken");
                    $( '#to-error' ).html( "The to field is already taken");
                    $('#savebuttonconvclose').text('Save & Close');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success)
                {
                    $('#savenewbuttonconvnew').text('Save & New');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Convertion Saved Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#Registerconversion")[0].reset();
                    var oTable = $('#laravel-datatable-conversion').dataTable();
                    oTable.fnDraw(false);
                    $('#from').val(null).trigger('change');
                    $('#to').val(null).trigger('change');
                }
            },
        });
    });




// end of conversion save and new

$('body').on('click', '.addconversion', function () {
    $("#CoversionForm").modal('show');
    $('#from').find('option').not(':first').remove();
    $('#to').find('option').not(':first').remove();
    $.get("/getCoversionuom" , function (data)
        {

            var len=data['getuoms'].length;
                    for(var i=0;i<=len;i++)
                    {
                        var name=data['getuoms'][i].Name;
                        var id=data['getuoms'][i].id;

                        var option = "<option value='"+id+"'>"+name+"</option>";
                        $("#from").append(option);
                        $("#to").append(option);
                        $('#from').selectpicker('refresh');
                        $('#to').selectpicker('refresh');
                        //uomto
                    }

        });

});

    //edit modal
    $('#examplemodal-edit').on('show.bs.modal',function(event)
    {
        console.log('we')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        var name=button.data('name')
        var status=button.data('status')
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #name').val(name);
        modal.find('.modal-body #status').val(status);
        modal.find('.modal-body #id').val(id);
    });

    $('body').on('click', '#updatebutton1', function()
    {
        var registerForm = $("#updateregisterform");
        var formData = registerForm.serialize();
        $( '#uname-error' ).html( "" );
        $( '#ustatus-error' ).html( "" );
       console.log('button clickbale')
        $.ajax({
           url:'/uomupdate',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#updatebutton1').text('Updating...');},
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.name){
                        $('#uname-error').html( data.errors.name[0] );
                    }
                    if(data.errors.status){
                        $('#ustatus-error').html( data.errors.status[0] );
                    }
                    $('#updatebutton1').text('Update');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success) {
                    $('#updatebutton1').text('Update');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("UOM Updated Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});


                    $("#examplemodal-edit").modal('hide');
                    $("#updateregisterform")[0].reset();
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);

                    var oTable1 = $('#laravel-datatable-conversion').dataTable();
                    oTable1.fnDraw(false);


                }
            },
        });
    });


    $('#examplemodal-delete').on('show.bs.modal',function(event)
    {
        console.log('delete')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #did').val(id);
    });


    $('#deletebtn').click(function(){
        var cid = document.forms['deletform'].elements['id'].value;
        var registerForm = $("#deletform");
        var formData = registerForm.serialize();
        console.log('ccid=='+cid)
        $.ajax({
        url:'/deleteuom/'+cid,
        type:'DELETE',
        data:formData,
        beforeSend:function(){$('#deletebtn').text('Deleting...');},
        success:function(data)
        {

            if(data.dberrors)
                    {
                    $('#deletebtnconversion').text('Delete');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Impossible To Delete This Measurement");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $('#examplemodal-delete').modal('hide');
                    $('#deletebtn').text('Delete');
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                         }
                         if(data.errors)
                         {
                    $('#deletebtnconversion').text('Delete');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Impossible To Delete This Measurement");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $('#examplemodal-delete').modal('hide');
                    $('#deletebtn').text('Delete');
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                         }
                        if(data.success)
                         {
                    $('#deletebtnconversion').text('Delete');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html(" Measurement Removed Success Fully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $('#examplemodal-delete').modal('hide');
                    $('#deletebtn').text('Delete');
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);

    }
        }
       })


    });


// });
       //end update data view of uoms
    $('body').on('click', '.editConversion', function ()
    {
        var id = $(this).data('id');
        $('#uid').val(id);
        $.get("/getConversionVal" +'/' + id , function (data)
        {

            $('#ufrom').selectpicker('val',data.getConv.FromUomID);
            $('#uto').selectpicker('val',data.getConv.ToUomID);
            $('#uamount').val(data.getConv.Amount);
            $('#ucstatus').val(data.getConv.ActiveStatus);
        });
        $('#examplemodalEditConversion').modal('show');
    });

//update conversion button click


$('body').on('click', '#savenewbuttonupdateconvnew', function()
    {
        var registerForm = $("#updateconversion");
        var formData = registerForm.serialize();
        $( '#ufrom-error' ).html( "" );
        $( '#uto-error' ).html( "" );
        $( '#uamount-error' ).html( "" );
        $( '#ucs-error' ).html( "" );
        $.ajax({
           url:'/updateconversion',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savenewbuttonconvnew').text('Updating...');},
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.from){
                        $( '#ufrom-error' ).html( data.errors.from[0] );
                    }
                    if(data.errors.to){
                        $( '#uto-error' ).html( data.errors.to[0] );
                    }
                    if(data.errors.amount){
                        $( '#uamount-error' ).html( data.errors.amount[0] );
                    }
                    if(data.errors.cstatus){
                        $( '#ucs-error' ).html( data.errors.cstatus[0] );
                    }

                    $('#savenewbuttonconvnew').text('Update');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success)
                {
                    $('#savenewbuttonconvnew').text('Update');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Convertion Updated Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#Register")[0].reset();
                    $("#examplemodalEditConversion").modal('hide');
                    var oTable = $('#laravel-datatable-conversion').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });




// end of update conversion button click


//delete conversion data view

$('#examplemodalConversiondelete').on('show.bs.modal',function(event)
        {
        console.log('delete on conversion view')
        var button=$(event.relatedTarget)
        var id=button.data('id');


        console.log(from)
        var modal=$(this)
        modal.find('.modal-title').text('DELETE CONVERSION');
        modal.find('.modal-body #did').val(id);




});

//end of delete conversion data view

//delete btn conversion Start

$('#deletebtnconversion').click(function(){
        var cid = document.forms['conversiondeletform'].elements['did'].value;
        var registerForm = $("#conversiondeletform");
        var formData = registerForm.serialize();
        console.log('ccid=='+cid)
        $.ajax({
        url:'/deleteconversion/'+cid,
        type:'DELETE',
        data:formData,
        beforeSend:function(){$('#deletebtnconversion').text('Deleting...');},
        success:function(data)
        {

            $("#myToast").toast('show');
            $('#toast-massages').html("Conversion Removed Successfully");
            $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
            $('#examplemodalConversiondelete').modal('hide');
            $('#deletebtnconversion').text('Delete');
            var oTable = $('#laravel-datatable-conversion').dataTable();
            oTable.fnDraw(false);
        }
       })


    });
// end of delete btn start

function uomButtonOpen()
{
    //alert('uomcicked');
    $('#convertbutton').hide();
    $('#uombutton').show();
}

function conversioButtonOpen()
{
    $('#convertbutton').show();
    $('#uombutton').hide();
}

</script>
@endsection

