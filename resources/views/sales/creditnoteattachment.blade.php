<html>
<head>
<style>
        body
        {
            margin:-35;
            padding:14;
        }
        h1,h2,h3,h4,h5,h6,p,span,div {
            font-family: Arial, Helvetica, sans-serif;
            font-size:14px;
            font-weight: normal;
        }
        th,td {
            font-family: Arial, Helvetica, sans-serif;
            font-size:12px;
        }
        table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 0px;
            border-spacing: 0;
            border-collapse: collapse;
            background-color: transparent;
            margin-left: 0%;
            table-layout:fixed;
        }
        thead  {
            text-align: left;
            display: table-header-group;
            vertical-align: middle;
        }
        th, td  {
            padding: 6px;
        }
        .headers
        {
            text-align:center;
        }

        .bordertables
        {
            border: 1px solid black;
        }
        .bordertableswhite
        {
            border: 1px solid white;
            color:white;
        }
        .bordertablessign
        {
            border: 1px solid white;
        }
        .fontprop
        {
            font-size: 12px;
        }
        .headerHeight
        {
            height: 100px;
        }
        table thead th {
            background-color: #EEEEEE;
            text-align: center;
            border: 0.1mm solid #000000;
        }
        .headerTable
        {
            border-bottom: 1px solid black;
            margin-top:-10px;
        }
        .doctitle
        {
            font-size:1.5rem;
        }
        .headerTitles
        {
            text-align:center;
            font-size:1.7rem;
        }
        table td img {
            display: inline-block;
            float: left;
            width: 100%;
            height: 120px;
            table-layout: fixed;
        }

</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
</head>
<body>
<htmlpageheader name="myheader">
<table>
    <tr>
        <td colspan="3">
            <table class="headerTable">
                <tr>
                    <td colspan="6" class="headerTitles" style="text-align: center;"><b>{{$compInfo->Name}}</b></td>
                    <td rowspan="4"></td>
                </tr>
                <tr>
                    <td style="width: 10%;"><b>TIN No. </b></td>
                    <td style="width: 40%;" colspan="2">{{$compInfo->TIN}}</td>
                    <td style="width: 12%;"><b>Address: </b></td>
                    <td style="width: 38%;" colspan="2">{{$compInfo->Address}} </td>
                </tr>
                <tr>
                    <td><b>VAT No: </b></td>
                    <td colspan="2">{{$compInfo->VATReg}} </td>
                    <td><b>Email: </b></td>
                    <td colspan="2"> {{$compInfo->Email}}</td>
                </tr>
                <tr>
                    <td><b>Phone:</b></td>
                    <td colspan="2">{{$compInfo->Phone}},{{$compInfo->OfficePhone}}</td>
                    <td><b>Website. </b></td>
                    <td colspan="2">{{$compInfo->Website}}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</htmlpageheader>
<htmlpagefooter name="myfooter">
<div style="border-top: 1px solid #000000; font-size: 9pt;padding-top: 3mm; ">
    <table style="width: 100%">
        <tr>
            <td colspan="2"><b>Printed on: </b>{{$due_date}}
        </td>
        <td style="text-align: right;">Page {PAGENO} of {nb}</td>
        </tr>
    </table>

</div>
</htmlpagefooter>
<sethtmlpageheader name="myheader" value="on" show-this-page="1"/>
<sethtmlpagefooter name="myfooter" value="on" />
<table>
    <tr>
        <td colspan="2" class="headers doctitle"><b>Credit Note</b></td>
    </tr>
    <tr>
                <td style="width: 33%;">
                    <table style="width: 100%;" class="">
                        <tbody>
                            <tr class="headerHeight">
                                <td class="bordertables" style="height:20px; text-align: center; vertical-align: middle;" colspan="2">
                                    <div style="height:20px;"><b>Supplier Information</b></div>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;" class="bordertables"><b>Category:</b></td>
                                <td style="width: 75%;" class="bordertables">{{ $customer->CustomerCategory }}</td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>Name:</b></td>
                                <td class="bordertables">{{ $customer->Name }}</td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>TIN:</b></td>
                                <td class="bordertables">{{ $customer->TinNumber }}</td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>VAT No.:</b></td>
                                <td class="bordertables">{{ $customer->VatNumber }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
                <td style="width: 67%;">
                    <table style="width: 100%;" class="">
                            <tr class="headerHeight">
                                <td class="bordertables" style="height:20px; text-align: center; vertical-align: middle;" colspan="2">
                                    <div style="height:20px;"><b>Credit Note Information</b></div>
                                </td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>Credit Note#:</b></td>
                                <td class="bordertables">{{ $totalprice->docno }}</td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>Prepare Date:</b></td>
                                <td class="bordertables">{{ $totalprice->preparedate }}</td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>Valid Days:</b></td>
                                <td class="bordertables">{{ $totalprice->pricevalidity }} days</td>
                            </tr>
                            <tr>
                                <td class="bordertables"><b>Due Date:</b></td>
                                <td class="bordertables">{{ $totalprice->expiredate }}</td>
                            </tr>
                    </table>
                </td>
            </tr>
</table>
<br/>
        <table class="items" width="100%" style="font-size: 9pt; border-collapse: collapse; " cellpadding="8">
            <thead>
                <tr>
                    <td class="bordertables"><b>#</b></td>
                    <td class="bordertables"><b>Item Code</b></td>
                    <td class="bordertables"><b>Item Name</b></td>
                    <td class="bordertables"><b>Barcode</b></td>
                    <td class="bordertables"><b>UOM</b></td>
                    <td class="bordertables"><b>QTY.</b></td>
                    <td class="bordertables"><b>Unit Price</b></td>
                    <td class="bordertables"><b>Total</b></td>
                </tr>
            </thead>
            <tbody>
                @php
                    $numofbag=0;
                    $ttprice=0;
                    $tt=0;
                @endphp
            <!-- ITEMS HERE -->
            @foreach ($itemlist as $item)
            <tr>
                <td style="text-align: center" class="bordertables">{{ ++$count }}</td>
                <td style="text-align: center" class="bordertables">{{ $item->Code }}</td>
                <td style="text-align: center" class="bordertables">{{ $item->Name }}</td>
                <td style="text-align: center" class="bordertables">{{ $item->SKUNumber }}</td>
                <td style="text-align: center" class="bordertables">{{ $item->uomname }}</td>
                <td style="text-align: center" class="bordertables">{{ $item->quantity }}</td>
                <td style="text-align: center" class="bordertables">{{ number_format($item->unit_price,2) }}</td>
                <td style="text-align: center" class="bordertables">{{ number_format($item->Total,2) }}</td>
            </tr>
                {{$numofbag+=$item->quantity}}
                {{$tt+=$item->unit_price}}
                {{$ttprice+=$item->Total}}
            @endforeach
            <tr>
                <td style="text-align: right;" colspan="5" class="bordertables">Total</td>
                <td class="bordertables"><b>{{ number_format($numofbag,2) }}</b></td>
                <td class="bordertables"><b>{{ number_format($tt,2) }}</b></td>
                <td class="bordertables"><b>{{ number_format($ttprice,2) }}</b></td>
            </tr>
                <tr>
                    <td class="totals" colspan="6" rowspan="6" style="border-left-color: #FFFFFF; border-bottom-color:#FFFFFF; text-align:left"><br><b><u>Amount in words:</u></b> {{ $amountinword }}</td>
                    <td class="bordertables"><b>Sub Total</b></td>
                    <td class="bordertables">{{ number_format($totalprice->subtotal,2) }}</td>
                </tr>
                @if ($totalprice->istaxable==1)
                    <tr>
                        <td class="bordertables"><b>Tax</b></td>
                        <td class="bordertables">{{number_format($totalprice->tax,2)}}</td>
                    </tr>
                <tr>
                    <td class="bordertables"><b>Grand Total</b></td>
                    <td class="bordertables">{{number_format($totalprice->grandtotal,2)}}</td>
                </tr>
                @endif
                @if($totalprice->withold > 0 || $totalprice->vat > 0)
                    <!-- Show Withholding if amount > 0 -->
                    @if($totalprice->withold > 0)
                    <tr>
                        <td class="bordertables"><b>Withold 2%</b></td>
                        <td class="bordertables">{{ number_format($totalprice->withold, 2) }}</td>
                    </tr>
                    @endif
                    <!-- Show VAT if amount > 0 -->
                    @if($totalprice->vat > 0)
                    <tr>
                        <td class="bordertables"><b>VAT ({{ $customer->VatType }})%</b></td>
                        <td class="bordertables">{{ number_format($totalprice->vat, 2) }}</td>
                    </tr>
                    @endif
                    <!-- Show Net Pay if either tax exists -->
                    <tr>
                        <td class="bordertables"><b>Net Pay</b></td>
                        <td class="bordertables">{{ number_format($totalprice->netpay, 2) }}</td>
                    </tr>
                @endif
            <!-- END ITEMS HERE -->
            </tbody>
        </table>
    <table style="width: 100%">
        <tr>
            <td style="width: 33%">
                <table style="width: 100%">
                    <tr>
                        <td class="" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Prepared By</u></b></div></td>
                    </tr>
                    <tr>
                        <td colspan="2" class=""><b>Name: </b><u>{{ $createdby }}</u></td>
                    </tr>
                    @if(isset($actions->get('Created')?->first()?->time))
                    <tr>
                        <td colspan="2"><b>Date: </b><u>{{ $actions->get('Created')->first()->time }}</u></td>
                    </tr>
                    @endif
                </table>
            </td>
            <td style="width: 33%">
                <table style="width: 100%">
                    <tr>
                        <td class="" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Verify By</u></b></div></td>
                    </tr>
                    <tr>
                        <td colspan="2" class=""><b>Name: </b><u>{{ $verifiedby }}</u></td>
                    </tr>
                    @if(isset($actions->get('Verified')?->first()?->time))
                    <tr>
                        <td colspan="2"><b>Date: </b><u>{{ $actions->get('Verified')->first()->time }}</u></td>
                    </tr>
                    @endif
                </table>
            </td>
            <td style="width: 33%">
                <table style="width: 100%">
                    <tr>
                        <td class="" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Approved By</u></b></div></td>
                    </tr>
                    <tr>
                        <td colspan="2" class=""><b>Name: </b><u>{{ $approvedby }}</u></td>
                    </tr>
                    @if(isset($actions->get('Approved')?->first()?->time))
                    <tr>
                        <td colspan="2"><b>Date: </b><u>{{ $actions->get('Approved')->first()->time }}</u></td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>
</body>
</html>