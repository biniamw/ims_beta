@extends('layout.app1')
@section('title')
@endsection
@section('styles')
<link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
@endsection
@section('content')
    <div class="app-content content">
        <div class="row">
            <div class="col-12">
                <div class="card card-app-design">
                    <div class="card-header">
                            <h4 class="card-title">Member List</h4>
                    </div>
                </div>
                <div class="card card-app-design">
                    <div class="card-body">
                        <h4 class="card-title"></h4>
                    </div>

                    <div class="card-datatable">
                        <div class="tab-content">
                                <div style="width:98%; margin-left:1%" class="" id="table-block">
                                <table id="memberdatatables" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                            <th>Support</th>
                                            <th>Total</th>
                                            <th>QR</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            
                            
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script type="text/javascript">
    var membertables='';
    var gblIndex=0;
    $(document).ready(function () {
        memberlist();
    });
function memberlist() {
    membertables=$('#memberdatatables').DataTable({
    responsive: true,
    processing: true,
    serverSide: true,
    fixedHeader: true,
    searchHighlight: true,
    destroy:true,
    lengthMenu: [[50, 100], [50, 100]],
    "pagingType": "simple",
    language: { search: '', searchPlaceholder: "Search here"},
    dom:'<"row mt-75"' +
    '<"col-lg-12 col-xl-6" f>' +
    '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
    '>t' +
    '<"d-flex justify-content-between mx-2 row mb-1"' +
    '<"col-sm-12 col-md-3"i>' +'<"col-sm-12 col-md-6">' +
    '<"col-sm-12 col-md-3"p>' +
    '>',
    buttons: [
        {
        text:'<i data-feather="eye"></i> View Id',
        className: 'btn btn-gradient-info btn-sm addbutton',
        init: function (api, node, config) {
            $(node).removeClass('btn-secondary');
        }
        }
    ],
    ajax: {
    url: "{{ url('memberlist') }}",
    type: 'GET',
    beforeSend: function () { 
        cardSection.block({
            message:
            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
            css: {
            backgroundColor: 'transparent',
            color: '#fff',
            border: '0'
            },
            overlayCSS: {
            opacity: 0.5
            }
        });
    },
    complete: function () { 
        cardSection.block({
            message:
                '',
                timeout: 1,
                css: {
                backgroundColor: '',
                color: '',
                border: ''
                }, 
        });
        setFocus();
    },
},
columns: [
    { data:'DT_RowIndex'},
    { data: 'full_name', name: 'full_name',orderable: false },
    { data: 'phone', name: 'phone',orderable: false },
    { data: 'status', name: 'status',orderable: false },
    { data: 'amount', name: 'amount',orderable: false },
    { data: 'support', name: 'support',orderable: false },
    { data: 'total', name: 'total',orderable: false },
    { data: 'qrcode', name: 'qrcode',orderable: false },
],
columnDefs: [{
        targets: 7,
        data: "",
        render: function ( data, type, row, meta ) {
            return '-';
        }
    }],
});
}
    function setFocus(){ 
        $($('#memberdatatables tbody > tr')[gblIndex]).addClass('selected');  
    }
    $('#memberdatatables tbody').on('click', 'tr', function () {
            $('#memberdatatables tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
    });
</script>
@endsection
