<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Patient Card</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" type="text/css"
        href="http://127.0.0.1:8000/app-assets/fontawesome/css/fontawesome.min.css" />
    <link rel="stylesheet" type="text/css" href="http://127.0.0.1:8000/app-assets/fontawesome/css/all.min.css" />

    <!-- Custom Styles -->
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }

        /* Card Container */
        .card-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Card Styles */
        #ptCard {
            width: 100%;
            max-width: 3.5in;
            min-width: 250px;
            height: auto;
            min-height: 2in;
            padding: 8px;
            background-image: url('{{ asset('id-card-bg.png') }}');
            background-size: cover;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* Card Body */
        #ptCardBody {
            padding: 0;
        }

        /* Header Styles */
        #ptCardHeader {
            background-color: rgba(255,255,255,0.9);
            padding: 6px;
            text-align: center;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        #ptCardHeader img {
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        #ptCardHeader p {
            margin: 0;
            line-height: 1.2;
        }

        /* Content Styles */
        #ptCardContent {
            margin: 6px 0;
        }

        /* Patient Info Styles */
        .patient-name {
            display: block;
            color: #fff;
            background-color: #000;
            padding: 4px 8px;
            border-radius: 3px;
            margin-bottom: 6px;
            font-size: 12px;
            line-height: 1.3;
        }

        .patient-phone {
            display: block;
            color: #000;
            background-color: #fff;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
        }

        /* Barcode Styles */
        #barcode_preview {
            background: #fff;
            padding: 3px;
            margin-top: 5px;
            width: 100%;
            max-width: 120px;
        }
        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #ptCard, #ptCard * {
                visibility: visible;
            }
            #ptCard {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 3.5in;
                min-width: 250px;
                height: auto;
                min-height: 2in;
            }
            .card-container {
                margin-bottom: 0;
            }
        }
        /* Responsive adjustments */
        @media (max-width: 768px) {
            #ptCard {
                min-width: 220px;
                padding: 6px;
            }
            #ptCardHeader img {
                width: 32px;
                height: 32px;
            }
            #ptCardHeader p {
                font-size: 9px;
            }
            .patient-name,
            .patient-phone {
                font-size: 11px;
                padding: 3px 6px;
            }
        }
        @media (max-width: 576px) {
            #ptCard {
                min-width: 200px;
            }
            #ptCardHeader p {
                font-size: 8px;
            }
            .patient-name,
            .patient-phone,
            #ptCardContent b {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                <div class="card-container">
                    <!-- Patient Card -->
                    <div id="ptCard" class="card">
                        <div class="card-body" id="ptCardBody">
                            <!-- Header -->
                            <div class="row" id="ptCardHeader">
                                <div class="col-12">
                                    <div class="row align-items-center">
                                        <div class="col-3">
                                            <img src="{{ asset('logo.png') }}" alt="logo" class="img-fluid">
                                        </div>
                                        <div class="col-9">
                                            <p>
                                                <b>{{ config('dn_company.name_amh') }}</b><br>
                                                <b>{{ config('dn_company.name') }}</b><br>
                                                <small>
                                                    <i class="fa fa-phone"></i> {{ config('dn_company.phone_no') }} |
                                                    <i class="fa fa-envelope"></i> {{ config('dn_company.email') }}<br>
                                                    {{ config('dn_company.street') }}
                                                </small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="row" id="ptCardContent">
                                <div class="col-12 text-center">
                                    <p style="margin: 4px 0;">
                                        <b style="color: #cd7f32; font-size: 13px;">የታካሚ ካርድ / Patient Card</b>
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <span class="patient-name">
                                        {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}
                                    </span>
                                    <span class="patient-phone">
                                        <i class="fa fa-phone" style="color: #cd7f32"></i> +251 {{ $patient->phone_no1 }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <table class="w-100">
                                        <tr>
                                            <td><b>Patient ID:</b></td>
                                            <td><b>{{ $patient->patient_id }}</b></td>
                                        </tr>
                                        <tr>
                                            <td><b>Issued on:</b></td>
                                            <td><b>{{ $first_card ? $first_card->issued_on : date('d-m-Y') }}</b></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-12 text-end">
                                    <div id="barcode_preview" class="ms-auto">
                                        @php
                                            $generatorPNG = new Picqer\Barcode\BarcodeGeneratorPNG();
                                        @endphp
                                        <img src="data:image/png;base64,{{ base64_encode($generatorPNG->getBarcode($patient->patient_id, $generatorPNG::TYPE_CODE_128)) }}"
                                            class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Print Button -->
                    <div class="text-center mt-3">
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print"></i>Print Card
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
