@extends('layouts/layoutMaster')

@section('title', 'Spa Clients - Booking Calendar')


@section('page-style')
<style>
.card-header .d-flex {
    flex-wrap: nowrap;
    align-items: center;
    gap: 1rem;
}
.dataTables_wrapper .dataTables_filter {
    display: none; /* Hide default DataTable search */
}
</style>
@endsection

@section('content')
@can('Client-View')
  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Total Clients</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">21,459</h4>
                <span class="text-success">(+29%)</span>
              </div>
              <span>Last month analytics</span>
            </div>
            <span class="badge bg-label-primary rounded p-2">
              <i class="ti ti-user ti-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Inactive Clients</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">4,567</h4>
                <span class="text-success">(+18%)</span>
              </div>
              <span>Last month analytics</span>
            </div>
            <span class="badge bg-label-danger rounded p-2">
              <i class="ti ti-user-plus ti-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Active Clients</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">45</h4>
                <span class="text-danger">(-14%)</span>
              </div>
              <span>Last month analytics</span>
            </div>
            <span class="badge bg-label-success rounded p-2">
              <i class="ti ti-user-check ti-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Pending Users</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">237</h4>
                <span class="text-success">(+42%)</span>
              </div>
              <span>Last month analytics</span>
            </div>
            <span class="badge bg-label-warning rounded p-2">
              <i class="ti ti-user-exclamation ti-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Users List Table -->
    <div class="card">
     <div class="card-header border-bottom">

      <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center flex-grow-1">
          <input type="text" id="client-table-search" class="form-control" placeholder="Search Client" style="max-width: 300px;">
        </div>
        @can('Client-Add')
        <button class="btn btn-primary addbutton" data-bs-toggle="offcanvas" >+ Add New Client</button>
        @endcan
      </div>
    </div>
    <div class="card-datatable table-responsive m-4">
      <table id="clients-table" class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th><input type="checkbox"></th>
            <th>Client</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Phone Number</th>
            <th>Service</th>
            <th>Loyalty</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @php
            $clients = [
              [
                'avatar' => 'path/to/avatar1.jpg',
                'name' => 'Abebe Kebede',
                'id' => 'CLT00001/24-25',
                'gender' => 'Male',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Gym',
                'loyalty' => 'Silver',
                'status' => 'Active'
              ],
              [
                'avatar' => 'path/to/avatar2.jpg',
                'name' => 'Abebech Kebedech',
                'id' => 'CLT00001/24-25',
                'gender' => 'Female',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Gym',
                'loyalty' => 'Gold',
                'status' => 'Inactive'
              ],
              [
                'avatar' => 'path/to/avatar3.jpg',
                'name' => 'Abebe Kebede',
                'id' => 'CLT00001/24-25',
                'gender' => 'Male',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Spa',
                'loyalty' => 'Platinum',
                'status' => 'Active'
              ],
              [
                'avatar' => 'path/to/avatar4.jpg',
                'name' => 'Abebech Kebedech',
                'id' => 'CLT00001/24-25',
                'gender' => 'Female',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Gym, Spa',
                'loyalty' => 'Gold',
                'status' => 'Active'
              ],
              [
                'avatar' => 'path/to/avatar5.jpg',
                'name' => 'Abebech Kebedech',
                'id' => 'CLT00001/24-25',
                'gender' => 'Female',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Spa',
                'loyalty' => 'Diamond',
                'status' => 'Inactive'
              ],
              [
                'avatar' => 'path/to/avatar6.jpg',
                'name' => 'Abebe Kebede',
                'id' => 'CLT00001/24-25',
                'gender' => 'Male',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Spa',
                'loyalty' => 'Silver',
                'status' => 'Active'
              ],
              [
                'avatar' => 'path/to/avatar7.jpg',
                'name' => 'Abebech Kebedech',
                'id' => 'CLT00001/24-25',
                'gender' => 'Female',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Spa',
                'loyalty' => 'Platinum',
                'status' => 'Active'
              ],
              [
                'avatar' => 'path/to/avatar8.jpg',
                'name' => 'Abebe Kebede',
                'id' => 'CLT00001/24-25',
                'gender' => 'Male',
                'age' => 38,
                'phone' => '+251-911-12-1314',
                'service' => 'Gym',
                'loyalty' => 'Diamond',
                'status' => 'Active'
              ],
            ];
          @endphp
          @foreach($clients as $client)
            <tr>
              <td><input type="checkbox"></td>
              <td>
                <div class="d-flex align-items-center">
                  {{-- <img src="{{ $client['avatar'] }}" alt="avatar" class="rounded-circle me-2" width="40" height="40"> --}}
                  <div>
                    <div>{{ $client['name'] }}</div>
                    <small>{{ $client['id'] }}</small>
                  </div>
                </div>
              </td>
              <td>{{ $client['gender'] }}</td>
              <td>{{ $client['age'] }}</td>
              <td>{{ $client['phone'] }}</td>
              <td>{{ $client['service'] }}</td>
              <td>
                @if($client['loyalty'] === 'Silver')
                  <i class="ti ti-coin ti-sm text-warning"></i>
                @elseif($client['loyalty'] === 'Gold')
                  <i class="ti ti-trophy ti-sm text-warning"></i>
                @elseif($client['loyalty'] === 'Platinum')
                  <i class="ti ti-crown ti-sm text-success"></i>
                @elseif($client['loyalty'] === 'Diamond')
                  <i class="ti ti-diamond ti-sm text-info"></i>
                @endif
              </td>
              <td>
                @if($client['status'] === 'Active')
                  <span class="badge bg-success">Active</span>
                @else
                  <span class="badge bg-danger">Inactive</span>
                @endif
              </td>
              <td>
                @can('Client-View')
                <a href="#" class="text-muted"><i class="ti ti-eye ti-sm"></i></a>
                @endcan
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
@endcan
@endsection

@section('vendor-script')

@endsection

@section('page-script')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css"/>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>

<script type="text/javascript">

  $(document).ready(function () {
    var table = $('#clients-table').DataTable({
      columnDefs: [
        { orderable: false, targets: 0 },
        { orderable: false, targets: -1 }
      ],
      searching: false, // Disable default search box
      dom: "<'row mb-2 align-items-center'<'col-md-6 custom-search'><'col-md-6 d-flex justify-content-end text-end'B>>" +
           "rt" +
           "<'row'<'col-md-6'i><'col-md-6'p>>",
      buttons: [
        @can('Client-Add')
        {
          text: '+ Add New Client',
          className: 'btn btn-primary',
          action: function (e, dt, node, config) {
            var offcanvas = new bootstrap.Offcanvas(document.getElementById('addClientModal'));
            showAddClientModal();
          }
        }
        @endcan
      ]
    });

    // Inject the custom search input after DataTable is initialized
    $('.custom-search').html(`
      <div class="d-flex align-items-center flex-grow-1">
        <input type="text" id="client-table-search" class="form-control" placeholder="Search Client" style="max-width: 300px;">
      </div>
    `);

    // Make the custom search input work with DataTables
    $('#client-table-search').on('keyup', function () {
      table.search(this.value).draw();
    });
  });


  function showAddClientModal() {
    $('#addClientModal').modal('show');


  }
</script>
@endsection
