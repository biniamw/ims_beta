@extends('layout.app1')
@section('title')
@endsection
@section('styles')
<link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
@endsection
@section('content')
    <div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card card-app-design">
                        <div class="card-header">
                            <h4 class="card-title"></h4>
                        </div>
                        <div class="row" style="margin-left:1%; margin-right:1%; margin-top:-2%;">
                            <div class="col-xl-4 col-lg-12">
                                <h3 class="card-title">Asset Management
                                    <input type="hidden" name="currentdate" id="currentdate" class="form-control" value="{{ $todayDate }}" readonly />
                                    <button type="button"
                                        class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm"
                                        onclick="refreshmaintables()"><i data-feather="refresh-cw"></i></button>
                                </h3>
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12">
                                        <label strong style="font-size: 12px;font-weight:bold;">Fiscal Year</label>
                                        <select class="select2 form-control" name="fiscalyear" id="fiscalyear">
                                            @foreach ($fiscalyears as $fiscalyears)
                                                <option value="{{ $fiscalyears->FiscalYear }}">
                                                    {{ $fiscalyears->Monthrange }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-12">
                            </div>
                            <div class="col-xl-5 col-lg-12">
                            </div>
                            <div class="col-xl-12 col-lg-12">
                                <div class="card-datatable">
                                    <div style="width:98%; margin-left:1%" class="" id="table-block">
                                        <table id="salesorderdatatables"
                                            class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                            style="width:100%" >
                                            <thead>
                                                <tr>
                                                    <th>Asset ID</th>
                                                    <th>Asset Name</th>
                                                    <th>Asset Type</th>
                                                    <th>Serial Number</th>
                                                    <th>Location</th>
                                                    <th>Purchase Date</th>
                                                    <th>Purchase Cost</th>
                                                    <th>Vendor</th>
                                                    <th>Warranty Expiry</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>AM-000001/24-25</td>
                                                    <td>Laptop Dell XPS</td>
                                                    <td>Electronics</td>
                                                    <td>SN123456</td>
                                                    <td>Office A</td>
                                                    <td>2022-01-15</td>
                                                    <td>$1,200</td>
                                                    <td>Dell Inc.</td>
                                                    <td>2025-01-15</td>
                                                    <td>Active</td>
                                                </tr>
                                                <tr>
                                                    <td>AM-000002/24-25</td>
                                                    <td>Forklift</td>
                                                    <td>Machinery</td>
                                                    <td>SN789012</td>
                                                    <td>Warehouse B</td>
                                                    <td>2021-05-20</td>
                                                    <td>$15,000</td>
                                                    <td>Toyota</td>
                                                    <td>2024-05-20</td>
                                                    <td>Active</td>
                                                </tr>
                                                <tr>
                                                    <td>AM-000003/24-25</td>
                                                    <td>Office Desk</td>
                                                    <td>Furniture</td>
                                                    <td>SN345678</td>
                                                    <td>Office C</td>
                                                    <td>2021-05-20</td>
                                                    <td>$15,000</td>
                                                    <td>IKEA</td>
                                                    <td>2024-05-20</td>
                                                    <td>Active</td>
                                                </tr>
                                                <tr>
                                                    <td>AM-000004/24-25</td>
                                                    <td>Company Vehicle</td>
                                                    <td>Vehicle</td>
                                                    <td>SN901234</td>
                                                    <td>Garage</td>
                                                    <td>2021-05-20</td>
                                                    <td>$15,000</td>
                                                    <td>Toyota</td>
                                                    <td>2024-05-20</td>
                                                    <td>Active</td>
                                                </tr>
                                                <tr>
                                                    <td>AM-000005/24-25</td>
                                                    <td>Printer HP Lase</td>
                                                    <td>Machinery</td>
                                                    <td>SN789012</td>
                                                    <td>Office  B</td>
                                                    <td>2021-05-20</td>
                                                    <td>$15,000</td>
                                                    <td>HP</td>
                                                    <td>2024-05-20</td>
                                                    <td>Active</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection

@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#salesorderdatatables').DataTable();

        });
    </script>
@endsection
