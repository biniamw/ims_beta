<html>
<head>
    <style>
        @page {
            header: html_myheader;
            footer: html_myfooter;
            /* Adjust these to match your actual image heights */
            margin-top: 40mm;
            margin-bottom: 40mm;
            margin-left: 0;
            margin-right: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            /* Keeps your text away from the paper edges */
            margin-left: 15mm;
            margin-right: 15mm;
        }

        /* Container to ensure images span 100% width */
        .img-container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .full-width-img {
            width: 100%;
            display: block;
        }

        /* --- Content Layout --- */
        .bordertables { border: 1px solid black; border-collapse: collapse; width: 100%; }
        .bordertables td, .bordertables th { border: 1px solid black; padding: 6px; }
        .bg-light { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .bold { font-weight: bold; }
    </style>
</head>

<body>
    <htmlpageheader name="myheader">
        <div class="img-container">
            <img src="../../../image/header1.PNG" class="full-width-img">

        </div>
    </htmlpageheader>

    <htmlpagefooter name="myfooter">
        <div class="img-container">
            <img src="../../../image/footer1.PNG" class="full-width-img">
        </div>
    </htmlpagefooter>

    <sethtmlpagefooter name="myfooter" value="on" />

    <table style="text-align: right; margin-top: 10px; width: 100%;">
        <tr>
            <td style="width: 75%;">Date:</td>
            <td class="bold">{{ $prescription->created_at->format('d M, Y') }}</td>
        </tr>
        <tr>
            <td>Prescription No.:</td>
            <td class="bold">{{ $prescription->docno }}</td>
        </tr>
    </table>

    <div style="text-align:center; font-size: 1.5rem; margin: 20px 0;">
        <b><u> Prescription</u></b>
    </div>

    <table style="width: 100%;">
        <tr>
            <td style="width: 48%; vertical-align: top;">
                <table class="bordertables">
                    <tr><td colspan="2" class="bg-light">Patient Information</td></tr>
                    <tr><td>DRN</td><td class="bold">{{ $prescription->appointment->patient->drn_no ?? '' }}</td></tr>
                    <tr><td>Patient ID</td><td class="bold">{{ $prescription->appointment->patient->patient_id ?? '' }}</td></tr>
                    <tr><td>Name</td><td class="bold">{{ $prescription->appointment->patient->first_name }} {{ $prescription->appointment->patient->middle_name }} {{ $prescription->appointment->patient->last_name }}</td></tr>
                    <tr><td>Age</td><td class="bold">{{ $prescription->appointment->patient->age ?? '' }}/{{ config('dn_options.gender.' . ($prescription->appointment->patient->gender ?? 0), '') }}</td></tr>
                    <tr><td>Phone</td><td class="bold">{{ $prescription->appointment->patient->phone_no1 ?? '' }}</td></tr>
                </table>
            </td>
            <td style="width: 4%">&nbsp;</td>
            <td style="width: 48%; vertical-align: top;">
                <table class="bordertables">
                    <tr><td colspan="2" class="bg-light">Appointment Information</td></tr>
                    <tr><td>Case No</td><td class="bold">{{ $prescription->appointment->dentalcases->first()?->case_no ?? '' }}</td></tr>
                    <tr><td>Appoinment No.</td><td class="bold">{{ $prescription->appointment->appointment_no ?? '' }}</td></tr>
                    <tr><td>Appointment Mode</td><td class="bold">{{ config('dn_options.appointment_mode.' . ($prescription->appointment->appointment_mode ?? 0), '') }}</td></tr>
                    <tr><td>Appointment Type:</td><td class="bold">{{ config('dn_options.appointment_type.' . ($prescription->appointment->appointment_type ?? 0), '') }}</td></tr>
                    <tr><td>Date</td><td class="bold">{{ $prescription->appointment->created_at->format('Y-m-d') }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

<div style="margin: 20px 0; width: 100%;">
    <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">
        <tr>
            <td style="vertical-align: bottom; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 0;">
                <span style="font-size: 16px; font-weight: bold; color: #333333; margin-right: 8px;">Dx:</span>
                <span style="font-size: 12px; font-weight: 500; color: #0707070a; line-height: 1;">
                    {{ $prescription->dx ?? '' }}
                </span>
            </td>
        </tr>
    </table>
</div>
<div style="margin: 20px 0; width: 100%;">
    <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">
        <tr>
            <td style="width: 55px; vertical-align: bottom; font-size: 48px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 500; color: #4A90E2; line-height: 0.9; padding: 0;">
                &#8478;___________________________________
            </td>
        </tr>
    </table>
</div>

    <table class="bordertables">
        <thead>
            <tr style="background-color: #EEEEEE;">
                <th style="width: 5%;">#</th>
                <th style="width: 30%;">Medication</th>
                <th style="width: 25%;">Dosage</th>
                <th style="width: 25%;">Freq(AF)</th>
                <th style="width: 15%;">Route (RA)</th>
                <th style="width: 30%;">Remark</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->items as $key => $item)
            <tr>
                <td style="text-align: center;">{{ $key + 1 }}</td>
                <td>{{ $item->medication }}<br>
                <small>{{ $item->regitem->Code ?? '' }}</small></td>
                <td style="text-align: center;">{{ $item->dosage }}</td>
                <td style="text-align: center;">{{ $item->af }}</td>
                <td style="text-align: center;">{{ $item->ra }}</td>
                <td style="text-align: center;">{{ $item->remarks }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>

    <table style="width: 100%; margin-top: 20px;">
    <tr>
        <td style="width: 40%; vertical-align: top;">
            <div style="margin-bottom: 10px;">
                <b><u>Prescribing Clinician</u></b>
            </div>
            <table style="width: 100%; line-height: 1.6;">
                <tr>
                    <td style="width: 25%;">Name:</td>
                    <td><u><b>{{ $prescription->appointment->doctor->Name }}</b></u></td>
                </tr>
                <tr>
                    <td>Date:</td>
                    <td><u><b>{{ $prescription->updated_at->format('Y-m-d') }}</b></u></td>
                </tr>

            </table>
        </td>
        <td style="width: 60%;"></td>
    </tr>
</table>
</body>
</html>
