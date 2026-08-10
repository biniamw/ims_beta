@extends('layout.app1')
@php
    // Same calculation booking.blade.php's own Manage Assignment date-nav
    // uses on $bookingTimeSetting->use_ethiopian_calendar — the date filter
    // below mirrors that exact widget (one calendar system, no separate
    // mode-select dropdown) instead of jquery.dualCalendar.js's own toggle.
    $tpCalendarSettingValue = $bookingTimeSetting->use_ethiopian_calendar ?? true;
    $useEthiopianBookingCalendar = !(
        $tpCalendarSettingValue === false ||
        $tpCalendarSettingValue === 0 ||
        $tpCalendarSettingValue === '0'
    );
@endphp
@section('title')
Service Package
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

        #tp_issue_modal .modal-dialog,
        #tp_receive_modal .modal-dialog,
        #tp_return_modal .modal-dialog {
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
        #tp_issue_modal .modal-dialog,
        #tp_receive_modal .modal-dialog,
        #tp_return_modal .modal-dialog {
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

        #tp_issue_modal .modal-content,
        #tp_receive_modal .modal-content,
        #tp_return_modal .modal-content {
            border-radius: 0 !important;
        }

        #tp_issue_modal .modal-footer,
        #tp_receive_modal .modal-footer,
        #tp_return_modal .modal-footer {
            position: sticky !important;
            bottom: 0 !important;
            z-index: 10 !important;
            background: #fff !important;
            box-shadow: 0 -2px 6px rgba(0, 0, 0, .08) !important;
        }

        /* Filters row — each control goes full-width and stacks instead of
           the fixed min/max-width flex items wrapping awkwardly on a
           narrow phone screen. */
        #tp_filter_row .d-flex.flex-wrap > div {
            min-width: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }

        #tp_eth_picker {
            width: min(340px, calc(100vw - 1rem));
            left: 0;
            right: auto;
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
    .tp-ecommerce-card.status-store_confirmed:not(.border-primary) { border-left: 4px solid #7367f0; }
    .tp-ecommerce-card.status-issued:not(.border-primary) { border-left: 4px solid #28c76f; }
    .tp-ecommerce-card.status-rejected:not(.border-primary) { border-left: 4px solid #ea5455; }
    .tp-ecommerce-card.status-void:not(.border-primary) { border-left: 4px solid #ea5455; }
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
    .tp-badge.status-store_confirmed { background: #7367f0; }
    .tp-badge.status-issued { background: #28c76f; }
    .tp-badge.status-rejected { background: #ea5455; }
    .tp-badge.status-void { background: #ea5455; }
    .tp-badge.status-returned { background: #82868b; }
    .tp-badge.status-received { background: #28c76f; }

    .tp-items-table input.tp-qty-input {
        width: 90px;
    }

    /* The theme's global .table thead th rule (bootstrap-extended.css)
       force-uppercases every header regardless of the actual HTML text.
       That rule loads after this inline <style> block, so at equal
       selector specificity it would otherwise win the cascade tie on
       source order — !important overridden here so headers on this page
       really do render as typed ("Item Code", "Uom", ...) instead of
       always showing all-caps. */
    #tp_list_table thead th,
    .tp-items-table thead th {
        text-transform: none !important;
    }

    #treatment_package_modal .modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Right-slide panel — same #add_consent_modal.right-slide treatment
       spa_settings.blade.php uses, just permanently on (this modal is
       always a slide-in panel, never a centered one). */
    #tp_issue_modal .modal-dialog,
    #tp_receive_modal .modal-dialog,
    #tp_return_modal .modal-dialog {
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

    #tp_issue_modal.fade .modal-dialog,
    #tp_receive_modal.fade .modal-dialog,
    #tp_return_modal.fade .modal-dialog {
        transform: translate3d(28px, 0, 0);
        opacity: 0;
        transition: transform 0.22s ease, opacity 0.22s ease;
    }

    #tp_issue_modal.show .modal-dialog,
    #tp_receive_modal.show .modal-dialog,
    #tp_return_modal.show .modal-dialog {
        transform: translate3d(0, 0, 0);
        opacity: 1;
    }

    #tp_issue_modal .modal-content,
    #tp_receive_modal .modal-content,
    #tp_return_modal .modal-content {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    #tp_issue_modal .modal-body,
    #tp_receive_modal .modal-body,
    #tp_return_modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    #tp_issue_modal .modal-footer,
    #tp_receive_modal .modal-footer,
    #tp_return_modal .modal-footer {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.2rem;
    }

    .tp-issue-qty-input,
    .tp-return-qty-input {
        width: 100px;
    }

    /* Signature — right side of the Package Status Information card
       (col-4 inside its col-8), rather than a separate card of its own. */
    #tp_signature_img {
        max-width: 100%;
        max-height: 90px;
        object-fit: contain;
        background: #fff;
    }

    /* .card-profile (bootstrap-extended.css) sets text-align:center on the
       whole card, which — since .infotbl's own value <td> is width:100% —
       centers every value inside its wide cell instead of left-aligning it
       right after the label, reading as a big empty gap. Overridden back to
       left, "newspaper style", for every .infotbl on this page. */
    .card-profile .infotbl,
    .card-profile .infotbl td {
        text-align: left;
    }

    /* .infotbl's own td:first-child/td:last-child rules (extended-style.css)
       only account for a 2-column label/value layout — with 4 columns
       (Booking Information's paired left/right fields), the 2nd column
       (1st value) and 3rd column (2nd label) get neither the nowrap
       protection nor the spacing those rules give the 1st/4th columns,
       so a value like a date can wrap mid-string and the two label/value
       pairs read as touching with no gap between them. */
    .tp-4col-infotbl td {
        white-space: nowrap;
    }

    .tp-4col-infotbl td:nth-child(2) {
        padding-right: 20px;
    }

    .tp-4col-infotbl td:nth-child(3) {
        padding-right: 10px;
    }

    /* dataTables.bootstrap4.css centers .dataTables_length by default
       (div.dataTables_wrapper div.dataTables_length{text-align:center}) —
       fine when it shares a row with the filter box, but here it sits
       alone in its own col-sm-4, so centering reads as a big empty gap
       before "Show 10 entries" instead of it sitting flush left. */
    #tp_items_table_wrapper .dataTables_length,
    #tp_list_table_wrapper .dataTables_length {
        text-align: left !important;
    }

    /* Same centering default (div.dataTables_wrapper div.dataTables_filter
       {text-align:center}) hits the search box too — #tp_items_table's
       search box sits alone in its own col-sm-6, so it reads as pushed
       toward the middle of that half instead of sitting flush left. */
    #tp_items_table_wrapper .dataTables_filter {
        text-align: left !important;
    }

    /* Ethiopian calendar popup for #tp_date_filter — ported verbatim from
       booking.blade.php's own .booking-eth-calendar-popup (local to that
       page's <style>, not global). */
    .booking-eth-calendar-popup {
        display: none;
        position: absolute;
        margin-top: 5px;
        background: #fff;
        border: 1px solid #e0e0e0;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        border-radius: 12px;
        padding: 12px;
        width: 340px;
        z-index: 10050;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .booking-eth-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .booking-eth-header button {
        background: #f0f2f5;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
    }

    .booking-eth-header button:hover {
        background: #e4e6e9;
    }

    .booking-eth-weekdays,
    .booking-eth-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }

    .booking-eth-weekdays {
        font-weight: 500;
        margin-bottom: 2px;
        font-size: 0.7rem;
        color: #555;
        text-align: center;
    }

    .booking-eth-grid {
        gap: 2px;
        padding: 4px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .booking-eth-day {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4px 2px;
        text-align: center;
        cursor: pointer;
        border-radius: 6px;
        font-size: 0.8rem;
        color: #212529;
        min-height: 40px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .booking-eth-day:hover:not(.empty):not(.disabled) {
        background: #007bff;
        color: #fff;
    }

    .booking-eth-day-main {
        font-weight: 600;
        font-size: 1rem;
    }

    .booking-greg-day-small {
        font-size: 0.65rem;
        color: #555;
        margin-top: 2px;
    }

    .booking-eth-day.is-today {
        background: #ffe7d6;
        border: 1px solid #ff6b35;
        color: #ff3e00;
        font-weight: 700;
    }

    .booking-eth-day.is-selected {
        background: #007bff;
        color: #fff;
        font-weight: 700;
    }

    /* Range selection — two-click picker: first click sets the start
       (is-range-start alone, nothing else highlighted yet), second click
       sets the end and everything between gets is-in-range. Hovering a day
       while only the start is picked previews the would-be range the same
       way. */
    .booking-eth-day.is-in-range {
        background: #e7f1ff;
        color: #007bff;
        border-radius: 0;
    }

    .booking-eth-day.is-range-start,
    .booking-eth-day.is-range-end {
        background: #007bff;
        color: #fff;
        font-weight: 700;
    }

    .booking-eth-day.is-range-start {
        border-radius: 6px 0 0 6px;
    }

    .booking-eth-day.is-range-end {
        border-radius: 0 6px 6px 0;
    }

    .booking-eth-day.is-range-start.is-range-end {
        border-radius: 6px;
    }

    /* List tab — freeze the Action column so it stays visible while
       scrolling the table horizontally (DataTables FixedColumns, already
       loaded globally — same right: N pattern appointments-list.blade.php's
       own vitMedTable uses). */
    #tp_list_table_wrapper .DTFC_RightWrapper {
        z-index: 5;
    }
</style>
@endsection
@section('content')
@csrf
@php
    $tpStats = [
        ['label' => 'Requested', 'key' => 'pendingCount', 'color' => 'warning'],
        ['label' => 'Issued', 'key' => 'storeConfirmedCount', 'color' => 'primary'],
        ['label' => 'Issued', 'key' => 'issuedCount', 'color' => 'success'],
        ['label' => 'Issued /Received', 'key' => 'receivedCount', 'color' => 'success'],
        ['label' => 'Void', 'key' => 'voidCount', 'color' => 'danger'],
        ['label' => 'Returned', 'key' => 'returnedCount', 'color' => 'secondary'],
    ];
@endphp
<div class="app-content content ecommerce-application fit-content">
    <div class="content-overlay"></div>
    <div class="content-body">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-9" style="text-align: left !important; align-items: center; padding: 10px 5px;">
                        <h3 class="card-title form_title">Service Package</h3>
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

                <!-- Filter row lives outside both tab-panes so it stays visible
                     (and functional) on both Grid and List — it used to be
                     nested inside #tp_grid_pane only, disappearing entirely
                     when switching to the List tab even though the List
                     tab's own datatable ajax already reads these same
                     filter values. -->
                <div id="tp_filter_row" class="row mx-0 mt-1 mb-1 p-1 border rounded" style="border-color: #ebe9f1 !important;">
                    <div class="col-12 d-flex flex-wrap align-items-center justify-content-start p-0" style="gap: 12px;">
                        <ul class="nav nav-tabs flex-nowrap" role="tablist" style="gap: 1px;">
                            <li class="nav-item">
                                <a class="nav-link active header-tab d-flex align-items-center justify-content-center" id="tp_grid_tab" data-toggle="tab" href="#tp_grid_pane" role="tab" title="Grid View" style="padding: 6px 10px; font-size: 0.85rem; gap: 4px; height: 38px;">
                                    <i class="fa-regular fa-th-large" style="font-size: 0.9rem;"></i>
                                    <span class="tab-text d-none d-sm-inline">Grid</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link header-tab d-flex align-items-center justify-content-center" id="tp_list_tab" data-toggle="tab" href="#tp_list_pane" role="tab" title="List View" style="padding: 6px 10px; font-size: 0.85rem; gap: 4px; height: 38px;">
                                    <i class="fa-regular fa-list" style="font-size: 0.9rem;"></i>
                                    <span class="tab-text d-none d-sm-inline">List</span>
                                </a>
                            </li>
                        </ul>
                        <div style="flex: 1; min-width: 200px; max-width: 260px;">
                            <input type="text" id="tp_search" class="form-control form-control-sm" placeholder="Search booking #, client, service..." style="border-color: #d8d6de; height: 38px;">
                        </div>
                        <div class="d-flex align-items-center" style="flex: 1; min-width: 220px; max-width: 280px; gap: 4px;">
                            <input type="text"
                                  id="tp_date_filter_eth_visible"
                                  class="form-control form-control-sm tp-date-filter-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                                  placeholder="DD/MM/YYYY - DD/MM/YYYY"
                                  readonly
                                  autocomplete="off"
                                  style="border-color: #d8d6de; height: 38px; background: #fff; cursor: pointer;">
                            <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                  id="tp_date_filter_from"
                                  class="{{ $useEthiopianBookingCalendar ? '' : 'form-control form-control-sm' }}"
                                  style="{{ $useEthiopianBookingCalendar ? '' : 'border-color: #d8d6de; height: 38px;' }}">
                            <span class="{{ $useEthiopianBookingCalendar ? 'd-none' : '' }}">&ndash;</span>
                            <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                  id="tp_date_filter_to"
                                  class="{{ $useEthiopianBookingCalendar ? '' : 'form-control form-control-sm' }}"
                                  style="{{ $useEthiopianBookingCalendar ? '' : 'border-color: #d8d6de; height: 38px;' }}">
                        </div>
                        <div class="assignment-filter-item" style="flex: 1; min-width: 160px; max-width: 200px;">
                            <select id="tp_type_filter" class="selectpicker w-100 show-tick" data-style="btn btn-outline-secondary waves-effect" multiple data-live-search="true" data-actions-box="true" data-none-selected-text="Type" data-selected-text-format="count > 0" data-count-selected-text="Type ({0})">
                                <option value="spa">Spa</option>
                                <option value="salon">Salon</option>
                            </select>
                        </div>
                        <div class="assignment-filter-item" style="flex: 1; min-width: 180px; max-width: 220px;">
                            <select id="tp_category_filter" class="selectpicker w-100 show-tick" data-style="btn btn-outline-secondary waves-effect" multiple data-live-search="true" data-actions-box="true" data-none-selected-text="Category" data-selected-text-format="count > 0" data-count-selected-text="Category ({0})"></select>
                        </div>
                        <div class="assignment-filter-item" style="flex: 1; min-width: 180px; max-width: 220px;">
                            <select id="tp_status_filter" class="selectpicker w-100 show-tick" data-style="btn btn-outline-secondary waves-effect" multiple data-live-search="true" data-actions-box="true" data-none-selected-text="Status" data-selected-text-format="count > 0" data-count-selected-text="Status ({0})">
                                <option value="pending">Requested</option>
                                <option value="store_confirmed">Issued</option>
                                <option value="issued">Issued</option>
                                <option value="received">Issued /Received</option>
                                <option value="rejected">Rejected</option>
                                <option value="void">Void</option>
                                <option value="returned">Returned</option>
                            </select>
                        </div>
                        <div>
                            <button type="button" id="tp_reset_filters" class="btn btn-outline-secondary btn-sm" style="height: 38px; font-weight: 500; padding: 0 15px;">RESET</button>
                        </div>
                    </div>
                </div>

                <!-- Ethiopian calendar popup for #tp_date_filter — same
                     booking-eth-calendar-popup structure/behaviour
                     booking.blade.php's own date-nav uses, ported here
                     (with a tp_eth_ prefix) since that JS/CSS lives
                     local to that page, not a global asset. -->
                <div id="tp_eth_picker" class="booking-eth-calendar-popup">
                    <div class="booking-eth-header">
                        <button type="button" class="tp-eth-year-prev" title="Previous Year">&#171;</button>
                        <div id="tp_eth_label_year" style="font-size:1.1rem;font-weight:600;text-align:center;"></div>
                        <button type="button" class="tp-eth-year-next" title="Next Year">&#187;</button>
                    </div>
                    <div class="booking-eth-header">
                        <button type="button" class="tp-eth-month-prev" title="Previous Month">&#10094;</button>
                        <div id="tp_eth_label_month" style="font-size:1.1rem;font-weight:600;text-align:center;"></div>
                        <button type="button" class="tp-eth-month-next" title="Next Month">&#10095;</button>
                    </div>
                    <div class="booking-eth-weekdays">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>
                    <div id="tp_eth_grid" class="booking-eth-grid"></div>
                </div>

                <div class="tab-content" id="tp_tab_content">
                    <div class="tab-pane show active" id="tp_grid_pane" role="tabpanel">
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
                                            <th>Tp #</th>
                                            <th>Booking #</th>
                                            <th>Type</th>
                                            <th>Client</th>
                                            <th>Client Phone</th>
                                            <th>Category</th>
                                            <th>Service</th>
                                            <th>Therapist</th>
                                            <th>Floor</th>
                                            <th>Room</th>
                                            <th>Start Time</th>
                                            <th>Request Date</th>
                                            <th>Status</th>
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

<!-- Service Package Information modal — same custom-mod-*/card-profile/
     infotbl/info_lbl classes (all from customcss/cardcustom.css, already
     loaded globally by layout.app1) and dropup Actions footer button
     appointmentInfoModal (dn_patient/appointments-list.blade.php) uses,
     just with Service Package's own fields instead of patient/visit ones. -->
<div class="modal fade text-left" id="treatment_package_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="treatment_package_modal_title" aria-hidden="true">
    <div class="modal-dialog custom-mod-dialog custom-mod-dialog-scrollable modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content custom-mod-content">
            <div class="modal-header custom-mod-header">
                <div class="row w-100 m-0 d-flex align-items-center">
                    <div class="col-8 p-0 text-left">
                        <h5 class="modal-title form_title" id="treatment_package_modal_title">Service Package Information</h5>
                    </div>
                    <div class="col-4 p-0 text-right">
                        <span class="form_title" id="tp_modal_number_label"></span><span class="form_title">,</span>
                        <span class="form_title " id="tp_modal_status_label"></span>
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
                            <i class="far fa-info-circle mr-50"></i> <span id="tp_basic_info_header_title">Basic Information</span>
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
                                    <div class="card-body" style="overflow-x:auto;">
                                        <table class="infotbl tp-4col-infotbl" style="width:100%; font-size:12px;">
                                            <tr>
                                                <td><label class="info_lbl">Booking #</label></td><td><label class="info_lbl" id="tp_booking_code" style="font-weight:bold;"></label></td>
                                                <td><label class="info_lbl">Therapist</label></td><td><label class="info_lbl" id="tp_therapist" style="font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label class="info_lbl">Client</label></td><td><label class="info_lbl" id="tp_client" style="font-weight:bold;"></label></td>
                                                <td><label class="info_lbl">Service Status</label></td><td><label class="info_lbl" id="tp_service_status_lbl" style="font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label class="info_lbl">Service Type</label></td><td><label class="info_lbl" id="tp_type_label" style="font-weight:bold;"></label></td>
                                                <td><label class="info_lbl">Floor</label></td><td><label class="info_lbl" id="tp_floor" style="font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label class="info_lbl">Category</label></td><td><label class="info_lbl" id="tp_category" style="font-weight:bold;"></label></td>
                                                <td><label class="info_lbl">Room</label></td><td><label class="info_lbl" id="tp_room" style="font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label class="info_lbl">Service</label></td><td><label class="info_lbl" id="tp_service" style="font-weight:bold;"></label></td>
                                                <td><label class="info_lbl">Booking Date</label></td><td><label class="info_lbl" id="tp_date_request" style="font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label class="info_lbl">Start Service</label></td><td><label class="info_lbl" id="tp_service_time" style="font-weight:bold;"></label></td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg">
                                    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom py-1">
                                        <h4 class="form_title mb-0">
                                            <i class="fas fa-clock-rotate-left mr-50 text-secondary"></i>Service Package Status Information
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-8">
                                                <table class="infotbl" style="width:100%; font-size:12px;">
                                                    <tr><td><label class="info_lbl">Package #</label></td><td><label class="info_lbl" id="tp_number" style="font-weight:bold;"></label></td></tr>
                                                    <tr><td><label class="info_lbl">Requested By</label></td><td><label class="info_lbl" id="tp_requested_by" style="font-weight:bold;"></label></td></tr>
                                                    <tr><td><label class="info_lbl">Requested Date</label></td><td><label class="info_lbl" id="tp_requested_at" style="font-weight:bold;"></label></td></tr>
                                                    <tr><td><label class="info_lbl">Issued By</label></td><td><label class="info_lbl" id="tp_issued_by" style="font-weight:bold;"></label></td></tr>
                                                    <tr><td><label class="info_lbl">Issued Date</label></td><td><label class="info_lbl" id="tp_issued_date" style="font-weight:bold;"></label></td></tr>
                                                </table>
                                            </div>
                                            <div class="col-4 d-flex flex-column align-items-center justify-content-center border-left">
                                                <div class="w-100 text-center mb-50">
                                                    <label class="info_lbl">Received By:</label>
                                                    <label class="info_lbl" id="tp_received_by" style="font-weight:bold;"></label>
                                                </div>
                                                <div class="w-100 text-center mb-1">
                                                    <label class="info_lbl">Received Date:</label>
                                                    <label class="info_lbl" id="tp_received_date" style="font-weight:bold;"></label>
                                                </div>
                                                <label class="info_lbl mb-50"><i class="fa-solid fa-signature mr-25"></i>Signature</label>
                                                <img id="tp_signature_img" src="" alt="Receiver's Signature" class="img-thumbnail" style="display:none;">
                                                <span class="text-muted font-small-2 text-center" id="tp_signature_placeholder">Not signed yet.</span>
                                            </div>
                                        </div>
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
                                        <th>#</th>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Uom</th>
                                        <th>Requested Qty.</th>
                                        <th>Issued Qty.</th>
                                        <th>Qty Returned</th>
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
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_void_action" style="display:none;">
                                            <i class="fa-solid fa-ban mr-50 text-danger"></i> Void
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_print_action" style="display:none;">
                                            <i class="fas fa-print mr-50 text-secondary"></i> Print
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_receive_action" style="display:none;">
                                            <i class="fa-solid fa-signature mr-50"></i> Receive
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_undo_receive_action" style="display:none;">
                                            <i class="fa-solid fa-rotate-left mr-50"></i> Back to Issue
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_undo_issue_action" style="display:none;">
                                            <i class="fa-solid fa-rotate-left mr-50"></i> Back to Request
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_return_action" style="display:none;">
                                            <i class="fa-solid fa-arrow-rotate-left mr-50"></i> Return
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="tp_undo_return_action" style="display:none;">
                                            <i class="fa-solid fa-rotate-left mr-50"></i> Undo Return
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
     #add_consent_modal.right-slide). Store-confirm only: sets the issue
     quantities and deducts stock. No signature here anymore — that moved to
     its own Receive modal below, since Issue and Receive are now separate
     workflow steps. -->
<div class="modal fade" id="tp_issue_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="tp_issue_modal_title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100 m-0 d-flex align-items-center">
                    <div class="col-8 p-0 text-left">
                        <h5 class="modal-title form_title" id="tp_issue_modal_title">Issue Service Package</h5>
                    </div>
                    <div class="col-4 p-0 text-right">
                        <span class="form_title" id="tp_issue_number_label"></span><span class="form_title">,</span>
                        <span class="form_title" id="tp_issue_status_label"></span>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <section class="mb-1">
                    <div class="d-flex justify-content-between align-items-center mb-1 cursor-pointer border-bottom pb-50"
                         data-toggle="collapse" data-target="#tp_issue_basic_info_collapse" aria-expanded="true">
                        <h6 class="mb-0 form_title">
                            <i class="far fa-info-circle mr-50"></i> Basic Information
                        </h6>
                        <div class="d-flex align-items-center header-tab">
                            <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                            <div class="collapse-icon">
                                <i class="fas fa-minus-circle text-secondary toggle-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="collapse show" id="tp_issue_basic_info_collapse">
                        <div class="row">
                            <div class="col-md-6 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg mb-0">
                                    <div class="card-header bg-transparent border-bottom py-50">
                                        <h6 class="form_title mb-0"><i class="fas fa-spa mr-50 text-secondary"></i>Booking Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl w-100" style="font-size:12px;" id="tp_issue_booking_info_body"></table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg mb-0">
                                    <div class="card-header bg-transparent border-bottom py-50">
                                        <h6 class="form_title mb-0"><i class="fas fa-clock-rotate-left mr-50 text-secondary"></i>Service Package Status Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl w-100" style="font-size:12px;" id="tp_issue_status_info_body"></table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped table-hover mobile-dt tp-items-table" id="tp_issue_items_table">
                        <thead>
                            <tr>
                                <th>Item Code</th>
                                <th>Item Name</th>
                                <th>Uom</th>
                                <th>Requested Qty.</th>
                                <th>Issue Qty.</th>
                            </tr>
                        </thead>
                        <tbody id="tp_issue_items_body"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" id="tp_issue_confirm_btn">Issue</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Receive modal — right-slide panel, same design as the Issue modal above
     (collapsible Basic Info + status header) plus the receiving therapist's
     signature pad, moved here from the old combined Issue+Receive flow. -->
<div class="modal fade" id="tp_receive_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="tp_receive_modal_title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100 m-0 d-flex align-items-center">
                    <div class="col-8 p-0 text-left">
                        <h5 class="modal-title form_title" id="tp_receive_modal_title">Receive Service Package</h5>
                    </div>
                    <div class="col-4 p-0 text-right">
                        <span class="form_title" id="tp_receive_number_label"></span><span class="form_title">,</span>
                        <span class="form_title" id="tp_receive_status_label"></span>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <section class="mb-1">
                    <div class="d-flex justify-content-between align-items-center mb-1 cursor-pointer border-bottom pb-50"
                         data-toggle="collapse" data-target="#tp_receive_basic_info_collapse" aria-expanded="true">
                        <h6 class="mb-0 form_title">
                            <i class="far fa-info-circle mr-50"></i> Basic Information
                        </h6>
                        <div class="d-flex align-items-center header-tab">
                            <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                            <div class="collapse-icon">
                                <i class="fas fa-minus-circle text-secondary toggle-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="collapse show" id="tp_receive_basic_info_collapse">
                        <div class="row">
                            <div class="col-md-6 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg mb-0">
                                    <div class="card-header bg-transparent border-bottom py-50">
                                        <h6 class="form_title mb-0"><i class="fas fa-spa mr-50 text-secondary"></i>Booking Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl w-100" style="font-size:12px;" id="tp_receive_booking_info_body"></table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg mb-0">
                                    <div class="card-header bg-transparent border-bottom py-50">
                                        <h6 class="form_title mb-0"><i class="fas fa-clock-rotate-left mr-50 text-secondary"></i>Service Package Status Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl w-100" style="font-size:12px;" id="tp_receive_status_info_body"></table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="card mb-0" id="tp_receive_signature_card">
                    <div class="card-header bg-light justify-content-center flex-column">
                        <h5 class="card-title mb-0 text-center">
                            <b>Receiver's Signature</b> <span class="text-danger">*</span>
                        </h5>
                        <p class="text-muted small text-center mb-0 mt-50">
                            <select id="tp_receive_receiver_select" class="selectpicker show-tick" data-style="btn btn-outline-secondary btn-sm waves-effect" data-live-search="true" data-width="220px" data-container="body" data-size="6" data-dropup-auto="false" data-none-selected-text="Select receiver"></select>
                            is confirming receipt of the issued items.
                        </p>
                        <div class="text-danger small text-center mt-50" id="tp_receive_signature_error" style="display:none;">A signature is required.</div>
                    </div>
                    <div class="p-1 text-center w-100 d-flex flex-column align-items-center">
                        <canvas id="tp_receive_signature_canvas" width="900" height="300" class="border" style="border-color: rgba(191, 191, 191, .361); max-width:700px; width:100%; height:260px;"></canvas>
                        <div class="mt-1">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="tp_receive_signature_clear">Clear</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" id="tp_receive_confirm_btn">Receive</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Return modal — right-slide panel, same Basic Info + status header
     design, with a per-item Return Qty table (capped at each item's issued
     quantity) instead of a signature. -->
<div class="modal fade" id="tp_return_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="tp_return_modal_title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100 m-0 d-flex align-items-center">
                    <div class="col-8 p-0 text-left">
                        <h5 class="modal-title form_title" id="tp_return_modal_title">Return Service Package</h5>
                    </div>
                    <div class="col-4 p-0 text-right">
                        <span class="form_title" id="tp_return_number_label"></span><span class="form_title">,</span>
                        <span class="form_title" id="tp_return_status_label"></span>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <section class="mb-1">
                    <div class="d-flex justify-content-between align-items-center mb-1 cursor-pointer border-bottom pb-50"
                         data-toggle="collapse" data-target="#tp_return_basic_info_collapse" aria-expanded="true">
                        <h6 class="mb-0 form_title">
                            <i class="far fa-info-circle mr-50"></i> Basic Information
                        </h6>
                        <div class="d-flex align-items-center header-tab">
                            <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                            <div class="collapse-icon">
                                <i class="fas fa-minus-circle text-secondary toggle-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="collapse show" id="tp_return_basic_info_collapse">
                        <div class="row">
                            <div class="col-md-6 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg mb-0">
                                    <div class="card-header bg-transparent border-bottom py-50">
                                        <h6 class="form_title mb-0"><i class="fas fa-spa mr-50 text-secondary"></i>Booking Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl w-100" style="font-size:12px;" id="tp_return_booking_info_body"></table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12 mb-1">
                                <div class="card card-profile h-100 shadow-none border rounded-lg mb-0">
                                    <div class="card-header bg-transparent border-bottom py-50">
                                        <h6 class="form_title mb-0"><i class="fas fa-clock-rotate-left mr-50 text-secondary"></i>Service Package Status Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="infotbl w-100" style="font-size:12px;" id="tp_return_status_info_body"></table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped table-hover mobile-dt tp-items-table" id="tp_return_items_table">
                        <thead>
                            <tr>
                                <th>Item Code</th>
                                <th>Item Name</th>
                                <th>Uom</th>
                                <th>Issued Qty.</th>
                                <th>Return Qty.</th>
                            </tr>
                        </thead>
                        <tbody id="tp_return_items_body"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" id="tp_return_confirm_btn">Return</button>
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
        // Same toast-top-center convention booking.blade.php's own script
        // sets for this whole page's flows.
        if (typeof toastr !== 'undefined') {
            toastr.options = Object.assign({}, toastr.options || {}, {
                positionClass: 'toast-top-center'
            });
        }

        const statusLabels = {
            pending: 'Requested',
            store_confirmed: 'Issued',
            issued: 'Issued',
            received: 'Issued /Received',
            rejected: 'Rejected',
            void: 'Void',
            returned: 'Returned'
        };

        let currentSearch = '';
        let currentPage = 1;
        let activeRequestId = null;
        let listTable = null;
        // Empty = today — same "no date picked yet" default the backend's
        // own applyTreatmentPackageFilters() falls back to (both from/to
        // default to today), so the page shows today's requests until the
        // date filter is used.
        let currentDateFilterFrom = '';
        let currentDateFilterTo = '';
        // Holds the Gregorian Date of the first click of an in-progress
        // two-click range selection in the Ethiopian popup — null when no
        // selection is in progress (fresh picker, or a range just completed).
        let tpRangeAnchor = null;
        // Gregorian date string (YYYY-MM-DD) of whichever day is currently
        // hovered while tpRangeAnchor is set — previews the would-be range
        // before the second click commits it.
        let tpHoverPreviewDate = null;

        $('#tp_status_filter, #tp_type_filter, #tp_category_filter, #tp_receive_receiver_select').selectpicker();

        // With data-container="body" (needed so the long employee list
        // isn't clipped by the modal's own scrolling body), Bootstrap's
        // dropdown/Popper still measures "space below" against
        // .modal-body's scroll boundary instead of the real viewport --
        // so whenever the toggle is scrolled near the bottom of that
        // panel it wrongly flips the menu upward and lands it far from
        // the button. Forcing the boundary to the window fixes that
        // flip decision to use the actual available space.
        $('#tp_receive_receiver_select').closest('.bootstrap-select').find('> button.dropdown-toggle').attr('data-boundary', 'window');

        $.get("{{ url('/treatment_package/category-options') }}").done(function (res) {
            const options = (res.categories || []).map(function (c) {
                return '<option value="' + c.id + '">' + escapeHtml(c.Name) + '</option>';
            }).join('');
            $('#tp_category_filter').html(options).selectpicker('refresh');
        });

        // Populated once and reused every time the Receive modal opens —
        // lets the admin pick a different receiving therapist than the one
        // assigned to the booking, which openReceiveModal() below still
        // preselects by default.
        let tpTherapistOptions = [];
        $.get("{{ url('/treatment_package/therapist-options') }}").done(function (res) {
            tpTherapistOptions = res.therapists || [];
        });

        // Same date-nav widget booking.blade.php's own Manage Assignment
        // uses (one calendar system per the use_ethiopian_calendar setting,
        // no separate mode-select dropdown) — ported with a tp_eth_ prefix
        // since it's local to that page's own <script>, not global.
        const useEthiopianBookingCalendar = @json($useEthiopianBookingCalendar);
        const tpEthMonths = [
            'Meskerem', 'Tikimt', 'Hidar', 'Tahsas', 'Tir', 'Yekatit',
            'Megabit', 'Miyazya', 'Ginbot', 'Sene', 'Hamle', 'Nehase', 'Pagume'
        ];
        const tpEthEpoch = new Date(1971, 8, 12);
        let tpEthViewMonth = 1;
        let tpEthViewYear = 2017;

        function tpPadDate(value) {
            return String(value).padStart(2, '0');
        }

        function tpEthYearDays(year) {
            return ((year + 1) % 4 === 0) ? 366 : 365;
        }

        function tpEthMonthDays(year, month) {
            return month === 13 ? (((year + 1) % 4 === 0) ? 6 : 5) : 30;
        }

        function tpDateFromGregorianString(value) {
            if (!value) {
                return null;
            }
            const parts = value.split('-').map(part => parseInt(part, 10));
            if (parts.length !== 3 || parts.some(Number.isNaN)) {
                return null;
            }
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function tpGregorianStringFromDate(date) {
            return date.getFullYear() + '-' + tpPadDate(date.getMonth() + 1) + '-' + tpPadDate(date.getDate());
        }

        function tpEthiopianToGregorian(ey, em, ed) {
            let daysSinceEpoch = 0;
            for (let year = 1964; year < ey; year++) {
                daysSinceEpoch += tpEthYearDays(year);
            }
            daysSinceEpoch += ((em - 1) * 30) + (ed - 1);
            const date = new Date(tpEthEpoch);
            date.setDate(date.getDate() + daysSinceEpoch);
            return date;
        }

        function tpGregorianToEthiopian(date) {
            const localDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
            let days = Math.floor((localDate - tpEthEpoch) / 86400000);
            let year = 1964;
            while (days >= tpEthYearDays(year)) {
                days -= tpEthYearDays(year);
                year++;
            }
            while (days < 0) {
                year--;
                days += tpEthYearDays(year);
            }
            const month = Math.floor(days / 30) + 1;
            const day = (days % 30) + 1;
            return { year, month, day };
        }

        function tpFormatEthDate(ethDate) {
            return tpPadDate(ethDate.day) + '/' + tpPadDate(ethDate.month) + '/' + ethDate.year;
        }

        function tpGetTodayDateString() {
            const now = new Date();
            return now.getFullYear() + '-' + tpPadDate(now.getMonth() + 1) + '-' + tpPadDate(now.getDate());
        }

        function tpSetDateRangeFromGregorian(fromValue, toValue) {
            currentDateFilterFrom = fromValue || '';
            currentDateFilterTo = toValue || '';
            $('#tp_date_filter_from').val(currentDateFilterFrom);
            $('#tp_date_filter_to').val(currentDateFilterTo);

            if (useEthiopianBookingCalendar) {
                const fromDate = tpDateFromGregorianString(currentDateFilterFrom);
                const toDate = tpDateFromGregorianString(currentDateFilterTo);

                if (fromDate && toDate) {
                    const fromLabel = tpFormatEthDate(tpGregorianToEthiopian(fromDate));
                    const toLabel = tpFormatEthDate(tpGregorianToEthiopian(toDate));
                    $('#tp_date_filter_eth_visible').val(fromLabel === toLabel ? fromLabel : fromLabel + ' - ' + toLabel);
                } else {
                    $('#tp_date_filter_eth_visible').val('');
                }
            }

            reloadActiveView();
        }

        function tpPositionEthPicker() {
            const picker = document.getElementById('tp_eth_picker');
            const input = document.getElementById('tp_date_filter_eth_visible');

            if (!picker || !input) {
                return;
            }

            const rect = input.getBoundingClientRect();
            picker.style.position = 'absolute';
            picker.style.top = (rect.bottom + window.scrollY) + 'px';
            picker.style.left = (rect.left + window.scrollX) + 'px';
            picker.style.zIndex = 10050;
        }

        // Lightweight — only toggles classes on the day cells already in
        // the DOM (matched via their own data-date attribute), no rebuild.
        // Used for the hover-preview on every mousemove during range
        // selection, where recreating 30+ DOM nodes per pointer move would
        // be wasteful and (worse) risks the exact bug tpRenderEthCalendar()
        // rebuilding mid-click already caused once — a cell getting
        // destroyed/replaced out from under an in-flight event.
        function tpApplyRangeHighlightClasses() {
            let rangeFrom = currentDateFilterFrom;
            let rangeTo = currentDateFilterTo;
            if (tpRangeAnchor) {
                const anchorValue = tpGregorianStringFromDate(tpRangeAnchor);
                const hoverValue = tpHoverPreviewDate || anchorValue;
                rangeFrom = anchorValue <= hoverValue ? anchorValue : hoverValue;
                rangeTo = anchorValue <= hoverValue ? hoverValue : anchorValue;
            }

            document.querySelectorAll('#tp_eth_grid .booking-eth-day[data-date]').forEach(function (cell) {
                const value = cell.getAttribute('data-date');
                cell.classList.remove('is-range-start', 'is-range-end', 'is-in-range');

                if (rangeFrom && value === rangeFrom) {
                    cell.classList.add('is-range-start');
                }
                if (rangeTo && value === rangeTo) {
                    cell.classList.add('is-range-end');
                }
                if (rangeFrom && rangeTo && value > rangeFrom && value < rangeTo) {
                    cell.classList.add('is-in-range');
                }
            });
        }

        function tpRenderEthCalendar() {
            const grid = document.getElementById('tp_eth_grid');
            const yearLabel = document.getElementById('tp_eth_label_year');
            const monthLabel = document.getElementById('tp_eth_label_month');

            if (!grid) {
                return;
            }

            grid.innerHTML = '';

            const firstGregorian = tpEthiopianToGregorian(tpEthViewYear, tpEthViewMonth, 1);
            const todayGregorian = tpDateFromGregorianString(tpGetTodayDateString());
            const todayEth = tpGregorianToEthiopian(todayGregorian);

            yearLabel.innerText = tpEthViewYear + ' - ' + firstGregorian.getFullYear();
            monthLabel.innerText = tpEthMonths[tpEthViewMonth - 1] + ' - ' + firstGregorian.toLocaleString('en-US', { month: 'long' });

            for (let i = 0; i < firstGregorian.getDay(); i++) {
                const empty = document.createElement('div');
                empty.className = 'booking-eth-day empty';
                grid.appendChild(empty);
            }

            for (let day = 1; day <= tpEthMonthDays(tpEthViewYear, tpEthViewMonth); day++) {
                const cell = document.createElement('div');
                const gregorianDate = tpEthiopianToGregorian(tpEthViewYear, tpEthViewMonth, day);
                const gregorianValue = tpGregorianStringFromDate(gregorianDate);

                cell.className = 'booking-eth-day';
                cell.setAttribute('data-date', gregorianValue);
                cell.innerHTML =
                    '<div class="booking-eth-day-main">' + day + '</div>' +
                    '<div class="booking-greg-day-small">' + gregorianDate.getDate() + '</div>';

                if (tpEthViewYear === todayEth.year && tpEthViewMonth === todayEth.month && day === todayEth.day) {
                    cell.classList.add('is-today');
                }

                cell.addEventListener('click', function (e) {
                    // Without this, the document-level "click outside
                    // closes the popup" handler (below) sees this click
                    // during its bubbling phase — but if a full
                    // tpRenderEthCalendar() rebuild ran first, this exact
                    // cell would already be destroyed/detached, so that
                    // handler's $(e.target).closest('#tp_eth_picker') finds
                    // nothing and wrongly treats it as an outside click,
                    // closing the popup right after the first day is
                    // picked. Belt-and-braces now that highlighting no
                    // longer rebuilds the grid, but still correct to keep.
                    e.stopPropagation();

                    if (!tpRangeAnchor) {
                        // First click — applies immediately as a single day
                        // (so just picking one date behaves exactly like
                        // the old single-date picker did) and sets the
                        // anchor for an optional second click to extend it
                        // into a range. Popup stays open either way.
                        tpRangeAnchor = gregorianDate;
                        tpHoverPreviewDate = gregorianValue;
                        tpSetDateRangeFromGregorian(gregorianValue, gregorianValue);
                        tpApplyRangeHighlightClasses();
                        return;
                    }

                    const anchorValue = tpGregorianStringFromDate(tpRangeAnchor);

                    if (anchorValue === gregorianValue) {
                        // Clicking the same day again — confirm the
                        // single-day selection already applied and close.
                        tpRangeAnchor = null;
                        tpHoverPreviewDate = null;
                        $('#tp_eth_picker').hide();
                        return;
                    }

                    // Second click on a different day — extend into a
                    // range (swap if the user clicked an earlier date than
                    // the anchor).
                    const from = anchorValue <= gregorianValue ? anchorValue : gregorianValue;
                    const to = anchorValue <= gregorianValue ? gregorianValue : anchorValue;

                    tpRangeAnchor = null;
                    tpHoverPreviewDate = null;
                    tpSetDateRangeFromGregorian(from, to);
                    $('#tp_eth_picker').hide();
                });

                cell.addEventListener('mouseenter', function () {
                    if (!tpRangeAnchor) {
                        return;
                    }
                    tpHoverPreviewDate = gregorianValue;
                    tpApplyRangeHighlightClasses();
                });

                grid.appendChild(cell);
            }

            tpApplyRangeHighlightClasses();
        }

        function tpToggleEthPicker() {
            const picker = $('#tp_eth_picker');
            const currentDate = tpDateFromGregorianString(currentDateFilterFrom) || tpDateFromGregorianString(tpGetTodayDateString());
            const currentEth = tpGregorianToEthiopian(currentDate);

            tpEthViewMonth = currentEth.month;
            tpEthViewYear = currentEth.year;
            tpRangeAnchor = null;
            tpHoverPreviewDate = null;

            if (picker.parent()[0] !== document.body) {
                picker.appendTo(document.body);
            }

            if (picker.is(':visible')) {
                picker.hide();
                return;
            }

            tpPositionEthPicker();
            tpRenderEthCalendar();
            picker.show();
        }

        if (useEthiopianBookingCalendar) {
            $(document).on('click', '#tp_date_filter_eth_visible', function (e) {
                e.stopPropagation();
                tpToggleEthPicker();
            });

            $(document).on('click', '.tp-eth-month-prev', function (e) {
                e.stopPropagation();
                tpEthViewMonth--;
                if (tpEthViewMonth < 1) {
                    tpEthViewMonth = 13;
                    tpEthViewYear--;
                }
                tpRenderEthCalendar();
            });

            $(document).on('click', '.tp-eth-month-next', function (e) {
                e.stopPropagation();
                tpEthViewMonth++;
                if (tpEthViewMonth > 13) {
                    tpEthViewMonth = 1;
                    tpEthViewYear++;
                }
                tpRenderEthCalendar();
            });

            $(document).on('click', '.tp-eth-year-prev', function (e) {
                e.stopPropagation();
                tpEthViewYear--;
                tpRenderEthCalendar();
            });

            $(document).on('click', '.tp-eth-year-next', function (e) {
                e.stopPropagation();
                tpEthViewYear++;
                tpRenderEthCalendar();
            });

            $(document).on('click', function (e) {
                const picker = document.getElementById('tp_eth_picker');
                if (picker && picker.style.display !== 'none' && !$(e.target).closest('#tp_eth_picker, #tp_date_filter_eth_visible').length) {
                    // Clicking away mid-selection cancels the in-progress
                    // range rather than committing a single-day one.
                    tpRangeAnchor = null;
                    tpHoverPreviewDate = null;
                    $('#tp_eth_picker').hide();
                }
            });

            $(window).on('resize scroll', function () {
                if ($('#tp_eth_picker').is(':visible')) {
                    tpPositionEthPicker();
                }
            });
        } else {
            $('#tp_date_filter_from, #tp_date_filter_to').on('change', function () {
                tpSetDateRangeFromGregorian($('#tp_date_filter_from').val(), $('#tp_date_filter_to').val());
            });
        }

        function escapeHtml(value) {
            return $('<div>').text(value == null ? '' : String(value)).html();
        }

        // Same jQuery BlockUI pattern used on spa_settings/booking/services/
        // clients — #page-block is layout.app1's own <body> id, so this
        // blocks the whole page shell while a page-level load (grid/list/
        // details fetch) is in flight. Actions triggered from inside an
        // already-open modal block that modal's own body instead (see the
        // Issue/Receive/Return/Undo handlers below) — blocking the page
        // shell behind an open modal would be invisible to the user.
        const cardSection = $('#page-block');

        function blockUI(element, message) {
            element.block({
                message: `<div class="d-flex justify-content-center align-items-center">
                <p class="mr-50 mb-50">${message}</p>
                <div class="spinner-grow spinner-grow-sm text-white" role="status"></div>
            </div>`,
                css: {
                    backgroundColor: 'transparent',
                    color: '#fff',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                },
            });
        }

        function unblockUI(element) {
            element.unblock();
        }

        function currentStatusFilter() {
            return $('#tp_status_filter').val() || [];
        }

        function currentTypeFilter() {
            return $('#tp_type_filter').val() || [];
        }

        function currentCategoryFilter() {
            return $('#tp_category_filter').val() || [];
        }

        function reloadActiveView() {
            if ($('#tp_list_pane').hasClass('active')) {
                initListTable();
                // .search().draw() instead of plain .ajax.reload() — this
                // updates DataTables' own internal "current search" state
                // (api.search()), which is what dataTables.searchHighlight
                // reads on every draw to decide what to highlight. Just
                // injecting search.value into the raw ajax payload (as the
                // data() callback below still does, belt-and-braces) filters
                // correctly server-side but leaves DataTables itself unaware
                // there's an active search term, so nothing gets highlighted.
                listTable.search(currentSearch).draw();
            } else {
                loadList(true);
            }
        }

        const statusTextClasses = {
            pending: 'text-warning',
            store_confirmed: 'text-primary',
            issued: 'text-success',
            received: 'text-success',
            rejected: 'text-danger',
            void: 'text-danger',
            returned: 'text-secondary'
        };

        // Same colour convention booking.blade.php's own $bookingStatCards
        // legend uses for these exact service-status labels (Checked In =
        // secondary, Assigned = warning, In Service = dark/"Started",
        // Service Completed = success/"Finished").
        const serviceStatusTextClasses = {
            'Checked In': 'text-secondary',
            'Assigned': 'text-warning',
            'In Service': 'text-dark',
            'Service Completed': 'text-success',
            'Cancelled': 'text-danger'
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
                                        <a href="javascript:void(0)" class="tp-open-details text-info font-small-3" data-id="${item.id}" title="View Details" style="display: inline-block; text-decoration: underline;">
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
                                <span class="text-muted font-small-2 d-block">
                                    <i class="fa-solid fa-phone mr-25 font-small-1"></i>
                                    ${escapeHtml(item.client_phone)}
                                </span>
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
                                            <td class="pr-1">Therapist:</td>
                                            <td>${escapeHtml(item.therapist_name)}</td>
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
                                            <td class="pr-1">Date:</td>
                                            <td>${escapeHtml(item.requested_at)}</td>
                                        </tr>
                                        <tr>
                                            <td class="pr-1">Start Time:</td>
                                            <td>${escapeHtml(item.start_time)}</td>
                                        </tr>
                                        <tr>
                                            <td class="pr-1">Service Status:</td>
                                            <td><span class="font-weight-bold ${serviceStatusTextClasses[item.service_status] || 'text-secondary'}">${escapeHtml(item.service_status)}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>`;
        }

        // Ported from appointments-list.blade.php's own proven card search
        // (loadAppointmentsCardView()'s #searchFilter handler) — a plain,
        // DOM-safe substring match + highlight against whatever's already
        // loaded, instead of a server round trip on every keystroke. The
        // phrase is matched/highlighted exactly as typed (not split into
        // separate words), so "Coffee Moroccan" highlights as one
        // contiguous match wherever it appears, same as that page.
        function tpEscapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function tpHighlightDOMNode(node, query) {
            $(node).find('mark.tp-search-highlight').each(function () {
                $(this).replaceWith($(this).text());
            });
            node.normalize();

            if (!query) {
                return;
            }

            const regex = new RegExp('(' + tpEscapeRegExp(query) + ')', 'gi');

            function walk(currentNode) {
                if (currentNode.nodeType === 3) {
                    const val = currentNode.nodeValue;
                    if (regex.test(val)) {
                        const span = document.createElement('span');
                        span.innerHTML = val.replace(regex, '<mark class="tp-search-highlight bg-warning text-dark p-0">$1</mark>');
                        currentNode.parentNode.replaceChild(span, currentNode);
                    }
                } else if (
                    currentNode.nodeType === 1 &&
                    !['SCRIPT', 'STYLE', 'INPUT', 'TEXTAREA'].includes(currentNode.tagName) &&
                    !currentNode.classList.contains('tp-search-highlight')
                ) {
                    Array.from(currentNode.childNodes).forEach(walk);
                }
            }

            walk(node);
        }

        // Shows/hides + highlights already-loaded cards client-side. Server
        // search (treatmentPackageList()'s own word-matching) still runs on
        // every real reload (filter/date changes, Load More) so the loaded
        // set itself stays narrowed and paginates correctly — this just
        // handles the instant as-you-type feedback on top of that without
        // hitting the server again for every keystroke.
        function applyGridSearchFilter() {
            const query = (currentSearch || '').trim();
            const queryLower = query.toLowerCase();
            let visibleCount = 0;

            $('#tp_grid .tp-ecommerce-card').each(function () {
                const $card = $(this);
                const cardText = $card.text().toLowerCase();

                if (!query || cardText.includes(queryLower)) {
                    $card.removeClass('d-none');
                    visibleCount++;
                    tpHighlightDOMNode(this, query);
                } else {
                    $card.addClass('d-none');
                }
            });

            $('#tp_grid_empty').toggle(visibleCount === 0);
        }

        function loadList(reset) {
            if (reset) {
                currentPage = 1;
                $('#tp_grid').empty();
            }

            blockUI(cardSection, 'Loading Service Packages...');

            $.get("{{ url('/treatment_package/list') }}", {
                status_filter: currentStatusFilter(),
                type_filter: currentTypeFilter(),
                category_filter: currentCategoryFilter(),
                date_from: currentDateFilterFrom,
                date_to: currentDateFilterTo,
                search: currentSearch,
                page: currentPage
            }).done(function (res) {
                const rows = res.data || [];
                $('#tp_grid').append(rows.map(renderCard).join(''));
                $('#tp_load_more_wrap').toggle(!!res.has_more);
                applyGridSearchFilter();
            }).always(function () {
                unblockUI(cardSection);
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
                searchHighlight: true,
                pagingType: 'simple',
                scrollX: true,
                // Same fixedColumns pattern appointments-list.blade.php's own
                // vitMedTable uses — locks the Action column on the right so
                // it stays reachable while the rest of the table scrolls
                // horizontally.
                fixedColumns: {
                    left: 0,
                    right: 1
                },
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
                // default top/bottom split. No 'f' (built-in search box) —
                // the shared #tp_search above the tabs drives this table's
                // search too now, so a second, disconnected search box here
                // would just be confusing.
                dom: `<'row'<'col-sm-12't>>
                    <'row'<'col-sm-4'l><'col-sm-4 d-flex justify-content-center'i><'col-sm-4 d-flex justify-content-end'p>>`,
                ajax: {
                    url: "{{ url('/treatment_package/datatable') }}",
                    data: function (d) {
                        d.status_filter = currentStatusFilter();
                        d.type_filter = currentTypeFilter();
                        d.category_filter = currentCategoryFilter();
                        d.date_from = currentDateFilterFrom;
                        d.date_to = currentDateFilterTo;
                        d.search.value = currentSearch;
                    }
                },
                columns: [
                    { data: 'tp_number', name: 'tp_number' },
                    { data: 'booking_code', name: 'booking_code' },
                    { data: 'type_label', name: 'type_label' },
                    { data: 'client_name', name: 'client_name' },
                    { data: 'client_phone', name: 'client_phone' },
                    { data: 'category_name', name: 'category_name' },
                    { data: 'service_name', name: 'service_name' },
                    { data: 'therapist_name', name: 'therapist_name' },
                    { data: 'floor', name: 'floor' },
                    { data: 'room_name', name: 'room_name' },
                    { data: 'start_time', name: 'start_time', orderable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'status_label', name: 'status_label', orderable: false },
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
            listTable.search(currentSearch).draw();
        });

        $('#tp_status_filter, #tp_type_filter, #tp_category_filter').on('changed.bs.select', function () {
            reloadActiveView();
        });

        $('#tp_reset_filters').on('click', function () {
            $('#tp_search').val('');
            currentSearch = '';
            $('#tp_date_filter_from, #tp_date_filter_to').val('');
            $('#tp_date_filter_eth_visible').val('');
            currentDateFilterFrom = '';
            currentDateFilterTo = '';
            tpRangeAnchor = null;
            tpHoverPreviewDate = null;
            $('#tp_status_filter, #tp_type_filter, #tp_category_filter').selectpicker('deselectAll');
            reloadActiveView();
        });

        $('#tp_refresh_btn').on('click', function () {
            reloadActiveView();
        });

        let searchTimer = null;
        $('#tp_search').on('input', function () {
            clearTimeout(searchTimer);
            const value = $(this).val();
            searchTimer = setTimeout(function () {
                currentSearch = value;

                if ($('#tp_list_pane').hasClass('active')) {
                    // List view: DataTables' own server-side search, unaffected.
                    reloadActiveView();
                } else {
                    // Grid view: instant client-side filter/highlight of
                    // whatever's already loaded — no server round trip per
                    // keystroke, same as appointments-list.blade.php's own
                    // card search.
                    applyGridSearchFilter();
                }
            }, 350);
        });

        $('#tp_load_more').on('click', function () {
            currentPage++;
            loadList(false);
        });

        function renderItemsRow(item) {
            const hasReturn = item.qty_returned != null && parseFloat(item.qty_returned) > 0;
            return `
                <tr>
                    <td></td>
                    <td>${escapeHtml(item.code)}</td>
                    <td>${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.unit)}</td>
                    <td>${escapeHtml(item.qty_requested)}</td>
                    <td>${item.qty_issued != null ? escapeHtml(item.qty_issued) : '<span class="text-muted">N/A</span>'}</td>
                    <td>${hasReturn ? escapeHtml(item.qty_returned) : '<span class="text-muted">N/A</span>'}</td>
                </tr>`;
        }

        function tpInfoRow(label, value) {
            return '<tr><td><label class="info_lbl">' + label + '</label></td>' +
                '<td><label class="info_lbl" style="font-weight:bold;">' +
                (value ? escapeHtml(value) : '<span class="text-muted">N/A</span>') +
                '</label></td></tr>';
        }

        // Shared by the Issue/Receive/Return modals' own Basic Information
        // section — same two side-by-side cards (Booking Information /
        // Service Package Status Information) the main Service Package
        // Information modal uses, expanded by default across all three.
        function renderBookingInfoSection(details) {
            return tpInfoRow('Booking #', details.booking_code) +
                tpInfoRow('Client', details.client_name) +
                tpInfoRow('Service Type', details.type_label) +
                tpInfoRow('Category', details.category_name) +
                tpInfoRow('Service', details.service_name) +
                tpInfoRow('Therapist', details.therapist_name) +
                tpInfoRow('Service Status', details.service_status) +
                tpInfoRow('Floor', details.floor) +
                tpInfoRow('Room', details.room_name) +
                tpInfoRow('Booking Date', details.requested_at) +
                tpInfoRow('Start Service', details.service_time);
        }

        function renderPackageStatusSection(details) {
            return tpInfoRow('Package #', details.tp_number) +
                tpInfoRow('Requested By', details.requested_by) +
                tpInfoRow('Requested Date', details.requested_at) +
                tpInfoRow('Issued By', details.approved_by) +
                tpInfoRow('Issued Date', details.approved_at) +
                tpInfoRow('Received By', details.received_by) +
                tpInfoRow('Received Date', details.received_at);
        }

        // Same title/number/status-badge header the main info modal shows,
        // applied to any of the action modals via their own id prefix
        // (tp_issue_/tp_receive_/tp_return_). Basic-info body population is
        // each caller's own responsibility since tp_receive_modal's layout
        // (two sections) differs from tp_issue_modal/tp_return_modal's
        // (one flat table).
        function applyModalHeader(details, prefix) {
            $('#' + prefix + '_number_label').text(details.tp_number);
            $('#' + prefix + '_status_label')
                .text(statusLabels[details.status] || details.status)
                .attr('class', 'form_title font-weight-bolder ' + (statusTextClasses[details.status] || 'text-secondary'));
        }

        // Same collapsed-header-swap pattern services.blade.php's own Basic
        // Information sections use — the heading itself hides "Basic
        // Information" and shows a compact identifying summary instead
        // while collapsed, restoring the plain label once expanded again.
        function getCollapsedTpBasicInfoText() {
            if (!activeDetails) {
                return 'Information';
            }

            const parts = [activeDetails.booking_code, activeDetails.client_name, activeDetails.service_name].filter(Boolean);

            return parts.length ? parts.join(' - ') : 'Information';
        }

        $('#tp_basic_info_collapse')
            .on('show.bs.collapse', function () {
                $('#tp_basic_info_header_title').text('Basic Information');
            })
            .on('hide.bs.collapse', function () {
                $('#tp_basic_info_header_title').text(getCollapsedTpBasicInfoText());
            });

        let activeDetails = null;

        function renderModal(details) {
            activeDetails = details;

            $('#tp_modal_number_label').text(details.tp_number);
            $('#tp_modal_status_label')
                .text(statusLabels[details.status] || details.status)
                .attr('class', 'form_title font-weight-bolder ' + (statusTextClasses[details.status] || 'text-secondary'));
            $('#tp_number').text(details.tp_number);
            $('#tp_booking_code').text(details.booking_code);
            $('#tp_client').text(details.client_name);
            $('#tp_type_label').text(details.type_label);
            $('#tp_category').text(details.category_name);
            $('#tp_service').text(details.service_name);
            $('#tp_therapist').text(details.therapist_name);
            $('#tp_service_status_lbl')
                .text(details.service_status)
                .attr('class', 'info_lbl ' + (serviceStatusTextClasses[details.service_status] || 'text-secondary'))
                .css('font-weight', 'bold');
            $('#tp_floor').text(details.floor);
            $('#tp_room').text(details.room_name);
            $('#tp_date_request').text(details.requested_at);
            $('#tp_service_time').text(details.service_time);
            $('#tp_requested_by').text(details.requested_by);
            $('#tp_requested_at').text(details.requested_at);
            $('#tp_issued_by').text(details.approved_by || 'N/A');
            $('#tp_issued_date').text(details.approved_at || 'N/A');
            $('#tp_received_by').text(details.received_by || 'N/A');
            $('#tp_received_date').text(details.received_at || 'N/A');

            if (details.received_signature) {
                $('#tp_signature_img').attr('src', details.received_signature).show();
                $('#tp_signature_placeholder').hide();
            } else {
                $('#tp_signature_img').attr('src', '').hide();
                $('#tp_signature_placeholder').show();
            }

            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tp_items_table')) {
                $('#tp_items_table').DataTable().destroy();
            }

            const items = details.items || [];
            const hasAnyReturn = items.some(function (item) {
                return item.qty_returned != null && parseFloat(item.qty_returned) > 0;
            });

            $('#tp_items_body').html(items.map(renderItemsRow).join(''));

            // Same DataTable look appointments-list.blade.php's own tables
            // use — this table's rows are already in the DOM (built above),
            // so this just turns that static markup into a DataTable
            // in place rather than feeding it through ajax/data.
            $('#tp_items_table').DataTable({
                destroy: true,
                autoWidth: false,
                searching: true,
                searchHighlight: true,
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
                columnDefs: [
                    {
                        targets: 0,
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { targets: 6, visible: hasAnyReturn }
                ],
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
            $('#tp_void_action').toggle(!!details.can_void);
            $('#tp_print_action').toggle(!!details.can_print);
            $('#tp_receive_action').toggle(!!details.can_receive);
            $('#tp_undo_receive_action').toggle(!!details.can_undo_receive);
            $('#tp_undo_issue_action').toggle(!!details.can_undo_issue);
            $('#tp_return_action').toggle(!!details.can_return);
            $('#tp_undo_return_action').toggle(!!details.can_undo_return);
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

            // openDetails() also re-fires after Issue/Receive/Return/Undo to
            // refresh the modal's own content — at that point the modal is
            // already open, so blocking the page shell behind it would be
            // invisible; block the modal's own body instead in that case.
            const blockTarget = $('#treatment_package_modal').hasClass('show')
                ? $('#treatment_package_modal .modal-body')
                : cardSection;
            blockUI(blockTarget, 'Loading Service Package...');

            $.get("{{ url('/treatment_package') }}/" + encodeURIComponent(id) + "/details").done(function (details) {
                renderModal(details);
                $('#treatment_package_modal').modal('show');
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to load treatment package.');
                }
            }).always(function () {
                unblockUI(blockTarget);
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

        $('#tp_void_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            showBookingActionConfirmation({
                title: 'Void',
                message: 'This cancels the request before any materials are issued. This can\'t be undone from here.',
                confirmText: 'Void',
                requireReason: true,
                reasonPlaceholder: 'Enter reason',
                reasonError: 'Reason is required.',
                onConfirm: function (reason) {
                    const $blockTarget = $('#treatment_package_modal .modal-body');
                    blockUI($blockTarget, 'Voiding...');

                    $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/void", {
                        _token: $('input[name="_token"]').first().val(),
                        reason: reason
                    }).done(function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Voided.');
                        }
                        openDetails(activeRequestId);
                        loadList(true);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to void.');
                        }
                    }).always(function () {
                        unblockUI($blockTarget);
                    });
                }
            });
        });

        $('#tp_undo_issue_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            showBookingActionConfirmation({
                title: 'Back to Request',
                message: 'This fully reverts this treatment package back to Requested and restores the deducted stock. This can\'t be undone from here.',
                confirmText: 'Back to Request',
                requireReason: true,
                reasonPlaceholder: 'Enter reason',
                reasonError: 'Reason is required.',
                onConfirm: function (reason) {
                    const $blockTarget = $('#treatment_package_modal .modal-body');
                    blockUI($blockTarget, 'Reverting to Request...');

                    $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/undo-issue", {
                        _token: $('input[name="_token"]').first().val(),
                        reason: reason
                    }).done(function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Back to Request.');
                        }
                        openDetails(activeRequestId);
                        loadList(true);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to revert.');
                        }
                    }).always(function () {
                        unblockUI($blockTarget);
                    });
                }
            });
        });

        $('#tp_undo_receive_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            showBookingActionConfirmation({
                title: 'Back to Issue',
                message: 'This reverts this treatment package back to Issued. No stock will be changed.',
                confirmText: 'Back to Issue',
                requireReason: true,
                reasonPlaceholder: 'Enter reason',
                reasonError: 'Reason is required.',
                onConfirm: function (reason) {
                    const $blockTarget = $('#treatment_package_modal .modal-body');
                    blockUI($blockTarget, 'Reverting to Issue...');

                    $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/undo-receive", {
                        _token: $('input[name="_token"]').first().val(),
                        reason: reason
                    }).done(function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Back to Issue.');
                        }
                        openDetails(activeRequestId);
                        loadList(true);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to revert.');
                        }
                    }).always(function () {
                        unblockUI($blockTarget);
                    });
                }
            });
        });

        // Same popup-window print appointments-list.blade.php's own
        // "Print" (Prescription Information) uses — a small top-right
        // window pointing at a print route, instead of navigating away
        // from the page or opening a full browser tab.
        $('#tp_print_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            const url = "{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/print";
            const width = 900;
            const height = 700;
            const left = screen.availWidth - width;
            const top = 0;

            window.open(
                url,
                'TreatmentPackagePrint',
                `width=${width},height=${height},top=${top},left=${left},toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes`
            );
        });

        $('#tp_receive_action').on('click', function (e) {
            e.preventDefault();

            if (!activeDetails) {
                return;
            }

            openReceiveModal(activeDetails);
        });

        $('#tp_return_action').on('click', function (e) {
            e.preventDefault();

            if (!activeDetails) {
                return;
            }

            openReturnModal(activeDetails);
        });

        $('#tp_undo_return_action').on('click', function (e) {
            e.preventDefault();

            if (!activeRequestId) {
                return;
            }

            showBookingActionConfirmation({
                title: 'Undo Return',
                message: 'This reverses the return and deducts the restored stock again.',
                confirmText: 'Undo Return',
                requireReason: true,
                reasonPlaceholder: 'Enter reason',
                reasonError: 'Reason is required.',
                onConfirm: function (reason) {
                    const $blockTarget = $('#treatment_package_modal .modal-body');
                    blockUI($blockTarget, 'Undoing Return...');

                    $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/undo-return", {
                        _token: $('input[name="_token"]').first().val(),
                        reason: reason
                    }).done(function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || 'Return undone.');
                        }
                        openDetails(activeRequestId);
                        loadList(true);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to undo return.');
                        }
                    }).always(function () {
                        unblockUI($blockTarget);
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

        // ---- Issue modal: store-confirm only, no signature ----
        function issueItemRow(item) {
            return `
                <tr data-item-id="${item.id}">
                    <td>${escapeHtml(item.code)}</td>
                    <td>${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.unit)}</td>
                    <td>${escapeHtml(item.qty_requested)}</td>
                    <td>
                        <input type="number" step="0.001" min="0" max="${item.qty_requested}"
                               class="form-control form-control-sm tp-issue-qty-input"
                               data-max="${item.qty_requested}" value="${item.qty_requested}">
                    </td>
                </tr>`;
        }

        // Clamp on every keystroke rather than just relying on the input's
        // own max attribute — max alone still lets the number type past it
        // while typing, it just fails HTML validity silently. A toast +
        // inline highlight also fires so typing past the limit is obvious,
        // not just silently corrected.
        $(document).on('input', '.tp-issue-qty-input', function () {
            const $input = $(this);
            const max = parseFloat($input.data('max'));
            const value = parseFloat($input.val());

            if (!isNaN(max) && !isNaN(value) && value > max) {
                $input.val(max).addClass('is-invalid');
                if (typeof toastr !== 'undefined') {
                    toastr.error('Issue Qty cannot exceed the requested quantity (' + max + ').');
                }
            } else {
                $input.removeClass('is-invalid');
            }
        });

        function resetIssueModal() {
            $('#tp_issue_confirm_btn').prop('disabled', false);
        }

        function openIssueModal(details) {
            resetIssueModal();
            applyModalHeader(details, 'tp_issue');
            $('#tp_issue_booking_info_body').html(renderBookingInfoSection(details));
            $('#tp_issue_status_info_body').html(renderPackageStatusSection(details));

            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tp_issue_items_table')) {
                $('#tp_issue_items_table').DataTable().destroy();
            }

            $('#tp_issue_items_body').html((details.items || []).map(issueItemRow).join(''));

            // Same DataTable look #tp_items_table uses — rows are already
            // in the DOM (built above), this just turns that static markup
            // into a DataTable in place. The Issue Qty column holds a live
            // <input>, not sortable text, so it's excluded from ordering to
            // avoid sorting against a stale value= attribute instead of
            // whatever the user actually typed.
            $('#tp_issue_items_table').DataTable({
                destroy: true,
                autoWidth: false,
                searching: true,
                searchHighlight: true,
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
                columnDefs: [
                    { targets: 4, orderable: false, searchable: false }
                ],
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

            $('#tp_issue_modal').modal('show');
        }

        $('#tp_issue_modal').on('hidden.bs.modal', resetIssueModal);

        $('#tp_issue_confirm_btn').on('click', function () {
            const $btn = $(this);

            // .rows().nodes() (not a plain tbody-tr selector) — with paging
            // enabled, only the current page's rows sit in the DOM at once,
            // so a plain selector would silently drop items on other pages.
            const items = $('#tp_issue_items_table').DataTable().rows().nodes().to$().map(function () {
                return {
                    id: $(this).data('item-id'),
                    qty_issued: $(this).find('.tp-issue-qty-input').val()
                };
            }).get();

            $btn.prop('disabled', true);
            const $blockTarget = $('#tp_issue_modal .modal-body');
            blockUI($blockTarget, 'Issuing...');

            $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/issue", {
                _token: $('input[name="_token"]').first().val(),
                items: items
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
                unblockUI($blockTarget);
            });
        });

        // ---- Receive modal: receiving therapist's signature ----
        let receiveSignatureCtx = null;
        let receiveSignatureDrawing = false;
        let receiveSignatureHasStroke = false;

        // Same free-hand canvas drawing clients.blade.php's own
        // initSignatureCanvas() uses (mouse + touch, #007bff stroke) — no
        // external signature-pad library anywhere in this app, so this
        // matches the established pattern instead of introducing one.
        function initReceiveSignaturePad() {
            const canvas = document.getElementById('tp_receive_signature_canvas');
            if (!canvas) {
                return;
            }

            const ctx = canvas.getContext('2d');
            receiveSignatureCtx = ctx;
            receiveSignatureDrawing = false;
            receiveSignatureHasStroke = false;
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
                receiveSignatureDrawing = true;
                const pos = getPosition(e);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
                e.preventDefault();
            }

            function draw(e) {
                if (!receiveSignatureDrawing) {
                    return;
                }
                const pos = getPosition(e);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                receiveSignatureHasStroke = true;
                $('#tp_receive_signature_error').hide();
                e.preventDefault();
            }

            function stopDrawing() {
                receiveSignatureDrawing = false;
            }

            $(canvas).off('.tpReceiveSignature')
                .on('mousedown.tpReceiveSignature', startDrawing)
                .on('mousemove.tpReceiveSignature', draw)
                .on('mouseup.tpReceiveSignature mouseout.tpReceiveSignature', stopDrawing)
                .on('touchstart.tpReceiveSignature', startDrawing)
                .on('touchmove.tpReceiveSignature', draw)
                .on('touchend.tpReceiveSignature', stopDrawing);
        }

        $('#tp_receive_signature_clear').on('click', function () {
            if (!receiveSignatureCtx) {
                return;
            }
            const canvas = document.getElementById('tp_receive_signature_canvas');
            receiveSignatureCtx.clearRect(0, 0, canvas.width, canvas.height);
            receiveSignatureHasStroke = false;
        });

        function resetReceiveModal() {
            $('#tp_receive_confirm_btn').prop('disabled', false);
            $('#tp_receive_signature_error').hide();
        }

        // The booking's assigned therapist is only the default — the admin
        // can pick someone else here, since the actual receiver isn't
        // always the one originally assigned. Falls back to including the
        // assigned therapist as an option even if the fetched list somehow
        // doesn't have them (belt-and-braces, shouldn't normally happen
        // since being assigned to a booking already puts them in that
        // list).
        function populateReceiverSelect(details) {
            const options = tpTherapistOptions.slice();
            const hasDefault = details.therapist_id && options.some(function (t) {
                return String(t.id) === String(details.therapist_id);
            });

            if (details.therapist_id && !hasDefault) {
                options.unshift({ id: details.therapist_id, name: details.therapist_name });
            }

            const html = options.map(function (t) {
                const selected = details.therapist_id && String(t.id) === String(details.therapist_id) ? ' selected' : '';
                return '<option value="' + t.id + '"' + selected + '>' + escapeHtml(t.name) + '</option>';
            }).join('');

            $('#tp_receive_receiver_select')
                .html(html || '<option value="">No employee available</option>')
                .selectpicker('refresh');
        }

        function openReceiveModal(details) {
            resetReceiveModal();
            applyModalHeader(details, 'tp_receive');
            $('#tp_receive_booking_info_body').html(renderBookingInfoSection(details));
            $('#tp_receive_status_info_body').html(renderPackageStatusSection(details));
            populateReceiverSelect(details);
            $('#tp_receive_modal').modal('show');
        }

        $('#tp_receive_modal').on('shown.bs.modal', initReceiveSignaturePad);
        $('#tp_receive_modal').on('hidden.bs.modal', resetReceiveModal);

        $('#tp_receive_confirm_btn').on('click', function () {
            const $btn = $(this);
            const receiverTherapistId = $('#tp_receive_receiver_select').val();

            if (!receiverTherapistId) {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Select who is receiving the items.');
                }
                return;
            }

            if (!receiveSignatureHasStroke) {
                $('#tp_receive_signature_error').show();
                return;
            }

            const signature = document.getElementById('tp_receive_signature_canvas').toDataURL('image/png');

            $btn.prop('disabled', true);

            const $blockTarget = $('#tp_receive_modal .modal-body');
            blockUI($blockTarget, 'Receiving...');

            $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/receive", {
                _token: $('input[name="_token"]').first().val(),
                signature: signature,
                therapist_id: receiverTherapistId
            }).done(function (res) {
                if (typeof toastr !== 'undefined') {
                    toastr.success(res.message || 'Received.');
                }
                $('#tp_receive_modal').modal('hide');
                openDetails(activeRequestId);
                loadList(true);
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to receive.');
                }
            }).always(function () {
                $btn.prop('disabled', false);
                unblockUI($blockTarget);
            });
        });

        // ---- Return modal: per-item return quantities ----
        function returnItemRow(item) {
            const issuedQty = item.qty_issued != null ? parseFloat(item.qty_issued) : 0;
            const alreadyReturned = item.qty_returned != null ? parseFloat(item.qty_returned) : 0;
            // A prior partial return no longer closes the request out, so a
            // second Return can happen later — cap this round's input at
            // what's actually still outstanding, not the full issued qty
            // again (which would let it be returned twice over).
            const maxReturn = Math.max(0, issuedQty - alreadyReturned);
            return `
                <tr data-item-id="${item.id}">
                    <td>${escapeHtml(item.code)}</td>
                    <td>${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.unit)}</td>
                    <td>${item.qty_issued != null ? escapeHtml(item.qty_issued) : '<span class="text-muted">N/A</span>'}</td>
                    <td>
                        <input type="number" step="0.001" min="0" max="${maxReturn}"
                               class="form-control form-control-sm tp-return-qty-input"
                               data-max="${maxReturn}" value="0">
                    </td>
                </tr>`;
        }

        $(document).on('input', '.tp-return-qty-input', function () {
            const $input = $(this);
            const max = parseFloat($input.data('max'));
            const value = parseFloat($input.val());

            if (!isNaN(max) && !isNaN(value) && value > max) {
                $input.val(max).addClass('is-invalid');
                if (typeof toastr !== 'undefined') {
                    toastr.error('Return Qty cannot exceed the issued quantity (' + max + ').');
                }
            } else {
                $input.removeClass('is-invalid');
            }
        });

        function openReturnModal(details) {
            $('#tp_return_confirm_btn').prop('disabled', false);
            applyModalHeader(details, 'tp_return');
            $('#tp_return_booking_info_body').html(renderBookingInfoSection(details));
            $('#tp_return_status_info_body').html(renderPackageStatusSection(details));

            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tp_return_items_table')) {
                $('#tp_return_items_table').DataTable().destroy();
            }

            $('#tp_return_items_body').html((details.items || []).map(returnItemRow).join(''));

            // Same DataTable setup as the Issue modal's own items table —
            // the Return Qty column holds a live <input>, so it's excluded
            // from ordering/searching for the same reason.
            $('#tp_return_items_table').DataTable({
                destroy: true,
                autoWidth: false,
                searching: true,
                searchHighlight: true,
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
                columnDefs: [
                    { targets: 4, orderable: false, searchable: false }
                ],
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

            $('#tp_return_modal').modal('show');
        }

        $('#tp_return_confirm_btn').on('click', function () {
            const $btn = $(this);

            // .rows().nodes() (not a plain tbody-tr selector) — with paging
            // enabled, only the current page's rows sit in the DOM at once,
            // so a plain selector would silently drop items on other pages.
            const items = $('#tp_return_items_table').DataTable().rows().nodes().to$().map(function () {
                return {
                    id: $(this).data('item-id'),
                    qty_returned: $(this).find('.tp-return-qty-input').val()
                };
            }).get();

            const hasReturn = items.some(function (item) {
                return parseFloat(item.qty_returned) > 0;
            });

            if (!hasReturn) {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Enter at least one return quantity.');
                }
                return;
            }

            $btn.prop('disabled', true);
            const $blockTarget = $('#tp_return_modal .modal-body');
            blockUI($blockTarget, 'Returning...');

            $.post("{{ url('/treatment_package') }}/" + encodeURIComponent(activeRequestId) + "/return", {
                _token: $('input[name="_token"]').first().val(),
                items: items
            }).done(function (res) {
                if (typeof toastr !== 'undefined') {
                    toastr.success(res.message || 'Returned.');
                }
                $('#tp_return_modal').modal('hide');
                openDetails(activeRequestId);
                loadList(true);
            }).fail(function (xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to return.');
                }
            }).always(function () {
                $btn.prop('disabled', false);
                unblockUI($blockTarget);
            });
        });

        loadList(true);
    });
</script>
@endsection
