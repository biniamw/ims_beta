@extends('layout.app1')
@section('title')
@endsection
@section('styles')
  
  <style>

table thead th,
table thead th * {
    text-transform: capitalize !important;
}

#deviceSelect{
    text-align: center;
    text-align-last: center;
}
.mr-half{
    margin-right: 0.250rem !important;
}
.mr-half-big{
    margin-right: 0.500rem !important;
}
    #clientInfoModal #client_info_status ,#client_id_info{
          font-size: 1.10rem !important;
          line-height: 1.15 !important;
          font-weight: 700 !important;
          display: inline-block !important;
          vertical-align: middle !important;
        }
/* ==========================================================================
   CSS ORGANIZATION MAP
   --------------------------------------------------------------------------
   Keep this order stable. Several mobile/modal rules depend on cascade order.

   1. Global modal scroll lock
   2. Shared tabs/profile/client information cards
   3. Client list filters and DataTable styling
   4. Client Info modal layout and responsive rules
   5. Wellness, biometrics, invoice and consent sections
   6. Global modal mobile comfort rules
   7. Final modal stability overrides

   Media queries are intentionally kept near the related feature/final override
   they protect, rather than merged, to avoid changing UI behavior.

   RESPONSIVE BREAKPOINT INDEX
   - max-width: 768px: mobile modal/list/layout rules and final overrides.
   - max-width: 767.98px: Bootstrap-aligned mobile layout rules.
   - min-width: 300px and max-width: 768px: small-device table/filter rules.
   - max-width: 430px: very small phone corrections.
   - min-width: 300px and max-width: 519px: narrow phone tab/scale rules.
   - min-width: 768px and max-width: 991.98px: tablet rules.
   - min-width: 992px and max-width: 1300px: desktop/tablet landscape rules.
   - min-width: 1301px: large desktop rules.
   - min-width: 1200px: desktop scale reset.
   ========================================================================== */

/* Disable background page scroll while any modal is open */
/* Match Service collapse content typography for Client Add/Edit modal */
#clientaddmoal .modal-body,
#clientaddmoal .modal-body .fset,
#clientaddmoal .modal-body .fset legend,
#clientaddmoal .modal-body label,
#clientaddmoal .modal-body .form-label,
#clientaddmoal .modal-body .form-control,
#clientaddmoal .modal-body .form-select,
#clientaddmoal .modal-body .select2-container .select2-selection--single,
#clientaddmoal .modal-body .select2-container .select2-selection__rendered,
#clientaddmoal .modal-body small,
#clientaddmoal .modal-body p,
#clientaddmoal .modal-body td,
#clientaddmoal .modal-body th {
    font-family: inherit !important;
    font-size: 0.92rem !important;
    line-height: 1.2 !important;
}

#clientaddmoal .modal-body .fset legend {
    font-weight: 500 !important;
}

/* Keep required asterisk inline with label text on all screen sizes */
#clientaddmoal .text_denger_custom {
    display: inline !important;
    white-space: nowrap !important;
    margin-left: 2px;
    vertical-align: baseline;
}

/* Keep Add Client labels and required marks aligned on one line */
#clientaddmoal .fset label,
#clientaddmoal .fset .form-label {
    display: inline-flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    max-width: 100% !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    gap: 2px !important;
    line-height: 1.25 !important;
}

#clientaddmoal .primary-phone-label .label-short,
#clientaddmoal .secondary-phone-label .label-short {
    display: none;
}

#clientaddmoal .fset label .text_denger_custom,
#clientaddmoal .fset .form-label .text_denger_custom {
    display: inline-block !important;
    margin-left: 0 !important;
    line-height: 1 !important;
}

#clientaddmoal .phone-label-fix {
    overflow: visible !important;
    text-overflow: clip !important;
}

#clientaddmoal .phone-label-fix .phone-label-text {
    min-width: 0 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
}

#clientaddmoal .phone-label-fix [data-bs-toggle="tooltip"] {
    flex: 0 0 auto !important;
    display: inline-flex !important;
    align-items: center !important;
    margin-left: 0.2rem !important;
}

/* Add/Edit Client: keep employee checkbox and text perfectly aligned */
#clientaddmoal .employee-check-row {
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.45rem !important;
    margin-bottom: 0.35rem !important;
}

#clientaddmoal .employee-check-row .form-check-input {
    position: static !important;
    margin: 0 !important;
    flex: 0 0 auto !important;
}

#clientaddmoal .employee-check-row .form-check-label {
    display: inline-block !important;
    margin: 0 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
    overflow: visible !important;
    text-overflow: clip !important;
}

/* Full label text appears via native title tooltip (set in script) */

/* Responsive inspect/tablet: keep labels inline, compact and non-wrapping */
@media (max-width: 1200px) {
    #clientaddmoal .fset label,
    #clientaddmoal .fset .form-label {
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        white-space: normal !important;
        overflow: visible !important;
        text-overflow: clip !important;
        font-size: 0.84rem !important;
        gap: 2px !important;
    }

    #clientaddmoal .fset label .text_denger_custom,
    #clientaddmoal .fset .form-label .text_denger_custom {
        flex: 0 0 auto !important;
        white-space: nowrap !important;
        margin-left: 1px !important;
    }
}

@media (max-width: 1800px) {
    #clientaddmoal .primary-phone-label .label-full,
    #clientaddmoal .secondary-phone-label .label-full {
        display: none;
    }

    #clientaddmoal .primary-phone-label .label-short,
    #clientaddmoal .secondary-phone-label .label-short {
        display: inline;
    }
}

/* Add Client: improve breathing space in tight form blocks */
#clientaddmoal .fset .form-group,
#clientaddmoal .fset [class*="col-"] {
    margin-bottom: 0.5rem !important;
}

#clientaddmoal .fset .form-label,
#clientaddmoal .fset label {
    margin-bottom: 0.32rem !important;
    line-height: 1.28 !important;
}

#clientaddmoal .fset .form-control,
#clientaddmoal .fset .form-select,
#clientaddmoal .fset .select2-container .select2-selection--single {
    margin-bottom: 0.06rem !important;
}

/* Add top breathing room for selected legends */
#clientaddmoal .legend-spaced legend + .row,
#clientaddmoal .legend-spaced legend + .col-xl-12 {
    margin-top: 0.3rem !important;
}

/* Add Client > File Uploads compact sizing */
#clientaddmoal .file-uploads-fieldset .form-label {
    font-size: 0.85rem !important;
    margin-bottom: 0.25rem !important;
}

#clientaddmoal .file-uploads-fieldset .input-group .form-control {
    font-size: 0.83rem !important;
    padding: 0.25rem 0.5rem !important;
    min-height: 32px !important;
}

#clientaddmoal .file-uploads-fieldset .input-group .input-group-text.btn,
#clientaddmoal .file-uploads-fieldset .input-group .btn {
    font-size: 0.82rem !important;
    line-height: 1.2 !important;
    padding: 0.25rem 0.55rem !important;
    min-height: 32px !important;
}

#clientaddmoal .file-uploads-fieldset .input-group .btn i {
    font-size: 0.8rem !important;
}

/* Extra compact style for Choose + camera buttons */
#clientaddmoal .file-uploads-fieldset .input-group .input-group-text.btn.btn-info {
    font-size: 0.76rem !important;
    font-weight: 500 !important;
    padding: 0 !important;
    width: 34px !important;
    min-width: 34px !important;
    height: 34px !important;
    min-height: 34px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

#clientaddmoal .file-uploads-fieldset .input-group .btn.btn-secondary {
    padding: 0 !important;
    width: 34px !important;
    min-width: 34px !important;
    height: 34px !important;
    min-height: 34px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-left: 4px !important;
}

#clientaddmoal .file-uploads-fieldset .input-group .btn.btn-secondary i {
    font-size: 0.72rem !important;
}

#clientaddmoal .file-uploads-fieldset .input-group .input-group-text.btn.btn-info i,
#clientaddmoal .file-uploads-fieldset .input-group .btn.btn-secondary i {
    line-height: 1 !important;
}

#clientaddmoal .file-uploads-fieldset .image-preview-wrapper img {
    width: 84px !important;
    height: 84px !important;
}

#clientaddmoal .file-uploads-fieldset .remove-image-btn {
    width: 20px !important;
    height: 20px !important;
    min-width: 20px !important;
    min-height: 20px !important;
    padding: 0 !important;
    font-size: 0.85rem !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: #fff !important;
    color: #dc3545 !important;
    border: 1px solid #dc3545 !important;
    top: -6px !important;
    right: -6px !important;
    z-index: 20 !important;
    opacity: 1 !important;
    visibility: visible !important;
    display: none;
}

html.modal-scroll-lock,
body.modal-scroll-lock {
    overflow: hidden !important;
    height: 100% !important;
}

/* Block accidental clicks while modal is transitioning; re-enable on shown */
.modal.modal-transition-lock,
.modal.modal-transition-lock .modal-content {
    pointer-events: none !important;
}

/* Desktop edit mode: make Edit Client modal physically cover base modal */
@media (min-width: 768px) {
  #clientaddmoal.edit-client-physical-cover,
  #concet_form_modal.consent-physical-cover {
    z-index: 1080 !important;
  }

  #clientaddmoal.edit-client-physical-cover .modal-dialog,
  #concet_form_modal.consent-physical-cover .modal-dialog {
    position: fixed !important;
    top: var(--edit-cover-top, 0px) !important;
    left: var(--edit-cover-left, 0px) !important;
    margin: 0 !important;
    width: var(--edit-cover-width, 100vw) !important;
    max-width: var(--edit-cover-width, 100vw) !important;
    height: var(--edit-cover-height, 100dvh) !important;
    min-height: var(--edit-cover-height, 100dvh) !important;
  }

  #clientaddmoal.edit-client-physical-cover .modal-content,
  #concet_form_modal.consent-physical-cover .modal-content {
    width: 100% !important;
    height: var(--edit-cover-height, 100dvh) !important;
    min-height: var(--edit-cover-height, 100dvh) !important;
    max-height: var(--edit-cover-height, 100dvh) !important;
    border-radius: 0 !important;
    overflow: hidden !important;
    background: #fff !important;
  }

  /* Consent modal desktop cover mode: keep close button always visible/clickable */
  #concet_form_modal.consent-physical-cover .modal-header {
    position: relative !important;
    padding-right: 3rem !important;
    overflow: visible !important;
  }

  #concet_form_modal.consent-physical-cover .modal-header .row {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    margin-left: auto !important;
    width: auto !important;
    min-width: 0 !important;
    padding-right: 2rem !important;
  }

  #concet_form_modal.consent-physical-cover .modal-header .close {
    position: absolute !important;
    top: 0.45rem !important;
    right: 0.55rem !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 2rem !important;
    height: 2rem !important;
    margin: 0 !important;
    padding: 0 !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    z-index: 1205 !important;
    background: #fff !important;
    color: #111 !important;
    border-radius: 0.25rem !important;
    text-shadow: none !important;
  }
}

body.modal-scroll-lock {
    overscroll-behavior: contain;
}

/* TAB CONTAINER */
.nav-tabs {
    border-bottom: 1px solid #6c63ff !important;
    background: #d3d3d3;
    display: flex;
    width: 100%;
}

/* EACH TAB */
.nav-tabs .nav-item {
    width: 50%;
    margin: 0;
}

/* TAB BUTTON */
.nav-tabs .nav-link {
    border: none !important;
    border-radius: 0 !important;
    background: #c9c9c9;
    color: #3d3d3d !important;
    font-size: 15px;
    font-weight: 500;
    padding: 16px 10px;
    text-align: center;
    width: 100%;
    height: 58px;

    display: flex;
    align-items: center;
    justify-content: center;
}

/* ACTIVE TAB */
.nav-tabs .nav-link.active {
    background: #dcdcdc !important;
    color: #5a55e6 !important;
    border-bottom: 2px solid #5a55e6 !important;
}

/* ICON */
.nav-tabs .nav-link i {
    margin-right: 6px;
    font-size: 14px;
}

/* Wellness Info modal: keep footer action buttons readable */
#serviceModal_clinet_info .modal-footer .btn {
   
    font-size: 0.95rem !important;
    line-height: 1.45 !important;
    border-radius: 0.28rem !important;
}

/* Wellness Info modal: keep Edit/Close spacing standard */
#serviceModal_clinet_info .modal-footer {
    display: flex !important;
    justify-content: flex-start !important;
    align-items: center !important;
    gap: 0.5rem !important;
}

#serviceModal_clinet_info .modal-footer .btn {
    margin: 0 !important;
}

#serviceModal_clinet_info .modal-footer #closebutton {
    margin-left: auto !important;
}

#serviceModal .modal-footer #closebutton_service {
    margin-left: 0 !important;
}

#serviceModal .modal-footer {
    display: flex !important;
    justify-content: flex-end !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    width: 100% !important;
    gap: 0.2rem !important;
}

/* Force close buttons to the right in wellness/edit-wellness footers */
#serviceModal_clinet_info .modal-footer #closebutton {
    margin-left: auto !important;
    margin-right: 0 !important;
    order: 99 !important;
}

#serviceModal .modal-footer > #closebutton_service.btn.btn-danger {
    margin-left: 0 !important;
}

/* Edit Wellness modal header: keep status clear of close button */
#serviceModal .modal-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 0.35rem !important;
    padding-right: 2.8rem !important;
}



#serviceModal #edit_title_recreation {
    max-width: 40vw !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
}

#serviceModal #edit_statusdisplay_serviceModal {
    margin-left: 0.1rem !important;
   
    white-space: nowrap !important;
    font-weight: 700 !important;
    flex: 0 0 auto !important;
}

/* Edit Wellness header (lg/xl): reduce gap near close button */
@media (min-width: 992px) {
  #serviceModal .modal-header {
   
   
  }




}

/* Wellness Info modal: align label/value rows in a clean vertical column */
#serviceModal_clinet_info .wellness-info-row {
    display: flex;
    align-items: flex-start;
    margin-bottom: 0.45rem;
}

#serviceModal_clinet_info .wellness-info-label {
    flex: 0 0 185px;
    max-width: 185px;
    margin: 0;
    white-space: nowrap;
}

#serviceModal_clinet_info .wellness-info-value {
    flex: 1 1 auto;
  
    min-width: 0;
    margin: 0;
    margin-left: 1rem !important;
}

@media (min-width: 768px) {
  #serviceModal_clinet_info .wellness-info-value {
    margin-left: 0 !important;
  }
}

@media (max-width: 576px) {
  #serviceModal_clinet_info .wellness-info-label {
    flex-basis: 145px;
    max-width: 145px;
  }

  /* Small devices: keep inline row, avoid overlap */
  #serviceModal_clinet_info .wellness-info-row {
    display: flex !important;
    align-items: flex-start !important;
    flex-wrap: nowrap !important;
    margin-bottom: 0.55rem !important;
    column-gap: 0.45rem !important;
  }

  #serviceModal_clinet_info .wellness-info-label,
  #serviceModal_clinet_info .wellness-info-value {
    display: inline-block !important;
    margin: 0 0 0 0.5rem !important;
  }

  #serviceModal_clinet_info .wellness-info-label {
    flex: 0 0 138px !important;
    max-width: 138px !important;
    margin-bottom: 0 !important;
    white-space: nowrap !important;
    overflow-wrap: normal !important;
    word-break: normal !important;
  }

  #serviceModal_clinet_info .wellness-info-value {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    margin-left: 0.5rem !important;
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    word-break: break-word !important;
  }
}
    .profile-section{
        padding-top:0 !important;
        margin-top:0 !important;
        line-height:0;
    }

    .client-profile-wrap{
        padding-top:0 !important;
        margin-top:0 !important;
    }

    .client-photo{
        margin-top:0 !important;
    }    
    /* PROFILE WRAP */
.profile-section{
    position:relative;
    width:140px;
    margin:auto;
}

/* IMAGE */
.client-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;

    border:4px solid #b9772b;
    padding:4px;
    background:#fff;

    display:block;
    margin:auto;
}

/* STATUS */
.client-status-badge{
    position:absolute;

    right:4px;
    top:50%;

    transform:translateY(-50%);

    background:#dff5e8;
    color:#28a745;

    padding:4px 12px;
    border-radius:20px;

    font-size:11px;
    font-weight:600;
    line-height:1;

    box-shadow:0 4px 10px rgba(0,0,0,.12);

    z-index:5;
}

/* LOYALTY */
.client-loyalty-badge{
    position:absolute;
    left:50%;
    bottom:-10px;

    transform:translateX(-50%);

    background:#b9772b;
    color:#fff;

    padding:4px 16px;
    border-radius:20px;

    font-size:11px;
    font-weight:600;

    z-index:2;
    line-height:1;
}

/* Client summary card layout: photo left, details right */
#clientInfoModal .client-summary-panel .card-body {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

#clientInfoModal .client-summary-panel .client-profile-wrap {
    flex: 0 0 auto;
    margin-right: 0 !important;
}

#clientInfoModal .client-summary-panel .client-core-meta {
    flex: 1 1 auto;
    min-width: 0;
}

/* Actual Client Info modal block: keep profile section pinned left */
#clientInfoModal #clientDetailsCollapse .col-xl-3 .card .card-body {
    display: flex;
    align-items: center;
    gap: 1rem;
}

/* Make left and right blocks equal height in Basic Information row */
#clientInfoModal #clientDetailsCollapse > .row {
    display: flex;
    align-items: stretch !important;
    margin-bottom: 0.9rem !important;
}

#clientInfoModal #clientDetailsCollapse > .row > .col-xl-4,
#clientInfoModal #clientDetailsCollapse > .row > .client-tabs-panel {
    display: flex;
}

#clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 > .card,
#clientInfoModal #clientDetailsCollapse > .row > .client-tabs-panel > .card {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Remove extra wrapper-card spacing on the right tabs column */
#clientInfoModal #clientDetailsCollapse > .row > .client-tabs-panel.card {
    margin-bottom: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}

/* Client info card: tighten space above profile/details block */
#clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 > .card > .card-body {
    padding-top: 0 !important;
}

/* Reduce top whitespace under Client Info / Address tabs headers */
#clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 > .card > .card-body,
#clientInfoModal #clientDetailsCollapse > .row > .client-tabs-panel > .card > .tab-content {
    padding-top: 0.35rem !important;
}

/* Client Info only: trim a bit more top gap under its header */
#clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 > .card > .card-body {
    padding-top: 0.2rem !important;
}

#clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap {
    margin-left: 0 !important;
    margin-right: 0 !important;
    flex: 0 0 auto;
}

/* Keep badges inside profile block to avoid overlapping info table */
#clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 150px;
}

#clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap .client-status-badge,
#clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap .client-loyalty-badge {
    position: static !important;
    transform: none !important;
    margin-top: 0.35rem;
}

/* Keep status badge original positioning */
#clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap .client-status-badge {
    position: absolute !important;
    margin-top: 0 !important;
}

#clientInfoModal #clientDetailsCollapse .client-core-meta {
    flex: 1 1 auto;
    min-width: 0;
}

/* Tabs card: remove extra bottom gap so it aligns better with Client Info card */
#clientInfoModal #clientDetailsCollapse .client-tabs-panel > .card {
    margin-bottom: 0 !important;
}

#clientInfoModal #clientDetailsCollapse .client-tabs-panel .tab-content {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
    flex: 1 1 auto;
}

#clientInfoModal #clientDetailsCollapse .client-tabs-panel .tab-pane {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}

/* Desktop-only hard equalization for left info card and right tabs card */
@media (min-width: 1200px) {
    #clientInfoModal #clientDetailsCollapse > .row {
        align-items: stretch !important;
    }

    #clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 > .card,
    #clientInfoModal #clientDetailsCollapse > .row > .client-tabs-panel > .card {
        min-height: 100% !important;
    }
}

#clientInfoModal .client-info-table,
#clientInfoModal .client-info-table tbody,
#clientInfoModal .client-info-table tr,
#clientInfoModal .client-info-table th,
#clientInfoModal .client-info-table td {
    border: 0 !important;
    border-top: 0 !important;
}

#clientInfoModal hr {
    margin-left: 0.75rem !important;
    margin-right: 0.75rem !important;
}

#clientInfoModal table,
#clientInfoModal table td,
#clientInfoModal table th,
#clientInfoModal table label {
    font-size: 12px !important;
    line-height: 1.15 !important;
}

/* Basic info tab: reduce label/value gap in left column table */
#clientInfoModal #basic_info .basic-info-compact-table {
    width: auto !important;
    margin-bottom: 0 !important;
}

#clientInfoModal #basic_info .basic-info-compact-table td:first-child {
    white-space: nowrap;
    padding-right: 0.45rem !important;
}

#clientInfoModal #basic_info .basic-info-compact-table td:nth-child(2) {
    padding-left: 0.2rem !important;
}

/* Client info card: reduce big horizontal gap between label/value */
#clientInfoModal .client-info-wrapper .client-core-meta {
    margin-left: 0.35rem !important;
}

#clientInfoModal .client-info-wrapper .client-info-table {
    width: auto !important;
    table-layout: auto !important;
}

#clientInfoModal .client-info-wrapper .client-info-table td:first-child {
    width: 1% !important;
    white-space: nowrap !important;
    padding-right: 0.45rem !important;
}

#clientInfoModal .client-info-wrapper .client-info-table td:nth-child(2) {
    padding-left: 0.15rem !important;
    white-space: nowrap !important;
}

#clientInfoModal .client-info-wrapper .client-info-table td {
    padding-top: 0.16rem !important;
    padding-bottom: 0.16rem !important;
    vertical-align: middle !important;
}

/* Client info table: reduce extra top gap above the first (Client ID) row */
#clientInfoModal .client-info-wrapper .client-info-table tbody tr:first-child td {
    padding-top: 0 !important;
}

/* Pull first info line a bit higher (one more step) */
#clientInfoModal .client-info-wrapper .client-info-table {
    margin-top: -0.18rem !important;
}

/* Tighten remaining top blank area inside Client Info card */
#clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 > .card > .card-body {
    padding-top: 0.05rem !important;
}

#clientInfoModal .client-info-wrapper {
    margin-top: -0.6rem !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
}

#clientInfoModal .client-info-wrapper .client-core-meta {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
}

/* Address & Info + Emergency cards: keep value column close to labels */
#clientInfoModal #basic_info .table-borderless {
    width: auto !important;
    table-layout: auto !important;
}

#clientInfoModal #basic_info .table-borderless td:first-child {
    width: 1% !important;
    white-space: nowrap !important;
    padding-right: 0.45rem !important;
}

#clientInfoModal #basic_info .table-borderless td:nth-child(2) {
    padding-left: 0.15rem !important;
    min-width: 0 !important;
    overflow-wrap: break-word !important;
    word-break: normal !important;
}

#clientInfoModal #basic_info .table-borderless td {
    padding-top: 0.16rem !important;
    padding-bottom: 0.16rem !important;
    vertical-align: middle !important;
}

/* Keep middle/right blocks inline; scroll their own content when long */
#clientInfoModal #basic_info .basic-info-scroll-pane {
    max-height: none;
    overflow-y: hidden;
    overflow-x: visible;
    -webkit-overflow-scrolling: auto;
}

#clientInfoModal #basic_info .basic-info-scroll-pane table {
    width: 100% !important;
    min-width: 100%;
}

#clientInfoModal #basic_info .basic-info-scroll-pane td {
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    word-break: break-word !important;
}

#clientInfoModal #basic_info .basic-info-scroll-pane::-webkit-scrollbar {
    width: 0;
    height: 0;
}

#clientInfoModal #basic_info .basic-info-scroll-pane::-webkit-scrollbar-track {
    background: #eceef3;
    border-radius: 8px;
}

#clientInfoModal #basic_info .basic-info-scroll-pane::-webkit-scrollbar-thumb {
    background: #9aa0b1;
    border-radius: 8px;
    border: 2px solid #eceef3;
}

#clientInfoModal #basic_info strong,
#clientInfoModal .client-info-wrapper .client-info-table strong,
#clientInfoModal .client-info-wrapper .client-info-table label {
    line-height: 1.1 !important;
}

#clientInfoModal #basic_info #emergencyAddress,
#clientInfoModal #basic_info #emergencyName,
#clientInfoModal #basic_info #emergencyPhone {
    overflow-wrap: break-word !important;
    word-break: normal !important;
    white-space: normal !important;
}

/* Small-device cleanup for Address & Info tab readability */
@media (max-width: 767.98px) {
    #clientInfoModal #basic_info .client-basic-info-row {
        row-gap: 0.7rem !important;
    }

    #clientInfoModal #basic_info .basic-info-scroll-pane {
        overflow-x: visible !important;
    }

    #clientInfoModal #basic_info .basic-info-scroll-pane table,
    #clientInfoModal #basic_info .table-borderless,
    #clientInfoModal #basic_info .basic-info-compact-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: fixed !important;
    }

    #clientInfoModal #basic_info .table-borderless td,
    #clientInfoModal #basic_info .basic-info-compact-table td {
        white-space: normal !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
        vertical-align: top !important;
    }

    #clientInfoModal #basic_info .table-borderless td:first-child,
    #clientInfoModal #basic_info .basic-info-compact-table td:first-child {
        width: 42% !important;
        white-space: nowrap !important;
    }

    #clientInfoModal #basic_info .client-basic-col-middle {
        margin-bottom: 0.65rem !important;
    }

    #clientInfoModal #basic_info .client-basic-col-right .card {
        margin-top: 0.55rem !important;
    }

    /* Keep long values (especially Medical Information) from crowding next section */
    #clientInfoModal #basic_info #clientMedicalInfo,
    #clientInfoModal #basic_info #emergencyAddress {
        display: block !important;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
        line-height: 1.25 !important;
    }
}

/* Address & Info tab: section titles aligned with Add Client legend naming */
#clientInfoModal #basic_info .client-basic-section-title {
    display: block !important;
    width: 100% !important;
    text-align: center !important;
    font-size: 0.93rem !important;
    font-weight: 500 !important;
    color: #4a4a4a !important;
    margin: 0 0 0.35rem 0 !important;
    line-height: 1.2 !important;
    text-decoration: underline !important;
    text-underline-offset: 1px !important;
    text-decoration-thickness: 0.8px !important;
}

#clientInfoModal #basic_info .client-basic-section-block {
    border-top: 1px solid #ebe9f1;
    padding-top: 0.45rem;
}

/* Tiny identification preview in Address & Info table */
#clientInfoModal #clientIdentificationInlinePreview {
    width: 22px;
    height: 22px;
    object-fit: cover;
    border-radius: 3px;
    border: 1px solid #d6d9df;
    margin-left: 0.35rem;
    display: none;
    vertical-align: middle;
}

/* ==========================================================================
   4. CLIENT INFO MODAL - MOBILE PROFILE/TABLE LAYOUT
   ========================================================================== */


/* ==========================================================================
   CONSOLIDATED MOBILE RULES - max-width: 768px
   --------------------------------------------------------------------------
   All exact `@media (max-width: 768px)` rules live here to avoid scattered
   duplicate breakpoint blocks. Inner rule order follows the previous file
   order to preserve UI behavior.
   ========================================================================== */
@media (max-width: 768px) {
  /* ==========================================================================
     4. CLIENT INFO MODAL - MOBILE PROFILE/TABLE LAYOUT
     ========================================================================== */

      /* Hard block horizontal swipe/drag on small devices */
      html,
      body,
      .client-list-wrapper_container,
      #responsive-datatable,
      #responsive-datatable .app-content,
      #responsive-datatable .content {
          overflow-x: clip !important;
          max-width: 100vw !important;
          overscroll-behavior-x: none !important;
          touch-action: pan-y !important;
      }

      #clients-table_wrapper,
      #clients-table_wrapper > .row,
      #clients-table_wrapper .dataTables_scroll,
      #clients-table_wrapper .dataTables_scrollHead,
      #clients-table_wrapper .dataTables_scrollBody {
          overflow-x: hidden !important;
          overscroll-behavior-x: none !important;
          touch-action: pan-y !important;
      }

      /* Prevent body horizontal scroll */
      html,
      body {
          overflow-x: hidden !important;
      }

      /* Keep dropdown inside screen */
      .client-filter-dropdown {
          max-width: 100vw !important;
          overflow-x: hidden !important;
          box-sizing: border-box !important;
      }

      /* Select2 container */
      .select2-container {
          width: 100% !important;
          max-width: 100% !important;
      }


      /* Results */
      .client-filter-dropdown .select2-results__options {
          max-height: 150px !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
      }

      /* Main clients page: prevent horizontal scroll on small screens */
      #responsive-datatable,
      #responsive-datatable .app-content,
      #responsive-datatable .content,
      #responsive-datatable .card,
      #responsive-datatable .card-body {
          max-width: 100% !important;
          overflow-x: hidden !important;
      }

      #responsive-datatable .row {
          margin-left: 0 !important;
          margin-right: 0 !important;
      }

      #responsive-datatable [class*="col-"] {
          padding-left: 0.35rem !important;
          padding-right: 0.35rem !important;
          min-width: 0 !important;
      }

      /* Force full-width main list area on phones */
      .client-list-wrapper_container,
      #responsive-datatable,
      #responsive-datatable .w-100,
      #clients-table_wrapper,
      #clients-table_wrapper > .row,
      #clients-table_wrapper .dataTables_scroll,
      #clients-table_wrapper .dataTables_scrollHead,
      #clients-table_wrapper .dataTables_scrollBody {
          width: 100% !important;
          max-width: 100vw !important;
          min-width: 0 !important;
          box-sizing: border-box !important;
      }

      /* Prevent DataTable internals from widening viewport */
      #clients-table,
      #clients-table_wrapper table,
      #clients-table_wrapper .dataTables_scrollHeadInner,
      #clients-table_wrapper .dataTables_scrollHeadInner table {
          width: 100% !important;
          max-width: 100% !important;
          min-width: 0 !important;
      }
       /* Client info profile/table mobile layout */
      #clientInfoModal .client-info-wrapper {
          flex-direction: column !important;
          align-items: center !important;
          gap: 0.7rem !important;
      }

      #clientInfoModal .client-info-wrapper .profile-section.client-profile-wrap {
          width: 124px !important;
          min-width: 124px !important;
          margin: 0 auto !important;
          padding: 0 !important;
      }

      #clientInfoModal .client-info-wrapper .profile-section.client-profile-wrap .client-photo {
          width: 108px !important;
          height: 108px !important;
          margin: 0 auto !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta {
          width: 100% !important;
          margin: 0 !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta table {
          width: 100% !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta td {
          padding: 0.3rem 0.35rem !important;
          vertical-align: top !important;
          word-break: break-word;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta td:first-child {
          width: 36% !important;
          white-space: nowrap;
      }

      #clientInfoModal .client-summary-panel .card-body {
          flex-direction: column;
          align-items: center;
      }

      /* Reduce profile block size on mobile to prevent overflow beside info table */
      #clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap {
          width: 110px !important;
          min-width: 110px !important;
          margin-right: 0.6rem !important;
      }

      #clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap .client-photo {
          width: 96px !important;
          height: 96px !important;
      }

      #clientInfoModal #clientDetailsCollapse .client-core-meta {
          min-width: 0 !important;
          overflow-x: hidden !important;
      }

  /* Biometrics card mobile stack */

        #clientInfoModal .biometrics-shell {
          min-width: 100% !important;
        }

        #clientInfoModal .biometrics-header {
          flex-wrap: wrap !important;
          align-items: center !important;
          gap: 0.5rem !important;
        }

        #clientInfoModal .biometrics-title {
          flex: 1 1 auto !important;
          min-width: 0 !important;
        }

        #clientInfoModal .biometrics-enroll-toggle {
          flex: 0 0 auto !important;
          margin-left: auto !important;
        }

        #clientInfoModal .biometrics-inline-controls {
          order: 3 !important;
          flex: 0 0 100% !important;
          width: 100% !important;
          justify-content: stretch !important;
          align-items: stretch !important;
          gap: 0.4rem !important;
        }
        
        #clientInfoModal .biometrics-inline-controls.is-open {
          display: flex !important;
          flex-wrap: wrap !important;
          align-items: stretch !important;
          justify-content: flex-start !important;
        }

        #clientInfoModal .biometrics-inline-controls .biometrics-enroll-actions {
          width: 100% !important;
          flex: 0 0 100% !important;
          order: 2 !important;
          display: flex !important;
          flex-wrap: nowrap !important;
          gap: 0.35rem !important;
        }

        #clientInfoModal .biometrics-inline-controls .biometrics-enroll-actions .btn {
          flex: 1 1 0 !important;
          width: auto !important;
        }

        #clientInfoModal .biometrics-inline-controls #deviceSelect {
          display: block !important;
          width: 100% !important;
          flex: 0 0 100% !important;
          order: 1 !important;
          min-width: 0 !important;
          max-width: none !important;
          margin: 0 0 0.35rem 0 !important;
        }

        #clientInfoModal .biometrics-content {
          display: flex;
          flex-wrap: wrap;
          margin-left: 0 !important;
          margin-right: 0 !important;
          padding: 0.6rem !important;
          row-gap: 0.5rem !important;
        }

        #clientInfoModal .biometrics-content > [class*="col-"] {
          padding-left: 0.25rem !important;
          padding-right: 0.25rem !important;
        }

        #clientInfoModal .biometric-panel {
          padding: 0.6rem !important;
        }

        #clientInfoModal .biometric-face-preview {
          min-height: 72px !important;
        }

        #clientInfoModal .biometric-face-preview #previewImg {
          width: 60px !important;
          height: 60px !important;
        }

        #clientInfoModal .biometric-fingerprint-table {
          width: 100% !important;
          table-layout: fixed !important;
          font-size: 9px !important;
        }

        #clientInfoModal .biometric-fingerprint-table td {
          white-space: normal !important;
          padding: 0.25rem 0.15rem !important;
          word-break: break-word !important;
        }

        #clientInfoModal .biometric-fingerprint-table .fp-icon-line {
          gap: 0.22rem !important;
        }

        #clientInfoModal .biometrics-inline-controls .biometrics-enroll-actions .btn,
        #clientInfoModal .biometrics-inline-controls #deviceSelect {
          min-height: 34px !important;
          font-size: 0.8rem !important;
        }

        /* Keep FaceID/Fingerprint buttons at normal readable size on mobile */
        #clientInfoModal #btn-get-face-id,
        #clientInfoModal #btn-get-fingerprint {
          padding: 0.375rem 0.75rem !important;
          font-size: 0.95rem !important;
          line-height: 1.5 !important;
          border-radius: 0.25rem !important;
          min-height: calc(1.5em + 0.75rem + 2px) !important;
        }

        @media (max-width: 430px) {
          #clientInfoModal .biometrics-inline-controls .biometrics-enroll-actions {
            width: 100% !important;
            flex: 0 0 100% !important;
          }

          #clientInfoModal .biometrics-inline-controls #deviceSelect {
            width: 100% !important;
            flex: 0 0 100% !important;
            min-width: 0 !important;
          }
        }


  /* Consent summary card - mobile borders */

        #concet_form_modal #information_header_concent_info .consent-summary-left,
        #concet_form_modal #information_header_concent_info .consent-summary-right {
          border-right: 0 !important;
        }

        #concet_form_modal #information_header_concent_info .consent-summary-left {
          border-bottom: 1px solid #dee2e6;
          margin-bottom: 0.5rem;
          padding-bottom: 0.5rem;
        }


  /* ===================== GLOBAL MODAL MOBILE COMFORT (START) ====================== */

        /* serviceModal_clinet_info: hard-force visible close button on mobile */

        /* Force all modal close buttons to stay visible on small devices */
        .modal .modal-header {
          position: relative !important;
          padding-right: 2.75rem !important;
        }

        .modal .modal-header .row {
          margin-right: 0 !important;
          min-width: 0 !important;
        }

        /* Edit Client header on small devices: keep id/status pinned right beside close */
        #clientaddmoal .modal-header {
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
          flex-wrap: nowrap !important;
        }

        #clientaddmoal .modal-header .row {
          display: flex !important;
          align-items: center !important;
          justify-content: flex-end !important;
          margin-left: 0 !important;
          width: 100% !important;
          flex: 1 1 auto !important;
          padding-right: 1.35rem !important; /* tighter gap near close button */
          text-align: right !important;
        }

        #clientaddmoal #info_add_client {
          margin-left: auto !important;
          margin-right: 0 !important;
          display: inline-flex !important;
          align-items: center !important;
          justify-content: flex-end !important;
          max-width: 100% !important;
          text-align: right !important;
          white-space: nowrap !important;
        }

        .modal .modal-header .close,
        .modal .modal-header .btn-close {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          opacity: 1 !important;
          visibility: visible !important;
          pointer-events: auto !important;
          z-index: 1080 !important;
          position: absolute !important;
          top: 0.45rem !important;
          right: 0.55rem !important;
          margin: 0 !important;
          width: 2rem !important;
          height: 2rem !important;
          padding: 0 !important;
          color: #111 !important;
          background: #fff !important;
          border-radius: 0.25rem !important;
        }

        .modal .modal-header .close span {
          display: inline-block !important;
          font-size: 1.4rem !important;
          line-height: 1 !important;
          color: #111 !important;
        }

        /* Keep consent modal close button + footer always visible on mobile */
        #concet_form_modal .modal-content {
          display: flex !important;
          flex-direction: column !important;
          overflow: hidden !important;
        }

        #concet_form_modal .modal-header {
          display: flex !important;
          align-items: flex-start !important;
          justify-content: space-between !important;
          flex-wrap: nowrap !important;
        }

        #concet_form_modal .modal-header .row {
          margin: 0 !important;
          flex: 1 1 auto !important;
          min-width: 0 !important;
          justify-content: flex-end !important;
          align-items: flex-start !important;
          flex-wrap: nowrap !important;
        }

        #concet_form_modal .modal-header .close {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          opacity: 1 !important;
          visibility: visible !important;
          color: #111 !important;
          background: #fff !important;
          border-radius: 0.25rem !important;
          margin-left: 0.4rem !important;
          z-index: 1067 !important;
        }

        #concet_form_modal .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
        }

        #concet_form_modal .modal-footer {
          position: sticky !important;
          bottom: 0 !important;
          z-index: 1066 !important;
          background: #fff !important;
          border-top: 1px solid #ebe9f1 !important;
          flex-shrink: 0 !important;
        }

        #clientaddmoal .modal-dialog,
        #serviceModal .modal-dialog,     
        #bio_info_Modal .modal-dialog {
          position: fixed !important;
          inset: 0 !important;
          margin: 0 !important;
          width: 100vw !important;
          min-width: 100vw !important;
          max-width: 100vw !important;
          height: 100vh !important;
        }

        #clientInfoModal .modal-content,
        #clientaddmoal .modal-content,
        #serviceModal .modal-content,     
        #bio_info_Modal .modal-content,
        #concet_form_modal .modal-content {
          font-size: 0.93rem !important;
          line-height: 1.35 !important;
        }

        #clientaddmoal .modal-content,
        #serviceModal .modal-content,    
        #bio_info_Modal .modal-content {
          width: 100% !important;
          height: 100vh !important;
          min-height: 100vh !important;
          border-radius: 0 !important;
          display: flex !important;
          flex-direction: column !important;
          overflow: hidden !important;
        }


        #clientaddmoal .modal-header,
      
        #bio_info_Modal .modal-header,
        #concet_form_modal .modal-header {
          padding: 0.65rem 0.8rem !important;
        }

        #clientInfoModal .modal-title,
        #clientaddmoal .modal-title,
       
        #bio_info_Modal .modal-title,
        #concet_form_modal .modal-title {
          font-size: 1.04rem !important;
        }

        #clientInfoModal .modal-body,
        #clientaddmoal .modal-body,
        #serviceModal .modal-body,
        #bio_info_Modal .modal-body,
        #concet_form_modal .modal-body {
          padding: 0.8rem !important;
        }

        #clientaddmoal .modal-body,
        #serviceModal .modal-body,
        #bio_info_Modal .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          -webkit-overflow-scrolling: touch;
        }

        #clientInfoModal .modal-footer,
        #clientaddmoal .modal-footer,
        #serviceModal .modal-footer,
        #bio_info_Modal .modal-footer,
        #concet_form_modal .modal-footer {
          padding: 0.6rem 0.8rem !important;
        }

        #clientInfoModal #clientServiceTabs .nav-link,
        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 .nav-link {
          font-size: 0.86rem !important;
          padding: 0.4rem 0.55rem !important;
        }


  /* Final mobile fullscreen override: remove any remaining bottom gap */

        #clientInfoModal .modal-dialog,
        #clientaddmoal .modal-dialog,
        #concet_form_modal .modal-dialog,
        #serviceModal .modal-dialog,
        #bio_info_Modal .modal-dialog,
        #photoCaptureModal .modal-dialog,
        #addConcertModal .modal-dialog {
          position: fixed !important;
          inset: 0 !important;
          margin: 0 !important;
          width: 100vw !important;
          min-width: 100vw !important;
          max-width: 100vw !important;
          height: 100vh !important;
          min-height: 100vh !important;
        }

        #clientInfoModal .modal-content,
        #clientaddmoal .modal-content,
        #concet_form_modal .modal-content,
        #serviceModal .modal-content,
        #bio_info_Modal .modal-content,
        #photoCaptureModal .modal-content,
        #addConcertModal .modal-content {
          width: 100% !important;
          height: 100vh !important;
          min-height: 100vh !important;
          max-height: 100vh !important;
          border-radius: 0 !important;
          zoom: 1 !important;
          transform: none !important;
        }

        /* Client info modal: keep footer visible, scroll only body */
        #clientInfoModal .modal-content {
          display: flex !important;
          flex-direction: column !important;
          overflow: hidden !important;
        }

        #clientInfoModal .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          -webkit-overflow-scrolling: touch;
          padding-bottom: 0.75rem !important;
        }



        /* Mobile modal controls: button-sm + input-sm */
        #clientInfoModal .btn,
        #clientaddmoal .btn,
        #concet_form_modal .btn,
    
        #bio_info_Modal .btn,
        #photoCaptureModal .btn,
        #addConcertModal .btn {
          padding: 0.25rem 0.5rem !important;
          font-size: 0.8125rem !important;
          line-height: 1.35 !important;
          border-radius: 0.2rem !important;
        }

        #clientInfoModal .form-control,
        #clientaddmoal .form-control,
        #concet_form_modal .form-control,
        #serviceModal .form-control,
        #bio_info_Modal .form-control,
        #photoCaptureModal .form-control,
        #addConcertModal .form-control,
        #clientInfoModal .form-select,
        #clientaddmoal .form-select,
        #concet_form_modal .form-select,
        #serviceModal .form-select,
        #bio_info_Modal .form-select,
        #photoCaptureModal .form-select,
        #addConcertModal .form-select {
          min-height: calc(1.5em + 0.5rem + 2px) !important;
          padding: 0.25rem 0.5rem !important;
          font-size: 0.8125rem !important;
          line-height: 1.35 !important;
          border-radius: 0.2rem !important;
        }

        #clientInfoModal textarea.form-control,
        #clientaddmoal textarea.form-control,
        #concet_form_modal textarea.form-control,
        #serviceModal textarea.form-control,
        #bio_info_Modal textarea.form-control,
        #photoCaptureModal textarea.form-control,
        #addConcertModal textarea.form-control {
          min-height: 70px !important;
        }

        #clientInfoModal .select2-container .select2-selection--single,
        #clientaddmoal .select2-container .select2-selection--single,
        #concet_form_modal .select2-container .select2-selection--single,
        #serviceModal .select2-container .select2-selection--single,
        #bio_info_Modal .select2-container .select2-selection--single,
        #photoCaptureModal .select2-container .select2-selection--single,
        #addConcertModal .select2-container .select2-selection--single {
          min-height: calc(1.5em + 0.5rem + 2px) !important;
          height: auto !important;
          font-size: 0.8125rem !important;
        }

        /* Mobile override: keep buttons readable (disable forced tiny btn sizing) */
        #clientInfoModal .btn,
        #clientaddmoal .btn,
        #concet_form_modal .btn,
    
        #serviceModal_clinet_info .btn,
        #bio_info_Modal .btn,
        #photoCaptureModal .btn,
        #addConcertModal .btn {
          padding: 0.375rem 0.75rem !important;
          font-size: 0.95rem !important;
          line-height: 1.5 !important;
          border-radius: 0.25rem !important;
        }

        #clientInfoModal .btn.btn-sm,
        #clientaddmoal .btn.btn-sm,
        #concet_form_modal .btn.btn-sm,
    
        #serviceModal_clinet_info .btn.btn-sm,
        #bio_info_Modal .btn.btn-sm,
        #photoCaptureModal .btn.btn-sm,
        #addConcertModal .btn.btn-sm {
          padding: 0.375rem 0.75rem !important;
          font-size: 0.95rem !important;
          line-height: 1.5 !important;
        }


  /* ===== FINAL OVERRIDE: clientInfoModal mobile layout stability ===== */

        #clientInfoModal .modal-dialog {
          position: fixed !important;
          inset: 0 !important;
          margin: 0 !important;
          width: 100vw !important;
          max-width: 100vw !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
        }

        #clientInfoModal .modal-content {
          display: flex !important;
          flex-direction: column !important;
          width: 100% !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
          max-height: 100dvh !important;
          overflow: hidden !important;
          border-radius: 0 !important;
        }

        #clientInfoModal .modal-header {
          flex: 0 0 auto !important;
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
          flex-wrap: nowrap !important;
          gap: 0.35rem !important;
          padding-right: 2.9rem !important; /* reserve room for close button */
        }

        #clientInfoModal #receivinginfomodaltitle {
          flex: 0 1 auto !important;
          margin-right: 0 !important;
          line-height: 1.2 !important;
          white-space: nowrap !important;
        }

        #clientInfoModal .modal-header .row {
          display: flex !important;
          align-items: center !important;
          justify-content: flex-end !important;
          margin-left: auto !important;
          flex: 1 1 auto !important;
          width: auto !important;
          margin: 0 !important;
          padding-right: 2.1rem !important; /* avoid underlapping close icon */
          min-width: 0 !important;
        }

        #clientInfoModal #patientStatusLabel {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: flex-end !important;
          gap: 0.25rem !important;
          width: auto !important;
          max-width: 100% !important;
          margin-left: auto !important;
          text-align: right !important;
          white-space: nowrap !important;
          overflow: hidden !important;
          text-overflow: ellipsis !important;
          line-height: 1.2 !important;
          margin-right: 0 !important;
        }

        #clientInfoModal #client_id_info,
        #clientInfoModal #client_info_status {
          font-size: 1rem !important;
          line-height: 1.2 !important;
          font-weight: 700 !important;
          display: inline-block !important;
          vertical-align: middle !important;
        }

        #clientInfoModal #client_info_status {
          font-size: inherit !important;
          line-height: inherit !important;
        }

        #clientInfoModal #clientInfoForm {
          display: flex !important;
          flex-direction: column !important;
          flex: 1 1 auto !important;
          min-height: 0 !important;
        }

        #clientInfoModal .modal-body,
        #clientInfoModal #clientInfoForm .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          -webkit-overflow-scrolling: touch !important;
          padding-bottom: 5rem !important; /* keep content above footer */
        }

        #clientInfoModal .modal-footer {
          position: fixed !important;
          left: 0 !important;
          right: 0 !important;
          bottom: 0 !important;
          z-index: 1065 !important;
          background: #fff !important;
          border-top: 1px solid #ebe9f1 !important;
          padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
        }

        /* Add Client modal: keep footer frozen on mobile */
        #clientaddmoal .modal-content {
          display: flex !important;
          flex-direction: column !important;
          overflow: hidden !important;
        }

        #clientaddmoal .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          -webkit-overflow-scrolling: touch !important;
          padding-bottom: 5rem !important; /* keep content above fixed footer */
        }

        #clientaddmoal .modal-footer {
          position: fixed !important;
          left: 0 !important;
          right: 0 !important;
          bottom: 0 !important;
          z-index: 1065 !important;
          background: #fff !important;
          border-top: 1px solid #ebe9f1 !important;
          padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
        }


  /* ===== FINAL OVERRIDE: concet_form_modal mobile stability ===== */

        /* serviceModal: force visible/fullscreen on mobile */
        #serviceModal .modal-dialog {
          position: fixed !important;
          inset: 0 !important;
          margin: 0 !important;
          width: 100vw !important;
          min-width: 100vw !important;
          max-width: 100vw !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
        }

        #serviceModal .modal-content {
          display: flex !important;
          flex-direction: column !important;
          width: 100% !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
          max-height: 100dvh !important;
          border-radius: 0 !important;
          overflow: hidden !important;
        }

        #serviceModal .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          -webkit-overflow-scrolling: touch !important;
        }

        /* Edit Wellness modal header: keep full status visible on mobile */
    

        #serviceModal #edit_title_recreation {
          /* max-width: 30vw !important; */
       
          min-width: 0 !important;
        }

        #serviceModal #edit_statusdisplay_serviceModal {
          flex: 1 1 auto !important;
          min-width: 0 !important;
          max-width: calc(100vw - 12.5rem) !important;
          overflow: hidden !important;
          text-overflow: clip !important;
          white-space: normal !important;
          line-height: 1.15 !important;
          text-align: right !important;
       
        }

        #serviceModal_clinet_info .modal-dialog-slide-right {
          position: fixed !important;
          top: 0 !important;
          right: 0 !important;
          bottom: 0 !important;
          left: 0 !important;
          width: 100vw !important;
          min-width: 100vw !important;
          max-width: 100vw !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
          margin: 0 !important;
          transform: translateX(100%) !important;
          transition: transform 0.3s ease-in-out !important;
        }

        #serviceModal_clinet_info.show .modal-dialog-slide-right {
          transform: translateX(0) !important;
        }

        #serviceModal_clinet_info .modal-content {
          min-width: 0 !important;
          width: 100% !important;
          height: 100dvh !important;
        }

        /* Wellness info modal header: prevent title/status overlap on mobile */
        #serviceModal_clinet_info .modal-header {
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
          flex-wrap: nowrap !important;
          row-gap: 0 !important;
          padding-right: 2.8rem !important; /* keep room for absolute close button */
        }

        #serviceModal_clinet_info #serviceModal_clinet_infoLabel {
          flex: 0 1 auto !important;
          margin-right: 0.35rem !important;
          white-space: nowrap !important;
        }

        #serviceModal_clinet_info #statusdisplay_clinet_info_container {
          flex: 1 1 auto !important;
          min-width: 0 !important;
          display: flex !important;
          align-items: center !important;
          justify-content: flex-end !important;
          flex-wrap: nowrap !important;
          gap: 0.1rem !important;
          padding-right: 1.35rem !important; /* tighter spacing near close icon */
          overflow: hidden !important;
          white-space: nowrap !important;
        }

        #serviceModal_clinet_info #statusdisplay_clinet_info_container .pt-html-label {
          min-width: 0 !important;
          display: inline-flex !important;
          align-items: center !important;
          flex-wrap: nowrap !important;
          gap: 0.2rem !important;
          overflow: hidden !important;
          white-space: nowrap !important;
        }

        /* Keep wellness status/header info in a single row on narrow phones */
        #serviceModal_clinet_info #statusdisplay_serviceModal_clinet_info {
          display: inline-flex !important;
          align-items: end !important;
          flex: 0 0 auto !important;
          margin-right: 0rem !important;
          white-space: nowrap !important;
        }

        #serviceModal_clinet_info #title_recreation {
          max-width: 58vw !important;
          white-space: nowrap !important;
          overflow: hidden !important;
          text-overflow: ellipsis !important;
        }

        /* Under 768px: increase header text readability with safe spacing */
        #serviceModal_clinet_info #title_recreation,
        #serviceModal_clinet_info #statusdisplay_serviceModal_clinet_info {
          font-size: 1rem !important;
          line-height: 1.2 !important;
        }

        #serviceModal_clinet_info #statusdisplay_clinet_info_container {
          gap: 0.16rem !important;
          padding-right: 1.5rem !important;
        }

        #serviceModal_clinet_info #info_icon {
          display: inline-flex !important;
          align-items: center !important;
          line-height: 1 !important;
          max-width: 14vw !important;
          overflow: hidden !important;
        }

        #serviceModal_clinet_info .modal-footer {
          position: fixed !important;
          left: 0 !important;
          right: 0 !important;
          bottom: 0 !important;
          z-index: 1067 !important;
          background: #fff !important;
          border-top: 1px solid #ebe9f1 !important;
          padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
        }

        #concet_form_modal .modal-dialog {
          position: fixed !important;
          inset: 0 !important;
          margin: 0 !important;
          width: 100vw !important;
          max-width: 100vw !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
        }

        #concet_form_modal .modal-content {
          display: flex !important;
          flex-direction: column !important;
          width: 100% !important;
          height: 100dvh !important;
          min-height: 100dvh !important;
          max-height: 100dvh !important;
          overflow: hidden !important;
          border-radius: 0 !important;
          zoom: 1 !important; /* neutralize smaller-breakpoint zoom conflicts */
        }

        #concet_form_modal .modal-header {
          flex: 0 0 auto !important;
        }

        #concet_form_modal .modal-header .row {
          margin: 0 !important;
          width: auto !important;
          flex: 1 1 auto !important;
          min-width: 0 !important;
          display: flex !important;
          align-items: flex-start !important;
          justify-content: flex-end !important;
          flex-wrap: nowrap !important;
        }

        #concet_form_modal .modal-header .close {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          opacity: 1 !important;
          visibility: visible !important;
          z-index: 1068 !important;
        }

        #concet_form_modal .modal-body {
          flex: 1 1 auto !important;
          min-height: 0 !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
          -webkit-overflow-scrolling: touch !important;
          padding-bottom: 5.2rem !important; /* keep content above sticky footer */
        }

        #concet_form_modal .modal-footer {
          position: fixed !important;
          left: 0 !important;
          right: 0 !important;
          bottom: 0 !important;
          z-index: 1067 !important;
          background: #fff !important;
          border-top: 1px solid #ebe9f1 !important;
          padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
        }

}

/* Client info profile image compact override */

/* Consolidated responsive rules - (max-width: 430px) */
@media (max-width: 430px) {
  /* Client info profile image compact override */
      #clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap {
          width: 96px !important;
          min-width: 96px !important;
          margin-right: 0.45rem !important;
      }

      #clientInfoModal #clientDetailsCollapse .profile-section.client-profile-wrap .client-photo {
          width: 84px !important;
          height: 84px !important;
      }
  /* Client detail tab wrapping - very small screens */
        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 {
          display: flex;
          flex-wrap: wrap !important;
          gap: 0.3rem;
          overflow: visible;
          white-space: normal;
        }

        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 .nav-item {
          flex: 1 1 100%;
          width: 100%;
          margin-bottom: 0;
        }

        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 .nav-link {
          width: 100%;
          text-align: center;
          white-space: normal;
          line-height: 1.25;
          padding: 0.45rem 0.5rem;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-core-meta p {
          margin-bottom: 0.2rem !important;
        }

  /* Wellness and biometric section - very small screens */
        #clientInfoModal .client-wellness-tabs-wrap {
          width: 100%;
        }

        #clientInfoModal #clientServiceTabs .nav-item {
          flex: 0 0 auto;
        }

        #clientInfoModal .client-add-wellness-btn {
          width: auto;
          padding-left: 0.75rem;
          padding-right: 0.75rem;
        }

        #clientInfoModal .client-home-layout {
          gap: 10px !important;
        }

        #clientInfoModal .client-recreation-wrap {
          flex: 1 1 100%;
        }

        #clientInfoModal .client-biometrics-card .card-body {
          padding: 8px !important;
        }

        #clientInfoModal .client-biometrics-card table {
          font-size: 9px !important;
        }

        /* Wellness modal header: force one-line status strip on very small phones */
        #serviceModal_clinet_info #serviceModal_clinet_infoLabel {
          font-size: 1.02rem !important;
          margin-right: 0.25rem !important;
        }

        #serviceModal_clinet_info #statusdisplay_clinet_info_container {
          gap: 0.2rem !important;
          padding-right: 1.25rem !important;
        }

        #serviceModal_clinet_info #statusdisplay_clinet_info_container .pt-html-label {
          font-size: 0.9rem !important;
          margin-right: 0 !important;
        }

        #serviceModal_clinet_info #title_recreation {
          max-width: 42vw !important;
        }

        #serviceModal_clinet_info #info_icon {
          max-width: 10vw !important;
        }

}
      #toggleIcon {
        display: inline-block;
        transition: transform 0.3s ease;
      }
    .accordion-header-biometics {
      font-size: 15px;
      font-weight: 600;
      background-color: #f8f9fa; /* optional */
      border-radius: 6px;
    }

    .accordion-header-biometics:hover {
      background-color: #e9f0ff;
    }

    .accordion-body-biometics {
      transition: height 0.3s ease;
      border-radius: 6px;
      margin-top: 4px;
    }

    #clientInfoModal .biometrics-shell {
      border: 1px solid #e6e8ee;
      border-radius: 10px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      background: #fff;
      min-width: 750px;
      overflow: hidden;
    }

    #clientInfoModal .biometrics-shell .card-body {
      padding: 0 !important;
    }

    #clientInfoModal .biometrics-header {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 0.75rem;
      padding: 0.65rem 0.8rem;
      background: #f8f9fb;
      border-bottom: 1px solid #e6e8ee;
    }

    #clientInfoModal .biometrics-title {
      display: flex;
      align-items: center;
      gap: 0.45rem;
      margin: 0;
      order: 1;
      font-size: 14px;
      font-weight: 700;
      color: #3b4253;
    }

    #clientInfoModal .biometrics-enroll-toggle {
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      order: 2;
      margin-right: 0 !important;
      padding: 0.35rem 0.65rem;
      background: #fff;
      border: 1px solid #dfe3ea;
      border-radius: 999px;
      color: #4f566b;
      font-size: 12px;
      font-weight: 700;
      white-space: nowrap;
    }

    /* Keep enrollment near title, device left, action buttons right */
    #clientInfoModal .biometrics-inline-controls {
      order: 3;
      flex: 0 1 auto;
      min-width: 260px;
      margin-left: 0.35rem;
      display: none;
      align-items: center;
      gap: 0.45rem;
      justify-content: flex-start;
    }
    
    #clientInfoModal .biometrics-inline-controls.is-open {
      display: flex;
    }

    #clientInfoModal .biometrics-inline-controls .biometrics-enroll-actions {
      display: inline-flex;
      gap: 0.35rem;
      margin: 0 !important;
      margin-left: auto !important;
      flex-wrap: nowrap;
    }

    #clientInfoModal .biometrics-inline-controls #deviceSelect {
      max-width: 330px;
      min-width: 180px;
      width: 100%;
      margin: 0 !important;
      height: calc(1.5em + 0.5rem + 2px);
      padding: 0.25rem 0.5rem;
      font-size: 0.82rem;
    }

    @media (max-width: 991.98px) {
      #clientInfoModal .biometrics-header {
        flex-wrap: wrap;
      }

      #clientInfoModal .biometrics-inline-controls {
        order: 3;
        flex: 0 0 100%;
        justify-content: flex-start;
      }

      #clientInfoModal .biometrics-inline-controls #deviceSelect {
        max-width: none;
      }
    }

    /* Hide old collapsible enrollment body after moving controls to header line */
    #clientInfoModal #bioCard {
      display: none !important;
    }

    #clientInfoModal .biometrics-enroll-body {
      background: #fbfcfe;
      border-bottom: 1px solid #edf0f4;
    }

    #clientInfoModal .biometrics-enroll-inner {
      max-width: 100%;
      margin: 0;
      padding: 0.7rem 0.8rem;
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 0.45rem;
      flex-wrap: nowrap;
    }

    #clientInfoModal .biometrics-enroll-actions {
      display: flex;
      gap: 0.5rem;
      justify-content: flex-start;
      flex-wrap: nowrap;
      margin-top: 0;
      flex: 0 0 auto;
    }

    #clientInfoModal .biometrics-enroll-inner #deviceSelect {
      width: auto;
      flex: 1 1 auto;
      margin-bottom: 0 !important;
    }

    @media (max-width: 767.98px) {
      #clientInfoModal .biometrics-enroll-inner {
        flex-wrap: wrap;
      }

      #clientInfoModal .biometrics-enroll-actions,
      #clientInfoModal .biometrics-enroll-inner #deviceSelect {
        width: 100%;
      }
    }

    #clientInfoModal .biometrics-content {
      display: flex;
      flex-wrap: wrap;
      row-gap: 0.75rem;
      padding: 0.8rem;
      margin-left: -0.375rem;
      margin-right: -0.375rem;
    }

    #clientInfoModal .biometric-panel {
      border: 1px solid #edf0f4;
      border-radius: 8px;
      background: #fff;
      padding: 0.75rem;
      min-width: 0;
    }

    #clientInfoModal .biometric-panel-title {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.35rem;
      margin: 0 0 0.65rem;
      font-size: 12px;
      color: #4a6baf;
      font-weight: 700;
    }

    #clientInfoModal .biometric-face-preview {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 86px;
      position: relative;
    }

    #clientInfoModal .biometric-face-preview #previewImg {
      width: 68px;
      height: 68px;
      background: #f0f5ff;
      border-radius: 50%;
      display: block;
      object-fit: cover;
      border: 1px solid #dbe6ff;
    }

    #clientInfoModal .biometric-face-preview #previewImg.is-missing-face {
      opacity: 0;
      visibility: hidden;
    }

    #clientInfoModal .biometric-face-preview .face-missing-icon {
      display: none;
      position: absolute;
      inset: 0;
      align-items: center;
      justify-content: center;
      color: #9aa5b5;
      font-size: 1.9rem;
      pointer-events: none;
    }

    #clientInfoModal .biometric-face-preview #previewImg[src=""] + .face-missing-icon {
      display: inline-flex;
    }

    #clientInfoModal .biometric-face-preview #previewImg.is-missing-face + .face-missing-icon {
      display: inline-flex;
    }

    #clientInfoModal .biometric-fingerprint-table {
      font-size: 10px;
      margin-bottom: 0;
    }

    #clientInfoModal .biometric-fingerprint-table td {
      padding: 0.35rem 0.25rem !important;
      vertical-align: middle;
      white-space: nowrap;
    }

    #clientInfoModal .biometric-fingerprint-table i {
      color: #5f6f89;
      margin: 0.2rem 0;
    }
    #clientInfoModal .biometric-fingerprint-table .fp-icon-line {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      justify-content: center;
    }
    #clientInfoModal .biometric-fingerprint-table .fingerprint-mark {
      font-size: 0.95rem;
      line-height: 1;
    }
    #clientInfoModal .biometric-fingerprint-table .fingerprint-mark.is-registered {
      color: #198754 !important;
    }
    #clientInfoModal .biometric-fingerprint-table .fingerprint-mark.is-missing {
      color: #dc3545 !important;
    }
    #clientInfoModal .biometric-fingerprint-table .fingerprint-status {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 1rem;
      height: 1rem;
      border-radius: 50%;
      font-size: 0.75rem;
      line-height: 1;
    }

    /* Biometrics card mobile stack */
    
    /* Extra small buttons */
    .btn-xs {
        padding: 2px 6px;      /* very small padding */
        font-size: 10px;       /* smaller font */
        line-height: 1.2;      /* tighter text */
        border-radius: 3px;    /* smaller rounded corners */
    }

    /* Override tiny btn-xs style for biometrics action buttons */
    #clientInfoModal #btn-get-face-id.btn-xs,
    #clientInfoModal #btn-get-fingerprint.btn-xs {
      padding: 0.375rem 0.75rem !important;
      font-size: 0.95rem !important;
      line-height: 1.5 !important;
      border-radius: 0.25rem !important;
    }

    /* Backdrop click feedback for static modals */
    .modal-dialog.shake {
      animation: modalShake 0.35s ease;
    }

    @keyframes modalShake {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-8px); }
      40%, 80% { transform: translateX(8px); }
    }

    /* Status badges (same visual style as service module) */
    .status-badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
      line-height: 1.2;
      color: #fff;
      white-space: nowrap;
    }

    .status-active { background: #28c76f; }
    .status-inactive { background: #ea5455; }
    .status-pending { background: #f2994a; }
    .status-draft { background: #6c757d; }
    .status-verified { background: #0d6efd; }
    .status-submitted { background: #20c997; }
    .status-void { background: #dc3545; }
    .status-return { background: #343a40; }
    .status-confirmed { background: #198754; }
    .status-cancelled,
    .status-canceled { background: #6c757d; }
    .status-expired { background: #fd7e14; }

    /* Consent action confirmation (Swal) - match reference layout */
    .consent-confirm-popup {
      display: flex !important;
      flex-direction: column !important;
      background: #ffffff !important;
      border-radius: 6px !important;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24) !important;
      width: 500px !important;
      max-width: calc(100vw - 2rem) !important;
      padding-top: 0.9rem !important;
      padding-bottom: 1rem !important;
      font-size: 16px !important;
    }

    .consent-confirm-title {
      display: flex !important;
      justify-content: center !important;
      color: #4a525e !important;
      font-weight: 550 !important;
      letter-spacing: 0.1px !important;
      font-size: 2rem !important;
      margin: 0.2rem 0 0.45rem !important;
    }

    .consent-confirm-html {
      color: #475260 !important;
      font-size: 1.45rem !important;
      line-height: 1.3 !important;
      max-width: 92% !important;
      margin: 0 auto !important;
      text-align: center !important;
    }

    .consent-confirm-popup .swal2-icon.swal2-question {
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

    .consent-confirm-popup .swal2-icon.swal2-question .swal2-icon-content {
      font-size: 45px !important;
      font-weight: 300 !important;
      line-height: 1 !important;
      transform: translateY(-1px) !important;
    }

    .consent-confirm-confirm {
      background: #1ba7cd !important;
      color: #fff !important;
      border-radius: 5px !important;
      min-width: 110px !important;
      height: 38px !important;
      padding: 0.4rem 0.95rem !important;
      box-shadow: none !important;
    }

    .consent-confirm-cancel {
      background: #c44545 !important;
      color: #fff !important;
      border-radius: 5px !important;
      min-width: 110px !important;
      height: 38px !important;
      padding: 0.4rem 0.95rem !important;
      box-shadow: none !important;
    }

    .consent-confirm-close {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      color: #b6bcc4 !important;
      font-size: 1.9rem !important;
      right: 0.55rem !important;
      top: 0.35rem !important;
    }

    .consent-confirm-popup .swal2-html-container {
      display: block !important;
    }

    .swal2-container.swal2-backdrop-show.consent-confirm-container {
      background: rgba(58, 64, 71, 0.55) !important;
      z-index: 200000 !important;
    }

    .swal2-container.swal-image-container {
      z-index: 21050 !important;
    }

    .consent-confirm-popup .swal2-actions {
      display: flex !important;
      justify-content: center !important;
      align-items: center !important;
      gap: 0.5rem !important;
      margin-top: 0.75rem !important;
    }

    /* Fallback when Swal renders Bootstrap button classes instead of customClass names */
    .swal2-container .swal2-actions .swal2-confirm.btn.btn-info,
    .swal2-container .swal2-actions .swal2-cancel.btn.btn-danger {
      min-width: 110px !important;
      height: 38px !important;
      padding: 0.4rem 0.95rem !important;
      border-radius: 5px !important;
    }

    /* Prevent collapsed header flash on first DataTable paint */
    #clients-table {
      width: 100% !important;
    }

    #clients-table.dt-preload-hidden {
      visibility: hidden;
    }

    /* Match services table container/border look */
    #responsive-datatable,
    #responsive-datatable .card,
    #responsive-datatable .card-body,
    #clients-table_wrapper {
      margin: 0 !important;
      padding: 0.1rem !important;
    }

    #clients-table.table-bordered,
    #clients-table.table-bordered thead th,
    #clients-table.table-bordered tbody td {
      border-color: #ebe9f1 !important;
    }

    /* Match services table spacing: remove gap between search and table */
    #clients-table_wrapper .row.mb-2,
    #clients-table_wrapper .row.mb-2.align-items-center {
      margin-bottom: 0.25rem !important;
      margin-top: 0.1rem !important;
    }

    #clients-table_wrapper .custom-search,
    #clients-table_wrapper .dataTables_filter,
    #clients-table_wrapper .dataTables_filter label,
    #clients-table_wrapper .dataTables_filter input {
      margin: 0 !important;
      padding: 0 !important;
    }

    /* Keep a bit of left breathing space for search, like services */
    #clients-table_wrapper .custom-search {
      padding-left: 1rem !important;
      padding-right: 1rem !important;
      box-sizing: border-box !important;
      margin-bottom: 0.25rem !important;
       margin-top: 0.1rem !important;
    }

    /* Inline filters beside clients search */
    #clients-table_wrapper .client-inline-filters {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-top: 0 !important;
      flex-wrap: wrap;
      width: 100%;
    }

    #clients-table_wrapper .client-inline-filters .client-filter-item {
      min-width: 0;
      padding-left: 0.25rem;
      padding-right: 0.25rem;
    }

    /* Desktop: remove trailing empty area by distributing all 6 filters evenly */
    @media (min-width: 1200px) {
      #clients-table_wrapper .client-inline-filters {
        display: grid !important;
        grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
        gap: 0.5rem !important;
        width: 100% !important;
      }

      #clients-table_wrapper .client-inline-filters .client-filter-item {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
      }
    }

    #clients-table_wrapper .client-inline-filters .form-control,
    #clients-table_wrapper .client-inline-filters .form-select {
      height: 38px !important;
      min-height: 38px !important;
      font-size: 0.95rem;
      padding: 0.35rem 0.75rem;
      border: 1px solid #b7bfcc !important;
      border-radius: 0.35rem !important;
      background: #fff !important;
      color: #3b4253 !important;
      box-shadow: none !important;
      width: 100% !important;
    }

    /* Make filter inputs and placeholders easy to read */
    #clients-table_wrapper .client-inline-filters .client-filter-age {
      color: #3b4253 !important;
      font-weight: 500;
      text-rendering: geometricPrecision;
      -webkit-font-smoothing: antialiased;
    }

    #clients-table_wrapper .client-inline-filters .client-filter-age::placeholder {
      color: #3b4253 !important;
      opacity: 1 !important;
      font-weight: 500;
    }

    #clients-table_wrapper #filterAgeMax.client-filter-age {
      border-right: 1px solid #b7bfcc !important;
      box-sizing: border-box !important;
    }

    /* Client filter select2 UX: fixed caption + count + left/right bulk actions + checkmarks */
    #clients-table_wrapper .client-filter-item .select2-container { width: 100% !important; }
    #clients-table_wrapper .client-filter-item .select2-selection--multiple {
      min-height: 38px !important;
      height: 38px !important;
      border: 1px solid #b7bfcc !important;
      border-radius: 0.35rem !important;
      display: flex !important;
      align-items: center !important;
      padding: 0 0.65rem !important;
      overflow: hidden !important;
      position: relative !important;
    }
    /* Force visible dropdown arrow for filter selects */
    #clients-table_wrapper .client-filter-item .select2-selection--multiple::after {
      content: "";
      position: absolute;
      right: 0.62rem;
      top: 50%;
      width: 0.42rem;
      height: 0.42rem;
      transform: translateY(-62%) rotate(45deg);
      border-right: 2px solid #6e7686;
      border-bottom: 2px solid #6e7686;
      pointer-events: none;
      opacity: 1;
      z-index: 2;
    }
    #clients-table_wrapper .client-filter-item .select2-container--open .select2-selection--multiple,
    #clients-table_wrapper .client-filter-item .select2-selection--multiple:focus,
    #clients-table_wrapper .client-filter-item .select2-selection--multiple:active {
      border-color: #b7bfcc !important;
      box-shadow: none !important;
      outline: none !important;
    }
    #clients-table_wrapper .client-filter-item .select2-selection--multiple::before {
      content: attr(data-caption);
      position: absolute;
      left: 0.65rem;
      right: 1.5rem;
      top: 50%;
      transform: translateY(-50%);
      color: #3b4253;
      font-weight: 500;
      opacity: 1;
      text-rendering: geometricPrecision;
      -webkit-font-smoothing: antialiased;
      font-size: 0.95rem;
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      pointer-events: none;
    }
    #clients-table_wrapper .client-filter-item .select2-selection__rendered {
      display: block !important;
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      color: transparent !important;
      font-size: 0.95rem !important;
      line-height: 1.2 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
    #clients-table_wrapper .client-filter-item .select2-selection__choice { display: none !important; }
    #clients-table_wrapper .client-filter-item .select2-selection__clear { display: none !important; }
    #clients-table_wrapper .client-filter-item .select2-search--inline { display: none !important; }

    @media (max-width: 768px) {
      #clients-table_wrapper,
      #clients-table_wrapper > .row,
      #clients-table_wrapper .custom-search,
      #clients-table_wrapper .client-inline-filters,
      #clients-table_wrapper .client-filter-item,
      #clients-table_wrapper .bootstrap-select {
        overflow: visible !important;
      }

      #clients-table_wrapper .bootstrap-select .dropdown-menu {
        z-index: 3000 !important;
      }
    }

    .client-filter-bulk-actions {
      display: grid;
      grid-template-columns: 1fr 1fr;
      border-bottom: 1px solid #e6e6e6;
      margin-bottom: 0.15rem;
    }
    .client-filter-bulk-actions button {
      border: 0;
      background: #f7f7f7;
      font-size: 0.82rem;
      line-height: 1.1;
      padding: 0.45rem 0.35rem;
      color: #4f566b;
      position: relative;
      text-align: left;
      padding-right: 1.2rem;
      font-weight: 700;
    }
    .client-filter-bulk-actions button + button {
      border-left: 1px solid #e6e6e6;
    }
    .client-filter-bulk-actions button:focus,
    .client-filter-bulk-actions button:active {
      outline: none !important;
      box-shadow: none !important;
      background: #f7f7f7 !important;
    }
    .client-filter-bulk-actions button.is-active::after {
      content: none !important;
    }
    .client-filter-option {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
    }
    .client-filter-option .tick {
      color: #111827;
      font-size: 1.20rem;
      font-weight: 900;
      line-height: 1;
      text-rendering: geometricPrecision;
      -webkit-font-smoothing: antialiased;
      text-shadow: 0 0 0 #111827;
      visibility: hidden;
    }

    .client-filter-dropdown .select2-results__option.is-selected .client-filter-option .tick,
    .client-filter-dropdown .select2-results__option[aria-selected="true"] .client-filter-option .tick {
          visibility: visible !important;
      } 
    #clients-table_wrapper .select2-results__option--selected,
    #clients-table_wrapper .select2-results__option--highlighted[aria-selected="true"] {
      background-color: #fff !important;
      color: #3b4253 !important;
    }
    #clients-table_wrapper .select2-results__option--highlighted[aria-selected="false"] {
      background-color: #fff !important;
      color: #3b4253 !important;
    }
    #clients-table_wrapper .select2-search--dropdown {
      display: block !important;
      padding: 0.35rem !important;
    }
    #clients-table_wrapper .select2-search--dropdown .select2-search__field {
      border: 1px solid #b7bfcc !important;
      border-radius: 0.25rem !important;
      height: 38px !important;
      min-height: 38px !important;
      padding: 0.35rem 0.6rem !important;
      font-size: 0.9rem !important;
      outline: none !important;
      box-shadow: none !important;
    }
    #clients-table_wrapper .client-filter-custom-search-wrap {
      padding: 0.35rem !important;
      border-bottom: 1px solid #e9ecef;
      background: #fff;
    }
    #clients-table_wrapper .client-filter-custom-search {
      width: 100%;
      border: 1px solid #b7bfcc !important;
      border-radius: 0.25rem !important;
      height: 38px !important;
      min-height: 38px !important;
      padding: 0.35rem 0.6rem !important;
      font-size: 0.9rem !important;
      outline: none !important;
      box-shadow: none !important;
    }
    #clients-table_wrapper .client-filter-custom-search:focus,
    #clients-table_wrapper .select2-search--dropdown .select2-search__field:focus {
      border-color: #b7bfcc !important;
      outline: none !important;
      box-shadow: none !important;
    }

    /* Select2 dropdown is appended outside wrapper; enforce styles via dropdown class */
    .client-filter-dropdown .select2-results__option--selected {
      background-color: #eef2f7 !important;
      color: #2f3747 !important;
    }
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="false"],
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="true"] {
      background-color: #f7f9fc !important;
      color: #2f3747 !important;
    }
    .client-filter-dropdown .select2-search--dropdown {
      display: block !important;
      padding: 0.35rem !important;
    }
    .client-filter-dropdown .select2-search__field {
      border: 1px solid #b7bfcc !important;
      border-radius: 0.25rem !important;
      height: 38px !important;
      min-height: 38px !important;
      padding: 0.35rem 0.6rem !important;
      font-size: 0.9rem !important;
      outline: none !important;
      box-shadow: none !important;
    }
    .client-filter-dropdown .select2-search__field:focus {
      border-color: #b7bfcc !important;
      box-shadow: none !important;
      outline: none !important;
    }
    /* Custom search bar inside filter dropdown (match reference UI) */
    .client-filter-dropdown .client-filter-custom-search-wrap {
      padding: 0.35rem 0.45rem 0.25rem !important;
      border-bottom: 1px solid #e6e6e6 !important;
      background: #fff !important;
    }
    .client-filter-dropdown .client-filter-custom-search {
      width: 96% !important;
      margin: 0 auto !important;
      display: block !important;
      border: 1px solid #6c63ff !important;
      border-radius: 0.3rem !important;
      height: 34px !important;
      min-height: 34px !important;
      padding: 0.3rem 0.55rem !important;
      font-size: 0.88rem !important;
      color: #4a4a4a !important;
      background: #fff !important;
      outline: none !important;
      box-shadow: none !important;
      -webkit-appearance: none !important;
    }
    .client-filter-dropdown .client-filter-custom-search:focus,
    .client-filter-dropdown .client-filter-custom-search:active,
    .client-filter-dropdown .client-filter-custom-search:focus-visible {
      border-color: #6c63ff !important;
      outline: 0 !important;
      box-shadow: none !important;
    }
    .client-filter-dropdown .select2-results__option {
      padding: 0.45rem 0.75rem !important;
      font-size: 1rem !important;
      line-height: 1.2 !important;
    }
    .client-filter-dropdown .client-filter-option .tick {
      color: #1f2937;
      font-size: 1.15rem;
      font-weight: 700;
      line-height: 1;
      display: inline-block;
      width: 1rem;
      text-align: center;
      visibility: hidden;
    }
    .client-filter-dropdown .select2-results__option.is-selected .client-filter-option .tick {
      visibility: visible !important;
    }
    .client-filter-dropdown .select2-results__option[aria-selected="true"] .client-filter-option .tick,
    .client-filter-dropdown .select2-results__option--selected .client-filter-option .tick {
      visibility: visible;
    }
    .client-filter-dropdown .select2-results__option[aria-selected="false"] .client-filter-option .tick {
      visibility: hidden;
    }
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected],
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="false"],
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="true"],
    .client-filter-dropdown .select2-results__option--selected {
      background-color: #f7f9fc !important;
      color: #2f3747 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
      background-color: #f7f9fc !important;
      color: #2f3747 !important;
    }
    /* Final force: no purple on filter options (hover/highlight/selected) */
    .client-filter-dropdown .select2-results__option,
    .client-filter-dropdown .select2-results__option[aria-selected="false"] {
      background-color: #fff !important;
      color: #2f3747 !important;
    }
    .client-filter-dropdown .select2-results__option:hover,
    .client-filter-dropdown .select2-results__option--highlighted,
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="false"],
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="true"] {
      background-color: #f7f9fc !important;
      color: #2f3747 !important;
    }
    .client-filter-dropdown .select2-results__option[aria-selected="true"],
    .client-filter-dropdown .select2-results__option--selected {
      background-color: #eef2f7 !important;
      color: #2f3747 !important;
    }

    /* General Select2 option states (exclude client filter dropdown) */
    /* Keep default select2 border color (remove forced purple highlight) */
    .select2-container--default .select2-selection--single {
      border-color: #d8d6de !important;
    }

    /* Non-filter Select2 dropdowns: match modal reference (lavender hover, purple selected) */
    .select2-container--open .select2-dropdown:not(.client-filter-dropdown) .select2-results__option {
      color: #4b5563 !important;
      background-color: #fff !important;
    }

    .select2-container--open .select2-dropdown:not(.client-filter-dropdown) .select2-results__option--highlighted[aria-selected],
    .select2-container--open .select2-dropdown:not(.client-filter-dropdown) .select2-results__option:hover {
      background-color: #d8d5ee !important;
      color: #5a55e6 !important;
    }

    .select2-container--open .select2-dropdown:not(.client-filter-dropdown) .select2-results__option[aria-selected="true"],
    .select2-container--open .select2-dropdown:not(.client-filter-dropdown) .select2-results__option--selected {
      background-color: #5a55c9 !important;
      color: #ffffff !important;
      font-weight: 500 !important;
    }

    /* Keep selected item purple even when highlighted */
    .select2-container--open .select2-dropdown:not(.client-filter-dropdown) .select2-results__option--highlighted[aria-selected="true"] {
      background-color: #5a55c9 !important;
      color: #ffffff !important;
    }

    /* Wellness modal only: suppress just the initial auto-focus highlight */
    .wellness-modal-dropdown.no-auto-highlight-service .select2-results__option--highlighted[aria-selected],
    .wellness-modal-dropdown.no-auto-highlight-service .select2-results__option--highlighted[aria-selected="false"],
    .wellness-modal-dropdown.no-auto-highlight-service .select2-results__option--highlighted[aria-selected="true"] {
      background-color: #fff !important;
      color: #4b5563 !important;
      font-weight: 400 !important;
    }

    /* Prevent visible first-frame flash while auto-highlight is being stripped */
    .wellness-modal-dropdown.no-auto-highlight-paint .select2-results {
      visibility: hidden !important;
    }

    #clients-table_wrapper .row.mb-2 + .row {
      margin-top: 0 !important;
    }

    /* Keep left/right space for table area */
    #clients-table_wrapper .row.mb-2 + .row,
    #clients-table_wrapper .dataTables_scroll,
    #clients-table_wrapper .dataTables_scrollHead,
    #clients-table_wrapper .dataTables_scrollBody {
      padding-left: 0rem !important;
      padding-right: 0rem !important;
      box-sizing: border-box;
    }

   

    /* Edit Client header (desktop default) */
    #clientaddmoal #info_add_client .edit-client-mobile-sep {
      display: none;
    }

    #clientaddmoal #info_add_client .edit-client-status-break {
      display: block;
    }

    /* Client Info + Consent headers (desktop default) */
    #clientInfoModal #patientStatusLabel .header-mobile-sep,
    #concet_form_modal #concent_code_status .header-mobile-sep {
      display: none;
    }

    #clientInfoModal #patientStatusLabel .header-status-break,
    #concet_form_modal #concent_code_status .header-status-break {
      display: block;
    }

    @media (max-width: 767.98px) {
      #concet_form_modal #concent_code_status {
        margin-right: 1.5rem !important; /* mr-2 */
      }
    }
/* MAIN LAYOUT */
.client-info-wrapper{
    display:flex;
    gap:15px;
    align-items:flex-start;
}

/* ClientInfo modal: vertically center profile image with table content */
#clientInfoModal .client-info-wrapper{
    align-items: center !important;
}

/* Force profile block to align with info table center in Client Info card */
#clientInfoModal .client-info-wrapper .profile-section.client-profile-wrap {
    align-self: center !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

#clientInfoModal .client-info-wrapper .client-core-meta {
    margin-top: 0 !important;
}

/* Neutralize global profile padding/margins inside clientInfoModal so image is truly centered */
#clientInfoModal .client-info-wrapper .profile-section.client-profile-wrap{
    padding: 0 !important;
    margin-top: 1rem !important; /* allow visible top spacing (mt-4-like effect) */
    margin-bottom: 0 !important;
    align-self: center !important;
}

/* PROFILE SIDE */
.profile-section{
    width:100px;
    min-width:10px;
    position:relative;
}

/* TABLE SIDE */
.client-core-meta{
    flex:1;
    overflow:auto;
}

/* IMAGE */
.client-photo{
    width:140px;
    height:140px;
    object-fit:cover;
    border-radius:50%;
}

/* Exact size for Client Info profile image */
#clientInfoModal #clientPicture {
    width: 118px !important;
    height: 118px !important;
}

/* Client Info loyalty badge: reduce one step with image */
#clientInfoModal #client_loyalty.client-loyalty-badge {
    padding: 3px 12px !important;
    font-size: 10px !important;
    bottom: -8px !important;
}

    /* Client list table/filter mobile spacing */
    
/* Consolidated responsive rules - (min-width: 300px) and (max-width: 768px) */
@media (min-width: 300px) and (max-width: 768px) {
  
  /* Client list table/filter mobile spacing */
        /* Remove remaining outer/table gaps */
        #responsive-datatable .card-datatable.table-responsive.p-1,
        #responsive-datatable #spa .card-datatable.table-responsive {
          padding: 0 !important;
          margin: 0 !important;
        }

        #clients-table_wrapper {
          margin: 0 !important;
          padding: 0 !important;
        }

        /* Tighten top controls spacing */
        #clients-table_wrapper .row.mb-2 {
          margin: 0 !important;
        }

        #clients-table_wrapper .row.mb-2.align-items-center {
          margin-bottom: 0 !important;
        }

        #clients-table_wrapper .custom-search {
          padding-top: 0 !important;
          padding-bottom: 0 !important;
          margin-top: 0 !important;
          margin-bottom: 0 !important;
        }

        #clients-table_wrapper .client-inline-filters {
          gap: 0.35rem;
        }

        #clients-table_wrapper .client-inline-filters #customSearchBox,
        #clients-table_wrapper .client-inline-filters .client-filter-select,
        #clients-table_wrapper .client-inline-filters .client-filter-age {
          width: 100%;
          min-width: 0;
        }

        #clients-table_wrapper .custom-search .form-control {
          margin-top: 0 !important;
          margin-bottom: 0 !important;
        }

        #clients-table_wrapper .dataTables_filter,
        #clients-table_wrapper .dataTables_filter label {
          margin: 0 !important;
          padding: 0 !important;
        }

        /* Clients filter bar: enforce equal widths + spacing before table cards */
        #clients-table_wrapper .custom-search {
          margin-bottom: 0.6rem !important;
          padding-bottom: 0 !important;
        }

        #clients-table_wrapper .client-inline-filters {
          display: grid !important;
          grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
          gap: 0.42rem !important;
          width: 100% !important;
          margin: 0 !important;
        }

        #clients-table_wrapper .client-inline-filters > * {
          width: auto !important;
          min-width: 0 !important;
          max-width: 100% !important;
          box-sizing: border-box !important;
        }

        /* Bottom gap between filter area and table/card list */
        #clients-table_wrapper .row.mb-2 + .row {
          margin-top: 0.35rem !important;
        }

        /* Compact mobile table cell spacing */
        #clients-table.mobile-dt thead th,
        #clients-table.mobile-dt tbody td {
          padding: 0.35rem 0.45rem !important;
        }

        #clients-table.mobile-dt tbody td:first-child,
        #clients-table.mobile-dt thead th:first-child {
          padding-left: 0.25rem !important;
          padding-right: 0.25rem !important;
        }

        .mobile-dt tbody td[data-title='Client'] > div {
          display: inline-flex;
          align-items: center;
          gap: 0.35rem;
          flex-wrap: wrap;
        }

        .mobile-dt tbody td[data-title='Client'] br {
          display: none;
        }

        .mobile-dt tbody td[data-title='Client'] small,
        .mobile-dt tbody td[data-title='Client'] strong {
          display: inline !important;
          margin: 0 !important;
        }

        .mobile-dt tbody td[data-title='Status'] .status-badge {
          font-size: 10px;
          padding: 2px 8px;
        }

        /* Edit Client header: compact service-like format only on mobile */
        #clientaddmoal #info_add_client .edit-client-mobile-sep {
          display: inline;
        }

        #clientaddmoal #info_add_client .edit-client-status-break {
          display: none;
        }

        #clientaddmoal #info_add_client .edit-client-id-label,
        #clientaddmoal #info_add_client .edit-client-status-label {
          display: none;
        }

        #clientInfoModal #patientStatusLabel .header-mobile-sep,
        #concet_form_modal #concent_code_status .header-mobile-sep {
          display: inline;
        }

        #clientInfoModal #patientStatusLabel .header-status-break,
        #concet_form_modal #concent_code_status .header-status-break {
          display: none;
        }

        #clientInfoModal #patientStatusLabel .header-id-label,
        #clientInfoModal #patientStatusLabel .header-status-label,
        #concet_form_modal #concent_code_status .header-id-label,
        #concet_form_modal #concent_code_status .header-status-label {
          display: none;
        }

  /* Consent table and modal - mobile layout */
        /* Consent table: enable horizontal scrolling on small screens */
        #clientInfoModal #concent_info_wrapper,
        #clientInfoModal #concent_info_wrapper .dataTables_scroll,
        #clientInfoModal #concent_info_wrapper .dataTables_scrollBody {
          overflow-x: auto !important;
          -webkit-overflow-scrolling: touch;
        }

        #clientInfoModal #concent_info {
          min-width: 980px !important;
        }

        /* Center Wellness / Invoice / Consent Forms tabs */
        #clientInfoModal .client-wellness-toolbar {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
        }



        #clientInfoModal #clientServiceTabs {
          width: 100%;
          display: flex !important;
          justify-content: center !important;
          flex-wrap: wrap;
          margin: 0 auto !important;
        }

        #clientInfoModal #clientServiceTabs .nav-item {
          float: none;
        }

        #clientInfoModal .client-add-wellness-btn {
          order: 2;
          margin-left: auto !important;
          margin-top: 0.4rem !important;
          align-self: center !important;
        }

        /* Keep search and consent button aligned in one row */
        #clientInfoModal #concent_info_wrapper .consent-filter-row {
          flex-wrap: nowrap !important;
          align-items: center !important;
        }

        #clientInfoModal #concent_info_wrapper .consent-filter-wrap {
          padding-right: 0.35rem !important;
        }

        #clientInfoModal #concent_info_wrapper .consent-btn-wrap {
          padding-left: 0.35rem !important;
        }

        #clientInfoModal #concent_info_wrapper .consent-btn-wrap .custom-consent-btn,
        #clientInfoModal #concent_info_wrapper .consent-btn-wrap .dt-button.custom-consent-btn {
          padding: 0.25rem 0.5rem !important;
          font-size: 0.8125rem !important;
          line-height: 1.2 !important;
        }

        #clientInfoModal div.dt-button-collection,
        body > div.dt-button-collection {
          left: 8px !important;
          right: 8px !important;
          width: auto !important;
          min-width: 0 !important;
          max-width: calc(100vw - 16px) !important;
        }

        /* Client info modal layout rules are grouped in final mobile override */

        /* Open consent form modal in fullscreen */
        #concet_form_modal .modal-dialog {
          position: fixed !important;
          inset: 0 !important;
          width: 100vw !important;
          min-width: 100vw !important;
          max-width: 100vw !important;
          height: 100vh !important;
          margin: 0 !important;
          right: 0 !important;
          top: 0 !important;
          bottom: 0 !important;
        }

        #concet_form_modal .modal-content {
          width: 100% !important;
          height: 100vh !important;
          min-height: 100vh !important;
          border-radius: 0 !important;
        }

        #concet_form_modal .modal-body {
          height: calc(100vh - 120px) !important;
          overflow-y: auto !important;
          overflow-x: hidden !important;
        }

}

    /* ClientInfoModal header format on all media:
       Client ID: XXXX, Client Status: YYYY */
    #clientaddmoal #info_add_client .edit-client-mobile-sep {
      display: inline !important;
    }

    #clientaddmoal #info_add_client .edit-client-status-break {
      display: none !important;
    }

    #clientaddmoal #info_add_client .edit-client-id-label,
    #clientaddmoal #info_add_client .edit-client-status-label {
      display: none !important;
    }

    /* Edit Client header: keep id/status pinned to the right near close button */
    #clientaddmoal .modal-header .row {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-end !important;
      margin-left: auto !important;
      width: auto !important;
      flex: 0 0 auto !important;
      text-align: right !important;
      padding-right: 2.1rem !important; /* reserve room for close icon */
    }

    #clientaddmoal #info_add_client {
      margin-left: auto !important;
      margin-right: 0 !important;
      text-align: right !important;
      white-space: nowrap !important;
    }

    #clientInfoModal #patientStatusLabel .header-id-label,
    #clientInfoModal #patientStatusLabel .header-status-label {
      display: none !important;
    }

    #clientInfoModal #patientStatusLabel .header-mobile-sep {
      display: inline !important;
    }

    #clientInfoModal #patientStatusLabel .header-status-break {
      display: none !important;
    }

    /* Ensure Client Information modal close button is always visible */
    #clientInfoModal .modal-content {
      position: relative;
    }

    #clientInfoModal .modal-header {
      position: relative;
      padding-right: 3rem !important;
      overflow: visible !important;
    }

    #clientInfoModal .modal-header .row {
      margin-right: 0 !important;
      min-width: 0 !important;
      padding-right: 0 !important;
    }

    #clientInfoModal .modal-header .close {
      position: absolute !important;
      top: 0.45rem !important;
      right: 0.55rem !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 2rem !important;
      height: 2rem !important;
      margin: 0 !important;
      padding: 0 !important;
      opacity: 1 !important;
      visibility: visible !important;
      z-index: 1205 !important;
      background: #fff !important;
      color: #111 !important;
      border-radius: 0.25rem !important;
      text-shadow: none !important;
      pointer-events: auto !important;
    }

    #clientInfoModal .modal-header .close span {
      display: inline-block !important;
      font-size: 1.35rem !important;
      line-height: 1 !important;
      color: #111 !important;
    }

    /* ===================== CLIENT_DETAILS_RESPONSIVE_V2 (START) ===================== */
    #clientDetailsCollapse.client-details-responsive-v2 .client-details-layout {
      display: flex;
      gap: 0.75rem;
      align-items: stretch;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
      width: 400px;
      min-width: 300px;
      border-right: 1px solid #dee2e6;
      padding-top: 50px;
      display: flex;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-profile-wrap {
      flex-shrink: 0;
      margin-right: 15px;
      position: relative;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-core-meta {
      flex-grow: 2;
      text-align: left;
      font-size: 0.9em;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-tabs-panel {
      flex: 1 1 auto;
      min-width: 0;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-actions-panel {
      width: 250px;
      min-width: 230px;
      margin-left: 0.25rem;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-basic-info-row {
      display: flex;
      flex-wrap: nowrap;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-left {
      flex: 0.3;
      padding: 15px 15px 0 15px;
      border-right: 1px solid #dee2e6;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-middle {
      flex: 0.4;
      padding: 10px 10px 0 10px;
      border-right: 1px solid #dee2e6;
    }

    #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-right {
      flex: 0.4;
      padding: 10px 10px 0 10px;
    }
    
    /* PROFILE WRAP */
    .profile-section{
        position:relative;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:25px 0;
    }
    .profile-section{
        padding-top:0 !important;
        margin-top:0 !important;
        line-height:0;
    }

    .client-profile-wrap{
        padding-top:0 !important;
        margin-top:0 !important;
    }

    .client-photo{
        margin-top:0 !important;
    }
    /* IMAGE */
    .client-photo{
        width:120px;
        height:120px;
        border-radius:50%;
        object-fit:cover;

      
  
        background:#fff;

        display:block;
        margin:auto;
    }

    /* LOYALTY BADGE */
    .client-loyalty-badge{
        position:absolute;
        bottom:6px;

        background:#b9772b;
        color:#fff;

        padding:4px 16px;
        border-radius:20px;

        font-size:12px;
        font-weight:600;

        box-shadow:0 4px 10px rgba(0,0,0,.15);

        z-index:2;
    }
    /* STATUS BADGE */
    .client-status-badge{
        position:absolute;
        right:-30%;
        top:35%;

        background:#dff5e8;
        color:#28a745;

        padding:4px 12px;
        border-radius:20px;

        font-size:12px;
        font-weight:600;

        box-shadow:0 4px 10px rgba(0,0,0,.12);
        z-index:3;
    }
    /* Client detail tabs - large desktop */
    @media (min-width: 1301px) {
  
      /* #clientInfoSection{
        zoom:0.80;
       }
      #clientServicesSection{
        zoom:0.80;
       } */
      #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
        width: 420px;
        min-width: 320px;
      }
      #clientServiceTabs_1{
          display:flex !important;
          flex-wrap:nowrap !important;
          width:100%;
          border-bottom:0 !important;
      }

      #clientServiceTabs_1 .nav-item{
          flex:1 1 0!important;
          min-width:0;
          margin:0!important;
      }

      #clientServiceTabs_1 .nav-link{
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px;
          padding:14px 10px;
    

          background:#f8f8f8!important;
          border:0!important;
          border-bottom:2px solid #ebe9f1!important;
          border-radius:0!important;

          color:#6e6b7b!important;
          text-decoration:none!important;

          white-space:nowrap;
          overflow:hidden;
          text-overflow:ellipsis;

          transition:.2s;
          box-shadow:none!important;
          outline:none!important;
      }

      /* REMOVE BOOTSTRAP EFFECTS */
      #clientServiceTabs_1 .nav-link:hover,
      #clientServiceTabs_1 .nav-link:focus,
      #clientServiceTabs_1 .nav-link:visited{
          text-decoration:none!important;
          box-shadow:none!important;
          outline:none!important;
      }

      /* ACTIVE */
      #clientServiceTabs_1 .nav-link.active{
          background:#fff!important;
          color:#7367f0!important;
          border-bottom:2px solid #7367f0!important;
      }

      /* HOVER ONLY INACTIVE */
      #clientServiceTabs_1 .nav-link:not(.active):hover{
          background:#7367f0!important;
          color:#fff!important;
      }

      /* ICON ON HOVER */
      #clientServiceTabs_1 .nav-link:not(.active):hover i{
          color:#fff!important;
      }

      /* KEEP ACTIVE SAME ON HOVER */
      #clientServiceTabs_1 .nav-link.active:hover{
          background:#fff!important;
          color:#7367f0!important;
      }

      /* Client well ness tab */
      #clientServiceTabs{
          display:flex!important;
          flex-wrap:nowrap!important;
          width:100%;
      }

      #clientServiceTabs .nav-item{
          flex:1 1 0!important;
          min-width:0;
          margin:0!important;
      }

      #clientServiceTabs .nav-link{
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px;
          padding:14px 10px;

          background:#f8f8f8!important;
          border:0!important;
          border-bottom:2px solid #ebe9f1!important;
          border-radius:0!important;

          color:#6e6b7b!important;
          text-decoration:none!important;

          white-space:nowrap;
          overflow:hidden;
          text-overflow:ellipsis;

          transition:.2s;
          box-shadow:none!important;
          outline:none!important;
      }
      /* KEEP ICON VISIBLE */
      #clientServiceTabs .nav-link i{
          font-size:16px !important;
      }

      /* REMOVE BOOTSTRAP EFFECTS */
      #clientServiceTabs .nav-link:hover,
      #clientServiceTabs .nav-link:focus,
      #clientServiceTabs .nav-link:visited{
          text-decoration:none!important;
          box-shadow:none!important;
          outline:none!important;
      }

      /* ACTIVE */
      #clientServiceTabs .nav-link.active{
          background:#fff!important;
          color:#7367f0!important;
          border-bottom:2px solid #7367f0!important;
      }

      /* HOVER ONLY INACTIVE */
      #clientServiceTabs .nav-link:not(.active):hover{
          background:#7367f0!important;
          color:#fff!important;
      }

      /* ICON ON HOVER */
      #clientServiceTabs .nav-link:not(.active):hover i{
          color:#fff!important;
      }

      /* KEEP ACTIVE SAME ON HOVER */
      #clientServiceTabs .nav-link.active:hover{
          background:#fff!important;
          color:#7367f0!important;
      }

    }

    /* Client detail tabs - desktop/tablet landscape */
    @media (min-width: 992px) and (max-width:1300px) {
      /* .client-list-wrapper_container {
        zoom: 0.90;
        font-size: 0.9rem !important;
      }
      #clientInfoSection{
        zoom:0.85;
       }
      #clientServicesSection{
        zoom:0.85;
       } */
      #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
        width: 420px;
        min-width: 320px;
      }

      /* Clients table fit: compact columns for 992-1300px */
      #clients-table_wrapper,
      #clients-table_wrapper .dataTables_scroll,
      #clients-table_wrapper .dataTables_scrollHead,
      #clients-table_wrapper .dataTables_scrollBody {
        width: 100% !important;
        max-width: 100% !important;
      }

      #clients-table {
        width: 100% !important;
      }

      #clients-table thead th,
      #clients-table tbody td {
        font-size: 0.83rem !important;
        padding: 0.3rem 0.35rem !important;
        white-space: nowrap !important;
      }

      #clients-table tbody td .status-badge {
        font-size: 0.72rem !important;
        padding: 2px 7px !important;
      }

      /* Desktop/tablet readability: add a bit more line spacing inside Basic Information collapse */
      #clientInfoModal #clientDetailsCollapse .client-info-table td,
      #clientInfoModal #clientDetailsCollapse #basic_info .table td,
      #clientInfoModal #clientDetailsCollapse #basic_info .table th {
        line-height: 1.35 !important;
        padding-top: 0.24rem !important;
        padding-bottom: 0.24rem !important;
      }
      #clientServiceTabs_1{
          display:flex !important;
          flex-wrap:nowrap !important;
          width:100%;
          border-bottom:0 !important;
      }

      #clientServiceTabs_1 .nav-item{
          flex:1 1 0!important;
          min-width:0;
          margin:0!important;
      }

      #clientServiceTabs_1 .nav-link{
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px;
          padding:14px 10px;
    

          background:#f8f8f8!important;
          border:0!important;
          border-bottom:2px solid #ebe9f1!important;
          border-radius:0!important;

          color:#6e6b7b!important;
          text-decoration:none!important;

          white-space:nowrap;
          overflow:hidden;
          text-overflow:ellipsis;

          transition:.2s;
          box-shadow:none!important;
          outline:none!important;
      }

      /* REMOVE BOOTSTRAP EFFECTS */
      #clientServiceTabs_1 .nav-link:hover,
      #clientServiceTabs_1 .nav-link:focus,
      #clientServiceTabs_1 .nav-link:visited{
          text-decoration:none!important;
          box-shadow:none!important;
          outline:none!important;
      }

      /* ACTIVE */
      #clientServiceTabs_1 .nav-link.active{
          background:#fff!important;
          color:#7367f0!important;
          border-bottom:2px solid #7367f0!important;
      }

      /* HOVER ONLY INACTIVE */
      #clientServiceTabs_1 .nav-link:not(.active):hover{
          background:#7367f0!important;
          color:#fff!important;
      }

      /* ICON ON HOVER */
      #clientServiceTabs_1 .nav-link:not(.active):hover i{
          color:#fff!important;
      }

      /* KEEP ACTIVE SAME ON HOVER */
      #clientServiceTabs_1 .nav-link.active:hover{
          background:#fff!important;
          color:#7367f0!important;
      }

      /* Client well ness tab */
      #clientServiceTabs{
          display:flex!important;
          flex-wrap:nowrap!important;
          width:100%;
      }

      #clientServiceTabs .nav-item{
          flex:1 1 0!important;
          min-width:0;
          margin:0!important;
      }

      #clientServiceTabs .nav-link{
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px;
          padding:14px 10px;

          background:#f8f8f8!important;
          border:0!important;
          border-bottom:2px solid #ebe9f1!important;
          border-radius:0!important;

          color:#6e6b7b!important;
          text-decoration:none!important;

          white-space:nowrap;
          overflow:hidden;
          text-overflow:ellipsis;

          transition:.2s;
          box-shadow:none!important;
          outline:none!important;
      }

      /* REMOVE BOOTSTRAP EFFECTS */
      #clientServiceTabs .nav-link:hover,
      #clientServiceTabs .nav-link:focus,
      #clientServiceTabs .nav-link:visited{
          text-decoration:none!important;
          box-shadow:none!important;
          outline:none!important;
      }

      /* ACTIVE */
      #clientServiceTabs .nav-link.active{
          background:#fff!important;
          color:#7367f0!important;
          border-bottom:2px solid #7367f0!important;
      }

      /* HOVER ONLY INACTIVE */
      #clientServiceTabs .nav-link:not(.active):hover{
          background:#7367f0!important;
          color:#fff!important;
      }

      /* ICON ON HOVER */
      #clientServiceTabs .nav-link:not(.active):hover i{
          color:#fff!important;
      }

      /* KEEP ACTIVE SAME ON HOVER */
      #clientServiceTabs .nav-link.active:hover{
          background:#fff!important;
          color:#7367f0!important;
      }
   
    }

    /* Client detail tabs - tablet */
    @media (min-width: 768px) and (max-width: 991.98px) {
      .client-list-wrapper_container {
        zoom: 0.70;
        font-size: 0.9rem !important;
      }
      #clientDetailsCollapse.client-details-responsive-v2 .client-details-layout {
        flex-wrap: wrap;
      }

      #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel,
      #clientDetailsCollapse.client-details-responsive-v2 .client-tabs-panel,
      #clientDetailsCollapse.client-details-responsive-v2 .client-actions-panel {
        width: 100% !important;
        min-width: 0 !important;
      }

      #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
        border-right: none;
        border-bottom: 1px solid #dee2e6;
        padding-top: 15px;
        padding-bottom: 15px;
      }

      #clientDetailsCollapse.client-details-responsive-v2 .client-basic-info-row {
        flex-wrap: wrap;
      }

      #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-left,
      #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-middle {
        flex: 0 0 50%;
      }

      #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-right {
        flex: 0 0 100%;
      }

      /* Tablet readability: add a bit more line spacing inside Basic Information collapse */
      #clientInfoModal #clientDetailsCollapse .client-info-table td,
      #clientInfoModal #clientDetailsCollapse #basic_info .table td,
      #clientInfoModal #clientDetailsCollapse #basic_info .table th {
        line-height: 1.35 !important;
        padding-top: 0.24rem !important;
        padding-bottom: 0.24rem !important;
      }
      #clientInfoModal .client-biometrics-card {
        min-width: 100% !important;
        width: 100% !important;
      }
      #clientInfoSection{
        zoom:0.90;
       }
      #clientServicesSection{
        zoom:0.90;
       }
      #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
        width: 420px;
        min-width: 320px;
      }

      /* Tablet: same stack style as mobile (profile top, details below) */
      #clientInfoModal .client-info-wrapper {
        flex-direction: column !important;
        align-items: center !important;
        gap: 0.7rem !important;
      }

      #clientInfoModal .client-info-wrapper .profile-section.client-profile-wrap {
        width: 124px !important;
        min-width: 124px !important;
        margin: 0 auto !important;
        padding: 0 !important;
      }

      #clientInfoModal .client-info-wrapper .profile-section.client-profile-wrap .client-photo,
      #clientInfoModal #clientPicture {
        width: 108px !important;
        height: 108px !important;
        margin: 0 auto !important;
      }

      #clientInfoModal .client-summary-panel .card-body {
        flex-direction: column !important;
        align-items: center !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta {
        width: 100% !important;
        margin: 1rem 0 0 0 !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta table {
        width: 100% !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta td {
        padding: 0.3rem 0.35rem !important;
        vertical-align: top !important;
        word-break: break-word !important;
      }

      #clientInfoModal .client-info-wrapper .client-core-meta td:first-child {
        width: 36% !important;
        white-space: nowrap !important;
      }

      #clientServiceTabs_1{
          display:flex !important;
          flex-wrap:nowrap !important;
          width:100%;
          border-bottom:0 !important;
      }

      #clientServiceTabs_1 .nav-item{
          flex:1 1 0!important;
          min-width:0;
          margin:0!important;
      }

      #clientServiceTabs_1 .nav-link{
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px;
          padding:14px 10px;
    
               font-size:0 !important;
          background:#f8f8f8!important;
          border:0!important;
          border-bottom:2px solid #ebe9f1!important;
          border-radius:0!important;

          color:#6e6b7b!important;
          text-decoration:none!important;

          white-space:nowrap;
          overflow:hidden;
          text-overflow:ellipsis;

          transition:.2s;
          box-shadow:none!important;
          outline:none!important;
      }
        /* KEEP ICON VISIBLE */
        #clientServiceTabs_1 .nav-link i{
            font-size:16px !important;
        }
      /* REMOVE BOOTSTRAP EFFECTS */
      #clientServiceTabs_1 .nav-link:hover,
      #clientServiceTabs_1 .nav-link:focus,
      #clientServiceTabs_1 .nav-link:visited{
          text-decoration:none!important;
          box-shadow:none!important;
          outline:none!important;
      }

      /* ACTIVE */
      #clientServiceTabs_1 .nav-link.active{
          background:#fff!important;
          color:#7367f0!important;
          border-bottom:2px solid #7367f0!important;
      }

      /* HOVER ONLY INACTIVE */
      #clientServiceTabs_1 .nav-link:not(.active):hover{
          background:#7367f0!important;
          color:#fff!important;
      }

      /* ICON ON HOVER */
      #clientServiceTabs_1 .nav-link:not(.active):hover i{
          color:#fff!important;
      }

      /* KEEP ACTIVE SAME ON HOVER */
      #clientServiceTabs_1 .nav-link.active:hover{
          background:#fff!important;
          color:#7367f0!important;
      }

      /* Client well ness tab */
      #clientServiceTabs{
          display:flex!important;
          flex-wrap:nowrap!important;
          width:100%;
      }

      #clientServiceTabs .nav-item{
          flex:1 1 0!important;
          min-width:0;
          margin:0!important;
      }

      #clientServiceTabs .nav-link{
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px;
          padding:14px 10px;

          background:#f8f8f8!important;
          border:0!important;
          border-bottom:2px solid #ebe9f1!important;
          border-radius:0!important;

          color:#6e6b7b!important;
          text-decoration:none!important;

          white-space:nowrap;
          overflow:hidden;
          text-overflow:ellipsis;

          transition:.2s;
          box-shadow:none!important;
          outline:none!important;
      }

      /* REMOVE BOOTSTRAP EFFECTS */
      #clientServiceTabs .nav-link:hover,
      #clientServiceTabs .nav-link:focus,
      #clientServiceTabs .nav-link:visited{
          text-decoration:none!important;
          box-shadow:none!important;
          outline:none!important;
      }

      /* ACTIVE */
      #clientServiceTabs .nav-link.active{
          background:#fff!important;
          color:#7367f0!important;
          border-bottom:2px solid #7367f0!important;
      }

      /* HOVER ONLY INACTIVE */
      #clientServiceTabs .nav-link:not(.active):hover{
          background:#7367f0!important;
          color:#fff!important;
      }

      /* ICON ON HOVER */
      #clientServiceTabs .nav-link:not(.active):hover i{
          color:#fff!important;
      }

      /* KEEP ACTIVE SAME ON HOVER */
      #clientServiceTabs .nav-link.active:hover{
          background:#fff!important;
          color:#7367f0!important;
      }      
    }

    /* Client detail tabs and summary panels - Bootstrap mobile breakpoint */
    
/* Consolidated responsive rules - (max-width: 767.98px) */
@media (max-width: 767.98px) {
   #serviceModal_clinet_info #statusdisplay_clinet_info_container {
          flex: 1 1 auto !important;
          min-width: 0 !important;
          display: flex !important;
          align-items: center !important;
          justify-content: flex-end !important;
          flex-wrap: nowrap !important;
          gap: 0.1rem !important;
          padding-right: 0rem !important; /* tighter spacing near close icon */
          overflow: hidden !important;
          white-space: nowrap !important;
        }

  /* Client detail tabs and summary panels - Bootstrap mobile breakpoint */
        /* Small-device line spacing inside Basic Information collapse */
        #clientInfoModal #clientDetailsCollapse .client-info-table td,
        #clientInfoModal #clientDetailsCollapse #basic_info .table td,
        #clientInfoModal #clientDetailsCollapse #basic_info .table th {
          line-height: 1.35 !important;
          padding-top: 0.24rem !important;
          padding-bottom: 0.24rem !important;
        }

        /* Small-device breathing space between Client Info card and tabs */
        #clientInfoModal #clientDetailsCollapse > .row > .col-xl-4 {
          margin-bottom: 0.9rem !important;
        }

        #clientInfoModal #clientDetailsCollapse > .row > .client-tabs-panel {
          margin-top: 0.35rem !important;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-details-layout {
          flex-direction: column;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel,
        #clientDetailsCollapse.client-details-responsive-v2 .client-tabs-panel,
        #clientDetailsCollapse.client-details-responsive-v2 .client-actions-panel {
          width: 100% !important;
          min-width: 0 !important;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
          border-right: none;
          border-bottom: 1px solid #dee2e6;
          padding-top: 12px;
          padding-bottom: 12px;
          flex-direction: column;
          align-items: center;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-profile-wrap {
          margin-right: 0;
          margin-bottom: 0.65rem;
          display: flex;
          flex-direction: column;
          align-items: center;
        }

        #clientDetailsCollapse.client-details-responsive-v2 #client_loyalty,
        #clientDetailsCollapse.client-details-responsive-v2 #client_active_status {
          position: static !important;
          left: auto !important;
          bottom: auto !important;
          transform: none !important;
          display: inline-block;
          margin-top: 0.35rem;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-core-meta {
          width: 100%;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-basic-info-row {
          flex-wrap: wrap;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-left,
        #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-middle,
        #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-right {
          flex: 0 0 100%;
          border-right: none;
          border-bottom: 1px solid #dee2e6;
        }

        #clientDetailsCollapse.client-details-responsive-v2 .client-basic-col-right {
          border-bottom: none;
        }

        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 {
          flex-wrap: nowrap;
          overflow-x: auto;
          overflow-y: hidden;
          white-space: nowrap;
        }
        #clientInfoSection{
          zoom:0.90;
         }
        #clientServicesSection{
          zoom:0.90;
         }
        #clientDetailsCollapse.client-details-responsive-v2 .client-summary-panel {
          width: 420px;
          min-width: 320px;
        }
        #clientServiceTabs_1{
            display:flex !important;
            flex-wrap:nowrap !important;
            width:100%;
            border-bottom:0 !important;
        }

        #clientServiceTabs_1 .nav-item{
            flex:1 1 0!important;
            min-width:0;
            margin:0!important;
        }

        #clientServiceTabs_1 .nav-link{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            padding:14px 10px;

                 font-size:0 !important;
            background:#f8f8f8!important;
            border:0!important;
            border-bottom:2px solid #ebe9f1!important;
            border-radius:0!important;

            color:#6e6b7b!important;
            text-decoration:none!important;

            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;

            transition:.2s;
            box-shadow:none!important;
            outline:none!important;
        }
          /* KEEP ICON VISIBLE */
          #clientServiceTabs_1 .nav-link i{
              font-size:16px !important;
          }
        /* REMOVE BOOTSTRAP EFFECTS */
        #clientServiceTabs_1 .nav-link:hover,
        #clientServiceTabs_1 .nav-link:focus,
        #clientServiceTabs_1 .nav-link:visited{
            text-decoration:none!important;
            box-shadow:none!important;
            outline:none!important;
        }

        /* ACTIVE */
        #clientServiceTabs_1 .nav-link.active{
            background:#fff!important;
            color:#7367f0!important;
            border-bottom:2px solid #7367f0!important;
        }

        /* HOVER ONLY INACTIVE */
        #clientServiceTabs_1 .nav-link:not(.active):hover{
            background:#7367f0!important;
            color:#fff!important;
        }

        /* ICON ON HOVER */
        #clientServiceTabs_1 .nav-link:not(.active):hover i{
            color:#fff!important;
        }

        /* KEEP ACTIVE SAME ON HOVER */
        #clientServiceTabs_1 .nav-link.active:hover{
            background:#fff!important;
            color:#7367f0!important;
        }

        /* Client well ness tab */
        #clientServiceTabs{
            display:flex!important;
            flex-wrap:nowrap!important;
            width:100%;
        }

        #clientServiceTabs .nav-item{
            flex:1 1 0!important;
            min-width:0;
            margin:0!important;
        }

        #clientServiceTabs .nav-link{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            padding:14px 10px;
            font-size:0 !important;

            background:#f8f8f8!important;
            border:0!important;
            border-bottom:2px solid #ebe9f1!important;
            border-radius:0!important;

            color:#6e6b7b!important;
            text-decoration:none!important;

            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;

            transition:.2s;
            box-shadow:none!important;
            outline:none!important;
        }
        /* KEEP ICON VISIBLE */
        #clientServiceTabs .nav-link i{
            font-size:16px !important;
        }

        /* REMOVE BOOTSTRAP EFFECTS */
        #clientServiceTabs .nav-link:hover,
        #clientServiceTabs .nav-link:focus,
        #clientServiceTabs .nav-link:visited{
            text-decoration:none!important;
            box-shadow:none!important;
            outline:none!important;
        }

        /* ACTIVE */
        #clientServiceTabs .nav-link.active{
            background:#fff!important;
            color:#7367f0!important;
            border-bottom:2px solid #7367f0!important;
        }

        /* HOVER ONLY INACTIVE */
        #clientServiceTabs .nav-link:not(.active):hover{
            background:#7367f0!important;
            color:#fff!important;
        }

        /* ICON ON HOVER */
        #clientServiceTabs .nav-link:not(.active):hover i{
            color:#fff!important;
        }

        /* KEEP ACTIVE SAME ON HOVER */
        #clientServiceTabs .nav-link.active:hover{
            background:#fff!important;
            color:#7367f0!important;
        }         

  /* Wellness and biometric section - Bootstrap mobile breakpoint */
        #clientInfoModal .client-wellness-toolbar {
          flex-wrap: wrap;
          align-items: flex-start;
        }

        #clientInfoModal .client-wellness-tabs-wrap {
          width: 100%;
          order: 1;
          justify-content: flex-start !important;
        }

        #clientInfoModal #clientServiceTabs {
          width: 100%;
          display: flex;
          flex-wrap: wrap;
        }

        #clientInfoModal #clientServiceTabs .nav-item {
          margin-bottom: 0.25rem;
        }

        #clientInfoModal .client-add-wellness-btn {
          order: 2;
          margin-left: 0 !important;
          margin-top: 0.4rem !important;
          align-self: flex-start;
        }

        /* Override desktop inline min-width in biometric card */
        #clientInfoModal .client-biometrics-card {
          min-width: 100% !important;
          width: 100% !important;
        }

        /* Small devices: show icons only for lower client service tabs */
        #clientInfoModal #clientServiceTabs .nav-link .tab-text {
          display: none !important;
        }

        #clientInfoModal #clientServiceTabs .nav-link i {
          margin-right: 0 !important;
        }

}

/* Keep lower service tab labels visible on >=768px */
@media (min-width: 768px) {
  #clientInfoModal #clientServiceTabs .nav-link .tab-text {
    display: inline !important;
  }

  #clientInfoModal #clientServiceTabs .nav-link i {
    margin-right: 6px !important;
  }
}

@media (max-width: 767.98px) {
  #clientInfoModal #clientServiceTabs_1,
  #clientInfoModal #clientServiceTabs {
    position: relative;
    margin-bottom: 0 !important;
  }

  #clientInfoModal #clientServiceTabs_1 .nav-link,
  #clientInfoModal #clientServiceTabs .nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 42px;
  }

  #clientInfoModal #clientServiceTabs_1 .nav-link .tab-text,
  #clientInfoModal #clientServiceTabs .nav-link .tab-text {
    display: none !important;
  }

  #clientInfoModal #clientServiceTabs_1 .nav-link i,
  #clientInfoModal #clientServiceTabs .nav-link i {
    margin-right: 0 !important;
    font-size: 16px !important;
  }

}

    /* Client detail tab wrapping - very small screens */
    
    /* Client detail tabs horizontal scroll - small screens */
    
/* Consolidated responsive rules - (min-width: 300px) and (max-width: 519px) */
@media (min-width: 300px) and (max-width: 519px) {
  /* Client detail tabs horizontal scroll - small screens */
        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 {
          display: flex !important;
          flex-wrap: nowrap !important;
          overflow-x: auto !important;
          overflow-y: hidden !important;
          white-space: nowrap !important;
          gap: 0.35rem;
          -webkit-overflow-scrolling: touch;
        }

        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 .nav-item {
          flex: 0 0 auto !important;
          width: auto !important;
          margin-bottom: 0 !important;
        }

        #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 .nav-link {
          width: auto !important;
          white-space: nowrap !important;
          text-align: center;
          line-height: 1.2;
          padding: 0.4rem 0.55rem;
          font-size: 0.82rem;
        }

  /* Global modal scale - small screens */
        #clientInfoModal .modal-content,
        #clientaddmoal .modal-content,
        #serviceModal .modal-content,
        #bio_info_Modal .modal-content,
        #concet_form_modal .modal-content {
          zoom: 0.95;
          font-size: 0.9rem !important;
        }

  /* Client Info modal scale reset - small screens */
        #clientInfoModal .modal-content {
          zoom: 1 !important;
          font-size: inherit !important;
        }

}
    /* ====================== CLIENT_DETAILS_RESPONSIVE_V2 (END) ====================== */

    /* ===================== WELLNESS SECTION MOBILE FIX (414px) ====================== */
    #clientInfoModal .client-wellness-toolbar {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    #clientInfoModal .client-home-layout {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      align-items: flex-start;
    }

    #clientInfoModal .client-recreation-wrap {
      flex: 1;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: flex-start;
    }

    /* Wellness cards: show two cards per row on very small screens */
    @media (max-width: 478px) {
      #clientInfoModal #recreation_div.client-recreation-wrap {
        gap: 0.5rem !important;
      }

      #clientInfoModal #recreation_div .wellness-recreation-card {
        width: calc(50% - 0.5rem) !important;
        min-width: 0 !important;
        margin: 0 !important;
      }
    }

    /* Wellness and biometric section - Bootstrap mobile breakpoint */
    
    /* Wellness and biometric section - very small screens */
        /* ====================== WELLNESS SECTION MOBILE FIX (END) ======================= */

    /* ================= CONSENT TOOLBAR + MODAL MOBILE FIXES (START) ================= */
    #clientInfoModal #consent-forms,
    #clientInfoModal #consent-forms .dataTables_wrapper,
    #clientInfoModal #concent_info_wrapper {
      overflow: visible !important;
    }

    #clientInfoModal #concent_info_wrapper .dt-buttons {
      float: none !important;
      display: flex !important;
      justify-content: flex-end !important;
      align-items: center !important;
      width: 100% !important;
      margin: 0 !important;
    }

    #clientInfoModal #concent_info_wrapper .custom-consent-btn {
      margin: 0 !important;
      white-space: nowrap;
    }

    /* Tighten top/bottom space for search + consent button row */
    #clientInfoModal #concent_info_wrapper .consent-filter-row {
      margin-top: 0.15rem !important;
      margin-bottom: 0.2rem !important;
    }

#clientInfoModal #concent_info_wrapper .consent-filter-wrap,
#clientInfoModal #concent_info_wrapper .consent-btn-wrap {
  padding-top: 0 !important;
  padding-bottom: 0 !important;
  margin-top: 0 !important;
  margin-bottom: 0.4rem !important;
}

    #clientInfoModal #concent_info_wrapper .consent-filter-wrap .dataTables_filter,
    #clientInfoModal #concent_info_wrapper .consent-filter-wrap .dataTables_filter label {
      width: auto !important;
      margin: 0 !important;
    }

    #clientInfoModal #concent_info_wrapper .consent-filter-wrap .dataTables_filter input {
      width: 220px !important;
      max-width: 100% !important;
      margin-left: 0 !important;
      margin-top: 0 !important;
      margin-bottom: 0 !important;
    }

    #clientInfoModal #concent_info_wrapper .consent-btn-wrap {
      display: flex !important;
      justify-content: flex-end !important;
      align-items: center !important;
    }

    /* Keep consent table header/body aligned while scrolling horizontally */
    #clientInfoModal #concent_info th,
    #clientInfoModal #concent_info td {
      white-space: nowrap;
    }

    #clientInfoModal div.dt-button-collection,
    body > div.dt-button-collection {
      z-index: 2055 !important;
      min-width: 12.5rem;
      border-radius: 0.375rem;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
      overflow: hidden;
      background-color: #ffffff !important;
      opacity: 1 !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      filter: none !important;
    }

    #clientInfoModal div.dt-button-collection .dropdown-item,
    body > div.dt-button-collection .dropdown-item {
      display: block;
      width: 100%;
      text-align: left;
      background-color: #ffffff !important;
      opacity: 1 !important;
    }

    /* Force DataTables collection rows to render solid (no transparency on mobile) */
    #clientInfoModal div.dt-button-collection .dt-button,
    #clientInfoModal div.dt-button-collection a.dt-button.dropdown-item,
    body > div.dt-button-collection .dt-button,
    body > div.dt-button-collection a.dt-button.dropdown-item {
      background: #ffffff !important;
      background-color: #ffffff !important;
      color: #3b4253 !important;
      opacity: 1 !important;
      filter: none !important;
      box-shadow: none !important;
      text-shadow: none !important;
    }

    /* Consent header card in consent modal */
    #concet_form_modal .consent-header-card {
      display: flex;
      flex-direction: column;
      min-width: 300px;
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: 0.5rem;
      overflow: hidden;
    }

    #concet_form_modal .consent-header-title {
      text-align: center;
      padding: 12px;
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
      font-size: 1.05rem;
      font-weight: 600;
      color: #343a40;
    }

    #concet_form_modal .consent-header-body {
      display: flex;
      flex-wrap: wrap;
    }

    #concet_form_modal .consent-header-col {
      flex: 1 1 250px;
      padding: 12px;
      border-right: 1px solid #dee2e6;
    }

    #concet_form_modal .consent-header-col:last-child {
      border-right: 0;
    }

    /* Consent summary info card */
    #concet_form_modal #information_header_concent_info .consent-summary-left {
      border-right: 1px solid rgba(34, 41, 47, 0.2);
    }

    #concet_form_modal #information_header_concent_info .consent-summary-right {
      border-right: 1px solid rgba(34, 41, 47, 0.2);
    }

    /* Consent info card: align key/value lines in vertical columns */
    #concet_form_modal #information_header_concent_info .consent-info-item {
      display: flex;
      align-items: baseline;
      gap: 0.35rem;
      line-height: 1.45;
      margin-bottom: 0.12rem;
    }

    #concet_form_modal #information_header_concent_info .consent-info-key {
      flex: 0 0 120px;
      max-width: 120px;
      color: #6e6b7b;
      white-space: nowrap;
    }

    #concet_form_modal #information_header_concent_info .consent-info-value {
      flex: 1 1 auto;
      min-width: 0;
      font-weight: 600;
      margin-left: 1rem;
      word-break: break-word;
    }

    @media (max-width: 576px) {
      #concet_form_modal #information_header_concent_info .consent-info-key {
        flex-basis: 102px;
        max-width: 102px;
      }

      /* Mobile: one line block per item (no side-by-side columns) */
      #concet_form_modal #information_header_concent_info .row > [class*="col-"] {
        flex: 0 0 100% !important;
        max-width: 100% !important;
      }

      #concet_form_modal #information_header_concent_info .consent-info-item {
        margin-bottom: 0.28rem;
      }
    }

    /* Prevent overlap specifically on Questionaire category line */
    #concet_form_modal #information_header_concent_info #categoryLabelBox .consent-info-item {
      display: block;
      line-height: 1.45;
    }

    #concet_form_modal #information_header_concent_info #categoryLabelBox .consent-info-key,
    #concet_form_modal #information_header_concent_info #categoryLabelBox .consent-info-value {
      display: inline;
      white-space: normal;
      overflow-wrap: anywhere;
      word-break: break-word;
    }

    /* md/tablet fix: avoid ultra-narrow value columns in consent summary */
    @media (min-width: 768px) and (max-width: 991.98px) {
      #concet_form_modal #information_header_concent_info .row > .col-md-4 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
      }

      #concet_form_modal #information_header_concent_info .consent-info-item {
        display: block !important;
      }

      #concet_form_modal #information_header_concent_info .consent-info-key {
        display: inline !important;
        flex: none !important;
        max-width: none !important;
      }

      #concet_form_modal #information_header_concent_info .consent-info-value {
        display: inline !important;
        margin-left: 0.35rem !important;
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: anywhere !important;
      }
    }

    /* Consent summary card - mobile borders */
    
    div.dt-button-background {
      z-index: 2054 !important;
    }

    /* Consent modal footer button alignment */
    #concet_form_modal .modal-footer {
      display: flex !important;
      align-items: center !important;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    /* #concet_form_modal #submit_conete {
      margin-right: auto !important;
    } */

    #concet_form_modal #closebutton_service {
      margin-left: auto !important;
    }

    /* Consent form content readability (small/medium devices) */
    #concet_form_modal #consent-container .consent-terms-wrapper {
      width: 100%;
      max-width: 100%;
      margin: 0;
      padding: 0;
    }

    #concet_form_modal #consent-container .consent-terms-card {
      width: 100%;
      border-radius: 0.75rem !important;
      box-shadow: 0 0.12rem 0.45rem rgba(34, 41, 47, 0.08) !important;
    }

    #concet_form_modal #consent-container .consent-terms-title {
      font-size: 1.05rem;
      line-height: 1.3;
      margin-bottom: 0.35rem !important;
    }

    #concet_form_modal #consent-container .consent-terms-help {
      font-size: 0.92rem;
      line-height: 1.4;
      color: #6b7280 !important;
      margin-bottom: 0.5rem !important;
    }

    #concet_form_modal #consent-container .consent-terms-scroll {
      max-height: 260px;
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
      background: #f8fafc;
      border: 1px solid #e5e7eb !important;
      border-radius: 0.55rem;
      padding: 0.75rem !important;
    }

    #concet_form_modal #consent-container .consent-terms-scroll h6 {
      font-size: 1rem;
      line-height: 1.35;
      color: #1f2937 !important;
      margin: 0 0 0.45rem 0 !important;
    }

    #concet_form_modal #consent-container .consent-terms-scroll ul {
      margin: 0 0 0.6rem 1rem !important;
      padding: 0 !important;
    }

    #concet_form_modal #consent-container .consent-terms-scroll li {
      color: #374151 !important;
      font-size: 0.96rem;
      line-height: 1.45;
      margin-bottom: 0.28rem;
      word-break: break-word;
      overflow-wrap: anywhere;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row {
      position: sticky;
      bottom: 0;
      z-index: 3;
      background: #fff;
      border-top: 1px solid #e5e7eb;
      margin-top: 0.55rem !important;
      padding: 0.6rem 0.2rem 0.35rem !important;
      min-height: 44px;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row .spaConsentCheck {
      width: 1.15rem;
      height: 1.15rem;
      margin-top: 0.08rem;
      flex: 0 0 auto;
      cursor: pointer;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row .form-check-label {
      line-height: 1.35;
      color: #1f2937 !important;
      cursor: pointer;
      user-select: none;
      margin-left: 0.1rem;
    }

    /* Consent checkbox rows: keep checkbox + label aligned on one line */
    #concet_form_modal #consent-container .consent-terms-consent-row.form-check,
    #concet_form_modal #consent-container #manualSignDiv.form-check {
      display: flex !important;
      align-items: center !important;
      gap: 0.45rem !important;
      padding-left: 0 !important;
      margin-left: 0 !important;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row.form-check .form-check-input,
    #concet_form_modal #consent-container #manualSignDiv.form-check .form-check-input {
      position: static !important;
      margin: 0 !important;
      flex: 0 0 auto !important;
      width: 1.05rem !important;
      height: 1.05rem !important;
      border: 1px solid #0d6efd !important;
      border-radius: 0.2rem !important;
      background-color: #fff !important;
      -webkit-appearance: none !important;
      appearance: none !important;
      opacity: 1 !important;
      background-repeat: no-repeat !important;
      background-position: center !important;
      background-size: 0.72rem 0.72rem !important;
      cursor: pointer !important;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row.form-check .form-check-input:checked,
    #concet_form_modal #consent-container #manualSignDiv.form-check .form-check-input:checked {
      background-color: #0d6efd !important;
      border-color: #0d6efd !important;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M4 10l4 4 8-8'/%3e%3c/svg%3e") !important;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row.form-check .form-check-input:focus,
    #concet_form_modal #consent-container #manualSignDiv.form-check .form-check-input:focus {
      box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.2) !important;
    }

    #concet_form_modal #consent-container .consent-terms-consent-row.form-check .form-check-label,
    #concet_form_modal #consent-container #manualSignDiv.form-check .form-check-label {
      margin: 0 !important;
      display: inline-block !important;
    }

    @media (max-width: 991.98px) {
      #concet_form_modal #consent-container .consent-terms-scroll {
        max-height: 220px;
      }
    }

    @media (max-width: 576px) {
      #concet_form_modal #consent-container .consent-terms-card {
        padding: 0.75rem !important;
      }

      #concet_form_modal #consent-container .consent-terms-title {
        font-size: 1rem;
      }

      #concet_form_modal #consent-container .consent-terms-help,
      #concet_form_modal #consent-container .consent-terms-scroll li {
        font-size: 0.93rem;
      }

      #concet_form_modal #consent-container .consent-terms-scroll {
        max-height: 190px;
        padding: 0.65rem !important;
      }

      #concet_form_modal #consent-container .consent-terms-consent-row {
        padding: 0.55rem 0.1rem 0.25rem !important;
      }
    }

    /* Consent table and modal - mobile layout */
        /* ================== CONSENT TOOLBAR + MODAL MOBILE FIXES (END) ================== */

    /* ===================== GLOBAL MODAL MOBILE COMFORT (START) ====================== */
    
    /* Global modal scale - small screens */
    
    /* Global modal scale - very small screens */
    @media (min-width: 300px) and (max-width: 430px) {
      #clientInfoModal .modal-content,
      #clientaddmoal .modal-content,
      #serviceModal .modal-content,
      #serviceModal_clinet_info .modal-content,
      #bio_info_Modal .modal-content,
      #concet_form_modal .modal-content {
        zoom: 0.92;
        font-size: 0.86rem !important;
      }

      #clientInfoModal .modal-body,
      #clientaddmoal .modal-body,
      #serviceModal .modal-body,
      #bio_info_Modal .modal-body,
      #concet_form_modal .modal-body {
        padding: 0.7rem !important;
      }
    }

    /* clientInfoModal: keep default font sizing (disable local overrides) */
    #clientInfoModal .modal-title,
    #clientInfoModal #clientServiceTabs .nav-link,
    #clientDetailsCollapse.client-details-responsive-v2 #clientServiceTabs_1 .nav-link {
      font-size: inherit !important;
    }

    /* Global sync: make clientServiceTabs behave like clientServiceTabs_1 */
    #clientInfoModal #clientServiceTabs {
      border-bottom: 0 !important;
    }

    #clientInfoModal #clientServiceTabs .nav-link {
      background: #f8f8f8 !important;
      border: 0 !important;
      border-bottom: 2px solid #ebe9f1 !important;
      color: #6e6b7b !important;
      text-decoration: none !important;
      box-shadow: none !important;
      outline: none !important;
    }

    #clientInfoModal #clientServiceTabs .nav-link:hover,
    #clientInfoModal #clientServiceTabs .nav-link:focus,
    #clientInfoModal #clientServiceTabs .nav-link:visited {
      text-decoration: none !important;
      box-shadow: none !important;
      outline: none !important;
    }

    #clientInfoModal #clientServiceTabs .nav-link.active {
      background: #fff !important;
      color: #7367f0 !important;
      border-bottom: 2px solid #7367f0 !important;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
    }

    #clientInfoModal #clientServiceTabs .nav-link:not(.active):hover {
      background: #7367f0 !important;
      color: #fff !important;
      border-bottom-color: #ebe9f1 !important;
    }

    #clientInfoModal #clientServiceTabs .nav-link.active:hover {
      background: #fff !important;
      color: #7367f0 !important;
      border-bottom: 2px solid #7367f0 !important;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
    }

    /* Client Info modal scale reset - small screens */
    
    /* Global modal scale - narrow phones */
    @media (min-width: 300px) and (max-width: 360px) {
      #clientInfoModal .modal-content,
      #clientaddmoal .modal-content,
      #serviceModal .modal-content,
      #bio_info_Modal .modal-content,
      #concet_form_modal .modal-content {
        zoom: 0.88;
        font-size: 0.82rem !important;
      }
    }

    /* Desktop reset: keep native scale */
    @media (min-width: 1200px) {
      .client-list-wrapper_container,
      #clientInfoSection,
      #clientServicesSection,
      #clientInfoModal .modal-content,
      #clientaddmoal .modal-content,
    
      #bio_info_Modal .modal-content,
      #concet_form_modal .modal-content {
        zoom: 1 !important;
      }
      
    }

    /* Hide Add Client format helper text on screens under 1200px */
    @media (max-width: 1199.98px) {
      #clientaddmoal .format-hint {
        display: none !important;
      }
    }

    /* clientInfoModal: keep footer visible on media above 768px */
    @media (min-width: 768px) {
      #clientInfoModal .modal-dialog {
        height: calc(100vh - 2rem) !important;
        min-height: calc(100vh - 2rem) !important;
        max-height: calc(100vh - 2rem) !important;
        margin-top: 1rem !important;
        margin-bottom: 1rem !important;
      }

      #clientInfoModal .modal-content {
        display: flex !important;
        flex-direction: column !important;
        height: 100% !important;
        min-height: 0 !important;
        max-height: calc(100vh - 2rem) !important;
        overflow: hidden !important;
      }

      #clientInfoModal #clientInfoForm {
        display: flex !important;
        flex-direction: column !important;
        flex: 1 1 auto !important;
        min-height: 0 !important;
        overflow: hidden !important;
      }

      #clientInfoModal .modal-header,
      #clientInfoModal .modal-footer {
        flex: 0 0 auto !important;
      }

      #clientInfoModal .modal-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 0.65rem 0.8rem !important;
      }

      #clientInfoModal .modal-header .row {
        margin-right: 0 !important;
        min-width: 0 !important;
        align-items: center !important;
      }

      #clientInfoModal .modal-body,
      #clientInfoModal #clientInfoForm .modal-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch !important;
      }

      #clientInfoModal .modal-footer {
        position: sticky !important;
        bottom: 0 !important;
        z-index: 2 !important;
        background: #fff !important;
        border-top: 1px solid #ebe9f1 !important;
      }
    }

    /* Select2 option colors: match reference screenshot */
    .select2-container--default .select2-results__option[aria-selected="true"],
    .select2-container--default .select2-results__option--selected,
    .select2-container--open .select2-dropdown .select2-results__option[aria-selected="true"],
    .select2-container--open .select2-dropdown .select2-results__option--selected,
    .client-filter-dropdown .select2-results__option[aria-selected="true"],
    .client-filter-dropdown .select2-results__option--selected {
      background-color: #5b50c8 !important;
      color: #ffffff !important;
      font-weight: 500 !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected="false"],
    .select2-container--open .select2-dropdown .select2-results__option--highlighted[aria-selected="false"],
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="false"] {
      background-color: #d8d5ee !important;
      color: #5a55e6 !important;
      font-weight: 400 !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected="true"],
    .select2-container--open .select2-dropdown .select2-results__option--highlighted[aria-selected="true"],
    .client-filter-dropdown .select2-results__option--highlighted[aria-selected="true"] {
      background-color: #5b50c8 !important;
      color: #ffffff !important;
      font-weight: 500 !important;
    }

  </style>
@endsection
@section('content')
@can('Client-View')
<section id="responsive-datatable" class="client-list-wrapper_container">
  <div class="app-content content">




    <div class="card">
      <div class="card-body">
      <div class="row align-items-center  mt-1 ml-1 mr-1">
          <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 flex-column flex-sm-row">
              <h4 class="mb-0">Clients</h4>
          </div>

          <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 d-flex justify-content-end align-items-center gap-2">
              <button type="button"
                      class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm"
                      onclick="refresh_clients_table()">
                  <i class="fas fa-sync-alt"></i>
              </button>

              @can('Client-Add')
                <button type="button"
                        class="btn btn-gradient-info btn-sm clientAddButton header-prop"
                        onclick="openAddClientModal()">
                    <i class="fas fa-plus"></i>
                    <span class="header-text">Add</span>
                </button>
              @endcan
          </div>
      </div>
                                <hr>
      
            <!-- Stats Cards - Scrollable on mobile -->
        <div class="row  ml-1 mr-1 stats-container p-0 justify-content-start align-items-center">
              <!-- Active Clients -->
              <div class="col-5 col-sm-3 col-md-2 col-lg-2 col-xl-2 stat-item">
                  <div class="media">
                      <div class="avatar bg-light-success mr-1">
                          <div class="avatar-content">
                              <i data-feather="users" class="avatar-icon"></i>
                          </div>
                      </div>
                      <div class="media-body my-auto mr-1">
                          <span class="font-weight-bolder mb-0" data-stat="client_active">{{ $client_active }}</span>
                          <p class="card-text font-small-3 mb-0">Active Clients</p>
                      </div>
                  </div>
              </div>

              <!-- Inactive Clients -->
              <div class="col-5 col-sm-3 col-md-2 col-lg-2 col-xl-2 stat-item">
                  <div class="media">
                      <div class="avatar bg-light-secondary mr-1">
                          <div class="avatar-content">
                              <i data-feather="users" class="avatar-icon"></i>
                          </div>
                      </div>
                      <div class="media-body my-auto mr-1">
                          <span class="font-weight-bolder mb-0" data-stat="client_inactive">{{ $client_inactive }}</span>
                          <p class="card-text font-small-3 mb-0">Inactive Clients</p>
                      </div>
                  </div>
              </div>

                            <!-- Module Cards (Dynamic) -->
              @foreach($modules as $module)
                  @php
                      $count = $module_stats->where('name', $module->name)->first();
                  @endphp
                  <div class="col-5 col-sm-3 col-md-2 col-lg-2 col-xl-2 stat-item">
                      <div class="media">
                          <div class="avatar bg-light-warning mr-1">
                              <div class="avatar-content">
                                  {!! $module->icon !!}
                              </div>
                          </div>
                          <div class="media-body my-auto mr-1">
                              <span class="font-weight-bolder mb-0">{{ $count->client_count ?? 0 }}</span>
                              <p class="card-text font-small-3 mb-0">{{ $module->name }} Clients</p>
                          </div>
                      </div>
                  </div>
              @endforeach


              <!-- Total Clients -->
              <div class="col-5 col-sm-3 col-md-2 col-lg-2 col-xl-2 stat-item">
                  <div class="media">
                      <div class="avatar bg-light-danger mr-1">
                          <div class="avatar-content">
                              <i data-feather="users" class="avatar-icon"></i>
                          </div>
                      </div>
                      <div class="media-body my-auto mr-1">
                          <span class="font-weight-bolder mb-0" data-stat="clients_total">{{ $clients_total }}</span>
                          <p class="card-text font-small-3 mb-0">Total Clients</p>
                      </div>
                  </div>
              </div>
          </div>

        </div>
        <hr >
        <div class="card-datatable table-responsive ">
          <table id="clients-table" class="display mobile-dt table-striped table-hover table-bordered dt-preload-hidden" style="width: 100%;">
            <thead>
              <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Client</th>
                <th>Phone Number</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Wellness</th>
                <th>Loyalty</th>
                <th>Status</th>
                <th>Action</th>
                <th>Client Id</th>
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
        </div>
   
  </div>
  </div>


</section>


<!-- Photo Capture Modal -->
<div class="modal fade" id="photoCaptureModal" tabindex="-1" role="dialog" aria-labelledby="photoCaptureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-slide-right" role="document"> <!-- Added modal-dialog-slide-right class -->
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
<div class="modal fade" id="addConcertModal" tabindex="-1" aria-labelledby="addConcertModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="addConcertModalLabel">Add Concent</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="addConcertForm">
                  <input type="hidden" id="client_id" name="client_id">
                  <div class="mb-3">
                      <label for="name" class="form-label">Name</label>
                      <input type="text" class="form-control" id="name" name="name" required>
                  </div>
                  <div class="mb-3">
                      <label for="type" class="form-label">Type</label>
                      <input type="text" class="form-control" id="type" name="type" required>
                  </div>
                  <div class="mb-3">
                      <label for="catagory" class="form-label">Category</label>
                      <input type="text" class="form-control" id="catagory" name="catagory" required>
                  </div>
                  <div class="mb-3" id="detailsContainer" style="display: none;">
                      <label for="details" class="form-label">Details</label>
                      <textarea class="form-control" id="details" name="details"></textarea>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" onclick="submitConcertForm()">Save</button>
          </div>
      </div>
  </div>
</div>

<div class="modal fade" id="clientInfoModal" tabindex="-1" aria-labelledby="clientInfoModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog  modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title form_title" id="receivinginfomodaltitle">Client Information</h4>
        <div class="row">
            {{-- <div style="text-align: right;" id="client_id_info"></div> --}}

            <div id="patientStatusLabel" class="pt-html-label mr-2">
              <label class="info_lbl header-id-label mb-0">Client ID:</label>
              <b id="client_id_info" class="text-secondary"></b>
              <label class="info_lbl header-mobile-sep mb-0"> , </label>
              <br class="header-status-break">
              <label class="info_lbl header-status-label mb-0">Client Status:</label>
              <b><label class="info_lbl text-secondary mb-0" id="client_info_status" style="font-weight: bold;"></label></b>
            </div>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
      </div>
      <form id="clientInfoForm">
      {{ csrf_field() }}
      <div class="modal-body ">
        <section id="clientInfoSection">

          <div class="card col-xl-12 col-lg-12  col-md-12 col-sm-12 col-12" style="border: none; border-radius: 0;">
            <div class="card-header d-flex align-items-center w-100 cursor-pointer border-bottom py-50 px-0"
                data-toggle="collapse"
                data-target="#clientDetailsCollapse"
                aria-expanded="true"
                aria-controls="clientDetailsCollapse"
                style="justify-content:space-between; gap:0;">

                <!-- LEFT -->
            <h5 id="clientDetailsHeaderTitle" class="mb-0 form_title receiving_header_info pl-0"><i class="far fa-info-circle"></i> Basic Information</h5>

                <!-- RIGHT -->
                <span id="clientDetailsAccordionToggle"
                  class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text"
                  data-toggle="collapse"
                  data-target="#clientDetailsCollapse"
                  style="white-space:nowrap; margin-left:0; margin-right:0 !important;">
                    Collapse   <i class="fas fa-minus-circle text-secondary"></i>
                </span>

            </div>


            <!-- Collapsible Content -->
            <div id="clientDetailsCollapse" class="collapse show ">
              <div class="row ">

                <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mt-1">

                  <div class="card shadow-none border">        
                      <div class="justify-content-between align-items-center py-50 pl-1">
                         <h6 class="card-title mb-0">
                                        <i class="fas fa-user"></i>  Client Info
                          </h6>
                      </div>
                      <hr>
                      <div class="card-body">

                        
                        <div class="client-info-wrapper">

                            <!-- PROFILE -->
                            <div class="profile-section client-profile-wrap text-center mt-4">

                                <img id="clientPicture"
                                    class="img-thumbnail clickable-image_client_form client-photo"
                                    src="image/spa_placeholder_photo.png"
                                    alt="Profile Picture">

                                <!-- LOYALTY -->
                                <div id="client_loyalty"
                                    class="client-loyalty-badge">
                                    N/A
                                </div>

                                <!-- STATUS -->
                                <div id="client_active_status"
                                    class="client-status-badge" hidden>
                                    N/A
                                </div>

                            </div>

                            <!-- INFO TABLE -->
                            <div class="client-core-meta ml-4">

                                <table class="table table-sm client-info-table  mb-0">
                                    <tbody>

                                        <tr>
                                            <td><label class="mb-0 mt-1">Client ID</label></td>
                                            <td><label class="mb-0 mt-1" id="clientId" style="font-weight: bold;">PT000012/24-25</label></td>
                                        </tr>

                                        <tr>
                                            <td><label class="mb-0">Name</label></td>
                                            <td><label class="mb-0" id="clientName" style="font-weight: bold;">Mr. G/Medhne Haben</label></td>
                                        </tr>

                                        <tr>
                                            <td><label class="mb-0">Gender</label></td>
                                            <td><label class="mb-0" id="clientGender" style="font-weight: bold;">Male</label></td>
                                        </tr>

                                        <tr>
                                            <td><label class="mb-0">Age</label></td>
                                            <td><label class="mb-0" id="clientAge" style="font-weight: bold;">20</label></td>
                                        </tr>

                                        <tr>
                                            <td><label class="mb-0">DoB</label></td>
                                            <td><label class="mb-0" id="clientDob" style="font-weight: bold;">N/A</label></td>
                                        </tr>

                                        <tr>
                                            <td><label class="mb-0">Blood Type</label></td>
                                            <td><label class="mb-0" id="clientBloodType" style="font-weight: bold;">A</label></td>
                                        </tr>

                                    </tbody>
                                </table>

                            </div>

                        </div>

                      </div>

                  </div>                  
                
                </div>

                <!-- Tab Section (Centered) -->
                <div class="col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12 mt-1 client-tabs-panel card">
                  <div class="card shadow-none border m-0">  
                    <!-- TABS -->
                    <ul class="nav nav-tabs nav-fill"
                        id="clientServiceTabs_1"
                        role="tablist">

                        <li class="nav-item formnavitm note">
                            <a class="nav-link active"
                                id="recreation-services-tab"
                                data-toggle="tab"
                                data-mobile-label="Address & Info"
                                href="#basic_info"
                                role="tab"
                                aria-controls="basic_info"
                                aria-selected="true">

                                <i class="fa fa-list"></i>
                                <span class="tab-text">Address &amp; Info</span>
                            </a>
                        </li>

                        <li class="nav-item formnavitm note">
                            <a class="nav-link"
                                id="benefiter-info-tab"
                                data-toggle="tab"
                                data-mobile-label="Beneficiary Info"
                                href="#beniefier_info"
                                role="tab"
                                aria-controls="beniefier_info"
                                aria-selected="false">

                                <i class="fa fa-file"></i>
                               <span class="tab-text">Beneficiary Info</span>
                            </a>
                        </li>

                        <li class="nav-item formnavitm note">
                            <a class="nav-link"
                                id="relatives-info-tab"
                                data-toggle="tab"
                                data-mobile-label="Family Info"
                                href="#relatives_info"
                                role="tab"
                                aria-controls="relatives_info"
                                aria-selected="false">

                                <i class="fa fa-users"></i>
                                  <span class="tab-text">Family Info</span>
                            </a>
                        </li>

                    </ul>
                    <!-- TAB CONTENT -->
                    <div class="tab-content p-1"
                        id="clientServiceTabsContent_1">

                        <!-- BASIC INFO -->
                        <div class="tab-pane fade show active"
                            id="basic_info"
                            role="tabpanel"
                            aria-labelledby="recreation-services-tab">

                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                    <div class="breadcrumb-path">
                                        <div class="crumb active"><a>Address &amp; Info</a></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row client-basic-info-row">

                                <!-- LEFT -->
                                <div class="col-xl-5 col-lg-4 col-md-12 col-sm-12 col-12 client-basic-col-left">
                                  
                                    <h6 class="client-basic-section-title">Address Information</h6>
                                    <table class="table table-sm table-borderless">

                                        <tbody>

                                            {{-- <tr>
                                                <td>Registered On</td>
                                                <td>
                                                    <strong id="clientRegistrationDate">
                                                        2025-05-22
                                                    </strong>
                                                </td>
                                            </tr> --}}

                                            <tr>
                                                <td>Nationality</td>
                                                <td>
                                                    <strong id="clientNationality">
                                                        Ethiopia
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Phone</td>
                                                <td>
                                                    <strong id="clientPhone">
                                                        +251911100174
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Email</td>
                                                <td>
                                                    <strong id="clientEmail">
                                                        N/A
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Address</td>
                                                <td>
                                                    <strong id="clientAddress">
                                                        Addis Ababa
                                                    </strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Identification Card</td>
                                                <td>
                                                    <span class="d-inline-flex align-items-center">
                                                        <strong id="clientIdentificationId">N/A</strong>
                                                        <a href="#" id="clientIdentificationInlinePreviewLink" class="id-link" style="display:none;">
                                                            <img id="clientIdentificationInlinePreview" src="" alt="ID Preview">
                                                        </a>
                                                    </span>
                                                </td>
                                            </tr>

                                        </tbody>

                                    </table>
                                    


                                    {{-- <label>
                                        <strong>Medical Information</strong>
                                    </label>

                                    <ul id="clientMedicalInfo">
                                        <li>Lorem ipsum dolor</li>
                                        <li>Lorem ipsum bana</li>
                                        <li>Lorem ipsum vista</li>
                                    </ul> --}}

                                </div>

                                <!-- MIDDLE -->
                                <div class="col-xl-4 col-lg-5 col-md-12 col-sm-12 col-12 client-basic-col-middle mb-1 mb-lg-0">
                                    
                                    <h6 class="client-basic-section-title">Other Information</h6>


                                    <div class="basic-info-scroll-pane">
                                    <table class="table table-sm table-borderless basic-info-compact-table">

                                        <tbody>

                                            <tr>
                                                <td>Occupation</td>
                                                <td>
                                                    <strong id="clientOccupation">
                                                        Self-Employed
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Marital Status</td>
                                                <td>
                                                    <strong id="clientMaritalStatus">
                                                        Single
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Religion</td>
                                                <td>
                                                    <strong id="clientReligion">
                                                        Orthodox
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Medical Information</td>
                                                <td>
                                                    <strong id="clientMedicalInfo">
                                                        N/A
                                                    </strong>
                                                </td>
                                            </tr>
                                        </tbody>

                                    </table>
                                    </div>
                                    

                                </div>

                                <!-- RIGHT -->
                                <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 client-basic-col-right">

                                    <div class="card border-danger client-basic-section-block">

                                        <div class="card-header">
                                            <span class="client-basic-section-title mb-0">Emergency Contact Information</span>
                                        </div>

                                        <div class="card-body basic-info-scroll-pane">

                                            <table class="table table-sm table-borderless mb-0">

                                                <tbody>

                                                    <tr>
                                                        <td>Name</td>
                                                        <td>
                                                            <strong id="emergencyName">
                                                                N/A
                                                            </strong>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>Phone</td>
                                                        <td>
                                                            <strong id="emergencyPhone">
                                                                N/A
                                                            </strong>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>Address</td>
                                                        <td>
                                                            <strong id="emergencyAddress">
                                                                N/A
                                                            </strong>
                                                        </td>
                                                    </tr>

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- BENEFITER -->
                        <div class="tab-pane fade"
                            id="beniefier_info"
                            role="tabpanel"
                            aria-labelledby="benefiter-info-tab">

                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                    <div class="breadcrumb-path">
                                        <div class="crumb active"><a>Beneficiary Info</a></div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center p-2">
                                No Benefiter/Insurance Info available.
                            </div>

                        </div>

                        <!-- RELATIVES -->
                        <div class="tab-pane fade"
                            id="relatives_info"
                            role="tabpanel"
                            aria-labelledby="relatives-info-tab">

                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                    <div class="breadcrumb-path">
                                        <div class="crumb active"><a>Family Info</a></div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center p-2">
                                No Relatives Info available.
                            </div>

                        </div>

                    </div>
                  </div>  
                </div>

       
                <div class="col-xl-2 col-lg-12 col-md-12 col-sm-12 col-12 mt-1" hidden>
                  <div class=" card shadow-none border m-0">
                    
                      <div class="card-header d-flex justify-content-between align-items-center py-50">
                        <h6 class="card-title mb-0">
                          <i class="fas fa-history"></i>  Actions
                        </h6>
                      </div>
                      <hr>
                      <div class="card-body scroll scrdiv">
                          
                           
                          <ul class="timeline" id="vts_minilog" style="height: 11rem">
                          </ul>
                      </div>
                  </div>
                </div>



              </div>
            </div>
          </div>

        </section>  
        <section id="clientServicesSection" class="mt-1">
        <div style="shadow-sm">
            <div class="d-flex align-items-center client-wellness-toolbar">
                <div class="d-flex justify-content-center flex-grow-1 client-wellness-tabs-wrap">
                  <ul class="nav nav-tabs nav-fill" id="clientServiceTabs" role="tablist">
                    <li class="nav-item formnavitm note">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" data-mobile-label="Wellness" href="#home" role="tab" aria-controls="home" aria-selected="true"><i class="fa fa-heartbeat"></i><span class="tab-text"> Wellness</span></a>
                    </li>
                    @can('Consent-View')
                    <li class="nav-item formnavitm note">
                      <a class="nav-link" id="consent-forms-tab" data-toggle="tab" data-mobile-label="Consent Forms" href="#consent-forms" role="tab" aria-controls="consent-forms" aria-selected="false"><i class="fa fa-file-signature"></i><span class="tab-text"> Consent Forms</span></a>
                    </li>
                    @endcan
                    <li class="nav-item formnavitm note">
                      <a class="nav-link" id="invoice-forms-tab" data-toggle="tab" data-mobile-label="Invoice" href="#invoice-forms" role="tab" aria-controls="invoice-forms" aria-selected="false"><i class="fa fa-file-invoice"></i><span class="tab-text"> Invoice</span></a>
                    </li>

                    <li class="nav-item formnavitm note" hidden>
                      <a class="nav-link" id="tab3-hidden-tab" data-toggle="tab" href="#tab3" role="tab" aria-controls="tab3" aria-selected="false">Tab 3</a>
                    </li>
                    <li class="nav-item" hidden>
                      <a class="nav-link" id="tab4-tab" data-toggle="tab" href="#tab4" role="tab" aria-controls="tab4" aria-selected="false">Tab 4</a>
                    </li>
                  </ul>
                </div>
            </div>

            <div class="tab-content" id="clientServiceTabsContent">
              <!-- First Tab (Home) -->

              <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div class="row">                
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                    <div class="breadcrumb-path">
                        <div class="crumb active"><a>Wellness</a></div>
                    </div>
                    </div>
                </div>
 
                @can('Wellness-Add')
                  <div class="d-flex justify-content-end mb-1 ">
                    <button type="button" onclick="openServiceModal()" class="btn btn-info client-add-wellness-btn" id="Add_service_btn_add_concent" style="background-color: #6f42c1; border-color: #6f42c1;">
                      <i class="fa fa-plus"></i> Add Wellness
                    </button>
                  </div>
                @endcan
                <div class="client-home-layout">

                  <!-- Left: Recreation div -->
                  <!-- Left: Horizontal Recreation -->
                  <div id="recreation_div" class="client-recreation-wrap">
                    <!-- Add your horizontal content here -->
                  </div>
                  {{-- @can('Biometrics-View') --}}
                  <div class="card biometric-card client-biometrics-card biometrics-shell">

                    <div class="card-body">
                      <div class="biometrics-header">
                        <h5 class="biometrics-title">
                          <i class="fas fa-fingerprint"></i>
                          Biometrics
                        </h5>

                          @can('Biometrics-Enroll')
                          <div class="biometrics-inline-controls" id="biometricsInlineControls">
                          <select id="deviceSelect" name="EnrollDevice" class="form-control form-control-sm">
                            @foreach ($devices as $devices)
                                <option value="{{$devices->id}}">{{$devices->DeviceName}}</option>
                            @endforeach
                          </select>

                          <div class="biometrics-enroll-actions">
                            <button id="btn-get-face-id" class="btn btn-xs btn-info">
                              Get FaceID
                            </button>
                            <button id="btn-get-fingerprint" class="btn btn-xs btn-info">
                              Get Fingerprint
                            </button>
                          </div>
                        </div>

                          <div class="accordion-header-biometics just biometrics-enroll-toggle" onclick="toggleCard()">
                            Enrollment
                            <i id="toggleIcon" class="fas fa-plus"></i>
                          </div>
                          @endcan
                      </div>

                      <div id="bioCard"
                          class="accordion-body-biometics biometrics-enroll-body"
                          style="overflow:hidden; height:0; transition: height 0.3s;">
                        <div class="biometrics-enroll-inner"></div>
                      </div>

                      <div class="biometrics-content row">
                        <div class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-12">
                          <div class="biometric-panel h-100">
                          <h6 class="biometric-panel-title">
                            <i class="fas fa-user-circle"></i>
                            Face ID
                          </h6>

                          <div class="biometric-face-preview">
                            <img id="previewImg"
                                src=""
                                onerror="this.onerror=null; this.src=''; this.alt=''; this.classList.add('is-missing-face');"
                                onload="this.classList.remove('is-missing-face');"
                                alt="">
                            <span class="face-missing-icon" aria-hidden="true">
                              <i class="fa-solid fa-image-slash"></i>
                            </span>
                          </div>
                        </div>
                        </div>

                        <div class="col-xl-9 col-lg-8 col-md-12 col-sm-12 col-12">
                          <div class="biometric-panel h-100">
                          <h6 class="biometric-panel-title">
                            <i class="fas fa-hand-paper"></i>
                            Fingerprints
                          </h6>

                          <div class="table-responsive">
                            <table class="table table-borderless text-center biometric-fingerprint-table">
                              <tbody>

                                <tr>
                                  <td>R-Thumb<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls rightthumblbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>R-Index<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls rightindexlbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>R-Middle<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls rightmiddlelbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>R-Ring<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls rightringlbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>R-Pinky<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls rightpinkylbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                </tr>

                                <tr>
                                  <td>L-Thumb<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls leftthumblbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>L-Index<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls leftindexlbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>L-Middle<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls leftmiddlelbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>L-Ring<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls leftringlbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                  <td>L-Pinky<br>
                                    <span class="fp-icon-line"><i class="fas fa-fingerprint"></i><span class="fingerprintcls leftpinkylbl badge"><i class="fa-solid fa-circle-xmark fingerprint-mark is-missing"></i></span></span>
                                  </td>
                                </tr>

                              </tbody>
                            </table>
                          </div>
                        </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  {{-- @endcan --}}

                </div>
              </div>

              <div class="tab-pane fade" id="invoice-forms" role="tabpane2" aria-labelledby="invoice-forms-tab">
                <div class="row">                
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                    <div class="breadcrumb-path">
                        <div class="crumb active"><a>Invoice</a></div>
                    </div>
                    </div>
                </div>
              </div>
              <!-- Other Tabs -->
              @can('Consent-View')
              <div class="tab-pane fade" id="consent-forms" role="tabpanel" aria-labelledby="consent-forms-tab">
                <div class="row">                
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                    <div class="breadcrumb-path">
                        <div class="crumb active"><a>Consent Forms</a></div>
                    </div>
                    </div>
                </div>            
                {{-- <div class="col-12 d-flex justify-content-end mb-0">
                  <div class="btn-group ml-auto ">
                    <!-- Main button -->
                    <button  class="btn btn-info" style="background-color: #6f42c1; border-color: #6f42c1;">
                      <i class="fa-solid fa-folder-plus"></i>    Consent
                    </button>

                    <!-- Dropdown toggle -->
                    <button type="button" id="concent_add" class="btn btn-info dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #6f42c1; border-color: #6f42c1;">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>

                    <!-- Dropdown menu -->
                    <div class="dropdown-menu  dropdown-menu-right">
                      <a class="dropdown-item" href="#" onclick="add_concent()">
                        <i class="fa fa-plus mr-1"></i> Add Concent
                      </a>
                      <a class="dropdown-item" href="#" onclick="send_concent_by('qrcode')">
                        <i class="fa fa-qrcode mr-1"></i> Send via QR Code
                      </a>
                      <a class="dropdown-item" href="#" onclick="send_concent_by('push')di">
                        <i class="fa-solid fa-tablet-screen-button mr-1"></i> Send Via Tablet
                      </a>
                    </div>
                  </div>
                </div> --}}

                <input type="text" value="{{ $host }}" id="host_url" name="host_url" style="display: none;">

                <table id="concent_info" class="display   table-striped table-hover  table-bordered">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Reference</th>
                      <th>Concent Type</th>
                      <th>Type</th>
                      <th>Collection mode</th>
                      <th>Encoded By</th>
                      <th>Collection Date</th>
                      <th>Expires on</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
              @endcan
              <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                    <div class="breadcrumb-path">
                        <div class="crumb active"><a>Tab 3</a></div>
                    </div>
                    </div>
                </div>
                <p>Content for Tab 3 will go here.</p>
              </div>
              <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab4-tab">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                    <div class="breadcrumb-path">
                        <div class="crumb active"><a>Tab 4</a></div>
                    </div>
                    </div>
                </div>
                <p>Content for Tab 4 will go here.</p>
              </div>
            </div>
        </div>
       </section> 
      </div>

      </form>
      <div class="modal-footer  justify-content-between">
        <div class="btn-group dropup mr-1">
          <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
          </button>
          <ul class="dropdown-menu">
            <li>
                            <a class="dropdown-item" onclick="viewActionClientInformatoin()" data-id="view_receiving_actionbtn836" id="view_receiving_actionbtn836" title="View user log">
                            <span><i class="fa-solid fa-eye"></i> View User Log</span>  
                            </a>
            </li>
            <li><hr class="dropdown-divider"></li>            
            @can('Client-Edit')
              <li>
                <a href="javascript:void(0)" class="dropdown-item" onclick="edit_client()">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
              </li>
            @endcan
          </ul>
        </div>
        <input type="text" class="form-control" id="clientIdInput" name="clientIdInput" style="display: none;">
        <button id="closebutton" data-dismiss="modal" type="button" class="btn btn-danger"><i class="fa-regular fa-xmark"></i> Close</button>
      </div>

    </div>
  </div>
</div>

<!-- Modal -->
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
                                                          onchange="document.getElementById('profile_photo_text').value = this.files[0]?.name || ''">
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
                                                          onchange="document.getElementById('id_doc_text').value = this.files[0]?.name || ''">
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
<form id="consent-form" novalidate>
        @csrf
  <div class="modal fade" id="concet_form_modal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="height: 100%;">
          <div class="modal-header">
            <h5 class="modal-title" id="serviceModalLabel_concent">Add Consent Form</h5>
            
              {{-- <div class="me-3" id="status_display_concent" style="text-align: right;"></div>
              <div class="me-3" id="concet_id_info" style="text-align: right;"></div> --}}
              <div id="concent_code_status" class="pt-html-label ">
                <b id="concet_id_info">N/A</b>
                <span>, </span>
                <b><span class="text-secondary" id="status_display_concent"></span></b>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
          
          </div>


          <!-- Make modal-body scrollable -->
          <div class="modal-body" style="overflow-y: auto; height: calc(100% - 120px);">
            <div class="client-header-container consent-header-card card shadow-sm mb-2" id="headerconcete_info" style="display: none;">
              <!-- Top Center Client Service Info -->
              <div class="consent-header-title">
                <span id="client_service">Client Concet Information</span>
              </div>

              <!-- Main Content Row -->
              <div class="consent-header-body" id="information_header_concent">
                <!-- Left Section - Profile Picture and Basic Info -->
                <div class="consent-header-col" style="display: flex; gap: 12px;">
                  <!-- Profile Picture Section -->
                  <div class="profile-section" style="flex-shrink: 0; position: relative;">
                    <img id="clientPicture_concent"
                        class="img-thumbnail clickable-image_client_form"
                        src="image/spa_placeholder_photo.png"
                        alt="Profile Picture"
                        style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto;">

                  </div>


                </div>

                <!-- Middle Section - Personal Details -->
                <div class="consent-header-col" style="display: flex; flex-direction: column; justify-content: center;">
                  <div style="font-size: 0.9em; color: #555; text-align: center;">
                    <h6 style="margin: 0 0 12px 0; color: #495057; font-size: 0.95em;">Personal Details</h6>
                    <hr class="my-1">
                    <p style="margin: 0 0 8px 0;"><strong>DoB:</strong> <span id="clientDob_concent">N/A</span></p>
                    <p style="margin: 0 0 8px 0;"><strong>Blood Type:</strong> <span id="clientBloodType_concent">N/A</span></p>
                    <p style="margin: 0 0 8px 0;">
                      <i class="fa fa-envelope" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Email:</strong> <span id="clientEmail">N/A</span>
                    </p>
                  </div>
                </div>

                <!-- Right Section - Contact Information -->
                <div class="consent-header-col" style="display: flex; flex-direction: column; justify-content: center;">
                  <div style="font-size: 0.9em; color: #555; text-align: center;">
                    <h6 style="margin: 0 0 12px 0; color: #495057; font-size: 0.95em;">Basic  Information</h6>
                    <hr class="my-1">
                    <p style="margin: 0 0 8px 0;">
                      <i class="a-solid fa-align-justify" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Concet Mode :</strong> <span id="concent_mode"></span>
                    </p>
                    <p style="margin: 0 0 8px 0;">
                      <i class="fa-solid fa-list" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Type:</strong> <span id="cocnet_type_lbl">N/A</span>
                    </p>
                    <p style="margin: 0 0 8px 0;">
                      <i class="fa-solid fa-spa" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Concet Type:</strong> <span id="concent_type_lbl">N/A</span>
                    </p>
                  </div>
                </div>


              </div>


            </div>
            <div class="row" id="information_header_concent_info"  style="display: none" >
                <div class="card shadow-none border m-0 col-xl-12 col-lg-12  col-md-12 col-sm-12 col-12 consent-summary-left mb-1">
                  <div class="card-body"> 
                    <div class="card-header d-flex justify-content-between align-items-center  p-0">
                         <h6 class="card-title mb-0">
                                        <i class="fas fa-file-signature"></i>  Concent Information
                          </h6>
                    </div>
                    <hr >
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Reference:</span>
                                <span class="md-text-label consent-info-value" id="sp_ref_no_label">MDQ000021/25-26</span>
                            </small>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Encoded by:</span>
                                <span class="md-text-label consent-info-value" id="sp_encoded_by_label">Adminstrator</span>
                            </small>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Expires on:</span>
                                <span class="md-text-label consent-info-value" id="md_expires_on_label">2026-03-12</span>
                            </small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Collected on:</span>
                                <span class="md-text-label consent-info-value" id="md_collection_date_label">2025-09-13 16:13:09</span>
                            </small>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Collection mode:</span>
                                <span class="md-text-label consent-info-value" id="sp_mode_label">Staff</span>
                            </small>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Questionaire Type:</span>
                                <span class="md-text-label consent-info-value" id="sp_type_label">Category</span>
                            </small>
                        </div>
                  
                    {{-- <hr class="my-1">
                    <div class="text-muted small mb-1" id="categoryDividerLabel">Category</div> --}}
              
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6" id="categoryLabelBox" style="">
                            <small class="consent-info-item">
                                <span class="consent-info-key">Questionaire category:</span>
                                <span class="md-text-label consent-info-value" id="sp_concent_type_lbl">Local</span>
                            </small>
                        </div>

                    </div>
                  </div>   

                </div>
                <div class="col-xl-5 col-lg-5 col-md-4 col-sm-4 col-12 consent-summary-right" hidden>
                    <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center  p-0">
                         <h6 class="card-title mt-1 ml-1">
                          <i class="fas fa-history"></i>  Actions
                          </h6>
                    </div>                        
                        <hr>
                        <div class="card-body scroll scrdiv">
                            <ul class="timeline" id="concent_add_client_minilog" style="height: 160px;">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-1" id="header_info">
              <!-- Body -->
              <div class="card-body">
                <div class="row justify-content-center text-center align-items-center g-3">
                  <!-- Collection Mode -->
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-6 mb-1 ">
                    <label for="collection_mode" class="form-label d-block text-center">Collection Mode</label>
                    <select id="collection_mode" name="collection_mode" class="form-select select2">
                      <option value="self" >Self</option>
                      <option value="assisted">Assisted</option>
                      <option value="Staff" selected>Staff</option>
                    </select>
                  </div>

                  <!-- Type -->
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-6 mb-1">
                    <label for="type_sc" class="form-label d-block text-center">Type</label>
                    <select id="type_sc" name="type_sc" class="form-select select2">
                      <option value="" selected> Select</option>
                      <option value="Service">Service</option>
                      <option value="Category">Category</option>
                    </select>
                  </div>

                  <!-- Service -->
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-6 mb-1" id="service_div">
                    <label for="service" class="form-label d-block text-center">Service</label>
                    <select id="service" name="service" class="form-select select2">
                      <option value="" selected>Select</option>
                      @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->language }} - {{   $service->ServiceName }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Category -->
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-6 mb-1" id="category_div" style="display: none;">
                    <label for="category" class="form-label d-block text-center">Category</label>
                    <select id="category"  name="category" class="form-select select2">
                      <option value="" selected>Select</option>
                      @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->language}} - {{ $category->Name }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Button -->
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-6 d-flex justify-content-center">
                    <button type="button" class="btn btn-info w-50  btn-sm" id="show_concete_div">
                      <i class="fas fa-eye"></i> View
                    </button>
                  </div>
                </div>
              </div>
            </div>



            <div id="consent-container" class="consent-container" style="display: none;">


            </div>
              <div class="col-12 d-flex justify-content-center">
                <div class="card" id="signature_info" style="display: none; background-color: #ffffff;  padding: 12px; border-radius: 5px; text-align: center; min-width: 5000px;">
                  {{-- <h6 style="color: #727171; margin: 0 0 12px 0; font-size: 0.95em; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-file-signature" style="margin-right: 8px;"></i>Signature
                  </h6> --}}
                {{--
                  <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-2 mb-3" style="border-color: rgba(191, 191, 191, 0.361)">

                    <img id="client_concent_signature"
                      class="img-thumbnail clickable-image_client_form"
                      src="image/no_signature.png"
                      alt="Profile Picture"
                      style="width: 400px; height: 200px; object-fit: cover; display: block; margin: 0 auto;">

                  </div> --}}
                </div>
              </div>


          </div>

          {{-- <div class="modal-footer">

            <input type="hidden" name="client_id_concent" id="client_id_concent" value="">
            <button type="button" id="edit_concet_btn"  class="btn btn-info" onclick="edit_concet('${id}', '${mode}', '${type}')"  style="display: none;">
                <i class="fa-solid fa-pen"></i> Edit
            </button>
            <button type="submit" class="btn btn-info" id="submit_conete"><i class="fas fa-plus"></i> Save</button>
            <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger"> <i class="fa-regular fa-xmark"></i> Close</button>
          </div> --}}
          <div class="modal-footer d-flex justify-content-between align-items-center flex-wrap">
              <div id="div_submit" class="d-flex align-items-center flex-wrap">
                  <input type="hidden" name="client_id_concent" id="client_id_concent" value="">
                  <input type="hidden" name="consent_id" id="consent_id" value="">

                  <div id="consentActionsDropdownGroup" class="btn-group dropup mr-1 mb-1">
                      <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
                      </button>
                      <ul class="dropdown-menu">
                          <li>
                              <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionConsentInformatoin()" title="View user log">
                                  <span><i class="fa-solid fa-eye"></i> View User Log</span>
                              </a>
                          </li>
                          <li><hr class="dropdown-divider"></li>                         
                          @can('Consent-Edit')
                            <li>
                                <a href="javascript:void(0)" id="edit_concet_btn" class="dropdown-item edit_concet_btn" onclick="edit_concet('${id}', '${mode}', '${type}')" style="display: none;">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                            </li>
                          @endcan
                          @can('Consent-Void')
                            <li>
                                <a href="javascript:void(0)" id="voidButton" class="dropdown-item" data-action="void">
                                    <i class="fa-solid fa-ban"></i> Void
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" id="undovoidButton" class="dropdown-item" data-action="undo-void" data-consent-id="123">
                                    <i class="fa fa-undo"></i> Undo Void
                                </a>
                            </li>
                          @endcan
                          @canany(['Consent-Verify', 'Consent-Submit'])
                            <li><hr class="dropdown-divider"></li>
                          @endcanany
                          @can('Consent-Verify')
                            <li>
                                <a href="javascript:void(0)" id="spQuestVerifyButton" class="dropdown-item" data-action="verify">
                                    <i class="fa-sharp fa-solid fa-check"></i> Verify
                                </a>
                            </li>
                          @endcan
                        
                          @can('Consent-Submit')
                            <li >
                                <a href="javascript:void(0)" id="backToDraftButton" class="dropdown-item" data-action="draft">
                                    <i class="fa-solid fa-backward"></i> Back to Draft
                                </a>
                            </li>

                            <li>
                                <a href="javascript:void(0)" id="submitedButton" class="dropdown-item" data-action="Submitted" data-consent-id="123">
                                    <i class="fa-solid fa-forward"></i> Submited
                                </a>
                            </li>
                          @endcan
                          @can('Consent-Print')
                            <li><hr class="dropdown-divider"></li>
                            <li id="print_div_concet">
                                <a href="javascript:void(0)" class="dropdown-item" onclick="print_client()">
                                    <i class="fa-solid fa-print"></i> Print
                                </a>
                            </li>
                          @endcan
                      </ul>
                  </div>
              </div>

              <input type="hidden" id="id_concent">
              <input type="hidden" id="isedit">
              <input type="hidden" id="mode_concent">
              <input type="hidden" id="type_concent">
              <input type="hidden" id="service_type_input">
              <input type="hidden" id="service_id_input">
              <input type="hidden" id="catagory_input">
              <input type="hidden" id="service_type_title">

              <div class="d-flex align-items-center flex-wrap">
                  @canany(['Consent-Add', 'Consent-Edit'])
                    <button type="submit" class="btn btn-info mr-half mb-1" id="submit_conete" style="display:none">
                      <!-- <i class="fas fa-plus"></i> --> Save
                    </button>
                  @endcanany
                  <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger mb-1">
                      <i class="fa-regular fa-xmark"></i> Close
                  </button>
              </div>
          </div>
        </div>
      </div>
  </div>
</form>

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
                <p>
                    Are you sure you want to proceed?
                </p>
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



<div class="modal fade slide-in-right" id="serviceModal" tabindex="-1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
      <form id="service_form">
              @csrf
        <div class="modal-content">

          <!-- Header -->
          <div class="modal-header">
              <h5 class="modal-title" id="serviceModalLabel">Add Wellness</h5>
              <div class=" ml-1 d-flex justify-content-end" id="edit_wellness_header_info" style="display:none;">
                <label id="edit_title_recreation" class="ml-5 mb-0 mr-half-big" style="font-weight: bold;"></label>
                <span id="edit_info_icon"></span>
                <span >,</span>
                <div  id="edit_statusdisplay_serviceModal"></div>
              </div>
            {{-- <div id="statusdisplay" style="text-align: right; flex:1;"></div> --}}
            <!-- Close button with correct dismiss -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
          </div>
          <!-- Body -->
          <div class="modal-body">

                  <input type="hidden" name="memberships_id" id="client_id_service">
                  <input type="hidden" name="edit_client_id_service" id="edit_client_id_service" value=''>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 form-group mb-1">
                  <label for="serviceSelect">Select Wellness</label>
                  <select class="form-select select2" id="serviceSelect" name="modules_id">
                    <option selected value="">Select One</option>
                    @foreach ($modules as $module)
                      @if ($module->name === 'Fiteness')
                        @can('Manage-Fiteness')
                          <option value="{{ $module->id }}">{{ $module->name }}</option>
                        @endcan
                      @elseif ($module->name === 'Spa&Salon')
                        @can('Manage-Spa')
                          <option value="{{ $module->id }}">{{ $module->name }}</option>
                        @endcan
                      @else
                        <option value="{{ $module->id }}">{{ $module->name }}</option>
                      @endif
                    @endforeach
                  </select>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 form-group mb-1">
                  <label for="serviceDate">Wellness Active Date</label>
                  {{-- <input type="date" id="serviceDate" name="serviceDate" class="form-control"
                    value="{{ old('serviceDate', \Carbon\Carbon::now()->format('Y-m-d')) }}"> --}}
                    <input
                            type="date"
                            id="serviceDate"
                            name="serviceDate"
                            class="form-control"
                            value="{{ old('serviceDate', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                            {{-- min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" --}}
                            max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                        >

                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 form-group mb-1">
                  <label for="serviceStatus">Wellness Status</label>
                  <select id="serviceStatus" class="form-select select2" name="serviceStatus">
                    <option value="Active" >Active</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 form-group mb-3">
                  <label for="recreation_note">Remark</label>
                  <textarea id="recreation_note" name="recreation_note" class="form-control" rows="3"></textarea>
                </div>


          </div>
          <!-- Footer -->
          <div class="modal-footer d-flex justify-content-end">
            <!-- Correct dismiss attribute -->

            @canany(['Wellness-Add', 'Wellness-Edit'])
              <button type="submit" class="btn btn-info" id="saveServiceBtn">
                 Save
              </button>
            @endcanany
              <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger"><i class="fa-regular fa-xmark"></i> Close</button>

          </div>

        </div>
    </form>
  </div>
</div>



<div class="modal fade slide-in-right" id="bio_info_Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog shake">

      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title" id="serviceModalLabel">
            Biometric Information
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          <div class="row">

            <!-- Left: Biometric Info -->
            <div class="col-5">
                              <!-- Face ID -->
                  <h6 style="font-size: 13px; color: #4a6baf; margin-bottom: 6px; font-weight: 600;">Face ID</h6>
                  <div style="width: 60px; height: 60px; background: #f0f5ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #4a6baf; font-size: 22px;">
                    <i class="fas fa-user"></i>
                  </div>
                  <!-- Fingerprints -->
                  <h6 style="font-size: 13px; color: #4a6baf; margin-bottom: 6px; font-weight: 600;">Fingerprints</h6>

                  <!-- Left Hand Fingers -->
                  <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-bottom: 6px;">
                    @foreach(['L1','L2','L3','L4','L5'] as $f)
                    <button class="btn btn-outline-secondary" style="border-radius: 4px; padding: 4px 0; font-size: 11px; border: 1px solid #ddd;">
                      {{ $f }} <span style="color: #ff6b6b;">�</span>
                    </button>
                    @endforeach
                  </div>

                  <!-- Right Hand Fingers -->
                  <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-bottom: 12px;">
                    @foreach(['R1','R2','R3','R4','R5'] as $f)
                    <button class="btn btn-outline-secondary" style="border-radius: 4px; padding: 4px 0; font-size: 11px; border: 1px solid #ddd;">
                      {{ $f }} <span style="color: #ff6b6b;">�</span>
                    </button>
                    @endforeach
                  </div>
            </div>

            <!-- Right: Actions Log -->
            <div class="col-7">
              <div class="card">
                <div class="card-header py-2">
                  <h6 class="card-title m-0">Actions</h6>
                </div>
                <div class="card-body scroll scrdiv p-2">
                  <ul class="timeline small" id="bio_minilog" style="height: 15rem; overflow-y:auto;">
                    <li>Face scan registered</li>
                    <li>Left fingerprint enrolled</li>
                    <li>Right fingerprint enrolled</li>
                    <li>Last verification: Successful</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer d-flex justify-content-between">
          @can('Biometrics-Enroll')
            <button type="submit" class="btn btn-info" id="saveServiceBtn">
               Edit
            </button>
          @endcan
          <button data-dismiss="modal" type="button" class="btn btn-danger">
            <i class="fa-solid fa-xmark"></i> Close
          </button>
        </div>

      </div>

  </div>
</div>



<!-- Modal for Client Info -->
<div class="modal fade " id="serviceModal_clinet_info" tabindex="-1" aria-labelledby="serviceModal_clinet_infoLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-slide-right ">
    <div class="modal-content" >
            <div class="modal-header d-flex justify-content-between align-items-center">

                <!-- LEFT -->
                <h5 class="modal-title mb-0" id="serviceModal_clinet_infoLabel">
                    Wellness Info
                </h5>

                <!-- RIGHT -->
                <div class="d-flex align-items-center" id="statusdisplay_clinet_info_container">

                    

                    <div  class="pt-html-label  ml-1  d-flex align-items-center">

                        <label id="title_recreation" class="mb-0" style="font-weight: bold;"></label>
                        <span class="mr-half-big"></span>
                        <span id="info_icon"></span>
                        <span class="mx-0-5">,</span>

                    </div>
                    <div style="text-align:right;" c id="statusdisplay_serviceModal_clinet_info"></div>

                    <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>

            </div>
        <div class="modal-body">

        <div class="row">

            <!-- LEFT SIDE -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                <div class="wellness-info-row">
                    <label class="wellness-info-label">Wellness Name:</label>
                    <strong id="info_module_name" class="wellness-info-value"></strong>
                </div>

                <div class="wellness-info-row">
                    <label class="wellness-info-label">Wellness Status:</label>
                    <strong id="info_status" class="wellness-info-value"></strong>
                </div>

                <div class="wellness-info-row">
                    <label class="wellness-info-label">Wellness Active Date:</label>
                    <strong id="info_start_date" class="wellness-info-value"></strong>
                </div>

                <div class="wellness-info-row">
                    <label class="wellness-info-label">Wellness Registered On:</label>
                    <strong id="info_registration_date" class="wellness-info-value"></strong>
                </div>

                <div class="wellness-info-row">
                    <label class="wellness-info-label">Wellness Remark:</label>
                    <strong id="info_remark" class="wellness-info-value" style="white-space: pre-wrap;"></strong>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-xl-6 col-lg-4 col-md-5 col-sm-12 col-12" hidden>

                <div class="card shadow-sm">

                    <div class="card-header ">
                        <h6 class="card-title mb-0">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            Actions
                        </h6>
                    </div>

                    <div class="card-body scroll scrdiv">

                        <ul class="timeline "
                            id="service_minilog"
                            style="height: 11rem">
                        </ul>

                    </div>

                </div>

            </div>

        </div>

        </div>

      
      <div class="modal-footer justify-content-between">
        <div id="serviceInfoActionsDropdownGroup" class="btn-group dropup mr-1">
          <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
          </button>
          <ul class="dropdown-menu">
            <li>
              <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionServiceInformatoin()" title="View user log">
                <i class="fa-solid fa-eye"></i> View User Log
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            @can('Wellness-Edit')
              <li>
                <a href="javascript:void(0)" class="dropdown-item" onclick="edit_recreation()">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
              </li>
            @endcan
          </ul>
        </div>
        <input type="hidden" class="form-control" id="recreation_client_id_info" name="recreation_client_id_info" >
        <input type="hidden" class="form-control" id="recreation_id_info" name="recreation_id_info" >
        <button id="closebutton" data-dismiss="modal" type="button" class="btn btn-danger"><i class="fa-regular fa-xmark"></i> Close</button>
      </div>
    </div>
  </div>
</div>

  @include('layout.universal-component')

@endcan
@endsection
@section('scripts')
<script type="text/javascript">
      var spa_quest_language = {
          @foreach (config('spa.languages_spa') as $key => $value)
              {{ $key }}: "{{ $value }}",
          @endforeach
      };

      // Ensure DataTables collection menu is visible above Bootstrap modal
      // and stays aligned with the Consent button across viewport sizes.
      (function () {
          let consentDropdownAnchor = null;
          let consentDropdownReflowTimer = null;

          function positionConsentCollection($trigger) {
              const $collection = $('body > div.dt-button-collection:visible, #clientInfoModal div.dt-button-collection:visible').first();
              if (!$collection.length || !$trigger || !$trigger.length) return;

              const collectionEl = $collection.get(0);
              const triggerRect = $trigger.get(0).getBoundingClientRect();
              const $modalContent = $('#clientInfoModal .modal-content:visible').first();
              const modalRect = $modalContent.length ? $modalContent.get(0).getBoundingClientRect() : null;
              const viewportW = window.innerWidth || document.documentElement.clientWidth;
              const viewportH = window.innerHeight || document.documentElement.clientHeight;
              const margin = 8;
              const isMobile = window.matchMedia('(max-width: 768px)').matches;

              // Force visibility first so width/height are measurable on all devices.
              collectionEl.style.setProperty('display', 'block', 'important');
              collectionEl.style.setProperty('visibility', 'visible', 'important');
              collectionEl.style.setProperty('opacity', '1', 'important');
              collectionEl.style.setProperty('z-index', '2055', 'important');
              $('div.dt-button-background').css('z-index', '2054');

              const menuWidth = $collection.outerWidth() || 220;
              const menuHeight = $collection.outerHeight() || 160;

              let left = triggerRect.left;
              left = Math.max(margin, Math.min(left, viewportW - menuWidth - margin));

              // Mobile: always open below the trigger.
              // Desktop/tablet: allow fallback above when bottom space is insufficient.
              let top = triggerRect.bottom + 4;
              if (!isMobile && (top + menuHeight) > (viewportH - margin)) {
                  top = Math.max(margin, triggerRect.top - menuHeight - 4);
              }

              // Keep the menu fully inside viewport by shrinking height if needed.
              const availableBelow = Math.max(120, viewportH - top - margin);
              
              // On mobile, anchor inside the visible modal so the dropdown sits
              // directly under the button even when modal body is scrolled.
              if (isMobile && $modalContent.length && modalRect) {
                  if (!$collection.parent().is($modalContent)) {
                      $collection.appendTo($modalContent);
                  }

                  const modalLeftPad = 8;
                  const modalTopPad = 8;
                  let modalLeft = (triggerRect.left - modalRect.left);
                  let modalTop = (triggerRect.bottom - modalRect.top + 4);
                  const modalMaxW = Math.max(180, modalRect.width - (modalLeftPad * 2));
                  const maxLeft = Math.max(modalLeftPad, modalRect.width - menuWidth - modalLeftPad);
                  modalLeft = Math.max(modalLeftPad, Math.min(modalLeft, maxLeft));
                  modalTop = Math.max(modalTopPad, modalTop);

                  collectionEl.style.setProperty('position', 'absolute', 'important');
                  collectionEl.style.setProperty('left', `${modalLeft}px`, 'important');
                  collectionEl.style.setProperty('top', `${modalTop}px`, 'important');
                  collectionEl.style.setProperty('right', 'auto', 'important');
                  collectionEl.style.setProperty('bottom', 'auto', 'important');
                  collectionEl.style.setProperty('max-width', `${modalMaxW}px`, 'important');
                  collectionEl.style.setProperty('max-height', `${Math.max(120, modalRect.height - modalTop - modalTopPad)}px`, 'important');
              } else {
                  if (!$collection.parent().is('body')) {
                      $collection.appendTo('body');
                  }

                  collectionEl.style.setProperty('position', 'fixed', 'important');
                  collectionEl.style.setProperty('left', `${left}px`, 'important');
                  collectionEl.style.setProperty('top', `${top}px`, 'important');
                  collectionEl.style.setProperty('right', 'auto', 'important');
                  collectionEl.style.setProperty('bottom', 'auto', 'important');
                  collectionEl.style.setProperty('max-width', '320px', 'important');
                  collectionEl.style.setProperty('max-height', `${availableBelow}px`, 'important');
              }
              
              collectionEl.style.setProperty('margin-top', '0px', 'important');
              collectionEl.style.setProperty('margin-bottom', '0px', 'important');
              collectionEl.style.setProperty('transform', 'none', 'important');
              collectionEl.style.setProperty('min-width', `${Math.max(triggerRect.width, 170)}px`, 'important');
              collectionEl.style.setProperty('overflow-y', 'auto', 'important');
          }

          $(document).on('click', '#concent_info_wrapper .custom-consent-btn', function () {
              consentDropdownAnchor = $(this);
              // Reposition twice to handle delayed DataTables menu rendering on some devices.
              setTimeout(function () { positionConsentCollection(consentDropdownAnchor); }, 0);
              setTimeout(function () { positionConsentCollection(consentDropdownAnchor); }, 60);
              setTimeout(function () { positionConsentCollection(consentDropdownAnchor); }, 140);

              // Some devices/themes re-apply dropdown position after open; keep it pinned briefly.
              if (consentDropdownReflowTimer) {
                  clearInterval(consentDropdownReflowTimer);
              }
              let ticks = 0;
              consentDropdownReflowTimer = setInterval(function () {
                  const $openCollection = $('body > div.dt-button-collection:visible, #clientInfoModal div.dt-button-collection:visible').first();
                  if (!$openCollection.length || !consentDropdownAnchor || !consentDropdownAnchor.length) {
                      clearInterval(consentDropdownReflowTimer);
                      consentDropdownReflowTimer = null;
                      return;
                  }

                  positionConsentCollection(consentDropdownAnchor);
                  ticks += 1;
                  if (ticks >= 12) {
                      clearInterval(consentDropdownReflowTimer);
                      consentDropdownReflowTimer = null;
                  }
              }, 50);
          });

          $(window).on('resize orientationchange scroll', function () {
              if (!consentDropdownAnchor) return;
              const $collection = $('body > div.dt-button-collection:visible, #clientInfoModal div.dt-button-collection:visible').first();
              if (!$collection.length) return;
              positionConsentCollection(consentDropdownAnchor);
          });
      })();

      // Function to clear validation errors
      function clearValidationErrors($form) {
          // Remove all text-danger error messages
          $form.find('.text-danger').remove();

          // Remove error styling from form fields
          $form.find('.is-invalid').removeClass('is-invalid');

          // Clear Select2 error styling
          $form.find('.select2-container').removeClass('is-invalid');

          // Clear jQuery Validation Plugin errors (if used)
          if ($form.validate) {
              $form.validate().resetForm();
              $form.find('.error').removeClass('error');
              $form.find('label.error').remove();
          }

          // Debug: Log remaining error elements
          console.log('Remaining error elements:', $form.find('.text-danger, .invalid-feedback, .error, .has-error, .alert-danger, label.error').length);
      }

      function formatStatusDisplay(status) {
          const text = (status || 'N/A').toString().trim();

          if (!text || text.toLowerCase() === 'n/a') {
              return 'N/A';
          }

          return text
              .split(/([\s-]+)/)
              .map(function (part) {
                  return /^[\s-]+$/.test(part)
                      ? part
                      : part.charAt(0).toUpperCase() + part.slice(1).toLowerCase();
              })
              .join('');
      }
      // function fetchSubcities() {
      // var  selectedRegion = $('#region_city').val();
      //     if (selectedRegion != '') {

      //         $.ajax({
      //             type: "GET",
      //             url: "{{ url('get-subcities') }}/" + selectedRegion,
      //             success: function(response) {
      //                 const cities = response.data;
      //                 let opts = '<option value="" selected> - Select</option>';
      //                 cities.map(function(city) {
      //                     opts += `<option value="${city.id}">${city.subcity_name}</option>`;
      //                 });
      //                 $('#zone_subcity').html(opts);

      //             }
      //         });
      //     }
      // }
 function fetchSubcities() {
    var selectedRegion = $('#region_city').val();

    if (selectedRegion !== '') {
        // Replace dropdown with centered loading message
        $('#zone_subcity')
            .html('<option selected value="">? Loading...</option>')
            .css({
                'text-align': 'center',
                'text-align-last': 'center', // most browsers
            })
            .prop('disabled', true)
            .trigger('change');

        $.ajax({
            type: "GET",
            url: "{{ url('get-subcities') }}/" + selectedRegion,
            success: function(response) {
                const cities = response.data;
                let opts = '<option value="" selected> - Select</option>';
                cities.map(function(city) {
                    opts += `<option value="${city.id}">${city.subcity_name}</option>`;
                });

                $('#zone_subcity')
                    .html(opts)
                    .prop('disabled', false)
                    .css({
                        'text-align': '',
                        'text-align-last': '', // reset alignment
                    })
                    .trigger('change');
            },
            error: function() {
                $('#zone_subcity')
                    .html('<option selected value="">Error loading data</option>')
                    .prop('disabled', false)
                    .trigger('change');
            }
        });
    }
}




      // Handle .addbutton click
      $('body').on('click', '.addbutton', function () {

          // Deselect any selected rows in DataTable
        var table = $('#clients-table').DataTable();

          // Deselect any selected rows
          table.rows({ selected: true }).deselect();
        // Prepare today's date in YYYY-MM-DD format
        const today = new Date();
        const todayFormatted = today.toISOString().split('T')[0];

        // Reset status display and show modal
        $('#statusdisplay').text('').removeClass('text-danger text-success');


        // Update modal title and submit button
        $('#add_clien_modal_title').text('Add Client');
        $('#submit_client').html('Save');
        $form.find('#client_id').val('');

        // Get the form reference
        const $form = $('#frm_client');

        if (!$form.length) {
          console.error('Form with ID #frm_client not found');
          return;
        }

        // Reset form and clear validation errors
        $form[0].reset();
        clearValidationErrors($form);

        // Clear specific fields
        $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea').val('');
        $form.find('input[type="file"]').val('');

        // Reset file display texts
        $form.find('#profile_photo_text, #id_doc_text').val('No file chosen');

        // Clear existing file references
        $form.find('#existing_profile_photo, #existing_identification_document').val('');

        // Reset preview images
        $form.find('#profile_photo_preview, #clientPicture, #clientPicture1, #clientPicture2')
            .attr('src', 'image/spa_placeholder_photo.png');
        $('#id_doc_preview').attr('src', 'image/identificaon_documnet_placeholder.png');

        // Reset select elements
        $form.find('select').val('').trigger('change');
        if ($form.find('.select2').length) {
          $form.find('.select2').val('').trigger('change');
        }

        // Reset checkboxes and radios
        $form.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);

        // Reset client display info
        $('#loyaltyStatus').removeClass().addClass('badge');
        $('#clientName, #clientId').text('');

        // Handle employee-specific fields
        $form.find('#isEmployee').prop('checked', false);
        $form.find('#users').val('').trigger('change').prop('disabled', true);

        // ? Set registration date (with fallback handling)
        const $regDate = $('#registration_date');
        if ($regDate.length) {
          $regDate.val(todayFormatted).attr({
            // 'min': todayFormatted,
            'value': todayFormatted
          });
        } else {
          console.warn('Registration date field not found');
        }

        // Focus first input field for better UX
        $form.find('input:visible:first').focus();
        $('#status').val('Active').trigger('change');


        $('#country').val(59).trigger('change.select2');
        $('#nationality').val(59).trigger('change.select2');

      });

      // Handle file input changes for previews
      $('#profile_photo_input').on('change', function() {
          if (this.files && this.files[0]) {
              $('#profile_photo_text').val(this.files[0].name);
              $('#profile_photo_preview').attr('src', URL.createObjectURL(this.files[0]));
              syncRemoveButtonVisibility('profile_photo_preview');
          }
      });

      $('#id_doc_input').on('change', function() {
          if (this.files && this.files[0]) {
              $('#id_doc_text').val(this.files[0].name);
              $('#id_doc_preview').attr('src', URL.createObjectURL(this.files[0]));
              syncRemoveButtonVisibility('id_doc_preview');
          }
      });

      let selectedClientIds = new Set(); // Use Set to avoid duplicates

      $(document).on('show.bs.modal', '.modal', function () {
        $(this).addClass('modal-transition-lock');
        if ([
          'clientInfoModal',
          'concet_form_modal',
          'serviceModal_clinet_info',
          'serviceModal',
          'photoCaptureModal',
          'bio_info_Modal',
          'clientaddmoal'
        ].includes(this.id)) {
          $(this).modal({
            backdrop: 'static',
            keyboard: false,
            show: false
          });
        }
      });

      function updateGlobalModalScrollLock() {
        const hasOpenModal = $('.modal.show').length > 0;
        $('html, body').toggleClass('modal-scroll-lock', hasOpenModal);
      }

      $(document).on('shown.bs.modal', '.modal', function () {
        $(this).removeClass('modal-transition-lock');
        updateGlobalModalScrollLock();
      });

      $('#clientaddmoal').on('shown.bs.modal', function () {
        syncAllUploadRemoveButtons();
      });

      $(document).on('hidden.bs.modal', '.modal', function () {
        $(this).removeClass('modal-transition-lock');
        updateGlobalModalScrollLock();
      });

      // Keep universal action log modal above Consent Information modal.
      $('#action-log-universal-modal')
        .off('show.bs.modal.logStack shown.bs.modal.logStack hidden.bs.modal.logStack')
        .on('show.bs.modal.logStack', function () {
          $(this).css('z-index', '20000');
        })
        .on('shown.bs.modal.logStack', function () {
          setTimeout(function () {
            const $backdrop = $('.modal-backdrop').last();
            $backdrop.css('z-index', '19999').addClass('log-stack-backdrop');
          }, 0);
        })
        .on('hidden.bs.modal.logStack', function () {
          $(this).css('z-index', '');
          $('.modal-backdrop.log-stack-backdrop').css('z-index', '').removeClass('log-stack-backdrop');
        });

      // Keep confirmation modal above Consent Information modal.
      $('#confirmationModal')
        .off('show.bs.modal.confirmStack shown.bs.modal.confirmStack hidden.bs.modal.confirmStack')
        .on('show.bs.modal.confirmStack', function () {
          $(this).css('z-index', '20010');
        })
        .on('shown.bs.modal.confirmStack', function () {
          setTimeout(function () {
            const $backdrop = $('.modal-backdrop').last();
            $backdrop.css('z-index', '20009').addClass('confirm-stack-backdrop');
          }, 0);
        })
        .on('hidden.bs.modal.confirmStack', function () {
          $(this).css('z-index', '');
          $('.modal-backdrop.confirm-stack-backdrop').css('z-index', '').removeClass('confirm-stack-backdrop');
        });

      function syncConsentPhysicalCover() {
        const modalEl = document.getElementById('concet_form_modal');
        const $modal = $('#concet_form_modal');
        const $base = $('#clientInfoModal');

        if (!modalEl || !$modal.hasClass('show')) return;

        if (window.innerWidth < 768 || !$base.hasClass('show')) {
          $modal.removeClass('consent-physical-cover');
          return;
        }

        const baseDialog = document.querySelector('#clientInfoModal .modal-dialog');
        if (!baseDialog) return;

        const rect = baseDialog.getBoundingClientRect();
        modalEl.style.setProperty('--edit-cover-top', `${Math.max(0, rect.top)}px`);
        modalEl.style.setProperty('--edit-cover-left', `${Math.max(0, rect.left)}px`);
        modalEl.style.setProperty('--edit-cover-width', `${Math.max(0, rect.width)}px`);
        modalEl.style.setProperty('--edit-cover-height', `${Math.max(0, rect.height)}px`);
        $modal.addClass('consent-physical-cover');
      }

      function syncEditClientPhysicalCover() {
        const modalEl = document.getElementById('clientaddmoal');
        const $modal = $('#clientaddmoal');
        const $base = $('#clientInfoModal');

        if (!modalEl || !$modal.hasClass('show') || !$modal.hasClass('edit-client-physical-cover')) return;

        if (window.innerWidth < 768 || !$base.hasClass('show')) {
          $modal.removeClass('edit-client-physical-cover');
          return;
        }

        const baseDialog = document.querySelector('#clientInfoModal .modal-dialog');
        if (!baseDialog) return;

        const rect = baseDialog.getBoundingClientRect();
        modalEl.style.setProperty('--edit-cover-top', `${Math.max(0, rect.top)}px`);
        modalEl.style.setProperty('--edit-cover-left', `${Math.max(0, rect.left)}px`);
        modalEl.style.setProperty('--edit-cover-width', `${Math.max(0, rect.width)}px`);
        modalEl.style.setProperty('--edit-cover-height', `${Math.max(0, rect.height)}px`);
        $modal.addClass('edit-client-physical-cover');
      }

      $('#concet_form_modal').on('show.bs.modal shown.bs.modal', function () {
        syncConsentPhysicalCover();
      });

      $(window).on('resize.consentCover orientationchange.consentCover', function () {
        syncConsentPhysicalCover();
        syncEditClientPhysicalCover();
      });

      $('#concet_form_modal').on('hidden.bs.modal', function () {
        $(this).removeClass('consent-physical-cover');
      });

      $('#clientaddmoal').on('show.bs.modal shown.bs.modal', function () {
        syncEditClientPhysicalCover();
      });

 
    function formatPhone(phone) {
    // Check if phone is null, undefined, or not a string
    if (!phone || typeof phone !== 'string') {
        return ''; // Return empty string or handle as needed
    }

    // Remove all non-digits
    let digits = phone.replace(/\D/g, '');

    // Ensure it starts with 251 (Ethiopia country code)
    if (digits.startsWith('0')) {
        digits = '251' + digits.substring(1);
    } else if (!digits.startsWith('251')) {
        digits = '251' + digits;
    }

    // Check if there are enough digits for the full format
    if (digits.length < 12) {
        return digits; // Return partial number or handle as needed
    }

    // Build into +251-XXX-XX-XX-XX
    return `+${digits.substring(0, 3)}-${digits.substring(3, 6)}-${digits.substring(6, 8)}-${digits.substring(8, 10)}-${digits.substring(10, 12)}`;
}

        // Signature Canvas Functionality
      // function initSignatureCanvas() {

      //     const canvas = document.getElementById('signatureCanvas');
      //     const ctx = canvas.getContext('2d');
      //     let drawing = false;
      //     let penColor = $('#colorPicker').val();

      //     // Update pen color on selection
      //     $('#colorPicker').on('change', function() {
      //         penColor = $(this).val();
      //         ctx.strokeStyle = penColor;
      //     });

      //     ctx.strokeStyle = penColor;
      //     ctx.lineWidth = 2;

      //     function getPosition(e) {
      //         const rect = canvas.getBoundingClientRect();
      //         const evt = e.originalEvent.touches ? e.originalEvent.touches[0] : e;
      //         return {
      //             x: evt.clientX - rect.left,
      //             y: evt.clientY - rect.top
      //         };
      //     }

      //     function startDrawing(e) {
      //         drawing = true;
      //         const pos = getPosition(e);
      //         ctx.beginPath();
      //         ctx.moveTo(pos.x, pos.y);
      //         e.preventDefault();
      //     }

      //     function draw(e) {
      //         if (!drawing) return;
      //         const pos = getPosition(e);
      //         ctx.lineTo(pos.x, pos.y);
      //         ctx.stroke();
      //         e.preventDefault();
      //     }

      //     function stopDrawing() {
      //         drawing = false;
      //     }

      //     // Event listeners
      //     $(canvas).on('mousedown touchstart', startDrawing);
      //     $(canvas).on('mousemove touchmove', draw);
      //     $(canvas).on('mouseup touchend mouseout', stopDrawing);

      //     // Clear button
      //     $('#clearBtn').click(function() {
      //         ctx.clearRect(0, 0, canvas.width, canvas.height);
      //     });
      // }

let isSignatureDrawn = false; // global
let signaturePadHasPrefill = false; // true when old signature image is loaded into canvas
let consentSignatureTouched = false;
let consentSignatureCleared = false;

function clearSignaturePad() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (ctx) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    isSignatureDrawn = false;
    signaturePadHasPrefill = false;
    consentSignatureCleared = true;

    const $sigErr = $('.signature_div').find('.error-message').first();
    if ($sigErr.length) $sigErr.text('').hide();
}

function initSignatureCanvas(preloadedDataUrl = null) {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let drawing = false;
    isSignatureDrawn = false;
    signaturePadHasPrefill = false;
    consentSignatureTouched = false;
    consentSignatureCleared = false;

    // Prevent touch scrolling/gestures from stealing signature strokes on mobile.
    canvas.style.touchAction = 'none';

    ctx.strokeStyle = '#007bff';
    ctx.lineWidth = 2;

    // Load preloaded signature (for edit)
    if (preloadedDataUrl) {
        const img = new Image();
        img.onload = () => {
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            isSignatureDrawn = true; // mark signature as present
            signaturePadHasPrefill = true;
        };
        img.src = preloadedDataUrl;
    }

    function getPosition(e) {
        const rect = canvas.getBoundingClientRect();
        const evt = e.touches ? e.touches[0] : e;
        return { x: evt.clientX - rect.left, y: evt.clientY - rect.top };
    }

    function startDrawing(e) {
        clearSignatureError();
        consentSignatureTouched = true;
        consentSignatureCleared = false;
        drawing = true;
        const pos = getPosition(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        e.preventDefault();
    }

    function draw(e) {
        if (!drawing) return;
        const pos = getPosition(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        isSignatureDrawn = true; // mark signature as drawn
        consentSignatureTouched = true;
        consentSignatureCleared = false;
        e.preventDefault();
    }

    function stopDrawing() {
        drawing = false;
    }

    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseout', stopDrawing);
    canvas.addEventListener('touchstart', startDrawing, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    canvas.addEventListener('touchend', stopDrawing, { passive: false });

    const clearBtn = document.getElementById('clearBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            isSignatureDrawn = false; // reset for validation
            signaturePadHasPrefill = false;
            consentSignatureTouched = true;
            consentSignatureCleared = true;
        });
    }

    function clearSignatureError() {
        const $sigErr = $('.signature_div').find('.error-message').first();
        if ($sigErr.length) $sigErr.text('').hide();
    }
}


      document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('isEmployee');
        const userSelect = document.getElementById('users');
        const searchBox = document.getElementById('search_box');

        function normalizeGender(value) {
          const v = (value || '').toString().trim().toLowerCase();
          if (v === 'm' || v === 'male') return 'Male';
          if (v === 'f' || v === 'female') return 'Female';
          return '';
        }

        function parseAgeFromDob(dob) {
          if (!dob) return '';
          const birth = new Date(dob);
          if (isNaN(birth.getTime())) return '';
          const now = new Date();
          let age = now.getFullYear() - birth.getFullYear();
          const m = now.getMonth() - birth.getMonth();
          if (m < 0 || (m === 0 && now.getDate() < birth.getDate())) age--;
          return age >= 0 ? age : '';
        }

        function setSelectValue(selector, value) {
          if (value === null || value === undefined || value === '') return;
          $(selector).val(value).trigger('change');
        }

        function populateClientFromEmployee(profile) {
          if (!profile || typeof profile !== 'object') return;

          if (profile.title) setSelectValue('#title', profile.title);
          if (profile.first_name) $('#first_name').val(profile.first_name);
          if (profile.middle_name) $('#middle_name').val(profile.middle_name);
          if (profile.last_name) $('#last_name').val(profile.last_name);
          const normalizedGender = normalizeGender(profile.gender);
          if (normalizedGender) setSelectValue('#gender', normalizedGender);
          if (profile.dob) $('#dob').val(profile.dob);

          const resolvedAge = profile.age || parseAgeFromDob(profile.dob);
          if (resolvedAge !== null && resolvedAge !== undefined && resolvedAge !== '') {
            $('#age').val(resolvedAge);
          }

          if (profile.blood_type) setSelectValue('#blood_type', profile.blood_type);
          if (profile.email) $('#email').val(profile.email);
          if (profile.primary_phone) $('#primary_phone').val(profile.primary_phone).trigger('input');
          if (profile.secondary_phone) $('#secondary_phone').val(profile.secondary_phone).trigger('input');

          setSelectValue('#country', profile.country || 59);
          setSelectValue('#nationality', profile.nationality || 59);

          if (profile.region_city) {
            $('#region_city').val(profile.region_city).trigger('change');
            if (typeof fetchSubcities === 'function') {
              fetchSubcities();
              setTimeout(function () {
                setSelectValue('#zone_subcity', profile.zone_subcity);
              }, 500);
            } else {
              setSelectValue('#zone_subcity', profile.zone_subcity);
            }
          } else {
            setSelectValue('#zone_subcity', profile.zone_subcity);
          }

          if (profile.kebele) $('#kebele').val(profile.kebele);
          if (profile.house_number) $('#house_number').val(profile.house_number);
          if (profile.street_address) $('#street_address').val(profile.street_address);
          if (profile.occupation) setSelectValue('#occupation', profile.occupation);
          if (profile.marital_status) setSelectValue('#marital_status', profile.marital_status);
          if (profile.religion) setSelectValue('#religion', profile.religion);
          if (profile.emergency_name) $('#emergency_name').val(profile.emergency_name);
          if (profile.emergency_phone) $('#emergency_phone').val(profile.emergency_phone);
          if (profile.emergency_street_address) $('#emergency_street_address').val(profile.emergency_street_address);

          setSelectValue('#status', profile.status || 'Active');
          if (profile.registration_date) $('#registration_date').val(profile.registration_date);
        }

        function fetchEmployeeAndInitializeForm(userId) {
          if (!userId) return;
          $.ajax({
            url: `/spa_user_profile/${userId}`,
            type: 'GET',
            dataType: 'json',
            success: function (res) {
              if (res && res.success && res.data) {
                populateClientFromEmployee(res.data);
              }
            },
            error: function () {
              // Keep existing flow untouched; just notify user.
              if (typeof toastr !== 'undefined') {
                toastr.warning('Unable to auto-fill employee profile data.');
              }
            }
          });
        }

        checkbox.addEventListener('change', function () {
          const isChecked = this.checked;
          userSelect.disabled = !isChecked;
          searchBox.style.display = isChecked ? 'block' : 'none';
        });

        // If employee is selected while editing, switch to Add-New flow and reset fields.
        $(document).on('change', '#users', function () {
          const selectedUser = ($(this).val() || '').toString().trim();
          const isEmployeeChecked = $('#isEmployee').is(':checked');
          const isEditMode = ($('#add_clien_modal_title').text() || '').toLowerCase().includes('edit');

          if (!isEmployeeChecked || !selectedUser) return;

          const $form = $('#frm_client');

          if (isEditMode) {
            // Convert form from edit to add-new mode.
            $('#info_add_client').hide();
            $('#add_clien_modal_title').text('Add Client');
            $('#submit_client').html('Save');
            $form.find('#client_id').val('');

            // Reset key fields like add-new, but keep employee state and selected user.
            $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea').val('');
            $form.find('input[type="file"]').val('');
            $form.find('#profile_photo_text, #id_doc_text').val('No file chosen');
            $form.find('#existing_profile_photo, #existing_identification_document').val('');
            $form.find('#profile_photo_preview, #clientPicture, #clientPicture1, #clientPicture2')
                .attr('src', 'image/spa_placeholder_photo.png');
            $('#id_doc_preview').attr('src', 'image/identificaon_documnet_placeholder.png');
            $form.find('select').not('#users').val('').trigger('change');
            $form.find('input[type="checkbox"], input[type="radio"]').not('#isEmployee').prop('checked', false);
            $('#status').val('Active').trigger('change');
            $('#country').val(59).trigger('change.select2');
            $('#nationality').val(59).trigger('change.select2');

            // Re-apply employee selection.
            $('#isEmployee').prop('checked', true);
            $('#search_box').show();
            $('#users').prop('disabled', false).val(selectedUser).trigger('change.select2');
          }

          // Always fetch and initialize client form from selected employee profile.
          fetchEmployeeAndInitializeForm(selectedUser);
        });
      });
      document.addEventListener('DOMContentLoaded', function() {
          // Format both phone numbers identically
          function formatPhone(input) {
              let value = input.value.replace(/[^\d+]/g, '');

              // Ensure Ethiopian country code
              if (value.startsWith('251')) {
                  value = '+' + value;
              } else if (!value.startsWith('+251') && value.length > 3) {
                  value = '+251' + value;
              }

              // Format: +251-XXX-XX-XX-XX
              let formatted = value;
              if (value.length > 4) formatted = value.slice(0, 4) + '-' + value.slice(4);
              if (value.length > 7) formatted = formatted.slice(0, 8) + '-' + formatted.slice(8);
              if (value.length > 9) formatted = formatted.slice(0, 11) + '-' + formatted.slice(11);
              if (value.length > 11) formatted = formatted.slice(0, 14) + '-' + formatted.slice(14);
              formatted = formatted.slice(0, 17); // +251-XXX-XX-XX-XX

              input.value = formatted;
          }

          // Show toast notification
          function showToast(message, isError = true) {
              Toastify({
                  text: message,
                  duration: 3000,
                  gravity: "top",
                  position: "right",
                  backgroundColor: isError ? "#dc3545" : "#28a745",
                  stopOnFocus: true
              }).showToast();
          }

          // Phone number event listeners
          document.querySelectorAll('.phone-input').forEach(input => {
              input.addEventListener('input', function() {
                  formatPhone(this);
              });

              input.addEventListener('blur', function() {
                  if (this.value && !/^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(this.value)) {
                      this.setCustomValidity('Please use format: +251-XXX-XX-XX-XX');
                      showToast('Please use phone format: +251-XXX-XX-XX-XX');
                  } else {
                      this.setCustomValidity('');
                  }
              });
          });

          // Form submission validation
          document.querySelector('form').addEventListener('submit', function(e) {
              const primaryPhone = document.getElementById('primary_phone');
              const secondaryPhone = document.getElementById('secondary_phone');
              const emailInput = document.getElementById('email');

              // Validate primary phone
              if (!/^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(primaryPhone.value)) {
                  e.preventDefault();
                  showToast('Primary phone must be in format: +251-XXX-XX-XX-XX');
                  primaryPhone.focus();
                  return;
              }

              // Validate secondary phone if provided
              if (secondaryPhone.value && !/^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(secondaryPhone.value)) {
                  e.preventDefault();
                  showToast('Secondary phone must be in format: +251-XXX-XX-XX-XX');
                  secondaryPhone.focus();
                  return;
              }

              // Validate email if provided
              if (emailInput.value && !/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i.test(emailInput.value)) {
                  e.preventDefault();
                  showToast('Please enter a valid email address');
                  emailInput.focus();
              }
          });
      });
      function openAddClientModal() {
            window.__clientEditReturnOnClose = false;
            window.__clientEditReturnClientId = null;
            window.__clientEditSkipCloseReturn = false;
            $('#info_add_client').hide();
           const $form = $('#frm_client');


        // Update modal title and submit button
        $('#add_clien_modal_title').text('Add Client');
        $('#submit_client').html('Save');
        $('#client_id').val('');



        if (!$form.length) {
          console.error('Form with ID #frm_client not found');
          return;
        }

        // Reset form and clear validation errors
        $form[0].reset();
        clearValidationErrors($form);

        // Clear specific fields
        $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea').val('');
        $form.find('input[type="file"]').val('');

        // Reset file display texts
        $form.find('#profile_photo_text, #id_doc_text').val('No file chosen');

        // Clear existing file references
        $form.find('#existing_profile_photo, #existing_identification_document').val('');

        // Reset preview images
        $form.find('#profile_photo_preview, #clientPicture, #clientPicture1, #clientPicture2')
            .attr('src', 'image/spa_placeholder_photo.png');
        $('#id_doc_preview').attr('src', 'image/identificaon_documnet_placeholder.png');

        // Reset select elements
        $form.find('select').val('').trigger('change');
        if ($form.find('.select2').length) {
          $form.find('.select2').val('').trigger('change');
        }

        // Reset checkboxes and radios
        $form.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);

        // Reset client display info
        $('#loyaltyStatus').removeClass().addClass('badge');
        $('#clientName, #clientId').text('');

        // Handle employee-specific fields
        $form.find('#isEmployee').prop('checked', false);
        $form.find('#users').val('').trigger('change').prop('disabled', true);
        const today = new Date();
        const todayFormatted = today.toISOString().split('T')[0];
        // ? Set registration date (with fallback handling)
        const $regDate = $('#registration_date');
        if ($regDate.length) {
          $regDate.val(todayFormatted).attr({
            // 'min': todayFormatted,
            'value': todayFormatted
          });
        } else {
          console.warn('Registration date field not found');
        }

        // Focus first input field for better UX
        $form.find('input:visible:first').focus();
        $('#status').val('Active').trigger('change');


          $('#country').val(59).trigger('change.select2');
          $('#nationality').val(59).trigger('change.select2');
          const modalElement = document.getElementById('clientaddmoal');
          if (modalElement) {
              const modal = new bootstrap.Modal(modalElement, {
                  backdrop: 'static',
                  keyboard: false
              });
              modal.show();
          } else {
              console.error('Modal element with ID "addClientModal" not found.');
          }

      }
      function loadClientStatus() {
          $.ajax({
              url: "/get_client_status",
              type: "GET",
              success: function (response) {
                  // Update your stats dynamically

                  $("[data-stat='client_active']").text(response.client_active);
                  $("[data-stat='client_inactive']").text(response.client_inactive);
                  $("[data-stat='clients_total']").text(response.clients_total);
                  $("[data-stat='clients_draft']").text(response.clients_draft);
                  $("[data-stat='clients_void']").text(response.clients_void);
                  // if you add pending later
                  $("[data-stat='clients_pending']").text(response.clients_pending);
              },
              error: function () {
                  console.error("Failed to fetch client status");
              }
          });
      }
      function showMobileBlockOverlay(message) {
          const overlayId = 'mobileBlockUIOverlay';
          const safeMessage = message || 'Please Wait...';
          const existing = document.getElementById(overlayId);

          if (existing) {
              const msgNode = existing.querySelector('.mobile-blockui-message');
              if (msgNode) msgNode.textContent = safeMessage;
              return;
          }

          const overlay = document.createElement('div');
          overlay.id = overlayId;
          overlay.style.position = 'fixed';
          overlay.style.inset = '0';
          overlay.style.width = '100vw';
          overlay.style.height = '100dvh';
          overlay.style.background = 'rgba(0, 0, 0, 0.5)';
          overlay.style.zIndex = '2147483000';
          overlay.style.display = 'flex';
          overlay.style.alignItems = 'center';
          overlay.style.justifyContent = 'center';
          overlay.style.pointerEvents = 'auto';
          overlay.style.touchAction = 'none';

          overlay.innerHTML = `
            <div style="display:flex;align-items:center;gap:8px;color:#fff;font-size:1rem;text-align:center;padding:0 12px;">
              <span class="mobile-blockui-message">${safeMessage}</span>
              <span class="spinner-grow spinner-grow-sm text-white" role="status" aria-hidden="true"></span>
            </div>
          `;

          document.body.appendChild(overlay);
      }

      function hideMobileBlockOverlay() {
          const overlay = document.getElementById('mobileBlockUIOverlay');
          if (overlay && overlay.parentNode) {
              overlay.parentNode.removeChild(overlay);
          }
      }

      function blockUI(element, message) {
          const suppressUntil = Number(window.__suppressBlockUiUntil || 0);
          if (Date.now() < suppressUntil) return;

          const isSmallDevice = window.matchMedia('(max-width: 768px)').matches;
          if (isSmallDevice) {
              showMobileBlockOverlay(message);
              return;
          }

          const $target = (element && element.length) ? element : $('body');
          if (!$target.block) return;
          $target.block({
              message: `<div class="d-flex justify-content-center align-items-center">
                <p class="mr-50 mb-50">${message}</p>
                <div class="spinner-grow spinner-grow-sm text-white" role="status"></div>
              </div>`,
              css: {
                  backgroundColor: 'transparent',
                  color: '#fff',
                  border: '0',
                  zIndex: 2101
              },
              overlayCSS: {
                  opacity: 0.5,
                  zIndex: 2100
              },
          });
      }

      // Helper function to unblock UI
      function unblockUI(element) {
          hideMobileBlockOverlay();

          const $target = (element && element.length) ? element : $('body');
          if (!$target.unblock) return;
          $target.unblock();
      }

      $('#primary_phone, #secondary_phone').on('input change', function () {
          // Clear own error
          $(this).removeClass('is-invalid')
                .closest('.col-md-4')
                .find('.text-danger').remove();

          // Also clear the other phone field error if it exists
          $('#primary_phone, #secondary_phone').not(this).each(function () {
              $(this).removeClass('is-invalid')
                    .closest('.col-md-4')
                    .find('.text-danger').remove();
          });
      });
      document.getElementById('primary_phone').addEventListener('input', function (e) {
              let value = e.target.value;

            // Case 1: If the very first character is "0", replace with +251
            if (value === '0') {
                e.target.value = '+251';
                return;
            }

            // Case 2: If it starts with "+2510", remove the "0"
            if (value.startsWith('+2510')) {
                e.target.value = '+251' + value.slice(5);
            }
      });

      document.getElementById('secondary_phone').addEventListener('input', function (e) {
                    let value = e.target.value;

              // Case 1: If the very first character is "0", replace with +251
              if (value === '0') {
                  e.target.value = '+251';
                  return;
              }

              // Case 2: If it starts with "+2510", remove the "0"
              if (value.startsWith('+2510')) {
                  e.target.value = '+251' + value.slice(5);
              }
      });

      document.getElementById('serviceModal').addEventListener('click', function(e) {
          if (e.target.classList.contains('modal')) {
              let dialog = this.querySelector('.modal-dialog');
              dialog.classList.add('shake');
              setTimeout(() => dialog.classList.remove('shake'), 400);
          }
      });

      document.getElementById('serviceModal_clinet_info').addEventListener('click', function(e) {
          if (e.target.classList.contains('modal')) {
              let dialog = this.querySelector('.modal-dialog');
              dialog.classList.add('shake');
              setTimeout(() => dialog.classList.remove('shake'), 400);
          }
      });

      document.getElementById('clientaddmoal').addEventListener('click', function(e) {
          if (e.target.classList.contains('modal')) {
              let dialog = this.querySelector('.modal-dialog');
              dialog.classList.add('shake');
              setTimeout(() => dialog.classList.remove('shake'), 400);
          }
      });
// Webcam functionality (Adjusted for Bootstrap 4)
let videoStream = null;

function startWebcam() {
    const video = document.getElementById('video');
    $('#photoCaptureModal').modal('show'); // Bootstrap 4 syntax

    navigator.mediaDevices.getUserMedia({ video: true })
        .then(function(stream) {
            videoStream = stream;
            video.srcObject = stream;
            video.play();
        })
        .catch(function(err) {
            console.error('Error accessing webcam:', err);
            alert('Unable to access webcam. Please check permissions.');
            $('#photoCaptureModal').modal('hide');
        });
}

function stopWebcam() {
    if (videoStream) {
        videoStream.getTracks().forEach(track => track.stop());
        videoStream = null;
    }
    $('#photoCaptureModal').modal('hide'); // Bootstrap 4 syntax
}

function capturePhoto() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const context = canvas.getContext('2d');

    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    // Convert canvas to blob and create file
    canvas.toBlob(function(blob) {
        const file = new File([blob], 'captured_photo.jpg', { type: 'image/jpeg' });

        // Update the file input
        const fileInput = document.getElementById('profile_photo_input');
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInput.files = dataTransfer.files;

        // Update text display
        document.getElementById('profile_photo_text').value = file.name;

        // Update preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile_photo_preview').src = e.target.result;
            syncRemoveButtonVisibility('profile_photo_preview');
        };
        reader.readAsDataURL(file);

        stopWebcam();
    }, 'image/jpeg', 0.8); // 80% quality
}

// Remove image function (shared)
function removeImage(previewId, inputId, textId, placeholderSrc) {
    const preview = document.getElementById(previewId);
    const input = document.getElementById(inputId);
    const text = document.getElementById(textId);

    // Clear input
    const dt = new DataTransfer();
    input.files = dt.files;
    text.value = '';

    // Reset preview
    preview.src = placeholderSrc;

    // Hide remove button
    const removeBtn = preview.parentElement.querySelector('.remove-image-btn');
    if (removeBtn) {
        removeBtn.style.display = 'none';
    }
}

function isPlaceholderPreviewSrc(src) {
    const safeSrc = String(src || '').toLowerCase();
    return safeSrc.includes('spa_placeholder_photo.png') || safeSrc.includes('identificaon_documnet_placeholder.png');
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

// Close modal on escape or outside click (Bootstrap 4 event)
$(document).ready(function() {
    $('#photoCaptureModal').on('hidden.bs.modal', function () {
        stopWebcam();
    });
       initSignatureCanvas();  // attach event listeners
    toggleSignaturePad();   // apply initial manual/normal state
        // Initially hide the other checkboxes and signature div



      syncAllUploadRemoveButtons();
});

      $(document).ready(function () {



            // Function to toggle button visibility
          function toggleAddServiceButton(tabId) {
            const addServiceBtn = $('#Add_service_btn_add_concent');
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#concent_info')) {
              const clientsTableConcent = $('#concent_info').DataTable();
              clientsTableConcent.columns.adjust().draw(false);
            }
            if (tabId === 'home-tab') {
              addServiceBtn.show();
            } else {
              addServiceBtn.hide();
            }
          }

          // Expose for other handlers (e.g., modal open/reset flow)
          window.toggleAddServiceButton = toggleAddServiceButton;

          // Initial check: Show button if first tab is active
          toggleAddServiceButton('home-tab');

          $('#clientServiceTabs a[data-toggle="tab"]').on('click', function (e) {
            e.preventDefault();
            $(this).tab('show');
          });

          $('#clientServiceTabs_1 a[data-toggle="tab"]').on('click', function (e) {
            e.preventDefault();
            $(this).tab('show');
          });

          // Listen for tab change events
          $('#clientServiceTabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            const activeTabId = $(e.target).attr('id'); // Get the ID of the active tab
            toggleAddServiceButton(activeTabId);
          });

          // Re-sync button visibility whenever Client Info modal opens
          $('#clientInfoModal').on('shown.bs.modal', function () {
            const activeTabId = $('#clientServiceTabs a.nav-link.active').attr('id') || 'home-tab';
            toggleAddServiceButton(activeTabId);
            if ($('#clientDetailsCollapse').hasClass('show')) {
                setClientDetailsHeaderExpanded();
            } else {
                setClientDetailsHeaderCollapsed();
            }
          });
        //  $('div.row.justify-content-md-center h1').text('Clients');
             $('#clientDetailsAccordionToggle').html(
                'Collapse <i class="fas fa-minus-circle text-secondary"></i>'
            );

          function getClientDetailsHeaderSummary() {
              const clientId = ($('#clientId').text() || 'N/A').trim();
              const clientName = ($('#clientName').text() || 'N/A').trim();
              const clientAge = ($('#clientAge').text() || 'N/A').trim();
              const clientGender = ($('#clientGender').text() || 'N/A').trim();
              const clientBloodType = ($('#clientBloodType').text() || 'N/A').trim();
              const isMobile = window.matchMedia('(max-width: 767.98px)').matches;

              // Mobile collapsed header: data only, comma-separated.
              if (isMobile) {
                  return `${clientId}, ${clientName}, ${clientGender}, ${clientAge}, ${clientBloodType}`;
              }

              // Desktop/tablet collapsed header: labeled summary.
              return `Client ID: ${clientId}, Name: ${clientName}, Gender: ${clientGender}, Age: ${clientAge}, Blood Type: ${clientBloodType}`;
          }

          function setClientDetailsHeaderExpanded() {
              $('#clientDetailsHeaderTitle').html('<i class="far fa-info-circle"></i> Basic Information');
          }

          function setClientDetailsHeaderCollapsed() {
              const summary = $('<div>').text(getClientDetailsHeaderSummary()).html();
              $('#clientDetailsHeaderTitle').html(summary);
          }

          // Handle toggle events
          $('#clientDetailsCollapse')
          .on('show.bs.collapse', function () {
              setClientDetailsHeaderExpanded();

              $('#clientDetailsAccordionToggle').html(
                  'Collapse <i class="fas fa-minus-circle text-secondary"></i>'
              );

          })
          .on('hide.bs.collapse', function () {
              setClientDetailsHeaderCollapsed();

              $('#clientDetailsAccordionToggle').html(
                  'Expand <i class="fas fa-plus-circle text-secondary"></i>'
              );

          });

          // Do not show page loader when user only toggles Basic Information collapse.
          $(document).on('mousedown touchstart click', '#clientDetailsAccordionToggle, #clientInfoSection .card-header[data-target="#clientDetailsCollapse"]', function () {
              window.__suppressBlockUiUntil = Date.now() + 700;
          });

          $('#users').next('.select2-container').find('.select2-results__options').css('min-width', '300px');


          const dynamicHeight = Math.floor(window.innerHeight * 0.5) + "px";
          function initializeSearchHighlighting(table) {
              // Add highlight plugin if not exists (lightweight version)
              if (!$.fn.highlight) {
                  $.fn.highlight = function(searchText) {
                      return this.each(function() {
                          const element = $(this);
                          const text = element.text();
                          const regex = new RegExp(searchText, 'gi');

                          element.html(
                              text.replace(regex, match =>
                                  `<span class="highlight">${match}</span>`
                              )
                          );
                      });
                  };

                  $.fn.unhighlight = function() {
                      return this.find('span.highlight').each(function() {
                          $(this).replaceWith($(this).text());
                      }).end();
                  };
              }

              // Highlight all matching cells
              const highlightMatches = () => {
                  const searchTerm = table.search();
                  table.$('td, th').unhighlight(); // Clear previous highlights

                  if (searchTerm.trim() !== '') {
                      // Highlight in all cells (including headers if needed)
                      table.$('td').highlight(searchTerm);
                  }
              };

              // Set up event listeners
              table
                  .on('search.dt', highlightMatches)
                  .on('draw.dt', highlightMatches)
                  .on('page.dt', highlightMatches);
          }

          var cardSection = $('#page-block');
          // Keep no default selected row; select only after user click.
          var gblIndex = -1;
          function getConsentBlockTarget() {
              const consentModalContent = $('#concet_form_modal .modal-content:visible');
              if (consentModalContent.length) return consentModalContent;
              if (cardSection && cardSection.length) return cardSection;
              return $('body');
          }

          function syncClientTableMobileLabels(dtApi) {
              const labels = dtApi
                  .columns()
                  .header()
                  .toArray()
                  .map(function (th) {
                      return $(th).text().trim();
                  });

              dtApi.rows({ page: 'current' }).every(function () {
                  $(this.node()).find('td').each(function (index) {
                      $(this).attr('data-label', labels[index] || '');
                  });
              });
          }

          const clientTableFilters = {
              gender: '',
              loyalty: '',
              status: '',
              ageMin: '',
              ageMax: ''
          };

          function syncClientFilterStateFromUI() {
              const pickLastVal = (selector) => {
                  const $nodes = $(selector);
                  if (!$nodes.length) return '';
                  const val = $nodes.last().val();
                  if (Array.isArray(val)) {
                      return val.filter(function (v) {
                        return v !== '__all__' && v !== '__none__';
                      }).join(',');
                  }
                  if (val === '__all__' || val === '__none__') return '';
                  return val || '';
              };

              clientTableFilters.gender = pickLastVal('#clients-table_wrapper #filterGender, #filterGender');
              clientTableFilters.loyalty = pickLastVal('#clients-table_wrapper #filterLoyalty, #filterLoyalty');
              clientTableFilters.status = pickLastVal('#clients-table_wrapper #filterStatus, #filterStatus');
              clientTableFilters.ageMin = pickLastVal('#clients-table_wrapper #filterAgeMin, #filterAgeMin');
              clientTableFilters.ageMax = pickLastVal('#clients-table_wrapper #filterAgeMax, #filterAgeMax');
          }

          window.resolveClientAssetPath = function (rawValue, kind, gender) {
              const safeKind = (kind || 'picture').toLowerCase();
              const normalizedGender = (gender || 'Other').toString();
              const pictureFallback = `/image/${normalizedGender === 'Male'
                  ? 'avatar_male.png'
                  : normalizedGender === 'Female'
                      ? 'avatar_female.jpeg'
                      : 'placeholder.jpg'}`;
              const idFallback = '/image/identificaon_documnet_placeholder.png';

              if (!rawValue || String(rawValue).trim() === '') {
                  return safeKind === 'id' ? idFallback : pictureFallback;
              }

              let value = String(rawValue).trim();
              value = value.replace(/\\/g, '/');

              if (/^(https?:)?\/\//i.test(value) || /^(data:|blob:)/i.test(value)) {
                  return value;
              }

              if (value.startsWith('/')) {
                  return value;
              }

              value = value.replace(/^\.\//, '');

              if (value.startsWith('clients/')) {
                  return `/${value}`;
              }

              if (value.startsWith('storage/')) {
                  return `/${value}`;
              }

              if (value.startsWith('uploads/MemberPicture/')) {
                  return `/storage/${value}`;
              }

              if (safeKind === 'id') {
                  return value.includes('/') ? `/${value}` : `/clients/ids/${value}`;
              }

              return value.includes('/') ? `/${value}` : `/storage/uploads/MemberPicture/${value}`;
          };

          var table = $('#clients-table').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                fixedHeader: true,
                searchHighlight: true,
                // Keep a compact vertical viewport: about 5 table rows visible
                scrollY: '450px',
                scrollX: false,
                scrollCollapse: true, // Important for proper height management
                lengthMenu: [
                    [10, 25],
                    [10, 25],
                    [50, 100]
                ],
                "pagingType": "simple",
                language: {
                  emptyTable: "No Concent found",
                  info: "Showing _START_ to _END_ of _TOTAL_ services",
                  infoEmpty: "Showing 0 to 0 of 0 services",
                  paginate: {
                    next: '<span class="dt-text">Next</span><i class="fa-solid fa-chevron-right dt-icon"></i>',
                    previous: '<i class="fa-solid fa-chevron-left dt-icon"></i><span class="dt-text">Prev</span>'
                  }
                },
             pagingType: "simple",
              dom:
                  "<'row mb-2 align-items-center'<'col-12 custom-search'f>>" +
                  "<'row'<'col-sm-12'tr>>" +
                  "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
              buttons: [
                  {
                      text: '+ Add ',
                      className: 'btn btn-info addbutton',
                      init: function (dt, node, config) {
                          node.css('display', 'none'); // Hide the button
                      },
                      action: function (e, dt, node, config) {
                          var offcanvas = new bootstrap.Offcanvas(document.getElementById('addClientModal'));
                          // showAddClientModal();
                      }

                  }
              ],
              ajax: {
                  url: "{{ url('spa_show_clients') }}",
                  type: 'GET',
                  cache: false,
                  data: function (d) {
                    syncClientFilterStateFromUI();
                    d.filter_gender = clientTableFilters.gender;
                    d.filter_loyalty = clientTableFilters.loyalty;
                    d.filter_status = clientTableFilters.status;
                    d.filter_age_min = clientTableFilters.ageMin;
                    d.filter_age_max = clientTableFilters.ageMax;
                    d._cb = Date.now(); // prevent CDN/proxy/browser cache on cloud
                  },
                  beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                  complete: () => {
                    unblockUI(cardSection);
                      setFocus('#clients-table', gblIndex);
                  },
              },
              initComplete: function () {
                  const api = this.api();
                  api.columns.adjust();
                  if (api.fixedHeader && typeof api.fixedHeader.adjust === 'function') {
                      api.fixedHeader.adjust();
                  }
                  requestAnimationFrame(function () {
                      $('#clients-table').removeClass('dt-preload-hidden');
                  });
              },
              columns: [                    
                  {
                      data: null,
                      className: "text-center",
                      orderable: false,
                      searchable: false,
                      render: function (data, type, row, meta) {
                          // Show row number (accounts for pagination)
                          if (type === 'display') {
                              return meta.row + meta.settings._iDisplayStart + 1;
                          }
                          return '';
                      }
                  },
                  {
                   data: 'Picture',
                      orderable: false,
                      searchable: false,
                      className: "text-center",
                    //   render: function (data, type, row) {
                    //       // Gender-specific avatar images
                    //       const genderAvatars = {
                    //           'Male': 'avatar_male.png',
                    //           'Female': 'avatar_female.jpeg',
                    //           'Other': 'placeholder.jpg'
                    //       };

                    //       // Get gender from row data (case-insensitive)
                    //       const gender = (row.Gender || 'Other').charAt(0).toUpperCase() + (row.Gender || 'Other').slice(1).toLowerCase();
                    //       const avatarImage = genderAvatars[gender] || genderAvatars['Other'];
                    //       const avatarPath = `/image/${avatarImage}`;

                    //       // If image data exists and is not empty/null
                    //       if (data && data.trim() !== '') {
                    //           return `
                    //               <img src="${data}"
                    //                   alt="Client Image"
                    //                   class="client-image clickable-image"
                    //                   style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; cursor: pointer;"
                    //                   data-image="${data}"
                    //                   onerror="this.onerror=null;this.src='${avatarPath}'">`;
                    //       }
                    //       console.log(avatarPath);
                    //       // If no image exists, use gender-specific avatar
                    //       return `
                    //           <img src="${avatarPath}"
                    //               alt="Client Image"
                    //               class="client-image clickable-image"
                    //               style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"
                    //               data-image="${avatarPath}"
                    //               onerror="this.onerror=null;this.src='/public/image/placeholder.jpg'">`;
                    //   }
                    render: function (data, type, row) {

                        const genderAvatars = {
                            Male: 'avatar_male.png',
                            Female: 'avatar_female.jpeg',
                            Other: 'placeholder.jpg'
                        };
                    
                        const gender =
                            (row.Gender || 'Other')
                                .charAt(0).toUpperCase() +
                            (row.Gender || 'Other').slice(1).toLowerCase();
                    
                        const avatarPath = `/image/${genderAvatars[gender] || genderAvatars.Other}`;
                    
                        // Resolve image path for both local and cloud path formats.
                        const fullImagePath = resolveClientAssetPath(data, 'picture', row.Gender);
                    
                        return `
                            <img src="${fullImagePath}"
                                 class="client-image clickable-image"
                                 data-image="${fullImagePath}"
                                 style="width:50px;height:50px;border-radius:50%;object-fit:cover;cursor:pointer"
                                 onerror="this.onerror=null;this.src='${avatarPath}'">
                        `;
                    }

                  },
                  {
                      data: 'full_name',
                      title: "Client",
                      className: "text-center",
                      searchable: true,

                      render: function (data, type, row) {
                          return `
                          <div>
                              <small class="">${row.MemberId || ''}</small><br>
                              <strong>${row.full_name || ''}</strong>
                          </div>
                          `;

                      }
                  },
                  // {
                  //     data: 'Mobile',
                  //     className: 'text-center mobile-cell',
                  //     width: "12%",
                  //     render: function(data, type, row) {
                  //         if (type !== 'display') return data || '';

                  //         const isPrimaryValid = data && data.toLowerCase() !== 'n/a';
                  //         const hasSecondary = row.phone && row.phone !== data;

                  //         const primaryNumber = isPrimaryValid
                  //             ? `<a href="tel:${data}" class="primary-number">${data}</a>`
                  //             : '<span class="text-muted">N/A</span>';

                  //         const secondaryNumber = hasSecondary
                  //             ? `<div class="secondary-number">
                  //                     <small class="text-muted">Secondary:</small>
                  //                     <a href="tel:${row.phone}">${row.phone}</a>
                  //               </div>`
                  //             : '';

                  //         // If primary is N/A and secondary exists, show secondary first
                  //         if (!isPrimaryValid && hasSecondary) {
                  //             return `
                  //                 <div class="phone-container">
                  //                     ${secondaryNumber}
                  //                     ${primaryNumber}
                  //                 </div>
                  //             `;
                  //         }

                  //         // Default: primary first
                  //         return `
                  //             <div class="phone-container">
                  //                 ${primaryNumber}
                  //                 ${secondaryNumber}
                  //             </div>
                  //         `;
                  //     }
                  // // } ,
                  //   {
                  //     data: null,
                  //     className: 'text-center mobile-cell',

                  //     render: function(data, type, row) {
                  //       const primary = row.Mobile || '';
                  //       const secondary = row.phone || '';
                  //       // Display HTML
                  //       if (type === 'display') {
                  //           const primaryHTML = primary
                  //               ? `<div class="primary-number">${primary}</div>`
                  //               : `<div class="text-muted">N/A</div>`;

                  //           const secondaryHTML = (secondary && secondary !== primary)
                  //               ? `<div class="secondary-number"><span class="secondary-text">${secondary}</span></div>`
                  //               : '';

                  //           return `<div class="phone-container">${primaryHTML}${secondaryHTML}</div>`;
                  //       }

                  //       // For search/sort, return plain text
                  //       return [primary, secondary].filter(Boolean).join(' ');
                  //   }

                  // },
                   {
                      data: 'mobile_combined', // use the combined column from server
                      className: 'text-center mobile-cell',
                      render: function(data, type, row) {
                          if (type === 'display') {
                              const primary = row.Mobile || '';
                              const secondary = row.phone || '';

                              const primaryHTML = primary
                                  ? `<div class="primary-number">${primary}</div>`
                                  : `<div class="text-muted">N/A</div>`;

                              const secondaryHTML = (secondary && secondary !== primary)
                                  ? `<div class="secondary-number"><span class="secondary-text">${secondary}</span></div>`
                                  : '';

                              return `<div class="phone-container">${primaryHTML}${secondaryHTML}</div>`;
                          }

                          // For sorting/searching
                          return data;
                      }
                  }
                  ,
                  { data: 'Gender', className: "text-center" },
                  {
                      data: 'age',
                      className: "text-center",
                       searchable: true
                      // render: function(data, type, row) {
                      //     if (!data) return 'N/A';

                      //     // Calculate age using your helper
                      //     const age = calculateAge(data);

                      //     // Format DOB (optional: keep as is or prettify)
                      //     return `<span title="Age: ${age}">${data}</span>`;
                      // }
                  },
                  { data: 'subscribed_modules',
                   searchable: true,
                   className: "text-center" ,
                   title: "Wellness",
                   render: function(data) {
                        return data ? data.replace(/\n/g, '<br>') : 'N/A';
                    }

                  },
                  // {
                  //   data: 'LoyalityStatus',
                  //   className: "text-center",
                  //    searchable: true,
                  //   render: function (data) {
                  //     if (!data) return 'N/A';

                  //     // Map loyalty levels to colors and icons
                  //     const symbols = {
                  //       Diamond: { color: '#b9f2ff', emoji: '??', title: 'Top-tier loyalty member' },
                  //       Gold: { color: '#ffd700', emoji: '??', title: 'High-tier loyalty member' },
                  //       Silver: { color: '#c0c0c0', emoji: '??', title: 'Mid-tier loyalty member' },
                  //       Bronze: { color: '#cd7f32', emoji: '??', title: 'Entry-level loyalty member' }
                  //     };

                  //     const item = symbols[data] || { color: '#ccc', emoji: '?', title: 'Unknown level' };

                  //     return `
                  //       <span title="${item.title}" style="display: inline-flex; align-items: center; gap: 5px; color: ${item.color}; font-weight: bold;">
                  //         ${item.emoji} ${data}
                  //       </span>`;
                  //   }
                  // }
                  {
                        data: 'LoyalityStatus',
                        name: 'LoyalityStatus',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Bronze"){
                                return `<span class="badge bg-glow" style="background-color:#cd7f32 !important;color:#FFFFFF">${data}</span>`;
                            }
                            else if(data == "Silver"){
                                return `<span class="badge bg-glow" style="background-color:#c0c0c0 !important;color:#FFFFFF">${data}</span>`;
                            }
                            else if(data == "Gold"){
                                return `<span class="badge bg-glow" style="background-color:#ffd700 !important;color:#FFFFFF">${data}</span>`;
                            }
                            else if(data == "Platinum"){
                                return `<span class="badge bg-glow" style="background-color:#e5e4e2 !important;color:#000000">${data}</span>`;
                            }
                            else if(data == "Sapphire"){
                                return `<span class="badge bg-glow" style="background-color:#0f52ba !important;color:#FFFFFF">${data}</span>`;
                            }
                            else if(data == "Diamond"){
                                return `<span class="badge bg-glow" style="background-color:#b9f2ff !important;color:#FFFFFF">${data}</span>`;
                            }
                            else{
                                return `<span class="badge bg-glow" style="background-color:#000000 !important;color:#FFFFFF">${data}</span>`;
                            }
                        },
                        width:"12%"
                    },
                  {
                      data: 'status',
                      name: 'statuses.StatusName',
                      className: "text-center",
                      searchable: true,
                      render: function(data, type, row) {
                          const rawStatus = data ?? row?.Status ?? row?.status;
                          const statusText = formatStatusDisplay(rawStatus);
                          const normalizedStatus = statusText.toLowerCase();
                          let statusClass = 'status-badge';

                          if (normalizedStatus === 'active') {
                              statusClass += ' status-active';
                          } else if (normalizedStatus === 'inactive') {
                              statusClass += ' status-inactive';
                          } else if (normalizedStatus === 'pending') {
                              statusClass += ' status-pending';
                          } else if (normalizedStatus === 'draft') {
                              statusClass += ' status-draft';
                          } else if (normalizedStatus === 'verified') {
                              statusClass += ' status-verified';
                          } else if (normalizedStatus === 'submitted') {
                              statusClass += ' status-submitted';
                          } else if (normalizedStatus.startsWith('void')) {
                              statusClass += ' status-void';
                          } else if (normalizedStatus === 'return') {
                              statusClass += ' status-return';
                          } else if (normalizedStatus === 'confirmed') {
                              statusClass += ' status-confirmed';
                          } else if (normalizedStatus === 'cancelled' || normalizedStatus === 'canceled') {
                              statusClass += ' status-cancelled';
                          } else if (normalizedStatus === 'expired') {
                              statusClass += ' status-expired';
                          } else {
                              statusClass += ' bg-secondary';
                          }

                          return `<span class="${statusClass}">${statusText}</span>`;
                      }
                  },
                  {
                      data: null,
                      orderable: false,
                      searchable: false,
                      className: "text-center",
                      render: function (data, type, row) {
                          return `
                              <a class="clientInfoButton" href="javascript:void(0)"
                                data-id="${row.id}"
                                title="View Patient">
                                  <i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>

                              </a>`;
                      }
                  }
                  ,
                  { data: 'MemberId', className: "text-center", visible: false }

              ],
              drawCallback: function(settings) {
                  syncClientTableMobileLabels(this.api());

                      var api = this.api();
                    var headers = api.columns().header().toArray().map(h => $(h).text().trim());
                      this.api().columns().every(function() {
                        var column = this;
                        var header = $(column.header()).text().trim();

                        $(column.nodes()).each(function() {
                            $(this).attr('data-title', header);
                        });
                    });
                  // Highlight search terms
                  var body = $(this.api().table().body());
                  body.unhighlight();
                  var search = this.api().search();
                  if (search) {
                      body.highlight(search); // highlights matching text
                  }
              }

          });

          table.one('draw.dt', function () {
              table.columns.adjust();
              if (table.fixedHeader && typeof table.fixedHeader.adjust === 'function') {
                  table.fixedHeader.adjust();
              }
              $('#clients-table').removeClass('dt-preload-hidden');
          });

          function syncClientTableTitles(dtApi) {
              dtApi.columns().every(function () {
                  var header = $(this.header()).text().trim();
                  $(this.nodes()).each(function () {
                      $(this).attr('data-title', header);
                  });
              });
          }

          function adjustClientTableForViewport() {
              if (!$.fn.DataTable.isDataTable('#clients-table')) return;
              const api = $('#clients-table').DataTable();
              api.columns.adjust();
              if (api.fixedHeader && typeof api.fixedHeader.adjust === 'function') {
                  api.fixedHeader.adjust();
              }
              syncClientTableMobileLabels(api);
              syncClientTableTitles(api);
          }

          let clientTableResizeTimer = null;
          $(window).on('resize orientationchange', function () {
              clearTimeout(clientTableResizeTimer);
              clientTableResizeTimer = setTimeout(adjustClientTableForViewport, 120);
          });

          const clientMobileMq = window.matchMedia('(max-width: 768px)');
          if (typeof clientMobileMq.addEventListener === 'function') {
              clientMobileMq.addEventListener('change', adjustClientTableForViewport);
          } else if (typeof clientMobileMq.addListener === 'function') {
              clientMobileMq.addListener(adjustClientTableForViewport);
          }

          function setFocus(targetTableId, index) {
                        if (typeof index !== 'number' || index < 0) return;
                        const $rows = $(targetTableId + ' tbody > tr');
                        if (index >= $rows.length) return;
                        $rows.removeClass('selected');
                        $($rows[index]).addClass('selected');
                    }
                    $('#clients-table tbody').on('click', 'tr', function() {
                        $('#clients-table tbody > tr').removeClass('selected');
                        $(this).addClass('selected');
                        gblIndex = $(this).index();
          });


          table.on('select', function (e, dt, type, indexes) {
              const data = table.rows(indexes).data().toArray();
              data.forEach(row => selectedClientIds.add(row.id));
          });

          table.on('deselect', function (e, dt, type, indexes) {
              const data = table.rows(indexes).data().toArray();
              data.forEach(row => selectedClientIds.delete(row.id));
          });


          initializeSearchHighlighting(table);
          // Helper function to calculate age from DOB
          function calculateAge(dob) {
              const birthDate = new Date(dob);
              const diff = Date.now() - birthDate.getTime();
              const ageDate = new Date(diff);
              return Math.abs(ageDate.getUTCFullYear() - 1970);
          }

          // Helper function to format phone numbers
          function formatPhoneNumber(phone) {
              if (!phone) return '';
              // Simple formatting - adjust as needed
              return phone.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
          }

          $('#clients-table').on('processing.dt', function(e, settings, processing) {
              if (processing) {
                  // Show custom loader if needed
                  $('#clients-table').css('position', 'relative');
                  $('.dataTables_processing').css({
                      'position': 'absolute',
                      'top': '50%',
                      'left': '50%',
                      'transform': 'translate(-50%, -50%)'
                  });
              }
          });

          $(document).on('click', '.clickable-image', function() {
              const imageUrl = $(this).data('image');
              Swal.fire({
                  imageUrl: imageUrl,
                  imageAlt: 'Client Image',
                  imageWidth: '80%',
                  imageHeight: 'auto',
                  showConfirmButton: false,
                  showCloseButton: true,
                  padding: '1rem',
                  background: 'rgba(4, 5, 0, 0.9)', // Dark background for better image visibility
                  customClass: {
                      container: 'swal-image-container',
                      popup: 'swal-image-popup'
                  }
              });
          });

          // Handle click on client form images
          $(document).on('click', '.clickable-image_client_form', function() {
              const imageUrl = $(this).attr('src');

              // Only show if it's not the placeholder image
              if (!imageUrl.includes('placeholder')) {
                  Swal.fire({
                      imageUrl: imageUrl,
                      imageAlt: 'Client Image',
                      imageWidth: '80%',
                      imageHeight: 'auto',
                      showConfirmButton: false,
                      showCloseButton: true,
                      padding: '1rem',
                      background: 'rgba(4, 5, 0, 0.9)',
                      customClass: {
                          container: 'swal-image-container',
                          popup: 'swal-image-popup'
                      }
                  });
              }
          });

          // Handle action button clicks
          $('#clients-table').on('click', '.view-client', function () {
              var id = $(this).data('id');
              // Implement view logic (e.g., fetch client details via AJAX)
              console.log('View client ID:', id);
          });

          $('#clients-table').on('click', '.edit-client', function () {
              var id = $(this).data('id');
              // Implement edit logic (e.g., open edit modal with client data)
              console.log('Edit client ID:', id);
          });


          $('#clients-table').on('click', '.delete-client', function () {
              var id = $(this).data('id');
              // Implement delete logic (e.g., confirm deletion and send AJAX request)
              console.log('Delete client ID:', id);
          });


          $('.custom-search').html(`
            <div class="client-inline-filters">
              <div class="col-xl-3 col-lg-3 col-md-3 client-filter-item">
                <input type="text" id="customSearchBox" class="form-control" placeholder="Search clients...">
              </div>
              <div class="col-xl-3 col-lg-3 col-md-3 client-filter-item">
                <select id="filterGender" class="selectpicker w-100 show-tick" multiple
                  data-live-search="true" data-actions-box="true"
                  data-selected-text-format="count > 0"
                  data-count-selected-text="Gender ({0})"
                  data-none-selected-text="Gender"
                  data-style="btn btn-outline-secondary waves-effect">
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </div>
              <div class="col-xl-3 col-lg-3 col-md-3 client-filter-item">
                <select id="filterLoyalty" class="selectpicker w-100 show-tick" multiple
                  data-live-search="true" data-actions-box="true"
                  data-selected-text-format="count > 0"
                  data-count-selected-text="Loyalty ({0})"
                  data-none-selected-text="Loyalty"
                  data-style="btn btn-outline-secondary waves-effect">
                  <option value="Bronze">Bronze</option>
                  <option value="Silver">Silver</option>
                  <option value="Gold">Gold</option>
                  <option value="Platinum">Platinum</option>
                  <option value="Sapphire">Sapphire</option>
                  <option value="Diamond">Diamond</option>
                </select>
              </div>
              <div class="col-xl-3 col-lg-3 col-md-3 client-filter-item">
                <select id="filterStatus" class="selectpicker w-100 show-tick" multiple
                  data-live-search="true" data-actions-box="true"
                  data-selected-text-format="count > 0"
                  data-count-selected-text="Status ({0})"
                  data-none-selected-text="Status"
                  data-style="btn btn-outline-secondary waves-effect">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>
              <div class="col-xl-3 col-lg-3 col-md-3 client-filter-item">
                <input type="number" id="filterAgeMin" min="0" class="form-control client-filter-age" placeholder="Age min">
              </div>
              <div class="col-xl-3 col-lg-3 col-md-3 client-filter-item">
                <input type="number" id="filterAgeMax" min="0" class="form-control client-filter-age" placeholder="Age max">
              </div>
            </div>
          `);

          function repopulateClientFilterOptions() {
            const setOptions = (selector, options) => {
              const $el = $(selector);
              if (!$el.length) return;
              $el.empty();
              options.forEach(function (opt) {
                $el.append(`<option value="${opt.value}">${opt.label}</option>`);
              });
            };

            setOptions('#filterGender', [
              { value: 'Male', label: 'Male' },
              { value: 'Female', label: 'Female' },
              { value: 'Other', label: 'Other' },
              { value: 'Unknown', label: 'Unknown' }
            ]);

            setOptions('#filterLoyalty', [
              { value: 'Bronze', label: 'Bronze' },
              { value: 'Silver', label: 'Silver' },
              { value: 'Gold', label: 'Gold' },
              { value: 'Platinum', label: 'Platinum' },
              { value: 'Sapphire', label: 'Sapphire' },
              { value: 'Diamond', label: 'Diamond' },
              { value: 'None', label: 'None' },
              { value: 'N/A', label: 'N/A' }
            ]);

            setOptions('#filterStatus', [
              { value: 'Active', label: 'Active' },
              { value: 'Inactive', label: 'Inactive' }
            ]);
          }

          function ensureClientFilterOptionsAndSelect2() {
            const needsRepopulate =
              !$('#filterGender option').length ||
              !$('#filterLoyalty option').length ||
              !$('#filterStatus option').length;

            if (needsRepopulate) {
              repopulateClientFilterOptions();
            }

            initClientFilterMultiSelect('#filterGender', 'Gender');
            initClientFilterMultiSelect('#filterLoyalty', 'Loyalty');
            initClientFilterMultiSelect('#filterStatus', 'Status');
          }
$('.client-filter-select').on('select2:select select2:unselect change', function () {
    const $select = $(this);

    setTimeout(function () {
        syncClientFilterOptionTicks($select);
    }, 10);
});
          function initClientFilterMultiSelect(selector, placeholderText) {
            const $el = $(selector);
            if (!$el.length) return;

            // Prefer bootstrap-select for clients filters when available
            if ($.fn.selectpicker && $el.hasClass('selectpicker')) {
              try {
                $el.selectpicker('destroy');
              } catch (e) {}
              $el.selectpicker({
                liveSearch: true,
                actionsBox: true
              });
              const currentVals = $el.val() || [];
              if (!currentVals.length) {
                $el.val([]);
              }
              $el.selectpicker('render');
              $el.selectpicker('refresh');
              return;
            }

            if (!$.fn.select2) return;
            $el.find('option[value="__all__"], option[value="__none__"]').remove();

            try {
              if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
              }
            } catch (e) {}

            // Hard cleanup in case a previous init left orphan wrappers
            $el.removeAttr('data-select2-id');
            $el.parent().find('> span.select2').remove();
            $el.siblings('span.select2').remove();
            $el.nextAll('span.select2').remove();

            $el.select2({
              width: '100%',
              dropdownCssClass: 'client-filter-dropdown',
              placeholder: placeholderText,
              closeOnSelect: false,
              allowClear: false,
              minimumResultsForSearch: 0,
              escapeMarkup: function (markup) { return markup; },
            templateResult: function (data) {
                if (!data.id) return data.text;

                const selectedValues = ($(data.element).parent().val() || []).map(String);
                const isSelected = selectedValues.includes(String(data.id));

                return $(
                    `<span class="client-filter-option">
                        <span>${data.text}</span>
                        <span class="tick" style="visibility:${isSelected ? 'visible' : 'hidden'}">&#10003;</span>
                    </span>`
                );
            }
            });

            updateClientFilterCaption($el, placeholderText);
            setTimeout(function () {
              updateClientFilterCaption($el, placeholderText);
            }, 0);
          }

          function updateClientFilterCaption($select, captionText) {
            if (!$select || !$select.length) return;
            const label = captionText;
            const $selection = $select
              .siblings('span.select2')
              .find('.select2-selection--multiple');
            if ($selection.length) $selection.attr('data-caption', label);
          }

          function updateClientBulkActionChecks($select) {
            if (!$select || !$select.length) return;
            const $dropdown = $('.select2-container--open .select2-dropdown').last();
            if (!$dropdown.length) return;
            $dropdown.find('.client-filter-select-all, .client-filter-deselect-all').removeClass('is-active');
          }

function syncClientFilterOptionTicks($select) {

    const selectedVals = new Set(
        ($select.val() || []).map(String)
    );

    $('.client-filter-dropdown .select2-results__option').each(function () {

        const $opt = $(this);
        const data = $opt.data('data');

        if (!data || data.id == null) return;

        const isSelected = selectedVals.has(String(data.id));

        if (isSelected) {
            $opt.attr('aria-selected', 'true');
            $opt.addClass('is-selected');
            $opt.find('.tick').css('visibility', 'visible');
        } else {
            $opt.attr('aria-selected', 'false');
            $opt.removeClass('is-selected');
            $opt.find('.tick').css('visibility', 'hidden');
        }

    });
  
}

          let activeClientFilterId = null;

          // Native capture listener: reliably close open filter on outside click.
          if (!window.__clientFilterOutsideCloseBound) {
            window.__clientFilterOutsideCloseBound = true;
            document.addEventListener('mousedown', function (event) {
              if (!activeClientFilterId) return;
              const target = event.target;
              const clickedInsideFilterUi =
                target.closest('#clients-table_wrapper .select2-container') ||
                target.closest('.select2-container--open .select2-dropdown') ||
                target.closest('.client-filter-bulk-actions') ||
                target.closest('.client-filter-custom-search-wrap');
              if (clickedInsideFilterUi) return;

              const el = document.getElementById(activeClientFilterId);
              if (el && $(el).hasClass('select2-hidden-accessible')) {
                try { $(el).select2('close'); } catch (e) {}
              }
            }, true);
          }

          ensureClientFilterOptionsAndSelect2();

          $(document).on('click', '#filterGender, #filterLoyalty, #filterStatus', function () {
            if (!$(this).find('option').length) {
              ensureClientFilterOptionsAndSelect2();
            }
          });

          $(document).on('select2:open', '#filterGender, #filterLoyalty, #filterStatus', function () {
            const $select = $(this);
            activeClientFilterId = this.id;
            const $dropdown = $('.select2-container--open .select2-dropdown').last();

            if (!$dropdown.find('.client-filter-custom-search-wrap').length) {
              $dropdown.prepend(`
                <div class="client-filter-custom-search-wrap">
                  <input type="text" class="client-filter-custom-search" placeholder="Search options...">
                </div>
              `);
            }

            if (!$dropdown.find('.client-filter-bulk-actions').length) {
              $dropdown.prepend(`
                <div class="client-filter-bulk-actions">
                  <button type="button" class="client-filter-select-all">Select All</button>
                  <button type="button" class="client-filter-deselect-all">Deselect All</button>
                </div>
              `);
            }

            $dropdown.data('ownerSelectId', $select.attr('id'));
            const captionMap = { filterGender: 'Gender', filterLoyalty: 'Loyalty', filterStatus: 'Status' };
            updateClientFilterCaption($select, captionMap[$select.attr('id')] || '');
            updateClientBulkActionChecks($select);
            syncClientFilterOptionTicks($select);
            setTimeout(function () {
              $dropdown.find('.client-filter-custom-search').trigger('focus');
              syncClientFilterOptionTicks($select);
            }, 0);
          });

          $(document).on('keydown', '.client-filter-custom-search', function (e) {
            e.stopPropagation();
          });

          $(document).on('input keyup', '.client-filter-custom-search', function () {
            const raw = (this.value || '');
            const qnorm = raw.toLowerCase().trim().replace(/\s+/g, ' ');
            const $dropdown = $(this).closest('.select2-dropdown');

            // Propagate to Select2 native search first
            const $nativeSearch = $dropdown.find('.select2-search__field');
            if ($nativeSearch.length) {
              try {
                $nativeSearch.val(raw);
                $nativeSearch[0].dispatchEvent(new Event('input', { bubbles: true }));
              } catch (e) {}
            }

            // Manual fallback: show only matching option items (and hide non-matching group headers)
            const $all = $dropdown.find('.select2-results__option');
            $all.each(function () {
              const $opt = $(this);
              const role = ($opt.attr('role') || '').toLowerCase();
              const isItem = role === 'treeitem' || role === 'option';
              if (!isItem) {
                // keep for now; will decide visibility after scanning child items
                $opt.data('__shouldShow', false);
                return;
              }

              // Prefer Select2 data clean text when available
              const data = $opt.data('data');
              const label = (data && data.text) ? String(data.text).toLowerCase().replace(/\s+/g, ' ').trim() : String($opt.text()).toLowerCase().replace(/\s+/g, ' ').trim();
              const matches = !qnorm || label.indexOf(qnorm) !== -1;
              $opt.toggle(matches);
            });

            // Hide presentation rows (groups) that have no visible child items following them
            $all.each(function () {
              const $row = $(this);
              const role = ($row.attr('role') || '').toLowerCase();
              const isItem = role === 'treeitem' || role === 'option';
              if (isItem) return;

              // scan following siblings until next presentation row or end
              let anyVisible = false;
              let $next = $row.next();
              while ($next.length) {
                const r = ($next.attr('role') || '').toLowerCase();
                const item = r === 'treeitem' || r === 'option';
                if (!item) break; // stop when hit next presentation/group
                if ($next.is(':visible')) { anyVisible = true; break; }
                $next = $next.next();
              }
              $row.toggle(anyVisible);
            });

            // If no matching item, show Select2 'no results' disabled row if present
            const anyMatch = $dropdown.find('.select2-results__option[role="treeitem"], .select2-results__option[role="option"]').filter(':visible').length > 0;
            const $disabled = $dropdown.find('.select2-results__option--disabled');
            if ($disabled.length) {
              $disabled.toggle(!anyMatch);
            }
          });

          // Enter on custom search selects first visible matching option.
          $(document).on('keydown', '.client-filter-custom-search', function (e) {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            e.stopPropagation();
            const $dropdown = $(this).closest('.select2-dropdown');
            const $first = $dropdown.find('.select2-results__option[role="treeitem"]:visible').first();
            if ($first.length) {
              $first.trigger('mouseup');
            }
          });

          $(document).on('select2:close select2:select select2:unselect', '#filterGender, #filterLoyalty, #filterStatus', function () {
            if (activeClientFilterId === this.id) {
              activeClientFilterId = null;
            }
            const captionMap = { filterGender: 'Gender', filterLoyalty: 'Loyalty', filterStatus: 'Status' };
            const $self = $(this);
            updateClientFilterCaption($self, captionMap[$self.attr('id')] || '');
            setTimeout(function () {
              syncClientFilterOptionTicks($self);
            }, 0);
          });

            $(document).on('mousedown click', '.client-filter-select-all', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const $dropdown = $(this).closest('.select2-dropdown');
                const ownerId = $dropdown.data('ownerSelectId');
                if (!ownerId) return;

                const $select = $('#' + ownerId);

                const allValues = $select.find('option:not(:disabled)').map(function () {
                    return this.value;
                }).get().filter(v => v && v !== '__all__' && v !== '__none__');

                $select.find('option').prop('selected', false);
                allValues.forEach(v => {
                    $select.find('option[value="' + v.replace(/"/g, '\\"') + '"]').prop('selected', true);
                });

                $select.trigger('change').trigger('change.select2');

                updateClientFilterCaption($select, {
                    filterGender: 'Gender',
                    filterLoyalty: 'Loyalty',
                    filterStatus: 'Status'
                }[ownerId] || '');

                updateClientBulkActionChecks($select);

                setTimeout(() => {
                    syncClientFilterOptionTicks($select);
                
                }, 20);
                setTimeout(() => {
                    $('.client-filter-dropdown .select2-results__option').first().trigger('mouseup');
                    
                }, 20);
            });


            $(document).on('mousedown click', '.client-filter-deselect-all', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const $dropdown = $(this).closest('.select2-dropdown');
                const ownerId = $dropdown.data('ownerSelectId');
                if (!ownerId) return;

                const $select = $('#' + ownerId);

                $select.find('option').prop('selected', false);

                $select.trigger('change').trigger('change.select2');

                updateClientFilterCaption($select, {
                    filterGender: 'Gender',
                    filterLoyalty: 'Loyalty',
                    filterStatus: 'Status'
                }[ownerId] || '');

                updateClientBulkActionChecks($select);

                setTimeout(() => {
                    syncClientFilterOptionTicks($select);
                }, 20);
                setTimeout(() => {
                $select.val(null).trigger('change');

                $('.client-filter-dropdown .select2-results__option').each(function () {
                        $(this)
                            .attr('aria-selected', 'false')
                            .removeClass('select2-results__option--selected is-selected');

                        $(this).find('.tick').css('visibility', 'hidden');
                    });
                }, 20);
            });

            $('.client-filter-select').on('select2:open', function () {
                const $container = $(this).next('.select2-container');
                const width = $container.outerWidth();

                setTimeout(function () {
                    $('.select2-container--open .select2-dropdown').css({
                        width: width + 'px'
                    });
                }, 0);
            });
          $(document).on('change', '#filterGender, #filterLoyalty, #filterStatus', function () {
            const $select = $(this);
            const captionMap = {
              filterGender: 'Gender',
              filterLoyalty: 'Loyalty',
              filterStatus: 'Status'
            };
            updateClientFilterCaption($select, captionMap[$select.attr('id')] || '');
            setTimeout(function () {
              syncClientFilterOptionTicks($select);
            }, 0);
            updateClientBulkActionChecks($select);
            syncClientFilterOptionTicks($select);
          });


          let searchTimeout;
          $(document).on('keyup input', '#customSearchBox', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
              table.search(this.value).draw();
            }, 300); // delay search by 300ms
          });

          function reloadClientsWithFilters() {
            if (!$.fn.DataTable.isDataTable('#clients-table')) return;
            syncClientFilterStateFromUI();
            table.draw();
          }

          $(document).on('change', '#filterGender, #filterLoyalty, #filterStatus', function () {
            reloadClientsWithFilters();
          });

          $(document).on('changed.bs.select', '#filterGender, #filterLoyalty, #filterStatus', function () {
            reloadClientsWithFilters();
          });

          $(document).on('input change keyup', '#filterAgeMin, #filterAgeMax', function () {
            reloadClientsWithFilters();
          });
            // Update file input text when a file is selected
          $('input[type="file"]').on('change', function() {
                const fileName = this.files[0]?.name || 'No file chosen';
                $(this).closest('.input-group').find('input[type="text"]').val(fileName);
          });

          $(document).on('click', '[data-toggle="collapse"]', function() {
            // Get the parent row
            const $row = $(this).closest('tr');

            // Check if this is the expand or collapse action
            const isExpanding = $row.next('tr').hasClass('collapse');

            // Adjust columns based on state
            if (isExpanding) {
              // When expanding - adjust column widths
              table.columns.adjust().draw();

              // Optional: Add specific class to parent row
              $row.addClass('expanded-row');
            } else {
              // When collapsing - reset adjustments
              table.columns.adjust();

              // Optional: Remove specific class
              $row.removeClass('expanded-row');
            }

            // Optional: Redraw to ensure proper rendering
            setTimeout(() => {
              table.columns.adjust().draw();
            }, 350); // Match this delay to your collapse animation duration
          });


        // Preview image when file is selected
        $('#profile_photo_input').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#profile_photo_preview').attr('src', event.target.result);
                    $('#profile_photo_text').val(file.name);
                    syncRemoveButtonVisibility('profile_photo_preview');
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview ID document when file is selected
        $('#id_doc_input').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#id_doc_preview').attr('src', event.target.result);
                    $('#id_doc_text').val(file.name);
                    syncRemoveButtonVisibility('id_doc_preview');
                }
                reader.readAsDataURL(file);
            }
        });

        //concent code

            // Initialize description boxes
          function initDescriptionBoxes() {
              $('input[type="checkbox"], input[type="radio"]').each(function() {
                  toggleDescription($(this));
              });
          }

          // Toggle description visibility
          function toggleDescription(input) {
              const container = input.closest('.form-option-container');
              if (!container.length) return;

              const description = container.find('.option-description');
              if (!description.length) return;

              if (input.is(':checked')) {
                  description.addClass('active');

                  // For radios, hide other descriptions
                  if (input.attr('type') === 'radio') {
                      const groupName = input.attr('name');
                      $(`input[type="radio"][name="${groupName}"]`).not(input).each(function() {
                          $(this).closest('.form-option-container')
                                .find('.option-description')
                                .removeClass('active');
                      });
                  }
              } else {
                  description.removeClass('active');
              }
          }

          // Initialize on page load
          initDescriptionBoxes();

          // Handle clicks on options
          $('.form-option-container').on('click', function(e) {
              if ($(e.target).is('textarea')) return;

              const input = $(this).find('input[type="checkbox"], input[type="radio"]');
              if (input.attr('type') === 'checkbox') {
                  input.prop('checked', !input.prop('checked'));
              }
              input.trigger('change');
          });

          // Handle input changes
          $('input[type="checkbox"], input[type="radio"]').on('change', function() {
              toggleDescription($(this));
          });
      });

        // Click handler: fetch face id for client and show in alert/toastr
            // $(document).on('click', '#btn-get-face-id', function(e) {
            //     e.preventDefault();

            //     var clientId =  $('#clientIdInput').val();
            //     if (!clientId) return toastr.error('Client id not found');
            //     var registerForm = $("#clientInfoForm");
            //     var formData = registerForm.serialize();


            //     $.ajax({
            //         url: '/get-face-id/' + clientId,
            //         method: 'GET',
            //         data: formData,
            //         beforeSend: () => blockUI(cardSection, 'Getting FaceId Please Wait...'),
            //         complete: () => {
            //             unblockUI(cardSection);
            //         },
            //         success: function(res) {
            //             if (res.catcherrors) {
            //                 $('#btn-get-face-id').text('Get FaceID');
            //                 $('#btn-get-face-id').prop("disabled", false);
            //                 toastr.error('Please contact administrator!');
            //             }
            //             else if (res.success) {
            //                 var pic = res.success.pic;
            //                 var picfl = res.picflag;
            //                 if(parseInt(res.res_code) == 464){
            //                     $('#previewImg').attr("src","");
            //                     $('#previewImg').attr("alt","Face ID not found");
            //                     toastr.warning("Face ID not found");
            //                 }
            //                 else if(parseInt(res.res_code) == 200){
            //                     $('#previewImg').attr("src",pic);
            //                     $('#btn-get-face-id').text('Get FaceID');
            //                     $('#btn-get-face-id').prop("disabled", false);
            //                     toastr.success("Successful");
            //                 }
            //             }
            //         },
            //         error: function(xhr) {
            //             unblockUI(cardSection);
            //             toastr.error('Request failed');
            //         }
            //     });
            // });

            $(document).on('click', '#btn-get-face-id', function(e) {
                e.preventDefault();

                var clientId = $('#clientIdInput').val();
                if (!clientId) {
                    toastr.error('Client id not found');
                    return;
                }

                // FIRST ? Check module
                $.ajax({
                    url: `/module_check/${clientId}`,
                    method: 'GET',
                    success: function(response) {

                        // If module DOES NOT exist ? STOP everything
                        if (response == 0) {
                            toastr.options = {
                                "positionClass": "toast-top-center",
                                "closeButton": true,
                                "progressBar": true,
                                "timeOut": "3000"
                            };

                            toastr.error('Module does not exist. You cannot proceed.');

                            return; // Stop here
                        }

                        // ? If module exists ? THEN call get-face-id
                        $.ajax({
                            url: '/get-face-id/' + clientId,
                            method: 'GET',
                            data: $("#clientInfoForm").serialize(),
                            beforeSend: () => blockUI(cardSection, 'Getting FaceId Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                            },
                            success: function(res) {

                                if (res.catcherrors) {
                                    toastr.error('Please contact administrator!');
                                    return;
                                }

                                if (parseInt(res.res_code) === 464) {
                                    $('#previewImg').attr("src", "");
                                    $('#previewImg').attr("alt", "Face ID not found");
                                    toastr.warning("Face ID not found");
                                    return;
                                }

                                if (parseInt(res.res_code) === 200) {
                                    $('#previewImg').attr("src", res.success.pic);
                                    toastr.success("Successful");
                                }
                            },
                            error: function() {
                                toastr.error('Request failed');
                            }
                        });

                    },
                    error: function() {
                        toastr.error('Server error occurred.');
                    }
                });

            });


            // Click handler: fetch fingerprint id for client
            // $(document).on('click', '#btn-get-fingerprint', function(e) {
            //     e.preventDefault();
            //     var clientId =  $('#clientIdInput').val();
            //     if (!clientId) return toastr.error('Client id not found');
            //     var registerForm = $("#clientInfoForm");
            //     var formData = registerForm.serialize();
            //     $.ajax({
            //         url: '/get-fingerprint/' + clientId,
            //         method: 'GET',
            //         data: formData,
            //         beforeSend: () => blockUI(cardSection, 'Getting Fingerprint Please Wait...'),
            //         complete: () => {
            //             unblockUI(cardSection);
            //         },
            //         success: function(res) {
            //             if (res.catcherrors) {
            //                 $('#btn-get-fingerprint').text('Get Fingerprint');
            //                 $('#btn-get-fingerprint').prop("disabled", false);
            //                 toastr.error('Please contact administrator!');
            //             }
            //             else if (res.success) {

            //                 if(parseInt(res.res_code) == 464){
            //                     $('#btn-get-fingerprint').text('Get Fingerprint');
            //                     $('#btn-get-fingerprint').prop("disabled", false);
            //                     toastr.warning("Fingerprint not found!");
            //                 }
            //                 else if(parseInt(res.res_code) == 200){
            //                     var total_fp = 0;
            //                     total_fp += getFingerPrintStatus(res.success.info.LeftThumb, "leftthumblbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.LeftIndex, "leftindexlbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.LeftMiddle, "leftmiddlelbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.LeftRing, "leftringlbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.LeftPinky, "leftpinkylbl");

            //                     total_fp += getFingerPrintStatus(res.success.info.RightThumb, "rightthumblbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.RightIndex, "rightindexlbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.RightMiddle, "rightmiddlelbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.RightRing, "rightringlbl");
            //                     total_fp += getFingerPrintStatus(res.success.info.RightPinky, "rightpinkylbl");
            //                     $('#btn-get-fingerprint').text('Get Fingerprint');
            //                     $('#btn-get-fingerprint').prop("disabled", false);
            //                     toastr.success(`<b>${total_fp}</b> Fingerprint(s) found!`);
            //                 }
            //             }
            //         },
            //         error: function(xhr) {
            //             unblockUI(cardSection);
            //             toastr.error('Request failed');
            //         }
            //     });
            // });
            $(document).on('click', '#btn-get-fingerprint', function(e) {
                e.preventDefault();

                var clientId = $('#clientIdInput').val();
                if (!clientId) {
                    toastr.options.positionClass = "toast-top-center";
                    return toastr.error('Client id not found');
                }

                // ?? First check module
                $.ajax({
                    url: `/module_check/${clientId}`,
                    method: 'GET',
                    success: function(response) {

                        // ? If module does NOT exist ? STOP
                        if (response == 0) {
                            toastr.options.positionClass = "toast-top-center";
                            toastr.error('Module does not exist. You cannot proceed.');
                            return;
                        }

                        // ? Module exists ? proceed with fingerprint request
                        $.ajax({
                            url: '/get-fingerprint/' + clientId,
                            method: 'GET',
                            data: $("#clientInfoForm").serialize(),
                            beforeSend: () => blockUI(cardSection, 'Getting Fingerprint Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                            },
                            success: function(res) {

                                if (res.catcherrors) {
                                    toastr.error('Please contact administrator!');
                                    return;
                                }

                                if (parseInt(res.res_code) === 464) {
                                    toastr.warning("Fingerprint not found!");
                                    return;
                                }

                                if (parseInt(res.res_code) === 200) {

                                    var total_fp = 0;

                                    total_fp += getFingerPrintStatus(res.success.info.LeftThumb, "leftthumblbl");
                                    total_fp += getFingerPrintStatus(res.success.info.LeftIndex, "leftindexlbl");
                                    total_fp += getFingerPrintStatus(res.success.info.LeftMiddle, "leftmiddlelbl");
                                    total_fp += getFingerPrintStatus(res.success.info.LeftRing, "leftringlbl");
                                    total_fp += getFingerPrintStatus(res.success.info.LeftPinky, "leftpinkylbl");

                                    total_fp += getFingerPrintStatus(res.success.info.RightThumb, "rightthumblbl");
                                    total_fp += getFingerPrintStatus(res.success.info.RightIndex, "rightindexlbl");
                                    total_fp += getFingerPrintStatus(res.success.info.RightMiddle, "rightmiddlelbl");
                                    total_fp += getFingerPrintStatus(res.success.info.RightRing, "rightringlbl");
                                    total_fp += getFingerPrintStatus(res.success.info.RightPinky, "rightpinkylbl");

                                    toastr.success(`<b>${total_fp}</b> Fingerprint(s) found!`);
                                }
                            },
                            error: function() {
                                toastr.error('Request failed');
                            }
                        });

                    },
                    error: function() {
                        toastr.error('Server error occurred.');
                    }
                });

            });


        function getFingerPrintStatus(value, spanClass) {
            const isRegistered = value !== null && value !== '' && value !== 'NULL' && value !== undefined;

            $('.' + spanClass)
                .html(isRegistered
                    ? '<i class="fa-solid fa-circle-check fingerprint-mark is-registered" aria-label="Registered"></i>'
                    : '<i class="fa-solid fa-circle-xmark fingerprint-mark is-missing" aria-label="Not Registered"></i>')
                .removeClass('fingerprint-status-registered fingerprint-status-missing')
                .addClass('fingerprint-status ' + (isRegistered ? 'fingerprint-status-registered' : 'fingerprint-status-missing'))
                .css({
                    'color' : 'inherit',
                    'background-color' : 'transparent',
                    'font-size' : 'inherit',
                    'padding' : '0',
                    'border-radius' : '0',
                    'display' : 'inline-flex'
                });

            return isRegistered ? 1 : 0;
        }

      function refresh_clients_table() {
        clientsTable = $('#clients-table').DataTable();
        clientsTable.ajax.reload(() => {
          clientsTable.rows().every(function () {
                  const rowData = this.data();
                  if (selectedClientIds.has(rowData.id)) {
                      this.select();
                  }
              });
          }, false); // false to keep pagination
      }
      $('#clientInfoModal').on('show.bs.modal', function () {
          // Freeze background scroll
          $('body').css('overflow', 'hidden');

          // Reset biometrics enroll controls to default collapsed state on each open
          const inlineControls = document.getElementById('biometricsInlineControls');
          const toggleIcon = document.getElementById('toggleIcon');
          if (inlineControls) {
              inlineControls.classList.remove('is-open');
          }
          if (toggleIcon) {
              toggleIcon.classList.remove('fa-chevron-right');
              toggleIcon.classList.add('fa-plus');
          }
      });

      $('#clientInfoModal').on('hidden.bs.modal', function () {
          // Restore background scroll
          $('body').css('overflow', '');
      });

      $(document).ready(function() {
          function initWellnessModalSelect2() {
              const $modal = $('#serviceModal');
              if (!$modal.length || !$.fn.select2) return;

              $modal.find('select.select2').each(function () {
                  const $el = $(this);
                  if ($el.hasClass('select2-hidden-accessible')) {
                      $el.select2('destroy');
                  }
                  $el.select2({
                      width: '100%',
                      dropdownParent: $modal,
                      dropdownCssClass: 'wellness-modal-dropdown'
                  });
              });
          }

          initWellnessModalSelect2();
          $('#serviceModal').on('shown.bs.modal', function () {
              initWellnessModalSelect2();
          });

          // Initialize Select2 for consent preview modal controls
          function initConsentModalSelect2() {
              const $modal = $('#concet_form_modal');
              $modal.find('select.select2').each(function () {
                  const $el = $(this);
                  if ($el.hasClass('select2-hidden-accessible')) {
                      $el.select2('destroy');
                  }
                  $el.select2({
                      width: '100%',
                      dropdownParent: $modal,
                      dropdownCssClass: 'client-consent-modal-dropdown'
                  });
              });
          }

          initConsentModalSelect2();
          $('#concet_form_modal').on('shown.bs.modal', function () {
              initConsentModalSelect2();
          });

          function clearClientModalSelect2Highlight() {
              const $openDropdown = $('.select2-container--open .select2-dropdown');
              const $scope = $openDropdown.length ? $openDropdown : $('#clientaddmoal');
              $scope.find('.select2-results__option--highlighted')
                  .removeClass('select2-results__option--highlighted');
          }

          // Wellness Select2: suppress only the initial auto-highlight on open.
          $(document).on('select2:open', '#serviceSelect, #serviceStatus', function () {
              const $dropdown = $('.select2-container--open .select2-dropdown.wellness-modal-dropdown').last();
              if (!$dropdown.length) return;

              $dropdown.addClass('no-auto-highlight-service no-auto-highlight-paint');

              const clearAutoHighlight = function () {
                  $dropdown.find('.select2-results__option--highlighted')
                      .removeClass('select2-results__option--highlighted');
              };

              clearAutoHighlight();
              const scrubTimer = setInterval(clearAutoHighlight, 20);
              setTimeout(function () {
                  clearInterval(scrubTimer);
                  $dropdown.removeClass('no-auto-highlight-service');
              }, 120);
              setTimeout(function () { $dropdown.removeClass('no-auto-highlight-paint'); }, 140);

              const allowHighlight = function () {
                  clearInterval(scrubTimer);
                  $dropdown.removeClass('no-auto-highlight-service');
                  $dropdown.off('mouseenter.noAutoHighlightService mousemove.noAutoHighlightService', allowHighlight);
              };

              $dropdown.on('mouseenter.noAutoHighlightService mousemove.noAutoHighlightService', allowHighlight);
          });

          // Add/Edit Client Select2: clear sticky highlighted state on open and change.
          $(document).on('select2:open', '#clientaddmoal select.select2', function () {
              const $dropdown = $('.select2-container--open .select2-dropdown').last();
              if ($dropdown.length) {
                  $dropdown.addClass('no-auto-highlight-service no-auto-highlight-paint');
              }
              clearClientModalSelect2Highlight();
              const scrubTimer = setInterval(clearClientModalSelect2Highlight, 20);
              setTimeout(function () { clearInterval(scrubTimer); }, 500);
              setTimeout(function () {
                  if ($dropdown.length) {
                      $dropdown.removeClass('no-auto-highlight-paint');
                  }
              }, 140);
          });

          $(document).on('change select2:select select2:close', '#clientaddmoal select.select2', function () {
              clearClientModalSelect2Highlight();
          });

          $('#clientaddmoal').on('shown.bs.modal', function () {
              clearClientModalSelect2Highlight();
          });

          // Update file input text when a file is selected
          $('input[type="file"]').on('change', function() {
              const fileName = this.files[0]?.name || 'No file chosen';
              $(this).closest('.input-group').find('input[type="text"]').val(fileName);
          });

          // Clear error message for a specific control when it changes
          $('#frm_client').on('input change', 'input, select, textarea', function() {
              const $field = $(this);
              // Remove the error message associated with this field
              if ($field.is(':file')) {
                  $field.closest('.input-group').next('.error-message').remove();
              } else if ($field.is('select')) {
                  $field.next('.select2').next('.error-message').remove();
              } else {
                  $field.next('.error-message').remove();
              }
          });

          function formatPhone(phone) {

              // Check if phone is null, undefined, or not a string
              if (!phone || typeof phone !== 'string') {
                  return ''; // or handle as needed, e.g., return null or throw an error
              }

              // Remove all non-digits
              let digits = phone.replace(/\D/g, '');

              // Ensure it starts with 251 (Ethiopia country code)
              if (digits.startsWith('0')) {
                  digits = '251' + digits.substring(1);
              } else if (!digits.startsWith('251')) {
                  digits = '251' + digits;
              }

              // Check if digits has enough length for formatting
              if (digits.length < 12) {
                  return digits; // or handle as needed, e.g., return partial format or throw an error
              }

              // Build into +251-XXX-XX-XX-XX
              return `+${digits.substring(0, 3)}-${digits.substring(3, 6)}-${digits.substring(6, 8)}-${digits.substring(8, 10)}-${digits.substring(10, 12)}`;
          }

          // Form submission via AJAX
          $('#frm_client').on('submit', function(e) {
              e.preventDefault();
              const form = this;
              const formData = new FormData(form);
              const $clientForm = $('#frm_client');

              // Keep add/edit identity scoped to this form to avoid stale values.
              const scopedClientId = ($clientForm.find('#client_id').val() || '').toString().trim();
              const isAddMode = ($('#add_clien_modal_title').text() || '').toLowerCase().includes('add client');
              const isEditMode = ($('#add_clien_modal_title').text() || '').toLowerCase().includes('edit');
              const isEmployeeAddFlow = $clientForm.find('#isEmployee').is(':checked') && !!$clientForm.find('#users').val();

              // If adding a client from employee selection, force create-new record.
              if (isAddMode && isEmployeeAddFlow) {
                  $clientForm.find('#client_id').val('');
                  formData.set('client_id', '');
              } else {
                  formData.set('client_id', scopedClientId);
              }

              // Get and clean phone values
              var primaryPhone = $('[name="primary_phone"]').val().replace(/-/g, '').trim();
              var secondaryPhone = $('[name="secondary_phone"]').val().replace(/-/g, '').trim();

              // Clear previous errors
              $('.error-message').remove();
              $('#statusdisplay').html('');

              // let isValid = true;



              $.ajax({
                  type: "POST",
                  url: "{{ url('client_register') }}",
                  data: formData,
                  contentType: false,
                  processData: false,
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                  complete: () => {
                      unblockUI(cardSection);
                  },
                  success: function(response) {
                      $('#statusdisplay').html('');
                      loadClientStatus();
                      const updatedClientId = scopedClientId || ($('#client_id').val() || '').toString().trim();

                      if (isEditMode && updatedClientId) {
                          window.__clientEditSkipCloseReturn = true;
                          $('#clientaddmoal')
                            .off('hidden.bs.modal.reopenClientInfo')
                            .one('hidden.bs.modal.reopenClientInfo', function () {
                                open_client_info(updatedClientId);
                            });
                      }

                      $('#clientaddmoal .close').click();


                      toastr.options = {
                          "closeButton": true,
                          "progressBar": true,
                          "positionClass": "toast-top-right",
                          "timeOut": "3000"
                      };
                      var clients_table = $('#clients-table').DataTable();
                      clients_table.draw(false);

                      toastr.success(response.success || 'Client registered successfully.');
                      $('#frm_client')[0].reset();
                      $('.select2').val('').trigger('change');

                  },
                  error: function(xhr) {
                      $('#statusdisplay').html('');
                      $('.error-message').remove();

                      if (xhr.responseJSON && xhr.responseJSON.errors) {
                        // alert("dd");
                        //  $('#clientaddmoal').modal('hide');

                          const errors = xhr.responseJSON.errors;
                          const fieldMap = {
                              'Mobile': 'primary_phone',
                              'Email': 'email',
                              'TinNumber': 'tin'
                          };

                          $.each(errors, function(key, messages) {
                              const frontendField = fieldMap[key] || key.toLowerCase();
                              const $field = $(`[name="${frontendField}"]`);

                              if ($field.length) {
                                  const $error = $('<div>', {
                                      class: 'error-message text-danger',
                                      text: messages.join(', ')
                                  });

                                  if ($field.is(':file')) {
                                      $field.closest('.input-group').after($error);
                                  } else if ($field.is('select')) {
                                      $field.next('.select2').after($error);
                                  } else {
                                      $field.after($error);
                                  }
                              } else {
                                  $('#statusdisplay').append(
                                      $('<div>', {
                                          class: 'error-message text-danger',
                                          text: `${key}: ${messages.join(', ')}`
                                      })
                                  );
                              }
                          });
                      } else {
                          $('#statusdisplay').html(
                              '<div class="alert alert-danger">An error occurred during registration.</div>'
                          );
                      }
                  }
              });
          });
      });
      // Handle action button clicks (click + touch for small devices)
      $('#clients-table').on('click touchstart', 'a.clientInfoButton', function(e) {
          e.preventDefault();
          e.stopPropagation();

          // Avoid double-fire on some touch browsers.
          if (e.type === 'touchstart') {
            const now = Date.now();
            const lastTouch = Number($(this).data('lastTouchTs') || 0);
            if (now - lastTouch < 400) return;
            $(this).data('lastTouchTs', now);
          }

          var clientId = $(this).data('id');
          open_client_info(clientId);
      });


      function getClientDisplayId() {
        const fromHeader = ($('#client_id_info').text() || '').trim();
        const fromCard = ($('#clientId').text() || '').trim();

        if (fromCard && fromCard !== 'N/A') return fromCard;
        if (fromHeader && fromHeader !== 'N/A') return fromHeader;
        return 'N/A';
      }

      function sanitizeClientNameDisplay(rawName, memberId) {
        let name = (rawName || '').trim();
        const idText = (memberId || '').trim();

        if (idText) {
          const escapedId = idText.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
          name = name.replace(new RegExp(escapedId, 'gi'), '');
        }

        return name.replace(/\s{2,}/g, ' ').replace(/^[-,:|/\\\s]+|[-,:|/\\\s]+$/g, '').trim();
      }

      let isClientInfoBusy = false;
      function open_client_info(id) {
        if (isClientInfoBusy) {
          return;
        }
        isClientInfoBusy = true;
        blockUI(cardSection, 'Loading client information...');
            // Reset to the "Wellness" tab
        $('#clientInfoModal')
          .off('shown.bs.modal.clientInfoInit')
          .on('shown.bs.modal.clientInfoInit', function () {
          // Reset upper tabs (#clientServiceTabs_1)
          $('#clientServiceTabs_1 a.nav-link').removeClass('active'); // Remove active class from all tabs
          $('#clientServiceTabsContent_1 .tab-pane').removeClass('show active'); // Remove show/active from all panes
          $('#clientServiceTabs_1 a#recreation-services-tab').addClass('active'); // Set "Basic Info" tab as active
          $('#basic_info').addClass('show active'); // Show "Basic Info" content

          // Reset lower tabs (#clientServiceTabs)
          $('#clientServiceTabs a.nav-link').removeClass('active'); // Remove active class from all tabs
          $('#clientServiceTabsContent .tab-pane').removeClass('show active'); // Remove show/active from all panes
          $('#clientServiceTabs a#home-tab').addClass('active'); // Set "Wellness" tab as active
          $('#home').addClass('show active'); // Show "Wellness" content

          // Ensure Add Wellness button is visible after modal re-open/reset
          if (typeof window.toggleAddServiceButton === 'function') {
            window.toggleAddServiceButton('home-tab');
          } else {
            $('#Add_service_btn_add_concent').show();
          }

        });
        $('#clientIdInput').val(id); // Set the client ID in the hidden input
        const loyaltyTiers = {
            Diamond: { color: '#b9f2ff', emoji: '??', title: 'Top-tier loyalty member' },
            Gold: { color: '#ffd700', emoji: '??', title: 'High-tier loyalty member' },
            Silver: { color: '#c0c0c0', emoji: '??', title: 'Mid-tier loyalty member' },
            Bronze: { color: '#cd7f32', emoji: '??', title: 'Entry-level loyalty member' },
            'N/A': { color: '#d4c0ab', emoji: '', title: 'No loyalty status' } // Fallback for unknown status
        };
        // Make AJAX call to the backend
        $.ajax({
          url: `/spa_client_show/${id}`,
          method: 'GET',
          dataType: 'json',
          complete: function () {
            isClientInfoBusy = false;
            unblockUI(cardSection);
          },
          success: function (response) {
             window.clientInfoActions = response.actions || [];
             setminilog(window.clientInfoActions, '#vts_minilog');
             console.log(response.actions);
            // Assuming response.data contains the client data
            const client = response.data; // Since DataTables returns an array
            const clientLoyaltyStatus = client.LoyalityStatus || 'N/A';
            const tierData = loyaltyTiers[clientLoyaltyStatus] || loyaltyTiers['N/A'];
            const $loyaltyBox = $('#client_loyalty');
            const boxContent = `${tierData.emoji ? tierData.emoji + '&nbsp;' : ''}${clientLoyaltyStatus}`;

            // Apply the content and styling
            $loyaltyBox.html(boxContent);
            $loyaltyBox.css('background-color', tierData.color);
            $loyaltyBox.attr('title', tierData.title);
            // Populate the modal with client data (from previous integration)

            // $('#clientPicture').attr('src', client.Picture || '/image/missing_image.png');
            // $('#clientPicture1').attr('src', client.Picture || '/image/missing_image.png');
            // $('#clientPicture2').attr('src', client.Picture || '/image/missing_image.png');

            const genderIcons = {
                'Male': 'avatar_male.png',
                'Female': 'avatar_female.jpeg',
            };
            $('#clientPicture').css('border', `4px solid ${tierData.color}`);
            // Update the div text and color based on loyalty tier
            $('#client_loyalty')
                .text(clientLoyaltyStatus)
                .css({
                    'color': tierData.color,
                    'background-color': 'transparent', // remove background
                    'border': 'none'                  // remove border
                });
            const gender = client.Gender || 'Other';
            const fallbackImage = genderIcons[gender] || 'missing_image.png';

            // Use actual client picture or fallback based on gender
         // Suppose 'client' is your object with Picture and Gender
        const profileImage = resolveClientAssetPath(client.Picture, 'picture', client.Gender);
        $('#clientPicture')
            .attr('src', profileImage)
            .on('error', function() {
                // fallback in case image file is missing
                const fallback = `/image/${client.Gender === 'Male' 
                    ? 'avatar_male.png' 
                    : client.Gender === 'Female' 
                        ? 'avatar_female.jpeg' 
                        : 'placeholder.jpg'}`;
                $(this).attr('src', fallback);
            });


            // $('#clientPicture').attr('src', profileImage);
            $('#clientPicture1').attr('src', profileImage);
            $('#clientPicture2').attr('src', profileImage);

            const cleanedClientName = sanitizeClientNameDisplay(
              client.full_name || `${client.first_name || ''} ${client.last_name || ''}`,
              client.MemberId || ''
            );
            $('#clientName').text(cleanedClientName || 'N/A');
            $('#clientId').text(client.MemberId || 'N/A');
            $('#client_id_info').text(client.MemberId || 'N/A');
            const status = formatStatusDisplay(client.Status);
            const normalizedClientStatus = status.toString().trim().toLowerCase();
            let clientHeaderStatusClass = 'text-secondary';

            if (normalizedClientStatus === 'active') {
                clientHeaderStatusClass = 'text-success';
            } else if (normalizedClientStatus === 'inactive') {
                clientHeaderStatusClass = 'text-danger';
            }

            $('#client_id_info, #client_info_status')
                .removeClass('text-success text-danger text-secondary')
                .addClass(clientHeaderStatusClass);

            $('#client_info_status').text(status);
           // Assuming status is coming from your backend (e.g., "Active" or "Inactive")
              $('#client_active_status')
                  .text(status)
                  .removeClass('text-success text-danger') // clear old classes
                  .addClass(normalizedClientStatus === 'active' ? 'text-success' : 'text-danger');


            $('#clientGender').text(client.Gender || 'N/A');
            $('#clientDob').text(client.DOB || 'N/A');
            $('#clientAge').text(client.age || 'N/A');
            if (!$('#clientDetailsCollapse').hasClass('show')) {
                setClientDetailsHeaderCollapsed();
            }
            $('#clientPhone').text(client.phone || client.Mobile || 'N/A');
            $('#clientOccupation').text(client.occupation || 'N/A');
            const rawNationality = client.Nationality ?? client.nationality ?? '';
            const nationalityOptionText = rawNationality !== ''
              ? $(`#nationality option[value="${rawNationality}"]`).text().trim()
              : '';
            const nationalityDisplay =
              (nationalityOptionText && !/^select/i.test(nationalityOptionText))
                ? nationalityOptionText
                : (rawNationality || 'N/A');
            $('#clientNationality').text(nationalityDisplay);
            $('#clientEmail').text(client.Email || 'N/A');
            $('#clientAddress').text(`${client.city_name || ''}, ${client.subcity_name || ''}, Ethiopia`);
            $('#clientStreetAddress').text(client.street_address || 'N/A');
            $('#clientTin').text(client.TinNumber || 'N/A');
            $('#clientRegistrationDate').text(client.registration_date || 'N/A');
            // $('#clientIdentificationId').text(client.IdentificationId || 'N/A');

            if (client.IdentificationId) {
                let imageUrl = resolveClientAssetPath(client.IdentificationId, 'id'); // e.g. clients/ids/example_image.jpg

                $('#clientIdentificationId')
                    .html(`<a href="${imageUrl}" target="_blank" class="id-link">Preview</a>`)
                    .data('image', imageUrl);

                $('#clientIdentificationInlinePreview')
                    .attr('src', imageUrl)
                    .show();

                $('#clientIdentificationInlinePreviewLink')
                    .attr('href', imageUrl)
                    .show();
            } else {
                $('#clientIdentificationId').text('N/A').removeData('image');
                $('#clientIdentificationInlinePreview')
                    .attr('src', '')
                    .hide();
                $('#clientIdentificationInlinePreviewLink')
                    .attr('href', '#')
                    .hide();
            }

            $('#emergencyName').text(client.EmergencyName || 'N/A');
            $('#emergencyPhone').text(client.EmergencyMobile || 'N/A');
            $('#emergencyAddress').text(client.EmergencyLocation || 'N/A');

            const medicalInfoValue =
                client.Memo ??
                client.memo ??
                client.medical_info ??
                client.MedicalInfo ??
                '';
            $('#clientMedicalInfo').text(medicalInfoValue || 'N/A');

            $('#client_loyality').text(client.Memo || 'N/A');

            const maritalStatusValue =
                client.MaritalStatus ??
                client.marital_status ??
                client.maritalStatus ??
                '';
            const religionValue =
                client.Religion ??
                client.religion ??
                '';

            $('#clientMaritalStatus').text(maritalStatusValue || 'N/A');
            $('#clientReligion').text(religionValue || 'N/A');

            $('#previewImg').attr("src", resolveClientAssetPath(client.Picture, 'picture', client.Gender));

            getFingerPrintStatus(client.LeftThumb, "leftthumblbl");
            getFingerPrintStatus(client.LeftIndex, "leftindexlbl");
            getFingerPrintStatus(client.LeftMiddle, "leftmiddlelbl");
            getFingerPrintStatus(client.LeftRing, "leftringlbl");
            getFingerPrintStatus(client.LeftPinky, "leftpinkylbl");

            getFingerPrintStatus(client.RightThumb, "rightthumblbl");
            getFingerPrintStatus(client.RightIndex, "rightindexlbl");
            getFingerPrintStatus(client.RightMiddle, "rightmiddlelbl");
            getFingerPrintStatus(client.RightRing, "rightringlbl");
            getFingerPrintStatus(client.RightPinky, "rightpinkylbl");

            // Populate Wellness Services Data (New Integration for Image 2)
            // Gym Card Data
            const gymStatusSpan = $('.card-gym span').first();
            if (client.gym_status) {
                gymStatusSpan.text(client.gym_status);
                gymStatusSpan.css('background-color', client.gym_status === 'Active' ? '#d4edda' : '#f8d7da');
                gymStatusSpan.css('color', client.gym_status === 'Active' ? '#155724' : '#721c24');
            }
            $('#gymRegistrationDate').text(client.gym_dor || 'N/A');

            // Swimming Card Data
            const swimmingStatusSpan = $('.card-swimming span').first();
            if (client.swimming_status) { // Ensure you use the correct field name from your backend
                swimmingStatusSpan.text(client.swimming_status);
                swimmingStatusSpan.css('background-color', client.swimming_status === 'Active' ? '#d4edda' : '#f8d7da');
                swimmingStatusSpan.css('color', client.swimming_status === 'Active' ? '#155724' : '#721c24');
            }
            $('#swimmingRegistrationDate').text(client.swimming_dor || 'N/A');
            $.ajax({
                url: `/client_module_list/${id}`, // Laravel route
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    let container = $('#recreation_div');
                    container.empty(); // Clear existing cards

                    const modules = response.module || []; // get the module array
                    if (!modules.length) {
                        container.append('<p style="color: #888; font-style: italic;">No modules found for this client.</p>');
                        return;

                    }

                    modules.forEach(item => {
                        let badgeBg = '';
                        let badgeColor = '';

                        if (item.StatusName.toLowerCase() === 'active') {
                            badgeBg = '#d4edda';
                            badgeColor = '#155724';
                        } else if (item.StatusName.toLowerCase() === 'inactive') {
                            badgeBg = '#f8d7da';
                            badgeColor = '#721c24';
                        } else {
                            badgeBg = '#fff3cd';
                            badgeColor = '#856404';
                        }

                        const card = `
                        <div class="m-1 wellness-recreation-card" style="background-color: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 10px; width: 220px; position: relative;">
                            <p style="background-color: ${badgeBg}; color: ${badgeColor}; padding: 3px 8px; border-radius: 4px; position: absolute; top: 10px; left: 10px; margin: 0; font-size: 0.78rem; line-height: 1.2;">
                               <strong> ${item.StatusName}</strong>
                            </p>

                            <div style="text-align: right; font-size: 0.9rem; line-height: 1.2; padding-top: 1px;" class="icon-containerm-2">
                                <strong>${item.module_name}</strong> ${item.icon || ''}
                            </div>

                            <p class="m-1" style="font-size: 0.82rem; line-height: 1.25;">
                                 Wellness Active Date:<br><strong>${item.registration_date || 'N/A'}</strong>
                            </p>
                          
                                <button type="button" onclick="return info_recreation_services(${item.client_module_id}, event);" class="btn btn-info btn-sm" style="padding: 0.2rem 0.5rem; font-size: 0.76rem; line-height: 1.2;">
                                    Info
                                </button>
                          
                        </div>
                        `;
                        container.append(card);
                    });

                    // Optionally, handle actions if needed:
                    // let actions = response.actions || [];
                    // Do something with actions...
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching client module list:', error);
                    alert('Failed to load client module list. Please try again.');
                }
            });


          // Show the modal
          $('#clientInfoModal').modal('show');




          },
          error: function (xhr, status, error) {
            console.error('Error fetching client data:', error);
            alert('Failed to load client information. Please try again.');
          }
        });
        if (!$('#concent_info').length) {
            return;
        }

        if ($.fn.DataTable.isDataTable('#concent_info')) {
            $('#concent_info').DataTable().clear().destroy();
        }

        const dynamicHeight = Math.floor(window.innerHeight * 0.2) + "px";
        const isConcentMobile = window.matchMedia('(max-width: 768px)').matches;
        const concentScrollY = isConcentMobile ? '' : dynamicHeight;

        function syncConcentTableMobileLabels(dtApi) {
          const headers = dtApi.columns().header().toArray().map(h => $(h).text().trim());
          dtApi.rows({ page: 'current' }).every(function () {
            $(this.node()).find('td').each(function (index) {
              $(this).attr('data-title', headers[index] || '');
            });
          });
        }
        function setFocus(targetTableId, index) {
          const $rows = $(targetTableId + ' tbody > tr');
          if (index >= 0 && index < $rows.length) {
            $rows.removeClass('selected');
            $($rows[index]).addClass('selected');
          }
        }

        let gblIndex = -1; // default no selection

        // Track row click inside concent_info table
        $('#concent_info tbody').on('click', 'tr', function () {
          $('#concent_info tbody > tr').removeClass('selected');
          $(this).addClass('selected');
          gblIndex = $(this).index(); // remember selected row index
        });

        $('#concent_info').DataTable({
          scrollCollapse: !isConcentMobile,
          lengthMenu: [
            [50, 100],
            [50, 100]
          ],
          fixedHeader: isConcentMobile ? false : { header: true, headerOffset: 0 },
          searchHighlight: true,
          searching: true,
          scrollY: concentScrollY,
          scrollX: true,
          "pagingType": "simple",
          language: {
            emptyTable: "No Consent found",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 to 0 of 0 entries",
            search: "",
            searchPlaceholder: "Search here",
            paginate: {
              next: '<span class="dt-text">Next</span><i class="fa-solid fa-chevron-right dt-icon"></i>',
              previous: '<i class="fa-solid fa-chevron-left dt-icon"></i><span class="dt-text">Prev</span>'
            }
          },
          dom:
            "<'row mb-2 align-items-center consent-filter-row'<'col-7 col-md-6 custom-search consent-filter-wrap mb-1'f><'col-5 col-md-6 d-flex justify-content-end text-end consent-btn-wrap mb-1'B>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
          ajax: {
            url: `/client_concent/${id}`,
            type: 'GET',
          },
          buttons: [
            @canany(['Consent-Add', 'Consent-Submit'])
            {
              extend: 'collection',
              text: '<i class="fa-solid fa-folder-plus"></i> Consent',
              className: 'btn btn-info custom-consent-btn', // Retained custom class
              autoClose: true,
              dropup: false,
              buttons: [
                @can('Consent-Add')
                {
                  text: '<i class="fa fa-plus mr-1"></i> Add Concent',
                  className: 'dropdown-item',
                  action: function () {
                    add_concent();
                  }
                },
                @endcan
                @can('Consent-Submit')
                {
                  text: '<i class="fa fa-qrcode mr-1"></i> Send via QR Code',
                  className: 'dropdown-item',
                  action: function () {
                    send_concent_by('qrcode');
                  }
                },
                {
                  text: '<i class="fa-solid fa-tablet-screen-button mr-1"></i> Send Via Tablet',
                  className: 'dropdown-item',
                  action: function () {
                    send_concent_by('push');
                  }
                }
                @endcan
              ],
              fade: true
            }
            @endcanany
          ],
          columns: [
            { data: 'DT_RowIndex', title: '#' },
            { data: 'concent_id'},
            { data: 'service_type' },
            { data: 'type' },
            { data: 'mode' },
            { data: 'enchoded_by' },
            { data: 'created_at' },
            { data: 'created_at' },
            {
                    data: 'status',
                    className: "text-center",
                    render: function(data, type, row) {
                      const rawStatus = data ?? row?.Status ?? row?.status;
                      const statusText = formatStatusDisplay(rawStatus);
                      const normalizedStatus = statusText
                          .toLowerCase()
                          .trim()
                          .replace(/\s+/g, '')
                          .replace(/[()_-]/g, '');
                      let statusClass = 'status-badge';

                      if (normalizedStatus === 'active') {
                          statusClass += ' status-active';
                      } else if (normalizedStatus === 'inactive') {
                          statusClass += ' status-inactive';
                      } else if (normalizedStatus === 'pending') {
                          statusClass += ' status-pending';
                      } else if (normalizedStatus === 'draft') {
                          statusClass += ' status-draft';
                      } else if (normalizedStatus === 'verified') {
                          statusClass += ' status-verified';
                      } else if (normalizedStatus === 'submitted') {
                          statusClass += ' status-submitted';
                      } else if (normalizedStatus.includes('void')) {
                          statusClass += ' status-void';
                      } else if (normalizedStatus === 'return' || normalizedStatus === 'returned') {
                          statusClass += ' status-return';
                      } else if (normalizedStatus === 'confirmed') {
                          statusClass += ' status-confirmed';
                      } else if (normalizedStatus === 'cancelled' || normalizedStatus === 'canceled') {
                          statusClass += ' status-cancelled';
                      } else if (normalizedStatus === 'expired') {
                          statusClass += ' status-expired';
                      } else {
                          statusClass += ' bg-secondary';
                      }

                      return `<span class="${statusClass}">${statusText}</span>`;
                    }
                  },
            {
              data: null,
              orderable: false,
              searchable: false,
              className: "text-center",
              render: function (data, type, row, meta) {
                const mode = row.mode?.replace(/"/g, '"') || '';
                return `
                  <a class="info_question" href="javascript:void(0)"
                    data-id="${row.id}"
                    title="View Details"
                    onclick="concent_info('${row.id}', '${mode}', '${row.categories_id}','${row.services_id}','${row.service_type}','${row.concent_id}','${row.enchoded_by}','${row.type}','${row.status}')">
                    <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                  </a>`;
              }
            }
          ],
          ordering: true,
          paging: true,
          stripeClasses: ['odd', 'even'],
          autoWidth: false,
          initComplete: function () {
            const $searchInput = $('#concent_info_wrapper .dataTables_filter input');
            $searchInput.attr('placeholder', 'Search here');
            syncConcentTableMobileLabels(this.api());
          },
          // ?? This ensures setFocus runs after DataTable redraws
          drawCallback: function () {
                                var api = this.api();
                    var headers = api.columns().header().toArray().map(h => $(h).text().trim());
                      this.api().columns().every(function() {
                        var column = this;
                        var header = $(column.header()).text().trim();

                        $(column.nodes()).each(function() {
                            $(this).attr('data-title', header);
                        });
                    });
            syncConcentTableMobileLabels(this.api());
            setFocus('#concent_info', gblIndex);
          }
        });


        // var clientsTable_concent = $('#concent_info').DataTable().ajax.reload();
        // Add the class
        // $('#concent_info_wrapper .dataTables_filter').addClass('custom-filter-style');
         $('#concent_info').DataTable().ajax.reload(null, false);


      }


      function resizeImage(file, maxSize, callback) {
          const reader = new FileReader();
          reader.onload = function (event) {
              const img = new Image();
              img.onload = function () {
                  const canvas = document.createElement("canvas");
                  let width = img.width;
                  let height = img.height;

                  if (width > height) {
                      if (width > maxSize) {
                          height *= maxSize / width;
                          width = maxSize;
                      }
                  } else {
                      if (height > maxSize) {
                          width *= maxSize / height;
                          height = maxSize;
                      }
                  }

                  canvas.width = width;
                  canvas.height = height;
                  const ctx = canvas.getContext("2d");
                  ctx.drawImage(img, 0, 0, width, height);

                  callback(canvas.toDataURL("image/jpeg", 0.7));
              };
              img.src = event.target.result;
          };
          reader.readAsDataURL(file);
      }

      document.getElementById('profile_photo_input').addEventListener('change', function (e) {
          const file = e.target.files[0];
          if (file) {
              document.getElementById('profile_photo_text').value = file.name;
              resizeImage(file, 100, function (dataUrl) {
                  document.getElementById('profile_photo_preview').src = dataUrl;
                  syncRemoveButtonVisibility('profile_photo_preview');
              });
          }
      });
      $(document).on('click', '.id-link', function (e) {
          e.preventDefault(); // stop default navigation
          let imageUrl = $(this).attr('href');


                  Swal.fire({
                      imageUrl: imageUrl,
                      imageAlt: 'Identification Id Document',
                      imageWidth: '80%',
                      imageHeight: 'auto',
                      showConfirmButton: false,
                      showCloseButton: true,
                      padding: '1rem',
                      background: 'rgba(4, 5, 0, 0.9)',
                      customClass: {
                          container: 'swal-image-container',
                          popup: 'swal-image-popup'
                      }
                  });
      });


      document.getElementById('id_doc_input').addEventListener('change', function (e) {
          const file = e.target.files[0];
          if (file) {
              document.getElementById('id_doc_text').value = file.name;
              resizeImage(file, 100, function (dataUrl) {
                  document.getElementById('id_doc_preview').src = dataUrl;
                  syncRemoveButtonVisibility('id_doc_preview');
              });
          }
      });

      function calculateAgeFromDOB(dob) {
          const birthDate = new Date(dob);
          const today = new Date();
          let age = today.getFullYear() - birthDate.getFullYear();
          const m = today.getMonth() - birthDate.getMonth();
          if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
              age--;
          }
          return age;
      }

      function calculateDOBFromAge(age) {
          const today = new Date();
          const birthYear = today.getFullYear() - age;
          // Set birth date to Jan 1 of that year for consistency
          const birthDate = new Date(birthYear, today.getMonth(), today.getDate());
          return birthDate.toISOString().split('T')[0]; // format as yyyy-mm-dd
      }

      document.getElementById('dob').addEventListener('change', function () {
          const dob = this.value;
          if (dob) {
              const age = calculateAgeFromDOB(dob);
              document.getElementById('age').value = age;
          }
      });

      document.getElementById('age').addEventListener('input', function () {
          // const age = parseInt(this.value, 10);
          // if (!isNaN(age)) {
          //     const dob = calculateDOBFromAge(age);
          //     document.getElementById('dob').value = dob;
          // }
          document.getElementById('age').addEventListener('input', function () {
          document.getElementById('dob').value = ''; // Clear the date of birth field
      });

      });



      function add_concent(){
        window.__consentEditFlow = false;
        window.__consentReturnOnClose = false;
        window.consentInfoActions = [];
        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton,#submitedButton').hide();
        $('#consentActionsDropdownGroup').hide();

         $('#isedit').val(0);
        const clientId = $('#clientIdInput').val();
        $("#submit_conete").text("Save");
        $('#client_id_concent').val(clientId);
        // $('#print_concent').hide();
        $('#edit_concet_btn').hide();
        $('#submit_conete').show();

        $('#serviceModalLabel').text(`Add Consent `);

        $('#concet_id_info').hide();
        $('#status_display_concent').hide();
        $('#consent-container')
            .html('')           // clear content
            .addClass('d-none'); // hide div
        $('#print_div_concet').hide();
            $('#headerconcete_info').hide();

            $('#signature_info').hide();
            $('#submit_conete').hide();
                        $('#concent_code_status').hide();


        $('#type_sc').val($('#service option:first').val()).trigger('change');
        $('#service').val($('#service option:first').val()).trigger('change');
        $('#category').val($('#category option:first').val()).trigger('change');
        $('#header_info').show();
        $('#serviceModalLabel_concent').text("Add Consent Form");
        $('#information_header_concent_info').hide();
        $('#concet_form_modal').modal('show');


      }

        let originalConsentContent = null;

      function storeOriginalConsentContentOnce() {

          if (originalConsentContent === null) {
              originalConsentContent = $('#consent-container').html();
          }
      }

      $('#concet_form_modal').on('hidden.bs.modal', function () {
          const consentHeaderTitle = ($('#serviceModalLabel_concent').text() || '').toLowerCase();
          const isEditTitle = consentHeaderTitle.includes('edit consent form');
          const isEditMarker = parseInt($('#isedit').val() || '0', 10) === 1;
          const shouldReopenConsentInfo =
            window.__consentEditFlow === true ||
            window.__consentReturnOnClose === true ||
            isEditTitle ||
            isEditMarker;
          // $('#clientIdInput').val(null);
          //       $('#isedit').val(null);
        $('#serviceModalLabel').text(`Add Consent `);
        $('#concet_id_info').hide();
        $('#concent_code_status').hide();
        $('#status_display_concent').hide();
          if (originalConsentContent) {
            $("#submit_conete").text("Save");

              $('#consent-container').html(originalConsentContent);
          }

          // If user closed Edit Consent, reopen Concent Informaion modal.
          if (shouldReopenConsentInfo) {
            window.__consentEditFlow = false;
            window.__consentReturnOnClose = false;
            setTimeout(function () {
              const fallbackId = $('#id_concent').val() || '';
              const fallbackMode = $('#mode_concent').val() || '';
              const fallbackCategory = $('#catagory_input').val() || '';
              const fallbackService = $('#service_type_input').val() || '';
              const fallbackServiceType = $('#service_type_title').val() || '';
              const fallbackConsentId = $('#concentid').val() || '';
              const fallbackEncodedBy = $('#enchodedby').val() || '';
              const fallbackType = $('#type_concent').val() || '';
              const fallbackStatus = $('#status_concent').val() || '';

              if (typeof concent_info === 'function') {
                concent_info(
                  (typeof id_concent_info !== 'undefined' ? id_concent_info : fallbackId),
                  (typeof mode_concent_info !== 'undefined' ? mode_concent_info : fallbackMode),
                  (typeof catagory_concent_info !== 'undefined' ? catagory_concent_info : fallbackCategory),
                  (typeof service_concent_info !== 'undefined' ? service_concent_info : fallbackService),
                  (typeof service_type_concent_info !== 'undefined' ? service_type_concent_info : fallbackServiceType),
                  (typeof concent_id_concent_info !== 'undefined' ? concent_id_concent_info : fallbackConsentId),
                  (typeof enchoded_by_concent_info !== 'undefined' ? enchoded_by_concent_info : fallbackEncodedBy),
                  (typeof type_concent_info !== 'undefined' ? type_concent_info : fallbackType),
                  (typeof status_concent_info !== 'undefined' ? status_concent_info : fallbackStatus)
                );
              } else {
                $('#concet_form_modal').modal('show');
              }
            }, 120);
          }
      });
      function afterConsentSubmit() {
          $('#concet_form_modal').modal('hide');
          $("#submit_conete").text("Save");

          // Optional: if not using Bootstrap modal hidden event
          if (originalConsentContent) {
              $('#consent-container').html(originalConsentContent);
          }
      }

      function edit_concet() {
          window.__consentEditFlow = true;
          window.__consentReturnOnClose = true;
            blockUI(getConsentBlockTarget(), ' Please Wait Rendering Consent For Edit...');
         $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton').hide();
         $('#consentActionsDropdownGroup').hide();
          // Swal.close();
          $('#isedit').val(1);
          $('#concent_code_status').show();

          const clientId = $('#clientIdInput').val();
          const id = $('#id_concent').val();
          const mode = $('#mode_concent').val();
          const type = $('#type_concent').val();
          const catagory = $('#catagory_input').val();
          const service = $('#service_type_input').val();
          const service_type = $('#service_type_title').val();

          if(catagory != 0){
                $('#category').val(catagory).trigger('change');
          }
          if(service != 0){
                $('#service').val(service).trigger('change');
          }
          $('#consent-container').html('');

        $('#serviceModalLabel_concent').text("Edit Consent Form");
          $('#client_id_concent').val(clientId);
          $('#edit_concet_btn').hide();
            $('#header_info').show();
            $('#information_header_concent_info').hide();

          $('#print_concent').hide();
          $('#serviceModalLabel').text(`Edit Consent`);
          $('#collection_mode').val(mode).trigger('change');
          // Get the select element
          const selectElement = document.getElementById("type_sc");


          // Logic to set the select option based on catagory and service values


              selectElement.value = service_type;

          // Trigger the change event for Select2 to update the UI
          $(selectElement).trigger('change');

          $.ajax({
              url: '/consent-data',
              type: 'GET',
              success: function(html) {
                $('#consent-container').removeClass('d-none').html(html);
              },
              error: function() {
                  $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
              }
          });



          // storeOriginalConsentContentOnce(); // Cache original Blade content

            $('#print_div_concet').hide();
            $('#submit_conete').show();
          $("#submit_conete").text("Update");


            // Trigger the change event for Select2 to update the UI

          $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

          // Fetch the consent data
          $.ajax({
              url: `/client_concent_form_info/${id}/${mode}/${catagory}/${service}`,
              complete: () => {
                  unblockUI(getConsentBlockTarget());
              },
              type: 'GET',
              success: function(response) {
                  // Update modal title with consent ID

                  $('#consent_id').val(id);
                  $('#concet_id_info').text(`${response.consent_info.concent_id}`);
                window.consentInfoActions = response.actions || [];
                setminilog(window.consentInfoActions, '#concent_add_client_minilog');
                  const fallbackImageSignature = gender || 'no_signature.png';

                  // Use actual client signature (under concet_signature) or fallback (under image)
                  const signature = response.consent_info.signature
                  ? `${response.consent_info.signature}`
                  : `/image/${fallbackImageSignature}`;

                  $('#client_concent_signature').attr('src', signature);
                  setConsentHeaderStatus(response.consent_info.status);

                  // Display status and client info
                  $('#statusdisplay').html(`<span class="badge badge-info">${response.consent_info.status}</span>`);
                  $('#client_id_info').text(getClientDisplayId());
                  console.log(response.consent_info);
                  // Populate the form with the data
                  // Use fallback-aware renderer in edit flow too.
                  renderConsentAnswerViewWithFallback(response.data, response.consent_info, response.terms);

                                   $('#spaConsentCheck').off('change').on('change', function () {
                  if ($(this).is(':checked')) {
                      clearSignaturePad();
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
                  } else {
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
                      $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
                      $('#representativeNameDiv').hide();
                      $('#representativeName').val('');
                  }
              });

              },
              error: function(xhr) {
                  Swal.fire('Error', 'Failed to load consent form data', 'error');
                  $('#concet_form_modal').modal('hide');
              }
          });


      }




function renderConsentForm(data, consentInfo = {}, terms = []) {
        $('#consent-container').html('');
        $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

        var val_edit = $('#isedit').val(); // 0 = readonly, 1 = editable
        let html = '';
        let sectionCounter = 1;
        let questionCounter = 1;

        data.forEach(spa => {
            html += `<section id="consent-multi-${sectionCounter}" class="consent-multi-section">
                <header class="consent-header">
                    <h2 class="consent-title">T.${sectionCounter++} ${spa.spa_title}</h2>
                    (${spa.service}${spa.service_type ? ` - ${spa.service_type}` : ''})
                    <p class="consent-description">${spa.spa_description}</p>
                    ${spa.spa_remark ? `<p><strong>Remark:</strong> ${spa.spa_remark}</p>` : ''}
                </header>
                <div class="consent-questions-grid">`;

            const questions = Object.values(spa.questions);
            questions.forEach((q, qIndex) => {
                html += renderQuestion(q, spa.spa_title, qIndex, questionCounter++);
            });

            html += `</div></section>`;
        });


        // --- Append Terms & Signature Section ---
        html += `
          <div class="consent-terms-wrapper">
              <div class="p-2 rounded-4 shadow-lg bg-white border border-light consent-terms-card">
                  <!-- Section Title -->
                  <h5 class="fw-bold text-primary mb-1 consent-terms-title">Terms & Conditions</h5>
                  <p class="text-muted small mb-1 consent-terms-help">
                      Please review our terms and conditions before receiving any services.
                  </p>
                    <div class="p-3 bg-light rounded-3 border consent-terms-scroll">
                        @php
                            // Group terms by title
                            $groupedTerms = $terms->groupBy('title');
                        @endphp

                        @foreach ($groupedTerms as $title => $group)
                            <h6 class="fw-bold text-dark">{{ $title ?? 'Terms & Conditions' }}</h6>
                            <ul class="small text-secondary">
                                @foreach ($group as $t)
                                    <li>{{ $t->name }}</li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                        <!-- Consent Checkbox -->
              <div class="form-check mt-1 consent-terms-consent-row">
                <input class="form-check-input border-primary spaConsentCheck" type="checkbox"
                      id="spaConsentCheck" name="spaConsentCheck">
                <label class="form-check-label small text-dark" for="spaConsentCheck">
                    I have read and agree to the spa's terms and conditions.
                </label>
                <div class="error-message text-danger small" style="display: none;"></div>
              </div>




              <div class="form-check mt-1"  id="manualSignDiv">
                <input class="form-check-input border-primary" type="checkbox"
                      id="representativeCheck_manual" name="representativeCheck_manual">
                <label class="form-check-label small text-dark" for="representativeCheck_manual">
                    I prefer to sign manually
                </label>
              </div>



                </div>



        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-1 d-flex flex-column align-items-center signature_div">
    <div class="card" id="signature_div">
      <div class="card-header bg-light justify-content-center">
        <div class="col-12 text-center">
            <h5 class="card-title mb-0">
                <b>Signature</b> <span class="text-danger">*</span>
            </h5>
        </div>
        <div class="mcol-12 text-center">
            <div class="error-message text-danger small" style="display: none;"></div>
        </div>
      </div>
        <div class="rows">
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
          <div class="form-check mt-1 col-auto d-flex align-items-center" id="representativeDiv">
            <input class="form-check-input border-primary mr-1" type="checkbox"
                id="representativeCheck" name="representativeCheck">
            <label class="form-check-label small text-dark text-nowrap m1-1" for="representativeCheck">
              I am signing on behalf of someone else (representative)
            </label>
          </div>

          <!-- Representative Name (hidden by default) -->
          <div id="representativeNameDiv" class="p-1 justify-content-center col" style="display: none;">
                    {{-- <label for="representativeName" class="form-label small mb-0">Representative Name:</label> --}}
                  <div class="flex-grow-1">
                      <input type="text" id="representativeName" name="representativeName" class="form-control" placeholder="Enter representative's full name" style="text-align: center;">

                      <div class="error-message text-danger small" id="representativeName_error" style="display: none;"></div>
                  </div>
                </div>
          </div>
      </div>



        <div class="p-1 text-center w-100 d-flex flex-column align-items-center">
        <canvas id="signatureCanvas" width="900" height="300" class="border" style="border-color: rgba(191, 191, 191, 0.361); max-width:700px; width:100%; height:300px;"></canvas>

            <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-1 mt-2 w-100">
                <div class="row" style="display:none;">
                    <label for="colorPicker" class="col-auto col-form-label"><strong>Pen Color:</strong></label>
                    <div class="col-auto">
                        <select id="colorPicker" class="form-control w-auto">
                            <option value="#007bff" selected>Blue</option>
                            <option value="#000000">Black</option>
                            <option value="#ff0000">Red</option>
                            <option value="#28a745">Green</option>
                        </select>
                    </div>
                </div>

                <button type="button" id="clearBtn" class="btn btn-outline-secondary btn-sm mt-1">Clear</button>
            </div>
        </div>
    </div>

    </div>`;

        $('#consent-container').html(html);
        $('#manualSignDiv').css('display', 'none');
        $('#representativeDiv').css('display', 'none');
        const $signatureWrapper = $('.signature_div');
        const $clearBtn = $('#clearBtn');
        // --- Initialize Consent Info ---
        if (consentInfo.agree == 1) $('#spaConsentCheck').prop('checked', true);
        if (consentInfo.agree_representative_prefer == 1) {
          // alert("manual");
          $('#representativeCheck_manual').prop('checked', true);
              $signatureWrapper.css({
                  'filter': 'blur(2px) brightness(0.8)',
                  'pointer-events': 'none',
                  'opacity': 0.6
              });
                $clearBtn.hide();



              $('#representativeDiv').css('display', 'block');
            $('#manualSignDiv').css('display', 'block');
        //      $('#manualSignDiv').css('display', 'none');

        }
        if (consentInfo.spa_representative) {

            $('#representativeCheck').prop('checked', true);
            $('#representativeNameDiv').show();
            $('#manualSignDiv').hide();
            $('#representativeName').val(consentInfo.spa_representative);
              //    $('#representativeDiv').css('display', 'block');
              // $('#manualSignDiv').css('display', 'none');
            $('#representativeDiv').css('display', 'block');
        }
        else
        {
              $('#manualSignDiv').css('display', 'block');
                        $('#representativeDiv').css('display', 'block');

        }

        // Hide representative checkbox if spa_representative exists but is without value
        if (typeof consentInfo.spa_representative !== 'undefined' && (consentInfo.spa_representative || '').trim() === '') {

          $('#representativeCheck').prop('checked', false);
            $('#representativeNameDiv').hide();
            $('#representativeName').val('');
            $('#representativeDiv').css('display', 'block');
        }

        $('#representativeCheck').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#representativeNameDiv').show();
                $('#manualSignDiv').css('display', 'none');
                $('#representativeCheck_manual').prop('checked', false);
            } else {
                $('#representativeNameDiv').hide();
                $('#representativeName').val('');
                if (consentInfo.agree_representative_prefer != 1 && val_edit == 1) $('#manualSignDiv').css('display', 'block');
            }
        });

        $('#representativeCheck_manual').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                clearSignaturePad();
                $('#manualSignDiv').css('display', 'block');
                $('#representativeDiv').css('display', 'block');
                $('#representativeCheck').prop('checked', false);
            } else {
                if (!consentInfo.spa_representative && val_edit == 1) $('#representativeDiv').css('display', 'block');
            }
        });

        // --- Initialize signature ---
        initSignatureCanvas();

        const $canvas = $('#signatureCanvas');
        const $manualInfo = $('#manualInfo');
        if (consentInfo.signature) {
            const ctx = $canvas[0].getContext('2d');
            const img = new Image();
            img.src = consentInfo.signature;
            img.onload = function() {
                ctx.clearRect(0, 0, $canvas[0].width, $canvas[0].height);
                ctx.drawImage(img, 0, 0, $canvas[0].width, $canvas[0].height);
                isSignatureDrawn = true;
                signaturePadHasPrefill = true;
            };
            $('#clearBtn').hide();
        } else {
            signaturePadHasPrefill = false;
        }


        // --- Handle manual signing display ---
        if (consentInfo.agree_representative_prefer == 1 && val_edit == 0) {
              // Keep representative section visible while signature area stays blurred
            $('#representativeDiv').css('display', 'block');

            // Blur canvas and show manual info
            $canvas.css({
                'filter': 'blur(2px) brightness(0.8)',
                'pointer-events': 'none',
                'opacity': 0.6
            });
            $manualInfo.show();
            $('#clearBtn').hide();
        } else if (val_edit == 0) {
              // Read-only but not manual
          $canvas.css({
              'pointer-events': 'none',
              'opacity': 1,
              'filter': 'none'
          });
          $manualInfo.hide();
          $('#clearBtn').hide();
        } else {
            $canvas.css({
                'pointer-events': 'auto',
                'opacity': 1,
                'filter': 'none'
            });
            $manualInfo.hide();
            $('#clearBtn').show();
        }

        // --- Disable inputs if readonly ---
        if (val_edit == 0) {
            $('#consent-container').find('input, textarea, select, button').prop('disabled', true);
        }

        // --- Delegated handler for textareas on option change ---
        $('#consent-container').off('change', '.option-trigger').on('change', '.option-trigger', function () {
            const $input = $(this);
            const textareaId = $input.attr('data-textarea-id');
            const $textWrap = textareaId ? $('#' + textareaId) : $();
            const origName = $input.attr('name') || '';
            const escapedName = origName.replace(/"/g, '\\"');
            const groupSelector = '[name="' + escapedName + '"]';
            const inputType = $input.attr('type');

            if (inputType === 'radio') {
                $(groupSelector).each(function () {
                    const otherId = $(this).attr('data-textarea-id');
                    if (otherId && otherId !== textareaId) $('#' + otherId).hide().find('textarea').val('');
                });
                if ($input.is(':checked')) $textWrap.show();
            } else {
                if ($input.is(':checked')) $textWrap.show();
                else $textWrap.hide().find('textarea').val('');
            }
        });

        $('#consent-container .option-trigger:checked').each(function () {
            $(this).trigger('change');
        });

}

function countExpectedSelectedAnswers(consentData) {
    let expected = 0;
    (consentData || []).forEach(spa => {
        const questions = Object.values((spa && spa.questions) || {});
        questions.forEach(q => {
            if (!q || q.question_status_id === 10) return;
            if (q.has_options && q.options && q.options.length) {
                q.options.forEach(opt => {
                    if (opt && isConsentOptionSelected(opt.selected)) expected += 1;
                });
            }
        });
    });
    return expected;
}

function isConsentOptionSelected(value) {
    if (value === true || value === 1) return true;
    if (value === false || value === 0 || value == null) return false;
    const normalized = String(value).trim().toLowerCase();
    return normalized === '1' || normalized === 'true' || normalized === 'yes' || normalized === 'on';
}

function isConsentAnswerViewRenderedCorrectly(consentData) {
    const expectedSelected = countExpectedSelectedAnswers(consentData);
    if (expectedSelected === 0) return true;

    const actualRendered = $('#consent-container .option-trigger').length;
    const actualChecked = $('#consent-container .option-trigger:checked').length;

    // In readonly mode, only selected options are rendered.
    return actualRendered >= expectedSelected && actualChecked >= expectedSelected;
}

function renderConsentAnswerViewWithFallback(consentData, consentInfo, terms, attempt = 1, maxAttempts = 4) {
    renderConsentForm(consentData, consentInfo, terms);

    setTimeout(function () {
        if (!isConsentAnswerViewRenderedCorrectly(consentData) && attempt < maxAttempts) {
            console.warn(`Consent view answers not marked correctly. Re-render attempt ${attempt + 1}/${maxAttempts}`);
            renderConsentAnswerViewWithFallback(consentData, consentInfo, terms, attempt + 1, maxAttempts);
        }
    }, 180);
}
// function renderQuestion(q, spaTitle, qIndex, questionNumber) {
//    // Skip rendering if question status is 10
//     if (q.question_status_id === 10) return '';

//     const val_edit = $('#isedit').val(); // 0 = readonly, 1 = editable
//     const safeTitle = String(spaTitle || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');

//       // Question-level required
//     const questionIsRequired = q.required === 'required';

//     let questionHtml = `
//         <article class="consent-question-card"
//                 data-question-id="${qIndex}" data-required="${q.required || ''}">
//             <div class="question-content">
//                 <h3 class="question-text">Q.${questionNumber} ${q.question || ''}
//                     ${questionIsRequired ? '<span class="text-danger">*</span>' : ''}
//                 </h3>
//                 <div class="error-message text-danger small" style="display: none;"></div>`;

//     if (q.has_options && q.options && q.options.length) {
//         let inputType = q.options[0]?.type?.toLowerCase() || (q.options.length > 1 ? 'checkbox' : 'radio');
//         if (!['checkbox', 'radio'].includes(inputType)) inputType = q.options.length > 1 ? 'checkbox' : 'radio';

//         questionHtml += `<div class="options-group">`;

//         // q.options.forEach((option, i) => {
//         //     if (val_edit == 0 && !option.selected) return;


//         //     const isChecked = option.selected ? 'checked' : '';
//         //     const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

//         //     const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
//         //     const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

//         //     questionHtml += `
//         //         <div class="form-option-container">
//         //             <div class="form-option">
//         //                 <input type="${inputType}" class="form-control option-trigger"
//         //                        name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
//         //                        id="${inputId}"
//         //                        value="${option.name || ''}" ${isChecked}
//         //                        data-textarea-id="${textareaId}" data-required="${option.option_required}">
//         //                 <label for="${inputId}">
//         //                     ${option.name || ''} ${optionRequiredHtml}
//         //                 </label>
//         //                 <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
//         //             </div>
//         //             <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
//         //                 <textarea class="form-control text-response"
//         //                           name="details_${spaTitle}_${qIndex}_desc_${i}"
//         //                           placeholder="Please describe your selection of ${option.name}..."
//         //                           rows="3">${option.answer_description || ''}</textarea>
//         //             </div>
//         //         </div>`;
//         // });
//         q.options.forEach((option, i) => {
//           if (val_edit == 0 && !option.selected) return;

//           const isChecked = option.selected ? 'checked' : '';
//           const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

//           const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
//           const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

//           questionHtml += `
//               <div class="form-option-container">
//                   <div class="form-option">
//                       <input type="${inputType}" class="form-control option-trigger"
//                             name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
//                             id="${inputId}"
//                             value="${option.name || ''}" ${isChecked}
//                             data-textarea-id="${textareaId}" data-required="${option.option_required}">
//                       <label for="${inputId}">
//                           ${option.name || ''} ${optionRequiredHtml}
//                       </label>
//                       <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
//                   </div>`;

//           if (option.option_required !== 'none') {
//               questionHtml += `
//                   <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
//                       <textarea class="form-control text-response"
//                                 name="details_${spaTitle}_${qIndex}_desc_${i}"
//                                 placeholder="Please describe your selection of ${option.name}..."
//                                 rows="3">${option.answer_description || ''}</textarea>
//                   </div>`;
//           }

//           questionHtml += `
//               </div>`;
//       });

//         questionHtml += `</div>`;
//     } else {
//         // Plain textarea for no-option questions
//         questionHtml += `
//             <textarea class="form-control text-response"
//                       name="details_${spaTitle}_${qIndex}"
//                       placeholder="Your response..." rows="3">${q.text_answer || ''}</textarea>`;
//     }

//     questionHtml += `</div></article>`;
//     unblockUI(cardSection);
//     // --- Added tracking and rerender logic ---
//     let renderedCount = 0;
//     let checkedCount = 0;

//     // Count how many options were rendered and selected
//     if (q.has_options && q.options && q.options.length) {
//         q.options.forEach(option => {
//             if (val_edit == 0 && !option.selected) return;
//             renderedCount++;
//             if (option.selected) checkedCount++;
//         });
//     }

//     // Log per question
//     console.log(`?? Q${questionNumber}: ${q.question}`);
//     console.log(`   Rendered Options: ${renderedCount}`);
//     console.log(`   Selected: ${checkedCount}`);
//     console.log(`-----------------------------------`);

//     // Check if all questions are unanswered and re-render if needed
//     if (renderedCount > 0 && checkedCount === 0) {
//         console.warn('?? All options are unanswered � re-rendering...');
//         setTimeout(() => {
//             renderQuestion(q, spaTitle, qIndex, questionNumber);
//         }, 500);
//     } else {
//         console.log('? At least one option selected or no options.');
//     }

//     // Unblock UI
//     unblockUI(cardSection);

//     return questionHtml;
// }

function renderQuestion(q, spaTitle, qIndex, questionNumber) {
   // Skip rendering if question status is 10
    if (q.question_status_id === 10) return '';

    const val_edit = $('#isedit').val(); // 0 = readonly, 1 = editable
    const safeTitle = String(spaTitle || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');

      // Question-level required
    const questionIsRequired = q.required === 'required';

    let questionHtml = `
        <article class="consent-question-card"
                data-question-id="${qIndex}" data-required="${q.required || ''}">
            <div class="question-content">
                <h3 class="question-text">Q.${questionNumber} ${q.question || ''}
                    ${questionIsRequired ? '<span class="text-danger">*</span>' : ''}
                </h3>
                <div class="error-message text-danger small" style="display: none;"></div>`;

    if (q.has_options && q.options && q.options.length) {
        let inputType = q.options[0]?.type?.toLowerCase() || (q.options.length > 1 ? 'checkbox' : 'radio');
        if (!['checkbox', 'radio'].includes(inputType)) inputType = q.options.length > 1 ? 'checkbox' : 'radio';

        questionHtml += `<div class="options-group">`;

        // q.options.forEach((option, i) => {
        //     if (val_edit == 0 && !option.selected) return;


        //     const isChecked = option.selected ? 'checked' : '';
        //     const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

        //     const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
        //     const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

        //     questionHtml += `
        //         <div class="form-option-container">
        //             <div class="form-option">
        //                 <input type="${inputType}" class="form-control option-trigger"
        //                        name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
        //                        id="${inputId}"
        //                        value="${option.name || ''}" ${isChecked}
        //                        data-textarea-id="${textareaId}" data-required="${option.option_required}">
        //                 <label for="${inputId}">
        //                     ${option.name || ''} ${optionRequiredHtml}
        //                 </label>
        //                 <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
        //             </div>
        //             <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
        //                 <textarea class="form-control text-response"
        //                           name="details_${spaTitle}_${qIndex}_desc_${i}"
        //                           placeholder="Please describe your selection of ${option.name}..."
        //                           rows="3">${option.answer_description || ''}</textarea>
        //             </div>
        //         </div>`;
        // });
        q.options.forEach((option, i) => {
          const optionSelected = isConsentOptionSelected(option.selected);
          if (val_edit == 0 && !optionSelected) return;

          const isChecked = optionSelected ? 'checked' : '';
          const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

          const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
          const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

          questionHtml += `
              <div class="form-option-container">
                  <div class="form-option">
                      <input type="${inputType}" class="form-control option-trigger"
                            name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
                            id="${inputId}"
                            value="${option.name || ''}" ${isChecked}
                            data-textarea-id="${textareaId}" data-required="${option.option_required}">
                      <label for="${inputId}">
                          ${option.name || ''} ${optionRequiredHtml}
                      </label>
                      <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
                  </div>`;

          if (option.option_required !== 'none') {
              questionHtml += `
                  <div class="option-description" id="${textareaId}" style="${optionSelected ? 'display:block;' : 'display:none;'}">
                      <textarea class="form-control text-response"
                                name="details_${spaTitle}_${qIndex}_desc_${i}"
                                placeholder="Please describe your selection of ${option.name}..."
                                rows="3">${option.answer_description || ''}</textarea>
                  </div>`;
          }

          questionHtml += `
              </div>`;
      });

        questionHtml += `</div>`;
    } else {
        // Plain textarea for no-option questions
        questionHtml += `
            <textarea class="form-control text-response"
                      name="details_${spaTitle}_${qIndex}"
                      placeholder="Your response..." rows="3">${q.text_answer || ''}</textarea>`;
    }

    questionHtml += `</div></article>`;
    unblockUI(getConsentBlockTarget());
    // --- Added tracking and rerender logic ---
    let renderedCount = 0;
    let checkedCount = 0;

    // Count how many options were rendered and selected
    if (q.has_options && q.options && q.options.length) {
        q.options.forEach(option => {
            const optionSelected = isConsentOptionSelected(option.selected);
            if (val_edit == 0 && !optionSelected) return;
            renderedCount++;
            if (optionSelected) checkedCount++;
        });
    }

    // Log per question
    console.log(`?? Q${questionNumber}: ${q.question}`);
    console.log(`   Rendered Options: ${renderedCount}`);
    console.log(`   Selected: ${checkedCount}`);
    console.log(`-----------------------------------`);

    // Check if all questions are unanswered and re-render if needed
    if (renderedCount > 0 && checkedCount === 0) {
        console.warn('?? All options are unanswered � re-rendering...');
        setTimeout(() => {
            renderQuestion(q, spaTitle, qIndex, questionNumber);
        }, 500);
    } else {
        console.log('? At least one option selected or no options.');
    }

    // Unblock UI
    unblockUI(getConsentBlockTarget());

    return questionHtml;
}








      function send_concent(){
        const clientId = $('#clientIdInput').val();
        const deviceId = "device-xtyjx5cco-mcx2f73z" ; // Assuming you have a hidden input

        // $.ajax({
        //         url: '/send-consent', // Laravel route to handle the request
        //         type: 'POST',
        //         data: {
        //             id: clientId,
        //             _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
        //         },
        //         success: function(response) {
        //             if (response.success) {
        //                 alert('Consent form request sent successfully!');
        //             } else {
        //                 alert('Error: ' + response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //             alert('An error occurred while sending the request.');
        //         }
        //     });





      }
      // function print_client(mode) {
      //     // mode: 1 for "Answered" (show only answered questions), 0 for "Submitted" (show all content)

      //     // Get client and consent data from the modal
      //     const clientName = $('#clientName_concent').text();
      //     const clientId = $('#clientId_concent').text();
      //     const clientGender = $('#clientGender_concent').text();
      //     const clientAge = $('#clientAge_concent').text();
      //     const clientDob = $('#clientDob_concent').text();
      //     const clientBloodType = $('#clientBloodType_concent').text();
      //     const clientEmail = $('#clientEmail').text();
      //     const concentMode = $('#concent_mode').text();
      //     const concentType = $('#concent_type_lbl').text();
      //     const concentId = $('#concet_id_info').text();
      //     const concentStatus = $('#status_display_concent').text();
      //     const clientSignature = $('#client_concent_signature').attr('src');

      //     // Get terms and conditions
      //     const termsList = $('.p-3.bg-light.rounded-3.border ol').html() || '<li>No terms available</li>';

      //     // Get consent form content
      //     let consentContent = '';
      //     if (mode === 1) {
      //         // Answered mode: Only include questions with answers
      //         $('.consent-question-card').each(function () {
      //             const $card = $(this);
      //             if (!$card.hasClass('unanswered')) {
      //                 consentContent += $card.prop('outerHTML');
      //             }
      //         });
      //     } else {
      //         // Submitted mode: Include all content
      //         consentContent = $('#consent-container').html();
      //     }

      //     // Create print window
      //     const printWindow = window.open('', '_blank');
      //     printWindow.document.write(`
      //         <html>
      //         <head>
      //             <title>Consent Form - ${concentId}</title>
      //             <style>
      //                 body {
      //                     margin: 0;
      //                     padding: 0;
      //                     color: #2d2d2d;
      //                     line-height: 1.6;
      //                     background-color: #f5f5f5;
      //                 }
      //                 .print-container {
      //                     max-width: 900px;
      //                     margin: 20px auto;
      //                     background: #ffffff;
      //                     padding: 30px;
      //                     border-radius: 10px;
      //                     box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      //                 }
      //                 .header {
      //                     text-align: center;
      //                     padding-bottom: 20px;
      //                     border-bottom: 3px solid #007bff;
      //                     margin-bottom: 30px;
      //                 }
      //                 .header h1 {
      //                     font-size: 28px;
      //                     color: #007bff;
      //                     margin: 0;
      //                     font-weight: 700;
      //                 }
      //                 .header p {
      //                     font-size: 14px;
      //                     color: #666;
      //                     margin: 5px 0 0;
      //                 }
      //                 .section-title {
      //                     font-size: 20px;
      //                     font-weight: 600;
      //                     color: #333;
      //                     margin: 20px 0 10px;
      //                     border-left: 4px solid #007bff;
      //                     padding-left: 10px;
      //                 }
      //                 .info-grid {
      //                     display: grid;
      //                     grid-template-columns: repeat(2, 1fr);
      //                     gap: 20px;
      //                     margin-bottom: 30px;
      //                 }
      //                 .info-grid p {
      //                     margin: 8px 0;
      //                     font-size: 14px;
      //                 }
      //                 .info-grid p strong {
      //                     display: inline-block;
      //                     width: 120px;
      //                     font-weight: 600;
      //                     color: #444;
      //                 }
      //                 .consent-multi-section, .consent-single-section {
      //                     margin-bottom: 25px;
      //                     padding: 15px;
      //                     background: #fafafa;
      //                     border-radius: 8px;
      //                     border: 1px solid #e8ecef;
      //                 }
      //                 .consent-header h2 {
      //                     font-size: 18px;
      //                     font-weight: 600;
      //                     color: #333;
      //                     margin: 0 0 10px;
      //                 }
      //                 .consent-description, .question-text {
      //                     font-size: 14px;
      //                     color: #555;
      //                     margin: 5px 0;
      //                 }
      //                 .consent-question-card {
      //                     padding: 15px;
      //                     margin: 10px 0;
      //                     background: #ffffff;
      //                     border: 1px solid #e0e0e0;
      //                     border-radius: 6px;
      //                     box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      //                 }
      //                 .options-group {
      //                     margin-top: 10px;
      //                     padding-left: 20px;
      //                 }
      //                 .form-option-container {
      //                     margin: 8px 0;
      //                     font-size: 14px;
      //                 }
      //                 .form-option input {
      //                     margin-right: 8px;
      //                 }
      //                 .text-response {
      //                     width: 100%;
      //                     border: 1px solid #ddd;
      //                     padding: 8px;
      //                     border-radius: 4px;
      //                     font-size: 14px;
      //                     background: #f9f9f9;
      //                 }
      //                 .option-description, .question-description {
      //                     margin-top: 10px;
      //                     font-size: 13px;
      //                     color: #666;
      //                 }
      //                 .terms-section {
      //                     margin-top: 30px;
      //                     padding: 15px;
      //                     background: #f8f9fa;
      //                     border-radius: 8px;
      //                     border: 1px solid #e8ecef;
      //                 }
      //                 .terms-section ol {
      //                     padding-left: 20px;
      //                     margin: 0;
      //                 }
      //                 .terms-section li {
      //                     font-size: 14px;
      //                     margin-bottom: 8px;
      //                     color: #444;
      //                 }
      //                 .signature-section {
      //                     margin-top: 30px;
      //                     text-align: center;
      //                     padding: 15px;
      //                     border-top: 2px solid #e0e0e0;
      //                 }
      //                 .signature-section img {
      //                     max-width: 250px;
      //                     height: auto;
      //                     border: 1px solid #ddd;
      //                     padding: 5px;
      //                     border-radius: 4px;
      //                 }
      //                 .footer {
      //                     text-align: center;
      //                     margin-top: 30px;
      //                     font-size: 12px;
      //                     color: #888;
      //                 }
      //                 @media print {
      //                     body {
      //                         background: #fff;
      //                     }
      //                     .print-container {
      //                         box-shadow: none;
      //                         margin: 0;
      //                         padding: 10px;
      //                     }
      //                     .header {
      //                         border-bottom: 2px solid #007bff;
      //                     }
      //                     .consent-question-card {
      //                         box-shadow: none;
      //                     }
      //                 }
      //             </style>
      //         </head>
      //         <body>
      //             <div class="print-container">
      //                 <div class="header">
      //                     <h1>Consent Form ${concentId}</h1>
      //                     <p>Generated on ${new Date().toLocaleDateString()} at ${new Date().toLocaleTimeString()}</p>
      //                 </div>
      //                 <div class="client-info">
      //                     <h3 class="section-title">Client Information</h3>
      //                     <div class="info-grid">
      //                         <p><strong>Client ID:</strong> ${clientId}</p>
      //                         <p><strong>Name:</strong> ${clientName}</p>
      //                         <p><strong>Gender:</strong> ${clientGender}</p>
      //                         <p><strong>Age:</strong> ${clientAge}</p>
      //                         <p><strong>Date of Birth:</strong> ${clientDob}</p>
      //                         <p><strong>Blood Type:</strong> ${clientBloodType}</p>
      //                         <p><strong>Email:</strong> ${clientEmail}</p>
      //                     </div>
      //                 </div>
      //                 <div class="consent-info">
      //                     <h3 class="section-title">Consent Information</h3>
      //                     <div class="info-grid">
      //                         <p><strong>Consent ID:</strong> ${concentId}</p>
      //                         <p><strong>Status:</strong> ${concentStatus}</p>
      //                         <p><strong>Mode:</strong> ${concentMode}</p>
      //                         <p><strong>Type:</strong> ${concentType}</p>
      //                     </div>
      //                 </div>
      //                 <div class="consent-sections">
      //                     <h3 class="section-title">Consent Details</h3>
      //                     ${consentContent}
      //                 </div>
      //                 <div class="terms-section">
      //                     <h3 class="section-title">Terms & Conditions</h3>
      //                     <ol>${termsList}</ol>
      //                 </div>
      //                 <div class="signature-section">
      //                     <h3 class="section-title">Client Signature</h3>
      //                     <img src="${clientSignature}" alt="Client Signature" />
      //                 </div>
      //                 <div class="footer">
      //                     <p>Powered by [Your Company Name] | Consent Form System</p>
      //                 </div>
      //             </div>

      //         </body>
      //         </html>
      //     `);
      //     printWindow.document.close();
      // }

function print_client() {
    // --- Static Sections (without Section 3) ---
    const staticSections = `
        <h1 style="text-align:center; color:#6f42c1;">Rue Wellness Center - Consent Form</h1>
        <hr>

        <h2>SECTION 1: WELCOME, SYSTEM UPDATE & CLIENT DECLARATION</h2>
        <p>Welcome to Rue Wellness Center � a space dedicated to your complete well-being. Our facility includes spa, salon, gym, fitness, and wellness services under one unified system.</p>
        <p>As part of our integration, all clients � including long-time members � are now required to complete this new, comprehensive consent form. This ensures:</p>
        <ul>
            <li>A shared medical screening across departments for your safety</li>
            <li>Clear understanding of service risks, rules, and responsibilities</li>
            <li>Transparent communication between service providers</li>
            <li>Legal protection for both clients and Rue Wellness Center staff</li>
        </ul>
        <p>This document applies to all future visits unless updated in writing. It covers all Rue services, including but not limited to: massage, facials, hair services, body treatments, Moroccan bath, Weyiba Tis, nail services, waxing, gym access, fitness classes, and steam/sauna use.</p>

        <h2>SECTION 2: PERSONAL INFORMATION</h2>
        <p>Full Name: _________________________________________</p>
        <p>Date of Birth: ____ / ____ / _______</p>
        <p>Phone Number: _____________________________________</p>
        <p>Email (optional): ___________________________________</p>
        <p>Emergency Contact Name: ____________________________</p>
        <p>Relationship to You: _________________________________</p>
        <p>Emergency Phone Number: ____________________________</p>

        <h2>SECTION 3: SYSTEM CONSENT QUESTIONS</h2>
    `;

    // --- SPA Questions Section ---
    let spaHtml = '';
    const consentContainer = document.getElementById('consent-container');
    if (consentContainer) {
        // Loop through each SPA section
        const sections = consentContainer.querySelectorAll('.consent-multi-section');
        sections.forEach((section, sIndex) => {
            const title = section.querySelector('.consent-title')?.innerText || `SPA Section ${sIndex + 1}`;
            spaHtml += `<h3>${title}</h3><ul>`;

            const questions = section.querySelectorAll('.consent-questions-grid .form-check');
            questions.forEach(q => {
                const label = q.querySelector('label')?.innerText || '';
                let answer = '';
                const input = q.querySelector('input, textarea, select');

                if (input) {
                    if (input.type === 'checkbox') {
                        answer = input.checked ? 'Yes' : 'No';
                    } else if (input.type === 'radio') {
                        answer = input.checked ? 'Yes' : '';
                    } else {
                        answer = input.value || 'N/A';
                    }
                }

                spaHtml += `<li><strong>${label}</strong>: ${answer}</li>`;
            });

            spaHtml += `</ul>`;
        });
    }

    // --- Remaining static sections (Section 4 to 11) ---
    const remainingSections = `
        <h2>SECTION 4: COMMUNICATION, FEEDBACK & EMERGENCY PROTOCOLS</h2>
        <p>At Rue Wellness Center, we encourage open and honest communication between clients and providers. Please let us know immediately if:</p>
        <ul>
            <li>You are uncomfortable at any point during your service</li>
            <li>You experience unexpected pain, anxiety, dizziness, or a reaction</li>
            <li>You need to pause, stop, or modify the treatment for any reason</li>
        </ul>
        <p>We are here to serve you professionally and respectfully. If you are dissatisfied or wish to provide feedback, please:</p>
        <ul>
            <li>Speak directly to the provider or supervisor on duty</li>
            <li>Fill out a client feedback form or email us at feedback@ruewellness.com</li>
            <li>For urgent issues, contact reception immediately so we can assist</li>
        </ul>
        <p>In the case of any emergency or health concern during your session, our team is trained in basic first aid and will notify your emergency contact if necessary.</p>

        <h2>SECTION 5: RISKS, SIDE EFFECTS & LIMITATIONS</h2>
        <p>While Rue Wellness Center takes every professional precaution, all wellness and beauty services carry potential risks. By proceeding with any treatment, you acknowledge that:</p>
        <ul>
            <li>Temporary redness, swelling, soreness, breakouts, fatigue, and skin sensitivity are common after massage, facial, exfoliation, waxing, or heat-based services.</li>
            <li>Muscle aches or soreness may occur 1�2 days post-treatment, especially after deep tissue work or workouts.</li>
            <li>Allergic reactions to products (even natural ones) are possible, and you must notify us of known allergies in advance.</li>
            <li>Some treatments may trigger emotional responses, like tears, or mood changes, which are normal but should be communicated to your therapist if intense.</li>
            <li>You may feel dizzy, sleepy, or light-headed after certain services. Please stand up slowly, rest if needed, and inform staff immediately if symptoms worsen.</li>
            <li>Delayed skin irritation or breakouts may occur even after initial improvement, especially in sensitive individuals.</li>
            <li>Treatments involving steam, heat, or vigorous pressure (e.g., sauna, Moroccan bath, Weyiba, exfoliation, massage) are not recommended for clients with certain conditions such as hypertension, asthma, epilepsy, or heart issues.</li>
            <li>Spa treatments are not a substitute for medical care. You are responsible for consulting your physician for medical advice, including whether services are appropriate for your condition.</li>
        </ul>
        <p style="color:red; font-weight:bold;">?? If you fail to disclose relevant health information, Rue Wellness Center will not be held liable for complications that arise during or after your session.</p>

        <!-- Sections 6-11 remain as before, you can copy them similarly -->
    `;

    // --- Open print window ---
    const printWindow = window.open('', '_blank', 'width=900,height=700');
    printWindow.document.write(`
        <html>
            <head>
                <title>Consent Form - Rue Wellness Center</title>
                <style>
                    body { color: #333; padding: 20px; }
                    h1 { color: #6f42c1; text-align: center; }
                    h2, h3 { color: #6f42c1; margin-top: 30px; }
                    ul { margin-left: 20px; }
                    p { margin: 5px 0; }
                    .warning { color: red; font-weight: bold; }
                </style>
            </head>
            <body>
                ${staticSections}
                ${spaHtml}
                ${remainingSections}
            </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

                      // function generatePDF() {

                      //     const element = document.getElementById('print-container');
                      //     const opt = {
                      //         margin: [10, 10, 10, 10],
                      //         filename: 'Consent_Form_${concentId}.pdf',
                      //         image: { type: 'jpeg', quality: 0.98 },
                      //         html2canvas: { scale: 2 },
                      //         jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                      //     };
                      //     html2pdf().set(opt).from(element).save();
                      // }


        function edit_client() {
            window.__clientEditReturnOnClose = true;
            window.__clientEditSkipCloseReturn = false;
            window.__clientEditOverlayMode = true;
            if (window.innerWidth >= 768) {
              const baseDialog = document.querySelector('#clientInfoModal .modal-dialog');
              if (baseDialog) {
                const rect = baseDialog.getBoundingClientRect();
                const editModal = document.getElementById('clientaddmoal');
                if (editModal) {
                  editModal.style.setProperty('--edit-cover-top', `${Math.max(0, rect.top)}px`);
                  editModal.style.setProperty('--edit-cover-left', `${Math.max(0, rect.left)}px`);
                  editModal.style.setProperty('--edit-cover-width', `${Math.max(0, rect.width)}px`);
                  editModal.style.setProperty('--edit-cover-height', `${Math.max(0, rect.height)}px`);
                }
              }
            }
            $('#clientaddmoal').addClass('edit-client-physical-cover');

            $('#info_add_client').show();
            isedit = 1;
            const clientId = $('#clientIdInput').val();
            window.__clientEditReturnClientId = clientId;
            $('#frm_client').find('#client_id').val(clientId); // Set the client ID in the client form only
            // Keep client info visible in the background; open edit as overlay.
            $('#submit_client').text('Update');
            $('#add_clien_modal_title').text('Edit Client');


            if (clientId) {
                $.ajax({
                    url: `/spa_client_show/${clientId}`,
                    method: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        const client = response.data; // Since DataTables returns an array
                        console.log('Fetched client data:', client); // Debug log
                        const $form = $('#frm_client'); // Replace with #clientForm if needed

                        // Reset form and clear validation errors
                        if ($form.length) {
                            $form[0].reset(); // Native reset
                            clearValidationErrors($form); // Clear validation errors
                        } else {
                            console.error('Form with ID #frm_client not found');
                        }

                        // Clear text inputs, textareas, and file input text fields
                        $form.find('input[type="text"], input[type="email"], input[type="date"], input[type="tel"], input[type="number"], textarea').val('');
                        $form.find('input[type="file"]').val('');
                        $form.find('#profile_photo_text').val('No file chosen');
                        $form.find('#id_doc_text').val('No file chosen');
                        $form.find('#existing_profile_photo').val('');
                        $form.find('#existing_identification_document').val('');

                        // Parse full_name into title, first_name, middle_name, and last_name
                        let title = '';
                        let first_name = client.first_nam || '';
                        let middle_name = client.middle_name || '';
                        let last_name = client.last_name || '';



                        // Populate the modal form fields

                        // Format DateOfJoining to YYYY-MM-DD
                        let formattedDateOfJoining = '';
                        if (client.registration_date) {
                            const date = new Date(client.registration_date);
                            if (!isNaN(date.getTime())) {
                                formattedDateOfJoining = date.toISOString().split('T')[0]; // Converts to YYYY-MM-DD
                            } else {
                                console.warn('Invalid DateOfJoining format:', client.registration_date);
                            }
                        }

                        // Display status and client info
                        const editClientStatus = (client.Status || 'N/A').trim();
                        let editStatusClass = 'text-secondary';
                        if (editClientStatus.toLowerCase() === 'active') {
                            editStatusClass = 'text-success';
                        } else if (editClientStatus.toLowerCase() === 'inactive') {
                            editStatusClass = 'text-danger';
                        }

                        $('#client_id_add').text(client.MemberId || 'N/A');
                        $('#client_id_add')
                            .removeClass('text-success text-danger text-secondary')
                            .addClass(editStatusClass);

                        $('#client_status_add')
                            .removeClass('text-success text-danger text-secondary')
                            .addClass(editStatusClass)
                            .text(editClientStatus);

                        // Basic Information
                        $('#title').val(title || client.title || '').trigger('change');
                        $('#first_name').val(first_name || client.first_name || '');
                        $('#middle_name').val(middle_name || client.middle_name || '');
                        $('#last_name').val(last_name || client.last_name || '');
                        $('#gender').val(client.Gender || '').trigger('change');
                        $('#dob').val(client.DOB || '');
                        $('#age').val(client.age || '');
                        $('#blood_type').val(client.HealthStatus || '').trigger('change');
                        $('#nationality').val(client.Nationality || '').trigger('change');
                        $('#tin').val(client.TinNumber || '');
                        $('#registration_date').val(formattedDateOfJoining || '');
                        $('#status').val(client.Status || '').trigger('change');
                        $('#statusdisplay').val(client.Status || '').trigger('change');

                        // Address Information
                        $('#secondary_phone').val(formatPhone(client.phone));
                        $('#primary_phone').val(formatPhone(client.Mobile));


                        // alert(client.Mobile);

                        $('#email').val(client.Email || '');
                        // Set country first
                        $('#country').val(client.Country || '').trigger('change');
                            $('#region_city').val(client.cities_id || '').trigger('change');

                      // setTimeout(function () {
                      //       $('#region_city').val(client.cities_id || '').trigger('change');
                      //       setTimeout(function () {
                      //           $('#zone_subcity').val(client.subcities_id || '').trigger('change');
                      //       }, 300);

                      //   }, 300);
                            $.ajax({
                                type: "GET",
                                url: "{{ url('get-subcities') }}/" + client.cities_id,
                                success: function(response) {
                                    const cities = response.data;
                                    let opts = '<option value="" selected> - Select</option>';
                                    cities.map(function(city) {
                                        opts += `<option value="${city.id}">${city.subcity_name}</option>`;
                                    });
                                    $('#zone_subcity').html(opts);
                                    $('#zone_subcity').val(client.subcities_id || '').trigger('change');

                                }
                            });


                        $('#kebele').val(client.Woreda || '');
                        $('#house_number').val(client.ResidanceId || '');
                        $('#street_address').val(client.street_address || '');
                        $('#statusdisplay').text(client.Status || '');
                        // Other Information
                        $('#occupation').val(client.occupation || '').trigger('change');
                        $('#marital_status').val(client.marital_status || '').trigger('change');
                        $('#religion').val(client.religion || '').trigger('change');

                        // Medical Information
                        $('#medical_info').val(client.Memo || '');

                        // Emergency Contact Information
                        $('#emergency_name').val(client.EmergencyName || '');
                        $('#emergency_phone').val(client.EmergencyMobile || '');
                        $('#emergency_street_address').val(client.EmergencyLocation || '');

                        // Handle Profile Photo Preview
                        if (client.Picture) {
                            $('#profile_photo_preview').attr('src', resolveClientAssetPath(client.Picture, 'picture', client.Gender));
                            $('#profile_photo_text').val(client.Picture.split('/').pop());
                            $('#existing_profile_photo').val(client.Picture); // Store existing path
                        } else {

                            $('#profile_photo_preview').attr('src', '/image/spa_placeholder_photo.png');
                            $('#profile_photo_text').val('No file chosen');
                            $('#existing_profile_photo').val('');
                        }

                        // Handle Identification Document Preview
                        if (client.IdentificationId) {
                            $('#id_doc_preview').attr('src', resolveClientAssetPath(client.IdentificationId, 'id'));
                            $('#id_doc_text').val(client.IdentificationId.split('/').pop());
                            $('#existing_identification_document').val(client.IdentificationId);
                        } else {

                            $('#id_doc_preview').attr('src', '/image/identificaon_documnet_placeholder.png');
                            $('#id_doc_text').val('No file chosen');
                            $('#existing_identification_document').val('');
                        }

                        // Handle Employee Checkbox and User Selection
                        $('#isEmployee').prop('checked', client.is_employee || false);
                        $('#users').val(client.user_id || '').trigger('change');
                        $('#users').prop('disabled', !client.is_employee);
                            $('#clientaddmoal').modal({ backdrop: false, keyboard: false, show: true });
                            $('#zone_subcity').val(client.subcities_id || '').trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching client data:', error);
                        alert('Failed to load client information. Please try again.');
                    }
                });
            } else {
                alert('Client ID not found.');
            }
        }
        $('#serviceModal_clinet_info').on('show.bs.modal', function () {
          $(this).addClass('show'); // Add the 'show' class to trigger the animation
          blockUI(cardSection, 'Opening wellness information...');
        });

        $('#serviceModal_clinet_info').on('shown.bs.modal', function () {
          unblockUI(cardSection);
        });

        $('#serviceModal_clinet_info').on('hidden.bs.modal', function () {
          $(this).removeClass('show'); // Clean up after closing
          unblockUI(cardSection);
        });

        function info_recreation_services(recreationId, event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            window.__wellnessInfoModalId = recreationId;

            // Reset modal content
            $('#info_module_name, #info_client_name, #info_status, #info_start_date, #info_registration_date, #info_remark, #info_icon').text('');
            $('#statusdisplay_serviceModal_clinet_info').empty();

            // Clear minilog
            $('#service_minilog').empty();

            // Fetch recreation info from backend
            $.ajax({
                url: `/info_recreation/${recreationId}`,
                method: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    blockUI(cardSection, 'Loading wellness information...');
                },
                complete: function () {
                    unblockUI(cardSection);
                },
                success: function(response) {
                    const recreation = response.recreation;
                    const actions = response.actions || [];
                    window.serviceInfoActions = actions;

                    if (!recreation) {
                        toastr.error('Failed to fetch recreation info.');
                        return;
                    }

                    // Populate minilog with actions
                    setminilog(actions, '#service_minilog');

                    // Populate modal fields
                    $('#info_icon').text(recreation.icon);
                    $('#recreation_status_info').html(`
                        <span class="${recreation.StatusName === 'Active' ? 'text-success' : 'text-danger'}">
                            ${recreation.StatusName}
                        </span>
                    `);
                     $('#recreation_id_info').val(recreation.recreation_id);
                     $('#recreation_client_id_info').val(recreation.client_id);
                    $('#info_module_name').text(recreation.module_name);
                    $('#info_client_name').text(recreation.full_name);
                    $('#title_recreation').text(recreation.module_name);

                    const wellnessStatus = recreation.StatusName || 'N/A';
                    const normalizedWellnessStatus = wellnessStatus.toLowerCase().trim().replace(/\s+/g, '').replace(/[()]/g, '');
                    let wellnessStatusTextClass = 'text-secondary';
                    if (normalizedWellnessStatus === 'active' || normalizedWellnessStatus === 'submitted' || normalizedWellnessStatus === 'confirmed') {
                        wellnessStatusTextClass = 'text-success';
                    } else if (normalizedWellnessStatus === 'verified') {
                        wellnessStatusTextClass = 'text-primary';
                    } else if (normalizedWellnessStatus === 'pending' || normalizedWellnessStatus === 'draft') {
                        wellnessStatusTextClass = 'text-warning';
                    } else if (normalizedWellnessStatus.startsWith('void') || normalizedWellnessStatus === 'inactive') {
                        wellnessStatusTextClass = 'text-danger';
                    } else if (normalizedWellnessStatus === 'return') {
                        wellnessStatusTextClass = 'text-dark';
                    }
                    $('#statusdisplay_serviceModal_clinet_info').html(
                        `<span class="${wellnessStatusTextClass}" style="font-weight: 700;">${wellnessStatus}</span>`
                    );

                    $('#info_status').text(wellnessStatus);
                    $('#info_start_date').text(recreation.start_date || 'N/A');
                    $('#info_registration_date').text(recreation.registration_date || 'N/A');
                    $('#info_remark').text(recreation.remark || 'No remark');

                    // Icon (assuming HTML/SVG returned from DB)
                    if(recreation.icon){
                        $('#info_icon').html(recreation.icon);
                    } else {
                        $('#info_icon').text('No icon available');
                    }

                    // Show modal
                    $('#serviceModal_clinet_info').modal('show');
                },
                error: function(xhr) {
                    toastr.error('Unable to load recreation info.');
                    console.error(xhr);
                }
            });
        }

        function edit_recreation(){
            $('#serviceModal_clinet_info').modal('hide');
            const recreationId = $('#recreation_id_info').val();
            const clientId = $('#recreation_client_id_info').val();
            window.__isWellnessEdit = true;
            window.__reopenWellnessInfoId = window.__wellnessInfoModalId || recreationId;

            if(recreationId && clientId){
                // Reset form and validation
                const $form = $('#service_form');
                if ($form.length) {
                    $form[0].reset(); // Native reset
                    clearValidationErrors($form); // Clear validation errors
                } else {
                    console.error('Form with ID #service_form not found');
                }

                $('#service_id').val(recreationId);
                $('#client_id_service').val(clientId);

                         $('#serviceModalLabel').text('Edit Wellness');
                         $('#edit_wellness_header_info').show();

                               $('#saveServiceBtn').text('Update');
                // Fetch recreation details
                $.ajax({
                    url: `/info_recreation_edit/${recreationId}/${clientId}`,
                    method: 'GET',
                    dataType: 'json',
                    beforeSend: function () {
                        blockUI(cardSection, 'Loading wellness edit information...');
                    },
                    complete: function () {
                        unblockUI(cardSection);
                    },
                    success: function(response) {

                        const recreation = response.recreation;
                        if (!recreation) {
                            toastr.error('Failed to fetch recreation details.');
                            return;
                        }
                        $('#recreation_note').val("");
                        $('#serviceStatus').val("Active").trigger('change');
                        $('#serviceSelect').prop('selectedIndex', 0).trigger('change'); // trigger change if using Select2

                        // Populate form fields
                        $('#serviceSelect').val(recreation.module_id).trigger('change');

                        $('#serviceDate').val(recreation.start_date || '');
                        $('#edit_client_id_service').val(recreation.recreation_id || '');
                        $('#recreation_note').val(recreation.remark || '');
                        $('#serviceStatus').val(recreation.StatusName).trigger('change');
                        $('#edit_title_recreation').text(recreation.module_name || '');
                        $('#edit_info_icon').html(recreation.icon || '');
                        const editStatus = recreation.StatusName || 'N/A';
                        const normalizedEditStatus = editStatus.toLowerCase().trim().replace(/\s+/g, '').replace(/[()]/g, '');
                        let editStatusTextClass = 'text-secondary';
                        if (normalizedEditStatus === 'active' || normalizedEditStatus === 'submitted' || normalizedEditStatus === 'confirmed') {
                            editStatusTextClass = 'text-success';
                        } else if (normalizedEditStatus === 'verified') {
                            editStatusTextClass = 'text-primary';
                        } else if (normalizedEditStatus === 'pending' || normalizedEditStatus === 'draft') {
                            editStatusTextClass = 'text-warning';
                        } else if (normalizedEditStatus.startsWith('void') || normalizedEditStatus === 'inactive') {
                            editStatusTextClass = 'text-danger';
                        } else if (normalizedEditStatus === 'return') {
                            editStatusTextClass = 'text-dark';
                        }
                        $('#edit_statusdisplay_serviceModal').html(
                          `<span class="${editStatusTextClass}" style="font-weight: 700;">${editStatus}</span>`
                        );
                        $('#statusdisplay').hide();
                        // Show modal
                        blockUI(cardSection, 'Opening wellness edit...');
                        $('#serviceModal').one('shown.bs.modal', function () {
                            unblockUI(cardSection);
                        });
                        $('#serviceModal').modal('show');

                    },
                    error: function(xhr) {
                        toastr.error('Unable to load recreation details.');
                        console.error(xhr);
                    }
                });
            } else {
                toastr.error('Wellness or Client ID missing.');
            }
        }


        function openServiceModal() {

          var id_client = $('#clientIdInput').val();
          $('#client_id_service').val(id_client);
            window.__isWellnessEdit = false;
            window.__reopenWellnessInfoId = null;
             $('#service_form')[0].reset();
            $('#recreation_note').val("");
            $('#serviceStatus').val("Active").trigger('change');
            $('#serviceSelect').prop('selectedIndex', 0).trigger('change'); // trigger change if using Select2

              $('#serviceModalLabel').text('Add Wellness');
              $('#edit_wellness_header_info').hide();
              $('#edit_title_recreation').text('');
              $('#edit_info_icon').html('');
              $('#edit_statusdisplay_serviceModal').html('');
                $('#saveServiceBtn').text('Save');
            $('#edit_client_id_service').val(null);
            $('#service_id').val('');
             $('#statusdisplay').hide();
          // document.getElementById('serviceModal');
                     blockUI(cardSection, 'Opening wellness form...');
                     $('#serviceModal').one('shown.bs.modal', function () {
                        unblockUI(cardSection);
                     });
                     
                     $('#serviceModal').modal('show');
        }

        function closeServiceModal() {
          document.getElementById('serviceModal').classList.remove('active');
        }

        // If Edit Client modal is closed without save, return to Client Information modal.
        $('#clientaddmoal').on('hidden.bs.modal', function () {
          $(this).removeClass('edit-client-physical-cover');
          // Overlay mode: client info stays open, so skip reopen logic.
          if (window.__clientEditOverlayMode === true) {
            window.__clientEditOverlayMode = false;
            window.__clientEditSkipCloseReturn = false;
            window.__clientEditReturnOnClose = false;
            window.__clientEditReturnClientId = null;
            return;
          }

          if (window.__clientEditSkipCloseReturn === true) {
            window.__clientEditSkipCloseReturn = false;
            window.__clientEditReturnOnClose = false;
            window.__clientEditReturnClientId = null;
            return;
          }

          const isEditClientTitle = (($('#add_clien_modal_title').text() || '').toLowerCase().includes('edit client information'));
          const shouldReturnToClientInfo = window.__clientEditReturnOnClose === true || isEditClientTitle;
          const targetClientId = window.__clientEditReturnClientId || ($('#clientIdInput').val() || '').toString().trim();

          if (shouldReturnToClientInfo && targetClientId) {
            setTimeout(function () {
              open_client_info(targetClientId);
              window.__clientEditReturnOnClose = false;
              window.__clientEditReturnClientId = null;
            }, 120);
          }
        });

        // If Edit Wellness is closed without saving, return to Wellness Info modal.
        $('#serviceModal').on('hidden.bs.modal', function () {
          unblockUI(cardSection);
          const serviceTitle = ($('#serviceModalLabel').text() || '').toLowerCase();
          const isEditWellnessTitle = serviceTitle.includes('edit wellness');
          const shouldReopenWellnessInfo = window.__isWellnessEdit === true || isEditWellnessTitle;
          const targetRecreationId = window.__reopenWellnessInfoId || window.__wellnessInfoModalId || $('#service_id').val();

          if (shouldReopenWellnessInfo && targetRecreationId) {
            setTimeout(function () {
              info_recreation_services(targetRecreationId, null);
              window.__reopenWellnessInfoId = null;
              window.__isWellnessEdit = false;
            }, 120);
          }
        });
        function serviceModal_clinet_infoHeaderModal() {

          document.getElementById('serviceModal_clinet_info').classList.remove('active');
        }
          // Form submission with jQuery AJAX

          function removeImage(previewId, inputId, textId, defaultSrc) {
              const input = document.getElementById(inputId);
              const preview = document.getElementById(previewId);
              const text = document.getElementById(textId);

              if (input) input.value = "";
              if (preview) preview.src = defaultSrc;
              if (text) text.value = "";
              syncRemoveButtonVisibility(previewId);
          }

          document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
          });

// Show/hide description textareas
// $(document).on('change', '.option-trigger', function() {
//     const targetId = $(this).data('target');
//     $(`#${targetId}`).toggle($(this).is(':checked'));
// });

// Clear error messages on input/change
$(document).on('change input', '.option-trigger, .text-response', function() {
    $(this).closest('.consent-question-card').find('.error-message').text('').hide();
});

function slugify(str) {
  return String(str).toLowerCase()
    .trim()
    .replace(/\s+/g, '_')
    .replace(/[^\w\-]+/g, '')
    .replace(/\_\_+/g, '_');
}

/* ---------- Live clearing for fields ---------- */
$(document).on('change input', '#consent-form input, #consent-form textarea, #consent-form select', function () {
  const $el = $(this);
  // clear nearest error message
  const $card = $el.closest('.consent-question-card, .form-check, #representativeNameDiv');
  $card.find('.error-message').first().text('').hide();
});

/* Representative show/hide and live clearing */
$(document).on('change', '#representativeCheck', function () {
  const $repDiv = $('#representativeNameDiv');
  if (this.checked) {
    $repDiv.show();
    $('#representativeName').prop('disabled', false ).focus();
  } else {
    $repDiv.hide();
    $('#representativeName').prop('disabled', true).val('');
    $repDiv.find('.error-message').text('').hide();
  }
});

// /* Show/hide option description areas based on data-target */
// $(document).on('change', '.option-trigger', function () {
//   const target = $(this).data('target');
//   if (target) {
//     const $target = $('#' + target);
//     if ($(this).is(':checkbox') || $(this).is(':radio')) {
//       // For radios: hide sibling descriptions and show selected
//       if ($(this).is(':radio')) {
//         // hide all siblings' descriptions in the same question
//         $(this).closest('.options-group').find('.option-description').hide().find('textarea').prop('disabled', true);
//       }
//       if ($(this).is(':checked')) {
//         $target.show().find('textarea').prop('disabled', false).focus();
//       } else {
//         $target.hide().find('textarea').prop('disabled', true).val('');
//       }
//     }
//   }
// });
/* Show/hide option description areas based on data-target */
// $(document).on('change', '.option-trigger', function () {
//   const $this = $(this);
//   const target = $this.data('target');
//   const isNone = $this.data('required') === 'none'; // true if 'none'
//   alert(isNone);
//   if (!target) return;
//   const $target = $('#' + target);

//   // For radio: hide all sibling textareas first
//   if ($this.is(':radio')) {
//     $this
//       .closest('.options-group')
//       .find('.option-description')
//       .hide()
//       .find('textarea')
//       .prop('disabled', true)
//       .val('');
//   }

//   // If this option is checked
//   if ($this.is(':checked')) {
//     if (isNone) {
//       // If 'none' ? ensure the textarea stays hidden & disabled
//       $target.hide().find('textarea').prop('disabled', false).val('');
//     } else {
//       // Show and enable textarea
//       $target.show().find('textarea').prop('disabled', true).focus();
//     }
//   }
// });




// function validateRequiredQuestions() {
//     let isValid = true;

//     // --- 1) Spa consent ---
//     const $consent = $('#spaConsentCheck');
//     if ($consent.length && !$consent.is(':checked')) {
//         const $consentErr = $consent.closest('.form-check').find('.error-message').first();
//         $consentErr.html("<strong>You must agree to the spa's terms and conditions.</strong>").show();
//         isValid = false;
//     }

//     // --- 2) Question blocks ---
//     $('.consent-question-card, .consent-single-section').each(function () {
//         const $block = $(this);
//         const isRequired = ['required', 'true', '1'].includes(($block.data('required') || '').toString().toLowerCase());
//         if (!isRequired) return;

//         let answered = false;

//         // --- 2a) Text/textarea fields ---
//         $block.find('textarea, input[type="text"]').filter(':visible').each(function () {
//             const $this = $(this);
//             const $err = $this.next('.error-message');
//             if ($this.val().trim() === '') {
//                 if ($err.length) {
//                     $err.html(`<strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong>`).show();
//                 } else {
//                     $this.after(`<div class="error-message text-danger small"><strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong></div>`);
//                 }
//                 isValid = false;
//                 answered = false;
//             } else {
//                 if ($err.length) $err.text('').hide();
//                 answered = true;
//             }
//         });

//         // --- 2b) Checkbox/Radio with optional description ---
//         $block.find('.form-option-container').each(function () {
//             const $container = $(this);
//             const $input = $container.find('input[type="checkbox"], input[type="radio"]');
//             const $desc = $container.find('textarea');

//             const isChecked = $input.is(':checked');
//             const optionRequired = $input.data('required') === 'required';

//             if (optionRequired && !isChecked) {
//                 answered = false;
//                 isValid = false;
//             }

//             if (isChecked && $desc.length) {
//                 const $err = $desc.next('.error-message');
//                 if ($desc.val().trim() === '') {
//                     if ($err.length) {
//                         $err.html('<strong>Please provide a description for your selection.</strong>').show();
//                     } else {
//                         $desc.after('<div class="error-message text-danger small"><strong>Please provide a description for your selection.</strong></div>');
//                     }
//                     answered = false;
//                     isValid = false;
//                 } else {
//                     if ($err.length) $err.text('').hide();
//                     answered = true;
//                 }
//             }
//         });

//         // --- 2c) Block-level error if nothing answered ---
//         if (!answered) {
//             const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
//             if ($blockErr.length) $blockErr.html('<strong>This question is required.</strong>').show();
//             else $block.append('<div class="error-message text-danger"><strong>This question is required.</strong></div>');
//         } else {
//             const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
//             if ($blockErr.length) $blockErr.text('').hide();
//         }
//     });

//     // --- 3) Representative name ---
//     const $repCheck = $('#representativeCheck');
//     if ($repCheck.length && $repCheck.is(':checked')) {
//         const $repName = $('#representativeNameInput');
//         const $repErr = $repName.next('.error-message');
//         if (!$repName.val() || !$repName.val().trim()) {
//             if ($repErr.length) $repErr.html("<strong>Please enter the representative's full name.</strong>").show();
//             else $repName.after('<div class="error-message text-danger small"><strong>Please enter the representative\'s full name.</strong></div>');
//             isValid = false;
//         } else if ($repErr.length) $repErr.text('').hide();
//     }

//     // --- 4) Signature ---
//     const isManual = $('#representativeCheck_manual').is(':checked');
//     if (!isManual) {
//         const canvas = document.getElementById('signatureCanvas');
//         const $sigDiv = $('.signature_div');
//         const $sigErr = $sigDiv.find('.error-message').first();

//         if (!canvas || typeof isSignatureDrawn === 'undefined' || !isSignatureDrawn) {
//             if ($sigErr.length) $sigErr.html('<strong>Please provide your signature.</strong>').show();
//             else $sigDiv.append('<div class="error-message text-danger small"><strong>Please provide your signature.</strong></div>');
//             isValid = false;
//         } else if ($sigErr.length) $sigErr.text('').hide();
//     }

//     return isValid;
// }
function validateRequiredQuestions() {
    let isValid = true;

    // --- 1) Spa consent ---
    const $consent = $('#spaConsentCheck');
    if ($consent.length && !$consent.is(':checked')) {
        const $consentErr = $consent.closest('.form-check').find('.error-message').first();
        $consentErr.html("<strong>You must agree to the spa's terms and conditions.</strong>").show();
        isValid = false;
    }

    // --- 2) Question blocks ---
    // $('.consent-question-card, .consent-single-section').each(function () {
    //     const $block = $(this);
    //     const isRequired = ['required', 'true', '1'].includes(($block.data('required') || '').toString().toLowerCase());
    //     if (!isRequired) return;

    //     let answered = false;
    //     let hasSelection = false;
    //     let missingRequired = false;

    //     // --- 2a) Text/textarea fields ---
    //     $block.find('textarea, input[type="text"]').filter(':visible').each(function () {
    //         const $this = $(this);
    //         const $err = $this.next('.error-message');
    //         if ($this.val().trim() === '') {
    //             if ($err.length) {
    //                 $err.html(`<strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong>`).show();
    //             } else {
    //                 $this.after(`<div class="error-message text-danger small"><strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong></div>`);
    //             }
    //             isValid = false;
    //             answered = false;
    //         } else {
    //             if ($err.length) $err.text('').hide();
    //             answered = true;
    //         }
    //     });

    //     // --- 2b) Checkbox/Radio with optional description ---
    //     $block.find('.form-option-container').each(function () {
    //         const $container = $(this);
    //         const $input = $container.find('input[type="checkbox"], input[type="radio"]');
    //         const $desc = $container.find('textarea');

    //         const isChecked = $input.is(':checked');
    //         const optionRequired = $input.data('required') === 'required';

    //         if (optionRequired && !isChecked) {
    //             missingRequired = true;
    //             isValid = false;
    //         }

    //         if (isChecked) {
    //             hasSelection = true;
    //             if ($desc.length) {
    //                 const $err = $desc.next('.error-message');
    //                 if ($desc.val().trim() === '') {
    //                     if ($err.length) {
    //                         $err.html('<strong>Please provide a description for your selection.</strong>').show();
    //                     } else {
    //                         $desc.after('<div class="error-message text-danger small"><strong>Please provide a description for your selection.</strong></div>');
    //                     }
    //                     isValid = false;
    //                 } else {
    //                     if ($err.length) $err.text('').hide();
    //                 }
    //             }
    //         }
    //     });

    //     // Set answered based on selection and required options
    //     if (hasSelection && !missingRequired) {
    //         answered = true;
    //     }

    //     // --- 2c) Block-level error if nothing answered ---
    //     if (!answered) {
    //         const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
    //         if ($blockErr.length) $blockErr.html('<strong>This question is required.</strong>').show();
    //         else $block.append('<div class="error-message text-danger"><strong>This question is required.</strong></div>');
    //     } else {
    //         const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
    //         if ($blockErr.length) $blockErr.text('').hide();
    //     }
    // });



$('.consent-question-card, .consent-single-section').each(function () {
    const $block = $(this);
    const isRequired = ['required', 'true', '1'].includes(
        ($block.data('required') || '').toString().toLowerCase()
    );

    let answered = false;
    let hasSelection = false;

    // --- 1) Text/textarea fields directly in the block ---
    $block.find('textarea:not(.option-description textarea), input[type="text"]:not(.option-description textarea)')
        .filter(':visible')
        .each(function () {
            const $this = $(this);
            const $err = $this.next('.error-message');

            if ($this.val().trim() === '') {
                if ($err.length) {
                    $err.html(`<strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong>`).show();
                } else {
                    $this.after(`<div class="error-message text-danger small"><strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong></div>`);
                }
                isValid = false;
            } else {
                if ($err.length) $err.text('').hide();
                answered = true;
            }
        });

    // --- 2) Checkbox / Radio Options ---
    $block.find('.form-option-container').each(function () {
        const $container = $(this);
        const $input = $container.find('input[type="checkbox"], input[type="radio"]');
        const $desc = $container.find('textarea');
        const isChecked = $input.is(':checked');

        if (isChecked) {
            hasSelection = true;

            // --- Only validate description for required options ---
            if ($input.data('required') === 'required') {
                if ($desc.length) {
                    const $err = $desc.next('.error-message');
                    if ($desc.val().trim() === '') {
                        if ($err.length) {
                            $err.html('<strong>Please provide a description for this selection.</strong>').show();
                        } else {
                            $desc.after('<div class="error-message text-danger small"><strong>Please provide a description for this selection.</strong></div>');
                        }
                        isValid = false;
                    } else {
                        if ($err.length) $err.text('').hide();
                    }
                }
            }
        } else {
            // Hide any leftover description error if unchecked
            if ($desc.length) {
                const $err = $desc.next('.error-message');
                if ($err.length) $err.text('').hide();
            }
        }
    });

    // --- 3) Determine if the block is answered ---
    if (hasSelection) answered = true;

    // --- 4) Block-level error handling ---
    const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
    if (!answered && isRequired) {
        if ($blockErr.length) {
            $blockErr.html('<strong>This question is required.</strong>').show();
        } else {
            $block.append('<div class="error-message text-danger"><strong>This question is required.</strong></div>');
        }
        isValid = false;
    } else {
        if ($blockErr.length) $blockErr.text('').hide();
    }
});






      // --- 3) Representative name ---
        const $repCheck = $('#representativeCheck');
      if ($repCheck.length && $repCheck.is(':checked')) {
          const $repName = $('#representativeName');
          const $repErr = $('#representativeName_error'); // target by ID

          if (!$repName.val() || !$repName.val().trim()) {
              $repErr.html("<strong>Please enter the representative's full name.</strong>").show();
              isValid = false;
          } else {
              $repErr.text('').hide();
          }
      }



    // --- 4) Signature ---
    const isManual = $('#representativeCheck_manual').is(':checked');
    const hasConsented = $('#spaConsentCheck').is(':checked');
    const signatureActive = hasConsented && !isManual; // only require signature when pad is active
    if (signatureActive) {
      const canvas = document.getElementById('signatureCanvas');
      const $sigDiv = $('.signature_div');
      const $sigErr = $sigDiv.find('.error-message').first();

      if (!canvas || typeof isSignatureDrawn === 'undefined' || !isSignatureDrawn) {
        if ($sigErr.length) $sigErr.html('<strong>Please provide your signature.</strong>').show();
        else $sigDiv.append('<div class="error-message text-danger small"><strong>Please provide your signature.</strong></div>');
        isValid = false;
      } else if ($sigErr.length) $sigErr.text('').hide();
    }

    return isValid;
}



// Call toggle function on manual checkbox change and on terms consent change
$(document).on('change', '#representativeCheck_manual', toggleSignaturePad);
$(document).on('change', '#spaConsentCheck', toggleSignaturePad);

function toggleSignaturePad() {

    const isManual = $('#representativeCheck_manual').is(':checked');
    const hasConsented = $('#spaConsentCheck').is(':checked');
    const val_edit = parseInt($('#isedit').val() || 0);
    const $signatureWrapper = $('.signature_div');
    const $canvas = $('#signatureCanvas');
    const $clearBtn = $('#clearBtn');

    if (val_edit === 0) {

      // readonly mode: respect consent + manual preference
      const active = hasConsented && !isManual;
      if (active) {
        $signatureWrapper.css({ 'filter': 'none', 'pointer-events': 'auto', 'opacity': 1, 'position': 'relative' });
        $canvas.css('pointer-events', 'auto');
        $clearBtn.show();
        if ($('#manualInfo').length) $('#manualInfo').hide();
      } else {
        $signatureWrapper.css({ 'filter': 'blur(2px) brightness(0.8)', 'pointer-events': 'none', 'opacity': 0.6 });
        $canvas.css('pointer-events', 'none');
         $clearBtn.hide();
        const msg = isManual ? 'Manually signed' : 'Signature inactive';
        if (!$('#manualInfo').length) { $signatureWrapper.append('<div id="manualInfo" class="text-center text-muted mt-2">' + msg + '</div>'); }
        $('#manualInfo').css({ 'pointer-events': 'none', 'position': 'absolute', 'top': '50%', 'left': '50%', 'transform': 'translate(-50%, -50%)' }).show();
      }
      return;
    }


    const active = hasConsented && !isManual;
    if (active) {
      // Active: enable drawing
      $signatureWrapper.css({ 'filter': 'none', 'pointer-events': 'auto', 'opacity': 1, 'position': 'relative' });
      $canvas.css('pointer-events', 'auto');
      $clearBtn.show();
      if ($('#manualInfo').length) $('#manualInfo').hide();
    } else {
      // Inactive: disable drawing
      $signatureWrapper.css({ 'filter': 'blur(2px) brightness(0.8)', 'pointer-events': 'none', 'opacity': 0.6 });
      $canvas.css('pointer-events', 'none');
      $clearBtn.hide();
      const msg = isManual ? 'Manually signed' : 'Signature inactive';
      // Clear canvas when disabling
      const canvasEl = $canvas[0];
      if (canvasEl) { const ctx = canvasEl.getContext('2d'); ctx.clearRect(0, 0, canvasEl.width, canvasEl.height); }
      if (typeof isSignatureDrawn !== 'undefined') isSignatureDrawn = false;
      signaturePadHasPrefill = false;
      if (!$('#manualInfo').length) { $signatureWrapper.append('<div id="manualInfo" class="text-center text-muted mt-2">' + msg + '</div>'); }
      $('#manualInfo').css({ 'pointer-events': 'none', 'position': 'absolute', 'top': '50%', 'left': '50%', 'transform': 'translate(-50%, -50%)' }).show();
    }
}









// Clear errors on user interaction for inputs, selects, textareas, option triggers
$(document).on('input change', 'input, select, textarea', function () {
    const $el = $(this);

    // --- Spa consent ---
    if ($el.is('#spaConsentCheck')) {
        $el.closest('.form-check').find('.error-message').first().text('').hide();
        return;
    }

    // --- Representative checkbox ---
    if ($el.is('#representativeCheck')) {
        $('#representativeNameField, #representativeNameDiv').toggle($el.is(':checked'));
        $('#representativeNameInput').next('.error-message').text('').hide();
        return;
    }

    // --- Representative name input ---
    if ($el.is('#representativeNameInput')) {
        $el.next('.error-message').text('').hide();
        return;
    }

    // --- Regular question blocks ---
    const $block = $el.closest('.consent-question-card, .consent-single-section');
    if ($block.length) {
        $block.find('> .error-message, .question-content > .error-message').first().text('').hide();
    }

    // --- Checkbox/Radio description textarea ---
    if ($el.is('textarea') && $el.closest('.option-description').length) {
        $el.next('.error-message').text('').hide();
    }
});





// // Clear errors on user interaction: changes/inputs on inputs, selects, textareas, option triggers
// $(document).on('input change', 'input, select, textarea', function () {
//     const $el = $(this);

//     // --- Spa consent ---
//     if ($el.is('#spaConsentCheck')) {
//         $el.closest('.form-check').find('.error-message').first().text('').hide();
//         return;
//     }

//     // --- Representative checkbox ---
//     if ($el.is('#representativeCheck')) {
//         $('#representativeNameField, #representativeNameDiv').toggle($el.is(':checked'));
//         $('#representativeNameField, #representativeNameDiv').find('.error-message').text('').hide();
//         return;
//     }

//     // --- Representative name input ---
//     if ($el.is('#representativeNameInput')) {  // use the unique ID!
//         $('#representativeNameField, #representativeNameDiv').find('.error-message').text('').hide();
//         return;
//     }

//     // --- Regular question blocks ---
//     const $block = $el.closest('.consent-question-card, .consent-single-section');
//     if ($block.length) {
//         $block.find('> .error-message, .question-content > .error-message').first().text('').hide();
//     }

//     // --- Checkbox/Radio description textarea ---
//     if ($el.is('textarea') && $el.closest('.option-description').length) {
//         const $err = $el.next('.error-message');
//         if ($err.length) $err.text('').hide();
//     }
// });


// // Bind change event
// $(document).on('input change', 'input, select, textarea', function () {
//     const $el = $(this);

//     // --- Spa consent ---
//     if ($el.is('#spaConsentCheck')) {
//         $el.closest('.form-check').find('.error-message').first().text('').hide();
//         return;
//     }

//     // --- Representative checkbox ---
//     if ($el.is('#representativeCheck')) {
//         $('#representativeNameField, #representativeNameDiv').toggle($el.is(':checked'));
//         $('#representativeNameInput').next('.error-message').text('').hide();
//         return;
//     }

//     // --- Representative name input ---
//     if ($el.is('#representativeNameInput')) {
//         $el.next('.error-message').text('').hide();
//         return;
//     }

//     // --- Question blocks ---
//     const $block = $el.closest('.consent-question-card, .consent-single-section');
//     if ($block.length) {
//         $block.find('> .error-message, .question-content > .error-message').first().text('').hide();
//     }

//     // --- Option description textareas ---
//     if ($el.is('textarea') && $el.closest('.option-description').length) {
//         $el.next('.error-message').text('').hide();
//     }
// });


/* ---------- AJAX submit ---------- */
$(document).on('submit', '#consent-form', function (e) {
  e.preventDefault();

  // client-side validation
  if (!validateRequiredQuestions()) {
    toastr.error("Please fill all required questions.");
    return;
  }

  const $submitBtn = $('#submit_conete');
  if ($submitBtn.prop('disabled')) return;
  $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

  // prepare formData - use FormData to keep arrays correctly
  const fd = new FormData(this);
  const representativeName = $('#representativeName').val() || '';
  fd.set('representativeName', representativeName);

  const representativeCheck_manual = $('#representativeCheck_manual').is(':checked') ? 1 : 0;
  fd.set('representativeCheck_manual', representativeCheck_manual);

  // add signature if canvas exists (if signature input exists already you can skip)
  const signatureCanvas = document.getElementById('signatureCanvas');
  if (signatureCanvas) {
    const isEdit = parseInt($('#isedit').val() || '0', 10) === 1;
    if (isEdit && consentSignatureCleared === true && isSignatureDrawn === false) {
      fd.set('signature', '');
    } else {
      fd.set('signature', signatureCanvas.toDataURL('image/png'));
    }
  }
  fd.set('signature_touched', consentSignatureTouched ? 1 : 0);
  fd.set('signature_cleared', consentSignatureCleared ? 1 : 0);

  const isedit = parseInt($('#isedit').val() || '0', 10);
  const url = isedit === 1 ? '/consent_update' : '/consent_store';

  // send AJAX (jQuery)
  $.ajax({
    url: url,
    beforeSend: () => blockUI(cardSection, 'Saving Please Wait...'),
    complete: () => {
        unblockUI(cardSection);
          $submitBtn.prop('disabled', false).text(isedit === 1 ? 'Update Consent' : 'Submit Consent');
    },
    type: 'POST',
    data: fd,
    processData: false,
    contentType: false,
    dataType: 'json',
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    success: function (res) {
      if (res.success) {
        toastr.success(res.message || 'Saved');

        $('#consent-form')[0].reset();
        $('#representativeNameDiv').hide();
        $('.option-description textarea').prop('disabled', true).val('');
        // hide errors
        $('.error-message').text('').hide();

        $('#submit_conete').text('Submit');

        // reload table if you have one
        if ($.fn.DataTable && $('#concent_info').length) {
          $('#concent_info').DataTable().ajax.reload(null, false);
        }
        // $('#isedit').val(0);
          //
          if(isedit ===1){

             $('#isedit').val(0);
             concent_info(id_concent_info,mode_concent_info,catagory_concent_info,service_concent_info,service_type_concent_info,concent_id_concent_info,enchoded_by_concent_info,type_concent_info,status_concent_info);
             // Ensure consent modal is open again after edit update success.
             setTimeout(function () {
               if (!$('#concet_form_modal').hasClass('show')) {
                 $('#concet_form_modal').modal('show');
               }
             }, 180);
            // edit_concet();
            // $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton').hide();


          }
          else
          {
             $('#isedit').val(0);
             $('#concet_form_modal').modal('hide');
          }
      } else {
        // server reported logical failure - show message(s)
        if (res.errors) {
          handleServerValidationErrors(res.errors);
        } else {
          toastr.error(res.message || 'Failed saving');
        }
      }
    },
    error: function (xhr) {
      if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
        handleServerValidationErrors(xhr.responseJSON.errors);
      } else {
        toastr.error(xhr.responseJSON?.message || 'An unexpected error occurred.');
      }
    }

  });
});

/* ---------- map server errors to UI ---------- */
function handleServerValidationErrors(errors) {
  // errors is an object: { fieldName: [msg1, msg2] } OR { fieldName: 'msg' }
  Object.keys(errors).forEach(function (field) {
    const msg = Array.isArray(errors[field]) ? errors[field][0] : errors[field];

    // Try to map direct input name
    const $input = $(`[name="${field}"]`);
    if ($input.length) {
      // show error near input's card
      const $card = $input.closest('.consent-question-card, .form-check, #representativeNameDiv');
      $card.find('.error-message').first().text(msg).show();
      return;
    }

    // Fallback: try to find by partial key (for dynamic names like details_* )
    const $possible = $(`[name^="${field}"], [name*="${field}"]`);
    if ($possible.length) {
      const $card = $possible.first().closest('.consent-question-card, .form-check, #representativeNameDiv');
      $card.find('.error-message').first().text(msg).show();
      return;
    }

    // Last fallback: toast it
    toastr.error(msg);
  });
}




  // Global-safe helper for consent blocking targets.
  // Keep this outside inner closures because concent_info() is called from inline onclick.
  if (typeof window.getConsentBlockTarget !== 'function') {
    window.getConsentBlockTarget = function () {
      const consentModalContent = $('#concet_form_modal .modal-content:visible');
      if (consentModalContent.length) return consentModalContent;

      const pageBlock = $('#page-block');
      if (pageBlock.length) return pageBlock;

      return $('body');
    };
  }

  var id_concent_info,mode_concent_info,catagory_concent_info,service_concent_info,service_type_concent_info,concent_id_concent_info,enchoded_by_concent_info,type_concent_info,status_concent_info;

  function normalizeConsentStatus(status) {
    return (status || '').toString().toLowerCase().trim().replace(/\s+/g, '').replace(/[()]/g, '');
  }

  function applyConsentActionVisibility(status) {
    const normalizedStatus = normalizeConsentStatus(status);
    $('#spQuestVerifyButton, #backToDraftButton, #submitedButton, #voidButton, #undovoidButton, #edit_concet_btn').hide();

    if (normalizedStatus === 'draft' || normalizedStatus === 'pending') {
      $('#spQuestVerifyButton').show();
      $('#voidButton').show();
      $('#edit_concet_btn').show();
    } else if (normalizedStatus === 'verified' || normalizedStatus === 'confirmed') {
      $('#backToDraftButton').show();
      $('#submitedButton').show();
      $('#voidButton').show();
      $('#edit_concet_btn').show();
    } else if (normalizedStatus === 'submitted') {
      // $('#backToDraftButton').show();
      $('#edit_concet_btn').show();
      $('#voidButton').show();
    } else if (normalizedStatus.startsWith('void')) {
      // $('#backToDraftButton').show();
      $('#edit_concet_btn').hide();
      $('#undovoidButton').show();
    }
  }


  function concent_info(id, mode, catagory, service, service_type, concent_id, enchoded_by, type, status) {
    const consentBlockTarget = getConsentBlockTarget();
    blockUI(consentBlockTarget, ' Please Wait Rendering Consent For Edit...');
    id_concent_info = id;
    mode_concent_info = mode;
    catagory_concent_info = catagory;
    service_concent_info = service;
    service_type_concent_info = service_type;
    concent_id_concent_info = concent_id;
    enchoded_by_concent_info = enchoded_by;
    type_concent_info = type;
    status_concent_info = status;
    isSigned = false;

    applyConsentActionVisibility(status);
    $('#consentActionsDropdownGroup').show();

    $('#isedit').val(0);
    $('#consent-container').html('');

    $('#consent_id').val(id);
    $('#header_info').hide();
    $('#headerconcete_info').show();

    document.getElementById('consent-container').style.display = 'block';
    $('#consent-container').removeClass('d-none');

    $('#print_div_concet').show();

    $('#catagory_input').val(catagory);
    $('#service_type_input').val(service);
    $('#service_id_input').val(service_type);
    $('#service_type_title').val(type);
    const client_Id = $('#clientIdInput').val();

    $.ajax({
        url: `/spa_client_show/${client_Id}`,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            const client = response.data[0];
            const fallbackImage = gender || 'missing_image.png';
        },
        error: function (xhr, status, error) {
            console.error('Error fetching client data:', error);
            alert('Failed to load client information. Please try again.');
        }
    });

    $('#serviceModalLabel').text(`Add Consent`);
    $('#concent_code_status').show();
    $('#concet_id_info').show();
    $('#status_display_concent').show();
    const clientId = $('#clientIdInput').val();
    $('#client_id_concent').val(clientId);

    $('#id_concent').val(id);
    $('#mode_concent').val(mode || 'N/A');
    $('#type_concent').val(type || 'N/A');
    $('#sp_type_label').val(type || 'N/A');

    $('#serviceModalLabel').text(`Consent Information`);
    $('#concent_mode').text(mode || 'N/A');
    $('#sp_mode_label').text(mode || 'N/A');
    $('#concent_type_lbl').text(service_type || 'N/A');
    $('#sp_concent_type_lbl').text(service_type || 'N/A');
    $('#sp_ref_no_label').text(concent_id || 'N/A');
    $('#sp_encoded_by_label').text(enchoded_by || 'N/A');

    if (catagory === 0) {
        $('#cocnet_type_lbl').text('servoce');
    } else {
        $('#cocnet_type_lbl').text('Catagory');
    }

    document.getElementById('consent-container').style.display = 'block';

    $.ajax({
        url: '/consent-data',
        type: 'GET',
        success: function (html) {
            $('#consent-container').removeClass('d-none').html(html);
        },
        error: function () {
            $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
        }
    });

    $('#print_concent').show();
    $('#submit_conete').hide();
    $('#serviceModalLabel_concent').text('Concent Informaion');
    $('#headerconcete_info').hide();
    $('#concet_form_modal').modal('show');

    $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

    $.ajax({
        url: `/client_concent_form_info/${id}/${mode}/${catagory}/${service}`,
        type: 'GET',
        complete: () => {
            unblockUI(consentBlockTarget);
        },
        success: function (response) {
            $('#consent_id').val(id);
            $('#concet_id_info').text(`${response.consent_info.concent_id}`);

            const fallbackImageSignature = gender || 'no_signature.png';
            const signature = response.consent_info.signature
                ? `${response.consent_info.signature}`
                : `/image/${fallbackImageSignature}`;

            $('#client_concent_signature').attr('src', signature);

            let colorClass = '';
            switch (response.consent_info.status) {
                case 'Active': colorClass = 'bg-success'; break;
                case 'Pending': colorClass = 'bg-warning'; break;
                case 'Verified': colorClass = 'bg-primary'; break;
                case 'Submitted': colorClass = 'bg-success'; break;
                case 'Draft': colorClass = 'bg-secondary'; break;
                case 'Void(Pending)':
                case 'Void(Verified)':
                case 'Void(Draft)':
                case 'Void(Confirmed)': colorClass = 'bg-danger'; break;
                case 'Return': colorClass = 'bg-dark'; break;
                case 'Inactive': colorClass = 'bg-danger'; break;
                default: colorClass = 'bg-info'; break;
            }

            setConsentHeaderStatus(response.consent_info.status);
            applyConsentActionVisibility(response.consent_info.status);
            $('#statusdisplay').html(`<span class="badge badge-info">${response.consent_info.status}</span>`);
            $('#client_id_info').text(getClientDisplayId());

            renderConsentAnswerViewWithFallback(response.data, response.consent_info, response.terms);

            setTimeout(() => {
                document.querySelectorAll('.option-trigger:checked').forEach(el => {
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                });

                if ($.fn.select2) {
                    const $modal = $('#concet_form_modal');
                    $modal.find('select.select2').each(function () {
                        const $el = $(this);
                        if ($el.hasClass('select2-hidden-accessible')) {
                            $el.select2('destroy');
                        }
                        $el.select2({
                            width: '100%',
                            dropdownParent: $modal,
                            dropdownCssClass: 'client-consent-modal-dropdown'
                        });
                    });
                }
            }, 200);

            window.consentInfoActions = response.actions || [];
            setminilog(window.consentInfoActions, '#concent_add_client_minilog');

            $('#spaConsentCheck').off('change').on('change', function () {
                if ($(this).is(':checked')) {
                    clearSignaturePad();
                    $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
                } else {
                    $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
                    $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
                    $('#representativeNameDiv').hide();
                    $('#representativeName').val('');
                }
            });
        },
        error: function () {
            Swal.fire('Error', 'Failed to load consent form data', 'error');
            $('#concet_form_modal').modal('hide');
        }
    });

    $('#signature_info').show();
    $('#information_header_concent_info').show();
}

$(document).on('click', '#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton', function () {
    const $btn = $(this);
    const action = $btn.data('action');
    const consentId = $('#consent_id').val();

    const actionConfig = {
        'verify': { title: 'Verify Consent', text: 'Are you sure you want to verify this consent?', confirmText: 'Yes, Verify', waitMessage: 'Verifying Please Wait...', btnText: 'Verifying...' },
        'draft': { title: 'Back to Draft', text: 'Are you sure you want to send this consent back to draft?', confirmText: 'Yes, Back to Draft', waitMessage: 'Back To Draft Please Wait...', btnText: 'Updating...' },
        'undo-void': { title: 'Undo Void', text: 'Are you sure you want to undo the void on this consent?', confirmText: 'Yes, Undo Void', waitMessage: 'Undoing Please Wait...', btnText: 'Undoing...' },
        'submitted': { title: 'Mark as Submitted', text: 'Are you sure you want to submit this consent?', confirmText: 'Yes, Submit', waitMessage: 'Submitting Please Wait...', btnText: 'Submitting...' },
        'void': { waitMessage: 'Voiding Please Wait...', btnText: 'Voiding...' }
    };

    function handleSuccess(res, originalHtml) {
        toastr.success(res.message, '', { timeOut: 1000, extendedTimeOut: 500 });
        $('#statusLabel').text(res.status);
        updateConsentButtons(res.status);
        window.consentInfoActions = res.actions || window.consentInfoActions || [];
        setminilog(window.consentInfoActions, '#concent_add_client_minilog');

        if ($.fn.DataTable && $('#concent_info').length) {
            $('#concent_info').DataTable().ajax.reload(null, false);
        }

        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').prop('disabled', false);
        $btn.html(originalHtml);
    }

    function handleError(originalHtml) {
        toastr.error('Failed to update status.');
        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').prop('disabled', false);
        $btn.html(originalHtml);
    }

    function sendConsentAjax(data, waitMessage, btnText) {
        const originalHtml = $btn.html();
        $btn.html(`<i class="fa fa-spinner fa-spin"></i> ${btnText}`);
        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').prop('disabled', true);

        $.ajax({
            url: '/consent/' + consentId + '/status',
            method: 'POST',
            data: data,
            beforeSend: () => blockUI(getConsentBlockTarget(), waitMessage),
            complete: () => unblockUI(getConsentBlockTarget()),
            success: function (res) {
                if (res.success) handleSuccess(res, originalHtml);
                else handleError(originalHtml);
            },
            error: function () {
                handleError(originalHtml);
            }
        });
    }

    const config = actionConfig[action] || {
        title: 'Confirm',
        text: `Are you sure you want to ${action} this consent?`,
        confirmText: 'Yes, Submit',
        waitMessage: 'Submitting Please Wait...',
        btnText: 'Processing...'
    };

    const isVoidAction = action === 'void';
    const isDraftAction = action === 'draft';
    const useBootstrapConfirmationModal = isVoidAction || isDraftAction;
    const confirmBtnText = (config.confirmText || 'Confirm').replace(/^Yes,\s*/i, '');

    if (useBootstrapConfirmationModal) {
        const $modal = $('#confirmationModal');
        const $reasonBox = $('#reason_box');
        const $reason = $('#confirm_reason');
        const $reasonError = $('#confirm_reason-error');

        $('#confirmationModalLabel').text('Confirmation');
        $modal.find('.modal-body > p').text(config.text || 'Are you sure you want to proceed?');
        $('#confirmButton').text(confirmBtnText || 'Confirm');
        $('#cancelButton').text('Close');

        $reasonBox.toggle(isVoidAction || isDraftAction);
        $reason.attr(
            'placeholder',
            isVoidAction ? 'Enter void reason' : 'Enter back to draft reason'
        );
        $reason.val('');
        $reasonError.text('');

        $('#confirmButton').off('click.statusConfirm').on('click.statusConfirm', function () {
            const reason = ($reason.val() || '').trim();
            if ((isVoidAction || isDraftAction) && !reason) {
                $reasonError.text(
                    isVoidAction ? 'Void reason is required.' : 'Back to draft reason is required.'
                );
                return;
            }

            $reasonError.text('');
            $modal.modal('hide');
            if (isVoidAction || isDraftAction) {
                sendConsentAjax(
                    { _token: $('meta[name="csrf-token"]').attr('content'), action: action, reason: reason },
                    config.waitMessage,
                    config.btnText
                );
            } else {
                sendConsentAjax(
                    { _token: $('meta[name="csrf-token"]').attr('content'), action: action },
                    config.waitMessage,
                    config.btnText
                );
            }
        });

        $modal.off('hidden.bs.modal.statusConfirm').on('hidden.bs.modal.statusConfirm', function () {
            $reasonError.text('');
            $reason.val('');
            $reasonBox.hide();
        });

        $modal.modal('show');
        return;
    }

    Swal.fire({
        title: 'Confirmation',
        html: config.text || 'Are you sure you want to proceed?',
        icon: 'question',
        backdrop: true,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: confirmBtnText,
        cancelButtonText: 'Close',
        reverseButtons: false,
        customClass: {
            container: 'consent-confirm-container',
            popup: 'consent-confirm-popup',
            title: 'consent-confirm-title',
            htmlContainer: 'consent-confirm-html',
            confirmButton: 'consent-confirm-confirm',
            cancelButton: 'consent-confirm-cancel',
            closeButton: 'consent-confirm-close'
        }
    }).then((result) => {
        if (!result.isConfirmed) {
            $btn.prop('disabled', false);
            return;
        }

        sendConsentAjax(
            { _token: $('meta[name="csrf-token"]').attr('content'), action: action },
            config.waitMessage,
            config.btnText
        );
    });
});

function updateConsentButtons(status) {
    let badgeClass = 'badge-secondary';

    switch (status) {
        case 'Pending':
            badgeClass = 'badge-danger';
            break;
        case 'Verified':
            badgeClass = 'badge-primary';
            break;
        case 'Confirmed':
            badgeClass = 'badge-success';
            break;
        case 'Draft':
            badgeClass = 'badge-secondary';
            break;
        case 'Void(Pending)':
        case 'Void(Verified)':
        case 'Void(Confirmed)':
        case 'Void(Draft)':
            badgeClass = 'badge-danger';
            break;
        case 'Active':
            badgeClass = 'badge-success';
            break;
        case 'Submitted':
            badgeClass = 'badge-success';
            break;
        case 'Inactive':
            badgeClass = 'badge-danger';
            break;
    }

    setConsentHeaderStatus(status);

    applyConsentActionVisibility(status);
}

function setConsentHeaderStatus(status) {
    const safeStatus = status || 'N/A';
    const normalizedStatus = safeStatus.toLowerCase().trim().replace(/\s+/g, '').replace(/[()]/g, '');
    const $statusEl = $('#status_display_concent');
    const $consentIdEl = $('#concet_id_info');

    $statusEl.removeClass('text-success text-danger text-warning text-primary text-info text-secondary text-dark');
    $consentIdEl.removeClass('text-success text-danger text-warning text-primary text-info text-secondary text-dark');

    let textClass = 'text-secondary';
    if (normalizedStatus === 'active' || normalizedStatus === 'submitted' || normalizedStatus === 'confirmed') {
        textClass = 'text-success';
    } else if (normalizedStatus === 'verified') {
        textClass = 'text-primary';
    } else if (normalizedStatus === 'pending') {
        textClass = 'text-warning';
    } else if (normalizedStatus === 'draft' || normalizedStatus === 'backtodraft') {
        textClass = 'text-dark';
    } else if (normalizedStatus.startsWith('void') || normalizedStatus === 'inactive') {
        textClass = 'text-danger';
    } else if (normalizedStatus === 'return') {
        textClass = 'text-dark';
    }

    $statusEl.addClass(textClass).text(safeStatus);
    $consentIdEl.addClass(textClass);
}

function send_concent_by(method) {
      const deviceList = @json($device);
      const hostUrl = document.getElementById('host_url').value.replace(/\/+$/, '');
      const clientIdInput = document.getElementById('clientIdInput');

      if (!clientIdInput) {
          console.error('Client ID input not found');
          return;
      }

      const clientId = clientIdInput.value.trim();
      if (!/^\d+$/.test(clientId)) {
          Swal.fire({
              icon: 'error',
              title: 'Invalid Client ID',
              text: 'Please enter a valid numeric Client ID.',
          });
          return;
      }

      // Handle QR Code method separately
      if (method === 'qrcode') {
          const fullUrl = `${hostUrl}/spa_concent/${clientId}/general`;
          Swal.fire({
              title: 'Scan to Open Consent Form',
              html: `<div style="display: flex; justify-content: center;"><div id="qrcode"></div></div>`,
              width: '400px',
              confirmButtonText: 'Close',
              showCloseButton: true,
              showConfirmButton: true,
              customClass: {
                  confirmButton: 'swal2-confirm btn btn-danger',
                  closeButton: 'swal2-close',
                  popup: 'swal2-popup'
              },
              buttonsStyling: false,
              didOpen: () => {
                  new QRCode(document.getElementById("qrcode"), {
                      text: fullUrl,
                      width: 200,
                      height: 200,
                  });
              }
          });
          return; // Exit after showing QR code
      }

      // For push method, show tablet/service selection
      const tabletOptions = `
        <select id="swal_tablet_id" class="form-select w-100">
          <option value="" selected>- Select Tablet -</option>
          ${deviceList.map(device => `
            <option value="${device.id}">${device.name}   ${device.browser} "Browser"</option>
          `).join('')}
        </select>`;

      const serviceOptions = `
        <select id="swal_service_type" class="form-select w-100">
          <option value="" selected>- Select Service Type -</option>
          <option value="general">General</option>
          <option value="Massage">Massage Therapy</option>
          <option value="Facial">Facial Treatment</option>
          <option value="Body">Body Treatments</option>
          <option value="Waxing">Waxing & Hair Removal</option>
          <option value="Nails">Manicure & Pedicure</option>
          <option value="Makeup">Makeup Services</option>
          <option value="Hair">Hair Styling & Treatment</option>
          <option value="Aromatherapy">Aromatherapy</option>
          <option value="Scrub">Body Scrub & Polish</option>
          <option value="Wellness">Wellness & Holistic Therapy</option>
        </select>`;
      // When user chooses Service / Category radio
      $('input[name="selection_type"]').on('change', function () {
          let selectionType = $(this).val();
          openServiceTypeSwal(selectionType);
      });
      // Init Select2 for Tablet when Swal opens
      $('#swal_tablet_id').select2({
          dropdownParent: $('.swal2-container'),
          width: '100%'
      });

      // Init Select2 for Service/Category when options are loaded
      $('#swal_service_type').select2({
          dropdownParent: $('.swal2-container'),
          width: '100%'
      });



      Swal.fire({
          title: 'Send Consent',
          html: `
            <div class="d-flex flex-column align-items-center" style="overflow-x: hidden; max-width: 100%; box-sizing: border-box;">

                  <!-- Tablet Dropdown -->
                  <div class="form-group text-center " style="width:90%; box-sizing: border-box;">
                      <label class="form-label fw-bold">Tablet <span class="text-danger">*</span></label>
                      <select id="swal_tablet_id" class="form-select">
                          <option value="" selected>- Select Tablet -</option>
                          ${deviceList.map(device => `
                              <option value="${device.id}">${device.name} (${device.browser} Browser)</option>
                          `).join('')}
                      </select>
                      <div class="text-danger mt-1" id="swal_tablet_error"></div>
                  </div>

                  <!-- Service / Category Radio -->
                  <div class="form-group text-center " style="width:90%; box-sizing: border-box;">
                      <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                      <div class="d-flex justify-content-center mt-2 flex-wrap" id="swal_service_or_category_container">
                          <div class="form-check me-3 mb-2">
                              <input class="form-check-input" type="radio" name="swal_selection_type" id="swal_select_service" value="service">
                              <label class="form-check-label" for="swal_select_service">Service</label>
                          </div>
                          <div class="form-check mb-2">
                              <input class="form-check-input" type="radio" name="swal_selection_type" id="swal_select_category" value="category">
                              <label class="form-check-label" for="swal_select_category">Category</label>
                          </div>
                      </div>
                      <div class="text-danger mt-1" id="swal_selection_type_error"></div>
                  </div>

                  <!-- Service / Category Dropdown -->
                  <div class="form-group text-center " style="width:90%; box-sizing: border-box;">
                      <label class="form-label fw-bold">Service / Category <span class="text-danger">*</span></label>
                      <select id="swal_service_type" class="form-select">
                          <option value="" selected>- Select One -</option>
                      </select>
                      <div class="text-danger mt-1" id="swal_service_type_error"></div>
                  </div>

              </div>
          `,

          showCancelButton: true,
          confirmButtonText: 'Send',
          cancelButtonText: 'Cancel',
          customClass: {
              confirmButton: 'btn btn-info ml-2',
              cancelButton: 'btn btn-danger',
              popup: 'swal2-popup'
          },
          didOpen: () => {
              // Apply Select2 to Tablet
              $('#swal_tablet_id').select2({
                  dropdownParent: $('.swal2-container'),
                  width: '100%'
              });

              $('#swal_service_type').select2({
                  dropdownParent: $('.swal2-container'),
                  width: '100%'
              });

              // Apply Select2 to Service / Category AFTER radio is selected
              $(document).on('change', 'input[name="swal_selection_type"]', function () {
                  let selectionType = $(this).val();
                  updateServiceTypeOptions(selectionType); // you need to define this AJAX to load options
              });
          },
          preConfirm: () => {
              let tablet = $('#swal_tablet_id').val();
              let type = $('input[name="swal_selection_type"]:checked').val(); // service or category
              let selectedId = $('#swal_service_type').val(); // actual selected service/category ID

              // Validation
              if (!tablet) {
                  $('#swal_tablet_error').text('Please select a tablet.');
                  return false;
              }
              if (!type) {
                  $('#swal_selection_type_error').text('Please choose Service or Category.');
                  return false;
              }
              if (!selectedId) {
                  $('#swal_service_type_error').text('Please select a service type.');
                  return false;
              }

              // AJAX inside Promise
              return new Promise((resolve, reject) => {
                  $.ajax({
                      url: '/send-consent',
                      type: 'POST',
                      data: {
                          id: clientId,
                          tablet_id: tablet,
                          service_type: type,           // service or category
                          service_category_id: selectedId,
                          _token: $('meta[name="csrf-token"]').attr('content')
                      },
                      success: function(response) {
                          toastr.options = {
                              "closeButton": true,
                              "progressBar": true,
                              "positionClass": "toast-top-right",
                              "timeOut": "3000"
                          };
                          toastr.success(response.success || 'Consent request sent successfully!');
                          resolve(response);
                      },
                      error: function(xhr) {
                          if (xhr.status === 409) {
                              Swal.fire('Duplicate', xhr.responseJSON?.message || 'This consent already exists.', 'warning');
                          } else {
                              Swal.fire('Error', 'An error occurred while sending the request.', 'error');
                          }
                          reject(xhr);
                      }
                  });
              });
          }
      });



  }

  // Load service/category dynamically and enable Select2
  function updateServiceTypeOptions(selectionType) {
      let url = selectionType === 'service' ? '/services_list_spa' : '/category_list_spa';

      $.ajax({
          url: url,
          type: 'GET',
          success: function (data) {
              let $select = $('#swal_service_type');
              $select.empty().append('<option value="" selected>- Select One -</option>');

              let items = selectionType === 'service' ? data.services : data.categories;
              items.forEach(function (item) {
                  let value = item.id;
                  let name = selectionType === 'service' ? item.name : item.Name;
                  $select.append(`<option value="${value}">${name}</option>`);
              });

              // Apply Select2 NOW (after options are loaded)
              $select.select2({
                  dropdownParent: $('.swal2-container'),
                  width: '100%'
              });

              $('#swal_service_type_error').text('');
          },
          error: function () {
              $('#swal_service_type_error').text('Failed to load options.');
          }
      });
  }

  // Concent Section
  // document.addEventListener('DOMContentLoaded', function() {
  //     // Handle changes to radio buttons and checkboxes
  //     document.addEventListener('change', function(e) {
  //         const input = e.target.closest('.option-trigger');
  //         if (!input) return;

  //         // Handle Radio Buttons
  //         if (input.type === 'radio') {
  //             const targetId = input.dataset.target;
  //             if (!targetId) return;

  //             // Hide and disable all textareas in this radio group
  //             document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
  //                 const otherId = radio.dataset.target;
  //                 if (otherId) {
  //                     const textareaContainer = document.getElementById(otherId);
  //                     textareaContainer.style.display = 'none';
  //                     textareaContainer.querySelector('textarea').disabled = true;
  //                 }
  //             });


  //             // Show and enable the current radio's textarea
  //             const textareaContainer = document.getElementById(targetId);
  //             textareaContainer.style.display = 'block';
  //             textareaContainer.querySelector('textarea').disabled = false;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', input.dataset.required === 'required');
  //         }

  //         // Handle Checkboxes
  //         else if (input.type === 'checkbox') {
  //             const targetId = input.dataset.target;
  //             if (!targetId) return;

  //             const textareaContainer = document.getElementById(targetId);
  //             if (!textareaContainer) return;

  //             // Show/hide and enable/disable the textarea based on checkbox state
  //             textareaContainer.style.display = input.checked ? 'block' : 'none';
  //             textareaContainer.querySelector('textarea').disabled = !input.checked;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', input.checked && input.dataset.required === 'required');
  //         }
  //     });

  //     // Initialize pre-selected options
  //     document.querySelectorAll('input[type="radio"].option-trigger:checked').forEach(radio => {
  //         const targetId = radio.dataset.target;
  //         if (targetId) {
  //             const textareaContainer = document.getElementById(targetId);
  //             textareaContainer.style.display = 'block';
  //             textareaContainer.querySelector('textarea').disabled = false;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', radio.dataset.required === 'required');
  //         }
  //     });

  //     document.querySelectorAll('input[type="checkbox"].option-trigger:checked').forEach(checkbox => {
  //         const targetId = checkbox.dataset.target;
  //         if (targetId) {
  //             const textareaContainer = document.getElementById(targetId);
  //             textareaContainer.style.display = 'block';
  //             textareaContainer.querySelector('textarea').disabled = false;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', checkbox.dataset.required === 'required');
  //         }
  //     });
  // });
document.addEventListener('DOMContentLoaded', function() {
      // Handle radio & checkbox changes
      document.addEventListener('change', function(e) {
        const input = e.target.closest('.option-trigger');
        if (!input) return;

        const targetId = input.dataset.target;
        const isRequired = input.dataset.required === 'required';
        const isNone = input.dataset.required === 'none';

        // --- Handle Radio Buttons ---
        if (input.type === 'radio') {
          // Hide & disable all textareas in the same radio group
          document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
            const otherId = radio.dataset.target;
            if (otherId) {
              const container = document.getElementById(otherId);
              if (container) {
                container.style.display = 'none';
                const ta = container.querySelector('textarea');
                if (ta) {
                  ta.disabled = true;
                  ta.removeAttribute('required');
                  ta.value = '';
                }
              }
            }
          });

          // Skip showing textarea if data-required="none"
          if (isNone) return;

          // Show and enable the current radio's textarea
          if (targetId) {
            const container = document.getElementById(targetId);
            if (container) {
              container.style.display = 'block';
              const ta = container.querySelector('textarea');
              if (ta) {
                ta.disabled = false;
                ta.toggleAttribute('required', isRequired);
              }
            }
          }
        }

        // --- Handle Checkboxes ---
        else if (input.type === 'checkbox') {
          if (!targetId) return;
          const container = document.getElementById(targetId);
          if (!container) return;
          const ta = container.querySelector('textarea');
          if (!ta) return;

          if (input.checked && !isNone) {
            container.style.display = 'block';
            ta.disabled = false;
            ta.toggleAttribute('required', isRequired);
          } else {
            container.style.display = 'none';
            ta.disabled = true;
            ta.removeAttribute('required');
            ta.value = '';
          }
        }
      });

      // --- Initialize pre-selected options ---
      document.querySelectorAll('input.option-trigger:checked').forEach(input => {
        const targetId = input.dataset.target;
        const isRequired = input.dataset.required === 'required';
        const isNone = input.dataset.required === 'none';

        if (!targetId || isNone) return;
        const container = document.getElementById(targetId);
        if (container) {
          container.style.display = 'block';
          const ta = container.querySelector('textarea');
          if (ta) {
            ta.disabled = false;
            ta.toggleAttribute('required', isRequired);
          }
        }
      });
});


  $('#type_sc').on('change', function () {
    $('#consent-container')
    .html('')           // clear content
    .addClass('d-none'); // hide div

    if ($(this).val() === 'Service') {
      $('#service_div').show();
      $('#category_div').hide();
      $('#category').val('').trigger('change'); // clear category
    } else {
      $('#category_div').show();
      $('#service_div').hide();
      $('#service').val('').trigger('change'); // clear service
    }
  });

  function getConsentFieldContainer(inputElement) {
      if (!inputElement) return null;
      return inputElement.closest('[class*="col-"]') || inputElement.parentElement;
  }

  // Function to clear error messages for a specific input
  function clearErrorMessage(inputElement) {
      const parent = getConsentFieldContainer(inputElement);
      if (!parent) return;
      const errorSpan = parent.querySelector('.validation-error');
      if (errorSpan) {
          errorSpan.remove();
      }
  }

  // Add change event listeners to clear error messages, accounting for select2
  ['collection_mode', 'type_sc', 'service', 'category'].forEach(id => {
      const element = document.getElementById(id);
      if (element) {
          // Use jQuery for select2 compatibility
          $(element).on('change select2:select', function() {
              clearErrorMessage(element);
          });
      }
  });

  document.getElementById('show_concete_div').addEventListener('click', function() {

    // Get values of selections
      const collectionMode = document.getElementById('collection_mode').value;
      const type = document.getElementById('type_sc').value;
      const service = document.getElementById('service').value || null;
      const category = document.getElementById('category').value || null;

      // Clear previous error messages
      document.querySelectorAll('.validation-error').forEach(el => el.remove());
      $('#consent-container').html('').addClass('d-none'); // Clear and hide consent container

      // Validation flags
      let isValid = true;

      // Validation for Collection Mode
      if (!collectionMode) {
          isValid = false;
          const parent = getConsentFieldContainer(document.getElementById('collection_mode'));
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.textContent = 'Please select Collection Mode';
          if (parent) parent.appendChild(errorSpan);
      }

    // Validation for Type
      if (!type) {
          isValid = false;
          const parent = getConsentFieldContainer(document.getElementById('type_sc'));
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.innerHTML = '<b>This field is required</b>';
          if (parent) parent.appendChild(errorSpan);

          const parent_ser = getConsentFieldContainer(document.getElementById('service'));
          const errorSpan_ser = document.createElement('span');
          errorSpan_ser.className = 'validation-error text-danger';
          errorSpan_ser.innerHTML = '<b>This field is required</b>';
          if (parent_ser) parent_ser.appendChild(errorSpan_ser);

          const parent_cat = getConsentFieldContainer(document.getElementById('category'));
          const errorSpan_cat = document.createElement('span');
          errorSpan_cat.className = 'validation-error text-danger';
          errorSpan_cat.innerHTML = '<b>This field is required</b>';
          if (parent_cat) parent_cat.appendChild(errorSpan_cat);
      }

      // Validation for Service (if Type is Service)
      if (type === 'Service' && !service) {
          isValid = false;
          const parent = getConsentFieldContainer(document.getElementById('service'));
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.innerHTML = '<b>Please select a Service</b>';
          if (parent) parent.appendChild(errorSpan);
      }

      // Validation for Category (if Type is Category)
      if (type === 'Category' && !category) {
          isValid = false;
          const parent = getConsentFieldContainer(document.getElementById('category'));
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.innerHTML = '<b>Please select a Category</b>';
          if (parent) parent.appendChild(errorSpan);
      }

      // If validation fails, stop further execution
      if (!isValid) {
          return;
      }

      // Build the URL with explicit nulls
      let url = `/consent-data/${category ?? 'null'}/${service ?? 'null'}`;
      $('#submit_conete').show();

      // Ajax request
      $.ajax({
          url: url,
          type: 'GET',
          beforeSend: function () {
              // Show loading spinner
              $('#consent-container')
                  .removeClass('d-none')
                  .html(`
                      <div class="d-flex justify-content-center align-items-center p-3">
                          <div class="spinner-border text-primary" role="status">
                              <span class="visually-hidden"></span>
                          </div>
                          <span class="ms-2">Loading consent data...</span>
                      </div>
                  `);
          },
          success: function (html) {

              $('#consent-container').html(html).removeClass('d-none');
              document.getElementById('consent-container').style.display = 'block';
              initSignatureCanvas();
                   $('#representativeDiv').css('display', 'none');
              $('#manualSignDiv').css('display', 'none');
              $('#signature_div').css('display', 'none');
              $('#div_submit').html('').addClass('d-none'); // hide div

              $('#spaConsentCheck').off('change').on('change', function () {
                  if ($(this).is(':checked')) {
                      clearSignaturePad();
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
                  } else {
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
                      $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
                      $('#representativeNameDiv').hide();
                      $('#representativeName').val('');
                  }
              });
          },
          error: function () {
              $('#consent-container')
                  .removeClass('d-none')
                  .html('<p class="text-danger">Failed to load consent data.</p>');
          }
      });



      // If validation passed, show the consent container
      document.getElementById('consent-container').style.display = 'block';
  });

  document.getElementById('consent-form').addEventListener('submit', function (e) {
    const canvas = document.getElementById('signatureCanvas');
    const dataUrl = canvas.toDataURL(); // Base64 image (PNG)
    // document.getElementById('signature_data').value = dataUrl;
  });

      function viewActionClientInformatoin() {
          const actions = window.clientInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> User Log Information');
            $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
              return;
          }

          setminilog(actions, '#universal-action-log-canvas');
      }

      function viewActionConsentInformatoin() {
          const actions = window.consentInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Consent User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
              return;
          }

          setminilog(actions, '#universal-action-log-canvas');
      }

      function viewActionServiceInformatoin() {
          const actions = window.serviceInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Wellness User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
              return;
          }

          setminilog(actions, '#universal-action-log-canvas');
      }


      function setminilog(actions, targetPosition) {
              var list = '';
              var pointColor = 'primary';
              var reason = '';
              const statusColorMap = {
                  'Pending': 'warning',
                  'Verify (Bulk)': 'primary',
                  'Verified': 'primary',
                  'Confirmed': 'success',
                  'Void(Pending)': 'danger',
                  'Void(Verified)': 'danger',
                  'Void(Confirmed)': 'danger',
                  'Undo Approve (Bulk)': 'danger',
                  'Return': 'info',
                  'Active': 'success',
                  'Inactive': 'secondary',
                  'Draft': 'warning',
                  'Draft (Bulk)': 'warning',
                  'Void': 'danger',
                  'Submitted': 'info',
                  'Void(Draft)': 'danger',
                  'Approved': 'success',
                  'Approval (Bulk)': 'success',
                  'Approval (ult)': 'success',
                  'Undo': 'secondary',
                  'Undo Void': 'secondary',
                  'Reverted': 'warning',
                  'Created': 'success',
                  'Added': 'success',
                  'Updated': 'warning',
                  'Edited': 'warning',
                  'Back to Draft': 'warning',
                  'Invoice Pending': 'warning',
                  'Verify': 'success',
                  'Rejected': 'danger',
                  'In Progress': 'primary',
                  'Check-in, for Triage': 'warning',
                  'Undo Checkin': 'warning',
                  'Absent on Call': 'danger',
                  'Back to Verified': 'warning',
                  'Assigned Physician, for Treatment': 'primary',
                  'Assigned Physician, for Triage': 'primary',
                  'Rescheduled': 'secondary',
                  'Expired': 'danger'
              };
              $(targetPosition).html('');
              $.each(actions, function(index, value) {
                  pointColor = statusColorMap[value.status] || statusColorMap[value.action] || 'primary';

                  if (value.status === 'Void' || value.status === 'Back to Draft' || value.status === 'Rejected' || value.status === 'Undo Checkin') {
                      reason = '<p class="text-muted"><b><u>Reason:</u></b> ' + (value.reason || '') + '.</p>';
                  } else if (value.status === 'Assigned Physician, for Treatment' || value.status === 'Assigned Physician, for Triage') {
                      reason = '<p class="text-muted">' + (value.reason || '') + '.</p>';
                  } else if (value.status === 'Expired') {
                      value.user = 'Automatic';
                  }
                  list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                      pointColor +
                      ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">' + value.action +
                      '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                      '</br></span><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                      .time + '</span>' + reason + '</div></li>';
                  reason = '';
              });
              $(targetPosition).append(list);
              setTimeout(function() {
                  $(targetPosition).parent().scrollTop(0)
              }, 200);
      }

  $('#service_form').on('submit', function(e) {
      e.preventDefault();
      $(".error-text").remove(); // clear old errors
      let id = $('#client_id_service').val(); // client ID from form
      const wasWellnessEdit = window.__isWellnessEdit === true;
      const editedRecreationId = $('#service_id').val();
      const editWellnessInfoId = window.__reopenWellnessInfoId || editedRecreationId;

      var formData = $(this).serialize();

      $.ajax({
          url: '/create_client_module',
          beforeSend: () => blockUI(cardSection, 'Saving Please Wait...'),
          complete: () => {
              unblockUI(cardSection);
          },
          type: 'POST',
          data: formData,
          success: function(response) {
              if (response.success) {
                  toastr.success(response.success);
                  $('#serviceModal').modal('hide');
                  $('#service_form')[0].reset();

                $.ajax({
                  url: `/client_module_list/${id}`, // Laravel route
                  method: 'GET',
                  dataType: 'json',
                  success: function (response) {
                      var clients_table = $('#clients-table').DataTable();
                        clients_table.draw(false);
                      let container = $('#recreation_div');
                      container.html(''); // Clear existing cards

                      const modules = response.module || []; // get the module array
                      if (!modules.length) {
                          container.append('<p style="color: #888; font-style: italic;">No modules found for this client.</p>');
                          return;
                      }

                      modules.forEach(item => {
                          let badgeBg = '';
                          let badgeColor = '';

                          if (item.StatusName.toLowerCase() === 'active') {
                              badgeBg = '#d4edda';
                              badgeColor = '#155724';
                          } else if (item.StatusName.toLowerCase() === 'inactive') {
                              badgeBg = '#f8d7da';
                              badgeColor = '#721c24';
                          } else {
                              badgeBg = '#fff3cd';
                              badgeColor = '#856404';
                          }

                          const card = `
                          <div class="m-1 wellness-recreation-card" style="background-color: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 10px; width: 220px; position: relative;">
                              <p style="background-color: ${badgeBg}; color: ${badgeColor}; padding: 3px 8px; border-radius: 4px; position: absolute; top: 10px; left: 10px; margin: 0; font-size: 0.78rem; line-height: 1.2;">
                                <strong> ${item.StatusName}</strong>
                              </p>

                              <div style="text-align: right; font-size: 0.9rem; line-height: 1.2; padding-top: 1px;" class="icon-containerm-2">
                                  <strong>${item.module_name}</strong> ${item.icon || ''}
                              </div>

                              <p class="m-1" style="font-size: 0.82rem; line-height: 1.25;">
                                  Wellness Active Date:<br><strong>${item.registration_date || 'N/A'}</strong>
                              </p>
                              <button type="button" onclick="return info_recreation_services(${item.client_module_id}, event);" class="btn btn-info btn-sm" style="padding: 0.2rem 0.5rem; font-size: 0.76rem; line-height: 1.2;">
                                  Info
                              </button>
                          </div>
                          `;
                          container.append(card);
                      });

                      // After editing wellness, reopen Wellness Info modal for the updated record.
                        if (wasWellnessEdit) {
                            let targetRecreationId = editWellnessInfoId;

                            // Fallback: if backend returns a changed id, resolve from refreshed cards by selected module.
                            if ((!targetRecreationId || !modules.some(m => String(m.client_module_id) === String(targetRecreationId)))) {
                                const selectedModuleId = $('#serviceSelect').val();
                                const matchedModule = modules.find(m => String(m.module_id) === String(selectedModuleId));
                                if (matchedModule && matchedModule.client_module_id) {
                                    targetRecreationId = matchedModule.client_module_id;
                                }
                            }

                            if (targetRecreationId) {
                                const $serviceModal = $('#serviceModal');
                                const reopenWellnessInfo = function () {
                                    info_recreation_services(targetRecreationId, null);
                                };

                                // If edit modal is still visible, wait for it to close.
                                // If already closed, open wellness info immediately.
                                if ($serviceModal.hasClass('show')) {
                                  $serviceModal
                                    .off('hidden.bs.modal.reopenWellness')
                                    .one('hidden.bs.modal.reopenWellness', function () {
                                        reopenWellnessInfo();
                                        window.__reopenWellnessInfoId = null;
                                        window.__isWellnessEdit = false;
                                    });
                                } else {
                                    reopenWellnessInfo();
                                    window.__reopenWellnessInfoId = null;
                                    window.__isWellnessEdit = false;
                                }
                            }
                        }
                      // Optionally, handle actions if needed:
                      // let actions = response.actions || [];
                      // Do something with actions...
                  },
                  error: function (xhr, status, error) {
                      console.error('Error fetching client module list:', error);
                      alert('Failed to load client module list. Please try again.');
                  }
                });
              }
          },
          error: function(xhr) {
              if (xhr.status === 422) {
                  $(".error-text").remove(); // clear old errors
                  let errors = xhr.responseJSON.errors;

                  $.each(errors, function(field, messages) {
                      let input = $('[name="'+field+'"]');

                      if (input.length) {
                          input.addClass('is-invalid'); // red border

                          // Place error after the whole form-group instead of right after input
                          let formGroup = input.closest('.form-group');
                          formGroup.append('<span class="text-danger error-text d-block">'+ messages[0] +'</span>');
                      }
                  });
              } else if (xhr.status === 409) {
                  toastr.options = {
                      "closeButton": true,
                      "progressBar": true,
                      "positionClass": "toast-top-right",
                      "timeOut": "4000"
                  };
                  toastr.warning(xhr.responseJSON.error || "This module is already assigned to the client.");
              } else {
                  toastr.error("An error occurred while processing your request.");
              }
          }


      });
  });

// For inputs & textareas (typing clears errors)
$('#service_form').on('input', 'input, textarea', function () {
    $(this).removeClass('is-invalid');
    $(this).closest('.form-group').find('.error-text').remove();
});

// For selects, checkboxes, radios, etc.
$('#service_form').on('change', 'select, input[type=checkbox], input[type=radio]', function () {
    $(this).removeClass('is-invalid');
    $(this).closest('.form-group').find('.error-text').remove();

    // If using Select2, also clear its visible border
    if ($(this).hasClass('select2')) {
        $(this).next('.select2').find('.select2-selection').removeClass('is-invalid');
    }
});


$(document).on('change', '#representativeCheck', function () {

      const isRepChecked = $('#representativeCheck').is(':checked');
    $('#manualSignDiv').css('display', isRepChecked ? 'none' : 'block');

    // --- Toggle on checkbox change ---
    $(document).on('change', '#representativeCheck', function () {
        const isChecked = $(this).is(':checked');

        $('#manualSignDiv').css('display', isChecked ? 'none' : 'block');
    });
});

$(document).on('change', '#representativeCheck_manual', function () {

      const isRepChecked = $('#representativeCheck_manual').is(':checked');
    $('#representativeDiv').css('display', 'block');

    // --- Toggle on checkbox change ---
    $(document).on('change', '#representativeCheck_manual', function () {
        const isChecked = $(this).is(':checked');

        $('#representativeDiv').css('display', 'block');
    });
});
// $(document).on('input', '#representativeName', function () {
//   if ($(this).val().trim()) {
//     $('#representativeNameDiv .error-message').text('').hide();
//   }
// });
function toggleCard() {
  const inlineControls = document.getElementById('biometricsInlineControls');
  const icon = document.getElementById('toggleIcon');

  if (!inlineControls || !icon) return;

  const isOpen = inlineControls.classList.contains('is-open');

  if (!isOpen) {
    inlineControls.classList.add('is-open');
    icon.classList.remove('fa-plus');
    icon.classList.add('fa-chevron-right');
  } else {
    inlineControls.classList.remove('is-open');
    icon.classList.remove('fa-chevron-right');
    icon.classList.add('fa-plus');
  }
}

function initAutoDismissTabTooltips() {
  const $tabLinks = $('#clientServiceTabs .nav-link, #clientServiceTabs_1 .nav-link');
  if (!$tabLinks.length) return;
  if (!$.fn.tooltip) return;

  $tabLinks.each(function () {
    const $el = $(this);
    const label = $.trim($el.text().replace(/\s+/g, ' '));
    if (!$el.attr('title') && label) {
      $el.attr('title', label);
    }
    $el.attr('data-placement', 'top');
    $el.attr('data-trigger', 'hover');
  });

  // Re-init safely without touching tab behavior (data-toggle="tab" remains intact)
  $tabLinks.tooltip('dispose');
  $tabLinks.tooltip({
    trigger: 'hover focus',
    container: 'body',
    boundary: 'window',
    html: false
  });
}

$(document).ready(function () {
  initAutoDismissTabTooltips();
});




function syncClientFilterOptionTicks($select) {
  const selectedVals = new Set(($select.val() || []).map(String));

  setTimeout(function () {

      $('.client-filter-dropdown .select2-results__option').each(function () {

          const $opt = $(this);
          const data = $opt.data('data');

          if (!data || data.id == null) return;

          const currentValues = ($select.val() || []).map(String);

          const isSelected = currentValues.includes(String(data.id));

          $opt.attr('aria-selected', isSelected ? 'true' : 'false');

          $opt.toggleClass('select2-results__option--selected', isSelected);

          $opt.find('.tick').css(
              'visibility',
              isSelected ? 'visible' : 'hidden'
          );

      });

  }, 0);
}

function syncAddClientLabelTitles() {
    const $textTargets = $('#clientaddmoal .fset label, #clientaddmoal .fset .form-label, #clientaddmoal .fset legend');
    $textTargets.each(function () {
        const $el = $(this);
        const explicitLabel = $.trim(($el.attr('data-label-title') || '').replace(/\s+/g, ' '));
        if (explicitLabel) {
            $el.attr('title', explicitLabel);
            $el.attr('data-full-label', explicitLabel);
            return;
        }
        const $clone = $el.clone();
        $clone.find('.text_denger_custom').remove();
        $clone.find('.label-short').remove();
        $clone.find('[data-bs-toggle="tooltip"]').remove();
        const fullText = $.trim($clone.text().replace(/\s+/g, ' '));
        if (fullText) {
            $el.attr('title', fullText);
            $el.attr('data-full-label', fullText);
        }
    });

    const $fileTextTargets = $('#clientaddmoal #profile_photo_text, #clientaddmoal #id_doc_text');
    $fileTextTargets.each(function () {
        const $input = $(this);
        const fullValue = $.trim(($input.val() || '').toString().replace(/\s+/g, ' '));
        if (fullValue) {
            $input.attr('title', fullValue);
            $input.attr('data-full-label', fullValue);
        }
    });
}

function initAddClientLabelTooltips() {
    const $targets = $('#clientaddmoal .fset label[title], #clientaddmoal .fset .form-label[title], #clientaddmoal .fset legend[title], #clientaddmoal #profile_photo_text[title], #clientaddmoal #id_doc_text[title]');
    $targets.tooltip('dispose');
    $targets.tooltip({
        trigger: 'hover focus click',
        container: 'body',
        boundary: 'window',
        html: false
    });
}

$(document).ready(function () {
    function initReligionSelect2() {
        const $religion = $('#religion');
        if (!$religion.length || !$.fn.select2) return;

        if ($religion.hasClass('select2-hidden-accessible')) {
            $religion.select2('destroy');
        }

        $religion.select2({
            width: '100%',
            placeholder: 'Select One',
            allowClear: true,
            dropdownParent: $('#clientaddmoal'),
            dropdownCssClass: 'client-add-modal-dropdown'
        });
    }

    initReligionSelect2();

    syncAddClientLabelTitles();
    initAddClientLabelTooltips();
    $('#clientaddmoal').on('shown.bs.modal', function () {
        initReligionSelect2();
        syncAddClientLabelTitles();
        initAddClientLabelTooltips();
    });
    $(document).on('change input', '#profile_photo_text, #id_doc_text, #profile_photo, #identification_document', function () {
        syncAddClientLabelTitles();
        initAddClientLabelTooltips();
    });

    // Client page only: allow re-selecting placeholder options everywhere
    // (cloud deploy can keep disabled placeholders locked after dynamic renders).
    function enableClientPlaceholderOptions(scopeEl) {
        const $scope = scopeEl ? $(scopeEl) : $(document);
        $scope.find('select option[value=""][disabled]').prop('disabled', false);
    }

    // Initial pass for all selects on page load.
    enableClientPlaceholderOptions(document);

    $(document).on('show.bs.modal shown.bs.modal', '#clientaddmoal, #concet_form_modal, #serviceModal, #serviceModal_clinet_info, #clientInfoModal', function () {
        enableClientPlaceholderOptions(this);
    });

    $(document).on('focus click', '#clientaddmoal select, #concet_form_modal select, #serviceModal select, #serviceModal_clinet_info select, #clientInfoModal select', function () {
        enableClientPlaceholderOptions($(this).closest('.modal'));
    });

    // Re-apply after Select2 opens / async option reloads.
    $(document).on('select2:open', 'select', function () {
        enableClientPlaceholderOptions($(this).closest('.modal').length ? $(this).closest('.modal') : document);
    });

    $(document).ajaxComplete(function () {
        enableClientPlaceholderOptions(document);
    });
});
</script>
@endsection
