<html>
<head>
    <style>
        @page {
            header: html_myheader;
            footer: html_myfooter;
            margin-top: 30mm;
            margin-bottom: 20mm;
            margin-left: 0;
            margin-right: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin-left: 15mm;
            margin-right: 15mm;
        }

        .bordertables { border: 1px solid black; border-collapse: collapse; width: 100%; }
        .bordertables td, .bordertables th { border: 1px solid black; padding: 6px; }
        .bg-light { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .bold { font-weight: bold; }
    </style>
</head>

<body>
    <htmlpageheader name="myheader">
        <table style="width: 100%; border-bottom: 2px solid #c9a75c; padding-bottom: 6px; margin: 0 15mm;">
            <tr>
                <td style="width: 60px; vertical-align: middle;">
                    <img src="{{ public_path('image/rome_beauty_spa_logo_flat.png') }}" style="width: 50px; height: 50px;">
                </td>
                <td style="vertical-align: middle; padding-left: 10px;">
                    <div style="font-size: 20px; font-weight: bold; color: #333333;">Rome Beauty Spa</div>
                    <div style="font-size: 11px; font-style: italic; color: #888888;">Where elegance meets serenity</div>
                </td>
            </tr>
        </table>
    </htmlpageheader>

    <htmlpagefooter name="myfooter">
        <table style="width: 100%; border-top: 1px solid #c9a75c; padding-top: 4px; margin: 0 15mm;">
            <tr>
                <td style="text-align: center; font-size: 9px; color: #666666;">
                    British Embassy, Addis Ababa, Ethiopia &nbsp;|&nbsp;
                    +251 911 80 77 69, +251 977 69 77 69, +251 116 67 42 02 &nbsp;|&nbsp;
                    romebeautyspa.com
                </td>
            </tr>
        </table>
    </htmlpagefooter>

    <sethtmlpagefooter name="myfooter" value="on" />

    <table style="text-align: right; margin-top: 10px; width: 100%;">
        <tr>
            <td style="width: 75%;">Date:</td>
            <td class="bold">{{ now()->format('d M, Y') }}</td>
        </tr>
        <tr>
            <td>Package No.:</td>
            <td class="bold">{{ $details['tp_number'] }}</td>
        </tr>
    </table>

    <div style="text-align:center; font-size: 1.5rem; margin: 20px 0;">
        <b><u>Treatment Package</u></b>
    </div>

    <table style="width: 100%;">
        <tr>
            <td style="width: 48%; vertical-align: top;">
                <table class="bordertables">
                    <tr><td colspan="2" class="bg-light">Booking Information</td></tr>
                    <tr><td>Booking #</td><td class="bold">{{ $details['booking_code'] }}</td></tr>
                    <tr><td>Client</td><td class="bold">{{ $details['client_name'] }}</td></tr>
                    <tr><td>Client Phone</td><td class="bold">{{ $details['client_phone'] }}</td></tr>
                    <tr><td>Service Type</td><td class="bold">{{ $details['type_label'] }}</td></tr>
                    <tr><td>Category</td><td class="bold">{{ $details['category_name'] }}</td></tr>
                    <tr><td>Service</td><td class="bold">{{ $details['service_name'] }}</td></tr>
                    <tr><td>Therapist</td><td class="bold">{{ $details['therapist_name'] }}</td></tr>
                    <tr><td>Floor / Room</td><td class="bold">{{ $details['floor'] }} / {{ $details['room_name'] }}</td></tr>
                    <tr><td>Service Time</td><td class="bold">{{ $details['service_time'] }}</td></tr>
                </table>
            </td>
            <td style="width: 4%">&nbsp;</td>
            <td style="width: 48%; vertical-align: top;">
                <table class="bordertables">
                    <tr><td colspan="2" class="bg-light">Package Status Information</td></tr>
                    <tr><td>Status</td><td class="bold">{{ ucwords(str_replace('_', ' ', $details['status'])) }}</td></tr>
                    <tr><td>Requested By</td><td class="bold">{{ $details['requested_by'] }}</td></tr>
                    <tr><td>Requested Date</td><td class="bold">{{ $details['requested_at'] }}</td></tr>
                    <tr><td>Issued By</td><td class="bold">{{ $details['approved_by'] ?? 'N/A' }}</td></tr>
                    <tr><td>Issued Date</td><td class="bold">{{ $details['approved_at'] ?? 'N/A' }}</td></tr>
                    <tr><td>Received By</td><td class="bold">{{ $details['received_by'] ?? 'N/A' }}</td></tr>
                    <tr><td>Received Date</td><td class="bold">{{ $details['received_at'] ?? 'N/A' }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="bordertables" style="margin-top: 20px;">
        <thead>
            <tr style="background-color: #EEEEEE;">
                <th style="width: 5%;">#</th>
                <th style="width: 15%;">Item Code</th>
                <th style="width: 30%;">Item Name</th>
                <th style="width: 15%;">Requested Qty</th>
                <th style="width: 15%;">Issued Qty</th>
                @if (collect($details['items'])->contains(fn ($item) => ($item['qty_returned'] ?? null) !== null && (float) $item['qty_returned'] > 0))
                    <th style="width: 15%;">Qty Returned</th>
                @endif
                <th style="width: 10%;">UOM</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details['items'] as $key => $item)
            <tr>
                <td style="text-align: center;">{{ $key + 1 }}</td>
                <td>{{ $item['code'] }}</td>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: center;">{{ $item['qty_requested'] }}</td>
                <td style="text-align: center;">{{ $item['qty_issued'] ?? 'N/A' }}</td>
                @if (collect($details['items'])->contains(fn ($i) => ($i['qty_returned'] ?? null) !== null && (float) $i['qty_returned'] > 0))
                    <td style="text-align: center;">{{ ($item['qty_returned'] ?? null) !== null && (float) $item['qty_returned'] > 0 ? $item['qty_returned'] : 'N/A' }}</td>
                @endif
                <td style="text-align: center;">{{ $item['unit'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 30px;">
        <tr>
            <td style="width: 40%; vertical-align: top;">
                <div style="margin-bottom: 10px;">
                    <b><u>Receiver's Signature</u></b>
                </div>
                @if (!empty($details['received_signature']))
                    <img src="{{ $details['received_signature'] }}" style="max-width: 220px; max-height: 90px;">
                @else
                    <div style="border-bottom: 1px solid black; width: 220px; height: 60px;"></div>
                @endif
                <table style="width: 100%; line-height: 1.6; margin-top: 6px;">
                    <tr>
                        <td style="width: 25%;">Name:</td>
                        <td><u><b>{{ $details['received_by'] ?? 'N/A' }}</b></u></td>
                    </tr>
                    <tr>
                        <td>Date:</td>
                        <td><u><b>{{ $details['received_at'] ?? 'N/A' }}</b></u></td>
                    </tr>
                </table>
            </td>
            <td style="width: 60%;"></td>
        </tr>
    </table>
</body>
</html>
