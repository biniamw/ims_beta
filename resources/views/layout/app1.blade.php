<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="sanctum-token" content="{{ session('sanctum_token') }}">
    <title>@yield('title')</title>
    <link rel="apple-touch-icon" href="{{ asset('app-assets/images/ico/apple-icon-120.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('app-assets/images/ico/favicon.ico') }}">

    @yield('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/fonts.css') }}">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/ui-feather.css') }}">
    <link rel="stylesheet" href="{{ asset('app-assets/selectpicker/css/bootstrap-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('app-assets/selectpicker/css/bootstrap-select.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/spinner/jquery.bootstrap-touchspin.css') }}">
    <!-- BEGIN: Vendor CSS-->

    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/fixedHeader.dataTables.min.css') }}">
    
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/pickers/pickadate/pickadate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/file-uploaders/dropzone.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/forms/form-file-uploader.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/sweetalert2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/app-ecommerce.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/jquery-explr-1.4.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/fixedColumns.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/spinkit/spinkit.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/colors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/components.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/themes/dark-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/themes/bordered-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/themes/semi-dark-layout.css') }}">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/jquery.timepicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/forms/pickers/form-flat-pickr.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/forms/pickers/form-pickadate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fontawesome/css/fontawesome.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/toaster/toastr.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/toaster/toastr.js')  }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/quill.snow.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/app-invoice.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/tableexport.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/imagepreview.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/cardcustom.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/jquery.multiselect.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/hummingbird-treeview.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/payroll-tree.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/dental_chart.css') }}" />

    <!-- END: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/consent.css') }}?v={{ @filemtime(public_path('customcss/consent.css')) }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/client.css') }}?v={{ @filemtime(public_path('customcss/client.css')) }}" />

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/multiselect.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/vertical-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/extended-style.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('customcss/dualCalendar.css') }}" />
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->
<body class="vertical-layout vertical-menu-modern menu-expanded pace-done navbar-sticky" data-open="click" data-menu="vertical-menu-modern" data-col="" id="page-block">
    <!-- BEGIN: Header-->
    <nav class="header-navbar navbar navbar-expand-lg align-items-center navbar-light navbar-shadow fixed-top" id="navbar">
        <div class="navbar-container d-flex content">
            <div class="bookmark-wrapper d-flex align-items-center">
                <ul class="nav navbar-nav d-xl-none">
                    <li class="nav-item"><a class="nav-link menu-toggle" href="javascript:void(0);"><i class="ficon" data-feather="menu"></i></a></li>
                </ul>
                <ul class="nav navbar-nav bookmark-icons"></ul>
                <ul class="nav navbar-nav"></ul>
            </div>
            <div class="row justify-content-md-center" style="margin-left:1%;margin-right:auto;display:block;">
                <h1 style="color:#7367f0"><b>{{Session::get('companyName')}}</b></h1>
            </div>
            <ul class="nav navbar-nav align-items-center ml-auto">
                <div id="app">
                    <notification-component :userid="{{auth()->id()}}" :unreads="{{auth()->user()->unreadNotifications}}" :reads="{{auth()->user()->readNotifications}}"></notification-component>
                </div>
                <a class="customizer-toggle d-flex align-items-center justify-content-center" href="javascript:void(0);">
                    <i class="spinners" data-feather="settings"></i>
                </a>
                <li class="nav-item d-none d-lg-block">
                    <a class="nav-link nav-link-style">
                        <i class="ficon" data-feather="moon"></i>
                    </a>
                </li>
                <li class="nav-item dropdown dropdown-user">
                    <a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="javascript:void(0);" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="user-nav d-sm-flex d-none">
                            <span class="user-name font-weight-bolder">{{Auth::user()->username }}</span>
                            <span class="user-status"></span>
                        </div>
                        <span class="avatar">
                            <img class="round" src="{{ asset('app-assets/images/portrait/small/default-profile-pic.jpg') }}" alt="avatar" height="40" width="40">
                            <span class="avatar-status-online"></span>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown-user">
                        <a class="dropdown-item" href="profile">
                            <i class="mr-50" data-feather="user"></i>
                            Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="mr-50" data-feather="power"></i> {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
    <!-- END: Header-->

    <!-- BEGIN: Main Menu-->
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto">
                    <a class="navbar-brand" href="/ims">
                        <span class="brand-logo"></span>
                        <h2 class="brand-text">IMS</h2>
                    </a>
                </li>
                <li class="nav-item nav-toggle">
                    <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                        <i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i>
                        <i class="d-none d-xl-block collapse-toggle-icon font-medium-4 text-primary" data-feather="disc" data-ticon="disc"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="shadow-bottom"></div>
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
                @if(auth()->user()->can('Patient-View') || auth()->user()->can('Payment-Order-View') ||
                auth()->user()->can('Waiting-Invoice-View') || auth()->user()->can('Patient-Invoice-View') ||
                auth()->user()->can('Grid View Appointment') || auth()->user()->can('List View Appointment'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center">
                            <i class="fas fa-clinic-medical"></i>
                            <span class="menu-title text-truncate" data-i18n="Clinic">Clinic</span>
                        </a>
                        <ul class="menu-content">
                            @can('Patient-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('patients') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Patients">Patients</span>
                                </a>
                            </li>
                            @endcan
                            @can('Payment-Order-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('payment-orders') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Payment Orders">Payment Orders</span>
                                </a>
                            </li>
                            @endcan
                            @if(auth()->user()->can('Waiting-Invoice-View') || auth()->user()->can('Patient-Invoice-View'))
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('invoices') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Invoices">Invoices</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->can('Grid View Appointment') || auth()->user()->can('List View Appointment'))
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('appointments') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Appointments">Appointments</span>
                                </a>
                            </li>
                            @endif
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('medical-question-settings') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Clinic Consent Settings">Clinic Consent Settings</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if(auth()->user()->can('PR-show') || auth()->user()->can('RFQ-View') || 
                auth()->user()->can('PE-View') || auth()->user()->can('PO-View') || 
                auth()->user()->can('PC-View') || auth()->user()->can('PIV-View') ||
                auth()->user()->can('Purchase Order View') || auth()->user()->can('Payment Request View') ||
                auth()->user()->can('Purchase Invoice View'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="menu-title text-truncate" data-i18n="Procurment & Purchase">Procurment & Purchase</span>
                        </a>
                        <ul class="menu-content">
                            @can('PR-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('pr') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Purchase Request (PR)">Purchase Request (PR)</span>
                                </a>
                            </li>
                            @endcan
                            @can('RFQ-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('rfq') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Request for Quote (RFQ)">Request for Quote (RFQ)</span>
                                </a>
                            </li>
                            @endcan
                            @can('PE-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('pe') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Purchase Evaluation (PE)">Purchase Evaluation (PE)</span>
                                </a>
                            </li>
                            @endcan
                            @can('PO-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('purchaseorder') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Purchase Order (PO)">Purchase Order (PO)</span>
                                </a>
                            </li>
                            @endcan
                            @can('PC-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('pc') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Purchase Contract (PC)">Purchase Contract (PC)</span>
                                </a>
                            </li>
                            @endcan
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('paymentrequest') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Payment Request (PAR)">Payment Request (PAR)</span>
                                </a>
                            </li>
                            @can('PIV-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('purchaseinvoice') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Purchase Invoice">Purchase Invoice</span>
                                </a>
                            </li>
                            @endcan

                            @if (auth()->user()->can('Purchase Order View') || auth()->user()->can('Payment Request View') ||
                            auth()->user()->can('Purchase Invoice View'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-title text-truncate" data-i18n="Reports">Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('Purchase Order View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('purchaseordereport')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Purchase Order Report">Purchase Order Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Payment Request View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('paymentrequestreport')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Payment Request Report">Payment Request Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Purchase Invoice View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('purchaseinvoicereport')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Purchase Invoice Report">Purchase Invoice Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endif
                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif
                
                @if(auth()->user()->can('sales-show') || auth()->user()->can('sale-holdView') ||
                auth()->user()->can('Delivery-Order-View') || auth()->user()->can('GeneralSales-View') ||
                auth()->user()->can('SalesDetial-View') || auth()->user()->can('SalesByCustomer-View') || 
                auth()->user()->can('SalesByItem-View') || auth()->user()->can('ERCA-Sales-Report-View') || 
                auth()->user()->can('ItemRank-View') || auth()->user()->can('CustomerRank-View') || 
                auth()->user()->can('Withold-&-VAT') || auth()->user()->can('PLGeneral-View') || 
                auth()->user()->can('PLByCustomer-View') || auth()->user()->can('PLByItem-View') || 
                auth()->user()->can('PLByPointofSales-View'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center">
                            <i class="fas fa-cash-register"></i>
                            <span class="menu-title text-truncate" data-i18n="Sales">Sales</span>
                        </a>
                        <ul class="menu-content">
                            <li>
                                <a class="d-flex align-items-center" href="{{url('salesorder')}}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Sales">Sales Order</span>
                                </a>
                            </li>
                            @if(auth()->user()->can('sales-show') || auth()->user()->can('sale-holdView'))
                            <li>
                                <a class="d-flex align-items-center" href="{{url('sales')}}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Sales">Sales</span>
                                </a>
                            </li>
                            @endif
                            <li>
                                <a class="d-flex align-items-center" href="{{url('proforma')}}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Proforma">Proforma</span>
                                </a>
                            </li>
                            @if(auth()->user()->can('Delivery-Order-View'))
                            <li>
                                <a class="d-flex align-items-center" href="{{url('deliveryorder')}}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Delivery Order">Delivery Order</span>
                                </a>
                            </li>
                            @endif

                            @if (auth()->user()->can('GeneralSales-View') || auth()->user()->can('SalesDetial-View') || 
                            auth()->user()->can('SalesByCustomer-View') || auth()->user()->can('SalesByItem-View') ||
                            auth()->user()->can('ERCA-Sales-Report-View') || auth()->user()->can('ItemRank-View') ||
                            auth()->user()->can('CustomerRank-View') ||auth()->user()->can('Withold-&-VAT') ||
                            auth()->user()->can('PLGeneral-View') || auth()->user()->can('PLByCustomer-View') ||
                            auth()->user()->can('PLByItem-View') || auth()->user()->can('PLByPointofSales-View'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-item text-truncate" data-i18n="Reports">Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('GeneralSales-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('saleReport') }}" style="display:none;">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="General Sales">General Sales</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('SalesDetial-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('salesdetailview') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Sales Detail Report">Sales Detail Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('SalesByCustomer-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('salebycustomer') }}" style="display:none;">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Sales by Customer">Sales by Customer</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('SalesByItem-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('salebyitem') }}" style="display:none;">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Sales by Item Report">Sales by Item Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('ERCA-Sales-Report-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('custom')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="ERCA Sales Report">ERCA Sales Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('ItemRank-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('itemrank')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Rank by Item Report">Rank by Item Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('CustomerRank-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('cusrank')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Rank by Customer Report">Rank by Customer Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Withold-&-VAT')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('witholdView') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Sales Deduct">Sales Deduct</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @if (auth()->user()->can('PLGeneral-View') || auth()->user()->can('PLByCustomer-View') ||
                                        auth()->user()->can('PLByItem-View') || auth()->user()->can('PLByPointofSales-View'))
                                            <li class="nav-item">
                                                <a class="d-flex align-items-center" href="#">
                                                    <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                                    <span class="menu-title text-truncate" data-i18n="P & L Reports">P & L Reports</span>
                                                </a>
                                                <ul class="menu-content">
                                                    @can('PLGeneral-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('plreport')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L General Report">P & L General Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                    @can('PLByPointofSales-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('plreportsum')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L by POS Report">P & L by POS Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                    @can('PLByItem-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('plreportitm')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L by Item Report">P&L by Item Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                    @can('PLByCustomer-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('plreportcus')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L by Customer Report">P & L by Customer Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                </ul>
                                            </li>
                                        @endif
                                    </ul> 
                                </li>
                            @endif
                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif

                @if(auth()->user()->can('Receiving-View') || auth()->user()->can('Requisition-View') || 
                auth()->user()->can('Transfer-View') || auth()->user()->can('StoreBalance-View') ||
                auth()->user()->can('Adjustment-View') || auth()->user()->can('Begining-View') || 
                auth()->user()->can('Commodity-Beginning-View') || auth()->user()->can('Commodity-StockBalance-View') ||  
                auth()->user()->can('Dispatch-View') || auth()->user()->can('GeneralPurchase-View') || 
                auth()->user()->can('PurchaseDetail-View') || auth()->user()->can('PurchaseBySupplier-View') || 
                auth()->user()->can('PurchaseByItem-View') || auth()->user()->can('ERCA-Purchase-Report-View') || 
                auth()->user()->can('ItemMovement-View') ||  auth()->user()->can('StoreBalanceReport-View') || 
                auth()->user()->can('Inventory-Value-View') || auth()->user()->can('Reorder-View') || 
                auth()->user()->can('FSNAnalysis-View'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-boxes"></i>
                            <span class="menu-title text-truncate" data-i18n="Inventory">Inventory</span>
                        </a>
                        <ul class="menu-content">
                            @can('Receiving-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('receiving') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Receiving">Receiving</span>
                                </a>
                            </li>
                            @endcan
                            @can('Requisition-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('requisition') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Requisition">Requisition</span>
                                </a>
                            </li>
                            @endcan
                            @can('Transfer-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('transfer') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Transfer">Transfer</span>
                                </a>
                            </li>
                            @endcan
                            @can('StoreBalance-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('stockbalance') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Stock Balance">Stock Balance</span>
                                </a>
                            </li>
                            @endcan
                            @can('Adjustment-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('adjustment') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Adjustment">Adjustment</span>
                                </a>
                            </li>
                            @endcan
                            @can('Begining-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('begining') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Beginning">Beginning</span>
                                </a>
                            </li>
                            @endcan
                            @can('Begining-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('ending') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Ending">Ending</span>
                                </a>
                            </li>
                            @endcan
                            @can('Commodity-Beginning-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('commoditybeg') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Commodity Beginning">Commodity Beginning</span>
                                </a>
                            </li>
                            @endcan
                            @can('Commodity-StockBalance-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('comstockbalance') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Commodity Stock Balance">Commodity Stock Balance</span>
                                </a>
                            </li>
                            @endcan
                            @can('Dispatch-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('dispatch') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Dispatch">Dispatch</span>
                                </a>
                            </li>
                            @endcan

                            @if (auth()->user()->can('GeneralPurchase-View') || auth()->user()->can('PurchaseDetail-View') || 
                            auth()->user()->can('PurchaseBySupplier-View') || auth()->user()->can('PurchaseByItem-View') || 
                            auth()->user()->can('ERCA-Purchase-Report-View'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-title text-truncate" data-i18n="Purchase Reports">Purchase Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('GeneralPurchase-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('purchaseui')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="General Purchase Report">General Purchase Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('PurchaseDetail-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('purchasedetailui')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Detailed Purchase Report">Detailed Purchase Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('PurchaseBySupplier-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('purchasebysupplierui')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Purchase by Supplier Report">Purchase by Supplier Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('PurchaseByItem-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('purchasebyitemui')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Purchase by Item Report">Purchase by Item Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('ERCA-Purchase-Report-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{url('prcustom')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="ERCA Purchase Report">ERCA Purchase Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endif

                            @if (auth()->user()->can('ItemMovement-View') || auth()->user()->can('StoreBalanceReport-View') || 
                            auth()->user()->can('Inventory-Value-View') || auth()->user()->can('Reorder-View') || 
                            auth()->user()->can('FSNAnalysis-View'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-item text-truncate" data-i18n="Inventory Reports">Inventory Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('ItemMovement-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('movementui') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Inventory Movement">Inventory Movement</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('StoreBalanceReport-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('balanceui') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Store Balance Report">Store Balance Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Inventory-Value-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('value') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Invetory Value Report">Inventory Value Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Reorder-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('reorder') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Reorder Report">Reorder Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('FSNAnalysis-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('fsn') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="FSN Analysis Report">FSN Analysis Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endif

                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif

                <!--<li class="nav-item"><a class="d-flex align-items-center"><i data-feather="home"></i><span class="menu-title text-truncate" data-i18n="Sales & Marketing">Asset Management</span><span class="badge badge-light-warning badge-pill ml-auto mr-1"></span></a>-->
                <!--           <ul class="menu-content">-->
                <!--               <li>-->
                <!--                   <a class="d-flex align-items-center" href="{{ url('addasset') }}"><i class="fas fa-dot-circle"></i><span class="menu-item text-truncate" data-i18n="Sales">Add Asset</span></a>-->
                <!--               </li>-->
                <!--               <li>-->
                <!--                   <a class="d-flex align-items-center" href="{{ url('manageasset') }}"><i class="fas fa-dot-circle"></i><span class="menu-item text-truncate" data-i18n="Sales">Manage Asset</span></a>-->
                <!--               </li>-->
                <!--           </ul>-->
                <!--       </li>-->

                @if (auth()->user()->can('DeadStock-View') || auth()->user()->can('Direct-StockIN-View') ||
                auth()->user()->can('Direct-StockOUT-View') || auth()->user()->can('DS-Balance-View') ||
                auth()->user()->can('DS-Beginning') || auth()->user()->can('DS-Inventory-Movement') || 
                auth()->user()->can('DS-Store-Balance')|| auth()->user()->can('DS-Inventory-Value') || 
                auth()->user()->can('DS-General-PullOut') || auth()->user()->can('DS-General-HandIn') || 
                auth()->user()->can('DS-PLGeneral-View') || auth()->user()->can('DS-PLByCustomer-View') || 
                auth()->user()->can('DS-PLByItem-View') || auth()->user()->can('DS-PLByPointofSales-View') || 
                auth()->user()->can('DS-ItemRank-View') || auth()->user()->can('DS-CustomerRank-View') || 
                auth()->user()->can('DS-FSNAnalysis-View'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-layer-group"></i>
                            <span class="menu-title text-truncate" data-i18n="DS">DS</span>
                        </a>
                        <ul class="menu-content">
                            @can('Direct-StockIN-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('dstockin') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Stock-IN">Stock-IN</span>
                                </a>
                            </li>
                            @endcan
                            @can('Direct-StockOUT-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('dstockout') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Stock-OUT">Stock-OUT</span>
                                </a>
                            </li>
                            @endcan
                            @can('DS-Balance-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('dstockbalance') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Stock Balance">Stock Balance</span>
                                </a>
                            </li>
                            @endcan
                            @can('DeadStock-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('deadstock') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="DS I">DS I</span>
                                </a>
                            </li>
                            @endcan
                            @can('DS-Beginning')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('dsbegining') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="DS Beginning">DS Beginning</span>
                                </a>
                            </li>
                            @endcan

                            @if(auth()->user()->can('DS-Inventory-Movement') || auth()->user()->can('DS-Store-Balance') || 
                            auth()->user()->can('DS-Inventory-Value') || auth()->user()->can('DS-General-PullOut') || 
                            auth()->user()->can('DS-General-HandIn') || auth()->user()->can('DS-PLGeneral-View') || 
                            auth()->user()->can('DS-PLByCustomer-View') || auth()->user()->can('DS-PLByItem-View') ||
                            auth()->user()->can('DS-PLByPointofSales-View')|| auth()->user()->can('DS-ItemRank-View')||
                            auth()->user()->can('DS-CustomerRank-View')|| auth()->user()->can('DS-FSNAnalysis-View'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-title text-truncate" data-i18n="Reports">Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('DS-General-PullOut')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsgenpo') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="General PullOut Report">General PullOut Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-General-HandIn')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsgenhi') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="General HandIn Report">General HandIn Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-Inventory-Movement')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsmovement') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Item Movement Report">Item Movement Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-Store-Balance')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsbalance') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Store Balance Report">Store Balance Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-Inventory-Value')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsvalue') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Inventory Value Report">Inventory Value Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-ItemRank-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsitemrank') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Rank by Item Report">Rank by Item Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-CustomerRank-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dscusrank') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Rank by Customer Report">Rank by Customer Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('DS-FSNAnalysis-View')
                                        <li>
                                            <a class="d-flex align-items-center" href="{{ url('dsfsn') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="FSN Analysis Report">FSN Analysis Report</span>
                                            </a>
                                        </li>
                                        @endcan

                                        @if (auth()->user()->can('DS-PLGeneral-View') || auth()->user()->can('DS-PLByCustomer-View') || 
                                        auth()->user()->can('DS-PLByItem-View') || auth()->user()->can('DS-PLByPointofSales-View'))
                                            <li class="nav-item">
                                                <a class="d-flex align-items-center" href="#">
                                                    <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                                    <span class="menu-title text-truncate" data-i18n="P & L Reports">P & L Reports</span>
                                                </a>
                                                <ul class="menu-content">
                                                    @can('DS-PLGeneral-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('dsplreport')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L General Report">P & L General Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                    @can('DS-PLByPointofSales-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('dsplreportsum')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L by POS Report">P & L by POS Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                    @can('DS-PLByCustomer-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('dsplreportcus')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L by Customer Report">P & L by Customer Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                    @can('DS-PLByItem-View')
                                                    <li>
                                                        <a class="d-flex align-items-center" href="{{url('dsplreportitm')}}">
                                                            <i class="fas fa-dot-circle"></i>
                                                            <span class="menu-item text-truncate" data-i18n="P & L by Item Report">P & L by Item Report</span>
                                                        </a>
                                                    </li>
                                                    @endcan
                                                </ul>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->can('Sales-Settlement-View') || auth()->user()->can('Income-Follow-Up-View') || 
                auth()->user()->can('Bank-Report'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-star"></i>
                            <span class="menu-title text-truncate" data-i18n="Utility">Utility</span>
                        </a>
                        <ul class="menu-content">
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('creditnote') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Credit Note">Credit Note</span>
                                </a>
                            </li>
                            @can('Sales-Settlement-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('settlement') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Settlement">Settlement</span>
                                </a>
                            </li>
                            @endcan
                            @can('Income-Follow-Up-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('closing') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Income Follow-Up">Income Follow-Up</span>
                                </a>
                            </li>
                            @endcan
                            @if (auth()->user()->can('Bank-Report'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-item text-truncate" data-i18n="Reports">Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('Bank-Report')
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{url('bankrep')}}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Bank Report">Bank Report</span>
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endif
                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->can('BOM-View') || auth()->user()->can('Production-Order-View'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-industry-alt"></i>
                            <span class="menu-title text-truncate" data-i18n="Production">Production</span>
                        </a>
                        <ul class="menu-content">
                            @if (auth()->user()->can('BOM-View'))
                            <li>
                                <a class="d-flex align-items-center ref" href="{{url('bom')}}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="BOM">BOM</span>
                                </a>
                            </li>
                            @endif
                            @if (auth()->user()->can('Production-Order-View'))
                            <li>
                                <a class="d-flex align-items-center ref" href="{{url('prdorder')}}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Production Order">Production Order</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i class="fas fa-users"></i>
                        <span class="menu-title text-truncate" data-i18n="HR">HR</span>
                    </a>
                    <ul class="menu-content">
                        <li>
                            <a class="d-flex align-items-center ref" href="{{ url('leavemgt') }}">
                                <i class="fas fa-dot-circle"></i>
                                <span class="menu-item text-truncate" data-i18n="Leave Request">Leave Request</span>
                            </a>
                        </li>
                        @can('Shift-Schedule-View')
                        <li>
                            <a class="d-flex align-items-center ref" href="{{ url('shiftsch') }}">
                                <i class="fas fa-dot-circle"></i>
                                <span class="menu-item text-truncate" data-i18n="Schedule Assignment">Schedule Assignment</span>
                            </a>
                        </li>
                        @endcan
                        @can('Attendance-View')
                        <li>
                            <a class="d-flex align-items-center ref" href="{{ url('attendance') }}">
                                <i class="fas fa-dot-circle"></i>
                                <span class="menu-item text-truncate" data-i18n="Attendance">Attendance</span>
                            </a>
                        </li>
                        @endcan

                        @if (auth()->user()->can('Payroll-Addition-Deduction-View') || auth()->user()->can('Payroll-View'))
                            <li class="nav-item">
                                <a class="d-flex align-items-center" href="#">
                                    <i class="fas fa-calculator" style="font-size: 15px;height:15px;width15px;"></i>
                                    <span class="menu-title text-truncate" data-i18n="Payroll">Payroll</span>
                                </a>
                                <ul class="menu-content">
                                    @can('Payroll-Addition-Deduction-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('payrolladd') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Payroll Addition / Deduction">Payroll Addition / Deduction</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Payroll-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('payroll') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Payroll Registration">Payroll Registration</span>
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                        @endif

                        @if(auth()->user()->can('Overtime-Level-View') || auth()->user()->can('Holiday-View') || 
                        auth()->user()->can('Leave-Type-View') || auth()->user()->can('Salary-Component-View') || 
                        auth()->user()->can('Salary-View') || auth()->user()->can('Position-View') || 
                        auth()->user()->can('Timetable-View') || auth()->user()->can('Shift-View') || 
                        auth()->user()->can('Employee-View'))
                            <li class="nav-item">
                                <a class="d-flex align-items-center" href="#">
                                    <i class="fas fa-cogs" aria-hidden="true" style="font-size: 15px;height:15px;width15px;"></i>
                                    <span class="menu-title text-truncate" data-i18n="Set Up">Set Up</span>
                                </a>
                                <ul class="menu-content">
                                    @can('Overtime-Level-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('overtime') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Overtime Level">Overtime Level</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Holiday-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('holiday') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Holidays">Holidays</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Leave-Type-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('leavetype') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Leave Type">Leave Type</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Salary-Component-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('salarytype') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Salary Component">Salary Component</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Salary-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('salary') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Salary">Salary</span>
                                        </a> 
                                    </li>
                                    @endcan
                                    @can('Position-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('position') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Position">Position</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Timetable-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('timetable') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Timetable">Timetable</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Shift-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('shift') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Shift">Shift</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Employee-View')
                                    <li>
                                        <a class="d-flex align-items-center ref" href="{{ url('employee') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Employee">Employee</span>
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                        @endif

                        @if (auth()->user()->can('General-Attendance-Report-View') || auth()->user()->can('Detailed-Attendance-Report-View'))
                            <li class="nav-item">
                                <a class="d-flex align-items-center" href="#">
                                    <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                    <span class="menu-item text-truncate" data-i18n="Reports">Reports</span>
                                </a>
                                <ul class="menu-content">
                                    @can('General-Attendance-Report-View')
                                    <li>
                                        <a class="d-flex align-items-center" href="{{ url('general_att_report') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="General Attendance Report">General Attendance Report</span>
                                        </a>
                                    </li>
                                    @endcan
                                    @can('Detailed-Attendance-Report-View')
                                    <li>
                                        <a class="d-flex align-items-center" href="{{ url('detailed_att_report') }}">
                                            <i class="fas fa-dot-circle"></i>
                                            <span class="menu-item text-truncate" data-i18n="Detailed Attendance Report">Detailed Attendance Report</span>
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                        @endif
                        <hr class="ml-2 mr-2"/>
                    </ul>
                </li>

                @if(auth()->user()->can('Client-View') || auth()->user()->can('Service-View') ||
                auth()->user()->can('Commission-View') || auth()->user()->can('SpaSetting-View') ||
                auth()->user()->can('Invoice-View') || auth()->user()->can('General-Service-Income') || 
                auth()->user()->can('Service-Income-By-Service') || auth()->user()->can('Service-Income-By-Client') || 
                auth()->user()->can('Service-Income-By-Invoice') || auth()->user()->can('Service-Status'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center">
                            <i class="fa-solid fa-spa"></i>
                            <span class="menu-title text-truncate" data-i18n="Wellness">Wellness</span>
                        </a>
                        <ul class="menu-content">
                            @can('Client-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('spa_clients') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Client">Client</span>
                                </a>
                            </li>
                            @endcan
                            @can('Service-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('services') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Services">Services</span></a>
                            </li>
                            @endcan
                            @can('Commission-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('spa_commission') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Commission">Commission</span>
                                </a>
                            </li>
                            @endcan
                            @if (auth()->user()->can('Invoice-View'))
                                <li>
                                    <a class="d-flex align-items-center ref" href="{{ url('application') }}">
                                        <i class="fas fa-dot-circle"></i>
                                        <span class="menu-item text-truncate" data-i18n="Fitness">Fitness</span>
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('booking') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Booking">Booking</span>
                                </a>
                            </li>
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('treatment_package') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Treatment Package">Treatment  package</span></a>
                            </li>                            

                            @can('SpaSetting-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('spa_settings') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="List">Settings</span>
                                </a>
                            </li>
                            @endcan
                            @if (auth()->user()->can('General-Service-Income') || auth()->user()->can('Service-Income-By-Service') ||
                            auth()->user()->can('Service-Income-By-Client') || auth()->user()->can('Service-Income-By-Invoice') ||
                            auth()->user()->can('Service-Status'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-title text-truncate" data-i18n="Reports">Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @can('General-Service-Income')
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{ url('generalservice') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="General Service Income">General Service Income</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Service-Income-By-Service')
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{ url('servicebyservice') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Service Income by Service Type">Income by Service Type</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Service-Income-By-Client')
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{ url('servicebyclient') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Service Income by Client">Income by Client</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Service-Income-By-Invoice')
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{ url('invoicedetail') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Service Income by Invoice">Income by Invoice</span>
                                            </a>
                                        </li>
                                        @endcan
                                        @can('Service-Status')
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{ url('servicestatus') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Service Status">Service Status</span>
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endif
                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif

                @if(auth()->user()->can('Category-View') || auth()->user()->can('UOM-View') ||
                auth()->user()->can('Conversion-view') || auth()->user()->can('Item-View') || 
                auth()->user()->can('Customer-View') || auth()->user()->can('Store-View') || 
                auth()->user()->can('Brand-View') || auth()->user()->can('Bank-View') || 
                auth()->user()->can('Device-View') || auth()->user()->can('Period-View') ||
                auth()->user()->can('Branch-View') || auth()->user()->can('Department-View') || 
                auth()->user()->can('Region-View') || auth()->user()->can('Zone-View') || 
                auth()->user()->can('Woreda-View') || auth()->user()->can('Log-View-Local-Item') || 
                auth()->user()->can('Log-View-Import-Item'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-list-ul"></i>
                            <span class="menu-title text-truncate" data-i18n="Registry">Registry</span>
                        </a>
                        <ul class="menu-content">
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('sponsored-customers') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Sponsored Customers">Sponsored Customers</span>
                                </a>
                            </li>
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('sponsor-companies') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Sponsor Companies">Sponsor Companies</span>
                                </a>
                            </li>
                            @can('Category-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('category') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Category">Category</span>
                                </a>
                            </li>
                            @endcan
                            @if(auth()->user()->can('UOM-View') || auth()->user()->can('Conversion-view'))
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('uom') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="UOM">UOM</span>
                                </a>
                            </li>
                            @endif
                            @can('Item-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('items') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Product">Product</span>
                                </a>
                            </li>
                            @endcan
                            @can('Customer-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('customer') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Customer & Supplier">Customer & Supplier</span>
                                </a>
                            </li>
                            @endcan
                            @can('Store-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('store') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Station">Station</span>
                                </a>
                            </li>
                            @endcan
                            @can('Brand-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('brand') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Brand & Model">Brand & Model</span>
                                </a>
                            </li>
                            @endcan
                            @can('Bank-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('bank') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Bank">Bank</span>
                                </a>
                            </li>
                            @endcan
                            @can('Device-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('device') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Devices">Devices</span>
                                </a>
                            </li>
                            @endcan
                            @can('Period-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('period') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Period">Period</span>
                                </a>
                            </li>
                            @endcan
                            @can('Branch-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('branch') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Branch">Branch</span>
                                </a>
                            </li>
                            @endcan
                            @can('Department-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('department') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Department">Department</span>
                                </a>
                            </li>
                            @endcan
                            @can('Region-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('region') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Region">Region</span>
                                </a>
                            </li>
                            @endcan
                            @can('Zone-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('zone') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Zone">Zone</span>
                                </a>
                            </li>
                            @endcan
                            @can('Woreda-View')
                            <li>
                                <a class="d-flex align-items-center ref" href="{{ url('woreda') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Woreda & Kebele">Woreda & Kebele</span>
                                </a>
                            </li>
                            @endcan
                            @if (auth()->user()->can('Log-View-Local-Item') || auth()->user()->can('Log-View-Import-Item'))
                                <li class="nav-item">
                                    <a class="d-flex align-items-center" href="#">
                                        <i class="fas fa-analytics" style="font-size: 15px;height:15px;width15px;"></i>
                                        <span class="menu-title text-truncate" data-i18n="Reports">Reports</span>
                                    </a>
                                    <ul class="menu-content">
                                        @if (auth()->user()->can('Log-View-Local-Item') || auth()->user()->can('Log-View-Import-Item'))
                                        <li>
                                            <a class="d-flex align-items-center ref" href="{{ url('pricehangelog') }}">
                                                <i class="fas fa-dot-circle"></i>
                                                <span class="menu-item text-truncate" data-i18n="Price Update Log">Price Update Log</span>
                                            </a>
                                        </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                            <hr class="ml-2 mr-2"/>
                        </ul>
                    </li>
                @endif

                @if(auth()->user()->can('Setting-Change'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-cog"></i>
                            <span class="menu-title text-truncate" data-i18n="Setting">Setting</span>
                        </a>
                        <ul class="menu-content">
                            @can('Setting-Change')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('setting') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="General">General</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endif

                @if(auth()->user()->can('User-View') || auth()->user()->can('Role-View'))
                    <li class="nav-item">
                        <a class="d-flex align-items-center" href="#">
                            <i class="fas fa-user-cog"></i>
                            <span class="menu-title text-truncate" data-i18n="Account">Account</span>
                        </a>
                        <ul class="menu-content">
                            @can('User-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('user') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Users">Users</span>
                                </a>
                            </li>
                            @endcan
                            @can('Role-View')
                            <li>
                                <a class="d-flex align-items-center" href="{{ url('role') }}">
                                    <i class="fas fa-dot-circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Role">Role</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </div>
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div id="main-content">
        @yield('content')
    </div>
    <!-- END: Content-->

    <!-- BEGIN: Customizer-->
    <div class="customizer d-none d-md-block">
        <div class="customizer-content">
            <!-- Customizer header -->
            <div class="customizer-header px-2 pt-1 pb-0 position-relative">
                <h4 class="mb-0">Theme Setting</h4>
                <p class="m-0"></p>
                <a class="customizer-close" href="javascript:void(0);"><i data-feather="x"></i></a>
            </div>

            <hr />

            <!-- Styling & Text Direction -->
            <div class="customizer-styling-direction px-2">
                <p class="font-weight-bold">Skin</p>
                <div class="d-flex">
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="skinlight" name="skinradio" class="custom-control-input layout-name"
                            checked data-layout="" />
                        <label class="custom-control-label" for="skinlight">Light</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="skinbordered" name="skinradio" class="custom-control-input layout-name"
                            data-layout="bordered-layout" />
                        <label class="custom-control-label" for="skinbordered">Bordered</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="skindark" name="skinradio" class="custom-control-input layout-name"
                            data-layout="dark-layout" />
                        <label class="custom-control-label" for="skindark">Dark</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="skinsemidark" name="skinradio" class="custom-control-input layout-name"
                            data-layout="semi-dark-layout" />
                        <label class="custom-control-label" for="skinsemidark">Semi Dark</label>
                    </div>
                </div>
            </div>

            <hr />

            <!-- Menu -->
            <div class="customizer-menu px-2">
                <div id="customizer-menu-collapsible" class="d-flex">
                    <p class="font-weight-bold mr-auto m-0">Menu Collapsed</p>
                    <div class="custom-control custom-control-primary custom-switch">
                        <input type="checkbox" class="custom-control-input" id="collapse-sidebar-switch" />
                        <label class="custom-control-label" for="collapse-sidebar-switch"></label>
                    </div>
                </div>
            </div>
            <hr />
            <!-- Layout Width -->
            <div class="customizer-footer px-2">
                <p class="font-weight-bold">Layout Width</p>
                <div class="d-flex">
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="layout-width-full" name="layoutWidth" class="custom-control-input"
                            checked />
                        <label class="custom-control-label" for="layout-width-full">Full Width</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="layout-width-boxed" name="layoutWidth" class="custom-control-input" />
                        <label class="custom-control-label" for="layout-width-boxed">Boxed</label>
                    </div>
                </div>
            </div>
            <hr />
            <!-- Navbar -->
            <div class="customizer-navbar px-2">
                <div id="customizer-navbar-colors">
                    <p class="font-weight-bold">Navbar Color</p>
                    <ul class="list-inline unstyled-list">
                        <li class="color-box bg-white border selected" data-navbar-default=""></li>
                        <li class="color-box bg-primary" data-navbar-color="bg-primary"></li>
                        <li class="color-box bg-secondary" data-navbar-color="bg-secondary"></li>
                        <li class="color-box bg-success" data-navbar-color="bg-success"></li>
                        <li class="color-box bg-danger" data-navbar-color="bg-danger"></li>
                        <li class="color-box bg-info" data-navbar-color="bg-info"></li>
                        <li class="color-box bg-warning" data-navbar-color="bg-warning"></li>
                        <li class="color-box bg-dark" data-navbar-color="bg-dark"></li>
                    </ul>
                </div>
                <p class="navbar-type-text font-weight-bold">Navbar Type</p>
                <div class="d-flex">
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="nav-type-floating" name="navType" class="custom-control-input"
                            checked />
                        <label class="custom-control-label" for="nav-type-floating">Floating</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="nav-type-sticky" name="navType" class="custom-control-input" />
                        <label class="custom-control-label" for="nav-type-sticky">Sticky</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="nav-type-static" name="navType" class="custom-control-input" />
                        <label class="custom-control-label" for="nav-type-static">Static</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="nav-type-hidden" name="navType" class="custom-control-input" />
                        <label class="custom-control-label" for="nav-type-hidden">Hidden</label>
                    </div>
                </div>
            </div>
            <hr />
            <!-- Footer -->
            <div class="customizer-footer px-2">
                <p class="font-weight-bold">Footer Type</p>
                <div class="d-flex">
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="footer-type-sticky" name="footerType" class="custom-control-input" />
                        <label class="custom-control-label" for="footer-type-sticky">Sticky</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="footer-type-static" name="footerType" class="custom-control-input"
                            checked />
                        <label class="custom-control-label" for="footer-type-static">Static</label>
                    </div>
                    <div class="custom-control custom-radio mr-1">
                        <input type="radio" id="footer-type-hidden" name="footerType" class="custom-control-input" />
                        <label class="custom-control-label" for="footer-type-hidden">Hidden</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Customizer-->
    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
    <!-- BEGIN: Footer-->
    <footer class="footer footer-static footer-light"></footer>
    <button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
    <!-- END: Footer-->
</body>
<!-- END: Body-->

<script type="text/javascript">
    window.Laravel = {!! json_encode(['csrfToken' => csrf_token(),]) !!};
    window.Laravel.userId = {{auth()->user()->id}};
</script>

<!-- BEGIN: Vendor JS-->
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
<script type="text/javascript" src="{{ asset('app-assets/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/dataTables.bootstrap5.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/tables/datatable/dataTables.rowGroup.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/dataTables.fixedHeader.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/dataTables.fixedColumns.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/dataTables.buttons.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/jszip.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/pdfmake.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/vfs_fonts.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/buttons.html5.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/buttons.print.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/dataTables.select.min.js') }}"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/extensions/toastr.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/forms/spinner/jquery.bootstrap-touchspin.js') }}"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script type="text/javascript" src="{{ asset('app-assets/js/core/app-menu.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/core/app.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/customizer.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/forms/form-number-input.js') }}"></script>
<!-- END: Theme JS-->

<!-- BEGIN: Page JS-->
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/ui/ui-feather.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/forms/form-select2.js') }}"></script>
<!-- END: Page JS-->

<!-- BEGIN: Page Vendor JS-->
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.time.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/pickers/pickadate/legacy.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js') }}"></script>
<!-- END: Page Vendor JS-->

<script type="text/javascript" src="{{ asset('app-assets/selectpicker/js/bootstrap-select.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/selectpicker/js/bootstrap-select.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/components/components-collapse.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/extensions/ext-component-blockui.js') }}"></script>

<!--Begin Load Custom Javascripts-->
<script type="text/javascript" src="{{ asset('app-assets/js/validation.js') }}"></script>
<!--End Load Custom Javascripts-->

<script type="text/javascript" src="{{ asset('customjs/moment.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/moment.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/daterangepicker.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/highlight.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/quill.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/jquery-ui.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/jquery.highlight.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/dataTables.searchHighlight.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/forms/pickers/form-pickers.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/orgchart.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/pages/app-invoice.js') }}"></script>
<!-- END: Page JS-->

<!-- BEGIN: Page Vendor JS-->
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/forms/cleave/cleave.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/forms/cleave/addons/cleave-phone.us.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/forms/form-input-mask.js')  }}"></script>
<!-- END: Page Vendor JS-->

<script type="text/javascript" src="{{ asset('customjs/sweetalert2.all.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('customjs/table2excel.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/jquery.table2excel.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/jquery-explr-1.4.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/jquery.multiselect.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/scripts/charts/chart-chartjs.js')}}"></script>
<script type="text/javascript" src="{{ asset('app-assets/vendors/js/charts/chart.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('customjs/jquery.timepicker.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/hummingbird-treeview.js') }}"></script>

<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/exceljs.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/FileSaver.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/monthSelect.index.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/charts.loader.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/html2canvas.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/jspdf.umd.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/jspdf.plugin.autotable.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/html2pdf.bundle.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/export-scripts/ckeditor.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.plugin.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.calendars.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.calendars.plus.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.calendars.picker.js') }}"></script>

<!-- spa and salon calender -->
<script type="text/javascript" src="{{ asset('js/fullcalender.global.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.calendars.ethiopian.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery.calendars.ethiopian-am.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/multiselect.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/image-scripts/5.5.1-dropzone.js') }}"></script>
<script type="text/javascript" src="{{ asset('app-assets/js/image-scripts/js-image-zoom@0.7.0-js-image-zoom.js') }}"></script>

<!-- custom scripts -->
<script type="text/javascript" src="{{ asset('customjs/jquery.dualCalendar.js') }}"></script>
<script type="text/javascript" src="{{ asset('customjs/extended-script.js') }}"></script>
<script type="text/javascript">
    (function() {
        // 1. Get the session lifetime from Laravel (converted from minutes to milliseconds)
        const sessionLifetime = {{ config('session.lifetime') }} * 60 * 1000;

        // 2. Set a warning buffer (e.g., show a warning 30 seconds before logout, or redirect exactly at 0)
        const redirectTimeoutSec = sessionLifetime;

        // 3. Start the countdown timer
        let logoutTimer = setTimeout(function() {
            // Log out the user by redirecting them to your login or explicit logout route
            window.location.href = "{{ route('login') }}?expired=1";
        }, redirectTimeoutSec);

        // Optional: Reset timer on AJAX calls (so active users don't get kicked out)
        $(document).ajaxComplete(function() {
            clearTimeout(logoutTimer);
            logoutTimer = setTimeout(function() {
                window.location.href = "{{ route('login') }}?expired=1";
            }, redirectTimeoutSec);
        });
    })();
</script>
@yield('scripts')
</html>