<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="description" content="Vuexy admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Vuexy admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <title>Proforma Invoice</title>
    <link rel="apple-touch-icon" href="../../../app-assets/images/ico/apple-icon-120.png">
    <style>
        body {
            font-family: "Montserrat", Helvetica, Arial, serif;
        }
    </style>
   
</head>
<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static">
 <!-- BEGIN: Content-->
 <div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <div class="invoice-print p-3">
                <div class="d-flex justify-content-between flex-md-row flex-column pb-2">
                    
                            <table style="width: 100%;font-size:12px;">
                                <tr>
                                    <td colspan="4" style="text-align: center;">
                                         <h3 class="text-primary invoice-logo" style="font-weight: bold;font-size:25px;">{{ $company->Name }}</h3>
                                    </td>
                                    <td rowspan="4">
                                        <div class="logo-wrapper">
                                        <img src="data:image/jpeg;base64,{{chunk_split(base64_encode($companies->Logo))}}"  height="100" width="150"> 
                                        {{-- <img class="img-fluid rounded" src="../../../app-assets/images/logo/PngItem_2640106.jpg" height="100" width="150" alt="Logo" /> --}}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="font-weight-bold"><b>Tel</b></span></td>
                                    <td><span class="ml-75"> {{$company->PhoneNumber }} / {{$company->OfficePhone  }}</span> </td>
                                    <td><span class="font-weight-bold"><b>Website</b></span></td>
                                    <td><span class="ml-75">{{$company->Website  }}</span> </td>
                                </tr>
                                <tr>
                                    <td> <span class="font-weight-bold"><b>Email<b></span></td>
                                    <td><span class="ml-75">{{$company->EmailAddress  }}</span></td>
                                    <td><span class="font-weight-bold"><b>Address</b></span></td>
                                    <td><span class="ml-75">{{$company->Address  }}</span> </td>
                                </tr>
                                <tr>
                                    <td><span class="font-weight-bold"><b>TIN No.</b></span></td>
                                    <td><span class="ml-75">{{$company->TinNumber  }}</td>
                                    <td><span class="font-weight-bold"><b>VAT No.</b></span></td>
                                    <td><span class="ml-75">{{$company->VatNumber  }}</td>
                                </tr>
                            </table> 
                </div>
                @foreach ($proforma as $proforma)
                @endforeach
                <hr class="my-2" />
                <div class="row pb-2">
                    <div class="col-sm-12">
                        <table style="width:100%;">
                            <tr>
                                <td colspan="4" style="text-align: center;text-decoration: underline;">
                                    <h3><strong>Proforma Invoice </strong></h3>
                                </td>
                            </tr>
                            {{-- <tr>
                                <td colspan="4"><hr class="my-2" /></td>
                            </tr> --}}
                            <tr>
                                <td style="text-align: left;width:13%;"><strong>Proforma To</strong></td>
                                <td>{{ $proforma->Name }}</td>
                                <td style="text-align: right;"><strong>Issue Date</strong></td>
                                <td style="text-align: right;width:12%;">{{  $proforma->CreatedDate }}</td>
                            </tr>
                            <tr>
                                <td><strong>TIN Number</strong></td>
                                <td>{{ $proforma->TinNumber }}</td>
                                <td style="text-align: right"><strong>Proforma Number</strong></td>
                                <td style="text-align: right">{{ $proforma->DocumentNumber  }}</td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <table style="width: 100%; border-collapse: collapse;">
                                        <tr><td style="height: 15px;"></td></tr>  
                                        <tr style="background-color: #f3f2f7;border:10px solid #f3f2f7;">
                                            <td>#</td>
                                            <td style="font-weight:bold; width:40%;">Item Description</td>
                                            <td style="font-weight:bold; width:10%;">Unit</td>
                                            <td style="font-weight:bold; width:10%;">Qty</th>
                                            <td style="font-weight:bold; width:15%;">Price</>
                                            <td style="font-weight:bold; width:10%;">Tax</td>
                                            <td style="font-weight:bold; width:15%;">Total Price</th>
                                        </tr>
                                        @php
                                            $i = 0;
                                        @endphp
                                        @foreach ($proformalist as $item)
                                        <tr>
                                            <td>
                                                <b>{{  $i=$i+1; }}</b>
                                            </td>
                                            <td>
                                                <p class="font-weight-semibold mb-25">{{ $item->Name }}</p>
                                                <p class="text-muted text-nowrap">
                                                    {{ $item->Memo }}
                                                </p>
                                            </td>
                                            <td>
                                                {{ $item->uomname }}
                                            </td>
                                            <td>
                                                {{ $item->ConvertedQuantity }}
                                            </td>
                                            <td>
                                                {{ $item->UnitPrice }}
                                            </td>
                                            <td>
                                                {{ $item->TaxAmount }}
                                            </td>
                                            <td>
                                                {{ $item->TotalPrice }}
                                            </td>  
                                        </tr>
                                        <tr>
                                            <td colspan="7"><hr class="my-2"/></td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="7" style="height: 25px;"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3">
                                                <table>
                                                    <tr>
                                                        <td><span class="font-weight-bold"><strong>Mode of Payment</strong></span></td>
                                                        <td> <span class="ml-75">Cash/Cheque</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="font-weight-bold"><strong>Delivery Time</strong></span></td>
                                                        <td> <span class="ml-75">{{ $proforma->deliveryTime }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="font-weight-bold"><strong>Price Validity</strong></span></td>
                                                        <td><span class="ml-75">{{ $proforma->priceValidity }}  days Expired on {{ $proforma->expireDate }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        @if($proforma->warranty!=null)
                                                            <td><span class="font-weight-bold"><strong>Warranty:</strong></span></td>
                                                            <td> <span class="ml-75">{{ $proforma->warranty }}</span></td>
                                                        @endif
                                                    </tr>
                                                </table>    
                                            </td>
                                            <td colspan="3">
                                                <table style="width:100%;">
                                                    <tr>
                                                        <td style="text-align: right;width:80%;"><span class="font-weight-bold"><strong>Subtotal:</strong></span></td>
                                                        <td style="text-align: right;width:20%;">{{ $proforma->SubTotal }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right;"><span class="font-weight-bold"><strong>Tax:</strong></span></td>
                                                        <td style="text-align: right;"> <span class="ml-75">{{ $proforma->Tax }}</span></td>
                                                    </tr>
                                                   
                                                    <tr>
                                                        <td style="text-align: right;"><span class="font-weight-bold"><strong>Grand Total:</strong></span></td>
                                                        <td style="text-align: right;"><span class="ml-75">{{ $proforma->GrandTotal }}</span></td>
                                                    </tr>
                                                    @if ($proforma->WitholdAmount>0)
                                                    <tr>
                                                        <td style="text-align: right;"><span class="font-weight-bold"><strong>WithHold(2%):</strong></span></td>
                                                        <td style="text-align: right;"><span class="ml-75">{{ $proforma->WitholdAmount }}</span></td>
                                                    </tr> 
                                                    @endif
                                                    @if ($proforma->Vat>0)
                                                    <tr>
                                                        <td style="text-align: right;"><span class="font-weight-bold"><strong>Vat({{ $proforma->VatType }}%):</strong></span></td>
                                                        <td style="text-align: right;"><span class="ml-75">{{ $proforma->Vat }}</span></td>
                                                    </tr> 
                                                    @endif
                                                    @if ($proforma->NetPay>0)
                                                    <tr>
                                                        <td style="text-align: right;"><span class="font-weight-bold"><strong>Net Pay:</strong></span></td>
                                                        <td style="text-align: right;"><span class="ml-75">{{ $proforma->NetPay }}</span></td>
                                                    </tr>  
                                                    @endif
                                                </table>    
                                            </td>
                                        </tr>
                                       
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td colspan="2"><hr class="my-2"/></td>
                                        </tr>
                                        <tr>
                                            <td style="width: 5%;">
                                                <span class="font-weight-bold"><strong>Note</strong></span>
                                            </td>
                                            <td style="width: 90%;">
                                                <span> ✓ If you are paying by cheque, please use <strong>{{ $checkname }} </strong> as pay.</span>  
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
                                </td>
                            </tr>
                        </table>   
                    </div>
                </div>
                <div>      
                </div>

                <hr class="my-2" />
                <div class="row">
                    <div class="col-12">
                        
                        <p class="card-text mb-0" style="text-align: center;">
                            <span class="font-weight-bold" ></span> <span class="ml-75"><strong>Thank you for giving us this chance! </strong></span> 
                            </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END: Content-->
@php
 $script='';
    $script .= file_get_contents('app-assets/vendors/js/vendors.min.js');
  
@endphp

<script>
    $(window).on('load', function() {
        if (feather) {
            feather.replace({
                width: 14,
                height: 14
            });
        }
    })
</script>
</body>
</html>