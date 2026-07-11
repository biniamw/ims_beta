<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lab Request - {{ $labRequest->id }}</title>
    <style>
        @page {
            header: page-header;
            footer: page-footer;
            margin-left: 0;
            margin-right: 0;
            margin-top: 45mm;
            margin-bottom: 25mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9px;
            color: #111111;
            line-height: 1.2;
        }

        .header-wrap {
            width: 100%;
            position: relative;
            display: block;
            margin-bottom: 5px;
        }
        .full-width-img {
            width: 100%;
            height: auto;
            display: block;
        }
        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 13px;
            color: #000000;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 3px;
            width: 100%;
        }

        /* Top Bar Meta Information (Date & Lab No) */
        .top-bar-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .top-bar-meta td {
            font-size: 10px;
            padding: 2px 0;
        }
        .bold {
            font-weight: bold;
            color: #000000;
        }

        /* Robust Side-by-Side Outer Layout Table Styling */
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-top: 2px;
            margin-bottom: 10px;
        }
        .layout-td {
            width: 50%;
            vertical-align: top;
            border: none;
        }

        /* Patient Info & Appointment Info Tables */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #111111;
        }
        .meta-table .table-header {
            background-color: #eaeaea;
            color: #000000;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            padding: 5px;
            border: 1px solid #111111;
            text-transform: uppercase;
        }
        .meta-table td {
            padding: 4px 6px;
            font-size: 9.5px;
            border: 1px solid #111111;
            vertical-align: middle;
        }
        .meta-label {
           
            color: #000000;
            width: 35%;
            text-align: left;
        }
        .meta-value {
            font-weight: bold;
            color: #000000;
            width: 65%;
            text-align: left;
        }

        /* Grid Structural Settings */
        .grid-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            table-layout: fixed;
        }
        .grid-column-td {
            width: 25%;
            vertical-align: top;
            padding: 0 6px 0 0;
        }

        .category-header {
            background-color: #5bc0de;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: bold;
            text-align: center;
            padding: 2px;
            text-transform: uppercase;
            margin-top: 5px;
            margin-bottom: 3px;
        }

        .investigation-row {
            padding-bottom: 3px;
            font-size: 8.5px;
            color: #000000;
            white-space: nowrap;
        }

        /* Vector Ticks */
        .icon-indicator {
            display: inline-block;
            vertical-align: middle;
            width: 10px;
            height: 10px;
            margin-right: 3px;
        }
        .fa-svg-tick {
            width: 9px;
            height: 9px;
            fill: #2e7d32;
        }
        .empty-space {
            display: inline-block;
            width: 9px;
            height: 9px;
        }

        .item-text-node {
            display: inline-block;
            vertical-align: middle;
        }
        .item-name-checked {
            font-weight: bold;
            color: #000000;
        }
        .item-name-unchecked {
            font-weight: normal;
            color: #333333;
        }

        .unit-badge {
            font-size: 7.5px;
            color: #c62828;
            font-weight: bold;
            border-bottom: 1px solid #888888;
            padding: 0 1px;
            margin-left: 2px;
        }

        /* Lower Memo Section Configuration */
        .memos-section {
            margin-top: 10px;
            border-top: 1px solid #444444;
            padding-top: 6px;
        }
        .memo-box-table {
            width: 100%;
            border-collapse: collapse;
        }
        .memo-box-td {
            width: 33.33%;
            vertical-align: top;
            padding-right: 8px;
        }
        .memo-title {
            font-size: 9px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 3px;
            border-bottom: 1px solid #444444;
            padding-bottom: 1px;
            text-transform: uppercase;
        }
        .memo-text {
            font-size: 8.5px;
            color: #222222;
            line-height: 1.2;
            padding-top: 2px;
        }

        .drug-alert {
            background-color: #fffde7;
            border: 1px solid #fff59d;
            padding: 4px;
            margin-top: 8px;
            font-size: 8px;
        }

        .sign-off-section {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }
    </style>
</head>
<body>

    <htmlpageheader name="page-header">
        <div class="header-wrap">
             <img src="../../../image/header1.PNG" class="full-width-img">
            <div class="form-title">Lab Request Form</div>
        </div>
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
        <div class="footer-wrap">
            <img src="../../../image/footer1.PNG" class="full-width-img">
        </div>
    </htmlpagefooter>

    <table class="top-bar-meta">
        <tr>
            <td style="width: 80%; text-align: right; padding-right: 8px;">Date:</td>
            <td class="bold" style="width: 20%; text-align: left;">{{ $labRequest->created_at ? $labRequest->created_at->format('d M, Y') : 'N/A' }}</td>
        </tr>
        <tr>
            <td style="text-align: right; padding-right: 8px;">Laboratory No.:</td>
            <td class="bold" style="text-align: left;">{{ $labRequest->labno ?? 'N/A' }}</td>
        </tr>
    </table>

    <table class="layout-table">
        <tr>
            <td class="layout-td" style="padding-right: 10px;">
                <table class="meta-table">
                    <thead>
                        <tr>
                            <th colspan="2" class="table-header">Patient Information</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="meta-label">DRN</td>
                            <td class="meta-value"><strong>{{ $labRequest->appointment->patient->drn_no ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Patient ID</td>
                            <td class="meta-value"><strong>{{ $labRequest->appointment->patient->patient_id ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="meta-label">Name</td>
                            <td class="meta-value">
                                <strong>
                                    @if($labRequest->appointment && $labRequest->appointment->patient)
                                        {{ trim(implode(' ', array_filter([
                                            $labRequest->appointment->patient->first_name,
                                            $labRequest->appointment->patient->middle_name,
                                            $labRequest->appointment->patient->last_name
                                        ]))) ?: 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="meta-label">Age / Sex</td>
                            <td class="meta-value">
                                {{ $labRequest->appointment->patient->age ?? 'N/A' }} /
                                {{ config('dn_options.gender')[$labRequest->appointment->patient->gender] ?? 'N/A' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="meta-label">Phone</td>
                            <td class="meta-value">
                                {{ trim(implode(' / ', array_filter([
                                    $labRequest->appointment->patient->phone_no1,
                                    $labRequest->appointment->patient->phone_no2
                                ]))) ?: 'N/A' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>

            <td class="layout-td" style="padding-left: 10px;">
                <table class="meta-table">
                    <thead>
                        <tr>
                            <th colspan="2" class="table-header">Appointment Information</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="meta-label">Case No</td>
                            <td class="meta-value">{{ $labRequest->appointment->dentalcases->first()->case_no ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Appointment No.</td>
                            <td class="meta-value">{{ $labRequest->appointment->appointment_no ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Appointment Mode</td>
                            <td class="meta-value">{{ $labRequest->appointment->mode_text ?? 'Walk-in' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Appointment Type</td>
                            <td class="meta-value">{{ $labRequest->appointment->type_text ?? 'Treatment' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Date</td>
                            <td class="meta-value">{{ $labRequest->created_at ? $labRequest->created_at->format('Y-m-d') : 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    @php
        $orderedItemsIds = $labRequest->details->pluck('investigation_id')->map(fn($id) => (int)$id)->toArray();
        $flatItems = [];
        foreach($orderedSchema as $category) {
            if($category->investigations->count() > 0) {
                $flatItems[] = ['type' => 'header', 'name' => $category->name];
                foreach($category->investigations as $investigation) {
                    $flatItems[] = ['type' => 'item', 'data' => $investigation];
                }
            }
        }

        $totalRenderElements = count($flatItems);
        $elementsPerColumn = ceil($totalRenderElements / 4);
        $chunks = array_chunk($flatItems, $elementsPerColumn > 0 ? $elementsPerColumn : 1);
    @endphp

    <table class="grid-container">
        <tr>
            @for ($i = 0; $i < 4; $i++)
                @php $columnElements = $chunks[$i] ?? []; @endphp
                <td class="grid-column-td">
                    @foreach($columnElements as $element)
                        @if($element['type'] === 'header')
                            <div class="category-header">{{ $element['name'] }}</div>
                        @else
                            @php
                                $item = $element['data'];
                                $isOrdered = in_array((int)$item->id, $orderedItemsIds);
                            @endphp
                            <div class="investigation-row">
                                <span class="icon-indicator">
                                    @if($isOrdered)
                                        <svg class="fa-svg-tick" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/>
                                        </svg>
                                    @else
                                        <span class="empty-space"></span>
                                    @endif
                                </span>
                                <span class="item-text-node {{ $isOrdered ? 'item-name-checked' : 'item-name-unchecked' }}">
                                    {{ $item->name }}
                                </span>
                                @if($isOrdered && $item->input_type === 'checkbox_with_text' && isset($labRequest->custom_values[$item->id]))
                                    <span class="unit-badge">{{ $labRequest->custom_values[$item->id] }} Units</span>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </td>
            @endfor
        </tr>
    </table>

    <div class="memos-section">
        <table class="memo-box-table">
            <tr>
                <td class="memo-box-td">
                    <div class="memo-title">HISTOPATHOLOGY</div>
                    <div class="memo-text">
                        {{ $labRequest->histopathology_notes ?: '____________________________________________________' }}
                    </div>
                </td>

                <td class="memo-box-td" style="padding-left: 8px;">
                    <div class="memo-title">MICROBIOLOGY</div>
                    <div class="memo-text">
                        {{ $labRequest->microbiology_notes ?: '____________________________________________________' }}
                    </div>
                </td>

                <td class="memo-box-td" style="padding-left: 8px;">
                    <div class="memo-title">OTHER / ADDITIONAL TESTS</div>
                    <div class="memo-text">
                        {{ $labRequest->external_other_notes ?: ($labRequest->other_notes ?: '____________________________________________________') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="sign-off-section">
        <tr>
            <td style="width: 45%; vertical-align: top;">
                <div style="margin-bottom: 6px;">
                    <b><u>Laboratory Clinician</u></b>
                </div>
                <table style="width: 100%; line-height: 1.5;">
                    <tr>
                        <td style="width: 25%; color: #333333;">Name:</td>
                        <td><u><b>{{ $labRequest->laboratorist->name ?? '____________________' }}</b></u></td>
                    </tr>
                    <tr>
                        <td style="color: #333333;">Date:</td>
                        <td><u><b>{{ $labRequest->updated_at ? $labRequest->updated_at->format('Y-m-d') : '____________________' }}</b></u></td>
                    </tr>
                </table>
            </td>
            <td style="width: 55%;"></td>
        </tr>
    </table>

    <div class="drug-alert">
        <strong>* Drug screen 10 include:</strong> COC, MOR, AM, THC, mAMP, BZO, PCP, BAR, MTD, MDMA
    </div>

</body>
</html>
