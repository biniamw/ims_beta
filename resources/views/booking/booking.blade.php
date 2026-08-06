@extends('layout.app1')

@section('title')
    Booking
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">

<style>

/* Search box + filters + date-nav/Today controls all stay on one line at lg
   and xl — never wrapping — shrinking (and, below xl, zooming out a notch)
   instead. Only md and narrower are allowed to break onto multiple rows,
   where there's no room left to shrink into. */
#assignment .assignment-toolbar,
#therapist_timing_modal .assignment-toolbar {
    flex-wrap: nowrap;
    align-items: center;
    row-gap: .35rem;
    column-gap: .5rem;
    max-width: 100%;
    box-sizing: border-box;
}

#assignment .assignment-toolbar .assignment-search-input,
#therapist_timing_modal .assignment-toolbar .assignment-search-input {
    flex: 1 1 130px;
    min-width: 120px;
    max-width: 300px;
}

#assignment .assignment-toolbar .assignment-inline-nav,
#therapist_timing_modal .assignment-toolbar .assignment-inline-nav {
    flex: 0 1 auto;
    min-width: 0;
    max-width: 100%;
}

/* Client Assignment's column filter selectpickers — sit between the search
   box and the date navigation on the same toolbar row, Frontdesk-style.
   display:contents unwraps this group from its own box so its children
   (selects + clear/Therapist Timing buttons) become direct flex items of
   .assignment-toolbar itself — one flat row-wrap context shared with the
   search box and date nav, instead of two independently-wrapping flex
   containers that could break rows out of sync with each other. */
.assignment-filter-group {
    display: contents;
}

.assignment-filter-item {
    flex: 1 1 110px;
    min-width: 100px;
    max-width: 200px;
}

.assignment-filter-item .bootstrap-select {
    width: 100% !important;
}

.assignment-filter-item .bootstrap-select > .dropdown-toggle {
    padding-top: .25rem;
    padding-bottom: .25rem;
    font-size: .8rem;
}

.assignment-filter-clear-btn {
    flex-shrink: 0;
}

/* Assign modal's Therapist & Placement — one card per client/service
   instead of a many-column table (13+ columns, one of them frozen at the
   right edge) that had to scroll horizontally to read; this list only
   ever holds 1-3 items at a time, so a stacked card per row fits without
   scrolling either way, and its fields just wrap onto more lines on a
   narrow screen instead of needing their own scrollbar. */
.assignment-therapist-cards {
    display: flex;
    flex-direction: column;
    gap: .75rem;
}

.assignment-therapist-card-header {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin-bottom: .75rem;
}

.assignment-therapist-card-row-number {
    flex-shrink: 0;
    font-weight: 700;
    color: #6c757d;
}

.assignment-therapist-card-client {
    flex: 1 1 auto;
    min-width: 0;
    font-weight: 500;
}

.assignment-therapist-card-status,
.assignment-therapist-card-action {
    flex-shrink: 0;
}

/* Read-only cards (already through Assign) are visually softer than the
   still-actionable pending ones, so it's obvious at a glance which card(s)
   still need attention without having to read every Status badge. */
.assignment-therapist-existing-row {
    background-color: #f8f9fa;
}

/* Six even columns per row (per client request) instead of packing as
   many compact fields as fit — CSS grid rather than flex-wrap, so every
   field is exactly a sixth of the row width regardless of how many end
   up on the last row, with no "lone item stretches to fill the row" quirk
   to work around. Steps down a column at a time on narrower screens
   instead of jumping straight from 6 to 1. */
.assignment-therapist-card-fields {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: .75rem 1.5rem;
}

.assignment-therapist-field {
    min-width: 0;
}

/* Finish Time and Time Used, kept together as one grid cell instead of two
   separate ones — with exactly 12 fields ahead of them, they land on the
   exact last/first split of a row at every column count above (6, 4, 3, 2
   all divide 12 evenly), so as separate grid items one of them always
   wraps onto its own line by itself no matter the screen width. Bundling
   them into a single cell that lays its own two labels out side by side
   sidesteps that instead of chasing column counts. */
.assignment-therapist-field-combo {
    display: flex;
    gap: 1rem;
    min-width: 0;
}

.assignment-therapist-field-combo > .assignment-therapist-field {
    flex: 1 1 0;
}

@media (max-width: 1199.98px) {
    .assignment-therapist-card-fields {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 991.98px) {
    .assignment-therapist-card-fields {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 767.98px) {
    .assignment-therapist-card-fields {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 575.98px) {
    .assignment-therapist-card-fields {
        grid-template-columns: 1fr;
    }
}

/* Title Case, bold — not the small uppercase-gray "form label" look this
   started with, which read as washed out; the label text itself is
   already Title Case ('Service Type' etc. — see assignmentTherapistField()
   call sites), so this is just no longer overriding it to uppercase. */
.assignment-therapist-field-label {
    font-size: .75rem;
    font-weight: 700;
    color: #495057;
    margin-bottom: .15rem;
}

.assignment-therapist-field-value {
    font-size: .9rem;
}

/* Validation errors below a select/input — font-weight-bold (already on
   every one of these <small> tags) barely read as bold at the browser's
   default ~80% <small> size, so this bumps the size back up and pins the
   weight rather than relying on the utility class alone. */
.assignment-therapist-field-value small.text-danger {
    font-size: .8rem;
    font-weight: 700;
}

/* With ~700+ one-minute options (or a long service/therapist list), the
   .bs-searchbox is essential — but it's a plain sibling of the option list
   inside .dropdown-menu, which is what actually scrolls (not a separate
   inner pane), so without this it scrolls up and out of view along with
   the list instead of staying usable. Applies to every searchable select
   in the Assign modal's cards, not just Start Time, since they all share
   the same dropdown-menu scrolling behavior. */
.assignment-therapist-cards .bootstrap-select .bs-searchbox {
    position: sticky;
    top: 0;
    z-index: 1;
    background-color: #fff;
}

/* Assign modal's Therapist/Floor/Room selects — same searchable selectpicker
   widget as the Client Assignment filters, sized to fill its field. */
.assignment-therapist-cards .bootstrap-select {
    width: 100% !important;
}

.assignment-therapist-cards .bootstrap-select > .dropdown-toggle {
    padding-top: .25rem;
    padding-bottom: .25rem;
    font-size: .8rem;
}

/* Start Time — in 12h format (the default; see bookingTimeFormat) the
   input actually visible to the user is flatpickr's altInput, which
   deliberately doesn't carry the .assignment-therapist-item-start-time
   class (so value-reading code can't accidentally match it too); scoping
   by .assignment-therapist-field .form-control instead of that class
   catches either input regardless of format. */
.assignment-therapist-field .form-control {
    width: 100%;
}

/* The padding-bottom reserve that keeps an open dropdown from being
   clipped by .modal-body's own overflow-y:auto only needs to exist WHILE
   something is actually open — added permanently it just pushes the "Add
   Service" button and modal footer further down every time, for no
   visible reason, whenever nothing is open. show.bs.dropdown/
   hide.bs.dropdown (below) toggle this class. */
#assignment_therapist_modal .assignment-table-wrapper.assignment-dropdown-open {
    padding-bottom: 320px;
}

/* Nav itself: compact date field + prev/next/Today, never wraps internally */
.assignment-inline-nav {
    display: flex;
    align-items: center;
    gap: .25rem;
    flex-wrap: nowrap;
    max-width: 100%;
}

.assignment-inline-nav .frontdesk-booking-date-picker,
.assignment-inline-nav .frontdesk-booking-date-eth-visible {
    width: 120px !important;
    min-width: 100px;
    flex-shrink: 1;
}

.assignment-inline-nav .booking-nav-btn {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.assignment-inline-nav .frontdesk-booking-today {
    flex-shrink: 0;
    padding: .25rem .5rem;
    font-size: .75rem;
    white-space: nowrap;
}

/* Client Assignment / Therapist Timing toolbar at lg (992–1199px) — the card
   is narrower here but still must stay on one line (see flex-wrap:nowrap
   above), so everything shrinks further than its xl sizing, and the whole
   toolbar is zoomed out a notch on top of that as extra headroom rather than
   let anything wrap or overflow. Only md and below (next block) are allowed
   to wrap onto multiple rows instead. */
@media (max-width: 1199.98px) {
    #assignment .assignment-toolbar,
    #therapist_timing_modal .assignment-toolbar {
        column-gap: .35rem;
        zoom: .97;
    }

    #assignment .assignment-toolbar .assignment-search-input,
    #therapist_timing_modal .assignment-toolbar .assignment-search-input {
        flex: 1 1 110px;
        min-width: 100px;
        max-width: 230px;
    }

    .assignment-filter-item {
        flex: 1 1 95px;
        min-width: 85px;
        max-width: 170px;
    }

    .assignment-filter-item .bootstrap-select > .dropdown-toggle {
        padding-left: .45rem;
        padding-right: .45rem;
        font-size: .75rem;
    }

    .assignment-inline-nav .frontdesk-booking-date-picker,
    .assignment-inline-nav .frontdesk-booking-date-eth-visible {
        width: 110px !important;
        min-width: 95px;
    }
}

@media (max-width: 991.98px) {
    /* Below lg, Bootstrap's own .modal-lg/.modal-xl width rules (which only
       kick in at >=992px) stop applying at all, leaving .modal-xl capped at
       the plain modal-dialog default (~500px) — every percentage-based
       toolbar rule below (16.666% etc.) was sized assuming this modal
       spans close to the full viewport, same as #assignment (the
       Assignment tab's own non-modal container, already full-width by
       virtue of not being inside a dialog at all), so without this it
       doesn't just look narrow, the toolbar math breaks down too. */
    #therapist_timing_modal .modal-xl {
        max-width: calc(100vw - 1rem);
        margin: .5rem auto;
    }

    #assignment .assignment-toolbar,
    #therapist_timing_modal .assignment-toolbar {
        flex-wrap: wrap;
        column-gap: .5rem;
        row-gap: .5rem;
        zoom: 1;
    }

    /* Row 1: search + the 5 selects, each sized to exactly 1/6 of the row
       (6 * 1/6 = 100%) so there's zero space left on that line — guaranteeing
       the clear/Therapist Timing/date-nav controls that follow in DOM order
       are pushed onto their own row 2, instead of wrapping unpredictably. */
    #assignment .assignment-toolbar .assignment-search-input,
    #therapist_timing_modal .assignment-toolbar .assignment-search-input,
    .assignment-filter-item {
        flex: 1 1 calc(16.666% - .42rem);
        min-width: 100px;
        max-width: none;
    }

    .assignment-filter-item .bootstrap-select > .dropdown-toggle {
        padding-left: .5rem;
        padding-right: .5rem;
        font-size: .8rem;
    }

    .assignment-inline-nav .frontdesk-booking-date-picker,
    .assignment-inline-nav .frontdesk-booking-date-eth-visible {
        width: 110px !important;
        min-width: 90px;
    }

    /* Row 2: clear + Therapist Timing stay put at the left (their natural
       compact width); margin-left:auto pins the date-nav cluster to the
       right edge of that same second row. */
    #assignment .assignment-toolbar .assignment-inline-nav,
    #therapist_timing_modal .assignment-toolbar .assignment-inline-nav {
        flex: 0 1 auto;
        max-width: 100%;
        margin-left: auto;
    }
}

@media (max-width: 767.98px) {
    /* Four rows: search alone; Type/Status/Mode; Floor/Therapist; then
       clear/Therapist Timing with the date-nav pinned to the right of that
       last row. Each row's items sum to exactly 100% so the next item is
       forced onto a fresh row instead of trailing into leftover space. */
    #assignment .assignment-toolbar .assignment-search-input,
    #therapist_timing_modal .assignment-toolbar .assignment-search-input {
        flex: 1 1 100%;
        min-width: 0;
        max-width: none;
    }

    .assignment-filter-item {
        flex: 1 1 calc(33.333% - .42rem);
        min-width: 100px;
    }

    .assignment-filter-item.assignment-filter-item-pair {
        flex: 1 1 calc(50% - .5rem);
        min-width: 140px;
    }

    #assignment .assignment-toolbar .assignment-inline-nav,
    #therapist_timing_modal .assignment-toolbar .assignment-inline-nav {
        flex: 0 1 auto;
        max-width: 100%;
        margin-left: auto;
    }
}

@media (max-width: 575.98px) {
    .assignment-filter-item,
    .assignment-filter-item.assignment-filter-item-pair {
        flex: 1 1 100%;
        min-width: 0;
    }

    #assignment .assignment-toolbar .assignment-inline-nav,
    #therapist_timing_modal .assignment-toolbar .assignment-inline-nav {
        flex: 1 1 100%;
        margin-left: 0;
        flex-wrap: wrap;
        row-gap: .35rem;
        justify-content: center;
    }

    .assignment-inline-nav .frontdesk-booking-date-picker,
    .assignment-inline-nav .frontdesk-booking-date-eth-visible {
        flex: 1 1 140px;
        width: auto !important;
    }
}

#assignment .card-body {
    overflow: hidden;
}

#assignment .table-responsive,
#therapist_timing_modal .table-responsive {
    overflow-x: auto;
}

/* Header casing + row stripe/hover/select — matches services.blade.php's
   #service_table_main treatment. */
#assignment table thead th,
#assignment table thead th *,
#therapist_timing_modal table thead th,
#therapist_timing_modal table thead th * {
    text-transform: capitalize !important;
}

#assignment .assignment-attendance-table tbody tr,
#therapist_timing_modal .assignment-attendance-table tbody tr {
    cursor: pointer;
}

#assignment .assignment-attendance-table tbody tr.active-row,
#assignment .assignment-attendance-table tbody tr.active-row td,
#therapist_timing_modal .assignment-attendance-table tbody tr.active-row,
#therapist_timing_modal .assignment-attendance-table tbody tr.active-row td {
    background-color: #e1e1e2 !important;
}

/* RowGroup header rows (Therapist Timing, grouped by employee_skill_sets
   category; Employee Info's own task table, grouped by Booking Number —
   see initBookingInfoDetailsTable()'s groupColumnIndex param) — the vendor
   rowGroup.bootstrap4.min.css isn't linked, so this is a themed equivalent
   scoped to these tables. */
#assignment .assignment-attendance-table tr.dtrg-group td,
#therapist_timing_modal .assignment-attendance-table tr.dtrg-group td,
#employee_info_modal .booking-info-details-table tr.dtrg-group td {
    background-color: #f3f2f7;
    font-weight: 600;
    padding-top: .4rem;
    padding-bottom: .4rem;
    text-align: center;
}

#assignment .assignment-timing-subtabs,
#therapist_timing_modal .assignment-timing-subtabs {
    justify-content: center;
}

#assignment .assignment-timing-subtabs .nav-link,
#therapist_timing_modal .assignment-timing-subtabs .nav-link {
    padding: .5rem 1.25rem;
    font-size: 1.05rem;
}

/* Freeze the Action column in Customer Assignment so it stays visible
   while the table scrolls horizontally on narrow screens. tr:not(.dtrg-group)
   keeps this off the RowGroup header row's single colspan'd cell, which
   would otherwise also match :last-child and end up sticky-positioned.
   Desktop only — this ID-scoped position:sticky otherwise beats
   cardcustom.css's class-scoped ".mobile-dt tbody td:last-child { position:
   absolute; ... }" on specificity (neither rule uses !important, so the ID
   selector wins), which is exactly why the Action/info-icon cell was
   falling back into normal document flow (rendering at the bottom of the
   card) instead of pinning beside Status like services.blade.php's table. */
@media (min-width: 769px) {
    #assignmentCustomersTable th:last-child,
    #assignmentCustomersTable tbody tr:not(.dtrg-group) td:last-child,
    #assignmentAttendanceSpaTable th:last-child,
    #assignmentAttendanceSpaTable tbody tr:not(.dtrg-group) td:last-child,
    #assignmentAttendanceSalonTable th:last-child,
    #assignmentAttendanceSalonTable tbody tr:not(.dtrg-group) td:last-child {
        position: sticky;
        right: 0;
        z-index: 1;
        background-color: #fff;
        box-shadow: -2px 0 3px rgba(0, 0, 0, .08);
    }

    #assignmentCustomersTable thead th:last-child,
    #assignmentAttendanceSpaTable thead th:last-child,
    #assignmentAttendanceSalonTable thead th:last-child {
        z-index: 2;
    }
}

/* cardcustom.css's app-wide ".dataTables_scrollBody { height: auto
   !important; max-height: none !important; }" defeats scrollY on every
   DataTable in the app — reclaim it for just this table (ID-scoped
   !important beats that class-only !important) so at least 50 rows are
   visible before it scrolls internally, header pinned, instead of the
   whole page growing to fit however many rows loaded. Desktop only —
   below 768px the table switches to cardcustom.css's .mobile-dt card
   layout (each row becomes a tall card), so this table needs cardcustom's
   own auto-height behavior back to let the page scroll through those
   cards naturally instead of cramming them into a tiny fixed scrollbox. */
@media (min-width: 769px) {
    #assignmentCustomersTable_wrapper .dataTables_scrollBody {
        min-height: 0 !important;
        height: 60vh !important;
        max-height: 60vh !important;
        overflow-y: auto !important;
    }
}

.assignment-customer-name {
    font-weight: 500;
    line-height: 1.3;
}

.assignment-customer-code {
    line-height: 1.2;
    font-size: .75rem;
}

 #assignment .assignment-timing-header,
#assignment .booking-info-details-header {
    min-height: 0;
    padding-top: .5rem;
    padding-bottom: .35rem;
}   
#bookingModal .modal-dialog-centered{
    min-height:calc(100% - 3.5rem);
    align-items:flex-start;
    margin: 1.75rem auto;
}

#bookingModal .modal-header {
    min-width: 0;
}

#bookingModal .modal-title {
    min-width: 0;
    font-size: 1.35rem;
}

/* Matches the status badge font size used by services.blade.php /
   spa_settings.blade.php's .status-badge, instead of inheriting the
   larger ambient header text size. */
#bookingModalCodeBadge {
    font-size: 18px;
}

#bookingModal .modal-header .ml-auto {
    min-width: 0;
    flex: 0 0 auto;
}

#bookingModal .modal-header .close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1;
    flex: 0 0 auto;
}

/* The close button lives inside a bare <div class="row"> (no .col-* wrapper
   to cancel Bootstrap's -15px row margins), which bleeds it past the modal's
   edge — invisible/clipped once the dialog goes edge-to-edge on small
   screens. Neutralize the row and pin the button to a fixed size instead. */
#clientaddmoal .modal-header {
    flex-wrap: wrap;
    align-items: center;
}

#clientaddmoal .modal-header .row {
    margin-left: 0;
    margin-right: 0;
    align-items: center;
    justify-content: flex-end;
    flex: 1 1 auto;
    min-width: 0;
}

#clientaddmoal .modal-header .close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    margin: 0 0 0 .5rem !important;
    padding: 0 !important;
    line-height: 1;
    flex: 0 0 auto;
}

#bookingModal #spa_table_,
#bookingModal #salone_table_{
    min-width:1180px;
}

#bookingModal #spa_table_ th,
#bookingModal #spa_table_ td,
#bookingModal #salone_table_ th,
#bookingModal #salone_table_ td{
    vertical-align:middle;
    white-space:nowrap;
}

#booking_info_modal .booking-info-details-table th,
#assignment_booking_info_modal .booking-info-details-table th,
#booking_info_modal .booking-info-details-table td,
#assignment_booking_info_modal .booking-info-details-table td{
    vertical-align:middle;
    white-space:nowrap;
    padding:.65rem .75rem;
}

#booking_info_modal .booking-info-details-table.dataTable,
#assignment_booking_info_modal .booking-info-details-table.dataTable{
    width:100% !important;
}

/* Assignment tab attendance status pills — matches services.blade.php's
   .status-badge convention (not shared globally, so redefined here).
   .assignment-therapist-cards is the Assign modal's own Therapist &
   Placement list (cards, not a table — see assignmentCustomerStatusBadge())
   — it needs the exact same rules as .assignment-attendance-table since it
   used to just be a table sharing that class, before the card rewrite. */
.assignment-attendance-table .status-badge,
.assignment-therapist-cards .status-badge,
.booking-info-details-table .status-badge {
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.assignment-attendance-table .status-active,
.assignment-therapist-cards .status-active,
.booking-info-details-table .status-active {
    background: #28c76f;
    color: #fff;
}

.assignment-attendance-table .status-confirmed,
.assignment-therapist-cards .status-confirmed,
.booking-info-details-table .status-confirmed {
    background: #198754;
    color: #fff;
}

.assignment-attendance-table .status-draft,
.assignment-therapist-cards .status-draft,
.booking-info-details-table .status-draft {
    background: #6c757d;
    color: #fff;
}

/* Therapist Timing "R"/"A" selection-mode badges — distinct colors so
   Request and Assignment are easy to tell apart at a glance. */
.assignment-attendance-table .status-request,
.assignment-therapist-cards .status-request,
.booking-info-details-table .status-request {
    background: #FD7E14;
    color: #fff;
}

.assignment-attendance-table .status-assignment,
.assignment-therapist-cards .status-assignment,
.booking-info-details-table .status-assignment {
    background: #20C997;
    color: #212529;
}

/* Customer Assignment status badges — same colors as the Frontdesk
   booking-card status text (.booking-card-status.<slug>), so "Checked In"
   etc. read the same way in both places. .booking-info-details-table is
   the Frontdesk Booking Information modal's own Spa/Salon details tables —
   same per-service status badges, needing the exact same colors. */
.assignment-attendance-table .status-booked, .assignment-therapist-cards .status-booked, .booking-info-details-table .status-booked { background: #6c757d; color: #fff; }
.assignment-attendance-table .status-checked-in, .assignment-therapist-cards .status-checked-in, .booking-info-details-table .status-checked-in { background: #6F42C1; color: #fff; }
.assignment-attendance-table .status-confirmed-booking, .assignment-therapist-cards .status-confirmed-booking, .booking-info-details-table .status-confirmed-booking { background: #FFC107; color: #212529; }
.assignment-attendance-table .status-waiting-therapist, .assignment-therapist-cards .status-waiting-therapist, .booking-info-details-table .status-waiting-therapist { background: #FFC107; color: #212529; }
.assignment-attendance-table .status-assigned, .assignment-therapist-cards .status-assigned, .booking-info-details-table .status-assigned { background: #17A2B8; color: #fff; }
.assignment-attendance-table .status-in-service, .assignment-therapist-cards .status-in-service, .booking-info-details-table .status-in-service { background: #2196F3; color: #fff; }
.assignment-attendance-table .status-service-completed, .assignment-therapist-cards .status-service-completed, .booking-info-details-table .status-service-completed { background: #20C997; color: #212529; }
.assignment-attendance-table .status-ready-payment, .assignment-therapist-cards .status-ready-payment, .booking-info-details-table .status-ready-payment { background: #FD7E14; color: #fff; }
.assignment-attendance-table .status-invoice-generated, .assignment-therapist-cards .status-invoice-generated, .booking-info-details-table .status-invoice-generated { background: #495057; color: #fff; }
.assignment-attendance-table .status-partially-paid, .assignment-therapist-cards .status-partially-paid, .booking-info-details-table .status-partially-paid { background: #E0A800; color: #212529; }
.assignment-attendance-table .status-paid, .assignment-therapist-cards .status-paid, .booking-info-details-table .status-paid { background: #198754; color: #fff; }
.assignment-attendance-table .status-closed, .assignment-therapist-cards .status-closed, .booking-info-details-table .status-closed { background: #6C757D; color: #fff; }
.assignment-attendance-table .status-cancelled, .assignment-therapist-cards .status-cancelled, .booking-info-details-table .status-cancelled { background: #DC3545; color: #fff; }
.assignment-attendance-table .status-no-show, .assignment-therapist-cards .status-no-show, .booking-info-details-table .status-no-show { background: #842029; color: #fff; }

/* Booking Info modal DataTable search */
#booking_info_modal .booking-info-dt-search-wrap,
#assignment_booking_info_modal .booking-info-dt-search-wrap,
#assignment_therapist_modal .booking-info-dt-search-wrap {
    padding: .5rem .75rem .3rem;
}

#booking_info_modal .booking-info-dt-search-wrap .dataTables_filter,
#assignment_booking_info_modal .booking-info-dt-search-wrap .dataTables_filter,
#assignment_therapist_modal .booking-info-dt-search-wrap .dataTables_filter {
    float: none;
    text-align: left;
}

#booking_info_modal .booking-info-dt-search-wrap .dataTables_filter label,
#assignment_booking_info_modal .booking-info-dt-search-wrap .dataTables_filter label,
#assignment_therapist_modal .booking-info-dt-search-wrap .dataTables_filter label {
    display: flex;
    align-items: center;
    gap: .4rem;
    margin: 0;
    font-size: .85rem;
    color: #5e5873;
    font-weight: 500;
}

#booking_info_modal .booking-info-dt-search-wrap .dataTables_filter input,
#assignment_booking_info_modal .booking-info-dt-search-wrap .dataTables_filter input,
#assignment_therapist_modal .booking-info-dt-search-wrap .dataTables_filter input {
    border: 1px solid #b7bfcc;
    border-radius: .35rem;
    padding: .3rem .65rem;
    font-size: .85rem;
    width: 220px;
    outline: none;
    margin-left: 0 !important;
}

#booking_info_modal .booking-info-dt-search-wrap .dataTables_filter input:focus,
#assignment_booking_info_modal .booking-info-dt-search-wrap .dataTables_filter input:focus,
#assignment_therapist_modal .booking-info-dt-search-wrap .dataTables_filter input:focus {
    border-color: #7367f0;
    box-shadow: 0 0 0 .2rem rgba(115,103,240,.15);
}

#booking_info_modal td span.highlight,
#assignment_booking_info_modal td span.highlight,
#assignment td span.highlight,
#therapist_timing_modal td span.highlight {
    background-color: #fff176;
    padding: 0 1px;
    border-radius: 2px;
    font-weight: inherit;
}

#bookingModal #spa_table_ .form-control,
#bookingModal #spa_table_ .form-select,
#bookingModal #spa_table_ .select2-container,
#bookingModal #salone_table_ .form-control,
#bookingModal #salone_table_ .form-select,
#bookingModal #salone_table_ .select2-container{
    width:100% !important;
    min-width:120px;
}

#bookingModal .booking-client-cell{
    min-width:220px;
}

#bookingModal .booking-service-cell{
    min-width:240px;
}

#bookingModal .booking-selection-cell{
    min-width:200px;
}

#bookingModal .booking-therapist-cell{
    min-width:220px;
}

#bookingModal .booking-type-cell,
#bookingModal .booking-mode-cell{
    min-width:170px;
}

#bookingModal .booking-category-cell,
#bookingModal .booking-time-cell{
    min-width:160px;
}

/* Booking Time's flatpickr input (and its altInput, when 12h format is on
   — see initBookingServiceTimeFlatpickr()) left-aligned its placeholder/
   value like a plain text field by default, out of step with how
   centered this column reads next to the rest of the row. */
#bookingModal .booking-time-cell input {
    text-align: center;
}

/* Ensure flatpickr altInput is visible when 12-hour format is enabled */
#bookingModal .booking-time-cell input[data-flatpickr-source].flatpickr-input[type="hidden"] + .form-control.flatpickr-input {
    display: block !important;
}

#bookingModal .booking-action-cell{
    min-width:150px;
}

/* Past-time masking for Booking Time now works through flatpickr's own
   minTime (see applyPastTimeMaskToSelect()) instead of disabled <option>
   styling, back when the field was a select2 dropdown. */

#bookingModal .booking-action-check input{
    margin:0;
    accent-color:#00cfe8;
}

#bookingModal tr.booking-child-service-row .booking-client-cell{
    white-space:nowrap;
}

#bookingModal .select2-selection--single{
    height:38px !important;
}

#bookingModal .select2-selection__rendered{
    line-height:36px !important;
}

#bookingModal .select2-selection__arrow{
    height:36px !important;
}

.booking-client-dropdown-action{
    padding:.5rem;
    border-bottom:1px solid #ebe9f1;
    background:#fff;
}

.booking-client-option{
    display:flex;
    align-items:center;
    gap:.5rem;
    white-space:nowrap;
}

.booking-client-option strong{
    color:#5e5873;
    flex-shrink:0;
}

.booking-client-option span{
    color:#3b4253;
    flex-shrink:0;
}

.booking-client-option small{
    color:#82868b;
    flex-shrink:0;
}

/* Let the client dropdown expand to fit content instead of being clipped to column width */
#bookingModal .select2-container--open .select2-dropdown,
#bookingModal .select2-dropdown{
    width:auto !important;
    min-width:320px;
}

#bookingModal .booking-table-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-bottom: 0;
}

#bookingModal .booking-ctrl-item {
    position: relative;
    display: grid;
    grid-template-columns: auto auto;
    align-items: center;
    column-gap: .45rem;
    row-gap: .15rem;
}

#bookingModal .booking-ctrl-label {
    font-weight: 600;
    white-space: nowrap;
    font-size: .88rem;
    color: #3b4253;
    margin-bottom: 0;
}

/* Booking Mode heading is not bold; the Walk-in / Phone options are. */
#bookingModal .booking-ctrl-label.booking-mode-label {
    font-weight: 400;
}

#bookingModal .booking-mode-radio-group .booking-radio-option {
    font-weight: 700;
}

#bookingModal .booking-ctrl-item .booking-number-of-clients {
    width: 80px;
    min-width: 60px;
}

/* Validation messages are taken out of flow so they never push the
   controls up or shift the layout when they appear. */
#bookingModal .booking-ctrl-item .booking-mode-error,
#bookingModal .booking-ctrl-item .booking-number-of-clients-error {
    position: absolute;
    top: 100%;
    left: 0;
    grid-column: 2;
    display: block;
    line-height: 1.2;
    white-space: nowrap;
    margin-top: 1px;
    z-index: 2;
}

/* Center the Booking Mode validation message under the Direct Check-in /
   Booking Mode controls instead of left-aligning it. */
#bookingModal .booking-ctrl-item .booking-mode-error {
    left: 0;
    transform: translateX(-50%);
    white-space: nowrap;
    text-align: center;
}

#bookingModal .booking-tab-control-panel small:empty {
    display: none !important;
    margin: 0;
}

/* Inline tab + controls bar */
.booking-modal-tab-row {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: .35rem .75rem;
    margin-bottom: .75rem;
}

.booking-modal-tab-row .booking-modal-tabs {
    flex-shrink: 0;
    border-bottom: none;
}

.booking-modal-tab-row .booking-modal-tabs .nav-link {
    border: 1px solid transparent !important;
    border-radius: .35rem !important;
    padding: .45rem .9rem;
    white-space: nowrap;
    color: #6e6b7b;
}

.booking-modal-tab-row .booking-modal-tabs .nav-link.active {
    border-color: transparent !important;
    background: transparent;
    color: #7367f0;
    font-weight: 600;
    border-bottom: 2px solid #7367f0 !important;
    border-radius: 0 !important;
}

.booking-modal-tab-controls {
    flex: 1 1 auto;
    min-width: 0;
}

.booking-info-details-header{
    position:relative;
    display:flex !important;
    align-items:center;
    gap: .75rem;
    min-height:44px;
}

.booking-info-tab-controls {
    flex: 1 1 auto;
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1.25rem;
    flex-wrap: wrap;
}

.booking-info-ctrl-panel {
    display: flex;
    align-items: center;
    gap: .85rem;
    flex-wrap: wrap;
}

.booking-info-ctrl-item {
    display: flex;
    align-items: center;
    gap: .35rem;
    font-size: .88rem;
    white-space: nowrap;
}

.booking-info-ctrl-item strong {
    font-weight: 600;
    color: #3b4253;
}

.booking-info-type-tabs{
    position: static;
    transform: none;
    margin-right: auto;
}

.booking-info-type-tabs .nav-link{
    padding:.45rem .85rem;
    font-weight:600;
}

.booking-info-type-tabs .nav-link.active{
    color:#6259ca;
}

.assignment-timing-header {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .35rem;
    flex-direction: column;
    text-align: center;
}

.assignment-timing-title {
    font-weight: 600;
    color: #3b4253;
    white-space: nowrap;
}

.assignment-timing-header .booking-info-type-tabs {
    margin-left: 0;
    width: 100%;
    justify-content: center;
}

.assignment-timing-header .assignment-timing-title,
.assignment-timing-header .booking-info-type-tabs {
    align-self: center;
}

.assignment-date-toolbar {
    padding-left: .25rem;
}

/* Client Assignment's own card only — Bootstrap's default .card-body
   horizontal padding (~1.25rem) is wasted width this specific table can't
   afford, with 15 columns of real content to show. Not touched app-wide;
   every other card keeps the normal padding. */
.assignment-customers-card-body {
    padding-left: 0rem;
    padding-right: 0rem;
}

.assignment-attendance-table {
    width: 100% !important;
}

#assignment .dataTables_wrapper .row,
#therapist_timing_modal .dataTables_wrapper .row {
    align-items: center;
    margin-left: 0;
    margin-right: 0;
}

#assignment .dataTables_filter,
#therapist_timing_modal .dataTables_filter {
    text-align: left;
}

#assignment .dataTables_filter label,
#therapist_timing_modal .dataTables_filter label {
    margin-bottom: .15rem;
    width: 100%;
}

#assignment .dataTables_filter input,
#therapist_timing_modal .dataTables_filter input {
    max-width: 220px;
    margin-left: 0;
}

#assignment .dataTables_paginate,
#therapist_timing_modal .dataTables_paginate {
    padding-top: .5rem;
    display: flex;
    justify-content: flex-end;
}

#assignment .dataTables_info,
#assignment .dataTables_length,
#therapist_timing_modal .dataTables_info,
#therapist_timing_modal .dataTables_length {
    padding-top: .5rem;
}

#assignment .assignment-toolbar,
#therapist_timing_modal .assignment-toolbar {
    margin-bottom: .25rem !important;
}

#booking_confirm_action{
    position: static;
}

/* Confirm Booking Swal — center the "?" inside its circle, matching
   clients.blade.php's .consent-confirm-popup icon treatment. Without this,
   SweetAlert2's default .swal2-question icon renders thin/off-center. */
.booking-confirm-popup .swal2-icon.swal2-question {
    display: flex !important;
    width: 68px !important;
    min-width: 68px !important;
    max-width: 68px !important;
    height: 68px !important;
    min-height: 68px !important;
    max-height: 68px !important;
    border-width: 3px !important;
    border-color: #cadeec !important;
    color: #adbdc7 !important;
    margin: 0.7rem auto 0.6rem !important;
    transform: none !important;
}

.booking-confirm-popup .swal2-icon.swal2-question .swal2-icon-content {
    font-size: 45px !important;
    font-weight: 300 !important;
    line-height: 1 !important;
    transform: translateY(-1px) !important;
}

/* Without this, the radio+label flex items are allowed to shrink narrower
   than their text's natural width, so the label text itself line-wraps
   mid-word (e.g. "In" / "person" on separate lines) instead of the whole
   label wrapping to a new row as one piece. */
.booking-confirm-popup .swal2-radio label {
    white-space: nowrap;
    flex: 0 0 auto;
}

#bookingModal .booking-radio-option input[type="radio"]{
    margin:0;
    accent-color:#00cfe8;
}

.booking-page-header-row {
    align-items: center;
    flex-wrap: nowrap;
}

.booking-page-title-col,
.booking-page-tabs-col,
.booking-page-actions-col {
    min-width: 0;
}

.booking-page-title-col,
.booking-page-tabs-col,
.booking-page-actions-col {
    display: flex;
    align-items: center;
}

.booking-page-title-col {
    justify-content: flex-start;
}

.booking-page-tabs-col {
    justify-content: center;
}

.booking-page-actions-col {
    justify-content: flex-end;
}

.booking-page-title-col .form_title {
    margin-bottom: 0;
    line-height: 1;
}

.booking-page-tabs {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    border-bottom: 0;
    scrollbar-width: none;
    width: 100%;
}

.booking-page-tabs::-webkit-scrollbar {
    display: none;
}

.booking-page-tabs .nav-item {
    flex: 0 0 auto;
}

.booking-page-tabs .nav-link {
    white-space: nowrap;
    padding-left: .65rem;
    padding-right: .65rem;
}

.booking-page-actions-col {
    white-space: nowrap;
}

.category-tab-dot{
    display:none;
    width:7px;
    height:7px;
    border-radius:50%;
    background:#28c76f;
    margin-right:.3rem;
    vertical-align:middle;
}

.category-tab-dot.active{
    display:inline-block;
}

.booking-main-category-tabs{
    display:flex;
    justify-content:center;
    gap:.35rem;
    overflow-x:auto;
    border-bottom:0;
    margin-bottom:.75rem;
    padding:.25rem .25rem .5rem;
}

.booking-main-category-tabs .nav-link{
    border:0 !important;
    color:#3b4253;
    min-width:110px;
    text-align:center;
    font-weight:600;
    padding:.65rem .85rem;
    position:relative;
}

.booking-main-category-tabs .nav-link.active{
    background:transparent;
    color:#6259ca;
    border:0 !important;
    border-radius:0;
}

.booking-main-category-tabs .nav-link.active::after{
    content:"";
    position:absolute;
    left:.85rem;
    right:.85rem;
    bottom:0;
    height:3px;
    background:#6259ca;
}

.booking-main-category-tabs .nav-link:hover{
    color:#6259ca;
}

.frontdesk-table-scroll{
    width:100%;
    overflow-x:auto;
    overflow-y:visible;
}

.frontdesk-table{
    min-width:max-content;
    margin-bottom:0;
    table-layout:fixed;
}

.frontdesk-table th,
.frontdesk-table td{
    width:220px;
    min-width:220px;
    max-width:220px;
    white-space:nowrap;
    vertical-align:middle;
    overflow:hidden;
}

.frontdesk-table th:first-child,
.frontdesk-table td:first-child{
    position:sticky;
    left:0;
    z-index:3;
    min-width:90px;
    width:90px;
    background:#fff;
    box-shadow:1px 0 0 #dee2e6;
}

.frontdesk-table thead th{
    position:sticky;
    top:0;
    z-index:2;
    background:#f8f9fb;
    white-space:normal;
    overflow:visible;
    word-break:break-word;
    line-height:1.2;
}

.frontdesk-table thead th:first-child{
    z-index:4;
}

.frontdesk-table th.frontdesk-draggable-column{
    cursor:grab;
    user-select:none;
}

.frontdesk-table th.frontdesk-draggable-column:active{
    cursor:grabbing;
}

.frontdesk-table th.frontdesk-draggable-column[draggable="false"]{
    cursor:default;
}

.frontdesk-table th.frontdesk-column-dragging{
    opacity:.55;
}

.frontdesk-table th.frontdesk-column-drop-target{
    box-shadow:inset 3px 0 0 #6259ca;
}

/* Neutral - newly created booking */
.booking-card.booked {
    border-left: 4px solid #6C757D; /* Secondary */
}

/* Waiting for confirmation */
.booking-card.confirmed {
    border-left: 4px solid #FFC107; /* Warning */
}

/* Customer has arrived */
.booking-card.checked-in {
    border-left: 4px solid #7367F0; /* Primary/Purple */
}

/* Waiting to be called */
.booking-card.waiting-therapist {
    border-left: 4px solid #FF9F43; /* Orange */
}

/* Therapist/floor/room assigned, service not started yet */
.booking-card.assigned {
    border-left: 4px solid #17A2B8; /* Cyan */
}

/* Service in progress */
.booking-card.in-service {
    border-left: 4px solid #2196F3; /* Blue — distinct from Checked In's purple */
}

/* Therapist finished */
.booking-card.service-completed {
    border-left: 4px solid #20C997; /* Teal */
}

/* Waiting for cashier/payment */
.booking-card.ready-payment {
    border-left: 4px solid #FD7E14; /* Orange */
}

/* Invoice created */
.booking-card.invoice-generated {
    border-left: 4px solid #495057; /* Dark Gray */
}

/* Deposit received */
.booking-card.partially-paid {
    border-left: 4px solid #E0A800; /* Amber */
}

/* Fully paid */
.booking-card.paid {
    border-left: 4px solid #28C76F; /* Success Green */
}

/* Finished */
.booking-card.closed {
    border-left: 4px solid #6C757D; /* Secondary */
}

/* Cancelled */
.booking-card.cancelled {
    border-left: 4px solid #EA5455; /* Danger */
}

/* Customer didn't arrive */
.booking-card.no-show {
    border-left: 4px solid #842029; /* Dark Red */
}

.frontdesk-booking-card[draggable="true"]{
    cursor:grab;
}

.frontdesk-booking-card.booking-dragging{
    opacity:.55;
    cursor:grabbing;
}

.booking-slot.booking-drop-target{
    outline:2px dashed #0D6EFD;
    outline-offset:-4px;
}

/* Consistent info-modal heading style — matches services.blade.php,
   clients.blade.php and spa_settings.blade.php's info/log modal headers. */
#action-log-universal-modal .modal-header .modal-title {
    font-weight: 700;
    letter-spacing: 0.01rem;
    line-height: 1.2;
}

@media (max-width: 991.98px) {
    #action-log-universal-modal {
        padding: 0 !important;
    }

    #action-log-universal-modal form {
        height: 100dvh;
        margin: 0;
    }

    #action-log-universal-modal .modal-dialog,
    #action-log-universal-modal .action_slide_modal {
        position: fixed !important;
        inset: 0 !important;
        margin: 0 !important;
        width: 100vw !important;
        min-width: 100vw !important;
        max-width: 100vw !important;
        height: 100dvh !important;
        min-height: 0 !important;
        max-height: 100dvh !important;
        transform: none !important;
    }

    #action-log-universal-modal .modal-content {
        width: 100% !important;
        height: 100dvh !important;
        min-height: 0 !important;
        max-height: 100dvh !important;
        border-radius: 0 !important;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #action-log-universal-modal .modal-header,
    #action-log-universal-modal .modal-footer {
        flex: 0 0 auto;
    }

    #action-log-universal-modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        height: auto !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        padding: .75rem !important;
    }

    #action-log-universal-modal .modal-footer {
        background: #fff;
        border-top: 1px solid #dee2e6;
        justify-content: flex-end;
    }
}

@media (max-width: 767.98px) {
    #action-log-universal-modal .modal-header {
        position: relative;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        padding: .75rem 3rem .75rem .85rem;
    }

    #action-log-universal-modal .modal-title,
    #action-log-universal-modal #action-log-title {
        flex: 1 1 auto;
        max-width: 100%;
        white-space: normal;
        line-height: 1.2;
        margin-bottom: 0;
    }

    #action-log-universal-modal #action-log-status-lbl {
        width: 100%;
        padding-right: 0 !important;
        margin-top: .25rem;
        text-align: left !important;
    }

    #action-log-universal-modal .close {
        position: absolute;
        top: .65rem;
        right: .85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        margin: 0 !important;
        padding: 0 !important;
        z-index: 2;
        opacity: 1;
        line-height: 1;
    }
}

#booking_info_status{
    background:transparent !important;
    padding:0;
    border-radius:0;
    line-height:1.2;
    color:#6F42C1 !important;
}

#booking_info_status.booked{ color:#6c757d !important; }
#booking_info_status.checked-in{ color:#6F42C1 !important; }
#booking_info_status.confirmed{ color:#FFC107 !important; }
#booking_info_status.waiting-therapist{ color:#FFC107 !important; }
#booking_info_status.assigned{ color:#17A2B8 !important; }
#booking_info_status.in-service{ color:#2196F3 !important; }
#booking_info_status.service-completed{ color:#20C997 !important; }
#booking_info_status.ready-payment{ color:#FD7E14 !important; }
#booking_info_status.invoice-generated{ color:#495057 !important; }
#booking_info_status.partially-paid{ color:#E0A800 !important; }
#booking_info_status.paid{ color:#198754 !important; }
#booking_info_status.closed{ color:#6C757D !important; }
#booking_info_status.cancelled{ color:#DC3545 !important; }
#booking_info_status.no-show{ color:#842029 !important; }

/* Same status colors for the Assignment Booking Information modal's
   status badge (#booking_info_status above only covers the Frontdesk
   modal's id). */
#assignment_booking_info_status{ background:transparent !important; padding:0; border-radius:0; line-height:1.2; color:#6F42C1 !important; }
#assignment_booking_info_status.booked{ color:#6c757d !important; }
#assignment_booking_info_status.checked-in{ color:#6F42C1 !important; }
#assignment_booking_info_status.confirmed{ color:#FFC107 !important; }
#assignment_booking_info_status.waiting-therapist{ color:#FFC107 !important; }
#assignment_booking_info_status.assigned{ color:#17A2B8 !important; }
#assignment_booking_info_status.in-service{ color:#2196F3 !important; }
#assignment_booking_info_status.service-completed{ color:#20C997 !important; }
#assignment_booking_info_status.ready-payment{ color:#FD7E14 !important; }
#assignment_booking_info_status.invoice-generated{ color:#495057 !important; }
#assignment_booking_info_status.partially-paid{ color:#E0A800 !important; }
#assignment_booking_info_status.paid{ color:#198754 !important; }
#assignment_booking_info_status.closed{ color:#6C757D !important; }
#assignment_booking_info_status.cancelled{ color:#DC3545 !important; }
#assignment_booking_info_status.no-show{ color:#842029 !important; }

.booking-calendar-shell{
    --therapist-label-width:82px;
    --therapist-column-width:220px;
    --therapist-count:1;
    border:1px solid #ddd;
    border-radius:4px;
    overflow-x:auto;
    overflow-y:auto;
    max-height:75vh;
    background:#fff;
}

.booking-grid-empty{
    border:1px solid #ddd;
    border-radius:4px;
    background:#fff;
    padding:3rem 1rem;
    text-align:center;
    color:#999;
    font-size:.95rem;
}

.booking-main-therapists{
    /* border-collapse:separate (not collapse) — position:sticky on table
       cells is unreliable across browsers with collapsed borders, which is
       why the sticky "Therapists" corner cell wasn't actually staying put
       on horizontal scroll. border-spacing:0 keeps the visual result the
       same as collapsed borders would have looked. */
    border-collapse:separate;
    border-spacing:0;
    table-layout:fixed;
    background:#fff;
    /* No max(100%, ...) floor here on purpose — with table-layout:fixed, a
       table width larger than the sum of its own columns gets that extra
       space distributed across them, stretching every column wider the
       fewer therapists are active. Columns must stay a constant width
       regardless of count; the table itself just ends up narrower than the
       container when there are only a couple of active therapists. */
    min-width:calc(var(--therapist-label-width) + (var(--therapist-count) * var(--therapist-column-width)));
    width:calc(var(--therapist-label-width) + (var(--therapist-count) * var(--therapist-column-width)));
}

.booking-main-therapists th{
    height:44px;
    border-right:1px solid #cfd3da;
    border-bottom:1px solid #cfd3da;
    background:#f8f9fb;
    padding:.35rem .55rem;
    vertical-align:middle;
    white-space:nowrap;
    font-size:.82rem;
    color:#3b4253;
    position:sticky;
    top:0;
    z-index:2;
}

.booking-main-therapists-label{
    font-weight:700;
    font-size:.74rem;
    line-height:1.1;
    text-align:center;
    width:var(--therapist-label-width);
    position:sticky;
    left:0;
    z-index:4;
}

.booking-main-therapist-chip{
    display:none;
    width:var(--therapist-column-width);
    font-weight:500;
    text-align:center;
}

/* Whole-column highlight when the search box matches this therapist's own
   name (not a booking inside their column — the column header itself). */
.booking-main-therapist-chip.search-match{
    background:#fff176 !important;
}

.booking-therapist-slot.search-match{
    box-shadow:inset 0 0 0 2px #fbc02d;
}

.booking-therapist-slot{
    display:none;
    width:var(--therapist-column-width);
    vertical-align:top;
    border-right:1px solid #e4e7ec;
    min-height:45px;
    background-color:var(--slot-bg) !important;
    border-left:1px solid var(--slot-border) !important;
}

.booking-therapist-slot.active{
    display:table-cell;
}

/* A visible therapist column can still contain cards belonging to a
   different category than the active tab (multi-skilled therapist) — hide
   just those cards, independent of the date-based show/hide inline style. */
.booking-therapist-slot .category-mismatch{
    display:none !important;
}

#spa_therapist_grid tbody td.booking-therapist-slot,
#salon_therapist_grid tbody td.booking-therapist-slot{
    padding:4px !important;
}

#spa_therapist_grid .time-cell,
#salon_therapist_grid .time-cell{
    position:sticky;
    left:0;
    z-index:3;
    width:var(--therapist-label-width);
    min-width:var(--therapist-label-width);
    max-width:var(--therapist-label-width);
    background:#fff;
    border-right:1px solid #cfd3da;
    text-align:center;
    font-size:.74rem;
    white-space:nowrap;
}

.booking-main-therapist-chip.active{
    display:table-cell;
}

/* Freezes the first currently-visible therapist column in place next to
   the Time column, the same way the Time column itself freezes — applied
   by JS to whichever column is first among the .active ones, since that
   changes with the selected category tab. */
.booking-main-therapist-chip.freeze-col,
.booking-therapist-slot.freeze-col{
    position:sticky;
    left:var(--therapist-label-width);
    z-index:3;
    background:#fff;
}

.booking-main-therapist-chip.freeze-col{
    background:#f8f9fb;
    z-index:4;
}

.booking-main-therapist-chip .avatar-dot{
    width:20px;
    height:20px;
    border-radius:50%;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:#00cfe8;
    color:#fff;
    font-size:.7rem;
    font-weight:700;
}
.booking-slot {
    position: relative;
    background-color: var(--slot-bg) !important;
    border-left: 1px solid var(--slot-border) !important;
    min-height: 45px;
}

#spa_frontdesk tbody td.booking-slot,
#salon_frontdesk tbody td.booking-slot {
    padding: 4px !important;
}
.full-hour-row td {
    border-bottom: 1px dashed #bdbdbd !important;
}
.full-hour-row td {
    border-top: 1px solid #adb5bd9c !important;
}

#spa_frontdesk tbody tr.half-hour-row td,
#salon_frontdesk tbody tr.half-hour-row td {
    border: none !important;
}
/* Half-hour booking cells */
#spa_frontdesk tbody tr.half-hour-row td:not(:first-child),
#salon_frontdesk tbody tr.half-hour-row td:not(:first-child) {
    border-left: 1px solid #d8e8ff !important;
    border-right: 1px solid #d8e8ff !important;
    border-bottom: 1px dashed #c5c5c5 !important;
}
.booking-card {
    background: #ffffff;
    border: 1px solid #dbeafe;
    border-left: 4px solid #3b82f6;
    border-radius: 6px;
    padding: 6px 8px;
    font-size: 12px;
    margin-bottom: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    cursor: pointer;
}

.booking-card-time {
    display: block;
    font-weight: 700 !important;
    font-size: 12px;
    color: #212529;
}

.booking-card-client {
    font-weight: 600;
    color: #374151;
}

.booking-card-service,
.booking-card-therapist {
    color: #6b7280;
    font-size: 11px;
}

.booking-card-mode {
    margin-top: 2px;
    font-size: 11px;
    line-height: 1.15;
}

.booking-card-header-line,
.booking-group-header-line {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:.35rem;
    min-width:0;
    font-size:11px;
    font-weight:700;
}

.booking-card-code,
.booking-group-code {
    overflow:hidden;
    text-overflow:ellipsis;
}

.booking-card-status,
.booking-group-status {
    color:#6c757d;
    flex-shrink:0;
}

.booking-card-status.booked, .booking-group-status.booked { color: #6c757d; }
.booking-card-status.checked-in, .booking-group-status.checked-in { color: #6F42C1; }
.booking-card-status.confirmed, .booking-group-status.confirmed { color: #FFC107; }
.booking-card-status.waiting-therapist,
.booking-group-status.waiting-therapist{ color:#FFC107; }
.booking-card-status.assigned,
.booking-group-status.assigned{ color:#17A2B8; }
.booking-card-status.in-service,
.booking-group-status.in-service{ color:#2196F3; }
.booking-card-status.service-completed,
.booking-group-status.service-completed{ color:#20C997; }
.booking-card-status.ready-payment,
.booking-group-status.ready-payment{ color:#FD7E14; }
.booking-card-status.invoice-generated,
.booking-group-status.invoice-generated{ color:#495057; }
.booking-card-status.partially-paid,
.booking-group-status.partially-paid{ color:#E0A800; }
.booking-card-status.paid,
.booking-group-status.paid{ color:#198754; }
.booking-card-status.closed,
.booking-group-status.closed{ color:#6C757D; }
.booking-card-status.cancelled,
.booking-group-status.cancelled{ color:#DC3545; }
.booking-card-status.no-show,
.booking-group-status.no-show{ color:#842029; }

.booking-card-client-name,
.booking-group-client-name {
    display:block;
    font-size:12px;
    font-weight:700;
    overflow:hidden;
    text-overflow:ellipsis;
}

.booking-card-meta,
.booking-group-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.booking-card-count-mode,
.booking-group-count-mode {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:.35rem;
    font-size:11px;
    color:#6c757d;
    line-height:1.25;
}

.booking-card-mode-right,
.booking-group-mode-right {
    flex-shrink:1;
    min-width:0;
    max-width:100%;
    font-weight:600;
    text-align:right;
}

.booking-card-created-time,
.booking-group-created-time {
    flex: 0 0 auto;
    margin-left: auto;
    white-space: nowrap;
    text-align: right;
}
.booking-group-summary-row {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:.5rem;
}

.booking-group-summary-row > .min-w-0 {
    flex:1 1 auto;
}

.booking-card-wrap,
.booking-group-wrap {
    display: none;
}

/* Frontdesk below-fold booking indicator */
#frontdesk_below_indicator {
    position: fixed;
    bottom: 1.25rem;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(115, 103, 240, 0.92);
    color: #fff;
    padding: .45rem 1.1rem;
    border-radius: 2rem;
    font-weight: 600;
    font-size: .85rem;
    cursor: pointer;
    z-index: 1050;
    box-shadow: 0 4px 14px rgba(115,103,240,.35);
    transition: opacity .25s, transform .25s;
    white-space: nowrap;
    user-select: none;
}

#frontdesk_below_indicator:hover {
    background: rgba(99,89,210,0.97);
}

/* Therapist tab off-screen (horizontal) booking indicator — same look as
   the Frontdesk below-fold indicator, bottom-right instead of bottom-center
   so it doesn't overlap and reads as "more this way" for a side-scroll. */
#therapist_side_indicator {
    position: fixed;
    bottom: 1.25rem;
    right: 1.25rem;
    background: rgba(115, 103, 240, 0.92);
    color: #fff;
    padding: .45rem 1.1rem;
    border-radius: 2rem;
    font-weight: 600;
    font-size: .85rem;
    cursor: pointer;
    z-index: 1050;
    box-shadow: 0 4px 14px rgba(115,103,240,.35);
    transition: opacity .25s, transform .25s;
    white-space: nowrap;
    user-select: none;
}

#therapist_side_indicator:hover {
    background: rgba(99,89,210,0.97);
}

.booking-group-wrap {
    position:relative;
}

.booking-group-footer {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:.45rem;
    margin-top:2px;
    font-size:11px;
    line-height:1.15;
    width:100%;
}

.booking-group-rooms {
    display:flex;
    flex-direction:column;
    color:#6c757d;
    font-weight:600;
    white-space:normal;
}

.booking-card-outside-footer {
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    margin-top:2px;
    color:#6c757d;
    font-size:11px;
    font-weight:600;
    line-height:1.15;
    white-space:normal;
}

.booking-group-more-wrap {
    display:flex;
    align-items:center;
    gap:.2rem;
    flex-shrink:0;
    margin-left:auto;
}

.frontdesk-booking-card {
    position:relative;
    z-index:1;
    pointer-events:auto;
}

.booking-group-booked-count {
    color:#6259ca;
    font-weight:700;
}

.booking-group-more {
    border:0;
    background:transparent;
    padding:0;
    font-size:11px;
    font-weight:700;
    color:#6259ca;
    cursor:pointer;
    line-height:1.15;
}

#spa_frontdesk .frontdesk-booking-card .booking-card-time {
    display: block !important;
    font-weight: 800 !important;
    color: #111827 !important;
    font-size: 12px !important;
    line-height: 1.2;
    margin-bottom: 3px;
}
.booking-group-card {
    border-left: 4px solid #6366f1;
    background: #f8f9ff;
}

.booking-group-title {
    font-weight: 700;
    font-size: 12px;
    color: #111827;
}

.booking-group-names {
    font-size: 11px;
    color: #4b5563;
    line-height: 1.3;
    margin-top: 3px;
}

.booking-card-time {
    font-weight: 800 !important;
}

#booking_info_modal.right-slide .modal-dialog,
#assignment_booking_info_modal.right-slide .modal-dialog {
    transform: translateX(100%);
    transition: transform 0.3s ease-out;
    margin: 0;
    position: fixed;
    top: 0.75rem;
    right: 0.75rem;
    bottom: 0.75rem;
    left: auto;
    width: clamp(420px, 44vw, 760px);
    max-width: clamp(420px, 44vw, 760px);
    min-width: 420px;
    height: calc(100vh - 1.5rem);
}

#booking_info_modal.right-slide.show .modal-dialog,
#assignment_booking_info_modal.right-slide.show .modal-dialog {
    transform: translateX(0);
}

#booking_info_modal .modal-content,
#assignment_booking_info_modal .modal-content,
#employee_info_modal .modal-content {
    height: 100%;
    min-height: 0;
    display: flex;
    flex-direction: column;
}

#booking_info_modal .modal-header,
#assignment_booking_info_modal .modal-header,
#employee_info_modal .modal-header,
#assignment_material_issue_modal .modal-header,
#booking_info_modal .modal-footer,
#assignment_booking_info_modal .modal-footer,
#employee_info_modal .modal-footer,
#assignment_material_issue_modal .modal-footer {
    flex-shrink: 0;
}

#booking_info_modal .modal-header,
#assignment_booking_info_modal .modal-header,
#employee_info_modal .modal-header,
#assignment_material_issue_modal .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    min-width: 0;
}

#booking_info_modal .modal-title,
#assignment_booking_info_modal .modal-title,
#employee_info_modal .modal-title,
#assignment_material_issue_modal .modal-title {
    flex: 0 1 auto;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    line-height: 1.2;
    font-size: 1.35rem;
}

#booking_info_modal .booking-info-header-status,
#assignment_booking_info_modal .booking-info-header-status,
#assignment_material_issue_modal .booking-info-header-status {
    flex: 1 1 auto;
    justify-content: flex-end;
    min-width: 0;
    gap: .35rem;
}

#booking_info_modal .booking-info-header-status .close,
#assignment_booking_info_modal .booking-info-header-status .close,
#assignment_material_issue_modal .booking-info-header-status .close {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    margin: 0 0 0 .25rem !important;
    padding: 0 !important;
    line-height: 1;
}

#booking_info_modal #booking_info_status,
#assignment_booking_info_modal #assignment_booking_info_status {
    flex: 0 1 auto;
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

#booking_info_modal .modal-body,
#assignment_booking_info_modal .modal-body,
#employee_info_modal .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
}

#booking_info_modal .table-responsive,
#assignment_booking_info_modal .table-responsive {
    overflow-x: auto;
}

#booking_info_modal .booking-info-details-table,
#assignment_booking_info_modal .booking-info-details-table {
    min-width: 760px;
}

#booking_info_modal #bookingInfoActionsDropdownGroup .dropdown-menu,
#assignment_booking_info_modal #assignmentBookingInfoActionsDropdownGroup .dropdown-menu {
    z-index: 1065;
}

.booking-info-summary-card {
    border: 1px solid #ebe9f1;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(34, 41, 47, 0.06);
}

.booking-info-summary-card .card-header {
    background: #f8f8fb;
    font-weight: 700;
    padding: 0.85rem 1rem;
}

.booking-info-summary-card .card-body {
    padding: 1rem;
}

.booking-info-summary-card .row > div {
    margin-bottom: 0.75rem;
}

/* Material Issue Status panel — its own right-slide implementation
   (transform/transition only, reusing Bootstrap's .modal/.fade show-hide
   and backdrop machinery) instead of the shared .modal-slide-in drawer, so
   it can carry a Basic Information card + footer like the other bespoke
   booking modals while still opening as a detail panel from the right. */
.assignment-material-issue-slide-modal .modal-dialog {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    margin: 0;
    /* Originally 420px, widened 60% to 672px as the Basic Information card
       grew from single-column to paired fields and the Items table gained
       3 more columns (Item Code/Barcode/Status); widened a further 40% on
       top of that (672px * 1.4 = 941px) per client request. */
    width: 941px;
    max-width: 100vw;
    height: 100vh;
    transform: translateX(100%);
    transition: transform 0.3s ease-out;
}

.assignment-material-issue-slide-modal.show .modal-dialog {
    transform: translateX(0);
}

.assignment-material-issue-slide-modal .modal-content {
    height: 100%;
    border-radius: 0;
    display: flex;
    flex-direction: column;
}

.assignment-material-issue-slide-modal .modal-body {
    flex: 1 1 auto;
    overflow-y: auto;
}

@media (max-width: 767.98px) {
    .assignment-material-issue-slide-modal .modal-dialog {
        width: 100vw;
    }
}

@media (max-width: 767.98px) {
    #booking_info_modal.right-slide .modal-dialog,
    #assignment_booking_info_modal.right-slide .modal-dialog {
        inset: 0;
        width: 100vw;
        min-width: 100vw;
        max-width: 100vw;
        height: 100dvh;
        margin: 0;
        top: 0;
        right: 0;
        bottom: 0;
    }
}

.booking-eth-datepicker-wrapper {
    position: relative;
}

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

.booking-eth-day.empty {
    background: transparent;
    cursor: default;
    box-shadow: none;
}

.booking-eth-day.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}
.booking-group-wrap.is-expanded > .booking-group-card {
    display: none !important;
}

/* Frontdesk booking inline filters */
.booking-toolbar {
    column-gap: .35rem;
    row-gap: .45rem;
}

.booking-toolbar .nav-tabs {
    flex: 0 0 auto;
}

.booking-toolbar .booking-nav-title {
    margin-left: .15rem !important;
}

.frontdesk-booking-date-picker,
.frontdesk-booking-date-eth-visible {
    width: 132px !important;
    min-width: 132px;
}

.booking-inline-filters {
    flex-wrap: wrap;
    justify-content: flex-start !important;
    gap: .35rem !important;
    min-width: 0;
    flex: 1 1 620px !important;
}

.booking-inline-filters .booking-filter-item {
    min-width: 0;
    flex: 1 1 128px;
}

.booking-inline-filters .booking-filter-item:first-child {
    flex: 1 1 170px;
    min-width: 160px;
    max-width: 210px;
}

.booking-inline-filters .booking-filter-item:last-child {
    flex: 1 1 230px;
    min-width: 220px;
    max-width: 240px;
}

.booking-inline-filters .form-control {
    height: 38px !important;
    font-size: 0.88rem;
    border: 1px solid #b7bfcc !important;
    border-radius: 0.35rem !important;
    background: #fff !important;
    color: #3b4253 !important;
    box-shadow: none !important;
    width: 100% !important;
    min-width: 0;
}

.booking-inline-filters input[type="time"].form-control {
    min-width: 102px;
    width: 102px !important;
}

.booking-inline-filters .booking-time-input-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
}

.booking-inline-filters .booking-time-placeholder {
    position: absolute;
    left: .75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: .88rem;
    line-height: 1;
    pointer-events: none;
    z-index: 2;
}

.booking-inline-filters .booking-time-input-wrap.has-value .booking-time-placeholder,
.booking-inline-filters .booking-time-input-wrap.is-focused .booking-time-placeholder {
    display: none;
}

.booking-inline-filters .booking-time-input-wrap:not(.has-value):not(.is-focused) input[type="time"]::-webkit-datetime-edit {
    color: transparent;
}

.booking-inline-filters .booking-time-sep {
    font-size: .8rem;
    color: #6c757d;
    white-space: nowrap;
    padding: 0 .1rem;
}

.booking-inline-filters .bootstrap-select {
    width: 100% !important;
    min-width: 0;
    display: block !important;
    position: relative;
    z-index: 25;
}

.booking-inline-filters .bootstrap-select > .dropdown-toggle {
    height: 38px !important;
    border: 1px solid #b7bfcc !important;
    border-radius: 0.35rem !important;
    background: #fff !important;
    color: #3b4253 !important;
    font-size: 0.88rem !important;
    box-shadow: none !important;
}

.booking-inline-filters .bootstrap-select .dropdown-menu {
    z-index: 3000 !important;
    min-width: 100% !important;
}

.booking-inline-filters select.selectpicker,
.booking-inline-filters .bootstrap-select > select {
    display: none !important;
}

.booking-inline-filters .bootstrap-select > .dropdown-toggle .filter-option-inner-inner {
    padding-left: 0 !important;
}

.bs-actionsbox .btn-group button {
    white-space: nowrap;
    font-size: 0.8rem;
    padding: .2rem .5rem;
    flex: 1 1 0;
    min-width: 0;
}

.frontdesk-table .booking-card span.booking-text-highlight,
.frontdesk-table .booking-group-card span.booking-text-highlight,
.booking-main-therapists .booking-card span.booking-text-highlight,
.booking-main-therapists .booking-group-card span.booking-text-highlight {
    background-color: #fff176;
    padding: 0 1px;
    border-radius: 2px;
    font-weight: inherit;
}

/* ============================================================
   Frontdesk (Spa/Salon) toolbar — same treatment as the Client
   Assignment toolbar: stays on one line (shrinking, then zooming
   out a notch) at lg and xl, and breaks into a clean, deterministic
   set of rows at md/sm/xs instead of wrapping unpredictably.
   Scoped to #frontdesk-spa/#frontdesk-salon specifically (via ID,
   which reliably outweighs the existing plain-class rules above,
   !important included) so the Reception tab's toolbar — which reuses
   the same .booking-toolbar/.booking-inline-filters/.booking-filter-item
   classes — keeps its current, untouched behavior. */
#frontdesk-spa .booking-toolbar,
#frontdesk-salon .booking-toolbar {
    flex-wrap: nowrap;
}

#frontdesk-spa .booking-inline-filters,
#frontdesk-salon .booking-inline-filters {
    flex-wrap: nowrap !important;
    flex: 1 1 auto !important;
}

/* Invisible flex-wrap line-break marker, sitting between the search item and
   Status in the DOM. Inert everywhere except md (see below), where it forces
   a clean break so Search stays with the tabs/date-nav row instead of
   joining Status/Mode/Category/time-range on the row under it. */
#frontdesk-spa .frontdesk-toolbar-row-break,
#frontdesk-salon .frontdesk-toolbar-row-break {
    display: none;
}

/* Second marker, sitting between .booking-nav-title and .booking-inline-filters
   (a toolbar-level sibling, not inside the filters group). Inert everywhere
   except sm (see below), where it pushes the whole filter cluster onto its
   own row under tabs/date-nav/Today, with Search staying inside that
   cluster instead of joining the controls row. */
#frontdesk-spa .frontdesk-toolbar-row-break-outer,
#frontdesk-salon .frontdesk-toolbar-row-break-outer {
    display: none;
}

/* xl (>=1200px): everything — tabs, date-nav, search, the 4 filters and
   the time range — fits on one line at comfortable, only lightly
   trimmed sizing. */
#frontdesk-spa .booking-inline-filters .booking-filter-item,
#frontdesk-salon .booking-inline-filters .booking-filter-item {
    flex: 1 1 110px;
    min-width: 95px;
    max-width: 180px;
}

#frontdesk-spa .booking-inline-filters .booking-filter-item:first-child,
#frontdesk-salon .booking-inline-filters .booking-filter-item:first-child {
    flex: 1 1 150px;
    min-width: 130px;
    max-width: 220px;
}

#frontdesk-spa .booking-inline-filters .booking-filter-item:last-child,
#frontdesk-salon .booking-inline-filters .booking-filter-item:last-child {
    flex: 1 1 170px;
    min-width: 160px;
    max-width: 230px;
}

#frontdesk-spa .frontdesk-booking-date-picker,
#frontdesk-spa .frontdesk-booking-date-eth-visible,
#frontdesk-salon .frontdesk-booking-date-picker,
#frontdesk-salon .frontdesk-booking-date-eth-visible {
    width: 125px !important;
    min-width: 105px;
}

/* >=1300px: the xl max-widths above are sized to still fit right at
   1200px, so on a noticeably wider row (1300px+) growth hits those caps
   quickly and leaves dead space at the end of the row again — same
   "raise the ceiling so flex-grow can actually use the room" fix as lg. */
@media (min-width: 1300px) {
    #frontdesk-spa .booking-inline-filters .booking-filter-item,
    #frontdesk-salon .booking-inline-filters .booking-filter-item {
        max-width: 320px;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:first-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:first-child {
        max-width: 420px;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:last-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:last-child {
        max-width: 320px;
    }

    #frontdesk-spa .frontdesk-booking-date-picker,
    #frontdesk-spa .frontdesk-booking-date-eth-visible,
    #frontdesk-salon .frontdesk-booking-date-picker,
    #frontdesk-salon .frontdesk-booking-date-eth-visible {
        width: 170px !important;
        min-width: 140px;
    }
}

/* lg (992–1199.98px): still one line — shrink further than xl, and zoom
   the whole toolbar out a notch on top as extra headroom, same fallback
   used for Client Assignment. */
@media (max-width: 1199.98px) {
    #frontdesk-spa .booking-toolbar,
    #frontdesk-salon .booking-toolbar {
        column-gap: .3rem;
        zoom: .93;
    }

    #frontdesk-spa .booking-inline-filters,
    #frontdesk-salon .booking-inline-filters {
        gap: .3rem !important;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item,
    #frontdesk-salon .booking-inline-filters .booking-filter-item {
        flex: 1 1 85px;
        min-width: 62px;
        max-width: 190px;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:first-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:first-child {
        flex: 1 1 100px;
        min-width: 78px;
        max-width: 230px;
    }

    /* The time-range item's two inputs are a fixed 82px each (kept fixed so
       the "From"/"To" placeholder and the picked time are never clipped) —
       so its min-width must cover 82+82+separator, or the outer flex-shrink
       will squeeze this container narrower than its own fixed-width content
       needs, pushing "To" past the edge instead of wrapping/fitting. */
    #frontdesk-spa .booking-inline-filters .booking-filter-item:last-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 190px;
        min-width: 188px;
        max-width: 220px;
    }

    #frontdesk-spa .booking-inline-filters input[type="time"].form-control,
    #frontdesk-salon .booking-inline-filters input[type="time"].form-control {
        min-width: 82px;
        width: 82px !important;
    }

    #frontdesk-spa .frontdesk-booking-date-picker,
    #frontdesk-spa .frontdesk-booking-date-eth-visible,
    #frontdesk-salon .frontdesk-booking-date-picker,
    #frontdesk-salon .frontdesk-booking-date-eth-visible {
        width: 112px !important;
        min-width: 96px;
    }

    #frontdesk-spa .booking-nav-title .frontdesk-booking-today,
    #frontdesk-salon .booking-nav-title .frontdesk-booking-today {
        padding: .25rem .5rem;
        font-size: .78rem;
    }
}

/* md (768–991.98px): 2 rows — row 1 is tabs/date-nav/Today + Search
   together; row 2 is Status/Mode/Category/From-To together. Flattening
   .booking-inline-filters with display:contents pulls its children (Search
   included) out into .booking-toolbar's own flex flow so Search can sit
   with the tabs/date-nav controls instead of being stuck in its own
   sub-container; the row-break marker right after Search then forces
   everything from Status onward onto a fresh line. */
@media (max-width: 991.98px) {
    #frontdesk-spa .booking-toolbar,
    #frontdesk-salon .booking-toolbar {
        flex-wrap: wrap;
        column-gap: .5rem;
        row-gap: .5rem;
        zoom: 1;
    }

    #frontdesk-spa .booking-inline-filters,
    #frontdesk-salon .booking-inline-filters {
        display: contents !important;
    }

    #frontdesk-spa .frontdesk-toolbar-row-break,
    #frontdesk-salon .frontdesk-toolbar-row-break {
        display: block;
        flex: 1 1 100%;
        width: 100%;
        height: 0;
        margin: 0;
        padding: 0;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:first-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:first-child {
        flex: 1 1 220px;
        min-width: 180px;
        max-width: 320px;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item,
    #frontdesk-salon .booking-inline-filters .booking-filter-item {
        flex: 1 1 150px;
        min-width: 130px;
        max-width: 240px;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:last-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 190px;
        min-width: 188px;
        max-width: 260px;
    }

    #frontdesk-spa .frontdesk-booking-date-picker,
    #frontdesk-spa .frontdesk-booking-date-eth-visible,
    #frontdesk-salon .frontdesk-booking-date-picker,
    #frontdesk-salon .frontdesk-booking-date-eth-visible {
        width: 140px !important;
        min-width: 120px;
    }
}

/* sm (576–767.98px): row 1 is tabs/date-nav/Today only (Search moves back
   out of that row here — md's display:contents flattening is undone below,
   and the outer break marker before .booking-inline-filters pushes the
   whole filter cluster onto its own row instead); row 2 is
   Search/Status/Mode (each ~33%, summing to 100% and forcing a break);
   row 3 is Category + the time range together. */
@media (max-width: 767.98px) {
    #frontdesk-spa .booking-inline-filters,
    #frontdesk-salon .booking-inline-filters {
        display: flex !important;
        flex: 1 1 100% !important;
        flex-wrap: wrap !important;
        width: 100%;
        gap: .5rem !important;
    }

    #frontdesk-spa .frontdesk-toolbar-row-break,
    #frontdesk-salon .frontdesk-toolbar-row-break {
        display: none;
    }

    #frontdesk-spa .frontdesk-toolbar-row-break-outer,
    #frontdesk-salon .frontdesk-toolbar-row-break-outer {
        display: block;
        flex: 1 1 100%;
        width: 100%;
        height: 0;
        margin: 0;
        padding: 0;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:first-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:first-child {
        flex: 1 1 calc(34% - .4rem);
        min-width: 130px;
        max-width: none;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item,
    #frontdesk-salon .booking-inline-filters .booking-filter-item {
        flex: 1 1 calc(33% - .4rem);
        min-width: 110px;
        max-width: none;
    }

    #frontdesk-spa .booking-inline-filters .booking-filter-item:last-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 190px;
        min-width: 188px;
        max-width: none;
    }
}

/* xs (<=575.98px): everything — tabs row, and every filter item including
   the time range — stacks full width, one per row. */
@media (max-width: 575.98px) {
    #frontdesk-spa .booking-inline-filters .booking-filter-item,
    #frontdesk-salon .booking-inline-filters .booking-filter-item,
    #frontdesk-spa .booking-inline-filters .booking-filter-item:first-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:first-child,
    #frontdesk-spa .booking-inline-filters .booking-filter-item:last-child,
    #frontdesk-salon .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 100%;
        min-width: 0;
        max-width: none;
    }
}

/* Responsive layout tuning: XL, LG, MD, XS */
@media (min-width: 1400px) {
    #bookingModal .modal-xl {
        max-width: 1320px;
    }

    #bookingModal #spa_table_,
    #bookingModal #salone_table_ {
        min-width: 1220px;
    }

    .booking-inline-filters {
        flex-wrap: nowrap;
        flex: 1 1 760px !important;
    }

    .booking-inline-filters .booking-filter-item {
        flex: 1 1 145px;
    }

    .booking-inline-filters .booking-filter-item:first-child {
        flex: 1.15 1 190px;
        min-width: 180px;
        max-width: 240px;
    }

    .booking-inline-filters .booking-filter-item:last-child {
        flex: 1.25 1 235px;
        min-width: 225px;
        max-width: 260px;
    }

    .frontdesk-booking-date-picker,
    .frontdesk-booking-date-eth-visible {
        width: 142px !important;
        min-width: 142px;
    }
}

@media (max-width: 1399.98px) {
    #bookingModal .modal-xl {
        max-width: calc(100vw - 2rem);
    }

    #bookingModal .modal-body {
        padding: .9rem;
    }

    #bookingModal #spa_table_,
    #bookingModal #salone_table_ {
        min-width: 1120px;
    }

    #bookingModal .booking-client-cell,
    #bookingModal .booking-service-cell,
    #bookingModal .booking-therapist-cell {
        min-width: 200px;
    }

    #bookingModal .booking-selection-cell {
        min-width: 180px;
    }

    .frontdesk-table th,
    .frontdesk-table td {
        min-width: 190px;
    }

    .booking-inline-filters {
        flex: 1 1 620px !important;
    }

    .booking-inline-filters .booking-filter-item {
        flex: 1 1 128px;
    }

    .booking-inline-filters .booking-filter-item:first-child {
        flex-basis: 170px;
        min-width: 160px;
        max-width: 210px;
    }

    .booking-inline-filters .booking-filter-item:last-child {
        flex-basis: 230px;
        min-width: 220px;
        max-width: 240px;
    }

    .frontdesk-booking-date-picker,
    .frontdesk-booking-date-eth-visible {
        width: 132px !important;
        min-width: 132px;
    }
}

@media (max-width: 1199.98px) {
    .booking-toolbar {
        align-items: flex-start !important;
    }

    .booking-toolbar .nav-tabs,
    .booking-toolbar > div:not(.booking-nav-title):not(.booking-inline-filters),
    .booking-toolbar .booking-nav-title {
        flex: 0 0 auto;
    }

    .booking-inline-filters {
        flex: 1 1 100% !important;
        width: 100%;
    }

    .booking-inline-filters .booking-filter-item {
        flex: 1 1 154px;
    }

    .booking-inline-filters .booking-filter-item:first-child {
        flex-basis: 190px;
        max-width: none;
    }

    .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 230px;
        min-width: 220px;
        max-width: 260px;
    }

    .frontdesk-booking-date-picker,
    .frontdesk-booking-date-eth-visible {
        width: 136px !important;
        min-width: 136px;
    }

    #bookingModal .booking-modal-tab-row {
        gap: .8rem;
        align-items: flex-start;
    }

    #bookingModal .booking-table-controls {
        gap: .8rem;
        justify-content: flex-start;
    }

    #bookingModal #spa_table_,
    #bookingModal #salone_table_ {
        min-width: 1040px;
    }
}

@media (max-width: 991.98px) {
    #bookingModal .modal-dialog-centered {
        min-height: calc(100% - 1rem);
        margin: .5rem;
        max-height: calc(100dvh - 1rem);
    }

    #bookingModal .modal-xl {
        max-width: calc(100vw - 1rem);
    }

    #bookingModal .modal-content {
        height: calc(100dvh - 1rem);
        max-height: calc(100dvh - 1rem);
        min-height: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #bookingModal .modal-header,
    #bookingModal .modal-footer,
    #bookingModal .booking-modal-tab-row {
        flex: 0 0 auto;
        min-height: 0;
    }

    #bookingModal .modal-body .form-group {
        margin-bottom: .5rem;
    }

    #bookingModal .modal-body {
        flex: 0 0 auto;
        min-height: 0;
        max-height: 32dvh;
        padding: .75rem;
        overflow-y: auto;
        overflow-x: hidden;
    }

    #bookingModal > .modal-dialog > .modal-content > .tab-content {
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #bookingModal > .modal-dialog > .modal-content > .tab-content > .tab-pane {
        height: 100%;
        min-height: 0;
    }

    #bookingModal .booking-table-panel {
        height: 100%;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    #bookingModal .booking-table-scroll {
        flex: 1 1 auto;
        min-height: 0;
        max-height: 100%;
        overflow: auto;
    }

    #bookingModal .booking-modal-tab-row {
        flex-direction: column;
        align-items: stretch;
        padding: .2rem 0;
        gap: .35rem;
        margin-bottom: .35rem;
    }

    #bookingModal .booking-modal-tab-row .booking-modal-tabs {
        justify-content: center;
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: .15rem;
    }

    .booking-main-category-tabs {
        justify-content: flex-start;
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: .4rem;
    }

    #bookingModal .booking-table-controls {
        justify-content: flex-start;
        gap: .65rem;
    }

    #bookingModal .booking-ctrl-item {
        grid-template-columns: minmax(92px, auto) minmax(64px, 1fr);
    }

    #bookingModal #spa_table_,
    #bookingModal #salone_table_ {
        min-width: 960px;
    }

    .booking-inline-filters {
        flex: 1 1 100% !important;
        width: 100%;
    }

    .booking-inline-filters .booking-filter-item {
        flex: 1 1 calc(25% - .35rem);
        min-width: 145px;
        max-width: none;
    }

    .booking-inline-filters .booking-filter-item:first-child {
        flex: 1.4 1 220px;
        min-width: 190px;
        max-width: none;
    }

    .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 230px;
        min-width: 220px;
        max-width: none;
    }

    .frontdesk-booking-date-picker,
    .frontdesk-booking-date-eth-visible {
        width: 140px !important;
        min-width: 140px;
    }

    #booking_info_modal.right-slide .modal-dialog,
    #assignment_booking_info_modal.right-slide .modal-dialog {
        top: .5rem;
        right: .5rem;
        bottom: .5rem;
        left: .5rem;
        width: calc(100vw - 1rem);
        max-width: calc(100vw - 1rem);
        min-width: 0;
        height: calc(100dvh - 1rem);
    }

    #booking_info_modal .modal-content,
    #assignment_booking_info_modal .modal-content {
        height: calc(100dvh - 1rem);
        max-height: calc(100dvh - 1rem);
        min-height: 0;
        overflow: hidden;
    }

    #booking_info_modal .modal-header,
    #assignment_booking_info_modal .modal-header,
    #booking_info_modal .modal-footer,
    #assignment_booking_info_modal .modal-footer {
        padding: .65rem .8rem;
    }

    #booking_info_modal .modal-body,
    #assignment_booking_info_modal .modal-body {
        padding: .75rem;
        overflow-x: hidden;
    }

    #booking_info_modal .modal-body > .row,
    #assignment_booking_info_modal .modal-body > .row {
        margin-left: 0;
        margin-right: 0;
    }

    #booking_info_modal .modal-body > .row > [class*="col-"],
    #assignment_booking_info_modal .modal-body > .row > [class*="col-"] {
        padding-left: 0;
        padding-right: 0;
    }

    #booking_info_modal .card,
    #assignment_booking_info_modal .card,
    #booking_info_modal .table-responsive,
    #assignment_booking_info_modal .table-responsive,
    #booking_info_modal .dataTables_wrapper,
    #assignment_booking_info_modal .dataTables_wrapper {
        max-width: 100%;
    }

    #booking_info_modal .booking-info-details-header,
    #assignment_booking_info_modal .booking-info-details-header {
        flex-direction: column;
        align-items: stretch;
        gap: .55rem;
    }

    #booking_info_modal .booking-info-type-tabs,
    #assignment_booking_info_modal .booking-info-type-tabs {
        width: 100%;
        justify-content: center;
        margin-right: 0;
        overflow-x: auto;
        flex-wrap: nowrap;
    }

    #booking_info_modal .booking-info-ctrl-panel,
    #assignment_booking_info_modal .booking-info-ctrl-panel {
        justify-content: flex-start;
        gap: .45rem .75rem;
    }

    #booking_info_modal .booking-info-ctrl-item,
    #assignment_booking_info_modal .booking-info-ctrl-item {
        white-space: normal;
    }

    #booking_info_modal .booking-info-dt-search-wrap .dataTables_filter label,
    #assignment_booking_info_modal .booking-info-dt-search-wrap .dataTables_filter label,
    #assignment_therapist_modal .booking-info-dt-search-wrap .dataTables_filter label {
        align-items: flex-start;
        flex-direction: column;
    }

    #booking_info_modal .booking-info-dt-search-wrap .dataTables_filter input,
    #assignment_booking_info_modal .booking-info-dt-search-wrap .dataTables_filter input,
    #assignment_therapist_modal .booking-info-dt-search-wrap .dataTables_filter input {
        width: 100%;
    }

    /* Add Client modal — match the near-edge-to-edge treatment already applied
       to #bookingModal / #booking_info_modal on medium screens and below. */
 /* #bookingModal / #assignment_booking_info_modal on medium screens and below. */ */
    #clientaddmoal .modal-dialog {
        margin: .5rem;
        max-width: calc(100vw - 1rem);
        max-height: calc(100dvh - 1rem);
    }

    /* This theme's base .modal-content isn't reliably display:flex on its
       own (same reason #bookingModal's equivalent block needs it) — without
       explicitly reasserting flex-column here, the header/body/footer don't
       actually get squeezed into max-height and the footer just sits at the
       natural bottom of the (very tall) form instead of staying pinned. */
    #clientaddmoal .modal-content {
        height: calc(100dvh - 1rem);
        max-height: calc(100dvh - 1rem);
        min-height: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #clientaddmoal .modal-header,
    #clientaddmoal .modal-footer {
        flex: 0 0 auto;
        min-height: 0;
    }

    /* Without min-height:0 here, this (very tall) form's .modal-body refuses
       to shrink below its content height inside the flex column, overflowing
       .modal-content's clipped max-height and pushing the footer off-screen
       instead of the body scrolling internally. */
    #clientaddmoal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }
}

@media (max-width: 767.98px) {
    .booking-toolbar {
        gap: .45rem;
    }

    .booking-toolbar .nav-tabs {
        width: 100%;
        justify-content: center !important;
        overflow-x: auto;
        flex-wrap: nowrap;
        margin-right: 0 !important;
    }

    .frontdesk-booking-date-picker,
    .frontdesk-booking-date-eth-visible {
        width: 138px !important;
        min-width: 138px;
    }

    .booking-inline-filters .booking-filter-item,
    .booking-inline-filters .booking-filter-item:first-child,
    .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 calc(50% - .35rem);
        min-width: 150px;
        max-width: none;
    }

    .booking-inline-filters .booking-filter-item:last-child {
        min-width: 220px;
    }

    .frontdesk-table th,
    .frontdesk-table td {
        min-width: 170px;
    }

    .frontdesk-table th:first-child,
    .frontdesk-table td:first-child {
        min-width: 78px;
        width: 78px;
    }

    #bookingModal .modal-header,
    #bookingModal .modal-footer {
        padding: .65rem .8rem;
    }

    #bookingModal .modal-body {
        max-height: 30dvh;
        padding: .6rem;
    }

    #bookingModal #spa_table_,
    #bookingModal #salone_table_ {
        min-width: 900px;
    }

    #bookingModal .booking-client-cell,
    #bookingModal .booking-service-cell,
    #bookingModal .booking-therapist-cell {
        min-width: 180px;
    }

    #bookingModal .booking-selection-cell,
    #bookingModal .booking-type-cell,
    #bookingModal .booking-mode-cell,
    #bookingModal .booking-category-cell,
    #bookingModal .booking-time-cell {
        min-width: 145px;
    }

    #bookingModal .booking-action-cell {
        min-width: 130px;
    }

    #booking_info_modal.right-slide .modal-dialog,
    #assignment_booking_info_modal.right-slide .modal-dialog {
        inset: 0;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        height: 100dvh;
        margin: 0;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    #booking_info_modal .modal-content,
    #assignment_booking_info_modal .modal-content,
    #employee_info_modal .modal-content {
        width: 100%;
        height: 100dvh;
        max-height: 100dvh;
        min-height: 0;
        border-radius: 0;
        overflow: hidden;
    }

    #booking_info_modal .modal-header,
    #assignment_booking_info_modal .modal-header,
    #employee_info_modal .modal-header {
        align-items: center;
        gap: .35rem;
        padding-right: .75rem;
    }

    #booking_info_modal .booking-info-header-status,
    #assignment_booking_info_modal .booking-info-header-status {
        align-items: center !important;
        flex: 1 1 0;
        min-width: 0;
    }

    #booking_info_modal #booking_info_status,
    #assignment_booking_info_modal #assignment_booking_info_status {
        font-size: .95rem;
        line-height: 1.15;
        max-width: 104px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #booking_info_modal .modal-body,
    #assignment_booking_info_modal .modal-body,
    #employee_info_modal .modal-body {
        padding: .55rem;
        overflow-x: hidden;
    }

    #booking_info_modal .modal-body > .row,
    #assignment_booking_info_modal .modal-body > .row,
    #employee_info_modal .modal-body > .row {
        margin-left: 0;
        margin-right: 0;
    }

    #booking_info_modal .modal-body > .row > [class*="col-"],
    #assignment_booking_info_modal .modal-body > .row > [class*="col-"],
    #employee_info_modal .modal-body > .row > [class*="col-"] {
        padding-left: 0;
        padding-right: 0;
    }

    #booking_info_modal .card,
    #assignment_booking_info_modal .card,
    #employee_info_modal .card {
        max-width: 100%;
        overflow: hidden;
    }

    #booking_info_modal .table-responsive,
    #assignment_booking_info_modal .table-responsive,
    #booking_info_modal .dataTables_wrapper,
    #assignment_booking_info_modal .dataTables_wrapper {
        max-width: 100%;
    }

    #booking_info_modal .booking-info-summary-card .card-header,
    #assignment_booking_info_modal .booking-info-summary-card .card-header,
    #booking_info_modal .booking-info-summary-card .card-body,
    #assignment_booking_info_modal .booking-info-summary-card .card-body {
        padding: .55rem;
    }

    #booking_info_modal .booking-info-summary-card .row > div,
    #assignment_booking_info_modal .booking-info-summary-card .row > div {
        margin-bottom: .35rem;
    }

    #booking_info_modal .booking-info-details-header,
    #assignment_booking_info_modal .booking-info-details-header {
        gap: .4rem;
        align-items: center;
    }

    #booking_info_modal .booking-info-type-tabs,
    #assignment_booking_info_modal .booking-info-type-tabs {
        justify-content: center;
    }

    #booking_info_modal .booking-info-tab-controls,
    #assignment_booking_info_modal .booking-info-tab-controls {
        gap: .4rem;
    }

    #booking_info_modal #booking_confirm_action {
        width: 100%;
    }

    #booking_info_modal .booking-info-dt-search-wrap,
    #assignment_booking_info_modal .booking-info-dt-search-wrap,
    #assignment_therapist_modal .booking-info-dt-search-wrap {
        padding: .45rem .5rem .25rem;
    }

    #booking_info_modal .booking-info-details-table,
    #assignment_booking_info_modal .booking-info-details-table {
        min-width: 500px;
    }

    #booking_info_modal .booking-info-details-table th,
    #assignment_booking_info_modal .booking-info-details-table th,
    #booking_info_modal .booking-info-details-table td,
    #assignment_booking_info_modal .booking-info-details-table td {
        padding: .45rem .5rem;
        font-size: .78rem;
    }

    #booking_info_modal .modal-footer,
    #assignment_booking_info_modal .modal-footer {
        gap: .5rem;
        flex-wrap: nowrap;
        overflow: visible;
    }

    #booking_info_modal .modal-footer .btn,
    #assignment_booking_info_modal .modal-footer .btn {
        min-width: 0;
    }

}

@media (max-width: 575.98px) {
    .assignment-timing-header {
        align-items: center;
        flex-direction: column;
        gap: .4rem;
    }

    .assignment-timing-header .booking-info-type-tabs {
        margin-left: 0;
        width: 100%;
        justify-content: center;
    }

    .booking-page-title-col {
        flex: 0 0 66px;
        max-width: 66px;
    }

    .booking-page-tabs-col {
        flex: 1 1 auto;
        max-width: none;
        padding-left: 0;
        padding-right: 0;
        overflow: hidden;
        display: flex;
        justify-content: center;
    }

    .booking-page-actions-col {
        flex: 0 0 78px;
        max-width: 78px;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .booking-page-tabs {
        justify-content: center !important;
        max-width: 100%;
    }

    .booking-page-tabs .nav-link {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        padding-left: .45rem;
        padding-right: .45rem;
    }

    .booking-page-actions-col .header-text {
        display: none;
    }

    #bookingModal .modal-dialog-centered {
        margin: 0;
        min-height: 100dvh;
    }

    #bookingModal .modal-content {
        height: 100dvh;
        min-height: 100dvh;
        max-height: 100dvh;
        border-radius: 0;
    }

    #bookingModal .modal-body {
        max-height: 28dvh;
    }

    #bookingModal .booking-table-controls {
        display: grid;
        grid-template-columns: 1fr;
        gap: .55rem;
    }

    #bookingModal .booking-ctrl-item {
        grid-template-columns: 1fr;
    }

    /* Direct Check-in and Booking Mode read better centered on narrow
       screens, with the label and its control kept on one line;
       No. of Clients stays left-aligned/stacked since it's a full-width
       input. */
    #bookingModal .booking-ctrl-item.booking-ctrl-item-center {
        grid-template-columns: auto auto;
        justify-content: center;
    }

    #bookingModal .booking-ctrl-item .booking-mode-error,
    #bookingModal .booking-ctrl-item .booking-number-of-clients-error {
        grid-column: 1;
    }

    #bookingModal .booking-ctrl-item .booking-number-of-clients {
        width: 100%;
    }

    .booking-main-category-tabs .nav-link,
    .booking-modal-tab-row .booking-modal-tabs .nav-link {
        min-width: 92px;
        padding: .55rem .7rem;
    }

    .booking-inline-filters {
        gap: .3rem !important;
    }

    .booking-inline-filters .booking-filter-item,
    .booking-inline-filters .booking-filter-item:first-child,
    .booking-inline-filters .booking-filter-item:last-child {
        flex: 1 1 100%;
        min-width: 100%;
    }

    .booking-inline-filters .booking-filter-item:last-child {
        justify-content: space-between;
    }

    .booking-inline-filters input[type="time"].form-control {
        min-width: 0;
        width: 100% !important;
    }

    .booking-inline-filters .booking-time-input-wrap {
        flex: 1 1 0;
    }

    .booking-eth-calendar-popup {
        width: min(340px, calc(100vw - 1rem));
        left: 0;
        right: auto;
    }

    #booking_info_modal .modal-title,
    #assignment_booking_info_modal .modal-title {
        flex: 0 0 auto;
        max-width: 82px;
    }

    #booking_info_modal .modal-header,
    #assignment_booking_info_modal .modal-header,
    #employee_info_modal .modal-header {
        align-items: center;
        padding: .55rem .75rem .55rem .6rem;
    }

    #booking_info_modal #booking_info_status,
    #assignment_booking_info_modal #assignment_booking_info_status {
        max-width: calc(100vw - 178px);
    }

    #booking_info_modal .booking-info-type-tabs .nav-link,
    #assignment_booking_info_modal .booking-info-type-tabs .nav-link {
        padding: .45rem .65rem;
    }

    #booking_info_modal .booking-info-ctrl-panel,
    #assignment_booking_info_modal .booking-info-ctrl-panel {
        display: grid;
        grid-template-columns: 1fr;
    }

    #booking_info_modal .booking-info-details-table,
    #assignment_booking_info_modal .booking-info-details-table {
        min-width: 460px;
    }

    #booking_info_modal .modal-footer,
    #assignment_booking_info_modal .modal-footer {
        padding: .55rem .6rem;
        justify-content: space-between !important;
        overflow: visible;
    }

    #booking_info_modal .modal-footer .btn,
    #assignment_booking_info_modal .modal-footer .btn {
        padding-left: .7rem;
        padding-right: .7rem;
    }

}

@media (max-width: 667px) {

    /* Catches every modal-dialog, including ones with inline width/style attributes */
    #bookingModal .modal-dialog,
    #booking_info_modal .modal-dialog,
    #assignment_booking_info_modal .modal-dialog,
    #employee_info_modal .modal-dialog,
    #clientaddmoal .modal-dialog {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100% !important;
        min-height: 100vh !important;
        max-height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        transform: none !important;
    }

    #bookingModal .modal-content,
    #booking_info_modal .modal-content,
    #assignment_booking_info_modal .modal-content,
    #employee_info_modal .modal-content,
    #clientaddmoal .modal-content {
        width: 100% !important;
        max-width: 100% !important;
        height: 100dvh !important;
        min-height: 0 !important;
        max-height: 100dvh !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 0 !important;
        display: flex !important;
        flex-direction: column !important;
    }

    #bookingModal .modal-header,
    #bookingModal .modal-footer,
    #bookingModal .booking-modal-tab-row,
    #booking_info_modal .modal-header,
    #assignment_booking_info_modal .modal-header,
    #employee_info_modal .modal-header,
    #booking_info_modal .modal-footer,
    #assignment_booking_info_modal .modal-footer,
    #employee_info_modal .modal-footer,
    #clientaddmoal .modal-header,
    #clientaddmoal .modal-footer {
        flex: 0 0 auto !important;
        min-height: 0 !important;
    }

    #booking_info_modal .modal-footer,
    #assignment_booking_info_modal .modal-footer,
    #employee_info_modal .modal-footer {
        overflow: visible !important;
    }

    /* Scrollable modals (most of your appointment/lab/radio modals use this) */
    #bookingModal .modal-dialog-scrollable,
    #bookingModal .modal-dialog-scrollable .modal-content,
    #booking_info_modal .modal-dialog-scrollable,
    #assignment_booking_info_modal .modal-dialog-scrollable,
    #booking_info_modal .modal-dialog-scrollable .modal-content,
    #assignment_booking_info_modal .modal-dialog-scrollable .modal-content,
    #clientaddmoal .modal-dialog-scrollable,
    #clientaddmoal .modal-dialog-scrollable .modal-content {
        height: 100vh !important;
        max-height: 100vh !important;
    }

    #bookingModal .modal-body,
    #booking_info_modal .modal-body,
    #assignment_booking_info_modal .modal-body,
    #employee_info_modal .modal-body,
    #clientaddmoal .modal-body {
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }

    #bookingModal .modal-body {
        flex: 0 0 auto !important;
        max-height: 28dvh !important;
        min-height: 0 !important;
    }

    #booking_info_modal .modal-body,
    #assignment_booking_info_modal .modal-body,
    #clientaddmoal .modal-body,
    #bookingModal > .modal-dialog > .modal-content > .tab-content {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        max-height: none !important;
    }

    #bookingModal .booking-table-panel,
    #bookingModal .booking-table-scroll {
        min-height: 0 !important;
    }

    /* Centered modals (confirmation, dental chart, lab submission, etc.) —
       force top-aligned, not vertically centered, once the dialog is
       already pinned edge-to-edge via the fixed-position rule above. */
    #bookingModal .modal-dialog-centered,
    #booking_info_modal .modal-dialog-centered,
    #assignment_booking_info_modal .modal-dialog-centered {
        min-height: 100vh !important;
        align-items: flex-start !important;
    }

    /* Side-slide modals */
    #bookingModal.modal-slide-in,
    #booking_info_modal.modal-slide-in,
    #assignment_booking_info_modal.modal-slide-in {
        transform: none !important;
        right: auto !important;
        left: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        margin: 0 !important;
    }

    #bookingModal.modal-slide-in .modal-dialog,
    #booking_info_modal.modal-slide-in .modal-dialog,
    #assignment_booking_info_modal.modal-slide-in .modal-dialog {
        width: 100vw !important;
        max-width: 100vw !important;
        margin: 0 !important;
        transform: none !important;
    }

    /* Kill Bootstrap's scrollbar-compensation padding that shifts the dialog and leaves a gap */
    #bookingModal.show,
    #booking_info_modal.show,
    #assignment_booking_info_modal.show,
    #clientaddmoal.show {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    body.modal-open {
        padding-right: 0 !important;
        overflow: hidden !important;
    }
}

/* Assign modal — mirrors #assignment_booking_info_modal's responsive
   full-bleed treatment at the same breakpoints (it's simpler, so only the
   structural modal-content/header/footer/body rules are needed, not the
   card/table content ones), so it keeps fully covering — width and height
   — whatever's behind it instead of shrinking to a small centered dialog
   while the Info modal behind it goes edge-to-edge. */
@media (max-width: 991.98px) {
    #assignment_therapist_modal .modal-content {
        height: calc(100dvh - 1rem);
        max-height: calc(100dvh - 1rem);
        min-height: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #assignment_therapist_modal .modal-header,
    #assignment_therapist_modal .modal-footer {
        flex: 0 0 auto;
        min-height: 0;
    }

    #assignment_therapist_modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }
}

@media (max-width: 767.98px) {
    #assignment_therapist_modal .modal-content {
        width: 100%;
        height: 100dvh;
        max-height: 100dvh;
        min-height: 0;
        border-radius: 0;
        overflow: hidden;
    }

    #assignment_therapist_modal .modal-footer {
        gap: .5rem;
        flex-wrap: nowrap;
        overflow: visible;
    }

    #assignment_therapist_modal .modal-footer .btn {
        min-width: 0;
    }
}

@media (max-width: 667px) {
    #assignment_therapist_modal .modal-dialog {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100% !important;
        min-height: 100vh !important;
        max-height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        transform: none !important;
    }

    #assignment_therapist_modal .modal-content {
        width: 100% !important;
        max-width: 100% !important;
        height: 100dvh !important;
        min-height: 0 !important;
        max-height: 100dvh !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 0 !important;
        display: flex !important;
        flex-direction: column !important;
    }

    #assignment_therapist_modal .modal-header,
    #assignment_therapist_modal .modal-footer {
        flex: 0 0 auto !important;
        min-height: 0 !important;
    }

    #assignment_therapist_modal .modal-footer {
        overflow: visible !important;
    }

    #assignment_therapist_modal .modal-body {
        overflow-y: auto !important;
        overflow-x: hidden !important;
        flex: 1 1 auto !important;
        min-height: 0 !important;
        max-height: none !important;
    }

    #assignment_therapist_modal.show {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
}

/* Booking Information Modal - Sentence Case */
#booking_info_modal .booking-info-details-table td,
#assignment_booking_info_modal .booking-info-details-table td,
#employee_info_modal .booking-info-details-table td,
#booking_info_modal .booking-info-details-table th,
#assignment_booking_info_modal .booking-info-details-table th,
#employee_info_modal .booking-info-details-table th {
    text-transform: lowercase;
}

#booking_info_modal .booking-info-details-table td::first-letter,
#assignment_booking_info_modal .booking-info-details-table td::first-letter,
#employee_info_modal .booking-info-details-table td::first-letter,
#booking_info_modal .booking-info-details-table th::first-letter,
#assignment_booking_info_modal .booking-info-details-table th::first-letter,
#employee_info_modal .booking-info-details-table th::first-letter {
    text-transform: uppercase;
}
#booking_info_modal .booking-info-details-table th,
#assignment_booking_info_modal .booking-info-details-table th,
#employee_info_modal .booking-info-details-table th,
#booking_info_modal .booking-info-details-table td,
#assignment_booking_info_modal .booking-info-details-table td,
#employee_info_modal .booking-info-details-table td {
    text-transform: capitalize;
}

/* W/O (without-service) is a data flag used by the booking logic (Walk-in/
   Phone rows may still be saved without a service, but only on Add Booking —
   see validateBookingPayload) but is not exposed as a checkbox in the UI. */
.booking-without-service-option {
    display: none !important;
}
#selection_mode + .select2 .select2-selection__clear {
    display: none !important;
}


/* A later, separate pass at this same dropdown-clipping/dropup problem
   used to live here — a stack of !important overrides (forcing
   transform:none, top:100%, position:relative on every td, a non-existent
   --bs-dropdown-direction var, etc.) that fought bootstrap-select's own
   Popper-based positioning instead of working with it, and directly
   undid the overflow:visible fix above. Removed in favor of that single
   rule plus dropupAuto:false on this table's .selectpicker() calls (see
   renderAssignmentTherapistItems() and addNewAssignmentTherapistRow()). */

/* ============================================================
   Assignment Information modal and the Assign modal — full-screen
   (unconditional, not just the existing <=667px mobile treatment) so
   their tables have real room instead of being squeezed into a
   modal-xl centered dialog. */
#assignment_booking_info_modal .modal-dialog,
#assignment_therapist_modal .modal-dialog {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    max-width: 100vw !important;
    height: 100% !important;
    min-height: 100vh !important;
    max-height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    transform: none !important;
}

#assignment_booking_info_modal .modal-content,
#assignment_therapist_modal .modal-content {
    width: 100% !important;
    max-width: 100% !important;
    height: 100dvh !important;
    min-height: 0 !important;
    max-height: 100dvh !important;
    margin: 0 !important;
    border: none !important;
    border-radius: 0 !important;
    display: flex !important;
    flex-direction: column !important;
}

#assignment_booking_info_modal .modal-header,
#assignment_booking_info_modal .modal-footer,
#assignment_therapist_modal .modal-header,
#assignment_therapist_modal .modal-footer {
    flex: 0 0 auto !important;
    min-height: 0 !important;
}

/* The Assign modal's footer buttons space themselves via the footer's own
   flex `gap` (set inline on the element) — Bootstrap's default
   .modal-footer > :not(:first/last-child) margin would otherwise stack on
   top of that gap, making the space between e.g. Assign and Close nearly
   double what the gap alone specifies. */
#assignment_therapist_modal .modal-footer > * {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

#assignment_booking_info_modal .modal-body,
#assignment_therapist_modal .modal-body {
    flex: 1 1 auto !important;
    min-height: 0 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
}

#assignment_booking_info_modal.show,
#assignment_therapist_modal.show {
    padding-left: 0 !important;
    padding-right: 0 !important;
}

/* Status pill in this modal's header is hidden for now (per product
   request) — kept in the DOM/still populated by JS so it's a one-line
   revert if it comes back, rather than ripping out the plumbing. */
#assignment_booking_info_status {
    display: none !important;
}

/* Basic Information — every field on one row, evenly split, Remark
   truncated with an ellipsis (not wrapped) rather than pushing the row
   taller. Shared by both the Assignment Information modal and the
   Assign modal's own Basic Information card so the two read as the
   same component. */
.assignment-basic-info-row {
    display: flex;
    align-items: baseline;
    flex-wrap: nowrap;
    gap: 1rem;
}

.assignment-basic-info-row > div {
    flex: 1 1 0;
    min-width: 0;
}

.assignment-basic-info-row .assignment-basic-info-value {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

@media (max-width: 767.98px) {
    .assignment-basic-info-row {
        flex-wrap: wrap;
    }

    .assignment-basic-info-row > div {
        flex: 1 1 45%;
    }
}

/* Client column — two lines (name, then phone) instead of one
   "Name - Phone" line, in both the Assignment Information modal's
   Client Assignment table and the Assign modal's Therapist & Placement
   table (bookingInfoClientText() is shared by both). */
.assignment-client-cell-name {
    display: block;
    font-weight: 500;
}

.assignment-client-cell-phone {
    display: block;
    font-size: .78rem;
    color: #6c757d;
}

/* Per client request: name + phone together on one line in the Assign
   modal's own cards specifically (not stacked, like the two rules right
   above default to) — the Assignment Information modal's Client
   Assignment table keeps the two-line treatment, since this only
   overrides the card header's own client name/phone. */
.assignment-therapist-card-client .assignment-client-cell-name {
    display: inline;
}

.assignment-therapist-card-client .assignment-client-cell-phone {
    display: inline;
    font-size: inherit;
    color: #6c757d;
    margin-left: .5rem;
}

/* Print-only ticket area (see printAssignmentTickets() in the script
   below) — invisible on screen; @media print flips it to the only thing
   that actually prints, one .assignment-ticket-page per page. */
#assignmentTicketPrintArea {
    display: none;
}

/* 80mm — the standard thermal receipt/ticket printer roll width (58mm is
   the narrower alternative some POS setups use instead). "auto" height
   lets each ticket's own content decide the page length rather than
   forcing a fixed one, same as a real receipt printer just keeps feeding
   paper until it's done. This is the fallback/default — printAssignmentTickets()
   swaps in a matching #assignmentTicketPageSizeStyle <style> tag at print
   time when A5/A3 is picked from #assignment_ticket_paper_size, since
   @page itself can't be scoped by a CSS class the way the rules below can. */
@page {
    size: 80mm auto;
    margin: 0;
}

@media print {
    body * {
        visibility: hidden;
    }

    #assignmentTicketPrintArea,
    #assignmentTicketPrintArea * {
        visibility: visible;
    }

    #assignmentTicketPrintArea {
        display: block;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
    }

    .assignment-ticket-page {
        width: 80mm;
        padding: 8px;
        font-size: 11px;
        line-height: 1.4;
        page-break-after: always;
    }

    .assignment-ticket-page:last-child {
        page-break-after: auto;
    }

    .assignment-ticket-header {
        border-bottom: 1px dashed #000;
        margin-bottom: 6px;
        padding-bottom: 6px;
        text-align: center;
    }

    .assignment-ticket-header h4 {
        font-size: 13px;
    }

    .assignment-ticket-logo {
        display: block;
        max-height: 50px;
        max-width: 100%;
        margin: 0 auto 6px auto;
    }

    /* A5/A3 — a full sheet of paper instead of a narrow receipt roll, so
       the ticket reads more like a normal printed document: no fixed
       80mm width, bigger type, generous margins, a solid (not dashed)
       header rule. */
    #assignmentTicketPrintArea.print-size-a5 .assignment-ticket-page,
    #assignmentTicketPrintArea.print-size-a3 .assignment-ticket-page {
        width: auto;
        max-width: 480px;
        margin: 0 auto;
        line-height: 1.6;
    }

    #assignmentTicketPrintArea.print-size-a5 .assignment-ticket-page {
        padding: 16px;
        font-size: 14px;
    }

    #assignmentTicketPrintArea.print-size-a3 .assignment-ticket-page {
        max-width: 640px;
        padding: 24px;
        font-size: 18px;
    }

    #assignmentTicketPrintArea.print-size-a5 .assignment-ticket-header,
    #assignmentTicketPrintArea.print-size-a3 .assignment-ticket-header {
        border-bottom-style: solid;
        margin-bottom: 12px;
        padding-bottom: 12px;
    }

    #assignmentTicketPrintArea.print-size-a5 .assignment-ticket-header h4 {
        font-size: 18px;
    }

    #assignmentTicketPrintArea.print-size-a3 .assignment-ticket-header h4 {
        font-size: 24px;
    }

    #assignmentTicketPrintArea.print-size-a5 .assignment-ticket-logo {
        max-height: 70px;
    }

    #assignmentTicketPrintArea.print-size-a3 .assignment-ticket-logo {
        max-height: 100px;
    }
}

/* Freeze Status + Action(s) while scrolling horizontally — same
   treatment as #assignmentCustomersTable elsewhere in this file. */
#assignmentBookingInfoDetailsTable th:last-child,
#assignmentBookingInfoDetailsTable tbody td:last-child,
#assignmentBookingInfoDetailsTable th:nth-last-child(2),
#assignmentBookingInfoDetailsTable tbody td:nth-last-child(2) {
    position: sticky;
    right: 0;
    z-index: 1;
    background-color: #fff;
}

#assignmentBookingInfoDetailsTable th:nth-last-child(2) {
    right: 90px;
}

#assignmentBookingInfoDetailsTable thead th:last-child,
#assignmentBookingInfoDetailsTable thead th:nth-last-child(2) {
    z-index: 2;
}

.assignment-row-status-badge {
    white-space: nowrap;
}
</style>
@endsection

@section('content')
@php
$styles = [
    ['bg' => '#F3F9FF', 'border' => '#CFE8FF'], // Light Blue
    ['bg' => '#F4FFF4', 'border' => '#D8F3D8'], // Light Green
    ['bg' => '#FFF8F0', 'border' => '#FFE2BF'], // Light Orange
    ['bg' => '#FAF5FF', 'border' => '#E8D8F7'], // Light Purple
    ['bg' => '#FFF5F8', 'border' => '#F8D7E4'], // Light Pink
    ['bg' => '#FFFEF2', 'border' => '#FFF2B8'], // Light Yellow
    ['bg' => '#F2FCFD', 'border' => '#CFEFF3'], // Light Cyan
    ['bg' => '#F8FFF2', 'border' => '#DDF3C7'], // Light Lime
];

$bookingStatusClass = function ($statusName) {
    $slug = \Illuminate\Support\Str::slug($statusName ?: 'Booked');
    return [
        'booked' => 'booked',
        'confirmed' => 'confirmed',
        'checked-in' => 'checked-in',
        'waiting-for-therapist' => 'waiting-therapist',
        'waiting-therapist' => 'waiting-therapist',
        'assigned' => 'assigned',
        'in-service' => 'in-service',
        'service-completed' => 'service-completed',
        'ready-for-payment' => 'ready-payment',
        'ready-payment' => 'ready-payment',
        'invoice-generated' => 'invoice-generated',
        'partially-paid' => 'partially-paid',
        'paid' => 'paid',
        'closed' => 'closed',
        'cancelled' => 'cancelled',
        'no-show' => 'no-show',
    ][$slug] ?? 'booked';
};

$bookingModeLabel = function ($mode) {
    return [
        'walkin' => 'Walk-in',
        'walk-in' => 'Walk-in',
        'phone' => 'Phone',
    ][strtolower((string) $mode)] ?? ucfirst((string) $mode);
};

$bookingModeDisplay = function ($mode, $directBooking = false) use ($bookingModeLabel) {
    return $directBooking ? 'Direct Check-in' : $bookingModeLabel($mode);
};

// Spa cards show "Reservation" for a non-direct booking instead of Walk-in / Phone.
$bookingModeDisplaySpa = function ($mode, $directBooking = false) {
    return $directBooking ? 'Direct Check-in' : 'Boooking';
};

$bookingStatusDisplayLabels = [
    'In Service' => 'Started',
    'Service Completed' => 'Finished',
];
$bookingStatusDisplay = function ($statusName) use ($bookingStatusDisplayLabels) {
    return $bookingStatusDisplayLabels[$statusName] ?? ($statusName ?: 'Booked');
};

$bookingCalendarSettingValue = $bookingTimeSetting->use_ethiopian_calendar ?? true;
$useEthiopianBookingCalendar = !(
    $bookingCalendarSettingValue === false ||
    $bookingCalendarSettingValue === 0 ||
    $bookingCalendarSettingValue === '0'
);
@endphp

<section id="responsive-datatable fit-content">
  
    <div class="app-content content">
        <div class="card">
            <div class="card-header border-bottom mb-0 pb-0">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="row booking-page-header-row">
                                    <div class="booking-page-title-col col-xl-4 col-lg-4 col-md-4 col-sm-4 col-3" style="text-align: left !important;align-items: center;padding: 10px 5px;">
                                        <h3 class="card-title form_title">Booking</h3>
                                    </div>
                                    <div class="booking-page-tabs-col col-xl-5 col-lg-5 col-md-5 col-sm-5 col-6" style="text-align: center !important;">
                                        <ul class="nav nav-tabs justify-content-center booking-page-tabs" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active header-tab"
                                                        id="frontdesk-tab"
                                                        data-toggle="tab"
                                                        href="#frontdesk"
                                                        role="tab"
                                                        title="Frontdesk">

                                                        <i class="fas fa-hotel"></i>
                                                        <span class="tab-text">Frontdesk</span>

                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link header-tab"
                                                        id="assignment-tab"
                                                        data-toggle="tab"
                                                        href="#assignment"
                                                        role="tab"
                                                        title="Assignment">

                                                        <i class="fas fa-clipboard-list"></i>
                                                        <span class="tab-text">Assignment</span>

                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link header-tab"
                                                        id="reception-tab"
                                                        data-toggle="tab"
                                                        href="#reception"
                                                        role="tab"
                                                        title="Therapist">

                                                        <i class="fas fa-user-nurse"></i>
                                                        <span class="tab-text">Therapist</span>

                                                    </a>
                                                </li>
                                        </ul>
                                    </div>
                                    <div class="booking-page-actions-col col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3" style="text-align: right !important;align-items: center;padding: 10px 5px;">
                                        <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="TableRefreshBooking()"><i class="fas fa-sync-alt"></i></button>
                                        <button type="button" class="btn btn-gradient-info btn-sm BookingAddButton header-prop"  onclick="openBookingModal()"><i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span></button>
                                    </div>
                                </div>
                            </div>
            </div>
            <div class="card-body">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                  <div class="row mt-1">

                                  
                                  @php
                                      $bookingStatCards = [
                                          ['id' => 'booked', 'label' => 'Booked', 'color' => 'primary'],
                                          ['id' => 'confirmed', 'label' => 'Confirmed', 'color' => 'info'],
                                          ['id' => 'checked_in', 'label' => 'Checked In', 'color' => 'secondary'],
                                          ['id' => 'assigned', 'label' => 'Assigned', 'color' => 'warning'],
                                          ['id' => 'started', 'label' => 'Started', 'color' => 'dark'],
                                          ['id' => 'finished', 'label' => 'Finished', 'color' => 'success'],
                                          ['id' => 'cancelled', 'label' => 'Cancelled', 'color' => 'danger'],
                                          ['id' => 'rescheduled', 'label' => 'Rescheduled', 'color' => 'secondary'],
                                      ];
                                  @endphp
                                  @foreach ($bookingStatCards as $statCard)
                                  <div class="col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2 custom-col mb-1">
                                      <div class="stat-item">
                                          <div class="media">
                                              <div class="avatar bg-light-{{ $statCard['color'] }} mr-1">
                                                  <div class="avatar-content d-flex align-items-center justify-content-center">
                                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users avatar-icon" style="width: 14px; height: 14px;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                                  </div>
                                              </div>
                                              <div class="media-body my-auto min-w-0">
                                                  <h6 class="font-weight-bolder mb-0 text-truncate" id="booking_stat_{{ $statCard['id'] }}" style="font-size: 0.95rem; line-height: 1.2;">
                                                      0
                                                  </h6>
                                                  <p class="card-text font-small-3 mb-0 text-muted text-nowrap text-truncate" style="font-size: 0.75rem;">
                                                      {{ $statCard['label'] }}
                                                  </p>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  @endforeach

                                
                  </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="frontdesk" role="tabpanel" aria-labelledby="frontdesk-tab">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="frontdesk-spa" role="tabpanel" aria-labelledby="frontdesk-spa-tab">
                                <div class="booking-toolbar d-flex align-items-center justify-content-start mb-1 mt-1">
                                    <ul class="nav nav-tabs justify-content-center mb-0" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active header-tab"
                                                    id="frontdesk-spa-tab"
                                                    data-toggle="tab"
                                                    href="#frontdesk-spa"
                                                    role="tab"
                                                    title="Spa Frontdesk">

                                                    <i class="fas fa-spa"></i>
                                                    <span class="tab-text">Spa</span>

                                                </a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link header-tab"
                                                    id="frontdesk-salon-tab"
                                                    data-toggle="tab"
                                                    href="#frontdesk-salon"
                                                    role="tab"
                                                    title="Salon Frontdesk">

                                                    <i class="fas fa-cut"></i>
                                                    <span class="tab-text">Salon</span>

                                                </a>
                                            </li>
                                    </ul>
                                    <div>
                                        <input type="text"
                                              id="frontdesk_spa_booking_date_eth_visible"
                                              class="form-control flex-shrink-0 frontdesk-booking-date-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                                              placeholder="DD/MM/YYYY"
                                              readonly
                                              style="cursor:pointer;background:#fff;">
                                        <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                              class="form-control booking-date-picker frontdesk-booking-date-picker {{ $useEthiopianBookingCalendar ? '' : 'flex-shrink-0' }}">
                                    </div>

                                    <div class="booking-nav-title d-flex align-items-center flex-shrink-0 ml-50">
                                        <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-prev">
                                            <i class="fa-solid fa-chevron-left"></i>
                                        </button>

                                        <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-next">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </button>

                                        <button type="button" class="btn btn-primary btn-sm ml-25 frontdesk-booking-today">
                                            Today
                                        </button>
                                    </div>

                                    <div class="frontdesk-toolbar-row-break-outer" aria-hidden="true"></div>
                                    <div class="booking-inline-filters flex-fill d-flex align-items-center justify-content-start">
                                        <div class="booking-filter-item">
                                            <input type="text"
                                                   id="booking_spa_frontdesk_search"
                                                   class="form-control"
                                                   placeholder="Search booking...">
                                        </div>
                                        <div class="frontdesk-toolbar-row-break" aria-hidden="true"></div>
                                        <div class="booking-filter-item">
                                            <select id="booking_spa_status_filter"
                                                    class="selectpicker w-100 show-tick"
                                                    data-style="btn btn-outline-secondary waves-effect"
                                                    multiple
                                                    data-live-search="true"
                                                    data-actions-box="true"
                                                    data-none-selected-text="Status"
                                                    data-selected-text-format="count > 0"
                                                    data-count-selected-text="Status ({0})">
                                                <option value="booked">Booked</option>
                                                <option value="confirmed">Confirmed</option>
                                                <option value="checked-in">Checked-In</option>
                                                <option value="waiting-therapist">Waiting Therapist</option>
                                                <option value="in-service">In Service</option>
                                                <option value="service-completed">Service Completed</option>
                                                <option value="ready-payment">Ready Payment</option>
                                                <option value="invoice-generated">Invoice Generated</option>
                                                <option value="partially-paid">Partially Paid</option>
                                                <option value="paid">Paid</option>
                                                <option value="closed">Closed</option>
                                                <option value="cancelled">Cancelled</option>
                                                <option value="no-show">No-Show</option>
                                            </select>
                                        </div>
                                        <div class="booking-filter-item">
                                            <select id="booking_spa_mode_filter"
                                                    class="selectpicker w-100 show-tick"
                                                    data-style="btn btn-outline-secondary waves-effect"
                                                    multiple
                                                    data-live-search="true"
                                                    data-actions-box="true"
                                                    data-none-selected-text="Mode"
                                                    data-selected-text-format="count > 0"
                                                    data-count-selected-text="Mode ({0})">
                                                <option value="walkin">Walk-in</option>
                                                <option value="phone">Phone</option>
                                            </select>
                                        </div>
                                        <div class="booking-filter-item">
                                            <select id="booking_spa_category_filter"
                                                    class="selectpicker w-100 show-tick"
                                                    data-style="btn btn-outline-secondary waves-effect"
                                                    multiple
                                                    data-live-search="true"
                                                    data-actions-box="true"
                                                    data-none-selected-text="Category"
                                                    data-selected-text-format="count > 0"
                                                    data-count-selected-text="Category ({0})">
                                                @foreach($catagories_spa ?? [] as $cat)
                                                    <option value="{{ $cat->Name ?? $cat->name }}">{{ $cat->Name ?? $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="booking-filter-item d-flex align-items-center">
                                            <span class="booking-time-input-wrap">
                                                <span class="booking-time-placeholder">From</span>
                                                <input type="time" id="booking_spa_time_from" class="form-control" title="Time from&#10;Double-click to clear">
                                            </span>
                                            <span class="booking-time-sep">–</span>
                                            <span class="booking-time-input-wrap">
                                                <span class="booking-time-placeholder">To</span>
                                                <input type="time" id="booking_spa_time_to" class="form-control" title="Time to&#10;Double-click to clear">
                                            </span>
                                        </div>
                                    </div>

                                </div>

                                <div class="frontdesk-table-scroll">
                                <table class="table table-bordered frontdesk-table" id="spa_frontdesk">
                                    <thead>
                                        <tr>
                                            <th>Time</th>

                                            @foreach ($catagories_spa as $index => $cat_spa)
                                                <th class="frontdesk-draggable-column"
                                                    draggable="{{ ($bookingTimeSetting->category_drag_enabled ?? true) ? 'true' : 'false' }}"
                                                    data-category-id="{{ $cat_spa->id }}">
                                                    {{ $cat_spa->Name }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($timeline as $slot)
                                    <tr class="{{ $slot['half'] ? 'half-hour-row' : 'full-hour-row' }}">
                                        <td class="time-cell">{{ $slot['time'] }}</td>

                                        @foreach ($catagories_spa as $index => $cat_spa)
                                            @php
                                                $style = $styles[$index % count($styles)];

                                                $events = $bookingGrid->get(
                                                    $slot['key'] . '_' . $cat_spa->id,
                                                    collect()
                                                );
                                            @endphp

                                            <td
                                                class="booking-slot"
                                                data-booking-type="spa"
                                                data-category-id="{{ $cat_spa->id }}"
                                                data-category-name="{{ $cat_spa->Name ?? $cat_spa->name }}"
                                                data-time-key="{{ $slot['key'] }}"
                                                data-display-time="{{ $slot['time'] }}"
                                                style="
                                                    --slot-bg: {{ $style['bg'] }};
                                                    --slot-border: {{ $style['border'] }};
                                                ">
                                                @foreach ($events->groupBy('booking_date') as $bookingDate => $datedEvents)
                                                @php
                                                    $uniqueBookingCount = $datedEvents->pluck('booking_id')->filter()->unique()->count();
                                                @endphp
                                                @if ($uniqueBookingCount > 1)

                                                    @php
                                                        $collapseId = 'booking_group_' . md5('spa_' . $bookingDate . '_' . $slot['key'] . '_' . $cat_spa->id);
                                                        $firstGroupEvent = $datedEvents->first();
                                                        $totalRooms = (int) (($roomAvailabilityByCategory[$cat_spa->id] ?? 0));
                                                        $confirmedBookings = (int) ($confirmedBookingsByCategoryDate[$cat_spa->id . '_' . $bookingDate] ?? 0);
                                                        $availableRooms = max($totalRooms - $confirmedBookings, 0);
                                                        $totalTherapists = (int) (($therapistAvailabilityByCategory[$cat_spa->id] ?? 0));
                                                        $bookedTherapists = (int) ($confirmedBookingsByCategoryDate[$cat_spa->id . '_' . $bookingDate] ?? 0);
                                                        $availableTherapists = max($totalTherapists - $bookedTherapists, 0);
                                                    @endphp

                                                    <div class="booking-group-wrap" data-booking-date="{{ $bookingDate }}">
                                                        <div class="booking-card booking-group-card"
                                                            data-booking-date="{{ $bookingDate }}"
                                                            data-target="#{{ $collapseId }}">
                                                            <div class="booking-group-summary-row">
                                                                <div class="min-w-0">
                                                                    <div class="booking-group-header-line">
                                                                        <span class="booking-group-code">{{ $firstGroupEvent['booking_code'] ?? 'Booking' }}</span>
                                                                        <span class="booking-group-status {{ $bookingStatusClass($firstGroupEvent['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($firstGroupEvent['status_name'] ?? 'Booked') }}</span>
                                                                    </div>
                                                                    <span class="booking-group-client-name">{{ $firstGroupEvent['client_name'] ?? 'Client' }}</span>
                                                                    <div class="booking-group-meta">
                                                                        <span>{{ $firstGroupEvent['client_phone'] ?? 'No phone' }}</span>
                                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                        <span class="booking-group-created-time ml-50">{{ $firstGroupEvent['display_time'] ?? '' }}</span>
                                                                    </div>
                                                                    <span class="booking-group-count-mode">
                                                                        <span>Clients: {{ $firstGroupEvent['display_client_count'] ?? $firstGroupEvent['booking_client_count'] ?? $datedEvents->count() }}</span>
                                                                        <span class="booking-group-mode-right">{{ $bookingModeDisplaySpa($firstGroupEvent['booking_mode'] ?? '', $firstGroupEvent['direct_booking'] ?? false) }}</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="booking-group-footer" data-group-target="#{{ $collapseId }}">
                                                            <span class="booking-group-rooms">Rooms: {{ $availableRooms }} | Therapist: {{ $availableTherapists }}</span>
                                                            <span class="booking-group-more-wrap">
                                                                <span class="booking-group-booked-count">{{ max($uniqueBookingCount - 1, 0) }}</span>
                                                                <button type="button"
                                                                        class="booking-group-more"
                                                                        data-toggle="collapse"
                                                                        data-target="#{{ $collapseId }}"
                                                                        aria-expanded="false"
                                                                        aria-controls="{{ $collapseId }}">More</button>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="collapse mt-50" id="{{ $collapseId }}">
                                                        @foreach ($datedEvents as $event)
                                                            <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                                draggable="{{ in_array((int) ($event['status_id'] ?? 0), [16, 17], true) ? 'true' : 'false' }}"
                                                                data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                                data-booking-date="{{ $event['booking_date'] }}"
                                                                data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                                data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                                data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                                data-status-id="{{ $event['status_id'] ?? '' }}"
                                                                data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                                data-client-name="{{ $event['client_name'] ?? '' }}"
                                                                data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                                data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                                data-service-name="{{ $event['service_name'] ?? '' }}"
                                                                data-category-name="{{ $event['category_name'] ?? '' }}"
                                                                data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                                data-display-time="{{ $event['display_time'] ?? '' }}"
                                                                data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                                data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                                data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                                data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                                data-created-time="{{ $event['created_time'] ?? '' }}"
                                                                data-remark="{{ $event['remark'] ?? '' }}">

                                                                <div class="booking-card-header-line">
                                                                    <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                    <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                                </div>
                                                                <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                                <div class="booking-card-meta">
                                                                    <span  class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                    <span class="booking-card-created-time">{{ $event['display_time'] ?? '' }}</span>
                                                                </div>
                                                                <span class="booking-card-count-mode">
                                                                    <span>Clients: {{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}</span>
                                                                    <span class="booking-card-mode-right">{{ $bookingModeDisplaySpa($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                @else

                                                    @php
                                                        $totalRooms = (int) (($roomAvailabilityByCategory[$cat_spa->id] ?? 0));
                                                        $confirmedBookings = (int) ($confirmedBookingsByCategoryDate[$cat_spa->id . '_' . $bookingDate] ?? 0);
                                                        $availableRooms = max($totalRooms - $confirmedBookings, 0);
                                                        $totalTherapists = (int) (($therapistAvailabilityByCategory[$cat_spa->id] ?? 0));
                                                        $bookedTherapists = (int) ($confirmedBookingsByCategoryDate[$cat_spa->id . '_' . $bookingDate] ?? 0);
                                                        $availableTherapists = max($totalTherapists - $bookedTherapists, 0);
                                                    @endphp

                                                    @foreach ($datedEvents as $event)
                                                        <div class="booking-card-wrap" data-booking-date="{{ $event['booking_date'] }}">
                                                        <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                            draggable="{{ in_array((int) ($event['status_id'] ?? 0), [16, 17], true) ? 'true' : 'false' }}"
                                                            data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                            data-booking-date="{{ $event['booking_date'] }}"
                                                            data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                            data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                            data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                            data-status-id="{{ $event['status_id'] ?? '' }}"
                                                            data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                            data-client-name="{{ $event['client_name'] ?? '' }}"
                                                            data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                            data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                            data-service-name="{{ $event['service_name'] ?? '' }}"
                                                            data-category-name="{{ $event['category_name'] ?? '' }}"
                                                            data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                            data-display-time="{{ $event['display_time'] ?? '' }}"
                                                            data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                            data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                            data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                            data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                            data-created-time="{{ $event['created_time'] ?? '' }}"
                                                            data-remark="{{ $event['remark'] ?? '' }}">

                                                            <div class="booking-card-header-line">
                                                                <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                            </div>
                                                            <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                            <div class="booking-card-meta">
                                                                <span  class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                <span class="booking-card-created-time ">{{ $event['display_time'] ?? '' }}</span>
                                                            </div>
                                                            <span class="booking-card-count-mode">
                                                                <span>Clients: {{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}</span>
                                                                <span class="booking-card-mode-right">{{ $bookingModeDisplaySpa($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                            </span>
                                                        </div>
                                                        <div class="booking-card-outside-footer">Rooms: {{ $availableRooms }} | Therapist: {{ $availableTherapists }}</div>
                                                        </div>
                                                    @endforeach

                                                @endif
                                                @endforeach

                                            </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                </div>
                                {{-- <ul class="nav nav-tabs booking-main-category-tabs" role="tablist">
                                    @foreach(($catagories_spa ?? []) as $index => $category)
                                        <li class="nav-item">
                                            <a class="nav-link booking-main-category-tab {{ $index === 0 ? 'active' : '' }}"
                                               href="#"
                                               data-booking-type="spa"
                                               data-category-id="{{ $category->id }}">
                                                {{ $category->Name ?? $category->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul> --}}
                            </div>

                            <div class="tab-pane fade" id="frontdesk-salon" role="tabpanel" aria-labelledby="frontdesk-salon-tab">
                                <div class="booking-toolbar d-flex align-items-center justify-content-start mb-1 mt-1">
                                    <ul class="nav nav-tabs justify-content-center mb-0 mr-50" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link header-tab"
                                                    data-toggle="tab"
                                                    href="#frontdesk-spa"
                                                    role="tab"
                                                    title="Spa Frontdesk">

                                                    <i class="fas fa-spa"></i>
                                                    <span class="tab-text">Spa</span>

                                                </a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link active header-tab"
                                                    data-toggle="tab"
                                                    href="#frontdesk-salon"
                                                    role="tab"
                                                    title="Salon Frontdesk">

                                                    <i class="fas fa-cut"></i>
                                                    <span class="tab-text">Salon</span>

                                                </a>
                                            </li>
                                    </ul>
                                    <div>
                                        <input type="text"
                                              id="frontdesk_salon_booking_date_eth_visible"
                                              class="form-control flex-shrink-0 frontdesk-booking-date-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                                              placeholder="DD/MM/YYYY"
                                              readonly
                                              style="cursor:pointer;background:#fff;">
                                        <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                              class="form-control booking-date-picker frontdesk-booking-date-picker {{ $useEthiopianBookingCalendar ? '' : 'flex-shrink-0' }}">
                                    </div>

                                    <div class="booking-nav-title d-flex align-items-center flex-shrink-0 ml-50">
                                        <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-prev">
                                            <i class="fa-solid fa-chevron-left"></i>
                                        </button>

                                        <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-next">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </button>
                                        

                                        <button type="button" class="btn btn-primary btn-sm ml-25 frontdesk-booking-today">
                                            Today
                                        </button>

                                    </div>
                                    <div class="frontdesk-toolbar-row-break-outer" aria-hidden="true"></div>
                                    {{-- FILTER BETWEEN TODAY AND SPA/SALON --}}
                                    <div class="booking-inline-filters flex-fill d-flex align-items-center justify-content-start">
                                        <div class="booking-filter-item">
                                            <input type="text"
                                                id="booking_frontdesk_search"
                                                class="form-control"
                                                placeholder="Search booking...">
                                        </div>
                                        <div class="frontdesk-toolbar-row-break" aria-hidden="true"></div>
                                        <div class="booking-filter-item">
                                            <select id="booking_status_filter"
                                                    class="selectpicker w-100 show-tick"
                                                    data-style="btn btn-outline-secondary waves-effect"
                                                    multiple
                                                    data-live-search="true"
                                                    data-actions-box="true"
                                                    data-none-selected-text="Status"
                                                    data-selected-text-format="count > 0"
                                                    data-count-selected-text="Status ({0})">
                                                <option value="booked">Booked</option>
                                                <option value="confirmed">Confirmed</option>
                                                <option value="checked-in">Checked-In</option>
                                                <option value="waiting-therapist">Waiting Therapist</option>
                                                <option value="in-service">In Service</option>
                                                <option value="service-completed">Service Completed</option>
                                                <option value="ready-payment">Ready Payment</option>
                                                <option value="invoice-generated">Invoice Generated</option>
                                                <option value="partially-paid">Partially Paid</option>
                                                <option value="paid">Paid</option>
                                                <option value="closed">Closed</option>
                                                <option value="cancelled">Cancelled</option>
                                                <option value="no-show">No-Show</option>
                                            </select>
                                        </div>
                                        <div class="booking-filter-item">
                                            <select id="booking_mode_filter"
                                                    class="selectpicker w-100 show-tick"
                                                    data-style="btn btn-outline-secondary waves-effect"
                                                    multiple
                                                    data-live-search="true"
                                                    data-actions-box="true"
                                                    data-none-selected-text="Mode"
                                                    data-selected-text-format="count > 0"
                                                    data-count-selected-text="Mode ({0})">
                                                <option value="walkin">Walk-in</option>
                                                <option value="phone">Phone</option>
                                            </select>
                                        </div>
                                        <div class="booking-filter-item">
                                            <select id="booking_category_filter"
                                                    class="selectpicker w-100 show-tick"
                                                    data-style="btn btn-outline-secondary waves-effect"
                                                    multiple
                                                    data-live-search="true"
                                                    data-actions-box="true"
                                                    data-none-selected-text="Category"
                                                    data-selected-text-format="count > 0"
                                                    data-count-selected-text="Category ({0})">
                                                @foreach($catagories_salon ?? [] as $cat)
                                                    <option value="{{ $cat->Name ?? $cat->name }}">{{ $cat->Name ?? $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="booking-filter-item d-flex align-items-center">
                                            <span class="booking-time-input-wrap">
                                                <span class="booking-time-placeholder">From</span>
                                                <input type="time" id="booking_time_from" class="form-control" title="Time from&#10;Double-click to clear">
                                            </span>
                                            <span class="booking-time-sep">–</span>
                                            <span class="booking-time-input-wrap">
                                                <span class="booking-time-placeholder">To</span>
                                                <input type="time" id="booking_time_to" class="form-control" title="Time to&#10;Double-click to clear">
                                            </span>
                                        </div>
                                    </div>

                                </div>

                                <div class="frontdesk-table-scroll">
                                <table class="table table-bordered frontdesk-table" id="salon_frontdesk">
                                    <thead>
                                        <tr>
                                            <th>Time</th>

                                            @foreach ($catagories_salon as $index => $cat_sa)
                                                <th class="frontdesk-draggable-column"
                                                    draggable="{{ ($bookingTimeSetting->category_drag_enabled ?? true) ? 'true' : 'false' }}"
                                                    data-category-id="{{ $cat_sa->id }}">
                                                    {{ $cat_sa->Name }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($timeline as $slot)
                                    <tr class="{{ $slot['half'] ? 'half-hour-row' : 'full-hour-row' }}">
                                        <td class="time-cell">{{ $slot['time'] }}</td>

                                        @foreach ($catagories_salon as $index => $cat_sa)
                                            @php
                                                $style = $styles[$index % count($styles)];

                                                $events = $bookingGrid->get(
                                                    $slot['key'] . '_' . $cat_sa->id,
                                                    collect()
                                                );
                                            @endphp

                                            <td
                                                class="booking-slot"
                                                data-booking-type="salon"
                                                data-category-id="{{ $cat_sa->id }}"
                                                data-category-name="{{ $cat_sa->Name ?? $cat_sa->name }}"
                                                data-time-key="{{ $slot['key'] }}"
                                                data-display-time="{{ $slot['time'] }}"
                                                style="
                                                    --slot-bg: {{ $style['bg'] }};
                                                    --slot-border: {{ $style['border'] }};
                                                ">
                                                @foreach ($events->groupBy('booking_date') as $bookingDate => $datedEvents)
                                                @php
                                                    $uniqueBookingCount = $datedEvents->pluck('booking_id')->filter()->unique()->count();
                                                @endphp
                                                @if ($uniqueBookingCount > 1)

                                                    @php
                                                        $collapseId = 'booking_group_' . md5('salon_' . $bookingDate . '_' . $slot['key'] . '_' . $cat_sa->id);
                                                        $firstGroupEvent = $datedEvents->first();
                                                        $totalRooms = (int) (($roomAvailabilityByCategory[$cat_sa->id] ?? 0));
                                                        $confirmedBookings = (int) ($confirmedBookingsByCategoryDate[$cat_sa->id . '_' . $bookingDate] ?? 0);
                                                        $availableRooms = max($totalRooms - $confirmedBookings, 0);
                                                        $totalTherapists = (int) (($therapistAvailabilityByCategory[$cat_sa->id] ?? 0));
                                                        $bookedTherapists = (int) ($confirmedBookingsByCategoryDate[$cat_sa->id . '_' . $bookingDate] ?? 0);
                                                        $availableTherapists = max($totalTherapists - $bookedTherapists, 0);
                                                    @endphp

                                                    <div class="booking-group-wrap" data-booking-date="{{ $bookingDate }}">
                                                        <div class="booking-card booking-group-card"
                                                            data-booking-date="{{ $bookingDate }}"
                                                            data-target="#{{ $collapseId }}">
                                                            <div class="booking-group-summary-row">
                                                                <div class="min-w-0">
                                                                    <div class="booking-group-header-line">
                                                                        <span class="booking-group-code">{{ $firstGroupEvent['booking_code'] ?? 'Booking' }}</span>
                                                                        <span class="booking-group-status {{ $bookingStatusClass($firstGroupEvent['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($firstGroupEvent['status_name'] ?? 'Booked') }}</span>
                                                                    </div>
                                                                    <span class="booking-group-client-name">{{ $firstGroupEvent['client_name'] ?? 'Client' }}</span>
                                                                    <div class="booking-group-meta">
                                                                        <span>{{ $firstGroupEvent['client_phone'] ?? 'No phone' }}</span>
                                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                        <span class="booking-group-created-time ml-50">{{ $firstGroupEvent['display_time'] ?? '' }}</span>
                                                                    </div>
                                                                    <span class="booking-group-count-mode">
                                                                        <span>Clients: {{ $firstGroupEvent['display_client_count'] ?? $firstGroupEvent['booking_client_count'] ?? $datedEvents->count() }}</span>
                                                                        <span class="booking-group-mode-right">{{ $bookingModeDisplay($firstGroupEvent['booking_mode'] ?? '', $firstGroupEvent['direct_booking'] ?? false) }}</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="booking-group-footer" data-group-target="#{{ $collapseId }}">
                                                            <span class="booking-group-rooms">Therapist: {{ $availableTherapists }}</span>
                                                            <span class="booking-group-more-wrap">
                                                                <span class="booking-group-booked-count">{{ max($uniqueBookingCount - 1, 0) }}</span>
                                                                <button type="button"
                                                                        class="booking-group-more"
                                                                        data-toggle="collapse"
                                                                        data-target="#{{ $collapseId }}"
                                                                        aria-expanded="false"
                                                                        aria-controls="{{ $collapseId }}">More</button>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="collapse mt-50" id="{{ $collapseId }}">
                                                        @foreach ($datedEvents as $event)
                                                            <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                                draggable="{{ in_array((int) ($event['status_id'] ?? 0), [16, 17], true) ? 'true' : 'false' }}"
                                                                data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                                data-booking-date="{{ $event['booking_date'] }}"
                                                                data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                                data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                                data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                                data-status-id="{{ $event['status_id'] ?? '' }}"
                                                                data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                                data-client-name="{{ $event['client_name'] ?? '' }}"
                                                                data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                                data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                                data-service-name="{{ $event['service_name'] ?? '' }}"
                                                                data-category-name="{{ $event['category_name'] ?? '' }}"
                                                                data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                                data-display-time="{{ $event['display_time'] ?? '' }}"
                                                                data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                                data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                                data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                                data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                                data-created-time="{{ $event['created_time'] ?? '' }}"
                                                                data-remark="{{ $event['remark'] ?? '' }}">

                                                                <div class="booking-card-header-line">
                                                                    <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                    <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                                </div>
                                                                <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                                <div class="booking-card-meta">
                                                                    <span  class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                    <span class="booking-card-created-time ">{{ $event['display_time'] ?? '' }}</span>
                                                                </div>
                                                                <span class="booking-card-count-mode">
                                                                    <span>Clients: {{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}</span>
                                                                    <span class="booking-card-mode-right">{{ $bookingModeDisplay($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                @else

                                                    @php
                                                        $totalRooms = (int) (($roomAvailabilityByCategory[$cat_sa->id] ?? 0));
                                                        $confirmedBookings = (int) ($confirmedBookingsByCategoryDate[$cat_sa->id . '_' . $bookingDate] ?? 0);
                                                        $availableRooms = max($totalRooms - $confirmedBookings, 0);
                                                        $totalTherapists = (int) (($therapistAvailabilityByCategory[$cat_sa->id] ?? 0));
                                                        $bookedTherapists = (int) ($confirmedBookingsByCategoryDate[$cat_sa->id . '_' . $bookingDate] ?? 0);
                                                        $availableTherapists = max($totalTherapists - $bookedTherapists, 0);
                                                    @endphp

                                                    @foreach ($datedEvents as $event)
                                                        <div class="booking-card-wrap" data-booking-date="{{ $event['booking_date'] }}">
                                                        <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                            draggable="{{ in_array((int) ($event['status_id'] ?? 0), [16, 17], true) ? 'true' : 'false' }}"
                                                            data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                            data-booking-date="{{ $event['booking_date'] }}"
                                                            data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                            data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                            data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                            data-status-id="{{ $event['status_id'] ?? '' }}"
                                                            data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                            data-client-name="{{ $event['client_name'] ?? '' }}"
                                                            data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                            data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                            data-service-name="{{ $event['service_name'] ?? '' }}"
                                                            data-category-name="{{ $event['category_name'] ?? '' }}"
                                                            data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                            data-display-time="{{ $event['display_time'] ?? '' }}"
                                                            data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                            data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                            data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                            data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                            data-created-time="{{ $event['created_time'] ?? '' }}"
                                                            data-remark="{{ $event['remark'] ?? '' }}">

                                                            <div class="booking-card-header-line">
                                                                <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                            </div>
                                                            <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                            <div class="booking-card-meta">
                                                                <span  class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                <span class="booking-card-created-time ">{{ $event['display_time'] ?? '' }}</span>
                                                            </div>
                                                            <span class="booking-card-count-mode">
                                                                <span>Clients: {{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}</span>
                                                                <span class="booking-card-mode-right">{{ $bookingModeDisplay($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                            </span>
                                                        </div>
                                                        <div class="booking-card-outside-footer">Therapist: {{ $availableTherapists }}</div>
                                                        </div>
                                                    @endforeach

                                                @endif
                                                @endforeach
                                            </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Below-fold booking scroll indicator --}}
                    <div id="frontdesk_below_indicator" style="display:none">
                        <i class="fa-solid fa-chevron-down mr-50"></i>
                        <span id="frontdesk_below_count">0</span> booking<span id="frontdesk_below_plural">s</span> below
                    </div>

                    <div class="tab-pane fade" id="assignment" role="tabpanel" aria-labelledby="assignment-tab">
                         {{-- <div class="booking-toolbar assignment-date-toolbar d-flex align-items-center justify-content-start flex-wrap mb-1 mt-1">
                            <div class="col-xl-1 col-lg-1 col-md-3 col-sm-6 col-6 px-0">
                                <input type="text"
                                      id="assignment_booking_date_eth_visible"
                                      class="form-control flex-shrink-0 frontdesk-booking-date-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                                      placeholder="DD/MM/YYYY"
                                      readonly
                                      style="cursor:pointer;background:#fff;">
                                <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                      class="form-control booking-date-picker frontdesk-booking-date-picker {{ $useEthiopianBookingCalendar ? '' : 'flex-shrink-0' }}">
                            </div>

                            <div class="booking-nav-title align-items-center col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 px-0">
                                <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-prev">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>

                                <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-next">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>

                                <button type="button" class="btn btn-primary btn-sm ml-25 frontdesk-booking-today">
                                    Today
                                </button>
                            </div>
                         </div> --}}
                         <div class="row ">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header booking-info-details-header d-flex align-items-center justify-content-between">
                                        <span class="tab-text assignment-timing-title">Client Assignment</span>
                                    </div>
                                    <div class="card-body assignment-customers-card-body">
                                        <div class="assignment-toolbar d-flex align-items-center flex-wrap pl-1 mb-1">
                                            <input type="text" id="assignment_customers_search"
                                                class="form-control assignment-search-input" placeholder="Search...">
                                            <div class="assignment-filter-group">
                                                <div class="assignment-filter-item">
                                                    <select id="assignment_filter_type"
                                                            class="selectpicker w-100 show-tick assignment-filter-select"
                                                            data-style="btn btn-outline-secondary waves-effect"
                                                            multiple
                                                            data-live-search="true"
                                                            data-actions-box="true"
                                                            data-none-selected-text="Type"
                                                            data-selected-text-format="count > 0"
                                                            data-count-selected-text="Type ({0})">
                                                        <option value="spa">Spa</option>
                                                        <option value="salon">Salon</option>
                                                    </select>
                                                </div>
                                                <div class="assignment-filter-item">
                                                    <select id="assignment_filter_status"
                                                            class="selectpicker w-100 show-tick assignment-filter-select"
                                                            data-style="btn btn-outline-secondary waves-effect"
                                                            multiple
                                                            data-live-search="true"
                                                            data-actions-box="true"
                                                            data-none-selected-text="Status"
                                                            data-selected-text-format="count > 0"
                                                            data-count-selected-text="Status ({0})">
                                                        <option value="17">Checked In</option>
                                                        <option value="28">Assigned</option>
                                                        <option value="19">In Service</option>
                                                        <option value="20">Service Completed</option>
                                                    </select>
                                                </div>
                                                <div class="assignment-filter-item">
                                                    <select id="assignment_filter_booking_mode"
                                                            class="selectpicker w-100 show-tick assignment-filter-select"
                                                            data-style="btn btn-outline-secondary waves-effect"
                                                            multiple
                                                            data-live-search="true"
                                                            data-actions-box="true"
                                                            data-none-selected-text="Mode"
                                                            data-selected-text-format="count > 0"
                                                            data-count-selected-text="Mode ({0})">
                                                        <option value="direct">Direct</option>
                                                        <option value="booking">Booking</option>
                                                    </select>
                                                </div>
                                                <div class="assignment-filter-item assignment-filter-item-pair">
                                                    <select id="assignment_filter_floor"
                                                            class="selectpicker w-100 show-tick assignment-filter-select"
                                                            data-style="btn btn-outline-secondary waves-effect"
                                                            multiple
                                                            data-live-search="true"
                                                            data-actions-box="true"
                                                            data-none-selected-text="Floor"
                                                            data-selected-text-format="count > 0"
                                                            data-count-selected-text="Floor ({0})">
                                                    </select>
                                                </div>
                                                <div class="assignment-filter-item assignment-filter-item-pair">
                                                    <select id="assignment_filter_therapist"
                                                            class="selectpicker w-100 show-tick assignment-filter-select"
                                                            data-style="btn btn-outline-secondary waves-effect"
                                                            multiple
                                                            data-live-search="true"
                                                            data-actions-box="true"
                                                            data-none-selected-text="Therapist"
                                                            data-selected-text-format="count > 0"
                                                            data-count-selected-text="Therapist ({0})">
                                                    </select>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-secondary assignment-filter-clear-btn" id="assignment_filter_clear_btn" title="Clear filters">
                                                    <i class="fas fa-filter-circle-xmark"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-info flex-shrink-0" id="therapist_timing_open_btn" title="Therapist Timing">
                                                    <i class="fas fa-user-nurse"></i> <span class="d-none d-xl-inline">Therapist Timing</span>
                                                </button>
                                            </div>
                                            <div class="assignment-inline-nav" id="assignment_customers_nav">
                                                <input type="text"
                                                    id="assignment_customers_date_eth_visible"
                                                    class="form-control frontdesk-booking-date-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                                                    placeholder="DD/MM/YYYY" readonly style="cursor:pointer;background:#fff;">
                                                <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                                    class="form-control booking-date-picker frontdesk-booking-date-picker">
                                                <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-prev">
                                                    <i class="fa-solid fa-chevron-left"></i>
                                                </button>
                                                <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-next">
                                                    <i class="fa-solid fa-chevron-right"></i>
                                                </button>
                                                <button type="button" class="btn btn-primary btn-sm frontdesk-booking-today">Today</button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="assignmentCustomersTable" class="display mobile-dt table table-sm table-bordered table-striped table-hover assignment-attendance-table mb-0" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Client</th>
                                                        <th>Service Type</th>
                                                        <th>Booking Mode</th>
                                                        <th>Service</th>
                                                        <th>Booking Time</th>
                                                        <th>Check-in Time</th>
                                                        <th>Floor</th>
                                                        <th>Room</th>
                                                        <th>Selection Mode</th>
                                                        <th>Therapist</th>
                                                        <th>Start Time</th>
                                                        <th>Finish Time</th>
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

                    <div class="tab-pane fade" id="reception" role="tabpanel" aria-labelledby="reception-tab">
                        <ul class="nav nav-tabs justify-content-center mb-1" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active header-tab"
                                        id="grid-tab"
                                        data-toggle="tab"
                                        href="#grid"
                                        role="tab"
                                        title="Spa Booking">

                                        <i class="fas fa-spa"></i>
                                        <span class="tab-text">Spa</span>

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link header-tab"
                                        id="list-tab"
                                        data-toggle="tab"
                                        href="#list"
                                        role="tab"
                                        title="Salon Booking">

                                        <i class="fas fa-cut"></i>
                                        <span class="tab-text">Salon</span>

                                    </a>
                                </li>
                        </ul>

                        <div class="tab-content">

                    {{-- SPA TAB --}}
                    <div class="tab-pane fade show active" id="grid" role="tabpanel">
                            <ul class="nav nav-tabs booking-main-category-tabs" role="tablist">
                                @foreach(($catagories_spa ?? []) as $index => $category)
                                    @php
                                        $categoryServiceNames = ($servicesSpa ?? collect())->where('categories_id', $category->id)->pluck('ServiceName')->implode(', ');
                                    @endphp
                                    <li class="nav-item">
                                        <a class="nav-link booking-main-category-tab {{ $index === 0 ? 'active' : '' }}"
                                           href="#"
                                           data-booking-type="spa"
                                           data-category-id="{{ $category->id }}"
                                           title="{{ $categoryServiceNames ?: 'No services in this category' }}">
                                            <span class="category-tab-dot"></span>
                                            {{ $category->Name ?? $category->name }}
                                            <span class="badge badge-pill badge-light-secondary ml-25">{{ ($serviceCountByCategorySpa ?? collect())[$category->id] ?? 0 }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="booking-toolbar d-flex align-items-center justify-content-start flex-wrap mb-1 mt-1">

                                <div>
                                    <input type="text"
                                          id="therapist_booking_date_eth_visible"
                                          class="form-control flex-shrink-0 frontdesk-booking-date-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                                          placeholder="DD/MM/YYYY"
                                          readonly
                                          style="cursor:pointer;background:#fff;">
                                    <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                                          id="booking_date_picker"
                                          class="form-control booking-date-picker {{ $useEthiopianBookingCalendar ? '' : 'flex-shrink-0' }}">
                                </div>

                                <div class="booking-nav-title d-flex align-items-center flex-shrink-0 ml-50">
                                    <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn" id="booking_prev">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </button>

                                    <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn" id="booking_next">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </button>

                                    <button type="button" class="btn btn-primary btn-sm ml-25" id="booking_today">
                                        Today
                                    </button>
                                </div>

                                <div class="booking-inline-filters flex-fill d-flex align-items-center justify-content-start">
                                    <div class="booking-filter-item">
                                        <input type="text"
                                               id="therapist_spa_search"
                                               class="form-control"
                                               placeholder="Search booking...">
                                    </div>
                                    <div class="booking-filter-item">
                                        <select id="therapist_spa_status_filter"
                                                class="selectpicker w-100 show-tick"
                                                data-style="btn btn-outline-secondary waves-effect"
                                                multiple
                                                data-live-search="true"
                                                data-actions-box="true"
                                                data-none-selected-text="Status"
                                                data-selected-text-format="count > 0"
                                                data-count-selected-text="Status ({0})">
                                            <option value="booked">Booked</option>
                                            <option value="confirmed">Confirmed</option>
                                            <option value="checked-in">Checked-In</option>
                                            <option value="waiting-therapist">Waiting Therapist</option>
                                            <option value="in-service">In Service</option>
                                            <option value="service-completed">Service Completed</option>
                                            <option value="ready-payment">Ready Payment</option>
                                            <option value="invoice-generated">Invoice Generated</option>
                                            <option value="partially-paid">Partially Paid</option>
                                            <option value="paid">Paid</option>
                                            <option value="closed">Closed</option>
                                            <option value="cancelled">Cancelled</option>
                                            <option value="no-show">No-Show</option>
                                        </select>
                                    </div>
                                    <div class="booking-filter-item">
                                        <select id="therapist_spa_mode_filter"
                                                class="selectpicker w-100 show-tick"
                                                data-style="btn btn-outline-secondary waves-effect"
                                                multiple
                                                data-live-search="true"
                                                data-actions-box="true"
                                                data-none-selected-text="Mode"
                                                data-selected-text-format="count > 0"
                                                data-count-selected-text="Mode ({0})">
                                            <option value="walkin">Walk-in</option>
                                            <option value="phone">Phone</option>
                                        </select>
                                    </div>
                                    <div class="booking-filter-item d-flex align-items-center">
                                        <span class="booking-time-input-wrap">
                                            <span class="booking-time-placeholder">From</span>
                                            <input type="time" id="therapist_spa_time_from" class="form-control" title="Time from&#10;Double-click to clear">
                                        </span>
                                        <span class="booking-time-sep">–</span>
                                        <span class="booking-time-input-wrap">
                                            <span class="booking-time-placeholder">To</span>
                                            <input type="time" id="therapist_spa_time_to" class="form-control" title="Time to&#10;Double-click to clear">
                                        </span>
                                    </div>
                                </div>

                            </div>

                            <div class="card-datatable px-0">
                                <div class="booking-grid-empty" style="display:none;">No therapists found for this category.</div>
                                <div class="booking-calendar-shell">
                                    <table class="booking-main-therapists" id="spa_therapist_grid" data-booking-type="spa">
                                        <thead>
                                        <tr>
                                        <th class="booking-main-therapists-label">Therapists</th>
                                        @foreach(($employeesGridOrder ?? $employees ?? []) as $employee)
                                            <th class="booking-main-therapist-chip"
                                                data-category-ids="{{ $employee->category_ids ?? '' }}">
                                                <span class="avatar-dot">{{ strtoupper(substr($employee->fullname ?? 'T', 0, 1)) }}</span>
                                                {{ $employee->fullname }}
                                            </th>
                                        @endforeach
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($timeline as $slot)
                                        <tr class="{{ $slot['half'] ? 'half-hour-row' : 'full-hour-row' }}">
                                            <td class="time-cell">{{ $slot['time'] }}</td>

                                            @foreach (($employeesGridOrder ?? $employees ?? []) as $employeeIndex => $employee)
                                                @php
                                                    $employeeStyle = $styles[$employeeIndex % count($styles)];
                                                    $events = $therapistBookingGrid->get($slot['key'] . '_' . $employee->id, collect());
                                                @endphp
                                                <td class="booking-therapist-slot"
                                                    data-category-ids="{{ $employee->category_ids ?? '' }}"
                                                    data-time-key="{{ $slot['key'] }}"
                                                    data-display-time="{{ $slot['time'] }}"
                                                    style="
                                                        --slot-bg: {{ $employeeStyle['bg'] }};
                                                        --slot-border: {{ $employeeStyle['border'] }};
                                                    ">
                                                    @foreach ($events->groupBy('booking_date') as $bookingDate => $datedEvents)
                                                        @php
                                                            $uniqueBookingCount = $datedEvents->pluck('booking_id')->filter()->unique()->count();
                                                        @endphp
                                                        @if ($uniqueBookingCount > 1)
                                                            @php
                                                                $collapseId = 'therapist_group_' . md5('spa_' . $bookingDate . '_' . $slot['key'] . '_' . $employee->id);
                                                                $firstGroupEvent = $datedEvents->first();
                                                            @endphp

                                                            <div class="booking-group-wrap" data-booking-date="{{ $bookingDate }}">
                                                                <div class="booking-card booking-group-card"
                                                                    data-booking-date="{{ $bookingDate }}"
                                                                    data-target="#{{ $collapseId }}">
                                                                    data-categories-id="{{ $firstGroupEvent['categories_id'] ?? '' }}"
                                                                    <div class="booking-group-summary-row">
                                                                        <div class="min-w-0">
                                                                            <div class="booking-group-header-line">
                                                                                <span class="booking-group-code">{{ $firstGroupEvent['booking_code'] ?? 'Booking' }}</span>
                                                                                <span class="booking-group-status {{ $bookingStatusClass($firstGroupEvent['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($firstGroupEvent['status_name'] ?? 'Booked') }}</span>
                                                                            </div>
                                                                            <span class="booking-group-client-name">{{ $firstGroupEvent['client_name'] ?? 'Client' }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="booking-group-footer" data-group-target="#{{ $collapseId }}">
                                                                    <span class="booking-group-more-wrap">
                                                                        <span class="booking-group-booked-count">{{ max($uniqueBookingCount - 1, 0) }}</span>
                                                                        <button type="button"
                                                                                class="booking-group-more"
                                                                                data-toggle="collapse"
                                                                                data-target="#{{ $collapseId }}"
                                                                                aria-expanded="false"
                                                                                aria-controls="{{ $collapseId }}">More</button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="collapse mt-50" id="{{ $collapseId }}">
                                                                @foreach ($datedEvents as $event)
                                                                    <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                                        data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                                        data-booking-date="{{ $event['booking_date'] }}"
                                                                        data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                                        data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                                        data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                                        data-status-id="{{ $event['status_id'] ?? '' }}"
                                                                        data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                                        data-client-name="{{ $event['client_name'] ?? '' }}"
                                                                        data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                                        data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                                        data-service-name="{{ $event['service_name'] ?? '' }}"
                                                                        data-category-name="{{ $event['category_name'] ?? '' }}"
                                                                        data-categories-id="{{ $event['categories_id'] ?? '' }}"
                                                                        data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                                        data-display-time="{{ $event['display_time'] ?? '' }}"
                                                                        data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                                        data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                                        data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                                        data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                                        data-created-time="{{ $event['created_time'] ?? '' }}"
                                                                        data-remark="{{ $event['remark'] ?? '' }}">

                                                                        <div class="booking-card-header-line">
                                                                            <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                            <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                                        </div>
                                                                        <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                                        <div class="booking-card-meta">
                                                                            <span class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span>
                                                                        </div>
                                                                        <span class="booking-card-count-mode">
                                                                            <span class="booking-card-mode-right">{{ $bookingModeDisplaySpa($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                                        </span>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                        @else

                                                            @foreach ($datedEvents as $event)
                                                                <div class="booking-card-wrap" data-booking-date="{{ $event['booking_date'] }}">
                                                                <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                                    data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                                    data-booking-date="{{ $event['booking_date'] }}"
                                                                    data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                                    data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                                    data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                                    data-status-id="{{ $event['status_id'] ?? '' }}"
                                                                    data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                                    data-client-name="{{ $event['client_name'] ?? '' }}"
                                                                    data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                                    data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                                    data-service-name="{{ $event['service_name'] ?? '' }}"
                                                                    data-category-name="{{ $event['category_name'] ?? '' }}"
                                                                    data-categories-id="{{ $event['categories_id'] ?? '' }}"
                                                                    data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                                    data-display-time="{{ $event['display_time'] ?? '' }}"
                                                                    data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                                    data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                                    data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                                    data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                                    data-created-time="{{ $event['created_time'] ?? '' }}"
                                                                    data-remark="{{ $event['remark'] ?? '' }}">

                                                                    <div class="booking-card-header-line">
                                                                        <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                        <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                                    </div>
                                                                    <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                                    <div class="booking-card-meta">
                                                                        <span class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span>
                                                                    </div>
                                                                    <span class="booking-card-count-mode">
                                                                        <span class="booking-card-mode-right">{{ $bookingModeDisplaySpa($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                                    </span>
                                                                </div>
                                                                </div>
                                                            @endforeach

                                                        @endif
                                                    @endforeach
                                                </td>
                                            @endforeach
                                        </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>

                    {{-- SALON TAB --}}
                    <div class="tab-pane fade" id="list" role="tabpanel">
                        <ul class="nav nav-tabs booking-main-category-tabs" role="tablist">
                            @foreach(($catagories_salon ?? []) as $index => $category)
                                @php
                                    $categoryServiceNames = ($servicesSalon ?? collect())->where('categories_id', $category->id)->pluck('ServiceName')->implode(', ');
                                @endphp
                                <li class="nav-item">
                                    <a class="nav-link booking-main-category-tab {{ $index === 0 ? 'active' : '' }}"
                                       href="#"
                                       data-booking-type="salon"
                                       data-category-id="{{ $category->id }}"
                                       title="{{ $categoryServiceNames ?: 'No services in this category' }}">
                                        <span class="category-tab-dot"></span>
                                        {{ $category->Name ?? $category->name }}
                                        <span class="badge badge-pill badge-light-secondary ml-25">{{ ($serviceCountByCategorySalon ?? collect())[$category->id] ?? 0 }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="booking-toolbar d-flex align-items-center justify-content-start flex-wrap mb-1 mt-1">
                            <div class="booking-inline-filters flex-fill d-flex align-items-center justify-content-start">
                                <div class="booking-filter-item">
                                    <input type="text"
                                           id="therapist_salon_search"
                                           class="form-control"
                                           placeholder="Search booking...">
                                </div>
                                <div class="booking-filter-item">
                                    <select id="therapist_salon_status_filter"
                                            class="selectpicker w-100 show-tick"
                                            data-style="btn btn-outline-secondary waves-effect"
                                            multiple
                                            data-live-search="true"
                                            data-actions-box="true"
                                            data-none-selected-text="Status"
                                            data-selected-text-format="count > 0"
                                            data-count-selected-text="Status ({0})">
                                        <option value="booked">Booked</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="checked-in">Checked-In</option>
                                        <option value="waiting-therapist">Waiting Therapist</option>
                                        <option value="in-service">In Service</option>
                                        <option value="service-completed">Service Completed</option>
                                        <option value="ready-payment">Ready Payment</option>
                                        <option value="invoice-generated">Invoice Generated</option>
                                        <option value="partially-paid">Partially Paid</option>
                                        <option value="paid">Paid</option>
                                        <option value="closed">Closed</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="no-show">No-Show</option>
                                    </select>
                                </div>
                                <div class="booking-filter-item">
                                    <select id="therapist_salon_mode_filter"
                                            class="selectpicker w-100 show-tick"
                                            data-style="btn btn-outline-secondary waves-effect"
                                            multiple
                                            data-live-search="true"
                                            data-actions-box="true"
                                            data-none-selected-text="Mode"
                                            data-selected-text-format="count > 0"
                                            data-count-selected-text="Mode ({0})">
                                        <option value="walkin">Walk-in</option>
                                        <option value="phone">Phone</option>
                                    </select>
                                </div>
                                <div class="booking-filter-item d-flex align-items-center">
                                    <span class="booking-time-input-wrap">
                                        <span class="booking-time-placeholder">From</span>
                                        <input type="time" id="therapist_salon_time_from" class="form-control" title="Time from&#10;Double-click to clear">
                                    </span>
                                    <span class="booking-time-sep">–</span>
                                    <span class="booking-time-input-wrap">
                                        <span class="booking-time-placeholder">To</span>
                                        <input type="time" id="therapist_salon_time_to" class="form-control" title="Time to&#10;Double-click to clear">
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-datatable px-0">
                            <div class="booking-grid-empty" style="display:none;">No therapists found for this category.</div>
                            <div class="booking-calendar-shell">
                                <table class="booking-main-therapists" id="salon_therapist_grid" data-booking-type="salon">
                                    <thead>
                                    <tr>
                                    <th class="booking-main-therapists-label">Therapists</th>
                                    @foreach(($employeesGridOrder ?? $employees ?? []) as $employee)
                                        <th class="booking-main-therapist-chip"
                                            data-category-ids="{{ $employee->category_ids ?? '' }}">
                                            <span class="avatar-dot">{{ strtoupper(substr($employee->fullname ?? 'T', 0, 1)) }}</span>
                                            {{ $employee->fullname }}
                                        </th>
                                    @endforeach
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($timeline as $slot)
                                    <tr class="{{ $slot['half'] ? 'half-hour-row' : 'full-hour-row' }}">
                                        <td class="time-cell">{{ $slot['time'] }}</td>

                                        @foreach (($employeesGridOrder ?? $employees ?? []) as $employeeIndex => $employee)
                                            @php
                                                $employeeStyle = $styles[$employeeIndex % count($styles)];
                                                $events = $therapistBookingGrid->get($slot['key'] . '_' . $employee->id, collect());
                                            @endphp
                                            <td class="booking-therapist-slot"
                                                data-category-ids="{{ $employee->category_ids ?? '' }}"
                                                data-time-key="{{ $slot['key'] }}"
                                                data-display-time="{{ $slot['time'] }}"
                                                style="
                                                    --slot-bg: {{ $employeeStyle['bg'] }};
                                                    --slot-border: {{ $employeeStyle['border'] }};
                                                ">
                                                @foreach ($events->groupBy('booking_date') as $bookingDate => $datedEvents)
                                                    @php
                                                        $uniqueBookingCount = $datedEvents->pluck('booking_id')->filter()->unique()->count();
                                                    @endphp
                                                    @if ($uniqueBookingCount > 1)
                                                        @php
                                                            $collapseId = 'therapist_group_' . md5('salon_' . $bookingDate . '_' . $slot['key'] . '_' . $employee->id);
                                                            $firstGroupEvent = $datedEvents->first();
                                                        @endphp

                                                        <div class="booking-group-wrap" data-booking-date="{{ $bookingDate }}">
                                                            <div class="booking-card booking-group-card"
                                                                data-booking-date="{{ $bookingDate }}"
                                                                data-target="#{{ $collapseId }}">
                                                                data-categories-id="{{ $firstGroupEvent['categories_id'] ?? '' }}"
                                                                <div class="booking-group-summary-row">
                                                                    <div class="min-w-0">
                                                                        <div class="booking-group-header-line">
                                                                            <span class="booking-group-code">{{ $firstGroupEvent['booking_code'] ?? 'Booking' }}</span>
                                                                            <span class="booking-group-status {{ $bookingStatusClass($firstGroupEvent['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($firstGroupEvent['status_name'] ?? 'Booked') }}</span>
                                                                        </div>
                                                                        <span class="booking-group-client-name">{{ $firstGroupEvent['client_name'] ?? 'Client' }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="booking-group-footer" data-group-target="#{{ $collapseId }}">
                                                                <span class="booking-group-more-wrap">
                                                                    <span class="booking-group-booked-count">{{ max($uniqueBookingCount - 1, 0) }}</span>
                                                                    <button type="button"
                                                                            class="booking-group-more"
                                                                            data-toggle="collapse"
                                                                            data-target="#{{ $collapseId }}"
                                                                            aria-expanded="false"
                                                                            aria-controls="{{ $collapseId }}">More</button>
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <div class="collapse mt-50" id="{{ $collapseId }}">
                                                            @foreach ($datedEvents as $event)
                                                                <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                                    data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                                    data-booking-date="{{ $event['booking_date'] }}"
                                                                    data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                                    data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                                    data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                                    data-status-id="{{ $event['status_id'] ?? '' }}"
                                                                    data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                                    data-client-name="{{ $event['client_name'] ?? '' }}"
                                                                    data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                                    data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                                    data-service-name="{{ $event['service_name'] ?? '' }}"
                                                                    data-category-name="{{ $event['category_name'] ?? '' }}"
                                                                    data-categories-id="{{ $event['categories_id'] ?? '' }}"
                                                                    data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                                    data-display-time="{{ $event['display_time'] ?? '' }}"
                                                                    data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                                    data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                                    data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                                    data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                                    data-created-time="{{ $event['created_time'] ?? '' }}"
                                                                    data-remark="{{ $event['remark'] ?? '' }}">

                                                                    <div class="booking-card-header-line">
                                                                        <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                        <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                                    </div>
                                                                    <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                                    <div class="booking-card-meta">
                                                                        <span class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span>
                                                                    </div>
                                                                    <span class="booking-card-count-mode">
                                                                        <span class="booking-card-mode-right">{{ $bookingModeDisplay($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                                    </span>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                    @else

                                                        @foreach ($datedEvents as $event)
                                                            <div class="booking-card-wrap" data-booking-date="{{ $event['booking_date'] }}">
                                                            <div class="booking-card frontdesk-booking-card {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}"
                                                                data-booking-service-id="{{ $event['id'] ?? '' }}"
                                                                data-booking-date="{{ $event['booking_date'] }}"
                                                                data-booking-display-date="{{ $useEthiopianBookingCalendar ? ($event['booking_date_ethiopian'] ?? '') : ($event['booking_date'] ?? '') }}"
                                                                data-booking-id="{{ $event['booking_id'] ?? '' }}"
                                                                data-booking-code="{{ $event['booking_code'] ?? '' }}"
                                                                data-status-id="{{ $event['status_id'] ?? '' }}"
                                                                data-status-name="{{ $event['service_status_name'] ?? $event['status_name'] ?? 'Booked' }}"
                                                                data-client-name="{{ $event['client_name'] ?? '' }}"
                                                                data-client-phone="{{ $event['client_phone'] ?? '' }}"
                                                                data-booking-client-count="{{ $event['display_client_count'] ?? $event['booking_client_count'] ?? 1 }}"
                                                                data-service-name="{{ $event['service_name'] ?? '' }}"
                                                                data-category-name="{{ $event['category_name'] ?? '' }}"
                                                                data-categories-id="{{ $event['categories_id'] ?? '' }}"
                                                                data-therapist-name="{{ $event['therapist_name'] ?? '' }}"
                                                                data-display-time="{{ $event['display_time'] ?? '' }}"
                                                                data-selection-mode="{{ $event['selection_mode'] ?? '' }}"
                                                                data-booking-type="{{ $event['booking_type'] ?? '' }}"
                                                                data-booking-mode="{{ $event['booking_mode'] ?? '' }}"
                                                                data-direct-booking="{{ !empty($event['direct_booking']) ? 1 : 0 }}"
                                                                data-created-time="{{ $event['created_time'] ?? '' }}"
                                                                data-remark="{{ $event['remark'] ?? '' }}">

                                                                <div class="booking-card-header-line">
                                                                    <span class="booking-card-code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                                    <span class="booking-card-status {{ $bookingStatusClass($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}">{{ $bookingStatusDisplay($event['service_status_name'] ?? $event['status_name'] ?? 'Booked') }}</span>
                                                                </div>
                                                                <span class="booking-card-client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                                <div class="booking-card-meta">
                                                                    <span class="booking-card-phone">{{ $event['client_phone'] ?? 'No phone' }}</span>
                                                                </div>
                                                                <span class="booking-card-count-mode">
                                                                    <span class="booking-card-mode-right">{{ $bookingModeDisplay($event['booking_mode'] ?? '', $event['direct_booking'] ?? false) }}</span>
                                                                </span>
                                                            </div>
                                                            </div>
                                                        @endforeach

                                                    @endif
                                                @endforeach
                                            </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                        </div>
                    </div>

                    {{-- Off-screen (horizontal) booking scroll indicator for the Therapist tab's grid --}}
                    <div id="therapist_side_indicator" style="display:none">
                        <i class="fa-solid fa-chevron-right mr-50"></i>
                        <span id="therapist_side_count">0</span> booking<span id="therapist_side_plural">s</span> to the right
                    </div>

                </div>



            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="booking_info_modal" tabindex="-1" role="dialog" aria-labelledby="booking_info_title" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header booking-info-modal-header">
                <h4 class="modal-title font-weight-bold mb-0" id="booking_info_title">Booking Information</h4>
                <div class="booking-info-header-status d-flex align-items-center">
                    <h4 id="booking_info_status" class="font-weight-bold mb-0">???</h4>
                    <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-1">
                            <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                                 data-toggle="collapse"
                                 data-target="#DetailsCollapse_booking_info"
                                 aria-expanded="true"
                                 aria-controls="DetailsCollapse_booking_info">
                                <span>Basic Information</span>
                                <span id="bookingInfoAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                                    Collapse <i class="fas fa-minus-circle text-secondary"></i>
                                </span>
                            </div>
                            <div id="DetailsCollapse_booking_info" class="collapse show">
                                <div class="card-body">
                                    <div class="row mb-0">
                                        {{-- <div class="col-xl-4 col-lg-4 col-md-4 col-md-6 col-sm-12 col-12 "><strong>Booking Code:</strong> <span id="booking_info_code" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-xl-6 col-lg-6 col-md-6 col-md-6 col-sm-12 col-12 "><strong>Booking Date:</strong> <span id="booking_info_date" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-xl-4 col-lg-4 col-md-4 col-md-6 col-sm-12 col-12 "><strong>Booking Code:</strong> <span id="booking_info_code" class="text-secondary"></span></div> --}}
                                        <!-- Moved here from the per-service details table's own
                                             "Booked by" badge (is_marked_for_booking) — one client
                                             name for the whole booking is more useful up top than a
                                             badge buried in whichever row happens to be marked. -->
                                        <div class="col-xl-4 col-lg-4 col-md-4 col-md-6 col-sm-12 col-12 "><strong>Booked By:</strong> <span id="booking_info_client" class="text-secondary"></span></div>
                                        <div class="col-xl-4 col-lg-4 col-md-4 col-md-6 col-sm-12 col-12 "><strong>Booking Date:</strong> <span id="booking_info_date" class="text-secondary"></span></div>
                                        {{-- <div class="col-md-6"><strong>Service Time:</strong> <span id="booking_info_time" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-md-6"><strong>Category:</strong> <span id="booking_info_category" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-md-6"><strong>Service:</strong> <span id="booking_info_service" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-md-6"><strong>Therapist:</strong> <span id="booking_info_therapist" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-md-6"><strong>Booking Type:</strong> <span id="booking_info_type" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-md-6"><strong>Booking Mode:</strong> <span id="booking_info_mode" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-md-6"><strong>Selection:</strong> <span id="booking_info_selection" class="text-secondary"></span></div> --}}
                                        {{-- <div class="col-xl-6 col-lg-6 col-md-6 col-md-6 col-sm-12 col-12 "><strong>Remark:</strong> <span id="booking_info_remark" class="text-secondary"></span></div> --}}
                                        <div class="col-xl-4 col-lg-4 col-md-4 col-md-6 col-sm-12 col-12 "><strong>Remark:</strong> <span id="booking_info_remark" class="text-secondary"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-0">
                            <div class="card-header booking-info-details-header">
                                <ul class="nav nav-tabs booking-info-type-tabs mb-0" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active header-tab"
                                           id="booking-info-spa-tab"
                                           data-toggle="tab"
                                           href="#booking-info-spa-pane"
                                           role="tab"
                                           aria-controls="booking-info-spa-pane"
                                           aria-selected="true">
                                            <i class="fas fa-spa"></i>
                                            <span class="tab-text">Spa</span> <span class="booking-info-tab-count">(0)</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link header-tab"
                                           id="booking-info-salon-tab"
                                           data-toggle="tab"
                                           href="#booking-info-salon-pane"
                                           role="tab"
                                           aria-controls="booking-info-salon-pane"
                                           aria-selected="false">
                                            <i class="fas fa-cut"></i>
                                            <span class="tab-text">Salon</span> <span class="booking-info-tab-count">(0)</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="booking-info-tab-controls">
                                    <div id="booking-info-spa-panel" class="booking-info-ctrl-panel">
                                        {{-- <span class="booking-info-ctrl-item"><strong>Booking Type:</strong> <span id="booking_info_spa_type" class="text-secondary">—</span></span> --}}
                                        <span class="booking-info-ctrl-item"><strong>Booking:</strong> <span id="booking_info_spa_mode" class="text-secondary">—</span></span>
                                        <span class="booking-info-ctrl-item"><strong>Direct Check-in:</strong> <input type="checkbox" id="booking_info_spa_direct" class="booking-info-direct-check align-middle ml-1" disabled></span>
                                        <span class="booking-info-ctrl-item"><strong>Number of Clients:</strong> <span id="booking_info_spa_count" class="text-secondary">—</span></span>
                                    </div>
                                    <div id="booking-info-salon-panel" class="booking-info-ctrl-panel d-none">
                                        {{-- <span class="booking-info-ctrl-item"><strong>Booking Type:</strong> <span id="booking_info_salon_type" class="text-secondary">—</span></span> --}}
                                        <span class="booking-info-ctrl-item"><strong>Booking:</strong> <span id="booking_info_salon_mode" class="text-secondary">—</span></span>
                                        <span class="booking-info-ctrl-item"><strong>Direct Check-in:</strong> <input type="checkbox" id="booking_info_salon_direct" class="booking-info-direct-check align-middle ml-1" disabled></span>
                                        <span class="booking-info-ctrl-item"><strong>Number of Clients:</strong> <span id="booking_info_salon_count" class="text-secondary">—</span></span>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-info btn-sm" id="booking_confirm_action">
                                    <i class="fa-solid fa-circle-check mr-50"></i>Confirm Booking
                                </button>
                            </div>
                            <div class="card-body ">
                                <div class="tab-content p-0">
                                    <div class="tab-pane fade show active" id="booking-info-spa-pane" role="tabpanel" aria-labelledby="booking-info-spa-tab">
                                        <div class="table-responsive w-100">
                                            <table id="bookingInfoSpaDetailsTable" class="display table table-striped table-hover table-bordered booking-info-details-table mb-0" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Client Id</th>
                                                        <th>Client Name</th>
                                                        <th>Phone</th>
                                                        <th>Category</th>
                                                        <th>Service</th>
                                                        <th>Selection mode</th>
                                                        <th>Therapist</th>
                                                        <th>Booking Time</th>
                                                        <th>Check-In Time</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="booking_info_spa_details_body">
                                                    <tr>
                                                        <td class="text-center text-muted p-1">No spa details found.</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="booking-info-salon-pane" role="tabpanel" aria-labelledby="booking-info-salon-tab">
                                        <div class="table-responsive w-100">
                                            <table id="bookingInfoSalonDetailsTable" class="display table table-striped table-hover table-bordered booking-info-details-table mb-0" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Client Id</th>
                                                        <th>Client Name</th>
                                                        <th>Phone</th>
                                                        <th>Category</th>
                                                        <th>Service</th>
                                                        <th>Selection mode</th>
                                                        <th>Therapist</th>
                                                        <th>Booking Time</th>
                                                        <th>Check-In Time</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="booking_info_salon_details_body">
                                                    <tr>
                                                        <td class="text-center text-muted p-1">No salon details found.</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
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
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div id="bookingInfoActionsDropdownGroup" class="btn-group dropup mr-1">
                    <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item" id="booking_view_log_action">
                                <i class="fa-solid fa-history"></i> View User Log
                            </a>
                        </li>
                        <li><div class="dropdown-divider"></div></li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item" id="booking_edit_action">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item" id="booking_reschedule_action">
                                <i class="fa-solid fa-calendar-day"></i> Reschedule
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item" id="booking_check_in_action">
                                <i class="fa-solid fa-right-to-bracket"></i> Check In
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item text-danger" id="booking_cancel_action">
                                <i class="fa-solid fa-ban"></i> Cancel
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item" id="booking_undo_action">
                                <i class="fa-solid fa-rotate-left"></i> Undo
                            </a>
                        </li>
                    </ul>
                </div>
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-times mr-50"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Assignment Booking Information Modal — a dedicated copy for the
     Customer Assignment table's info icon, independent of the Frontdesk
     Booking Information modal above. Same look (shares its CSS via the
     bulk `#booking_info_modal` selectors),
     bulk `#assignment_booking_info_modal` selectors),
     but no Confirm Booking / Edit / Check In / Cancel / Undo — only
     View User Log, Reschedule, and Assign Therapist (per the row whose
     info icon opened it). -->
<div class="modal fade" id="assignment_booking_info_modal" tabindex="-1" role="dialog" aria-labelledby="assignment_booking_info_title" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header booking-info-modal-header">
                <h4 class="modal-title font-weight-bold mb-0" id="assignment_booking_info_title">Assinment Information</h4>
                <div class="booking-info-header-status d-flex align-items-center">
                    <h4 id="assignment_booking_info_code" class="font-weight-bold "></h4>
                    <h4 id="assignment_booking_info_status" class="font-weight-bold mb-0">???</h4>
                    <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-1">
                            <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                                 data-toggle="collapse"
                                 data-target="#AssignmentDetailsCollapse_booking_info"
                                 aria-expanded="true"
                                 aria-controls="AssignmentDetailsCollapse_booking_info">
                                <span>Basic Information</span>
                                <span id="assignmentBookingInfoAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                                    Collapse <i class="fas fa-minus-circle text-secondary"></i>
                                </span>
                            </div>
                            <div id="AssignmentDetailsCollapse_booking_info" class="collapse show">
                                <div class="card-body">
                                    <div class="assignment-basic-info-row">
                                        <div><strong>Booking Date:</strong> <span id="assignment_booking_info_date" class="assignment-basic-info-value text-secondary"></span></div>
                                        <div><strong>Service Date:</strong> <span id="assignment_booking_info_service_date" class="assignment-basic-info-value text-secondary"></span></div>
                                        <div><strong>Booked By:</strong> <span id="assignment_booking_info_booked_by" class="assignment-basic-info-value text-secondary"></span></div>
                                        <div><strong>Remark:</strong> <span id="assignment_booking_info_remark" class="assignment-basic-info-value text-secondary"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-0">
                            <div class="card-header booking-info-details-header d-flex align-items-center justify-content-between" hidden>
                                <span>Client Assignment <span id="assignment-booking-info-details-count" class="booking-info-tab-count">(0)</span></span>
                            </div>
                            <div class="card-body ">
                                <div class="table-responsive w-100">
                                    <table id="assignmentBookingInfoDetailsTable" class="display table table-striped table-hover table-bordered booking-info-details-table assignment-attendance-table mb-0" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Client</th>
                                                <th>ServiceType</th>
                                                <th>Booking Mode</th>
                                                <th>Service</th>
                                                <th>Selection Mode</th>
                                                <th>Therapist</th>
                                                <th>Booking Time</th>
                                                <th>Check-in Time</th>
                                                <th>Floor</th>
                                                <th>Room</th>
                                                <th>Start Time</th>
                                                <th>Finish Time</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="assignment_booking_info_details_body">
                                            <tr>
                                                <td class="text-center text-muted p-1">No client assignment details found.</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div id="assignmentBookingInfoActionsDropdownGroup" class="btn-group dropup mr-1">
                    <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item" id="assignment_booking_view_log_action">
                                <i class="fa-solid fa-history"></i> View User Log
                            </a>
                        </li>
                        <li><div class="dropdown-divider"></div></li>
                        <li>
                            <!-- Add Service now lives as its own button below
                                 the Assign modal's Therapist & Placement table
                                 (opened by Manage Assignment below), so it no
                                 longer needs a separate entry point here. -->
                            <a href="javascript:void(0)" class="dropdown-item" id="assignment_booking_assign_therapist_action">
                                <i class="fa-solid fa-user-plus"></i> Manage Assignment
                            </a>
                        </li>
                        <li><div class="dropdown-divider"></div></li>
                        <li>
                            <!-- One ticket per already-assigned service on
                                 this booking — hidden entirely (see
                                 syncAssignmentBookingInfoActions()) when
                                 nothing here has been assigned yet. -->
                            <a href="javascript:void(0)" class="dropdown-item" id="assignment_booking_print_action">
                                <i class="fa-solid fa-print"></i> Print
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Read by printAssignmentTickets() at print time — swaps
                     both the @page size and the ticket's own layout to
                     match (see assignmentTicketPageSizePresets), for
                     whichever of the Print action above or a per-row
                     Print icon in the table triggered it. Thermal 80mm
                     stays the default; nothing changes for anyone who
                     never touches this. -->
                <select id="assignment_ticket_paper_size" class="form-control form-control-sm mr-1" style="width: auto;" title="Paper size for Print" hidden>
                    <option value="thermal80" selected>Thermal (80mm)</option>
                    <option value="a5">A5</option>
                    <option value="a3">A3</option>
                </select>
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-times mr-50"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Print-only ticket area — hidden on screen, only shown by the
     @media print rule above (see printAssignmentTickets()/
     buildAssignmentTicketHtml() in the script below). Filled fresh right
     before window.print() is called, one .assignment-ticket-page per
     service, each a separate printed page. -->
<div id="assignmentTicketPrintArea"></div>

<!-- Material Issue Status Modal — its own standalone right-slide panel
     (assignment-material-issue-slide-modal below), not the shared
     .modal-slide-in/action_slide_modal drawer #action-log-universal-modal
     and friends use, so it can carry a Basic Information card and a real
     footer like the Assignment/Employee Information modals. Still
     read-only — approving/declining the auto-created stock request is
     exclusively a kiosk (PIN/signature) action. -->
<div class="modal fade assignment-material-issue-slide-modal" id="assignment_material_issue_modal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="assignment_material_issue_modal_title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header booking-info-modal-header">
                <h4 class="modal-title font-weight-bold mb-0" id="assignment_material_issue_modal_title">Treatment Package</h4>
                <div class="booking-info-header-status d-flex align-items-center">
                    <h4 id="assignment_material_issue_header_status" class="font-weight-bold mb-0"></h4>
                    <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div id="assignment_material_issue_none" class="text-muted" style="display:none;">
                    No treatment package items required for this service, or none are marked issuable.
                </div>
                <div id="assignment_material_issue_content" style="display:none;">
                    <div class="card booking-info-summary-card mb-1">
                        <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                             data-toggle="collapse"
                             data-target="#AssignmentMaterialIssueBasicInfoCollapse"
                             aria-expanded="true"
                             aria-controls="AssignmentMaterialIssueBasicInfoCollapse">
                            <span>Basic Information</span>
                            <span id="assignmentMaterialIssueBasicInfoToggle" class="text-uppercase font-weight-bold tab-text">
                                Collapse <i class="fas fa-minus-circle text-secondary"></i>
                            </span>
                        </div>
                        <div id="AssignmentMaterialIssueBasicInfoCollapse" class="collapse show">
                            <div class="card-body">
                                <!-- Block 1: Booking #, Client -->
                                <div class="row mb-1">
                                    <div class="col-md-6 col-12"><strong>Booking #:</strong> <span id="assignment_material_issue_booking_code" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12"><strong>Client:</strong> <span id="assignment_material_issue_client" class="text-secondary"></span></div>
                                </div>
                                <!-- Block 2: Category, Service, Floor, Room -->
                                <div class="row mb-1">
                                    <div class="col-md-6 col-12"><strong>Category:</strong> <span id="assignment_material_issue_category" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12"><strong>Service:</strong> <span id="assignment_material_issue_service" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12"><strong>Floor:</strong> <span id="assignment_material_issue_floor" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12"><strong>Room:</strong> <span id="assignment_material_issue_room" class="text-secondary"></span></div>
                                </div>
                                <!-- Block 3: Requested Date, Requested By, Issued By, Issued Date -->
                                <div class="row mb-0">
                                    <div class="col-md-6 col-12"><strong>Requested Date:</strong> <span id="assignment_material_issue_requested_at" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12"><strong>Requested By:</strong> <span id="assignment_material_issue_requested_by" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12" id="assignment_material_issue_issued_date_row" style="display:none;"><strong>Issued Date:</strong> <span id="assignment_material_issue_issued_date" class="text-secondary"></span></div>                                    
                                    <div class="col-md-6 col-12" id="assignment_material_issue_issuer_row" style="display:none;"><strong>Issued By:</strong> <span id="assignment_material_issue_issuer" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12" id="assignment_material_received_date_row" style="display:none;"><strong>Received Date:</strong> <span id="assignment_material_issue_received_date" class="text-secondary"></span></div>
                                    
                                    <div class="col-md-6 col-12" id="assignment_material_issue_receiver_row" style="display:none;"><strong>Received By:</strong> <span id="assignment_material_issue_receiver" class="text-secondary"></span></div>
                                    <div class="col-md-6 col-12" id="assignment_material_issue_received_qty_row" style="display:none;"><strong>Received Qty:</strong> <span id="assignment_material_issue_received_qty" class="text-secondary"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card booking-info-summary-card mb-0">
                        <div class="card-header booking-info-details-header">
                            <span>Items</span>
                        </div>
                        <div class="card-body">
                            <!-- Approved By/At and Received By/At are shown up in Basic
                                 Information now (Issued By/Date, Received By/Date) —
                                 kept here only for Rejected, which isn't shown anywhere
                                 else. -->
                            <div id="assignment_material_issue_rejected_block" style="display:none;">
                                <div class="mb-1"><strong>Reason:</strong> <span id="assignment_material_issue_rejected_reason" class="text-secondary"></span></div>
                                <div class="mb-1"><strong>Rejected At:</strong> <span id="assignment_material_issue_rejected_at" class="text-secondary"></span></div>
                                <hr>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mt-50 mb-0">
                                    <thead>
                                        <tr><th>Item</th><th>UOM</th><th>Requested Qty</th><th>Status</th></tr>
                                    </thead>
                                    <tbody id="assignment_material_issue_items_body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-end align-items-center">
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-times mr-50"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Therapist Timing Modal — a normal centered Bootstrap modal (not the
     universal .modal-slide-in drawer other modals on this page use), moved
     out of the inline Assignment tab layout so Client Assignment gets the
     full width and Therapist Timing is a click away instead of always
     taking space. modal-xl to comfortably fit its 7-column table. -->
<div class="modal fade" id="therapist_timing_modal" tabindex="-1" role="dialog" aria-labelledby="therapist_timing_modal_title" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header booking-info-modal-header">
                <h4 class="modal-title font-weight-bold mb-0" id="therapist_timing_modal_title">Therapist Timing</h4>
                <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs assignment-timing-subtabs mb-1" id="assignment_timing_subtabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="assignment-timing-spa-tab" data-toggle="tab" href="#assignment_timing_spa" role="tab" aria-controls="assignment_timing_spa" aria-selected="true">Spa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="assignment-timing-salon-tab" data-toggle="tab" href="#assignment_timing_salon" role="tab" aria-controls="assignment_timing_salon" aria-selected="false">Salon</a>
                    </li>
                </ul>
                <div class="assignment-toolbar d-flex align-items-center flex-wrap mb-1">
                    <input type="text" id="assignment_attendance_search"
                        class="form-control assignment-search-input" placeholder="Search...">
                    <div class="assignment-filter-group">
                        <div class="assignment-filter-item">
                            <select id="assignment_timing_filter_status"
                                    class="selectpicker assignment-timing-filter-select"
                                    data-style="btn btn-outline-secondary waves-effect"
                                    multiple
                                    data-live-search="true"
                                    data-actions-box="true"
                                    data-none-selected-text="Status"
                                    data-selected-text-format="count > 0"
                                    data-count-selected-text="Status ({0})">
                                <option value="request">Request</option>
                                <option value="assignment">Assignment</option>
                            </select>
                        </div>
                        <div class="assignment-filter-item">
                            <select id="assignment_timing_filter_punch_status"
                                    class="selectpicker assignment-timing-filter-select"
                                    data-style="btn btn-outline-secondary waves-effect"
                                    multiple
                                    data-live-search="true"
                                    data-actions-box="true"
                                    data-none-selected-text="Punch Status"
                                    data-selected-text-format="count > 0"
                                    data-count-selected-text="Punch Status ({0})">
                                <option value="punched_in">Punched In</option>
                                <option value="punched_out">Punched Out</option>
                                <option value="absent">Absent</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary assignment-filter-clear-btn" id="assignment_timing_filter_clear_btn" title="Clear filters">
                            <i class="fas fa-filter-circle-xmark"></i>
                        </button>
                    </div>
                    <div class="assignment-inline-nav" id="assignment_timing_nav">
                        <input type="text"
                            id="assignment_timing_date_eth_visible"
                            class="form-control frontdesk-booking-date-eth-visible {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}"
                            placeholder="DD/MM/YYYY" readonly style="cursor:pointer;background:#fff;">
                        <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}"
                            class="form-control booking-date-picker frontdesk-booking-date-picker">
                        <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-prev">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button type="button" class="btn btn-flat-secondary btn-icon p-0 booking-nav-btn frontdesk-booking-next">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-sm frontdesk-booking-today">Today</button>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="assignment_timing_spa" role="tabpanel" aria-labelledby="assignment-timing-spa-tab">
                        <div class="table-responsive">
                            <table id="assignmentAttendanceSpaTable" class="table table-sm table-bordered table-striped table-hover assignment-attendance-table mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Therapist</th>
                                        <th>Punch In</th>
                                        <th>Punch Out</th>
                                        <th>Status</th>
                                        <th class="text-center">Services</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="assignment_timing_salon" role="tabpanel" aria-labelledby="assignment-timing-salon-tab">
                        <div class="table-responsive">
                            <table id="assignmentAttendanceSalonTable" class="table table-sm table-bordered table-striped table-hover assignment-attendance-table mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Therapist</th>
                                        <th>Punch In</th>
                                        <th>Punch Out</th>
                                        <th>Status</th>
                                        <th class="text-center">Services</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-end align-items-center">
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-times mr-50"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Assignment Modal — same modal-xl + .booking-info-summary-card layout
     as the Assignment Information / Therapist Timing / Employee Information
     modals, with the Therapist/Floor/Room picker form as plain selects. -->
<div class="modal fade" id="assignment_therapist_modal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="assignment_therapist_modal_title" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header booking-info-modal-header">
                <h4 class="modal-title font-weight-bold mb-0" id="assignment_therapist_modal_title">Manage Assignment</h4>
                <div class="d-flex align-items-center">
                    <h4 id="assignment_therapist_modal_booking_code" class="font-weight-bold"></h4>
                    <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-1">
                            <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                                 data-toggle="collapse"
                                 data-target="#AssignmentTherapistDetailsCollapse_booking_info"
                                 aria-expanded="true"
                                 aria-controls="AssignmentTherapistDetailsCollapse_booking_info">
                                <span>Basic Information</span>
                                <span id="assignmentTherapistBookingInfoAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                                    Collapse <i class="fas fa-minus-circle text-secondary"></i>
                                </span>
                            </div>
                            <div id="AssignmentTherapistDetailsCollapse_booking_info" class="collapse show">
                                <div class="card-body">
                                    <!-- Booking # stays in the header span above (next to
                                         Close) and Status is hidden app-wide for now (see
                                         Assignment Information modal) — this card mirrors
                                         that modal's own Basic Information exactly:
                                         Booking Date / Service Date / Booked By / Remark,
                                         one row, evenly split, Remark truncated not wrapped. -->
                                    <div class="assignment-basic-info-row">
                                        <div><strong>Booking Date:</strong> <span id="assignment_therapist_info_date" class="assignment-basic-info-value text-secondary"></span></div>
                                        <div><strong>Service Date:</strong> <span id="assignment_therapist_info_service_date" class="assignment-basic-info-value text-secondary"></span></div>
                                        <div><strong>Booked By:</strong> <span id="assignment_therapist_info_booked_by" class="assignment-basic-info-value text-secondary"></span></div>
                                        <div><strong>Remark:</strong> <span id="assignment_therapist_info_remark" class="assignment-basic-info-value text-secondary"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-0">
                            <div class="card-header booking-info-details-header">
                                <span>Therapist &amp; Placement</span>
                            </div>
                            <div class="card-body assignment-table-wrapper">
                                <!-- One card per client/service in the booking that
                                     still needs a therapist (plus already-processed
                                     ones, read-only, so Start/Finish/Undo below have
                                     something to act on) — a stacked card per row
                                     instead of the old wide table (13+ columns, one
                                     of them frozen at the right edge), since this
                                     list only ever holds 1-3 items at a time.
                                     Populated by renderAssignmentTherapistItems(). A
                                     booking with two clients (or one client with two
                                     services) gets two cards here, each assigned
                                     independently and submitted together by "Assign". -->
                                <div id="assignment_therapist_items_container" class="assignment-therapist-cards"></div>
                                <div id="assignment_therapist_add_row_wrapper">
                                    <button type="button" class="btn btn-success btn-sm waves-effect waves-float waves-light" id="assignment_therapist_add_row_btn">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add Service
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-end align-items-center flex-wrap" style="gap: .5rem;">
                <!-- Undo Assignment / Start Service / Finish Service — plain
                     buttons, not an Actions dropdown menu (per client
                     request: no dropdowns on this modal; View User Log
                     removed, still available from the Assignment
                     Information modal underneath), grouped beside Assign
                     and Close rather than off on their own. Each operates
                     on whichever row is checked in the Therapist &
                     Placement table above (any state, not just pending
                     ones); a button not eligible for that row's state is
                     hidden rather than left to error out. None of the
                     three close this modal on success (see
                     runAssignmentTherapistBatchAction) — it stays open,
                     refreshed in place, so staff can keep working through
                     the rest of the table. -->
                <button type="button" class="btn btn-info waves-effect" id="assignment_therapist_start_service_action">
                    <i class="fa-solid fa-play mr-50"></i> Start Service
                </button>
                <button type="button" class="btn btn-info waves-effect" id="assignment_therapist_finish_service_action">
                    <i class="fa-solid fa-flag-checkered mr-50"></i> Finish Service
                </button>
                <button type="button" class="btn btn-info waves-effect" id="assignment_therapist_undo_assign_action">
                    <i class="fa-solid fa-rotate-left mr-50"></i> Undo
                </button>
                <button type="button" class="btn btn-info" id="assignment_therapist_confirm_btn">
                    <i class="fa-solid fa-user-check mr-50"></i> Assign
                </button>
                <!-- Whole-booking action (not per-row, unlike the three
                     above) — cancels every service on this booking at
                     once. Visibility toggled in openAssignTherapistPicker()
                     based on whether anything has started/finished yet. -->
                <button type="button" class="btn btn-info waves-effect" id="assignment_therapist_cancel_booking_action">
                    <i class="fa-solid fa-ban mr-50"></i> Cancel Service
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-times mr-50"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Employee Information Modal — reuses the same modal-xl +
     .booking-info-summary-card layout/styling as the Assignment/Frontdesk
     Booking Information modals, for the Therapist Timing table's info icon. -->
<div class="modal fade" id="employee_info_modal" tabindex="-1" role="dialog" aria-labelledby="employee_info_title" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header booking-info-modal-header">
                <h4 class="modal-title font-weight-bold mb-0" id="employee_info_title"> Therapist Assignment Information</h4>
                <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mt-0">
                    <div class="col-md-12">
                        <div class="card booking-info-summary-card mb-0">
                            <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                                 data-toggle="collapse"
                                 data-target="#EmployeeInfoDetailsCollapse"
                                 aria-expanded="true"
                                 aria-controls="EmployeeInfoDetailsCollapse">
                                <span>Assignment Details</span>
                                <span id="employeeInfoAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                                    Collapse <i class="fas fa-minus-circle text-secondary"></i>
                                </span>
                            </div>
                            <div id="EmployeeInfoDetailsCollapse" class="collapse show">
                                <div class="card-body">
                                    <div class="row mb-1">
                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12"><strong>Assigned Therapist:</strong> <span id="employee_info_therapist" class="text-secondary"></span></div>
                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12"><strong>Date:</strong> <span id="employee_info_date" class="text-secondary"></span></div>
                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12"><strong>Tasks:</strong> <span id="employee_info_task_count" class="text-secondary"></span></div>
                                    </div>
                                    <div class="table-responsive w-100">
                                        <table id="employeeInfoTasksTable" class="display table table-sm table-striped table-hover table-bordered booking-info-details-table mb-0" style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Booking Number</th>
                                                    <th>Client</th>
                                                    <th>Service Type</th>
                                                    <th>Booking Mode</th>
                                                    <th>Service</th>
                                                    <th>Selection Mode</th>
                                                    <th>Booking Time</th>
                                                    <th>Check-In Time</th>
                                                    <th>Floor</th>
                                                    <th>Room</th>
                                                    <th>Start Time</th>
                                                    <th>Finish Time</th>
                                                    <th>Ticket No</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="employee_info_tasks_body">
                                                <tr>
                                                    <td class="text-center text-muted p-1" colspan="16">No assignments found.</td>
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
            <div class="modal-footer d-flex justify-content-end align-items-center">
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-times mr-50"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
     aria-labelledby="confirmationModalLabel" aria-hidden="true" data-backdrop="static">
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
                <div class="form-group" id="booking_confirmation_method_box" style="display: none;">
                    <label class="font-weight-bold" for="booking_confirmation_method">Confirmation Method</label>
                    <select id="booking_confirmation_method" class="form-control">
                        <option value="">Select method</option>
                        <option value="in_person">In person</option>
                        <option value="phone">By phone</option>
                        <option value="sms">By SMS</option>
                    </select>
                    <small id="booking_confirmation_method-error" class="text-danger"></small>
                </div>
            </div>
            <div class="modal-footer">                
                <button type="button" class="btn btn-info" id="confirmButton">Confirm</button>
                <button type="button" class="btn btn-danger" id="cancelButton" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="bookingModalTitle">
                    {{-- <i class="fa-solid fa-calendar-plus mr-50"></i> --}}
                    <span id="bookingModalTitleText" class="font-weight-bold">Add Booking</span>
                </h5>

                <div class="d-flex align-items-center ml-auto">
                    <span id="bookingModalCodeBadge" class="text-secondary font-weight-bold mr-1 d-none"></span>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
            </div>

            <div class="modal-body">
                <form id="bookingForm">
                    @csrf

                    <input type="hidden" id="booking_id">

                    <!-- Booking Date -->
                    <div class="row">
                        <div class="col-md-4 col-lg-4">
                            <div class="form-group booking-eth-datepicker-wrapper">
                                <label>Booking Date ({{ $useEthiopianBookingCalendar ? 'Ethiopian' : 'Gregorian' }})</label>
                                <input type="text" id="booking_date_eth_visible" class="form-control {{ $useEthiopianBookingCalendar ? '' : 'd-none' }}" placeholder="DD/MM/YYYY" readonly style="cursor:pointer;background:#fff;">
                                <input type="{{ $useEthiopianBookingCalendar ? 'hidden' : 'date' }}" id="booking_date" class="{{ $useEthiopianBookingCalendar ? '' : 'form-control' }}">
                                <small class="text-danger d-block text-center fw-bold" id="booking_date-error"></small>
                                <div id="booking_eth_picker" class="booking-eth-calendar-popup">
                                    <div class="booking-eth-header">
                                        <button type="button" class="booking-eth-year-prev" title="Previous Year">&#171;</button>
                                        <div id="booking_eth_label_year" style="font-size:1.1rem;font-weight:600;text-align:center;"></div>
                                        <button type="button" class="booking-eth-year-next" title="Next Year">&#187;</button>
                                    </div>
                                    <div class="booking-eth-header">
                                        <button type="button" class="booking-eth-month-prev" title="Previous Month">&#10094;</button>
                                        <div id="booking_eth_label_month" style="font-size:1.1rem;font-weight:600;text-align:center;"></div>
                                        <button type="button" class="booking-eth-month-next" title="Next Month">&#10095;</button>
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
                                    <div id="booking_eth_grid" class="booking-eth-grid"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 col-lg-8 form-group">
                            <label>Remark</label>
                            <textarea id="booking_remark" class="form-control" rows="3" placeholder="Remark"></textarea>
                        </div>                        
                    </div>




                </form>
            </div>

            <div class="booking-modal-tab-row mx-1">
                <ul class="nav nav-tabs booking-modal-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="booking-spa-tab" data-toggle="tab" href="#booking-spa-pane" role="tab" aria-controls="booking-spa-pane" aria-selected="true">
                            <i class="fa-solid fa-spa mr-50"></i>
                            Spa <span class="booking-tab-count">(0)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="booking-salon-tab" data-toggle="tab" href="#booking-salon-pane" role="tab" aria-controls="booking-salon-pane" aria-selected="false">
                            <i class="fa-solid fa-scissors mr-50"></i>
                            Salon <span class="booking-tab-count">(0)</span>
                        </a>
                    </li>
                </ul>
                <div class="booking-modal-tab-controls">
                    <div id="booking-spa-controls" class="booking-tab-control-panel">
                        <div class="booking-table-controls">
                            <div class="booking-ctrl-item booking-ctrl-item-center">
                                <span class="booking-ctrl-label">Direct Check-in</span>
                                <div class="booking-radio-group d-flex align-items-center flex-wrap">
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold">
                                        <input type="checkbox" name="spa_direct_booking" value="direct">
                                        {{-- <span>Direct Check-in</span> --}}
                                    </label>
                                </div>
                            </div>
                            <div class="booking-ctrl-item" hidden>
                                <span class="booking-ctrl-label">Booking Type</span>
                                <div class="booking-radio-group d-flex align-items-center flex-wrap">
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold">
                                        <input type="radio" name="spa_booking_type" value="spa" checked>
                                        <span>Spa</span>
                                    </label>
                                </div>
                            </div>
                            <div class="booking-ctrl-item booking-ctrl-item-center">
                                <span class="booking-ctrl-label booking-mode-label">Booking Mode</span>
                                <div class="booking-radio-group booking-mode-radio-group d-flex align-items-center flex-wrap" data-booking-type="spa">
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold mr-1">
                                        <input type="radio" name="spa_booking_mode" value="walkin">
                                        <span><b>Walk-in </b></span>
                                    </label>
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold">
                                        <input type="radio" name="spa_booking_mode" value="phone">
                                        <span><b>Phone </b></span>
                                    </label>
                                </div>
                                <small class="text-danger font-weight-bold booking-mode-error"></small>
                            </div>
                            <div class="booking-ctrl-item">
                                <span class="booking-ctrl-label">No. of Clients</span>
                                <input type="number" id="spa_number_of_clients" class="form-control booking-number-of-clients" min="0" value="0" placeholder="0">
                                <small class="text-danger font-weight-bold booking-number-of-clients-error"></small>
                            </div>
                        </div>
                    </div>
                    <div id="booking-salon-controls" class="booking-tab-control-panel d-none">
                        <div class="booking-table-controls">
                            <div class="booking-ctrl-item booking-ctrl-item-center">
                                <span class="booking-ctrl-label">Direct Check-In</span>
                                <div class="booking-radio-group d-flex align-items-center flex-wrap">
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold">
                                        <input type="checkbox" name="salon_direct_booking" value="direct">
                                        {{-- <span>Direct Check-In</span> --}}
                                    </label>
                                </div>
                            </div>
                            <div class="booking-ctrl-item" hidden>
                                <span class="booking-ctrl-label">Booking Type</span>
                                <div class="booking-radio-group d-flex align-items-center flex-wrap">
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold">
                                        <input type="radio" name="salon_booking_type" value="salon" checked>
                                        <span>Salon</span>
                                    </label>
                                </div>
                            </div>
                            <div class="booking-ctrl-item booking-ctrl-item-center">
                                <span class="booking-ctrl-label booking-mode-label">Booking Mode</span>
                                <div class="booking-radio-group booking-mode-radio-group d-flex align-items-center flex-wrap" data-booking-type="salon">
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold mr-1">
                                        <input type="radio" name="salon_booking_mode" value="walkin">
                                        <span><b>Walk-in </b></span>
                                    </label>
                                    <label class="booking-radio-option d-inline-flex align-items-center mb-0 font-weight-bold">
                                        <input type="radio" name="salon_booking_mode" value="phone">
                                        <span><b>Phone </b></span>
                                    </label>
                                </div>
                                <small class="text-danger font-weight-bold booking-mode-error"></small>
                            </div>
                            <div class="booking-ctrl-item">
                                <span class="booking-ctrl-label">No. of Clients</span>
                                <input type="number" id="salon_number_of_clients" class="form-control booking-number-of-clients" min="0" value="0" placeholder="0">
                                <small class="text-danger font-weight-bold booking-number-of-clients-error"></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                        <div class="tab-content p-0">
              <div class="tab-pane fade show active" id="booking-spa-pane" role="tabpanel" aria-labelledby="booking-spa-tab">
              <div class="col-xl-12 col-lg-12 booking-table-panel px-2 pb-1">
                  <div class="table-responsive booking-table-scroll w-100">
                      <table id="spa_table_" class="mb-0 rtable" style="width: 100%">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Client <b style="color: red">*</b></th>
                                  <th>Category <b style="color: red">*</b></th>
                                  <th>Service </th>
                                  <th>Selection Mode </th>
                                  <th>Therapist </th>
                                  <th>Booking Time <b style="color: red">*</b></th>
                                  <th>Action</th>
                              </tr>
                          </thead>
                          <tbody class="booking-service-body">
                              <tr>
                                  <td style="font-weight:bold;width:3%;text-align:center;">1</td>
                                  <td class="booking-client-cell">
                                      <select name="booking_clients[]" class="form-control booking-search-select booking-client-select" data-placeholder="Select Client">
                                          <option value=""></option>
                                          @foreach(($clients ?? []) as $client)
                                              <option value="{{ $client->id }}"
                                                      data-client-id="{{ $client->MemberId ?? $client->id }}"
                                                      data-client-name="{{ $client->Name }}"
                                                      data-client-phone="{{ $client->phone ?? '' }}">
                                                  {{ $client->MemberId ?? $client->id }} - {{ $client->Name }}{{ !empty($client->phone) ? ' - ' . $client->phone : '' }}
                                              </option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-category-cell">
                                      <select name="booking_categories[]" class="form-control booking-search-select booking-category-select" data-placeholder="Select Category">
                                          <option value=""></option>
                                          @foreach(($catagories_spa ?? []) as $category)
                                              <option value="{{ $category->id }}">{{ $category->Name ?? $category->name }}</option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-service-cell">
                                      <select name="booking_services[]" class="form-control booking-search-select booking-service-select" data-placeholder="Select Service">
                                          <option value=""></option>
                                          @foreach(($servicesSpa ?? []) as $service)
                                              <option value="{{ $service->id }}" data-category-id="{{ $service->categories_id }}" data-duration="{{ $service->duration }}">
                                                  {{ $service->ServiceName }}@if(!empty($service->category_name)) - {{ $service->category_name }}@endif
                                              </option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-selection-cell">
                                      <select name="booking_selection_modes[]" class="form-control booking-search-select booking-selection-select" data-placeholder="Select Mode">
                                          <option value=""></option>
                                          <option value="request">Request</option>
                                          <option value="assignment" selected>Assignment</option>
                                      </select>
                                  </td>
                                  <td class="booking-therapist-cell">
                                      <select name="booking_therapists[]" class="form-control booking-search-select booking-therapist-select" data-placeholder="Select Therapist">
                                          <option value=""></option>
                                          @foreach(($employees ?? []) as $employee)
                                              <option value="{{ $employee->id }}" data-category-groups="{{ $employee->category_groups ?? '' }}">{{ $employee->fullname }}</option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-time-cell">
                                      <input type="text" name="booking_service_times[]" class="form-control booking-service-time-input flatpickr-time" data-flatpickr-source placeholder="Select time" autocomplete="off">
                                  </td>
                                  <td class="booking-action-cell text-center text-nowrap align-middle">
                                      <button type="button" class="btn btn-icon btn-flat-info btn-sm booking-add-child-service" title="Add service">
                                          <i class="fa fa-plus"></i>
                                      </button>
                                      <label class="booking-action-check d-inline-flex align-items-center mb-0 mr-50 small text-muted" title="Mark this client for booking">
                                          <input type="checkbox" class="booking-client-mark-check">
                                      </label>
                                      <label class="booking-action-check booking-without-service-option d-inline-flex align-items-center mb-0 mr-50 small text-muted" title="Book without service" hidden>
                                          <input type="checkbox" class="booking-without-service-check">
                                          <span>W/O</span>
                                      </label>
                                      <button type="button" class="btn btn-icon btn-flat-danger btn-sm booking-remove-row" title="Remove row">
                                          <i class="fa-regular fa-xmark"></i>
                                      </button>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                      <table style="width: 100%">
                          <tbody>
                              <tr>
                                  <td colspan="2">
                                      <button type="button" class="btn btn-success btn-sm waves-effect waves-float waves-light booking-add-row" data-target-table="#spa_table_">
                                          <i class="fa fa-plus" aria-hidden="true"></i> Add Client
                                      </button>
                                  </td>
                                  <td></td>
                              </tr>
                              <tr style="display: none" class="totalrownumber">
                                  <td style="text-align: right">
                                      <label strong="" style="font-size: 16px">No. of Items:</label>
                                  </td>
                                  <td style="text-align: right; width: 2%">
                                      <label class="booking-row-count" strong="" style="font-size: 16px; font-weight: bold">1</label>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
              </div>
              </div>

              <div class="tab-pane fade" id="booking-salon-pane" role="tabpanel" aria-labelledby="booking-salon-tab">
              <div class="col-xl-12 col-lg-12 booking-table-panel px-2 pb-1">
                  <div class="table-responsive booking-table-scroll w-100">
                      <table id="salone_table_" class="mb-0 rtable" style="width: 100%">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Client <b style="color: red">*</b></th>
                                  <th>Category <b style="color: red">*</b></th>
                                  <th>Service </th>
                                  <th>Selection Mode </th>
                                  <th>Therapist </th>
                                  <th>Booking Time <b style="color: red">*</b></th>
                                  <th>Action</th>
                              </tr>
                          </thead>
                          <tbody class="booking-service-body">
                              <tr>
                                  <td style="font-weight:bold;width:3%;text-align:center;">1</td>
                                  <td class="booking-client-cell">
                                      <select name="booking_clients[]" class="form-control booking-search-select booking-client-select" data-placeholder="Select Client">
                                          <option value=""></option>
                                          @foreach(($clients ?? []) as $client)
                                              <option value="{{ $client->id }}"
                                                      data-client-id="{{ $client->MemberId ?? $client->id }}"
                                                      data-client-name="{{ $client->Name }}"
                                                      data-client-phone="{{ $client->phone ?? '' }}">
                                                  {{ $client->MemberId ?? $client->id }} - {{ $client->Name }}{{ !empty($client->phone) ? ' - ' . $client->phone : '' }}
                                              </option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-category-cell">
                                      <select name="booking_categories[]" class="form-control booking-search-select booking-category-select" data-placeholder="Select Category">
                                          <option value=""></option>
                                          @foreach(($catagories_salon ?? []) as $category)
                                              <option value="{{ $category->id }}">{{ $category->Name ?? $category->name }}</option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-service-cell">
                                      <select name="booking_services[]" class="form-control booking-search-select booking-service-select" data-placeholder="Select Service">
                                          <option value=""></option>
                                          @foreach(($servicesSalon ?? []) as $service)
                                              <option value="{{ $service->id }}" data-category-id="{{ $service->categories_id }}" data-duration="{{ $service->duration }}">
                                                  {{ $service->ServiceName }}@if(!empty($service->category_name)) - {{ $service->category_name }}@endif
                                              </option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-selection-cell">
                                      <select name="booking_selection_modes[]" class="form-control booking-search-select booking-selection-select" data-placeholder="Select Mode">
                                          <option value=""></option>
                                          <option value="request">Request</option>
                                          <option value="assignment" selected>Assignment</option>
                                      </select>
                                  </td>
                                  <td class="booking-therapist-cell">
                                      <select name="booking_therapists[]" class="form-control booking-search-select booking-therapist-select" data-placeholder="Select Therapist">
                                          <option value=""></option>
                                          @foreach(($employees ?? []) as $employee)
                                              <option value="{{ $employee->id }}" data-category-groups="{{ $employee->category_groups ?? '' }}">{{ $employee->fullname }}</option>
                                          @endforeach
                                      </select>
                                  </td>
                                  <td class="booking-time-cell">
                                      <input type="text" name="booking_service_times[]" class="form-control booking-service-time-input flatpickr-time" data-flatpickr-source placeholder="Select time" autocomplete="off">
                                  </td>
                                  <td class="booking-action-cell text-center text-nowrap align-middle">
                                      <button type="button" class="btn btn-icon btn-flat-info btn-sm booking-add-child-service" title="Add service">
                                          <i class="fa fa-plus"></i>
                                      </button>
                                    <label class="booking-action-check d-inline-flex align-items-center mb-0 mr-50 small text-muted" title="Mark this client for booking">
                                          <input type="checkbox" class="booking-client-mark-check">
                                      </label>
                                      <label class="booking-action-check booking-without-service-option d-inline-flex align-items-center mb-0 mr-50 small text-muted" title="Book without service" hidden >
                                          <input type="checkbox" class="booking-without-service-check">
                                          <span>W/O</span>
                                      </label>
                                      <button type="button" class="btn btn-icon btn-flat-danger btn-sm booking-remove-row" title="Remove row">
                                          <i class="fa-regular fa-xmark"></i>
                                      </button>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                      <table style="width: 100%">
                          <tbody>
                              <tr>
                                  <td colspan="2">
                                      <button type="button" class="btn btn-success btn-sm waves-effect waves-float waves-light booking-add-row" data-target-table="#salone_table_">
                                          <i class="fa fa-plus" aria-hidden="true"></i> Add Client
                                      </button>
                                  </td>
                                  <td></td>
                              </tr>
                              <tr style="display: none" class="totalrownumber">
                                  <td style="text-align: right">
                                      <label strong="" style="font-size: 16px">No. of Items:</label>
                                  </td>
                                  <td style="text-align: right; width: 2%">
                                      <label class="booking-row-count" strong="" style="font-size: 16px; font-weight: bold">1</label>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
              </div>
              </div>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-info" id="saveBookingBtn">
                    <span id="saveBookingBtnText">Save</span>
                </button>

                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<form id="frm_client">
  @csrf
  <div class="modal fade" id="clientaddmoal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitleNew" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="add_clien_modal_title">Add Client</h5>
                  <div class="row">
                      <div style="text-align: right;" id="statusdisplay_add"></div>

                      <div id="info_add_client" class="pt-html-label mr-2">
                        <span class="edit-client-id-label">Client ID:</span>
                        <b id="client_id_add"></b>
                        <span class="edit-client-mobile-sep"> , </span>
                        <br class="edit-client-status-break">
                        <span class="edit-client-status-label">Client Status:</span>
                        <b><span class="text-secondary" id="client_status_add"></span></b>
                      </div>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
              </div>
              <div class="modal-body scroll scrdiv">
                  <div class="row">
                      <!-- Left Side (Basic, Address, Other, Medical) -->
                      <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                          <!-- Basic Information -->
                          <fieldset class="fset">
                              <legend>Basic Information</legend>
                              <div class="form-row">
                                <div class="custom-control custom-checkbox custom-control-inline employee-check-row">
                                  <input class="form-check-input me-2" type="checkbox" id="isEmployee" name="is_employee">
                                  <label class="form-check-label fw-bold mb-0" for="isEmployee">Is an employee</label>
                                </div>
                                <div class="form-group col-8" id="search_box"  style="display: none">
                                  <div class="form-row">
                                    <div class="form-group col-6">
                                      <select class="form-select select2" id="users" name="users" disabled>
                                        <option selected value="">Select One</option>
                                        @foreach ($users as $user)
                                          <option value="{{ $user->id }}">{{ $user->username }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                  </div>

                                </div>
                              </div>


                              <div class="row">
                                  <div class="col-xl-2 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label  for="title">Title
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="title" name="title">
                                        <option selected value="">Select One</option>

                                        <option value="Mr">Mr</option>
                                        <option value="Ms">Ms</option>
                                        <option value="Mrs">Mrs</option>
                                        <option value="Dr">Dr</option>
                                        <option value="Prof.">Prof.</option>
                                        <option value="Amb">Amb</option>
                                        <option value="General">General</option>
                                        <option value="Brigadier">Brigadier</option>
                                        <option value="Major">Major</option>
                                        <option value="Colonel">Colonel</option>
                                        <option value="Captain">Captain</option>
                                      </select>
                                      @error('title') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="first_name">First Name
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <input type="text" class="form-control" id="first_name" name="first_name" >
                                      @error('first_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="middle_name">Middle Name
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <input type="text" class="form-control" id="middle_name" name="middle_name" >
                                      @error('middle_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-2 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="last_name">Last Name</label>
                                      <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}">
                                      @error('last_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-2 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="gender">Gender
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <select class="form-select select2" id="gender" name="gender">
                                          <option selected value="">Select One</option>
                                          <option value="Male">Male</option>
                                          <option value="Female">Female</option>
                                      </select>
                                      @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="dob">Date of Birth
                                        {{-- <span class="text_denger_custom">*</span> --}}
                                      </label>

                                      <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}">
                                      @error('dob') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>


                                  <div class="col-xl-2 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="age">Age
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <input type="text" class="form-control" id="age" name="age" value="{{ old('age') }}" placeholder="e.g., 30">
                                      @error('age') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="nationality">Nationality
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="nationality" name="nationality">
                                          <option selected value="">Select One</option>
                                         @foreach ($countries as $item)
                                          <option value="{{ $item->id }}"
                                              {{ $item->name === 'Ethiopia' || $item->id === 59 ? 'selected' : '' }}>
                                              {{ $item->name }}
                                          </option>
                                        @endforeach
                                      </select>
                                      @error('nationality') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-2 col-lg-6 col-md-12 col-sm-6 col-6">
                                    <label class="form-label" for="blood_type">Blood Type
                                      <span class="text_denger_custom">*</span>
                                    </label>
                                    <select class="form-select select2" id="blood_type" name="blood_type">
                                        <option selected value="">Select One</option>
                                        <option value="A+">A</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="Unknown">Unknown</option>
                                    </select>
                                    @error('blood_type') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6" hidden>
                                    <label class="form-label" for="registration_date">Registration Date</label>
                                    <span class="text_denger_custom">*</span>
                                    <input type="date" class="form-control" id="registration_date" name="registration_date"
                                         value="{{ old('registration_date', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                                          {{-- min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" --}}
                                          max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                                    @error('registration_date') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6" hidden>
                                      <label class="form-label" for="tin">TIN</label>
                                      <input type="text" class="form-control" id="tin" name="tin" value="{{ old('tin') }}" placeholder="e.g., 1234567890">
                                      @error('tin') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-xl-2 col-lg-6 col-md-12 col-sm-6 col-6">
                                      <label class="form-label" for="status">Status
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <select class="form-select select2" id="status" name="status">
                                          {{-- <option selected disabled value="">Select One</option> --}}
                                          <option value="Active" selected>Active</option>
                                          <option value="Inactive">Inactive</option>
                                      </select>
                                      @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>

                          <!-- Address Information -->
                          <fieldset class="fset mt-2">
                              <legend>Address Information</legend>
                              <div class="row">
                                    {{-- <div class="col-md-4">
                                      <label class="form-label" for="primary_phone">Primary Phone Number
                                          <span class="text_denger_custom">*</span>
                                      </label>
                                      <input type="tel" class="form-control phone-input" id="primary_phone" name="primary_phone"
                                            value="{{ old('primary_phone') }}"
                                            placeholder="+251-911-11-11-11"

                                            pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">
                                      <small class="form-text text-muted">Format: +251-XXX-XX-XX-XX</small>
                                      @error('primary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-md-4">
                                      <label class="form-label" for="secondary_phone">Secondary/Family Phone Number</label>
                                      <input type="tel" class="form-control phone-input" id="secondary_phone" name="secondary_phone"
                                            value="{{ old('secondary_phone') }}"
                                            placeholder="+251-911-11-11-11"
                                            pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">
                                      <small class="form-text text-muted">Format: +251-XXX-XX-XX-XX</small>
                                      @error('secondary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div> --}}
                                  <div class="col-xl-3 col-lg-6 col-md-12 col-sm-6 col-6">
                                    <label class="form-label phone-label-fix primary-phone-label" for="primary_phone" data-label-title="Primary Phone Number">
                                      <span class="phone-label-text">
                                        <span class="label-full">Primary Phone Number</span>
                                        <span class="label-short">Primary Phone</span>
                                        <span class="text_denger_custom">*</span>
                                      </span>
                                      <span class="ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Required if secondary phone is empty. Format must be +251-911-11-11-11.">
                                        <i class="fas fa-circle-question text-secondary" style="font-size: 0.9rem; cursor: help;"></i>
                                      </span>
                                    </label>

                                    <input type="tel" class="form-control phone-input"
                                          id="primary_phone"
                                          name="primary_phone"
                                          value="{{ old('primary_phone') }}"
                                          placeholder="+251-911-11-11-11"
                                          pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">

                                    <small class="form-text text-muted format-hint" hidden>Format: +251-XXX-XX-XX-XX</small>
                                    @error('primary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6">
                                    <label class="form-label secondary-phone-label phone-label-fix" for="secondary_phone" data-label-title="Secondary/Family Phone Number">
                                      <span class="phone-label-text">
                                        <span class="label-full">Secondary/Family Phone Number</span>
                                        <span class="label-short">Secondary Phone</span>
                                      </span>
                                      <span class="ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Optional. Must differ from primary phone. Format: +251-911-11-11-11.">
                                        <i class="fas fa-circle-question text-secondary" style="font-size: 0.9rem; cursor: help;"></i>
                                      </span>
                                    </label>

                                    <input type="tel" class="form-control phone-input"
                                          id="secondary_phone"
                                          name="secondary_phone"
                                          value="{{ old('secondary_phone') }}"
                                          placeholder="+251-911-11-11-11"
                                          pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">

                                    <small class="form-text text-muted format-hint" hidden>Format: +251-XXX-XX-XX-XX</small>
                                    @error('secondary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>


                                  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="email">Email</label>
                                      <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email') }}"
                                            placeholder="email@domain.com"
                                            pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                                      <small class="form-text text-muted format-hint" hidden>Format: user@domain.com</small>
                                      @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>



                                  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="country">Country
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="country" name="country">
                                        <option disabled value="">Select One</option>
                                        @foreach ($countries as $item)
                                          <option value="{{ $item->id }}"
                                              {{ $item->name === 'Ethiopia' || $item->id === 59 ? 'selected' : '' }}>
                                              {{ $item->name }}
                                          </option>
                                        @endforeach

                                    </select>
                                      @error('country') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="region_city">Region/City
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="region_city" name="region_city"   onchange="fetchSubcities()" >
                                          <option selected value="">Select One</option>
                                          @foreach ($regions as $region)
                                          <option value="{{ $region->id }}">{{ $region->city_name }}</option>
                                          @endforeach
                                      </select>
                                      @error('region_city') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="zone_subcity">Zone/Subcity
                                        <span class="text_denger_custom">*</span>

                                      </label>
                                      <div >
                                        <select class="form-select select2 flex-grow-1" id="zone_subcity" name="zone_subcity">
                                          <option selected value="">Select One</option>
                                        </select>

                                        <!-- Spinner (initially hidden) -->
                                        <div id="zone_loader" class="ms-2" style="display: none;">
                                          <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                          </div>
                                        </div>
                                      </div>
                                      @error('zone_subcity') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="kebele">Kebele</label>
                                      <input type="text" class="form-control" id="kebele" name="kebele" value="{{ old('kebele') }}" placeholder="e.g., 01">
                                      @error('kebele') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="house_number">House Number</label>
                                      <input type="text" class="form-control" id="house_number" name="house_number" value="{{ old('house_number') }}" placeholder="e.g., 0032">
                                      @error('house_number') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="street_address">Street Address</label>
                                      <textarea class="form-control" id="street_address" name="street_address" rows="1" placeholder="e.g., abebe bikila st.">{{ old('street_address') }}</textarea>
                                      @error('street_address') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>
                          <!-- Profile Photo and Identification Document -->
                    
                          <!-- Medical Information -->
                          <fieldset class="fset mt-2">
                            <legend>Medical Information</legend>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 co-12">
                                <textarea class="form-control" rows="2" id="medical_info" name="medical_info" placeholder="Enter medical information in detail here">{{ old('medical_info') }}</textarea>
                                @error('medical_info') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </fieldset>


                      </div>

                      <!-- Right Side (Emergency Contact, Profile Photo, Identification Document) -->
                      <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                          <!-- Other Information -->
                          <fieldset class="fset">
                              <legend>Other Information</legend>
                              <div class="row">
                                  <div class="col-xl-4 col-lg-12 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="occupation">Occupation
                                        {{-- <span class="text_denger_custom">*</span> --}}
                                      </label>
                                      <select class="form-select select2" id="occupation" name="occupation">
                                          <option selected value="">Select One</option>
                                          <option value="Employed">Employed</option>
                                          <option value="Self-employed">Self-employed</option>
                                          <option value="Student">Student</option>
                                          <option value="Others">Others</option>
                                          <option value="Unknown">Unknown</option>
                                      </select>
                                      @error('occupation') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-4 col-lg-12 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="marital_status">Marital Status
                                        {{-- <span class="text_denger_custom">*</span> --}}
                                      </label>
                                      <select class="form-select select2" id="marital_status" name="marital_status">
                                          <option selected value="">Select One</option>
                                          <option value="Single">Single</option>
                                          <option value="Married">Married</option>
                                          <option value="Divorced">Divorced</option>
                                          <option value="Widowed">Widowed</option>
                                          <option value="Unknown">Unknown</option>

                                      </select>
                                      @error('marital_status') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-4 col-lg-12 col-md-6 col-sm-6 col-6">
                                      <label class="form-label" for="religion">Religion</label>
                                      <select class="form-select select2" id="religion" name="religion">
                                          <option value=""></option>
                                          <option value="Orthodox">Orthodox</option>
                                          <option value="Muslim">Muslim</option>
                                          <option value="Protestant">Protestant</option>
                                          <option value="Catholic">Catholic</option>
                                          <option value="Unspecified">Unspecified</option>
                                      </select>
                                      @error('religion') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>                        
                          <!-- Emergency Contact Information -->
                          <fieldset class="fset mt-2">
                              <legend>Emergency Contact Information</legend>
                              <div class="row">
                                  <div class="col-xl-6 col-lg-12 col-md-6 col-sm-12 col-6">
                                      <label class="form-label" for="emergency_name">Full Name</label>
                                      <input type="text" class="form-control" id="emergency_name" name="emergency_name" value="{{ old('emergency_name') }}" placeholder="e.g., John Doe">
                                      @error('emergency_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-6 col-lg-12 col-md-6 col-sm-12 col-6">
                                      <label class="form-label" for="emergency_phone">Phone Number</label>
                                      <input type="number" class="form-control" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}" placeholder="e.g., +251-911-12-1314">
                                      @error('emergency_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-12 col-lg-12 col-md-6 com-sm-12 col-12">
                                      <label class="form-label" for="emergency_street_address">Street Address</label>
                                      <textarea class="form-control" id="emergency_street_address" name="emergency_street_address" rows="1" placeholder="e.g., abebe bikila st.">{{ old('emergency_street_address') }}</textarea>
                                      @error('emergency_street_address') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>




                          <fieldset class="fset mt-2 file-uploads-fieldset">
                            <legend>File Uploads</legend>

                                    <div class="row">
                                        <!-- Profile Photo -->
                                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-6">
                                            <label class="form-label" for="profile_photo_input">Profile Photo</label>
                                            <div class="input-group">
                                                <!-- File name -->
                                                <input type="text" class="form-control" placeholder="No file chosen" id="profile_photo_text" readonly>

                                                <!-- Upload button -->
                                                <label class="input-group-text btn btn-info mb-0" for="profile_photo_input" title="Upload">
                                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                                    <input type="file" class="form-control d-none" name="profile_photo" id="profile_photo_input" accept="image/*"
                                                          onchange="document.getElementById('profile_photo_text').value = this.files[0]?.name || ''; if (this.files[0]) { document.getElementById('profile_photo_preview').src = URL.createObjectURL(this.files[0]); syncRemoveButtonVisibility('profile_photo_preview'); }">
                                                </label>

                                                <!-- Camera button (only for photo) -->
                                                <button type="button" class="btn btn-secondary"
                                                        onclick="startWebcam();"
                                                        data-toggle="modal" data-target="#photoCaptureModal"
                                                        title="Take a photo">
                                                    <i class="fa fa-camera"></i>
                                                </button>
                                            </div>

                                            @error('profile_photo') <div class="text-danger">{{ $message }}</div> @enderror

                                            <!-- Preview + Remove -->
                                            <div class="pl-3 image-preview-wrapper mt-2 position-relative d-inline-block">
                                                <img src="{{ old('profile_photo_preview', 'image/spa_placeholder_photo.png') }}"
                                                    alt="Profile Photo"
                                                    id="profile_photo_preview"
                                                    class="img-thumbnail clickable-image_client_form"
                                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">

                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle remove-image-btn" title="Remove"
                                                        onclick="removeImage('profile_photo_preview', 'profile_photo_input', 'profile_photo_text', 'image/spa_placeholder_photo.png')"
                                                        style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; padding: 0;">
                                                    &times;
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Identification Document -->
                                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-6">
                                            <label class="form-label" for="id_doc_input">Identification Document</label>
                                            <div class="input-group">
                                                <!-- File name -->
                                                <input type="text" class="form-control" placeholder="No file chosen" id="id_doc_text" readonly>

                                                <!-- Upload button -->
                                                <label class="input-group-text btn btn-info mb-0" for="id_doc_input" title="Upload">
                                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                                    <input type="file" class="form-control d-none" name="identification_document" id="id_doc_input" accept="image/*,.pdf,.doc,.docx"
                                                          onchange="document.getElementById('id_doc_text').value = this.files[0]?.name || ''; if (this.files[0]) { document.getElementById('id_doc_preview').src = URL.createObjectURL(this.files[0]); syncRemoveButtonVisibility('id_doc_preview'); }">
                                                </label>
                                            </div>

                                            @error('identification_document') <div class="text-danger">{{ $message }}</div> @enderror

                                            <!-- Preview + Remove -->
                                            <div class="pl-3 image-preview-wrapper mt-2 position-relative d-inline-block">
                                                <img src="{{ old('id_doc_preview', 'image/identificaon_documnet_placeholder.png') }}"
                                                    alt="ID Document"
                                                    id="id_doc_preview"
                                                    class="img-thumbnail clickable-image_client_form"
                                                    style="width: 100px; height: 100px; object-fit: cover;">

                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle remove-image-btn" title="Remove"
                                                        onclick="removeImage('id_doc_preview', 'id_doc_input', 'id_doc_text', 'image/identificaon_documnet_placeholder.png')"
                                                        style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; padding: 0;">
                                                    &times;
                                                </button>
                                            </div>
                                        </div>
                                    </div>


                          </fieldset>                              
                      </div>
                  </div>
                  
              </div>
              <div class="modal-footer">
                  <input type="hidden" name="client_id" id="client_id" value="">
                  @canany(['Client-Add', 'Client-Edit'])
                    <button type="submit" class="btn btn-info" id="submit_client"><!-- <i class="fas fa-plus"></i> --> Save</button>
                  @endcanany
                  <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger"> <i class="fa-regular fa-xmark"></i> Close</button>
              </div>
          </div>
      </div>
  </div>
</form>

<div class="modal fade" id="photoCaptureModal" tabindex="-1" role="dialog" aria-labelledby="photoCaptureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoCaptureModalLabel">Take a Photo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <video id="video" width="100%" height="400" autoplay></video>
                <canvas id="canvas" width="640" height="480" style="display: none;"></canvas>
                <div class="mt-3 text-center">
                    <button type="button" class="btn btn-primary" onclick="capturePhoto()">Capture Photo</button>
                    <button type="button" class="btn btn-secondary ml-2" onclick="stopWebcam()">Stop</button>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layout.universal-component')

@endsection

@section('scripts')
    {{-- <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.21/index.global.min.js"></script> --}}

    <script>
        let bookingCalendar = null;
        const useEthiopianBookingCalendar = @json($useEthiopianBookingCalendar);
        const preventPastTimesEnabled = @json($bookingTimeSetting->prevent_past_times_enabled ?? true);
        // Spa Settings > Booking tab's own Time Format ('12h'/'24h'/'ethiopian')
        // — the Assign modal's Start Time picker follows it instead of a
        // hardcoded format. 'ethiopian' isn't a display format flatpickr
        // itself understands (it's a whole separate raw-time-entry
        // conversion elsewhere in Spa Settings), so it falls back to 24h
        // here rather than silently mis-rendering.
        const bookingTimeFormat = @json($bookingTimeSetting->time_format ?? '12h');
        const bookingConfirmationMethodRequired = @json($bookingTimeSetting->confirmation_method_required ?? true);
        const bookingDisplayTimezone = @json(config('app.display_timezone', 'Africa/Addis_Ababa'));
        // Same therapist-double-booking gap assignTherapistToBookingService()
        // enforces server-side — read from Booking Time Setting's own
        // interval (segment_minutes) instead of a hardcoded 30, so this
        // client-side pre-check (batchConflict below) actually matches
        // whatever the admin configured, not a stale fixed number.
        const assignmentGapMinutes = @json((int) ($bookingTimeSetting->service_gap_minutes ?? 30));
        // Mirrors the same setting assignmentAvailableTherapists() reads
        // server-side — only used here to pick which "nobody available"
        // message actually fits (see the therapist-loader's own comment
        // below), the real gating already happened server-side.
        const requirePunchInTherapist = @json((bool) ($bookingTimeSetting->require_punch_in_therapist ?? true));
        // Every-minute (not the booking form's coarser segment_minutes)
        // slot list for the Assign modal's Start Time picker — exported
        // here since the Assign modal's rows are built client-side, after
        // page load, not from a Blade loop directive.
        const assignmentStartTimeSlots = @json($timelineMinutes ?? []);
        // A new row's own Category select is built client-side, not from a
        // Blade loop directive — its Therapist select is loaded per-category
        // instead (loadAssignmentTherapistOptionsByCategoryInto(), fed by
        // assignmentAvailableTherapists()'s own category_id/booking_type/
        // date fallback — same idea as Room's category_id fallback), so
        // it's punched-in/skill-filtered just like every other row's.
        const assignmentAllCategories = @json($assignmentAllCategories ?? []);

        function setBookingModalMode(mode, bookingCode = '', statusName = '') {
            const isEdit = mode === 'edit' || mode === 'checkin';
            const isCheckIn = mode === 'checkin';
            const headerInfo = [bookingCode, statusName].filter(Boolean).join(', ');

            $('#bookingModalTitleText').text(isCheckIn ? 'Check In Booking' : (isEdit ? 'Edit Booking' : 'Add Booking'));

            // Colour the status portion of the header to match the frontdesk
            // status-card colours (.booking-card-status.<status>).
            const statusColorMap = {
                'booked': '#6c757d',
                'confirmed': '#FFC107',
                'checked in': '#6F42C1',
                'checked-in': '#6F42C1',
                'checked out': '#6C757D',
                'closed': '#6C757D',
                'cancelled': '#DC3545'
            };
            const statusColor = statusColorMap[String(statusName || '').trim().toLowerCase()] || '#6c757d';
            const codePart = bookingCode ? `<span class="font-weight-bold" style="color:${statusColor}">${bookingCode}</span>` : '';
            const statusPart = statusName ? `<span class="font-weight-bold" style="color:${statusColor}">${statusName}</span>` : '';
            $('#bookingModalCodeBadge')
                .toggleClass('d-none', !isEdit || !headerInfo)
                .html(isEdit ? [codePart, statusPart].filter(Boolean).join(', ') : '');
            $('#bookingModalTitle i')
                .toggleClass('fa-calendar-plus', !isEdit)
                .toggleClass('fa-pen-to-square', isEdit);
            $('#saveBookingBtnText').text(isCheckIn ? 'Check in' : (isEdit ? 'Update' : 'Save'));
        }

        function clearBookingForm() {
            setBookingModalMode('add');
            $('#booking_id').val('');
            $('#booking_title').val('');
            $('#booking_start').val('');
            $('#booking_end').val('');
            $('#booking_remark').val('');

            $('#booking_title-error').text('');
            $('#booking_start-error').text('');
            $('#booking_end-error').text('');
        }

        function formatDateTimeLocal(date) {
            const pad = n => String(n).padStart(2, '0');

            return date.getFullYear() +
                '-' + pad(date.getMonth() + 1) +
                '-' + pad(date.getDate()) +
                'T' + pad(date.getHours()) +
                ':' + pad(date.getMinutes());
        }
        let bookingServiceOptionsTemplate = null;
        // The .booking-client-select row whose "Register Client" button opened the
        // Add Client modal — used to auto-select the newly registered client back
        // into that same row once the save succeeds.
        let bookingClientRegisterContext = null;

        function getBookingServiceOptionsTemplate() {
            if (!bookingServiceOptionsTemplate) {
                bookingServiceOptionsTemplate = $('.booking-service-select').first().find('option').clone();
            }

            return bookingServiceOptionsTemplate.clone();
        }

        function filterBookingServicesByCategory($row, preselectedServiceId = null) {
            const categoryId = String($row.find('.booking-category-select').val() || '');
            const $serviceSelect = $row.find('.booking-service-select');

            if (!$serviceSelect.length) {
                return;
            }

            if ($serviceSelect.data('select2')) {
                $serviceSelect.select2('destroy');
            }

            $serviceSelect.empty().append('<option value=""></option>').val('');

            if (!categoryId) {
                updateBookingRowDependencies($row);
                initBookingModalSelects();
                return;
            }

            $serviceSelect.data('loading', true).prop('disabled', true);
            initBookingModalSelects();

            $.ajax({
                url: "{{ url('/booking/services-by-category') }}/" + encodeURIComponent(categoryId),
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    if ($serviceSelect.data('select2')) {
                        $serviceSelect.select2('destroy');
                    }

                    $serviceSelect.empty().append('<option value=""></option>');

                    (response.services || []).forEach(function (service) {
                        $serviceSelect.append(
                            $('<option>', {
                                value: service.id,
                                text: service.ServiceName
                            })
                            .attr('data-category-id', service.categories_id)
                            .attr('data-duration', service.duration || '')
                        );
                    });

                    const preselected = preselectedServiceId === null || preselectedServiceId === undefined
                        ? ''
                        : String(preselectedServiceId);

                    if (preselected && $serviceSelect.find('option[value="' + preselected + '"]').length) {
                        $serviceSelect.val(preselected);
                    } else {
                        $serviceSelect.val('');
                    }

                    $serviceSelect.data('loading', false).prop('disabled', false);
                    updateBookingRowDependencies($row);
                    initBookingModalSelects();
                },
                error: function () {
                    $serviceSelect.data('loading', false).prop('disabled', false);
                    updateBookingRowDependencies($row);
                    initBookingModalSelects();

                    if (typeof toastr !== 'undefined') {
                        toastr.error('Unable to fetch services for this category');
                    }
                }
            });
        }

        function resetBookingSelect($select) {
            if (!$select.length) {
                return;
            }

            const fp = $select[0] && $select[0]._flatpickr;
            if (fp) {
                fp.clear(false);
                return;
            }

            $select.val('');

            if ($select.data('select2')) {
                $select.trigger('change.select2');
            }
        }

        function setBookingControlDisabled($control, disabled) {
            if (!$control.length) {
                return;
            }

            $control.prop('disabled', disabled);

            if ($control.data('select2')) {
                $control.trigger('change.select2');
            }

            // Booking Time's flatpickr renders a separate altInput element
            // (see initBookingServiceTimeFlatpickr()) that the user actually
            // sees and clicks — $control here is always the original,
            // now-hidden input (matched by name), so disabling/enabling it
            // alone leaves the visible altInput's own disabled state stuck
            // at whatever it was when flatpickr first created it (e.g. still
            // disabled forever after Client/Category get picked, since
            // nothing else ever targets the altInput directly).
            const fp = $control[0] && $control[0]._flatpickr;
            if (fp && fp.altInput) {
                fp.altInput.disabled = disabled;
            }
        }

function updateBookingRowDependencies($row) {
    const withoutService = $row.find('.booking-without-service-check').is(':checked');
    const hasClient = $row.hasClass('booking-child-service-row')
        ? !!getBookingParentRow($row).find('.booking-client-select').val()
        : !!$row.find('.booking-client-select').val();
    const hasCategory = !!$row.find('.booking-category-select').val();
    const selectionMode = $row.find('.booking-selection-select').val();
    const therapistDisabledByAssignment = selectionMode !== 'request';

    const $category = $row.find('.booking-category-select');
    const $service = $row.find('.booking-service-select');
    const $selectionMode = $row.find('.booking-selection-select');
    const $therapist = $row.find('.booking-therapist-select');
    const $serviceTime = $row.find('[name="booking_service_times[]"]');

    applyPastTimeMaskToSelect($serviceTime, false);

    if (!$selectionMode.val()) {
        $selectionMode.val('assignment');
    }

    if (withoutService) {
        resetBookingSelect($service);

        setBookingControlDisabled($service, true);
        $row.find('.booking-add-child-service').prop('disabled', !hasClient);
        setBookingControlDisabled($category, !hasClient);
        setBookingControlDisabled($selectionMode, false);
        setBookingControlDisabled($therapist, therapistDisabledByAssignment);
        setBookingControlDisabled($serviceTime, !hasClient || !hasCategory);

        if (therapistDisabledByAssignment) {
            resetBookingSelect($therapist);
        }

        return;
    }

    $row.find('.booking-add-child-service').prop('disabled', !hasClient);
    setBookingControlDisabled($category, !hasClient);
    setBookingControlDisabled($service, !hasClient || !hasCategory || $service.data('loading') === true);
    setBookingControlDisabled($selectionMode, false);
    setBookingControlDisabled($therapist, therapistDisabledByAssignment);
    setBookingControlDisabled($serviceTime, !hasClient || !hasCategory);

    if (therapistDisabledByAssignment) {
        resetBookingSelect($therapist);
    }

    if (!hasClient) {
        // serviceTime intentionally NOT reset here — it's disabled above
        // until a client is picked, and doesn't structurally depend on
        // client/category the way service/therapist do, so there's no
        // reason to wipe out its pre-filled current-time default.
        resetBookingSelect($category);
        resetBookingSelect($service);
        resetBookingSelect($selectionMode);
        resetBookingSelect($therapist);
    } else if (!hasCategory) {
        resetBookingSelect($service);
        resetBookingSelect($selectionMode);
        resetBookingSelect($therapist);
    }
}

        function getBookingParentRow($row) {
            if (!$row.hasClass('booking-child-service-row')) {
                return $row;
            }

            return $row.prevAll('tr:not(.booking-child-service-row)').first();
        }

        function clearBookingValidationHighlights($scope = $('#bookingModal')) {
            $scope.find('.is-invalid').removeClass('is-invalid border border-danger');
            $scope.find('td.table-danger').removeClass('table-danger border border-danger');
            $scope.find('.select2-selection.border-danger').removeClass('border border-danger');
            $scope.find('.booking-number-of-clients-error').text('');
            $scope.find('.booking-mode-error').text('');
        }

        // Jump to the Spa or Salon tab that actually contains the invalid field —
        // otherwise the highlighted/toasted error can be on a hidden tab the user
        // isn't currently looking at. Only ever switches once per validation
        // attempt (reset in validateBookingPayload) — if both tabs have errors,
        // repeatedly calling .tab('show') interrupts Bootstrap's fade transition
        // and can leave both panes visible/active at once.
        let bookingErrorTabSwitched = false;

        function switchToBookingErrorTab(bookingType) {
            if (bookingErrorTabSwitched) {
                return;
            }

            const $tab = $(bookingType === 'salon' ? '#booking-salon-tab' : '#booking-spa-tab');

            if ($tab.length && !$tab.hasClass('active') && !$tab.hasClass('disabled')) {
                $tab.tab('show');
            }

            bookingErrorTabSwitched = true;
        }

        function switchToBookingTabForField($field) {
            if (!$field || !$field.length) {
                return;
            }

            const isSalon = $field.closest('#salone_table_, #booking-salon-controls, [data-booking-type="salon"]').length > 0;
            switchToBookingErrorTab(isSalon ? 'salon' : 'spa');
        }

        function highlightBookingCell($field) {
            if (!$field || !$field.length) {
                return;
            }

            switchToBookingTabForField($field);

            const $cell = $field.closest('td');

            // Don't shade the Action column cell — only outline the specific control.
            if (!$cell.hasClass('booking-action-cell')) {
                $cell.addClass('table-danger border border-danger');
            }
            $field.addClass('is-invalid border border-danger');

            if ($field.hasClass('booking-search-select') && $field.next('.select2-container').length) {
                $field.next('.select2-container')
                    .find('.select2-selection')
                    .addClass('border border-danger');
            }

            // Booking Time's flatpickr hides $field itself (type="hidden")
            // whenever altInput is on (see initBookingServiceTimeFlatpickr())
            // — a border on a hidden element is invisible, so the visible
            // altInput needs the same classes directly.
            const fp = $field[0] && $field[0]._flatpickr;
            if (fp && fp.altInput) {
                fp.altInput.classList.add('is-invalid', 'border', 'border-danger');
            }
        }

        // "Booked By" is a single global selection shared across all Spa and Salon
        // rows, so its validation highlight spans every visible parent row.
        function getBookedByCheckboxes() {
            return $('#spa_table_, #salone_table_')
                .find('tbody.booking-service-body tr:not(.booking-child-service-row):visible .booking-client-mark-check');
        }

        function highlightBookedBy() {
            getBookedByCheckboxes().each(function () {
                highlightBookingCell($(this));
            });
        }

        function clearBookedByHighlight() {
            getBookedByCheckboxes().each(function () {
                $(this)
                    .removeClass('is-invalid border border-danger')
                    .closest('td')
                    .removeClass('table-danger border border-danger');
            });
        }

        function getBookingModeValue(bookingType) {
            return $(`input[name="${bookingType}_booking_mode"]:checked`).val() || '';
        }

        function isDirectBookingChecked(bookingType) {
            return $(`input[name="${bookingType}_direct_booking"]`).is(':checked');
        }

        function syncDirectBookingMode(bookingType) {
            if (!isDirectBookingChecked(bookingType)) {
                return;
            }

            $(`input[name="${bookingType}_booking_mode"][value="walkin"]`).prop('checked', true);
        }

        function syncDirectBookingWithoutServiceControls(bookingType) {
            const directChecked = isDirectBookingChecked(bookingType);
            const $table = getBookingTableByType(bookingType);

            $table.toggleClass('direct-booking-active', directChecked);
            $table.find('.booking-without-service-option').toggle(!directChecked);

            if (directChecked) {
                $table.find('tbody.booking-service-body tr:not(.booking-child-service-row)').each(function () {
                    const $row = $(this);
                    const $withoutService = $row.find('.booking-without-service-check');

                    if ($withoutService.is(':checked')) {
                        $withoutService.prop('checked', false);
                        updateBookingRowDependencies($row);
                    }
                });
            }
        }

        function syncSpaDirectBookingControls() {
            // Once a booking is already Checked In, editing it must not let the
            // user change how it got checked in (Booking Mode / Direct Check-in) —
            // only the service rows themselves (e.g. adding Salon services) are
            // editable.
            const locked = !!$('#bookingModal').data('lockBookingModeControls');

            // Spa — keep panel visible, just disable radios when Direct Check-in is on
            const spaDirectChecked = isDirectBookingChecked('spa');
            const $spaModeItem = $('#booking-spa-controls .booking-mode-radio-group').closest('.booking-ctrl-item');
            $spaModeItem.css({ opacity: (spaDirectChecked || locked) ? '0.55' : '', 'pointer-events': (spaDirectChecked || locked) ? 'none' : '' });
            $spaModeItem.find('input[type="radio"]').prop('disabled', spaDirectChecked || locked);
            $('input[name="spa_direct_booking"]').prop('disabled', locked);
            syncDirectBookingWithoutServiceControls('spa');

            // Salon — same treatment
            const salonDirectChecked = isDirectBookingChecked('salon');
            const $salonModeItem = $('#booking-salon-controls .booking-mode-radio-group').closest('.booking-ctrl-item');
            $salonModeItem.css({ opacity: (salonDirectChecked || locked) ? '0.55' : '', 'pointer-events': (salonDirectChecked || locked) ? 'none' : '' });
            $salonModeItem.find('input[type="radio"]').prop('disabled', salonDirectChecked || locked);
            $('input[name="salon_direct_booking"]').prop('disabled', locked);
            syncDirectBookingWithoutServiceControls('salon');
        }

        function highlightBookingMode(bookingType) {
            switchToBookingErrorTab(bookingType);

            const $modeItem = $(`.booking-mode-radio-group[data-booking-type="${bookingType}"]`).parent();
            const $error = $modeItem.find('.booking-mode-error');
            $error.text('Select Direct Check-in or Booking Mode');
            centerBookingModeError($modeItem, $error);
        }

        // Anchor the Booking Mode validation message under the Direct Check-in
        // item's left edge so it flows rightward across the Booking Mode control
        // and stays fully visible (no clipping off the left of the modal).
        function centerBookingModeError($modeItem, $error) {
            if (!$modeItem.length || !$error.length) return;
            const $panel = $modeItem.closest('.booking-tab-control-panel');
            const $directItem = $panel.find('.booking-ctrl-item').filter(function () {
                return $(this).find('input[type="checkbox"][name$="_direct_booking"]').length > 0;
            }).first();
            if (!$directItem.length) return;
            const modeRect = $modeItem[0].getBoundingClientRect();
            const directRect = $directItem[0].getBoundingClientRect();
            // Start the message at the Direct Check-in item's left edge. The CSS
            // translateX(-50%) is overridden to none so `left` is the true left.
            $error.css({
                left: (directRect.left - modeRect.left) + 'px',
                transform: 'none',
                'text-align': 'left'
            });
        }

        function getActiveBookingType() {
            return $('#booking-salon-pane').hasClass('active') ? 'salon' : 'spa';
        }

        function getBookingTableByType(bookingType) {
            return bookingType === 'salon' ? $('#salone_table_') : $('#spa_table_');
        }

        function bookingCategoryListContains(list, value) {
            return String(list || '')
                .split(',')
                .map(item => item.trim())
                .filter(Boolean)
                .includes(String(value || ''));
        }

        function updateMainBookingTherapists($pane) {
            if (!$pane.find('.booking-main-category-tab.active').length) {
                $pane.find('.booking-main-category-tab').first().addClass('active');
            }

            const categoryId = String($pane.find('.booking-main-category-tab.active').data('category-id') || '');
            const $chips = $pane.find('.booking-main-therapist-chip');
            const $shell = $pane.find('.booking-calendar-shell');
            let activeCount = 0;

            let firstActiveChipIndex = -1;

            $chips.each(function (index) {
                const $chip = $(this);
                const isActive = !!categoryId && bookingCategoryListContains($chip.data('category-ids'), categoryId);

                $chip.toggleClass('active', isActive);

                if (isActive) {
                    activeCount++;
                    if (firstActiveChipIndex === -1) {
                        firstActiveChipIndex = index;
                    }
                }
            });

            // Freezes the first currently-visible column next to Time, same
            // as Time itself freezes — otherwise scrolling right to see
            // later therapists loses track of who the leftmost one even is.
            // Index-matched (not id-matched) because chips/slots don't carry
            // a therapist id attribute — both are built from the same
            // $employeesGridOrder loop in the same order, so position lines up.
            $pane.find('.freeze-col').removeClass('freeze-col').css('left', '');

            if (firstActiveChipIndex !== -1) {
                // Measured, not assumed: table-layout:fixed doesn't guarantee
                // the Time column actually renders at the CSS var's 82px —
                // using var(--therapist-label-width) directly here previously
                // put this column at the same offset as Time itself, so the
                // two overlapped and rendered on top of each other instead of
                // sitting side by side.
                const labelWidth = $pane.find('.booking-main-therapists-label').outerWidth() || 82;

                $chips.eq(firstActiveChipIndex).addClass('freeze-col').css('left', labelWidth + 'px');
                $pane.find('.booking-main-therapists tbody tr').each(function () {
                    $(this).find('.booking-therapist-slot').eq(firstActiveChipIndex)
                        .addClass('freeze-col')
                        .css('left', labelWidth + 'px');
                });
            }

            // Same active/inactive toggle as the chip header row above,
            // applied to the grid's actual body cells so a column only
            // shows for the therapists relevant to the selected category.
            $pane.find('.booking-therapist-slot').each(function () {
                const $slot = $(this);
                const isActive = !!categoryId && bookingCategoryListContains($slot.data('category-ids'), categoryId);

                $slot.toggleClass('active', isActive);
            });

            // A therapist skilled in more than one category (e.g. Massage
            // and Wax) keeps their column visible under both tabs — correct,
            // they're qualified for both. But their actual booking only
            // belongs to ONE category, so without this, whatever they're
            // currently doing (say, a Massage booking) would still show up
            // as a card while viewing the unrelated Wax tab. Hide individual
            // cards whose own category doesn't match, independent of the
            // date-based show/hide above (a dedicated !important class so
            // the two filters don't fight over the same inline style).
            $pane.find('.booking-therapist-slot .booking-card-wrap, .booking-therapist-slot .booking-group-wrap').each(function () {
                const $wrap = $(this);
                const $card = $wrap.find('.frontdesk-booking-card, .booking-group-card').first();
                const cardCategoryId = String($card.data('categories-id') || '');
                const matches = !categoryId || !cardCategoryId || cardCategoryId === categoryId;

                $wrap.toggleClass('category-mismatch', !matches);

                if ($wrap.hasClass('booking-group-wrap')) {
                    const target = $card.data('target');
                    if (target) {
                        $(target).toggleClass('category-mismatch', !matches);
                    }
                }
            });

            // No therapist is skilled in the selected category — rather than
            // a grid that renders down to just the sticky label/time column
            // with nothing next to it (looks broken, not "empty"), hide the
            // grid entirely and say so.
            $pane.find('.booking-grid-empty').toggle(activeCount === 0);
            $shell.toggle(activeCount > 0);

            activeCount = Math.max(activeCount, 1);

            // Fixed width, same as Frontdesk's category columns — the table
            // gets wider and scrolls horizontally with more active
            // therapists rather than shrinking cards to fit.
            const columnWidth = 220;

            $shell
                .css('--therapist-count', activeCount)
                .css('--therapist-column-width', columnWidth + 'px');
        }

        function refreshMainCalendarAlignment($pane) {
            const $shell = $pane.find('.booking-calendar-shell');

            if ($shell.length) {
                $shell.scrollLeft(0);
            }

            if (bookingCalendar) {
                setTimeout(function () {
                    bookingCalendar.updateSize();
                    updateMainBookingTherapists($pane);
                }, 0);
            }
        }

        function initBookingModalSelects() {
            if (!$.fn.select2) {
                return;
            }

            const $modal = $('#bookingModal');
            const formatBookingClientOption = function(option) {
                if (!option.id) {
                    return option.text;
                }

                const $option = $(option.element);
                const clientId = $option.data('client-id') || option.id;
                const clientName = $option.data('client-name') || option.text;
                const clientPhone = $option.data('client-phone') || '';

                return $(`
                    <div class="booking-client-option">
                        <strong>${clientId}</strong>
                        <span class="text-muted mx-1">|</span>
                        <span>${clientName}</span>
                        <span class="text-muted mx-1">|</span>
                        <small class="text-muted">${clientPhone || 'No phone'}</small>
                    </div>
                `);
            };
            const formatBookingClientSelection = function(option) {
                if (!option.id) {
                    return option.text;
                }

                const $option = $(option.element);
                const clientId = $option.data('client-id') || option.id;
                const clientName = $option.data('client-name') || option.text;
                const clientPhone = $option.data('client-phone') || '';

                return `${clientId} - ${clientName}${clientPhone ? ' - ' + clientPhone : ''}`;
            };

            $modal.find('.booking-search-select').each(function () {
                const $select = $(this);

                if ($select.data('select2')) {
                    return;
                }

                const select2Options = {
                    width: '100%',
                    placeholder: $select.data('placeholder') || 'Select',
                    allowClear: true,
                    dropdownParent: $modal
                };

                if ($select.hasClass('booking-client-select')) {
                    select2Options.templateResult = formatBookingClientOption;
                    select2Options.templateSelection = formatBookingClientSelection;
                    select2Options.escapeMarkup = function(markup) {
                        return markup;
                    };
                }

                $select.select2(select2Options);
            });

            // Booking Time's own flatpickr (see initBookingServiceTimeFlatpickr())
            // — not select2-based, so it doesn't belong in the loop above,
            // but every one of this function's call sites (row clone,
            // category reload, tab shown, etc.) needs to cover it exactly
            // the same way, which is why it's folded in here rather than
            // requiring each call site to remember a second init call.
            // [data-flatpickr-source] (not the .booking-service-time-input
            // class) on purpose — flatpickr's altInput copies the original
            // input's *entire* className (see altInputClass in
            // initBookingServiceTimeFlatpickr()), so the generated altInput
            // carries that class too. Selecting by class here would match
            // the altInput on this function's second call for the same row
            // (edit/reschedule pre-fill + shown.bs.modal both call this),
            // re-running flatpickr on its own live altInput and silently
            // replacing the working field with a disconnected one. A plain
            // data attribute isn't touched by that className copy, so only
            // the one true source input ever matches.
            $modal.find('[data-flatpickr-source]').each(function () {
                initBookingServiceTimeFlatpickr($(this));
            });
        }

        function addBookingClientRegisterButton() {
            const $dropdown = $('.select2-container--open .select2-dropdown').last();

            if (!$dropdown.length || $dropdown.find('.booking-client-dropdown-action').length) {
                return;
            }

            $dropdown.prepend(`
                <div class="booking-client-dropdown-action">
                    <button type="button" class="btn btn-info btn-sm w-100 d-inline-flex align-items-center justify-content-center booking-client-register-btn">
                        <i class="fa fa-plus"></i>
                        Register Client
                    </button>
                </div>
            `);
        }

        window.openAddClientModal = function () {
            const $modal = $('#clientaddmoal');
            const $form = $('#frm_client');

            if (!$modal.length) {
                window.location.href = "{{ url('/spa_clients') }}";
                return;
            }

            if ($form.length) {
                $form[0].reset();
                $form.find('.text-danger, .text_denger_custom_error, .error-message').remove();
                $form.find('input[type="file"]').val('');
                $form.find('#profile_photo_text, #id_doc_text').val('No file chosen');
                $form.find('#existing_profile_photo, #existing_identification_document').val('');
                $('#profile_photo_preview').attr('src', 'image/spa_placeholder_photo.png');
                $('#id_doc_preview').attr('src', 'image/identificaon_documnet_placeholder.png');
                syncAllUploadRemoveButtons();
            }

            $('#add_clien_modal_title').text('Add Client');
            $('#submit_client').html('Save');
            $('#info_add_client').hide();
            $('#client_id_add, #client_status_add').text('');

            if ($.fn.select2) {
                $modal.find('select.select2').each(function () {
                    const $select = $(this);

                    if ($select.data('select2')) {
                        $select.select2('destroy');
                    }

                    $select.select2({
                        width: '100%',
                        dropdownParent: $modal
                    });
                });
            }

            $modal.modal('show');
        };

        // ---- Add Client: webcam photo capture + upload previews ----
        let bookingClientVideoStream = null;

        function startWebcam() {
            const video = document.getElementById('video');

            // navigator.mediaDevices is only exposed by the browser on secure
            // origins (HTTPS, or http://localhost) — on a plain HTTP LAN address
            // (e.g. http://192.168.x.x:8080) it is undefined and calling
            // .getUserMedia on it throws immediately, silently leaving the modal
            // with a blank video element and no feedback.
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                const message = 'Camera access requires a secure connection (HTTPS) or localhost. Please upload a photo instead.';

                if (typeof toastr !== 'undefined') {
                    toastr.error(message);
                } else {
                    alert(message);
                }

                return;
            }

            $('#photoCaptureModal').modal('show');

            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function (stream) {
                    bookingClientVideoStream = stream;
                    video.srcObject = stream;
                    video.play();
                })
                .catch(function (err) {
                    console.error('Error accessing webcam:', err);
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Unable to access webcam. Please check permissions.');
                    }
                    $('#photoCaptureModal').modal('hide');
                });
        }

        function stopWebcam() {
            if (bookingClientVideoStream) {
                bookingClientVideoStream.getTracks().forEach(track => track.stop());
                bookingClientVideoStream = null;
            }
            $('#photoCaptureModal').modal('hide');
        }

        function capturePhoto() {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const context = canvas.getContext('2d');

            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(function (blob) {
                const file = new File([blob], 'captured_photo.jpg', { type: 'image/jpeg' });
                const fileInput = document.getElementById('profile_photo_input');
                const dataTransfer = new DataTransfer();

                dataTransfer.items.add(file);
                fileInput.files = dataTransfer.files;
                document.getElementById('profile_photo_text').value = file.name;

                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('profile_photo_preview').src = e.target.result;
                    syncRemoveButtonVisibility('profile_photo_preview');
                };
                reader.readAsDataURL(file);

                stopWebcam();
            }, 'image/jpeg', 0.8);
        }

        function removeImage(previewId, inputId, textId, placeholderSrc) {
            const preview = document.getElementById(previewId);
            const input = document.getElementById(inputId);
            const text = document.getElementById(textId);
            const dataTransfer = new DataTransfer();

            input.files = dataTransfer.files;
            text.value = '';
            preview.src = placeholderSrc;

            const removeBtn = preview.parentElement.querySelector('.remove-image-btn');
            if (removeBtn) {
                removeBtn.style.display = 'none';
            }
        }

        function syncRemoveButtonVisibility(previewId) {
            const preview = document.getElementById(previewId);
            if (!preview || !preview.parentElement) return;

            const removeBtn = preview.parentElement.querySelector('.remove-image-btn');
            if (!removeBtn) return;

            const inputIdMap = {
                profile_photo_preview: 'profile_photo_input',
                id_doc_preview: 'id_doc_input'
            };
            const inputEl = document.getElementById(inputIdMap[previewId] || '');
            const hasUploadedFile = !!(inputEl && inputEl.files && inputEl.files.length > 0);
            removeBtn.style.display = hasUploadedFile ? 'inline-flex' : 'none';
        }

        function syncAllUploadRemoveButtons() {
            syncRemoveButtonVisibility('profile_photo_preview');
            syncRemoveButtonVisibility('id_doc_preview');
        }

        // Populates Zone/Subcity from the selected Region/City (Add Client form).
        function fetchSubcities() {
            const $region = $('#region_city');
            const $zone = $('#zone_subcity');
            const $loader = $('#zone_loader');
            const selectedRegion = $region.val();

            const refreshZoneSelect = function () {
                if ($zone.hasClass('select2-hidden-accessible')) {
                    $zone.trigger('change.select2');
                } else {
                    $zone.trigger('change');
                }
            };

            $zone.html('<option selected value="">Select One</option>').prop('disabled', true);
            refreshZoneSelect();

            if (!selectedRegion) {
                $loader.hide();
                return;
            }

            $loader.show();

            $.ajax({
                type: 'GET',
                url: "{{ url('get-subcities') }}/" + selectedRegion,
                success: function (response) {
                    const cities = response.data || [];
                    let opts = '<option value="" selected>Select One</option>';

                    cities.forEach(function (city) {
                        opts += `<option value="${city.id}">${city.subcity_name}</option>`;
                    });

                    $zone.html(opts).prop('disabled', false);
                },
                error: function () {
                    $zone.html('<option selected value="">Unable to load</option>').prop('disabled', false);

                    if (typeof toastr !== 'undefined') {
                        toastr.error('Unable to load subcities.');
                    }
                },
                complete: function () {
                    $loader.hide();
                    refreshZoneSelect();
                }
            });
        }

        // Resolves the element a validation error message should be inserted after /
        // removed from for a given #frm_client field: the visible .select2-container
        // for select2 fields, the wrapping .input-group for file inputs, or the field
        // itself otherwise.
        function getBookingClientFieldErrorAnchor($field) {
            if ($field.is(':file')) {
                return $field.closest('.input-group');
            }

            return $field.next('.select2-container').length ? $field.next('.select2-container') : $field;
        }

        // Live-formats a phone field into +251-XXX-XX-XX-XX as the user types,
        // matching the input's pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}" attribute.
        function formatBookingClientPhone(input) {
            let value = input.value.replace(/[^\d+]/g, '');

            if (value.startsWith('251')) {
                value = '+' + value;
            } else if (!value.startsWith('+251') && value.length > 3) {
                value = '+251' + value;
            }

            let formatted = value;
            if (value.length > 4) formatted = value.slice(0, 4) + '-' + value.slice(4);
            if (value.length > 7) formatted = formatted.slice(0, 8) + '-' + formatted.slice(8);
            if (value.length > 9) formatted = formatted.slice(0, 11) + '-' + formatted.slice(11);
            if (value.length > 11) formatted = formatted.slice(0, 14) + '-' + formatted.slice(14);
            formatted = formatted.slice(0, 17);

            input.value = formatted;
        }

        function resetBookingRow($row) {
            $row.find('.select2-container').remove();
            $row.removeAttr('data-original-category-id data-original-service-time');
            $row.find('select').each(function () {
                const $select = $(this);

                if ($select.data('select2')) {
                    $select.select2('destroy');
                }

                $select
                    .removeClass('select2-hidden-accessible')
                    .removeAttr('data-select2-id tabindex aria-hidden')
                    .val('');

                if ($select.hasClass('booking-service-select')) {
                    $select.empty().append(getBookingServiceOptionsTemplate());
                }

                if ($select.hasClass('booking-selection-select')) {
                    $select.val('assignment');
                }
            });

            $row.find('option').removeAttr('data-select2-id');

            // Booking Time is flatpickr-backed (see
            // initBookingServiceTimeFlatpickr()) — a live instance on the
            // form's reused first row (resetBookingTable() never clones/
            // recreates it) has occasionally been observed stuck showing
            // its raw 24h value with no altInput at all, for reasons that
            // haven't been pinned down despite this being tested correct
            // in isolation. fp.clear(false) alone can't recover from that —
            // it leaves whatever's already broken about the instance
            // exactly as broken. So instead of trusting the existing
            // instance, its state is torn down manually here (NOT via
            // fp.destroy() — that call was tried once and left the whole
            // Edit modal unable to open at all, for equally unclear
            // reasons) so initBookingServiceTimeFlatpickr()'s guard sees no
            // _flatpickr and rebuilds a genuinely fresh instance below,
            // the same way every cloned row already reliably does.
            $row.find('[data-flatpickr-source]').each(function () {
                const $source = $(this);

                if (this._flatpickr) {
                    this._flatpickr = undefined;
                }

                // Strip any altInput sibling left over from a live instance
                // (just torn down above) or copied in by .clone() from a
                // source that had one (clone() has no idea that sibling was
                // JS-generated, so it copies the markup without the
                // _flatpickr expando) — otherwise the upcoming
                // initBookingModalSelects() call would build a fresh
                // altInput and leave the old, inert one still sitting next
                // to it.
                $source.siblings('input').remove();
                $source.removeAttr('style').prop('type', 'text');
            });

            $row.find('input').val('');
            $row.find('input[type="checkbox"]').prop('checked', false);
            updateBookingRowDependencies($row);
        }

        function getBookingClientCount($table) {
            const tid = $table && $table.attr ? $table.attr('id') : '';
            if (tid === 'spa_table_')    return $('#spa_number_of_clients');
            if (tid === 'salone_table_') return $('#salon_number_of_clients');
            return $table.closest('.booking-table-panel').find('.booking-number-of-clients');
        }

        function getDisplayedBookingClientRows($table) {
            return $table
                .find('tbody.booking-service-body tr:not(.booking-child-service-row)')
                .filter(function () {
                    return $(this).css('display') !== 'none';
                });
        }

        function syncGlobalBookedBySelection() {
            const $visibleClientRows = $('#spa_table_, #salone_table_')
                .find('tbody.booking-service-body tr:not(.booking-child-service-row)')
                .filter(function () {
                    return $(this).css('display') !== 'none';
                });
            const $markChecks = $visibleClientRows.find('.booking-client-mark-check');

            if ($visibleClientRows.length === 1) {
                $markChecks
                    .first()
                    .prop('checked', true)
                    .data('auto-booked-by', true);
                return;
            }

            $markChecks
                .filter(function () {
                    return $(this).data('auto-booked-by') === true;
                })
                .prop('checked', false)
                .removeData('auto-booked-by');
        }

        function updateBookingTableRows($table) {
            const $rows = $table.find('tbody.booking-service-body tr');
            const $clientRows = $rows.not('.booking-child-service-row');
            const targetClients = Math.max(parseInt(getBookingClientCount($table).val(), 10) || 0, 0);
            const $displayedClientRows = getDisplayedBookingClientRows($table);
            const visibleClientCount = $displayedClientRows.length;
            const remainingClients = Math.max(targetClients - visibleClientCount, 0);
            const $addButton = $table.closest('.booking-table-panel').find('.booking-add-row');

            // Number only the visible client rows (skip any hidden template/removed rows).
            $displayedClientRows.each(function (index) {
                $(this).find('td:first').text(index + 1);
            });

            $rows.filter('.booking-child-service-row').each(function () {
                $(this).find('td:first').html('<i class="fa fa-turn-down-right"></i>');
            });

            $table.closest('.booking-table-panel').find('.booking-row-count').text(visibleClientCount);

            // Row visibility follows explicit Add Client / Remove actions only —
            // never the typed client count. Clearing the count field to type a new
            // number (which reads as 0 mid-edit) must not hide already-added rows.

            $clientRows.find('.booking-remove-row').prop('disabled', false);
            $rows.filter('.booking-child-service-row').find('.booking-remove-row').prop('disabled', false);
            $addButton
                .prop('disabled', false)
                .html(`<i class="fa fa-plus" aria-hidden="true"></i> Add Client (${remainingClients})`);

            syncGlobalBookedBySelection();

            syncDirectBookingWithoutServiceControls($table.attr('id') === 'salone_table_' ? 'salon' : 'spa');

            updateBookingTabCounts();
        }

        function bookingVisibleRowCount($table) {
            return $table
                .find('tbody.booking-service-body tr')
                .filter(function () {
                    return $(this).css('display') !== 'none';
                })
                .length;
        }

        function updateBookingTabCounts() {
            $('#booking-spa-tab .booking-tab-count').text('(' + bookingVisibleRowCount($('#spa_table_')) + ')');
            $('#booking-salon-tab .booking-tab-count').text('(' + bookingVisibleRowCount($('#salone_table_')) + ')');
        }

        function clearSalonBookingData() {
            // A Spa Booking Mode is mutually exclusive with any Salon booking —
            // wipe every Salon service row, client, therapist, date/time, mode and count.
            $('#salon_number_of_clients').val('0');
            $('input[name="salon_booking_mode"]').prop('checked', false);
            $('input[name="salon_direct_booking"]').prop('checked', false);
            resetBookingTable($('#salone_table_'));
            updateClientDropdowns();
        }

        function syncBookingClientRowsToCount($table) {
            const targetClients = Math.max(parseInt(getBookingClientCount($table).val(), 10) || 0, 0);
            const $body = $table.find('tbody.booking-service-body');

            if (!$body.length) {
                return;
            }

            $body.find('tr:first').toggle(targetClients > 0);

            let guard = 0;
            while (getDisplayedBookingClientRows($table).length < targetClients && guard < 50) {
                const beforeCount = $body.find('tr:not(.booking-child-service-row)').length;
                addBookingTableRow('#' + $table.attr('id'));
                const afterCount = $body.find('tr:not(.booking-child-service-row)').length;

                if (afterCount <= beforeCount) {
                    break;
                }

                guard++;
            }

            while (getDisplayedBookingClientRows($table).length > targetClients) {
                const $lastClientRow = getDisplayedBookingClientRows($table).last();
                let $next = $lastClientRow.next();

                while ($next.length && $next.hasClass('booking-child-service-row')) {
                    const $removeChild = $next;
                    $next = $next.next();
                    $removeChild.remove();
                }

                if ($lastClientRow.is(':first-child')) {
                    $lastClientRow.hide();
                    break;
                }

                $lastClientRow.remove();
            }

            updateBookingTableRows($table);
            initBookingModalSelects();
        }

        function addBookingTableRow(tableSelector, $button) {
            let $table = $(tableSelector);

            if (!$table.length && $button && $button.length) {
                $table = $button.closest('.booking-table-panel').find('table.rtable').first();
            }

            if (!$table.length) {
                return;
            }

            const $body = $table.find('tbody.booking-service-body');
            const $sourceRow = $body.find('tr:first');

            if (!$body.length || !$sourceRow.length) {
                return;
            }

            const targetClients = Math.max(parseInt(getBookingClientCount($table).val(), 10) || 0, 0);

            if (getDisplayedBookingClientRows($table).length >= targetClients) {
                updateBookingTableRows($table);
                return;
            }

            const $newRow = $sourceRow.clone(false, false);

            resetBookingRow($newRow);
            $newRow.show();
            filterBookingServicesByCategory($newRow);
            $body.append($newRow);
            updateBookingTableRows($table);
            updateBookingRowDependencies($newRow);
            initBookingModalSelects();
            updateClientDropdowns();
        }

        function addBookingChildServiceRow($parentRow) {
            const $table = $parentRow.closest('table');
            const $newRow = $parentRow.clone(false, false);

            resetBookingRow($newRow);
            $newRow.addClass('booking-child-service-row');
            // Add Service mode locks every pre-existing row (see
            // lockExistingBookingRowsForAddService()) — clone() copies that
            // marker class along with everything else, so a genuinely new
            // row has to explicitly shed it to stay distinguishable as new.
            $newRow.removeClass('booking-existing-locked-row').removeData('booking-service-id');
            $newRow.find('td:first').addClass('text-info font-weight-bold');
            $newRow.find('.booking-client-cell')
                .removeClass('booking-client-cell')
                .addClass('booking-client-cell text-center align-middle border-0 font-italic text-muted')
                .html('');
            $newRow.find('.booking-client-mark-check, .booking-without-service-check').prop('checked', false).prop('disabled', true);
            $newRow.find('.booking-add-child-service').prop('disabled', true);
            $newRow.find('.booking-action-check, .booking-add-child-service').addClass('invisible');
            filterBookingServicesByCategory($newRow);

            let $insertAfter = $parentRow;
            while ($insertAfter.next().hasClass('booking-child-service-row')) {
                $insertAfter = $insertAfter.next();
            }

            $newRow.show();
            $insertAfter.after($newRow);
            updateBookingTableRows($table);
            updateBookingRowDependencies($newRow);
            initBookingModalSelects();
        }

        function resetBookingTable($table) {
            const $body = $table.find('tbody.booking-service-body');
            const $firstRow = $body.find('tr:first');

            $body.find('tr').not(':first').remove();
            resetBookingRow($firstRow);
            $firstRow.removeClass('booking-child-service-row');
            // A freshly opened/reset Add Booking form starts with no client row
            // shown — the user adds rows explicitly via Add Client.
            $firstRow.hide();
            updateBookingTableRows($table);
            updateBookingRowDependencies($firstRow);
        }

        // Read "now" in the business timezone (config('app.display_timezone'),
        // e.g. Africa/Addis_Ababa) rather than the browser/OS local clock —
        // otherwise a client whose device timezone differs from the business
        // timezone would mis-mask times (e.g. shading far more or fewer slots
        // than are actually past).
        function getBookingTimezoneParts() {
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: bookingDisplayTimezone,
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).formatToParts(new Date());

            const lookup = {};
            parts.forEach(part => { lookup[part.type] = part.value; });

            return lookup;
        }

        function getTodayDateString() {
            const parts = getBookingTimezoneParts();

            return parts.year + '-' + parts.month + '-' + parts.day;
        }

        function getCurrentTimeHHMM() {
            const parts = getBookingTimezoneParts();

            console.log(parts);

            const hour = parts.hour === '24' ? '00' : parts.hour;

            console.log('timed '+hour + ':' + parts.minute);

            return hour + ':' + parts.minute;
        }

        function getCurrentTimeAsDate() {
            const parts = getBookingTimezoneParts();
            const now = new Date();
            now.setHours(parts.hour === '24' ? 0 : parseInt(parts.hour, 10));
            now.setMinutes(parseInt(parts.minute, 10));
            now.setSeconds(0);
            now.setMilliseconds(0);
            return now;
        }

        // Booking Time used to be a <select> — its <option> text was
        // exactly what Helpers::formatBookingTime() baked in at page load
        // (respecting 12h/24h/Ethiopian display settings), which several
        // validation messages read back via option:selected for a human-
        // readable label. A flatpickr input has no option text to read, so
        // this reformats the raw "H:i" value instead — 12h gets a real
        // AM/PM conversion; 24h is already exactly this format; Ethiopian
        // display falls back to the plain 24h string rather than porting
        // Helpers.php's Amharic time-of-day formatting into JS just for a
        // handful of error messages.
        function formatBookingServiceTimeDisplay(value) {
            const time = String(value || '').trim();

            if (!/^\d{2}:\d{2}$/.test(time) || bookingTimeFormat !== '12h') {
                return time;
            }

            const [hourStr, minuteStr] = time.split(':');
            let hour = parseInt(hourStr, 10);
            const period = hour >= 12 ? 'PM' : 'AM';
            hour = hour % 12 || 12;

            return hour + ':' + minuteStr + ' ' + period;
        }

        // Booking Time is a free time picker, not a fixed-slot dropdown —
        // minuteIncrement is 1 (see below) so the up/down arrows and typed
        // entry both move a minute at a time, not snapped to the old
        // segment_minutes step. store()'s own validator dropped that
        // constraint too, checking a same-client Service Gap instead.
        // Idempotent (checks ._flatpickr first) so it's safe to call from
        // every row-clone/reload path that already calls
        // initBookingModalSelects() for the other, select2-based fields.
function initBookingServiceTimeFlatpickr($input, presetValue) {
    if (!$.fn.flatpickr || !$input || !$input.length || $input[0]._flatpickr) {
        return;
    }

    const use12Hour = bookingTimeFormat === '12h';
    const inputValue = presetValue || $input.val();
    const shouldSetCurrentTime = !inputValue;
    // Feed the current time in as defaultDate at construction time instead of
    // patching it in afterward via setDate() — flatpickr's own internal
    // default (when enableTime is true but no defaultDate is given) is a
    // hardcoded noon/12:00. That default is also what fp.clear() falls back
    // to later (see applyPastTimeMaskToSelect), so it needs to be correct
    // from the start, not just patched after the fact.
    const initialValue = inputValue || undefined;
    let firingChange = false;

    const fp = $input.flatpickr({
        enableTime: true,
        noCalendar: true,
        appendTo: document.body,
        time_24hr:false,
        dateFormat: 'H:i',
        altInput: use12Hour,
        altFormat: 'h:i K',
        altInputClass: 'form-control',
        minuteIncrement: 1,
        defaultDate: initialValue,
        onChange: function () {
            if (firingChange) {
                return;
            }

            firingChange = true;
            $input.trigger('change');
            firingChange = false;

            $('#bookingModal').data('rescheduleTimeTouched', true);
            if (typeof syncRescheduleSaveButtonState === 'function') {
                syncRescheduleSaveButtonState();
            }
        }
    });

    // Set current time for new booking rows that have no preset value
    if (shouldSetCurrentTime && fp) {
        fp.setDate(getCurrentTimeHHMM(), false);
    }

    applyPastTimeMaskToSelect($input, false);
}

        // flatpickr's own outside-click-close should already handle this,
        // but appendTo: document.body puts the calendar outside
        // #bookingModal's own DOM subtree — Bootstrap's modal focus-trap
        // (enforceFocus, which reasserts focus back into the modal on every
        // focusin it doesn't recognize as its own) doesn't know about that
        // calendar and ends up fighting flatpickr's default document
        // listener for it, so the popup can stay open no matter where else
        // you click. Same fix as the Assign modal's own Start Time/Booking
        // Time flatpickrs needed (see the mousedown handler near
        // initAssignmentStartTimeFlatpickr) — enforced explicitly here
        // instead of trusting that interaction to resolve itself.
        // .flatpickr-input is whichever input is currently the "live" one
        // (the original when there's no altInput, the altInput when there
        // is) — flatpickr adds that class itself, so it covers both cases
        // without needing to special-case bookingTimeFormat here.
        $(document).on('mousedown', function (e) {
            const $target = $(e.target);

            if ($target.closest('.flatpickr-calendar, .flatpickr-input').length) {
                return;
            }

            $('#bookingModal [data-flatpickr-source]').each(function () {
                const fp = this._flatpickr;
                if (fp && fp.isOpen) {
                    fp.close();
                }
            });
        });

        // Disable (and clear, if already selected) any time-of-day option that
        // has already passed today. No-ops entirely for future booking dates
        // or when the "Prevent Past Times" Booking Time setting is off.
        // $select is now a flatpickr-enhanced <input> (see
        // initBookingServiceTimeFlatpickr() above) — the name stuck around
        // since every call site already used it and the concept (mask past
        // times for this field) hasn't changed, just how it's enforced:
        // flatpickr's own minTime instead of disabling <option> elements.
        // allowClear (default true) skips the destructive clear-if-already-
        // past step below — initBookingServiceTimeFlatpickr() passes false
        // right after construction, since at that point fp.input.value can
        // be a genuinely saved value being restored for Edit (e.g. an
        // existing 10:20 AM booking, opened for editing at 6 PM), not a
        // stale in-progress pick — wiping that the instant the field
        // initializes showed a blank "Select time" for every already-saved
        // row whose time had simply passed since it was booked. minTime
        // still applies either way, so the calendar UI still won't let
        // anyone PICK a new past time — this only stops an already-valid
        // saved one from being retroactively destroyed on load.
        function applyPastTimeMaskToSelect($select, allowClear = true) {
            if (!$select || !$select.length) {
                return;
            }

            const fp = $select[0]._flatpickr;
            if (!fp) {
                return;
            }

            const isToday = preventPastTimesEnabled && $('#booking_date').val() === getTodayDateString();
            const minTime = isToday ? getCurrentTimeHHMM() : null;

            fp.set('minTime', minTime);

            if (allowClear && minTime && fp.input.value && fp.input.value < minTime) {
                fp.clear();
            }
        }

        function applyPastTimeMaskToAllRows() {
            $('#bookingModal').find('[name="booking_service_times[]"]').each(function () {
                applyPastTimeMaskToSelect($(this));
            });
        }

        const bookingEthMonths = [
            'Meskerem', 'Tikimt', 'Hidar', 'Tahsas', 'Tir', 'Yekatit',
            'Megabit', 'Miyazya', 'Ginbot', 'Sene', 'Hamle', 'Nehase', 'Pagume'
        ];
        const bookingEthEpoch = new Date(1971, 8, 12);
        let bookingEthViewMonth = 1;
        let bookingEthViewYear = 2017;
        let bookingEthSelectedDay = 1;
        let bookingEthAnchorInputId = 'booking_date_eth_visible';
        let bookingEthSelectCallback = null;
        let bookingEthSelectedGregorianValue = '';
        let bookingEthAllowBackdates = false;

        function bookingPadDate(value) {
            return String(value).padStart(2, '0');
        }

        function bookingEthYearDays(year) {
            return ((year + 1) % 4 === 0) ? 366 : 365;
        }

        function bookingEthMonthDays(year, month) {
            return month === 13 ? (((year + 1) % 4 === 0) ? 6 : 5) : 30;
        }

        function bookingDateFromGregorianString(value) {
            if (!value) {
                return null;
            }

            const parts = value.split('-').map(part => parseInt(part, 10));

            if (parts.length !== 3 || parts.some(Number.isNaN)) {
                return null;
            }

            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function bookingGregorianStringFromDate(date) {
            return date.getFullYear() + '-' + bookingPadDate(date.getMonth() + 1) + '-' + bookingPadDate(date.getDate());
        }

        function bookingEthiopianToGregorian(ey, em, ed) {
            let daysSinceEpoch = 0;

            for (let year = 1964; year < ey; year++) {
                daysSinceEpoch += bookingEthYearDays(year);
            }

            daysSinceEpoch += ((em - 1) * 30) + (ed - 1);

            const date = new Date(bookingEthEpoch);
            date.setDate(date.getDate() + daysSinceEpoch);

            return date;
        }

        function bookingGregorianToEthiopian(date) {
            const localDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
            let days = Math.floor((localDate - bookingEthEpoch) / 86400000);
            let year = 1964;

            while (days >= bookingEthYearDays(year)) {
                days -= bookingEthYearDays(year);
                year++;
            }

            while (days < 0) {
                year--;
                days += bookingEthYearDays(year);
            }

            const month = Math.floor(days / 30) + 1;
            const day = (days % 30) + 1;

            return { year, month, day };
        }

        function bookingFormatEthDate(ethDate) {
            return bookingPadDate(ethDate.day) + '/' + bookingPadDate(ethDate.month) + '/' + ethDate.year;
        }

        function bookingSetDateFromGregorian(gregorianDate) {
            const date = bookingDateFromGregorianString(gregorianDate);

            $('#booking_date').val(gregorianDate || '');
            applyPastTimeMaskToAllRows();
            syncRescheduleSaveButtonState();

            if (!date) {
                $('#booking_date_eth_visible').val('');
                return;
            }

            const ethDate = bookingGregorianToEthiopian(date);
            bookingEthSelectedDay = ethDate.day;
            bookingEthViewMonth = ethDate.month;
            bookingEthViewYear = ethDate.year;
            $('#booking_date_eth_visible').val(bookingFormatEthDate(ethDate));
        }

        // Reschedule reuses the Edit modal pre-filled with the booking's existing
        // Date/Time (rather than blank fields), and the user must explicitly pick
        // EITHER the Date or a Time through the pickers before Update actually
        // reschedules anything — even if what they pick turns out to be the same
        // value the booking already had. Tracked as "touched" flags (set only by
        // genuine user interaction — see bookingToggleEthPicker's select
        // callback, the native #booking_date change handler, and Booking Time's
        // own flatpickr onChange (initBookingServiceTimeFlatpickr) rather than
        // comparing values, so a re-confirmed original date/time still counts
        // as an explicit choice.
        //
        // This used to hard-disable #saveBookingBtn via the disabled property
        // instead of just tracking state — but a genuinely disabled button never
        // fires a click event at all in the browser, so clicking it did nothing
        // and never showed the user any explanation. validateBookingPayload()
        // now enforces this same rule (see its own rescheduleMode check) and
        // toasts a real message, so the button stays clickable and this
        // function is just bookkeeping.
        function syncRescheduleSaveButtonState() {
        }

        function bookingPositionEthPicker() {
            const picker = document.getElementById('booking_eth_picker');
            const input = document.getElementById(bookingEthAnchorInputId) || document.getElementById('booking_date_eth_visible');

            if (!picker || !input) {
                return;
            }

            const rect = input.getBoundingClientRect();
            picker.style.position = 'absolute';
            picker.style.top = (rect.bottom + window.scrollY) + 'px';
            picker.style.left = (rect.left + window.scrollX) + 'px';
            picker.style.zIndex = 10050;
        }

        function bookingRenderEthCalendar() {
            const grid = document.getElementById('booking_eth_grid');
            const yearLabel = document.getElementById('booking_eth_label_year');
            const monthLabel = document.getElementById('booking_eth_label_month');

            if (!grid) {
                return;
            }

            grid.innerHTML = '';

            const firstGregorian = bookingEthiopianToGregorian(bookingEthViewYear, bookingEthViewMonth, 1);
            const selectedGregorian = bookingDateFromGregorianString(bookingEthSelectedGregorianValue || $('#booking_date').val());
            const todayGregorian = bookingDateFromGregorianString(getTodayDateString());
            const todayEth = bookingGregorianToEthiopian(todayGregorian);

            yearLabel.innerText = bookingEthViewYear + ' - ' + firstGregorian.getFullYear();
            monthLabel.innerText = bookingEthMonths[bookingEthViewMonth - 1] + ' - ' + firstGregorian.toLocaleString('en-US', { month: 'long' });

            for (let i = 0; i < firstGregorian.getDay(); i++) {
                const empty = document.createElement('div');
                empty.className = 'booking-eth-day empty';
                grid.appendChild(empty);
            }

            for (let day = 1; day <= bookingEthMonthDays(bookingEthViewYear, bookingEthViewMonth); day++) {
                const cell = document.createElement('div');
                const gregorianDate = bookingEthiopianToGregorian(bookingEthViewYear, bookingEthViewMonth, day);
                const gregorianValue = bookingGregorianStringFromDate(gregorianDate);
                const isBackdate = gregorianDate < todayGregorian;

                cell.className = 'booking-eth-day';
                cell.innerHTML =
                    '<div class="booking-eth-day-main">' + day + '</div>' +
                    '<div class="booking-greg-day-small">' + gregorianDate.getDate() + '</div>';

                if (bookingEthViewYear === todayEth.year && bookingEthViewMonth === todayEth.month && day === todayEth.day) {
                    cell.classList.add('is-today');
                }

                if (selectedGregorian && gregorianValue === bookingGregorianStringFromDate(selectedGregorian)) {
                    cell.classList.add('is-selected');
                }

                if (isBackdate && !bookingEthAllowBackdates) {
                    cell.classList.add('disabled');
                } else {
                    cell.addEventListener('click', function () {
                        if (typeof bookingEthSelectCallback === 'function') {
                            bookingEthSelectCallback(gregorianValue);
                        } else {
                            bookingSetDateFromGregorian(gregorianValue);
                        }

                        $('#booking_eth_picker').hide();
                    });
                }

                grid.appendChild(cell);
            }
        }

        function bookingToggleEthPicker() {
            const picker = $('#booking_eth_picker');
            const currentDate = bookingDateFromGregorianString($('#booking_date').val()) || new Date();
            const currentEth = bookingGregorianToEthiopian(currentDate);

            bookingEthAnchorInputId = 'booking_date_eth_visible';
            bookingEthSelectedGregorianValue = $('#booking_date').val();
            bookingEthAllowBackdates = false;
            bookingEthSelectCallback = function (gregorianValue) {
                $('#bookingModal').data('rescheduleDateTouched', true);
                bookingSetDateFromGregorian(gregorianValue);
                syncBookingDateRules();
            };
            bookingEthSelectedDay = currentEth.day;
            bookingEthViewMonth = currentEth.month;
            bookingEthViewYear = currentEth.year;

            if (picker.parent()[0] !== document.body) {
                picker.appendTo(document.body);
            }

            if (picker.is(':visible')) {
                picker.hide();
                return;
            }

            bookingPositionEthPicker();
            bookingRenderEthCalendar();
            picker.show();
        }

        function bookingToggleNavigationEthPicker(anchorInput) {
            if (!bookingCalendar) {
                return;
            }

            const picker = $('#booking_eth_picker');
            const currentDate = bookingCalendar.getDate();
            const currentEth = bookingGregorianToEthiopian(currentDate);

            bookingEthAnchorInputId = anchorInput.id;
            bookingEthSelectedGregorianValue = bookingGregorianStringFromDate(currentDate);
            bookingEthAllowBackdates = true;
            bookingEthSelectCallback = function (gregorianValue) {
                bookingCalendar.gotoDate(gregorianValue);
                updateBookingTitle();
            };
            bookingEthSelectedDay = currentEth.day;
            bookingEthViewMonth = currentEth.month;
            bookingEthViewYear = currentEth.year;

            if (picker.parent()[0] !== document.body) {
                picker.appendTo(document.body);
            }

            if (picker.is(':visible')) {
                picker.hide();
                return;
            }

            bookingPositionEthPicker();
            bookingRenderEthCalendar();
            picker.show();
        }

        function bookingMoveEthMonth(step) {
            bookingEthViewMonth += step;

            if (bookingEthViewMonth > 13) {
                bookingEthViewMonth = 1;
                bookingEthViewYear++;
            }

            if (bookingEthViewMonth < 1) {
                bookingEthViewMonth = 13;
                bookingEthViewYear--;
            }

            bookingRenderEthCalendar();
        }

        function bookingMoveEthYear(step) {
            bookingEthViewYear += step;
            bookingRenderEthCalendar();
        }

        function syncBookingDateRules() {
            const todayDate = getTodayDateString();
            const selectedDate = $('#booking_date').val();
            const isSpaDirectBooking = $('input[name="spa_direct_booking"]').is(':checked');
            const hasSpaBookingMode = $('input[name="spa_booking_mode"]:checked').length > 0;
            // Once a booking is already Checked In, Salon must stay reachable so
            // the user can add Salon services to it, regardless of the (now
            // locked/uneditable) Spa Booking Mode. The same applies while
            // checking in a still-Booked booking — Salon services must be
            // addable as part of the Check-In flow itself.
            const isLockedCheckedIn = !!$('#bookingModal').data('lockBookingModeControls');
            const isCheckInMode = !!$('#bookingModal').data('checkInMode');
            const shouldDisableSalon = !isLockedCheckedIn && !isCheckInMode && hasSpaBookingMode && !isSpaDirectBooking;
            const $salonTab = $('#booking-salon-tab');

            $('#booking_date').attr('min', todayDate);

            if (useEthiopianBookingCalendar && selectedDate) {
                const visibleDate = $('#booking_date_eth_visible').val();
                const selectedEthDate = bookingGregorianToEthiopian(bookingDateFromGregorianString(selectedDate));
                const selectedEthValue = bookingFormatEthDate(selectedEthDate);

                if (visibleDate !== selectedEthValue) {
                    $('#booking_date_eth_visible').val(selectedEthValue);
                }
            } else if (useEthiopianBookingCalendar) {
                $('#booking_date_eth_visible').val('');
            }

            if (!$salonTab.data('original-href')) {
                $salonTab.data('original-href', '#booking-salon-pane');
            }

            $salonTab
                .toggleClass('disabled', !!shouldDisableSalon)
                .attr('aria-disabled', shouldDisableSalon ? 'true' : 'false')
                .data('disabled-message', 'Salon is unavailable when a Spa Booking Mode is selected. Enable Direct Check-in instead.');

            if (shouldDisableSalon) {
                $salonTab
                    .removeAttr('data-toggle')
                    .attr('href', 'javascript:void(0)');
                $('input[name="salon_direct_booking"]').prop('checked', false);
                syncSpaDirectBookingControls();
            } else {
                $salonTab
                    .attr('data-toggle', 'tab')
                    .attr('href', $salonTab.data('original-href'));
                $('input[name="salon_direct_booking"]').prop('checked', true);
                syncDirectBookingMode('salon');
                syncSpaDirectBookingControls();
            }

            if (shouldDisableSalon && $salonTab.hasClass('active')) {
                $('#booking-spa-tab').tab('show');
            }
        }

        $(document).ready(function () {
            // Covers the page's own JS setup (event binding, widget init)
            // below — cardSection itself isn't declared yet at this point
            // in the file (const, not hoisted), so #page-block is selected
            // directly here instead of through that variable.
            blockUI($('#page-block'), 'Loading Please Wait...');
            // Safety net: if a JS error anywhere in this (large) ready()
            // callback stops it short of the unblockUI() at the very end,
            // this guarantees the page still unblocks itself instead of
            // staying frozen.
            setTimeout(function () { unblockUI($('#page-block')); }, 8000);

            // The theme's global Waves ripple-effect script (app.js) auto-attaches
            // waves-effect/waves-float/waves-light to every plain .btn on the page
            // on load, including this one — that ripple/overlay is what washes the
            // button out during click/Save. Strip it back to a plain Bootstrap
            // .btn-info with no ripple.
            $('#saveBookingBtn').removeClass('waves-effect waves-float waves-light');

            $('#photoCaptureModal').on('hidden.bs.modal', function () {
                stopWebcam();
            });

            // Add Client form: clear a field's validation error as soon as the
            // user edits it (typing in a text/textarea field, or picking a new
            // option in a select/select2 field) instead of leaving it stuck
            // until the next save attempt.
            $(document).on('input change', '#frm_client input, #frm_client select, #frm_client textarea', function () {
                getBookingClientFieldErrorAnchor($(this)).next('.error-message').remove();
            });

            // Add Client form: live-format phone numbers and flag an invalid
            // format on blur, matching clients.blade.php's phone validation.
            $(document).on('input', '#frm_client .phone-input', function () {
                formatBookingClientPhone(this);
            });

            $(document).on('blur', '#frm_client .phone-input', function () {
                const isValid = !this.value || /^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(this.value);

                this.setCustomValidity(isValid ? '' : 'Please use format: +251-XXX-XX-XX-XX');

                if (!isValid && typeof toastr !== 'undefined') {
                    toastr.warning('Please use phone format: +251-XXX-XX-XX-XX');
                }
            });

            // Initialize selectpicker on frontdesk booking filters
            if ($.fn.selectpicker) {
                $('#booking_spa_status_filter, #booking_spa_mode_filter, #booking_spa_category_filter, #booking_status_filter, #booking_mode_filter, #booking_category_filter').each(function () {
                    $(this).selectpicker({ liveSearch: true, actionsBox: true });
                });

                $('.assignment-filter-select').each(function () {
                    $(this).selectpicker({ liveSearch: true, actionsBox: true });
                });

                $('.assignment-timing-filter-select').each(function () {
                    $(this).selectpicker({ liveSearch: true, actionsBox: true });
                });
            }

            // Search highlight helper for booking cards
            if (!$.fn.bookingHighlight) {
                $.fn.bookingHighlight = function (term) {
                    return this.each(function () {
                        const $el = $(this);
                        let orig = $el.data('_bh_orig');
                        if (orig === undefined) {
                            orig = $el.text();
                            $el.data('_bh_orig', orig);
                        }
                        if (!term) {
                            $el.html(orig);
                            return;
                        }
                        const escaped = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                        $el.html(orig.replace(new RegExp('(' + escaped + ')', 'gi'),
                            '<span class="booking-text-highlight">$1</span>'));
                    });
                };
            }

            function applyBookingHighlight(tableSelector, searchVal) {
                $(tableSelector).find(
                    '.booking-card-client-name, .booking-card-code, .booking-card-meta, ' +
                    '.booking-group-client-name, .booking-group-code, .booking-group-meta'
                ).bookingHighlight(searchVal);
            }

            // Filter event listeners
            let _bookingFilterTimer;
            $(document).on('input keyup', '#booking_spa_frontdesk_search, #booking_frontdesk_search', function () {
                clearTimeout(_bookingFilterTimer);
                _bookingFilterTimer = setTimeout(applyFrontdeskFilters, 250);
            });

            // Bind both the bootstrap-select event and the native change event so the
            // filters run even if selectpicker isn't initialised / doesn't emit its
            // custom event (was causing the status filter to have no effect).
            $(document).on('changed.bs.select change', '#booking_spa_status_filter, #booking_spa_mode_filter, #booking_spa_category_filter, #booking_status_filter, #booking_mode_filter, #booking_category_filter', function () {
                applyFrontdeskFilters();
            });

            $(document).on('input change', '#booking_spa_time_from, #booking_spa_time_to, #booking_time_from, #booking_time_to', function () {
                $(this).closest('.booking-time-input-wrap').toggleClass('has-value', !!$(this).val());
                applyFrontdeskFilters();
            });

            $(document).on('focus', '#booking_spa_time_from, #booking_spa_time_to, #booking_time_from, #booking_time_to', function () {
                $(this).closest('.booking-time-input-wrap').addClass('is-focused');
            });

            $(document).on('blur', '#booking_spa_time_from, #booking_spa_time_to, #booking_time_from, #booking_time_to', function () {
                $(this)
                    .closest('.booking-time-input-wrap')
                    .removeClass('is-focused')
                    .toggleClass('has-value', !!$(this).val());
            });

            $(document).on('dblclick', '#booking_spa_time_from, #booking_spa_time_to, #booking_time_from, #booking_time_to', function () {
                $(this).val('').trigger('change');
            });

            // Therapist tab's own filter toolbar — same event-binding pattern
            // as Frontdesk's above, targeting applyTherapistGridFilters()
            // instead of applyFrontdeskFilters().
            let _therapistFilterTimer;
            $(document).on('input keyup', '#therapist_spa_search, #therapist_salon_search', function () {
                clearTimeout(_therapistFilterTimer);
                _therapistFilterTimer = setTimeout(applyTherapistGridFilters, 250);
            });

            $(document).on('changed.bs.select change', '#therapist_spa_status_filter, #therapist_spa_mode_filter, #therapist_salon_status_filter, #therapist_salon_mode_filter', function () {
                applyTherapistGridFilters();
            });

            $(document).on('input change', '#therapist_spa_time_from, #therapist_spa_time_to, #therapist_salon_time_from, #therapist_salon_time_to', function () {
                $(this).closest('.booking-time-input-wrap').toggleClass('has-value', !!$(this).val());
                applyTherapistGridFilters();
            });

            $(document).on('focus', '#therapist_spa_time_from, #therapist_spa_time_to, #therapist_salon_time_from, #therapist_salon_time_to', function () {
                $(this).closest('.booking-time-input-wrap').addClass('is-focused');
            });

            $(document).on('blur', '#therapist_spa_time_from, #therapist_spa_time_to, #therapist_salon_time_from, #therapist_salon_time_to', function () {
                $(this)
                    .closest('.booking-time-input-wrap')
                    .removeClass('is-focused')
                    .toggleClass('has-value', !!$(this).val());
            });

            $(document).on('dblclick', '#therapist_spa_time_from, #therapist_spa_time_to, #therapist_salon_time_from, #therapist_salon_time_to', function () {
                $(this).val('').trigger('change');
            });

            if (typeof toastr !== 'undefined') {
                toastr.options = Object.assign({}, toastr.options || {}, {
                    positionClass: 'toast-top-center'
                });

                // Only ever show one toast at a time: dismiss any visible toast
                // before a new one is displayed. Stop any in-progress fade/slide
                // animation and empty the container's contents instantly — removing
                // the whole container (rather than just its children) causes a
                // visible flash/jump as toastr recreates it for the new toast.
                ['error', 'success', 'warning', 'info'].forEach(function (type) {
                    const originalToast = toastr[type];

                    toastr[type] = function () {
                        if (typeof toastr.clear === 'function') {
                            toastr.clear(null, { force: true });
                        }
                        $('#toast-container').stop(true, true).empty();
                        return originalToast.apply(this, arguments);
                    };
                });
            }

            $(document).on('click', '#booking_date_eth_visible', function (e) {
                e.stopPropagation();
                bookingToggleEthPicker();
            });

            $(document).on('click', '.frontdesk-booking-date-eth-visible', function (e) {
                e.stopPropagation();
                bookingToggleNavigationEthPicker(this);
            });

            $(document).on('click', '.booking-eth-month-prev', function (e) {
                e.stopPropagation();
                bookingMoveEthMonth(-1);
            });

            $(document).on('click', '.booking-eth-month-next', function (e) {
                e.stopPropagation();
                bookingMoveEthMonth(1);
            });

            $(document).on('click', '.booking-eth-year-prev', function (e) {
                e.stopPropagation();
                bookingMoveEthYear(-1);
            });

            $(document).on('click', '.booking-eth-year-next', function (e) {
                e.stopPropagation();
                bookingMoveEthYear(1);
            });

            $(document).on('click', function (e) {
                const picker = document.getElementById('booking_eth_picker');

                if (picker && picker.style.display !== 'none' && !$(e.target).closest('#booking_eth_picker, #booking_date_eth_visible, .frontdesk-booking-date-eth-visible').length) {
                    $('#booking_eth_picker').hide();
                }
            });

            $(window).on('resize scroll', function () {
                if ($('#booking_eth_picker').is(':visible')) {
                    bookingPositionEthPicker();
                }
            });

            // Plain-object stand-in for the FullCalendar instance this used to
            // be. FullCalendar's own grid rendering (`#booking_calendar`) is
            // gone — the Therapist tab now uses the same server-rendered
            // time-slot table Frontdesk uses — but `bookingCalendar` is still
            // the single shared "current date" state for the whole page
            // (Frontdesk's date-nav buttons, the Assignment tab's per-date
            // refresh, etc. all call bookingCalendar.getDate()/.prev()/...).
            // Keeping the same small interface here means none of those call
            // sites needed to change.
            bookingCalendar = {
                _date: new Date(),
                _listeners: [],
                getDate: function () {
                    return this._date;
                },
                _setDate: function (date) {
                    this._date = date;
                    this._listeners.forEach(function (cb) {
                        cb();
                    });
                },
                prev: function () {
                    const d = new Date(this._date);
                    d.setDate(d.getDate() - 1);
                    this._setDate(d);
                },
                next: function () {
                    const d = new Date(this._date);
                    d.setDate(d.getDate() + 1);
                    this._setDate(d);
                },
                today: function () {
                    this._setDate(new Date());
                },
                gotoDate: function (value) {
                    const d = bookingDateFromString(value);
                    if (d) {
                        this._setDate(d);
                    }
                },
                on: function (eventName, cb) {
                    if (eventName === 'datesSet') {
                        this._listeners.push(cb);
                    }
                },
                updateSize: function () {},
                changeView: function () {}
            };

            refreshBookingStatusSummary(formatBookingDateInput(bookingCalendar.getDate()));

            // Same jQuery BlockUI pattern used on spa_settings/services/clients —
            // blocks the whole page shell (#page-block, from layout.app1) while
            // an Assignment/Frontdesk/Therapist action is in flight.
            const cardSection = $('#page-block');
            // #page-block sits behind the Assign modal, which is full-screen —
            // blocking it while that modal is already open (Assign All,
            // Start/Finish/Undo Assignment) is invisible to the user, since the
            // modal fully covers it. Those actions block the modal's own body
            // instead, so the loading spinner (and, by contrast, the moment the
            // table swaps to the refreshed rows) is actually visible.
            function assignmentModalBlockTarget() {
                return $('#assignment_therapist_modal .modal-body');
            }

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

            // Frontdesk's category grid can run wider than the viewport
            // (Spa alone has 7 category columns) and only scrolls
            // horizontally via a scrollbar drag or a shift+wheel/trackpad
            // swipe — easy to miss. This lets a plain vertical mouse-wheel
            // scroll the grid sideways too, whenever it's actually
            // overflowing (so normal page scroll still works everywhere
            // else, and even here once the table isn't wider than its
            // container).
            $(document).on('wheel', '.frontdesk-table-scroll', function (e) {
                const el = this;

                if (el.scrollWidth <= el.clientWidth) {
                    return;
                }

                const orig = e.originalEvent || e;

                if (orig.deltaY === 0) {
                    return;
                }

                el.scrollLeft += orig.deltaY;
                e.preventDefault();
            });

            // Bootstrap 4 gives every modal (and its backdrop) the same
            // fixed z-index, so opening one modal on top of another already
            // open one (e.g. Assign on top of Assignment Information) lets
            // the first modal's own edges show above the new backdrop
            // wherever the new modal doesn't fully cover it. Bumping each
            // modal/backdrop's z-index by how many are already open keeps
            // stacked modals fitting cleanly over whatever is behind them.
            $(document).on('show.bs.modal', '.modal', function () {
                // #confirmationModal is the one shared, reusable confirm/reason
                // dialog every flow in this file opens on top of whatever modal
                // is already up (e.g. Undo Assignment, from inside the
                // full-screen Assign modal) — it always needs to end up above
                // every other modal, not just "one count higher than whatever
                // happened to already be open", so it gets a fixed, deliberately
                // out-of-range z-index instead of the normal count-based bump.
                const zIndex = this.id === 'confirmationModal'
                    ? 10500
                    : 1040 + (10 * $('.modal:visible').length);
                $(this).css('z-index', zIndex);
            });

            $(document).on('shown.bs.modal', '.modal', function () {
                const zIndex = parseInt($(this).css('z-index'), 10) || 1040;
                $('.modal-backdrop').not('.modal-stack-fixed').last()
                    .css('z-index', zIndex - 1)
                    .addClass('modal-stack-fixed');
            });

            function formatBookingDateInput(date) {
                const pad = n => String(n).padStart(2, '0');

                return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
            }

            function bookingDateFromString(value) {
                if (!value) {
                    return null;
                }

                const parts = value.toString().split('-').map(Number);

                if (parts.length !== 3 || parts.some(isNaN)) {
                    return null;
                }

                return new Date(parts[0], parts[1] - 1, parts[2]);
            }

            function formatBookingDisplayDate(value) {
                const date = value instanceof Date ? value : bookingDateFromString(value);

                if (!date) {
                    return bookingInfoValue(value);
                }

                if (useEthiopianBookingCalendar) {
                    return bookingFormatEthDate(bookingGregorianToEthiopian(date));
                }

                return formatBookingDateInput(date);
            }

            function syncBookingNavigationControls() {
                const currentDate = formatBookingDateInput(bookingCalendar.getDate());
                const todayStr = getTodayDateString();
                const isToday = currentDate === todayStr;
                const $todayButtons = $('#booking_today, .frontdesk-booking-today');

                $('.booking-date-picker').val(currentDate);
                // Today = solid primary. Any other date (past or future) = the
                // same transparent/outline button with a border — hover still
                // fills in normally, per Bootstrap's outline button behavior.
                $todayButtons
                    .removeClass('btn-primary btn-secondary btn-outline-secondary btn-outline-warning font-weight-bold')
                    .addClass(isToday ? 'btn-primary' : 'btn-outline-secondary')
                    .attr('aria-pressed', isToday ? 'true' : 'false');

                if (useEthiopianBookingCalendar) {
                    const currentEthDate = bookingFormatEthDate(bookingGregorianToEthiopian(bookingCalendar.getDate()));
                    $('.frontdesk-booking-date-eth-visible').val(currentEthDate);
                }
            }

            // ---- Therapist Timing (left side of the Assignment tab) ----
            // Combined Spa + Salon table (with a Type column), server-side
            // Yajra DataTable — matches the ajax/serverSide pattern used by
            // services.blade.php's #service_table_main instead of the old
            // fetch-then-.rows.add() client-side approach.
            let assignmentAttendanceSpaTable = null;
            let assignmentAttendanceSalonTable = null;
            let currentAssignmentDate = null;

            function assignmentAttendanceStatusBadge(status) {
                // "R" (Request) and "A" (Assignment) — the short codes from
                // the statuses table (ids 30/31) — get distinct colors.
                const statusClass = status === 'R'
                    ? 'status-request'
                    : (status === 'A' ? 'status-assignment' : 'status-draft');

                return `<span class="status-badge ${statusClass}">${bookingInfoEscape(status || 'N/A')}</span>`;
            }

            // Display-only relabeling for this badge — "In Service" reads as
            // "Started" and "Service Completed" reads as "Finished"
            // wherever this badge is used (Client Assignment table,
            // Assignment Information modal, Assign modal), without touching
            // the underlying status value itself (still "In Service" /
            // "Service Completed" everywhere else — Frontdesk cards,
            // Booking Information modal, filters, the actions log, etc. —
            // so nothing that matches/filters/logs on that exact string
            // breaks).
            const assignmentStatusBadgeLabels = {
                'In Service': 'Started',
                'Service Completed': 'Finished'
            };

            function assignmentCustomerStatusBadge(status) {
                // Reuses bookingStatusClass() (the same slug logic driving
                // Frontdesk's .booking-card-status colors) so "Checked In"
                // etc. shows the same color here as it does on Frontdesk.
                const slug = bookingStatusClass(status || 'Booked');
                const cssClass = slug === 'confirmed' ? 'status-confirmed-booking' : 'status-' + slug;
                const label = assignmentStatusBadgeLabels[status] || status || 'Booked';

                return `<span class="status-badge ${cssClass}">${bookingInfoEscape(label)}</span>`;
            }

            function createAssignmentAttendanceTable(tableId, categoryGroup) {
                if (!$.fn.DataTable || !$(tableId).length) {
                    return null;
                }

                if ($.fn.DataTable.isDataTable(tableId)) {
                    return $(tableId).DataTable();
                }

                const table = $(tableId).DataTable({
                    processing: true,
                    serverSide: true,
                    paging: true,
                    pageLength: 10,
                    lengthChange: true,
                    lengthMenu: [
                        [10, 25, 50, 100],
                        [10, 25, 50, 100]
                    ],
                    searching: true,
                    info: true,
                    // Locked to the server-provided Category + Punch In
                    // order so the RowGroup clustering below stays intact
                    // (client-driven re-sorting would break the grouping).
                    ordering: false,
                    pagingType: 'simple',
                    autoWidth: false,
                    responsive: true,
                    ajax: {
                        url: "{{ url('/booking/assignment-attendance-datatable') }}",
                        type: 'GET',
                        data: function (d) {
                            d.date = currentAssignmentDate || formatBookingDateInput(bookingCalendar.getDate());
                            d.category_group = categoryGroup;
                            d.status_filter = $('#assignment_timing_filter_status').val() || [];
                            d.punch_status_filter = $('#assignment_timing_filter_punch_status').val() || [];
                        }
                    },
                    dom:
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
                    language: {
                        emptyTable: 'No therapists found.',
                        info: 'Showing _START_ to _END_ of _TOTAL_ therapists',
                        infoEmpty: 'Showing 0 to 0 of 0 therapists',
                        search: '',
                        searchPlaceholder: 'Search...',
                        paginate: {
                            next: '<span class="dt-text">Next</span><i class="fa-solid fa-chevron-right dt-icon"></i>',
                            previous: '<i class="fa-solid fa-chevron-left dt-icon"></i><span class="dt-text">Prev</span>'
                        }
                    },
                    rowGroup: {
                        dataSrc: 'category_group_name'
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'fullname', name: 'fullname' },
                        { data: 'punch_in_time', name: 'punch_in_time' },
                        { data: 'punch_out_time', name: 'punch_out_time' },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false,
                            render: function (data) {
                                return assignmentAttendanceStatusBadge(data);
                            }
                        },
                        {
                            data: 'service_count',
                            name: 'service_count',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ]
                });

                initBookingInfoTableHighlight(table);

                return table;
            }

            function initAssignmentAttendanceTables() {
                assignmentAttendanceSpaTable = createAssignmentAttendanceTable('#assignmentAttendanceSpaTable', 'spa') || assignmentAttendanceSpaTable;
                assignmentAttendanceSalonTable = createAssignmentAttendanceTable('#assignmentAttendanceSalonTable', 'salon') || assignmentAttendanceSalonTable;
            }

            $(document).on('shown.bs.tab', '#assignment-timing-salon-tab, #assignment-timing-spa-tab', function () {
                if (assignmentAttendanceSpaTable) {
                    assignmentAttendanceSpaTable.columns.adjust();
                }
                if (assignmentAttendanceSalonTable) {
                    assignmentAttendanceSalonTable.columns.adjust();
                }
            });

            // Top-of-page stat-card row (Scheduled/ReScheduled/Expired/
            // Checked-in/Completed/Incomplete) — shared across Frontdesk,
            // Assignment and Therapist since they're all views onto the same
            // underlying bookings for bookingCalendar's current date. Called
            // from the handful of functions that already refresh those tabs
            // after a date change or a record-changing action, rather than
            // from every individual action handler.
            function refreshBookingStatusSummary(date) {
                const targetDate = date || formatBookingDateInput(bookingCalendar.getDate());

                $.get("{{ url('/booking/status-summary') }}", { date: targetDate })
                    .done(function (counts) {
                        counts = counts || {};
                        $('#booking_stat_booked').text(counts.booked || 0);
                        $('#booking_stat_confirmed').text(counts.confirmed || 0);
                        $('#booking_stat_checked_in').text(counts.checked_in || 0);
                        $('#booking_stat_assigned').text(counts.assigned || 0);
                        $('#booking_stat_started').text(counts.started || 0);
                        $('#booking_stat_finished').text(counts.finished || 0);
                        $('#booking_stat_cancelled').text(counts.cancelled || 0);
                        $('#booking_stat_rescheduled').text(counts.rescheduled || 0);
                    });
            }

            function refreshAssignmentAttendanceForDate(date, onDone) {
                currentAssignmentDate = date || formatBookingDateInput(bookingCalendar.getDate());

                initAssignmentAttendanceTables();

                const tables = [assignmentAttendanceSpaTable, assignmentAttendanceSalonTable].filter(Boolean);
                let pending = tables.length;

                if (!pending) {
                    if (typeof onDone === 'function') {
                        onDone();
                    }
                    return;
                }

                tables.forEach(function (table) {
                    table.ajax.reload(function () {
                        pending--;
                        if (pending <= 0 && typeof onDone === 'function') {
                            onDone();
                        }
                    }, false);
                });
            }

            // ---- Customer Assignment (right side of the Assignment tab) ----
            // Combined Spa + Salon table (with a Type column), same
            // server-side Yajra DataTable pattern as above.
            let assignmentCustomersTable = null;

            // Same breakpoint convention as services.blade.php's
            // isServiceMainTouchView() / cardcustom.css's .mobile-dt media
            // query — below this width the table renders as stacked cards,
            // where rowGroup's own group-header rows don't fit that layout
            // (they're a single spanning cell meant for a normal table row).
            function isAssignmentMobileView() {
                return window.matchMedia("(min-width: 300px) and (max-width: 768px)").matches;
            }

            // Tracked locally rather than read back from the RowGroup API
            // (no reliable "is it currently enabled" getter) — starts null
            // so the first sync always applies regardless of which state
            // it happens to match.
            let assignmentCustomersRowGroupEnabled = null;

            function syncAssignmentCustomersRowGroup() {
                if (!assignmentCustomersTable || !assignmentCustomersTable.rowGroup) {
                    return;
                }

                const shouldGroup = !isAssignmentMobileView();

                if (shouldGroup === assignmentCustomersRowGroupEnabled) {
                    return;
                }

                assignmentCustomersRowGroupEnabled = shouldGroup;
                assignmentCustomersTable.rowGroup().enable(shouldGroup);
                assignmentCustomersTable.draw(false);
            }

            function initAssignmentCustomerTable() {
                if (!$.fn.DataTable || !$('#assignmentCustomersTable').length) {
                    return null;
                }

                if ($.fn.DataTable.isDataTable('#assignmentCustomersTable')) {
                    return assignmentCustomersTable;
                }

                assignmentCustomersTable = $('#assignmentCustomersTable').DataTable({
                    processing: true,
                    serverSide: true,
                    paging: true,
                    pageLength: 50,
                    lengthChange: true,
                    lengthMenu: [
                        [10, 25, 50, 100],
                        [10, 25, 50, 100]
                    ],
                    searching: true,
                    info: true,
                    // Keep parent/child service rows in their natural (server-provided) order.
                    ordering: false,
                    pagingType: 'simple',
                    autoWidth: false,
                    // NOT DataTables' own Responsive extension — it fights
                    // with .mobile-dt's CSS-only "stack every column as a
                    // card" approach by instead hiding overflow columns
                    // (this table has 15) into a separate child row, which
                    // is exactly why the Action/info-icon column was
                    // floating on its own line instead of sitting beside
                    // Status. The surrounding .table-responsive wrapper div
                    // already gives desktop/tablet widths a horizontal-
                    // scroll fallback, so nothing is lost by leaving this off.
                    responsive: false,
                    // At least 50 rows worth of height before it scrolls
                    // internally, header staying pinned, instead of the
                    // whole page growing to fit however many rows loaded.
                    scrollY: '60vh',
                    // scrollY alone still splits the table into a separate
                    // scrollHead/scrollBody pair internally (that's what
                    // pins the header), but without scrollX DataTables never
                    // wires up the listener that keeps their horizontal
                    // scroll position in sync — the body (which does have
                    // its own overflow-x from DataTables' default CSS) could
                    // scroll independently of the header, which stayed put.
                    // 15 columns means this table needs horizontal scroll
                    // regardless, so this is required, not optional.
                    scrollX: true,
                    scrollCollapse: true,
                    // Groups every row belonging to the same booking (a
                    // multi-service client, or a walk-in group's several
                    // clients) under one header instead of them just
                    // happening to sit next to each other — booking_code_
                    // group (unlike booking_code_only/_display) is never
                    // blanked for a child row, so it's what's actually safe
                    // to group by. Always shown (even for a single-row
                    // booking), since the Booking # column is gone now —
                    // this group header is the only place that code shows.
                    rowGroup: {
                        dataSrc: 'booking_code_group'
                    },
                    ajax: {
                        url: "{{ url('/booking/assignment-customers-datatable') }}",
                        type: 'GET',
                        data: function (d) {
                            d.date = currentAssignmentDate || formatBookingDateInput(bookingCalendar.getDate());
                            d.type_filter = $('#assignment_filter_type').val() || [];
                            d.status_filter = $('#assignment_filter_status').val() || [];
                            d.booking_mode_filter = $('#assignment_filter_booking_mode').val() || [];
                            d.floor_filter = $('#assignment_filter_floor').val() || [];
                            d.therapist_filter = $('#assignment_filter_therapist').val() || [];
                        }
                    },
                    dom:
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
                    language: {
                        emptyTable: 'No confirmed customers found.',
                        info: 'Showing _START_ to _END_ of _TOTAL_ customers',
                        infoEmpty: 'Showing 0 to 0 of 0 customers',
                        search: '',
                        searchPlaceholder: 'Search...',
                        paginate: {
                            next: '<span class="dt-text">Next</span><i class="fa-solid fa-chevron-right dt-icon"></i>',
                            previous: '<i class="fa-solid fa-chevron-left dt-icon"></i><span class="dt-text">Prev</span>'
                        }
                    },
                    columns: [
                        { data: 'row_number', name: 'row_number', orderable: false, searchable: false },
                        { data: 'booking_code_display', name: 'booking_code_display' },
                        { data: 'type_label', name: 'type_label' },
                        { data: 'direct_booking', name: 'direct_booking' },
                        { data: 'service_name', name: 'service_name' },
                        { data: 'service_time', name: 'service_time' },
                        { data: 'checked_in_at', name: 'checked_in_at' },
                        { data: 'floor', name: 'floor' },
                        { data: 'room_name', name: 'room_name' },
                        { data: 'selection_mode', name: 'selection_mode' },
                        {
                            data: 'therapist_name',
                            name: 'therapist_name',
                            // Same info icon the Assign modal's own Therapist
                            // field and the Assignment Booking Info modal's
                            // Client Assignment table already use — opens
                            // Employee Information (today's work-done history)
                            // for whichever therapist this row has, via the
                            // .assignment-employee-info-btn delegated handler.
                            render: function (data, type, row) {
                                const name = bookingInfoEscape(data || 'N/A');
                                return row.therapists_id
                                    ? `<a href="javascript:void(0)" class="assignment-employee-info-btn" data-employee-id="${row.therapists_id}" title="Therapist Work Info"><i class="fa-regular fa-circle-info"></i></a> ${name}`
                                    : name;
                            }
                        },
                        { data: 'service_start_time', name: 'service_start_time' },
                        { data: 'service_finish_time', name: 'service_finish_time' },
                        {
                            data: 'status_name',
                            name: 'status_name',
                            render: function (data) {
                                return assignmentCustomerStatusBadge(data);
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],
                    // Same mobile-dt convention as services.blade.php's
                    // #service_table_main — stamps each cell with its own
                    // column header text as data-title, which cardcustom.css
                    // turns into a label on narrow screens (thead hidden,
                    // each row rendered as a card of label/value pairs).
                    drawCallback: function () {
                        this.api().columns().every(function () {
                            var column = this;
                            var header = $(column.header()).text().trim();

                            $(column.nodes()).each(function () {
                                $(this).attr('data-title', header);
                            });
                        });
                    },
                    initComplete: function () {
                        syncAssignmentCustomersRowGroup();
                    }
                });

                initBookingInfoTableHighlight(assignmentCustomersTable);

                // Re-check on resize/rotation (debounced) — rowGroup's own
                // group-header rows don't fit the .mobile-dt card layout,
                // so it's switched off below the same breakpoint that
                // layout kicks in at.
                let assignmentRowGroupResizeTimer = null;
                $(window).off('resize.assignmentRowGroup').on('resize.assignmentRowGroup', function () {
                    clearTimeout(assignmentRowGroupResizeTimer);
                    assignmentRowGroupResizeTimer = setTimeout(syncAssignmentCustomersRowGroup, 200);
                });

                return assignmentCustomersTable;
            }

            function refreshAssignmentCustomersForDate(date, onDone) {
                currentAssignmentDate = date || formatBookingDateInput(bookingCalendar.getDate());

                const table = initAssignmentCustomerTable();
                // Therapist options are scoped to the visible date, so they
                // need refreshing every time it changes — unlike Floor,
                // which is the same regardless of date.
                loadAssignmentFilterTherapistOptions(currentAssignmentDate);
                refreshBookingStatusSummary(currentAssignmentDate);

                if (table) {
                    table.ajax.reload(function () {
                        if (typeof onDone === 'function') {
                            onDone();
                        }
                    }, false);
                } else if (typeof onDone === 'function') {
                    onDone();
                }
            }

            // Client Assignment table filters — Floor is loaded once (it
            // doesn't depend on date); Therapist is reloaded whenever the
            // visible date changes via refreshAssignmentCustomersForDate().
            function loadAssignmentFilterFloorOptions() {
                const $select = $('#assignment_filter_floor');

                $.get("{{ url('/spa-settings/floors') }}")
                    .done(function (response) {
                        const floors = (response.floors || []).filter(function (f) {
                            return (f.status || 'Active') === 'Active';
                        });

                        const options = floors.map(function (f) {
                            return `<option value="${bookingInfoEscape(f.name)}">${bookingInfoEscape(f.name)}</option>`;
                        }).join('');

                        $select.html(options);
                        refreshSelectpicker($select);
                    })
                    .fail(function () {
                        $select.html('');
                        refreshSelectpicker($select);
                    });
            }

            function loadAssignmentFilterTherapistOptions(date) {
                const $select = $('#assignment_filter_therapist');
                const currentValues = $select.val() || [];

                $.get("{{ url('/booking/assignment-therapist-filter-options') }}", { date: date })
                    .done(function (response) {
                        const therapists = response.therapists || [];

                        const options = therapists.map(function (t) {
                            return `<option value="${t.id}">${bookingInfoEscape(t.name)}</option>`;
                        }).join('');

                        $select.html(options);

                        // Keep whichever previously-picked therapists are
                        // still in the new list selected across a date-nav
                        // refresh, instead of silently keeping a now-invalid
                        // id filtered on nothing.
                        const stillValid = currentValues.filter(function (v) {
                            return $select.find('option[value="' + v + '"]').length;
                        });
                        if (stillValid.length) {
                            $select.val(stillValid);
                        }

                        refreshSelectpicker($select);
                    })
                    .fail(function () {
                        $select.html('');
                        refreshSelectpicker($select);
                    });
            }

            function refreshSelectpicker($select) {
                if ($.fn.selectpicker) {
                    $select.selectpicker('refresh');
                }
            }

            // Bind both the bootstrap-select event and the native change event
            // (same reasoning as the Frontdesk filters above) so this still
            // works even if selectpicker isn't initialised.
            $(document).on('changed.bs.select change', '.assignment-filter-select', function () {
                if (assignmentCustomersTable) {
                    assignmentCustomersTable.ajax.reload(null, false);
                }
            });

            $('#assignment_filter_clear_btn').on('click', function () {
                const $filters = $('.assignment-filter-select').val([]);

                if ($.fn.selectpicker) {
                    $filters.selectpicker('refresh');
                }

                if (assignmentCustomersTable) {
                    assignmentCustomersTable.ajax.reload(null, false);
                }
            });

            // Therapist Timing's Status/Punch Status filters are shared by
            // both the Spa and Salon tables (one toolbar above both tabs),
            // so a change here reloads whichever of the two is currently
            // initialized.
            $(document).on('changed.bs.select change', '.assignment-timing-filter-select', function () {
                if (assignmentAttendanceSpaTable) {
                    assignmentAttendanceSpaTable.ajax.reload(null, false);
                }
                if (assignmentAttendanceSalonTable) {
                    assignmentAttendanceSalonTable.ajax.reload(null, false);
                }
            });

            $('#assignment_timing_filter_clear_btn').on('click', function () {
                const $filters = $('.assignment-timing-filter-select').val([]);

                if ($.fn.selectpicker) {
                    $filters.selectpicker('refresh');
                }

                if (assignmentAttendanceSpaTable) {
                    assignmentAttendanceSpaTable.ajax.reload(null, false);
                }
                if (assignmentAttendanceSalonTable) {
                    assignmentAttendanceSalonTable.ajax.reload(null, false);
                }
            });

            // Clones the frontdesk booking card's "open Booking Information modal"
            // flow, but driven by a bookingId (from the Customer Assignment
            // table's info-icon Action button) instead of reading a card's data
            // attributes — same modal, same population/render calls.
            function openBookingInfoModalForBookingId(bookingId, typeLabel) {
                if (!bookingId) {
                    return;
                }

                $('.dropdown-menu.show').removeClass('show');
                activeBookingInfoCard = null;
                activeBookingInfoId = bookingId;

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(bookingId) + "/details",
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        const booking = response.booking || {};
                        activeBookingInfoStatusId = booking.status_id;

                        $('#booking_info_title').text('Booking Information ');
                        setBookingInfoStatus(booking.status_name, activeBookingInfoStatusId, booking.booking_code);
                        $('#booking_info_date').text(
                            useEthiopianBookingCalendar && booking.booking_date_ethiopian
                                ? booking.booking_date_ethiopian
                                : formatBookingDisplayDate(booking.booking_date)
                        );
                        $('#booking_info_remark').text(bookingInfoValue(booking.remark));

                        const bookingInfoTabType = String(typeLabel || '').toLowerCase() === 'salon' ? 'salon' : 'spa';
                        $('#booking_info_modal').data('active-booking-type', bookingInfoTabType);

                        renderBookingInfoDetails(response.items || [], booking);
                        syncBookingInfoActions();

                        $('#DetailsCollapse_booking_info').collapse('show');
                        $('#bookingInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                        $('#booking_info_modal').modal('show');
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking information.');
                        }
                    }
                });
            }

            // ---- Assignment Booking Information modal ----
            // A dedicated copy of the Frontdesk modal above for the Customer
            // Assignment table's info icon, keyed by its own state (there is
            // no Frontdesk card element behind it) and with a trimmed
            // Actions dropdown (View User Log, Assign, Start Service — no
            // Confirm/Edit/Check In/Cancel/Undo/Reschedule; Reschedule stays
            // Frontdesk-only).
            let activeAssignmentBookingId = null;
            let activeAssignmentBookingStatusId = null;
            let activeAssignmentServiceId = null;
            let activeAssignmentTypeLabel = '';
            // Cached from the last openAssignmentBookingInfoModal() load so
            // the Assign modal can build one picker per client/service that
            // still needs a therapist, not just the row that was clicked.
            let activeAssignmentBookingItems = [];
            // Cached the same way, so the Assign modal's own Basic
            // Information card can show Booking #/Date/Status/Remark
            // without a second round-trip to /booking/{id}/details.
            let activeAssignmentBookingInfo = null;
            // "Back to Checked In" (undo-assign-therapist) clears floor/
            // room/start time from the row so it can render as pending
            // (editable) again — see the backend for why that can't be
            // avoided — but the values it clears are stashed here (keyed by
            // booking_service_id, from the undo endpoint's own response) so
            // the reopened pending row can be pre-filled with what was
            // there before instead of starting blank. One-shot: consumed
            // and deleted the moment that row's pending card is built.
            let assignmentUndoPreservedValues = {};

            // Start Service / Finish Service / Undo Assignment moved into
            // the Assign modal's own footer buttons, operating on whichever
            // row(s) are checked there rather than a single "active
            // service" here — so "Manage Assignment" (which opens
            // that modal) is always available, not conditionally hidden
            // per-state the way the old single-action "Assign" item was.
            function syncAssignmentBookingInfoActions() {
                $('#assignment_booking_assign_therapist_action').show();

                const hasAssignedItem = (activeAssignmentBookingItems || []).some(function (item) {
                    return !!item.floor;
                });
                $('#assignment_booking_print_action').closest('li').toggle(hasAssignedItem);
            }

            // Renders one row per booking_service item — Client, Type,
            // Booking Mode, Floor, Room, etc. — the same fields shown on the
            // Client Assignment table, so this modal reads as "this
            // booking's rows from that table" instead of a separate
            // Spa/Salon breakdown.
            function renderAssignmentBookingInfoRows(items, bodySelector, emptyText) {
                const $body = $(bodySelector);
                $body.empty();

                if (!items || !items.length) {
                    $body.html(
                        `<tr>
                            <td class="text-center text-muted p-1" colspan="15">${emptyText}</td>
                        </tr>`
                    );
                    return;
                }

                let parentRowNumber = 0;

                items.forEach(function (item) {
                    const rowNumber = item.is_child ? '<i class="fa fa-turn-down-right text-info"></i>' : (++parentRowNumber);
                    const isWithoutService = !!item.without_service;
                    const typeLabel = String(item.booking_type || '').toLowerCase() === 'salon' ? 'Salon' : 'Spa';
                    const bookingModeText = item.direct_booking ? 'Direct' : 'Booking';
                    const serviceText = isWithoutService
                        ? '<span class="text-warning font-weight-bold">Without service</span>'
                        : (item.service_name ? bookingInfoEscape(item.service_name) : '<span class="text-muted">N/A</span>');
                    // Same Therapist Work Info icon/title the Assign modal's
                    // own Therapist select uses (assignmentTherapistFieldLabelWithInfo())
                    // — .assignment-employee-info-btn's delegated click handler
                    // already opens the Employee Info modal for whatever
                    // employee id it's given, this just gives it a row to
                    // attach to here.
                    const therapistText = isWithoutService
                        ? '<span class="text-muted">—</span>'
                        : bookingInfoEscape(item.therapist_name || 'N/A') + (item.therapists_id
                            ? ` <a href="javascript:void(0)" class="assignment-employee-info-btn" data-employee-id="${item.therapists_id}" title="Therapist Work Info"><i class="fa-regular fa-circle-info"></i></a>`
                            : '');
                    const statusCell = isWithoutService
                        ? '<span class="text-muted">—</span>'
                        : assignmentCustomerStatusBadge(assignmentServiceStatusLabel(item));
                    // Material issue info + per-row Print are only
                    // meaningful once a service has actually been through
                    // Assign (floor set) — same gate the old Actions > Issue
                    // dropdown item used. Same info-icon convention as the
                    // .assignment-customer-info-btn link that opens this
                    // whole modal (and clients.blade.php's per-row "View"
                    // icon) — plain anchors with themed icons, not
                    // button-styled ones.
                    const actionsCell = (!isWithoutService && item.floor)
                        ? `<a href="javascript:void(0)" class="assignment-row-material-issue-btn" data-service-id="${item.id}" title="Treatment Package Info">
                               <i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                           </a>
                           <a href="javascript:void(0)" class="assignment-row-print-btn ml-1" data-service-id="${item.id}" title="Print Ticket">
                               <i class="fa-solid fa-print fa-xl" style="color: #7367f0;"></i>
                           </a>`
                        : '<span class="text-muted">—</span>';

                    const row = `
                        <tr class="${item.is_child ? 'booking-child-service-row' : ''}">
                            <td class="font-weight-bold text-center">${rowNumber}</td>
                            <td>${bookingInfoClientText(item)}</td>
                            <td>${typeLabel}</td>
                            <td>${bookingModeText}</td>
                            <td>${serviceText}</td>
                            <td>${bookingInfoEscape(bookingInfoTitle(item.selection_mode || 'assignment'))}</td>
                            <td>${therapistText}</td>
                            <td>${bookingInfoEscape(item.display_time || 'N/A')}</td>
                            <td>${bookingInfoEscape(formatAssignmentDateTime(item.checked_in_at, 'time'))}</td>
                            <td>${bookingInfoEscape(item.floor || 'N/A')}</td>
                            <td>${bookingInfoEscape(item.room_name || 'N/A')}</td>
                            <td>${assignmentStartTimeCell(item)}</td>
                            <td>${bookingInfoEscape(formatAssignmentDateTime(item.service_finish_time, 'time'))}</td>
                            <td class="text-center">${statusCell}</td>
                            <td class="text-center">${actionsCell}</td>
                        </tr>
                    `;

                    $body.append(row);
                });
            }

            function renderAssignmentBookingInfoDetails(items, booking) {
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#assignmentBookingInfoDetailsTable')) {
                    $('#assignmentBookingInfoDetailsTable').DataTable().destroy();
                }

                const details = items || [];

                renderAssignmentBookingInfoRows(details, '#assignment_booking_info_details_body', 'No client assignment details found.');
                $('#assignment-booking-info-details-count').text('(' + details.length + ')');

                initBookingInfoDetailsTable('#assignmentBookingInfoDetailsTable');
                setTimeout(function () {
                    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#assignmentBookingInfoDetailsTable')) {
                        $('#assignmentBookingInfoDetailsTable').DataTable().columns.adjust();
                    }
                }, 0);
            }

            // Formats a raw "YYYY-MM-DD" or "YYYY-MM-DD HH:mm:ss" value from
            // the API into a display date/time — used across the Assignment
            // and Employee Information modals.
            function formatAssignmentDateTime(value, mode) {
                if (!value) {
                    return 'N/A';
                }

                const date = new Date(String(value).replace(' ', 'T'));

                if (isNaN(date.getTime())) {
                    return 'N/A';
                }

                if (mode === 'date') {
                    return date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
                }

                return date.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit', hour12: true });
            }

            // Actual elapsed time (start -> finish), not the booked/planned
            // duration — only meaningful once a service is actually
            // Finished, since service_finish_time is what marks that.
            function assignmentServiceTimeUsed(item) {
                if (!item.service_start_time || !item.service_finish_time) {
                    return 'N/A';
                }

                const start = new Date(String(item.service_start_time).replace(' ', 'T'));
                const finish = new Date(String(item.service_finish_time).replace(' ', 'T'));

                if (isNaN(start.getTime()) || isNaN(finish.getTime())) {
                    return 'N/A';
                }

                const totalMinutes = Math.max(0, Math.round((finish.getTime() - start.getTime()) / 60000));
                const hours = Math.floor(totalMinutes / 60);
                const minutes = totalMinutes % 60;

                if (hours > 0) {
                    return hours + 'h ' + minutes + 'm';
                }

                return minutes + ' min';
            }

            // service_start_time is only set once Start Service actually
            // runs — shown as N/A until then, even though an already-
            // Assigned row has a planned_start_time (the time staff picked
            // at Assign) sitting on it, so this column never reads as the
            // service already being under way before it actually is.
            function assignmentStartTimeCell(item) {
                if (item.service_start_time) {
                    return bookingInfoEscape(formatAssignmentDateTime(item.service_start_time, 'time'));
                }

                return 'N/A';
            }


            function openAssignmentBookingInfoModal(bookingId, typeLabel, serviceId, onLoaded) {
                if (!bookingId) {
                    return;
                }

                $('.dropdown-menu.show').removeClass('show');
                activeAssignmentBookingId = bookingId;
                activeAssignmentServiceId = serviceId || null;
                activeAssignmentTypeLabel = typeLabel || '';

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(bookingId) + "/details",
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        const booking = response.booking || {};
                        const allItems = response.items || [];

                        // A booking can now hold several independent clients
                        // as separate top-level rows (a walk-in group seeded
                        // via BookingSeeder) — show only the client/service
                        // group the opened row actually belongs to (itself,
                        // its own parent, and its own children), not every
                        // other client that happens to share the same
                        // booking id. Both this modal's own table and the
                        // Assign modal (which reads activeAssignmentBookingItems
                        // too) inherit the same scoping this way.
                        const openedItem = allItems.find(function (item) {
                            return String(item.id) === String(serviceId);
                        });
                        const groupRootId = openedItem
                            ? String(openedItem.parent_booking_services_id || openedItem.id)
                            : null;
                        const items = groupRootId
                            ? allItems.filter(function (item) {
                                return String(item.id) === groupRootId || String(item.parent_booking_services_id) === groupRootId;
                            })
                            : allItems;

                        activeAssignmentBookingStatusId = booking.status_id;
                        activeAssignmentBookingItems = items;
                        activeAssignmentBookingInfo = booking;

                        const activeServiceItem = items.find(function (item) {
                            return String(item.id) === String(activeAssignmentServiceId);
                        });

                        $('#assignment_booking_info_title').text('Assinment Information');
                        // The status pill this used to be concatenated into
                        // is hidden for now (see CSS) — shown as its own
                        // span instead, so the booking code stays visible
                        // in the header either way.
                        $('#assignment_booking_info_code').text(bookingInfoValue(booking.booking_code));
                        setBookingInfoStatus(booking.status_name, activeAssignmentBookingStatusId, booking.booking_code, '#assignment_booking_info_status');
                        $('#assignment_booking_info_date').text(
                            useEthiopianBookingCalendar && booking.booking_date_ethiopian
                                ? booking.booking_date_ethiopian
                                : formatBookingDisplayDate(booking.booking_date)
                        );
                        $('#assignment_booking_info_remark').text(bookingInfoValue(booking.remark));
                        $('#assignment_booking_info_service_date').text(
                            activeServiceItem ? formatAssignmentDateTime(activeServiceItem.booking_date, 'date') : 'N/A'
                        );
                        // client_name lives on the group's own parent/primary
                        // row (child rows have it blanked, since "Client"
                        // shows "Same client" for those instead) — look at
                        // the group's root row rather than activeServiceItem,
                        // which can itself be a child service.
                        const groupRootItem = items.find(function (item) {
                            return !item.parent_booking_services_id;
                        }) || activeServiceItem;
                        $('#assignment_booking_info_booked_by').text(
                            groupRootItem ? bookingInfoValue(groupRootItem.client_name) : 'N/A'
                        );

                        renderAssignmentBookingInfoDetails(items, booking);
                        syncAssignmentBookingInfoActions();

                        $('#AssignmentDetailsCollapse_booking_info').collapse('show');
                        $('#assignmentBookingInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                        $('#assignment_booking_info_modal').modal('show');

                        if (typeof onLoaded === 'function') {
                            onLoaded();
                        }
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking information.');
                        }
                    }
                });
            }

            $('#assignment_booking_view_log_action').on('click', function (e) {
                e.preventDefault();

                if (!activeAssignmentBookingId) {
                    return;
                }

                const $action = $(this);
                $action.addClass('disabled').attr('aria-disabled', 'true');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(activeAssignmentBookingId) + "/actions",
                    type: 'GET',
                    success: function (response) {
                        const actions = response.actions || [];
                        $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> User Log Information');
                        $("#action-log-status-lbl").attr('class', 'slide_form_title info_modal_title_lbl').text('');
                        $("#action-log-universal-modal").modal('show');

                        if (!actions.length) {
                            $("#universal-action-log-canvas").html(
                                '<div class="text-center p-3 text-muted">No activity data found.</div>'
                            );
                            return;
                        }

                        setminilog(actions, '#universal-action-log-canvas');
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking user log.');
                        }
                    },
                    complete: function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                    }
                });
            });

            $(document).on('click', '.assignment-customer-info-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                $('#assignmentCustomersTable tbody tr').removeClass('active-row');
                $(this).closest('tr').addClass('active-row');

                openAssignmentBookingInfoModal(
                    $(this).data('booking-id'),
                    $(this).data('type-label'),
                    $(this).data('service-id')
                );
            });

            // Floor options come from Spa Settings > Floors (not hardcoded)
            // so front desk/managers can add, rename, or retire floors
            // without a code change. Shared across every item block in the
            // Assign modal — unlike therapists/rooms, floor choices aren't
            // scoped to a category.
            function loadAssignmentFloorOptionsInto($select, presetValue) {
                return $.get("{{ url('/spa-settings/floors') }}")
                    .done(function (response) {
                        const floors = (response.floors || []).filter(function (f) {
                            return (f.status || 'Active') === 'Active';
                        });

                        const options = floors.map(function (f) {
                            return `<option value="${bookingInfoEscape(f.name)}">${bookingInfoEscape(f.name)}</option>`;
                        }).join('');

                        $select.html('<option value="">Select floor</option>' + options);

                        if (presetValue) {
                            $select.val(presetValue);
                        }

                        refreshSelectpicker($select);
                    })
                    .fail(function () {
                        $select.html('<option value="">Select floor</option>');
                        refreshSelectpicker($select);
                    });
            }

            // Rooms are scoped to the booking service's own category (unlike
            // floors, which apply everywhere) — some categories (Salon ones
            // like Barbershop, Nail) have no rooms configured yet, so the
            // select is disabled with a placeholder rather than demanding a
            // pick that doesn't exist (disabled, not hidden, so every row
            // keeps the same columns in the table).
            function loadAssignmentRoomOptionsInto(serviceId, $select, presetValue) {
                return $.get("{{ url('/booking/assignment-available-rooms') }}", { booking_service_id: serviceId })
                    .done(function (response) {
                        const rooms = response.rooms || [];

                        if (!rooms.length) {
                            $select.html('<option value="">No room required</option>').prop('disabled', true);
                            refreshSelectpicker($select);
                            return;
                        }

                        const options = rooms.map(function (r) {
                            return `<option value="${r.id}">${bookingInfoEscape(r.label)}</option>`;
                        }).join('');

                        $select.html('<option value="">Select room</option>' + options).prop('disabled', false);

                        if (presetValue) {
                            $select.val(String(presetValue));
                        }

                        refreshSelectpicker($select);
                    })
                    .fail(function () {
                        $select.html('<option value="">Select room</option>').prop('disabled', false);
                        refreshSelectpicker($select);
                    });
            }

            // Same endpoint as the existing/pending-row Therapist loader in
            // openAssignTherapistPicker() below, but scoped by category_id/
            // booking_type/date instead of a real booking_services id — a
            // brand-new "+ Add Service" row has no such row yet to look
            // that up from (same category_id fallback
            // assignmentAvailableRooms()/loadAssignmentRoomOptionsInto()
            // already use for the exact same reason). Punched-in/skill-
            // filtered and earliest-punch-in-first, same as every other
            // row's Therapist select — not the unfiltered full roster this
            // used to show.
            function loadAssignmentTherapistOptionsByCategoryInto(categoryId, bookingType, $select) {
                const bookingDate = (activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_date) || '';

                return $.get("{{ url('/booking/assignment-available-therapists') }}", {
                    category_id: categoryId,
                    booking_type: bookingType,
                    date: bookingDate
                })
                    .done(function (response) {
                        const therapists = response.therapists || [];

                        if (!therapists.length) {
                            // "No punched-in" only actually explains the gap
                            // when that's still required — with the setting
                            // off, an empty list means no active employee is
                            // skilled for this category at all.
                            const emptyText = requirePunchInTherapist
                                ? 'No punched-in therapist available'
                                : 'No therapist available for this category';
                            $select.html('<option value="">' + emptyText + '</option>').prop('disabled', true);
                            refreshSelectpicker($select);
                            return;
                        }

                        const options = therapists.map(function (t) {
                            const punchIn = t.punch_in_display && t.punch_in_display !== '-' ? ' (' + t.punch_in_display + ')' : '';
                            // "Mini previous work" — how many services this
                            // therapist already has today, visible before
                            // picking rather than only warned about after.
                            // Also stashed as data-* on the option itself
                            // (not just shown in the label text) so the
                            // Assign confirmation step can read it back by
                            // the currently-selected option, without a
                            // second round trip.
                            const workedToday = t.services_today ? ' · ' + t.services_today + ' today' : '';
                            // Warning-colored once already worked today, plain
                            // (black) otherwise — same signal as workedToday's
                            // text, just visible at a glance in the closed/
                            // open dropdown instead of only readable in the
                            // label. bootstrap-select carries an <option>'s
                            // class onto the <a> it renders, so plain
                            // Bootstrap utility classes work here same as
                            // anywhere else in the app.
                            const optionClass = t.services_today ? ' class="text-warning font-weight-bold"' : '';
                            return '<option value="' + t.id + '"' + optionClass + ' data-name="' + bookingInfoEscape(t.name) + '" data-services-today="' + (t.services_today || 0) + '" data-busy-with="' + bookingInfoEscape(t.busy_with || '') + '">' + bookingInfoEscape(t.name) + punchIn + workedToday + '</option>';
                        }).join('');

                        $select.html('<option value="">Select therapist</option>' + options).prop('disabled', false);
                        refreshSelectpicker($select);
                    })
                    .fail(function () {
                        $select.html('<option value="">Failed to load therapists</option>').prop('disabled', true);
                        refreshSelectpicker($select);
                    });
            }

            // ---- Therapist assignment (every pending service on the booking) ----
            // A booking with two clients (or one client with two services)
            // can need a therapist for each. This builds one independent
            // Therapist/Floor/Room/Remark picker per client/service that's
            // still missing a therapist (skipping ones already assigned or
            // marked "without service"), with the same read-only Client/Type/
            // Booking Mode/Service/Booked Time/Check-in Time columns as the
            // Client Assignment table so each row is identifiable, then
            // submits every filled-in row together via "Assign All".
            // A row with no available therapist can't actually be submitted
            // (its therapist select stays disabled) — lock its checkbox off
            // so it can't be checked in even by hand.
            function markAssignmentRowUnavailable(block) {
                block.$block.find('.assignment-therapist-item-select-row').prop('checked', false).prop('disabled', true);
            }


            // Read-only card for a service that's already been through
            // Assign (floor set) — Checked In cards use the editable form
            // built below instead. Therapist/Floor/Room/Start Time show as
            // plain text (re-editing an in-progress/finished service
            // through the same select+submit flow "Assign" uses isn't
            // offered — that's what the footer's Back to.../Undo buttons
            // are for); Status and the material issue info icon are the
            // two things only this card has. Selectable via the same
            // checkbox as pending cards so Start/Finish/Undo can target
            // it, tagged with its own state so those actions know which
            // cards they're actually allowed to touch.
            function renderAssignmentTherapistExistingRow(item, rowNumber) {
                const typeLabel = String(item.booking_type || '').toLowerCase() === 'salon' ? 'Salon' : 'Spa';
                const bookingModeText = item.direct_booking ? 'Direct' : 'Booking';
                const statusLabel = assignmentServiceStatusLabel(item);
                // Checked first — a cancelled service (see
                // cancelBookingService()) can only ever have been cancelled
                // before it started, so it'd otherwise fall through to
                // 'assigned' here and show Manage Assignment's "Back to
                // Checked In" Undo instead of "Uncancel".
                const state = item.cancelled_at
                    ? 'cancelled'
                    : (item.service_finish_time ? 'finished' : (item.service_start_time ? 'started' : 'assigned'));
                const actionsCell = `<a href="javascript:void(0)" class="assignment-row-material-issue-btn" data-service-id="${item.id}" title="Treatment Package Info">
                        <i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                    </a>`;

                // Assigned-but-not-started is the only state a start time is
                // still just a plan, not history — clickable here to adjust
                // it (opens a flatpickr, saves immediately via
                // initAssignmentPlannedTimeFlatpickr below) instead of
                // read-only text. Once actually Started/Finished/Cancelled,
                // assignmentStartTimeCell(item) below shows the real
                // service_start_time (or N/A) same as everywhere else —
                // editing that here wouldn't make sense; Undo Start Service
                // is what steps that back.
                const startTimeFieldHtml = state === 'assigned'
                    ? '<input type="text" class="form-control form-control-sm flatpickr-time assignment-therapist-planned-time-input" data-service-id="' + item.id + '" placeholder="N/A" autocomplete="off">' +
                      '<small class="text-danger d-block assignment-therapist-planned-time-error"></small>'
                    : assignmentStartTimeCell(item);

                const $row = $(
                    '<div class="card assignment-therapist-item-block assignment-therapist-existing-row" data-service-id="' + item.id + '" data-state="' + state + '" data-clients-id="' + (item.clients_id || '') + '">' +
                        '<div class="card-body">' +
                            '<div class="assignment-therapist-card-header">' +
                                '<span class="assignment-therapist-card-row-number">' + rowNumber + '</span>' +
                                '<input type="checkbox" class="assignment-therapist-item-select-row">' +
                                '<div class="assignment-therapist-card-client">' + bookingInfoClientTextWithName(item) + '</div>' +
                                '<div class="assignment-therapist-card-status">' + assignmentCustomerStatusBadge(statusLabel) + '</div>' +
                                '<div class="assignment-therapist-card-action">' + actionsCell + '</div>' +
                            '</div>' +
                            '<div class="assignment-therapist-card-fields">' +
                                assignmentTherapistField('Service Type', typeLabel) +
                                assignmentTherapistField('Booking Mode', bookingModeText) +
                                assignmentTherapistField('Category', bookingInfoEscape(item.category_name || 'N/A')) +
                                assignmentTherapistField('Service', bookingInfoEscape(item.service_name || 'N/A')) +
                                assignmentTherapistField('Booking Time', bookingInfoEscape(item.display_time || 'N/A')) +
                                assignmentTherapistField('Check-In Time', bookingInfoEscape(formatAssignmentDateTime(item.checked_in_at, 'time'))) +
                                assignmentTherapistField('Selection Mode', bookingInfoEscape(bookingInfoTitle(item.selection_mode || 'assignment'))) +
                                assignmentTherapistField('Therapist', bookingInfoEscape(item.therapist_name || 'N/A') + (item.therapists_id
                                    ? ` <a href="javascript:void(0)" class="assignment-employee-info-btn" data-employee-id="${item.therapists_id}" title="Therapist Work Info"><i class="fa-regular fa-circle-info"></i></a>`
                                    : '')) +
                                assignmentTherapistField('Floor', bookingInfoEscape(item.floor || 'N/A')) +
                                assignmentTherapistField('Room', bookingInfoEscape(item.room_name || 'N/A')) +
                                assignmentTherapistField('Start Time', startTimeFieldHtml) +
                                // Grouped into one grid cell (see
                                // .assignment-therapist-field-combo) so Time
                                // Used always renders right beside Finish
                                // Time instead of wrapping onto its own line.
                                '<div class="assignment-therapist-field-combo">' +
                                    assignmentTherapistField('Finish Time', bookingInfoEscape(formatAssignmentDateTime(item.service_finish_time, 'time'))) +
                                    assignmentTherapistField('Time Used', bookingInfoEscape(assignmentServiceTimeUsed(item))) +
                                '</div>' +
                                // Only once actually Finished — before that,
                                // staff already have it from the Assign
                                // confirmation/print flow; once done, it's
                                // the reference a finished service still
                                // needs to show (e.g. for the printed ticket
                                // this same service already has).
                                (state === 'finished' ? assignmentTherapistField('Ticket No', bookingInfoEscape(item.ticket_no || 'N/A')) : '') +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );

                if (state === 'assigned') {
                    // Same "not before now / not before this client's own
                    // check-in" floor renderAssignmentTherapistItems() computes
                    // for a still-pending row's own Start Time picker — recomputed
                    // here since this function doesn't share that scope.
                    const assignBookingDate = (activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_date) || '';
                    const isTodayForPlannedTime = preventPastTimesEnabled && assignBookingDate === getTodayDateString();
                    const checkInMatch = /(\d{2}:\d{2})/.exec(String(item.checked_in_at || '').split(' ')[1] || '');
                    const plannedTimeFloorCandidates = [];
                    if (isTodayForPlannedTime) { plannedTimeFloorCandidates.push(getCurrentTimeHHMM()); }
                    if (checkInMatch) { plannedTimeFloorCandidates.push(checkInMatch[1]); }
                    const plannedTimeMin = plannedTimeFloorCandidates.length
                        ? plannedTimeFloorCandidates.sort().slice(-1)[0]
                        : null;
                    const plannedTimePreset = item.planned_start_time ? String(item.planned_start_time).slice(0, 5) : null;

                    initAssignmentPlannedTimeFlatpickr($row.find('.assignment-therapist-planned-time-input'), plannedTimeMin, plannedTimePreset);
                }

                return $row;
            }

            // Hidden by default, only shown when the currently-checked
            // row(s) (same-status multi-select — see the change handler
            // below, which keeps every checked row in the same state) are
            // actually eligible for that specific action: Start Service
            // only once a row is Assigned but not yet started, Finish
            // Service only once it's In Service (started, not finished).
            // Undo is eligible for assigned/started/finished rows (not
            // pending/Checked In — undoing check-in is a whole-booking
            // action, already available from the Frontdesk tab, so it's
            // deliberately not duplicated here) and always steps back
            // exactly one stage from wherever it currently is — Assigned ->
            // Started -> Finished — labeling and acting accordingly instead
            // of always jumping straight back to fully unassigned (see
            // runAssignmentTherapistBatchAction's url resolution below for
            // what each label actually does). Named after the state each
            // one lands on (one step earlier), not the state it's leaving —
            // "Back to Assigned" reads more clearly than "Undo Start" for
            // what actually happens.
            const assignmentUndoLabels = {
                assigned: 'Back to Checked In',
                started: 'Back to Assigned',
                finished: 'Back to Started',
                // Not really "one stage earlier" like the other three — a
                // cancelled service restores straight back to whatever its
                // floor/start/finish fields still say (see
                // uncancelBookingService()) — but it shares this same
                // single Undo button/click handler rather than a separate
                // one, so it lives in this map too.
                cancelled: 'Undo Cancel Service'
            };

            // Which "bucket" a card's checkbox belongs to for same-status
            // multi-select (see the change handler below) — a brand-new
            // "+ Add Service" row has no data-state of its own yet (isn't a
            // real service until saved) but goes through the same Assign
            // button a still-pending/Checked In row does, so the two group
            // together instead of being treated as different states.
            function assignmentRowGroupKey($block) {
                if ($block.hasClass('assignment-therapist-new-row')) {
                    return 'pending';
                }

                return $block.data('state') || 'pending';
            }

            function syncAssignmentTherapistActionsVisibility() {
                try {
                    const $checked = $('#assignment_therapist_items_container .assignment-therapist-item-select-row:checked');
                    const $checkedBlocks = $checked.length ? $checked.closest('.assignment-therapist-item-block') : $();
                    
                    // Determine the state(s) of checked rows
                    const checkedStates = new Set();
                    $checkedBlocks.each(function() {
                        checkedStates.add($(this).data('state'));
                    });
                    
                    // For single-state operations, use the first checked block's state
                    const $firstCheckedBlock = $checkedBlocks.first();
                    const state = $firstCheckedBlock.length ? $firstCheckedBlock.data('state') : null;
                    const isNewRow = !!$firstCheckedBlock.length && $firstCheckedBlock.hasClass('assignment-therapist-new-row');
                    
                    // Mixed state: pending + assigned (both cancellable)
                    const isMixedCancellableState = checkedStates.size > 1 && 
                        (checkedStates.has('pending') || checkedStates.has('assigned')) &&
                        !checkedStates.has('started') && !checkedStates.has('finished') && !checkedStates.has('cancelled');

                    // Start/Finish/Undo require same state
                    $('#assignment_therapist_start_service_action').toggle(checkedStates.size === 1 && state === 'assigned');
                    $('#assignment_therapist_finish_service_action').toggle(checkedStates.size === 1 && state === 'started');
                    $('#assignment_therapist_undo_assign_action')
                        .toggle(checkedStates.size === 1 && !!assignmentUndoLabels[state])
                        .html('<i class="fa-solid fa-rotate-left mr-50"></i> ' + (assignmentUndoLabels[state] || 'Undo'));

                    // Assign only for pending/new rows (same state)
                    $('#assignment_therapist_confirm_btn')
                        .toggle(checkedStates.size === 1 && (state === 'pending' || isNewRow))
                        .html('<i class="fa-solid fa-user-check mr-50"></i> ' + (isNewRow ? 'Save' : 'Assign'));

                    // Multi-select enabled for cancel — when all non-cancelled rows
                    // are selected, show "Booking Cancel" and cancel the entire booking.
                    // When only some rows are selected, show "Service Cancel" and cancel
                    // only those services. Not shown for started/finished/already-cancelled rows.
                    const $allRows = $('#assignment_therapist_items_container .assignment-therapist-item-block').not('.assignment-therapist-new-row');
                    const $nonCancelledRows = $allRows.filter(function() {
                        const rowState = $(this).data('state');
                        return rowState !== 'cancelled' && rowState !== 'started' && rowState !== 'finished';
                    });
                    const allNonCancelledSelected = $nonCancelledRows.length > 0 && 
                        $checked.length === $nonCancelledRows.length &&
                        $nonCancelledRows.filter(function() { 
                            return $(this).find('.assignment-therapist-item-select-row').is(':checked');
                        }).length === $nonCancelledRows.length;
                    
                    const showCancelButton = $checked.length >= 1 && !isNewRow && 
                        (state === 'assigned' || state === 'pending' || isMixedCancellableState);
                    const cancelButtonText = allNonCancelledSelected ? 'Booking Cancel' : 'Service Cancel';
                    
                    $('#assignment_therapist_cancel_booking_action')
                        .toggle(showCancelButton)
                        .html('<i class="fa-solid fa-ban mr-50"></i> ' + cancelButtonText)
                        .data('is-full-booking-cancel', allNonCancelledSelected);

                    // Only one card in the whole list (the same "nothing to
                    // choose between" case the pre-check above cares about) —
                    // hide its Remove Service button too, since removing the
                    // only service left on the booking isn't something to
                    // offer one click away (the backend's own remove-service
                    // endpoint blocks it outright anyway; this just keeps the
                    // button from being visible when it can never actually work).
                    const totalCards = $('#assignment_therapist_items_container .assignment-therapist-item-block').length;
                    $('#assignment_therapist_items_container .assignment-therapist-remove-row-btn').closest('.assignment-therapist-card-action').toggle(totalCards > 1);
                } catch (error) {
                    console.error('Error in syncAssignmentTherapistActionsVisibility:', error);
                }
            }

            // Start Time is a free time picker (same flatpickr-time pattern
            // as #appointment_time on the patient Appointments page) instead
            // of a fixed-slot dropdown — minTime (a "HH:MM" string, or null
            // for no floor) is the later of "not before now" and "not
            // before this client's own check-in", the exact same rule the
            // old fixed-slot list used to filter by.
            //
            // appendTo: document.body (not static: true) — Start Time sits
            // right next to the frozen Status/Action columns, so a
            // static-positioned popup (rendered in-flow, inside the table's
            // own overflow-x:auto) has nowhere to draw its AM/PM segment:
            // it's either clipped by that overflow or painted over by the
            // sticky columns' own opaque background, with zero scrollable
            // room ever available to fix it (Status/Action are pinned to
            // the container's right edge no matter how far right you
            // scroll). Appending to <body> takes the popup out of that
            // overflow/stacking context entirely — it's a normal
            // viewport-positioned overlay at that point, same as it'd be
            // outside a table altogether.
            //
            // Display format follows Spa Settings > Booking's own Time
            // Format (bookingTimeFormat) instead of a hardcoded one: 12h
            // shows a friendly "2:30 PM" via a decoupled altInput, so the
            // real value read back (dateFormat: 'H:i', on the original,
            // now-hidden input — altInputClass deliberately doesn't repeat
            // this input's own class, so .find('.assignment-therapist-item-
            // start-time') can't accidentally match the alt one too) stays
            // a clean 24-hour "HH:MM" for minutesOf()/the backend either way.
            function initAssignmentStartTimeFlatpickr($input, minTime, presetValue) {
                if (!$.fn.flatpickr) {
                    return;
                }

                const use12Hour = bookingTimeFormat === '12h';
                // Reentrancy guard — see initBookingServiceTimeFlatpickr()'s
                // identical one for the full explanation: without it,
                // .trigger('change') below can loop back through flatpickr's
                // own native change listener into this same onChange forever
                // ("Maximum call stack size exceeded"), whenever the field
                // already has a value to keep re-parsing (a preset start
                // time for an existing row, not a brand-new blank one).
                let firingChange = false;

                $input.flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    appendTo: document.body,
                    time_24hr: false,
                    dateFormat: 'H:i',
                    altInput: use12Hour,
                    altFormat: 'h:i K',
                    altInputClass: 'form-control form-control-sm',
                    // Free-typed to the minute, same as Booking Time's own
                    // flatpickr (initBookingServiceTimeFlatpickr) — this was
                    // the one time field left still falling back to
                    // flatpickr's own default (5 minutes) instead of that
                    // same 1-minute freedom.
                    minuteIncrement: 1,
                    minTime: minTime || undefined,
                    // No auto-filled "now" default for a blank field anymore
                    // — stays empty until staff actually pick a time, same as
                    // Start Time everywhere else in this modal now shows N/A
                    // rather than a value nobody chose yet.
                    defaultDate: presetValue || undefined,
                    // Without a selected value, flatpickr's hour/minute
                    // spinners start at its own hardcoded default (noon)
                    // instead of anything meaningful — this points them at
                    // the actual current time instead, recomputed on every
                    // open (not just once at construction) since a field
                    // initialized early in the page's life could otherwise
                    // open hours later still showing whatever "now" was at
                    // page load. Only a starting position for the spinners,
                    // not a selection — selectedDates stays empty and
                    // nothing is picked until staff actually choose a time.
                    onOpen: function (selectedDates, dateStr, instance) {
                        if (!selectedDates.length) {
                            const now = new Date();
                            instance.set('defaultHour', now.getHours());
                            instance.set('defaultMinute', now.getMinutes());
                        }
                    },
                    onChange: function () {
                        if (firingChange) {
                            return;
                        }

                        // flatpickr's own native change dispatch isn't
                        // reliable enough inside a table that gets rebuilt
                        // from scratch on every refresh — trigger it
                        // explicitly so the existing validation-clearing
                        // handler (bound to plain "change") always runs.
                        firingChange = true;
                        $input.trigger('change');
                        firingChange = false;
                    }
                });
            }

            // Start Time on an already-Assigned (not yet Started) row's card
            // — unlike initAssignmentStartTimeFlatpickr() above (which just
            // stages a value for the pending row's own "Assign" submit),
            // picking a time here saves immediately via AJAX, since there's
            // no separate submit step for an existing row.
            function initAssignmentPlannedTimeFlatpickr($input, minTime, presetValue) {
                if (!$.fn.flatpickr || !$input || !$input.length) {
                    return;
                }

                const serviceId = $input.data('service-id');
                const $error = $input.siblings('.assignment-therapist-planned-time-error');
                const use12Hour = bookingTimeFormat === '12h';
                let savedValue = presetValue || null;

                const fp = $input.flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    appendTo: document.body,
                    time_24hr: false,
                    dateFormat: 'H:i',
                    altInput: use12Hour,
                    altFormat: 'h:i K',
                    altInputClass: 'form-control form-control-sm',
                    minuteIncrement: 1,
                    minTime: minTime || undefined,
                    defaultDate: presetValue || undefined,
                    onChange: function (selectedDates, dateStr) {
                        if (!dateStr || dateStr === savedValue) {
                            return;
                        }

                        $error.text('');

                        $.post("{{ url('/booking/assignment-update-start-time') }}", {
                            _token: $('input[name="_token"]').first().val(),
                            booking_service_id: serviceId,
                            start_time: dateStr
                        }).done(function (response) {
                            savedValue = dateStr;

                            const item = (activeAssignmentBookingItems || []).find(function (row) {
                                return String(row.id) === String(serviceId);
                            });
                            if (item) {
                                item.planned_start_time = dateStr + ':00';
                            }

                            if (typeof toastr !== 'undefined') {
                                toastr.success(response.message || 'Start time updated.');
                            }
                        }).fail(function (xhr) {
                            const message = xhr.responseJSON?.message || 'Failed to update start time.';
                            $error.text(message);
                            if (typeof toastr !== 'undefined') {
                                toastr.error(message);
                            }
                            // Revert to whatever was last actually saved rather
                            // than leaving the field showing a pick that failed.
                            if (savedValue) {
                                fp.setDate(savedValue, false);
                            } else {
                                fp.clear(false);
                            }
                        });
                    }
                });
            }

            // flatpickr's own outside-click-close should already handle this,
            // but appendTo: document.body puts the calendar outside
            // #assignment_therapist_modal's own DOM subtree — Bootstrap's
            // modal focus-trap (enforceFocus, which reasserts focus back
            // into the modal on every focusin it doesn't recognize as its
            // own) doesn't know about that calendar and ends up fighting
            // flatpickr's default document listener for it, so the popup
            // was staying open no matter where else you clicked. Enforced
            // explicitly here instead of trusting that interaction to
            // resolve itself. .flatpickr-input is whichever input is
            // currently the "live" one (the original when there's no
            // altInput, the altInput when there is) — flatpickr adds that
            // class itself, so it covers both cases without needing to
            // special-case bookingTimeFormat here.
            $(document).on('mousedown', function (e) {
                const $target = $(e.target);

                if ($target.closest('.flatpickr-calendar, .flatpickr-input').length) {
                    return;
                }

                // The pending-row Start Time field, the "+ Add Service" row's
                // own Booking Time field, and an already-Assigned row's own
                // editable Start Time all use the same appendTo:document.body
                // flatpickr setup (see initAssignmentStartTimeFlatpickr(),
                // addNewAssignmentTherapistRow(), and
                // initAssignmentPlannedTimeFlatpickr()) — every one of them
                // needs covering here, or its calendar stays open no matter
                // where else you click.
                $('#assignment_therapist_items_container .assignment-therapist-item-start-time, #assignment_therapist_items_container .assignment-therapist-item-new-booked-time, #assignment_therapist_items_container .assignment-therapist-planned-time-input').each(function () {
                    const fp = this._flatpickr;
                    if (fp && fp.isOpen) {
                        fp.close();
                    }
                });
            });

            // One labeled field within a card (see renderAssignmentTherapistItems,
            // renderAssignmentTherapistExistingRow, addNewAssignmentTherapistRow)
            // — valueHtml can be plain text or a full select/input + its own
            // error <small>, same content each field held in its own <td>
            // back when this was a table.
            function assignmentTherapistField(label, valueHtml) {
                return '<div class="assignment-therapist-field">' +
                    '<div class="assignment-therapist-field-label">' + label + '</div>' +
                    '<div class="assignment-therapist-field-value">' + valueHtml + '</div>' +
                '</div>';
            }

            // "Therapist" field label + a small inline info icon — opens
            // Employee Information (the same right-slide panel the
            // Therapist Timing tab's own info icon uses) for whichever
            // therapist is currently selected in this same field, so staff
            // can check a candidate's work-done-today history before
            // committing (see the .assignment-therapist-select-info-btn
            // delegated handler below).
            function assignmentTherapistFieldLabelWithInfo() {
                return 'Therapist <a href="javascript:void(0)" class="assignment-therapist-select-info-btn" title="Therapist Work Info"><i class="fa-regular fa-circle-info"></i></a>';
            }

            function renderAssignmentTherapistItems(items) {
                const $container = $('#assignment_therapist_items_container');
                $container.empty();

                // Pending on !floor (not !therapists_id) — a Request-mode
                // item already has therapists_id set from booking time but
                // still needs Floor/Room assignment, so it must still show
                // up here rather than being treated as already handled.
                // Oldest check-in first across the WHOLE list, pending and
                // already-assigned rows interleaved together — whoever's
                // been waiting longest shows at the top regardless of
                // status, so a service just added to an older booking
                // doesn't jump ahead of one that's already assigned/
                // started/finished just because it still needs action.
                // Missing checked_in_at (shouldn't normally happen — every
                // row here came from a checked-in client) sorts last rather
                // than throwing the whole order off.
                const byOldestCheckIn = function (a, b) {
                    const aTime = a.checked_in_at ? new Date(String(a.checked_in_at).replace(' ', 'T')).getTime() : NaN;
                    const bTime = b.checked_in_at ? new Date(String(b.checked_in_at).replace(' ', 'T')).getTime() : NaN;
                    const aValid = !isNaN(aTime);
                    const bValid = !isNaN(bTime);

                    if (!aValid && !bValid) { return 0; }
                    if (!aValid) { return 1; }
                    if (!bValid) { return -1; }

                    return aTime - bTime;
                };

                const combined = (items || []).filter(function (item) {
                    return !item.without_service;
                }).sort(byOldestCheckIn);
                const pendingCount = combined.filter(function (item) { return !item.floor; }).length;

                const blocks = [];
                // Shared across the merged loop below so the row number
                // reflects each card's actual on-screen position.
                let rowNumber = 0;

                if (combined.length) {
                    // Same "no past times today" rule as applyPastTimeMaskToSelect()
                    // on the booking form, just checked against this booking's
                    // own date instead of the #booking_date field (which isn't
                    // in scope here) — a future-dated booking is never masked.
                    const assignBookingDate = (activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_date) || '';
                    const isAssignBookingToday = preventPastTimesEnabled && assignBookingDate === getTodayDateString();
                    const nowHHMMForAssign = getCurrentTimeHHMM();

                    // Already-assigned/started/finished/cancelled rows render read-only
                    // (see renderAssignmentTherapistExistingRow above) and
                    // aren't added to the returned `blocks` array: only
                    // pending rows go through the therapist/floor/room AJAX
                    // loaders and "Assign" submit below — these are
                    // selectable (for the footer's Start/Finish/Undo
                    // buttons) but not submitted the same way.
                    combined.forEach(function (item) {
                        // Cancelled services or services with floor assignment render as existing/read-only rows
                        if (item.floor || item.cancelled_at) {
                            $container.append(renderAssignmentTherapistExistingRow(item, ++rowNumber));
                            return;
                        }

                        const typeLabel = String(item.booking_type || '').toLowerCase() === 'salon' ? 'Salon' : 'Spa';
                        const bookingModeText = item.direct_booking ? 'Direct' : 'Booking';
                        // Built per row (not once for the whole modal) — a
                        // service can't be started before its own client
                        // actually checked in, so each row's floor is its own
                        // checked_in_at "HH:mm" (stored as wall-clock, same
                        // convention formatAssignmentDateTime relies on), on
                        // top of the shared "not before now" floor above.
                        const checkInMatch = /(\d{2}:\d{2})/.exec(String(item.checked_in_at || '').split(' ')[1] || '');
                        const checkInHHMM = checkInMatch ? checkInMatch[1] : null;
                        // Free time picker now (see initAssignmentStartTimeFlatpickr
                        // above) instead of a fixed-slot dropdown — the floor is
                        // the later of "not before now" and "not before this
                        // client's own check-in", same rule as before, just
                        // enforced as a flatpickr minTime instead of filtering a
                        // discrete option list.
                        const startTimeFloorCandidates = [];
                        if (isAssignBookingToday) { startTimeFloorCandidates.push(nowHHMMForAssign); }
                        if (checkInHHMM) { startTimeFloorCandidates.push(checkInHHMM); }
                        const startTimeMin = startTimeFloorCandidates.length
                            ? startTimeFloorCandidates.sort().slice(-1)[0]
                            : null;

                        // Just undone via "Back to Checked In" — pre-fill
                        // Start Time (and, below, Floor/Room) with what was
                        // there before instead of blank. One-shot: cleared
                        // right after reading so it doesn't leak into a
                        // later, unrelated re-render of the same row.
                        const preservedValues = assignmentUndoPreservedValues[item.id] || null;
                        const startTimePreset = preservedValues && preservedValues.planned_start_time
                            ? String(preservedValues.planned_start_time).slice(0, 5)
                            : null;

                        const $block = $(
                            '<div class="card assignment-therapist-item-block" data-service-id="' + item.id + '" data-state="pending" data-clients-id="' + (item.clients_id || '') + '">' +
                                '<div class="card-body">' +
                                    '<div class="assignment-therapist-card-header">' +
                                        '<span class="assignment-therapist-card-row-number">' + (++rowNumber) + '</span>' +
                                        '<input type="checkbox" class="assignment-therapist-item-select-row">' +
                                        '<div class="assignment-therapist-card-client">' + bookingInfoClientTextWithName(item) + '</div>' +
                                        '<div class="assignment-therapist-card-status">' + assignmentCustomerStatusBadge('Checked In') + '</div>' +
                                        // No Remove button here at all — once a
                                        // service is saved (a real booking_services
                                        // row), it stays on the booking; only a
                                        // brand-new, not-yet-submitted "+ Add
                                        // Service" card (see addNewAssignmentTherapistRow())
                                        // can still be dropped this way.
                                        '<div class="assignment-therapist-card-action"></div>' +
                                    '</div>' +
                                    '<div class="assignment-therapist-card-fields">' +
                                        assignmentTherapistField('Service Type', typeLabel) +
                                        assignmentTherapistField('Booking Mode', bookingModeText) +
                                        assignmentTherapistField('Category', bookingInfoEscape(item.category_name || 'N/A')) +
                                        assignmentTherapistField('Service', bookingInfoEscape(item.service_name || 'N/A')) +
                                        assignmentTherapistField('Booking Time', bookingInfoEscape(item.display_time || 'N/A')) +
                                        assignmentTherapistField('Check-In Time', bookingInfoEscape(formatAssignmentDateTime(item.checked_in_at, 'time'))) +
                                        assignmentTherapistField('Selection Mode',
                                            '<select class="selectpicker assignment-therapist-item-selection-mode" data-style="btn btn-outline-secondary btn-sm" data-width="100%">' +
                                                '<option value="assignment"' + (String(item.selection_mode || 'assignment').toLowerCase() !== 'request' ? ' selected' : '') + '>Assignment</option>' +
                                                '<option value="request"' + (String(item.selection_mode || '').toLowerCase() === 'request' ? ' selected' : '') + '>Request</option>' +
                                            '</select>'
                                        ) +
                                        assignmentTherapistField(assignmentTherapistFieldLabelWithInfo(),
                                            '<select class="selectpicker assignment-therapist-item-select" data-style="btn btn-outline-secondary btn-sm" data-width="100%" data-live-search="true" title="Earliest punched-in therapist is preselected"><option value="">Loading...</option></select>' +
                                            '<small class="text-danger d-block font-weight-bold assignment-therapist-item-select-error"></small>'
                                        ) +
                                        assignmentTherapistField('Floor',
                                            '<select class="selectpicker assignment-therapist-item-floor" data-style="btn btn-outline-secondary btn-sm" data-width="100%" data-live-search="true"><option value="">Select floor</option></select>' +
                                            '<small class="text-danger d-block font-weight-bold assignment-therapist-item-floor-error"></small>'
                                        ) +
                                        assignmentTherapistField('Room',
                                            '<select class="selectpicker assignment-therapist-item-room" data-style="btn btn-outline-secondary btn-sm" data-width="100%" data-live-search="true"><option value="">Select room</option></select>' +
                                            '<small class="text-danger d-block font-weight-bold assignment-therapist-item-room-error"></small>'
                                        ) +
                                        assignmentTherapistField('Start Time',
                                            '<input type="text" class="form-control form-control-sm flatpickr-time assignment-therapist-item-start-time" placeholder="Select time" autocomplete="off">' +
                                            '<small class="text-danger d-block font-weight-bold assignment-therapist-item-start-time-error"></small>'
                                        ) +
                                        // Not started yet — nothing to finish.
                                        assignmentTherapistField('Finish Time', 'N/A') +
                                    '</div>' +
                                '</div>' +
                            '</div>'
                        );

                        $container.append($block);
                        initAssignmentStartTimeFlatpickr($block.find('.assignment-therapist-item-start-time'), startTimeMin, startTimePreset);
                        blocks.push({ item: item, $block: $block, unavailable: false, preservedValues: preservedValues });
                        delete assignmentUndoPreservedValues[item.id];
                    });

                    if (pendingCount && $.fn.selectpicker) {
                        // No container override — inside a fixed-position Bootstrap
                        // modal, bootstrap-select's container:'body' positioning
                        // math comes out wrong (menu renders offset from its
                        // button). Keeping the menu local avoids that; cards
                        // stack in normal flow now (no horizontal-scroll table
                        // to clip against), so the menu just needs room below
                        // within .modal-body's own vertical scroll, which
                        // dropupAuto:false (below) takes care of.
                        //
                        // size: false turns off bootstrap-select's default
                        // size: 'auto', which sizes the menu to a fraction of
                        // the viewport height regardless of how many options
                        // there actually are — with only a handful of floors/
                        // rooms/therapists that left a tall empty box below the
                        // real list. false sizes the menu to its actual content
                        // instead (only capping/scrolling once a list is
                        // genuinely long).
                        // dropupAuto: false — otherwise bootstrap-select flips a
                        // row's dropdown to open upward as soon as there isn't
                        // room below within the modal (rows near the bottom of
                        // a long pending list, or right above the "Add
                        // Service" button), which reads as broken since it
                        // opens on top of the row itself instead of below it.
                        $container.find('.selectpicker').selectpicker({ liveSearch: true, size: false, dropupAuto: false });
                    }
                } else {
                    $container.html('<div class="text-muted text-center p-3">No assignable services on this booking.</div>');
                }

                // Cards default to unchecked when there's more than one,
                // since staff pick which one(s) to act on rather than the
                // modal assuming for them (same-status multi-select is
                // still opt-in via the checkboxes — see the change handler
                // below). With exactly one card (pending or already-
                // processed) across the whole list there's nothing to
                // choose between, so that one starts pre-checked instead.
                const preCheck = combined.length === 1;
                $container.find('.assignment-therapist-item-select-row').prop('checked', preCheck);
                syncAssignmentTherapistActionsVisibility();

                return blocks;
            }

            function openAssignTherapistPicker(allowAddService) {
                if (!activeAssignmentBookingId) {
                    return;
                }

                // "Assign" only assigns therapists to services that already
                // exist on this booking — "Add Service" (the button below
                // the table, for creating a brand-new one) is hidden only
                // for callers that explicitly pass false (none currently
                // do; kept for callers that may need an Add-Service-less
                // view later).
                $('#assignment_therapist_add_row_wrapper').toggle(allowAddService !== false);

                // Reset to expanded on every open — same as the Assignment
                // Information/Booking Information modals' own Basic
                // Information card — rather than remembering whatever
                // collapsed/expanded state was left over from last time.
                $('#AssignmentTherapistDetailsCollapse_booking_info').collapse('show');
                $('#assignmentTherapistBookingInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');

                const info = activeAssignmentBookingInfo || {};
                // Booking # lives in the header span (next to Close) only —
                // the Basic Information card below mirrors the Assignment
                // Information modal's exactly (Booking Date / Service Date /
                // Booked By / Remark).
                $('#assignment_therapist_modal_booking_code').text(bookingInfoValue(info.booking_code));
                $('#assignment_therapist_info_date').text(
                    useEthiopianBookingCalendar && info.booking_date_ethiopian
                        ? info.booking_date_ethiopian
                        : formatBookingDisplayDate(info.booking_date)
                );
                const groupRootItem = (activeAssignmentBookingItems || []).find(function (item) {
                    return !item.parent_booking_services_id;
                });
                $('#assignment_therapist_info_service_date').text(
                    formatAssignmentDateTime((groupRootItem || {}).booking_date || info.booking_date, 'date')
                );
                $('#assignment_therapist_info_booked_by').text(
                    groupRootItem ? bookingInfoValue(groupRootItem.client_name) : 'N/A'
                );
                $('#assignment_therapist_info_remark').text(bookingInfoValue(info.remark));

                // renderAssignmentTherapistItems() ends by calling
                // syncAssignmentTherapistActionsVisibility(), which sets this
                // button's label/visibility from whichever row ends up
                // checked (or hides it if nothing is) — no need to set it
                // again here.
                const blocks = renderAssignmentTherapistItems(activeAssignmentBookingItems);

                if (!blocks.length) {
                    $('#assignment_therapist_modal').modal('show');
                    return;
                }

                blockUI(cardSection, 'Loading available therapists Please Wait...');

                const loaders = blocks.map(function (block) {
                    const serviceId = block.item.id;
                    // Tag-qualified: bootstrap-select copies the original
                    // select's classes onto its generated wrapper <div>, so a
                    // plain class lookup here would match that wrapper too
                    // (and .html()'ing it would wipe out the whole widget).
                    const $select = block.$block.find('select.assignment-therapist-item-select');
                    const $floor = block.$block.find('select.assignment-therapist-item-floor');
                    const $room = block.$block.find('select.assignment-therapist-item-room');

                    const therapistsPromise = $.get("{{ url('/booking/assignment-available-therapists') }}", { booking_service_id: serviceId })
                        .done(function (response) {
                            const therapists = response.therapists || [];

                            if (!therapists.length) {
                                // "No punched-in" only actually explains the
                                // gap when that's still required — with the
                                // setting off, an empty list means no active
                                // employee is skilled for this category at all.
                                const emptyText = requirePunchInTherapist
                                    ? 'No punched-in therapist available'
                                    : 'No therapist available for this category';
                                const emptyError = requirePunchInTherapist
                                    ? 'No punched-in therapist is available for this category.'
                                    : 'No therapist is available for this category.';
                                $select.html('<option value="">' + emptyText + '</option>').prop('disabled', true);
                                block.$block.find('.assignment-therapist-item-select-error').text(emptyError);
                                block.unavailable = true;
                                markAssignmentRowUnavailable(block);
                                refreshSelectpicker($select);
                                return;
                            }

                            const options = therapists.map(function (t) {
                                // "Mini previous work" — how many services
                                // this therapist already has today, visible
                                // before picking. Also stashed as data-* on
                                // the option itself so the Assign
                                // confirmation step can read it back by the
                                // currently-selected option, without a
                                // second round trip.
                                const workedToday = t.services_today ? ` · ${t.services_today} today` : '';
                                // Warning-colored once already worked today,
                                // plain otherwise — same signal as
                                // workedToday's text, just visible at a
                                // glance in the closed/open dropdown instead
                                // of only readable in the label.
                                const optionClass = t.services_today ? ' class="text-warning font-weight-bold"' : '';
                                return `<option value="${t.id}"${optionClass} data-name="${bookingInfoEscape(t.name)}" data-services-today="${t.services_today || 0}" data-busy-with="${bookingInfoEscape(t.busy_with || '')}">${bookingInfoEscape(t.name)} — In: ${bookingInfoEscape(t.punch_in_display)}${workedToday}</option>`;
                            }).join('');

                            $select.html(options).prop('disabled', false);
                            refreshSelectpicker($select);

                            // Request-mode items already have a therapist
                            // the client asked for at booking time —
                            // preselect that instead of defaulting to the
                            // earliest punch-in. If they're not in the
                            // punched-in list at all, add them as an option
                            // rather than silently swapping in someone else.
                            // selectpicker('val', ...) (not a plain .val()
                            // + refresh) is what actually gets bootstrap-
                            // select's own selection state to update here.
                            const requestedTherapistId = block.item.therapists_id;
                            if (requestedTherapistId) {
                                if (!$select.find('option[value="' + requestedTherapistId + '"]').length) {
                                    $select.append(
                                        '<option value="' + requestedTherapistId + '">' +
                                        bookingInfoEscape(block.item.therapist_name || 'Requested therapist') +
                                        ' (requested, not punched in)</option>'
                                    );
                                    refreshSelectpicker($select);
                                }

                                if ($.fn.selectpicker) {
                                    $select.selectpicker('val', String(requestedTherapistId));
                                } else {
                                    $select.val(String(requestedTherapistId));
                                }
                            }
                        })
                        .fail(function () {
                            $select.html('<option value="">Failed to load therapists</option>').prop('disabled', true);
                            block.unavailable = true;
                            markAssignmentRowUnavailable(block);
                            refreshSelectpicker($select);
                        });

                    // Just undone via "Back to Checked In" — preselect
                    // Floor/Room with what was there before instead of
                    // leaving them on their blank defaults (see
                    // assignmentUndoPreservedValues above).
                    const preserved = block.preservedValues || null;

                    return $.when(
                        therapistsPromise,
                        loadAssignmentRoomOptionsInto(serviceId, $room, preserved ? preserved.spa_rooms_id : null),
                        loadAssignmentFloorOptionsInto($floor, preserved ? preserved.floor : null)
                    );
                });

                $.when.apply($, loaders).always(function () {
                    unblockUI(cardSection);
                    $('#assignment_therapist_modal').modal('show');
                });
            }

            // "+ Add Service" below the Therapist & Placement table — a new
            // service for this same client, created (not assigned) right
            // here instead of a separate modal. Only creation-time fields
            // show up: Service Type, Category, Service, Booked Time, and
            // Selection Mode/Therapist (a "Request" selection records a
            // client's therapist preference at booking time, same as the
            // booking form itself — see addServiceToBooking()'s own
            // Request-mode handling). Floor/Room/Start Time are deliberately
            // NOT here — those are Assign-time fields, and saving this adds
            // the service as a normal Checked In / pending card instead of
            // assigning it in the same step, so it goes through the exact
            // same Assign flow (and shows "Checked In" until that happens)
            // as any other already-checked-in client's service.
            // Service Type drives which categories show up (filtered from
            // assignmentAllCategories) rather than being inferred from the
            // category afterwards — mirrors the booking form's separate
            // Spa/Salon tabs instead of mixing both types in one dropdown.
            // Therapist lists every active employee (not the punched-in/
            // skill-filtered list the pending-row picker uses) since there's
            // no existing booking_services row yet to look that up from.
            function addNewAssignmentTherapistRow() {
                if (!activeAssignmentBookingId) {
                    return;
                }

                const groupRootItem = (activeAssignmentBookingItems || []).find(function (item) {
                    return !item.parent_booking_services_id;
                });
                const clientText = groupRootItem ? bookingInfoClientText(groupRootItem) : 'N/A';
                // Always Direct, regardless of how the original booking
                // itself was made — a service added here happens on the
                // spot, after the client already checked in, so it's never
                // a fresh ahead-of-time "Booking" the way the original
                // service(s) might have been. Matches addServiceToBooking()'s
                // own hardcoded value server-side.
                const bookingModeTextForNewRow = 'Direct';
                const checkInTimeTextForNewRow = bookingInfoEscape(formatAssignmentDateTime(groupRootItem && groupRootItem.checked_in_at, 'time'));

                // Same "not before now" + "not before this client's own
                // check-in" floor the pending-row Start Time flatpickr
                // uses (see initAssignmentStartTimeFlatpickr) — a free time
                // picker now instead of a fixed-slot dropdown, same as
                // that field, so the earliest allowed time is the
                // flatpickr minTime/defaultDate rather than filtering a
                // discrete option list.
                const assignBookingDate = (activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_date) || '';
                const isAssignBookingToday = preventPastTimesEnabled && assignBookingDate === getTodayDateString();
                const nowHHMMForAssign = getCurrentTimeHHMM();
                const checkInMatchForNewRow = groupRootItem ? /(\d{2}:\d{2})/.exec(String(groupRootItem.checked_in_at || '').split(' ')[1] || '') : null;
                const checkInHHMMForNewRow = checkInMatchForNewRow ? checkInMatchForNewRow[1] : null;
                const startTimeFloorCandidatesForNewRow = [];
                if (isAssignBookingToday) { startTimeFloorCandidatesForNewRow.push(nowHHMMForAssign); }
                if (checkInHHMMForNewRow) { startTimeFloorCandidatesForNewRow.push(checkInHHMMForNewRow); }
                const startTimeMinForNewRow = startTimeFloorCandidatesForNewRow.length
                    ? startTimeFloorCandidatesForNewRow.sort().slice(-1)[0]
                    : null;

                // Appended at the end (below), so its row number is just
                // one past however many cards are already on screen.
                const rowNumberForNewRow = $('#assignment_therapist_items_container .assignment-therapist-item-block').length + 1;

                const $row = $(
                    '<div class="card assignment-therapist-item-block assignment-therapist-new-row">' +
                        '<div class="card-body">' +
                            '<div class="assignment-therapist-card-header">' +
                                '<span class="assignment-therapist-card-row-number">' + rowNumberForNewRow + '</span>' +
                                '<input type="checkbox" class="assignment-therapist-item-select-row" checked>' +
                                '<div class="assignment-therapist-card-client">' + clientText + '</div>' +
                                // Doesn't exist as a real booking_services row
                                // yet (won't until this is submitted), so —
                                // same as a pending card — it's always
                                // "Checked In" with no material issue possible
                                // yet.
                                '<div class="assignment-therapist-card-status">' + assignmentCustomerStatusBadge('Checked In') + '</div>' +
                                '<div class="assignment-therapist-card-action">' +
                                    '<button type="button" class="btn btn-icon btn-flat-danger btn-sm assignment-therapist-remove-row-btn" title="Remove Service">' +
                                        '<i class="fa-sharp fa-solid fa-x"></i>' +
                                    '</button>' +
                                '</div>' +
                            '</div>' +
                            '<div class="assignment-therapist-card-fields">' +
                                assignmentTherapistField('Service Type',
                                    '<select class="selectpicker assignment-therapist-item-new-type" data-style="btn btn-outline-secondary btn-sm" data-width="100%">' +
                                        '<option value="">Select type</option>' +
                                        '<option value="spa">Spa</option>' +
                                        '<option value="salon">Salon</option>' +
                                    '</select>' +
                                    '<small class="text-danger d-block font-weight-bold assignment-therapist-item-new-type-error"></small>'
                                ) +
                                assignmentTherapistField('Booking Mode', bookingModeTextForNewRow) +
                                assignmentTherapistField('Category',
                                    '<select class="selectpicker assignment-therapist-item-new-category" data-style="btn btn-outline-secondary btn-sm" data-width="100%" data-live-search="true" disabled><option value="">Select type first</option></select>' +
                                    '<small class="text-danger d-block font-weight-bold assignment-therapist-item-new-category-error"></small>'
                                ) +
                                assignmentTherapistField('Service',
                                    '<select class="selectpicker assignment-therapist-item-new-service" data-style="btn btn-outline-secondary btn-sm" data-width="100%" data-live-search="true" disabled><option value="">Select category first</option></select>' +
                                    '<small class="text-danger d-block font-weight-bold assignment-therapist-item-new-service-error"></small>'
                                ) +
                                assignmentTherapistField('Booking Time',
                                    '<input type="text" class="form-control form-control-sm flatpickr-time assignment-therapist-item-new-booked-time" placeholder="Select time" autocomplete="off">' +
                                    '<small class="text-danger d-block font-weight-bold assignment-therapist-item-new-booked-time-error"></small>'
                                ) +
                                assignmentTherapistField('Check-In Time', checkInTimeTextForNewRow) +
                                assignmentTherapistField('Selection Mode',
                                    '<select class="selectpicker assignment-therapist-item-new-selection-mode" data-style="btn btn-outline-secondary btn-sm" data-width="100%">' +
                                        '<option value="request">Request</option>' +
                                        '<option value="assignment" selected>Assignment</option>' +
                                    '</select>'
                                ) +
                                // Only meaningful (and required — see the
                                // confirm_btn handler below) for Request
                                // mode; Assignment mode picks its therapist
                                // later, at real Assign time, once this
                                // shows up as a normal pending card.
                                assignmentTherapistField(assignmentTherapistFieldLabelWithInfo(),
                                    '<select class="selectpicker assignment-therapist-item-select" data-style="btn btn-outline-secondary btn-sm" data-width="100%" data-live-search="true" disabled><option value="">Select category first</option></select>' +
                                    '<small class="text-danger d-block font-weight-bold assignment-therapist-item-select-error"></small>'
                                ) +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );

                $('#assignment_therapist_items_container').append($row);

                if ($.fn.selectpicker) {
                    // dropupAuto: false — see renderAssignmentTherapistItems()
                    // for why (bootstrap-select would otherwise flip this new
                    // card's dropdowns upward, since it's added right above the
                    // "Add Service" button near the bottom of the card list).
                    $row.find('.selectpicker').selectpicker({ liveSearch: true, size: false, dropupAuto: false });
                }

                initAssignmentStartTimeFlatpickr($row.find('.assignment-therapist-item-new-booked-time'), startTimeMinForNewRow, startTimeMinForNewRow);

                // This new row starts pre-checked (see its template above)
                // — per client request, whatever was already checked gets
                // cleared instead of staying selected alongside it (unlike
                // the same-status multi-select the checkbox change handler
                // otherwise allows), so Assign only ever acts on the row
                // just added until staff deliberately checks something else.
                $('#assignment_therapist_items_container .assignment-therapist-item-select-row')
                    .not($row.find('.assignment-therapist-item-select-row'))
                    .prop('checked', false);
                syncAssignmentTherapistActionsVisibility();
            }

            $('#assignment_therapist_add_row_btn').on('click', function () {
                addNewAssignmentTherapistRow();
            });

            // Per-card "Remove Service" — only on pending (not yet Assigned)
            // cards and brand-new "+ Add Service" ones (see the card
            // header templates above); already-assigned/started/finished
            // cards keep their material issue info icon there instead, same
            // as before, since deleting one of those would throw away real
            // assignment history rather than just reverting a status.
            $(document).on('click', '#assignment_therapist_items_container .assignment-therapist-remove-row-btn', function (e) {
                e.preventDefault();

                const $block = $(this).closest('.assignment-therapist-item-block');
                const isNewRow = $block.hasClass('assignment-therapist-new-row');

                if (isNewRow) {
                    // Nothing saved yet — just drop the card, no real
                    // delete call.
                    $block.remove();
                    syncAssignmentTherapistActionsVisibility();
                    return;
                }

                const serviceId = $block.data('service-id');

                showBookingActionConfirmation({
                    title: 'Remove Service',
                    message: 'This removes the service from the booking entirely — not just its assignment. This can\'t be undone from here.',
                    confirmText: 'Remove Service',
                    requireReason: true,
                    reasonPlaceholder: 'Enter reason',
                    reasonError: 'A reason is required.',
                    actionSelector: '.assignment-therapist-remove-row-btn[data-service-id="' + serviceId + '"]',
                    onConfirm: function ($action, confirmationMethod, reason) {
                        blockUI(assignmentModalBlockTarget(), 'Removing service Please Wait...');

                        $.post("{{ url('/booking/assignment-remove-service') }}", {
                            _token: $('input[name="_token"]').first().val(),
                            booking_service_id: serviceId,
                            reason: reason
                        }).done(function (response) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success(response.message || 'Service removed from the booking.');
                            }

                            refreshAfterAssignmentServiceAction();
                        }).fail(function (xhr) {
                            if (typeof toastr !== 'undefined') {
                                toastr.error(xhr.responseJSON?.message || 'Failed to remove service.');
                            }
                        }).always(function () {
                            unblockUI(assignmentModalBlockTarget());
                        });
                    }
                });
            });

            // Reserves room below the card list (see the .assignment-dropdown-open
            // CSS rule) only while one of its own bootstrap-select dropdowns
            // is actually open, instead of permanently — otherwise the "+
            // Add Service" button and modal footer get pushed down for no
            // visible reason every time nothing is even open. Still needed
            // with cards, same as it was with the old table: .modal-body's
            // own overflow-y:auto still clips a dropdown that opens near the
            // bottom of the visible scroll area without this.
            $(document).on('show.bs.dropdown', '#assignment_therapist_modal .assignment-therapist-cards .bootstrap-select', function () {
                $(this).closest('.assignment-table-wrapper').addClass('assignment-dropdown-open');
            });
            $(document).on('hide.bs.dropdown', '#assignment_therapist_modal .assignment-therapist-cards .bootstrap-select', function () {
                $(this).closest('.assignment-table-wrapper').removeClass('assignment-dropdown-open');
            });

            // Safety net for the class above: closing the whole modal while a
            // dropdown is still open (clicking Close/backdrop, or Escape)
            // doesn't reliably fire that dropdown's own hide.bs.dropdown
            // first, which would otherwise leave assignment-dropdown-open
            // (and its padding-bottom) stuck on for every future open of
            // this same modal instance. Also empties the card container so
            // a stale card from this booking can't flash before the next
            // booking's own renderAssignmentTherapistItems() call rebuilds it.
            $('#assignment_therapist_modal').on('hidden.bs.modal', function () {
                $(this).find('.assignment-table-wrapper').removeClass('assignment-dropdown-open');
                $('#assignment_therapist_items_container').empty();
            });

            // New row's own Service Type -> Category cascade — Service Type
            // is picked explicitly here (unlike the existing-row Category
            // display, which is plain text) since a new row's category list
            // needs filtering down to just spa or just salon first.
            $(document).on('changed.bs.select change', '#assignment_therapist_items_container select.assignment-therapist-item-new-type', function () {
                const $type = $(this);
                const $row = $type.closest('.assignment-therapist-item-block');
                const type = $type.val();
                const $category = $row.find('select.assignment-therapist-item-new-category');
                const $service = $row.find('select.assignment-therapist-item-new-service');
                const $therapist = $row.find('select.assignment-therapist-item-select');

                $service.html('<option value="">Select category first</option>').prop('disabled', true);
                refreshSelectpicker($service);
                $therapist.html('<option value="">Select category first</option>').prop('disabled', true);
                refreshSelectpicker($therapist);

                if (!type) {
                    $category.html('<option value="">Select type first</option>').prop('disabled', true);
                    refreshSelectpicker($category);
                    return;
                }

                const options = '<option value="">Select category</option>' + assignmentAllCategories
                    .filter(function (c) { return c.type === type; })
                    .map(function (c) { return '<option value="' + c.id + '">' + bookingInfoEscape(c.name) + '</option>'; })
                    .join('');
                $category.html(options).prop('disabled', false);
                refreshSelectpicker($category);
            });

            // Therapist is selectable in both Selection Mode values now —
            // Request mode still requires picking one (the client asked
            // for someone specific), Assignment mode treats it as an
            // optional early pick staff can make right away instead of
            // waiting for the full Assign flow later (addServiceToBooking()
            // saves whichever therapist_id was submitted regardless of
            // selection_mode; only the "required" validation still differs
            // by mode). This only re-enables the select after a category
            // load re-disabled it (see the category-change handler above) —
            // it no longer clears/disables based on mode at all.
            function syncNewRowTherapistRequestMode($row) {
                const $therapist = $row.find('select.assignment-therapist-item-select');

                if (!$therapist.find('option[value]:not([value=""])').length) {
                    return;
                }

                $therapist.prop('disabled', false);
                refreshSelectpicker($therapist);
            }

            $(document).on('changed.bs.select change', '#assignment_therapist_items_container select.assignment-therapist-item-new-selection-mode', function () {
                syncNewRowTherapistRequestMode($(this).closest('.assignment-therapist-item-block'));
            });

            // New row's own Category -> Service/Therapist cascade — separate
            // from the existing-row Category display (plain text, not
            // editable) since only a new row actually has one of these to
            // pick from. No Room here (unlike a pending row's own
            // Category-driven cascade) — Room is an Assign-time field this
            // row doesn't have (see addNewAssignmentTherapistRow()'s own
            // comment).
            $(document).on('changed.bs.select change', '#assignment_therapist_items_container select.assignment-therapist-item-new-category', function () {
                const $category = $(this);
                const $row = $category.closest('.assignment-therapist-item-block');
                const categoryId = $category.val();
                const $service = $row.find('select.assignment-therapist-item-new-service');
                const $therapist = $row.find('select.assignment-therapist-item-select');
                const bookingType = $row.find('select.assignment-therapist-item-new-type').val();

                if (!categoryId) {
                    $service.html('<option value="">Select category first</option>').prop('disabled', true);
                    refreshSelectpicker($service);
                    $therapist.html('<option value="">Select category first</option>').prop('disabled', true);
                    refreshSelectpicker($therapist);
                    return;
                }

                $service.html('<option value="">Loading...</option>').prop('disabled', true);
                refreshSelectpicker($service);
                $therapist.html('<option value="">Loading...</option>').prop('disabled', true);
                refreshSelectpicker($therapist);

                $.get("{{ url('/booking/services-by-category') }}/" + encodeURIComponent(categoryId))
                    .done(function (response) {
                        const services = response.services || [];

                        if (!services.length) {
                            $service.html('<option value="">No services configured</option>').prop('disabled', true);
                            refreshSelectpicker($service);
                            return;
                        }

                        const options = services.map(function (s) {
                            return '<option value="' + s.id + '">' + bookingInfoEscape(s.ServiceName) + '</option>';
                        }).join('');

                        $service.html('<option value="">Select service</option>' + options).prop('disabled', false);
                        refreshSelectpicker($service);
                    })
                    .fail(function () {
                        $service.html('<option value="">Failed to load services</option>').prop('disabled', true);
                        refreshSelectpicker($service);
                    });

                // Enabled regardless of Selection Mode once options load —
                // see syncNewRowTherapistRequestMode()'s own comment for why.
                loadAssignmentTherapistOptionsByCategoryInto(categoryId, bookingType, $therapist);
            });

            $('#assignment_booking_assign_therapist_action').on('click', function (e) {
                e.preventDefault();

                if ($(this).hasClass('disabled')) {
                    return;
                }

                // true — Add Service now lives as its own button inside the
                // Assign modal instead of behind a separate top-level entry,
                // so every open of that modal needs it available.
                openAssignTherapistPicker(true);
            });

            // Prints one ticket per already-assigned service on this
            // booking (floor set) — activeAssignmentBookingItems is already
            // scoped to just this client/group by openAssignmentBookingInfoModal(),
            // same data the details table above and the Manage Assignment
            // modal both read from.
            // Shared by the footer dropdown's "print all assigned services"
            // action and each row's own per-row Print icon — one ticket
            // object built the same way regardless of which triggered it.
            // groupRootItem is looked up by the caller (once, from whatever
            // item list it already has) rather than in here, since the
            // per-row path only ever has a single item to build from.
            function buildAssignmentTicketFromItem(item, groupRootItem) {
                // client_name/phone are blanked on a child row (the table
                // shows "Same client" for those instead) — same resolve-up-
                // to-the-group's-root fallback the Treatment Package Info
                // modal already uses for this exact reason.
                const clientSource = item.parent_booking_services_id ? (groupRootItem || item) : item;

                return {
                    serviceId: item.id,
                    // Ticket No only ever shows on the printed slip once
                    // Finished (see buildAssignmentTicketHtml()) — same
                    // status this table's own state attribute is keyed off.
                    isFinished: !!item.service_finish_time,
                    ticketNo: bookingInfoValue(item.ticket_no),
                    bookingCode: bookingInfoValue(activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_code),
                    clientName: bookingInfoValue(clientSource.client_name),
                    clientPhone: clientSource.client_phone || '',
                    categoryName: bookingInfoValue(item.category_name),
                    serviceName: bookingInfoValue(item.service_name),
                    therapistName: bookingInfoValue(item.therapist_name),
                    floor: bookingInfoValue(item.floor),
                    roomName: bookingInfoValue(item.room_name),
                    startTime: $('<div>').html(assignmentStartTimeCell(item)).text()
                };
            }

            $('#assignment_booking_print_action').on('click', function (e) {
                e.preventDefault();

                const items = activeAssignmentBookingItems || [];
                const groupRootItem = items.find(function (item) {
                    return !item.parent_booking_services_id;
                });

                const tickets = items.filter(function (item) {
                    return !!item.floor;
                }).map(function (item) {
                    return buildAssignmentTicketFromItem(item, groupRootItem);
                });

                printAssignmentTickets(tickets);
            });

            // Per-row Print — same gate as the Treatment Package info icon
            // right next to it (floor set), for printing just this one
            // service instead of every assigned one on the booking (see
            // the footer dropdown's Print action above for that).
            $(document).on('click', '.assignment-row-print-btn', function (e) {
                e.preventDefault();

                const serviceId = $(this).data('service-id');
                const items = activeAssignmentBookingItems || [];
                const item = items.find(function (row) {
                    return String(row.id) === String(serviceId);
                });

                if (!item) {
                    return;
                }

                const groupRootItem = items.find(function (row) {
                    return !row.parent_booking_services_id;
                });

                printAssignmentTickets([buildAssignmentTicketFromItem(item, groupRootItem)]);
            });

            function renderMaterialIssueStatusBadge(status) {
                const map = {
                    pending: '<span class="badge badge-warning">Pending</span>',
                    issued: '<span class="badge badge-success">Issued</span>',
                    rejected: '<span class="badge badge-danger">Rejected</span>'
                };

                return map[status] || '<span class="badge badge-secondary">' + status + '</span>';
            }

            // Header status for the Material Issue modal — word + color only
            // (no badge pill), same idea as setBookingInfoStatus() elsewhere
            // but keyed off the material-issue pending/issued/rejected values
            // instead of a booking status id.
            const materialIssueStatusTextClasses = ['text-warning', 'text-success', 'text-danger', 'text-info', 'text-secondary'];

            function setMaterialIssueHeaderStatus(status) {
                const labels = { pending: 'Pending', issued: 'Issued', rejected: 'Rejected', store_confirmed: 'Awaiting Receiver' };
                const classes = { pending: 'text-warning', issued: 'text-success', rejected: 'text-danger', store_confirmed: 'text-info' };

                $('#assignment_material_issue_header_status')
                    .removeClass(materialIssueStatusTextClasses.join(' '))
                    .addClass(classes[status] || 'text-secondary')
                    .text(status ? (labels[status] || status) : '');
            }

            const assignmentTicketLogoUrl = "{{ asset('spa/logo.png') }}";

            // Resolves once the logo is actually loaded (or fails to, so a
            // broken image never blocks printing forever) — printing right
            // after setting .html() on a brand-new <img> would otherwise
            // often fire before the image has actually finished loading,
            // which is why it showed up blank on the printed page. Cached
            // across calls since it's the same file every time; the browser
            // itself also caches the request, so this resolves near-
            // instantly after the first print.
            let assignmentTicketLogoReady = null;
            function preloadAssignmentTicketLogo() {
                if (!assignmentTicketLogoReady) {
                    assignmentTicketLogoReady = new Promise(function (resolve) {
                        const img = new Image();
                        img.onload = resolve;
                        img.onerror = resolve;
                        img.src = assignmentTicketLogoUrl;
                    });
                }

                return assignmentTicketLogoReady;
            }

            // One printed page for a single assigned service — Ticket No,
            // client, service/category, therapist, floor/room, start time,
            // plus its Treatment Package item list (if any) so the same
            // slip doubles as the store's picking list, not just an
            // assignment record. `ticket` is a normalized plain object
            // (see printAssignmentTickets() below), not a raw booking_services
            // row — both the Client Assignment table's print icon and the
            // Assignment Information modal's "Print" action build one the
            // same way from their own different data sources.
            function buildAssignmentTicketHtml(ticket) {
                return `
                    <div class="assignment-ticket-page">
                        <div class="assignment-ticket-header">
                            <img src="${assignmentTicketLogoUrl}" alt="Logo" class="assignment-ticket-logo">
                            <h4 class="mb-0">Service Ticket</h4>
                            ${ticket.isFinished ? `<div>Ticket No: <strong>${bookingInfoEscape(ticket.ticketNo)}</strong></div>` : ''}
                            <div>Booking #: ${bookingInfoEscape(ticket.bookingCode)}</div>
                        </div>
                        <div>Client: <strong>${bookingInfoEscape(ticket.clientName)}</strong>${ticket.clientPhone ? ' (' + bookingInfoEscape(ticket.clientPhone) + ')' : ''}</div>
                        <div>Category: ${bookingInfoEscape(ticket.categoryName)}</div>
                        <div>Service: ${bookingInfoEscape(ticket.serviceName)}</div>
                        <div>Therapist: ${bookingInfoEscape(ticket.therapistName)}</div>
                        <div>Floor / Room: ${bookingInfoEscape(ticket.floor)} / ${bookingInfoEscape(ticket.roomName)}</div>
                        <div>Start Time: ${bookingInfoEscape(ticket.startTime)}</div>
                        <div class="mt-1">Printed: ${new Date().toLocaleString()}</div>
                    </div>
                `;
            }

            // @page's own "size" can't be scoped by a CSS class the way
            // the rest of the per-size rules (see .print-size-a5/.print-size-a3
            // above) can — it's a page-level at-rule, not tied to any
            // element. So the actual @page override is injected as its
            // own <style> tag here instead, replaced on every print call
            // to match whatever's currently selected.
            const assignmentTicketPageSizePresets = {
                thermal80: '@page { size: 80mm auto; margin: 0; }',
                a5: '@page { size: A5; margin: 10mm; }',
                a3: '@page { size: A3; margin: 15mm; }'
            };

            function applyAssignmentTicketPaperSize() {
                const size = $('#assignment_ticket_paper_size').val() || 'thermal80';

                $('#assignmentTicketPrintArea')
                    .removeClass('print-size-a5 print-size-a3')
                    .toggleClass('print-size-a5', size === 'a5')
                    .toggleClass('print-size-a3', size === 'a3');

                let $pageStyle = $('#assignmentTicketPageSizeStyle');
                if (!$pageStyle.length) {
                    $pageStyle = $('<style>', { id: 'assignmentTicketPageSizeStyle' }).appendTo('head');
                }
                $pageStyle.text(assignmentTicketPageSizePresets[size] || assignmentTicketPageSizePresets.thermal80);
            }

            // No longer looks up Treatment Package items first (the ticket
            // itself doesn't show them anymore) — builds and prints
            // straight from the ticket objects already on hand, no round
            // trip needed before window.print() fires.
            function printAssignmentTickets(tickets) {
                if (!tickets || !tickets.length) {
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('No assigned service to print.');
                    }
                    return;
                }

                applyAssignmentTicketPaperSize();

                const html = tickets.map(buildAssignmentTicketHtml).join('');
                $('#assignmentTicketPrintArea').html(html);
                preloadAssignmentTicketLogo().then(function () {
                    window.print();
                });
            }

            // Shared by every row's info button in the Client Assignment
            // table — each row shows its own service's material issue
            // status, so there's no single "current" service id to key off.
            // rowItem (the same object rendered into that row, pulled from
            // activeAssignmentBookingItems by the caller) fills the Basic
            // Information card without a second round-trip.
            function showAssignmentRowMaterialIssueModal(serviceId, rowItem) {
                // client_name is blanked on child rows (the table shows
                // "Same client" for those instead) — resolve up to the
                // group's own parent/primary row, same as the Assignment
                // Information modal's "Booked By" field.
                const clientRootItem = (rowItem && rowItem.parent_booking_services_id)
                    ? (activeAssignmentBookingItems || []).find(function (row) {
                        return String(row.id) === String(rowItem.parent_booking_services_id);
                    })
                    : rowItem;

                // Prefers the row's own booking_code (booking_add() already
                // includes it on every item) over the global — the global
                // only reflects whichever ONE booking is currently open in
                // Manage Assignment, which doesn't hold for callers like
                // the Employee Info modal's task table, where each row can
                // belong to a completely different booking.
                $('#assignment_material_issue_booking_code').text(
                    bookingInfoValue((rowItem && rowItem.booking_code) || (activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_code))
                );
                $('#assignment_material_issue_client').text(
                    clientRootItem
                        ? (clientRootItem.client_member_id ? clientRootItem.client_member_id + ' - ' : '') + bookingInfoValue(clientRootItem.client_name)
                        : 'N/A'
                );
                $('#assignment_material_issue_category').text(
                    rowItem ? bookingInfoValue(rowItem.category_name) : 'N/A'
                );
                $('#assignment_material_issue_service').text(
                    rowItem ? bookingInfoValue(rowItem.service_name) : 'N/A'
                );
                $('#assignment_material_issue_floor').text(
                    rowItem ? bookingInfoValue(rowItem.floor) : 'N/A'
                );
                $('#assignment_material_issue_room').text(
                    rowItem ? bookingInfoValue(rowItem.room_name) : 'N/A'
                );
                setMaterialIssueHeaderStatus(null);
                $('#AssignmentMaterialIssueBasicInfoCollapse').collapse('show');
                $('#assignmentMaterialIssueBasicInfoToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');

                $.get("{{ url('/booking/assignment-material-issue-status') }}", {
                    booking_service_id: serviceId
                }).done(function (res) {
                    $('#assignment_material_issue_none').toggle(!res.exists);
                    $('#assignment_material_issue_content').toggle(!!res.exists);

                    if (res.exists) {
                        setMaterialIssueHeaderStatus(res.status);
                        $('#assignment_material_issue_requested_at').text(res.requested_at || 'N/A');
                        $('#assignment_material_issue_requested_by').text(res.requested_by || 'N/A');

                        const isIssued = res.status === 'issued';
                        const isStoreConfirmed = res.status === 'store_confirmed';
                        const isRejected = res.status === 'rejected';

                        $('#assignment_material_issue_rejected_block').toggle(isRejected);

                        // Issuer/Issued Date/Receiver/Received Date/Received
                        // Qty in Basic Information — Approved By/At and
                        // Received By/At used to have their own separate
                        // block below (same values, different labels); that
                        // block is gone now that these live up here instead.
                        $('#assignment_material_issue_issuer_row').toggle(isIssued || isStoreConfirmed);
                        $('#assignment_material_issue_issued_date_row').toggle(isIssued || isStoreConfirmed);
                        $('#assignment_material_issue_receiver_row').toggle(isIssued);
                        $('#assignment_material_received_date_row').toggle(isIssued);
                        $('#assignment_material_issue_received_qty_row').toggle(isIssued);

                        if (isIssued || isStoreConfirmed) {
                            const via = res.approved_via === 'signature' ? ' (via signature)' : (res.approved_via === 'pin' ? ' (via PIN)' : '');
                            $('#assignment_material_issue_issuer').text((res.approved_by || 'Not identified') + via);
                            $('#assignment_material_issue_issued_date').text(res.approved_at || 'N/A');
                        }

                        if (isIssued) {
                            const receivedVia = res.received_via === 'signature' ? ' (via signature)' : (res.received_via === 'pin' ? ' (via PIN)' : '');
                            $('#assignment_material_issue_receiver').text((res.received_by || 'Not identified') + receivedVia);
                            $('#assignment_material_issue_received_date').text(res.received_at || 'N/A');

                            // One item per request in practice, but joined
                            // as "Name: qty unit" per item (not just a bare
                            // number) in case there's ever more than one —
                            // a lone quantity wouldn't say which item it's
                            // for once there's more than one row.
                            const receivedQtySummary = (res.items || []).map(function (item) {
                                const qtyText = (item.qty_issued != null ? item.qty_issued : '0') + (item.unit ? ' ' + item.unit : '');
                                return item.name + ': ' + qtyText;
                            }).join(', ');
                            $('#assignment_material_issue_received_qty').text(receivedQtySummary || 'N/A');
                        }

                        if (isRejected) {
                            const reasonLabels = { out_of_stock: 'Out of Stock', wrong_item: 'Wrong Item', other: 'Other' };
                            $('#assignment_material_issue_rejected_reason').text(reasonLabels[res.rejected_reason] || res.rejected_reason || 'N/A');
                            $('#assignment_material_issue_rejected_at').text(res.rejected_at || 'N/A');
                        }

                        // Issued By, Received By, and Received Qty now live
                        // up in Basic Information instead (Issued By/
                        // Received By are request-level anyway — there's
                        // no separate per-item issuer/receiver in
                        // material_issue_items — and Received Qty is
                        // summarized there per item). Status stays here:
                        // it IS real per-item data, qty_issued only gets
                        // set once the store officer actually confirms
                        // that specific line.
                        const esc = function (value) { return $('<div>').text(value == null ? '' : value).html(); };
                        const itemRows = (res.items || []).map(function (item) {
                            // Same "Code, Name, SKU" convention services.blade.php
                            // already uses for a regitem's own option text
                            // elsewhere (see serviceIngredientOptions) — one
                            // combined Item column instead of three separate
                            // Code/Name/Barcode ones.
                            const itemText = (item.code ? item.code + ', ' : '') + item.name + (item.barcode ? ', ' + item.barcode : '');
                            const itemStatusText = item.is_received ? 'Received' : 'Not Received';
                            const itemStatusClass = item.is_received ? 'text-success' : 'text-warning';
                            return '<tr><td>' + esc(itemText) + '</td><td>' + esc(item.unit || '—')
                                + '</td><td>' + esc(item.qty_requested) + '</td>'
                                + '<td class="' + itemStatusClass + ' font-weight-bold">' + esc(itemStatusText) + '</td></tr>';
                        }).join('');
                        $('#assignment_material_issue_items_body').html(itemRows);
                    }

                    $('#assignment_material_issue_modal').modal('show');
                }).fail(function (xhr) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(xhr.responseJSON?.message || 'Failed to load material issue status.');
                    }
                });
            }

            $(document).on('click', '.assignment-row-material-issue-btn', function (e) {
                e.preventDefault();

                const serviceId = $(this).data('service-id');
                if (!serviceId) {
                    return;
                }

                const rowItem = (activeAssignmentBookingItems || []).find(function (row) {
                    return String(row.id) === String(serviceId);
                });

                showAssignmentRowMaterialIssueModal(serviceId, rowItem);
            });

            $('#AssignmentMaterialIssueBasicInfoCollapse')
                .on('show.bs.collapse', function () {
                    $('#assignmentMaterialIssueBasicInfoToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                })
                .on('hide.bs.collapse', function () {
                    $('#assignmentMaterialIssueBasicInfoToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
                });

            $('#AssignmentTherapistDetailsCollapse_booking_info')
                .on('show.bs.collapse', function () {
                    $('#assignmentTherapistBookingInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                })
                .on('hide.bs.collapse', function () {
                    $('#assignmentTherapistBookingInfoAccordionToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
                });

            // Clear a row's validation error as soon as the user fixes it,
            // instead of leaving the red text/border up until the next
            // "Assign All" click re-validates. changed.bs.select is what
            // bootstrap-select actually fires on selection; plain change is
            // kept too as a fallback (and is the only one Start Time's own
            // flatpickr input fires — it's a plain input, not a select).
            $(document).on('changed.bs.select change', '#assignment_therapist_items_container select.assignment-therapist-item-select, #assignment_therapist_items_container select.assignment-therapist-item-floor, #assignment_therapist_items_container select.assignment-therapist-item-room, #assignment_therapist_items_container .assignment-therapist-item-start-time, #assignment_therapist_items_container select.assignment-therapist-item-new-type, #assignment_therapist_items_container select.assignment-therapist-item-new-category, #assignment_therapist_items_container select.assignment-therapist-item-new-service, #assignment_therapist_items_container .assignment-therapist-item-new-booked-time', function () {
                const $select = $(this);

                if (!$select.val()) {
                    return;
                }

                const $block = $select.closest('.assignment-therapist-item-block');
                let $error = null;

                if ($select.hasClass('assignment-therapist-item-select')) {
                    $error = $block.find('.assignment-therapist-item-select-error');
                } else if ($select.hasClass('assignment-therapist-item-floor')) {
                    $error = $block.find('.assignment-therapist-item-floor-error');
                } else if ($select.hasClass('assignment-therapist-item-room')) {
                    $error = $block.find('.assignment-therapist-item-room-error');
                } else if ($select.hasClass('assignment-therapist-item-start-time')) {
                    $error = $block.find('.assignment-therapist-item-start-time-error');
                } else if ($select.hasClass('assignment-therapist-item-new-type')) {
                    $error = $block.find('.assignment-therapist-item-new-type-error');
                } else if ($select.hasClass('assignment-therapist-item-new-category')) {
                    $error = $block.find('.assignment-therapist-item-new-category-error');
                } else if ($select.hasClass('assignment-therapist-item-new-service')) {
                    $error = $block.find('.assignment-therapist-item-new-service-error');
                } else if ($select.hasClass('assignment-therapist-item-new-booked-time')) {
                    $error = $block.find('.assignment-therapist-item-new-booked-time-error');
                }

                $select.removeClass('is-invalid');
                if ($error) {
                    $error.text('');
                }
            });

            // Single selection only — checking one row unchecks every
            // other one, so Assign, and Start Service/Finish Service/Undo
            // Assignment in the footer buttons, always act on exactly one
            // unambiguous row.
            // Same-status multi-select — checking a row alongside others
            // already checked in the same state (Checked In/pending,
            // Assigned, In Service, Service Completed) leaves them all
            // checked, so one Start/Finish/Undo/Assign click can batch-act
            // on every one of them; checking a row in a different state
            // clears whatever was checked before, since a batch action can
            // only ever run against rows sharing one state at a time.
            // Exception: pending and assigned can be checked together for
            // multi-service/booking cancel operations.
            $(document).on('change', '#assignment_therapist_items_container .assignment-therapist-item-select-row', function () {
                try {
                    if ($(this).is(':checked')) {
                        const $thisBlock = $(this).closest('.assignment-therapist-item-block');
                        const groupKey = assignmentRowGroupKey($thisBlock);
                        const thisState = $thisBlock.data('state');

                        $('#assignment_therapist_items_container .assignment-therapist-item-select-row:checked')
                            .not(this)
                            .each(function () {
                                const $otherBlock = $(this).closest('.assignment-therapist-item-block');
                                const otherGroupKey = assignmentRowGroupKey($otherBlock);
                                const otherState = $otherBlock.data('state');
                                
                                // Allow pending and assigned to be checked together (for cancel)
                                const bothCancellable = 
                                    ((thisState === 'pending' || thisState === 'assigned') && 
                                     (otherState === 'pending' || otherState === 'assigned'));

                                if (otherGroupKey !== groupKey && !bothCancellable) {
                                    $(this).prop('checked', false);
                                }
                            });
                    }

                    syncAssignmentTherapistActionsVisibility();
                } catch (error) {
                    console.error('Error in assignment checkbox change handler:', error);
                }
            });

            $('#assignment_therapist_confirm_btn').on('click', function () {
                // Guards against a duplicate submit — .addClass('disabled')
                // below is a visual/CSS state, not the native disabled
                // attribute, so it never actually stopped a second click
                // (mouse or keyboard) from re-running this whole handler
                // and posting the same row(s) twice while the first
                // request was still in flight. Same guard the "Manage
                // Assignment" action already uses.
                if ($(this).hasClass('disabled')) {
                    return;
                }

                const $blocks = $('#assignment_therapist_items_container .assignment-therapist-item-block');

                if (!$blocks.length) {
                    $('#assignment_therapist_modal').modal('hide');
                    return;
                }

                // A brand-new row (added via "+ Add Service") has no
                // existing booking_services row of its own to attach the
                // add-service call to — any item already on this booking
                // works as the reference, same as Booked By etc. use.
                const groupRootItem = (activeAssignmentBookingItems || []).find(function (item) {
                    return !item.parent_booking_services_id;
                });

                let hasError = false;
                // With several rows checked at once, a field left blank on
                // any one of them used to abort the whole submit silently —
                // only a small inline red label under that specific row's
                // field said why, easy to miss when it's scrolled out of
                // view among several stacked cards. Tracked here so the
                // toast+scroll below can point straight at the first one.
                let $firstInvalidBlock = null;
                const submissions = [];

                $blocks.each(function () {
                    const $block = $(this);
                    const isNewRow = $block.hasClass('assignment-therapist-new-row');
                    const serviceId = $block.data('service-id');
                    const $rowCheck = $block.find('.assignment-therapist-item-select-row');

                    if (!$rowCheck.is(':checked')) {
                        // Not selected for this submit — leave it pending
                        // for next time instead of blocking on its fields.
                        return;
                    }

                    // Already-assigned/started/finished rows (see
                    // renderAssignmentTherapistExistingRow) are read-only —
                    // checking one selects it for the footer Actions
                    // dropdown (Start/Finish/Undo), not for this "Assign
                    // All" submit, which only ever applies to pending rows
                    // (and brand-new "+ Add Service" ones).
                    if (!isNewRow && $block.data('state') !== 'pending') {
                        return;
                    }

                    // Tag-qualified for the same reason as in openAssignTherapistPicker()
                    // — bootstrap-select's wrapper <div> shares these classes.
                    const $select = $block.find('select.assignment-therapist-item-select');

                    // A brand-new row only ever creates the service (see
                    // addNewAssignmentTherapistRow()'s own comment) — no
                    // Floor/Room/Start Time to validate at all, since those
                    // are Assign-time fields this row doesn't have. It's
                    // handled entirely separately from the existing/pending
                    // path below and pushed straight into submissions.
                    if (isNewRow) {
                        const $type = $block.find('select.assignment-therapist-item-new-type');
                        const $category = $block.find('select.assignment-therapist-item-new-category');
                        const $newService = $block.find('select.assignment-therapist-item-new-service');
                        const $bookedTime = $block.find('.assignment-therapist-item-new-booked-time');
                        const serviceType = $type.val();
                        const categoryId = $category.val();
                        const newServiceId = $newService.val();
                        const bookedTime = $bookedTime.val();
                        const selectionMode = $block.find('select.assignment-therapist-item-new-selection-mode').val() || 'assignment';
                        const therapistId = $select.val();

                        if (!serviceType) {
                            $block.find('.assignment-therapist-item-new-type-error').text('Service type is required.');
                            $type.addClass('is-invalid');
                            hasError = true;
                        } else {
                            $block.find('.assignment-therapist-item-new-type-error').text('');
                            $type.removeClass('is-invalid');
                        }

                        if (!categoryId) {
                            $block.find('.assignment-therapist-item-new-category-error').text('Category is required.');
                            $category.addClass('is-invalid');
                            hasError = true;
                        } else {
                            $block.find('.assignment-therapist-item-new-category-error').text('');
                            $category.removeClass('is-invalid');
                        }

                        if (!newServiceId) {
                            $block.find('.assignment-therapist-item-new-service-error').text('Service is required.');
                            $newService.addClass('is-invalid');
                            hasError = true;
                        } else {
                            $block.find('.assignment-therapist-item-new-service-error').text('');
                            $newService.removeClass('is-invalid');
                        }

                        if (!bookedTime) {
                            $block.find('.assignment-therapist-item-new-booked-time-error').text('Booked time is required.');
                            $bookedTime.addClass('is-invalid');
                            hasError = true;
                        } else {
                            $block.find('.assignment-therapist-item-new-booked-time-error').text('');
                            $bookedTime.removeClass('is-invalid');
                        }

                        // Therapist only matters for Request mode — a
                        // client asking for a specific therapist by name at
                        // booking time, same as the booking form itself.
                        // Assignment mode picks its therapist later, at
                        // real Assign time (see addServiceToBooking()'s own
                        // Request-mode handling server-side).
                        if (selectionMode === 'request' && !therapistId) {
                            $block.find('.assignment-therapist-item-select-error').text('Select a therapist for Request mode.');
                            $select.addClass('is-invalid');
                            hasError = true;
                        } else {
                            $block.find('.assignment-therapist-item-select-error').text('');
                            $select.removeClass('is-invalid');
                        }

                        if (!$firstInvalidBlock && $block.find('.is-invalid').length) {
                            $firstInvalidBlock = $block;
                        }

                        submissions.push({
                            $block: $block,
                            isNewRow: true,
                            serviceId: serviceId,
                            categoryId: categoryId,
                            newServiceId: newServiceId,
                            bookedTime: bookedTime,
                            selectionMode: selectionMode,
                            therapistId: therapistId
                        });
                        return;
                    }

                    if ($select.prop('disabled')) {
                        // No punched-in therapist for this one — already
                        // flagged inline; skip it so the rest can still
                        // go through instead of blocking the whole submit.
                        return;
                    }

                    // Start Time is a plain flatpickr <input>, not a select,
                    // so it doesn't need (or get) the tag qualifier above.
                    const $floor = $block.find('select.assignment-therapist-item-floor');
                    const $room = $block.find('select.assignment-therapist-item-room');
                    const $startTime = $block.find('.assignment-therapist-item-start-time');
                    const selectionMode = $block.find('select.assignment-therapist-item-selection-mode').val() || 'assignment';
                    const therapistId = $select.val();
                    const floor = $floor.val() || '';
                    const roomRequired = !$room.prop('disabled');
                    const roomId = $room.val() || '';
                    const startTime = $startTime.val() || '';

                    if (!therapistId) {
                        $block.find('.assignment-therapist-item-select-error').text('Select a therapist.');
                        $select.addClass('is-invalid');
                        hasError = true;
                    } else {
                        $block.find('.assignment-therapist-item-select-error').text('');
                        $select.removeClass('is-invalid');
                    }

                    if (!floor) {
                        $block.find('.assignment-therapist-item-floor-error').text('Floor is required.');
                        $floor.addClass('is-invalid');
                        hasError = true;
                    } else {
                        $block.find('.assignment-therapist-item-floor-error').text('');
                        $floor.removeClass('is-invalid');
                    }

                    if (roomRequired && !roomId) {
                        $block.find('.assignment-therapist-item-room-error').text('Room is required.');
                        $room.addClass('is-invalid');
                        hasError = true;
                    } else {
                        $block.find('.assignment-therapist-item-room-error').text('');
                        $room.removeClass('is-invalid');
                    }

                    if (!startTime) {
                        $block.find('.assignment-therapist-item-start-time-error').text('Start time is required.');
                        $startTime.addClass('is-invalid');
                        hasError = true;
                    } else {
                        $block.find('.assignment-therapist-item-start-time-error').text('');
                        $startTime.removeClass('is-invalid');
                    }

                    if (!$firstInvalidBlock && $block.find('.is-invalid').length) {
                        $firstInvalidBlock = $block;
                    }

                    const $selectedTherapistOption = $select.find('option:selected');

                    submissions.push({
                        $block: $block,
                        isNewRow: false,
                        serviceId: serviceId,
                        clientsId: $block.data('clients-id'),
                        selectionMode: selectionMode,
                        therapistId: therapistId,
                        therapistName: $selectedTherapistOption.data('name') || '',
                        therapistServicesToday: parseInt($selectedTherapistOption.data('services-today'), 10) || 0,
                        therapistBusyWith: $selectedTherapistOption.data('busy-with') || '',
                        floor: floor,
                        roomId: roomId,
                        startTime: startTime
                    });
                });

                if (hasError) {
                    // Otherwise this aborts with nothing but a small inline
                    // red label under whichever field was missing — easy to
                    // miss with several rows checked at once and the
                    // offending one scrolled out of view, which just reads
                    // as "the Assign button doesn't do anything."
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Fill in the required fields (highlighted in red) for every selected row.');
                    }
                    if ($firstInvalidBlock && $firstInvalidBlock.length) {
                        $firstInvalidBlock[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }

                if (!submissions.length) {
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('Select at least one row to assign.');
                    }
                    return;
                }

                if (submissions.some(function (s) { return s.isNewRow; }) && !groupRootItem) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Could not determine which booking to add the new service to.');
                    }
                    return;
                }

                // Best-effort check within this submit batch — the server
                // is still the authority (it also checks against every
                // other already-assigned service for that therapist/day),
                // but this catches an obvious conflict before a round trip.
                // New rows have no startTime at all (see above — they only
                // create the service, nothing to conflict-check yet), so
                // they're skipped here rather than crashing on it.
                const minutesOf = (t) => parseInt(t.slice(0, 2), 10) * 60 + parseInt(t.slice(3, 5), 10);
                let batchConflict = false;
                submissions.forEach(function (a, i) {
                    submissions.forEach(function (b, j) {
                        if (i >= j || a.isNewRow || b.isNewRow) {
                            return;
                        }

                        const withinGap = Math.abs(minutesOf(a.startTime) - minutesOf(b.startTime)) < assignmentGapMinutes;

                        if (!withinGap) {
                            return;
                        }

                        // Request mode is exempt from the same-THERAPIST gap
                        // — same as the server's own check — since the
                        // client asked for that therapist specifically.
                        const sameTherapist = a.therapistId === b.therapistId
                            && a.selectionMode !== 'request' && b.selectionMode !== 'request';

                        // Same-CLIENT gap is never exempt, even for a
                        // Request — it's about the client physically being
                        // in one place at a time, not therapist scheduling
                        // preference, so asking for a specific therapist
                        // doesn't make the client any less busy at the same
                        // moment. clientsId can be missing/undefined for
                        // some rows; only flag when both sides actually
                        // have one and they match.
                        const sameClient = !!a.clientsId && !!b.clientsId && String(a.clientsId) === String(b.clientsId);

                        if (!sameTherapist && !sameClient) {
                            return;
                        }

                        batchConflict = true;
                        const message = sameClient
                            ? 'This client has another service starting within ' + assignmentGapMinutes + ' minutes.'
                            : 'This therapist has another start time within ' + assignmentGapMinutes + ' minutes.';
                        [a, b].forEach(function (s) {
                            s.$block.find('.assignment-therapist-item-start-time-error').text(message);
                            s.$block.find('.assignment-therapist-item-start-time').addClass('is-invalid');
                        });
                    });
                });

                if (batchConflict) {
                    // Same "don't fail silently" reasoning as the hasError
                    // toast above — with several rows checked, an inline
                    // red label under one row's Start Time is easy to miss.
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Fix the service gap conflict (highlighted in red) before assigning.');
                    }
                    return;
                }

                const $action = $(this);
                const anyNewRow = submissions.some(function (s) { return s.isNewRow; });

                // Same "already worked today" nudge assignTherapistToBookingService()
                // itself returns after the fact — surfaced here instead as
                // part of the confirmation step, using the still-unfinished
                // services_today count already stashed on each Therapist
                // option (see openAssignTherapistPicker()'s loaders). Asked
                // one at a time, per therapist — its own confirmation, kept
                // separate from the generic Assign one below rather than
                // folded into its message — so cancelling one just drops
                // that row from the batch instead of aborting everything
                // or silently letting it through. Skipped for Request mode,
                // same exception the backend's own version makes.
                const flaggedForRepeatWarning = submissions.filter(function (s) {
                    return !s.isNewRow && s.selectionMode !== 'request' && s.therapistServicesToday > 0;
                });

                // Actually posts the batch — split out so it can run only
                // after the confirmation modal below is accepted, instead
                // of firing the moment Assign is clicked.
                function proceedWithAssignmentSubmit() {
                    $action.addClass('disabled').attr('aria-disabled', 'true');
                    blockUI(assignmentModalBlockTarget(), anyNewRow
                        ? 'Adding service Please Wait...'
                        : (submissions.length > 1 ? 'Assigning therapists Please Wait...' : 'Assigning therapist Please Wait...'));

                    const token = $('input[name="_token"]').first().val();
                    // Soft, non-blocking "this therapist already worked
                    // today" nudges — assignment-assign-therapist's own
                    // response carries one when it applies; collected here
                    // so they can all show alongside the one success toast
                    // below instead of getting lost among several requests.
                    const repeatAssignmentWarnings = [];
                    // A new row has no real booking_services id (and so no
                    // data-service-id) until assignment-add-service's own
                    // response hands one back — collected here so the
                    // just-created row(s) can be re-checked after the
                    // refresh below, the same way an already-existing
                    // checked row already is.
                    const newlyCreatedServiceIds = [];
                    const requests = submissions.map(function (s) {
                        // A new row only ever creates the service here — no
                        // chained assign call, no Floor/Room/Start Time to send
                        // (see addNewAssignmentTherapistRow()'s own comment for
                        // why). It lands as a normal Checked In / pending card
                        // once this refreshes, to be assigned separately later
                        // exactly like any other already-checked-in client.
                        const request = s.isNewRow
                            ? $.post("{{ url('/booking/assignment-add-service') }}", {
                                _token: token,
                                reference_service_id: groupRootItem.id,
                                category_id: s.categoryId,
                                service_id: s.newServiceId,
                                selection_mode: s.selectionMode,
                                // Sent regardless of mode now — Request
                                // still requires one (validated above),
                                // Assignment treats it as an optional early
                                // pick (see addServiceToBooking()).
                                therapist_id: s.therapistId || null,
                                service_time: s.bookedTime
                            })
                            : $.post("{{ url('/booking/assignment-assign-therapist') }}", {
                                _token: token,
                                booking_service_id: s.serviceId,
                                therapist_id: s.therapistId,
                                selection_mode: s.selectionMode,
                                floor: s.floor,
                                spa_rooms_id: s.roomId,
                                start_time: s.startTime
                            });

                        if (s.isNewRow) {
                            return request.done(function (response) {
                                if (response && response.booking_service_id) {
                                    newlyCreatedServiceIds.push(response.booking_service_id);
                                }
                            });
                        }

                        request.done(function (response) {
                            if (response && response.warning) {
                                repeatAssignmentWarnings.push(response.warning);
                            }
                        });

                        // On top of the one generic toast below for the whole
                        // batch, highlight this row's own Start Time the same
                        // way a client-side time conflict already does — the
                        // "cannot be in the past" check only really becomes
                        // stale between opening the picker and submitting (the
                        // clock moves on), so the server is the only thing that
                        // catches it reliably, but staff still deserve to see
                        // *which* field it's complaining about, not just a toast.
                        return request.fail(function (xhr) {
                            const message = xhr.responseJSON?.message || '';

                            if (/past/i.test(message)) {
                                s.$block.find('.assignment-therapist-item-start-time-error').text(message);
                                s.$block.find('.assignment-therapist-item-start-time').addClass('is-invalid');
                            }
                        });
                    });

                    $.when.apply($, requests).done(function () {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(anyNewRow
                                ? (submissions.length > 1 ? 'Services added.' : 'Service added.')
                                : (submissions.length > 1 ? 'Therapists assigned.' : 'Therapist assigned.'));

                            repeatAssignmentWarnings.forEach(function (warning) {
                                toastr.warning(warning);
                            });
                        }

                        // Stays open — per client request, same as Start/Finish/
                        // Undo — so staff can keep assigning the rest of the
                        // table instead of it closing and having to be reopened
                        // for the next row. Reuses their shared refresh helper,
                        // which reloads the Therapist & Placement table live
                        // along with every other place a service's status shows
                        // (Client Assignment table, Therapist Timing, Frontdesk
                        // grid, Booking Information modal).
                        refreshAfterAssignmentServiceAction(newlyCreatedServiceIds);
                    }).fail(function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to assign one or more therapists.');
                        }

                        // No full refresh happens on failure (see .done()
                        // above) — re-sync button labels/visibility against
                        // whatever's still checked, in case anything here
                        // changed (a row skipped for a disabled therapist
                        // select, etc.) rather than leaving stale ones showing.
                        syncAssignmentTherapistActionsVisibility();
                    }).always(function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                        unblockUI(assignmentModalBlockTarget());
                    });
                }

                // The generic "Assign the selected therapist(s)..." step —
                // unchanged from before, just moved into its own function so
                // the repeat-warning chain below can run first and land here
                // once every flagged therapist has been individually
                // resolved. anyNewRow/submissions.length are still accurate
                // at that point: this chain only ever drops non-new-row
                // entries (isNewRow is never part of the filter), so whether
                // any new row exists can't change, and submissions.length is
                // read fresh here (not a stale snapshot).
                function showFinalAssignConfirmation() {
                    if (!submissions.length) {
                        if (typeof toastr !== 'undefined') {
                            toastr.warning('Nothing left to assign — every flagged row was skipped.');
                        }
                        return;
                    }

                    showBookingActionConfirmation({
                        title: anyNewRow
                            ? (submissions.length > 1 ? 'Add Services' : 'Add Service')
                            : (submissions.length > 1 ? 'Assign Therapists' : 'Assign Therapist'),
                        message: anyNewRow
                            ? 'Add the new service(s) now? They will show as Checked In and can be assigned a therapist separately afterward.'
                            : (submissions.length > 1
                                ? 'Assign the selected therapist(s) to ' + submissions.length + ' service(s) now?'
                                : 'Assign the selected therapist to this service now?'),
                        confirmText: anyNewRow ? 'Add Service' : 'Assign',
                        actionSelector: '#assignment_therapist_confirm_btn',
                        onConfirm: function () {
                            proceedWithAssignmentSubmit();
                        }
                    });
                }

                // Walks flaggedForRepeatWarning one at a time — each gets
                // its own confirmation naming that specific therapist.
                // Confirming moves to the next; cancelling drops just that
                // submission from the batch (splice, not a full abort) and
                // still moves on. Once the whole list is worked through
                // (including the empty-list case, when nothing was flagged
                // at all), the normal Assign confirmation runs for whatever
                // remains.
                function resolveNextRepeatWarning(index) {
                    if (index >= flaggedForRepeatWarning.length) {
                        showFinalAssignConfirmation();
                        return;
                    }

                    const flagged = flaggedForRepeatWarning[index];

                    const busyWithText = flagged.therapistBusyWith ? ` (${flagged.therapistBusyWith})` : '';

                    showBookingActionConfirmation({
                        title: 'Already Assigned Today',
                        message: (flagged.therapistName || 'This therapist') + ' is already assigned to another service today' + busyWithText + ' — consider giving another therapist a chance. Continue with this assignment anyway?',
                        confirmText: 'Assign Anyway',
                        actionSelector: '#assignment_therapist_confirm_btn',
                        onConfirm: function () {
                            resolveNextRepeatWarning(index + 1);
                        },
                        onCancel: function () {
                            const idx = submissions.indexOf(flagged);
                            if (idx !== -1) {
                                submissions.splice(idx, 1);
                            }
                            resolveNextRepeatWarning(index + 1);
                        }
                    });
                }

                resolveNextRepeatWarning(0);
            });

            // ---- Assign modal footer Actions: Start Service / Finish
            // Service / Undo Assignment — moved here from the Assignment
            // Information modal's own footer, now operating on whichever
            // row(s) are checked in the Therapist & Placement table above
            // (pending rows included, though none of these three ever
            // apply to one — see eligibleStates below). A checked row that
            // isn't eligible for the chosen action is silently skipped
            // (and counted in the closing toast) rather than blocking the
            // rest of the batch.
            function getCheckedAssignmentTherapistRows() {
                return $('#assignment_therapist_items_container .assignment-therapist-item-select-row:checked')
                    .map(function () {
                        const $block = $(this).closest('.assignment-therapist-item-block');
                        return {
                            $block: $block,
                            serviceId: $block.data('service-id'),
                            state: $block.data('state'),
                            clientsId: $block.data('clients-id')
                        };
                    }).get();
            }

            // Refreshes every other place a service's status shows after
            // Assign/Start/Finish/Undo runs from here: the Assignment tab's
            // Client Assignment table and Therapist Timing, the Frontdesk
            // grid/status dashboard (and its own Booking Information
            // modal, if that's open for this same booking) — then, last,
            // since it depends on the just-refreshed item list, this
            // modal's own Basic Information/table and the Assignment
            // Information modal underneath it.
            function refreshAfterAssignmentServiceAction(newlyCreatedServiceIds) {
                if (assignmentCustomersTable) {
                    assignmentCustomersTable.ajax.reload(null, false);
                }
                refreshAssignmentAttendanceForDate(currentAssignmentDate);
                refreshFrontdeskGridLive({ date: currentAssignmentDate });

                if (
                    activeBookingInfoId &&
                    String(activeBookingInfoId) === String(activeAssignmentBookingId) &&
                    $('#booking_info_modal').hasClass('show')
                ) {
                    loadBookingInfoDetails(activeBookingInfoId);
                }

                const wasAddServiceVisible = $('#assignment_therapist_add_row_wrapper').is(':visible');

                // Whichever row(s) were checked when Assign/Start/Finish/
                // Undo fired are still checked right now (this runs before
                // the table rebuild below) — re-check every one of them
                // afterward (same-status multi-select means there can be
                // more than one) so the very next action (e.g. Finish
                // Service right after Start Service) can just run, instead
                // of staff having to re-find and re-check the rows every
                // single time. A brand-new "+ Add Service" row has no
                // data-service-id yet at this point (it isn't a real
                // booking_services row until the server creates it), so a
                // checked new row can't be found this way — its real id
                // (returned by the create call) is passed in separately as
                // newlyCreatedServiceIds and merged in below instead.
                const lastCheckedServiceIds = $('#assignment_therapist_items_container .assignment-therapist-item-select-row:checked')
                    .map(function () {
                        return String($(this).closest('.assignment-therapist-item-block').data('service-id'));
                    }).get()
                    .concat((newlyCreatedServiceIds || []).map(String));

                // Assign/Start/Finish/Undo all keep the Assign modal open
                // on success instead of closing it, so this always rebuilds
                // it in place with fresh rows/status. The Assignment
                // Information modal underneath still needs its own refresh
                // either way.
                openAssignmentBookingInfoModal(
                    activeAssignmentBookingId,
                    activeAssignmentTypeLabel,
                    activeAssignmentServiceId,
                    function () {
                        openAssignTherapistPicker(wasAddServiceVisible);

                        if (!lastCheckedServiceIds.length) {
                            return;
                        }

                        const $matches = $('#assignment_therapist_items_container .assignment-therapist-item-block')
                            .filter(function () {
                                return lastCheckedServiceIds.indexOf(String($(this).data('service-id'))) !== -1;
                            });

                        if ($matches.length) {
                            $('#assignment_therapist_items_container .assignment-therapist-item-select-row').prop('checked', false);
                            $matches.find('.assignment-therapist-item-select-row').prop('checked', true);
                            syncAssignmentTherapistActionsVisibility();
                        }
                    }
                );
            }

            function runAssignmentTherapistBatchAction(options) {
                const checkedRows = getCheckedAssignmentTherapistRows();
                const eligibleRows = checkedRows.filter(function (row) {
                    return options.eligibleStates.indexOf(row.state) !== -1;
                });
                const skippedCount = checkedRows.length - eligibleRows.length;

                if (!eligibleRows.length) {
                    if (typeof toastr !== 'undefined') {
                        toastr.warning(checkedRows.length
                            ? 'None of the selected rows are eligible for ' + options.label + '.'
                            : 'Select at least one row first.');
                    }
                    return;
                }

                // Start Service only — a single customer can only actually
                // be receiving one service at a time, so two checked rows
                // for the SAME customer can't both start together (two
                // different customers starting at once is fine, and every
                // other action here — Assign/Finish/Undo — has no such
                // conflict, so this only ever runs when the caller opts in).
                if (options.preventSameClient) {
                    const seenClientIds = new Set();
                    const duplicateRow = eligibleRows.find(function (row) {
                        const clientId = row.clientsId ? String(row.clientsId) : null;
                        if (!clientId) {
                            return false;
                        }
                        if (seenClientIds.has(clientId)) {
                            return true;
                        }
                        seenClientIds.add(clientId);
                        return false;
                    });

                    if (duplicateRow) {
                        if (typeof toastr !== 'undefined') {
                            toastr.warning('A customer can only be in one service at a time — check only one service per customer to start together.');
                        }
                        return;
                    }
                }

                function fire(extraData) {
                    blockUI(assignmentModalBlockTarget(), options.progressMessage);

                    let remaining = eligibleRows.length;
                    let successCount = 0;
                    const failMessages = [];

                    eligibleRows.forEach(function (row) {
                        // Undo Assignment needs a different endpoint for a
                        // finished row (undo the finish, keep the
                        // therapist) than an assigned/started one (clear
                        // the therapist entirely) — url can be a function
                        // of the row's state for that case, or a plain
                        // string when every eligible state shares one URL.
                        const url = typeof options.url === 'function' ? options.url(row) : options.url;

                        $.post(url, Object.assign({
                            _token: $('input[name="_token"]').first().val(),
                            booking_service_id: row.serviceId
                        }, extraData || {}))
                            .done(function (response) {
                                successCount++;

                                // Only assignment-undo-therapist's response
                                // carries these — stash them so the row's
                                // reopened pending card can restore floor/
                                // room/start time instead of starting blank.
                                if (response && 'previous_floor' in response) {
                                    assignmentUndoPreservedValues[row.serviceId] = {
                                        floor: response.previous_floor,
                                        spa_rooms_id: response.previous_spa_rooms_id,
                                        planned_start_time: response.previous_planned_start_time
                                    };
                                }
                            })
                            .fail(function (xhr) {
                                // The booking number, not row.serviceId (an
                                // internal booking_services.id, meaningless
                                // to whoever reads this toast) — every row in
                                // this modal belongs to the one booking it
                                // was opened for.
                                const bookingLabel = bookingInfoValue(activeAssignmentBookingInfo && activeAssignmentBookingInfo.booking_code);
                                failMessages.push('Booking #' + bookingLabel + ': ' + (xhr.responseJSON?.message || 'Failed.'));
                            })
                            .always(function () {
                                remaining--;

                                if (remaining > 0) {
                                    return;
                                }

                                unblockUI(assignmentModalBlockTarget());

                                if (typeof toastr !== 'undefined') {
                                    if (successCount) {
                                        let message = successCount + ' service(s) ' + options.pastTenseLabel + '.';
                                        if (skippedCount) {
                                            message += ' ' + skippedCount + ' row(s) skipped (not eligible).';
                                        }

                                        toastr.success(message);
                                    }
                                    failMessages.forEach(function (msg) {
                                        toastr.error(msg);
                                    });
                                }

                                // Stays open either way (success or fail) —
                                // per client request, so staff can keep
                                // working through the rest of the table
                                // instead of it closing and having to be
                                // reopened for the next row.
                                refreshAfterAssignmentServiceAction();
                            });
                    });
                }

                if (options.confirmTitle) {
                    showBookingActionConfirmation({
                        title: options.confirmTitle,
                        message: options.confirmMessage,
                        confirmText: options.confirmText,
                        requireReason: !!options.requireReason,
                        reasonPlaceholder: options.reasonPlaceholder || 'Enter reason',
                        reasonError: options.reasonError || 'Reason is required.',
                        actionSelector: '#' + options.triggerId,
                        onConfirm: function ($action, confirmationMethod, reason) {
                            fire(options.requireReason ? { reason: reason } : undefined);
                        }
                    });
                } else {
                    fire();
                }
            }

            $('#assignment_therapist_start_service_action').on('click', function (e) {
                e.preventDefault();
                runAssignmentTherapistBatchAction({
                    eligibleStates: ['assigned'],
                    url: "{{ url('/booking/assignment-start-service') }}",
                    progressMessage: 'Starting service(s) Please Wait...',
                    pastTenseLabel: 'started',
                    label: 'Start Service',
                    triggerId: 'assignment_therapist_start_service_action',
                    confirmTitle: 'Start Service',
                    confirmMessage: 'Start every selected, eligible service now?',
                    confirmText: 'Start Service',
                    preventSameClient: true
                });
            });

            $('#assignment_therapist_finish_service_action').on('click', function (e) {
                e.preventDefault();
                runAssignmentTherapistBatchAction({
                    eligibleStates: ['started'],
                    url: "{{ url('/booking/assignment-finish-service') }}",
                    progressMessage: 'Finishing service(s) Please Wait...',
                    pastTenseLabel: 'marked completed',
                    label: 'Finish Service',
                    triggerId: 'assignment_therapist_finish_service_action',
                    confirmTitle: 'Finish Service',
                    confirmMessage: 'Mark every selected, eligible service as finished?',
                    confirmText: 'Finish Service'
                });
            });

            // One entry per real (non-new) state — the message/label for
            // whichever single step back Undo is about to take. "pending"
            // isn't here: Undo isn't offered at all for a Checked In row
            // (see assignmentUndoLabels above) — undoing check-in is a
            // whole-booking action already available from the Frontdesk
            // tab, deliberately not duplicated here.
            const assignmentUndoStepCopy = {
                assigned: {
                    message: 'This reverts the selected service back to Checked In so it can be reassigned — the therapist, floor, and room are kept as defaults for the next assignment instead of being cleared.'
                },
                started: {
                    message: 'This clears the start time for the selected service, reverting it back to Assigned — the therapist, floor, and room stay intact.'
                },
                finished: {
                    message: 'This clears the finish time for the selected service, reverting it back to Started.'
                },
                cancelled: {
                    message: 'This restores the selected, cancelled service.'
                }
            };

            $('#assignment_therapist_undo_assign_action').on('click', function (e) {
                e.preventDefault();

                const checkedRows = getCheckedAssignmentTherapistRows();

                if (!checkedRows.length) {
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('Select a row first.');
                    }
                    return;
                }

                const state = checkedRows[0].state;
                const label = assignmentUndoLabels[state] || 'Undo';
                const stepCopy = assignmentUndoStepCopy[state] || { message: 'This reverts the selected, eligible service back one step.' };

                runAssignmentTherapistBatchAction({
                    eligibleStates: ['assigned', 'started', 'finished', 'cancelled'],
                    // Each state steps back to the endpoint for exactly one
                    // stage earlier — finished -> undo-finish (back to
                    // Started), started -> undo-start (back to Assigned),
                    // assigned -> undo-assign-therapist (back to Checked
                    // In). A finished row can't go through undo-assign
                    // directly (the backend rejects it — finish has to be
                    // undone first) and a started row can't either (undo
                    // start first) — routing per-state here is what keeps
                    // each click a single step instead of a multi-stage
                    // jump. cancelled -> uncancel-service is the odd one out
                    // (restores rather than steps back one stage), but
                    // shares this same per-state routing regardless.
                    url: function (row) {
                        if (row.state === 'finished') {
                            return "{{ url('/booking/assignment-undo-finish-service') }}";
                        }
                        if (row.state === 'started') {
                            return "{{ url('/booking/assignment-undo-start-service') }}";
                        }
                        if (row.state === 'cancelled') {
                            return "{{ url('/booking/assignment-uncancel-service') }}";
                        }
                        return "{{ url('/booking/assignment-undo-assign-therapist') }}";
                    },
                    progressMessage: 'Undoing Please Wait...',
                    pastTenseLabel: 'reverted',
                    label: label,
                    // Every other step-back here undoes something that was
                    // actually done to the client (assigned/started/
                    // finished), worth a reason for the record — undoing a
                    // Cancel just restores a service that was never
                    // actually touched, so there's nothing to explain.
                    requireReason: state !== 'cancelled',
                    triggerId: 'assignment_therapist_undo_assign_action',
                    confirmTitle: label,
                    confirmMessage: stepCopy.message,
                    confirmText: label
                });
            });

            // Multi-select cancel — when all non-cancelled rows are selected,
            // cancels the entire booking (bookings.statuses_id = 26). When only
            // some rows are selected, cancels just those specific services (see
            // cancelBookingService()). Rebuilds the cards in place on success
            // (refreshAfterAssignmentServiceAction) instead of closing the modal.
            $('#assignment_therapist_cancel_booking_action').on('click', function (e) {
                e.preventDefault();

                const $checked = $('#assignment_therapist_items_container .assignment-therapist-item-select-row:checked');
                const isFullBookingCancel = $(this).data('is-full-booking-cancel');

                if ($checked.length < 1) {
                    return;
                }

                const $blocks = $checked.closest('.assignment-therapist-item-block');
                const serviceIds = [];
                const serviceNames = [];

                $blocks.each(function() {
                    const serviceId = $(this).data('service-id');
                    if (serviceId) {
                        serviceIds.push(serviceId);
                        const item = (activeAssignmentBookingItems || []).find(function (row) {
                            return String(row.id) === String(serviceId);
                        });
                        if (item && item.service_name) {
                            serviceNames.push(bookingInfoEscape(item.service_name));
                        }
                    }
                });

                if (serviceIds.length === 0) {
                    return;
                }

                const title = isFullBookingCancel ? 'Cancel Booking' : 'Cancel Service' + (serviceIds.length > 1 ? 's' : '');
                const message = isFullBookingCancel 
                    ? 'Are you sure you want to cancel this entire booking? All services will be cancelled.'
                    : 'Are you sure you want to cancel ' + 
                      (serviceIds.length === 1 
                        ? serviceNames[0] || 'this service'
                        : serviceIds.length + ' service(s)') + 
                      '? This can\'t be undone from here.';

                showBookingActionConfirmation({
                    title: title,
                    message: message,
                    confirmText: title,
                    requireReason: true,
                    reasonPlaceholder: 'Enter cancel reason',
                    reasonError: 'Cancel reason is required.',
                    actionSelector: '#assignment_therapist_cancel_booking_action',
                    onConfirm: function ($action, confirmationMethod, reason) {
                        $action.addClass('disabled').attr('aria-disabled', 'true');
                        blockUI(assignmentModalBlockTarget(), 'Cancelling Please Wait...');

                        if (isFullBookingCancel && activeAssignmentBookingId) {
                            // Full booking cancel via status update endpoint
                            $.post("{{ url('/booking') }}/" + encodeURIComponent(activeAssignmentBookingId) + "/status", {
                                _token: $('input[name="_token"]').first().val(),
                                status_id: 26,
                                status_label: 'Cancelled',
                                cancel_reason: reason
                            }).done(function (response) {
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(response.message || 'Booking cancelled.');
                                }

                                // Close the modal and refresh everything
                                $('#assignment_therapist_modal').modal('hide');
                                if (assignmentCustomersTable) {
                                    assignmentCustomersTable.ajax.reload(null, false);
                                }
                                refreshAssignmentAttendanceForDate(currentAssignmentDate);
                                refreshFrontdeskGridLive({ date: currentAssignmentDate });
                                
                                if (activeBookingInfoId && String(activeBookingInfoId) === String(activeAssignmentBookingId) && $('#booking_info_modal').hasClass('show')) {
                                    loadBookingInfoDetails(activeBookingInfoId);
                                }
                            }).fail(function (xhr) {
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(xhr.responseJSON?.message || 'Failed to cancel booking.');
                                }
                            }).always(function () {
                                $action.removeClass('disabled').removeAttr('aria-disabled');
                                unblockUI(assignmentModalBlockTarget());
                            });
                        } else {
                            // Service-level cancel (one or more services)
                            let remaining = serviceIds.length;
                            let successCount = 0;

                            serviceIds.forEach(function(serviceId) {
                                $.post("{{ url('/booking/assignment-cancel-service') }}", {
                                    _token: $('input[name="_token"]').first().val(),
                                    booking_service_id: serviceId,
                                    reason: reason
                                }).done(function (response) {
                                    successCount++;
                                }).fail(function (xhr) {
                                    if (typeof toastr !== 'undefined') {
                                        toastr.error(xhr.responseJSON?.message || 'Failed to cancel service.');
                                    }
                                }).always(function () {
                                    remaining--;
                                    if (remaining === 0) {
                                        if (successCount > 0 && typeof toastr !== 'undefined') {
                                            toastr.success(successCount + ' service(s) cancelled.');
                                        }

                                        // Refresh all assignment tables and modals
                                        refreshAfterAssignmentServiceAction();
                                        
                                        // Also refresh the therapist timing tables explicitly
                                        if (assignmentAttendanceSpaTable) {
                                            assignmentAttendanceSpaTable.ajax.reload(null, false);
                                        }
                                        if (assignmentAttendanceSalonTable) {
                                            assignmentAttendanceSalonTable.ajax.reload(null, false);
                                        }

                                        $action.removeClass('disabled').removeAttr('aria-disabled');
                                        unblockUI(assignmentModalBlockTarget());
                                    }
                                });
                            });
                        }
                    }
                });
            });

            $(document).on('click', '#assignmentAttendanceSpaTable tbody tr:not(.dtrg-group), #assignmentAttendanceSalonTable tbody tr:not(.dtrg-group)', function () {
                $(this).closest('table').find('tbody tr').removeClass('active-row');
                $(this).addClass('active-row');
            });

            // ---- Employee Information modal (Therapist Timing action icon) ----
            // All fields are already present in the row's own DataTable data
            // (server-formatted via editColumn), so this just reads them
            // straight off the clicked row — no extra AJAX round-trip.
            function renderEmployeeInfoTasks(tasks) {
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#employeeInfoTasksTable')) {
                    $('#employeeInfoTasksTable').DataTable().destroy();
                }

                const $body = $('#employee_info_tasks_body');
                $body.empty();

                if (!tasks || !tasks.length) {
                    $body.html(
                        '<tr><td class="text-center text-muted p-1" colspan="16">No assignments found.</td></tr>'
                    );
                    return;
                }

                tasks.forEach(function (task, index) {
                    // Same paired name/phone treatment the Assignment
                    // Information and Therapist & Placement tables already
                    // use for their own Client column (see
                    // bookingInfoClientTextWithName()) — built inline here
                    // since a task row isn't a booking item (no is_child/
                    // parent_booking_services_id concept to route through
                    // that shared helper).
                    const clientName = task.client_name ? bookingInfoEscape(task.client_name) : '—';
                    const clientPhone = task.client_phone ? bookingInfoEscape(task.client_phone) : '';
                    const clientCell = '<span class="assignment-client-cell-name">' + clientName + '</span>'
                        + (clientPhone ? '<span class="assignment-client-cell-phone">' + clientPhone + '</span>' : '');
                    const actionCell = `<a href="javascript:void(0)" class="employee-info-task-material-issue-btn" data-service-id="${task.id}" title="Treatment Package Info">
                            <i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                        </a>`;

                    $body.append(`
                        <tr>
                            <td class="font-weight-bold text-center">${index + 1}</td>
                            <td>${bookingInfoEscape(task.booking_code)}</td>
                            <td>${clientCell}</td>
                            <td>${bookingInfoEscape(task.booking_type_label)}</td>
                            <td>${bookingInfoEscape(task.booking_mode_label)}</td>
                            <td>${bookingInfoEscape(task.service_name)}</td>
                            <td>${bookingInfoEscape(bookingInfoTitle(task.selection_mode))}</td>
                            <td>${bookingInfoEscape(task.booking_time)}</td>
                            <td>${bookingInfoEscape(task.checked_in_at)}</td>
                            <td>${bookingInfoEscape(task.floor)}</td>
                            <td>${bookingInfoEscape(task.room_name)}</td>
                            <td>${bookingInfoEscape(task.service_start_time)}</td>
                            <td>${bookingInfoEscape(task.service_finish_time)}</td>
                            <td>${bookingInfoEscape(task.ticket_no)}</td>
                            <td class="text-nowrap">${assignmentCustomerStatusBadge(task.status_name)}</td>
                            <td class="text-center">${actionCell}</td>
                        </tr>
                    `);
                });

                // Column 1 — Booking Number (see the <thead> above: # is 0,
                // Booking Number is 1) — rows need to already be adjacent
                // per booking for this to actually merge into one group
                // instead of splitting into repeats (see the query's own
                // ORDER BY in assignmentEmployeeTasks()).
                initBookingInfoDetailsTable('#employeeInfoTasksTable', 1);
            }

            // Backs the Action column's per-row Treatment Package info icon
            // below — a task here can belong to a completely different
            // booking from any other row (unlike activeAssignmentBookingItems,
            // which is always scoped to one booking), so it needs its own
            // lookup rather than reusing that global.
            let currentEmployeeInfoTasks = [];

            // Shared by both the Therapist Timing table's own info icon
            // (data-employee-id, a fixed value per row) and the Assign
            // modal's inline Therapist-select info icon (which has no
            // fixed id of its own — it looks up whichever therapist is
            // currently selected in its own row at click time instead).
            function openEmployeeInfoModal(employeeId) {
                if (!employeeId) {
                    return;
                }

                $.get("{{ url('/booking/assignment-employee-tasks') }}", {
                    employee_id: employeeId
                }).done(function (response) {
                    const employee = response.employee || {};
                    const tasks = response.tasks || [];
                    currentEmployeeInfoTasks = tasks;

                    $('#employee_info_title').text('Therapist Assignment Information — ' + (employee.name || ''));
                    $('#employee_info_therapist').text(employee.name || 'N/A');
                    $('#employee_info_date').text(response.date || 'N/A');
                    $('#employee_info_task_count').text(tasks.length);

                    renderEmployeeInfoTasks(tasks);

                    $('#EmployeeInfoDetailsCollapse').collapse('show');
                    $('#employeeInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                    $('#employee_info_modal').modal('show');
                }).fail(function (xhr) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(xhr.responseJSON?.message || 'Failed to load employee assignment info.');
                    }
                });
            }

            $(document).on('click', '.assignment-employee-info-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();
                openEmployeeInfoModal($(this).data('employee-id'));
            });

            // Employee Info modal's own per-row Treatment Package info icon
            // — looks the task up by service id from currentEmployeeInfoTasks
            // rather than activeAssignmentBookingItems, then reuses the same
            // shared modal-population function every other Treatment
            // Package info icon on this page does.
            $(document).on('click', '.employee-info-task-material-issue-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const serviceId = $(this).data('service-id');
                const task = currentEmployeeInfoTasks.find(function (row) {
                    return String(row.id) === String(serviceId);
                });

                showAssignmentRowMaterialIssueModal(serviceId, task);
            });

            // Inline info icon next to the Assign modal's own Therapist
            // select (both the pending-row picker and the "+ Add Service"
            // Request-mode one) — reads whichever therapist is currently
            // selected in that same field at click time, so staff can peek
            // at a candidate's work-done-today history before committing,
            // without leaving the Assign modal for the Therapist Timing tab.
            $(document).on('click', '.assignment-therapist-select-info-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const $select = $(this).closest('.assignment-therapist-field').find('select.assignment-therapist-item-select');
                const employeeId = $select.val();

                if (!employeeId) {
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('Select a therapist first.');
                    }
                    return;
                }

                openEmployeeInfoModal(employeeId);
            });

            $(document).on('click', '#assignmentCustomersTable tbody tr', function (e) {
                if ($(e.target).closest('a, button').length) {
                    return;
                }
                $('#assignmentCustomersTable tbody tr').removeClass('active-row');
                $(this).addClass('active-row');
            });

            $(document).on('keyup change', '#assignment_attendance_search', function () {
                const term = $(this).val();
                if (assignmentAttendanceSpaTable) {
                    assignmentAttendanceSpaTable.search(term).draw();
                }
                if (assignmentAttendanceSalonTable) {
                    assignmentAttendanceSalonTable.search(term).draw();
                }
            });

            $(document).on('keyup change', '#assignment_customers_search', function () {
                if (assignmentCustomersTable) {
                    assignmentCustomersTable.search($(this).val()).draw();
                }
            });

            function renderFrontdeskBookingsForDate() {
                const currentDate = formatBookingDateInput(bookingCalendar.getDate());

                $('.booking-card-wrap, .booking-group-wrap').each(function () {
                    $(this).toggle($(this).data('booking-date') === currentDate);
                });

                $('.booking-group-card').each(function () {
                    const target = $(this).data('target');
                    const $groupWrap = $(this).closest('.booking-group-wrap');

                    if ($(this).data('booking-date') !== currentDate && target) {
                        $(target).collapse('hide');
                    } else if (target && $(target).hasClass('show')) {
                        $groupWrap.hide();
                    }
                });

                applyFrontdeskFilters();
                applyTherapistGridFilters();
                refreshAssignmentAttendanceForDate(currentDate);
                refreshAssignmentCustomersForDate(currentDate);
                setTimeout(updateFrontdeskBelowIndicator, 100);
                setTimeout(function () {
                    $('#grid, #list').each(function () {
                        updateCategoryTabIndicators($(this));
                    });
                    updateTherapistSideIndicator();
                }, 100);
            }

            function updateFrontdeskBelowIndicator() {
                const $indicator = $('#frontdesk_below_indicator');
                // Only show when frontdesk tab is active
                if (!$('#frontdesk').hasClass('active') && !$('#frontdesk').hasClass('show')) {
                    $indicator.hide();
                    return;
                }
                const isSpa = $('#frontdesk-spa').hasClass('active') || $('#frontdesk-spa').hasClass('show');
                const tableId = isSpa ? '#spa_frontdesk' : '#salon_frontdesk';
                const viewportBottom = $(window).scrollTop() + $(window).height();
                let belowCount = 0;
                let $firstBelow = null;
                $(tableId + ' .booking-card-wrap:visible, ' + tableId + ' .booking-group-wrap:visible').each(function () {
                    const top = $(this).offset().top;
                    if (top + 20 > viewportBottom) {
                        belowCount++;
                        if (!$firstBelow) $firstBelow = $(this);
                    }
                });
                if (belowCount > 0) {
                    $('#frontdesk_below_count').text(belowCount);
                    $('#frontdesk_below_plural').text(belowCount === 1 ? '' : 's');
                    $indicator.data('first-below', $firstBelow).show();
                } else {
                    $indicator.hide();
                }
            }

            $(window).on('scroll.frontdeskBelow', updateFrontdeskBelowIndicator);

            // Lights up a small dot on each category tab that currently has
            // at least one assigned booking card matching the selected date,
            // so staff can see which categories have active work without
            // clicking through each tab. Every card in the therapist grid is
            // by construction already therapist-assigned ($therapistBookingGrid
            // only groups items with a therapists_id) — so "has a matching
            // card" already means "has an assignment", nothing extra to check.
            //
            // Deliberately checks data-booking-date directly rather than
            // jQuery's :visible — a card's wrapping .booking-therapist-slot
            // cell is display:none for every category except whichever tab
            // is currently active (that's the column-filter mechanism), so
            // :visible would only ever be true for the one tab last clicked.
            function updateCategoryTabIndicators($pane) {
                if (!bookingCalendar) return;
                const currentDate = formatBookingDateInput(bookingCalendar.getDate());

                $pane.find('.booking-main-category-tab').each(function () {
                    const $tab = $(this);
                    const categoryId = String($tab.data('category-id') || '');
                    let hasAssigned = false;

                    if (categoryId) {
                        $pane.find('.booking-card-wrap, .booking-group-wrap').each(function () {
                            if ($(this).data('booking-date') !== currentDate) {
                                return;
                            }
                            const $card = $(this).find('.frontdesk-booking-card, .booking-group-card').first();
                            if (String($card.data('categories-id') || '') === categoryId) {
                                hasAssigned = true;
                                return false;
                            }
                        });
                    }

                    $tab.find('.category-tab-dot').toggleClass('active', hasAssigned);
                });
            }

            // Therapist tab equivalent of the above — off-screen bookings
            // are found by scrolling .booking-calendar-shell horizontally
            // (per-therapist columns) rather than the whole page vertically.
            function updateTherapistSideIndicator() {
                const $indicator = $('#therapist_side_indicator');

                if (!$('#reception').hasClass('active') && !$('#reception').hasClass('show')) {
                    $indicator.hide();
                    return;
                }

                const isSpaPane = $('#grid').hasClass('active') || $('#grid').hasClass('show');
                const $shell = (isSpaPane ? $('#grid') : $('#list')).find('.booking-calendar-shell').first();

                if (!$shell.length) {
                    $indicator.hide();
                    return;
                }

                const visibleRight = $shell[0].getBoundingClientRect().right;
                let sideCount = 0;
                let $firstSide = null;

                $shell.find('.booking-card-wrap:visible, .booking-group-wrap:visible').each(function () {
                    const left = this.getBoundingClientRect().left;
                    if (left > visibleRight - 20) {
                        sideCount++;
                        if (!$firstSide) $firstSide = $(this);
                    }
                });

                if (sideCount > 0) {
                    $('#therapist_side_count').text(sideCount);
                    $('#therapist_side_plural').text(sideCount === 1 ? '' : 's');
                    $indicator.data('first-side', $firstSide).show();
                } else {
                    $indicator.hide();
                }
            }

            $(document).on('scroll.therapistSide', '.booking-calendar-shell', updateTherapistSideIndicator);

            $(document).on('click', '#therapist_side_indicator', function () {
                const $target = $(this).data('first-side');
                if ($target && $target.length) {
                    $target[0].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                    setTimeout(updateTherapistSideIndicator, 350);
                }
            });

            // Show the full text in a tooltip when a booking card field is truncated
            // with an ellipsis. The title is set on hover only when the element is
            // actually overflowing, so non-truncated fields get no redundant tooltip.
            $(document).on('mouseenter', [
                '.booking-card-code', '.booking-group-code',
                '.booking-card-status', '.booking-group-status',
                '.booking-card-client-name', '.booking-group-client-name',
                '.booking-card-meta', '.booking-group-meta',
                '.booking-card-mode-right', '.booking-group-mode-right'
            ].join(','), function () {
                const isOverflowing = this.scrollWidth > this.clientWidth
                    || this.scrollHeight > this.clientHeight;
                const text = (this.textContent || '').trim();

                if (isOverflowing && text) {
                    if (this.getAttribute('title') !== text) {
                        this.setAttribute('title', text);
                    }
                } else if (this.hasAttribute('title')) {
                    this.removeAttribute('title');
                }
            });

            $(document).on('click', '#frontdesk_below_indicator', function () {
                const $target = $(this).data('first-below');
                if ($target && $target.length) {
                    $('html, body').animate({ scrollTop: $target.offset().top - 80 }, 300, function () {
                        updateFrontdeskBelowIndicator();
                    });
                }
            });

            $(document).on('shown.bs.tab', 'a[href="#frontdesk-spa"], a[href="#frontdesk-salon"], a[href="#frontdesk"]', function () {
                setTimeout(updateFrontdeskBelowIndicator, 150);
            });

            function parseDisplayTimeToMins(str) {
                if (!str) return null;
                const m = str.match(/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i);
                if (!m) return null;
                let h = parseInt(m[1]), mn = parseInt(m[2]);
                const ap = m[3].toUpperCase();
                if (ap === 'PM' && h !== 12) h += 12;
                if (ap === 'AM' && h === 12) h = 0;
                return h * 60 + mn;
            }

            function parseInputTimeToMins(val) {
                if (!val) return null;
                const p = val.split(':');
                return parseInt(p[0]) * 60 + parseInt(p[1]);
            }

            function cardMatchesFilter($card, searchVal, statuses, modes, categories, timeFrom, timeTo) {
                if (searchVal) {
                    const fields = [
                        $card.data('client-name'),
                        $card.data('booking-code'),
                        $card.data('client-phone'),
                        $card.data('service-name'),
                        $card.data('therapist-name')
                    ].map(function (v) { return (v || '').toLowerCase(); });

                    if (!fields.some(function (f) { return f.indexOf(searchVal) !== -1; })) {
                        return false;
                    }
                }

                if (statuses && statuses.length) {
                    const cardClasses = ($card.attr('class') || '').split(/\s+/);
                    if (!statuses.some(function (s) { return cardClasses.indexOf(s) !== -1; })) {
                        return false;
                    }
                }

                if (modes && modes.length) {
                    const cardMode = ($card.data('booking-mode') || '').toLowerCase().replace(/[-_]/g, '');
                    if (!modes.some(function (m) { return m.toLowerCase().replace(/[-_]/g, '') === cardMode; })) {
                        return false;
                    }
                }

                if (categories && categories.length) {
                    const cardCategory = ($card.data('category-name') || '').toLowerCase();
                    if (!categories.some(function (c) { return c.toLowerCase() === cardCategory; })) {
                        return false;
                    }
                }

                if (timeFrom !== null || timeTo !== null) {
                    const cardMins = parseDisplayTimeToMins($card.data('display-time') || '');
                    if (cardMins !== null) {
                        if (timeFrom !== null && cardMins < timeFrom) return false;
                        if (timeTo   !== null && cardMins > timeTo)   return false;
                    }
                }

                return true;
            }

            function applyFrontdeskFilters() {
                if (!bookingCalendar) return;
                const currentDate = formatBookingDateInput(bookingCalendar.getDate());

                $('#spa_frontdesk, #salon_frontdesk').each(function () {
                    const $table = $(this);
                    const isSpa = $table.attr('id') === 'spa_frontdesk';

                    const searchVal  = ((isSpa ? $('#booking_spa_frontdesk_search') : $('#booking_frontdesk_search')).val() || '').trim().toLowerCase();
                    const statuses   = (isSpa ? $('#booking_spa_status_filter')    : $('#booking_status_filter')).val() || [];
                    const modes      = (isSpa ? $('#booking_spa_mode_filter')      : $('#booking_mode_filter')).val() || [];
                    const categories = (isSpa ? $('#booking_spa_category_filter') : $('#booking_category_filter')).val() || [];
                    const timeFrom   = parseInputTimeToMins((isSpa ? $('#booking_spa_time_from') : $('#booking_time_from')).val() || '');
                    const timeTo     = parseInputTimeToMins((isSpa ? $('#booking_spa_time_to')   : $('#booking_time_to')).val() || '');

                    const hasFilters = searchVal || statuses.length || modes.length || categories.length || timeFrom !== null || timeTo !== null;

                    $table.find('.booking-card-wrap').each(function () {
                        const $wrap = $(this);
                        if ($wrap.data('booking-date') !== currentDate) {
                            $wrap.hide();
                            return;
                        }
                        if (!hasFilters) {
                            $wrap.show();
                            return;
                        }
                        const $card = $wrap.find('.frontdesk-booking-card').first();
                        $wrap.toggle($card.length ? cardMatchesFilter($card, searchVal, statuses, modes, categories, timeFrom, timeTo) : true);
                    });

                    $table.find('.booking-group-wrap').each(function () {
                        const $groupWrap = $(this);
                        const collapseTarget = $groupWrap.find('.booking-group-card').data('target');
                        const $collapseEl = collapseTarget ? $(collapseTarget) : $();
                        if ($groupWrap.data('booking-date') !== currentDate) {
                            $groupWrap.hide();
                            if ($collapseEl.length && searchVal) {
                                $collapseEl.removeData('booking-search-expanded').collapse('hide');
                            }
                            return;
                        }
                        if (!hasFilters) {
                            $groupWrap.show();
                            if ($collapseEl.length) {
                                $collapseEl
                                    .removeData('booking-search-expanded')
                                    .find('.frontdesk-booking-card')
                                    .show();

                                if ($collapseEl.hasClass('show')) {
                                    $collapseEl.collapse('hide');
                                } else {
                                    syncBookingGroupFooter($collapseEl[0], false);
                                }
                            }
                            return;
                        }
                        let anyMatch = false;
                        $collapseEl.find('.frontdesk-booking-card').each(function () {
                            const matches = cardMatchesFilter($(this), searchVal, statuses, modes, categories, timeFrom, timeTo);
                            $(this).toggle(matches);
                            if (matches) {
                                anyMatch = true;
                            }
                        });
                        $groupWrap.toggle(anyMatch);

                        if ($collapseEl.length) {
                            if (searchVal && anyMatch) {
                                $collapseEl.data('booking-search-expanded', true).collapse('show');
                            } else if (!$collapseEl.data('booking-card-clicked')) {
                                $collapseEl.removeData('booking-search-expanded').collapse('hide');
                            }
                        }
                    });

                    applyBookingHighlight('#' + $table.attr('id'), searchVal);

                    // Beyond filtering/highlighting cards, also match the
                    // search text against the therapist's own name and
                    // highlight their whole column — with many columns
                    // often scrolled out of view, finding a specific
                    // therapist by name is the point, not just their cards.
                    const $chips = $table.find('.booking-main-therapist-chip');
                    let $firstMatchedChip = null;

                    $chips.each(function (index) {
                        const $chip = $(this);
                        const chipName = $chip.text().trim().toLowerCase();
                        const isMatch = !!searchVal && chipName.indexOf(searchVal) !== -1;

                        $chip.toggleClass('search-match', isMatch);
                        // $table IS .booking-main-therapists already — find()
                        // needs a plain descendant selector, not the table's
                        // own class again (that never matches a descendant).
                        $table.find('tbody tr').each(function () {
                            $(this).find('.booking-therapist-slot').eq(index).toggleClass('search-match', isMatch);
                        });

                        if (isMatch && !$firstMatchedChip) {
                            $firstMatchedChip = $chip;
                        }
                    });

                    // Bring the matched column into view — restores to
                    // wherever it already was once the search box is cleared
                    // (isMatch is only ever true with a non-empty searchVal,
                    // so an empty box just leaves every column un-highlighted
                    // without forcing any scroll of its own).
                    if ($firstMatchedChip) {
                        $firstMatchedChip[0].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                    }
                });
            }

            // Same filtering as applyFrontdeskFilters(), scoped to the
            // Therapist tab's grid tables instead — category isn't part of
            // this filter set since the category tabs already do that job
            // (a dropdown that duplicated it would just be redundant).
            function applyTherapistGridFilters() {
                if (!bookingCalendar) return;
                const currentDate = formatBookingDateInput(bookingCalendar.getDate());

                $('#spa_therapist_grid, #salon_therapist_grid').each(function () {
                    const $table = $(this);
                    const isSpa = $table.attr('id') === 'spa_therapist_grid';

                    const searchVal = ((isSpa ? $('#therapist_spa_search') : $('#therapist_salon_search')).val() || '').trim().toLowerCase();
                    const statuses  = (isSpa ? $('#therapist_spa_status_filter') : $('#therapist_salon_status_filter')).val() || [];
                    const modes     = (isSpa ? $('#therapist_spa_mode_filter')   : $('#therapist_salon_mode_filter')).val() || [];
                    const timeFrom  = parseInputTimeToMins((isSpa ? $('#therapist_spa_time_from') : $('#therapist_salon_time_from')).val() || '');
                    const timeTo    = parseInputTimeToMins((isSpa ? $('#therapist_spa_time_to')   : $('#therapist_salon_time_to')).val() || '');
                    const categories = [];

                    const hasFilters = searchVal || statuses.length || modes.length || timeFrom !== null || timeTo !== null;

                    $table.find('.booking-card-wrap').each(function () {
                        const $wrap = $(this);
                        if ($wrap.data('booking-date') !== currentDate) {
                            $wrap.hide();
                            return;
                        }
                        if (!hasFilters) {
                            $wrap.show();
                            return;
                        }
                        const $card = $wrap.find('.frontdesk-booking-card').first();
                        $wrap.toggle($card.length ? cardMatchesFilter($card, searchVal, statuses, modes, categories, timeFrom, timeTo) : true);
                    });

                    $table.find('.booking-group-wrap').each(function () {
                        const $groupWrap = $(this);
                        const collapseTarget = $groupWrap.find('.booking-group-card').data('target');
                        const $collapseEl = collapseTarget ? $(collapseTarget) : $();
                        if ($groupWrap.data('booking-date') !== currentDate) {
                            $groupWrap.hide();
                            if ($collapseEl.length && searchVal) {
                                $collapseEl.removeData('booking-search-expanded').collapse('hide');
                            }
                            return;
                        }
                        if (!hasFilters) {
                            $groupWrap.show();
                            if ($collapseEl.length) {
                                $collapseEl
                                    .removeData('booking-search-expanded')
                                    .find('.frontdesk-booking-card')
                                    .show();

                                if ($collapseEl.hasClass('show')) {
                                    $collapseEl.collapse('hide');
                                } else {
                                    syncBookingGroupFooter($collapseEl[0], false);
                                }
                            }
                            return;
                        }
                        let anyMatch = false;
                        $collapseEl.find('.frontdesk-booking-card').each(function () {
                            const matches = cardMatchesFilter($(this), searchVal, statuses, modes, categories, timeFrom, timeTo);
                            $(this).toggle(matches);
                            if (matches) {
                                anyMatch = true;
                            }
                        });
                        $groupWrap.toggle(anyMatch);

                        if ($collapseEl.length) {
                            if (searchVal && anyMatch) {
                                $collapseEl.data('booking-search-expanded', true).collapse('show');
                            } else if (!$collapseEl.data('booking-card-clicked')) {
                                $collapseEl.removeData('booking-search-expanded').collapse('hide');
                            }
                        }
                    });

                    applyBookingHighlight('#' + $table.attr('id'), searchVal);
                });

                setTimeout(updateTherapistSideIndicator, 50);
            }

            let draggedFrontdeskColumn = null;
            const categoryDragEnabled = @json($bookingTimeSetting->category_drag_enabled ?? true);

            function frontdeskColumnIndex($header) {
                return $header.closest('tr').children('th').index($header);
            }

            function moveFrontdeskColumn(table, fromIndex, toIndex) {
                if (fromIndex < 1 || toIndex < 1 || fromIndex === toIndex) {
                    return;
                }

                const rows = table.querySelectorAll('tr');
                rows.forEach(function(row) {
                    const cells = row.children;
                    const movingCell = cells[fromIndex];
                    const targetCell = cells[toIndex];

                    if (!movingCell || !targetCell) {
                        return;
                    }

                    if (fromIndex < toIndex) {
                        row.insertBefore(movingCell, targetCell.nextSibling);
                    } else {
                        row.insertBefore(movingCell, targetCell);
                    }
                });
            }

            $(document).on('dragstart', '.frontdesk-table th.frontdesk-draggable-column', function(e) {
                if (!categoryDragEnabled) {
                    e.preventDefault();
                    return;
                }

                draggedFrontdeskColumn = this;
                $(this).addClass('frontdesk-column-dragging');
                e.originalEvent.dataTransfer.effectAllowed = 'move';
                e.originalEvent.dataTransfer.setData('text/plain', $(this).data('category-id') || '');
            });

            $(document).on('dragover', '.frontdesk-table th.frontdesk-draggable-column', function(e) {
                if (!draggedFrontdeskColumn || draggedFrontdeskColumn === this) {
                    return;
                }

                if ($(draggedFrontdeskColumn).closest('table')[0] !== $(this).closest('table')[0]) {
                    return;
                }

                e.preventDefault();
                e.originalEvent.dataTransfer.dropEffect = 'move';
                $(this).addClass('frontdesk-column-drop-target');
            });

            $(document).on('dragleave', '.frontdesk-table th.frontdesk-draggable-column', function() {
                $(this).removeClass('frontdesk-column-drop-target');
            });

            $(document).on('drop', '.frontdesk-table th.frontdesk-draggable-column', function(e) {
                e.preventDefault();

                if (!draggedFrontdeskColumn || draggedFrontdeskColumn === this) {
                    return;
                }

                const $source = $(draggedFrontdeskColumn);
                const $target = $(this);
                const sourceTable = $source.closest('table')[0];
                const targetTable = $target.closest('table')[0];

                if (sourceTable !== targetTable) {
                    return;
                }

                moveFrontdeskColumn(targetTable, frontdeskColumnIndex($source), frontdeskColumnIndex($target));
                $('.frontdesk-column-drop-target').removeClass('frontdesk-column-drop-target');
            });

            $(document).on('dragend', '.frontdesk-table th.frontdesk-draggable-column', function() {
                $(this).removeClass('frontdesk-column-dragging');
                $('.frontdesk-column-drop-target').removeClass('frontdesk-column-drop-target');
                draggedFrontdeskColumn = null;
            });

            let draggedBookingCard = null;
            let bookingCardWasDragged = false;

        /*  $(document).on('dragstart', '.frontdesk-booking-card[draggable="true"]', function (e) {
                draggedBookingCard = this;
                bookingCardWasDragged = true;
                $(this).addClass('booking-dragging');
                e.originalEvent.dataTransfer.effectAllowed = 'move';
                e.originalEvent.dataTransfer.setData('text/plain', $(this).data('booking-service-id') || '');
            });

            $(document).on('dragend', '.frontdesk-booking-card[draggable="true"]', function () {
                $(this).removeClass('booking-dragging');
                $('.booking-slot').removeClass('booking-drop-target');
                draggedBookingCard = null;
                setTimeout(function () {
                    bookingCardWasDragged = false;
                }, 100);
            }); */

            $(document).on('dragover', '.booking-slot', function (e) {
                if (!draggedBookingCard) {
                    return;
                }

                e.preventDefault();
                e.originalEvent.dataTransfer.dropEffect = 'move';
                $(this).addClass('booking-drop-target');
            });

            $(document).on('dragleave', '.booking-slot', function () {
                $(this).removeClass('booking-drop-target');
            });

            $(document).on('drop', '.booking-slot', function (e) {
                e.preventDefault();
                $(this).removeClass('booking-drop-target');

                if (!draggedBookingCard) {
                    return;
                }

                const $card = $(draggedBookingCard);
                const $targetCell = $(this);
                const bookingServiceId = $card.data('booking-service-id');

                if (!bookingServiceId) {
                    return;
                }

                const payload = {
                    _token: $('input[name="_token"]').first().val(),
                    booking_type: $targetCell.data('booking-type'),
                    category_id: $targetCell.data('category-id'),
                    service_time: $targetCell.data('time-key'),
                    booking_date: formatBookingDateInput(bookingCalendar.getDate())
                };

                $.ajax({
                    url: "{{ url('/booking/service') }}/" + encodeURIComponent(bookingServiceId) + "/slot",
                    type: 'POST',
                    data: payload,
                    success: function (response) {
                        const displayDate = useEthiopianBookingCalendar ? response.booking_date_ethiopian : response.booking_date;
                        const displayTime = response.display_time || $targetCell.data('display-time');
                        const categoryName = response.category_name || $targetCell.data('category-name');

                        $card.detach().appendTo($targetCell);
                        $card.find('.booking-card-time').text(displayTime);
                        $card
                            .attr('data-booking-date', response.booking_date)
                            .attr('data-booking-display-date', displayDate)
                            .attr('data-category-name', categoryName)
                            .attr('data-display-time', displayTime)
                            .attr('data-booking-type', response.booking_type || payload.booking_type)
                            .data('booking-date', response.booking_date)
                            .data('booking-display-date', displayDate)
                            .data('category-name', categoryName)
                            .data('display-time', displayTime)
                            .data('booking-type', response.booking_type || payload.booking_type);

                        renderFrontdeskBookingsForDate();

                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || 'Booking moved successfully.');
                        }
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to move booking.');
                        }
                    }
                });
            });

            function syncBookingGroupFooter(collapseEl, expanded) {
                const targetSelector = '#' + collapseEl.id;
                const $groupCard = $('.booking-group-card[data-target="' + targetSelector + '"]');
                const $groupWrap = $groupCard.closest('.booking-group-wrap');
                let $footer = $groupWrap.children('.booking-group-footer');

                if (!$footer.length) {
                    $footer = $(collapseEl).children('.booking-group-footer[data-group-target="' + targetSelector + '"]');
                }

                if (!$footer.length) {
                    return;
                }

                const $count = $footer.find('.booking-group-booked-count');
                const $button = $footer.find('.booking-group-more');

                if (!$footer.data('original-count')) {
                    $footer.data('original-count', $count.text().trim());
                }

                if (expanded) {
                    $count.text('0');
                    $button.text('Less');
                    $(collapseEl).append($footer);
                    return;
                }

                $count.text($footer.data('original-count'));
                $button.text('More');
                $groupWrap.append($footer);
            }

            $(document).on('shown.bs.collapse', '.frontdesk-table .collapse', function () {
                if (!$(this).data('booking-search-expanded')) {
                    $(this).find('.frontdesk-booking-card').show();
                }

                if ($(this).data('booking-search-expanded')) {
                    $('.booking-group-card[data-target="#' + this.id + '"]')
                        .show()
                        .closest('.booking-group-wrap')
                        .show();
                    syncBookingGroupFooter(this, true);
                } else if (!$(this).data('booking-card-clicked')) {
                    $('.booking-group-card[data-target="#' + this.id + '"]').closest('.booking-group-wrap').hide();
                } else {
                    $('.booking-group-card[data-target="#' + this.id + '"]')
                        .show()
                        .closest('.booking-group-wrap')
                        .show();
                    syncBookingGroupFooter(this, true);
                }
            });

            $(document).on('hidden.bs.collapse', '.frontdesk-table .collapse', function () {
                const currentDate = formatBookingDateInput(bookingCalendar.getDate());
                syncBookingGroupFooter(this, false);

                $('.booking-group-card[data-target="#' + this.id + '"]').each(function () {
                    $(this).closest('.booking-group-wrap').toggle($(this).data('booking-date') === currentDate);
                });
            });

            $(document).on('mouseleave', '.frontdesk-table .collapse.show', function () {
                if ($(this).data('booking-card-clicked')) {
                    return;
                }

                if ($(this).data('booking-search-expanded')) {
                    return;
                }

                $(this).collapse('hide');
            });

            $(document).on('click', '.booking-group-more', function () {
                const target = $(this).data('target');

                if (!target) {
                    return;
                }

                if ($(target).hasClass('show')) {
                    $(target).removeData('booking-card-clicked');
                    return;
                }

                $(this)
                    .closest('.booking-group-wrap')
                    .show()
                    .find('.booking-group-card')
                    .show();

                $(target)
                    .data('booking-card-clicked', true)
                    .find('.frontdesk-booking-card')
                    .show();
            });

            $(document).on('click', '.booking-group-card', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const target = $(this).data('target');
                const $collapse = target ? $(target) : $();

                if (!$collapse.length) {
                    return;
                }

                $collapse.data('booking-card-clicked', true);

                const $firstVisibleCard = $collapse.find('.frontdesk-booking-card:visible').first();
                const $cardToOpen = $firstVisibleCard.length
                    ? $firstVisibleCard
                    : $collapse.find('.frontdesk-booking-card').first();

                if (!$cardToOpen.length) {
                    return;
                }

                $cardToOpen.trigger('click');
            });

            function bookingInfoValue(value) {
                return value ? value : 'N/A';
            }

            function bookingInfoTitle(value) {
                value = bookingInfoValue(value).toString();
                return value.charAt(0).toUpperCase() + value.slice(1);
            }

            const bookingStatusClasses = [
                'booked',
                'confirmed',
                'checked-in',
                'waiting-therapist',
                'assigned',
                'in-service',
                'service-completed',
                'ready-payment',
                'invoice-generated',
                'partially-paid',
                'paid',
                'closed',
                'cancelled',
                'no-show'
            ];

            const bookingStatusNamesById = {
                3: 'Confirmed',
                16: 'Booked',
                17: 'Checked In',
                18: 'Waiting for Therapist',
                19: 'In Service',
                20: 'Service Completed',
                21: 'Ready for Payment',
                22: 'Invoice Generated',
                23: 'Partially Paid',
                24: 'Paid',
                25: 'Closed',
                26: 'Cancelled',
                27: 'No Show',
                28: 'Assigned'
            };

            const bookingStatusClassMap = {
                'booked': 'booked',
                'confirmed': 'confirmed',
                'checked-in': 'checked-in',
                'waiting-for-therapist': 'waiting-therapist',
                'waiting-therapist': 'waiting-therapist',
                'assigned': 'assigned',
                'in-service': 'in-service',
                'service-completed': 'service-completed',
                'ready-for-payment': 'ready-payment',
                'ready-payment': 'ready-payment',
                'invoice-generated': 'invoice-generated',
                'partially-paid': 'partially-paid',
                'paid': 'paid',
                'closed': 'closed',
                'cancelled': 'cancelled',
                'no-show': 'no-show'
            };

            function bookingStatusNameFromId(statusId) {
                return bookingStatusNamesById[Number(statusId)] || '';
            }

            // Display-only relabeling — matches assignmentStatusBadgeLabels
            // (the Assignment tab's own badges) and $bookingStatusDisplay
            // (this same relabeling for server-rendered Frontdesk cards)
            // above, so live-updated cards read the same way instead of
            // flashing back to "In Service"/"Service Completed" the next
            // time this runs.
            const bookingStatusDisplayLabels = {
                'In Service': 'Started',
                'Service Completed': 'Finished'
            };

            function bookingStatusDisplayName(statusName) {
                return bookingStatusDisplayLabels[statusName] || statusName || 'Booked';
            }

            function bookingStatusClass(statusName) {
                const slug = String(statusName || 'Booked')
                    .trim()
                    .toLowerCase()
                    .replace(/&/g, 'and')
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');

                return bookingStatusClassMap[slug] || 'booked';
            }

            function setBookingInfoStatus(statusName, statusId, bookingCode = '', statusSelector = '#booking_info_status') {
                const safeStatusName = statusName || bookingStatusNameFromId(statusId) || 'Booked';
                const statusClass = bookingStatusClass(safeStatusName);
                const displayStatusName = bookingStatusDisplayName(safeStatusName);
                const statusText = bookingCode ? `${bookingCode}, ${displayStatusName}` : displayStatusName;

                $(statusSelector)
                    .removeClass(bookingStatusClasses.join(' '))
                    .addClass(statusClass)
                    .attr('data-status-name', safeStatusName)
                    .data('status-name', safeStatusName)
                    .text(bookingInfoValue(statusText));
            }

            function bookingInfoEscape(value) {
                return $('<div>').text(value || '').html();
            }

            // Two lines — name, then phone underneath — instead of one
            // "Name - Phone" line. Shared by the Assignment Information
            // modal's Client Assignment table and the Assign modal's own
            // Therapist & Placement table.
            function bookingInfoClientText(item) {
                if (item.is_child) {
                    return '<span class="text-muted font-italic">Same client</span>';
                }

                return bookingInfoClientTextWithName(item);
            }

            // Therapist & Placement cards show the client's actual name on
            // every row (even child services sharing a booking with a
            // parent service) instead of "Same client" — unlike the Client
            // Assignment table above, where that placeholder is still used.
            function bookingInfoClientTextWithName(item) {
                const name = item.client_name ? bookingInfoEscape(item.client_name) : '—';
                const phone = item.client_phone ? bookingInfoEscape(item.client_phone) : '';

                return '<span class="assignment-client-cell-name">' + name + '</span>'
                    + (phone ? '<span class="assignment-client-cell-phone">' + phone + '</span>' : '');
            }

            // Per-service status — Checked In / Assigned / In Service /
            // Service Completed — mirrors assignmentCustomersQuery()'s own
            // SQL CASE expression exactly (booking_services.floor/
            // service_start_time/service_finish_time), since /booking/{id}/
            // details doesn't return a pre-computed per-service status (only
            // the booking-level one, which is shared by every row and would
            // show "In Service" for a second service that hasn't actually
            // started yet).
            function assignmentServiceStatusLabel(item) {
                // Checked first — a service can be individually cancelled
                // (see cancelBookingService()) regardless of what stage it
                // was at, so this overrides everything else below.
                if (item.cancelled_at) {
                    return 'Cancelled';
                }
                if (item.service_finish_time) {
                    return 'Service Completed';
                }
                if (item.service_start_time) {
                    return 'In Service';
                }
                if (item.floor) {
                    return 'Assigned';
                }
                return 'Checked In';
            }

            function resetBookingInfoDetailsDataTable() {
                ['#bookingInfoSpaDetailsTable', '#bookingInfoSalonDetailsTable'].forEach(function(tableSelector) {
                    const table = document.querySelector(tableSelector);

                    if (!$.fn.DataTable || !table || !table.parentNode || !$.fn.DataTable.isDataTable(tableSelector)) {
                        return;
                    }

                    try {
                        $(tableSelector).DataTable().clear().destroy();
                    } catch (error) {
                        $(tableSelector)
                            .removeClass('dataTable no-footer')
                            .removeAttr('aria-describedby style');
                    }
                });
            }

            function initBookingInfoTableHighlight(table) {
                if (!$.fn.highlight) {
                    $.fn.highlight = function (searchText) {
                        return this.each(function () {
                            const el = $(this);
                            const text = el.text();
                            const escaped = searchText.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                            const regex = new RegExp('(' + escaped + ')', 'gi');
                            el.html(text.replace(regex, '<span class="highlight">$1</span>'));
                        });
                    };
                    $.fn.unhighlight = function () {
                        return this.find('span.highlight').each(function () {
                            $(this).replaceWith($(this).text());
                        }).end();
                    };
                }
                const applyHighlight = function () {
                    const term = table.search();
                    table.$('td').unhighlight();
                    if (term.trim()) {
                        table.$('td').highlight(term);
                    }
                };
                table.on('search.dt draw.dt', applyHighlight);
            }

            // groupColumnIndex is optional — only employeeInfoTasksTable
            // passes one (see renderEmployeeInfoTasks(), grouped by its
            // Booking Number column) so every other caller of this shared
            // initializer keeps behaving exactly as before. A numeric
            // column index works for rowGroup.dataSrc here (rather than a
            // named field like assignmentCustomersTable's own
            // "booking_code_group") because this table is built from
            // already-rendered DOM rows, not a named ajax/data source.
            function initBookingInfoDetailsTable(tableSelector, groupColumnIndex) {
                if (!$.fn.DataTable || $.fn.DataTable.isDataTable(tableSelector)) {
                    return;
                }

                const options = {
                    paging: false,
                    searching: true,
                    info: false,
                    ordering: false,
                    scrollX: true,
                    autoWidth: false,
                    dom: '<"booking-info-dt-search-wrap"f>t',
                    language: {
                        emptyTable: 'No details found.',
                        search: '',
                        searchPlaceholder: 'Search...'
                    }
                };

                if (typeof groupColumnIndex === 'number') {
                    options.rowGroup = { dataSrc: groupColumnIndex };
                    // The grouped column's own value is already shown in the
                    // group header row above each set — showing it again in
                    // every data row too would just be redundant.
                    options.columnDefs = [{ targets: groupColumnIndex, visible: false }];
                }

                const table = $(tableSelector).DataTable(options);

                initBookingInfoTableHighlight(table);
            }

            function initBookingInfoDetailsDataTable() {
                initBookingInfoDetailsTable('#bookingInfoSpaDetailsTable');
                initBookingInfoDetailsTable('#bookingInfoSalonDetailsTable');
            }

            function renderBookingInfoDetailsRows(items, bodySelector, emptyText) {
                const $body = $(bodySelector);
                $body.empty();

                if (!items || !items.length) {
                    $body.html(
                        `<tr>
                            <td class="text-center text-muted p-1">${emptyText}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>`
                    );
                    return;
                }

                let parentRowNumber = 0;

                items.forEach(function (item) {
                    const childIcon = item.is_child ? '<i class="fa fa-turn-down-right text-info"></i>' : (++parentRowNumber);
                    const clientCode = item.is_child ? '' : bookingInfoEscape(item.client_member_id || item.clients_id || '');
                    const clientName = item.is_child ? '<span class="text-muted font-italic">Same client</span>' : bookingInfoEscape(item.client_name || '');
                    const clientPhone = item.is_child ? '' : bookingInfoEscape(item.client_phone || '');
                    const isWithoutService = !!item.without_service;
                    const serviceText = isWithoutService
                        ? '<span class="text-warning font-weight-bold">Without service</span>'
                        : (item.service_name ? bookingInfoEscape(item.service_name) : '<span class="text-muted">N/A</span>');
                    const therapistText = isWithoutService
                        ? '<span class="text-muted">—</span>'
                        : bookingInfoEscape(item.therapist_name);
                    const bookingTimeText = isWithoutService
                        ? '<span class="text-muted">—</span>'
                        : bookingInfoEscape(item.display_time);
                    // checked_in_at comes from the `actions` log, joined by
                    // bookings_id (see booking_add()) — it's the FIRST time
                    // this booking was ever checked in, which can still be
                    // non-null even after an Undo/Reschedule sends it back
                    // to Booked/Confirmed (the old log entry isn't deleted).
                    // Gating on the row's actual current status, not just
                    // checked_in_at being non-null, is what keeps a Booked
                    // row from showing a stale check-in time left over from
                    // before it was reverted.
                    const currentStatusName = String(item.service_status_name || item.status_name || '').toLowerCase();
                    const isCheckedInOrLater = ['checked in', 'assigned', 'in service', 'service completed'].includes(currentStatusName);
                    const checkInTimeText = (isWithoutService || !isCheckedInOrLater)
                        ? '<span class="text-muted">—</span>'
                        : bookingInfoEscape(formatAssignmentDateTime(item.checked_in_at, 'time'));
                    // service_status_name is computed server-side in
                    // booking_add() — per-service, not the booking's shared
                    // status, so two services on one booking each show
                    // their own real progress instead of both flashing to
                    // whichever stage the last-changed one reached.
                    const statusText = isWithoutService
                        ? '<span class="text-muted">—</span>'
                        : assignmentCustomerStatusBadge(item.service_status_name || 'Checked In');
                    // "Booked by" (is_marked_for_booking) moved up to the
                    // Basic Information card's own Booked By field instead
                    // of a per-row badge here — see #booking_info_client.
                    const actionInfo = [];

                    if (item.without_service) {
                        actionInfo.push('<span class="badge badge-warning">Without service</span>');
                    }


                    const row = `
                        <tr class="${item.is_child ? 'booking-child-service-row' : ''}">
                            <td class="font-weight-bold text-center">${childIcon}</td>
                            <td>${clientCode}</td>
                            <td>${clientName}</td>
                            <td>${clientPhone}</td>
                            <td>${bookingInfoEscape(item.category_name)}</td>
                            <td>${serviceText}</td>
                            <td>${bookingInfoEscape(bookingInfoTitle(item.selection_mode || 'assignment'))}</td>
                            <td>${therapistText}</td>
                            <td>${bookingTimeText}</td>
                            <td>${checkInTimeText}</td>
                            <td class="text-nowrap">${statusText}</td>
                            <td class="text-nowrap">${actionInfo.length ? actionInfo.join(' ') : '<span class="text-muted">—</span>'}</td>
                        </tr>
                    `;

                    $body.append(row);
                });
            }

            function renderBookingInfoDetails(items, booking) {
                resetBookingInfoDetailsDataTable();
                const details = items || [];
                booking = booking || {};
                const activeModalBookingType = String($('#booking_info_modal').data('active-booking-type') || '').toLowerCase();
                activeBookingInfoHasServiceMissingRow = details.some(function(item) {
                    return !!item.without_service || !item.services_id;
                });
                const spaItems = details.filter(function(item) {
                    return (item.booking_type || '').toString().toLowerCase() !== 'salon';
                });
                const salonItems = details.filter(function(item) {
                    return (item.booking_type || '').toString().toLowerCase() === 'salon';
                });

                // Populate inline info panels
                const spaParents   = spaItems.filter(function(i)   { return !i.is_child; });
                const salonParents = salonItems.filter(function(i) { return !i.is_child; });
                const spaMode   = spaParents.length   ? bookingInfoTitle(spaParents[0].booking_mode)   : '—';
                const salonMode = salonParents.length ? bookingInfoTitle(salonParents[0].booking_mode) : '—';
                const spaDirect   = spaParents.length   ? !!spaParents[0].direct_booking   : false;
                const salonDirect = salonParents.length ? !!salonParents[0].direct_booking : false;

                // Match the Add/Edit Booking modal's "No. of Clients": the planned
                // count if one was set, otherwise however many client rows exist.
                const plannedSpaCount = booking.planned_client_count_spa;
                const plannedSalonCount = booking.planned_client_count_salon;
                const spaCount = (plannedSpaCount !== null && plannedSpaCount !== undefined)
                    ? plannedSpaCount
                    : (spaParents.length || 0);
                const salonCount = (plannedSalonCount !== null && plannedSalonCount !== undefined)
                    ? plannedSalonCount
                    : (salonParents.length || 0);

                $('#booking_info_spa_type').text(spaParents.length   ? 'Spa'   : '—');
                $('#booking_info_spa_mode').text(spaMode);
                $('#booking_info_spa_direct').prop('checked', spaDirect);
                $('#booking_info_spa_count').text(spaCount || '0');
                $('#booking_info_salon_type').text(salonParents.length ? 'Salon' : '—');
                $('#booking_info_salon_mode').text(salonMode);
                $('#booking_info_salon_direct').prop('checked', salonDirect);
                $('#booking_info_salon_count').text(salonCount || '0');

                const spaHasDirect = spaParents.some(function(i) { return !!i.direct_booking; });
                const salonHasDirect = salonParents.some(function(i) { return !!i.direct_booking; });
                // Direct check-in booking: show the "Direct Check-in" line only.
                // Walk-in / Phone booking: hide "Direct Check-in" (No) and show the
                // "Booking" line with the mode instead.
                if (spaHasDirect) {
                    $('#booking_info_spa_direct').prop('checked', true);
                    $('#booking_info_spa_direct').closest('.booking-info-ctrl-item').show();
                    $('#booking_info_spa_mode').closest('.booking-info-ctrl-item').hide();
                } else {
                    $('#booking_info_spa_mode').closest('.booking-info-ctrl-item').show();
                    $('#booking_info_spa_direct').closest('.booking-info-ctrl-item').hide();
                }
                if (salonHasDirect) {
                    $('#booking_info_salon_direct').prop('checked', true);
                    $('#booking_info_salon_direct').closest('.booking-info-ctrl-item').show();
                    $('#booking_info_salon_mode').closest('.booking-info-ctrl-item').hide();
                } else {
                    $('#booking_info_salon_mode').closest('.booking-info-ctrl-item').show();
                    $('#booking_info_salon_direct').closest('.booking-info-ctrl-item').hide();
                }

                renderBookingInfoDetailsRows(spaItems, '#booking_info_spa_details_body', 'No spa details found.');
                renderBookingInfoDetailsRows(salonItems, '#booking_info_salon_details_body', 'No salon details found.');
                $('#booking-info-spa-tab .booking-info-tab-count').text('(' + spaItems.length + ')');
                $('#booking-info-salon-tab .booking-info-tab-count').text('(' + salonItems.length + ')');
                syncBookingInfoActions();
                showBookingInfoTypeTab(activeModalBookingType === 'salon' ? 'salon' : 'spa');

                initBookingInfoDetailsDataTable();
                setTimeout(function() {
                    showBookingInfoTypeTab(activeModalBookingType === 'salon' ? 'salon' : 'spa');
                    if ($.fn.DataTable) {
                        ['#bookingInfoSpaDetailsTable', '#bookingInfoSalonDetailsTable'].forEach(function(tableSelector) {
                            if ($.fn.DataTable.isDataTable(tableSelector)) {
                                $(tableSelector).DataTable().columns.adjust();
                            }
                        });
                    }
                }, 0);
            }

            function loadBookingInfoDetails(bookingId) {
                resetBookingInfoDetailsDataTable();
                $('#booking_info_spa_details_body').html('<tr><td class="text-center text-muted p-1">Loading...</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
                $('#booking_info_salon_details_body').html('<tr><td class="text-center text-muted p-1">Loading...</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(bookingId) + "/details",
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        renderBookingInfoDetails(response.items || [], response.booking || {});
                    },
                    error: function () {
                        resetBookingInfoDetailsDataTable();
                        $('#booking_info_spa_details_body').html('<tr><td class="text-center text-danger p-1">Unable to load details.</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
                        $('#booking_info_salon_details_body').html('<tr><td class="text-center text-danger p-1">Unable to load details.</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
                    }
                });
            }

            function bookingLogText(value) {
                return $('<div>').text(value || '').html();
            }

            function setminilog(actions, targetPosition) {
                let list = '';
                $(targetPosition).html('');

                $.each(actions, function (index, value) {
                    // Only the timeline bullet is colour-coded — the entry title
                    // itself is always plain black text. The action name (not just
                    // the resulting status) drives the colour, since e.g. a newly
                    // Created booking and a Checked-in booking can share the same
                    // "Booked"/"Checked In" status text but need different bullets.
                    const action = String(value.action || '');
                    let icons = 'primary timeline-point';
                    let reason = value.reason
                        ? '<p class="text-muted"><b><u>Reason: </u></b>' + bookingLogText(value.reason) + '.</p>'
                        : '';

                    if (/cancel|undo/i.test(action)) {
                        // Cancel Booking (including auto-cancel) and Undo.
                        icons = 'danger timeline-point';
                    } else if (/created/i.test(action)) {
                        // Booking Create.
                        icons = 'secondary timeline-point';
                    } else if (/edit|updated|check.?[\s-]?in/i.test(action)) {
                        // Edit actions and Check-in.
                        icons = 'warning timeline-point';
                    } else {
                        switch (value.status) {
                            case 'Booked':
                            case 'Added':
                            case 'In Service':
                            case 'Service Completed':
                            case 'Paid':
                            case 'Closed':
                                icons = 'success timeline-point';
                                break;
                            case 'Cancelled':
                            case 'No Show':
                                icons = 'danger timeline-point';
                                break;
                            case 'Partially Paid':
                            case 'Ready for Payment':
                                icons = 'warning timeline-point';
                                break;
                        }
                    }

                    list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                        icons +
                        ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 text-dark">' + bookingLogText(value.action) +
                        '</h6><span class="text-muted"><i class="fa-regular fa-user"></i> ' + bookingLogText(value.user || 'System') +
                        '</span><br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + bookingLogText(value.time) +
                        '</span>' + reason + '</div></li>';
                });

                $(targetPosition).append(list);
                setTimeout(function () {
                    $(targetPosition).parent().scrollTop(0);
                }, 200);
            }

            let activeBookingInfoCard = null;
            let activeBookingInfoId = null;
            let activeBookingInfoStatusId = null;
            let activeBookingInfoHasServiceMissingRow = false;

            function showBookingInfoTypeTab(bookingType) {
                const isSalon = String(bookingType || '').toLowerCase() === 'salon';
                const tabSelector = isSalon ? '#booking-info-salon-tab' : '#booking-info-spa-tab';
                const paneSelector = isSalon ? '#booking-info-salon-pane' : '#booking-info-spa-pane';

                $('#booking-info-spa-tab, #booking-info-salon-tab')
                    .removeClass('active')
                    .attr('aria-selected', 'false');
                $(tabSelector)
                    .addClass('active')
                    .attr('aria-selected', 'true');

                $('#booking-info-spa-pane, #booking-info-salon-pane')
                    .removeClass('show active');
                $(paneSelector)
                    .addClass('show active');

                $('#booking-info-spa-panel').toggleClass('d-none', isSalon);
                $('#booking-info-salon-panel').toggleClass('d-none', !isSalon);
            }

            function syncBookingInfoActions() {
                const statusId = Number(activeBookingInfoStatusId);
                const statusName = String($('#booking_info_status').data('status-name') || '').trim().toLowerCase();
                const isBooked = statusId === 16; // Booked
                const isConfirmed = statusId === 3; // Confirmed
                const canCheckIn = isBooked || isConfirmed;
                const isConfirmedOrCheckedIn = [3, 16, 17].includes(statusId); // Confirmed, Booked, Checked In
                const isDirectBooking = !!activeBookingInfoCard
                    && Number(activeBookingInfoCard.data('direct-booking')) === 1;
                // Reschedule and "Undo Confirmation"/"Undo Check-in" don't apply to
                // Direct Check-In bookings — hide those regardless of status for any
                // booking checked in directly, since Direct Check-in skips the normal
                // Booked -> Confirmed -> Checked In flow those undo. "Undo Cancelled"
                // (status 26) is independent of that flow and applies either way —
                // every cancelled booking in production so far happens to be a direct
                // one, and excluding it here was hiding Undo for all of them.
                const canUndo = statusId === 26 || ((statusId === 3 || statusId === 17) && !isDirectBooking);
                // Cancel is available for Booked bookings, and for any booking that
                // has reached status 17 (Checked In or Confirmed) — not just the ones
                // checked in directly.
                const canCancel = isBooked || statusId === 3 || statusId === 17;

                // A still-active (Booked/Confirmed) booking can be rescheduled once it
                // is in the past — either the date has passed, or it is today but the
                // booking time has already gone by.
                const isPastBookingDate = (function () {
                    const raw = activeBookingInfoCard ? String(activeBookingInfoCard.data('booking-date') || '') : '';
                    const bookingDate = new Date(raw);
                    if (!raw || isNaN(bookingDate.getTime())) {
                        return false;
                    }
                    const now = new Date();
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    bookingDate.setHours(0, 0, 0, 0);

                    if (bookingDate < today) {
                        return true;
                    }
                    // Same day: compare the booking time against the current time.
                    if (bookingDate.getTime() === today.getTime()) {
                        const timeMins = parseDisplayTimeToMins(activeBookingInfoCard.data('display-time') || '');
                        if (timeMins !== null) {
                            return timeMins < (now.getHours() * 60 + now.getMinutes());
                        }
                    }
                    return false;
                })();
                const canReschedule = isConfirmedOrCheckedIn && isPastBookingDate && !isDirectBooking;

                $('#booking_edit_action').toggle(isConfirmedOrCheckedIn);
                $('#booking_reschedule_action').toggle(canReschedule);
                $('#booking_check_in_action').toggle(canCheckIn);
                $('#booking_cancel_action').toggle(canCancel);
                $('#booking_confirm_action').toggle(isBooked);
                $('#booking_undo_action').toggle(canUndo);

                // Name the Undo action after the status it will revert, for clarity.
                let undoLabel = 'Undo Booking';
                if (statusId === 3 || statusName === 'confirmed') {
                    undoLabel = 'Undo Confirmation';
                } else if (statusId === 17 || statusName === 'checked in') {
                    undoLabel = 'Undo Check-in';
                } else if (statusName === 'checked out' || statusName === 'closed') {
                    undoLabel = 'Undo Check-out';
                } else if (statusId === 26 || statusName === 'cancelled') {
                    undoLabel = 'Undo Cancel';
                }
                $('#booking_undo_action').html('<i class="fa-solid fa-rotate-left"></i> ' + undoLabel);
            }

            $(document).on('click', '.frontdesk-booking-card', function (e) {
                if (bookingCardWasDragged) {
                    e.preventDefault();
                    e.stopPropagation();
                    return;
                }

                e.preventDefault();
                e.stopPropagation();
                $('.dropdown-menu.show').removeClass('show');

                const $card = $(this);
                const $group = $card.closest('.frontdesk-table .collapse');
                activeBookingInfoCard = $card;
                activeBookingInfoId = $card.data('booking-id');
                activeBookingInfoStatusId = $card.data('status-id');

                if ($group.length) {
                    $group.data('booking-card-clicked', true);
                }

                $('#booking_info_title').text('Booking Information ' );
                setBookingInfoStatus($card.data('status-name'), activeBookingInfoStatusId, $card.data('booking-code'));
                $('#booking_info_code').text(bookingInfoValue($card.data('booking-code')));
                $('#booking_info_client').text(bookingInfoValue($card.data('client-name')));
                $('#booking_info_date').text(
                    bookingInfoValue($card.data('booking-display-date')) !== 'N/A'
                        ? bookingInfoValue($card.data('booking-display-date'))
                        : formatBookingDisplayDate($card.data('booking-date'))
                );
                $('#booking_info_time').text(bookingInfoValue($card.data('display-time')));
                $('#booking_info_category').text(bookingInfoValue($card.data('category-name')));
                $('#booking_info_service').text(bookingInfoValue($card.data('service-name')));
                $('#booking_info_therapist').text(bookingInfoValue($card.data('therapist-name')));
                $('#booking_info_type').text(bookingInfoTitle($card.data('booking-type')));
                $('#booking_info_mode').text(bookingInfoTitle($card.data('booking-mode')));
                $('#booking_info_selection').text(bookingInfoTitle($card.data('selection-mode')));
                $('#booking_info_remark').text(bookingInfoValue($card.data('remark')));
                syncBookingInfoActions();
                // Prefer explicit card type when valid; otherwise infer from the frontdesk section.
                const cardBookingType = String($card.data('booking-type') || '').toLowerCase();
                const bookingInfoTabType = (cardBookingType === 'spa' || cardBookingType === 'salon')
                    ? cardBookingType
                    : ($card.closest('#frontdesk-salon').length ? 'salon' : 'spa');
                $('#booking_info_modal').data('active-booking-type', bookingInfoTabType);
                showBookingInfoTypeTab(bookingInfoTabType);
                loadBookingInfoDetails(activeBookingInfoId);

                $('#DetailsCollapse_booking_info').collapse('show');
                $('#bookingInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                $('#booking_info_modal').modal('show');
            });

            $('#booking_info_modal').on('hidden.bs.modal', function () {

                $('.frontdesk-table .collapse').removeData('booking-card-clicked');
                resetBookingInfoDetailsDataTable();
                $('#booking_info_spa_details_body').html('<tr><td class="text-center text-muted p-1">No spa details found.</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
                $('#booking_info_salon_details_body').html('<tr><td class="text-center text-muted p-1">No salon details found.</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
                // Reset inline info panels
                $('#booking_info_spa_type, #booking_info_spa_mode, #booking_info_spa_count').text('—');
                $('#booking_info_salon_type, #booking_info_salon_mode, #booking_info_salon_count').text('—');
                $('#booking_info_spa_direct, #booking_info_salon_direct').prop('checked', false);
                $('#booking-info-spa-tab .booking-info-tab-count, #booking-info-salon-tab .booking-info-tab-count').text('(0)');
                $('#booking-info-spa-panel').removeClass('d-none');
                $('#booking-info-salon-panel').addClass('d-none');
                $(this).removeData('active-booking-type');
                activeBookingInfoCard = null;
                activeBookingInfoId = null;
                activeBookingInfoStatusId = null;
                activeBookingInfoHasServiceMissingRow = false;
                setTimeout(function() {
                    if (!$('.modal.show').length) {
                        $('body').removeClass('modal-open').css('padding-right', '');
                        $('.modal-backdrop').remove();
                    }
                }, 150);
            });

            $('#booking_info_modal').on('shown.bs.modal', function () {
                const modalType = String($(this).data('active-booking-type') || '').toLowerCase();
                if (modalType === 'spa' || modalType === 'salon') {
                    showBookingInfoTypeTab(modalType);
                }
            });

            $('a[data-toggle="tab"][href="#booking-info-spa-pane"], a[data-toggle="tab"][href="#booking-info-salon-pane"]').on('shown.bs.tab', function () {
                const target = $(this).attr('href');
                if (target === '#booking-info-spa-pane') {
                    $('#booking-info-spa-panel').removeClass('d-none');
                    $('#booking-info-salon-panel').addClass('d-none');
                } else {
                    $('#booking-info-salon-panel').removeClass('d-none');
                    $('#booking-info-spa-panel').addClass('d-none');
                }
                const tableSelector = target === '#booking-info-salon-pane'
                    ? '#bookingInfoSalonDetailsTable'
                    : '#bookingInfoSpaDetailsTable';

                if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableSelector)) {
                    $(tableSelector).DataTable().columns.adjust();
                }
            });

            $('#assignment_booking_info_modal').on('shown.bs.modal', function () {
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#assignmentBookingInfoDetailsTable')) {
                    $('#assignmentBookingInfoDetailsTable').DataTable().columns.adjust();
                }
            });

            $('#employee_info_modal').on('shown.bs.modal', function () {
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#employeeInfoTasksTable')) {
                    $('#employeeInfoTasksTable').DataTable().columns.adjust();
                }
            });

            function updateBookingInfoStatus(statusId, fallbackStatusName, fallbackMessage, $action, extraData = {}) {
                const currentStatusId = Number(activeBookingInfoStatusId);
                const currentStatusName = String($('#booking_info_status').data('status-name') || '').trim().toLowerCase().replace(/-/g, ' ');
                const targetStatusId = Number(statusId);
                const targetStatusLabel = String(extraData.status_label || fallbackStatusName || '').trim().toLowerCase().replace(/-/g, ' ');
                const isConfirmedToCheckedIn = currentStatusId === 17 &&
                    targetStatusId === 17 &&
                    targetStatusLabel === 'checked in';
                const isUndoToBooked = targetStatusId === 16 && (
                    (currentStatusId === 3 && ['', 'confirmed'].includes(currentStatusName)) ||
                    (currentStatusId === 17 && ['', 'confirmed', 'checked in'].includes(currentStatusName)) ||
                    (currentStatusId === 26 && ['', 'cancelled'].includes(currentStatusName))
                );
                // Cancel is also allowed directly from Confirmed (3) and Checked In (17) to
                // Cancelled (26) — not just from Booked — alongside the Undo/
                // Confirm-to-CheckedIn exceptions.
                const isCancelFromConfirmed = currentStatusId === 3 && targetStatusId === 26;
                const isCancelFromCheckedIn = currentStatusId === 17 && targetStatusId === 26;

                if (!activeBookingInfoId) {
                    return;
                }

                if (currentStatusId === 16 && ![3, 17, 26].includes(targetStatusId)) {
                    return;
                }

                if ([3, 17, 26].includes(currentStatusId) && !isUndoToBooked && !isConfirmedToCheckedIn && !isCancelFromConfirmed && !isCancelFromCheckedIn) {
                    return;
                }

                if (![3, 16, 17, 26].includes(currentStatusId)) {
                    return;
                }

                $action.addClass('disabled').attr('aria-disabled', 'true');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(activeBookingInfoId) + "/status",
                    type: 'POST',
                    data: {
                        _token: $('input[name="_token"]').first().val(),
                        status_id: statusId,
                        ...extraData
                    },
                    success: function (response) {
                        activeBookingInfoStatusId = response.status_id;
                        const newStatusName = response.status_name || fallbackStatusName;
                        setBookingInfoStatus(newStatusName, response.status_id, activeBookingInfoCard ? activeBookingInfoCard.data('booking-code') : '');

                        if (activeBookingInfoCard && activeBookingInfoCard.length) {
                            const newStatusClass = bookingStatusClass(newStatusName);
                            const bookingCode = String(activeBookingInfoCard.data('booking-code') || '');

                            // Update every frontdesk card sharing this booking number
                            // (Spa and Salon) so all related cards stay in sync.
                            const $relatedCards = bookingCode
                                ? $('.frontdesk-booking-card').filter(function () {
                                    return String($(this).data('booking-code') || '') === bookingCode;
                                })
                                : activeBookingInfoCard;

                            $relatedCards.each(function () {
                                const $card = $(this);
                                const oldStatusClass = bookingStatusClass($card.data('status-name'));

                                $card
                                    .removeClass(oldStatusClass)
                                    .addClass(newStatusClass)
                                    .attr('data-status-id', response.status_id)
                                    .attr('data-status-name', newStatusName)
                                    .attr('draggable', [16, 17].includes(Number(response.status_id)) ? 'true' : 'false')
                                    .data('status-id', response.status_id)
                                    .data('status-name', newStatusName);

                                $card.find('.booking-card-status')
                                    .removeClass(bookingStatusClasses.join(' '))
                                    .addClass(newStatusClass)
                                    .text(bookingStatusDisplayName(newStatusName));
                            });
                        }

                        syncBookingInfoActions();
                        // Confirm/Check-in/Cancel/Undo patch the frontdesk
                        // card in place above rather than reloading the grid,
                        // so unlike refreshFrontdeskGridLive() this is the
                        // only place that needs to explicitly ask for a
                        // fresh stat-card count after one of those actions.
                        refreshBookingStatusSummary();
                        
                        // Reload the booking info detail tables to show updated status
                        if (activeBookingInfoId) {
                            loadBookingInfoDetails(activeBookingInfoId);
                        }

                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || fallbackMessage);
                        }
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to update booking.');
                        }
                    },
                    complete: function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                    }
                });
            }

            function showBookingActionConfirmation(options) {
                $('#confirmationModalLabel').text(options.title || 'Confirmation');
                $('#confirmationModalMessage').text(options.message || 'Are you sure you want to proceed?');
                $('#reason_box').toggle(!!options.requireReason);
                $('#confirm_reason').attr('placeholder', options.reasonPlaceholder || 'Enter Reason');
                $('#confirm_reason').val('');
                $('#confirm_reason-error').text('');
                $('#booking_confirmation_method_box').toggle(!!options.requireMethod);
                $('#booking_confirmation_method').val('');
                $('#booking_confirmation_method-error').text('');
                $('#confirmButton').text(options.confirmText || 'Confirm');

                let wasConfirmed = false;

                $('#confirmButton').off('click').on('click', function () {
                    const confirmationMethod = $('#booking_confirmation_method').val();
                    const reason = ($('#confirm_reason').val() || '').trim();

                    if (options.requireMethod && !confirmationMethod) {
                        $('#booking_confirmation_method-error').text('Confirmation method is required.');
                        return;
                    }

                    if (options.requireReason && !reason) {
                        $('#confirm_reason-error').text(options.reasonError || 'Reason is required.');
                        return;
                    }

                    wasConfirmed = true;
                    // Deferred until the modal has actually finished hiding
                    // (not fired right after triggering hide) — a chained
                    // confirmation (e.g. the Assign flow's per-therapist
                    // repeat-use warnings, which call showBookingActionConfirmation
                    // again from inside onConfirm to show the next step on
                    // this SAME modal) would otherwise call modal('show')
                    // while the fade-out transition from this hide is still
                    // in progress. Bootstrap's modal plugin silently ignores
                    // a show() fired mid-transition on the same element, so
                    // the next dialog in the chain would never actually
                    // appear — reading as "the button doesn't respond."
                    $('#confirmationModal').one('hidden.bs.modal', function () {
                        options.onConfirm($(options.actionSelector), confirmationMethod, reason);
                    });
                    $('#confirmationModal').modal('hide');
                });

                // Optional — only fires when the modal is dismissed WITHOUT
                // confirming (Cancel/X/backdrop/Esc). Most callers don't
                // need this (not confirming just means nothing happens),
                // but a confirmation chain (e.g. the Assign flow's per-
                // therapist repeat-use warnings) needs to know "the user
                // said no" too, so it can move on to the next one either
                // way instead of stalling. Namespaced + .one() so each call
                // only ever fires its own callback once, not a previous
                // call's leftover handler.
                $('#confirmationModal').off('hidden.bs.modal.confirmationCancel').one('hidden.bs.modal.confirmationCancel', function () {
                    if (!wasConfirmed && typeof options.onCancel === 'function') {
                        options.onCancel();
                    }
                });

                $('#confirmationModal').modal('show');
            }

            function setBookingSelectValue($select, value) {
                const fp = $select[0] && $select[0]._flatpickr;
                if (fp) {
                    if (value) {
                        fp.setDate(value, false);
                        // Force update of altInput display
                        if (fp.altInput && fp.selectedDates.length) {
                            fp.altInput.value = fp.formatDate(fp.selectedDates[0], fp.config.altFormat);
                        }
                    } else {
                        fp.clear(false);
                    }
                    return;
                }

                $select.val(value || '');

                if ($select.data('select2')) {
                    $select.trigger('change.select2');
                }
            }

            function fillBookingModalRow($row, item) {
                // This function only ever runs for Edit/Edit Check-In, where a
                // service is always required regardless of booking mode, so a
                // legacy without_service=true row is never restored here — forcing
                // it false keeps the service select normal/editable instead of
                // stuck force-disabled and blank.
                const withoutService = false;
                const originalCategoryId = item.categories_id || '';
                const originalServiceTime = item.time_key || '';

                $row.attr('data-original-category-id', originalCategoryId);
                $row.attr('data-original-service-time', originalServiceTime);
                // Only real usage: Add Service mode needs each locked row's
                // actual booking_services id to know which existing row a
                // newly-added child should chain under.
                $row.data('booking-service-id', item.id);

                setBookingSelectValue($row.find('.booking-client-select'), item.clients_id);
                setBookingSelectValue($row.find('.booking-category-select'), item.categories_id);
                setBookingSelectValue($row.find('.booking-selection-select'), item.selection_mode || 'assignment');
                setBookingSelectValue($row.find('.booking-therapist-select'), item.therapists_id);
                setBookingSelectValue($row.find('[name="booking_service_times[]"]'), item.time_key);
                // Restore the saved Booked By as a manual selection. Clearing the
                // auto-booked-by flag stops syncGlobalBookedBySelection from later
                // un-checking the first row when it is the actual Booked By.
                $row.find('.booking-client-mark-check')
                    .prop('checked', !!item.is_marked_for_booking)
                    .removeData('auto-booked-by');
                $row.find('.booking-without-service-check').prop('checked', withoutService);

                if (item.categories_id) {
                    filterBookingServicesByCategory($row, withoutService ? null : item.services_id);
                } else {
                    setBookingSelectValue($row.find('.booking-service-select'), withoutService ? null : item.services_id);
                }

                updateBookingRowDependencies($row);
            }

            function addBookingEditClientRow($table) {
                const $body = $table.find('tbody.booking-service-body');
                const $sourceRow = $body.find('tr:not(.booking-child-service-row)').first();
                const $newRow = $sourceRow.clone(false, false);

                resetBookingRow($newRow);
                $newRow.removeClass('booking-child-service-row');
                $newRow.show();
                $body.append($newRow);
                updateBookingTableRows($table);
                updateBookingRowDependencies($newRow);

                return $newRow;
            }

            function addBookingEditChildRow($parentRow) {
                const $newRow = $parentRow.clone(false, false);

                resetBookingRow($newRow);
                $newRow.addClass('booking-child-service-row');
                $newRow.find('td:first').addClass('text-info font-weight-bold');
                $newRow.find('.booking-client-cell')
                    .removeClass('booking-client-cell')
                    .addClass('booking-client-cell text-center align-middle border-0 font-italic text-muted')
                    .html('');
                $newRow.find('.booking-client-mark-check, .booking-without-service-check').prop('checked', false).prop('disabled', true);
                $newRow.find('.booking-add-child-service').prop('disabled', true);
                $newRow.find('.booking-action-check, .booking-add-child-service').addClass('invisible');

                let $insertAfter = $parentRow;
                while ($insertAfter.next().hasClass('booking-child-service-row')) {
                    $insertAfter = $insertAfter.next();
                }

                $newRow.show();
                $insertAfter.after($newRow);
                updateBookingTableRows($parentRow.closest('table'));
                updateBookingRowDependencies($newRow);

                return $newRow;
            }

            function fillBookingEditModal(response) {
                const booking = response.booking || {};
                const items = response.items || [];
                const fallbackBookingType = activeBookingInfoCard && activeBookingInfoCard.length ? activeBookingInfoCard.data('booking-type') : 'spa';
                const fallbackBookingDate = activeBookingInfoCard && activeBookingInfoCard.length ? activeBookingInfoCard.data('booking-date') : '';

                // clearBookingForm() already resets both tables internally
                // (see its own resetBookingTable() calls) — calling it again
                // here was redundant, and specifically ran resetBookingRow()
                // twice back-to-back on the form's reused first row (whose
                // flatpickr instance is preserved across resets, not
                // recreated — see resetBookingRow()'s own comment on why),
                // a double-reset the row's own flatpickr instance never
                // otherwise goes through.
                clearBookingForm();

                $('#booking_id').val(booking.id || activeBookingInfoId || '');
                bookingSetDateFromGregorian(booking.booking_date || fallbackBookingDate || '');
                $('#booking_remark').val(booking.remark || '');

                // Editing a booking that is already Checked In must not let the
                // user change how it got checked in — only the service rows
                // (e.g. adding Salon services) stay editable. Its status is left
                // untouched by a plain edit, so this lock is purely about not
                // retroactively changing the original Booking Mode/Direct Check-in.
                const bookingStatusName = String(
                    booking.status_name || bookingStatusNameFromId(booking.status_id) || ''
                ).trim().toLowerCase();
                $('#bookingModal').data('lockBookingModeControls', bookingStatusName === 'checked in');

                ['spa', 'salon'].forEach(function (bookingType) {
                    const $table = getBookingTableByType(bookingType);
                    const typeItems = items.filter(function (item) {
                        return (item.booking_type || fallbackBookingType || 'spa') === bookingType;
                    });
                    const parentItems = typeItems.filter(function (item) {
                        return !item.is_child;
                    });

                    $(`input[name="${bookingType}_booking_mode"][value="${(typeItems[0] && typeItems[0].booking_mode) || 'walkin'}"]`)
                        .prop('checked', true);
                    $(`input[name="${bookingType}_direct_booking"]`)
                        .prop('checked', !!(typeItems[0] && typeItems[0].direct_booking));
                    syncDirectBookingMode(bookingType);
                    syncSpaDirectBookingControls();

                    const plannedClientCount = bookingType === 'salon'
                        ? booking.planned_client_count_salon
                        : booking.planned_client_count_spa;
                    getBookingClientCount($table).val(
                        (plannedClientCount !== null && plannedClientCount !== undefined)
                            ? plannedClientCount
                            : (parentItems.length || 0)
                    );

                    updateBookingTableRows($table);

                    while ($table.find('tbody.booking-service-body tr:not(.booking-child-service-row)').length < parentItems.length) {
                        addBookingEditClientRow($table);
                    }

                    let $currentParentRow = null;
                    typeItems.forEach(function (item) {
                        if (item.is_child) {
                            if ($currentParentRow && $currentParentRow.length) {
                                fillBookingModalRow(addBookingEditChildRow($currentParentRow), item);
                            }

                            return;
                        }

                        const parentIndex = parentItems.findIndex(function (parent) {
                            return Number(parent.id) === Number(item.id);
                        });
                        $currentParentRow = $table.find('tbody.booking-service-body tr:not(.booking-child-service-row)').eq(parentIndex);
                        $currentParentRow.show();
                        fillBookingModalRow($currentParentRow, item);
                    });

                    updateBookingTableRows($table);
                });

                initBookingModalSelects();
                syncBookingDateRules();

                const hasSalonItems = items.some(function (item) {
                    return item.booking_type === 'salon';
                });
                const hasSpaItems = items.some(function (item) {
                    return item.booking_type === 'spa';
                });
                const tabToShow = (fallbackBookingType === 'salon' && hasSalonItems) || (!hasSpaItems && hasSalonItems)
                    ? 'salon'
                    : 'spa';

                if (tabToShow === 'salon') {
                    $('#booking-salon-tab').tab('show');
                } else {
                    $('#booking-spa-tab').tab('show');
                }

                // Prefer the booking's real status label (Confirmed vs Checked In share
                // status_id 17) and only fall back to the id-based name.
                setBookingModalMode('edit', booking.booking_code || '', booking.status_name || bookingStatusNameFromId(booking.status_id) || '');
            }

            function prepareBookingEditModalForCheckIn(response) {
                fillBookingEditModal(response);

                const booking = response.booking || {};
                const items = response.items || [];
                const hasSpaItems = items.some(function (item) {
                    return item.booking_type === 'spa';
                });
                const hasSalonItems = items.some(function (item) {
                    return item.booking_type === 'salon';
                });

                if (hasSpaItems || hasSalonItems) {
                    $('input[name="spa_direct_booking"]').prop('checked', true);
                    syncDirectBookingMode('spa');
                }

                if (hasSalonItems) {
                    $('input[name="salon_direct_booking"]').prop('checked', true);
                    syncDirectBookingMode('salon');
                }

                syncSpaDirectBookingControls();
                syncBookingDateRules();
                syncBookingClientRowsToCount($('#spa_table_'));
                syncBookingClientRowsToCount($('#salone_table_'));

                if (hasSalonItems && !hasSpaItems) {
                    $('#booking-salon-tab').tab('show');
                }

                setBookingModalMode('checkin', booking.booking_code || '', 'Checked In');
            }

            function openBookingEditFromCheckIn() {
                if (!activeBookingInfoId) {
                    return;
                }

                const $action = $('#booking_check_in_action');
                $action.addClass('disabled').attr('aria-disabled', 'true');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(activeBookingInfoId) + "/details",
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        // A booking missing a service can't be checked in — open it as a
                        // normal edit so it keeps its original status (e.g. Booked) instead
                        // of being stamped "Checked In".
                        // fillBookingEditModal() calls clearBookingForm() internally, which
                        // wipes any 'checkInMode' data flag set beforehand — so the flag has
                        // to be (re)applied AFTER fillBookingEditModal returns, then
                        // syncBookingDateRules() re-run so Salon is actually re-enabled
                        // (not left disabled by the Spa Booking Mode) before it's shown.
                        fillBookingEditModal(response);
                        $('#bookingModal').data('checkInMode', true);
                        syncBookingDateRules();
                        // This is the Booked → Checked-In flow, so label the modal and the
                        // save button for check-in rather than a plain edit.
                        $('#bookingModalTitleText').text('Check-In');
                        $('#saveBookingBtnText').text('Check-In');

                        // Activate the Salon tab when checking in a Salon booking (Spa is
                        // the default active tab otherwise).
                        if (String(activeBookingInfoCard && activeBookingInfoCard.data('booking-type') || '').toLowerCase() === 'salon') {
                            $('#booking-salon-tab').tab('show');
                        }

                        $('#booking_info_modal').modal('hide');
                        $('#bookingModal').modal('show');
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking for check in.');
                        }
                    },
                    complete: function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                    }
                });
            }

            // "Add Service" — reached via Manage Assignment (Assignment
            // Information's Actions dropdown) — opens the Assign modal
            // directly, see openAssignTherapistPicker() and its "Add
            // Service" button below the Therapist & Placement table,
            // rather than the full booking form.

            $('#booking_edit_action').on('click', function (e) {
                e.preventDefault();

                if (!activeBookingInfoCard || ![3, 16, 17].includes(Number(activeBookingInfoStatusId))) {
                    return;
                }

                const $action = $(this);
                $action.addClass('disabled').attr('aria-disabled', 'true');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(activeBookingInfoId) + "/details",
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        fillBookingEditModal(response);
                        $('#booking_info_modal').modal('hide');
                        $('#bookingModal').modal('show');
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking for edit.');
                        }
                    },
                    complete: function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                    }
                });
            });

            $('#booking_reschedule_action').on('click', function (e) {
                e.preventDefault();

                if (!activeBookingInfoCard || ![3, 16, 17].includes(Number(activeBookingInfoStatusId))) {
                    return;
                }

                const $action = $(this);
                $action.addClass('disabled').attr('aria-disabled', 'true');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(activeBookingInfoId) + "/details",
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        fillBookingEditModal(response);

                        // Rescheduling starts pre-filled with the booking's existing
                        // Date/Time (fillBookingEditModal already populated them from the
                        // database) — the user edits from there rather than starting blank.
                        // The Update button stays disabled (below) until the user has
                        // explicitly picked BOTH a Date and a Time through the pickers
                        // (tracked as "touched" flags, reset here before any of the
                        // pre-fill's programmatic value-setting could be mistaken for it).
                        $('#bookingModal').data('rescheduleDateTouched', false).data('rescheduleTimeTouched', false);

                        // Rescheduling reuses the Edit modal but is focused on picking a
                        // new date, so label it clearly and jump to the date field.
                        $('#bookingModalTitleText').text('Reschedule Booking');
                        $('#saveBookingBtnText').text('Reschedule');
                        $('#bookingModal').data('rescheduleMode', true);
                        syncRescheduleSaveButtonState();
                        $('#booking_info_modal').modal('hide');
                        $('#bookingModal').modal('show');
                        $('#bookingModal').one('shown.bs.modal', function () {
                            syncRescheduleSaveButtonState();
                            const $dateField = $('#booking_date_eth_visible').is(':visible')
                                ? $('#booking_date_eth_visible')
                                : $('#booking_date');
                            $dateField.focus();
                        });
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking for reschedule.');
                        }
                    },
                    complete: function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                    }
                });
            });

            $('#booking_view_log_action').on('click', function (e) {
                e.preventDefault();

                if (!activeBookingInfoId) {
                    return;
                }

                const $action = $(this);
                $action.addClass('disabled').attr('aria-disabled', 'true');

                $.ajax({
                    url: "{{ url('/booking') }}/" + encodeURIComponent(activeBookingInfoId) + "/actions",
                    type: 'GET',
                    success: function (response) {
                        const actions = response.actions || [];
                        $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> User Log Information');
                        $("#action-log-status-lbl").attr('class', 'slide_form_title info_modal_title_lbl').text('');
                        $("#action-log-universal-modal").modal('show');

                        if (!actions.length) {
                            $("#universal-action-log-canvas").html(
                                '<div class="text-center p-3 text-muted">No activity data found.</div>'
                            );
                            return;
                        }

                        setminilog(actions, '#universal-action-log-canvas');
                    },
                    error: function (xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Failed to load booking user log.');
                        }
                    },
                    complete: function () {
                        $action.removeClass('disabled').removeAttr('aria-disabled');
                    }
                });
            });

            $('#booking_check_in_action').on('click', function (e) {
                e.preventDefault();

                // Check-in always opens the Edit modal so the booking can be reviewed
                // (and a service added, if missing) before it is checked in. Whether
                // it's missing a service is validated when the user clicks Check-In
                // inside the modal, not here at open time.
                openBookingEditFromCheckIn();
            });

            $('#booking_confirm_action').on('click', function (e) {
                e.preventDefault();

                const swalOptions = {
                    title: 'Confirm Booking',
                    text: 'Are you sure you want to confirm this booking?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm',
                    cancelButtonText: 'Cancel',
                    customClass: { popup: 'booking-confirm-popup', confirmButton: 'btn btn-info', cancelButton: 'btn btn-danger ml-1' }
                };

                if (bookingConfirmationMethodRequired) {
                    swalOptions.input = 'radio';
                    swalOptions.inputOptions = {
                        in_person: 'In person',
                        phone: 'By phone',
                        sms: 'By SMS'
                    };
                    swalOptions.inputValidator = function (value) {
                        if (!value) {
                            return 'Confirmation method is required.';
                        }
                    };
                }

                Swal.fire(swalOptions).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    updateBookingInfoStatus(3, 'Confirmed', 'Booking confirmed successfully.', $('#booking_confirm_action'), {
                        confirmation_method: bookingConfirmationMethodRequired ? result.value : null,
                        status_label: 'Confirmed'
                    });
                });
            });

            $('#booking_cancel_action').on('click', function (e) {
                e.preventDefault();
                showBookingActionConfirmation({
                    title: 'Cancel Booking',
                    message: 'Are you sure you want to cancel this booking?',
                    confirmText: 'Cancel Booking',
                    requireReason: true,
                    reasonPlaceholder: 'Enter cancel reason',
                    reasonError: 'Cancel reason is required.',
                    actionSelector: '#booking_cancel_action',
                    onConfirm: function ($action, confirmationMethod, reason) {
                        updateBookingInfoStatus(26, 'Cancelled', 'Booking cancelled successfully.', $action, {
                            cancel_reason: reason
                        });
                    }
                });
            });

            $('#booking_undo_action').on('click', function (e) {
                e.preventDefault();
                // Reuse the same dynamic label already shown on the dropdown item
                // (e.g. "Undo Confirmation", "Undo Check-in") so the confirmation
                // title reads "Undo Check-in Status" instead of the generic
                // "Undo Booking Status" regardless of what's actually being undone.
                const undoLabel = $(this).text().trim() || 'Undo Booking';

                showBookingActionConfirmation({
                    title: undoLabel === 'Undo Cancel' ? undoLabel : undoLabel + ' Status',
                    // The actual restored status (Booked, Confirmed, or Checked
                    // In) depends on what it was right before — the server
                    // works that out from the action log, so this can't name
                    // it up front without a round trip of its own.
                    message: 'Are you sure you want to undo this booking ?',
                    confirmText: undoLabel,
                    // Undo Confirmation/Check-in reverses something that
                    // actually happened to the client — worth a reason for
                    // the record. Undo Cancelled just restores a booking
                    // that was never actually touched, same reasoning as
                    // Manage Assignment's own Undo Cancel Service.
                    requireReason: Number(activeBookingInfoStatusId) !== 26,
                    reasonPlaceholder: 'Enter undo reason',
                    reasonError: 'Undo reason is required.',
                    actionSelector: '#booking_undo_action',
                    onConfirm: function ($action, confirmationMethod, reason) {
                        // 16/'Booked' here are just the fallback if the server
                        // response is ever missing status_id/message — the
                        // server (see updateStatus()'s own previous-status
                        // lookup) is what actually decides Booked vs Confirmed
                        // vs Checked In for a real request.
                        updateBookingInfoStatus(16, 'Booked', 'Booking status reverted.', $action, {
                            undo_reason: reason
                        });
                    }
                });
            });

            $('#DetailsCollapse_booking_info')
                .on('show.bs.collapse', function () {
                    $('#bookingInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
                })
                .on('hide.bs.collapse', function () {
                    $('#bookingInfoAccordionToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
                });

            function updateBookingTitle() {
                $('#booking_calendar_title').text(
                    useEthiopianBookingCalendar
                        ? formatBookingDisplayDate(bookingCalendar.getDate())
                        : bookingCalendar.getDate().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
                );

                syncBookingNavigationControls();
                renderFrontdeskBookingsForDate();
            }

            updateBookingTitle();

            const pendingFrontdeskBooking = localStorage.getItem('pendingFrontdeskBooking');

            if (pendingFrontdeskBooking) {
                localStorage.removeItem('pendingFrontdeskBooking');

                try {
                    const pending = JSON.parse(pendingFrontdeskBooking);

                    if (pending.date) {
                        bookingCalendar.gotoDate(pending.date);
                        updateBookingTitle();
                    }

                    $('#frontdesk-tab').tab('show');

                    if (pending.type === 'salon') {
                        $('a[data-toggle="tab"][href="#frontdesk-salon"]').first().tab('show');
                    } else {
                        $('a[data-toggle="tab"][href="#frontdesk-spa"]').first().tab('show');
                    }

                    if (pending.open_booking_info_id) {
                        setTimeout(function () {
                            const $bookingCard = $('.frontdesk-booking-card').filter(function () {
                                return String($(this).data('booking-id')) === String(pending.open_booking_info_id);
                            }).first();

                            if (!$bookingCard.length) {
                                return;
                            }

                            const $group = $bookingCard.closest('.frontdesk-table .collapse');

                            if ($group.length && !$group.hasClass('show')) {
                                $group.collapse('show');
                            }

                            $bookingCard.trigger('click');
                        }, 150);
                    }
                } catch (e) {
                    // Ignore malformed stored navigation state.
                }
            }

            $('#booking_prev, .frontdesk-booking-prev').on('click', function () {
                bookingCalendar.prev();
                updateBookingTitle();
            });

            $('#booking_next, .frontdesk-booking-next').on('click', function () {
                bookingCalendar.next();
                updateBookingTitle();
            });

            $('#booking_today, .frontdesk-booking-today').on('click', function () {
                bookingCalendar.today();
                updateBookingTitle();
            });

            $('.booking-date-picker').on('change', function () {
                const selectedDate = $(this).val();

                if (!selectedDate) {
                    return;
                }

                bookingCalendar.gotoDate(selectedDate);
                updateBookingTitle();
            });

            bookingCalendar.on('datesSet', function () {
                updateBookingTitle();
                refreshAssignmentAttendanceForDate(formatBookingDateInput(bookingCalendar.getDate()));
                refreshAssignmentCustomersForDate(formatBookingDateInput(bookingCalendar.getDate()));
            });

            $(document).on('shown.bs.tab click', '#assignment-tab, a[href="#assignment"]', function () {
                blockUI(cardSection, 'Loading Assignment Please Wait...');
                let assignmentTabSettled = false;
                // DataTables only invokes ajax.reload()'s callback on a
                // successful draw — if the request itself fails (session
                // timeout, network blip, server error), that callback never
                // fires. Without this fallback the page would stay blocked
                // forever instead of just showing an empty/errored table.
                const assignmentTabTimeout = setTimeout(function () {
                    assignmentTabSettled = true;
                    unblockUI(cardSection);
                }, 8000);
                const assignmentTabDone = function () {
                    if (!assignmentTabSettled) {
                        assignmentTabSettled = true;
                        clearTimeout(assignmentTabTimeout);
                        unblockUI(cardSection);
                    }
                };

                // Therapist Timing lives in its own slide-in modal now (opened
                // on demand via #therapist_timing_open_btn) — only Client
                // Assignment loads with the tab itself.
                initAssignmentCustomerTable();
                loadAssignmentFilterFloorOptions();
                refreshAssignmentCustomersForDate(formatBookingDateInput(bookingCalendar.getDate()), assignmentTabDone);

                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#assignmentCustomersTable')) {
                    $('#assignmentCustomersTable').DataTable().columns.adjust();
                }
            });

            // Therapist Timing slide-in — its DataTables are only created
            // once the modal has actually finished sliding into view
            // (shown.bs.modal), not on the button click itself, so they
            // never have to compute column widths inside a hidden container.
            $('#therapist_timing_open_btn').on('click', function () {
                blockUI(cardSection, 'Loading Therapist Timing Please Wait...');
                $('#therapist_timing_modal').modal('show');
            });

            $('#therapist_timing_modal').on('shown.bs.modal', function () {
                let therapistTimingSettled = false;
                // Same reasoning as the Assignment tab's fallback: a failed
                // request never calls the reload callback, so this stops the
                // page staying blocked forever if that happens here too.
                const therapistTimingTimeout = setTimeout(function () {
                    therapistTimingSettled = true;
                    unblockUI(cardSection);
                }, 8000);
                const therapistTimingDone = function () {
                    if (!therapistTimingSettled) {
                        therapistTimingSettled = true;
                        clearTimeout(therapistTimingTimeout);
                        unblockUI(cardSection);
                    }
                };

                initAssignmentAttendanceTables();
                refreshAssignmentAttendanceForDate(formatBookingDateInput(bookingCalendar.getDate()), therapistTimingDone);

                if ($.fn.DataTable) {
                    if ($.fn.DataTable.isDataTable('#assignmentAttendanceSpaTable')) {
                        $('#assignmentAttendanceSpaTable').DataTable().columns.adjust();
                    }
                    if ($.fn.DataTable.isDataTable('#assignmentAttendanceSalonTable')) {
                        $('#assignmentAttendanceSalonTable').DataTable().columns.adjust();
                    }
                }
            });

            $(window).on('resize', function () {
                $('#grid, #list').each(function () {
                    const $pane = $(this);

                    updateMainBookingTherapists($pane);
                    refreshMainCalendarAlignment($pane);
                });
            });

            function bookingActiveRows($table) {
                return $table.find('tbody.booking-service-body tr').filter(function () {
                    return $(this).css('display') !== 'none';
                });
            }

            function collectBookingRows($table, bookingType) {
                const rows = [];
                let parentIndex = null;

                bookingActiveRows($table).each(function () {
                    const $row = $(this);
                    const isChild = $row.hasClass('booking-child-service-row');
                    const $parentRow = isChild ? getBookingParentRow($row) : $row;
                    const withoutService = !isChild && $row.find('.booking-without-service-check').is(':checked');
                    const originalCategoryId = String($row.attr('data-original-category-id') || '').trim();
                    const originalServiceTime = String($row.attr('data-original-service-time') || '').trim();
                    const selectedCategoryId = String($row.find('.booking-category-select').val() || '').trim();
                    const selectedServiceTime = String($row.find('[name="booking_service_times[]"]').val() || '').trim();
                    const rowData = {
                        booking_type: bookingType,
                        booking_mode: isDirectBookingChecked(bookingType) ? 'walkin' : getBookingModeValue(bookingType),
                        direct_booking: isDirectBookingChecked(bookingType) ? 1 : 0,
                        client_id: $parentRow.find('.booking-client-select').val() || '',
                        parent_index: isChild ? parentIndex : null,
                        category_id: selectedCategoryId || (withoutService ? originalCategoryId : ''),
                        service_id: withoutService ? null : ($row.find('.booking-service-select').val() || null),
                        selection_mode: $row.find('.booking-selection-select').val() || 'assignment',
                        therapist_id: $row.find('.booking-therapist-select').val() || null,
                        service_time: selectedServiceTime || (withoutService ? (originalServiceTime || null) : null),
                        is_full_time: 0,
                        is_marked_for_booking: !isChild && $row.find('.booking-client-mark-check').is(':checked') ? 1 : 0,
                        without_service: withoutService ? 1 : 0,
                        is_child: isChild ? 1 : 0
                    };

                    rows.push(rowData);

                    if (!isChild) {
                        parentIndex = rows.length - 1;
                    }
                });

                return rows;
            }

            function validateBookingPayload(payload) {
                clearBookingValidationHighlights();
                $('#booking_date-error').text('');
                bookingErrorTabSwitched = false;
                let hasError = false;
                let hasTableError = false;

                // Reschedule reuses this same Edit modal pre-filled with the
                // booking's existing Date/Time — Update must not silently
                // no-op a reschedule where nothing was actually changed, so
                // require the user to have touched at least one of the two
                // pickers first (see syncRescheduleSaveButtonState()'s own
                // comment on why this is tracked as "touched" flags rather
                // than compared against the original values).
                if ($('#bookingModal').data('rescheduleMode')) {
                    const rescheduleDateTouched = !!$('#bookingModal').data('rescheduleDateTouched');
                    const rescheduleTimeTouched = !!$('#bookingModal').data('rescheduleTimeTouched');

                    if (!rescheduleDateTouched && !rescheduleTimeTouched) {
                        return 'To work this button, first change Booking Date or Booking Time';
                    }
                }

                if (!payload.booking_date) {
                    $('#booking_date-error').text('Booking date is required');
                    // Returned directly (not just hasError = true) so this
                    // actually toasts — falling through to the generic
                    // end-of-function return would show nothing at all
                    // unless a table-row error happened to also be present
                    // (see hasTableError below), leaving a missing date
                    // silently blocking Save with no visible explanation.
                    return 'Booking date is required.';
                } else if (payload.booking_date < getTodayDateString()) {
                    $('#booking_date-error').text('Backdate booking is not allowed');
                    return 'Backdate booking is not allowed.';
                }

                const bookingTables = [
                    { type: 'spa', table: $('#spa_table_') },
                    { type: 'salon', table: $('#salone_table_') }
                ];

                // Editing a booking that's already Checked In must keep the client
                // count exactly matched to the active client rows, same as the
                // Check-In action itself — not just when explicitly checking in.
                const requiresExactClientCount = !!payload.check_in || !!$('#bookingModal').data('lockBookingModeControls');

                if (!payload.items.length) {
                    const activeType = getActiveBookingType();
                    const $activeClientCount = getBookingClientCount(getBookingTableByType(activeType));

                    // Validation order when Save is clicked directly:
                    // 1) Direct Check-in or Booking Mode
                    if (!isDirectBookingChecked(activeType) && !getBookingModeValue(activeType)) {
                        highlightBookingMode(activeType);
                        return '<strong>Select Direct Check-In or Booking Mode</strong>';
                    }

                    // 2) Number of Clients
                    if ((parseInt($activeClientCount.val(), 10) || 0) <= 0) {
                        $activeClientCount.closest('.booking-ctrl-item, div')
                            .find('.booking-number-of-clients-error')
                            .text('Number of clients is required');
                        return 'Number of clients is required';
                    }

                    // 3) The rest — at least one client row must be added.
                    return 'Please add at least one client row';
                }

                // Checking in requires at least one row to actually have a service
                // assigned — "book without service" placeholders don't count. This is
                // only enforced for Check-In; a plain Save/Update may still leave a
                // booking without a service to be filled in later.
                if (payload.check_in) {
                    const hasAssignedService = payload.items.some(function(item) {
                        return !item.without_service && String(item.service_id || '').trim() !== '';
                    });

                    if (!hasAssignedService) {
                        bookingTables.forEach(function(config) {
                            bookingActiveRows(config.table).each(function () {
                                const $row = $(this);
                                const isChild = $row.hasClass('booking-child-service-row');
                                const withoutService = !isChild && $row.find('.booking-without-service-check').is(':checked');

                                highlightBookingCell(withoutService
                                    ? $row.find('.booking-without-service-check')
                                    : $row.find('.booking-service-select'));
                            });
                        });
                        hasTableError = true;
                        return 'Bookings without service cannot be checked in.';
                    }
                }

                bookingTables.forEach(function(config) {
                    const hasRows = payload.items.some(function(item) {
                        return item.booking_type === config.type;
                    });
                    const hasDirectWithoutService = payload.items.some(function(item) {
                        return item.booking_type === config.type
                            && parseInt(item.direct_booking, 10) === 1
                            && parseInt(item.without_service, 10) === 1
                            && parseInt(item.is_child, 10) !== 1;
                    });
                    const hasDirectWithoutServiceClient = payload.items.some(function(item) {
                        return item.booking_type === config.type
                            && parseInt(item.direct_booking, 10) === 1
                            && parseInt(item.without_service, 10) === 1
                            && parseInt(item.is_child, 10) !== 1
                            && String(item.client_id || '').trim() !== '';
                    });

                    // Each section (Spa or Salon) with rows needs at least one of
                    // Direct Booking OR Booking Mode selected.
                    if (hasRows && !isDirectBookingChecked(config.type) && !getBookingModeValue(config.type)) {
                        highlightBookingMode(config.type);
                        hasError = true;
                    }

                    if (hasDirectWithoutService && !hasDirectWithoutServiceClient) {
                        const $clientCount = getBookingClientCount(config.table);
                        const $firstClientSelect = config.table
                            .find('tbody.booking-service-body tr:not(.booking-child-service-row):visible .booking-client-select')
                            .first();

                        if ((parseInt($clientCount.val(), 10) || 0) <= 0) {
                            $clientCount.closest('.booking-ctrl-item, div')
                                .find('.booking-number-of-clients-error')
                                .text('Add at least one client');
                        }

                        highlightBookingCell($firstClientSelect.length ? $firstClientSelect : $clientCount);
                        hasError = true;
                        hasTableError = true;
                    }

                    if (hasRows) {
                        const $clientCount = getBookingClientCount(config.table);
                        const targetClients = parseInt($clientCount.val(), 10) || 0;
                        const addedClients = getDisplayedBookingClientRows(config.table).length;

                        if (targetClients <= 0) {
                            // Empty/0 Number of Clients is never valid once rows exist.
                            $clientCount.closest('.booking-ctrl-item, div')
                                .find('.booking-number-of-clients-error')
                                .text('Enter a valid number of clients');
                            highlightBookingCell($clientCount);
                            hasError = true;
                            hasTableError = true;
                        } else if (addedClients > targetClients) {
                            // Never allowed to have more client rows than the stated
                            // target, regardless of Direct Check-in or Booking Mode.
                            $clientCount.closest('.booking-ctrl-item, div')
                                .find('.booking-number-of-clients-error')
                                .text(`You added ${addedClients} clients but the number of clients is set to ${targetClients}. Adjust the number of clients.`);
                            highlightBookingCell($clientCount);
                            hasError = true;
                            hasTableError = true;
                        } else if (requiresExactClientCount && addedClients !== targetClients) {
                            // Checking in — or editing a booking that's already
                            // Checked In — requires an exact match between the
                            // number of clients and the active client rows.
                            $clientCount.closest('.booking-ctrl-item, div')
                                .find('.booking-number-of-clients-error')
                                .text(`Number of clients (${targetClients}) must match the added clients (${addedClients}).`);
                            highlightBookingCell($clientCount);
                            hasError = true;
                            hasTableError = true;
                        } else if (isDirectBookingChecked(config.type) && addedClients < targetClients) {
                            // Direct Check-in must have exactly as many client rows
                            // added as the "Number of Clients" target before it's
                            // allowed to proceed. A regular Booking Mode (Walk-in/
                            // Phone) does not force this — the typed number of
                            // clients is preserved but doesn't require rows.
                            const remaining = targetClients - addedClients;
                            $clientCount.closest('.booking-ctrl-item, div')
                                .find('.booking-number-of-clients-error')
                                .text(`Add ${remaining} more client${remaining === 1 ? '' : 's'} (${addedClients} added, ${remaining} remaining)`);
                            highlightBookingCell($clientCount);
                            hasError = true;
                            hasTableError = true;
                        }
                    } else if (requiresExactClientCount || isDirectBookingChecked(config.type)) {
                        // A section (typically Salon) can have zero rows — hasRows is
                        // false and the block above is skipped entirely — while still
                        // having a stale/typed non-zero "Number of Clients" left over.
                        // That mismatch must still block Check-In / a locked edit of an
                        // already Checked-In booking, the same as it would if rows had
                        // been added, instead of silently saving through unvalidated.
                        // Direct Check-in (Add Booking included) needs the same check —
                        // it must have exactly as many client rows added as the typed
                        // target, so a typed-but-unadded count can't slip through here
                        // either, matching the isDirectBookingChecked branch above.
                        const $clientCount = getBookingClientCount(config.table);
                        const targetClients = parseInt($clientCount.val(), 10) || 0;

                        if (targetClients > 0) {
                            $clientCount.closest('.booking-ctrl-item, div')
                                .find('.booking-number-of-clients-error')
                                .text(`Number of clients (${targetClients}) must match the added clients (0).`);
                            highlightBookingCell($clientCount);
                            hasError = true;
                            hasTableError = true;
                        }
                    }

                    bookingActiveRows(config.table).each(function () {
                        const $row = $(this);
                        const isChild = $row.hasClass('booking-child-service-row');
                        const $parentRow = isChild ? getBookingParentRow($row) : $row;
                        const withoutService = !isChild && $row.find('.booking-without-service-check').is(':checked');

                        if (!$parentRow.find('.booking-client-select').val()) {
                            highlightBookingCell($parentRow.find('.booking-client-select'));
                            hasError = true;
                            hasTableError = true;
                        }

                        if (!$row.find('.booking-category-select').val()) {
                            highlightBookingCell($row.find('.booking-category-select'));
                            hasError = true;
                            hasTableError = true;
                        }

                        // Therapist is only ever fillable when Selection Mode is
                        // "Request" (it's disabled/cleared for "Assignment", where
                        // staff assign a therapist later) — require it in that case.
                        if ($row.find('.booking-selection-select').val() === 'request' && !$row.find('.booking-therapist-select').val()) {
                            highlightBookingCell($row.find('.booking-therapist-select'));
                            hasError = true;
                            hasTableError = true;
                        }

                        // Service is required for Direct Check-in rows and the Check In
                        // action. A normal Edit Booking update may keep a service blank
                        // until it is selected later.
                        if ((payload.check_in || isDirectBookingChecked(config.type)) && !withoutService && !$row.find('.booking-service-select').val()) {
                            highlightBookingCell($row.find('.booking-service-select'));
                            hasError = true;
                            hasTableError = true;
                        }

                        if (!$row.find('[name="booking_service_times[]"]').val()) {
                            highlightBookingCell($row.find('[name="booking_service_times[]"]'));
                            hasError = true;
                            hasTableError = true;
                        }
                    });
                });

                const mainClientRows = payload.items.filter(function(item) {
                    return parseInt(item.is_child, 10) !== 1;
                });
                const markedClientRows = mainClientRows.filter(function(item) {
                    return parseInt(item.is_marked_for_booking, 10) === 1;
                });

                if (mainClientRows.length > 0 && markedClientRows.length !== 1) {
                    // Highlight the Booked By checkbox on every affected row until one
                    // valid selection is made.
                    highlightBookedBy();
                    hasError = true;
                    hasTableError = true;
                    return markedClientRows.length > 1 ? 'Select only one booked by' : 'Please select booked by';
                }

                // Prevent the same client from having the same service selected more
                // than once (across the client's parent and child service rows).
                const clientServicePairs = new Map();
                const duplicateServiceRows = [];

                bookingTables.forEach(function(config) {
                    bookingActiveRows(config.table).each(function () {
                        const $row = $(this);
                        const $parentRow = $row.hasClass('booking-child-service-row') ? getBookingParentRow($row) : $row;
                        const withoutService = !$row.hasClass('booking-child-service-row')
                            && $row.find('.booking-without-service-check').is(':checked');
                        const clientId = String($parentRow.find('.booking-client-select').val() || '').trim();
                        const serviceId = String($row.find('.booking-service-select').val() || '').trim();
                        const serviceTime = String($row.find('[name="booking_service_times[]"]').val() || '').trim();

                        if (withoutService || !clientId || !serviceId) {
                            return;
                        }

                        // The same service for the same client is only a duplicate
                        // when it is also at the same time — the same service at a
                        // different time is allowed.
                        const key = [clientId, serviceId, serviceTime].join('|');
                        const rowInfo = {
                            row: $row,
                            clientText: $parentRow.find('.booking-client-select option:selected').text().trim() || 'Client',
                            serviceText: $row.find('.booking-service-select option:selected').text().trim() || 'Service'
                        };

                        if (clientServicePairs.has(key)) {
                            duplicateServiceRows.push(clientServicePairs.get(key), rowInfo);
                        } else {
                            clientServicePairs.set(key, rowInfo);
                        }
                    });
                });

                if (duplicateServiceRows.length) {
                    duplicateServiceRows.forEach(function(rowInfo) {
                        highlightBookingCell(rowInfo.row.find('.booking-service-select'));
                    });

                    const firstDuplicateService = duplicateServiceRows[0];
                    return `${firstDuplicateService.clientText} already has ${firstDuplicateService.serviceText} selected. Choose a different service.`;
                }

                // Same client, within the configured Service Gap — not just
                // an exact-match check, since Booking Time is a free-typed
                // field now (see initBookingServiceTimeFlatpickr()). Mirrors
                // the server's own store() validator, which checks the same
                // thing (and is still the authority — this is just an
                // early, best-effort catch before the round trip, same
                // convention as the Assign modal's own batchConflict check).
                const clientTimeEntries = [];

                bookingTables.forEach(function(config) {
                    bookingActiveRows(config.table).each(function () {
                        const $row = $(this);
                        const $parentRow = $row.hasClass('booking-child-service-row') ? getBookingParentRow($row) : $row;
                        const clientId = String($parentRow.find('.booking-client-select').val() || '').trim();
                        const serviceTime = String($row.find('[name="booking_service_times[]"]').val() || '').trim();

                        if (!clientId || !/^\d{2}:\d{2}$/.test(serviceTime)) {
                            return;
                        }

                        clientTimeEntries.push({
                            row: $row,
                            clientId: clientId,
                            minutes: parseInt(serviceTime.slice(0, 2), 10) * 60 + parseInt(serviceTime.slice(3, 5), 10),
                            clientText: $parentRow.find('.booking-client-select option:selected').text().trim() || 'Client',
                            timeText: formatBookingServiceTimeDisplay(serviceTime)
                        });
                    });
                });

                for (let i = 0; i < clientTimeEntries.length; i++) {
                    for (let j = i + 1; j < clientTimeEntries.length; j++) {
                        const a = clientTimeEntries[i];
                        const b = clientTimeEntries[j];

                        if (a.clientId !== b.clientId || Math.abs(a.minutes - b.minutes) >= assignmentGapMinutes) {
                            continue;
                        }

                        highlightBookingCell(a.row.find('[name="booking_service_times[]"]'));
                        highlightBookingCell(b.row.find('[name="booking_service_times[]"]'));

                        return `${a.clientText}'s services must be at least ${assignmentGapMinutes} minutes apart (${a.timeText} / ${b.timeText}).`;
                    }
                }

                const spaTimes = payload.items
                    .filter(function(item) {
                        return item.booking_type === 'spa' && String(item.service_time || '').trim() !== '';
                    })
                    .map(function(item, idx) {
                        return {
                            time: String(item.service_time || '').trim(),
                            display: formatBookingServiceTimeDisplay(item.service_time),
                            rowNum: idx + 1
                        };
                    });

                const salonTimes = payload.items
                    .filter(function(item) {
                        return item.booking_type === 'salon' && String(item.service_time || '').trim() !== '';
                    })
                    .map(function(item, idx) {
                        return {
                            time: String(item.service_time || '').trim(),
                            display: formatBookingServiceTimeDisplay(item.service_time),
                            rowNum: idx + 1
                        };
                    });

                const salonTimeSet = new Set(salonTimes.map(function(t) { return t.time; }));
                const conflictingSpa = spaTimes.find(function(t) { return salonTimeSet.has(t.time); });

                if (conflictingSpa) {
                    const conflictingSalon = salonTimes.find(function(t) { return t.time === conflictingSpa.time; });

                    const $spaTimeField = $('#spa_table_ [name="booking_service_times[]"]').filter(function() {
                        return String($(this).val() || '').trim() === conflictingSpa.time;
                    }).first();

                    const $salonTimeField = $('#salone_table_ [name="booking_service_times[]"]').filter(function() {
                        return String($(this).val() || '').trim() === conflictingSpa.time;
                    }).first();

                    highlightBookingCell($spaTimeField);
                    highlightBookingCell($salonTimeField);

                    const timeLabel = conflictingSpa.display;
                    const spaRow = conflictingSpa.rowNum;
                    const salonRow = conflictingSalon ? conflictingSalon.rowNum : '?';
                    return { message: `Spa row ${spaRow} and Salon row ${salonRow} have the same booking time (${timeLabel}). Spa and Salon times must be different.`, type: 'warning' };
                }

                // Check if the same client appears in both Spa and Salon
                const spaClientIds = payload.items
                    .filter(function(item) { return item.booking_type === 'spa' && !item.is_child && String(item.client_id || '').trim() !== ''; })
                    .map(function(item, idx) {
                        const $clientSelect = $('#spa_table_ .booking-client-select').not('.booking-child-service-row *').eq(idx);
                        return {
                            id: String(item.client_id).trim(),
                            name: $clientSelect.find('option:selected').text().trim() || 'Client',
                            rowNum: idx + 1,
                            $clientSelect: $clientSelect
                        };
                    });

                const salonClientIds = payload.items
                    .filter(function(item) { return item.booking_type === 'salon' && !item.is_child && String(item.client_id || '').trim() !== ''; })
                    .map(function(item, idx) {
                        const $clientSelect = $('#salone_table_ .booking-client-select').not('.booking-child-service-row *').eq(idx);
                        return {
                            id: String(item.client_id).trim(),
                            name: $clientSelect.find('option:selected').text().trim() || 'Client',
                            rowNum: idx + 1,
                            $clientSelect: $clientSelect
                        };
                    });

                const salonClientIdSet = new Set(salonClientIds.map(function(c) { return c.id; }));
                const conflictingClient = spaClientIds.find(function(c) { return salonClientIdSet.has(c.id); });

                if (conflictingClient) {
                    const conflictingSalonClient = salonClientIds.find(function(c) { return c.id === conflictingClient.id; });
                    const clientName = conflictingClient.name;
                    const spaClientRow = conflictingClient.rowNum;
                    const salonClientRow = conflictingSalonClient ? conflictingSalonClient.rowNum : '?';

                    highlightBookingCell(conflictingClient.$clientSelect);
                    if (conflictingSalonClient) {
                        highlightBookingCell(conflictingSalonClient.$clientSelect);
                    }

                    if (typeof toastr !== 'undefined') {
                        toastr.warning(`${clientName} appears in both Spa row ${spaClientRow} and Salon row ${salonClientRow}. The same client is booked in both Spa and Salon.`);
                    }
                }

                if (hasError) {
                    return hasTableError ? 'Please fill the highlighted fields' : '';
                }

                return null;
            }

            // Re-render the frontdesk Spa/Salon grids without a full page reload by
            // fetching the page in the background and swapping in the fresh tables.
            // All frontdesk interactions are delegated on `document`, so replacing the
            // table markup keeps clicks, drag/drop and collapses working.
            function refreshFrontdeskGridLive(state, onDone) {
                state = state || {};

                blockUI(cardSection, 'Refreshing Frontdesk Please Wait...');

                $.ajax({
                    url: window.location.href.split('#')[0],
                    type: 'GET',
                    dataType: 'html',
                    cache: false,
                    success: function (html) {
                        let doc;

                        try {
                            doc = new DOMParser().parseFromString(html, 'text/html');
                        } catch (e) {
                            window.location.reload();
                            return;
                        }

                        ['#spa_frontdesk', '#salon_frontdesk', '#spa_therapist_grid', '#salon_therapist_grid'].forEach(function (selector) {
                            const fresh = doc.querySelector(selector);

                            if (fresh && $(selector).length) {
                                $(selector).replaceWith(fresh.outerHTML);
                            }
                        });

                        refreshBookingStatusSummary(state.date || formatBookingDateInput(bookingCalendar.getDate()));

                        if (state.date) {
                            bookingCalendar.gotoDate(state.date);
                        }

                        // Re-applies the date filter, nav controls and below-fold indicator.
                        updateBookingTitle();

                        // The therapist grid's column visibility (which
                        // therapist columns show for the active category tab)
                        // is JS-applied, not part of the server-rendered HTML
                        // just swapped in — re-apply it to the fresh cells.
                        $('#grid, #list').each(function () {
                            updateMainBookingTherapists($(this));
                            updateCategoryTabIndicators($(this));
                        });
                        setTimeout(updateTherapistSideIndicator, 50);

                        if (state.type) {
                            $('#frontdesk-tab').tab('show');
                            const frontdeskTarget = state.type === 'salon' ? '#frontdesk-salon' : '#frontdesk-spa';
                            $('a[data-toggle="tab"][href="' + frontdeskTarget + '"]').first().tab('show');
                        }

                        if (state.open_booking_info_id) {
                            setTimeout(function () {
                                const $card = $('.frontdesk-booking-card').filter(function () {
                                    return String($(this).data('booking-id')) === String(state.open_booking_info_id);
                                }).first();

                                if ($card.length) {
                                    const $group = $card.closest('.frontdesk-table .collapse');

                                    if ($group.length && !$group.hasClass('show')) {
                                        $group.collapse('show');
                                    }

                                    $card.trigger('click');
                                }
                            }, 200);
                        }

                        if (typeof onDone === 'function') {
                            onDone();
                        }

                        unblockUI(cardSection);
                    },
                    error: function () {
                        unblockUI(cardSection);
                        // Fall back to a full reload if the live refresh fails.
                        window.location.reload();
                    }
                });
            }

            // Wire the (previously undefined) header refresh button to the live refresh.
            window.TableRefreshBooking = function () {
                refreshFrontdeskGridLive({
                    date: formatBookingDateInput(bookingCalendar.getDate())
                });
            };

            $('#saveBookingBtn').on('click', function () {
                const payload = {
                    _token: $('input[name="_token"]').first().val(),
                    booking_id: $('#booking_id').val() || '',
                    booking_date: $('#booking_date').val(),
                    remark: $('#booking_remark').val(),
                    planned_client_count_spa: $('#spa_number_of_clients').val() || '',
                    planned_client_count_salon: $('#salon_number_of_clients').val() || '',
                    items: collectBookingRows($('#spa_table_'), 'spa').concat(collectBookingRows($('#salone_table_'), 'salon'))
                };

                // The Check-In flow reuses the edit modal but must stamp the booking as
                // Checked In on save.
                if ($('#bookingModal').data('checkInMode')) {
                    payload.check_in = 1;
                }

                // The Reschedule flow reuses the edit modal but must reset the booking
                // back to Booked on save, regardless of its prior status.
                if ($('#bookingModal').data('rescheduleMode')) {
                    payload.reschedule = 1;
                }
                const activeBookingType = (payload.items[0] && payload.items[0].booking_type) || getActiveBookingType();

                const validationMessage = validateBookingPayload(payload);

                if (validationMessage !== null) {
                    if (typeof toastr !== 'undefined') {
                        if (validationMessage) {
                            const msg = typeof validationMessage === 'object' ? validationMessage.message : validationMessage;
                            const lvl = typeof validationMessage === 'object' ? validationMessage.type : 'error';
                            toastr[lvl](msg);
                        }
                    }
                    return;
                }

                const $button = $(this);
                const originalText = $button.html();

                $button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    type: 'POST',
                    url: "{{ url('/booking') }}",
                    data: JSON.stringify(payload),
                    contentType: 'application/json',
                    dataType: 'json',
                    success: function (response) {
                        $('#bookingModal').modal('hide');

                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || 'Booking saved successfully');
                        }

                        clearBookingForm();
                        const frontdeskState = {
                            date: payload.booking_date,
                            type: activeBookingType
                        };

                        if (payload.booking_id) {
                            frontdeskState.open_booking_info_id = payload.booking_id;
                        }

                        // Refresh the frontdesk grid live (no full page reload).
                        refreshFrontdeskGridLive(frontdeskState);
                    },
                    error: function (xhr) {
                        const response = xhr.responseJSON || {};
                        const message = response.message || 'Unable to save booking';

                        if (response.errors) {
                            const firstKey = Object.keys(response.errors)[0];
                            if (firstKey && response.errors[firstKey][0]) {
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(response.errors[firstKey][0]);
                                }
                                return;
                            }
                        }

                        if (typeof toastr !== 'undefined') {
                            toastr.error(message);
                        }
                    },
                    complete: function () {
                        $button.prop('disabled', false).html(originalText);
                    }
                });
            });

            $(document).on('click', '.booking-add-row', function () {
                clearBookingValidationHighlights(); 
                

                const $panel = $(this).closest('.booking-table-panel');
                const $table = $panel.find('table.rtable').first();
                const bookingType = $table.attr('id') === 'spa_table_' ? 'spa' : 'salon';
                const $clientCount = getBookingClientCount($table);

                if (!isDirectBookingChecked(bookingType) && !getBookingModeValue(bookingType)) {
                    highlightBookingMode(bookingType);
                    return;
                }

                const targetClients = parseInt($clientCount.val(), 10) || 0;
                if (targetClients <= 0) {
                    $clientCount.closest('.booking-ctrl-item, div').find('.booking-number-of-clients-error').text('Number of clients is required');
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Please set the number of clients before adding a client');
                    }
                    return;
                }

                const remainingClients = Math.max(targetClients - getDisplayedBookingClientRows($table).length, 0);
                if (remainingClients <= 0) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(`You have reached the number of clients (${targetClients})`);
                    }
                    return;
                }

                addBookingTableRow($(this).data('target-table'), $(this));
            });

            $(document).on('change input', '.booking-number-of-clients', function () {
                const inputId = $(this).attr('id');
                const $table = inputId === 'spa_number_of_clients' ? $('#spa_table_') : $('#salone_table_');

                // Typing the client count is only a target/limit — it must not create
                // or remove rows. The user adds rows manually with the Add Client button.
                updateBookingTableRows($table);
                resizeBookingModal();
            });

            $(document).on('change', '#booking_date', function () {
                syncBookingDateRules();
                $('#bookingModal').data('rescheduleDateTouched', true);
                syncRescheduleSaveButtonState();
            });

            // Booking Time's own "touched" tracking now lives in its
            // flatpickr onChange (see initBookingServiceTimeFlatpickr()) —
            // this used to be a select2:select handler here, back when the
            // field was a select2 dropdown instead of a flatpickr input.

            $(document).on('change', 'input[name="spa_direct_booking"], input[name="salon_direct_booking"]', function () {
                const bookingType = this.name === 'salon_direct_booking' ? 'salon' : 'spa';
                if (bookingType === 'spa') {
                    // Mirror Salon Direct Check-in to match Spa Direct Check-in
                    $('input[name="salon_direct_booking"]').prop('checked', $(this).is(':checked'));
                }

                // Selecting Direct Check-in satisfies the "Direct or Mode" rule — clear
                // the Booking Mode validation message.
                if ($(this).is(':checked')) {
                    $('.booking-mode-radio-group').parent().find('.booking-mode-error').text('');
                }
                syncDirectBookingMode('spa');
                syncDirectBookingMode('salon');
                syncSpaDirectBookingControls();
                syncBookingDateRules();
            });

            $(document).on('click', '.booking-main-category-tab', function (e) {
                e.preventDefault();

                const $tab = $(this);
                const $pane = $tab.closest('.tab-pane');

                $pane.find('.booking-main-category-tab').removeClass('active');
                $tab.addClass('active');
                updateMainBookingTherapists($pane);
                refreshMainCalendarAlignment($pane);
                updateCategoryTabIndicators($pane);
                setTimeout(updateTherapistSideIndicator, 50);
            });

            $(document).on('click', '.booking-modal-tabs .nav-item', function (e) {
                const $tabLink = $(this).find('a');
                if ($tabLink.length && $tabLink.is('#booking-salon-tab') && $tabLink.hasClass('disabled')) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    if (typeof toastr !== 'undefined') {
                        toastr.warning('To use Salon Direct Check-in, the Booking Mode must not be selected.');
                    }
                }
            });

            $(document).on('mousedown', '.booking-remove-row', function (e) {
                // Handle on mousedown (not click): when a Select2 dropdown in the row is
                // open, Select2 closes it on mousedown and the click never reaches this
                // button, which otherwise required a second click to remove the row.
                if (e.which !== 1) {
                    return;
                }

                e.preventDefault();

                const $table = $(this).closest('table');
                const $row = $(this).closest('tr');
                const isChild = $row.hasClass('booking-child-service-row');

                // Remove any child service rows attached to this parent first.
                if (!isChild) {
                    let $next = $row.next();

                    while ($next.length && $next.hasClass('booking-child-service-row')) {
                        const $removeChild = $next;
                        $next = $next.next();
                        $removeChild.remove();
                    }
                }

                const clientRowCount = $table
                    .find('tbody.booking-service-body tr')
                    .not('.booking-child-service-row')
                    .length;

                // Removing the last remaining client row empties the tab. Keep the row
                // in the DOM (it is the clone template) but clear and hide it. The typed
                // Number of Clients is intentionally left unchanged.
                if (!isChild && clientRowCount <= 1) {
                    resetBookingRow($row);
                    $row.hide();
                    updateBookingTableRows($table);
                    updateClientDropdowns();
                    return;
                }

                $row.remove();
                updateBookingTableRows($table);

                updateClientDropdowns();
            });

            $(document).on('click', '.booking-add-child-service', function () {
                const $parentRow = $(this).closest('tr');
                if ($parentRow.find('.booking-without-service-check').is(':checked')) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('This client is marked as book without service');
                    }
                    return;
                }

                const primaryFields = [
                    { selector: '.booking-client-select', label: 'client' },
                    { selector: '.booking-category-select', label: 'category' },
                    { selector: '[name="booking_service_times[]"]', label: 'booking time' }
                ];

                const missingField = primaryFields.find(function (field) {
                    return !$parentRow.find(field.selector).val();
                });

                if (missingField) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Please fill ' + missingField.label + ' first');
                    }
                    return;
                }

                addBookingChildServiceRow($parentRow);
                updateClientDropdowns();
                initBookingModalSelects();
              
                updateClientDropdowns();
            });

            $(document).on('change', '.booking-client-mark-check', function () {
                const $row = $(this).closest('tr');

                $(this).removeData('auto-booked-by');

                if ($(this).is(':checked')) {
                    $('#spa_table_, #salone_table_')
                        .find('.booking-client-mark-check')
                        .not(this)
                        .prop('checked', false)
                        .removeData('auto-booked-by');

                    // A valid Booked By is now selected — clear the highlight from
                    // every Spa and Salon row immediately.
                    clearBookedByHighlight();
                }

                updateBookingRowDependencies($row);
                initBookingModalSelects();
            });

            $(document).on('change', '.booking-without-service-check', function () {
                const $row = $(this).closest('tr');

                updateBookingRowDependencies($row);
                initBookingModalSelects();
            });

            $(document).on('change', '#booking_date', function () {
                applyPastTimeMaskToAllRows();
            });

            $(document).on('change', '.booking-category-select', function () {
                const $row = $(this).closest('tr');

                filterBookingServicesByCategory($row);
                initBookingModalSelects();
                resizeBookingModal();
            });

            $(document).on('change', '.booking-client-select', function () {
                const $row = $(this).closest('tr');
               
                updateBookingRowDependencies($row);
                let $child = $row.next();

                while ($child.length && $child.hasClass('booking-child-service-row')) {
                    updateBookingRowDependencies($child);
                    $child = $child.next();
                }

                initBookingModalSelects();
            });

            $(document).on('change', '.booking-service-select, .booking-selection-select, .booking-therapist-select', function () {
                const $row = $(this).closest('tr');

                // Changing a service clears the duplicate-service highlight from every
                // highlighted service field across Spa and Salon (not just this row),
                // plus this row's booking-time cell.
                if ($(this).hasClass('booking-service-select')) {
                    const $fields = $('#spa_table_, #salone_table_')
                        .find('.booking-service-select')
                        .add($row.find('[name="booking_service_times[]"]'));

                    $fields.each(function () {
                        const $field = $(this);
                        $field.removeClass('is-invalid border border-danger');
                        $field.closest('td').removeClass('table-danger border border-danger');
                        $field.next('.select2-container').find('.select2-selection').removeClass('border border-danger');
                    });
                }

                updateBookingRowDependencies($row);
                initBookingModalSelects();
                resizeBookingModal();
            });

            $(document).on('change input', '#bookingModal input, #bookingModal select', function () {
                const $field = $(this);

                $field.removeClass('border border-danger is-invalid');
                $field.next('.select2-container')
                    .find('.select2-selection')
                    .removeClass('border border-danger');
                $field.closest('.booking-mode-radio-group')
                    .removeClass('border border-danger');
                $field.removeClass('border border-danger is-invalid');
                $field.closest('td').removeClass('table-danger border border-danger');
                $field.closest('div').find('.booking-number-of-clients-error').text('');
                $field.closest('div').find('.booking-mode-error').text('');
            });

            updateBookingTableRows($('#spa_table_'));
            updateBookingTableRows($('#salone_table_'));
            $('#grid, #list').each(function () {
                const $pane = $(this);

                updateMainBookingTherapists($pane);
                refreshMainCalendarAlignment($pane);
                updateCategoryTabIndicators($pane);
            });
            syncBookingDateRules();
            $('#spa_table_ tbody.booking-service-body tr, #salone_table_ tbody.booking-service-body tr').each(function () {
                updateBookingRowDependencies($(this));
            });

            $(document).on('select2:open', '.booking-client-select', function () {
                bookingClientRegisterContext = $(this);
                setTimeout(addBookingClientRegisterButton, 0);
            });

            $(document).on('click', '.booking-client-register-btn', function () {
                if ($('#clientaddmoal').length && typeof window.openAddClientModal === 'function') {
                    window.openAddClientModal();
                    return;
                }

                window.location.href = "{{ url('/spa_clients') }}";
            });

            $(document).on('submit', '#frm_client', function (e) {
                e.preventDefault();

                const $form = $(this);
                const formData = new FormData(this);
                const $submit = $('#submit_client');
                const originalText = $submit.html();

                $submit.prop('disabled', true).html('Saving...');

                $.ajax({
                    type: 'POST',
                    url: "{{ url('client_register') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $('#clientaddmoal').modal('hide');
                        $form[0].reset();

                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.success || 'Client registered successfully.');
                        }

                        if (response.client && bookingClientRegisterContext && bookingClientRegisterContext.length) {
                            addAndSelectBookingClient(bookingClientRegisterContext, response.client);
                        }

                        bookingClientRegisterContext = null;
                    },
                    error: function (xhr) {
                        const errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : null;

                        if (errors) {
                            Object.keys(errors).forEach(function (field) {
                                const $field = $form.find(`[name="${field}"]`).first();
                                const message = errors[field][0] || 'Invalid value';

                                if ($field.length) {
                                    // For select2-enabled selects, the visible widget is the
                                    // .select2-container sibling injected right after the now-hidden
                                    // native <select> — insert the error after that container instead,
                                    // otherwise it lands between the hidden select and the visible
                                    // widget and renders above the dropdown instead of below it.
                                    const $insertAfter = getBookingClientFieldErrorAnchor($field);

                                    $insertAfter.closest('.form-group, .col-xl-2, .col-xl-3, .col-xl-4, .col-xl-6, .col-xl-12').find('.error-message').remove();
                                    $insertAfter.after(`<small class="text-danger error-message">${message}</small>`);
                                }
                            });
                        }

                        if (typeof toastr !== 'undefined') {
                            toastr.error('Please check the client form.');
                        }
                    },
                    complete: function () {
                        $submit.prop('disabled', false).html(originalText);
                    }
                });
            });

            $(document).on('shown.bs.tab', 'a[href^="#booking-"]', function () {
                initBookingModalSelects();
                updateBookingTableRows($('#spa_table_'));
                updateBookingTableRows($('#salone_table_'));
                // Show/hide controls panel matching the active tab
                const target = $(this).attr('href');
                if (target === '#booking-spa-pane') {
                    $('#booking-spa-controls').removeClass('d-none');
                    $('#booking-salon-controls').addClass('d-none');
                    updateBookingTableRows($('#spa_table_'));
                } else if (target === '#booking-salon-pane') {
                    $('#booking-salon-controls').removeClass('d-none');
                    $('#booking-spa-controls').addClass('d-none');
                    updateBookingTableRows($('#salone_table_'));
                }
            });

            $('a[data-toggle="tab"][href="#frontdesk"], a[data-toggle="tab"][href="#grid"], a[data-toggle="tab"][href="#list"]').on('shown.bs.tab', function () {
                if (bookingCalendar) {
                    bookingCalendar.updateSize();
                }

                $('#grid, #list').each(function () {
                    const $pane = $(this);

                    updateMainBookingTherapists($pane);
                    refreshMainCalendarAlignment($pane);
                    updateCategoryTabIndicators($pane);
                });

                setTimeout(updateTherapistSideIndicator, 50);
            });

            $('a[data-toggle="tab"][href="#frontdesk-spa"], a[data-toggle="tab"][href="#frontdesk-salon"]').on('shown.bs.tab', function () {
                const target = $(this).attr('href');

                $('a[data-toggle="tab"][href="#frontdesk-spa"], a[data-toggle="tab"][href="#frontdesk-salon"]').removeClass('active');
                $('a[data-toggle="tab"][href="' + target + '"]').addClass('active');
                syncBookingNavigationControls();
            });

            // Both #frontdesk_below_indicator and #therapist_side_indicator
            // are position:fixed elements outside any .tab-pane, so Bootstrap
            // switching tabs doesn't hide them on its own — each only
            // re-checks "am I still on the right tab" when something
            // triggers it (scroll, date-nav, category click, ...), none of
            // which fire when you switch AWAY from their tab. Without this,
            // whichever indicator was last shown just stays floating on
            // screen regardless of which top-level tab you move to next.
            $('#frontdesk-tab, #assignment-tab, #reception-tab').on('shown.bs.tab', function () {
                updateFrontdeskBelowIndicator();
                updateTherapistSideIndicator();
            });

            unblockUI(cardSection);
        });



        function openBookingModal(){

            clearBookingForm();

            let now = new Date();

            let pad =
                n => String(n)
                .padStart(2,'0');

            let start =
                now.getFullYear() + '-' +
                pad(now.getMonth()+1) + '-' +
                pad(now.getDate()) + 'T' +
                pad(now.getHours()) + ':' +
                pad(now.getMinutes());

            let bookingDate =
                now.getFullYear() + '-' +
                pad(now.getMonth()+1) + '-' +
                pad(now.getDate());

            now.setHours(
                now.getHours()+1
            );

            let end =
                now.getFullYear() + '-' +
                pad(now.getMonth()+1) + '-' +
                pad(now.getDate()) + 'T' +
                pad(now.getHours()) + ':' +
                pad(now.getMinutes());

            $('#booking_start')
                .val(start);

            bookingSetDateFromGregorian(bookingDate);

            $('#booking_end')
                .val(end);

            syncBookingDateRules();

            $('#booking-spa-tab').tab('show');

            $('#bookingModal')
                .modal('show');

        }

        function toggleBookingModeGroup(){

            $('.booking-mode-radio-group').each(function () {
                const $group = $(this);
                const checkedValue = $group.find('input[type="radio"]:checked').val();

                if (checkedValue && $group.find(`input[type="radio"][value="${checkedValue}"]`).length) {
                    $group.find(`input[type="radio"][value="${checkedValue}"]`).prop('checked', true);
                }
            });

        }

        $(document).on('change', '.booking-mode-radio-group input[type="radio"]', function () {
            $(this).closest('.booking-mode-radio-group').parent().find('.booking-mode-error').text('');

            if (this.name === 'spa_booking_mode') {
                // Selecting a Spa Booking Mode makes Salon bookings invalid — clear them.
                if (!isDirectBookingChecked('spa')) {
                    clearSalonBookingData();
                }
                syncBookingDateRules();
            }
        });

        $('#bookingModal').on('shown.bs.modal', function () {
            toggleBookingModeGroup();
            syncSpaDirectBookingControls();
            initBookingModalSelects();
            resizeBookingModal();

            // Guard against the Save/Update button ever showing up disabled/faded
            // when the modal opens — it should only ever disable itself briefly
            // during the actual save request. Reschedule mode is the one exception:
            // it starts disabled on purpose until the Date is actually changed.
            if ($('#bookingModal').data('rescheduleMode')) {
                syncRescheduleSaveButtonState();
            } else {
                $('#saveBookingBtn').prop('disabled', false);
            }
        });
        
        function clearBookingForm() {
            setBookingModalMode('add');
            $('#bookingModal').removeData('checkInMode').removeData('rescheduleMode').removeData('rescheduleDateTouched').removeData('rescheduleTimeTouched').removeData('lockBookingModeControls').removeData('addServiceMode');
            $('#booking_id').val('');
            bookingSetDateFromGregorian('');
            $('.booking-number-of-clients').val('0');
            $('#booking_start').val('');
            $('#booking_end').val('');
            $('#booking_remark').val('');

            $('#booking_date-error').text('');
            $('.booking-number-of-clients-error').text('');
            $('#booking_start-error').text('');
            $('#booking_end-error').text('');
            $('.booking-mode-error').text('');
            $('input[name="spa_direct_booking"]').prop('checked', false);
            $('input[name="salon_direct_booking"]').prop('checked', false);
            $('.booking-mode-radio-group input[type="radio"]').prop('checked', false);
            $('input[name="salon_booking_mode"][value="walkin"]').prop('checked', true);
            syncSpaDirectBookingControls();

            resetBookingTable($('#spa_table_'));
            resetBookingTable($('#salone_table_'));
            resetClientDropdowns();
            toggleBookingModeGroup();
            syncBookingDateRules();
        }

        $('#bookingModal').on('hidden.bs.modal', function () {
            resetClientDropdowns();
            $('#bookingModal').removeData('checkInMode').removeData('rescheduleMode').removeData('rescheduleDateTouched').removeData('rescheduleTimeTouched').removeData('lockBookingModeControls').removeData('addServiceMode');
        });

        $(document).on('show.bs.collapse', '.collapse[id^="booking_group_"]', function () {
            $('[data-target="#' + this.id + '"]').closest('.booking-group-wrap').addClass('is-expanded');
        });

        $(document).on('hide.bs.collapse', '.collapse[id^="booking_group_"]', function () {
            $('[data-target="#' + this.id + '"]').closest('.booking-group-wrap').removeClass('is-expanded');
        });
        function resizeBookingModal() {
            const $dialog = $('#bookingModal .modal-dialog');

            if (window.innerWidth < 992) {
                $dialog
                    .addClass('modal-xl')
                    .css({
                        width: '',
                        'max-width': ''
                    });
                return;
            }

            const $activePane = $('#bookingModal .tab-pane.active').first();
            const $activeTable = $activePane.find('table.rtable').first();

            if (!$activeTable.length) return;

            const tableEl = $activeTable.get(0);
            const tableWidth = tableEl ? tableEl.scrollWidth : 0;
            const modalChromeWidth = 96; // modal padding, border, and scrollbar allowance
            const maxWidth = Math.max(window.innerWidth - 24, 320);
            const width = Math.min(tableWidth + modalChromeWidth, maxWidth);

            $dialog
                .removeClass('modal-xl')
                .css({
                'width': width + 'px',
                'max-width': width + 'px'
            });
        }

        $(document).on('shown.bs.tab', '#bookingModal a[data-toggle="tab"]', function () {
            resizeBookingModal();
        });
        $(document).on('change', '.booking-mode-radio-group input[type="radio"]', function () {
            $(this).closest('.booking-mode-radio-group').parent().find('.booking-mode-error').text('');

            if (this.name === 'spa_booking_mode') {
                syncBookingDateRules();
            }
        });    
        let originalClientOptions = '';

$(document).ready(function () {
   
    originalClientOptions = $('.booking-client-select:first').html();
});
function updateClientDropdowns() {

    if (!originalClientOptions) {
        originalClientOptions = $('.booking-client-select:first').html();
    }

    // Manage Spa and Salon client dropdowns independently — a client picked in a
    // Spa row is only removed from the other Spa dropdowns (and vice versa).
    ['#spa_table_', '#salone_table_'].forEach(function (tableSelector) {
        const $selects = $(tableSelector).find('.booking-client-select');

        if (!$selects.length) {
            return;
        }

        const selectedClients = [];

        $selects.each(function () {
            const value = $(this).val();
            if (value) {
                selectedClients.push(value);
            }
        });

        $selects.each(function () {
            const $select = $(this);
            const currentValue = $select.val();

            // Restore all options
            $select.html(originalClientOptions);

            // Remove clients selected in other rows of the same table only
            $select.find('option').each(function () {
                const optionValue = $(this).val();

                if (
                    optionValue &&
                    optionValue !== currentValue &&
                    selectedClients.includes(optionValue)
                ) {
                    $(this).remove();
                }
            });

            $select.val(currentValue);

            // Refresh Select2
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.trigger('change.select2');
            }
        });
    });

}

// Adds a just-registered client as an option (so it's available everywhere the
// client list is rebuilt from originalClientOptions) and selects it in the row
// whose "Register Client" button opened the Add Client modal.
function addAndSelectBookingClient($select, client) {
    if (!$select || !$select.length || !client || !client.id) {
        return;
    }

    if (!originalClientOptions) {
        originalClientOptions = $('.booking-client-select:first').html();
    }

    const value = String(client.id);
    const displayId = client.member_id || value;
    const name = client.name || '';
    const phone = client.phone || '';
    const label = displayId + ' - ' + name + (phone ? ' - ' + phone : '');
    const buildOption = function () {
        return $('<option>', { value: value, text: label })
            .attr('data-client-id', displayId)
            .attr('data-client-name', name)
            .attr('data-client-phone', phone);
    };

    if (!$('<div>').html(originalClientOptions).find('option[value="' + value + '"]').length) {
        originalClientOptions += $('<div>').append(buildOption()).html();
    }

    if (!$select.find('option[value="' + value + '"]').length) {
        $select.append(buildOption());
    }

    $select.val(value);

    if ($select.hasClass('select2-hidden-accessible')) {
        $select.trigger('change.select2');
    }

    updateClientDropdowns();
    $select.trigger('change');
}

function resetClientDropdowns() {
    if (!originalClientOptions) {
        return;
    }

    // Restore the full client list to every client dropdown so nothing stays
    // filtered out the next time the modal is opened.
    $('.booking-client-select').each(function () {
        const $select = $(this);

        $select.html(originalClientOptions).val('');

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.trigger('change.select2');
        }
    });
}

          
$(document).on('change', '.booking-client-select', function () {
    updateClientDropdowns();
});

    </script>
@endsection
