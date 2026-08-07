@extends('layout.app1')
@section('title')
Treatment Package
@endsection
@section('styles')
<style>
    /* Grid view cards reuse app-ecommerce.css's .wishlist-items/.ecommerce-card
       (same classes appointments-list.blade.php's own Grid view uses) — no
       custom card CSS needed here, just the same hover/active treatment. */
    .tp-ecommerce-card:not(.border-primary):hover {
        border-color: #dee2e6 !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .1) !important;
        transform: translateY(-1px);
        transition: all .2s ease-in-out;
        cursor: pointer;
    }

    .tp-ecommerce-card {
        transition: all .2s ease-in-out;
    }

    /* Status accent on the left edge — only while NOT selected (:not(.border-primary))
       so it never fights the appointments-style all-around purple border/shadow a
       selected card gets; unselected cards would otherwise all look identical
       (plain border-light) with only the small status text to tell them apart. */
    .tp-ecommerce-card.status-pending:not(.border-primary) { border-left: 4px solid #ff9f43; }
    .tp-ecommerce-card.status-store_confirmed:not(.border-primary) { border-left: 4px solid #00cfe8; }
    .tp-ecommerce-card.status-issued:not(.border-primary) { border-left: 4px solid #28c76f; }
    .tp-ecommerce-card.status-rejected:not(.border-primary) { border-left: 4px solid #ea5455; }

    #tp_load_more_wrap {
        text-align: center;
        padding: 1rem 0 1.5rem;
    }

    #tp_grid_empty {
        text-align: center;
        color: #6e6b7b;
        padding: 3rem 1rem;
    }

    .tp-badge {
        font-size: .7rem;
        font-weight: 700;
        padding: .2rem .55rem;
        border-radius: 1rem;
        color: #fff;
        white-space: nowrap;
    }

    .tp-badge.status-pending { background: #ff9f43; }
    .tp-badge.status-store_confirmed { background: #00cfe8; }
    .tp-badge.status-issued { background: #28c76f; }
    .tp-badge.status-rejected { background: #ea5455; }

    .tp-items-table input.tp-qty-input {
        width: 90px;
    }

    #tp_action_log_panel {
        display: none;
        margin-top: .75rem;
    }

    #tp_action_log_panel .timeline {
        list-style: none;
        margin: 0;
        padding: 0;
        max-height: 260px;
        overflow-y: auto;
    }

    #tp_action_log_panel .timeline li {
        border-left: 2px solid #e4e4e7;
        padding: 0 0 .9rem .9rem;
        margin-left: .3rem;
        position: relative;
    }

    #tp_action_log_panel .timeline li::before {
        content: '';
        position: absolute;
        left: -5px;
        top: .2rem;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #7367f0;
    }

    #treatment_package_modal .modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>
@endsection
@section('content')
@csrf
@php
    $tpStats = [
        ['label' => 'Pending', 'key' => 'pendingCount', 'color' => 'warning'],
        ['label' => 'Store Confirmed', 'key' => 'storeConfirmedCount', 'color' => 'info'],
        ['label' => 'Issued', 'key' => 'issuedCount', 'color' => 'success'],
        ['label' => 'Rejected', 'key' => 'rejectedCount', 'color' => 'danger'],
    ];
@endphp
<div class="app-content content ecommerce-application fit-content">
    <div class="content-overlay"></div>
    <div class="content-body">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-4" style="text-align: left !important; align-items: center; padding: 10px 5px;">
                        <h3 class="card-title form_title">Treatment Package</h3>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-5" style="text-align: center !important;">
                        <ul class="nav nav-tabs justify-content-center" role="tablist" style="gap: 1px;">
                            <li class="nav-item">
                                <a class="nav-link active header-tab align-items-center justify-content-center" id="tp_grid_tab" data-toggle="tab" href="#tp_grid_pane" role="tab" title="Grid View" style="padding: 6px 10px; font-size: 0.85rem; gap: 4px;">
                                    <i class="fa-regular fa-th-large" style="font-size: 0.9rem;"></i>
                                    <span class="tab-text d-none d-sm-inline">Grid</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link header-tab align-items-center justify-content-center" id="tp_list_tab" data-toggle="tab" href="#tp_list_pane" role="tab" title="List View" style="padding: 6px 10px; font-size: 0.85rem; gap: 4px;">
                                    <i class="fa-regular fa-list" style="font-size: 0.9rem;"></i>
                                    <span class="tab-text d-none d-sm-inline">List</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3" style="text-align: right !important; align-items: center; padding: 10px 5px;">
                        <button type="button" class="btn btn-icon rounded-circle btn-flat-info waves-effect btn-sm" id="tp_refresh_btn"><i class="fas fa-sync-alt"></i></button>
                    </div>
                </div>

                <div class="row mt-1 border-bottom mx-n2 pl-1">
                    @foreach ($tpStats as $stat)
                        <div class="col-6 col-sm-3 col-lg custom-col mb-1">
                            <div class="stat-item">
                                <div class="media">
                                    <div class="avatar bg-light-{{ $stat['color'] }} mr-1">
                                        <div class="avatar-content">
                                            <i class="fa-regular fa-calendar fa-lg"></i>
                                        </div>
                                    </div>
                                    <div class="media-body my-auto mr-1">
                                        <h6 class="font-weight-bolder mb-0">{{ $summary[$stat['key']] ?? 0 }}</h6>
                                        <p class="card-text font-small-3 mb-0" title="{{ $stat['label'] }}">{{ $stat['label'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="tab-content" id="tp_tab_content">
                    <div class="tab-pane show active" id="tp_grid_pane" role="tabpanel">
                        <div class="row mx-0 mt-1 mb-1 p-1 border rounded" style="border-color: #ebe9f1 !important;">
                            <div class="col-12 d-flex flex-wrap align-items-center justify-content-start p-0" style="gap: 12px;">
                                <div style="flex: 1; min-width: 200px; max-width: 260px;">
                                    <input type="text" id="tp_search" class="form-control form-control-sm" placeholder="Search booking #, client, service..." style="border-color: #d8d6de; height: 38px;">
                                </div>
                                <div style="flex: 1; min-width: 180px; max-width: 220px;">
                                    <select id="tp_status_filter" class="selectpicker form-control form-control-sm" multiple data-actions-box="true" title="Select Status" data-style="btn-white border-secondary" style="height: 38px;">
                                        <option value="pending">Pending</option>
                                        <option value="store_confirmed">Store Confirmed</option>
                                        <option value="issued">Issued</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div>
                                    <button type="button" id="tp_reset_filters" class="btn btn-outline-secondary btn-sm" style="height: 38px; font-weight: 500; padding: 0 15px;">RESET</button>
                                </div>
                            </div>
                        </div>

                        <section id="tp_grid" class="grid-view wishlist-items mt-1 p-1 bg-light rounded-border mx-0 fit-content"></section>
                        <div id="tp_grid_empty" style="display:none;">No treatment package requests found.</div>
                        <div id="tp_load_more_wrap" style="display:none;">
                            <button type="button" id="tp_load_more" class="btn btn-outline-primary btn-sm">Load more</button>
                        </div>
                    </div>

                    <div class="tab-pane" id="tp_list_pane" role="tabpanel">
                        <div class="card shadow-none mb-0">
                            <div class="table-responsive">
                                <table id="tp_list_table" class="display table-bordered table-striped table-hover defaultdatatable mb-0 mobile-dt w-100">
                                    <thead class="bg-light text-nowrap">
                                        <tr>
                                            <th>TP #</th>
                                            <th>Booking #</th>
                                            <th>Type</th>
                                            <th>Client</th>
                                            <th>Category</th>
                                            <th>Service</th>
                                            <th>Floor</th>
                                            <th>Room</th>
                                            <th>Status</th>
                                            <th>Requested At</th>
                                            <th class="text-center">Action</th>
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
</div>

<!-- Treatment Package Information modal — same custom-mod-*/card-profile/
     infotbl/info_lbl classes (all from customcss/cardcustom.css, already
     loaded globally by layout.app1) and dropup Actions footer button
     appointmentInfoModal (dn_patient/appointments-list.blade.php) uses,
     just with Treatment Package's own fields instead of patient/visit ones. -->
<div class="modal fade text-left" id="treatment_package_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="treatment_package_modal_title" aria-hidden="true">
    <div class="modal-dialog custom-mod-dialog custom-mod-dialog-scrollable modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content custom-mod-content">
            <div class="modal-header custom-mod-header">
                <div class="row w-100 m-0 d-flex align-items-center">
                    <div class="col-8 p-0 text-left">
                        <h5 class="modal-title form_title" id="treatment_package_modal_title">Treatment Package Information</h5>
                    </div>
                    <div class="col-4 p-0 text-right">
                        <span class="form_title" id="tp_modal_number_label"></span>
                        <span class="form_title ml-1" id="tp_modal_status_label"></span>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body custom-mod-body fit-content scroll scrdiv">
                <section>
                    <div class="d-flex justify-content-between align-items-center mb-1 cursor-pointer border-bottom pb-50"
                         data-toggle="collapse" data-target="#tp_basic_info_collapse" aria-expanded="true">
                        <h5 class="mb-0 form_title">
                            <i class="fas fa-circle-info mr-50"></i> Basic Information
                        </h5>
                        <div class="d-flex align-items-center header-tab">
                            <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                            <div class="collapse-icon">
                                <i class="fas fa-minus-circle text-secondary toggle-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="collapse show" id="tp_basic_info_collapse">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg">
                                    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom py-1">
                                        <h4 class="form_title mb-0">
                                            <i class="fas fa-spa mr-50 text-secondary"></i>Booking Information
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl" style="width:100%; font-size:12px;">
                                            <tr><td><label class="info_lbl">TP #</label></td><td><label class="info_lbl" id="tp_number" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Booking #</label></td><td><label class="info_lbl" id="tp_booking_code" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Client</label></td><td><label class="info_lbl" id="tp_client" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Service Type</label></td><td><label class="info_lbl" id="tp_type_label" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Category</label></td><td><label class="info_lbl" id="tp_category" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Service</label></td><td><label class="info_lbl" id="tp_service" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Floor</label></td><td><label class="info_lbl" id="tp_floor" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Room</label></td><td><label class="info_lbl" id="tp_room" style="font-weight:bold;"></label></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg">
                                    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom py-1">
                                        <h4 class="form_title mb-0">
                                            <i class="fas fa-clock-rotate-left mr-50 text-secondary"></i>Status Information
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl" style="width:100%; font-size:12px;">
                                            <tr><td><label class="info_lbl">Requested Date</label></td><td><label class="info_lbl" id="tp_requested_at" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Requested By</label></td><td><label class="info_lbl" id="tp_requested_by" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Issued Date</label></td><td><label class="info_lbl" id="tp_issued_date" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Issued By</label></td><td><label class="info_lbl" id="tp_issued_by" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Received Date</label></td><td><label class="info_lbl" id="tp_received_date" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Received By</label></td><td><label class="info_lbl" id="tp_received_by" style="font-weight:bold;"></label></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-1">
                    <div class="d-flex align-items-center mb-1 border-bottom pb-50">
                        <h5 class="mb-0 form_title">
                            <i class="fas fa-boxes-stacked mr-50"></i> Items
                        </h5>
                    </div>
                    <div class="card card-profile shadow-none border rounded-lg mb-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 tp-items-table" id="tp_items_table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty Requested</th>
                                        <th>Qty Issued</th>
                                        <th>Unit</th>
                                        <th>Unit Cost</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tp_items_body"></tbody>
                            </table>
                        </div>
                    </div>
                    <div id="tp_action_log_panel">
                        <strong class="d-block mb-1 mt-1">User Action Log</strong>
                        <ul class="timeline" id="tp_action_log_list"></ul>
                    </div>
                </section>
            </div>
            <div class="modal-footer custom-mod-footer">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align:left">
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn form_btn" id="tp_actions_dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp;Actions</span>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="tp_actions_dropdown">
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_view_log_action">
                                            <i class="fa-solid fa-eye mr-50"></i> User Action Log
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_edit_action">
                                            <i class="fa-sharp fa-solid fa-pen mr-25"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_issue_action">
                                            <i class="fa-sharp fa-solid fa-check mr-25"></i> Issue
                                        </a>
                                    </li>
                                </ul>
                                <button type="button" class="btn btn-primary btn-sm ml-2" id="tp_save_edit" style="display:none;">Save</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm ml-1" id="tp_cancel_edit" style="display:none;">Cancel</button>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align:right">
                            <button type="button" class="btn btn-danger form_btn" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(function () {
        const statusLabels = {
            pending: 'Pending',
            store_confirmed: 'Store Confirmed',
            issued: 'Issued',
            rejected: 'Rejected'
        };

        let currentSearch = '';
        let currentPage = 1;
        let isEditing = false;
        let activeRequestId = null;
        let listTable = null;

        $('#tp_status_filter').selectpicker();

        function escapeHtml(value) {
            return $('<div>').text(value == null ? '' : String(value)).html();
        }

        function currentStatusFilter() {
            return $('#tp_status_filter').val() || [];
        }

        const statusTextClasses = {
            pending: 'text-warning',
            store_confirmed: 'text-info',
            issued: 'text-success',
            rejected: 'text-danger'
        };

        // Same .ecommerce-card structure appointments-list.blade.php's own
        // Grid view renders into #wishlist (selected-card border/indicator-
        // line included, plain colored-text status instead of a badge
        // pill) — reuses app-ecommerce.css (already loaded by layout.app1)
        // instead of one-off card CSS here.
        function renderCard(item) {
            const isSelected = String(item.id) === String(activeRequestId);
            const cardActiveClasses = isSelected ? 'border-primary shadow bg-white' : 'border-light shadow-sm bg-white';
            const innerContainerBorder = isSelected ? 'border-primary' : 'border-light';
            const selectedIndicatorLine = isSelected
                ? '<div class="selected-indicator-line position-absolute w-100 bg-primary rounded-top p-0 top-0 left-0" style="height: 5px; z-index: 10;"></div>'
                : '';
            const statusClass = statusTextClasses[item.status] || 'text-secondary';

            return `
                <div class="card ecommerce-card mb-1 position-relative rounded tp-ecommerce-card status-${item.status} ${cardActiveClasses}" data-id="${item.id}">
                    ${selectedIndicatorLine}
                    <div class="card-header p-1 border-bottom">
                        <table class="infotbl w-100">
                            <tbody>
                                <tr>
                                    <td class="p-0" style="vertical-align: middle;">
                                        <a href="javascript:void(0)" class="tp-open-details text-info font-small-3" data-id="${item.id}" title="View Treatment Package" style="display: inline-block; text-decoration: underline;">
                                            <i class="fa-solid fa-hashtag"></i>${escapeHtml(item.tp_number)}
                                        </a>
                                        <div class="mt-25 d-flex align-items-center flex-wrap gap-25">
                                            <span class="${statusClass} font-weight-bolder">${escapeHtml(item.status_label)}</span>
                                        </div>
                                    </td>
                                    <td class="p-0 text-right" style="vertical-align: middle;">
                                        <span class="text-secondary font-weight-bold font-small-2" title="${escapeHtml(item.type_label)}" style="display: block; margin-bottom: 2px;">
                                            <i class="fa-regular fa-folder-open mr-50 text-primary"></i> ${escapeHtml(item.type_label)}
                                        </span>
                                        <span class="text-muted font-weight-bold font-small-2" title="Booking #: ${escapeHtml(item.booking_code)}">
                                            ID: ${escapeHtml(item.booking_code)}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-50">
                                <h6 class="font-weight-bolder text-dark mb-25" title="${escapeHtml(item.client_name)}">
                                    ${escapeHtml(item.client_name)}
                                </h6>
                            </div>
                            <div class="card-content p-50 rounded border mb-75 bg-light ${innerContainerBorder}">
                                <table class="infotbl w-100">
                                    <tbody>
                                        <tr>
                                            <td class="pr-1">Category:</td>
                                            <td><span class="text-dark font-weight-bolder">${escapeHtml(item.category_name)}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="pr-1">Service:</td>
                                            <td><span class="font-weight-bold">${escapeHtml(item.service_name)}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="pr-1">Floor:</td>
                                            <td>${escapeHtml(item.floor)}</td>
                                        </tr>
                                        <tr>
                                            <td class="pr-1">Room:</td>
                                            <td>${escapeHtml(item.room_name)}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>`;
        }

        function loadList(reset) {
            if (reset) {
                currentPage = 1;
                $('#tp_grid').empty();
            }

            $.get("{{ url('/treatment_package/list') }}", {
                status: currentStatusFilter(),
                search: currentSearch,
                page: currentPage
            }).done(function (res) {
                const rows = res.data || [];
                $('#tp_grid').append(rows.map(renderCard).join(''));
                $('#tp_grid_empty').toggle(currentPage === 1 && rows.length === 0);
                $('#tp_load_more_wrap').toggle(!!res.has_more);
            });
        }

        function initListTable() {
            if (listTable) {
                return;
            }

            listTable = $('#tp_list_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('/treatment_package/datatable') }}",
                    data: function (d) {
                        d.status_filter = currentStatusFilter();
                    }
                },
                columns: [
                    { data: 'tp_number', name: 'tp_number' },
                    { data: 'booking_code', name: 'booking_code' },
                    { data: 'type_label', name: 'type_label' },
                    { data: 'client_name', name: 'client_name' },
                    { data: 'category_name', name: 'category_name' },
                    { data: 'service_name', name: 'service_name' },
                    { data: 'floor', name: 'floor' },
                    { data: 'room_name', name: 'room_name' },
                    { data: 'status_label', name: 'status_label', orderable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ]
            });
        }

        $('#tp_grid_tab').on('shown.bs.tab', function () {
            loadList(true);
        });

        $('#tp_list_tab').on('shown.bs.tab', function () {
            initListTable();
            listTable.ajax.reload();
        });

        $('#tp_status_filter').on('changed.bs.select', function () {
            if ($('#tp_list_pane').hasClass('active')) {
                initListTable();
                listTable.ajax.reload();
            } else {
                loadList(true);
            }
        });

        $('#tp_reset_filters').on('click', function () {
            $('#tp_search').val('');
            currentSearch = '';
            $('#tp_status_filter').selectpicker('deselectAll');
            loadList(true);
            if (listTable) {
                listTable.ajax.reload();
            }
        });

        $('#tp_refresh_btn').on('click', function () {
            if ($('#tp_list_pane').hasClass('active')) {
                initListTable();
                listTable.ajax.reload();
            } else {
                loadList(true);
            }
        });

        let searchTimer = null;
        $('#tp_search').on('input', function () {
            clearTimeout(searchTimer);
            const value = $(this).val();
            searchTimer = setTimeout(function () {
                currentSearch = value;
                loadList(true);
            }, 350);
        });

        $('#tp_load_more').on('click', function () {
            currentPage++;
            loadList(false);
        });

        function exitEditMode() {
            isEditing = false;
            $('#tp_save_edit, #tp_cancel_edit').hide();
            $('#tp_actions_dropdown').show();
        }

        function renderItemsRow(item, editable) {
            const qtyCell = editable
                ? `<input type="number" step="0.001" min="0.001" class="form-control form-control-sm tp-qty-input" data-item-id="${item.id}" value="${item.qty_requested}">`
                : escapeHtml(item.qty_requested);

            return `
                <tr>
                    <td>${escapeHtml(item.name)}</td>
                    <td>${qtyCell}</td>
                    <td>${item.qty_issued != null ? escapeHtml(item.qty_issued) : '<span class="text-muted">N/A</span>'}</td>
                    <td>${escapeHtml(item.unit)}</td>
                    <td>${item.unit_cost != null ? escapeHtml(item.unit_cost) : '<span class="text-muted">N/A</span>'}</td>
                    <td>${item.total_cost != null ? escapeHtml(item.total_cost) : '<span class="text-muted">N/A</span>'}</td>
                </tr>`;
        }

        let activeDetails = null;

        function renderModal(details, editable) {
            activeDetails = details;

            $('#tp_modal_number_label').text(details.tp_number);
            $('#tp_modal_status_label')
                .text(statusLabels[details.status] || details.status)
                .attr('class', 'form_title ml-1 font-weight-bolder ' + (statusTextClasses[details.status] || 'text-secondary'));
            $('#tp_number').text(details.tp_number);
            $('#tp_booking_code').text(details.booking_code);
            $('#tp_client').text(details.client_name);
            $('#tp_type_label').text(details.type_label);
            $('#tp_category').text(details.category_name);
            $('#tp_service').text(details.service_name);
            $('#tp_floor').text(details.floor);
            $('#tp_room').text(details.room_name);
            $('#tp_requested_at').text(details.requested_at);
            $('#tp_requested_by').text(details.requested_by);
            $('#tp_issued_date').text(details.approved_at || 'N/A');
            $('#tp_issued_by').text(details.approved_by || 'N/A');
            $('#tp_received_date').text(details.received_at || 'N/A');
            $('#tp_received_by').text(details.received_by || 'N/A');

            $('#tp_items_body').html((details.items || []).map(function (item) {
                return renderItemsRow(item, editable);
            }).join(''));

            $('#tp_issue_action').toggle(!!details.can_issue);
            $('#tp_edit_action').toggle(!!details.can_edit);

            $('#tp_action_log_panel').hide();
        }

        // Direct DOM toggle instead of a full grid re-fetch — same
        // border-primary/shadow + top indicator-line treatment
        // renderCard() gives a selected item, just applied in place so
        // picking a different card doesn't require reloading the list.
        function updateCardSelection(id) {
            $('#tp_grid .tp-ecommerce-card').each(function () {
                const $card = $(this);
                const selected = String($card.data('id')) === String(id);

                $card.toggleClass('border-primary shadow', selected)
                    .toggleClass('border-light shadow-sm', !selected);
                $card.find('.selected-indicator-line').remove();
                if (selected) {
                    $card.prepend('<div class="selected-indicator-line position-absolute w-100 bg-primary rounded-top p-0 top-0 left-0" style="height: 5px; z-index: 10;"></div>');
                }
                $card.find('.card-content').toggleClass('border-primary', selected).toggleClass('border-light', !selected);
            });
        }

        function openDetails(id) {
            activeRequestId = id;
            updateCardSelection(id);
            exitEditMode();

            $.get("{{ url('/treatment_package') }}/" + encodeURIComponent(id) + "/details").done(function (details) {
                renderModal(details, false);
                $('#treatment_package_modal').modal('show');
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to load treatment package.');
                }
            });
        }

        $(document).on('click', '.tp-open-details', function () {
            openDetails($(this).data('id'));
        });

        // TEMP: Edit/Issue/User Action Log are stubbed to "Under development"
        // for the client demo — real handlers are unchanged below, just
        // short-circuited before they run. Remove these three early
        // returns (and showUnderDevelopment()) to re-enable them.
        function showUnderDevelopment() {
            if (typeof toastr !== 'undefined') {
                toastr.info('Under development.');
            }
        }

        $('#tp_edit_action').on('click', function (e) {
            e.preventDefault();
            showUnderDevelopment();
            return;

            if (!activeDetails) {
                return;
            }

            isEditing = true;
            $('#tp_items_body').html((activeDetails.items || []).map(function (item) {
                return renderItemsRow(item, true);
            }).join(''));
            $('#tp_save_edit, #tp_cancel_edit').show();
            $('#tp_actions_dropdown').hide();
        });

        $('#tp_cancel_edit').on('click', function () {
            exitEditMode();
            $('#tp_items_body').html((activeDetails.items || []).map(function (item) {
                return renderItemsRow(item, false);
            }).join(''));
        });

        $('#tp_save_edit').on('click', function () {
            const items = $('#tp_items_body .tp-qty-input').map(function () {
                return { id: $(this).data('item-id'), qty_requested: $(this).val() };
            }).get();

            if (!items.length) {
                return;
            }

            $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/update-items", {
                _token: $('input[name="_token"]').first().val(),
                items: items
            }).done(function (res) {
                if (typeof toastr !== 'undefined') {
                    toastr.success(res.message || 'Updated.');
                }
                exitEditMode();
                openDetails(activeRequestId);
                loadList(true);
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to update.');
                }
            });
        });

        $('#tp_issue_action').on('click', function (e) {
            e.preventDefault();
            showUnderDevelopment();
            return;

            if (!activeRequestId) {
                return;
            }

            Swal.fire({
                title: 'Issue this treatment package?',
                text: 'This deducts stock and moves the request to Store Confirmed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Issue',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (!result.isConfirmed) {
                    return;
                }

                $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/issue", {
                    _token: $('input[name="_token"]').first().val()
                }).done(function (res) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message || 'Issued.');
                    }
                    openDetails(activeRequestId);
                    loadList(true);
                }).fail(function (xhr) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(xhr.responseJSON?.message || 'Failed to issue.');
                    }
                });
            });
        });

        $('#tp_view_log_action').on('click', function (e) {
            e.preventDefault();
            showUnderDevelopment();
            return;

            if (!activeRequestId) {
                return;
            }

            $.get("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/log").done(function (res) {
                const log = res.log || [];
                $('#tp_action_log_list').html(log.length
                    ? log.map(function (entry) {
                        return `<li><div><strong>${escapeHtml(entry.action)}</strong> — ${escapeHtml(entry.user)}</div>
                                <div class="text-muted small">${escapeHtml(entry.time)}</div>
                                ${entry.reason ? '<div class="small">' + escapeHtml(entry.reason) + '</div>' : ''}</li>`;
                    }).join('')
                    : '<li class="text-muted">No log entries yet.</li>');
                $('#tp_action_log_panel').show();
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to load log.');
                }
            });
        });

        loadList(true);
    });
</script>
@endsection
