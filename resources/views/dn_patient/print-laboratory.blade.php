<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lab Request - {{ $labRequest->id }}</title>
    <style>
        @page {
            header: page-header;
            footer: page-footer;
            margin-left: 10mm;
            margin-right: 10mm;
            margin-top: 40mm;
            margin-bottom: 20mm;
        }

        /* Base Print Typography */
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 7.5pt;
            color: #111111;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }

        /* Prevent unwanted page breaks on core blocks */
        .avoid-break {
            page-break-inside: avoid;
        }

        /* Header & Footer Layout */
        .header-wrap {
            width: 100%;
            display: block;
            margin-bottom: 2mm;
        }
        .full-width-img {
            width: 100%;
            height: auto;
            display: block;
        }
        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            color: #000000;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 2mm;
            width: 100%;
        }

        /* Top Bar Meta (Date & Lab No) */
        .top-bar-meta {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 3mm;
        }
        .top-bar-meta td {
            font-size: 8pt;
            padding: 1px 0;
        }
        .bold {
            font-weight: bold;
            color: #000000;
        }

        /* Side-by-Side Outer Layout Table */
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 3mm;
            page-break-inside: avoid;
        }
        .layout-td {
            width: 50%;
            vertical-align: top;
        }

        /* Patient & Appointment Tables */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #222222;
        }
        .meta-table .table-header {
            background-color: #f0f0f0;
            color: #000000;
            text-align: center;
            font-weight: bold;
            font-size: 8pt;
            padding: 3px;
            border: 1px solid #222222;
            text-transform: uppercase;
        }
        .meta-table td {
            padding: 2.5px 4px;
            font-size: 7.5pt;
            border: 1px solid #222222;
            vertical-align: middle;
        }
        .meta-label {
            color: #222222;
            width: 38%;
            text-align: left;
        }
        .meta-value {
            font-weight: bold;
            color: #000000;
            width: 62%;
            text-align: left;
        }

        /* 3-Column Category Grid Structure */
        .category-grid-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 2mm;
        }
        .category-grid-col {
            width: 33.33%;
            vertical-align: top;
        }

        /* Category Section Block */
        .category-block {
            width: 100%;
            margin-bottom: 3mm;
            page-break-inside: avoid;
        }

        .category-header {
            background-color: #31708f;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-align: left;
            padding: 2px 4px;
            text-transform: uppercase;
            margin-bottom: 1.5mm;
        }

        .items-list-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .items-list-table td {
            padding: 1.5px 1px;
            border-bottom: 1px dashed #e0e0e0;
        }

        .investigation-row {
            font-size: 7pt;
            color: #000000;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Icons & Indicators */
        .icon-indicator {
            display: inline-block;
            vertical-align: middle;
            width: 7.5pt;
            height: 7.5pt;
            margin-right: 2px;
        }
        .fa-svg-tick {
            width: 7.5pt;
            height: 7.5pt;
            fill: #2e7d32;
        }
        .empty-space {
            display: inline-block;
            width: 7.5pt;
            height: 7.5pt;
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
            color: #444444;
        }

        .unit-badge {
            font-size: 6.5pt;
            color: #c62828;
            font-weight: bold;
            border-bottom: 1px solid #888888;
            padding: 0 1px;
            margin-left: 2px;
        }

        /* Memo Section */
        .memos-section {
            margin-top: 2mm;
            border-top: 1px solid #444444;
            padding-top: 2mm;
            page-break-inside: avoid;
        }
        .memo-box-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .memo-box-td {
            width: 33.33%;
            vertical-align: top;
        }
        .memo-title {
            font-size: 7.5pt;
            font-weight: bold;
            color: #000000;
            margin-bottom: 1mm;
            border-bottom: 1px solid #444444;
            padding-bottom: 1px;
            text-transform: uppercase;
        }
        .memo-text {
            font-size: 7pt;
            color: #222222;
            line-height: 1.15;
            word-wrap: break-word;
        }

        /* Sign-Off & Footer Notice */
        .sign-off-section {
            width: 100%;
            margin-top: 3mm;
            border-collapse: collapse;
            table-layout: fixed;
            page-break-inside: avoid;
        }

        .drug-alert {
            background-color: #fffde7;
            border: 1px solid #fff59d;
            padding: 2px 4px;
            margin-top: 2mm;
            font-size: 6.5pt;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <htmlpageheader name="page-header">
        <div class="header-wrap">
             <img src="../../../image/header1.PNG" class="full-width-img" alt="Header">
            <div class="form-title">Lab Request Form</div>
        </div>
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
        <div class="footer-wrap">
            <img src="../../../image/footer1.PNG" class="full-width-img" alt="Footer">
        </div>
    </htmlpagefooter>

    {{-- Top Bar Meta --}}
    <table class="top-bar-meta">
        <tr>
            <td style="width: 75%; text-align: right; padding-right: 6px;">Date:</td>
            <td class="bold" style="width: 25%; text-align: left;">{{ $labRequest->created_at ? $labRequest->created_at->format('d M, Y') : 'N/A' }}</td>
        </tr>
        <tr>
            <td style="text-align: right; padding-right: 6px;">Laboratory No.:</td>
            <td class="bold" style="text-align: left;">{{ $labRequest->labno ?? 'N/A' }}</td>
        </tr>
    </table>

    {{-- Patient & Appointment Meta Tables --}}
    <table class="layout-table">
        <tr>
            <td class="layout-td" style="padding-right: 3mm;">
                <table class="meta-table">
                    <thead>
                        <tr>
                            <th colspan="2" class="table-header">Patient Information</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="meta-label">DRN</td>
                            <td class="meta-value">{{ $labRequest->appointment->patient->drn_no ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Patient ID</td>
                            <td class="meta-value">{{ $labRequest->appointment->patient->patient_id ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Name</td>
                            <td class="meta-value">
                                @if($labRequest->appointment && $labRequest->appointment->patient)
                                    {{ trim(implode(' ', array_filter([
                                        $labRequest->appointment->patient->first_name,
                                        $labRequest->appointment->patient->middle_name,
                                        $labRequest->appointment->patient->last_name
                                    ]))) ?: 'N/A' }}
                                @else
                                    N/A
                                @endif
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

            <td class="layout-td" style="padding-left: 3mm;">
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
                            <td class="meta-label">Mode</td>
                            <td class="meta-value">{{ $labRequest->appointment->mode_text ?? 'Walk-in' }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Type</td>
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
        $schemaColumns = $orderedSchema->split(3);
    @endphp

    {{-- 3-Column Category Grid Layout --}}
    <table class="category-grid-table">
        <tr>
            @foreach($schemaColumns as $colIndex => $categoryColumn)
                <td class="category-grid-col" style="
                    {{ $colIndex === 0 ? 'padding-right: 2mm;' : '' }}
                    {{ $colIndex === 1 ? 'padding-left: 1mm; padding-right: 1mm;' : '' }}
                    {{ $colIndex === 2 ? 'padding-left: 2mm;' : '' }}
                ">
                    @foreach($categoryColumn as $category)
                        @if($category->investigations->count() > 0)
                            <div class="category-block">
                                <div class="category-header">{{ $category->name }}</div>

                                <table class="items-list-table">
                                    @foreach($category->investigations as $item)
                                        @php
                                            $isOrdered = in_array((int)$item->id, $orderedItemsIds);
                                        @endphp
                                        <tr>
                                            <td>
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
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        @endif
                    @endforeach
                </td>
            @endforeach
        </tr>
    </table>

    {{-- Memo Section --}}
    <div class="memos-section">
        <table class="memo-box-table">
            <tr>
                <td class="memo-box-td" style="padding-right: 2mm;">
                    <div class="memo-title">HISTOPATHOLOGY</div>
                    <div class="memo-text">
                        {{ $labRequest->histopathology_notes ?: '__________________________________________' }}
                    </div>
                </td>

                <td class="memo-box-td" style="padding-left: 1mm; padding-right: 1mm;">
                    <div class="memo-title">MICROBIOLOGY</div>
                    <div class="memo-text">
                        {{ $labRequest->microbiology_notes ?: '__________________________________________' }}
                    </div>
                </td>

                <td class="memo-box-td" style="padding-left: 2mm;">
                    <div class="memo-title">OTHER / ADDITIONAL TESTS</div>
                    <div class="memo-text">
                        {{ $labRequest->external_other_notes ?: ($labRequest->other_notes ?: '__________________________________________') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Sign-Off Section --}}
    <table class="sign-off-section">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <div style="margin-bottom: 1.5mm; font-weight: bold;">
                    <u>Laboratory Clinician</u>
                </div>
                <table style="width: 100%; line-height: 1.4; table-layout: fixed;">
                    <tr>
                        <td style="width: 25%; color: #333333;">Name:</td>
                        <td style="width: 75%;"><u><b>{{ $labRequest->laboratorist->name ?? '____________________' }}</b></u></td>
                    </tr>
                    <tr>
                        <td style="color: #333333;">Date:</td>
                        <td><u><b>{{ $labRequest->updated_at ? $labRequest->updated_at->format('Y-m-d') : '____________________' }}</b></u></td>
                    </tr>
                </table>
            </td>
            <td style="width: 50%;"></td>
        </tr>
    </table>

    <div class="drug-alert">
        <strong>* Drug screen 10 include:</strong> COC, MOR, AM, THC, mAMP, BZO, PCP, BAR, MTD, MDMA
    </div>

</body>
</html>
