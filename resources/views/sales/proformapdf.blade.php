<html>
<head>
<style>
body {font-family: sans-serif;
	font-size: 10pt;
}
p {	margin: 0pt; }
table.items {
	border: 0.1mm solid #000000;
}
td { vertical-align: top; }
.items td {
	border-left: 0.1mm solid #000000;
	border-right: 0.1mm solid #000000;
}
table thead td { 
    background-color: #EEEEEE;
	text-align: center;
	border: 0.1mm solid #000000;
}
.items td.blanktotal {
	background-color: #EEEEEE;
	border: 0.1mm solid #000000;
	background-color: #FFFFFF;
	border: 0mm none #000000;
	border-top: 0.1mm solid #000000;
	border-right: 0.1mm solid #000000;
}
.items td.totals {
	text-align: right;
	border: 0.1mm solid #000000;
}
.items td.cost {
	text-align: "." center;
    border: 1px solid black;
}

.headerTable
{
    border-bottom: 1px solid black;
    margin-top:-30px;
}
.headerTitles
{
    text-align:center;
    font-size:1.7rem;
}
.doctitle
{
    font-size:1.5rem;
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
                    <td style="width: 10%;"><b>TIN. </b></td>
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
                    <td colspan="2">{{$compInfo->OfficePhone}}</td>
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
            <td><b>Distribution: </b>1st Copy For Customer, 2nd Copy Back Office,</td>
            <td style="text-align: right;">Page {PAGENO} of {nb}</td>
        </tr>
    </table>
</div>
</htmlpagefooter>
<sethtmlpageheader name="myheader" value="on" show-this-page="1"/>
<sethtmlpagefooter name="myfooter" value="on" />
<div style="text-align: center" class="doctitle">
    <b><u>Proforma Invoice</u></b>
</div>
@foreach ($proforma as $proforma)
@endforeach
<table width="100%">
    <tr>
        <td style="width: 72%;">
            <table style="width: 100%;" cellspacing="0">
                <tbody>
                    <tr>
                        <td style="width: 25%;"><b>Proforma To</b></td>
                        <td style="width: 75%;">{{ $proforma->Name }}</td>
                    </tr>
                    <tr>
                        <td><b>TIN</b></td>
                        <td>{{ $proforma->TinNumber }}</td>
                    </tr>
                </tbody>
            </table>
        </td>
        <td style="width: 28%;">
            <table style="width: 100%" cellspacing="0">
                <tbody>
                    <tr>
                        <td><b>Shop:</b></td>
                        <td>{{  $proforma->storename }}</td>
                    </tr>
                    <tr>
                        <td><b>Date:</b></td>
                        <td>{{ $proforma->CreatedDate}}</td>
                    </tr>
                    <tr>
                        <td><b>Proforma#:</b></td>
                        <td>{{ $proforma->DocumentNumber  }}</td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
<table width="100%">
    <tr>
    <td style="width: 40%;">
        <table style="width: 100%;" cellspacing="0" class="items">
            <tbody>
                
            </tbody>
        </table>
    </td>
    <td style="width: 32%;" >
        <table style="width: 100%;" cellspacing="0" class="items">
        </table>
    </td>
    <td style="width: 28%;">
        <table style="width: 100%" class="items" cellspacing="0">
            <tbody>
            </tbody>
        </table>
    </td>
</tr>
</table>
<br/>
<table class="items" width="100%" style="font-size: 9pt; border-collapse: collapse; " cellpadding="8">
    <thead>
        <tr>
            <td width="5%"><b>#</b></td>
            <td width="32%"><b>Item Name</b></td>
            <td width="7%"><b>QTY</b></td>
            <td width="14%"><b>Unit Price</b></td>
            <td width="14%"><b>Before Tax</b></td>
            <td width="14%"><b>Tax</b></td>
            <td width="14%"><b>Total</b></td>
        </tr>
    </thead>
<tbody>
    <!-- ITEMS HERE -->
    @foreach ($proformalist as $item)
    <tr>
        <td class="blanktotal">{{ ++$count }}</td>   
        <td class="blanktotal"><p class="font-weight-semibold mb-25"><b>{{ $item->Name }}</b></p><p class="text-muted text-nowrap"> {{ $item->Memo }}</p></td>
        <td class="blanktotal"> {{ $item->Quantity }}</td>
        <td class="blanktotal">{{ $item->UnitPrice }}</td>
        <td class="blanktotal">{{ $item->BeforeTaxPrice }}</td>
        <td class="blanktotal">{{ $item->TaxAmount }}</td>
        <td class="blanktotal">{{ $item->TotalPrice }}</td>
    </tr>
    @endforeach
    @if($proforma->NetPay>0)
    <tr>
        <td class="totals" colspan="5" rowspan="6" style="border-left-color: #FFFFFF; border-bottom-color:#FFFFFF; text-align:left">
        
        </td>
        <td class="totals"><b>Total</b></td>
        <td class="totals cost"><b>{{number_format($proforma->SubTotal,2)}}</b></td> 
    </tr>
        <tr>
            <td class="totals"><b>Tax 15%</b></td>
            <td class="totals cost"><b>{{number_format($proforma->Tax,2)}}</b></td>
        </tr>
        <tr>
            <td class="totals"><b>Grand Total</b></td>
            <td class="totals cost"><b>{{number_format($proforma->GrandTotal,2)}}</b></td>
        </tr>
        @if ($proforma->Vat>0)
            <tr>
                <td class="totals"><b>VAT {{ $vat }}%</b></td>
                <td class="totals cost"><b>{{number_format($proforma->Vat,2)}}</b></td>
            </tr>
        @endif
        @if ($proforma->WitholdAmount>0)
            <tr>
                <td class="totals"><b>Withold {{ $withold }}%</b></td>
                <td class="totals cost"><b>{{number_format($proforma->WitholdAmount,2)}}</b></td>
            </tr>
        @endif
        <tr>
            <td class="totals"><b>Net Pay</b></td>
            <td class="totals cost"><b>{{number_format($proforma->NetPay,2)}}</b></td>
        </tr>
    @else
        <tr>
            <td class="totals" colspan="5" rowspan="4" style="border-left-color: #FFFFFF; border-bottom-color:#FFFFFF; text-align:left"> 
                <table>
                    <tr>
                        
                    </tr>
                </table>
            </td>
            <td class="totals"><b>Total</b></td>
            <td class="totals cost"><b>{{number_format($proforma->SubTotal,2)}}</b></td>
        </tr>
        <tr>
            <td class="totals"><b>Tax 15%</b></td>
            <td class="totals cost"><b>{{number_format($proforma->Tax,2)}}</b></td>
        </tr>
        <tr>
            <td class="totals"><b>Grand Total</b></td>
            <td class="totals cost"><b>{{number_format($proforma->GrandTotal,2)}}</b></td>
        </tr>
    @endif
    </tbody>
</table>
<table style="width: 100%">
    <tr>
        <td style="width: 100%">
            <table style="width: 100%">
                <tr>
                    <td colspan="6" class=""><b>Amount in Words: </b> <b>{{ $amountinword }}</b></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Mode of Payment: </b>{{ $string }}</td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Price Validity: </b>{{ $proforma->priceValidity }}  days Expired on {{ $oldexpireday }}</td>
                </tr>
                @if($proforma->deliveryTime!=null && $proforma->deliveryTime!="-")
                    <tr>
                        <td colspan="2" class=""><b>Delivery Time: </b>{{ $proforma->deliveryTime }}</td>
                    </tr>
                @endif
                @if($proforma->warranty!=null && $proforma->warranty!="-")
                    <tr>
                        <td colspan="2" class=""><b>Warranty: </b>{{ $proforma->warranty }}</td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="5">
            <table style="width: 100%;">
                <tr>
                    @if($proforma->otherInfo!='')
                    <td colspan="5">
                        <p class="card-text mb-0">  
                            <span class="font-weight-bold"><b>Other Information</b></span>
                        </p>
                    </td>
                    <tr>
                        <td colspan="5">
                            <span>{!! $proforma->otherInfo !!}</span>
                        </td>
                    </tr>
                    @endif
                </tr> 
                <tr>
                    <td>
                        <span><strong>Prepared By:</strong>{{ $proforma->Username }}</span>  
                    </td>
                    <td>
                        <span><strong>Date:</strong>{{ $proforma->CreatedDate }}</span>  
                    </td>
                    <td>
                        <span><strong>Sign:</strong>_________________</span>  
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
                        <span> ✓ {{ $proformanote }}</span>  
                    </td>
                </tr>   
                
                <tr>
                    <td></td>
                    <td>
                    <span> ✓ {{ $proformaothernote }}</span>
                    </td>    
                </tr>
            </table> 
        </td>
    </tr>
</table>
<script>
    $(document).ready(function () {
    });
</script>
</body>
</html>