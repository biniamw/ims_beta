@extends('layout.app1')

@section('title')
@endsection
@section('content')

    <!-- BEGIN: Content-->
    <div class="app-content content">
       
        <div class="content-wrapper">
              <!-- Default Breadcrumb Starts -->
                <section id="default-breadcrumb">
                   <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">General Sales Report</h4>
                            </div>
                            <div class="card-body">
                                <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('saleReport') }}">General Sales</a></li>
                                    <li class="breadcrumb-item"><a href="{{ url('salesdetailview') }}">Sales Detail</a></li>
                                    <li class="breadcrumb-item"><a href="{{ url('salebycustomer') }}">Sales By Customer</a></li>
                                    <li class="breadcrumb-item"><a href="{{ url('salebyitem') }}">Sales By By Item</a></li>
                                    <li class="breadcrumb-item"><a href="{{ url('witholdView') }}">Sales By Deduct</a></li>
                                </ol>
                                </nav>
                            </div>
                            </div>
                        </div>
                  </div>
                  <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header border-bottom">
                                <h4 class="card-title">General Sales</h4>
                                <button class="btn btn-primary btn-sm" onclick="printDiv('printable')" ><i data-feather='printer'></i>
                                    Print
                                </button>
                            </div>
                            
                            <div class="card-datatable" id="print-demo" style="height:300ox; overflow-x: scroll;">
            
                               @php
                                   $report->render();
                               @endphp
                            </div>
                        </div>
                    </div>
                </div>
              </section>

        </div>    <!-- Default Breadcrumb Ends -->
    </div>
 

      <!-- END: Content-->
 @endsection
    @section('scripts')
        <script type="text/javascript">
            function printDiv(divName)
                    {
                        var printContents = document.getElementById(divName).innerHTML;
                        var originalContents = document.body.innerHTML;            
                        document.body.innerHTML = printContents; 
                       // var WinPrint = window.open('', '', 'width=800,height=600');           
                        window.print();            
                        document.body.innerHTML = originalContents;
               
                    }

        </script>

    @endsection

