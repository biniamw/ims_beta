@extends('layout.app1')
@section('title')
@endsection
@section('content')
<!-- BEGIN: Content-->
<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <section class="invoice-preview-wrapper">
                <div class="row invoice-preview">
                    <!-- Invoice -->
                    <div class="col-xl-9 col-md-8 col-12" id="htmlContent">
                        <div class="card invoice-preview-card">
                            <div class="card-body invoice-padding pb-0">
                                <!-- Header starts -->
                                <div>
                                    <div>
                                        <table style="width: 100%">
                                            <tr>
                                                <td colspan="4" style="text-align: center;">
                                                    <h3 class="text-primary invoice-logo" style="font-weight: bold;">{{ $company->Name }}</h3>
                                                </td>
                                                <td rowspan="4">
                                                    <div class="logo-wrapper">
                                                    <img src="data:image/jpeg;base64,{{chunk_split(base64_encode($company->Logo))}}"  height="100" width="150">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-weight-bold">Tel:</span></td>
                                                <td><span class="ml-75">{{$company->OfficePhone  }}</span></td>
                                                <td><span class="font-weight-bold">Website:</span></td>
                                                <td><span class="ml-75">{{$company->Website  }}</span> </td>
                                            </tr>
                                            <tr>
                                                <td> <span class="font-weight-bold">Email:</span></td>
                                                <td><span class="ml-75">{{$company->Email  }}</span></td>
                                                <td><span class="font-weight-bold">Address:</span></td>
                                                <td><span class="ml-75">{{$company->Address  }}</span> </td>
                                            </tr>
                                            <tr>
                                                <td><span class="font-weight-bold">TIN :</span></td>
                                                <td><span class="ml-75">{{$company->TIN  }}</td>
                                                <td><span class="font-weight-bold">VAT No.:</span></td>
                                                <td><span class="ml-75">{{$company->VATReg  }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    @foreach ($proforma as $proforma)
                                    @endforeach
                                </div>
                                <!-- Header ends -->
                            </div>
                            <hr class="invoice-spacing" />
                            <!-- Address and Contact starts -->
                            <div class="card-body invoice-padding pt-0">
                                <div class="row invoice-spacing">
                                    <div class="col-xl-12 p-0">
                                        <p class="card-text" style="text-align: center;font-size:20px;font-weight:bold;text-decoration: underline;">Proforma Invoice</p>
                                    </div>
                                </div>
                                <div class="row invoice-spacing">
                                    <div class="col-xl-8 p-0">
                                        <p class="card-text mb-25"><b>Proforma To: {{ $proforma->Name }}</b></p>
                                        <p class="card-text mb-25"><b>TIN Number: {{ $proforma->TinNumber }}</b></p>
                                    </div>
                                    <div class="col-xl-4 p-0 mt-xl-0 mt-2">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td class="pr-1"><b>Shop:</b></td>
                                                    <td><span class="font-weight-bold"><b>{{ $proforma->storename }}</b> </span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pr-1"><b>Date:</b></td>
                                                    <td><span class="font-weight-bold"><b>{{ $proforma->CreatedDate }}</b> </span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pr-1"><b>Proforma Number:</b></td>
                                                    <td><b>{{$proforma->DocumentNumber  }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- Address and Contact ends -->
                            <!-- Invoice Description starts -->
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="py-1">#</th>
                                            <th class="py-1">Item Description</th>
                                            <th class="py-1">Unit</th>
                                            <th class="py-1">Qty</th>
                                            <th class="py-1">UnitPrice</th>
                                            <th class="py-1">Tax</th>
                                            <th class="py-1">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($proformalist as $item)
                                        <tr>
                                            <td>
                                                {{ ++$count }}
                                            </td>
                                            <td class="py-1">
                                                <p class="card-text font-weight-bold mb-25">{{ $item->Name }}</p>
                                                <p class="card-text text-wrap">
                                                    {{ $item->Memo }}
                                                </p>
                                            </td>
                                            <td class="py-1">
                                                <span class="font-weight-bold">{{ $item->uomname }}</span>
                                            </td>
                                            <td class="py-1">
                                                <span class="font-weight-bold">{{ $item->ConvertedQuantity }}</span>
                                            </td>
                                            <td class="py-1">
                                                <span class="font-weight-bold">{{ $item->UnitPrice }}</span>
                                            </td>
                                            <td class="py-1">
                                                <span class="font-weight-bold">{{ $item->TaxAmount }}</span>
                                            </td>
                                            <td class="py-1">
                                                <span class="font-weight-bold">{{ $item->TotalPrice }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-body invoice-padding pb-0">
                                <div class="row invoice-sales-total-wrapper">
                                    <div class="col-md-8 order-md-1 order-2 mt-md-0 mt-3">
                                        <p class="card-text mb-0">
                                            <span class="font-weight-bold"><b>Amount in words:</b></span> <span class="ml-75"><b>{{ $amountinword }}</b></span>
                                        </p>
                                        <p class="card-text mb-0">
                                            <span class="font-weight-bold"><b>Mode of payment:</b></span> <span class="ml-75">{{ $string }} 
                                        </p>
                                        <p class="card-text mb-0">
                                            <span class="font-weight-bold"><b>Price validity:</b></span> <span class="ml-75">{{ $proforma->priceValidity }} days expired on {{ $oldexpireday}}</span>
                                        </p>
                                        @if($proforma->deliveryTime!=null && $proforma->deliveryTime!="-")
                                        <p class="card-text mb-0">
                                            <span class="font-weight-bold"><b>Delivery time:</b></span> <span class="ml-75">{{ $proforma->deliveryTime }}</span>
                                        </p>
                                        @endif
                                        @if($proforma->warranty!=null && $proforma->warranty!="-")
                                        <p class="card-text mb-0">
                                            <span class="font-weight-bold"><b>Warranty:</b></span> <span class="ml-75">{{ $proforma->warranty }}</span>
                                        </p>
                                        @endif
                                    </div>
                                    
                                    <div class="col-md-4 d-flex justify-content-end order-md-2 order-1">
                                        <div class="invoice-total-wrapper">
                                            <div class="invoice-total-item">
                                                <p class="invoice-total-title">Total:</p>
                                                <p class="invoice-total-amount">{{ number_format($proforma->SubTotal,2) }}</p>
                                            </div>
                                            <div class="invoice-total-item">
                                                <p class="invoice-total-title">Tax:</p>
                                                <p class="invoice-total-amount">{{ number_format($proforma->Tax,2) }}</p>
                                            </div>
                                            <hr class="my-50" />
                                            <div class="invoice-total-item">
                                                <p class="invoice-total-title">Grand Total:</p>
                                                <p class="invoice-total-amount">{{ number_format($proforma->GrandTotal,2) }}</p>
                                            </div>
                                            <hr class="my-50" />
                                            @if ($proforma->WitholdAmount>0)
                                            <div class="invoice-total-item">
                                                <p class="invoice-total-title">withHold(2%):</p>
                                                <p class="invoice-total-amount">{{ number_format($proforma->WitholdAmount,2) }}</p>
                                            </div>
                                            @endif
                                            @if($proforma->Vat>0)
                                            <div class="invoice-total-item">
                                                <p class="invoice-total-title">Vat({{ $proforma->VatType }}%):</p>
                                                <p class="invoice-total-amount">{{ number_format($proforma->Vat,2) }}</p>
                                            </div>
                                            @endif
                                            @if ($proforma->NetPay>0)
                                                <hr class="my-50" />
                                            <div class="invoice-total-item">
                                                <p class="invoice-total-title">Net Pay:</p>
                                                <p class="invoice-total-amount">{{ number_format($proforma->NetPay,2) }}</p>
                                            </div>
                                                <hr class="my-50" />
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Invoice Description ends -->
                            <hr class="invoice-spacing" />
                            <!-- Invoice Note starts -->
                            <div class="card-body invoice-padding pt-0">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="card-text mb-0">
                                            <table style="width: 100%;">
                                                <tr>
                                                    <td style="width: 7%;">
                                                        <span class="font-weight-bold"><strong>Note</strong></span>
                                                    </td>
                                                    <td style="width: 90%;">
                                                        <span> ✓ {{ $proformanote }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                    <span> ✓ {{ $proformaothernote }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        @if($proforma->otherInfo!='')
                                                        <p class="card-text mb-0">
                                                            <span class="font-weight-bold"><b>Other Info</b></span>
                                                        </p>
                                                        @endif
                                                    </td>
                                                    <tr>
                                                        <td colspan="2">
                                                            <span>{!! $proforma->otherInfo !!}</span>
                                                        </td>
                                                    </tr>
                                                </tr>
                                            </table>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- Invoice Note ends -->
                            <p class="card-text mb-0" style="text-align: center;">
                                <span class="font-weight-bold" ></span> <span class="ml-75"><b>Thank You for giving us this chance!</b></span>
                            </p>
                        </div>
                    </div>
                    <div id="editor"></div>
                    <!-- /Invoice -->
                    <!-- Invoice Actions -->
                    <div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2">
                        <div class="card">
                            <div class="card-body">
                                {{-- <a class="btn btn-outline-secondary btn-block mb-75" href="{{ url('proformadownload',[$proforma->id ]) }}" target="_blank"><i class="fas fa-download"></i>
                                    Download
                                </a> --}}
                                
                                <a class="btn btn-outline-secondary btn-block mb-75" href="{{ url('proformadownload',[$proforma->id ]) }}" target="_blank"><i data-feather='printer'></i>
                                    Print
                                </a>
                                <button class="btn btn-primary btn-block mb-75" id="sendbutton" data-toggle="modal" data-target="#send-invoice-sidebar"><i data-feather='send'></i>
                                    Send Proforma
                                </button>
                                
                                <button class="btn btn-success btn-block" id="backbutton" onclick="history.back();" ><i data-feather='skip-back'></i>
                                    Back
                                </button>
                                <input type="hidden" name="ptype" id="ptype" value="{{ $proforma->type }}" class="form-control" readonly/>
                            </div>
                        </div>
                        @if($proforma->type=='Three')
                        <div class="card">
                            <div class="card-body">
                                <p class="card-text" style="text-align: center;font-size:12px;font-weight:bold;text-decoration: underline;">Competitors</p>
                                <div class="table-responsive scroll scrdiv" style="overflow-y:scroll;height:17rem;background-color: hsl(47,87%,94%);border: 1px solid hsl(47,65%,84%);">
                                    <table class="display" id="customertreetables">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th class="py-1">Customer</th>
                                                <th class="py-1">Proforma#</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                        <div class="card">
                            <div class="card-body">
                                <p class="card-text" style="text-align: center;font-size:12px;font-weight:bold;text-decoration: underline;">Proforma Action</p>
                                <div class="table-responsive scroll scrdiv" style="overflow-y:scroll;height:17rem;background-color: hsl(47,87%,94%);border: 1px solid hsl(47,65%,84%);">
                                    <table class="display" id="profomrahistorytable">
                                        <thead>
                                            <tr>
                                                <th>#</th>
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
                    <!-- /Invoice Actions -->

                </div>
            </section>

            <!-- Send Invoice Sidebar -->
            <div class="modal modal-slide-in fade" id="send-invoice-sidebar" aria-hidden="true" data-backdrop="static">
                <div class="modal-dialog sidebar-lg">
                    <div class="modal-content p-0">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                        <div class="modal-header mb-1">
                            <h5 class="modal-title">
                                <span class="align-middle">Send Proforma Invoice</span>
                            </h5>
                        </div>
                        <div class="modal-body flex-grow-1">
                            <form id="proformainvoiceform">
                                {{ csrf_field() }}
                                <div class="form-group">
                                    <label for="invoice-from" class="form-label">From</label>
                                    <input type="hidden" class="form-control" id="mailproformaid" name="mailproformaid"  value="{{ $proforma->id }}" readonly/>
                                    <input type="text" class="form-control" id="invoice-from" name="fromail" value="mailerp@erpeth.com" readonly/>
                                </div>
                                <div class="form-group">
                                    <label for="invoice-to" class="form-label">To</label>
                                    <input type="text" class="form-control" name="proformaMailTo" id="proformaMailTo"  placeholder="Enter email address to send" onkeyup="removerrorvalidation();" />
                                    <span class="text-danger">
                                        <strong id="proformaMailTo-error"></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label for="invoice-subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" name="proformaSubject" id="proformaSubject" value="Proforma Invoice Attachment" placeholder="Proforma Invoice regarding goods" />
                                </div>
                                <div class="form-group">
                                    <label for="invoice-message" class="form-label">Message</label>
                                    <textarea class="form-control" name="proformaMessage" id="proformaMessage" cols="3" rows="11" placeholder="Message...">
                                        Dear Sir/Madam,
                                Thank you for your business, always a pleasure to work with you, We have generated a new proforma invoice with below attachment we would highly appreciate for giving us this chance!! </textarea>
                                </div>
                                <div class="form-group">
                                    <span class="badge badge-light-primary">
                                        <i data-feather="link" class="mr-25"></i>
                                        <span class="align-middle">Proforma Invoice Attached</span>
                                    </span>
                                </div>
                                <div class="form-group d-flex flex-wrap mt-2">
                                    <button type="button" id="sendproformainvoicebutton" class="btn btn-primary mr-1">Send</button>
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Send Invoice Sidebar -->
        </div>
    </div>
</div>
<!-- END: Content-->

@endsection

@section('scripts')
<script type="text/javascript">
$(document).ready(function () {

    var url = window.location.pathname;
    var id = url.substring(url.lastIndexOf('/') + 1);
    var ptype=$('#ptype').val();
    switch (ptype) {
        case 'Three':
            customerofthree(id);
            break;
    
        default:
            break;
    }
    proformahistory(id);
    

});


function customerofthree(id) {
    $('#customertreetables').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        searching: false,
        paging: false,
        info: false,
        destroy: true,
        "order": [[0, "desc"]],
        "pagingType": "simple",
        language: {
            search: '',
            searchPlaceholder: "Search here"
        },
        ajax: {
            url:  "{{url('/customertreetables')}}/" + id,
            type: 'GET',
        },
        columns: [
            {data:'DT_RowIndex'},
            {data: 'customername',name: 'customername'},
            {data: 'proformaNumber',name: 'proformaNumber'},
        ],
    });
}
function proformahistory(id) {
var doctable=$('#profomrahistorytable').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        searching: false,
        paging: false,
        info: false,
        destroy: true,
        "order": [[0, "desc"]],
        "pagingType": "simple",
        language: {
            search: '',
            searchPlaceholder: "Search here"
        },
        ajax: {
            url: '/proformahistory/' + id,
            type: 'GET',
        },
        columns: [
            {data:'DT_RowIndex'},
            {data: 'status',name: 'status'},
            {data: 'Date',name: 'Date'},
            {data: 'username',name: 'username'}
        ],
    });
}
        $('#sendproformainvoicebutton').click(function(){
            var registerForm = $("#proformainvoiceform");
            var formdata = registerForm.serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('sendproforma') }}",
                data: formdata,
                dataType: "json",
                beforeSend:function(){
                    
                },
                success: function (response) {
                    if(response.errors){
                        
                        if(response.errors.proformaMailTo){
                            $('#proformaMailTo-error' ).html( response.errors.proformaMailTo[0]);
                        }
                    }
                    if(response.success){
                        $('#send-invoice-sidebar').modal('hide');
                        $('#proformaMailTo').val('');
                        var oTable = $('#profomrahistorytable').dataTable();
                        oTable.fnDraw(false);
                        swal.fire({
                            position: 'top-end',
                            title:"Done",
                            icon: 'success',
                            text:"Proforma is success fully send to Email",
                            showConfirmButton: false,
                            timer:2000
                        })
                    }
                }
            });
        });
        function removerrorvalidation(){
            $('#proformaMailTo-error' ).html('');
        }
</script>

@endsection
