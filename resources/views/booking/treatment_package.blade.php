@extends('layout.app1')
@section('title')
Treatment Package
@endsection
@section('styles')
<style>
    /* Same mobile modal treatment appointments-list.blade.php's own <style>
       block defines (local to that page, so not inherited here despite
       #treatment_package_modal already using the same custom-mod-* class
       names) — full-screen, flex-column, sticky footer below 667px; the
       right-slide Issue modal collapses to a plain full-width sheet below
       768px, matching .modal-slide-in's own breakpoint. */
    @media (max-width: 768px) {
        .modal-slide-in {
            transform: none !important;
            right: auto !important;
            left: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            margin: 0 !important;
        }

        .modal-slide-in .custom-mod-dialog {
            width: 100vw !important;
            max-width: 100vw !important;
            margin: 0 !important;
            transform: none !important;
        }

        #tp_issue_modal .modal-dialog {
            width: 100vw !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            right: 0 !important;
        }
    }

    @media (max-width: 667px) {
        .custom-mod-dialog {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
        }

        .custom-mod-content {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 100% !important;
            height: 100dvh !important;
            max-height: 100dvh !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            overflow: hidden !important;
            position: relative !important;
        }

        .custom-mod-header {
            flex: 0 0 auto !important;
            position: relative !important;
            z-index: 2 !important;
        }

        .custom-mod-footer {
            flex: 0 0 auto !important;
            position: sticky !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 10 !important;
            background: #fff !important;
            box-shadow: 0 -2px 6px rgba(0, 0, 0, .08) !important;
        }

        .custom-mod-body {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }

        .custom-mod-dialog-scrollable,
        .custom-mod-dialog-scrollable .custom-mod-content {
            height: 100% !important;
            height: 100dvh !important;
            max-height: 100dvh !important;
        }

        .modal-slide-in {
            transform: none !important;
            right: auto !important;
            left: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            margin: 0 !important;
        }

        .modal-slide-in .custom-mod-dialog {
            width: 100vw !important;
            max-width: 100vw !important;
            margin: 0 !important;
            transform: none !important;
        }

        .modal.show {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        body.modal-open {
            padding-right: 0 !important;
            overflow: hidden !important;
        }

        /* Right-slide Issue modal — same full-screen/sticky-footer
           treatment as the custom-mod-* modals above, just scoped to its
           own plain .modal-dialog/.modal-content/.modal-footer since it
           doesn't use those shared classes. */
        #tp_issue_modal .modal-dialog {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            height: 100% !important;
            height: 100dvh !important;
            margin: 0 !important;
        }

        #tp_issue_modal .modal-content {
            border-radius: 0 !important;
        }

        #tp_issue_modal .modal-footer {
            position: sticky !important;
            bottom: 0 !important;
            z-index: 10 !important;
            background: #fff !important;
            box-shadow: 0 -2px 6px rgba(0, 0, 0, .08) !important;
        }

        /* Filters row — each control goes full-width and stacks instead of
           the fixed min/max-width flex items wrapping awkwardly on a
           narrow phone screen. */
        #tp_grid_pane .d-flex.flex-wrap > div {
            min-width: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }
    }

    /* Grid view cards reuse app-ecommerce.css's .wishlist-items/.ecommerce-card
       (same classes appointments-list.blade.php's own Grid view uses) — no
       custom card CSS needed here, just the same hover/active treatment.
       .wishlist-items on its own forces a rigid 4-column grid
       (grid-template-columns: 1fr 1fr 1fr 1fr in app-ecommerce.css),
       narrower than this page's cards need with 8 rows of fields packed
       in — overridden here to a responsive, wider minimum per card. */
    #tp_grid.grid-view.wishlist-items {
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        column-gap: 1.5rem;
    }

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
    .tp-ecommerce-card.status-returned:not(.border-primary) { border-left: 4px solid #82868b; }
    .tp-ecommerce-card.status-received:not(.border-primary) { border-left: 4px solid #28c76f; }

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
    .tp-badge.status-returned { background: #82868b; }
    .tp-badge.status-received { background: #28c76f; }

    .tp-items-table input.tp-qty-input {
        width: 90px;
    }

    #treatment_package_modal .modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Right-slide panel — same #add_consent_modal.right-slide treatment
       spa_settings.blade.php uses, just permanently on (this modal is
       always a slide-in panel, never a centered one). */
    #tp_issue_modal .modal-dialog {
        position: fixed;
        top: 0.75rem;
        right: 0.75rem;
        bottom: 0.75rem;
        left: auto;
        width: clamp(520px, 50vw, 820px);
        max-width: clamp(520px, 50vw, 820px);
        min-width: 480px;
        height: calc(100vh - 1.5rem);
        margin: 0;
    }

    #tp_issue_modal.fade .modal-dialog {
        transform: translate3d(28px, 0, 0);
        opacity: 0;
        transition: transform 0.22s ease, opacity 0.22s ease;
    }

    #tp_issue_modal.show .modal-dialog {
        transform: translate3d(0, 0, 0);
        opacity: 1;
    }

    #tp_issue_modal .modal-content {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    #tp_issue_modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    #tp_issue_modal .modal-footer {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .tp-issue-qty-input {
        width: 100px;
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
        ['label' => 'Received', 'key' => 'receivedCount', 'color' => 'success'],
        ['label' => 'Rejected', 'key' => 'rejectedCount', 'color' => 'danger'],
        ['label' => 'Returned', 'key' => 'returnedCount', 'color' => 'secondary'],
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
                                        <option value="received">Received</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="returned">Returned</option>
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
                                            <tr><td><label class="info_lbl">Requested By</label></td><td><label class="info_lbl" id="tp_requested_by" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Requested Date</label></td><td><label class="info_lbl" id="tp_requested_at" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Issued By</label></td><td><label class="info_lbl" id="tp_issued_by" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Issued Date</label></td><td><label class="info_lbl" id="tp_issued_date" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Received By</label></td><td><label class="info_lbl" id="tp_received_by" style="font-weight:bold;"></label></td></tr>
                                            <tr><td><label class="info_lbl">Received Date</label></td><td><label class="info_lbl" id="tp_received_date" style="font-weight:bold;"></label></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-1">
                    <div class="card card-profile shadow-none border rounded-lg mb-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped table-hover mb-0 w-100 mobile-dt tp-items-table" id="tp_items_table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Item Code</th>
                                        <th>Service Status</th>
                                        <th>Qty Requested</th>
                                        <th>Qty Issued</th>
                                        <th>Unit</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tp_items_body"></tbody>
                            </table>
                        </div>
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
                                            <i class="fa-solid fa-history mr-50"></i> View User Log
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_issue_action">
                                            <i class="fa-sharp fa-solid fa-check mr-25"></i> Issue
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_undo_issue_action" style="display:none;">
                                            <i class="fa-solid fa-rotate-left mr-50"></i> Undo Issue
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_return_action" style="display:none;">
                                            <i class="fa-solid fa-arrow-rotate-left mr-50"></i> Return
                                        </a>
                                    </li>
                                </ul>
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

<!-- Issue modal — right-slide panel (same treatment as spa_settings.blade.php's
     #add_consent_modal.right-slide), two steps: item quantities, then the
     receiving therapist's signature. -->
<div class="modal fade" id="tp_issue_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="tp_issue_modal_title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title form_title" id="tp_issue_modal_title">Issue Treatment Package</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="tp_issue_step_items">
                    <div class="table-responsive">
                        <table class="table table-sm tp-items-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Item Code</th>
                                    <th>Requested Qty</th>
                                    <th>Issue Qty</th>
                                </tr>
                            </thead>
                            <tbody id="tp_issue_items_body"></tbody>
                        </table>
                    </div>
                </div>
                <div id="tp_issue_step_signature" style="display:none;">
                    <div class="card mb-0" id="tp_issue_signature_card">
                        <div class="card-header bg-light justify-content-center flex-column">
                            <h5 class="card-title mb-0 text-center">
                                <b>Receiver's Signature</b> <span class="text-danger">*</span>
                            </h5>
                            <p class="text-muted small text-center mb-0 mt-50">
                                <strong id="tp_issue_receiver_name"></strong> is confirming receipt of the items listed on the previous step.
                            </p>
                            <div class="text-danger small text-center mt-50" id="tp_issue_signature_error" style="display:none;">A signature is required.</div>
                        </div>
                        <div class="p-1 text-center w-100 d-flex flex-column align-items-center">
                            <canvas id="tp_issue_signature_canvas" width="900" height="300" class="border" style="border-color: rgba(191, 191, 191, .361); max-width:700px; width:100%; height:260px;"></canvas>
                            <div class="mt-1">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="tp_issue_signature_clear">Clear</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" id="tp_issue_confirm_btn">Confirm</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Same reusable confirmation modal booking.blade.php's own
     showBookingActionConfirmation() drives (title/message/optional reason
     textarea, Confirm btn-info / Cancel btn-danger) — ported here since
     this is a separate page with its own script scope. -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="confirmationModalMessage">Are you sure you want to proceed?</p>
                <div class="form-group" id="reason_box" style="display: none;">
                    <textarea name="confirm_reason" id="confirm_reason" class="form-control" placeholder="Enter Reason"></textarea>
                    <small id="confirm_reason-error" class="text-danger"></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" id="confirmButton">Confirm</button>
                <button type="button" class="btn btn-danger" id="cancelButton" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

@include('layout.universal-component')
@endsection
@section('scripts')
<script>
    $(function () {
        const statusLabels = {
            pending: 'Pending',
            store_confirmed: 'Store Confirmed',
            issued: 'Issued',
            received: 'Received',
            rejected: 'Rejected',
            returned: 'Returned'
        };

        let currentSearch = '';
        let currentPage = 1;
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
            received: 'text-success',
            rejected: 'text-danger',
            returned: 'text-secondary'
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
                                            BK #: ${escapeHtml(item.booking_code)}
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
                                        <tr>
                                            <td class="pr-1">Therapist:</td>
                                            <td>${escapeHtml(item.therapist_name)}</td>
                                        </tr>
                                        <tr>
                                            <td class="pr-1">Start Time:</td>
                                            <td>${escapeHtml(item.start_time)}</td>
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
                autoWidth: false,
                pagingType: 'simple',
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                language: {
                    search: '',
                    searchPlaceholder: 'Search here'
                },
                // Same bottom row layout appointments-list.blade.php's own
                // tables use — "Show entries" (l) explicitly on the left,
                // info center, pagination right, instead of DataTables'
                // default top/bottom split.
                dom: `<'row'<'col-sm-6'f><'col-sm-6'>>
                    <'row'<'col-sm-12'tr>>
                    <'row'<'col-sm-4'l><'col-sm-4 d-flex justify-content-center'i><'col-sm-4 d-flex justify-content-end'p>>`,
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
                ],
                // Same mobile "card list" table treatment .mobile-dt (see
                // cardcustom.css) uses elsewhere in this app — its CSS reads
                // each cell's own data-title attribute, which only
                // DataTables itself can set here (server-rendered <th> text
                // isn't otherwise attached to each ajax-drawn <td>).
                drawCallback: function () {
                    const api = this.api();
                    api.columns().every(function () {
                        const headerText = $(this.header()).text().trim();
                        $(this.nodes()).attr('data-title', headerText);
                    });
                }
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

        function renderItemsRow(item, serviceStatus) {
            return `
                <tr>
                    <td>${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.code)}</td>
                    <td>${escapeHtml(serviceStatus)}</td>
                    <td>${escapeHtml(item.qty_requested)}</td>
                    <td>${item.qty_issued != null ? escapeHtml(item.qty_issued) : '<span class="text-muted">N/A</span>'}</td>
                    <td>${escapeHtml(item.unit)}</td>
                    <td>${item.total_cost != null ? escapeHtml(item.total_cost) : '<span class="text-muted">N/A</span>'}</td>
                </tr>`;
        }

        let activeDetails = null;

        function renderModal(details) {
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
            $('#tp_requested_by').text(details.requested_by);
            $('#tp_requested_at').text(details.requested_at);
            $('#tp_issued_by').text(details.approved_by || 'N/A');
            $('#tp_issued_date').text(details.approved_at || 'N/A');
            $('#tp_received_by').text(details.received_by || 'N/A');
            $('#tp_received_date').text(details.received_at || 'N/A');

            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tp_items_table')) {
                $('#tp_items_table').DataTable().destroy();
            }

            $('#tp_items_body').html((details.items || []).map(function (item) {
                return renderItemsRow(item, details.service_status);
            }).join(''));

            // Same DataTable look appointments-list.blade.php's own tables
            // use — this table's rows are already in the DOM (built above),
            // so this just turns that static markup into a DataTable
            // in place rather than feeding it through ajax/data.
            $('#tp_items_table').DataTable({
                destroy: true,
                autoWidth: false,
                searching: true,
                ordering: true,
                info: true,
                paging: true,
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                pagingType: 'simple',
                language: {
                    search: '',
                    searchPlaceholder: 'Search here'
                },
                dom: `<'row'<'col-sm-6'f><'col-sm-6'>>
                    <'row'<'col-sm-12't>>
                    <'row'<'col-sm-4'l><'col-sm-4 d-flex justify-content-center'i><'col-sm-4 d-flex justify-content-end'p>>`,
                drawCallback: function () {
                    const api = this.api();
                    api.columns().every(function () {
                        const headerText = $(this.header()).text().trim();
                        $(this.nodes()).attr('data-title', headerText);
                    });
                }
            });

            $('#tp_issue_action').toggle(!!details.can_issue);
            $('#tp_undo_issue_action').toggle(!!details.can_undo_issue);
            $('#tp_return_action').toggle(!!details.can_return);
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

            $.get("{{ url('/treatment_package') }}/" + encodeURIComponent(id) + "/details").done(function (details) {
                renderModal(details);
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

        // Same whole-card click appointments-list.blade.php's own
        // .ecommerce-card handler uses — clicking anywhere on the card
        // (not the TP # link itself, which already opens the modal via
        // updateCardSelection() above) just selects/highlights it, no
        // modal. Guarded the same way: skip when the click landed on a
        // link/button/input/icon so it doesn't double-fire alongside that
        // element's own handler.
        $(document).on('click', '.tp-ecommerce-card', function (e) {
            if ($(e.target).closest('.tp-open-details, button, a, input, i').length) {
                return;
            }

            const id = $(this).data('id');

            if (!id) {
                return;
            }

            activeRequestId = id;
            updateCardSelection(id);
        });

        $('#tp_issue_action').on('click', function (e) {
            e.preventDefault();

            if (!activeDetails) {
                return;
            }

            openIssueModal(activeDetails);
        });

        // Same #confirmationModal booking.blade.php's own
        // showBookingActionConfirmation() drives — ported here since this
        // page has its own separate script scope.
        function showBookingActionConfirmation(options) {
            $('#confirmationModalLabel').text(options.title || 'Confirmation');
            $('#confirmationModalMessage').text(options.message || 'Are you sure you want to proceed?');
            $('#reason_box').toggle(!!options.requireReason);
            $('#confirm_reason').attr('placeholder', options.reasonPlaceholder || 'Enter Reason');
            $('#confirm_reason').val('');
            $('#confirm_reason-error').text('');
            $('#confirmButton').text(options.confirmText || 'Confirm');

            let wasConfirmed = false;

            $('#confirmButton').off('click').on('click', function () {
                const reason = ($('#confirm_reason').val() || '').trim();

                if (options.requireReason && !reason) {
                    $('#confirm_reason-error').text(options.reasonError || 'Reason is required.');
                    return;
                }

                wasConfirmed = true;
                $('#confirmationModal').one('hidden.bs.modal', function () {
                    options.onConfirm(reason);
                });
                $('#confirmationModal').modal('hide');
            });

            $('#confirmationModal').off('hidden.bs.modal.confirmationCancel').one('hidden.bs.modal.confirmationCancel', function () {
                if (!wasConfirmed && typeof options.onCancel === 'function') {
                    options.onCancel();
                }
            });

            $('#confirmationModal').modal('show');
        }

        $('#tp_undo_issue_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            showBookingActionConfirmation({
                title: 'Undo Issue',
                message: 'This fully reverts this treatment package back to Pending and restores the deducted stock. This can\'t be undone from here.',
                confirmText: 'Undo Issue',
                requireReason: true,
                reasonPlaceholder: 'Enter undo reason',
                reasonError: 'Undo reason is required.',
                onConfirm: function (reason) {
                    $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/undo-issue", {
                        _token: $('input[name="_token"]').first().val(),
                        reason: reason
                    }).done(function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Issue undone.');
                        }
                        openDetails(activeRequestId);
                        loadList(true);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to undo issue.');
                        }
                    });
                }
            });
        });

        $('#tp_return_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            showBookingActionConfirmation({
                title: 'Return Treatment Package',
                message: 'This marks the items as returned to the store and restores the deducted stock. This can\'t be undone from here.',
                confirmText: 'Return',
                requireReason: true,
                reasonPlaceholder: 'Enter return reason',
                reasonError: 'Return reason is required.',
                onConfirm: function (reason) {
                    $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/return", {
                        _token: $('input[name="_token"]').first().val(),
                        reason: reason
                    }).done(function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Returned.');
                        }
                        openDetails(activeRequestId);
                        loadList(true);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to return.');
                        }
                    });
                }
            });
        });

        // Same shared #action-log-universal-modal + setminilog() booking.blade.php's
        // own "View User Log" uses (see layout.universal-component) — no
        // separate log UI on this page, just the same reusable component.
        function bookingLogText(value) {
            return escapeHtml(value);
        }

        function setminilog(actions, targetPosition) {
            let list = '';
            $(targetPosition).html('');

            $.each(actions, function (index, value) {
                const action = String(value.action || '');
                let icons = 'primary timeline-point';
                let reason = value.reason
                    ? '<p class="text-muted"><b><u>Reason: </u></b>' + bookingLogText(value.reason) + '.</p>'
                    : '';

                if (/cancel|undo|return/i.test(action)) {
                    icons = 'danger timeline-point';
                } else if (/requested/i.test(action)) {
                    icons = 'secondary timeline-point';
                } else if (/edit|updated/i.test(action)) {
                    icons = 'warning timeline-point';
                } else if (/confirmed|received|issued/i.test(action)) {
                    icons = 'success timeline-point';
                }

                list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                    icons +
                    ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 text-dark">' + bookingLogText(value.action) +
                    '</h6><span class="text-muted"><i class="fa-regular fa-user"></i> ' + bookingLogText(value.user || 'System') +
                    '</span><br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + bookingLogText(value.time) +
                    '</span>' + reason + '</div></li>';
            });

            $(targetPosition).append(list);
        }

        $('#tp_view_log_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            $.get("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/log").done(function (res) {
                const actions = res.log || [];
                $('#action-log-title').html('<i class="fa-solid fa-history mr-2"></i> User Log Information');
                $('#action-log-status-lbl').attr('class', 'slide_form_title info_modal_title_lbl').text('');
                $('#action-log-universal-modal').modal('show');

                if (!actions.length) {
                    $('#universal-action-log-canvas').html('<div class="text-center p-3 text-muted">No activity data found.</div>');
                    return;
                }

                setminilog(actions, '#universal-action-log-canvas');
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to load log.');
                }
            });
        });

        // ---- Issue modal: item quantities, then receiver signature ----
        let issueSignatureCtx = null;
        let issueSignatureDrawing = false;
        let issueSignatureHasStroke = false;

        function issueItemRow(item) {
            return `
                <tr data-item-id="${item.id}">
                    <td>${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.code)}</td>
                    <td>${escapeHtml(item.qty_requested)}</td>
                    <td>
                        <input type="number" step="0.001" min="0" max="${item.qty_requested}"
                               class="form-control form-control-sm tp-issue-qty-input"
                               data-max="${item.qty_requested}" value="${item.qty_requested}">
                    </td>
                </tr>`;
        }

        // Same free-hand canvas drawing clients.blade.php's own
        // initSignatureCanvas() uses (mouse + touch, #007bff stroke) — no
        // external signature-pad library anywhere in this app, so this
        // matches the established pattern instead of introducing one.
        function initIssueSignaturePad() {
            const canvas = document.getElementById('tp_issue_signature_canvas');
            if (!canvas) {
                return;
            }

            const ctx = canvas.getContext('2d');
            issueSignatureCtx = ctx;
            issueSignatureDrawing = false;
            issueSignatureHasStroke = false;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            canvas.style.touchAction = 'none';
            ctx.strokeStyle = '#007bff';
            ctx.lineWidth = 2;

            function getPosition(e) {
                const rect = canvas.getBoundingClientRect();
                const evt = e.touches ? e.touches[0] : e;
                return {
                    x: (evt.clientX - rect.left) * (canvas.width / rect.width),
                    y: (evt.clientY - rect.top) * (canvas.height / rect.height)
                };
            }

            function startDrawing(e) {
                issueSignatureDrawing = true;
                const pos = getPosition(e);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
                e.preventDefault();
            }

            function draw(e) {
                if (!issueSignatureDrawing) {
                    return;
                }
                const pos = getPosition(e);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                issueSignatureHasStroke = true;
                $('#tp_issue_signature_error').hide();
                e.preventDefault();
            }

            function stopDrawing() {
                issueSignatureDrawing = false;
            }

            $(canvas).off('.tpSignature')
                .on('mousedown.tpSignature', startDrawing)
                .on('mousemove.tpSignature', draw)
                .on('mouseup.tpSignature mouseout.tpSignature', stopDrawing)
                .on('touchstart.tpSignature', startDrawing)
                .on('touchmove.tpSignature', draw)
                .on('touchend.tpSignature', stopDrawing);
        }

        $('#tp_issue_signature_clear').on('click', function () {
            if (!issueSignatureCtx) {
                return;
            }
            const canvas = document.getElementById('tp_issue_signature_canvas');
            issueSignatureCtx.clearRect(0, 0, canvas.width, canvas.height);
            issueSignatureHasStroke = false;
        });

        // Clamp on every keystroke rather than just relying on the input's
        // own max attribute — max alone still lets the number type past it
        // while typing, it just fails HTML validity silently.
        $(document).on('input', '.tp-issue-qty-input', function () {
            const $input = $(this);
            const max = parseFloat($input.data('max'));
            const value = parseFloat($input.val());

            if (!isNaN(max) && !isNaN(value) && value > max) {
                $input.val(max);
            }
        });

        function resetIssueModal() {
            $('#tp_issue_step_items').show();
            $('#tp_issue_step_signature').hide();
            $('#tp_issue_confirm_btn').text('Confirm').prop('disabled', false);
            $('#tp_issue_signature_error').hide();
        }

        function openIssueModal(details) {
            if (!details.therapist_id) {
                if (typeof toastr !== 'undefined') {
                    toastr.error('No therapist is assigned to this booking service to receive it.');
                }
                return;
            }

            resetIssueModal();
            $('#tp_issue_items_body').html((details.items || []).map(issueItemRow).join(''));
            $('#tp_issue_receiver_name').text(details.therapist_name);
            $('#tp_issue_modal').modal('show');
        }

        $('#tp_issue_modal').on('shown.bs.modal', function () {
            if ($('#tp_issue_step_signature').is(':visible')) {
                initIssueSignaturePad();
            }
        });

        $('#tp_issue_modal').on('hidden.bs.modal', resetIssueModal);

        $('#tp_issue_confirm_btn').on('click', function () {
            const $btn = $(this);

            // Step 1 -> step 2: move straight to the signature pad, nothing
            // to validate here — 0 is a legitimate issue qty (item withheld).
            if ($('#tp_issue_step_items').is(':visible')) {
                $('#tp_issue_step_items').hide();
                $('#tp_issue_step_signature').show();
                $btn.text('Confirm & Submit');
                initIssueSignaturePad();
                return;
            }

            // Step 2: actually submit.
            if (!issueSignatureHasStroke) {
                $('#tp_issue_signature_error').show();
                return;
            }

            const items = $('#tp_issue_items_body tr').map(function () {
                return {
                    id: $(this).data('item-id'),
                    qty_issued: $(this).find('.tp-issue-qty-input').val()
                };
            }).get();

            const signature = document.getElementById('tp_issue_signature_canvas').toDataURL('image/png');

            $btn.prop('disabled', true);

            $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/issue", {
                _token: $('input[name="_token"]').first().val(),
                items: items,
                signature: signature
            }).done(function (res) {
                if (typeof toastr !== 'undefined') {
                    toastr.success(res.message || 'Issued.');
                }
                $('#tp_issue_modal').modal('hide');
                openDetails(activeRequestId);
                loadList(true);
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to issue.');
                }
            }).always(function () {
                $btn.prop('disabled', false);
            });
        });

        loadList(true);
    });
</script>
@endsection
