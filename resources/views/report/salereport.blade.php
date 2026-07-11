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
        </tr>
        <tr>
            <td><b>Distribution: </b>1st Copy Backoffice, 2nd Copy Sales By, 3rd Copy Received By</td>
            <td style="text-align: right;">Page {PAGENO} of {nb}</td>
        </tr>
    </table>

</div>
</htmlpagefooter>
<sethtmlpageheader name="myheader" value="on" show-this-page="1"/>
<sethtmlpagefooter name="myfooter" value="on" />
<div style="text-align: center" class="doctitle">
    @if ($totalprice->PaymentType=="Cash")
    <b>Cash Sales Attachment</b>
    @else
    <b>Credit Sales Attachment</b>
    @endif
</div>
<table width="100%">
    <tr>
    <td style="width: 40%;">
        <table style="width: 100%;" cellspacing="0" class="items">
            <tbody>
                <tr>
                    <td class="blanktotal" colspan="2" style="text-align: center;"><b>Customer Information</b></td>
                </tr>
                <tr>
                    <td style="width: 25%;" class="blanktotal"><b>Category</b></td>
                    <td style="width: 75%;" class="blanktotal">{{$customerDetails->CustomerCategory}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>Name</b></td>
                    <td class="blanktotal">{{$customerDetails->Name}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>TIN No.</b></td>
                    <td class="blanktotal">{{$customerDetails->TinNumber}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>VAT No.</b></td>
                    <td class="blanktotal">{{$customerDetails->VatNumber}}</td>
                </tr>
            </tbody>
        </table>
    </td>
    <td style="width: 32%;" >
        <table style="width: 100%;" cellspacing="0" class="items">
            <tbody>
                <tr>
                    <td class="blanktotal" colspan="2" style="text-align: center;"><b>Invoice Information</b></td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>Pos</b></td>
                    <td class="blanktotal">{{$storename}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>Payment Type</b></td>
                    <td class="blanktotal">{{$totalprice->PaymentType}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>Voucher Type</b></td>
                    <td class="blanktotal">{{$totalprice->VoucherType}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>MRC</b></td>
                    <td class="blanktotal">{{$totalprice->CustomerMRC}}</td>
                </tr>
            </tbody>
        </table>
    </td>
    <td style="width: 28%;">
        <table style="width: 100%" class="items" cellspacing="0">
            <tbody>
                <tr>
                    <td class="blanktotal" colspan="2" style="text-align: center;"><b>Invoice Information</b></div></td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>Doc/Fs#</b></td>
                    <td class="blanktotal">{{$totalprice->VoucherNumber}}</td>
                </tr>
                <tr>
                    <td class="blanktotal"><b>Invoice/Ref.#</b></td>
                    <td class="blanktotal">{{ $totalprice->invoiceNo }}</td>
                </tr>
                <tr>
                    <td style="width: 42%;" class="blanktotal"><b>Invoice Date</b></td>
                    <td style="width: 58%;" class="blanktotal">{{$totalprice->CreatedDate}}</td>
                </tr>
                @if ($totalprice->WitholdSetle==1)
                <tr>
                    <td class="blanktotal"><b>Withold-Reciept#	</b></td>
                    <td class="blanktotal">{{$totalprice->witholdNumber}}</td>
                </tr>
                @endif
                
                @if ($totalprice->VatSetle==1)
                <tr>
                    <td class="blanktotal"><b>Vat-Reciept#</b></td>
                    <td class="blanktotal">{{$totalprice->vatNumber}}</td>
                </tr>
                @endif
                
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
<td width="15%"><b>Code</b></td>
<td width="30%"><b>Item Name</b></td>
<td width="10%"><b>QTY.</b></td>
<td width="10%"><b>Price</b></td>
<td width="15%"><b>Before Tax</b></td>
<td width="15%"><b>Tax</b></td>
<td width="15%"><b>Total</b></td>
</tr>
</thead>
<tbody>
<!-- ITEMS HERE -->
@foreach ($sale as $item)
<tr>
<td class="blanktotal">{{ ++$count }}</td>   
<td class="blanktotal">{{ $item->ItemCode }}</td>
<td class="blanktotal">{{ $item->ItemName }}</td>
<td class="blanktotal">{{ $item->Quantity }}</td>
<td class="blanktotal">{{ $item->UnitPrice }}</td>
<td class="blanktotal">{{ $item->BeforeTaxPrice }}</td>
<td class="blanktotal">{{ $item->TaxAmount }}</td>
<td class="blanktotal">{{ $item->TotalPrice }}</td>
</tr>
@endforeach

@if($totalprice->NetPay>0)
<tr>
    <td class="totals" colspan="6" rowspan="6" style="border-left-color: #FFFFFF; border-bottom-color:#FFFFFF; text-align:left"></td>
    <td class="totals"><b>Sub Total</b></td>
    <td class="totals cost"><b>{{$totalprice->SubTotal}}</b></td>
    </tr>
    <tr>
    <td class="totals"><b>Tax 15%</b></td>
    <td class="totals cost"><b>{{$totalprice->Tax}}</b></td>
    </tr>
    <tr>
    <td class="totals"><b>Grand Total</b></td>
    <td class="totals cost"><b>{{$totalprice->GrandTotal}}</b></td>
    </tr>
    @if ($totalprice->Vat>0)
        <tr>
            <td class="totals"><b>VAT {{ $customerDetails->VatType }}%</b></td>
            <td class="totals cost"><b>{{$totalprice->Vat}}</b></td>
        </tr>
    @endif
    @if ($totalprice->WitholdAmount>0)
        <tr>
        <td class="totals"><b>Withold {{ $customerDetails->Witholding }}%</b></td>
        <td class="totals cost"><b>{{$totalprice->WitholdAmount}}</b></td>
        </tr>
    @endif
    <tr>
    <td class="totals"><b>Net Pay</b></td>
    <td class="totals cost"><b>{{$totalprice->NetPay}}</b></td>
    </tr>
@else
<tr>
    <td class="totals" colspan="6" rowspan="3" style="border-left-color: #FFFFFF; border-bottom-color:#FFFFFF; text-align:left"></td>
    <td class="totals"><b>Sub Total</b></td>
    <td class="totals cost"><b>{{$totalprice->SubTotal}}</b></td>
    </tr>
    <tr>
    <td class="totals"><b>Tax 15%</b></td>
    <td class="totals cost"><b>{{$totalprice->Tax}}</b></td>
    </tr>
    <tr>
    <td class="totals"><b>Grand Total</b></td>
    <td class="totals cost"><b>{{$totalprice->GrandTotal}}</b></td>
    </tr>
@endif
<!-- END ITEMS HERE -->


</tbody>
</table>

<table style="width: 100%">
    <tr>
        <td colspan="3" style="width:100%;">
            @if( $totalprice->memo!='')
            <b>Note</b><br/>
            {{ $totalprice->memo }}
            @endif
        </td>
    </tr>
    <tr>
        <td style="width: 33%">
            <table style="width: 100%">
                <tr>
                    <td class="" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Prepared By</u></b></div></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Name: </b><u>{{$totalprice->Username}}</u></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Date: </b><u>{{$totalprice->CreatedDate}}</u></td>
                </tr>
                <tr>
                    <td colspan="2" class="bordertablessign"><b>Signature: </b>____________________</td>
                </tr>
            </table>
        </td>

        <td style="width: 33%">
            <table style="width: 100%">
                <tr>
                    <td class="headers" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Checked By</u></b></div></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Name: </b><u>{{$totalprice->CheckedBy}}</u></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Date: </b><u>{{$totalprice->CheckedDate}}</u></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Signature: </b>____________________</td>
                </tr>
            </table>
        </td>
        <td style="width: 33%">
            <table style="width: 100%">
                <tr>
                    <td class="headers" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Confirmed By</u></b></div></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Name: </b><u>{{$totalprice->ConfirmedBy}}</u></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Date: </b><u>{{$totalprice->ConfirmedDate}}</u></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Signature: </b>____________________</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="6">
            <table style="width: 100%">
                <tr>
                    <td class="headers" style="height:15px;" colspan="2"><div style="height:15px;"><b><u>Received By</u></b></div></td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Name: </b>_______________________</td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Date: </b>_______________________</td>
                </tr>
                <tr>
                    <td colspan="2" class=""><b>Signature: </b>____________________ I received the above goods/service in a good condition.</td>
                </tr>
            </table>
        </td>
    </tr>
    
</table>
<script>
    $(document).ready(function () {

    });
    function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }
</script>

</body>
</html>