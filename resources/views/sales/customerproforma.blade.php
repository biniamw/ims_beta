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
                        <div class="col-xl-9 col-md-8 col-12">
                            <div class="card invoice-preview-card">
                                <div class="card-body invoice-padding pb-0">
                                    <!-- Header starts -->
                                        <div>
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td colspan="4" style="text-align: center;">
                                                             <h3 class="text-primary invoice-logo" style="font-weight: bold;">{{ $company->Name }}</h3>
                                                        </td>
                                                        <td rowspan="4">
                                                            <div class="logo-wrapper">
                                                            {{-- <img src="data:image/jpeg;base64,{{chunk_split(base64_encode($company->Logo))}}"  height="100" width="150">  --}}
                                                            <img class="img-fluid rounded" src="{{ asset('app-assets/images/logo/PngItem_2640106.jpg') }}" height="100" width="150" alt="User Logo" />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="font-weight-bold">Tel:</span></td>
                                                        <td><span class="ml-75"> {{$company->PhoneNumber }} / {{$company->OfficePhone  }}</span> </td>
                                                        <td><span class="font-weight-bold">Website:</span></td>
                                                        <td><span class="ml-75">{{$company->Website  }}</span> </td>
                                                    </tr>
                                                    <tr>
                                                        <td> <span class="font-weight-bold">Email:</span></td>
                                                        <td><span class="ml-75">{{$company->EmailAddress  }}</span></td>
                                                        <td><span class="font-weight-bold">Address:</span></td>
                                                        <td><span class="ml-75">{{$company->Address  }}</span> </td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="font-weight-bold">TIN No.:</span></td>
                                                        <td><span class="ml-75">{{$company->TinNumber  }}</td>
                                                        <td><span class="font-weight-bold">VAT No.:</span></td>
                                                        <td><span class="ml-75">{{$company->VatNumber  }}</td>
                                                    </tr>
                                                </table> 
                                                
                                            
                                            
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
                                        @foreach ($proforma as $proforma)
                                        @endforeach
                                        <div class="col-xl-8 p-0">
                                            <p class="card-text mb-25"><b>Proforma To: {{ $proforma->Name }}</b></p>
                                            <p class="card-text mb-25"><b>TIN Number: {{ $proforma->TinNumber }}</b></p>
                                        </div>
                                        <div class="col-xl-4 p-0 mt-xl-0 mt-2">
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td class="pr-1"><b>Issue date:</b></td>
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
                                                <th class="py-1">unit</th>
                                                <th class="py-1">Qty</th>
                                                <th class="py-1">Unit Price</th>
                                                <th class="py-1">15% vat</th>
                                                <th class="py-1">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $i = 0;
                                            @endphp
                                            @foreach ($proformalist as $item)
                                            <tr>
                                                <td>
                                                    <b>{{  $i=$i+1; }}</b>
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
                                                    <span class="font-weight-bold">{{ $item->BeforeTaxPrice }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="card-body invoice-padding pb-0">
                                    <div class="row invoice-sales-total-wrapper">
                                        <div class="col-md-6 order-md-1 order-2 mt-md-0 mt-3">
                                            <p class="card-text mb-0">
                                                <span class="font-weight-bold"><b>Mode of Payment:</b></span> <span class="ml-75">Cash/Cheque</span>   
                                            </p>
                                            <p class="card-text mb-0">
                                                <span class="font-weight-bold"><b>Delivery Time:</b></span> <span class="ml-75">{{ $proforma->deliveryTime }}</span>  
                                            </p>
                                            <p class="card-text mb-0">
                                                <span class="font-weight-bold"><b>Price Validity:</b></span> <span class="ml-75">{{ $proforma->priceValidity }} days expired on {{ $proforma->expireDate }}</span>  
                                            </p>
                                            @if($proforma->warranty!=null )
                                            <p class="card-text mb-0">
                                                <span class="font-weight-bold"><b>Warranty:</b></span> <span class="ml-75">{{ $proforma->warranty }}</span>  
                                            </p>
                                            @endif      
                                        </div>
                                        <div class="col-md-5 d-flex justify-content-end order-md-2 order-1">
                                            <div class="invoice-total-wrapper">
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">Subtotal:</p>
                                                    <p class="invoice-total-amount">{{ $proforma->SubTotal }}</p>
                                                </div>
                                                
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">Tax:</p>
                                                    <p class="invoice-total-amount">{{ $proforma->Tax }}</p>
                                                </div>
                                                <hr class="my-50" />
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">Grand Total:</p>
                                                    <p class="invoice-total-amount">{{ $proforma->GrandTotal }}</p>
                                                </div>
                                                <hr class="my-50" />
                                                @if ($proforma->WitholdAmount>0)
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">withHold(2%):</p>
                                                    <p class="invoice-total-amount">{{ $proforma->WitholdAmount }}</p>
                                                </div>
                                                @endif
                                                
                                                @if($proforma->Vat>0)
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">Vat({{ $proforma->VatType }}%):</p>
                                                    <p class="invoice-total-amount">{{ $proforma->Vat }}</p>
                                                </div>
                                                @endif
                                                @if ($proforma->NetPay>0)
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">Net Pay:</p>
                                                    <p class="invoice-total-amount">{{ $proforma->NetPay }}</p>
                                                </div>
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
                                                        <span> ✓ If you are paying by check, please use <strong>{{ $checkname }} </strong> as pay.</span>  
                                                    </td>
                                                </tr>   
                                                
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                    <span> ✓ Before you came, If we are the winner please inform us!</span>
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
                                <!-- Invoice Note ends -->
                                @if($proforma->otherInfo!='')
                                <hr class="invoice-spacing" />
                                <!-- Invoice Note starts -->
                                <div class="card-body invoice-padding pt-0">
                                    <div class="row">
                                        <div class="col-12">
                                            <span class="font-weight-bold">Other Info:</span>
                                            <span>{!! $proforma->otherInfo !!}</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <!-- Invoice Note ends -->
                                <p class="card-text mb-0" style="text-align: center;">
                                    <span class="font-weight-bold" ></span> <span class="ml-75"><b>Thank You for giving us this chance!</b></span> 
                                </p>
                            </div>
                            
                        </div>
                        <!-- /Invoice -->
                        <!-- Invoice Actions -->
                        <div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2">
                            <div class="card">
                                <div class="card-body">
                                    {{-- <a class="btn btn-outline-secondary btn-block mb-75" href="{{ url('customerproformadownload',[$proforma->id, $company->id ]) }}" target="_blank"><i class="ficon" data-feather='printer'></i>
                                        Print
                                    </a> --}}
                                    <button class="btn btn-primary btn-block mb-75" id="sendbutton" data-toggle="modal" data-target="#send-invoice-sidebar"><i data-feather='send'></i>
                                        Send Proforma
                                    </button>
                                    <button class="btn btn-success btn-block" id="backbutton" onclick="history.back();" ><i data-feather='skip-back'></i>
                                        Back
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /Invoice Actions -->
                    </div>
                </section>
                <!-- Send Invoice Sidebar -->
                <div class="modal modal-slide-in fade" id="send-invoice-sidebar" aria-hidden="true">
                    <div class="modal-dialog sidebar-lg">
                        <div class="modal-content p-0">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                            <div class="modal-header mb-1">
                                <h5 class="modal-title">
                                    <span class="align-middle">Send Proforma</span>
                                </h5>
                            </div>
                            <div class="modal-body flex-grow-1">
                                <form id="proformainvoiceform">
                                    {{ csrf_field() }}
                                    <div class="form-group">
                                        <input type="hidden" class="form-control" id="mailproformaid" name="mailproformaid"  value="{{ $proforma->id }}" readonly/>
                                        <input type="hidden" class="form-control" id="customerId" name="customerId"  value="{{ $company->id }}" readonly/>
                                        <input type="text" class="form-control" id="invoice-from" name="fromail" value="proforma@systemtest.et" readonly/>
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
                                            <span class="align-middle">Invoice Attached</span>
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

                <!-- Add Payment Sidebar -->
                <div class="modal modal-slide-in fade" id="add-payment-sidebar" aria-hidden="true">
                    <div class="modal-dialog sidebar-lg">
                        <div class="modal-content p-0">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                            <div class="modal-header mb-1">
                                <h5 class="modal-title">
                                    <span class="align-middle">Add Payment</span>
                                </h5>
                            </div>
                            <div class="modal-body flex-grow-1">
                                <form>
                                    <div class="form-group">
                                        <input id="balance" class="form-control" type="text" value="Invoice Balance: 5000.00" disabled />
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="amount">Payment Amount</label>
                                        <input id="amount" class="form-control" type="number" placeholder="$1000" />
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="payment-date">Payment Date</label>
                                        <input id="payment-date" class="form-control date-picker" type="text" />
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="payment-method">Payment Method</label>
                                        <select class="form-control" id="payment-method">
                                            <option value="" selected disabled>Select payment method</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank Transfer">Bank Transfer</option>
                                            <option value="Debit">Debit</option>
                                            <option value="Credit">Credit</option>
                                            <option value="Paypal">Paypal</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="payment-note">Internal Payment Note</label>
                                        <textarea class="form-control" id="payment-note" rows="5" placeholder="Internal Payment Note"></textarea>
                                    </div>
                                    <div class="form-group d-flex flex-wrap mb-0">
                                        <button type="button" class="btn btn-primary mr-1" data-dismiss="modal">Send</button>
                                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Add Payment Sidebar -->

            </div>
        </div>
    </div>
    <!-- END: Content-->

@endsection

@section('scripts')
<script type="text/javascript">
   $('#sendproformainvoicebutton').click(function(){ 
            var registerForm = $("#proformainvoiceform");
            var formdata = registerForm.serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('sendproformacustomer') }}",
                data: formdata,
                dataType: "json",
                beforeSend:function(){
                    $('#sendproformainvoicebutton').text('Sending..');
                    $('#sendproformainvoicebutton').prop('disabled',true);
                },
                success: function (response) {
                    
                    if(response.errors){
                        $('#sendproformainvoicebutton').text('Send');
                        $('#sendproformainvoicebutton').prop('disabled',false);
                        if(response.errors.proformaMailTo){
                            $('#proformaMailTo-error' ).html( response.errors.proformaMailTo[0]);
                        }
                    }
                    if(response.success){
                        $('#sendproformainvoicebutton').text('Send');
                        $('#sendproformainvoicebutton').prop('disabled',false);
                        $('#send-invoice-sidebar').modal('hide');
                        $('#proformaMailTo').val('');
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

</script>

@endsection