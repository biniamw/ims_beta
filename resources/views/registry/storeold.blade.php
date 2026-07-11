@extends('layout.app1')
@section('title')
@endsection
@section('content')
    @can('Store-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                    <div class="card-header border-bottom">
                        <h3 class="card-title">Store</h3>
                        @can('Store-Add')
                        <button type="button" class="btn btn-gradient-info btn-sm addbutton" data-toggle="modal" >Add</button>
                        @endcan
                    </div>
                    <div class="card-datatable">
                        <div style="width:98%; margin-left:1%;">
                            <div class="table-responsive">
                        <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Id</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                    <th style="width: 7%;">Action</th>
                                </tr>
                            </thead>
                        </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
         </section>
     </div>
     @endcan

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
<div class="modal fade text-left" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Register Store</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="Register">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class=row>
                        <div class="col-xl-2 col-md-12 col-sm-12 mb-2" >
                            <label strong style="font-size: 16px;">Type</label>
                            <div class="form-group">
                                <input type="hidden" placeholder="storeid" class="form-control" name="storeid" id="storeid">
                                <select class="select2 form-control something" name="type" id="type" data-placeholder="select type">

                                </select>
                                <span class="text-danger">
                                    <strong id="type-error"></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-12 col-sm-12 mb-2" >
                            <label strong style="font-size: 16px;">Name</label>
                            <div class="form-group">
                                <input type="text" placeholder="Store Name" class="form-control" name="name" id="name" onkeypress="removeNameValidation()" autofocus/>
                                <span class="text-danger">
                                    <strong id="name-error"></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-12 col-sm-12 mb-2" id="mrcdiv" >
                            <label strong style="font-size: 16px;">MRC</label>
                            <div class="form-group">
                                <select class="select2 form-control" name="mrc[]" id="mrc" data-placeholder="Select mrc" multiple="multiple">
                                </select>
                                <span class="text-danger">
                                    <strong id="mrc-error"></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-12 col-sm-12 mb-2" >
                            <label strong style="font-size: 16px;">Address</label>
                            <div class="form-group">
                                <input type="text" placeholder="Store Address" class="form-control" name="address" id="address" onkeypress="removePlaceValidation()"/>
                                <span class="text-danger">
                                    <strong id="place-error"></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-12 col-sm-12 mb-2" >
                            <label strong style="font-size: 16px;">Status</label>
                            <div class="form-group">
                                <select class="form-control" name="status" id="status" onchange="removeStatusValidation()">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                                <span class="text-danger">
                                    <strong id="status-error"></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    @can('Store-Add')
                    <button id="savenewbutton" type="button" class="btn btn-info">Save & New</button>
                    <button id="savebutton" type="button" class="btn btn-info">Save & Close</button>
                    @endcan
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
                <h4 class="modal-title" id="myModalLabel33">Edit Strore Informatoin</h4>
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
                        <input type="text" placeholder="Store Name" class="form-control" name="name" id="name" onkeypress="removeNameValidation()"/>
                        <span class="text-danger">
                            <strong id="uname-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">Address</label>
                    <div class="form-group">
                        <input type="text" placeholder="Store Address" class="form-control" name="place" id="place" onkeypress="removePlaceValidation()"/>
                        <span class="text-danger">
                            <strong id="uplace-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">Status</label>
                    <div class="form-group">
                    <div class="invoice-customer">
                        <select class="invoiceto form-control" name="status" id="status" onchange="removeStatusValidation()">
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
                    @can('Store-Edit')
                    <button id="updatebutton1" type="button" class="btn btn-info">Update</button>
                    @endcan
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

<!--Location Registration Modal -->



<div class="modal fade text-left" id="locationForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel3356">Register Location  <strong id="st-name"></strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="LocationRegister">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="card-body">
                        <!-- Accordion with margin start -->
                        <section id="accordion-with-margin">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card collapse-icon">
                                        <div class="card-body">
                                            <div class="collapse-margin" id="accordionExample">
                                                    <div class="card-header" id="headingOne" data-toggle="collapse" role="button" onclick="addLocation()" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                                        <span class="lead collapse-title" onclick="addLocation()"> Add Location </span>
                                                    </div>
                                                    <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                                                    <label strong style="font-size: 16px;">Name</label>
                                                                    <input type="hidden" id="storeid" class="form-control" name="storeid"/>
                                                                    <input type="text" id="lname" placeholder="Location Name" class="form-control" name="name" onkeypress="removeNameValidation()" autofocus/>
                                                                    <span class="text-danger">
                                                                        <strong id="lname-error"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                                                    <label strong style="font-size: 16px;">Status</label>
                                                                    <div class="invoice-customer">
                                                                        <select class="invoiceto form-control" name="status" id="lstatus" onchange="removeStatusValidation()">
                                                                            <option value="Active">Active</option>
                                                                            <option value="Inactive">Inactive</option>
                                                                        </select>
                                                                        <span class="text-danger">
                                                                            <strong id="lstatus-error"></strong>
                                                                        </span>
                                                                        </div>
                                                                </div>
                                                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                                                    <label strong style="font-size: 16px;"></label>
                                                                    <div>
                                                                        <button id="savelocationbtn" type="button" class="btn btn-info">Add Location</button>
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
                        </section>
                        <!-- Accordion with margin end -->
                </div>
                <div style="width:98%; margin-left:1%;">
                <table id="laravel-datatable-crud-location" class="table table-bordered table-striped table-hover dt-responsive mb-0" style="width: 100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>StoreId</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th style="width: 20%;">Action</th>
                        </tr>
                    </thead>
                </table>
                </div>
                </div>

                <div class="modal-footer">
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--End Location Registation Modal -->

<!--- Start Location Update Modal -->
<div class="modal fade text-left" id="examplemodal-locedit" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Edit Location Informatoin</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeLocEditModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="updatelocform">
                {{ csrf_field() }}
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Name</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="id" class="form-control" name="id" id="id">
                        <input type="hidden" placeholder="id" class="form-control" name="sid" id="sid">
                        <input type="text" placeholder="Location Name" class="form-control" name="name" id="name" onkeypress="removeLocNameValidation()"/>
                        <span class="text-danger">
                            <strong id="luname-error"></strong>
                        </span>
                    </div>
                    <label strong style="font-size: 16px;">Status</label>
                    <div class="form-group">
                        <div class="invoice-customer">
                        <select class="invoiceto form-control" name="status" id="status" onchange="removeLocStatusValidation()">
                            <option value="" disabled selected>Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <span class="text-danger">
                            <strong id="lustatus-error"></strong>
                        </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="updatelocbutton" type="button" class="btn btn-info">Update</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeLocEditModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!---End Location Update Modal -->

<!--Start Location Delete modal -->
<div class="modal fade text-left" id="examplemodal-locdelete" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form  id="deletelocform" >
                @csrf
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Are you sure you want to delete</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="id" class="form-control" name="id" id="did">
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="deletelocbtn" type="button" class="btn btn-info">Delete</button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Location Delete Modal -->

@endsection
@section('scripts')

<script  type="text/javascript">
    var grid;//global variable
    //Show modal with focus textbox starts
    $(document).on('shown.bs.modal', '.modal', function ()
    {
        $(this).find('[autofocus]').focus();
    });
    //Show modal with focus textbox ends
    $('#type').on ('change', function () {

        var type=$('#type').val();

        $('#type-error' ).html('');

        if(type==="Shop"){
            //$("#mrc").empty();
            $.get("getmrc",function (data, textStatus, jqXHR) {
                $.each(data.companymrc, function (index, value) {
                    var $mrcoptions = $("<option></option>").val(value.id).text(value.MRCNumber);
                    $("#mrc").append($mrcoptions).trigger('change');
                });
                });
                $('#mrcdiv').show();
        }
        else{
            $("#mrc").empty();
            $('#mrcdiv').hide();
        }
        // reomove duplication
    });
    $('body').on('click', '.addbutton', function() {
        $('#storeid').val('');
        var oprions="<option>Shop</option><option>Store</option>";
        $('#type').empty();
        $('#type').append(oprions);
        $('#type').select2();
        $('#savenewbutton').show();
        $('#savebutton').text('Save & Close');
        $('#type').val(null).trigger('change');
        $("#inlineForm").modal('show');
    });
    //Reset forms or modals starts
    function closeModalWithClearValidation()
    {
        $("#Register")[0].reset();
        $("#LocationRegister")[0].reset();
        $( '#name-error' ).html("");
        $( '#place-error' ).html("");
        $( '#status-error' ).html("");
        $( '#uname-error' ).html("");
        $( '#ustatus-error' ).html("");
        $( '#lname-error' ).html("");
        $( '#lstatus-error' ).html("");
    }

    function closeLocEditModalWithClearValidation()
    {
        $("#updatelocform")[0].reset();
        $( '#luname-error' ).html("");
        $( '#lustatus-error' ).html("");
    }
    //Reset forms or modals ends

    //Remove error messages on keyup event starts
    function removeNameValidation()
    {
        $( '#name-error' ).html("");
        $( '#uname-error' ).html("");
        $( '#lname-error' ).html("");
    }

    function removePlaceValidation()
    {
        $( '#place-error' ).html("");
        $( '#uplace-error' ).html("");
    }

    function removeStatusValidation()
    {
        $( '#status-error' ).html("");
        $( '#ustatus-error' ).html("");
        $( '#lstatus-error' ).html("");
    }

    function removeLocNameValidation()
    {
        $( '#luname-error' ).html("");
    }

    function removeLocStatusValidation()
    {
        $( '#lustatus-error' ).html("");
    }
    //Remove error messages on keyup event ends

    //Datatable read property starts
    $(document).ready( function () {
        $('#mrcdiv').hide();
    var strable=$('#laravel-datatable-crud').DataTable({
        processing: true,
        serverSide: true,
        "order": [[ 0, "desc" ]],
        "pagingType": "simple",
        language: { search: '', searchPlaceholder: "Search here"},
        "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
        ajax: {
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '/storedata',
            type: 'DELETE',
            },
        columns: [
            { data:'DT_RowIndex' },
            { data: 'id', name: 'id', 'visible': false },
            { data: 'type', name: 'type' },
            { data: 'Name', name: 'Name' },
            { data: 'Place', name: 'Place' },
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
        strable.on( 'draw', function () {
            var body = $( strable.table().body() );
            body.unhighlight();
            body.highlight( strable.search() );
        });

    });
   //Datatable read property ends


    //Save Records to database starts
    $('body').on('click', '#savebutton', function(){
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        $( '#name-error' ).html( "" );
        $( '#storename-error' ).html( "" );
        $( '#status-error' ).html( "" );
        $.ajax({
            url:'/savestore',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savebutton').text('Saving...');
            $('#savebutton').prop("disabled", true);
            },
            success:function(data) {

                if(data.errors) {

                    if(data.errors.name){
                        $( '#name-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.place){
                        $( '#place-error' ).html( data.errors.place[0] );
                    }
                    if(data.errors.status){
                        $( '#status-error' ).html( data.errors.status[0] );
                    }
                    if(data.errors.type){
                        $( '#type-error' ).html( data.errors.type[0]);
                    }
                    $('#savebutton').prop("disabled", false);
                    $('#savebutton').text('Save & Close');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success) {
                    $('#savebutton').prop("disabled", false);
                    $('#savebutton').text('Save & Close');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Store Saved Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#inlineForm").modal('hide');
                    $("#Register")[0].reset();
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });
    //Save records and close modal ends

    //Save records and new starts
    $('body').on('click', '#savenewbutton', function(){
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        $( '#name-error' ).html( "" );
        $( '#storename-error' ).html( "" );
        $( '#status-error' ).html( "" );
        $.ajax({
            url:'/savestore',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savenewbutton').text('Saving...');
            $('#savenewbutton').prop("disabled", true);

            },
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.name){
                        $( '#name-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.place){
                        $( '#place-error' ).html( data.errors.place[0] );
                    }
                    if(data.errors.status){
                        $( '#status-error' ).html( data.errors.status[0] );
                    }
                    if(data.errors.type){
                        $( '#type-error' ).html( data.errors.type[0]);
                    }
                    $('#savenewbutton').prop("disabled", false);
                    $('#savenewbutton').text('Save & New');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success) {
                    $('#savenewbutton').prop("disabled", false);
                    $('#savenewbutton').text('Save & New');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Store Saved Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#Register")[0].reset();
                    $('#NameFocus').focus();
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });
    //Save records and new ends

    //Open Edit Modal With Value Starts
    $('#examplemodal-edit').on('show.bs.modal',function(event)
    {
        console.log('we')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        var name=button.data('name')
        var place=button.data('place')
        var status=button.data('status')
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #name').val(name);
        modal.find('.modal-body #place').val(place);
        modal.find('.modal-body #status').val(status);
        modal.find('.modal-body #id').val(id);
    });
    $('body').on('click', '.editstore', function() {
        var id = $(this).data('id');
            $('#type').empty();
             $('#mrc').empty();
        $.get("getstore/"+id,function (data, textStatus, jqXHR) {
            $('#storeid').val(data.store.id);
            var types=data.store.type;
            var $newOption = $("<option selected='selected'></option>").val(types).text(types);
            $("#type").append($newOption).trigger('change');
            $('#name').val(data.store.Name);
            $('#address').val(data.store.Place);
            $('#status').val(data.store.ActiveStatus);
            $.each(data.mrc, function (index, value) {
                    var $mrcoptions = $("<option selected='selected'></option>").val(value.id).text(value.MRCNumber);
                    $("#mrc").append($mrcoptions).trigger('change');
                });
                if(types=="Shop"){
                    var $storeoption = $("<option></option>").val("Store").text("Store");
                    $("#type").append($storeoption);
                }
                if(types=="Store"){
                    var $storeoption = $("<option></option>").val("Shop").text("Shop");
                    $("#type").append($storeoption);
                }
            $('#savenewbutton').hide();
            $('#savebutton').text('Update');
            $('#inlineForm').modal('show');
            });

    })
    //Open Edit Modal With Value Ends

    //Update Records Starts
    $('body').on('click', '#updatebutton1', function()
    {
        var registerForm = $("#updateregisterform");
        var formData = registerForm.serialize();
        $( '#uname-error' ).html( "" );
        $( '#uplace-error' ).html( "" );
        $( '#ustatus-error' ).html( "" );
        console.log('button clickbale')
        $.ajax({
           url:'/storeupdate',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#updatebutton1').text('Updating...');},
            success:function(data) {
                console.log(data);
                if(data.errors)
                {
                    if(data.errors.name){
                        $('#uname-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.place){
                        $( '#uplace-error' ).html( data.errors.place[0] );
                    }
                    if(data.errors.status){
                        $('#ustatus-error' ).html( data.errors.status[0] );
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
                    $('#toast-massages').html("Store Updated Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#examplemodal-edit").modal('hide');
                    $("#updateregisterform")[0].reset();
                    var oTable = $('#laravel-datatable-crud').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });
    //Update Records Ends

    //Starts Delete Modal With Value
    $('#examplemodal-delete').on('show.bs.modal',function(event)
    {
        console.log('delete')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #did').val(id);
    });
    //End Delete Modal With Value

    //Delete Records Starts
    $('#deletebtn').click(function()
    {
        var cid = document.forms['deletform'].elements['id'].value;
        var registerForm = $("#deletform");
        var formData = registerForm.serialize();
        console.log('ccid=='+cid)
        $.ajax(
        {
        url:'/deletestore/'+cid,
        type:'DELETE',
        data:formData,
        beforeSend:function(){
        $('#deletebtn').text('Deleting...');},
        success:function(data)
        {

            if(data.errors)
            {
                $('#deletebtn').text('Delete');
                $("#myToast").toast({ delay: 10000 });
                $("#myToast").toast('show');
                $('#toast-massages').html("Unable to delete this store");
                $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                $('#examplemodal-delete').modal('hide');
                $('#deletebtn').text('Delete');
                 var oTable = $('#laravel-datatable-crud').dataTable();
                 oTable.fnDraw(false);
            }
            else if(data.dberrors)
            {
                $('#deletebtn').text('Delete');
                $("#myToast").toast({ delay: 10000 });
                $("#myToast").toast('show');
                $('#toast-massages').html("Unable to delete this store");
                $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                $('#examplemodal-delete').modal('hide');
                $('#deletebtn').text('Delete');
                 var oTable = $('#laravel-datatable-crud').dataTable();
                 oTable.fnDraw(false);
            }
            if(data.success)
            {
                $('#deletebtn').text('Delete');
                $("#myToast").toast('show');
                $('#toast-massages').html("Store Removed Successfully");
                $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                $('#examplemodal-delete').modal('hide');
                $('#deletebtn').text('Delete');
                var oTable = $('#laravel-datatable-crud').dataTable();
                oTable.fnDraw(false);
            }


        }


    })
 });
 //Delete Records Ends

//Open Location add Modal With Value Starts
   $('#locationForm').on('show.bs.modal',function(event)
    {
        console.log('location')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        var locname=button.data('name');
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #storeid').val(id);
        modal.find('.modal-body #st-name').val(id);
        modal.find('.modal-header #myModalLabel3356').text('Register Location in '+locname);
        $("#collapseOne").collapse('hide');
        $(document).ready( function () {
            $('#laravel-datatable-crud-location').DataTable({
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
                url: '/showloaction/'+id,
                type: 'GET',
                },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'StoreId', name: 'StoreId' ,'visible': false},
                { data: 'Name', name: 'Name' },
                { data: 'ActiveStatus', name: 'ActiveStatus'},
                { data: 'action', name: 'action' }
            ],
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
            {
                if (aData.ActiveStatus == "Active")
                {
                    $(nRow).find('td:eq(1)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                }
                else if (aData.ActiveStatus == "Inactive")
                {
                    $(nRow).find('td:eq(1)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                }
            }
            });
        });
    });
    //Location add Modal With Value Ends

     //Save locations and new starts
     $('body').on('click', '#savelocationbtn', function(){
        var registerForm = $("#LocationRegister");
        var formData = registerForm.serialize();
        $( '#lname-error' ).html( "" );
        $( '#lstatus-error' ).html( "" );
        $.ajax({
           url:'/savelocation',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#savelocationbtn').text('Adding...');},
            success:function(data) {
                console.log(data);
                if(data.errors) {
                    if(data.errors.name){
                        $( '#lname-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.status){
                        $( '#lstatus-error' ).html( data.errors.status[0] );
                    }
                    $('#savelocationbtn').text('Add Location');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success) {
                    $('#savelocationbtn').text('Add Location');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Location Added Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#LocationRegister")[0].reset();
                    $('#lname').focus();
                    var oTable = $('#laravel-datatable-crud-location').dataTable();
                    oTable.fnDraw(false);

                }
            },
        });
    });
    //Save location and new ends

    //Open Location Edit Modal With Value Starts
    $('#examplemodal-locedit').on('show.bs.modal',function(event)
    {
        console.log('we')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        var storeids=button.data('storeid')
        var name=button.data('name')
        var status=button.data('status')
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #name').val(name);
        modal.find('.modal-body #sid').val(storeids);
        modal.find('.modal-body #status').val(status);
        modal.find('.modal-body #id').val(id);
        $( '#lname-error' ).html("");
        $( '#lstatus-error' ).html("");

    });
    //Location Edit Modal With Value Ends

     //Update Location records Starts
     $('body').on('click', '#updatelocbutton', function()
    {
        var updateForm = $("#updatelocform");
        var cid = document.forms['updatelocform'].elements['id'].value;
        console.log(cid);
        var formData = updateForm.serialize();
        $( '#luname-error' ).html( "" );
        $( '#lustatus-error' ).html( "" );
        console.log('button clickbale')
        $.ajax({
           url:'/locationupdate/'+cid,
            type:'GET',
            data:formData,
            beforeSend:function(){$('#updatelocbutton').text('Updating...');},
            success:function(data) {
                console.log(data);
                if(data.errors)
                {
                    if(data.errors.name){
                        $('#luname-error' ).html( data.errors.name[0] );
                    }
                    if(data.errors.status){
                        $('#lustatus-error' ).html( data.errors.status[0] );
                    }
                    $('#updatelocbutton').text('Update');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Check Your Inputs");
                    $('.toast-body').css({"background-color": "	#dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                }
                if(data.success) {
                    $('#updatelocbutton').text('Update');
                    $("#myToast").toast({ delay: 4000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html("Location Updated Successfully");
                    $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $("#examplemodal-locedit").modal('hide');
                    $("#updatelocform")[0].reset();
                    var oTable = $('#laravel-datatable-crud-location').dataTable();
                    oTable.fnDraw(false);
                }
            },
        });
    });
    //Update Location Records Ends

    //Starts Delete Modal With Value
    $('#examplemodal-locdelete').on('show.bs.modal',function(event)
    {
        console.log('delete')
        var button=$(event.relatedTarget)
        var id=button.data('id')
        console.log(id)
        var modal=$(this)
        modal.find('.modal-body #did').val(id);
        $( '#lname-error' ).html("");
        $( '#lstatus-error' ).html("");
    });
    //End Delete Modal With Value

    //Delete Records Starts
    $('#deletelocbtn').click(function()
    {
        var cid = document.forms['deletelocform'].elements['id'].value;
        var deleteForm = $("#deletelocform");
        var formData = deleteForm.serialize();
        console.log('id='+cid)
        $.ajax(
        {
        url:'/deletelocation/'+cid,
        type:'DELETE',
        data:formData,
        beforeSend:function(){
        $('#deletelocbtn').text('Deleting...');},
        success:function(data)
        {
            $('#deletelocbtn').text('Delete');
            $("#myToast").toast('show');
            $('#toast-massages').html("Location Removed Successfully");
            $('.toast-body').css({"background-color": "	#28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
            $('#examplemodal-locdelete').modal('hide');
            var oTable = $('#laravel-datatable-crud-location').dataTable();
            oTable.fnDraw(false);
        }
    })
 });
 //Delete Records Ends

 function addLocation()
 {
    $('#lname').val("");
    $('#lname-error').html("");
 }
</script>
@endsection
