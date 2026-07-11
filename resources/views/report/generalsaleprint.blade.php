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
    <title>General sales Print</title>
    <link rel="apple-touch-icon" href="../../../app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="../../../app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../../../app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/themes/bordered-layout.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="../../../app-assets/css/pages/app-invoice-print.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="../../../assets/css/style.css">
    <!-- END: Custom CSS-->

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="blank-page">
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <div class="invoice-print p-3">
                    <div class="table-responsive mt-2">
                        <div class="col-12">
                            <table id="saleReportDatatables" class="display responsive" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <td colspan="12">
                                            <h4><p style="text-align:center; margin:top:-10px;color:#00cfe8;font-family: 'Segoe UI', Verdana, Helvetica, Sans-Serif;"><b>General Sales Report</b></p></h4>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="border: 1 px solid black;"><label strong style="font-size: 14px;">Date Range</label></td>
                                        <td colspan="3"><label id="daterangehead" strong style="font-size: 14px;"></label>From {{ $from }} to {{ $to }}</td>
                                        <td colspan="2"><label strong style="font-size: 14px;">Point of Sales</label></td>
                                        <td colspan="5"><label id="pointofsaleshead" strong style="font-size: 14px;"></label>{{ $store }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><label strong style="font-size: 14px;">Payment Type</label></td>
                                        <td colspan="3"><label id="paymenttypehead" strong style="font-size: 14px;"></label>{{ $paymentype }}</td>
                                        <td colspan="2"><label strong style="font-size: 14px;">Item Group</label></td>
                                        <td colspan="5"><label id="itemgrouphead" strong style="font-size: 14px;"></label>{{ $itemgroup }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="12" style="color:black; border-bottom-color: black;background-color:white;"></td>
                                    </tr>
                                        <tr style="color:white; border: 0.1px solid white;">
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Item Code</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Item Name</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Payment Type</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">UOM</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Store </th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Quantity</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Price</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Discount</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Sub Total</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Tax 15%</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Total Price</th>
                                        <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"></th>
                                    </tr>
                                </thead>
                                @foreach($query as $data)
                                <tbody>

                                <td>{{ $data->Code}}</td>
                                <td>{{ $data->Name }}</td>
                                <td>{{ $data->PaymentType }}</td>
                                <td>{{ $data->UOM }}</td>
                                <td>{{ $data->StoreName }}</td>
                                <td>{{ $data->Quantity }}</td>
                                <td>{{ $data->UnitPrice }}</td>
                                <td>{{ $data->Discount }}</td>
                                <td>{{ $data->SubTotal }}</td>
                                <td>{{ $data->Tax }}</td>
                                <td>{{ $data->TotalPrice }}</td>
                                <td>{{ $data->Category }}</td>
                                </tbody>
                                @endforeach
                                <tfoot>
                                    <tr></tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="../../../app-assets/js/scripts/pages/app-invoice-print.js"></script>
    <!-- END: Page JS-->
    <script type="text/javascript">
    $(document).ready(function() {
        var table = $("#saleReportDatatables").DataTable({
            paging: false,
            info: false,
            searching:false,
            columnDefs: [
                        {
                            targets: [0,1,2,3,4,5,6,7,8,9,10,11],
                            createdCell: function (td, cellData, rowData, row, col){
                            $(td).css('border', '0.1px solid black');
                            $(td).css('color', 'black');
                            $(td).css('font-size', '12px');
                            $(td).css('background', 'white');
                        }
                    },
                    {
                        targets: 11 ,
                        visible: false
                    }
                ],
        });
    });
    </script>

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
<!-- END: Body-->

</html>