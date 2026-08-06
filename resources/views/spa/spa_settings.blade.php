@extends('layout.app1')
@section('title')
@endsection
@section('styles')
 <style>

    /* Store Kiosk modals slide-in from right, matching services.blade.php's
       #range_info treatment. */
    #store_kiosk_info_modal.fade .modal-dialog.modal-slide-up,
    #deviceModal.fade .modal-dialog.modal-slide-up,
    #tokenRevealModal.fade .modal-dialog.modal-slide-up,
    #pinModal.fade .modal-dialog.modal-slide-up {
      transform: translate3d(36px, 0, 0) !important;
      opacity: 0;
      transition: transform 0.28s ease-out, opacity 0.28s ease-out !important;
      will-change: transform, opacity;
    }

    #store_kiosk_info_modal.show .modal-dialog.modal-slide-up,
    #deviceModal.show .modal-dialog.modal-slide-up,
    #tokenRevealModal.show .modal-dialog.modal-slide-up,
    #pinModal.show .modal-dialog.modal-slide-up {
      transform: translate3d(0, 0, 0) !important;
      opacity: 1;
    }

    #range_form.right-slide .modal-dialog {
      transform: translateX(100%);
      transition: transform 0.3s ease-out;
      margin: 0;
      position: fixed;
      top: 0.75rem;
      right: 0.75rem;
      bottom: 0.75rem;
      left: auto;
      width: clamp(560px, 72vw, 1220px);
      max-width: clamp(560px, 72vw, 1220px);
      min-width: 560px;
      height: calc(100vh - 1.5rem);
    }

    #range_form.right-slide.show .modal-dialog {
      transform: translateX(0);
    }

    #range_form .modal-content {
      height: 100%;
      min-height: 0;
      display: flex;
      flex-direction: column;
    }

    #range_form .modal-body {
      overflow-y: auto;
      overflow-x: hidden;
    }

    .errorotable {
      background-color: #f8d7da !important;
    }

    .dataTables_processing {
      display: none !important;
    }

    #myToast {
      pointer-events: none;
      position: fixed !important;
      top: calc(0.75rem + env(safe-area-inset-top)) !important;
      right: 1rem !important;
      z-index: 7000;
    }

    #myToast.show {
      pointer-events: auto;
    }

    #concentTable_wrapper,
    #range_table_main_wrapper,
    #concentDetailsTable_wrapper,
    #rangeDetailsTable_wrapper,
    .dataTables_wrapper {
      overflow: visible !important;
      padding: 0 !important;
      margin: 0 !important;
    }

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

    /* Tab title font size across all media sizes */
    #responsive-datatable .nav-tabs .nav-link {
      font-weight: 600;
      font-size: 1rem;
      margin-top: 0.25rem;
    }

    @media (max-width: 768px) {
      #responsive-datatable .nav-tabs .nav-link {
        font-size: 0.875rem;
      }

      #myToast {
        left: 50% !important;
        right: auto !important;
        transform: translateX(-50%) !important;
        width: min(92vw, 420px);
      }
    }

    @media (max-width: 450px) {
      #responsive-datatable .card-body > .nav.nav-tabs.nav-fill.justify-content-center + .nav.nav-tabs.nav-fill.justify-content-center,
      #responsive-datatable .inner-spa-tabs,
      #spa_salon > .nav.nav-tabs.nav-fill.justify-content-center {
        flex-wrap: nowrap !important;
        justify-content: flex-start !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
      }

      #responsive-datatable .card-body > .nav.nav-tabs.nav-fill.justify-content-center + .nav.nav-tabs.nav-fill.justify-content-center::-webkit-scrollbar,
      #responsive-datatable .inner-spa-tabs::-webkit-scrollbar,
      #spa_salon > .nav.nav-tabs.nav-fill.justify-content-center::-webkit-scrollbar {
        display: none;
      }

      #responsive-datatable .card-body > .nav.nav-tabs.nav-fill.justify-content-center + .nav.nav-tabs.nav-fill.justify-content-center .nav-item,
      #responsive-datatable .inner-spa-tabs .nav-item,
      #spa_salon > .nav.nav-tabs.nav-fill.justify-content-center .nav-item {
        flex: 0 0 auto !important;
        min-width: max-content !important;
      }

      #responsive-datatable .card-body > .nav.nav-tabs.nav-fill.justify-content-center + .nav.nav-tabs.nav-fill.justify-content-center .nav-link,
      #responsive-datatable .inner-spa-tabs .nav-link,
      #spa_salon > .nav.nav-tabs.nav-fill.justify-content-center .nav-link {
        white-space: nowrap !important;
        padding-left: 0.85rem !important;
        padding-right: 0.85rem !important;
      }
    }

    @media (min-width: 769px) and (max-width: 1199px) {
      #responsive-datatable .nav-tabs .nav-link {
        font-size: 0.95rem;
      }
    }

    /* Use title case for all headers, ignoring leading special characters. */
    table thead th,
    table thead th * {
      text-transform: capitalize !important;
    }

    /* Keep table headers in a single line and truncate overflow text */
    #concentDetailsTable thead th,
    #rangeDetailsTable thead th,
    #concentTable thead th,
    #range_table_main thead th,
    #questionsTable thead th {
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }

    /* Match services/clients table container + border look */
    #responsive-datatable,
    #responsive-datatable .card,
    #responsive-datatable .card-body,
    #concentTable_wrapper,
    #range_table_main_wrapper {
      margin: 0 !important;
      padding: 0 !important;
    }

    #responsive-datatable .card-datatable.table-responsive.p-1 {
      padding: 0 !important;
      margin-top: 0.5rem !important;
    }

    #spa .card-datatable.table-responsive,
    #range .card-datatable.table-responsive {
      margin-top: 0.5rem !important;
    }

    /* Remove top gap above Spa/Range tabs */
    #responsive-datatable .card-datatable > div[style*="width:98%"] {
      margin-top: 0.5rem !important;
      padding-top: 0 !important;
    }

    #responsive-datatable .nav.nav-tabs {
      margin-top: 0 !important;
    }

    #responsive-datatable .tab-content.mt-2 {
      margin-top: 0.25rem !important;
    }

    .wellness-tabs-layout {
      display: flex;
      align-items: flex-start;
      gap: 1rem;
    }

    .wellness-tabs-layout > .wellness-vertical-tabs {
      flex: 0 0 180px;
      max-width: 180px;
    }

    .wellness-tabs-layout > .wellness-vertical-tabs .nav-link {
      text-align: left;
      justify-content: flex-start;
      width: 100%;
    }

    .wellness-tabs-layout > .tab-content {
      flex: 1 1 auto;
      min-width: 0;
    }

    #concentTable.table-bordered,
    #concentTable.table-bordered thead th,
    #concentTable.table-bordered tbody td,
    #range_table_main.table-bordered,
    #range_table_main.table-bordered thead th,
    #range_table_main.table-bordered tbody td {
      border-color: #ebe9f1 !important;
    }

    /* Match clients selected-row highlight color */
    #concentTable.dataTable tbody tr.selected > *,
    #range_table_main.dataTable tbody tr.selected > *,
    #devicesTable.dataTable tbody tr.selected > *,
    #officersTable.dataTable tbody tr.selected > * {
      box-shadow: inset 0 0 0 9999px #E2E1E1 !important;
      color: inherit !important;
    }

    /* Mobile tap feedback should use the same defined selected color */
    /* @media (max-width: 768px) {
      #concentTable.mobile-dt tbody tr:active > td,
      #concentTable.mobile-dt tbody tr.selected > td,
      #concentTable.mobile-dt tbody tr.table-active > td {
        box-shadow: inset 0 0 0 9999px #E2E1E1 !important;
        color: inherit !important;
      }
    } */

    #concentTable.dt-preload-hidden,
    #range_table_main.dt-preload-hidden {
      visibility: hidden;
    }

    /* Consent toolbar: keep equal gap above table for search + buttons */
    #concentTable_wrapper > .row:first-child {
      margin-bottom: 0.6rem !important;
    }

    #concentTable_wrapper > .row:first-child > [class*="col-"] {
      display: flex;
      align-items: center;
    }

    #concentTable_wrapper > .row:first-child .custom-search {
      justify-content: flex-start;
    }

    #concentTable_wrapper > .row:first-child .dt-buttons {
      justify-content: flex-end;
      margin-bottom: 0 !important;
      gap: 0.35rem;
    }

    #concentTable_wrapper #customSearchBox {
      height: 31px !important;
      line-height: 31px !important;
      margin-bottom: 0 !important;
    }

    /* Range toolbar: keep equal gap above table for search + buttons */
    #range_table_main_wrapper > .row:first-child {
      margin-bottom: 0.35rem !important;
    }

    #range_table_main_wrapper > .row:first-child > [class*="col-"] {
      display: flex;
      align-items: flex-end;
    }

    #range_table_main_wrapper > .row:first-child .search-wrapper,
    #range_table_main_wrapper > .row:first-child .range-toolbar {
      display: flex;
      align-items: center;
      width: 100%;
    }

    #range_table_main_wrapper > .row:first-child .search-wrapper {
      justify-content: flex-start;
    }

    #range_table_main_wrapper > .row:first-child .dataTables_filter {
      margin-bottom: 0 !important;
    }

    #range_table_main_wrapper > .row:first-child .dataTables_filter label {
      margin-bottom: 0 !important;
    }

    #range_table_main_wrapper > .row:first-child .range-toolbar,
    #range_table_main_wrapper > .row:first-child .dt-buttons {
      justify-content: flex-end;
      margin-bottom: 0 !important;
      gap: 0.35rem;
    }

    #range_table_main_wrapper .dataTables_filter input {
      height: 31px !important;
  
      margin-bottom:2  !important;
    }

    #range_table_main_wrapper .range-toolbar .addRanges {
      margin-bottom: 0 !important;
  
    }

    #commission_month .card-datatable.table-responsive {
      margin-top: 0.5rem !important;
    }

    #commission_month_table_main_wrapper {
      margin: 0 !important;
      padding: 0 !important;
      overflow: visible !important;
    }

    #commission_month_table_main thead th,
    #commission_month_months_table thead th,
    .commission-month-child-table thead th {
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }

    #commission_month_table_main.table-bordered,
    #commission_month_table_main.table-bordered thead th,
    #commission_month_table_main.table-bordered tbody td {
      border-color: #ebe9f1 !important;
    }

    #commission_month_table_main.dataTable tbody tr.selected > * {
      box-shadow: inset 0 0 0 9999px #E2E1E1 !important;
      color: inherit !important;
    }

    #commission_month_table_main.dt-preload-hidden {
      visibility: hidden;
    }

    #commission_month_table_main_wrapper > .row:first-child {
      margin-bottom: 0.35rem !important;
    }

    #commission_month_table_main_wrapper > .row:first-child > [class*="col-"] {
      display: flex;
      align-items: flex-end;
    }

    #commission_month_table_main_wrapper > .row:first-child .search-wrapper,
    #commission_month_table_main_wrapper > .row:first-child .commission-month-toolbar {
      display: flex;
      align-items: center;
      width: 100%;
    }

    #commission_month_table_main_wrapper > .row:first-child .search-wrapper {
      justify-content: flex-start;
    }

    #commission_month_table_main_wrapper > .row:first-child .dataTables_filter,
    #commission_month_table_main_wrapper > .row:first-child .dataTables_filter label {
      margin-bottom: 0 !important;
    }

    #commission_month_table_main_wrapper > .row:first-child .commission-month-toolbar {
      justify-content: flex-end;
      margin-bottom: 0 !important;
      gap: 0.35rem;
    }

    #commission_month_table_main_wrapper .dataTables_filter input {
      height: 31px !important;
    }

    #commission_month_table_main tbody tr {
      cursor: default;
    }

    .commission-month-child-wrap {
      background: #f8f8f8;
      border: 1px solid #ebe9f1;
      border-radius: 4px;
      padding: 0.75rem;
    }

    .commission-month-child-table {
      width: 100%;
      margin-bottom: 0;
      background: #fff;
    }

    #commission_month_months_table {
      min-width: 920px;
    }

    #commission_month_months_table tbody td,
    .commission-month-child-table tbody td {
      vertical-align: middle;
    }

    #commission_month_form .modal-body .table-responsive {
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
    }

    #commission_month_form .modal-content {
      max-height: calc(100vh - 3.5rem);
      display: flex;
      flex-direction: column;
    }

    #commission_month_form #commission_month_register {
      display: flex;
      flex-direction: column;
      min-height: 0;
    }

    #commission_month_form .modal-header,
    #commission_month_form .modal-footer {
      flex-shrink: 0;
    }

    #commission_month_form .modal-body {
      flex: 1 1 auto;
      min-height: 0;
      max-height: calc(100vh - 12rem);
      overflow-y: auto !important;
      overflow-x: hidden !important;
      -webkit-overflow-scrolling: touch;
    }

    #commission_month_info .modal-content {
      max-height: calc(100vh - 3.5rem);
      display: flex;
      flex-direction: column;
    }

    #commission_month_info .modal-header,
    #commission_month_info .modal-footer {
      flex-shrink: 0;
    }

    #commission_month_info .modal-body {
      flex: 1 1 auto;
      min-height: 0;
      max-height: calc(100vh - 12rem);
      overflow-y: scroll !important;
      overflow-x: hidden !important;
      -webkit-overflow-scrolling: touch;
    }

    .commission-month-name-inline .month-name-en {
      font-weight: 700;
      color: #5e5873;
      white-space: nowrap;
    }

    .commission-month-name-inline .month-name-am {
      color: #6e6b7b;
      white-space: nowrap;
    }

    .commission-month-date-input {
      cursor: pointer;
      background: #fff !important;
    }

    .commission-month-eth-picker {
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

    .commission-month-eth-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .commission-month-eth-header button,
    .commission-month-eth-footer button {
      background: #f0f2f5;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      cursor: pointer;
      transition: 0.2s;
    }

    .commission-month-eth-header button:hover,
    .commission-month-eth-footer button:hover {
      background: #e4e6e9;
    }

    .commission-month-eth-label {
      font-size: 1.05rem;
      font-weight: 600;
      text-align: center;
      color: #333;
    }

    .commission-month-eth-weekdays,
    .commission-month-eth-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 2px;
    }

    .commission-month-eth-weekdays {
      font-weight: 500;
      margin-bottom: 2px;
      font-size: 0.7rem;
      color: #555;
      text-align: center;
    }

    .commission-month-eth-grid {
      padding: 4px;
      background: #f8f9fa;
      border-radius: 8px;
    }

    .commission-month-eth-day {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 4px 2px;
      min-height: 40px;
      border-radius: 6px;
      background: #fff;
      color: #212529;
      cursor: pointer;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
      transition: 0.12s;
    }

    .commission-month-eth-day:hover:not(.empty) {
      background: #007bff;
      color: #fff;
    }

    .commission-month-eth-day.empty {
      background: transparent;
      cursor: default;
      box-shadow: none;
    }

    .commission-month-eth-day-main {
      font-weight: 600;
      font-size: 1rem;
    }

    .commission-month-greg-day-small {
      font-size: 0.65rem;
      color: #555;
      margin-top: 2px;
    }

    .commission-month-eth-day.is-selected {
      background: #007bff;
      color: #fff;
      font-weight: bold;
    }

    .commission-month-eth-day.is-today {
      background: #ffe7d6;
      border: 1px solid #ff6b35;
      color: #ff3e00;
      font-weight: bold;
    }

    .commission-month-eth-footer {
      margin-top: 12px;
      border-top: 1px solid #eee;
      padding-top: 8px;
      text-align: center;
    }

    .commission-month-picker-selected {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 8px;
      padding: 6px 8px;
      border-radius: 8px;
      background: #f8f9fa;
    }

    /* Keep concentDetails action buttons on a single line */
    #concentDetailsTable tbody td:last-child,
    #concentDetailsTable tbody td[data-title='Action'] {
      white-space: nowrap !important;
    }

    #concentDetailsTable tbody td:last-child .edit-btn,
    #concentDetailsTable tbody td:last-child .toggle-info-btn,
    #concentDetailsTable tbody td[data-title='Action'] .edit-btn,
    #concentDetailsTable tbody td[data-title='Action'] .toggle-info-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      vertical-align: middle;
    }

    /* Remove DataTables head/body gap in Range Information modal */
    #rangeDetailsTable_wrapper .dataTables_scrollHead,
    #rangeDetailsTable_wrapper .dataTables_scrollHeadInner,
    #rangeDetailsTable_wrapper .dataTables_scrollHeadInner table {
      margin-bottom: 0 !important;
      border-bottom: 0 !important;
    }

    #rangeDetailsTable_wrapper .dataTables_scrollBody {
      margin-top: 0 !important;
    }

    #rangeDetailsTable_wrapper .dataTables_scrollBody table {
      margin-top: 0 !important;
      border-top: 0 !important;
    }

    #range_info.fade .modal-dialog.modal-slide-up {
      transform: translate3d(0, 28px, 0) !important;
      opacity: 0;
      transition: transform 0.28s ease-out, opacity 0.28s ease-out !important;
      will-change: transform, opacity;
    }

    #range_info.show .modal-dialog.modal-slide-up {
      transform: translate3d(0, 0, 0) !important;
      opacity: 1;
    }

    #concet_form_modal #concent_code_status .header-mobile-sep {
      display: none;
    }

    #concet_form_modal #concent_code_status .header-status-break {
      display: block;
    }

    /* Range header should stay inline with comma: Range: X, Status: Y */
    #range_info #rangeStatusLabel .header-mobile-sep {
      display: inline;
    }

    #range_info #rangeStatusLabel .header-status-break {
      display: none;
    }

    /* Keep Add/Edit Consent footer buttons aligned */
    #add_consent_modal .modal-footer {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    #add_consent_modal .modal-footer .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin: 0 !important;
      min-height: 34px;
    }

    /* Push Save/Update to the left, keep Close on the right */
/* Keep Add/Edit Consent footer buttons aligned to right */
#add_consent_modal .modal-footer{
    display:flex !important;
    justify-content:flex-end !important;
    align-items:center !important;
    gap:.5rem !important;
    flex-wrap:nowrap !important;
}

/* Remove previous push-left */
#add_consent_modal .modal-footer #create_question_btn{
    margin-right:0 !important;
}

#add_consent_modal .modal-footer .btn{
    margin:0 !important;
}

    #add_consent_modal .modal-footer .btn i {
      margin-right: 0.35rem;
      line-height: 1;
    }
    @media (min-width: 1200px) and (max-width: 1500px) {
      #questionsTable_div {
        position: relative;
        overflow-x: auto !important;
        overflow-y: auto !important;
        max-height: 40vh;
        -webkit-overflow-scrolling: touch;
      }
    }  

    @media (min-width: 769px) {
      /* Keep add consent modal usable at 100% zoom on desktop */
      #add_consent_modal .modal-dialog {
        max-width: min(1240px, 96vw) !important;
      }

      /* Default create mode: keep modal centered (not slide panel) */
      #add_consent_modal:not(.right-slide) .modal-dialog {
        position: relative !important;
        inset: auto !important;
        top: auto !important;
        right: auto !important;
        bottom: auto !important;
        left: auto !important;
        width: auto !important;
        min-width: 0 !important;
        height: auto !important;
        margin: 1.75rem auto !important;
        transform: none !important;
        opacity: 1 !important;
      }
      #questionsTable_div {
        position: relative;
        overflow-x: auto !important;
        overflow-y: auto !important;
        max-height: 40vh;
        -webkit-overflow-scrolling: touch;
      }

      #add_consent_modal .modal-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
      }

      #add_consent_modal .modal-footer {
        flex: 0 0 auto;
      }

      /* Desktop: manage right-slide width for edit consent modal */
      #add_consent_modal.right-slide .modal-dialog {
        position: fixed !important;
        top: 0.75rem !important;
        right: 0.75rem !important;
        bottom: 0.75rem !important;
        left: auto !important;
        inset: 0.75rem 0.75rem 0.75rem auto !important;
        width: clamp(620px, 78vw, 1240px) !important;
        max-width: clamp(620px, 78vw, 1240px) !important;
        min-width: 620px !important;
        height: calc(100vh - 1.5rem) !important;
        margin: 0 !important;
      }

      #add_consent_modal.right-slide.fade .modal-dialog {
        transform: translate3d(28px, 0, 0);
        opacity: 0;
        transition: transform 0.22s ease, opacity 0.22s ease;
      }

      #add_consent_modal.right-slide.show .modal-dialog {
        transform: translate3d(0, 0, 0);
        opacity: 1;
      }

      #add_consent_modal.right-slide .modal-content {
        width: 100% !important;
        height: 100% !important;
        min-height: 0 !important;
        max-height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
      }

      #add_consent_modal.right-slide .modal-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
      }

      #add_consent_modal.right-slide .modal-footer {
        flex: 0 0 auto;
      }

      #concent_info .modal-dialog {
        margin: 1.75rem auto !important;
        left: 0 !important;
        right: 0 !important;
      }

      #range_info .modal-dialog {
        margin: 1.75rem auto !important;
        left: 0 !important;
        right: 0 !important;
      }

      #concet_form_modal .modal-dialog {
        position: fixed !important;
        top: 0.75rem !important;
        right: 0.75rem !important;
        bottom: 0.75rem !important;
        left: auto !important;
        inset: 0.75rem 0.75rem 0.75rem auto !important;
        width: clamp(520px, 68vw, 980px) !important;
        max-width: clamp(520px, 68vw, 980px) !important;
        min-width: 520px;
        height: calc(100vh - 1.5rem) !important;
        margin: 0 !important;
      }

      #concet_form_modal.fade .modal-dialog {
        transform: translate3d(28px, 0, 0);
        opacity: 0;
        transition: transform 0.22s ease, opacity 0.22s ease;
      }

      #concet_form_modal.show .modal-dialog {
        transform: translate3d(0, 0, 0);
        opacity: 1;
      }

      #concet_form_modal .modal-content {
        width: 100% !important;
        height: 100% !important;
        min-height: 0 !important;
        max-height: 100% !important;
        border-radius: 0.45rem !important;
      }

      #concet_form_modal .modal-body {
        overflow-y: auto !important;
      }

      #concent_info .modal-dialog,
      #range_info .modal-dialog {
        max-width: min(1180px, 96vw);
      }
    }

    @media (min-width: 300px) and (max-width: 768px) {
        #add_consent_modal .modal-dialog {
    position: fixed !important;
    inset: 0 !important;
    margin: 0 !important;
    width: 100vw !important;
    max-width: 100vw !important;
    height: 100dvh !important;
  }

  #add_consent_modal .modal-content {
    height: 100dvh !important;
    max-height: 100dvh !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    border-radius: 0 !important;
  }

  #add_consent_modal .modal-header {
    flex: 0 0 auto !important;
  }

  #add_consent_modal .modal-body {
    flex: 1 1 auto !important;
    min-height: 0 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    padding-bottom: 95px !important;
    -webkit-overflow-scrolling: touch;
  }

  #add_consent_modal .modal-footer {
    position: fixed !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    z-index: 9999 !important;
    background: #fff !important;
    border-top: 1px solid #ebe9f1 !important;
    padding: 10px 16px calc(10px + env(safe-area-inset-bottom)) !important;
    display: flex !important;
    justify-content: space-between !important;
  }
    #add_consent_modal .modal-footer {
    justify-content: flex-end !important;
    gap: 8px !important;
  }

  #add_consent_modal .modal-footer #create_question_btn {
    margin-right: 0 !important;
  }

  #add_consent_modal .modal-footer .btn {
    min-width: 82px !important;
  }
      :root {
        --concent-mobile-tap-color: #e2e1e1;
      }

      #responsive-datatable #concentTable.mobile-dt tbody tr,
      #responsive-datatable #concentTable.mobile-dt tbody tr > td {
        -webkit-tap-highlight-color: transparent !important;
      }

      #responsive-datatable #concentTable.mobile-dt.table-hover tbody tr:hover,
      #responsive-datatable #concentTable.mobile-dt.table-hover tbody tr:hover > td,
      #responsive-datatable #concentTable.mobile-dt tbody tr:active,
      #responsive-datatable #concentTable.mobile-dt tbody tr:active > td,
      #responsive-datatable #concentTable.mobile-dt tbody tr:focus,
      #responsive-datatable #concentTable.mobile-dt tbody tr:focus > td,
      #responsive-datatable #concentTable.mobile-dt tbody tr.selected,
      #responsive-datatable #concentTable.mobile-dt tbody tr.selected > td,
      #responsive-datatable #concentTable.mobile-dt tbody tr.table-active,
      #responsive-datatable #concentTable.mobile-dt tbody tr.table-active > td {
        background-color: var(--concent-mobile-tap-color) !important;
        border-color: #ebe9f1 !important;
        box-shadow: inset 0 0 0 9999px var(--concent-mobile-tap-color) !important;
        color: inherit !important;
        outline: 0 !important;
      }

      .dt-buttons .header-prop .header-text,
      .dt-buttons .header-prop .btn-text,
      .range-toolbar .header-prop .header-text,
      .range-toolbar .header-prop .btn-text,
      .commission-month-toolbar .header-prop .header-text,
      .commission-month-toolbar .header-prop .btn-text {
          display: none !important;
      }

      /* DataTables wraps button HTML in an outer <span>; keep it visible, hide only text spans */
      #concentTable_wrapper .dt-buttons .header-prop > span {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
      }

      #concentTable_wrapper .dt-buttons .header-prop > span > .btn-text,
      #concentTable_wrapper .dt-buttons .header-prop > span > .header-text {
          display: none !important;
      }

      #concentTable_wrapper .dt-buttons .header-prop > span > i {
          display: inline-block !important;
          visibility: visible !important;
          opacity: 1 !important;
          line-height: 1 !important;
      }

      .dt-buttons .header-prop {
          width: 34px !important;
          min-width: 34px !important;
          max-width: 34px !important;
          height: 31px !important;
          padding: 0 !important;

          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;

          overflow: hidden !important;
      }

      .dt-buttons .header-prop i {
          margin: 0 !important;
          padding: 0 !important;
          font-size: 13px !important;
      }
      .dt-buttons .header-prop,
      .range-toolbar .header-prop,
      .commission-month-toolbar .header-prop {
          width: 34px !important;
          min-width: 34px !important;
          max-width: 34px !important;
          height: 31px !important;
          padding: 0 !important;

          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;

          overflow: hidden !important;
      }

      .dt-buttons .header-prop i,
      .range-toolbar .header-prop i,
      .commission-month-toolbar .header-prop i {
          display: inline-block !important;
          visibility: visible !important;
          opacity: 1 !important;
          margin: 0 !important;
          padding: 0 !important;
          font-size: 13px !important;
          line-height: 1 !important;
      }

      .dt-buttons .header-prop i::before,
      .range-toolbar .header-prop i::before,
      .commission-month-toolbar .header-prop i::before {
          display: inline-block !important;
      }
      #concent_info .modal-dialog,
      #concet_form_modal .modal-dialog,
      #add_consent_modal .modal-dialog,
      #range_info .modal-dialog,
      #commission_month_info .modal-dialog,
      #spa_room_info .modal-dialog,
      #therapist_role_info .modal-dialog,
      #therapist_role_form .modal-dialog,
      #spa_room_form .modal-dialog,
      #range_form .modal-dialog,
      #commission_month_form .modal-dialog {
        position: fixed !important;
        inset: 0 !important;
        margin: 0 !important;
        width: 100vw !important;
        min-width: 100vw !important;
        max-width: 100vw !important;
        height: 100vh !important;
        min-height: 100vh !important;
      }

      #concent_info .modal-content,
      #concet_form_modal .modal-content,
      #add_consent_modal .modal-content,
      #range_info .modal-content,
      #commission_month_info .modal-content,
      #spa_room_info .modal-content,
      #therapist_role_info .modal-content,
      #therapist_role_form .modal-content,
      #spa_room_form .modal-content,
      #range_form .modal-content,
      #commission_month_form .modal-content {
        width: 100% !important;
        height: 100vh !important;
        min-height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        display: flex !important;
        flex-direction: column !important;
      }

      #range_form .modal-content,
      #spa_room_info .modal-content,
      #therapist_role_info .modal-content,
      #therapist_role_form .modal-content,
      #spa_room_form .modal-content,
      #commission_month_form .modal-content {
        overflow: hidden !important;
      }

      #concent_info .modal-body,
      #concet_form_modal .modal-body,
      #add_consent_modal .modal-body,
      #range_info .modal-body,
      #commission_month_info .modal-body,
      #spa_room_info .modal-body,
      #therapist_role_info .modal-body,
      #therapist_role_form .modal-body,
      #spa_room_form .modal-body,
      #range_form .modal-body,
      #commission_month_form .modal-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch;
      }

      /* Keep concent_info footer always visible on mobile */
      #concent_info .modal-content {
        overflow: hidden !important;
      }

      #concent_info .modal-body {
        padding-bottom: 5rem !important;
      }

      #concent_info .modal-footer {
        position: fixed !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 1066 !important;
        background: #fff !important;
        border-top: 1px solid #ebe9f1 !important;
        flex-shrink: 0 !important;
        padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
      }

      /* Keep Commission Month Information footer flush with the screen bottom. */
      #commission_month_info .modal-content {
        overflow: hidden !important;
      }

      #commission_month_info .modal-body {
        padding-bottom: 5rem !important;
      }

      #commission_month_info .modal-footer {
        position: fixed !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 1066 !important;
        margin: 0 !important;
        background: #fff !important;
        border-top: 1px solid #ebe9f1 !important;
        flex: 0 0 auto !important;
        min-height: 0 !important;
        padding: 0.6rem 1rem calc(0.6rem + env(safe-area-inset-bottom)) !important;
      }

      /* Keep Concent Form Preview footer visible on mobile */
      #concet_form_modal .modal-content {
        overflow: hidden !important;
      }

      #concet_form_modal .modal-body {
        padding-bottom: 5rem !important;
      }

      #concet_form_modal .modal-footer {
        position: fixed !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 1066 !important;
        background: #fff !important;
        border-top: 1px solid #ebe9f1 !important;
        flex-shrink: 0 !important;
        padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
      }

      #range_form #range_register,
      #therapist_role_form #therapist_role_register,
      #spa_room_form #spa_room_register,
      #commission_month_form #commission_month_register {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
      }

      #range_form #range_register > .modal-body,
      #therapist_role_form #therapist_role_register > .modal-body,
      #spa_room_form #spa_room_register > .modal-body,
      #commission_month_form #commission_month_register > .modal-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        padding-bottom: 5rem !important;
      }

      #therapist_role_info .modal-body {
        padding-bottom: 5rem !important;
      }

      #range_form #range_register > .modal-footer,
      #therapist_role_form #therapist_role_register > .modal-footer,
      #spa_room_form #spa_room_register > .modal-footer,
      #therapist_role_info .modal-footer,
      #commission_month_form #commission_month_register > .modal-footer {
        position: fixed !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 1066 !important;
        margin-top: 0 !important;
        background: #fff !important;
        border-top: 1px solid #ebe9f1 !important;
        flex-shrink: 0 !important;
        padding-bottom: calc(0.6rem + env(safe-area-inset-bottom)) !important;
      }

      /* Ensure questions block scrolls independently on mobile */
      #questionsTable_div {
        position: relative;
        overflow-x: auto !important;
        overflow-y: auto !important;
        max-height: 48vh;
        -webkit-overflow-scrolling: touch;
      }

      #concet_form_modal #concent_code_status .header-mobile-sep {
        display: inline;
      }

      #concet_form_modal #concent_code_status .header-status-break {
        display: none;
      }

      #concet_form_modal #concent_code_status .header-id-label,
      #concet_form_modal #concent_code_status .header-status-label,
      #range_info #rangeStatusLabel .header-id-label,
      #range_info #rangeStatusLabel .header-status-label {
        display: none;
      }

      .btn {
        padding: 0.25rem 0.5rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.2rem !important;
      }

      .mobile-dt tbody td[data-title='Status'] .status-badge {
        font-size: 10px;
        padding: 2px 8px;
      }

      /* concentDetailsTable: keep status beside action buttons on mobile */
      #concentDetailsTable.mobile-dt tbody td:first-child {
        padding-right: 190px !important;
      }

      #concentDetailsTable.mobile-dt tbody td[data-title='Status'] {
        position: absolute;
        top: 15px;
        right: 88px;
        width: auto;
        border: none !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
      }

      #concentDetailsTable.mobile-dt tbody td[data-title='Status']::before {
        display: none !important;
      }

      #concentDetailsTable.mobile-dt tbody td:last-child {
        position: absolute;
        top: 15px;
        right: 14px;
        width: auto;
        border: none !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.25rem;
      }

      /* Add Range modal: keep columns readable on mobile */
      #range_form .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
      }

      #range_table_spa {
        min-width: 820px;
      }

      #range_table_spa thead th {
        white-space: nowrap !important;
      }

      #range_table_spa tbody td .form-control,
      #range_table_spa tbody td .form-select {
        min-width: 92px;
      }
    }

    /* Keep questions table horizontally scrollable on small widths */


    #questionsTable {
      min-width: 980px;
      table-layout: fixed;
    }

    #questionsTable th:nth-child(1),
    #questionsTable td:nth-child(1) { width: 4%; }
    #questionsTable th:nth-child(2),
    #questionsTable td:nth-child(2) { width: 40%; }
    #questionsTable th:nth-child(3),
    #questionsTable td:nth-child(3) { width: 14%; }
    #questionsTable th:nth-child(4),
    #questionsTable td:nth-child(4) { width: 16%; }
    #questionsTable th:nth-child(5),
    #questionsTable td:nth-child(5) { width: 16%; }
    #questionsTable th:nth-child(6),
    #questionsTable td:nth-child(6) { width: 10%; }

    #questionsTable .question-actions-cell {
      display: table-cell !important;
      vertical-align: middle;
      white-space: nowrap;
    }

    #questionsTable .question-actions-cell .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin: 0 0.2rem !important;
    }

    #questionsTable thead th {
      white-space: nowrap;
    }

    #concentDetailsTable,
    #rangeDetailsTable {
      width: 100% !important;
    }

    #concentDetailsTable thead th,
    #concentDetailsTable tbody td,
    #rangeDetailsTable thead th,
    #rangeDetailsTable tbody td {
      vertical-align: middle;
    }

    /* Info-card modal pattern (same direction as clients info modal) */
    .spa-info-modal-grid {
      row-gap: 0.75rem;
    }

    .spa-info-summary-card,
    .spa-info-actions-card {
      border: 1px solid #ebe9f1 !important;
      border-radius: 0.5rem;
      box-shadow: 0 2px 8px rgba(34, 41, 47, 0.06);
      height: 100%;
    }

    #concent_info .spa-info-actions-card,
    #concent_info .spa-info-actions-card .card-header,
    #concent_info .spa-info-actions-card .card-body {
      background: transparent !important;
    }

    .spa-info-summary-card .card-body,
    .spa-info-actions-card .card-body {
      padding: 0.85rem 0.9rem;
    }

    .spa-info-summary-card .card-header {
      position: relative;
      background: transparent;
      font-weight: 600;
      border-bottom: 0;
      padding: 0.75rem 1rem;
      font-size: 0.92rem;
      line-height: 1.2;
    }

    .spa-info-summary-card .card-header::after {
      content: "";
      position: absolute;
      left: 0.9rem;
      right: 0.9rem;
      bottom: 0;
      border-bottom: 1px solid #ebe9f1;
    }

    .spa-info-summary-card .row > div {
      margin-bottom: 0.4rem;
    }

    .spa-info-actions-card .card-header {
      position: relative;
      background: #f8f8fb;
      font-weight: 600;
      border-bottom: 0;
      padding: 0.75rem 1rem;
      font-size: 0.92rem;
      line-height: 1.2;
    }

    .spa-info-actions-card .card-header::after {
      content: "";
      position: absolute;
      left: 0.9rem;
      right: 0.9rem;
      bottom: 0;
      border-bottom: 1px solid #ebe9f1;
    }

    #spa_room_form .modal-content {
      max-height: calc(100vh - 3rem);
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    #spa_room_form #spa_room_register {
      display: flex;
      flex-direction: column;
      min-height: 0;
    }

    #spa_room_form #spa_room_register > .modal-body {
      overflow-y: auto;
      min-height: 0;
    }

    #spa_room_form #spa_room_register > .modal-footer {
      flex-shrink: 0;
    }

    span.highlight {
      background: #fff3cd;
      color: #3b2f00;
      border-radius: 2px;
      padding: 0 2px;
      font-weight: 600;
    }

    @media (max-width: 991.98px) {
      .spa-info-actions-card {
        margin-top: 0.25rem;
      }

      .wellness-tabs-layout {
        flex-direction: column;
        gap: 0.5rem;
      }

      .wellness-tabs-layout > .wellness-vertical-tabs {
        flex: 0 0 auto;
        max-width: none;
        width: 100%;
      }
    }
@media (max-width: 768px) {

    .inner-spa-tabs {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        width: 100% !important;
    }

    .inner-spa-tabs > li.nav-item {
        flex: 1 1 25% !important;
        width: 25% !important;
        max-width: 25% !important;
        min-width: 0 !important;
        margin: 0 !important;
    }

    .inner-spa-tabs > li.nav-item > a.nav-link {
        width: 100% !important;
        height: 42px !important;
        padding: 0 !important;
        margin: 0 !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;

        font-size: 0 !important;
        text-align: center !important;
    }

    .inner-spa-tabs > li.nav-item > a.nav-link i {
        font-size: 1rem !important;
        margin: 0 !important;
        padding: 0 !important;
        display: inline-block !important;
    }
}

@media (min-width: 769px) {

    .inner-spa-tabs > li.nav-item {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
    }

    .inner-spa-tabs > li.nav-item > a.nav-link {
        font-size: inherit !important;
        height: auto !important;
    }

    .inner-spa-tabs > li.nav-item > a.nav-link i {
        margin-right: .4rem !important;
    }
}
#concent_info #concent_infoLabel,
#concent_info #patientStatusLabel,
#concent_info #client_info_status {
    font-size: 16px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    vertical-align: middle !important;
}

#add_consent_modal #add_consent_modal_title {
    font-size: 16px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    vertical-align: middle !important;
}
#action-log-universal-modal #action-log-title,
#action-log-universal-modal #action-log-status-lbl {

    font-size: 16px !important;
    font-weight: 700 !important;

    line-height: 1.2 !important;

    vertical-align: middle !important;

}

/* Consent Form Preview Modal */
#concet_form_modal #serviceModalLabel,
#concet_form_modal #concent_code_status,
#concet_form_modal #concet_id_info,
#concet_form_modal #status_display_concent{

    font-size:16px !important;

    font-weight:700 !important;

    line-height:1.2 !important;

    vertical-align:middle !important;

}

/* Range Information Modal */
#range_info #range_infoLabel,
#range_info #rangeStatusLabel,
#range_info #range_title_right,
#range_info #range_info_status{

    font-size:16px !important;

    font-weight:700 !important;

    line-height:1.2 !important;

    vertical-align:middle !important;

}

/* Add Range Modal */
#range_form #banktitle{

    font-size:16px !important;

    font-weight:700 !important;

    line-height:1.2 !important;

    vertical-align:middle !important;

}

/* Commission Month Information Modal */
#commission_month_info #commission_month_infoLabel,
#commission_month_info #commission_month_info_status{

    font-size:16px !important;

    font-weight:700 !important;

    line-height:1.2 !important;

    vertical-align:middle !important;

}

/* Add Commission Month Modal */
#commission_month_form #commission_month_title{

    font-size:16px !important;

    font-weight:700 !important;

    line-height:1.2 !important;

    vertical-align:middle !important;

}

 </style>
@endsection
@section('content')
@can('SpaSetting-View')
    <div class="modal fade" id="concent_info" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="concent_infoLabel">Consent Information</h5>
            <div class="d-flex align-items-center">
              <div id="patientStatusLabel" class="pt-html-label">
                <span class="header-status-label" hidden>Status:</span>
                <b><span id="client_info_status" class="text-secondary font-weight-bold">N/A</span></b>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>
          <div class="modal-body">

           <div class="row mb-1 mt-0 spa-info-modal-grid">
              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card spa-info-summary-card mb-0">
                  <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                       data-toggle="collapse"
                       data-target="#concentDetailsCollapse"
                       aria-expanded="true"
                       aria-controls="concentDetailsCollapse">
                    <span id="concentDetailsHeaderTitle">Basic Information</span>
                    <span id="concentDetailsAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                      Collapse <i class="fas fa-minus-circle text-secondary"></i>
                    </span>
                  </div>
                  <div id="concentDetailsCollapse" class="collapse show">
                  <div class="card-body">
                    <div class="row mb-0">
                      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
                        <strong>Language:</strong>
                        <span id="concent_language" class="text-secondary"></span>
                      </div>
                      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                        <strong>Title:</strong>
                        <span id="concent_title_parent" class="text-secondary"></span>
                      </div>
                      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
                        <strong>Service Type:</strong>
                        <span id="concent_type_info" class="text-secondary"></span>
                      </div>
                      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
                        <strong>Description:</strong>
                        <span id="concent_description_info" class="text-secondary"></span>
                      </div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>

              {{-- <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12 col-12 d-flex justify-content-end" hidden>
                <div class="card spa-info-actions-card w-100">
                  <div class="card-header">Actions</div>
                  <div class="card-body scroll scrdiv">
                    <ul class="timeline" id="pt_minilog" style="height: 11rem;"></ul>
                  </div>
                </div>
              </div> --}}
            </div>

            <div id="tableContainer" class="table-responsive">
              <table id="concentDetailsTable" class="display  table-striped table-bordered table-hover">
                <thead >
                  <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Required</th>
                    <th>Answering Mode</th>
                    <th>Status</th>
                    <th>Options Count</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <div id="consentInfoActionsDropdownGroup" class="btn-group dropup mr-1">
              <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionConsentInformatoin()" title="View user log">
                    <i class="fa-solid fa-eye"></i> View User Log
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @can('SpaSetting-Edit')
                  <li>
                    <a href="javascript:void(0)" id="editParentBtn" class="dropdown-item">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                @endcan
                <li>
                  <a href="javascript:void(0)" id="previeweQuestionBtn" class="dropdown-item" onclick="preview_concent_info()">
                    <i class="fa-solid fa-presentation-screen"></i> Preview
                  </a>
                </li>
              </ul>
            </div>

            <input type="text" class="form-control" id="concet_id_edit" name="concet_id_edit" style="display: none;">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="concet_form_modal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-scrollable" >
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="serviceModalLabel">Concent Form Preview</h5>
            <div class="d-flex align-items-center ms-auto">
              <div id="concent_code_status" class="pt-html-label mr-2">
                <span class="header-id-label">Concent ID:</span>
                <b id="concet_id_info">N/A</b>
                <span class="header-mobile-sep"> , </span>
                <br class="header-status-break">
                <span class="header-status-label" hidden>Concent Status:</span>
                <b><span class="text-secondary" id="status_display_concent">N/A</span></b>
              </div>
              <div class="d-none" id="statusdisplay"></div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="close_concet_form_modal()">            <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>

            <div class="modal-body" >
              <div id="consent-container" class="consent-container">

              </div>

            </div>
            <div class="modal-footer">

              <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger">
                <i class="fa-regular fa-xmark"></i> Close
              </button>
            </div>
        </div>


        </div>
      </div>
    </div>

    <div class="modal fade" id="add_consent_modal" tabindex="-1" role="dialog" aria-labelledby="add_consent_modal_title" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">

        <form id="questionForm">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title" id="add_consent_modal_title">Add Consent Form</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>

              <div class="modal-body">
                  <div id="formContainer" class="container-fluid">
                    <!-- Main SPA Info -->
                    <div class="row mb-1">
                        <!-- Radio buttons in their own column -->
                        {{-- <div class="col-md-2 d-flex justify-content-center text-center align-items-center">

                        </div> --}}


                        <!-- Type (spa/salon/gym/clinic) — narrows the
                             Category/Service list below the same way the
                             Services page itself now captures a service's
                             own type. Chosen first: Scope + the target
                             picker are disabled until this is set. -->
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mb-1" id="consent_service_type_div">
                            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <select name="consent_service_type" id="consent_service_type_select" class="form-select border border-primary">
                                <option value="" disabled selected>-Select-</option>
                                <option value="spa">Spa</option>
                                <option value="salon">Salon</option>
                                <option value="gym">Gym</option>
                                <option value="clinic">Clinic</option>
                            </select>
                            <div class="text-danger mt-1" id="consent_service_type_error"></div>
                        </div>

                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 text-center mb-1">

                            <label class="form-label fw-bold d-block">
                                Scope <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex justify-content-center align-items-center"
                                id="service_or_category_container">

                                <div class="form-check mr-2">
                                    <input class="form-check-input"
                                          type="radio"
                                          name="selection_type"
                                          id="select_service"
                                          value="service"
                                          disabled>

                                    <label class="form-check-label" for="select_service">
                                        Service
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input"
                                          type="radio"
                                          name="selection_type"
                                          id="select_category"
                                          value="category"
                                          disabled>

                                    <label class="form-check-label" for="select_category">
                                        Category
                                    </label>
                                </div>

                            </div>

                        </div>

                        <!-- Target (whichever service or category was picked) -->
                        <div class="col-xl-4  col-lg-4 col-md-6 col-sm-6 col-12 mb-1" id="service_div">
                            <label class="form-label fw-bold">Service/Category <span class="text-danger">*</span></label>
                            <select name="service_type" id="service_type" class="form-select border border-primary" disabled>
                                <option value="" disabled selected>Select type first</option>
                            </select>
                            <div class="text-danger mt-1" id="selection_type_error"></div>
                            @error('selection_type')
                                <script>document.getElementById('selection_type_error').innerText = '{{ $message }}';</script>
                            @enderror
                        </div>
                        <div class="col-xl-4  col-lg-4 col-md-6 col-sm-6 col-6 mb-1" id="language_div">
                            <label class="form-label fw-bold">Language <span class="text-danger">*</span></label>
                            <select name="question_language" id="question_language" class="form-select border border-primary">
                                <option value="" selected>select</option>
                                @foreach (config('spa.languages_spa') as $key=>$value)
                                  <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Title input -->
                        <div class="col-xl-4  col-lg-4 col-md-6 col-sm-6 col-6 mb-1">
                            <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                            <input type="text" id="concent_title" name="title" class="form-control border-primary concent_title">
                        </div>

                        <!-- Description textarea -->
                        <div class="col-xl-5  col-lg-5 col-md-6 col-sm-12 col-12 mb-1" id="description_div">  <!-- Changed from col-md-5 to col-md-3 -->
                            <label class="form-label fw-bold">Description</label>
                            <textarea id="concent_description" name="description" class="form-control border-primary" cols="4" rows="3"></textarea>
                        </div>

                        <!-- Status select -->
                        <div class="col-xl-3  col-lg-4 col-md-6 col-sm-12 col-12 mb-1" id="status_div">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="question_status" id="question_status" class="form-select border border-primary">
                                <option value="" disabled>select</option>
                                <option value="9" selected>Active</option>
                                <option value="10">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive" id="questionsTable_div">
                                          <!-- Spinner overlay -->
                      <div id="tableLoaderOverlay" class="d-none align-items-center justify-content-center"
                          style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:10;">
                        <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
                          <span class="sr-only">Loading...</span>
                        </div>
                      </div>
                      <table id="questionsTable" class="table  table-striped table-hover">
                      <thead style="top: 0; z-index: 1; background-color: #fff;">

                          <tr>
                            <th ># </th>
                            <th >Question <span class="text-danger">*</span></th>
                            <th >Required <span class="text-danger">*</span></th>
                            <th >Answering Mode <span class="text-danger">*</span></th>
                            <th >Status <span class="text-danger">*</span></th>
                            <th >Actions </th>
                          </tr>
                        </thead>

                        <tbody id="questionsTableBody">
                          <!-- Rows added dynamically -->
                        </tbody>
                      </table>
                    </div>


                    <div class="text-start mt-1">
                      @can('SpaSetting-Add')
                        <button id="addQuestionBtn" type="button" class="btn btn-success"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Create a new consent question">
                          <i class="fas fa-plus me-2"></i> Add Question
                        </button>
                      @endcan


                    </div>
                  </div>


              </div>
              <div class="modal-footer ">
                  <input type="hidden" name="consent_id" id="consent_id" value="">
                  <input type="hidden" id="form_type" name="form_type" value="">
                  <input type="hidden" id="question_id" name="question_id" value="">
                  @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                    <button type="submit" class="btn btn-info" id="create_question_btn">
                     Save
                    </button>
                  @endcanany
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                  <i class="fas fa-times mr-1"></i> Close
                </button>

              </div>

          </div>
      </form>
      </div>
    </div>



    <div class="modal fade" id="range_info" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-slide-up">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="range_infoLabel">Range Information</h5>
            <div class="d-flex align-items-center">
              <div id="rangeStatusLabel" class="pt-html-label">
                <b id="range_title_right" class="text-secondary font-weight-bold" hidden>N/A</b>
                {{-- <span class="header-mobile-sep"> , </span> --}}
                {{-- <br class="header-status-break"> --}}
                <b><span id="range_info_status" class="text-secondary font-weight-bold">N/A</span></b>

              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>
          <div class="modal-body">

           <div class="row  mt-0  spa-info-modal-grid">
              <!-- Left info section -->
              <div class="col-md-12 ">
                <div class="card spa-info-summary-card mb-0">
                  <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                       data-toggle="collapse"
                       data-target="#DetailsCollapse_range"
                       aria-expanded="true"
                       aria-controls="DetailsCollapse_range">
                    <span id="rangeDetailsHeaderTitle">Basic Information</span>
                    <span id="rangeAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                      Collapse <i class="fas fa-minus-circle text-secondary"></i>
                    </span>
                  </div>
                  <div id="DetailsCollapse_range" class="collapse show">
                  
                  <div class="card-body">
                    <div class="row mb-0">
                      <div class="col-md-2">
                        <strong>Title:</strong>
                        <span id="range_name_parent" class="text-secondary"></span>
                      </div>
                      <div class="col-md-6">
                        <strong>Description:</strong>
                        <span id="range_description_info" class="text-secondary"></span>
                      </div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>

              <!-- Right Actions card -->
              {{-- <div class="col-md-3 d-flex justify-content-end" >
                <div class="card spa-info-actions-card w-100">
                  <div class="card-header">Actions</div>
                  <div class="card-body scroll scrdiv">
                    <ul class="timeline" id="range_minilog" style="height: 11rem;"></ul>
                  </div>
                </div>
              </div> --}}
            </div>

            <div id="tableContainer_range" class="table-responsive">
              <table id="rangeDetailsTable" class="table display table-striped table-bordered table-hover  ">
                <thead class="table-light sticky-top">
                  <tr>
                    <th>#</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Commission %</th>
                    <th>Status</th>
                    {{-- <th>Action</th> --}}
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <div id="rangeInfoActionsDropdownGroup" class="btn-group dropup mr-1">
              <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
              </button>
              <ul class="dropdown-menu">
  
                <li>
                  <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionRangeInformatoin()">
                    <i class="fa-solid fa-eye"></i> View User Log
                  </a>
                </li>                
                <li><hr class="dropdown-divider"></li>                
                @can('SpaSetting-Edit')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="editRangeBtn">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                @endcan
                @can('SpaSetting-Delete')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="voidButton" data-action="void">
                      <i class="fa-solid fa-ban"></i> Void
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="undovoidButton" data-action="undo-void" data-consent-id="123">
                      <i class="fa-solid fa-rotate-left"></i> Undo Void
                    </a>
                  </li>
                @endcan
              
              </ul>
            </div>

            <input type="text" class="form-control" id="range_id_edit" name="range_id_edit" style="display: none;">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="commission_month_info" tabindex="-1" aria-labelledby="commission_month_infoLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-slide-up">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title font-weight-bold mb-0" id="commission_month_infoLabel">Commission Month Information</h4>
            <div class="d-flex align-items-center">
              <div class="pt-html-label">
                {{-- <b id="commission_month_info_year" class="text-secondary font-weight-bold">N/A</b>
                <span class="header-mobile-sep"> , </span> --}}
                {{-- <br class="header-status-break"> --}}
                <h4 id="commission_month_info_status" class="text-secondary font-weight-bold mb-0">N/A</h4>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>
          <div class="modal-body">
            <div class="row mt-0 spa-info-modal-grid">
              <div class="col-md-12">
                <div class="card spa-info-summary-card mb-0">
                  <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                       data-toggle="collapse"
                       data-target="#DetailsCollapse_commission_month"
                       aria-expanded="true"
                       aria-controls="DetailsCollapse_commission_month">
                    <span>Basic Information</span>
                    <span id="commissionMonthAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                      Collapse <i class="fas fa-minus-circle text-secondary"></i>
                    </span>
                  </div>
                  <div id="DetailsCollapse_commission_month" class="collapse show">
                    <div class="card-body">
                      <div class="row mb-0">
                        <div class="col-md-3">
                          <strong>Ethiopian Year:</strong>
                          <span id="commission_month_info_year_body" class="text-secondary"></span>
                        </div>
                        <div class="col-md-3">
                          <strong># Months:</strong>
                          <span id="commission_month_info_count" class="text-secondary"></span>
                        </div>
                        <div class="col-md-3">
                          <strong>Period Start:</strong>
                          <span id="commission_month_info_start" class="text-secondary"></span>
                        </div>
                        <div class="col-md-3">
                          <strong>Period End:</strong>
                          <span id="commission_month_info_end" class="text-secondary"></span>
                        </div>
                        <div class="col-md-12 mt-1">
                          <strong>Description:</strong>
                          <span id="commission_month_info_description" class="text-secondary"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="table-responsive mt-1">
              <table id="commissionMonthInfoDetailsTable" class="display   table-striped table-hover  table-bordered">
                <thead class="table-light sticky-top">
                  <tr>
                    <th>#</th>
                    <th>Month</th>
                    <th>Start Date (EC)</th>
                    <th>End Date (EC)</th>
                    <th>Start Date (GC)</th>
                    <th>End Date (GC)</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="commissionMonthInfoDetailsBody"></tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <div class="btn-group dropup mr-1">
              <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionCommissionMonthInformatoin()">
                    <i class="fa-solid fa-eye"></i> View User Log
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @can('SpaSetting-Edit')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="editCommissionMonthInfoBtn">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                @endcan
              </ul>
            </div>

            <input type="hidden" id="commission_month_info_id" value="">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
            </button>
          </div>
        </div>
      </div>
    </div>
    <div    class="modal fade  text-left"       id="range_form"      data-keyboard="false"       data-backdrop="static"       tabindex="-1"       role="dialog"       aria-labelledby="banktitle" aria-hidden="true" style="overflow-y: scroll">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="banktitle">Add Range</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="range_register">
            {{ csrf_field() }}
            <div class="modal-body">
              <div class="row" id="formContainer_range">
                <div class="col-xl-5 col-md-6 col-sm-12">
                  <label strong style="font-size: 14px">Name</label><label style="color: red; font-size: 16px">*</label>
                  <div class="form-group">
                    <input
                      type="text"
                      placeholder="Range Name"
                      class="form-control"
                      name="range_name"
                      id="range_name"
                      onkeyup="rangeName_clear_error()"
                    />
                    <span class="text-danger">
                      <strong id="range_name-error" class="error-text-range"></strong>
                    </span>
                  </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                  <label strong style="font-size: 14px">Description</label>
                  <textarea
                    type="text"
                    placeholder="Write Description here..."
                    class="form-control"
                    rows="2"
                    name="description_range"
                    id="description_range"
                    onkeyup="description_clear_error()"
                  ></textarea>
                  <span class="text-danger">
                    <strong id="description_range-error" class="error-text-range"></strong>
                  </span>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-12">
                  <label strong style="font-size: 14px">Status</label><label style="color: red; font-size: 16px">*</label>
                  <div class="form-group">
                    <div>
                      <select class="select2 form-control status_range" name="status_range" id="status_range" onchange="status_clear_error()">
                        <option value='9'>Active</option>
                        <option value='10'>Inactive</option>
                      </select>
                      <span class="text-danger">
                        <strong id="status_range-error" class="error-text-range"></strong>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="divider">
                <div class="divider-text">-</div>
              </div>
              <div class="row">
                <div class="col-xl-12 col-lg-12">
                  <div class="table-responsive">
                    <table id="range_table_spa" class="mb-0 rtable" style="width: 100%">
                  <thead>
                        <tr>
                            <th style="width: 3%">#</th>
                            <th style="width: 21%">From <b style="color: red">*</b></th>
                            <th style="width: 21%">To <b style="color: red">*</b></th>
                            <th style="width: 21%">Commission% <b style="color: red">*</b></th>
                            <th style="width: 15%">Status <b style="color: red">*</b></th>
                            <th style="width: 3%">Action</th>
                        </tr>
                    </thead>

                      <tbody id="rangeTableBody"></tbody>
                    </table>
                    <table style="width: 100%">
                      <tr>
                        <td colspan="2">
                          @can('SpaSetting-Add')
                            <button type="button" name="adds" id="adds" class="btn btn-success btn-sm">
                              <i class="fa fa-plus" aria-hidden="true"></i> Add New
                            </button>
                          @endcan
                        </td>

                        <td></td>
                      </tr>

                      <tr style="display: none" class="totalrownumber">
                        <td style="text-align: right"><label strong style="font-size: 16px">No. of Items:</label></td>
                        <td style="text-align: right; width: 2%">
                          <label id="numberofItemsLbl" strong style="font-size: 16px; font-weight: bold">0</label>
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" placeholder="" class="form-control" name="range_id" id="range_id" readonly="true" value="" />
              <input
                type="hidden"
                placeholder=""
                class="form-control"
                name="is_edit_range"
                id="is_edit_range"
                readonly="true"
              />

              @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                <button id="savebutton_range" type="button" class="btn btn-info">Save</button>
              @endcanany

              <button
                id="closebutton"
                type="button"
                class="btn btn-danger"
                onclick="closeRegisterModal()"
                data-dismiss="modal"
              >
                Close
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div
      class="modal fade text-left"
      id="commission_month_form"
      data-keyboard="false"
      data-backdrop="static"
      tabindex="-1"
      role="dialog"
      aria-labelledby="commission_month_title"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="commission_month_title">Add Commission Month</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="commission_month_register">
            <div class="modal-body">
              <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-1">
                  <label class="font-weight-bold" style="font-size: 14px">Ethiopian Year <span class="text-danger">*</span></label>
                  <select class="form-select form-control" id="commission_ethiopian_year">
                    <option value="">Select Ethiopian Year</option>
                  </select>
                  <span class="text-danger"><strong id="commission_ethiopian_year-error"></strong></span>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-1">
                  <label class="font-weight-bold" style="font-size: 14px">Status <span class="text-danger">*</span></label>
                  <select class="form-select form-control" id="commission_month_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 mb-1">
                  <label class="font-weight-bold" style="font-size: 14px">Description</label>
                  <input type="text" class="form-control" id="commission_month_description" placeholder="Business commission period note">
                </div>
              </div>

              <div class="divider">
                <div class="divider-text">Ethiopian Calendar Months</div>
              </div>

              <div class="table-responsive">
                <table id="commission_month_months_table" class="table table-striped table-hover table-bordered mb-0">
                  <thead>
                    <tr>
                      <th style="width: 4%">#</th>
                      <th style="width: 20%">Month</th>
                      <th style="width: 28%">Start Date (EC)</th>
                      <th style="width: 28%">End Date (EC)</th>
                      <th style="width: 14%">Status</th>
                    </tr>
                  </thead>
                  <tbody id="commission_month_months_body"></tbody>
                </table>
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" id="commission_month_id" value="">
              @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                <button id="save_commission_month_btn" type="button" class="btn btn-info">Save</button>
              @endcanany
              <button type="button" class="btn btn-danger" data-dismiss="modal">
                <i class="fas fa-times"></i> Close
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade text-left" id="spa_room_form" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="spa_room_title" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="spa_room_title">Add Room</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="spa_room_register">
            <div class="modal-body">
              <h6 class="font-weight-bold mb-1">Basic Information</h6>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="spa_room_name">Room Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="spa_room_name" placeholder="Room 1, VIP Room, Thai Massage Room">
                  <small class="text-danger" id="spa_room_name-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_code">Room Code</label>
                  <input type="text" class="form-control" id="spa_room_code" placeholder="Auto-generated if empty">
                  <small class="text-danger" id="spa_room_code-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_type">Room Type</label>
                  <select class="form-control" id="spa_room_type">
                    <option value="Treatment Room">Treatment Room</option>
                    <option value="Massage Room">Massage Room</option>
                    <option value="Facial Room">Facial Room</option>
                    <option value="Hydrotherapy Room">Hydrotherapy Room</option>
                    <option value="Steam Room">Steam Room</option>
                    <option value="Sauna">Sauna</option>
                    <option value="VIP Room">VIP Room</option>
                    <option value="Couples Room">Couples Room</option>
                    <option value="Other">Other</option>
                  </select>
                  <small class="text-danger" id="spa_room_type-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_category_scope">Category</label>
                  <select class="form-control" id="spa_room_category_scope">
                    <option value="Spa">Spa</option>
                    <option value="Salon">Salon</option>
                    <option value="Both">Both</option>
                  </select>
                  <small class="text-danger" id="spa_room_category_scope-error"></small>
                </div>
              </div>

              <h6 class="font-weight-bold mb-1 mt-1">Capacity</h6>
              <div class="row">
                <div class="col-md-4 form-group">
                  <label for="spa_room_quantity">Room Quantity</label>
                  <input type="number" class="form-control" id="spa_room_quantity" min="1" value="1">
                  <small class="text-danger" id="spa_room_quantity-error"></small>
                </div>
                <div class="col-md-4 form-group">
                  <label for="spa_room_capacity">Capacity</label>
                  <input type="number" class="form-control" id="spa_room_capacity" min="1" value="1">
                  <small class="text-danger" id="spa_room_capacity-error"></small>
                </div>
                <div class="col-md-4 form-group">
                  <label for="spa_room_maximum_occupancy">Maximum Occupancy</label>
                  <input type="number" class="form-control" id="spa_room_maximum_occupancy" min="1" value="1">
                  <small class="text-danger" id="spa_room_maximum_occupancy-error"></small>
                </div>
              </div>

              <h6 class="font-weight-bold mb-1 mt-1">Assignment</h6>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="spa_room_allowed_services">Allowed Services</label>
                  <select class="form-control" id="spa_room_allowed_services" multiple>
                    @foreach(($spa_room_services ?? []) as $service)
                      <option value="{{ $service->id }}">{{ $service->ServiceName }}</option>
                    @endforeach
                  </select>
                  <small class="text-danger" id="spa_room_allowed_services-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_allowed_categories">Allowed Categories</label>
                  <select class="form-control" id="spa_room_allowed_categories" multiple>
                    @foreach(($spa_categories ?? []) as $category)
                      <option value="{{ $category->id }}">{{ $category->Name ?? $category->name }}</option>
                    @endforeach
                  </select>
                  <small class="text-danger" id="spa_room_allowed_categories-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_category">Default Category</label>
                  <select class="form-control" id="spa_room_category">
                    <option value="">Select category</option>
                    @foreach(($spa_categories ?? []) as $category)
                      <option value="{{ $category->id }}">{{ $category->Name ?? $category->name }}</option>
                    @endforeach
                  </select>
                  <small class="text-danger" id="spa_room_category-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_default_therapists">Default Therapist(s)</label>
                  <select class="form-control" id="spa_room_default_therapists" multiple>
                    @foreach(($spa_room_therapists ?? []) as $therapist)
                      <option value="{{ $therapist->id }}">{{ $therapist->name }}</option>
                    @endforeach
                  </select>
                  <small class="text-danger" id="spa_room_default_therapists-error"></small>
                </div>
              </div>

              <h6 class="font-weight-bold mb-1 mt-1">Equipment</h6>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="spa_room_bed_count">Bed Count</label>
                  <input type="number" class="form-control" id="spa_room_bed_count" min="0" value="1">
                  <small class="text-danger" id="spa_room_bed_count-error"></small>
                </div>
                <div class="col-md-6 form-group">
                  <label for="spa_room_status">Status</label>
                  <select class="form-control" id="spa_room_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Under Maintenance">Under Maintenance</option>
                    <option value="Reserved">Reserved</option>
                  </select>
                  <small class="text-danger" id="spa_room_status-error"></small>
                </div>
                <div class="col-md-12 form-group d-flex flex-wrap">
                  <div class="custom-control custom-checkbox mr-2 mb-1">
                    <input type="checkbox" class="custom-control-input" id="spa_room_has_shower">
                    <label class="custom-control-label" for="spa_room_has_shower">Has Shower</label>
                  </div>
                  <div class="custom-control custom-checkbox mr-2 mb-1">
                    <input type="checkbox" class="custom-control-input" id="spa_room_has_steam">
                    <label class="custom-control-label" for="spa_room_has_steam">Has Steam</label>
                  </div>
                  <div class="custom-control custom-checkbox mr-2 mb-1">
                    <input type="checkbox" class="custom-control-input" id="spa_room_has_jacuzzi">
                    <label class="custom-control-label" for="spa_room_has_jacuzzi">Has Jacuzzi</label>
                  </div>
                  <div class="custom-control custom-checkbox mr-2 mb-1">
                    <input type="checkbox" class="custom-control-input" id="spa_room_has_music">
                    <label class="custom-control-label" for="spa_room_has_music">Has Music</label>
                  </div>
                  <div class="custom-control custom-checkbox mr-2 mb-1">
                    <input type="checkbox" class="custom-control-input" id="spa_room_has_dim_lighting">
                    <label class="custom-control-label" for="spa_room_has_dim_lighting">Has Dim Lighting</label>
                  </div>
                </div>
                <div class="col-md-12 form-group">
                  <label for="spa_room_description">Description</label>
                  <textarea class="form-control" id="spa_room_description" rows="3" placeholder="Enter description"></textarea>
                  <small class="text-danger" id="spa_room_description-error"></small>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" id="spa_room_id" value="">
              <button id="save_spa_room_btn" type="button" class="btn btn-info">Save</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="spa_room_info" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="spa_room_infoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-slide-up">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title font-weight-bold mb-0" id="spa_room_infoLabel">Room Information</h4>
            <div class="d-flex align-items-center">
              <div class="pt-html-label">
                <h4 id="spa_room_info_status" class="text-secondary font-weight-bold mb-0">N/A</h4>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          <div class="modal-body">
            <div class="row mt-0 spa-info-modal-grid">
              <div class="col-md-12">
                <div class="card spa-info-summary-card mb-0">
                  <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                       data-toggle="collapse"
                       data-target="#DetailsCollapse_spa_room"
                       aria-expanded="true"
                       aria-controls="DetailsCollapse_spa_room">
                    <span>Basic Information</span>
                    <span class="text-uppercase font-weight-bold tab-text">
                      Collapse <i class="fas fa-minus-circle text-secondary"></i>
                    </span>
                  </div>
                  <div id="DetailsCollapse_spa_room" class="collapse show">
                    <div class="card-body">
                      <div class="row mb-0">
                        <div class="col-md-4">
                          <strong>Room Name:</strong>
                          <span id="spa_room_info_name" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4">
                          <strong>Room Code:</strong>
                          <span id="spa_room_info_code" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4">
                          <strong>Room Type:</strong>
                          <span id="spa_room_info_type" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4 mt-1">
                          <strong>Category:</strong>
                          <span id="spa_room_info_category" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4 mt-1">
                          <strong>Quantity:</strong>
                          <span id="spa_room_info_quantity" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4 mt-1">
                          <strong>Capacity:</strong>
                          <span id="spa_room_info_capacity" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4 mt-1">
                          <strong>Max Occupancy:</strong>
                          <span id="spa_room_info_maximum_occupancy" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4 mt-1">
                          <strong>Bed Count:</strong>
                          <span id="spa_room_info_bed_count" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4 mt-1">
                          <strong>Status:</strong>
                          <span id="spa_room_info_status_body" class="text-secondary"></span>
                        </div>
                        <div class="col-md-12 mt-1">
                          <strong>Allowed Services:</strong>
                          <span id="spa_room_info_allowed_services" class="text-secondary"></span>
                        </div>
                        <div class="col-md-12 mt-1">
                          <strong>Allowed Categories:</strong>
                          <span id="spa_room_info_allowed_categories" class="text-secondary"></span>
                        </div>
                        <div class="col-md-12 mt-1">
                          <strong>Default Therapists:</strong>
                          <span id="spa_room_info_default_therapists" class="text-secondary"></span>
                        </div>
                        <div class="col-md-12 mt-1">
                          <strong>Equipment:</strong>
                          <span id="spa_room_info_equipment" class="text-secondary"></span>
                        </div>
                        <div class="col-md-12 mt-1">
                          <strong>Description:</strong>
                          <span id="spa_room_info_description" class="text-secondary"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <div class="btn-group dropup mr-1">
              <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionSpaRoomInformatoin()">
                    <i class="fa-solid fa-eye"></i> View User Log
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @can('SpaSetting-Edit')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="editSpaRoomInfoBtn">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                @endcan
              </ul>
            </div>

            <input type="hidden" id="spa_room_info_id" value="">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade text-left" id="therapist_role_form" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="therapist_role_title" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="therapist_role_title">Add Therapist Role</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="therapist_role_register">
            <div class="modal-body">
              <div class="form-group">
                <label for="therapist_role_name">Role Name</label>
                <input type="text" class="form-control" id="therapist_role_name" placeholder="Enter therapist role">
                <small class="text-danger" id="therapist_role_name-error"></small>
              </div>
              <div class="form-group">
                <label for="therapist_role_sort_order">Order</label>
                <input type="number" min="0" class="form-control" id="therapist_role_sort_order" placeholder="Sort order">
                <small class="text-danger" id="therapist_role_sort_order-error"></small>
              </div>
              <div class="form-group mb-0">
                <label for="therapist_role_status">Status</label>
                <select class="form-control" id="therapist_role_status">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" id="therapist_role_id" value="">
              @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                <button id="save_therapist_role_btn" type="button" class="btn btn-info">Save</button>
              @endcanany
              <button type="button" class="btn btn-danger" data-dismiss="modal">
                <i class="fas fa-times"></i> Close
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="modal fade" id="therapist_role_info" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="therapist_role_infoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-slide-up">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title font-weight-bold mb-0" id="therapist_role_infoLabel">Therapist Role Information</h4>
            <div class="d-flex align-items-center">
              <div class="pt-html-label">
                <h4 id="therapist_role_info_status" class="text-secondary font-weight-bold mb-0">N/A</h4>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>
          <div class="modal-body">
            <div class="row mt-0 spa-info-modal-grid">
              <div class="col-md-12">
                <div class="card spa-info-summary-card mb-0">
                  <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                       data-toggle="collapse"
                       data-target="#DetailsCollapse_therapist_role"
                       aria-expanded="true"
                       aria-controls="DetailsCollapse_therapist_role">
                    <span>Basic Information</span>
                    <span id="therapistRoleAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                      Collapse <i class="fas fa-minus-circle text-secondary"></i>
                    </span>
                  </div>
                  <div id="DetailsCollapse_therapist_role" class="collapse show">
                    <div class="card-body">
                      <div class="row mb-0">
                        <div class="col-md-4">
                          <strong>Role Name:</strong>
                          <span id="therapist_role_info_name" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4">
                          <strong>Order:</strong>
                          <span id="therapist_role_info_order" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4">
                          <strong>Status:</strong>
                          <span id="therapist_role_info_status_body" class="text-secondary"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <div class="btn-group dropup mr-1">
              <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionTherapistRoleInformatoin()">
                    <i class="fa-solid fa-eye"></i> View User Log
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @can('SpaSetting-Edit')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="editTherapistRoleInfoBtn">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                @endcan
              </ul>
            </div>

            <input type="hidden" id="therapist_role_info_id" value="">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade text-left" id="floor_form" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="floor_title" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="floor_title">Add Floor</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="floor_register">
            <div class="modal-body">
              <div class="form-group">
                <label for="floor_name">Floor Name</label>
                <input type="text" class="form-control" id="floor_name" placeholder="Enter floor name">
                <small class="text-danger" id="floor_name-error"></small>
              </div>
              <div class="form-group">
                <label for="floor_sort_order">Order</label>
                <input type="number" min="0" class="form-control" id="floor_sort_order" placeholder="Sort order">
                <small class="text-danger" id="floor_sort_order-error"></small>
              </div>
              <div class="form-group mb-0">
                <label for="floor_status">Status</label>
                <select class="form-control" id="floor_status">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" id="floor_id" value="">
              @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                <button id="save_floor_btn" type="button" class="btn btn-info">Save</button>
              @endcanany
              <button type="button" class="btn btn-danger" data-dismiss="modal">
                <i class="fas fa-times"></i> Close
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="modal fade" id="floor_info" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="floor_infoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-slide-up">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title font-weight-bold mb-0" id="floor_infoLabel">Floor Information</h4>
            <div class="d-flex align-items-center">
              <div class="pt-html-label">
                <h4 id="floor_info_status" class="text-secondary font-weight-bold mb-0">N/A</h4>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>
          <div class="modal-body">
            <div class="row mt-0 spa-info-modal-grid">
              <div class="col-md-12">
                <div class="card spa-info-summary-card mb-0">
                  <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                       data-toggle="collapse"
                       data-target="#DetailsCollapse_floor"
                       aria-expanded="true"
                       aria-controls="DetailsCollapse_floor">
                    <span>Basic Information</span>
                    <span id="floorAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                      Collapse <i class="fas fa-minus-circle text-secondary"></i>
                    </span>
                  </div>
                  <div id="DetailsCollapse_floor" class="collapse show">
                    <div class="card-body">
                      <div class="row mb-0">
                        <div class="col-md-4">
                          <strong>Floor Name:</strong>
                          <span id="floor_info_name" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4">
                          <strong>Order:</strong>
                          <span id="floor_info_order" class="text-secondary"></span>
                        </div>
                        <div class="col-md-4">
                          <strong>Status:</strong>
                          <span id="floor_info_status_body" class="text-secondary"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <div class="btn-group dropup mr-1">
              <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="javascript:void(0)" class="dropdown-item" onclick="viewActionFloorInformatoin()">
                    <i class="fa-solid fa-eye"></i> View User Log
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @can('SpaSetting-Edit')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" id="editFloorInfoBtn">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                @endcan
              </ul>
            </div>

            <input type="hidden" id="floor_info_id" value="">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
            </button>
          </div>
        </div>
      </div>
    </div>
    <section id="responsive-datatable" >

      <div class="app-content content">

          <input type="hidden" name="_token" value="7FuwbCZ8sEaunyqZAdfHe89t5lDLTcH7O78zhL51">

              <div class="row ">
                  <div class="col-12">
                      <div class="card">
                          <div class="card-header border-bottom">
                                    <h3 class="card-title">Wellness Settings</h3>
                                                                          
                          </div>
                          <div class="card-datatable">
                              <div style="width:98%; margin-left:1%;">
                                
                                  <div class="col-xl-12 col-lg-12">
                                      <div class="card">
                                          <div class="card-body">
                                             {{-- <div class="nav-horizontal"> --}}
                                                  {{-- <ul class="nav nav-tabs nav-fill justify-content-center" role="tablist">
                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link active" id="spa_parent_tab"
                                                              href="javascript:void(0)"
                                                              role="presentation"
                                                              aria-selected="true">
                                                                Wellness
                                                            </a>
                                                        </li>
                                                    </ul> --}}
                                                    {{-- <div class="wellness-tabs-layout mt-1"> --}}
                                                    <ul class="nav nav-tabs nav-fill justify-content-center flex-row"
                                                        role="tablist"
                                                        id="wellness_main_tabs">

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link active"
                                                                id="spa_salon_tab"
                                                                data-toggle="tab"
                                                                href="#spa_salon"
                                                                role="tab">
                                                                Spa & Salon
                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="fitness_tab"
                                                                data-toggle="tab"
                                                                href="#fitness"
                                                                role="tab">
                                                                Fitness
                                                            </a>
                                                        </li>

                                                    </ul>

                                              <div class="tab-content mt-0">
                                                  <div class="tab-pane fade show active" id="spa_salon" role="tabpanel">
                                                    <ul class="nav nav-tabs nav-fill justify-content-center inner-spa-tabs" role="tablist">

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link active"
                                                                id="spa_tab"
                                                                data-toggle="tab"
                                                                href="#spa"
                                                                role="tab"
                                                                aria-selected="true">

                                                                <i class="fas fa-file-signature mr-50"></i>
                                                                Consent

                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="range_tab"
                                                                data-toggle="tab"
                                                                href="#range"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-sliders-h mr-50"></i>
                                                                Range

                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="therapist_role_tab"
                                                                data-toggle="tab"
                                                                href="#therapist_role"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-user-md mr-50"></i>
                                                                Therapist Role

                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="commission_month_tab"
                                                                data-toggle="tab"
                                                                href="#commission_month"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-calendar-alt mr-50"></i>
                                                                Custom Month

                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="booking_time_tab"
                                                                data-toggle="tab"
                                                                href="#booking_time"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-clock mr-50"></i>
                                                                Booking

                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="room_management_tab"
                                                                data-toggle="tab"
                                                                href="#room_management"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-door-open mr-50"></i>
                                                                Room

                                                            </a>
                                                        </li>

                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="floor_tab"
                                                                data-toggle="tab"
                                                                href="#floor"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-building mr-50"></i>
                                                                Floors

                                                            </a>
                                                        </li>

                                                        {{-- @can('StoreKiosk-View') --}}
                                                        <li class="nav-item formnavitm note">
                                                            <a class="nav-link"
                                                                id="store_kiosk_tab"
                                                                data-toggle="tab"
                                                                href="#store_kiosk"
                                                                role="tab"
                                                                aria-selected="false">

                                                                <i class="fas fa-tablet-alt mr-50"></i>
                                                                 Kiosk

                                                            </a>
                                                        </li>
                                                        {{-- @endcan --}}

                                                    </ul>

                                                    <div class="tab-content mt-2">


                                                  <!-- ================= SPA TAB ================= -->
                                                  <div class="tab-pane fade show active" id="spa" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Spa</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="card-datatable table-responsive p-1">
                                                          <table id="concentTable"
                                                                class="display mobile-dt table-striped table-hover table-bordered dt-preload-hidden">
                                                              <thead >
                                                                  <tr>
                                                                      <th >#</th>
                                                                      <th>Type</th>
                                                                      <th >Title</th>
                                                                      <th >Description</th>
                                                                      <th># Questions</th>
                                                                      <th>Status</th>
                                                                      <th>Action</th>
                                                                  </tr>
                                                              </thead>
                                                          </table>
                                                      </div>

                                                  </div>

                                                  <!-- ================= RANGE TAB ================= -->
                                                  <div class="tab-pane fade" id="range" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Range</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <!-- Table content -->
                                                      <div class="card-datatable table-responsive p-1">
                                                          <table class="display mobile-dt table table-bordered table-hover dt-preload-hidden" id="range_table_main">
                                                              <thead >
                                                                  <tr>
                                                                      <th >#</th>
                                                                      <th>Range Name</th>
                                                                      {{-- <th>Id</th> --}}
                                                                      <th># Ranges</th>
                                                                      <th>Status</th>
                                                                      <th >Action</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>

                                                              </tbody>
                                                          </table>
                                                      </div>

                                                  </div>

                                                  <!-- ================= THERAPIST ROLE TAB ================= -->
                                                  <div class="tab-pane fade" id="therapist_role" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Therapist Role</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="card-datatable table-responsive p-1">
                                                          <table class="display mobile-dt table table-bordered table-hover dt-preload-hidden" id="therapist_role_table_main">
                                                              <thead>
                                                                  <tr>
                                                                      <th>#</th>
                                                                      <th>Role Name</th>
                                                                      <th>Order</th>
                                                                      <th>Status</th>
                                                                      <th>Action</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody></tbody>
                                                          </table>
                                                      </div>

                                                  </div>

                                                  <!-- ================= FLOOR TAB ================= -->
                                                  <div class="tab-pane fade" id="floor" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Floors</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="card-datatable table-responsive p-1">
                                                          <table class="display mobile-dt table table-bordered table-hover dt-preload-hidden" id="floor_table_main">
                                                              <thead>
                                                                  <tr>
                                                                      <th>#</th>
                                                                      <th>Floor Name</th>
                                                                      <th>Order</th>
                                                                      <th>Status</th>
                                                                      <th>Action</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody></tbody>
                                                          </table>
                                                      </div>

                                                  </div>

                                                  <!-- ================= COMMISSION MONTH TAB ================= -->
                                                  <div class="tab-pane fade" id="commission_month" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Commission Month</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="row mb-1">
                                                          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-50">
                                                              <div class="d-flex align-items-center justify-content-between border rounded px-1 py-75 h-100">
                                                                  <div>
                                                                      <span class="font-weight-bold">Override Commission Month View</span>
                                                                      <span class="text-muted small ml-50">Use active custom month by default</span>
                                                                  </div>
                                                                  <div class="form-check mb-0">
                                                                      <input class="form-check-input" type="checkbox" id="override_custom_commission_month_view">
                                                                      <label class="form-check-label" for="override_custom_commission_month_view">Override</label>
                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="card-datatable table-responsive p-1">
                                                          <table class="display mobile-dt table table-bordered table-hover dt-preload-hidden" id="commission_month_table_main">
                                                              <thead>
                                                                  <tr>
                                                                      <th>#</th>
                                                                      <th>Ethiopian Year</th>
                                                                      <th># Months</th>
                                                                      <th>Period Start</th>
                                                                      <th>Period End</th>
                                                                      <th>Status</th>
                                                                      <th>Action</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody></tbody>
                                                          </table>
                                                      </div>

                                                  </div>

                                                  <!-- ================= BOOKING TIME TAB ================= -->
                                                  <div class="tab-pane fade" id="booking_time" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Booking</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="card-datatable table-responsive p-1">
                                                          <div class="border rounded p-1">
                                                              <div class="row align-items-end">
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_start"><span id="booking_time_start_label">Start Time</span></label>
                                                                      <input type="text" class="form-control" id="booking_time_start" placeholder="Select time" autocomplete="off">
                                                                      <small class="text-danger" id="booking_time_start-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_end"><span id="booking_time_end_label">End Time</span></label>
                                                                      <input type="text" class="form-control" id="booking_time_end" placeholder="Select time" autocomplete="off">
                                                                      <small class="text-danger" id="booking_time_end-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_segment">Segment</label>
                                                                      <select class="form-control" id="booking_time_segment">
                                                                          <option value="5">5 minutes</option>
                                                                          <option value="10">10 minutes</option>
                                                                          <option value="15">15 minutes</option>
                                                                          <option value="20">20 minutes</option>
                                                                          <option value="30" selected>30 minutes</option>
                                                                          <option value="45">45 minutes</option>
                                                                          <option value="60">60 minutes</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_time_segment-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_service_gap">Service Gap (1-100 min)</label>
                                                                      <input type="number" class="form-control" id="booking_service_gap" min="1" max="100" step="1" value="30">
                                                                      {{-- <small  class="text-muted d-block">Minimum minutes between two services for the same therapist.</small> --}}
                                                                      <small class="text-danger" id="booking_service_gap-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_require_punch_in_therapist">Require Punched-In Therapist</label>
                                                                      <select class="form-control" id="booking_require_punch_in_therapist">
                                                                          <option value="1" selected>Enabled</option>
                                                                          <option value="0">Disabled</option>
                                                                      </select>
                                                                      {{-- <small class="text-muted d-block">Disabled lets Assign offer any active, skilled therapist regardless of punch-in status.</small> --}}
                                                                      <small class="text-danger" id="booking_require_punch_in_therapist-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_use_ethiopian_calendar">Date Calendar</label>
                                                                      <select class="form-control" id="booking_use_ethiopian_calendar">
                                                                          <option value="1">Ethiopian Calendar</option>
                                                                          <option value="0">Gregorian Calendar</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_use_ethiopian_calendar-error"></small>
                                                                  </div>                                                                  
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_status">Status</label>
                                                                      <select class="form-control" id="booking_time_status">
                                                                          <option value="Active">Active</option>
                                                                          <option value="Inactive">Inactive</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_time_status-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_auto_cancel_daily_minutes">Auto-Cancel (Daily, minutes)</label>
                                                                      <input type="number" min="0" step="5" class="form-control" id="booking_time_auto_cancel_daily_minutes" placeholder="0 = disabled">
                                                                      <small class="text-danger" id="booking_time_auto_cancel_daily_minutes-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_auto_cancel_past_days">Auto-Cancel Past Days</label>
                                                                      <select class="form-control" id="booking_time_auto_cancel_past_days">
                                                                          <option value="0" selected>Disabled</option>
                                                                          <option value="1">Enabled</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_time_auto_cancel_past_days-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_full_time_enabled">Full Time Option</label>
                                                                      <select class="form-control" id="booking_time_full_time_enabled">
                                                                          <option value="1" selected>Enabled</option>
                                                                          <option value="0">Disabled</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_time_full_time_enabled-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_time_format">Time Format</label>
                                                                      <select class="form-control" id="booking_time_format">
                                                                          <option value="12h" selected>12-hour</option>
                                                                          <option value="24h">24-hour</option>
                                                                          <option value="ethiopian">Ethiopian Time</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_time_format-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_show_ethiopian_time">Show Ethiopian Time</label>
                                                                      <select class="form-control" id="booking_show_ethiopian_time">
                                                                          <option value="0" selected>No (single format)</option>
                                                                          <option value="1">Yes (combined with Ethiopian)</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_show_ethiopian_time-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_show_time_period_label">Show ጠዋት / ከሰዓት Labels</label>
                                                                      <select class="form-control" id="booking_show_time_period_label">
                                                                          <option value="1" selected>Yes</option>
                                                                          <option value="0">No</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_show_time_period_label-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_category_drag_enabled">Category Drag</label>
                                                                      <select class="form-control" id="booking_category_drag_enabled">
                                                                          <option value="1" selected>Enabled</option>
                                                                          <option value="0">Disabled</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_category_drag_enabled-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_prevent_past_times_enabled">Prevent Past Times</label>
                                                                      <select class="form-control" id="booking_prevent_past_times_enabled">
                                                                          <option value="1" selected>Enabled</option>
                                                                          <option value="0">Disabled</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_prevent_past_times_enabled-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="booking_confirmation_method_required">Confirmation Method</label>
                                                                      <select class="form-control" id="booking_confirmation_method_required">
                                                                          <option value="1" selected>Required</option>
                                                                          <option value="0">Not Required</option>
                                                                      </select>
                                                                      <small class="text-danger" id="booking_confirmation_method_required-error"></small>
                                                                  </div>

                                                                  <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-0 d-flex align-items-center justify-content-between flex-wrap">
                                                                      <div class="text-muted small" id="booking_time_preview"></div>
                                                                      @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                                                                        <button type="button" class="btn btn-info" id="save_booking_time_btn">
                                                                            Save
                                                                        </button>
                                                                      @endcanany
                                                                  </div>
                                                              </div>
                                                          </div>

                                                          <div class="border rounded p-1 mt-1">
                                                              <h6 class="font-weight-bold mb-1">Ticket Settings</h6>
                                                              <p class="text-muted small mb-2">Prefix used when a therapist is assigned to a service, e.g. <strong>SP-0001</strong> for Spa, <strong>SL-0001</strong> for Salon. Each type keeps its own daily sequence.</p>
                                                              <div class="row align-items-end">
                                                                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="ticket_spa_prefix">Spa Ticket Prefix</label>
                                                                      <input type="text" maxlength="10" class="form-control text-uppercase" id="ticket_spa_prefix" placeholder="SP">
                                                                      <small class="text-danger" id="ticket_spa_prefix-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="ticket_salon_prefix">Salon Ticket Prefix</label>
                                                                      <input type="text" maxlength="10" class="form-control text-uppercase" id="ticket_salon_prefix" placeholder="SL">
                                                                      <small class="text-danger" id="ticket_salon_prefix-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 mb-1">
                                                                      <label class="font-weight-bold" for="ticket_digit_length">Ticket Digits</label>
                                                                      <input type="number" min="1" max="8" class="form-control" id="ticket_digit_length" placeholder="4">
                                                                      <small class="text-danger" id="ticket_digit_length-error"></small>
                                                                  </div>
                                                                  <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-1 d-flex align-items-center justify-content-between flex-wrap">
                                                                      <div class="text-muted small" id="ticket_setting_preview"></div>
                                                                      @canany(['SpaSetting-Add', 'SpaSetting-Edit'])
                                                                        <button type="button" class="btn btn-info" id="save_ticket_setting_btn">
                                                                            Save
                                                                        </button>
                                                                      @endcanany
                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                  </div>

                                                  <!-- ================= ROOM MANAGEMENT TAB ================= -->
                                                  <div class="tab-pane fade" id="room_management" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Room</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      <div class="card-datatable table-responsive p-1">
                                                          <table class="display mobile-dt table table-bordered table-hover dt-preload-hidden" id="spa_room_table_main">
                                                              <thead>
                                                                  <tr>
                                                                      <th>#</th>
                                                                      <th>Room Name</th>
                                                                      <th>Room Code</th>
                                                                      <th>Room Type</th>
                                                                      <th>Category</th>
                                                                      <th>Quantity</th>
                                                                      <th>Capacity</th>
                                                                      <th>Description</th>
                                                                      <th>Status</th>
                                                                      <th>Action</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody></tbody>
                                                          </table>
                                                      </div>

                                                  </div>

                                                  {{-- @can('StoreKiosk-View') --}}
                                                  <!-- ================= STORE KIOSK TAB ================= -->
                                                  <div class="tab-pane fade" id="store_kiosk" role="tabpanel">

                                                      <div class="row">
                                                          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 pb-1 section-path">
                                                              <div class="breadcrumb-path">
                                                                  <div class="crumb active"><a>Kiosk</a></div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      @can('StoreKiosk-Edit')
                                                      <div class="card mb-1">
                                                        <div class="card-header">
                                                          <span>Approval Method</span>
                                                        </div>
                                                        <div class="card-body">
                                                          <p class="text-muted small mb-1">How a store officer confirms a material issue on the kiosk. Changing this takes effect on the next approval — no need to restart any tablet.</p>
                                                          <div class="d-flex align-items-center flex-wrap" style="gap: 1.5rem;">
                                                            <div class="custom-control custom-radio">
                                                              <input type="radio" id="kiosk_approval_pin" name="kiosk_approval_method" value="pin" class="custom-control-input">
                                                              <label class="custom-control-label" for="kiosk_approval_pin">PIN — officer identifies themselves by typing a 4-6 digit PIN</label>
                                                            </div>
                                                            <div class="custom-control custom-radio">
                                                              <input type="radio" id="kiosk_approval_signature" name="kiosk_approval_method" value="signature" class="custom-control-input">
                                                              <label class="custom-control-label" for="kiosk_approval_signature">Signature — officer signs with a finger/stylus instead of entering a PIN</label>
                                                            </div>
                                                            <div class="custom-control custom-radio">
                                                              <input type="radio" id="kiosk_approval_both" name="kiosk_approval_method" value="both" class="custom-control-input">
                                                              <label class="custom-control-label" for="kiosk_approval_both">Both — officer picks PIN or Signature on the kiosk each time</label>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>
                                                      @endcan

                                                      <div class="card-datatable table-responsive p-1">
                                                        <table class="display mobile-dt table table-bordered table-hover dt-preload-hidden" id="devicesTable" style="width:100%">
                                                          <thead>
                                                            <tr>
                                                              <th>ID</th>
                                                              <th>Name</th>
                                                              <th>Location</th>
                                                              <th>Purpose</th>
                                                              <th>Status</th>
                                                              <th>Last Seen</th>
                                                              <th>Action</th>
                                                            </tr>
                                                          </thead>
                                                          <tbody></tbody>
                                                        </table>
                                                      </div>

                                                      <!-- Store Kiosk Information Modal -->
                                                      <div class="modal fade" id="store_kiosk_info_modal" tabindex="-1" role="dialog" aria-labelledby="store_kiosk_info_title" aria-hidden="true" data-backdrop="static">
                                                        <div class="modal-dialog modal-xl modal-slide-up" role="document">
                                                          <div class="modal-content">
                                                            <div class="modal-header d-flex align-items-center justify-content-between">
                                                              <h4 class="modal-title font-weight-bold mb-0" id="store_kiosk_info_title">Store Kiosk Information</h4>
                                                              <div class="d-flex align-items-center">
                                                                <span id="store_kiosk_info_status" class="font-weight-bold mb-0 mr-1"></span>
                                                                <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                                                                  <span aria-hidden="true">&times;</span>
                                                                </button>
                                                              </div>
                                                            </div>
                                                            <div class="modal-body">
                                                              <div class="row mt-0">
                                                                <div class="col-md-12">
                                                                  <div class="card mb-1">
                                                                    <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                                                                         data-toggle="collapse"
                                                                         data-target="#StoreKioskInfoDetailsCollapse"
                                                                         aria-expanded="true"
                                                                         aria-controls="StoreKioskInfoDetailsCollapse">
                                                                      <span>Basic Information</span>
                                                                      <span id="storeKioskInfoAccordionToggle" class="text-uppercase font-weight-bold tab-text">
                                                                        Collapse <i class="fas fa-minus-circle text-secondary"></i>
                                                                      </span>
                                                                    </div>
                                                                    <div id="StoreKioskInfoDetailsCollapse" class="collapse show">
                                                                      <div class="card-body">
                                                                        <div class="row mb-0">
                                                                          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12"><strong>Name:</strong> <span id="store_kiosk_info_name" class="text-secondary"></span></div>
                                                                          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12"><strong>Location:</strong> <span id="store_kiosk_info_location" class="text-secondary"></span></div>
                                                                          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12"><strong>Purpose:</strong> <span id="store_kiosk_info_purpose" class="text-secondary"></span></div>
                                                                          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12"><strong>Last Seen:</strong> <span id="store_kiosk_info_last_seen" class="text-secondary"></span></div>
                                                                          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12"><strong>Created:</strong> <span id="store_kiosk_info_created" class="text-secondary"></span></div>
                                                                        </div>
                                                                        <div class="row mb-0 mt-1">
                                                                          <div class="col-12 d-flex align-items-start flex-wrap" style="gap: .75rem;">
                                                                            <div style="min-width:260px; flex:1 1 260px;">
                                                                              <strong>Kiosk URL:</strong>
                                                                              <div class="input-group input-group-sm mt-50" style="max-width:520px;">
                                                                                <input type="text" class="form-control" id="store_kiosk_info_url" readonly>
                                                                                <div class="input-group-append">
                                                                                  <button class="btn btn-outline-info" type="button" id="store_kiosk_info_copy_url_btn"> <i class="fa-regular fa-copy"></i></button>
                                                                                </div>
                                                                              </div>
                                                                              <small class="text-muted d-block mt-50" id="store_kiosk_info_url_caption">Base address only — a working link needs a live token appended (use Regenerate Token below if the original was lost).</small>
                                                                            </div>
                                                                            <div id="store_kiosk_info_qr" style="padding:.4rem; background:#fff; border-radius:.35rem; flex:0 0 auto;"></div>
                                                                          </div>
                                                                        </div>
                                                                      </div>
                                                                    </div>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                              <div class="row mt-0">
                                                                <div class="col-md-12">
                                                                  <div class="card mb-0">
                                                                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap" style="gap:.5rem;">
                                                                      <span class="font-weight-bold">Store Officers</span>
                                                                      <span class="text-muted small">A Store PIN is what an officer enters on the kiosk to approve a request. Setting a PIN adds them as an officer; clearing it removes access.</span>
                                                                    </div>
                                                                    <div class="card-body">
                                                                      <div class="table-responsive w-100">
                                                                        <table id="officersTable" class="display table table-sm table-striped table-hover table-bordered mb-0" style="width:100%">
                                                                          <thead>
                                                                            <tr>
                                                                              <th>#</th>
                                                                              <th>Name</th>
                                                                              <th>PIN Status</th>
                                                                              <th>Action</th>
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
                                                            <div class="modal-footer d-flex justify-content-between align-items-center">
                                                              @can('StoreKiosk-Edit')
                                                              <div id="storeKioskInfoActionsDropdownGroup" class="btn-group dropup mr-1">
                                                                <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                  <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
                                                                </button>
                                                                <ul class="dropdown-menu">
                                                                  <li>
                                                                    <a href="javascript:void(0)" class="dropdown-item" id="store_kiosk_view_log_action">
                                                                      <i class="fa-solid fa-history"></i> View User Log
                                                                    </a>
                                                                  </li>
                                                                  <li><div class="dropdown-divider"></div></li>
                                                                  <li>
                                                                    <a href="javascript:void(0)" class="dropdown-item" id="store_kiosk_edit_info_action">
                                                                      <i class="fa-solid fa-pen"></i> Edit 
                                                                    </a>
                                                                  </li>
                                                                  <li><div class="dropdown-divider"></div></li>
                                                                  <li>
                                                                    <a href="javascript:void(0)" class="dropdown-item text-danger" id="store_kiosk_revoke_token_action">
                                                                      <i class="fa-solid fa-ban"></i> Revoke Token
                                                                    </a>
                                                                  </li>
                                                                  <li>
                                                                    <a href="javascript:void(0)" class="dropdown-item" id="store_kiosk_regenerate_token_action">
                                                                      <i class="fa-solid fa-arrows-rotate"></i> Regenerate Token
                                                                    </a>
                                                                  </li>
                                                                  <li>
                                                                    <a href="javascript:void(0)" class="dropdown-item" id="store_kiosk_toggle_active_action">
                                                                      <i class="fa-solid fa-power-off"></i> <span id="store_kiosk_toggle_active_label">Inactive</span>
                                                                    </a>
                                                                  </li>
                                                                </ul>
                                                              </div>
                                                              @endcan
                                                              <button type="button" class="btn btn-danger" data-dismiss="modal">
                                                                <i class="fas fa-times mr-50"></i> Close
                                                              </button>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>

                                                      <!-- Add Device Modal -->
                                                      <div class="modal fade" id="deviceModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                        <div class="modal-dialog modal-slide-up" role="document">
                                                          <div class="modal-content">
                                                            <form id="deviceForm">
                                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                              <input type="hidden" id="device_edit_id" value="">
                                                              <div class="modal-header">
                                                                <h5 class="modal-title" id="deviceModalTitle">Add Kiosk Device</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                              </div>
                                                              <div class="modal-body">
                                                                <div class="form-group">
                                                                  <label for="device_name">Device Name</label>
                                                                  <input type="text" class="form-control" id="device_name" name="name" placeholder="e.g. Store Tablet 1" required>
                                                                </div>
                                                                <div class="form-group">
                                                                  <label for="device_location">Location (optional)</label>
                                                                  <input type="text" class="form-control" id="device_location" name="location_label" placeholder="e.g. Spa Store Room">
                                                                </div>
                                                                <div class="form-group mb-0">
                                                                  <label for="device_purpose">Purpose</label>
                                                                  <select class="form-control" id="device_purpose" name="purpose" required>
                                                                    <option value="material_issue">Material Issue (Store Kiosk)</option>
                                                                    <option value="manager_monitoring">Manager Monitoring</option>
                                                                    <option value="spa_monitoring">Spa Monitoring</option>
                                                                    <option value="salon_monitoring">Salon Monitoring</option>
                                                                    <option value="consent">Consent Collection</option>
                                                                  </select>
                                                                </div>
                                                              </div>
                                                              <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary" id="deviceFormSubmitBtn">Save</button>
                                                              </div>
                                                            </form>
                                                          </div>
                                                        </div>
                                                      </div>

                                                      <!-- One-time Token Reveal Modal -->
                                                      <div class="modal fade" id="tokenRevealModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
                                                        <div class="modal-dialog modal-slide-up" role="document">
                                                          <div class="modal-content">
                                                            <div class="modal-header">
                                                              <h5 class="modal-title">Device Token</h5>
                                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                            </div>
                                                            <div class="modal-body">
                                                              <p class="text-danger font-weight-bold">This token is shown once and cannot be retrieved again.</p>
                                                              <div class="text-center mb-2">
                                                                <div id="revealed_token_qr" style="display:inline-block; padding:.6rem; background:#fff; border-radius:.5rem;"></div>
                                                                <div class="small text-muted mt-1">Scan directly on the tablet — no need to type or copy anything</div>
                                                              </div>
                                                              <p class="small text-muted mb-1">Or use the bookmark URL below — tap the icon to copy rather than retyping it, a single dropped character will make the kiosk reject the token:</p>
                                                              <div class="d-flex align-items-center mb-2">
                                                                <a href="#" target="_blank" rel="noopener" id="revealed_token_url_link" class="text-truncate mr-1" style="max-width: 90%;"></a>
                                                                <button type="button" class="btn btn-icon btn-flat-info" id="copy_url_btn" title="Copy link">
                                                                  <i class="fa-regular fa-copy"></i>
                                                                </button>
                                                              </div>
                                                              <details class="small text-muted">
                                                                <summary>Raw token (advanced)</summary>
                                                                <div class="input-group mt-1">
                                                                  <input type="text" class="form-control" id="revealed_token" readonly>
                                                                  <div class="input-group-append">
                                                                    <button class="btn btn-outline-secondary" type="button" id="copy_token_btn">Copy</button>
                                                                  </div>
                                                                </div>
                                                              </details>
                                                            </div>
                                                            <div class="modal-footer">
                                                              <button type="button" class="btn btn-info" data-dismiss="modal">Done</button>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>

                                                      <!-- Set Officer PIN Modal -->
                                                      <div class="modal fade" id="pinModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                        <div class="modal-dialog modal-slide-up" role="document">
                                                          <div class="modal-content">
                                                            <form id="pinForm">
                                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                              <input type="hidden" id="pin_employee_id">
                                                              <div class="modal-header">
                                                                <h5 class="modal-title">Set Store PIN — <span id="pin_employee_name"></span></h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                              </div>
                                                              <div class="modal-body">
                                                                <div class="form-group">
                                                                  <label for="pin_value">New PIN (4-6 digits)</label>
                                                                  <input type="password" inputmode="numeric" pattern="[0-9]*" class="form-control" id="pin_value" name="pin" minlength="4" maxlength="6" required>
                                                                </div>
                                                                <div class="form-group">
                                                                  <label for="pin_value_confirmation">Confirm PIN</label>
                                                                  <input type="password" inputmode="numeric" pattern="[0-9]*" class="form-control" id="pin_value_confirmation" name="pin_confirmation" minlength="4" maxlength="6" required>
                                                                </div>
                                                              </div>
                                                              <div class="modal-footer">
                                                                <button type="submit" class="btn btn-info">Save PIN</button>

                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                              </div>
                                                            </form>
                                                          </div>
                                                        </div>
                                                      </div>

                                                  </div>
                                                  {{-- @endcan --}}


                                                    </div>
                                                  </div>

                                                  <div class="tab-pane fade" id="fitness" role="tabpanel">
                                                  </div>

                                              </div>
                                              </div>


                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <!-- Vertical Left Tabs ends -->
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

      <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert" style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
                  <div class="toast-body">
                      <strong id="toast-massages"></strong>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x ficon" type="button" data-dismiss="toast"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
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
                    <p id="confirmationModalMessage">
                        Are you sure you want to proceed?
                    </p>
                    <div class="form-group" id="reason_box" style="display: none;">
                        <textarea name="confirm_reason" id="confirm_reason" class="form-control" placeholder="Enter Reason"></textarea>
                        <small id="confirm_reason-error" class="text-danger"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="cancelButton" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-info" id="confirmButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>
    @include('layout.universal-component')
    </section>



@endcan
@endsection
@section('scripts')

  <script src="{{ asset('customjs/qrcode.js') }}"></script>

  <script>
    (function () {
      const deviceTableUrl = @json(route('store-devices.data'));
      const deviceStoreUrl = @json(route('store-devices.store'));
      const deviceBaseUrl = '{{ url("store-devices") }}';
      const officersTableUrl = @json(route('store-devices.officers.data'));
      const csrfToken = $('meta[name="csrf-token"]').attr('content');

      let devicesTable, officersTable, initialized = false;
      let activeStoreKioskDeviceId = null;

      function loadKioskApprovalSetting() {
        $.get(deviceBaseUrl + '/settings').done(function (res) {
          $('input[name="kiosk_approval_method"][value="' + res.approval_method + '"]').prop('checked', true);
        });
      }

      $(document).on('change', 'input[name="kiosk_approval_method"]', function () {
        var method = $(this).val();

        var methodLabels = { pin: 'PIN', signature: 'Signature', both: 'Both (officer\'s choice)' };

        $.post(deviceBaseUrl + '/settings', { _token: csrfToken, approval_method: method })
          .done(function () {
            if (typeof toastr !== 'undefined') {
              toastr.success('Approval method set to ' + (methodLabels[method] || method) + '.');
            }
          })
          .fail(function (xhr) {
            alert(xhr.responseJSON?.message || 'Unable to update kiosk settings.');
            loadKioskApprovalSetting();
          });
      });

      function initStoreKioskTab() {
        if (initialized) {
          devicesTable.columns.adjust();
          return;
        }
        initialized = true;

        loadKioskApprovalSetting();

        devicesTable = $('#devicesTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: deviceTableUrl,
          order: [[0, 'desc']],
          pagingType: 'simple',
          language: {
            search: '',
            searchPlaceholder: 'Search devices'
          },
          dom:
            "<'row align-items-center'<'col-6'<'search-wrapper'f>><'col-6 d-flex justify-content-end'<'devices-toolbar'>>>" +
            "<'row'<'col-12'tr>>" +
            "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
          columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'location_label', name: 'location_label', defaultContent: '—' },
            { data: 'purpose', name: 'purpose', orderable: false, searchable: false },
            { data: 'statuses_id', name: 'statuses_id', orderable: false, searchable: false },
            { data: 'last_seen_at', name: 'last_seen_at', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
          ],
          initComplete: function () {
            @can('StoreKiosk-Add')
            $('.devices-toolbar').html(`
              <button type="button" class="btn btn-gradient-info btn-sm header-prop" id="add_store_device_btn">
                <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
              </button>
            `);

            $('#add_store_device_btn').off('click').on('click', function () {
              openAddDeviceModal();
              $('#deviceModal').modal('show');
            });
            @endcan

            $('#devicesTable').removeClass('dt-preload-hidden');
          }
        });

        $('#devicesTable tbody')
          .off('click.storeDeviceRowFocus')
          .on('click.storeDeviceRowFocus', 'tr', function (e) {
            if ($(e.target).closest('a, button, .dropdown-menu').length) return;
            highlightDataTableRow('#devicesTable', this);
          });

        initializeSearchHighlighting(devicesTable);
      }

      function initOfficersTable() {
        if (officersTable) {
          return;
        }

        officersTable = $('#officersTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: officersTableUrl,
          order: [[1, 'asc']],
          pagingType: 'simple',
          language: {
            search: '',
            searchPlaceholder: 'Search...'
          },
          dom:
            "<'row'<'col-sm-12 col-md-6'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
          columns: [
            {
              data: null,
              orderable: false,
              searchable: false,
              render: function (data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
              }
            },
            { data: 'name', name: 'name' },
            { data: 'has_pin', name: 'has_pin', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
          ]
        });

        $('#officersTable tbody')
          .off('click.storeOfficerRowFocus')
          .on('click.storeOfficerRowFocus', 'tr', function (e) {
            if ($(e.target).closest('a, button, .dropdown-menu').length) return;
            highlightDataTableRow('#officersTable', this);
          });

        initializeSearchHighlighting(officersTable);
      }

      function openStoreKioskInfoModal(id) {
        $.get(deviceBaseUrl + '/' + id).done(function (device) {
          activeStoreKioskDeviceId = device.id;

          // $('#store_kiosk_info_title').text('Store Kiosk Information — ' + device.name);
          $('#store_kiosk_info_name').text(device.name);
          $('#store_kiosk_info_location').text(device.location_label || 'N/A');
          $('#store_kiosk_info_purpose').text(device.purpose_label || device.purpose || 'N/A');
          $('#store_kiosk_info_status').html(device.is_active
            ? '<span class="badge badge-success">' + device.status_name + '</span>'
            : '<span class="badge badge-secondary">' + device.status_name + '</span>');
          $('#store_kiosk_info_last_seen').text(device.last_seen_at);
          $('#store_kiosk_info_created').text(device.created_at || 'N/A');
          const deviceKioskBaseUrl = window.location.origin + device.kiosk_path;
          $('#store_kiosk_info_url').val(deviceKioskBaseUrl);
          renderStoreKioskInfoQr(deviceKioskBaseUrl);
          $('#store_kiosk_info_url_caption').text('Base address only — a working link needs a live token appended (use Regenerate Token below if the original was lost).');
          $('#store_kiosk_toggle_active_label').text(device.is_active ? 'Set as Inactive' : 'Reactivate');

          $('#store_kiosk_info_modal').modal('show');

          // Re-reveal the device's current token (app-encrypted, not the
          // hash used for auth) so the URL/QR above becomes a real,
          // scannable link — without touching the tablet's existing token.
          $.get(deviceBaseUrl + '/' + id + '/reveal-token').done(function (res) {
            if (res.token && activeStoreKioskDeviceId === device.id) {
              const fullUrl = deviceKioskBaseUrl + '?token=' + res.token;
              $('#store_kiosk_info_url').val(fullUrl);
              renderStoreKioskInfoQr(fullUrl);
              $('#store_kiosk_info_url_caption').text('Live link — scan or copy to pair/re-pair this tablet.');
            }
          });
        }).fail(function (xhr) {
          alert(xhr.responseJSON?.message || 'Unable to load kiosk info.');
        });
      }

      $(function () {
        $('#store_kiosk_tab').on('shown.bs.tab', initStoreKioskTab);
        if ($('#store_kiosk_tab').hasClass('active')) {
          initStoreKioskTab();
        }

        $('#store_kiosk_info_modal').on('shown.bs.modal', function () {
          initOfficersTable();
          if (officersTable) {
            officersTable.ajax.reload(null, false);
            officersTable.columns.adjust();
          }
        });

        $(document).on('click', '.store-device-info-btn', function () {
          openStoreKioskInfoModal($(this).data('id'));
        });

        $('#deviceForm').on('submit', function (e) {
          e.preventDefault();

          const editId = $('#device_edit_id').val();

          if (editId) {
            $.ajax({
              url: deviceBaseUrl + '/' + editId,
              type: 'PUT',
              data: $(this).serialize()
            }).done(function (res) {
              $('#deviceModal').modal('hide');
              devicesTable.ajax.reload(null, false);
              if (activeStoreKioskDeviceId) {
                openStoreKioskInfoModal(activeStoreKioskDeviceId);
              }
            }).fail(function (xhr) {
              alert(xhr.responseJSON?.message || 'Unable to update kiosk information.');
            });
            return;
          }

          $.post(deviceStoreUrl, $(this).serialize())
            .done(function (res) {
              $('#deviceModal').modal('hide');
              devicesTable.ajax.reload();
              showRevealedToken(res.token, res.kiosk_path);
            })
            .fail(function (xhr) {
              alert(xhr.responseJSON?.message || 'Unable to create device.');
            });
        });

        function showStoreKioskConfirm(title, message, onConfirm) {
          $('#confirmationModalLabel').text(title);
          $('#confirmationModalMessage').text(message);
          $('#reason_box').hide();
          $('#confirmationModal').modal('show');

          $('#confirmButton').off('click').on('click', function () {
            $('#confirmationModal').modal('hide');
            onConfirm();
          });
        }

        $('#store_kiosk_revoke_token_action').on('click', function () {
          if (!activeStoreKioskDeviceId) {
            return;
          }
          showStoreKioskConfirm(
            'Revoke Token',
            'Revoke this device\'s token? The tablet will stop working immediately until a new token is generated.',
            function () {
              $.post(deviceBaseUrl + '/' + activeStoreKioskDeviceId + '/revoke-token', { _token: csrfToken })
                .done(function (res) {
                  alert(res.message);
                  devicesTable.ajax.reload(null, false);
                })
                .fail(function (xhr) {
                  alert(xhr.responseJSON?.message || 'Unable to revoke token.');
                });
            }
          );
        });

        $('#store_kiosk_regenerate_token_action').on('click', function () {
          if (!activeStoreKioskDeviceId) {
            return;
          }
          showStoreKioskConfirm(
            'Regenerate Token',
            'Regenerate this device\'s token? The old token will stop working immediately.',
            function () {
              $.post(deviceBaseUrl + '/' + activeStoreKioskDeviceId + '/regenerate-token', { _token: csrfToken })
                .done(function (res) {
                  devicesTable.ajax.reload(null, false);
                  $('#store_kiosk_info_modal').modal('hide');
                  showRevealedToken(res.token, res.kiosk_path);
                })
                .fail(function (xhr) {
                  alert(xhr.responseJSON?.message || 'Unable to regenerate token.');
                });
            }
          );
        });

        $('#store_kiosk_toggle_active_action').on('click', function () {
          if (!activeStoreKioskDeviceId) {
            return;
          }

          const aboutToDeactivate = $('#store_kiosk_toggle_active_label').text().trim() === 'Set as Inactive';
          const title = aboutToDeactivate ? 'Set as Inactive' : 'Reactivate Device';
          const message = aboutToDeactivate
            ? 'Set this device as inactive? The tablet will stop working until it is reactivated.'
            : 'Reactivate this device? The tablet will be able to authenticate again using its current token.';

          showStoreKioskConfirm(title, message, function () {
            $.post(deviceBaseUrl + '/' + activeStoreKioskDeviceId + '/toggle-active', { _token: csrfToken })
              .done(function (res) {
                devicesTable.ajax.reload(null, false);
                $('#store_kiosk_info_status').html(res.is_active
                  ? '<span class="badge badge-success">' + res.status_name + '</span>'
                  : '<span class="badge badge-secondary">' + res.status_name + '</span>');
                $('#store_kiosk_toggle_active_label').text(res.is_active ? 'Set as Inactive' : 'Reactivate');
              })
              .fail(function (xhr) {
                alert(xhr.responseJSON?.message || 'Unable to update device.');
              });
          });
        });

        $('#officersTable').on('click', '.store-officer-set-pin', function () {
          const id = $(this).data('id');
          const name = $(this).data('name');
          $('#pin_employee_id').val(id);
          $('#pin_employee_name').text(name);
          $('#pinForm')[0].reset();
          $('#store_kiosk_info_modal').modal('hide');
          $('#pinModal').modal('show');
        });

        $('#officersTable').on('click', '.store-officer-clear-pin', function () {
          const id = $(this).data('id');
          if (!confirm('Clear this officer\'s Store PIN?')) {
            return;
          }
          $.ajax({
            url: deviceBaseUrl + '/officers/' + id + '/pin',
            type: 'DELETE',
            data: { _token: csrfToken },
            success: function () {
              officersTable.ajax.reload(null, false);
            },
            error: function (xhr) {
              alert(xhr.responseJSON?.message || 'Unable to clear PIN.');
            }
          });
        });

        $('#pinForm').on('submit', function (e) {
          e.preventDefault();

          const id = $('#pin_employee_id').val();

          $.post(deviceBaseUrl + '/officers/' + id + '/pin', $(this).serialize())
            .done(function () {
              $('#pinModal').modal('hide');
              if (activeStoreKioskDeviceId) {
                $('#store_kiosk_info_modal').modal('show');
              }
              if (officersTable) {
                officersTable.ajax.reload(null, false);
              }
            })
            .fail(function (xhr) {
              alert(xhr.responseJSON?.message || 'Unable to save PIN.');
            });
        });

        function copyInputValue(inputEl) {
          inputEl.select();
          inputEl.setSelectionRange(0, 99999);

          if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(inputEl.value).catch(function () {
              document.execCommand('copy');
            });
          } else {
            document.execCommand('copy');
          }
        }

        function copyText(text) {
          function fallbackCopy() {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
          }

          if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).catch(fallbackCopy);
          } else {
            fallbackCopy();
          }
        }

        function flashCopied(buttonEl) {
          if (!buttonEl) return;
          const original = buttonEl.innerHTML;
          buttonEl.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
          setTimeout(function () {
            buttonEl.innerHTML = original;
          }, 1200);
        }

        $(document).on('click', '#copy_token_btn', function () {
          copyInputValue(document.getElementById('revealed_token'));
        });

        $(document).on('click', '#copy_url_btn', function () {
          copyText($('#revealed_token_url_link').attr('href'));
          flashCopied(this);
        });

        $(document).on('click', '#store_kiosk_info_copy_url_btn', function () {
          copyInputValue(document.getElementById('store_kiosk_info_url'));
          flashCopied(this);
        });

        let revealedTokenQr = null;

        function renderTokenQr(url) {
          if (typeof QRCode === 'undefined') {
            return;
          }

          if (!revealedTokenQr) {
            revealedTokenQr = new QRCode(document.getElementById('revealed_token_qr'), {
              text: url,
              width: 176,
              height: 176,
              colorDark: '#000000',
              colorLight: '#ffffff',
              correctLevel: QRCode.CorrectLevel.M
            });
          } else {
            revealedTokenQr.makeCode(url);
          }
        }

        // Same idea for the Store Kiosk Information modal's "Kiosk URL"
        // row — note this only ever encodes the base URL (no token, since
        // only the token's hash is ever stored), so it won't scan into a
        // working session on its own; it mirrors exactly what the adjacent
        // copy button copies.
        let storeKioskInfoQr = null;

        window.renderStoreKioskInfoQr = function (url) {
          if (typeof QRCode === 'undefined') {
            return;
          }

          if (!storeKioskInfoQr) {
            storeKioskInfoQr = new QRCode(document.getElementById('store_kiosk_info_qr'), {
              text: url,
              width: 96,
              height: 96,
              colorDark: '#000000',
              colorLight: '#ffffff',
              correctLevel: QRCode.CorrectLevel.M
            });
          } else {
            storeKioskInfoQr.makeCode(url);
          }
        };

        window.showRevealedToken = function (token, kioskPath) {
          const url = window.location.origin + (kioskPath || '/store-kiosk') + '?token=' + token;
          $('#revealed_token').val(token);
          $('#revealed_token_url_link').attr('href', url).text(url);
          renderTokenQr(url);
          $('#tokenRevealModal').modal('show');
        };

        window.openAddDeviceModal = function () {
          $('#deviceForm')[0].reset();
          $('#device_edit_id').val('');
          $('#deviceModalTitle').text('Add Kiosk Device');
          $('#deviceFormSubmitBtn').text('Save');
        };

        function openEditDeviceModal(device) {
          $('#deviceForm')[0].reset();
          $('#device_edit_id').val(device.id);
          $('#device_name').val(device.name);
          $('#device_location').val(device.location_label || '');
          $('#device_purpose').val(device.purpose || 'material_issue');
          $('#deviceModalTitle').text('Edit Kiosk Device');
          $('#deviceFormSubmitBtn').text('Update');
          $('#deviceModal').modal('show');
        }

        $('#store_kiosk_edit_info_action').on('click', function () {
          if (!activeStoreKioskDeviceId) {
            return;
          }

          $.get(deviceBaseUrl + '/' + activeStoreKioskDeviceId).done(function (device) {
            $('#store_kiosk_info_modal').modal('hide');
            openEditDeviceModal(device);
          }).fail(function (xhr) {
            alert(xhr.responseJSON?.message || 'Unable to load kiosk info.');
          });
        });

        $('#store_kiosk_view_log_action').on('click', function () {
          if (!activeStoreKioskDeviceId) {
            return;
          }

          $.get(deviceBaseUrl + '/' + activeStoreKioskDeviceId + '/actions').done(function (res) {
            const actions = res.actions || [];
            $('#action-log-title').html('<i class="fa-solid fa-history mr-2"></i> Store Kiosk User Log Information');
            $('#action-log-universal-modal').modal('show');

            if (!actions.length) {
              $('#universal-action-log-canvas').html(
                '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
              return;
            }

            setminilog(actions, '#universal-action-log-canvas');
          }).fail(function (xhr) {
            alert(xhr.responseJSON?.message || 'Unable to load user log.');
          });
        });

        $('#StoreKioskInfoDetailsCollapse')
          .on('show.bs.collapse', function () {
            $('#storeKioskInfoAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
          })
          .on('hide.bs.collapse', function () {
            $('#storeKioskInfoAccordionToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
          });
      });
    })();
  </script>

  <script type="text/javascript">
  const modalRange = document.getElementById('range_form');

  modalRange.addEventListener('mousedown', function (e) {
    if (e.target === modalRange) {
      modalRange.classList.add('zoom-bounce');

      setTimeout(() => {
        modalRange.classList.remove('zoom-bounce');
      }, 500);
    }
  });


      var update_ui_edit=null;
      let selectionType;
      var errorcolor = '#ffcccc';
      $(function () {
        cardSection = $('#page-block');
      });

      var j = 0;
      var i = 0;
      var m = 0;
let therapistRoleSettings = @json(($therapist_roles ?? collect())->values());
let floorSettings = @json(($floors ?? collect())->values());
let spaRoomSettings = [];
let spaRoomServiceOptions = @json(($spa_room_services ?? collect())->values());
let spaRoomCategoryOptions = @json(($spa_categories ?? collect())->values());
let spaRoomTherapistOptions = @json(($spa_room_therapists ?? collect())->values());
      let bookingTimeSetting = @json($booking_time_setting ?? null);

      function initAddConsentModalSelect2() {
        const $modal = $('#add_consent_modal');
        const $parent = $modal;
        ['#service_type', '#question_language', '#question_status'].forEach(function(sel) {
          const $el = $(sel);
          if (!$el.length) return;
          if ($el.hasClass('select2-hidden-accessible')) {
            $el.select2('destroy');
          }
          $el.select2({
            width: '100%',
            dropdownParent: $parent
          });
        });
      }

          toastr.options = {
            closeButton: false,
            progressBar: true,
            positionClass: "toast-top-center",
            timeOut: "2200",
            extendedTimeOut: "1000",
            preventDuplicates: true,
            newestOnTop: true
          };
        // Type has to be picked before Scope (Service/Category) becomes
        // usable — narrows the target list the same way Services itself
        // now captures type, instead of picking from every service/
        // category regardless of spa/salon/gym/clinic.
        $('#consent_service_type_select').on('change', function() {
            const hasType = !!$(this).val();
            $('#select_service, #select_category').prop('disabled', !hasType);
            $('#consent_service_type_error').text('');

            // Changing Type invalidates whatever was already picked below —
            // reset Scope and the target select rather than leaving a
            // choice on the screen that no longer matches the new Type.
            $('input[name="selection_type"]').prop('checked', false);
            selectionType = null;
            $('#service_type').empty().append('<option value="" disabled selected>Select type first</option>').prop('disabled', true);
            initAddConsentModalSelect2();
        });

        $('input[name="selection_type"]').on('change', function() {
            selectionType = $(this).val();
            updateServiceTypeOptions(selectionType);
            $('#selection_type_error').text('');
            if ($('.text-danger:empty').length === $('.text-danger').length) {
                $('#statusdisplay').removeClass('error').text('');
            }
        });
            initAddConsentModalSelect2();

        // Populate service_type based on radio button selection, scoped to
        // the chosen Type (spa/salon/gym/clinic) — see services_list_spa()/
        // catagory_list_spa() for how that's filtered server-side.
        function updateServiceTypeOptions(selectionType) {
            const consentType = $('#consent_service_type_select').val();

            if (!consentType) {
                $('#consent_service_type_error').text('Select a type first.');
                return;
            }

            let url = selectionType === 'service' ? '/services_list_spa' : '/category_list_spa';
            $.ajax({
                url: url,
                type: 'GET',
                data: { type: consentType },
                success: function(data) {
                    $('#service_type').empty().append('<option selected disabled value="">Select One</option>').prop('disabled', false);
                    let items = selectionType === 'service' ? data.services : data.categories;
                    items.forEach(function(item) {
                        let value = selectionType === 'service' ? item.id : item.id;
                        let name = selectionType === 'service' ? item.name : item.Name;
                        $('#service_type').append(`<option value="${value}">${name}</option>`);
                    });
                    initAddConsentModalSelect2();
                    $('#service_type_error').text('');
                    if ($('.text-danger:empty').length === $('.text-danger').length) {
                        $('#statusdisplay').removeClass('error').text('');
                    }
                },
                error: function() {
                    $('#service_type_error').text('Failed to load options.');
                }
            });
        }

        function updateServiceTypeOptions_edit(selectionType, selectedValue = null, disable = false) {
            const consentType = $('#consent_service_type_select').val();
            let url = selectionType === 'service' ? '/services_list_spa' : '/category_list_spa';

            $.ajax({
                url: url,
                type: 'GET',
                data: { type: consentType },
                success: function(data) {
                    $('#service_type').empty().append('<option selected disabled value="">Select One</option>').prop('disabled', false);

                    let items = selectionType === 'service' ? data.services : data.categories;
                    items.forEach(function(item) {
                        let value = item.id;
                        let name = selectionType === 'service' ? item.name : item.Name;
                        $('#service_type').append(`<option value="${value}">${name}</option>`);
                    });

                    initAddConsentModalSelect2();

                    // ✅ Set the value *after* options are ready
                    if (selectedValue) {
                        $('#service_type')
                            .val(selectedValue)
                            .prop('disabled', disable)
                            .trigger('change');
                    }

                    $('#service_type_error').text('');
                    if ($('.text-danger:empty').length === $('.text-danger').length) {
                        $('#statusdisplay').removeClass('error').text('');
                    }
                },
                error: function() {
                    $('#service_type_error').text('Failed to load options.');
                }
            });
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
      // Helper function to unblock UI
      function unblockUI(element) {
          element.unblock();
      }

      function getStatusBadgeClass(status) {
        const normalized = (status || '').toString().trim().toLowerCase();

        if (normalized.startsWith('void')) return 'status-badge status-void';

        switch (normalized) {
          case 'active':
          case 'approved':
          case 'created':
          case 'added':
            return 'status-badge status-active';
          case 'confirmed':
            return 'status-badge status-confirmed';
          case 'submitted':
            return 'status-badge status-submitted';
          case 'pending':
          case 'waiting':
          case 'in progress':
            return 'status-badge status-pending';
          case 'verified':
            return 'status-badge status-verified';
          case 'inactive':
          case 'rejected':
            return 'status-badge status-inactive';
          case 'return':
            return 'status-badge status-return';
          case 'cancelled':
          case 'canceled':
            return 'status-badge status-cancelled';
          case 'expired':
            return 'status-badge status-expired';
          case 'draft':
          case 'edited':
          default:
            return 'status-badge status-draft';
        }
      }

      function setStatusBadge(target, status) {
        const safeStatus = status || 'N/A';
        const normalized = (safeStatus || '').toString().trim().toLowerCase();
        let textClass = 'text-secondary';

        if (normalized.startsWith('void') || normalized === 'inactive' || normalized === 'rejected') {
          textClass = 'text-danger';
        } else if (normalized === 'active' || normalized === 'approved' || normalized === 'created' || normalized === 'added' || normalized === 'confirmed' || normalized === 'submitted' || normalized === 'verified') {
          textClass = 'text-success';
        } else if (normalized === 'pending' || normalized === 'waiting' || normalized === 'in progress' || normalized === 'expired') {
          textClass = 'text-warning';
        }

        const $target = $(target);
        $target.removeClass('status-badge status-active status-inactive status-pending status-draft status-void status-confirmed status-submitted status-verified status-return status-cancelled status-expired text-success text-danger text-warning text-secondary text-primary text-muted font-weight-bold fw-bold badge badge-success badge-danger badge-warning badge-secondary badge-primary');

        if (target === '#client_info_status' || target === '#range_info_status' || target === '#commission_month_info_status') {
          $target.addClass(`${textClass} font-weight-bold`).text(safeStatus);
          return;
        }

        $target
          .addClass(getStatusBadgeClass(safeStatus))
          .text(safeStatus);
      }
$(document).ready(function() {
$('#booking_use_ethiopian_calendar').select2();
// Keep DataTables header/body aligned on tab switch and media/viewport changes
const adjustVisibleDataTables = () => {
  if (!$.fn.dataTable) return;
  $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
};

$('a[data-toggle="tab"], a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
  adjustVisibleDataTables();
});

let dtResizeTimer = null;
$(window).on('resize orientationchange', function () {
  clearTimeout(dtResizeTimer);
  dtResizeTimer = setTimeout(() => {
    adjustVisibleDataTables();
  }, 120);
});


        
var range_main_tabel = $('#range_table_main').DataTable({
    destroy: true,
    processing: false,
    serverSide: true,
    order: [[1, 'desc']],
    pagingType: 'simple',
    lengthChange: true,
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
    searchHighlight: true,
    search: { smart: false, regex: false },
  dom:
    "<'row align-items-center'<'col-6'<'search-wrapper'f>><'col-6 d-flex justify-content-end'<'range-toolbar'>>>" +
    "<'row'<'col-12'tr>>" +
    "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
    language: {
        search: '',
        searchPlaceholder: 'Search Range',
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        paginate: {
            next: "Next",
            previous: "Previous"
        }
    },
    ajax: {
        url: '/range_list',
        type: 'GET',
        beforeSend: function () {
            cardSection.block({
                message:
                    '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white"></div></div>',
                css: { backgroundColor: 'transparent', color: '#fff', border: '0' },
                overlayCSS: { opacity: 0.5 }
            });
        },
        complete: function () {
            cardSection.block({ message: '', timeout: 1 });
        }
    },
    columns: [
        { data: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'range_name' },
        { data: 'range_count', searchable: true },
        {
            data: 'status',
            className: "text-center",
            render: function (data) {
                const statusText = data || 'N/A';
                return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
            }
        },
        {
            data: null,
            orderable: false,
            searchable: false,
            className: 'text-center',
            width: '100px',
            render: function (data, type, row) {
                return `
                    <a href="javascript:void(0)" class="info_range" data-id="${row.id}">
                        <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                    </a>`;
            }
        }
    ],
    initComplete: function () {
        const api = this.api();
        api.columns.adjust();
        requestAnimationFrame(function () {
            $('#range_table_main').removeClass('dt-preload-hidden');
        });

        // Add button
        @can('SpaSetting-Add')
        $('.range-toolbar').html(`
            <button
                type="button"
                class="btn btn-gradient-info btn-smheader-prop addRanges"
                data-bs-toggle="modal"
                data-bs-target="#range_form">
                <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
            </button>
        `);
        @else
        $('.range-toolbar').empty();
        @endcan

        $('.addRanges').off('click').on('click', function () {
            $('#range_form').removeClass('right-slide');
            $('#status').select2({ minimumResultsForSearch: -1 });
            j = 0;
            $('#range_name').val('');
            $('#description_range').val('');
            $('#status').val('Active');
            $('#range_table_spa tbody').empty();
            $('#range_id').val('');
            $('#is_edit_range').val('0');
            $('#status_range').val('9');

            $('#banktitle').html('Add Range');

            $('#savebutton_range').text('Save');
            $('#savebutton_range').prop('disabled', false);
            $('#name-error').html('');
            $('#description-error').html('');
            $('#status-error').html('');
            $('#range_form').modal('show');
        });

        // Attach row button click using event delegation
        $('#range_table_main tbody').on('click', '.info_range', function (e) {
            e.stopPropagation(); // prevent row click if any
            highlightDataTableRow('#range_table_main', $(this).closest('tr'));

            // Fetch row data
            var rowData = range_main_tabel.row($(this).closest('tr')).data();
            var escapedTitle = rowData.range_name ? rowData.range_name.replace(/"/g, '&quot;') : '';
            var escapedStatus = rowData.status ? rowData.status.replace(/"/g, '&quot;') : '';

            // Call your info function
            range_info(rowData.id, escapedTitle, escapedStatus, rowData.description, rowData.status_id);
        });
    },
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

                }
});

range_main_tabel.one('draw.dt', function () {
    range_main_tabel.columns.adjust();
    $('#range_table_main').removeClass('dt-preload-hidden');
});

function getDataTableParentRow($tr) {
    return $tr.hasClass('child') ? $tr.prev('tr') : $tr;
}

function highlightDataTableRow(tableSelector, rowNode) {
    const $row = getDataTableParentRow($(rowNode));
    if (!$row.length) return;
    $(`${tableSelector} tbody tr`).removeClass('selected table-active');
    $row.addClass('selected');
}

function initializeSearchHighlighting(table) {
    if (!$.fn.highlight) {
        $.fn.highlight = function(searchText) {
            const escapedSearch = String(searchText || '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            if (!escapedSearch) return this;
            const regex = new RegExp(escapedSearch, 'gi');

            return this.each(function() {
                const element = $(this);
                const text = element.text();
                element.html(text.replace(regex, function(match) {
                    return `<span class="highlight">${match}</span>`;
                }));
            });
        };

        $.fn.unhighlight = function() {
            return this.find('span.highlight').each(function() {
                $(this).replaceWith($(this).text());
            }).end();
        };
    }

    const highlightMatches = function() {
        const searchTerm = table.search();
        table.$('td, th').unhighlight();

        if (String(searchTerm || '').trim() !== '') {
            table.$('td').highlight(searchTerm);
        }
    };

    table
        .off('search.dt.searchHighlight draw.dt.searchHighlight page.dt.searchHighlight')
        .on('search.dt.searchHighlight draw.dt.searchHighlight page.dt.searchHighlight', highlightMatches);

    highlightMatches();
}

let commissionMonthServerSettings = {
  option_visible: true,
  use_custom: false
};
let commissionMonthRecords = [];
const ethiopianCommissionMonths = [
  { english: 'Meskerem', amharic: 'መስከረም' },
  { english: 'Tikimt', amharic: 'ጥቅምት' },
  { english: 'Hidar', amharic: 'ህዳር' },
  { english: 'Tahsas', amharic: 'ታህሳስ' },
  { english: 'Tir', amharic: 'ጥር' },
  { english: 'Yekatit', amharic: 'የካቲት' },
  { english: 'Megabit', amharic: 'መጋቢት' },
  { english: 'Miazia', amharic: 'ሚያዝያ' },
  { english: 'Ginbot', amharic: 'ግንቦት' },
  { english: 'Sene', amharic: 'ሰኔ' },
  { english: 'Hamle', amharic: 'ሐምሌ' },
  { english: 'Nehase', amharic: 'ነሐሴ' },
  { english: 'Pagume', amharic: 'ጳጉሜ' }
];

function escapeCommissionMonthHtml(value) {
  return $('<div>').text(value == null ? '' : value).html();
}

function getCommissionMonthSettings() {
  return Array.isArray(commissionMonthRecords) ? commissionMonthRecords : [];
}

function setCommissionMonthSettings(settings) {
  commissionMonthRecords = Array.isArray(settings) ? settings : [];
}

function loadCommissionMonthSettings(callback = null) {
  $.ajax({
    url: '/commission-month/list',
    type: 'GET',
    beforeSend: function() {
      blockUI(cardSection, 'Loading commission month settings Please Wait...');
    },
    success: function(response) {
      setCommissionMonthSettings(response.records || []);
      if (typeof callback === 'function') {
        callback(response.records || []);
      }
    },
    error: function(xhr) {
      toastr.error(xhr.responseJSON?.message || 'Failed to load commission month settings', 'Error');
    },
    complete: function() {
      unblockUI(cardSection);
    }
  });
}

function formatCommissionMonthLogTime(date = new Date()) {
  return new Intl.DateTimeFormat('en-US', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: 'numeric',
    minute: '2-digit',
    second: '2-digit',
    hour12: true
  }).format(date);
}

function populateCommissionYearDropdown(selectedYear = '') {
  const $yearSelect = $('#commission_ethiopian_year');
  if (!$yearSelect.length) return;

  const existingYears = getCommissionMonthSettings()
    .map(function(item) {
      return parseInt(item.year, 10);
    })
    .filter(function(year) {
      return !Number.isNaN(year);
    });

  const todayEth = gregorianToEthiopianForCommissionMonth(new Date());
  const currentYear = parseInt(todayEth.year, 10) || 2018;
  const selectedYearNumber = parseInt(selectedYear, 10);
  const minYear = Math.min(currentYear - 5, selectedYearNumber || currentYear, ...(existingYears.length ? existingYears : [currentYear]));
  const maxYear = Math.max(currentYear + 5, selectedYearNumber || currentYear, ...(existingYears.length ? existingYears : [currentYear]));

  let options = '<option value="">Select Ethiopian Year</option>';
  for (let year = maxYear; year >= minYear; year--) {
    options += `<option value="${year}">${year}</option>`;
  }

  $yearSelect.html(options);
  $yearSelect.val(selectedYear ? selectedYear.toString() : '');
}

function createCommissionMonthLogEntry(action, status, reason, user = 'System') {
  return {
    action: action,
    status: status,
    reason: reason || '',
    user: user,
    time: formatCommissionMonthLogTime()
  };
}

let reopenCommissionMonthInfoOnClose = false;
let reopenCommissionMonthInfoRecordId = null;
let reopenTherapistRoleInfoOnClose = false;
let reopenTherapistRoleInfoRecordId = null;
let reopenFloorInfoOnClose = false;
let reopenFloorInfoRecordId = null;

function isCommissionMonthOptionVisible() {
  return !!commissionMonthServerSettings.option_visible;
}

function isCommissionMonthOverrideEnabled() {
  return isCommissionMonthOptionVisible() && !!commissionMonthServerSettings.use_custom;
}

function syncCommissionMonthSettingsControls() {
  $('#override_custom_commission_month_view').prop('checked', isCommissionMonthOverrideEnabled());
}

function initCommissionMonthVisibilitySetting() {
  syncCommissionMonthSettingsControls();

  $.get('/commission-month/settings')
    .done(function(response) {
      if (response && response.success && response.settings) {
        commissionMonthServerSettings = response.settings;
        syncCommissionMonthSettingsControls();
      }
    });

  $('#override_custom_commission_month_view')
    .off('change.commissionMonthOverride')
    .on('change.commissionMonthOverride', function() {
      saveCommissionMonthServerSettings(this.checked);
    });
}

function saveCommissionMonthServerSettings(useCustom) {
  $.ajax({
    url: '/commission-month/settings',
    type: 'POST',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      option_visible: 1,
      use_custom: useCustom ? 1 : 0
    },
    success: function(response) {
      if (response && response.success && response.settings) {
        commissionMonthServerSettings = response.settings;
        syncCommissionMonthSettingsControls();
        toastr.success('Commission month settings updated', 'Success');
      }
    },
    error: function(xhr) {
      syncCommissionMonthSettingsControls();
      toastr.error(xhr.responseJSON?.message || 'Failed to save commission month settings', 'Error');
    }
  });
}

function getCommissionMonthLength(year, month) {
  if (month === 13) {
    return ((year + 1) % 4 === 0) ? 6 : 5;
  }

  return 30;
}

function addDaysToEthiopianDate(year, month, day, offset) {
  let nextYear = year;
  let nextMonth = month;
  let nextDay = day + offset;

  while (nextDay < 1) {
    nextMonth--;
    if (nextMonth < 1) {
      nextMonth = 13;
      nextYear--;
    }
    nextDay += getCommissionMonthLength(nextYear, nextMonth);
  }

  while (nextDay > getCommissionMonthLength(nextYear, nextMonth)) {
    nextDay -= getCommissionMonthLength(nextYear, nextMonth);
    nextMonth++;
    if (nextMonth > 13) {
      nextMonth = 1;
      nextYear++;
    }
  }

  return {
    year: nextYear,
    month: nextMonth,
    day: nextDay
  };
}

function buildSeededCommissionMonths(year) {
  return ethiopianCommissionMonths.map(function(monthInfo, index) {
    const monthNumber = index + 1;
    const startDate = addDaysToEthiopianDate(year, monthNumber, 1, -5);
    const endDate = addDaysToEthiopianDate(year, monthNumber, getCommissionMonthLength(year, monthNumber), -5);
    const startDateValue = formatCommissionMonthEthDate(startDate.year, startDate.month, startDate.day);
    const endDateValue = formatCommissionMonthEthDate(endDate.year, endDate.month, endDate.day);

    return {
      monthNumber: monthNumber,
      monthName: monthInfo.english,
      monthNameAmharic: monthInfo.amharic,
      startDate: startDateValue,
      endDate: endDateValue,
      startDateGregorian: getCommissionMonthGregorianFromEthValue(startDateValue),
      endDateGregorian: getCommissionMonthGregorianFromEthValue(endDateValue),
      status: 'Active'
    };
  });
}

function seedCommissionMonthSettings() {
  const settings = getCommissionMonthSettings();
  const existingYears = settings.map(function(item) {
    return item.year.toString();
  });
  const seededYears = [];

  for (let year = 2018; year <= 2022; year++) {
    if (existingYears.includes(year.toString())) continue;

    settings.push({
      id: `seed-${year}`,
      year: year.toString(),
      status: 'Active',
      description: 'Seeded commission month periods with five-day offset',
      months: buildSeededCommissionMonths(year),
      logs: [
        createCommissionMonthLogEntry(
          'Seeded Commission Month',
          'Created',
          'Seeded commission month periods with five-day offset'
        )
      ]
    });
    seededYears.push(year);
  }

  if (seededYears.length) {
    setCommissionMonthSettings(settings);
  }
}

function getDefaultCommissionMonths(months) {
  const monthMap = {};
  (months || []).forEach(function(month) {
    monthMap[month.monthNumber] = month;
  });

  return ethiopianCommissionMonths.map(function(monthInfo, index) {
    const monthNumber = index + 1;
    const savedMonth = monthMap[monthNumber] || {};
    return {
      monthNumber: monthNumber,
      monthName: monthInfo.english,
      monthNameAmharic: savedMonth.monthNameAmharic || monthInfo.amharic,
      startDate: savedMonth.startDate || '',
      endDate: savedMonth.endDate || '',
      startDateGregorian: savedMonth.startDateGregorian || getCommissionMonthGregorianFromEthValue(savedMonth.startDate || ''),
      endDateGregorian: savedMonth.endDateGregorian || getCommissionMonthGregorianFromEthValue(savedMonth.endDate || ''),
      status: savedMonth.status || 'Active'
    };
  });
}

function commissionMonthNameInline(month) {
  return `
    <span class="commission-month-name-inline">
      <span class="month-name-en">${escapeCommissionMonthHtml(month.monthName)}</span>
      <span class="month-name-am"> / ${escapeCommissionMonthHtml(month.monthNameAmharic || '')}</span>
    </span>
  `;
}

const commissionMonthGregorianMonths = [
  'January',
  'February',
  'March',
  'April',
  'May',
  'June',
  'July',
  'August',
  'September',
  'October',
  'November',
  'December'
];

let commissionMonthPickerState = {
  activeInput: null,
  viewYear: 2017,
  viewMonth: 1,
  selectedDay: 1
};

function ethiopianYearLength(year) {
  return ((year + 1) % 4 === 0) ? 366 : 365;
}

function ethiopianToGregorianForCommissionMonth(ey, em, ed) {
  let daysSinceEpoch = 0;
  const startYear = 1964;

  if (ey >= startYear) {
    for (let year = startYear; year < ey; year++) {
      daysSinceEpoch += ethiopianYearLength(year);
    }
  } else {
    for (let year = ey; year < startYear; year++) {
      daysSinceEpoch -= ethiopianYearLength(year);
    }
  }

  daysSinceEpoch += ((em - 1) * 30) + (ed - 1);

  const date = new Date(1971, 8, 12);
  date.setDate(date.getDate() + daysSinceEpoch);

  return {
    year: date.getFullYear(),
    month: date.getMonth() + 1,
    day: date.getDate()
  };
}

function gregorianToEthiopianForCommissionMonth(date) {
  const anchor = new Date(1971, 8, 12);
  const current = new Date(date.getFullYear(), date.getMonth(), date.getDate());
  let remainingDays = Math.floor((current - anchor) / 86400000);
  let year = 1964;

  if (remainingDays >= 0) {
    while (remainingDays >= ethiopianYearLength(year)) {
      remainingDays -= ethiopianYearLength(year);
      year++;
    }
  } else {
    while (remainingDays < 0) {
      year--;
      remainingDays += ethiopianYearLength(year);
    }
  }

  const month = Math.floor(remainingDays / 30) + 1;
  const day = (remainingDays % 30) + 1;

  return {
    year: year,
    month: month,
    day: day
  };
}

function getCommissionMonthTodayEthiopian() {
  return gregorianToEthiopianForCommissionMonth(new Date());
}

function parseCommissionMonthEthDate(value) {
  if (!value) return null;

  const parts = value.split('/').map(function(part) {
    return parseInt(part, 10);
  });

  if (parts.length !== 3 || parts.some(function(part) { return isNaN(part); })) return null;

  return {
    day: parts[0],
    month: parts[1],
    year: parts[2]
  };
}

function formatCommissionMonthEthDate(year, month, day) {
  return `${String(day).padStart(2, '0')}/${String(month).padStart(2, '0')}/${year}`;
}

function formatCommissionMonthGregorianDate(gregorianDate) {
  return `${gregorianDate.year}-${String(gregorianDate.month).padStart(2, '0')}-${String(gregorianDate.day).padStart(2, '0')}`;
}

function getCommissionMonthGregorianFromEthValue(value) {
  const parsedDate = parseCommissionMonthEthDate(value);
  if (!parsedDate || !isValidEthiopianDateInput(value)) return '';

  return formatCommissionMonthGregorianDate(
    ethiopianToGregorianForCommissionMonth(parsedDate.year, parsedDate.month, parsedDate.day)
  );
}

function ensureCommissionMonthEthPicker() {
  let picker = document.getElementById('commission-month-eth-picker');
  if (picker) return picker;

  picker = document.createElement('div');
  picker.id = 'commission-month-eth-picker';
  picker.className = 'commission-month-eth-picker';
  picker.innerHTML = `
    <div class="commission-month-eth-header">
      <button type="button" class="commission-month-picker-year-prev" title="Previous Year">&#171;</button>
      <div class="commission-month-eth-label" id="commission-month-eth-label-year"></div>
      <button type="button" class="commission-month-picker-year-next" title="Next Year">&#187;</button>
    </div>
    <div class="commission-month-eth-header">
      <button type="button" class="commission-month-picker-month-prev" title="Previous Month">&#10094;</button>
      <div class="commission-month-eth-label" id="commission-month-eth-label-month"></div>
      <button type="button" class="commission-month-picker-month-next" title="Next Month">&#10095;</button>
    </div>
    <div class="commission-month-eth-weekdays">
      <div>Sun</div>
      <div>Mon</div>
      <div>Tue</div>
      <div>Wed</div>
      <div>Thu</div>
      <div>Fri</div>
      <div>Sat</div>
    </div>
    <div class="commission-month-eth-grid" id="commission-month-eth-grid"></div>
    <div class="commission-month-eth-footer">
      <div class="commission-month-picker-selected">
        <div id="commission-month-picker-eth-selected" style="font-weight:600;color:#333"></div>
        <div id="commission-month-picker-greg-selected" class="text-muted small"></div>
      </div>
      <button type="button" class="commission-month-picker-today">Today (ዛሬ)</button>
    </div>
  `;

  document.body.appendChild(picker);

  picker.querySelector('.commission-month-picker-year-prev').addEventListener('click', function(e) {
    e.stopPropagation();
    moveCommissionMonthPickerYear(-1);
  });
  picker.querySelector('.commission-month-picker-year-next').addEventListener('click', function(e) {
    e.stopPropagation();
    moveCommissionMonthPickerYear(1);
  });
  picker.querySelector('.commission-month-picker-month-prev').addEventListener('click', function(e) {
    e.stopPropagation();
    moveCommissionMonthPickerMonth(-1);
  });
  picker.querySelector('.commission-month-picker-month-next').addEventListener('click', function(e) {
    e.stopPropagation();
    moveCommissionMonthPickerMonth(1);
  });
  picker.querySelector('.commission-month-picker-today').addEventListener('click', function(e) {
    e.stopPropagation();
    setCommissionMonthPickerToday();
  });

  return picker;
}

function updateCommissionMonthPickerSelected() {
  const gregorianDate = ethiopianToGregorianForCommissionMonth(
    commissionMonthPickerState.viewYear,
    commissionMonthPickerState.viewMonth,
    commissionMonthPickerState.selectedDay
  );
  const ethEl = document.getElementById('commission-month-picker-eth-selected');
  const gregEl = document.getElementById('commission-month-picker-greg-selected');

  if (ethEl) {
    ethEl.innerText = formatCommissionMonthEthDate(
      commissionMonthPickerState.viewYear,
      commissionMonthPickerState.viewMonth,
      commissionMonthPickerState.selectedDay
    );
  }

  if (gregEl) {
    gregEl.innerText = `(${String(gregorianDate.day).padStart(2, '0')}/${String(gregorianDate.month).padStart(2, '0')}/${gregorianDate.year})`;
  }
}

function positionCommissionMonthEthPicker() {
  const picker = ensureCommissionMonthEthPicker();
  const input = commissionMonthPickerState.activeInput;
  if (!picker || !input) return;

  const rect = input.getBoundingClientRect();
  const pickerWidth = 340;
  const left = Math.min(rect.left + window.scrollX, window.scrollX + document.documentElement.clientWidth - pickerWidth - 12);

  picker.style.position = 'absolute';
  picker.style.top = (rect.bottom + window.scrollY + 4) + 'px';
  picker.style.left = Math.max(12, left) + 'px';
}

function renderCommissionMonthEthPicker() {
  const picker = ensureCommissionMonthEthPicker();
  const grid = document.getElementById('commission-month-eth-grid');
  const labelYear = document.getElementById('commission-month-eth-label-year');
  const labelMonth = document.getElementById('commission-month-eth-label-month');
  if (!grid || !labelYear || !labelMonth) return;

  grid.innerHTML = '';

  const viewYear = commissionMonthPickerState.viewYear;
  const viewMonth = commissionMonthPickerState.viewMonth;
  const selectedDay = commissionMonthPickerState.selectedDay;
  const today = getCommissionMonthTodayEthiopian();
  const gregorianFirst = ethiopianToGregorianForCommissionMonth(viewYear, viewMonth, 1);
  const gregorianFirstDate = new Date(gregorianFirst.year, gregorianFirst.month - 1, gregorianFirst.day);
  const gregorianMonthName = gregorianFirstDate.toLocaleString('en-US', { month: 'long' });
  const monthInfo = ethiopianCommissionMonths[viewMonth - 1];
  const totalDays = viewMonth === 13 ? (((viewYear + 1) % 4 === 0) ? 6 : 5) : 30;
  const startWeekday = gregorianFirstDate.getDay();

  labelYear.innerText = `${viewYear} — ${gregorianFirst.year}`;
  labelMonth.innerText = `${monthInfo ? monthInfo.amharic : ''} — ${gregorianMonthName}`;

  for (let index = 0; index < startWeekday; index++) {
    const empty = document.createElement('div');
    empty.className = 'commission-month-eth-day empty';
    grid.appendChild(empty);
  }

  for (let day = 1; day <= totalDays; day++) {
    const cell = document.createElement('div');
    const gregorianDate = ethiopianToGregorianForCommissionMonth(viewYear, viewMonth, day);
    cell.className = 'commission-month-eth-day';
    cell.innerHTML = `
      <div class="commission-month-eth-day-main">${day}</div>
      <div class="commission-month-greg-day-small">${gregorianDate.day}</div>
    `;

    if (viewYear === today.year && viewMonth === today.month && day === today.day) {
      cell.classList.add('is-today');
    }

    if (day === selectedDay) {
      cell.classList.add('is-selected');
    }

    cell.addEventListener('click', function(e) {
      e.stopPropagation();
      selectCommissionMonthEthDate(viewYear, viewMonth, day);
    });

    grid.appendChild(cell);
  }

  picker.style.display = 'block';
  updateCommissionMonthPickerSelected();
}

function openCommissionMonthEthPicker(input) {
  const picker = ensureCommissionMonthEthPicker();
  const parsedDate = parseCommissionMonthEthDate(input.value);
  const fallbackDate = getCommissionMonthTodayEthiopian();
  const date = parsedDate || fallbackDate;

  commissionMonthPickerState.activeInput = input;
  commissionMonthPickerState.viewYear = date.year;
  commissionMonthPickerState.viewMonth = date.month;
  commissionMonthPickerState.selectedDay = date.day;

  positionCommissionMonthEthPicker();
  picker.style.display = 'block';
  renderCommissionMonthEthPicker();
}

function closeCommissionMonthEthPicker() {
  const picker = document.getElementById('commission-month-eth-picker');
  if (picker) {
    picker.style.display = 'none';
  }
  commissionMonthPickerState.activeInput = null;
}

function selectCommissionMonthEthDate(year, month, day) {
  const input = commissionMonthPickerState.activeInput;
  if (!input) return;

  const gregorianDate = ethiopianToGregorianForCommissionMonth(year, month, day);
  input.value = formatCommissionMonthEthDate(year, month, day);
  input.dataset.gregorianDate = formatCommissionMonthGregorianDate(gregorianDate);
  commissionMonthPickerState.selectedDay = day;
  updateCommissionMonthPickerSelected();
  closeCommissionMonthEthPicker();
}

function moveCommissionMonthPickerMonth(step) {
  commissionMonthPickerState.viewMonth += step;

  if (commissionMonthPickerState.viewMonth > 13) {
    commissionMonthPickerState.viewMonth = 1;
    commissionMonthPickerState.viewYear++;
  }

  if (commissionMonthPickerState.viewMonth < 1) {
    commissionMonthPickerState.viewMonth = 13;
    commissionMonthPickerState.viewYear--;
  }

  const maxDay = commissionMonthPickerState.viewMonth === 13 ? (((commissionMonthPickerState.viewYear + 1) % 4 === 0) ? 6 : 5) : 30;
  commissionMonthPickerState.selectedDay = Math.min(commissionMonthPickerState.selectedDay, maxDay);
  renderCommissionMonthEthPicker();
  positionCommissionMonthEthPicker();
}

function moveCommissionMonthPickerYear(step) {
  commissionMonthPickerState.viewYear += step;
  const maxDay = commissionMonthPickerState.viewMonth === 13 ? (((commissionMonthPickerState.viewYear + 1) % 4 === 0) ? 6 : 5) : 30;
  commissionMonthPickerState.selectedDay = Math.min(commissionMonthPickerState.selectedDay, maxDay);
  renderCommissionMonthEthPicker();
  positionCommissionMonthEthPicker();
}

function setCommissionMonthPickerToday() {
  const today = getCommissionMonthTodayEthiopian();
  commissionMonthPickerState.viewYear = today.year;
  commissionMonthPickerState.viewMonth = today.month;
  commissionMonthPickerState.selectedDay = today.day;
  selectCommissionMonthEthDate(today.year, today.month, today.day);
}

function getCommissionMonthPeriod(months, type) {
  const normalizedMonths = getDefaultCommissionMonths(months);
  const configuredMonths = normalizedMonths.filter(function(month) {
    return month.startDate || month.endDate;
  });

  if (!configuredMonths.length) return 'N/A';

  if (type === 'start') {
    return configuredMonths[0].startDate || 'N/A';
  }

  return configuredMonths[configuredMonths.length - 1].endDate || 'N/A';
}

function isValidEthiopianDateInput(value) {
  if (!value) return true;

  const match = value.match(/^(\d{1,2})\/(\d{1,2})\/(\d{3,4})$/);
  if (!match) return false;

  const day = parseInt(match[1], 10);
  const month = parseInt(match[2], 10);
  const year = parseInt(match[3], 10);

  if (!year) return false;
  if (month < 1 || month > 13) return false;
  if (month === 13) return day >= 1 && day <= (((year + 1) % 4 === 0) ? 6 : 5);

  return day >= 1 && day <= 30;
}

function commissionMonthChildHtml(rowData) {
  const months = getDefaultCommissionMonths(rowData.months);
  const rows = months.map(function(month) {
    return `
      <tr>
        <td>${month.monthNumber}</td>
        <td>${commissionMonthNameInline(month)}</td>
        <td>${escapeCommissionMonthHtml(month.startDate || 'N/A')}</td>
        <td>${escapeCommissionMonthHtml(month.endDate || 'N/A')}</td>
        <td><span class="${getStatusBadgeClass(month.status)}">${escapeCommissionMonthHtml(month.status)}</span></td>
      </tr>
    `;
  }).join('');

  return `
    <div class="commission-month-child-wrap">
      <div class="table-responsive">
        <table class="table table-sm table-bordered table-hover commission-month-child-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Month</th>
              <th>Start Date (EC)</th>
              <th>End Date (EC)</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
        </table>
      </div>
    </div>
  `;
}

function openCommissionMonthInfoModal(record) {
  if (!record) return;

  blockUI(cardSection, 'Opening commission month information Please Wait...');

  try {
    const months = getDefaultCommissionMonths(record.months);
    window.commissionMonthInfoActions = record.logs || [];
    $('#commission_month_info_id').val(record.id);
    $('#commission_month_info_year').text(record.year || 'N/A');
    $('#commission_month_info_year_body').text(record.year || 'N/A');
    $('#commission_month_info_count').text(months.length);
    $('#commission_month_info_start').text(getCommissionMonthPeriod(months, 'start'));
    $('#commission_month_info_end').text(getCommissionMonthPeriod(months, 'end'));
    $('#commission_month_info_description').text(record.description || 'N/A');
    setStatusBadge('#commission_month_info_status', record.status || 'Active');

    const rows = months.map(function(month) {
      return [
        month.monthNumber,
        commissionMonthNameInline(month),
        escapeCommissionMonthHtml(month.startDate || 'N/A'),
        escapeCommissionMonthHtml(month.endDate || 'N/A'),
        escapeCommissionMonthHtml(month.startDateGregorian || 'N/A'),
        escapeCommissionMonthHtml(month.endDateGregorian || 'N/A'),
        `<span class="${getStatusBadgeClass(month.status)}">${escapeCommissionMonthHtml(month.status)}</span>`
      ];
    });

    if ($.fn.DataTable.isDataTable('#commissionMonthInfoDetailsTable')) {
      $('#commissionMonthInfoDetailsTable').DataTable().clear().destroy();
    }

    const detailsTable = $('#commissionMonthInfoDetailsTable').DataTable({
      data: rows,
      destroy: true,
      processing: false,
      serverSide: false,
      paging: false,
      searching: false,
      info: false,
      ordering: false,
      scrollX: true,
      autoWidth: false,
      columns: [
        { title: '#' },
        { title: 'Month' },
        { title: 'Start Date (EC)' },
        { title: 'End Date (EC)' },
        { title: 'Start Date (GC)' },
        { title: 'End Date (GC)' },
        { title: 'Status', className: 'text-center' }
      ]
    });

    $('#commission_month_info').modal('show');
    setTimeout(function() {
      detailsTable.columns.adjust();
      unblockUI(cardSection);
    }, 150);
  } catch (error) {
    unblockUI(cardSection);
    throw error;
  }
}

let commissionMonthInfoBackgroundScrollTop = 0;

$('#commission_month_info')
  .off('show.bs.modal.commissionMonthScrollLock hidden.bs.modal.commissionMonthScrollLock')
  .on('show.bs.modal.commissionMonthScrollLock', function() {
    commissionMonthInfoBackgroundScrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
    $('body')
      .addClass('modal-open')
      .css({
        position: 'fixed',
        top: `-${commissionMonthInfoBackgroundScrollTop}px`,
        left: '0',
        right: '0',
        width: '100%',
        overflow: 'hidden'
      });
  })
  .on('hidden.bs.modal.commissionMonthScrollLock', function() {
    $('body').css({
      position: '',
      top: '',
      left: '',
      right: '',
      width: '',
      overflow: ''
    });
    window.scrollTo(0, commissionMonthInfoBackgroundScrollTop);
  });

function buildCommissionMonthRows(months) {
  const normalizedMonths = getDefaultCommissionMonths(months);
  const rows = normalizedMonths.map(function(month) {
    return `
      <tr data-month-number="${month.monthNumber}">
        <td>${month.monthNumber}</td>
        <td>
          ${commissionMonthNameInline(month)}
        </td>
        <td>
          <input type="text" class="form-control commission-month-date-input commission-month-start-date" placeholder="DD/MM/YYYY" value="${escapeCommissionMonthHtml(month.startDate)}" readonly>
        </td>
        <td>
          <input type="text" class="form-control commission-month-date-input commission-month-end-date" placeholder="DD/MM/YYYY" value="${escapeCommissionMonthHtml(month.endDate)}" readonly>
        </td>
        <td>
          <select class="form-control form-select commission-month-row-status">
            <option value="Active" ${month.status === 'Active' ? 'selected' : ''}>Active</option>
            <option value="Inactive" ${month.status === 'Inactive' ? 'selected' : ''}>Inactive</option>
          </select>
        </td>
      </tr>
    `;
  }).join('');

  $('#commission_month_months_body').html(rows);
}

function openCommissionMonthModal(record) {
  blockUI(cardSection, record ? 'Opening commission month edit Please Wait...' : 'Opening commission month form Please Wait...');
  $('#commission_month_id').val(record ? record.id : '');
  populateCommissionYearDropdown(record ? record.year : '');
  $('#commission_ethiopian_year').val(record ? record.year : '');
  $('#commission_month_status').val(record ? record.status : 'Active');
  $('#commission_month_description').val(record ? (record.description || '') : '');
  $('#commission_ethiopian_year-error').text('');
  $('#commission_month_title').text(record ? 'Edit Commission Month' : 'Add Commission Month');
  $('#save_commission_month_btn').text(record ? 'Update' : 'Save');
  buildCommissionMonthRows(record ? record.months : []);
  $('#commission_month_form').modal('show');
  setTimeout(function() {
    unblockUI(cardSection);
  }, 150);
}

function initCommissionMonthTable() {
  const table = $('#commission_month_table_main').DataTable({
    destroy: true,
    processing: false,
    serverSide: false,
    data: getCommissionMonthSettings(),
    order: [[1, 'desc']],
    pagingType: 'simple',
    lengthChange: true,
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
    dom:
      "<'row align-items-center'<'col-6'<'search-wrapper'f>><'col-6 d-flex justify-content-end'<'commission-month-toolbar'>>>" +
      "<'row'<'col-12'tr>>" +
      "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
    language: {
      search: '',
      searchPlaceholder: 'Search Commission Month',
      emptyTable: 'No Commission Month found',
      info: 'Showing _START_ to _END_ of _TOTAL_ entries',
      infoEmpty: 'Showing 0 to 0 of 0 entries',
      paginate: {
        next: 'Next',
        previous: 'Previous'
      }
    },
    columns: [
      {
        data: null,
        orderable: false,
        searchable: false,
        render: function(data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        }
      },
      { data: 'year' },
      {
        data: 'months',
        className: 'text-center',
        render: function(data) {
          return getDefaultCommissionMonths(data).length;
        }
      },
      {
        data: 'months',
        render: function(data) {
          return escapeCommissionMonthHtml(getCommissionMonthPeriod(data, 'start'));
        }
      },
      {
        data: 'months',
        render: function(data) {
          return escapeCommissionMonthHtml(getCommissionMonthPeriod(data, 'end'));
        }
      },
      {
        data: 'status',
        className: 'text-center',
        render: function(data) {
          const statusText = data || 'Active';
          return `<span class="${getStatusBadgeClass(statusText)}">${escapeCommissionMonthHtml(statusText)}</span>`;
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center',
        width: '100px',
        render: function(data, type, row) {
          return `
            <a href="javascript:void(0)" class="info_commission_month" data-id="${row.id}" title="View Commission Month">
              <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
            </a>
          `;
        }
      }
    ],
    initComplete: function() {
      @can('SpaSetting-Add')
      $('.commission-month-toolbar').html(`
        <button type="button" class="btn btn-gradient-info btn-sm header-prop" id="add_commission_month_btn">
          <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
        </button>
      `);
      @else
      $('.commission-month-toolbar').empty();
      @endcan

      $('#add_commission_month_btn').off('click').on('click', function() {
        openCommissionMonthModal(null);
      });

      requestAnimationFrame(function() {
        $('#commission_month_table_main').removeClass('dt-preload-hidden');
      });
    },
    drawCallback: function() {
      this.api().columns().every(function() {
        const header = $(this.header()).text().trim();
        $(this.nodes()).each(function() {
          $(this).attr('data-title', header);
        });
      });
    }
  });

  initializeSearchHighlighting(table);

  $('#commission_month_table_main tbody')
    .off('click.commissionMonthRowFocus')
    .on('click.commissionMonthRowFocus', 'tr', function(e) {
      if ($(e.target).closest('a, button, .dropdown-menu').length) return;
      highlightDataTableRow('#commission_month_table_main', this);
    })
    .off('click.commissionMonthInfo')
    .on('click.commissionMonthInfo', '.info_commission_month', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id').toString();
      const record = getCommissionMonthSettings().find(function(item) {
        return item.id.toString() === id;
      });
      highlightDataTableRow('#commission_month_table_main', $(this).closest('tr'));
      if (record) {
        openCommissionMonthInfoModal(record);
      }
    });

  return table;
}

function getTherapistRoleSettings() {
  return Array.isArray(therapistRoleSettings) ? therapistRoleSettings : [];
}

function loadTherapistRoleSettings(callback) {
  $.ajax({
    url: '/spa-settings/therapist-roles',
    type: 'GET',
    success: function(response) {
      therapistRoleSettings = response.roles || [];
      if (typeof callback === 'function') callback();
    },
    error: function() {
      toastr.error('Failed to load therapist role settings', 'Error');
    }
  });
}

function openTherapistRoleModal(record) {
  $('#therapist_role_id').val(record ? record.id : '');
  $('#therapist_role_name').val(record ? (record.name || '') : '');
  $('#therapist_role_sort_order').val(record ? (record.sort_order ?? '') : '');
  $('#therapist_role_status').val(record ? (record.status || 'Active') : 'Active');
  $('#therapist_role_name-error').text('');
  $('#therapist_role_sort_order-error').text('');
  $('#therapist_role_title').text(record ? 'Edit Therapist Role' : 'Add Therapist Role');
  $('#save_therapist_role_btn').text(record ? 'Update' : 'Save');
  $('#therapist_role_form').modal('show');
}

function openTherapistRoleInfoModal(record) {
  if (!record) return;

  blockUI(cardSection, 'Opening therapist role information Please Wait...');

  try {
    window.therapistRoleInfoActions = record.logs || [];
    $('#therapist_role_info_id').val(record.id || '');
    $('#therapist_role_info_name').text(record.name || 'N/A');
    $('#therapist_role_info_order').text((record.sort_order ?? 0));
    const statusText = record.status || 'Active';
    const $status = $('#therapist_role_info_status');
    $('#therapist_role_info_status_body').text(statusText);
    $status
      .removeClass('text-success text-danger text-warning text-secondary text-primary text-info text-muted')
      .text(statusText);

    const normalizedStatus = statusText.toString().trim().toLowerCase();
    if (normalizedStatus === 'active') {
      $status.addClass('text-success');
    } else if (normalizedStatus === 'inactive') {
      $status.addClass('text-danger');
    } else if (normalizedStatus === 'pending') {
      $status.addClass('text-warning');
    } else {
      $status.addClass('text-secondary');
    }
    $('#therapist_role_info').modal('show');
  } finally {
    setTimeout(function() {
      unblockUI(cardSection);
    }, 120);
  }
}

function initTherapistRoleTable() {
  const table = $('#therapist_role_table_main').DataTable({
    destroy: true,
    processing: false,
    serverSide: false,
    data: getTherapistRoleSettings(),
    order: [[2, 'asc'], [1, 'asc']],
    pagingType: 'simple',
    lengthChange: true,
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
    dom:
      "<'row align-items-center'<'col-6'<'search-wrapper'f>><'col-6 d-flex justify-content-end'<'therapist-role-toolbar'>>>" +
      "<'row'<'col-12'tr>>" +
      "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
    language: {
      search: '',
      searchPlaceholder: 'Search Therapist Role',
      emptyTable: 'No Therapist Role found',
      info: 'Showing _START_ to _END_ of _TOTAL_ entries',
      infoEmpty: 'Showing 0 to 0 of 0 entries',
      paginate: {
        next: 'Next',
        previous: 'Previous'
      }
    },
    columns: [
      {
        data: null,
        orderable: false,
        searchable: false,
        render: function(data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        }
      },
      { data: 'name' },
      {
        data: 'sort_order',
        className: 'text-center',
        render: function(data) {
          return data ?? 0;
        }
      },
      {
        data: 'status',
        className: 'text-center',
        render: function(data) {
          const statusText = data || 'Active';
          return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center',
        width: '100px',
        render: function(data, type, row) {
          return `
            <a href="javascript:void(0)" class="info_therapist_role" data-id="${row.id}" title="View Therapist Role">
              <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
            </a>
          `;
        }
      }
    ],
    initComplete: function() {
      @can('SpaSetting-Add')
      $('.therapist-role-toolbar').html(`
        <button type="button" class="btn btn-gradient-info btn-sm header-prop" id="add_therapist_role_btn">
          <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
        </button>
      `);
      @else
      $('.therapist-role-toolbar').empty();
      @endcan

      $('#add_therapist_role_btn').off('click').on('click', function() {
        openTherapistRoleModal(null);
      });

      requestAnimationFrame(function() {
        $('#therapist_role_table_main').removeClass('dt-preload-hidden');
      });
    },
    drawCallback: function() {
      this.api().columns().every(function() {
        const header = $(this.header()).text().trim();
        $(this.nodes()).each(function() {
          $(this).attr('data-title', header);
        });
      });
    }
  });

  $('#therapist_role_table_main tbody')
    .off('click.therapistRoleInfo')
    .on('click.therapistRoleInfo', '.info_therapist_role', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id').toString();
      const record = getTherapistRoleSettings().find(function(item) {
        return item.id.toString() === id;
      });
      highlightDataTableRow('#therapist_role_table_main', $(this).closest('tr'));
      if (record) {
        openTherapistRoleInfoModal(record);
      }
    });

  return table;
}

function getFloorSettings() {
  return Array.isArray(floorSettings) ? floorSettings : [];
}

function loadFloorSettings(callback) {
  $.ajax({
    url: '/spa-settings/floors',
    type: 'GET',
    success: function(response) {
      floorSettings = response.floors || [];
      if (typeof callback === 'function') callback();
    },
    error: function() {
      toastr.error('Failed to load floor settings', 'Error');
    }
  });
}

function openFloorModal(record) {
  $('#floor_id').val(record ? record.id : '');
  $('#floor_name').val(record ? (record.name || '') : '');
  $('#floor_sort_order').val(record ? (record.sort_order ?? '') : '');
  $('#floor_status').val(record ? (record.status || 'Active') : 'Active');
  $('#floor_name-error').text('');
  $('#floor_sort_order-error').text('');
  $('#floor_title').text(record ? 'Edit Floor' : 'Add Floor');
  $('#save_floor_btn').text(record ? 'Update' : 'Save');
  $('#floor_form').modal('show');
}

function openFloorInfoModal(record) {
  if (!record) return;

  blockUI(cardSection, 'Opening floor information Please Wait...');

  try {
    window.floorInfoActions = record.logs || [];
    $('#floor_info_id').val(record.id || '');
    $('#floor_info_name').text(record.name || 'N/A');
    $('#floor_info_order').text((record.sort_order ?? 0));
    const statusText = record.status || 'Active';
    const $status = $('#floor_info_status');
    $('#floor_info_status_body').text(statusText);
    $status
      .removeClass('text-success text-danger text-warning text-secondary text-primary text-info text-muted')
      .text(statusText);

    const normalizedStatus = statusText.toString().trim().toLowerCase();
    if (normalizedStatus === 'active') {
      $status.addClass('text-success');
    } else if (normalizedStatus === 'inactive') {
      $status.addClass('text-danger');
    } else if (normalizedStatus === 'pending') {
      $status.addClass('text-warning');
    } else {
      $status.addClass('text-secondary');
    }
    $('#floor_info').modal('show');
  } finally {
    setTimeout(function() {
      unblockUI(cardSection);
    }, 120);
  }
}

function initFloorTable() {
  const table = $('#floor_table_main').DataTable({
    destroy: true,
    processing: false,
    serverSide: false,
    data: getFloorSettings(),
    order: [[2, 'asc'], [1, 'asc']],
    pagingType: 'simple',
    lengthChange: true,
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
    dom:
      "<'row align-items-center'<'col-6'<'search-wrapper'f>><'col-6 d-flex justify-content-end'<'floor-toolbar'>>>" +
      "<'row'<'col-12'tr>>" +
      "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
    language: {
      search: '',
      searchPlaceholder: 'Search Floor',
      emptyTable: 'No Floor found',
      info: 'Showing _START_ to _END_ of _TOTAL_ entries',
      infoEmpty: 'Showing 0 to 0 of 0 entries',
      paginate: {
        next: 'Next',
        previous: 'Previous'
      }
    },
    columns: [
      {
        data: null,
        orderable: false,
        searchable: false,
        render: function(data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        }
      },
      { data: 'name' },
      {
        data: 'sort_order',
        className: 'text-center',
        render: function(data) {
          return data ?? 0;
        }
      },
      {
        data: 'status',
        className: 'text-center',
        render: function(data) {
          const statusText = data || 'Active';
          return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center',
        width: '100px',
        render: function(data, type, row) {
          return `
            <a href="javascript:void(0)" class="info_floor" data-id="${row.id}" title="View Floor">
              <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
            </a>
          `;
        }
      }
    ],
    initComplete: function() {
      @can('SpaSetting-Add')
      $('.floor-toolbar').html(`
        <button type="button" class="btn btn-gradient-info btn-sm header-prop" id="add_floor_btn">
          <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
        </button>
      `);
      @else
      $('.floor-toolbar').empty();
      @endcan

      $('#add_floor_btn').off('click').on('click', function() {
        openFloorModal(null);
      });

      requestAnimationFrame(function() {
        $('#floor_table_main').removeClass('dt-preload-hidden');
      });
    },
    drawCallback: function() {
      this.api().columns().every(function() {
        const header = $(this.header()).text().trim();
        $(this.nodes()).each(function() {
          $(this).attr('data-title', header);
        });
      });
    }
  });

  $('#floor_table_main tbody')
    .off('click.floorInfo')
    .on('click.floorInfo', '.info_floor', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id').toString();
      const record = getFloorSettings().find(function(item) {
        return item.id.toString() === id;
      });
      highlightDataTableRow('#floor_table_main', $(this).closest('tr'));
      if (record) {
        openFloorInfoModal(record);
      }
    });

  return table;
}

initCommissionMonthVisibilitySetting();
let commissionMonthTable = initCommissionMonthTable();
loadCommissionMonthSettings(function() {
  refreshCommissionMonthTable();
});
let therapistRoleTable = initTherapistRoleTable();
loadTherapistRoleSettings(function() {
  refreshTherapistRoleTable();
});
let floorTable = initFloorTable();
loadFloorSettings(function() {
  refreshFloorTable();
});
loadSpaRooms(function() {
  initSpaRoomTable();
});

function refreshCommissionMonthTable() {
  const data = getCommissionMonthSettings();
  commissionMonthTable.clear().rows.add(data).draw(false);
  commissionMonthTable.columns.adjust();
}

function refreshTherapistRoleTable() {
  const data = getTherapistRoleSettings();
  therapistRoleTable.clear().rows.add(data).draw(false);
  therapistRoleTable.columns.adjust();
}

function refreshFloorTable() {
  const data = getFloorSettings();
  floorTable.clear().rows.add(data).draw(false);
  floorTable.columns.adjust();
}

function normalizeBookingTimeValue(value) {
  return (value || '').toString().slice(0, 5);
}

// The Start/End Time fields store Gregorian time internally, but when the
// "Ethiopian Time" format is selected they are entered/displayed as the
// Ethiopian-equivalent time (same 6-hour shift used everywhere else, just
// expressed across the full 24-hour range instead of collapsed to 1-12) so
// admins can type the value they actually mean, e.g. Ethiopian "2:00" for a
// business day that opens at Gregorian 8:00 AM.
function gregorianToEthiopianRawTime(hhmm) {
  const value = normalizeBookingTimeValue(hhmm);
  if (!value) return '';
  const [h, m] = value.split(':').map(Number);
  const ethHour = ((h - 6) + 24) % 24;
  return String(ethHour).padStart(2, '0') + ':' + String(m).padStart(2, '0');
}

function ethiopianRawToGregorianTime(hhmm) {
  const value = normalizeBookingTimeValue(hhmm);
  if (!value) return '';
  const [h, m] = value.split(':').map(Number);
  const gregHour = (h + 6) % 24;
  return String(gregHour).padStart(2, '0') + ':' + String(m).padStart(2, '0');
}

function bookingCalendarSettingToSelectValue(value) {
  const normalized = (value ?? true).toString().toLowerCase();
  return ['0', 'false', 'gregorian', 'gregorian calendar'].includes(normalized) ? '0' : '1';
}

function clearBookingTimeErrors() {
  $('#booking_time_start-error').text('');
  $('#booking_time_end-error').text('');
  $('#booking_time_segment-error').text('');
  $('#booking_time_status-error').text('');
  $('#booking_use_ethiopian_calendar-error').text('');
  $('#booking_time_auto_cancel_daily_minutes-error').text('');
  $('#booking_time_auto_cancel_past_days-error').text('');
  $('#booking_time_full_time_enabled-error').text('');
  $('#booking_time_format-error').text('');
  $('#booking_show_ethiopian_time-error').text('');
  $('#booking_show_time_period_label-error').text('');
  $('#booking_category_drag_enabled-error').text('');
  $('#booking_prevent_past_times_enabled-error').text('');
  $('#booking_confirmation_method_required-error').text('');
}

function updateBookingTimePreview() {
  const start = $('#booking_time_start').val();
  const end = $('#booking_time_end').val();
  const segment = $('#booking_time_segment').val();
  const calendarName = $('#booking_use_ethiopian_calendar').val() === '0' ? 'Gregorian' : 'Ethiopian';

  if (!start || !end || !segment) {
    $('#booking_time_preview').text('');
    return;
  }

  $('#booking_time_preview').text(`Booking calendar: ${start} to ${end}, ${segment}-minute segments, ${calendarName} date picker`);
}

// "Show Ethiopian Time" appends Ethiopian time alongside the primary
// format — meaningless once "Ethiopian Time" is itself the primary format.
function toggleBookingEthiopianAddonAvailability() {
  const isEthiopianPrimary = $('#booking_time_format').val() === 'ethiopian';

  $('#booking_show_ethiopian_time')
    .prop('disabled', isEthiopianPrimary)
    .closest('.col-xl-2')
    .css('opacity', isEthiopianPrimary ? 0.5 : 1);

  $('#booking_time_start_label').text(isEthiopianPrimary ? 'Start Time (Ethiopian)' : 'Start Time');
  $('#booking_time_end_label').text(isEthiopianPrimary ? 'End Time (Ethiopian)' : 'End Time');
}

function updateTicketSettingPreview() {
  const spaPrefix = ($('#ticket_spa_prefix').val() || 'SP').toUpperCase();
  const salonPrefix = ($('#ticket_salon_prefix').val() || 'SL').toUpperCase();
  const digitLength = parseInt($('#ticket_digit_length').val(), 10) || 4;
  const sample = '1'.padStart(digitLength, '0');
  $('#ticket_setting_preview').text(`Example: Spa ticket ${spaPrefix}-${sample}, Salon ticket ${salonPrefix}-${sample}`);
}

function setTicketSetting(setting) {
  setting = setting || { spa_prefix: 'SP', salon_prefix: 'SL', digit_length: 4 };
  $('#ticket_spa_prefix').val(setting.spa_prefix || 'SP');
  $('#ticket_salon_prefix').val(setting.salon_prefix || 'SL');
  $('#ticket_digit_length').val(setting.digit_length || 4);
  updateTicketSettingPreview();
}

function loadTicketSetting() {
  $.ajax({
    url: '/spa-settings/ticket-settings',
    type: 'GET',
    success: function(response) {
      setTicketSetting(response.setting);
    },
    error: function(xhr) {
      toastr.error(xhr.responseJSON?.message || 'Failed to load ticket setting', 'Error');
    }
  });
}

function saveTicketSetting() {
  $('#ticket_spa_prefix-error, #ticket_salon_prefix-error, #ticket_digit_length-error').text('');

  $('#save_ticket_setting_btn').prop('disabled', true).text('Saving...');

  $.ajax({
    url: '/spa-settings/ticket-settings',
    type: 'POST',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val(),
      spa_prefix: $('#ticket_spa_prefix').val(),
      salon_prefix: $('#ticket_salon_prefix').val(),
      digit_length: $('#ticket_digit_length').val()
    },
    success: function(response) {
      setTicketSetting(response.setting);
      toastr.success(response.message || 'Ticket setting updated', 'Success');
    },
    error: function(xhr) {
      const errors = xhr.responseJSON?.errors || {};
      if (errors.spa_prefix) $('#ticket_spa_prefix-error').text(errors.spa_prefix[0]);
      if (errors.salon_prefix) $('#ticket_salon_prefix-error').text(errors.salon_prefix[0]);
      if (errors.digit_length) $('#ticket_digit_length-error').text(errors.digit_length[0]);
      toastr.error(xhr.responseJSON?.message || 'Failed to save ticket setting', 'Error');
    },
    complete: function() {
      $('#save_ticket_setting_btn').prop('disabled', false).text('Save');
    }
  });
}

$('#ticket_spa_prefix, #ticket_salon_prefix, #ticket_digit_length').on('input', updateTicketSettingPreview);
$('#save_ticket_setting_btn').on('click', saveTicketSetting);

// Shop-wide operating hours — dateFormat stays plain 24h "HH:mm" (the
// underlying value, matching what the native <input type="time"> this
// replaces already stored and what the backend validates), but shown as
// 12h with AM/PM via altInput, same convention booking.blade.php's own
// flatpickr time fields use (initBookingServiceTimeFlatpickr) — time_24hr:
// false also switches the popup's own hour/minute spinner to 12h + AM/PM
// toggle, not just the text field. Deliberately NOT using appendTo:
// document.body — confirmed elsewhere on this exact page that body itself
// has a layout issue (the admin theme's content wrapper clips anything
// appended straight to it), which is why select2 dropdowns on this page
// avoid body too. Leaving appendTo unset uses flatpickr's own default of
// appending next to the input instead.
['#booking_time_start', '#booking_time_end'].forEach(function (selector) {
  $(selector).flatpickr({
    enableTime: true,
    noCalendar: true,
    time_24hr: false,
    dateFormat: 'H:i',
    altInput: true,
    altFormat: 'h:i K',
    altInputClass: 'form-control',
    minuteIncrement: 1
  });
});

function setBookingTimeSetting(setting) {
  bookingTimeSetting = setting || {
    start_time: '08:00:00',
    end_time: '20:00:00',
    segment_minutes: 30,
    service_gap_minutes: 30,
    require_punch_in_therapist: true,
    use_ethiopian_calendar: true,
    auto_cancel_daily_minutes: null,
    auto_cancel_past_days_enabled: false,
    full_time_enabled: true,
    time_format: '12h',
    show_ethiopian_time: false,
    show_time_period_label: true,
    category_drag_enabled: true,
    prevent_past_times_enabled: true,
    confirmation_method_required: true,
    status: 'Active'
  };

  const segmentValue = String(parseInt(bookingTimeSetting.segment_minutes, 10) || 30);
  const serviceGapValue = String(parseInt(bookingTimeSetting.service_gap_minutes, 10) || 30);

  const isEthiopianTimeFormat = bookingTimeSetting.time_format === 'ethiopian';
  // Raw .val() doesn't sync flatpickr's own internal state (selectedDates) —
  // same reason booking.blade.php's own flatpickr fields go through
  // fp.setDate() instead. false = don't fire change (this is a
  // programmatic load, not a user edit).
  const startFp = $('#booking_time_start')[0] && $('#booking_time_start')[0]._flatpickr;
  const endFp = $('#booking_time_end')[0] && $('#booking_time_end')[0]._flatpickr;
  const startValue = isEthiopianTimeFormat
    ? gregorianToEthiopianRawTime(bookingTimeSetting.start_time)
    : normalizeBookingTimeValue(bookingTimeSetting.start_time);
  const endValue = isEthiopianTimeFormat
    ? gregorianToEthiopianRawTime(bookingTimeSetting.end_time)
    : normalizeBookingTimeValue(bookingTimeSetting.end_time);

  if (startFp) { startFp.setDate(startValue, false); } else { $('#booking_time_start').val(startValue); }
  if (endFp) { endFp.setDate(endValue, false); } else { $('#booking_time_end').val(endValue); }
  $('#booking_time_segment')
    .find('option')
    .prop('selected', false)
    .filter('[value="' + segmentValue + '"]')
    .prop('selected', true);
  $('#booking_time_segment').val(segmentValue).trigger('change.select2');
  // Separate from Segment above — Segment slices the booking table's own
  // time columns, this is the minimum gap enforced between two services
  // for the same therapist (assignTherapistToBookingService()).
  $('#booking_service_gap').val(serviceGapValue);
  $('#booking_require_punch_in_therapist')
    .val((bookingTimeSetting.require_punch_in_therapist ?? true) ? '1' : '0')
    .trigger('change.select2');
  $('#booking_use_ethiopian_calendar')
    .val(bookingCalendarSettingToSelectValue(bookingTimeSetting.use_ethiopian_calendar))
    .trigger('change.select2')
    .trigger('change');
  $('#booking_time_status').val(bookingTimeSetting.status || 'Active');
  $('#booking_time_auto_cancel_daily_minutes').val(bookingTimeSetting.auto_cancel_daily_minutes ?? '');
  $('#booking_time_auto_cancel_past_days')
    .val(bookingTimeSetting.auto_cancel_past_days_enabled ? '1' : '0')
    .trigger('change.select2');
  $('#booking_time_full_time_enabled')
    .val((bookingTimeSetting.full_time_enabled ?? true) ? '1' : '0')
    .trigger('change.select2');
  $('#booking_time_format')
    .val(['24h', 'ethiopian'].includes(bookingTimeSetting.time_format) ? bookingTimeSetting.time_format : '12h')
    .trigger('change.select2');
  $('#booking_show_ethiopian_time')
    .val((bookingTimeSetting.show_ethiopian_time ?? false) ? '1' : '0')
    .trigger('change.select2');
  toggleBookingEthiopianAddonAvailability();
  $('#booking_show_time_period_label')
    .val((bookingTimeSetting.show_time_period_label ?? true) ? '1' : '0')
    .trigger('change.select2');
  $('#booking_category_drag_enabled')
    .val((bookingTimeSetting.category_drag_enabled ?? true) ? '1' : '0')
    .trigger('change.select2');
  $('#booking_prevent_past_times_enabled')
    .val((bookingTimeSetting.prevent_past_times_enabled ?? true) ? '1' : '0')
    .trigger('change.select2');
  $('#booking_confirmation_method_required')
    .val((bookingTimeSetting.confirmation_method_required ?? true) ? '1' : '0')
    .trigger('change.select2');
  updateBookingTimePreview();
}

function loadBookingTimeSetting() {
  $.ajax({
    url: '/spa-settings/booking-time',
    type: 'GET',
    success: function(response) {
      setBookingTimeSetting(response.setting);
    },
    error: function(xhr) {
      toastr.error(xhr.responseJSON?.message || 'Failed to load booking time setting', 'Error');
    }
  });
}

function saveBookingTimeSetting() {
  clearBookingTimeErrors();

  $('#save_booking_time_btn').prop('disabled', true).text('Saving...');

  $.ajax({
    url: '/spa-settings/booking-time',
    type: 'POST',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val(),
      start_time: $('#booking_time_format').val() === 'ethiopian'
        ? ethiopianRawToGregorianTime($('#booking_time_start').val())
        : $('#booking_time_start').val(),
      end_time: $('#booking_time_format').val() === 'ethiopian'
        ? ethiopianRawToGregorianTime($('#booking_time_end').val())
        : $('#booking_time_end').val(),
      segment_minutes: $('#booking_time_segment').val(),
      service_gap_minutes: $('#booking_service_gap').val(),
      require_punch_in_therapist: $('#booking_require_punch_in_therapist').val(),
      use_ethiopian_calendar: $('#booking_use_ethiopian_calendar').val(),
      auto_cancel_daily_minutes: $('#booking_time_auto_cancel_daily_minutes').val(),
      auto_cancel_past_days_enabled: $('#booking_time_auto_cancel_past_days').val(),
      full_time_enabled: $('#booking_time_full_time_enabled').val(),
      time_format: $('#booking_time_format').val(),
      show_ethiopian_time: $('#booking_show_ethiopian_time').val(),
      show_time_period_label: $('#booking_show_time_period_label').val(),
      category_drag_enabled: $('#booking_category_drag_enabled').val(),
      prevent_past_times_enabled: $('#booking_prevent_past_times_enabled').val(),
      confirmation_method_required: $('#booking_confirmation_method_required').val(),
      status: $('#booking_time_status').val()
    },
    success: function(response) {
      setBookingTimeSetting(response.setting);
      toastr.success(response.message || 'Booking time setting updated', 'Success');
    },
    error: function(xhr) {
      const errors = xhr.responseJSON?.errors || {};

      if (errors.start_time) $('#booking_time_start-error').text(errors.start_time[0]);
      if (errors.end_time) $('#booking_time_end-error').text(errors.end_time[0]);
      if (errors.segment_minutes) $('#booking_time_segment-error').text(errors.segment_minutes[0]);
      if (errors.service_gap_minutes) $('#booking_service_gap-error').text(errors.service_gap_minutes[0]);
      if (errors.require_punch_in_therapist) $('#booking_require_punch_in_therapist-error').text(errors.require_punch_in_therapist[0]);
      if (errors.use_ethiopian_calendar) $('#booking_use_ethiopian_calendar-error').text(errors.use_ethiopian_calendar[0]);
      if (errors.auto_cancel_daily_minutes) $('#booking_time_auto_cancel_daily_minutes-error').text(errors.auto_cancel_daily_minutes[0]);
      if (errors.auto_cancel_past_days_enabled) $('#booking_time_auto_cancel_past_days-error').text(errors.auto_cancel_past_days_enabled[0]);
      if (errors.full_time_enabled) $('#booking_time_full_time_enabled-error').text(errors.full_time_enabled[0]);
      if (errors.time_format) $('#booking_time_format-error').text(errors.time_format[0]);
      if (errors.show_ethiopian_time) $('#booking_show_ethiopian_time-error').text(errors.show_ethiopian_time[0]);
      if (errors.show_time_period_label) $('#booking_show_time_period_label-error').text(errors.show_time_period_label[0]);
      if (errors.category_drag_enabled) $('#booking_category_drag_enabled-error').text(errors.category_drag_enabled[0]);
      if (errors.prevent_past_times_enabled) $('#booking_prevent_past_times_enabled-error').text(errors.prevent_past_times_enabled[0]);
      if (errors.confirmation_method_required) $('#booking_confirmation_method_required-error').text(errors.confirmation_method_required[0]);
      if (errors.status) $('#booking_time_status-error').text(errors.status[0]);

      toastr.error(xhr.responseJSON?.message || 'Failed to save booking time setting', 'Error');
    },
    complete: function() {
      $('#save_booking_time_btn').prop('disabled', false).text('Save');
    }
  });
}

setBookingTimeSetting(bookingTimeSetting);
loadBookingTimeSetting();
loadTicketSetting();

$('#booking_time_start, #booking_time_end, #booking_time_segment, #booking_time_status, #booking_use_ethiopian_calendar, #booking_time_auto_cancel_daily_minutes, #booking_time_auto_cancel_past_days, #booking_time_full_time_enabled, #booking_time_format, #booking_show_ethiopian_time, #booking_show_time_period_label, #booking_category_drag_enabled, #booking_prevent_past_times_enabled, #booking_confirmation_method_required').on('change input', function() {
  clearBookingTimeErrors();
  updateBookingTimePreview();
  toggleBookingEthiopianAddonAvailability();
});

$('#save_booking_time_btn').on('click', function() {
  saveBookingTimeSetting();
});

$('#save_commission_month_btn').off('click').on('click', function() {
  const id = $('#commission_month_id').val();
  const year = $('#commission_ethiopian_year').val().trim();
  const status = $('#commission_month_status').val() || 'Active';
  const description = $('#commission_month_description').val().trim();
  const settings = getCommissionMonthSettings();

  $('#commission_ethiopian_year-error').text('');

  if (!year) {
    $('#commission_ethiopian_year-error').text('Ethiopian year is required');
    return;
  }

  const duplicateYear = settings.some(function(item) {
    return item.year.toString() === year && item.id.toString() !== id.toString();
  });

  if (duplicateYear) {
    $('#commission_ethiopian_year-error').text('This Ethiopian year is already configured');
    return;
  }

  const months = [];
  let hasIncompleteRange = false;
  let hasInvalidDate = false;

  $('#commission_month_months_body tr').each(function() {
    const $row = $(this);
    const monthNumber = parseInt($row.data('month-number'), 10);
    const monthInfo = ethiopianCommissionMonths[monthNumber - 1];
    const monthName = monthInfo ? monthInfo.english : '';
    const monthNameAmharic = monthInfo ? monthInfo.amharic : '';
    const startDate = $row.find('.commission-month-start-date').val().trim();
    const endDate = $row.find('.commission-month-end-date').val().trim();

    if ((startDate && !endDate) || (!startDate && endDate)) {
      hasIncompleteRange = true;
    }

    if (!isValidEthiopianDateInput(startDate) || !isValidEthiopianDateInput(endDate)) {
      hasInvalidDate = true;
    }

    months.push({
      monthNumber: monthNumber,
      monthName: monthName,
      monthNameAmharic: monthNameAmharic,
      startDate: startDate,
      endDate: endDate,
      startDateGregorian: getCommissionMonthGregorianFromEthValue(startDate),
      endDateGregorian: getCommissionMonthGregorianFromEthValue(endDate),
      status: $row.find('.commission-month-row-status').val() || 'Active'
    });
  });

  if (hasIncompleteRange) {
    toastr.error('Each configured month needs both Start Date and End Date', 'Error');
    return;
  }

  if (hasInvalidDate) {
    toastr.error('Use Ethiopian date format DD/MM/YYYY with months 01-13', 'Error');
    return;
  }

  blockUI(cardSection, id ? 'Updating commission month Please Wait...' : 'Saving commission month Please Wait...');

  const record = {
    id: id || null,
    year: year,
    status: status,
    description: description,
    months: months
  };

  $.ajax({
    url: '/commission-month/save',
    type: 'POST',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      id: record.id,
      year: record.year,
      status: record.status,
      description: record.description,
      months: JSON.stringify(record.months)
    },
    success: function(response) {
      setCommissionMonthSettings(response.records || []);
      refreshCommissionMonthTable();
      $('#commission_month_form').modal('hide');
      toastr.success(response.message || 'Commission month saved successfully', 'Success');
    },
    error: function(xhr) {
      if (xhr.status === 422) {
        const errors = xhr.responseJSON?.errors || {};
        if (errors.year && errors.year[0]) {
          $('#commission_ethiopian_year-error').text(errors.year[0]);
        } else if (xhr.responseJSON?.message) {
          toastr.error(xhr.responseJSON.message, 'Error');
        }
      } else {
        toastr.error(xhr.responseJSON?.message || 'Failed to save commission month', 'Error');
      }
    },
    complete: function() {
      unblockUI(cardSection);
    }
  });
});

$('#commission_month_form').on('hidden.bs.modal', function() {
  const shouldReopenInfo = reopenCommissionMonthInfoOnClose;
  const recordIdToReopen = reopenCommissionMonthInfoRecordId;

  closeCommissionMonthEthPicker();
  $('#commission_month_register')[0].reset();
  $('#commission_month_id').val('');
  $('#commission_ethiopian_year-error').text('');
  $('#commission_month_months_body').empty();

  reopenCommissionMonthInfoOnClose = false;
  reopenCommissionMonthInfoRecordId = null;

  if (shouldReopenInfo && recordIdToReopen) {
    const record = getCommissionMonthSettings().find(function(item) {
      return item.id.toString() === recordIdToReopen.toString();
    });

    if (record) {
      setTimeout(function() {
        openCommissionMonthInfoModal(record);
      }, 200);
    }
  }
});

$('#save_therapist_role_btn').off('click').on('click', function() {
  const id = $('#therapist_role_id').val();
  const name = $('#therapist_role_name').val().trim();
  const sortOrder = $('#therapist_role_sort_order').val().trim();
  const status = $('#therapist_role_status').val() || 'Active';

  $('#therapist_role_name-error').text('');
  $('#therapist_role_sort_order-error').text('');

  if (!name) {
    $('#therapist_role_name-error').text('Role name is required');
    return;
  }

  blockUI(cardSection, id ? 'Updating therapist role Please Wait...' : 'Saving therapist role Please Wait...');

  $.ajax({
    url: '/spa-settings/therapist-roles',
    type: 'POST',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      id: id || null,
      name: name,
      sort_order: sortOrder === '' ? '' : parseInt(sortOrder, 10),
      status: status
    },
    success: function(response) {
      therapistRoleSettings = response.roles || [];
      refreshTherapistRoleTable();
      $('#therapist_role_form').modal('hide');
      toastr.success(response.message || 'Therapist role saved successfully', 'Success');
    },
    error: function(xhr) {
      if (xhr.status === 422) {
        const errors = xhr.responseJSON?.errors || {};
        if (errors.name && errors.name[0]) {
          $('#therapist_role_name-error').text(errors.name[0]);
        }
        if (errors.sort_order && errors.sort_order[0]) {
          $('#therapist_role_sort_order-error').text(errors.sort_order[0]);
        }
      } else {
        toastr.error(xhr.responseJSON?.message || 'Failed to save therapist role', 'Error');
      }
    },
    complete: function() {
      unblockUI(cardSection);
    }
  });
});

$('#therapist_role_form').on('hidden.bs.modal', function() {
  const shouldReopenInfo = reopenTherapistRoleInfoOnClose;
  const recordIdToReopen = reopenTherapistRoleInfoRecordId;

  $('#therapist_role_register')[0].reset();
  $('#therapist_role_id').val('');
  $('#therapist_role_name-error').text('');
  $('#therapist_role_sort_order-error').text('');

  reopenTherapistRoleInfoOnClose = false;
  reopenTherapistRoleInfoRecordId = null;

  if (shouldReopenInfo && recordIdToReopen) {
    const record = getTherapistRoleSettings().find(function(item) {
      return item.id.toString() === recordIdToReopen.toString();
    });

    if (record) {
      setTimeout(function() {
        openTherapistRoleInfoModal(record);
      }, 200);
    }
  }
});

$('#save_floor_btn').off('click').on('click', function() {
  const id = $('#floor_id').val();
  const name = $('#floor_name').val().trim();
  const sortOrder = $('#floor_sort_order').val().trim();
  const status = $('#floor_status').val() || 'Active';

  $('#floor_name-error').text('');
  $('#floor_sort_order-error').text('');

  if (!name) {
    $('#floor_name-error').text('Floor name is required');
    return;
  }

  blockUI(cardSection, id ? 'Updating floor Please Wait...' : 'Saving floor Please Wait...');

  $.ajax({
    url: '/spa-settings/floors',
    type: 'POST',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      id: id || null,
      name: name,
      sort_order: sortOrder === '' ? '' : parseInt(sortOrder, 10),
      status: status
    },
    success: function(response) {
      floorSettings = response.floors || [];
      refreshFloorTable();
      $('#floor_form').modal('hide');
      toastr.success(response.message || 'Floor saved successfully', 'Success');
    },
    error: function(xhr) {
      if (xhr.status === 422) {
        const errors = xhr.responseJSON?.errors || {};
        if (errors.name && errors.name[0]) {
          $('#floor_name-error').text(errors.name[0]);
        }
        if (errors.sort_order && errors.sort_order[0]) {
          $('#floor_sort_order-error').text(errors.sort_order[0]);
        }
      } else {
        toastr.error(xhr.responseJSON?.message || 'Failed to save floor', 'Error');
      }
    },
    complete: function() {
      unblockUI(cardSection);
    }
  });
});

$('#floor_form').on('hidden.bs.modal', function() {
  const shouldReopenInfo = reopenFloorInfoOnClose;
  const recordIdToReopen = reopenFloorInfoRecordId;

  $('#floor_register')[0].reset();
  $('#floor_id').val('');
  $('#floor_name-error').text('');
  $('#floor_sort_order-error').text('');

  reopenFloorInfoOnClose = false;
  reopenFloorInfoRecordId = null;

  if (shouldReopenInfo && recordIdToReopen) {
    const record = getFloorSettings().find(function(item) {
      return item.id.toString() === recordIdToReopen.toString();
    });

    if (record) {
      setTimeout(function() {
        openFloorInfoModal(record);
      }, 200);
    }
  }
});

function loadSpaRooms(callback) {
  $.ajax({
    url: '/spa-settings/rooms',
    type: 'GET',
    success: function(response) {
      spaRoomSettings = response.rooms || [];
      if (typeof callback === 'function') callback();
    },
    error: function(xhr) {
      toastr.error(xhr.responseJSON?.message || 'Failed to load rooms', 'Error');
    }
  });
}

function parseSpaRoomArray(value) {
  if (Array.isArray(value)) return value.map(String);
  if (!value) return [];
  try {
    const parsed = JSON.parse(value);
    return Array.isArray(parsed) ? parsed.map(String) : [];
  } catch (e) {
    return [];
  }
}

function getSelectedOptionText(selector) {
  return ($(selector).find('option:selected').map(function() {
    return $(this).text();
  }).get() || []).join(', ') || 'N/A';
}

function getOptionNamesByIds(options, ids, labelKeys) {
  const values = parseSpaRoomArray(ids);
  if (!values.length) return 'N/A';

  return values.map(function(id) {
    const match = (options || []).find(function(item) {
      return item.id?.toString() === id.toString();
    });

    if (!match) return null;

    for (const key of labelKeys) {
      if (match[key]) return match[key];
    }

    return null;
  }).filter(Boolean).join(', ') || 'N/A';
}

function initSpaRoomSelect2() {
  ['#spa_room_allowed_services', '#spa_room_allowed_categories', '#spa_room_default_therapists'].forEach(function(selector) {
    const $el = $(selector);
    if (!$el.length) return;
    if ($el.hasClass('select2-hidden-accessible')) {
      $el.select2('destroy');
    }
    $el.select2({
      width: '100%',
      dropdownParent: $('#spa_room_form')
    });
  });
}

function openSpaRoomModal(record) {
  $('#spa_room_id').val(record ? record.id : '');
  $('#spa_room_name').val(record ? (record.name || '') : '');
  $('#spa_room_code').val(record ? (record.room_code || '') : '');
  $('#spa_room_type').val(record ? (record.room_type || 'Treatment Room') : 'Treatment Room');
  $('#spa_room_category_scope').val(record ? (record.category_scope || 'Spa') : 'Spa');
  $('#spa_room_category').val(record ? (record.categories_id || '') : '');
  $('#spa_room_quantity').val(record ? (record.quantity || 1) : 1);
  $('#spa_room_capacity').val(record ? (record.capacity || 1) : 1);
  $('#spa_room_maximum_occupancy').val(record ? (record.maximum_occupancy || 1) : 1);
  $('#spa_room_allowed_services').val(record ? parseSpaRoomArray(record.allowed_services) : []).trigger('change');
  $('#spa_room_allowed_categories').val(record ? parseSpaRoomArray(record.allowed_categories) : []).trigger('change');
  $('#spa_room_default_therapists').val(record ? parseSpaRoomArray(record.default_therapists) : []).trigger('change');
  $('#spa_room_bed_count').val(record ? (record.bed_count ?? 1) : 1);
  $('#spa_room_has_shower').prop('checked', !!Number(record ? record.has_shower : 0));
  $('#spa_room_has_steam').prop('checked', !!Number(record ? record.has_steam : 0));
  $('#spa_room_has_jacuzzi').prop('checked', !!Number(record ? record.has_jacuzzi : 0));
  $('#spa_room_has_music').prop('checked', !!Number(record ? record.has_music : 0));
  $('#spa_room_has_dim_lighting').prop('checked', !!Number(record ? record.has_dim_lighting : 0));
  $('#spa_room_description').val(record ? (record.description || '') : '');
  $('#spa_room_status').val(record ? (record.status || 'Active') : 'Active');
  $('#spa_room_register small.text-danger').text('');
  $('#spa_room_title').text(record ? 'Edit Room' : 'Add Room');
  $('#save_spa_room_btn').text(record ? 'Update' : 'Save');
  initSpaRoomSelect2();
  $('#spa_room_form').modal('show');
}

function openSpaRoomInfoModal(record) {
  if (!record) return;

  window.spaRoomInfoActions = record.logs || [];
  $('#spa_room_info_id').val(record.id || '');
  $('#spa_room_info_name').text(record.name || 'N/A');
  $('#spa_room_info_code').text(record.room_code || 'N/A');
  $('#spa_room_info_type').text(record.room_type || 'N/A');
  $('#spa_room_info_category').text(record.category_name || 'N/A');
  $('#spa_room_info_quantity').text(record.quantity || '0');
  $('#spa_room_info_capacity').text(record.capacity || '1');
  $('#spa_room_info_maximum_occupancy').text(record.maximum_occupancy || '1');
  $('#spa_room_info_bed_count').text(record.bed_count ?? '0');
  $('#spa_room_info_allowed_services').text(getOptionNamesByIds(spaRoomServiceOptions, record.allowed_services, ['ServiceName', 'name']));
  $('#spa_room_info_allowed_categories').text(getOptionNamesByIds(spaRoomCategoryOptions, record.allowed_categories, ['Name', 'name']));
  $('#spa_room_info_default_therapists').text(getOptionNamesByIds(spaRoomTherapistOptions, record.default_therapists, ['name', 'Name']));
  const equipment = [
    Number(record.has_shower) ? 'Shower' : null,
    Number(record.has_steam) ? 'Steam' : null,
    Number(record.has_jacuzzi) ? 'Jacuzzi' : null,
    Number(record.has_music) ? 'Music' : null,
    Number(record.has_dim_lighting) ? 'Dim Lighting' : null
  ].filter(Boolean).join(', ');
  $('#spa_room_info_equipment').text(equipment || 'N/A');
  $('#spa_room_info_description').text(record.description || 'N/A');
  $('#spa_room_info_status_body').text(record.status || 'Active');
  const roomStatus = record.status || 'Active';
  const roomStatusColorClass = roomStatus === 'Active'
    ? 'text-success'
    : roomStatus === 'Inactive'
      ? 'text-secondary'
      : roomStatus === 'Under Maintenance'
        ? 'text-warning'
        : roomStatus === 'Reserved'
          ? 'text-info'
          : 'text-secondary';
  $('#spa_room_info_status')
    .removeClass('status-badge status-active status-inactive status-pending status-draft text-success text-danger text-warning text-secondary text-primary text-info text-muted')
    .addClass(roomStatusColorClass + ' font-weight-bold')
    .text(roomStatus);
  $('#spa_room_info').modal('show');
}

function initSpaRoomTable() {
  const table = $('#spa_room_table_main').DataTable({
    destroy: true,
    processing: false,
    serverSide: false,
    data: spaRoomSettings,
    order: [[1, 'asc']],
    pagingType: 'simple',
    pageLength: 10,
    dom:
      "<'row align-items-center'<'col-6'<'search-wrapper'f>><'col-6 d-flex justify-content-end'<'spa-room-toolbar'>>>" +
      "<'row'<'col-12'tr>>" +
      "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
    language: {
      search: '',
      searchPlaceholder: 'Search rooms',
      emptyTable: 'No rooms found'
    },
    columns: [
      {
        data: null,
        orderable: false,
        searchable: false,
        render: function(data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        }
      },
      { data: 'name' },
      { data: 'room_code', render: function(data) { return data || ''; } },
      { data: 'room_type', render: function(data) { return data || ''; } },
      { data: 'category_scope', render: function(data) { return data || 'Spa'; } },
      { data: 'quantity', className: 'text-center' },
      { data: 'capacity', className: 'text-center' },
      { data: 'description', render: function(data) { return data || ''; } },
      {
        data: 'status',
        className: 'text-center',
        render: function(data) {
          const statusText = data || 'Active';
          return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
        }
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        className: 'text-center',
        render: function(data, type, row) {
          return `
            <a href="javascript:void(0)" class="info_spa_room" data-id="${row.id}" title="View Room">
              <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
            </a>
          `;
        }
      }
    ],
    initComplete: function() {
      $('.spa-room-toolbar').html(`
        <button type="button" class="btn btn-gradient-info btn-sm header-prop" id="add_spa_room_btn">
          <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
        </button>
      `);

      $('#add_spa_room_btn').off('click').on('click', function() {
        openSpaRoomModal(null);
      });

      $('#spa_room_table_main').removeClass('dt-preload-hidden');
    }
  });

  $('#spa_room_table_main tbody')
    .off('click.spaRoomRowFocus')
    .on('click.spaRoomRowFocus', 'tr', function(e) {
      if ($(e.target).closest('a, button, .dropdown-menu').length) return;
      highlightDataTableRow('#spa_room_table_main', this);
    })
    .off('click.spaRoomInfo')
    .on('click.spaRoomInfo', '.info_spa_room', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id');
      const record = spaRoomSettings.find(function(item) {
        return item.id.toString() === id.toString();
      });
      highlightDataTableRow('#spa_room_table_main', $(this).closest('tr'));
      openSpaRoomInfoModal(record);
    });

  initializeSearchHighlighting(table);
}

$('#save_spa_room_btn').off('click').on('click', function() {
  const payload = {
    _token: $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val(),
    id: $('#spa_room_id').val(),
    name: $('#spa_room_name').val().trim(),
    room_code: $('#spa_room_code').val().trim(),
    room_type: $('#spa_room_type').val(),
    category_scope: $('#spa_room_category_scope').val(),
    categories_id: $('#spa_room_category').val(),
    quantity: $('#spa_room_quantity').val(),
    capacity: $('#spa_room_capacity').val(),
    maximum_occupancy: $('#spa_room_maximum_occupancy').val(),
    allowed_services: $('#spa_room_allowed_services').val() || [],
    allowed_categories: $('#spa_room_allowed_categories').val() || [],
    default_therapists: $('#spa_room_default_therapists').val() || [],
    bed_count: $('#spa_room_bed_count').val(),
    has_shower: $('#spa_room_has_shower').is(':checked') ? 1 : 0,
    has_steam: $('#spa_room_has_steam').is(':checked') ? 1 : 0,
    has_jacuzzi: $('#spa_room_has_jacuzzi').is(':checked') ? 1 : 0,
    has_music: $('#spa_room_has_music').is(':checked') ? 1 : 0,
    has_dim_lighting: $('#spa_room_has_dim_lighting').is(':checked') ? 1 : 0,
    description: $('#spa_room_description').val().trim(),
    status: $('#spa_room_status').val()
  };

  $('#spa_room_register small.text-danger').text('');

  $.ajax({
    url: '/spa-settings/rooms',
    type: 'POST',
    data: payload,
    success: function(response) {
      spaRoomSettings = response.rooms || [];
      initSpaRoomTable();
      $('#spa_room_form').modal('hide');
      toastr.success(response.message || 'Room saved successfully', 'Success');
    },
    error: function(xhr) {
      const errors = xhr.responseJSON?.errors || {};
      Object.keys(errors).forEach(function(key) {
        const normalized = key.replace(/\.\d+$/, '');
        $('#spa_room_' + normalized + '-error').text(errors[key][0]);
      });
      toastr.error(xhr.responseJSON?.message || 'Failed to save room', 'Error');
    }
  });
});

$('#spa_room_form').on('hidden.bs.modal', function() {
  $('#spa_room_register')[0].reset();
  $('#spa_room_id').val('');
  $('#spa_room_allowed_services, #spa_room_allowed_categories, #spa_room_default_therapists').val([]).trigger('change');
  $('#spa_room_register small.text-danger').text('');
});

$('#editSpaRoomInfoBtn').off('click').on('click', function(e) {
  e.preventDefault();
  const id = $('#spa_room_info_id').val();
  const record = spaRoomSettings.find(function(item) {
    return item.id.toString() === id.toString();
  });

  if (!record) return;

  $('#spa_room_info').modal('hide');
  setTimeout(function() {
    openSpaRoomModal(record);
  }, 200);
});

$('#editTherapistRoleInfoBtn').off('click').on('click', function(e) {
  e.preventDefault();
  const id = $('#therapist_role_info_id').val();
  const record = getTherapistRoleSettings().find(function(item) {
    return item.id.toString() === id.toString();
  });

  if (!record) return;

  reopenTherapistRoleInfoOnClose = true;
  reopenTherapistRoleInfoRecordId = record.id;
  $('#therapist_role_info').modal('hide');
  setTimeout(function() {
    openTherapistRoleModal(record);
  }, 200);
});

$('#editFloorInfoBtn').off('click').on('click', function(e) {
  e.preventDefault();
  const id = $('#floor_info_id').val();
  const record = getFloorSettings().find(function(item) {
    return item.id.toString() === id.toString();
  });

  if (!record) return;

  reopenFloorInfoOnClose = true;
  reopenFloorInfoRecordId = record.id;
  $('#floor_info').modal('hide');
  setTimeout(function() {
    openFloorModal(record);
  }, 200);
});

$('#editCommissionMonthInfoBtn').off('click').on('click', function(e) {
  e.preventDefault();
  const id = $('#commission_month_info_id').val();
  const record = getCommissionMonthSettings().find(function(item) {
    return item.id.toString() === id.toString();
  });

  if (!record) return;

  reopenCommissionMonthInfoOnClose = true;
  reopenCommissionMonthInfoRecordId = record.id;
  $('#commission_month_info').modal('hide');
  setTimeout(function() {
    openCommissionMonthModal(record);
  }, 200);
});

$(document)
  .off('click.commissionMonthDateInput')
  .on('click.commissionMonthDateInput', '.commission-month-date-input', function(e) {
    e.preventDefault();
    e.stopPropagation();
    openCommissionMonthEthPicker(this);
  });

$(window).on('resize.commissionMonthEthPicker scroll.commissionMonthEthPicker', function() {
  const picker = document.getElementById('commission-month-eth-picker');
  if (picker && picker.style.display === 'block') {
    positionCommissionMonthEthPicker();
  }
});

window.addEventListener('scroll', function() {
  const picker = document.getElementById('commission-month-eth-picker');
  if (picker && picker.style.display === 'block') {
    positionCommissionMonthEthPicker();
  }
}, true);

$(document)
  .off('click.commissionMonthEthPickerOutside')
  .on('click.commissionMonthEthPickerOutside', function(e) {
    const picker = document.getElementById('commission-month-eth-picker');
    if (!picker || picker.style.display !== 'block') return;
    if ($(e.target).closest('#commission-month-eth-picker, .commission-month-date-input').length) return;
    closeCommissionMonthEthPicker();
  });


          
          
          // $('#loadingOverlay').fadeOut();

            const dynamicHeight = Math.floor(window.innerHeight * 0.47) + "px";
            $('#add_consent_modal').on('show.bs.modal', function() {
                  resetQuestionForm();
            });
            $('#service_type').select2({ dropdownParent: $('#formContainer') }).trigger('change');


            const table = $('#concentTable').DataTable({
              processing: true,
              serverSide: true,
              autoWidth: false,
              responsive: true,
              scrollX: false,
              sort: true,
              scrollCollapse: false,
              pageLength: 50,
              lengthMenu: [[50, 100, 300], ['50', '100', '300']],
              fixedHeader: { header: true, headerOffset: 0 },
              scrollY: dynamicHeight,
              select: true,
              paging: true,
              searching: true,
              info: true,
              destroy: true,
              ajax: '/concent_show',
              pagingType: "simple",
              dom: "<'row mb-1 align-items-center'<'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 custom-search'><'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 d-flex justify-content-end text-end'B>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
              buttons: [
              {
                  text: '<i class="fa-solid fa-presentation-screen"></i><span class="btn-text">&nbsp;Preview</span>',
                  className: 'btn btn-info btn-sm header-prop',
                  attr: {
                      id: 'Add_service_btn_preview_concent',
                      'data-bs-toggle': 'tooltip',
                      'data-bs-placement': 'top',
                      'title': 'Preview Consent Form'
                  },
                  action: function (e, dt, node, config) {
                      preview_concent();
                  }
              }
              @can('SpaSetting-Add')
              ,
              {
                  text: '<i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>',
                  className: 'btn btn-gradient-info btn-sm header-prop addbutton',
                  attr: {
                      'data-bs-toggle': 'tooltip',
                      'data-bs-placement': 'top',
                      'title': 'Create a new consent'
                  },
                  action: function (e, dt, node, config) {
                    $('#add_consent_modal').removeClass('right-slide');
                    $('.error-text, .error-message-container, .error-message-global').remove();
                    $('.is-invalid').removeClass('is-invalid');
                    $('#questionForm')[0].reset();
                    $('.question-row:not(:first)').remove();
                    const $firstRow = $('.question-row:first');
                    $firstRow.find('.question-text').val('');
                    $firstRow.find('.required-select').val('').trigger('change');
                    $firstRow.find('.answer-type').val('').trigger('change');
                    $('#concent_title, #concent_description').val('').prop('readonly', false);
                    $('#questionForm')[0].reset();
                    $('#consent_id').val(null);
                    $('#concet_id_edit').val(null);
                    $('#concent_title').prop('disabled', false);
                    $('#concent_description').prop('disabled', false);
                    $('#question_status').prop('disabled', false).trigger('change');
                    $('#service_type').prop('disabled', false).trigger('change');
                    $('#addQuestionBtn').show();
                    $('#question_status').select2({ dropdownParent: $('#formContainer') }).trigger('change');
                    $('#question_status').val(9).trigger('change');
                    $('#service_type').val('').trigger('change');
                    $('#add_consent_modal').removeClass('right-slide');
                    $('#add_consent_modal').modal('show');
                    $('#question_status').focus();
                }
              }
              @endcan
              ],
              initComplete: function () {
                  const api = this.api();
                  api.columns.adjust();
                  if (api.fixedHeader && typeof api.fixedHeader.adjust === 'function') {
                      api.fixedHeader.adjust();
                  }
                  requestAnimationFrame(function () {
                      $('#concentTable').removeClass('dt-preload-hidden');
                  });
              },
              language: {
                  emptyTable: "No Concent found",
                  info: "Showing _START_ to _END_ of _TOTAL_ clients",
                  infoEmpty: "Showing 0 to 0 of 0 clients",
                  paginate: {
                      first: "First",
                      last: "Last",
                      next: "Next",
                      previous: "Previous"
                  }
              },
              columns:
              [
                  {
                      data: 'DT_RowIndex',
                      name: 'DT_RowIndex',
                      orderable: false,
                      searchable: false,
                      width: '50px' // Match max-width: 50px
                  },
                  {
                      data: 'service_type',
                      name: 'Service',
                      width: '120px', // Match max-width: 120px
                      render: function(data, type, row) {
                          var formatted = data.replace(/\b(service|category)\b/g, '<strong>$1</strong>');
                          if (formatted.includes('), <strong>service</strong>(')) {
                              formatted = formatted.replace('), <strong>service</strong>(', ')<br><strong>service</strong>(');
                          }
                          var className = data === 'n/a' ? 'type-na' : (data.includes('service') ? 'type-service' : '') + ' ' + (data.includes('category') ? 'type-category' : '');
                          return '<span class="type-badge ' + className + '">' + formatted + '</span>';
                      }
                  },
                  {
                      data: 'title',
                      name: 'title',
                      width: '150px' // Match max-width: 150px
                  },
                  {
                      data: 'description',
                      name: 'description',
                      width: '250px' // Match max-width: 250px
                  },
                  {
                      data: 'num_question',
                      name: 'num_question',
                      width: '100px' // Match max-width: 100px
                  },
                  {
                      data: 'status',
                      name: 'status',
                      className: 'text-center',
                      width: '100px', // Match max-width: 100px
                      render: function(data) {
                          const statusText = data || 'N/A';
                          return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
                      }
                  },
                  {
                      data: null,
                      orderable: false,
                      searchable: false,
                      className: 'text-center',
                      width: '100px', // Match max-width: 100px
                      render: function (data, type, row) {
                          return `
                              <a class="info_concent" href="javascript:void(0)"
                                data-id="${row.id}"
                                title="View Details">
                                <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                              </a>`;
                      }
                  }
              ],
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

                }
            });

            table.one('draw.dt', function () {
              table.columns.adjust();
              if (table.fixedHeader && typeof table.fixedHeader.adjust === 'function') {
                table.fixedHeader.adjust();
              }
              $('#concentTable').removeClass('dt-preload-hidden');
            });

            // Initialize highlighting and search box after DataTable is ready
            table.on('init.dt', function () {
              $('#concentTable_wrapper .custom-search').html('<input type="text" id="customSearchBox" class="form-control" placeholder="Search Consents..." style="max-width: 300px;">');
              let searchTimeout;
              $('#customSearchBox').on('keyup', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                  table.search(this.value).draw();
                }, 300);
              });
              initializeSearchHighlighting(table);
            });

            // Row focus/highlight behavior (similar to clients/services)
            $('#concentTable tbody')
              .off('click.rowHighlight')
              .on('click.rowHighlight', 'tr', function (e) {
                if ($(e.target).closest('a, button, input, select, textarea, label').length) return;
                highlightDataTableRow('#concentTable', this);
              });

            $('#concentTable tbody')
              .off('click.actionHighlight')
              .on('click.actionHighlight', 'a.info_concent', function (e) {
                highlightDataTableRow('#concentTable', $(this).closest('tr'));
              });

            $('#concentTable tbody')
              .off('click.openConcentInfo')
              .on('click.openConcentInfo', 'a.info_concent', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const $row = getDataTableParentRow($(this).closest('tr'));
                highlightDataTableRow('#concentTable', $row);

                const rowData = table.row($row[0]).data();
                if (!rowData) return;

                const escapedTitle = rowData.title ? rowData.title.replace(/"/g, '&quot;') : '';
                const escapedStatus = rowData.status ? rowData.status.replace(/"/g, '&quot;') : '';

                concent_info(
                  rowData.id,
                  escapedTitle,
                  escapedStatus,
                  rowData.username,
                  rowData.created_at,
                  rowData.updated_at,
                  rowData.description,
                  rowData.service_type,
                  rowData.language,
                  rowData.status_id
                );
              });

            $('#range_table_main tbody')
              .off('click.rowHighlight')
              .on('click.rowHighlight', 'tr', function (e) {
                if ($(e.target).closest('a, button, input, select, textarea, label').length) return;
                highlightDataTableRow('#range_table_main', this);
              });

            // Adjust table on window resize
            $(window).on('resize', () => {
              table.columns.adjust().draw(false);
            });

            $(document).on('input', 'input[type="text"], textarea', function() {
                    clearFieldError($(this));
              });

            $(document).on('change', 'select', function() {
                clearFieldError($(this));
            });



            // Initialize with one row and trigger change
            addQuestion();
            $('#questionsTable .question-row:first .answer-type').trigger('change');

            // Event handlers
            $('#addQuestionBtn').click(addQuestion);

            $('#questionForm').submit(handleFormSubmit);
            $(document).on('change', '.answer-type', handleAnswerTypeChange);
            $(document).on('click', '.delete-row', deleteQuestion);
            $(document).on('click', '#addOptionBtn', addOption);
            $(document).on('click', '.remove-option', removeOption);
            $(document).on('click', '.toggle-options', toggleOptions);


            // Clear errors on input/select change
            $(document).on('input change', 'input, select, textarea', function() {
              clearError($(this));
            });
        });

          function adjustDescriptionWidth() {
            const $statusDiv = $('#status_div');
            const $descriptionDiv = $('#description_div');

            if ($statusDiv.hasClass('d-none')) {
              $descriptionDiv.removeClass('col-md-4').addClass('col-md-8');
            } else {
              $descriptionDiv.removeClass('col-md-8').addClass('col-md-8');
              $('#status_div').addClass('d-none'); // Show status

            }
          }

          function restoreDefaultLayout() {
            $('#status_div').removeClass('d-none'); // Show status
            $('#description_div').removeClass('col-md-8').addClass('col-md-4'); // Reset width
          }



          function clearFieldError($field) {
            // Remove error message and styling
            if ($field.is('select')) {
                $field.next('.select2-container').next('.error-text').remove();
                $field.next('.select2-container').next('.error-message-container').remove();
            } else {
                $field.next('.error-text').remove();
                $field.next('.error-message-container').remove();
            }

            // Remove invalid class
            $field.removeClass('is-invalid');

            // For option items, remove the error message below
            $field.closest('.option-item').next('.error-message-option').remove();
          }
              // Create a question row
          function createQuestionRow(rowNumber) {
              const isFirstRow = rowNumber === 1;
              const currentStatus = $('#question_status').val();
              const isActive = currentStatus == '9';

              const rowHtml = `
                  <tr class="question-row" data-row="${rowNumber}">
                    <td>${rowNumber}</td>
                    <td>
                      <textarea name="questions[${rowNumber}][question]" class="form-control question-text" rows="2"
                          placeholder="Enter your question" ${!isActive ? 'readonly' : ''}></textarea>
                    </td>
                    <td>
                      <select name="questions[${rowNumber}][required]" class="form-select required-select"
                          ${!isActive ? 'disabled' : ''}>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                      </select>
                    </td>
                    <td>
                      <select name="questions[${rowNumber}][type]" class="form-select answer-type"
                          ${!isActive ? 'disabled' : ''}>
                        <option value="" disabled selected>Select Type</option>
                        <option value="radio">Radio</option>
                        <option value="checkbox">Checkboxes</option>
                        <option value="text">Short Answer</option>
                      </select>
                    </td>
                    <td>
                      <select name="questions[${rowNumber}][status]" class="form-select status-type"
                          ${!isActive ? 'disabled' : ''}>
                        <option value="" disabled >Select</option>
                        <option value="9" selected>Active</option>
                        <option value="10">Inactive</option>
                      </select>
                    </td>
                    <td class="question-actions-cell">
                      <button type="button" class="mt-1 btn btn-outline-secondary btn-action toggle-options"
                          ${!isActive ? 'disabled' : ''}>
                        <i class="fas fa-chevron-down"></i>
                      </button>
                      @can('SpaSetting-Delete')
                        <button type="button" class="mt-1 btn btn-outline-danger btn-action delete-row"
                            ${isFirstRow ? 'disabled' : ''}>
                          <i class="fas fa-trash"></i>
                        </button>
                      @endcan
                    </td>
                  </tr>
                  <tr class="options-row" style="display:none;" data-row="${rowNumber}">
                    <td colspan="6">
                      <div class="options-container p-1">
                        <h6 class="mb-1 fw-semibold text-muted">Choices</h6>
                        <div class="options-list"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary add-option-btn"
                            ${!isActive ? 'disabled' : ''}>
                          <i class="fas fa-plus me-2"></i> Add Option
                        </button>
                      </div>
                    </td>
                  </tr>
                `;

              const $row = $(rowHtml);

              // Initialize Select2
              $row.find('.required-select, .answer-type, .status-type').select2({
                  width: '100%',
                  minimumResultsForSearch: Infinity,
                  dropdownParent: $('#formContainer')
              });

              // Toggle options row when button is clicked
              $row.find('.toggle-options').on('click', function() {
                  const $optionsRow = $row.next('.options-row');
                  $optionsRow.toggle();
                  $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
              });

              // Handle answer type change
              $row.find('.answer-type').on('change', function() {
                  const type = $(this).val();
                  const $toggleBtn = $row.find('.toggle-options');

                  if (type === 'radio' || type === 'checkbox') {
                      $toggleBtn.show();
                  } else {
                      $toggleBtn.hide();
                      $row.next('.options-row').hide();
                  }
              });

              return $row;
          }


          // Add new option
          $(document).on('click', '.add-option-btn', function() {

              const $optionsList = $(this).siblings('.options-list');
              const rowNumber = $(this).closest('.options-row').data('row');
              const optionCount = $optionsList.children().length;

              const optionHtml = `
                  <div class="option-item mb-2 d-flex align-items-center">
                      <input type="text" class="form-control form-control-sm"
                            name="questions[${rowNumber}][options][${optionCount}][name]"
                            placeholder="Option text">

                      <select name="questions[${rowNumber}][options][${optionCount}][required]"
                              class="form-select form-select-sm ms-2 option-required ">
                          <option value="" disabled selected>Select</option>
                          <option value="required">Required</option>
                          <option value="optional">Optional</option>
                          <option value="none">None</option>
                      </select>
                      @can('SpaSetting-Delete')
                        <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                            <i class="fas fa-trash"></i>
                        </button>
                      @endcan
                  </div>
              `;

              $optionsList.append(optionHtml);
          });

          // Remove option
          $(document).on('click', '.remove-option', function() {
              $(this).closest('.option-item').remove();
          });

          // Remove question row
          $(document).on('click', '.delete-row', function() {
              const $row = $(this).closest('.question-row');
              const rowNumber = $row.data('row');

              // Remove both question row and its options row
              $row.next('.options-row').remove();
              $row.remove();

              // Re-number remaining rows
              $('.question-row').each(function(index) {
                  const newRowNumber = index + 1;
                  $(this).find('td:first').text(newRowNumber);
                  $(this).data('row', newRowNumber);

                  // Update all names in the row
                  $(this).find('[name]').each(function() {
                      const name = $(this).attr('name').replace(/questions\[\d+\]/, `questions[${newRowNumber}]`);
                      $(this).attr('name', name);
                  });

                  // Update corresponding options row
                  const $optionsRow = $(this).next('.options-row');
                  if ($optionsRow.length) {
                      $optionsRow.data('row', newRowNumber);
                      $optionsRow.find('[name]').each(function() {
                          const name = $(this).attr('name').replace(/questions\[\d+\]/, `questions[${newRowNumber}]`);
                          $(this).attr('name', name);
                      });
                  }
              });

              // Disable delete button if only one row left
              if ($('.question-row').length === 1) {
                  $('.question-row').first().find('.delete-row').prop('disabled', true);
              }
          });

      function handleFormSubmit(e) {

          e.preventDefault();

          // Clear previous errors
          $('.error-text, .error-message-container, .error-message-global, .error-message').remove();
          $('.is-invalid').removeClass('is-invalid');

          const edit_id_con = $('#concet_id_edit').val();
          const formType = $('#form_type').val(); // 'single' or 'multiple'
          const consentId = parseInt($('#consent_id').val());
          const questionId = parseInt($('#question_id').val());

          // Determine if this is a create or update operation
          const isCreateOperation = edit_id_con == null || edit_id_con === '';

          // Common form data preparation
          let formData = {};
          let url = '';
          let method = 'POST';

          if (isCreateOperation) {

              // CREATE NEW CONSENT FORM
              formData = {
                  question_language: $('#question_language').val(),
                  title: $('#concent_title').val(),
                  description: $('#concent_description').val(),
                  question_status: $('#question_status').val(),
                  // target_id: the picked category/service's own id.
                  // consent_service_type: the real spa/salon/gym/clinic
                  // value — store_questions() writes that into
                  // concet_spas.service_type now (see its own comment for
                  // why this used to collide with selectionType).
                  target_id: $('#service_type').val(),
                  consent_service_type: $('#consent_service_type_select').val(),
                  selectionType: selectionType,
                  questions: []
              };

              $('.question-row').each(function(index) {
                  const $row = $(this);
                  const question = {
                      question: $row.find('.question-text').val(),
                      required: $row.find('.required-select').val(),
                      type: $row.find('.answer-type').val(),
                      status: $row.find('.status-type').val(),
                      options: []
                  };

                  // Get options if exists
                  const $optionsRow = $row.next('.options-row');
                  if ($optionsRow.length) {
                      $optionsRow.find('.option-item').each(function() {
                          const $option = $(this);
                          question.options.push({
                              name: $option.find('input[type="text"]').val(),
                              required: $option.find('.option-required').val(),
                              status: $option.find('.option-status_id').val()

                          });
                      });
                  }

                  formData.questions.push(question);
              });

              url = '/questions';
              method = 'POST';
          } else {
              // UPDATE EXISTING CONSENT FORM
              if (formType === 'single') {
                  // SINGLE QUESTION UPDATE
                  const $row = $('.question-row:first');

                  formData = {
                      question: $row.find('.question-text').val(),
                      required: $row.find('.required-select').val(),
                      type: $row.find('.answer-type').val(),
                      status: $row.find('.status-type').val(),
                      selectionType: selectionType,
                      options: []
                  };

                  // Get options if exists
                  const $optionsRow = $row.next('.options-row');
                  if ($optionsRow.length && $optionsRow.is(':visible')) {
                      $optionsRow.find('.option-item:not(.deleted)').each(function() {
                          const $option = $(this);
                          formData.options.push({
                              id: $option.data('option-id') ? parseInt($option.data('option-id')) : null,
                              name: $option.find('input[type="text"]').val(),
                              required: $option.find('.option-required').val(),
                              status: $option.find('.option-status_id').val()

                          });
                      });
                  }

                  // Determine endpoint and method
                  if (questionId && !isNaN(questionId)) {
                      url = `/questions/${questionId}`;
                      method = 'PUT';
                  } else {
                      url = '/questions';
                      method = 'POST';
                  }
              } else {

                  // MULTIPLE QUESTIONS UPDATE (FULL CONSENT FORM)
                  formData = {
                      id: consentId,
                      language: $('#question_language').val() || '',
                      title: $('#concent_title').val() || '',
                      description: $('#concent_description').val() || '',
                      status: $('#question_status').val() || '9',
                      service_type: $('#service_type').val() || '',
                      selectionType: selectionType || '',
                      questions: []
                  };

                  // Collect questions in order of data-row
                  const $rows = $('.question-row').get().sort((a, b) => {
                      return parseInt($(a).data('row')) - parseInt($(b).data('row'));
                  });

                  $($rows).each(function(index) {
                      const $row = $(this);
                      const questionIndex = parseInt($row.data('row'));
                      const question = {
                          id: parseInt($row.data('question-id')) || null,
                          question: $row.find('.question-text').val() || '',
                          required: $row.find('.required-select').val() || '',
                          type: $row.find('.answer-type').val() || '',
                          status: $row.find('.status-type').val() || '9',
                          options: [] // Ensure options is always initialized
                      };

                      // // Skip disabled/readonly questions
                      // if ($row.find('textarea').prop('readonly')) {
                      //     console.log(`Skipping readonly question at data-row=${questionIndex}`);
                      //     return;
                      // }

                      // Log question for debugging
                      console.log(`Processing question at data-row=${questionIndex}`, question);

                      const $optionsRow = $row.next('.options-row');
                      if ($optionsRow.length) {
                          $optionsRow.find('.option-item:not(.deleted)').each(function(optIndex) {
                              const $option = $(this);
                              const name = $option.find('input[type="text"]').val() || '';
                              const optionRequired = $option.find('.option-required').val(); // Submit as-is

                              // Log option for debugging
                              console.log(`Processing option ${optIndex} for question ${questionIndex}`, { name, optionRequired });

                              // Ensure question.options is an array
                              if (!Array.isArray(question.options)) {
                                  console.error(`question.options is not an array for question ${questionIndex}`, question.options);
                                  question.options = [];
                              }

                              question.options.push({
                                  id: $option.data('option-id') ? parseInt($option.data('option-id')) : null,
                                  name: name,
                                  required: optionRequired, // Keep user selection (including "")
                                  status: $option.find('.option-status_id').val() || '9'
                              });
                          });
                      } else {
                          console.log(`No options-row found for question at data-row=${questionIndex}`);
                      }

                      formData.questions.push(question);
                  });

                  console.log('Final formData:', JSON.stringify(formData, null, 2));



                  url = '/concent_update';
                  method = 'PUT';
              }
          }
          console.log(formData);
          // Send the request
          $.ajax({
              url: url,
              method: method,
              data: isCreateOperation ? formData : JSON.stringify(formData),
              contentType: isCreateOperation ? 'application/x-www-form-urlencoded' : 'application/json',
              dataType: "json",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              // beforeSend: function() {
              //     $('#create_question_btn').text('Saving ...');
              //     $('#create_question_btn').prop("disabled", true);
              //     // $('#loadingOverlay').show();

              // },
              // complete: function() {
              //     // $('#loadingOverlay').fadeOut();
              //     $('#create_question_btn').text('Save');
              //     $('#create_question_btn').prop("disabled", false);

              // },
               beforeSend: () => blockUI(cardSection, 'Saving Please Wait...'),
              complete: () => {
                  unblockUI(cardSection);
              },
              success: function(response) {
                  if (response.success) {

                      toastr.success(response.message);
                          $('#create_question_btn').text('Save');
                          $('#create_question_btn').prop("disabled", false);

                      $('#add_consent_modal').modal('hide');
                      $('#concent_title, #concent_description').val('').prop('readonly', false);
                      $('#consent_id').val('');
                      // Reset form for create operations
                      if (isCreateOperation) {
                          $('#questionForm')[0].reset();
                          $('.options-row').remove();
                          $('.question-row:first .question-text').val('');
                          $('.question-row:first .required-select').val('').trigger('change');
                          $('.question-row:first .answer-type').val('').trigger('change');
                          $('.question-row:first .status-type').val('').trigger('change');
                          // $('#concent_title').val('').prop('readonly', false);
                          // $('#concent_description').val('').prop('readonly', false);
                          var concentTable = $('#concentTable').DataTable();
                          concentTable.ajax.reload(null, false);
                          const consentId = parseInt($('#consent_id').val());

                          $('#consent_id').val('');
                          update_ui();

                      }
                      else {
                          $('#create_question_btn').text('Save');
                          $('#create_question_btn').prop("disabled", false);
                        update_ui();
                        get_log_parent();
                          // For update operations, just reload the table
                          var concentTable = $('#concentTable').DataTable();
                          concentTable.ajax.reload(null, false);
                          var questionsTable = $('#concentDetailsTable').DataTable();
                          questionsTable.ajax.reload(null, false);
                      }


                  }
              },
              error: function(xhr) {
                  if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $('#create_question_btn').text('Save');
                    $('#create_question_btn').prop("disabled", false);
                      showValidationErrors(xhr.responseJSON.errors);
                      toastr.error('Please correct the errors in the form');
                  } else {
                    $('#create_question_btn').text('Save');
                    $('#create_question_btn').prop("disabled", false);

                      toastr.error(xhr.responseJSON?.message || 'An error occurred');
                  }
              }
          });
      }

      function update_ui(){
            $.ajax({
              url: '/consent-data',
              type: 'GET',
              success: function(html) {
                  $('#consent-container').html(html);
              },
              error: function() {
                  $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
              }
          });
          $.ajax({
              url: `/concent_show_single/${update_ui_edit}`,
              method: 'GET',
              success: function(response) {
                  if (!response || !response.concet || !response.question) {

                      // toastr.error('Invalid data received from server');

                      return;
                  }






                  // Set consent info (readonly)
                  $('#concent_language').text(response.concet.language || 'N/A').prop('readonly', true);

                  $('#concent_title_right').text(response.concet.title || '').prop('readonly', true);
                  $('#concent_title_parent').text(response.concet.title || '').prop('readonly', true);
                  $('#concent_description_info').text(response.concet.description || '').prop('readonly', true);
                  $('#concent_type_info').text(response.concet.service_type || '').prop('readonly', true);
                  setStatusBadge('#client_info_status', response.concet.status);



              },
              error: function(xhr) {
                  console.error('Error loading question:', xhr.responseText);
                  toastr.error('Failed to load question data');
                  $('#add_consent_modal').modal('hide');
              }
          });
      }
      // Add this event handler for option deletion
      $(document).on('click', '.remove-option', function() {
          const $optionItem = $(this).closest('.option-item');

          // Mark as deleted but keep in DOM
          $optionItem.addClass('deleted');
          $optionItem.hide();

          // Optional: Add visual feedback
          toastr.info('Option will be removed when you save changes');
      });

      function resetQuestionForm() {
            // Clear all questions
            $('#questionsTableBody').empty();
          $('#service_type').empty().append('<option selected disabled value="">Select One</option>');
            // Add first question and trigger its change event
            addQuestion();
            $('#questionsTable .question-row:first .answer-type').trigger('change');

            // Reset form fields
            $('#questionForm')[0].reset();

            // Reinitialize Select2 for all selects
            $('.required-select, .answer-type').select2({
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#formContainer')
            });
            $('.required-select, .status-type').select2({
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#formContainer')
            });
        }
        // Clear error message for a field
        function clearError($field) {
          if ($field.is('select')) {
            $field.next('.select2-container').next('.error-message').remove();
          } else {
            $field.next('.error-message').remove();
          }
        }

      $(document).on('change', '.option-required', function() {
          const $select = $(this);
          const $optionItem = $select.closest('.option-item');

          // Remove error message and is-invalid class for this specific field
          $optionItem.find('.error-message-option').remove();
          $select.removeClass('is-invalid');
          if ($select.hasClass('select2-hidden-accessible')) {
              $select.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
          }


      });
      function showValidationErrors(errors) {

          // Clear existing error messages
          $('.error-text, .error-message-container, .error-message-option, .error-message-global').remove();
          $('.is-invalid').removeClass('is-invalid');

          // Track handled fields
          const handledFields = new Set();

          // Map data-row to formData index, accounting for readonly skips
          const $rows = $('.question-row').get().sort((a, b) => {
              return parseInt($(a).data('row')) - parseInt($(b).data('row'));
          });
          const rowToIndexMap = {};
          let formDataIndex = 0;
          $($rows).each(function(index) {
              const $row = $(this);
              if ($row.find('textarea').prop('readonly')) {
                  return;
              }
              rowToIndexMap[parseInt($row.data('row'))] = formDataIndex++;
          });

          $.each(errors, function(key, messages) {
              if (handledFields.has(key)) return;
              handledFields.add(key);

              // Humanize the error message
              const humanizedMessage = messages[0]
                  .replace(/questions\.\d+\./g, '')
                  .replace(/options\.\d+\./g, '')
                  .replace(/name/g, 'option text')
                  .replace(/field is required/g, 'is required')
                  .replace(/must be optional or required/g, 'must be Optional or Required');

              // Handle question array errors
              if (key.startsWith('questions.')) {
                  const parts = key.split('.');
                  const index = parseInt(parts[1]);
                  const field = parts[2];

                  const $row = $($rows).filter(function() {
                      if ($(this).find('textarea').prop('readonly')) return false;
                      const rowIndex = parseInt($(this).data('row'));
                      return rowToIndexMap[rowIndex] === index;
                  });

                  if ($row.length) {
                      if (parts.length > 3 && parts[2] === 'options') {
                          const optionIndex = parseInt(parts[3]);
                          const optionField = parts[4];
                          const $optionsRow = $row.next('.options-row');
                          if ($optionsRow.length) {
                              $optionsRow.show();
                              $row.find('.toggle-options i').removeClass('fa-chevron-down').addClass('fa-chevron-up');

                              const $optionItem = $optionsRow.find('.option-item').eq(optionIndex);
                              if ($optionItem.length) {
                                  const $error = $(`
                                      <div class="error-message-option" id="error-${index}-${optionIndex}-${optionField}">
                                          <div class="error-text text-danger">${humanizedMessage}</div>
                                      </div>
                                  `);
                                  // Place error after the option-required select or its Select2 container
                                  const $select = $optionItem.find('.option-required');
                                  if ($select.length) {
                                      if ($select.hasClass('select2-hidden-accessible')) {
                                          const $select2Container = $select.next('.select2-container');
                                          if ($select2Container.length) {
                                              $select2Container.after($error);
                                          } else {
                                              console.warn('Select2 container not found, appending to option-item');
                                              $optionItem.append($error);
                                          }
                                      } else {
                                          $select.after($error);
                                      }
                                  } else {
                                      console.warn('option-required select not found, appending to option-item');
                                      $optionItem.append($error);
                                  }

                                  // Debug the placement
                                  console.log(`Error added for ${key} at option-item ${optionIndex} for question ${index}:`, {
                                      optionItemHtml: $optionItem.html(),
                                      errorElement: $error[0],
                                      selectExists: $optionItem.find('.option-required').length > 0,
                                      select2Exists: $optionItem.find('.select2-container').length > 0,
                                      errorPosition: $error.position()
                                  });

                                  $optionItem.find(`[name$="[${optionField}]"]`).addClass('is-invalid');
                              } else {
                                  console.warn(`Option item ${optionIndex} not found for question ${index}`);
                              }
                          } else {
                              console.warn(`Options row not found for question ${index}`);
                          }
                      } else {
                          const $field = $row.find(`[name$="[${field}]"]`);
                          if ($field.length) {
                              const $errorContainer = $('<div>', { class: 'error-message-container' });
                              const $error = $('<div>', { class: 'error-text text-danger', text: humanizedMessage });
                              $errorContainer.append($error);

                              if ($field.is('select')) {
                                  $field.next('.select2-container').after($errorContainer);
                              } else {
                                  $field.after($errorContainer);
                              }
                              $field.addClass('is-invalid');
                          } else {
                              console.warn(`Field ${field} not found for question ${index}`);
                          }
                      }
                  } else {
                      console.warn(`Question row not found for index ${index}`);
                  }
              } else {
                  const $field = $(`[name="${key}"]`);
                  if ($field.length) {
                      const $error = $('<div>', { class: 'error-text text-danger', text: humanizedMessage });
                      if ($field.is('select')) {
                          $field.next('.select2-container').after($error);
                      } else {
                          $field.after($error);
                      }
                      $field.addClass('is-invalid');
                  } else {
                      if (!$('.error-message-global').length) {
                          $('#formContainer').prepend(
                              $('<div>', { class: 'error-message-global text-danger', text: humanizedMessage })
                          );
                      }
                  }
              }
          });

          // Verify all errors are still present after rendering
          setTimeout(() => {
              $('.error-message-option').each(function() {
                  console.log('Remaining error:', {
                      id: $(this).attr('id'),
                      html: $(this).html(),
                      position: $(this).position(),
                      parent: $(this).parent().attr('class')
                  });
              });
          }, 100);
      }

      // Clear errors on input/select change
      $(document).on('input change', 'input, select, textarea', function() {
          const $field = $(this);
          $field.removeClass('is-invalid');
          $field.closest('.option-item').next('.error-message-option').remove();

          // For Select2 elements
          if ($field.is('select')) {
              $field.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
          }
      });

      // Initialize Select2 with change handler
      // Scoped to #formContainer (this page's Add Consent Modal form) — was
      // $('select') with no scoping and no dropdownParent at all, meaning
      // it re-initialized (or fought with) every select on the whole
      // Settings page, not just this modal's own fields, which is what
      // caused dropdowns misaligning site-wide on this page. dropdownParent
      // here matches the same #formContainer every other select2 call in
      // this modal already uses.
      $('#formContainer select').select2({
          width: '100%',
          dropdownParent: $('#formContainer')
      }).on('change', function() {
          $(this).removeClass('is-invalid');
          $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
          $(this).closest('.option-item').next('.error-message-option').remove();
      });

      $('#add_consent_modal').on('shown.bs.modal', function () {
          initAddConsentModalSelect2();
      });

      function addOption() {
          const $questionRow = $(this).closest('.options-container').closest('tr').prev('.question-row');
          const $optionsRow = $questionRow.next('.options-row');
          const $optionsList = $optionsRow.find('.options-list');
          const optionIndex = $optionsList.find('.option-item').length;
          const questionIndex = parseInt($questionRow.data('row'));

          if (!$optionsRow.length) {
              console.error(`No options-row found for question at data-row=${questionIndex}`);
              return;
          }

          const optionHtml = `
            <div class="option-item mb-2 d-flex align-items-center" data-option-id="">
              <input type="text" class="form-control form-control-sm" name="questions[${questionIndex}][options][${optionIndex}][name]" placeholder="Option ${optionIndex + 1}">
              <select name="questions[${questionIndex}][options][${optionIndex}][required]" class="form-select form-select-sm ms-2 option-required">
                <option value="" selected>select</option>
                <option value="required">Required</option>
                <option value="optional">Optional</option>
                <option value="none">None</option>
              </select>
              <select name="questions[${questionIndex}][options][${optionIndex}][status]" class="form-select form-select-sm ms-2 option-status_id">
                <option value="9" selected>Active</option>
                <option value="10">Inactive</option>
              </select>
              @can('SpaSetting-Delete')
                <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                  <i class="fas fa-trash"></i>
                </button>
              @endcan
            </div>
          `;

          $optionsList.append(optionHtml);
          const scrollContainer = $('#questionsTable_div');
          scrollContainer.scrollTop(scrollContainer[0].scrollHeight);

          // Reinitialize Select2 for the new select
          const $newSelect = $optionsList.find('.option-required').last();
          if (!$newSelect.hasClass('select2-hidden-accessible')) {
              $newSelect.select2({
                width: '100%',
                dropdownParent: $('#add_consent_modal')
              });
          }
      }

        // [Rest of the functions remain the same as previous implementation]
        function removeOption() {
          $(this).closest('.option-item').remove();
        }

        function handleAnswerTypeChange() {
          const $select = $(this);
          const $questionRow = $select.closest('.question-row');
          const $optionsRow = $questionRow.next('.options-row');
          const $toggleBtn = $questionRow.find('.toggle-options');
          const $toggleIcon = $toggleBtn.find('i');
          const answerType = $select.val();

          // RESET only this row
          $optionsRow.hide();
          $toggleBtn.hide();
          $toggleIcon.removeClass('fa-chevron-up').addClass('fa-chevron-down');

          // SHOW if radio/checkbox selected
          if (answerType === 'radio' || answerType === 'checkbox') {
              $toggleBtn.show();
              $optionsRow.show();
              $toggleIcon.removeClass('fa-chevron-down').addClass('fa-chevron-up');

              // Add default option if none exist
              if ($optionsRow.find('.option-item').length === 0) {
                  $optionsRow.find('.add-option-btn').trigger('click');
              }
          }
          else {
              $optionsRow.find('.option-item').remove(); // Clear options for text type
          }
      }



        function toggleOptions() {
          const $questionRow = $(this).closest('.question-row');
          const $optionsRow = $questionRow.next('.options-row');
          const wasVisible = $optionsRow.is(':visible');

          // Collapse all first
          $('#questionsTable .options-row').hide();
          $('#questionsTable .toggle-options i').removeClass('fa-chevron-up').addClass('fa-chevron-down');

          // Then toggle current if it wasn't visible
          if (!wasVisible) {
            $optionsRow.show();
            $(this).find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
          }
        }
        $('#add_consent_modal').on('hidden.bs.modal', function () {
          $(this).removeClass('right-slide');
          $('#consent_id').val('');
          $('#question_id').val('');
          $('#form_type').val('');

          // Optionally reset the submit button text too
          $('#create_question_btn').text('Save');
        });

        function addQuestion() {

          $('#add_consent_modal_title').text('Create Consent Form');

          const consentId = $('#consent_id').val();
          const questionId = $('#question_id').val();

          if (!consentId && !questionId) {
            $('#create_question_btn').text('Save');
          } else {
            $('#create_question_btn').text('Update');
          }

          const $tbody = $('#questionsTableBody');
          const rowCount = $tbody.find('tr.question-row').length + 1;

          // Collapse all option rows when adding new question
          $('#questionsTable .options-row').hide();
          $('#questionsTable .toggle-options i').removeClass('fa-chevron-up').addClass('fa-chevron-down');

          const $newRow = createQuestionRow(rowCount);
          $tbody.append($newRow);

          // Scroll the outer div to bottom
          const scrollContainer = $('#questionsTable_div');
          scrollContainer.scrollTop(scrollContainer[0].scrollHeight);
          // For the first row, ensure the change event is triggered
          if (rowCount === 1) {
              $newRow.find('.answer-type').trigger('change');
          }

          // Disable delete button if only one row exists
          if ($tbody.find('tr.question-row').length === 1) {
              $tbody.find('tr.question-row .delete-row').prop('disabled', true);
          }
        }

        function deleteQuestion() {
          const $questionRow = $(this).closest('.question-row');
          const $optionsRow = $questionRow.next('.options-row');
          const $tbody = $('#questionsTableBody');

          if ($tbody.find('tr.question-row').length > 1) {
            $questionRow.remove();
            $optionsRow.remove();

            // If only one row remains, disable its delete button
            if ($tbody.find('tr.question-row').length === 1) {
              $tbody.find('tr.question-row .delete-row').prop('disabled', true);
            }
          }
        }


      function concent_info(id, raw_title, raw_status, raw_create_by, raw_created_at, raw_updated_at, raw_description,raw_service_type,language,status_id)
      {
         blockUI(cardSection, 'Opening Concent Please Wait...');

          $.ajax({
              url: '/consent-data',
              type: 'GET',
              success: function(html) {
                  $('#consent-container').html(html);
              },
              error: function() {
                  $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
              }
          });
        // $('#loadingOverlay').fadeIn();
        $('#concent_info').modal({
          backdrop: 'static',
          keyboard: false
        });
        // Clear previous state
        $('#concent_title_right').text('');
        $('#concent_title_parent').text('');
        $('#concent_description_info').text('');
        $('#concent_type_info').text('');
        $('#concent_create_by').text('');
        $('#concent_created_at').text('');
        $('#concent_updated_at').text('');
        $('#client_info_status').removeClass('status-badge status-active status-inactive status-pending status-draft text-success text-danger text-warning text-secondary font-weight-bold').text('');

        // Set parent data
        $('#concent_title_right').text(raw_title || 'N/A');
        $('#concent_title_parent').text(raw_title || 'N/A');
        $('#concent_type_info').text(raw_service_type || 'N/A');
        $('#concent_description_info').text(raw_description || 'N/A');
        $('#concent_updated_by').text(raw_create_by || 'N/A');

        $('#concent_create_by').text(raw_create_by || 'N/A');
        $('#concent_create_by').text(raw_create_by || 'N/A');
        $('#concent_language').text(language);

        get_log_parent();
        setStatusBadge('#client_info_status', raw_status);


        // Clear and destroy any previous DataTable
        if ($.fn.DataTable.isDataTable('#concentDetailsTable')) {
          $('#concentDetailsTable').DataTable().clear().destroy();
          $('#concentDetailsTable tbody').off('click'); // Unbind click events
        }
         // Clear and destroy any previous DataTable
        if ($.fn.DataTable.isDataTable('#concentDetailsTable')) {
            $('#concentDetailsTable').DataTable().clear().destroy();
            $('#concentDetailsTable tbody').off('click'); // Unbind click events
        }

        // Ensure table container has relative positioning for overlay
        $('#tableContainer').css('position', 'relative');

        // Temporarily remove sticky-top to prevent header from showing over loader
        $('#concentDetailsTable thead').removeClass('sticky-top');

        // Add table-specific loading overlay
        const loaderHtml = `
            <div id="tableLoader" style="
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 1);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1000;
            ">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        `;
        $('#tableContainer').append(loaderHtml);



        // Initialize DataTable
        const table = $('#concentDetailsTable').DataTable({
              ajax: {
                url: `/concent_show_single/${id}`,
                dataSrc: 'question',
              },
              beforeSend: () => {
                  blockUI(cardSection, 'opeing Please Wait...');
              },
              complete: () => {
                  // Wait 3 seconds before unblocking

              },

              columns: [
                { data: null, render: (data, type, row, meta) => meta.row + 1 }, // Row count
                { data: 'question' },
                {
                  data: 'required',
                  render: function(data, type, row) {
                    return data == 1 ? 'Yes' : 'No';
                  }
                },
                { data: 'type' },
                {
                  data: 'status',
                  className: "text-center",
                  render: function(data) {
                    const statusText = data || 'N/A';
                    return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
                  }
                },
                {
                  data: 'num_options',
                  render: function(data, type, row) {
                    if (type !== 'display') return data;
                    return data == 0 ? 'N/A' : data;
                  }
                },
                {
                      data: 'id',
                      render: function (data, type, row) {
                          // Determine if the Edit button should be disabled based on raw_status
                          const isDisabled = row.statuses_id === 10 ? 'disabled' : '';

                          return `
                              <button class="btn btn-sm btn-outline-primary edit-btn" onclick="editQuestion(${data})" ${isDisabled}>
                                  <i class="fa-solid fa-pen"></i>
                              </button>
                              <button class="btn btn-sm btn-outline-primary toggle-info-btn" data-id="${data}">
                                  <i class="fa-solid fa-plus"></i>
                              </button>
                          `;
                      }
                  }

              ],
              columnDefs: [
                {
                  targets: [1, 2, 3, 5],
                  createdCell: (td, cellData, rowData, row, col) => {
                    $(td).addClass('editable-cell')
                        .attr('data-id', rowData.id)
                        .attr('data-field', table.column(col).dataSrc());
                  },
                },
                {
                  targets: 6,
                  orderable: false,
                },
              ],
              paging: false,
              searching: false,
              lengthChange: false,
              info: false,
              autoWidth: false,
              scrollX: true,
              scrollY: '400px',
              scrollCollapse: true,
              initComplete: function(settings, json) {
                // $('#loadingOverlay').fadeOut();
              },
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

                }            
            });

        const concentModal = $('#concent_info');
        concentModal.off('shown.bs.modal.concentDetailsFix').on('shown.bs.modal.concentDetailsFix', function () {
            table.columns.adjust().draw(false);

            const $container = $(table.table().container());
            const $scrollBody = $container.find('.dataTables_scrollBody');
            const $scrollHead = $container.find('.dataTables_scrollHead');

            $scrollBody.off('scroll.concentDetailsFix').on('scroll.concentDetailsFix', function () {
                $scrollHead.scrollLeft(this.scrollLeft);
            });
        });

        const $concentDetailsCollapse = $('#concentDetailsCollapse');
        const $concentDetailsToggle = $('#concentDetailsAccordionToggle');
        const $concentDetailsHeaderTitle = $('#concentDetailsHeaderTitle');
        const getConcentHeaderSummary = function () {
          const language = ($('#concent_language').text() || '').trim() || 'N/A';
          const title = ($('#concent_title_parent').text() || '').trim() || 'N/A';
          return `Language: ${language}, Title: ${title}`;
        };
        $concentDetailsCollapse
          .off('show.bs.collapse.concentInfo hide.bs.collapse.concentInfo')
          .on('show.bs.collapse.concentInfo', function () {
            $concentDetailsHeaderTitle.text('Basic Information');
            $concentDetailsToggle.html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
          })
          .on('hide.bs.collapse.concentInfo', function () {
            $concentDetailsHeaderTitle.text(getConcentHeaderSummary());
            $concentDetailsToggle.html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
          });


        // Inline editing for table rows
        $('#concet_id_edit').val(id);
        $('#concentDetailsTable tbody').on('click', '.toggle-info-btn', function () {


          const button = $(this);
          const tr = button.closest('tr');
          const row = table.row(tr);
          const questionId = button.data('id');

          if (row.child.isShown()) {
            // Hide child row
            row.child.hide();
            tr.removeClass('shown');
            button.find('i').removeClass('fa-minus').addClass('fa-plus');
          } else {
            // Show loading while fetching details
            row.child('<div class="text-center p-2">Loading...</div>').show();
            tr.addClass('shown');
            button.find('i').removeClass('fa-plus').addClass('fa-minus');

            $.ajax({
              url: `/concent_question_option_info/${questionId}`,
              method: 'GET',
              success: function(response) {
                const options = response.data;
                if (!options || options.length === 0) {
                  row.child('<div class="text-muted px-3 py-2">No options available</div>').show();
                  return;
                }

                // Generate HTML content for child row
                let html = `
                  <div class="px-3 py-2  d-flex justify-content-center">
                    <table class="table table-sm table-bordered mb-0" id="optionsTable" style="width: 70%;">
                      <thead class="table-light">
                      <tr>
                        <th>#</th>
                        <th>Choice</th>
                        <th>Specify Box</th>
                        <th>Status</th>
                      </tr>
                      </thead>
                      <tbody>
                `;

                options.forEach((opt, index) => {
                  let status = opt.status || 'N/A';
                  html += `
                    <tr>
                      <td>${index + 1}</td>
                      <td>${opt.name || 'N/A'}</td>
                      <td>${opt.required_text || 'No'}</td>
                      <td><span class="${getStatusBadgeClass(status)}">${status}</span></td>
                    </tr>
                  `;
                });


                html += '</tbody></table></div>';


                // Replace loading with actual content
                row.child(html).show();
                $('#optionsTable thead th').css('text-transform', 'none');


              },
              error: function(xhr) {
                row.child('<div class="text-danger px-3 py-2">Failed to load data</div>').show();
                console.error(xhr.responseText);
              }
            });
          }
        });
        // Show the modal
        $('#concent_info').modal('show');
        setTimeout(() => {
           $('#tableLoader').remove();
            unblockUI(cardSection);
        }, 3000);
      }

  // function setminilog(actions, targetPosition) {
  //     var list = '';
  //     var icons = ''
  //     var reason = '';
  //     var addedclass = '';
  //     $(targetPosition).html('');
  //     $.each(actions, function(index, value) {
  //         switch (value.status) {
  //             case 'Draft':
  //                 icons = 'secondary timeline-point';
  //                 addedclass = 'text-secondary';
  //                 break;
  //             case 'Created':
  //                 icons = 'secondary timeline-point';
  //                 addedclass = 'text-secondary';
  //                 break;
  //             case 'Edited':
  //                 icons = 'warning timeline-point';
  //                 addedclass = 'text-warning';
  //                 break;
  //             case 'Active':
  //                 icons = 'success timeline-point';
  //                 addedclass = 'text-success';
  //                 break;
  //             case 'Reviewed':
  //                 icons = 'success timeline-point';
  //                 addedclass = 'text-success';
  //                 break;
  //             case 'Void':
  //                 icons = 'danger timeline-point';
  //                 addedclass = 'text-danger';
  //                 reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
  //                 break;
  //             case 'Undo Void':
  //                 icons = 'danger timeline-point';
  //                 addedclass = 'text-danger';
  //                 break;
  //             case 'Back to Draft':
  //                 icons = 'secondary timeline-point';
  //                 addedclass = 'text-secondary';
  //                 reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
  //                 break;
  //             case 'Confirmed':
  //                 icons = 'success timeline-point';
  //                 addedclass = 'text-success';
  //                 break;
  //             case 'Invoice Pending':
  //                 icons = 'warning timeline-point';
  //                 addedclass = 'text-warning';
  //                 break;
  //             case 'Verify':
  //                 icons = 'success timeline-point';
  //                 addedclass = 'text-success';
  //                 break;
  //             case 'Rejected':
  //                 icons = 'danger timeline-point';
  //                 addedclass = 'text-danger';
  //                 reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
  //                 break;
  //             case 'In Progress':
  //                 icons = 'primary timeline-point';
  //                 addedclass = 'text-primary';
  //                 break;
  //             case 'Check-in, for Triage':
  //                 icons = 'warning timeline-point';
  //                 addedclass = 'text-warning';
  //                 reason = '<p class="text-muted">' + value.reason ? value.reason : '' + '.</p>';
  //                 break;
  //             case 'Undo Checkin':
  //                 icons = 'warning timeline-point';
  //                 addedclass = 'text-warning';
  //                 reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
  //                 break;
  //             case 'Absent on Call':
  //                 icons = 'danger timeline-point';
  //                 addedclass = 'text-danger';
  //                 break;
  //             case 'Verified':
  //                 icons = 'warning timeline-point';
  //                 addedclass = 'text-warning';
  //                 break;
  //             case 'Back to Verified':
  //                 icons = 'warning timeline-point';
  //                 addedclass = 'text-warning';
  //                 break;
  //             case 'Submitted':
  //                 icons = 'success timeline-point';
  //                 addedclass = 'text-success';
  //                 break;
  //             case 'Assigned Physician, for Treatment':
  //                 icons = 'primary timeline-point';
  //                 addedclass = 'text-primary';
  //                 reason = '<p class="text-muted">' + value.reason + '.</p>';
  //                 break;
  //             case 'Assigned Physician, for Triage':
  //                 icons = 'primary timeline-point';
  //                 addedclass = 'text-primary';
  //                 reason = '<p class="text-muted">' + value.reason + '.</p>';
  //                 break;
  //             case 'Rescheduled':
  //                 icons = 'secondary timeline-point';
  //                 addedclass = 'text-secondary';
  //                 break;
  //             case 'Expired':
  //                 icons = 'danger timeline-point';
  //                 addedclass = 'text-danger';
  //                 value.user = 'Automatic';
  //                 break;
  //             default:
  //                 icons = 'primary timeline-point';
  //                 addedclass = 'text-primary';
  //                 break;
  //         }
  //         list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
  //             icons +
  //             ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 ' +
  //             addedclass + '">' + value.action +
  //             '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
  //             '</br></span><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
  //             .time + '</span>' + reason + '</div></li>';
  //         reason = '';
  //     });
  //     $(targetPosition).append(list);
  //     setTimeout(function() {
  //         $(targetPosition).parent().scrollTop(0)
  //     }, 200);
  // }
      function setminilog(actions, targetPosition) {
              var list = '';
              var icons = ''
              var reason = '';
              var addedclass = '';
              $(targetPosition).html('');
              $.each(actions, function(index, value) {
                  switch (value.status) {
                      case 'Draft':
                          icons = 'secondary timeline-point';
                          addedclass = 'text-secondary';
                          break;
                      case 'Created':
                      case 'Added':
                          icons = 'secondary timeline-point';
                          addedclass = 'text-success';
                          break;
                      case 'Updated':
                      case 'Edited':
                          icons = 'warning timeline-point';
                          addedclass = 'text-warning';
                          break;
                      case 'Active':
                          icons = 'success timeline-point';
                          addedclass = 'text-success';
                          break;
                      case 'Reviewed':
                          icons = 'success timeline-point';
                          addedclass = 'text-success';
                          break;
                      case 'Void':
                          icons = 'danger timeline-point';
                          addedclass = 'text-danger';
                          reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
                          break;
                      case 'Undo Void':
                          icons = 'danger timeline-point';
                          addedclass = 'text-secondary';
                          break;
                      case 'Back to Draft':
                          icons = 'secondary timeline-point';
                          addedclass = 'text-secondary';
                          reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
                          break;
                      case 'Confirmed':
                          icons = 'success timeline-point';
                          addedclass = 'text-success';
                          break;
                      case 'Invoice Pending':
                          icons = 'warning timeline-point';
                          addedclass = 'text-warning';
                          break;
                      case 'Verify':
                          icons = 'success timeline-point';
                          addedclass = 'text-success';
                          break;
                      case 'Rejected':
                          icons = 'danger timeline-point';
                          addedclass = 'text-danger';
                          reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                          break;
                      case 'In Progress':
                          icons = 'primary timeline-point';
                          addedclass = 'text-primary';
                          break;
                      case 'Check-in, for Triage':
                          icons = 'warning timeline-point';
                          addedclass = 'text-warning';
                          reason = '<p class="text-muted">' + value.reason ? value.reason : '' + '.</p>';
                          break;
                      case 'Undo Checkin':
                          icons = 'warning timeline-point';
                          addedclass = 'text-warning';
                          reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                          break;
                      case 'Absent on Call':
                          icons = 'danger timeline-point';
                          addedclass = 'text-danger';
                          break;
                      case 'Verified':
                          icons = 'warning timeline-point';
                          addedclass = 'text-warning';
                          break;
                      case 'Back to Verified':
                          icons = 'warning timeline-point';
                          addedclass = 'text-warning';
                          break;
                      case 'Submitted':
                          icons = 'success timeline-point';
                          addedclass = 'text-success';
                          break;
                      case 'Assigned Physician, for Treatment':
                          icons = 'primary timeline-point';
                          addedclass = 'text-primary';
                          reason = '<p class="text-muted">' + value.reason + '.</p>';
                          break;
                      case 'Assigned Physician, for Triage':
                          icons = 'primary timeline-point';
                          addedclass = 'text-primary';
                          reason = '<p class="text-muted">' + value.reason + '.</p>';
                          break;
                      case 'Rescheduled':
                          icons = 'secondary timeline-point';
                          addedclass = 'text-secondary';
                          break;
                      case 'Expired':
                          icons = 'danger timeline-point';
                          addedclass = 'text-danger';
                          value.user = 'Automatic';
                          break;
                      default:
                          icons = 'primary timeline-point';
                          addedclass = 'text-primary';
                          break;
                  }
                  list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                      icons +
                      ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">' + value.action +
                      '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                      '</br></span><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                      .time + '</span>' + reason + '</div></li>';
                  reason = '';
              });
              $(targetPosition).append(list);
              setTimeout(function() {
                  $('#monthDetailsTable').columns.adjust().draw(); // Adjust columns after data load
              }, 200);
      }
      var id_info, raw_title_info, raw_statusid_info, raw_descriptionid_info;

      function range_info(id, raw_title, raw_status, raw_description,status_id)
      {
        id_info=id;
        raw_title_info =raw_title;
        raw_statusid_info =raw_status;
        raw_descriptionid_info = raw_description;
        status_id_info = status_id;

        blockUI(cardSection, 'Opening range information Please Wait...');


        $('#range_info').modal({
          backdrop: 'static',
          keyboard: false
        });
        // Clear previous state

        $('#range_name_parent').text('');
        $('#range_description_info').text('');

        $('#range_info_status').removeClass('status-badge status-active status-inactive status-pending status-draft text-success text-danger text-warning text-secondary font-weight-bold').text('');

        // Set parent data
        $('#range_title_right').text(raw_title || 'N/A');

        $('#range_name_parent').text(raw_title || 'N/A');

        $('#range_description_info').text(raw_description || 'N/A');





        setStatusBadge('#range_info_status', raw_status);
          if (raw_status.startsWith('Void')) {
              // This handles all void types like 'voidverified' or 'voiddraft'


              $('#voidButton').hide();

              $('#undovoidButton').show();


          }
          else {
              $('#voidButton').show();

              $('#undovoidButton').hide();

          }

        // Clear and destroy any previous DataTable
        if ($.fn.DataTable.isDataTable('#rangeDetailsTable')) {
          $('#rangeDetailsTable').DataTable().clear().destroy();
          $('#rangeDetailsTable tbody').off('click'); // Unbind click events
        }
         // Clear and destroy any previous DataTable
        if ($.fn.DataTable.isDataTable('#rangeDetailsTable')) {
            $('#rangeDetailsTable').DataTable().clear().destroy();
            $('#rangeDetailsTable tbody').off('click'); // Unbind click events
        }

        // Ensure table container has relative positioning for overlay
        $('#tableContainer_range').css('position', 'relative');

        // Temporarily remove sticky-top to prevent header from showing over loader
        $('#rangeDetailsTable thead').removeClass('sticky-top');

        // // Add table-specific loading overlay
        // const loaderHtml = `
        // <div id="tableLoader_range" style="
        //     position: absolute;
        //     top: 0;
        //     left: 0;
        //     width: 100%;
        //     height: 100%;
        //     background: rgba(255, 255, 255, 1);
        //     display: flex;
        //     align-items: center;
        //     justify-content: center;
        //     z-index: 1000;
        // ">
        //     <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
        //     <span style="margin-left: 10px; font-size: 1rem; color: black;">Loading Please Wait...</span>
        // </div>
        // `;

        // $('#tableContainer_range').append(loaderHtml);



            $.ajax({
              url: `/range_show_information/${id}`,
              method: 'GET',
              success: function(response) {

                  console.log(response.actions);
                  window.rangeInfoActions = response.actions || [];

                   setminilog(window.rangeInfoActions, '#range_minilog');

                      },
                      error: function(xhr) {

                        console.error(xhr.responseText);
                      }
            });

        // Initialize DataTable
         const table = $('#rangeDetailsTable').DataTable({
            destroy: true,
            processing: true,

            ajax: {
                url: `/range_show_information/${id}`,
                dataSrc: 'range_details',
                beforeSend: function () {
                    blockUI(cardSection, 'Opening Please Wait...');
                },
                complete: function () {
                    unblockUI(cardSection);
                }
            },

            columns: [
                {
                    data: null,
                    render: (data, type, row, meta) => meta.row + 1
                },
                { data: 'from' },
                { data: 'to' },
                { data: 'commission' },
                  {
                    data: 'status',
                    className: "text-center",
                    render: function (data) {
                      const statusText = data || 'N/A';
                      return `<span class="${getStatusBadgeClass(statusText)}">${statusText}</span>`;
                    }
                  }
                // ,
                // {
                //     data: 'id',
                //     orderable: false,
                //     render: function (data, type, row) {
                //         const isDisabled = row.statuses_id === 10 ? 'disabled' : '';

                //         return `
                //             <button class="btn btn-sm btn-outline-primary edit-btn"
                //                 onclick="editQuestion(${data})"
                //                 ${isDisabled}>
                //                 <i class="fa-solid fa-pen"></i>
                //             </button>
                //         `;
                //     }
                // }
            ],

            paging: false,
            searching: false,
            lengthChange: false,
            info: false,
            autoWidth: false,
            scrollX: true,
            scrollY: '400px',
            scrollCollapse: true
        });



        // Inline editing for table rows
        $('#range_id_edit').val(id);

        const modal = $('#range_info');

        modal.off('shown.bs.modal.rangeDetailsFix').on('shown.bs.modal.rangeDetailsFix', function () {
            table.columns.adjust().draw(false);

            const $container = $(table.table().container());
            const $scrollBody = $container.find('.dataTables_scrollBody');
            const $scrollHead = $container.find('.dataTables_scrollHead');

            $scrollBody.off('scroll.rangeDetailsFix').on('scroll.rangeDetailsFix', function () {
                $scrollHead.scrollLeft(this.scrollLeft);
            });
        });

        if (!modal.hasClass('show')) {
            modal.modal('show');
        }

        setTimeout(() => {
          //  $('#tableLoader_range').remove();
            unblockUI(cardSection);
        }, 3000);
      }
      $('#editRangeBtn').on('click', function() {
          const id = $(this).data('id') || $('#range_id_edit').val(); // Assume ID is set via data-id or hidden input
          if (!id) {
            toastr.error('No Range ID Found');
            return;
          }



          editRange(id);
      });

      $(document).on('click', '#voidButton, #undovoidButton', function () {
          const $btn = $(this);
          const action = $btn.data('action'); // void | undo-void
          const range_id = $('#range_id_edit').val();

          // Map actions to SweetAlert config and dynamic messages
          const actionConfig = {
              'undo-void': { title: 'Undo Void', text: 'Are you sure you want to undo the void on this Range?', confirmText: 'Yes, Undo Void', waitMessage: 'Undoing Please Wait...', btnText: 'Undoing...' },
              'void': { waitMessage: 'Voiding Please Wait...', btnText: 'Voiding...' } // handled separately
          };

          // Common success handler
          function handleSuccess(res, originalHtml) {
              toastr.success(res.message, '', { timeOut: 1000, extendedTimeOut: 500 });
              $('#statusLabel').text(res.status);
              updateConsentButtons(res.status);
              setminilog(res.actions, '#range_minilog');

              if ($.fn.DataTable && $('#rangeDetailsTable').length) {
                  $('#rangeDetailsTable').DataTable().ajax.reload(null, false);
              }
              if ($.fn.DataTable && $('#range_table_main').length) {
                  $('#range_table_main').DataTable().ajax.reload(null, false);
              }

              $(' #voidButton, #undovoidButton').prop('disabled', false);
              $btn.html(originalHtml);
          }

          // Common error handler
          function handleError(originalHtml) {
              toastr.error('Failed to update status.');
              $('#voidButton, #undovoidButton').prop('disabled', false);
              $btn.html(originalHtml);
          }

          // AJAX request helper
          function sendConsentAjax(data, waitMessage, btnText) {
              const originalHtml = $btn.html();
              $btn.html(`<i class="fa fa-spinner fa-spin"></i> ${btnText}`);
              $(' #voidButton, #undovoidButton').prop('disabled', true);

              $.ajax({
                  url: '/range/' + range_id + '/status',
                  method: 'POST',
                  data: data,
                  beforeSend: () => blockUI(cardSection, waitMessage),
                  complete: () => unblockUI(cardSection),
                  success: function (res) {
                      if (res.success) handleSuccess(res, originalHtml);
                      else handleError(originalHtml);
                        $.ajax({
                              url: `/range_show_information/${id_info}`,
                              method: 'GET',
                              success: function(response) {

                                const range = response.range;

                                  $('#range_name_parent').text('');
                                  $('#range_description_info').text('');
                                  $('#range_name_parent').text(range.name || '').prop('disabled', false);
                                  $('#range_title_right').text(range.name || '').prop('disabled', false);

                                  $('#range_description_info').text(range.description || '').prop('disabled', false);
                                  range_info(id_info, range.name, range.status, range.description,);
                                  setStatusBadge('#range_info_status', range.status);

                                      },
                                      error: function(xhr) {

                                        console.error(xhr.responseText);
                                      }
                        });

                  },
                  error: function () {
                      handleError(originalHtml);
                  }
              });

          }

          if (action === 'void') {

              $('#confirmationModal').modal('show');
              $('#reason_box').show();
              $('#confirm_reason').val('');
              $('#confirm_reason-error').text('');

              $('#confirmButton').off('click').on('click', function () {
                  const reason = $('#confirm_reason').val().trim();
                  if (!reason) {
                      $('#confirm_reason-error').text('Reason is required.');
                      return;
                  }
                  sendConsentAjax({ _token: $('meta[name="csrf-token"]').attr('content'), action: action, reason: reason }, actionConfig['void'].waitMessage, actionConfig['void'].btnText);
                  $('#confirmationModal').modal('hide');
              });
          } else {
              // SweetAlert question mark icon styles
              if (!$('#custom-swal-question-icon').length) {
                  const styleContent = `
                      .swal2-icon.swal2-question {
                          border-radius: 50% !important;
                          width: 48px !important;
                          height: 48px !important;
                          display: flex !important;
                          align-items: center !important;
                          justify-content: center !important;
                          font-size: 24px !important;
                          background: #f8f9fa !important;
                          border: 2px solid #dee2e6 !important;
                          color: #6c757d !important;
                          box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
                      }
                      .swal2-icon.swal2-question .swal2-icon-content { font-weight: bold; }
                  `;
                  $('<style id="custom-swal-question-icon">' + styleContent + '</style>').appendTo('head');
              }

              const config = actionConfig[action] || { title: 'Confirm', text: `Are you sure you want to ${action} this consent?`, confirmText: 'Yes, Submit', waitMessage: 'Submitting Please Wait...', btnText: 'Processing...' };

              Swal.fire({
                  title: config.title,
                  text: config.text,
                  icon: 'question',
                  showCancelButton: true,
                  confirmButtonText: config.confirmText,
                  cancelButtonText: 'Cancel',
                  showCloseButton: false,
                  allowOutsideClick: false,
                  customClass: { confirmButton: 'btn btn-info', cancelButton: 'btn btn-danger' }
              }).then((result) => {
                  if (result.isConfirmed) {
                      sendConsentAjax({ _token: $('meta[name="csrf-token"]').attr('content'), action: action }, config.waitMessage, config.btnText);
                  } else {
                      $btn.prop('disabled', false);
                  }
              });
          }
      });

      function updateConsentButtons(status) {
          const safeStatus = (status || 'N/A').toString();
          setStatusBadge('#status_display_concent', safeStatus);

          // --- Buttons ---
          $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton,#submitedButton').hide();
          // Step 1: Normalize status string
          let lowerStatus = safeStatus.toLowerCase().trim(); // lowercase + trim

          // Step 2: Remove all spaces and parentheses
          let normalizedStatus = lowerStatus.replace(/\s+/g, '').replace(/[()]/g, '');

          // Step 3: Hide all buttons first
          $('#spQuestVerifyButton, #backToDraftButton, #submitedButton, #voidButton, #undovoidButton, #edit_concet_btn,#submitedButton').hide();

          // Step 4: Handle each type of status
          if (normalizedStatus === 'draft' || normalizedStatus === 'pending') {
              $('#spQuestVerifyButton').show();
              $('#voidButton').show();
              $('#edit_concet_btn').show();
          }
          else if (normalizedStatus === 'verified' || normalizedStatus === 'confirmed') {
              $('#backToDraftButton').show();
              $('#submitedButton').show();
              $('#voidButton').show();
              $('#edit_concet_btn').show();
          }
          else if (normalizedStatus === 'submitted') {
              $('#backToDraftButton').show();
              $('#voidButton').show();
              $('#edit_concet_btn').hide();
          }
          else if (normalizedStatus.startsWith('void')) {
              // This handles all void types like 'voidverified' or 'voiddraft'
              $('#backToDraftButton').show();
              $('#submitedButton').hide();
              $('#voidButton').hide();
              $('#edit_concet_btn').hide();
              $('#undovoidButton').show();

              // Optional: if you want different behavior for 'voiddraft' vs 'voidverified'
              if (normalizedStatus === 'voiddraft') {
                  // specific rules for void draft
              } else if (normalizedStatus === 'voidverified') {
                  // specific rules for void verified
              }
          }
          else {
              // fallback
              $('#edit_concet_btn').hide();
          }

      }


      // Edit concent button (for parent data, if needed)
      // Updated editConsent function
      function editQuestion(questionId) {

           blockUI(cardSection, 'Saving Please Wait...');
          $('#questionForm .is-invalid').removeClass('is-invalid');

          $('.error-text, .error-message-container, .error-message-global').remove();
                    // $('.is-invalid').removeClass('is-invalid');
          // Show modal with loading state
          $('#add_consent_modal').addClass('right-slide');
          // adjustDescriptionWidth();
          $('#add_consent_modal').modal('show');
          $('#questionsTableBody').html('<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>');

          $.ajax({
              url: `/concent_question_option_edit_data/${questionId}`,
              method: 'GET',
              success: function(response) {
                  if (!response || !response.concet || !response.question) {

                      toastr.error('Invalid data received from server');
                      $('#add_consent_modal').modal('hide');
                      return;
                  }


                  const { concet, question, options } = response;

                  // Scope (Service vs Category) is read from which id is
                  // actually set, not from service_type — that column now
                  // holds the real spa/salon/gym/clinic type (previously
                  // it held "service"/"category" itself, a mislabeled
                  // duplicate of this same information).
                  $('#consent_service_type_select').val(concet.service_type || '').prop('disabled', true).trigger('change');

                  if (concet.services_id) {
                      $('#select_service').prop('checked', true);
                      updateServiceTypeOptions_edit('service', concet.services_id, true);
                  }

                  if (concet.categories_id) {
                      $('#select_category').prop('checked', true);
                      updateServiceTypeOptions_edit('category', concet.categories_id, true);
                  }



                  // Update UI elements
                  $('#add_consent_modal_title').text('Edit Question');
                  $('#create_question_btn').text('Update');
                  $('#addQuestionBtn').hide();

                  // Set form type and IDs
                  $('#form_type').val('single');
                  $('#question_id').val(question.id);

                  $('#question_language').val(concet.language || '').prop('disabled', true).trigger('change');
                  $('#concent_title').val(concet.title || '').prop('disabled', true);
                  $('#concent_description').val(concet.description || '').prop('disabled', true);
                  $('#question_status').val(concet.status_id || '').prop('disabled', true).trigger('change');

                  $('#consent_id').val(concet.id || '');

                  // Create and populate single question row
                  const $tbody = $('#questionsTableBody');
                  $tbody.empty();

                  const $newRow = createQuestionRow(1);
                  $newRow.data('question-id', question.id);

                  if (question.status_id == 10) {
                    $newRow.find('.question-text').val(question.question || '').prop('readonly', true);
                    $newRow.find('.required-select')
                        .val((question.required && question.required.toLowerCase() === 'yes') ? 'yes' : 'no')
                        .trigger('change.select2')
                        .prop('disabled', true);
                    $newRow.find('.answer-type').val(question.type || 'text').prop('disabled', true);
                    $newRow.find('.status-type').val(question.status_id || '9').prop('disabled', true);
                } else {
                    $newRow.find('.question-text').val(question.question || '').prop('readonly', false);
                    $newRow.find('.required-select')
                        .val((question.required && question.required.toLowerCase() === 'yes') ? 'yes' : 'no')
                        .trigger('change.select2')
                        .prop('disabled', false);
                    $newRow.find('.answer-type').val(question.type || 'text').prop('disabled', false);
                    $newRow.find('.status-type').val(question.status_id || '9').prop('disabled', false);
                }

              // Add change event listener to .status-type to update option statuses
                  $newRow.find('.status-type').on('change', function() {
                      const newStatus = $(this).val();
                      const statusText = newStatus === '9' ? 'Active' : newStatus === '10' ? 'Inactive' : 'Unknown';
                      // Update all option status_id fields to match question status
                      const $optionsList = $newRow.next('.options-row').find('.options-list');
                      $optionsList.find('.option-status_id').val(newStatus).trigger('change');
                  });
                  // Handle options if question has them
                  if (question.type && ['radio', 'checkbox'].includes(question.type) && options && options.length > 0) {
                      const $optionsRow = $newRow.next('.options-row');
                      const $optionsList = $optionsRow.find('.options-list');
                      $optionsList.empty();

                      options.forEach((opt, optIndex) => {
                          $optionsList.append(`
                              <div class="option-item mb-2 d-flex align-items-center" data-option-id="${opt.id}">
                                  <input type="text" class="form-control form-control-sm"
                                        value="${opt.name || ''}"
                                        name="options[${optIndex}][name]">

                                  <select name="options[${optIndex}][required]"
                                          class="form-select form-select-sm ms-2 option-required">
                                                <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                                <option value="optional" ${opt.required === 'optional' ? 'selected' : ''}>Optional</option>
                                                <option value="none" ${opt.required === 'none' ? 'selected' : ''}>NV</option>

                                  </select>
                                  <select name="options[${optIndex}][status]"
                                          class="form-select form-select-sm ms-2 option-status_id">
                                    <option value="9" ${opt.status_id == 9 ? 'selected' : ''}>Active</option>
                                    <option value="10" ${opt.status_id == 10 ? 'selected' : ''}>Inactive</option>
                                  </select>

                                  @can('SpaSetting-Delete')
                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                  @endcan
                              </div>
                          `);
                      });

                      $optionsRow.show();
                      $newRow.find('.toggle-options').show();
                  }

                  $tbody.append($newRow);

                  // Initialize Select2
                  $newRow.find('.required-select, .answer-type').select2({
                      width: '100%',
                      minimumResultsForSearch: Infinity,
                      dropdownParent: $('#add_consent_modal .modal-content')
                  });
                  $newRow.find('.required-select, .status-type').select2({
                      width: '100%',
                      minimumResultsForSearch: Infinity,
                      dropdownParent: $('#add_consent_modal .modal-content')
                  });
              },
              error: function(xhr) {
                  console.error('Error loading question:', xhr.responseText);
                  toastr.error('Failed to load question data');
                  $('#add_consent_modal').modal('hide');
              }
          });
          update_ui_edit = questionId;
           unblockUI(cardSection);
      }




      $('#editParentBtn').on('click', function() {
          const id = $(this).data('id') || $('#concet_id_edit').val(); // Assume ID is set via data-id or hidden input
          if (!id) {
            toastr.error('No consent ID provided');
            return;
          }
          $('#add_consent_modal').addClass('right-slide');
          editParent(id);
      });


      $('#question_status').on('change', function() {
          const statusVal = $(this).val();
          const isActive = statusVal == '9';

          // Toggle title and description
          $('#concent_title, #concent_description').prop('readonly', !isActive);

          // Loop over each question row
          $('.question-row').each(function() {
              const $row = $(this);

              $row.find('.question-text').prop('readonly', !isActive);

              // Disable required-select, answer-type, and option-required
              $row.find('.required-select, .answer-type, .option-required')
                  .prop('disabled', !isActive)
                  .trigger('change.select2');

              // Set status-type value and disable it
              $row.find('.status-type')
                  .prop('disabled', !isActive)
                  .val(statusVal)
                  .trigger('change.select2');

              // Disable action buttons
              $row.find('.toggle-options, .delete-row').prop('disabled', !isActive);

              // Handle options row
              const $optionsRow = $row.next('.options-row');
              if ($optionsRow.is(':visible')) {
                  $optionsRow.find('input, select').prop('disabled', !isActive);
                  $optionsRow.find('.add-option-btn').prop('disabled', !isActive);
              }
          });
      });


      $(document).on('show.bs.modal', '.modal', function () {
        $('body').addClass('modal-open-lock');
        if (this.id === 'add_consent_modal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }
        if (this.id === 'concet_form_modal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }
      });

      $(document).on('hidden.bs.modal', '.modal', function () {
        // Check if there are still other modals open
        if ($('.modal.show').length === 0) {
          $('body').removeClass('modal-open-lock');
        }
      });

      function editParent(consentId) {
         blockUI(cardSection, 'Please Wait...');
          $('#questionForm .is-invalid').removeClass('is-invalid');


          // $('#questionForm')[0].reset();
                  $('.error-text, .error-message-container, .error-message-global').remove();
        $('#questionsTable thead th').css('text-transform', 'none');
        update_ui_edit = consentId;
        $('#add_consent_modal').addClass('right-slide');
          // Show modal with loading state
          // restoreDefaultLayout();
          $('#add_consent_modal').modal('show');
          $('#questionsTableBody').html('<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>');
          $('.required-select, .status-type').select2({
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#formContainer')
          });

          $.ajax({
              url: `/concent_show_multipe/${consentId}`,
              method: 'GET',
              success: function(response) {
                  // Validate response structure
                  if (!response || !response.concet) {
                      // console.error('Invalid response structure:', response);
                      toastr.error('Invalid data received from server');
                      $('#add_consent_modal').modal('hide');
                      return;
                  }

                  // Destructure response with default empty arrays
                  const { concet, questions = [], options = [] } = response;

                  // Update UI elements
                  $('#add_consent_modal_title').text('Edit Consent Form');
                  $('#create_question_btn').text('Update');
                  $('#addQuestionBtn').show();

                  // Set form type and IDs
                  $('#form_type').val('multiple');
                  $('#question_id').val('');
                  // Scope read from which id is actually set (see the
                  // single-question edit handler's own comment above) —
                  // service_type now holds the real type, not "service"/
                  // "category" anymore.
                  selectionType = concet.services_id ? 'service' : (concet.categories_id ? 'category' : null);
                  $('#consent_service_type_select').val(concet.service_type || '').trigger('change');

                  if(concet.status_id == 9) {
                              // Set consent info (editable)
                    $('#question_language').val(concet.language || '').prop('disabled', false).trigger('change');
                    $('#consent_service_type_select').prop('disabled', false);

                    $('#concent_title').val(concet.title || '').prop('disabled', false);
                      if (concet.services_id) {
                          $('#select_service').prop('checked', true);
                          updateServiceTypeOptions_edit('service', concet.services_id, false);
                      }

                      if (concet.categories_id) {
                          $('#select_category').prop('checked', true);
                          updateServiceTypeOptions_edit('category', concet.categories_id, false);
                      }

                    $('#concent_description').val(concet.description || '').prop('disabled', false);
                    $('#question_status').val(concet.status_id || '').prop('disabled', false).trigger('change');

                    $('#consent_id').val(concet.id || '');
                    // Group options by question ID with null checks
                    const optionsByQuestion = {};

                    if (Array.isArray(options)) {
                        options.forEach(opt => {
                            if (!opt || !opt.concet_spa_questions_id) return;
                            if (!optionsByQuestion[opt.concet_spa_questions_id]) {
                                optionsByQuestion[opt.concet_spa_questions_id] = [];
                            }
                            optionsByQuestion[opt.concet_spa_questions_id].push({
                                id: opt.id || null,
                                name: opt.name || '',
                                // required: opt.required === 'required' ? 'required' : 'optional',
                                required: opt.required === 'required'
                                            ? 'required'
                                            : (opt.required === 'none' ? 'NV' : 'optional'),

                                status_id: opt.status_id || ''
                            });
                        });
                    }

                    // Populate all questions
                    const $tbody = $('#questionsTableBody');
                    $tbody.empty();

                            if (Array.isArray(questions)) {
                                  questions.forEach((q, index) => {
                                      if (!q) return; // Skip if question is null/undefined

                                      const rowNumber = index + 1;
                                      const $newRow = createQuestionRow(rowNumber);
                                      $newRow.data('question-id', q.id || null);

                                      // Set question values with null checks
                                      // $newRow.find('.question-text').val(q.question || '');
                                      // $newRow.find('.required-select').val(q.required ? 'yes' : 'no');
                                      // $newRow.find('.answer-type').val(q.type || 'text');
                                      // $newRow.find('.status-type').val(q.status_id || 'text').trigger('change');
                                      if(q.status_id == 10) {
                                        $newRow.find('.question-text').val(q.question || '').prop('readonly', true);
                                        $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop('disabled', true);
                                        $newRow.find('.answer-type').val(q.type || 'text').prop('disabled', true);
                                        $newRow.find('.status-type').val(q.status_id || '9').prop('disabled', true);
                                        $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop('readonly', true);
                                        $newRow.find('.answer-type').val(q.type || 'text').prop('readonly', true);
                                        $newRow.find('.status-type').val(q.status_id || '9').prop('readonly', true); // Default to 'Active' if not set
                                      }
                                      else{
                                        $newRow.find('.question-text').val(q.question || '').prop('readonly', false);
                                        $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop('readonly', false);
                                        $newRow.find('.answer-type').val(q.type || 'text').prop('readonly', false);
                                        $newRow.find('.status-type').val(q.status_id || '9').prop('readonly', false); // Default to 'Active' if not set
                                        $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop('readonly', true);
                                        $newRow.find('.answer-type').val(q.type || 'text').prop('readonly', true);
                                        $newRow.find('.status-type').val(q.status_id || '9').prop('readonly', true); // Default to 'Active' if not set

                                      }
                                                $newRow.find('.status-type').on('change', function() {
                                const newStatus = $(this).val();
                                const statusText = newStatus === '9' ? 'Active' : newStatus === '10' ? 'Inactive' : 'Unknown';
                                // Update all option status_id fields to match question status
                                const $optionsList = $newRow.next('.options-row').find('.options-list');
                                $optionsList.find('.option-status_id').val(newStatus).trigger('change');
                            });
                            // Handle options if question has them
                            if (q.type && ['radio', 'checkbox'].includes(q.type)) {
                                const $optionsRow = $newRow.next('.options-row');
                                const $optionsList = $optionsRow.find('.options-list');
                                $optionsList.empty();

                                const questionOptions = optionsByQuestion[q.id] || [];
                                questionOptions.forEach((opt, optIndex) => {

                                    $optionsList.append(`
                                        <div class="option-item mb-2 d-flex align-items-center" data-option-id="${opt.id || ''}">
                                            <input type="text" class="form-control form-control-sm"
                                                  value="${opt.name || ''}"
                                                  name="questions[${rowNumber}][options][${optIndex}][name]">
                                            <select name="questions[${rowNumber}][options][${optIndex}][required]"
                                                    class="form-select form-select-sm ms-2 option-required">
                                                <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                                <option value="optional" ${opt.required === 'optional' ? 'selected' : ''}>Optional</option>
                                                <option value="none" ${opt.required === 'none' ? 'selected' : ''}>NV</option>


                                            </select>
                                            <select   name="questions[${rowNumber}][options][${optIndex}][status]"
                                                    class="form-select form-select-sm ms-2 option-status_id">
                                                <option value="9" ${opt.status_id == 9 ? 'selected' : ''}>Active</option>
                                                <option value="10" ${opt.status_id == 10 ? 'selected' : ''}>Inactive</option>
                                            </select>

                                            @can('SpaSetting-Delete')
                                              <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                                                  <i class="fas fa-trash"></i>
                                              </button>
                                            @endcan
                                        </div>
                                    `);
                                });

                                $optionsRow.show();
                                $newRow.find('.toggle-options').show();
                            }

                            $tbody.append($newRow);

                            // Initialize Select2 for this row
                            $newRow.find('.required-select, .answer-type').select2({
                                width: '100%',
                                minimumResultsForSearch: Infinity,
                                dropdownParent: $('#add_consent_modal .modal-content')
                            });
                            $newRow.find('.required-select, .status-type').select2({
                                width: '100%',
                                minimumResultsForSearch: Infinity,
                                dropdownParent: $('#add_consent_modal .modal-content')
                            });
                        });

                        // Enable delete buttons if more than one question
                        if (questions.length > 1) {
                            $('.delete-row').prop('disabled', false);
                        }
                    }
                  }
                  if(concet.status_id == 10) {
                      $('#question_language').val(concet.language || '').prop('disabled', true).trigger('change');
                      $('#consent_service_type_select').prop('disabled', true);

                      if (concet.services_id) {
                          $('#select_service').prop('checked', true);
                          updateServiceTypeOptions_edit('service', concet.services_id, true);
                      }

                      if (concet.categories_id) {
                          $('#select_category').prop('checked', true);
                          updateServiceTypeOptions_edit('category', concet.categories_id, true);
                      }
                    $('#concent_title').val(concet.title || '').prop('readonly', true);
                    $('#concent_description').val(concet.description || '').prop('readonly', true);
                    $('#question_status').val(concet.status_id || '').prop('disabled', false).trigger('change');

                    $('#consent_id').val(concet.id || '');
                    // Group options by question ID with null checks
                    const optionsByQuestion = {};

                    if (Array.isArray(options)) {
                        options.forEach(opt => {
                            if (!opt || !opt.concet_spa_questions_id) return;
                            if (!optionsByQuestion[opt.concet_spa_questions_id]) {
                                optionsByQuestion[opt.concet_spa_questions_id] = [];
                            }
                            optionsByQuestion[opt.concet_spa_questions_id].push({
                                id: opt.id || null,
                                name: opt.name || '',
                                required: opt.required ? 'required' : 'optional'
                            });
                        });
                    }

                    // Populate all questions
                    const $tbody = $('#questionsTableBody');
                    $tbody.empty();

                    if (Array.isArray(questions)) {
                        questions.forEach((q, index) => {
                            if (!q) return; // Skip if question is null/undefined

                            const rowNumber = index + 1;
                            const $newRow = createQuestionRow(rowNumber);
                            $newRow.data('question-id', q.id || null);

                            // Set question values with null checks
                            // $newRow.find('.question-text').val(q.question || '');
                            // $newRow.find('.required-select').val(q.required ? 'yes' : 'no');
                            // $newRow.find('.answer-type').val(q.type || 'text');
                            // $newRow.find('.status-type').val(q.status_id || 'text').trigger('change');

                              $newRow.find('.question-text').val(q.question || '').prop('readonly', true);
                              $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop('disabled', true);
                              $newRow.find('.answer-type').val(q.type || 'text').prop('disabled', true);
                              $newRow.find('.status-type').val(q.status_id || '9').prop('disabled', true);
                              $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop('readonly', true);
                              $newRow.find('.answer-type').val(q.type || 'text').prop('readonly', true);
                              $newRow.find('.status-type').val(10).prop('readonly', true); // Default to 'Active' if not set



                            // Handle options if question has them
                            if (q.type && ['radio', 'checkbox'].includes(q.type)) {
                                const $optionsRow = $newRow.next('.options-row');
                                const $optionsList = $optionsRow.find('.options-list');
                                $optionsList.empty();

                                const questionOptions = optionsByQuestion[q.id] || [];
                                questionOptions.forEach((opt, optIndex) => {

                                    $optionsList.append(`
                                        <div class="option-item mb-2 d-flex align-items-center" data-option-id="${opt.id || ''}">
                                            <input type="text" class="form-control form-control-sm"
                                                  value="${opt.name || ''}"
                                                  name="questions[${rowNumber}][options][${optIndex}][name]" disabled>
                                            <select name="questions[${rowNumber}][options][${optIndex}][required]"
                                                    class="form-select form-select-sm ms-2 option-required" disabled>
                                                <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                                <option value="optional" ${opt.required === 'optional' ? 'selected' : ''}>Optional</option>
                                                <option value="none" ${opt.required === 'none' ? 'selected' : ''}>NV</option>

                                            </select>
                                            <select name="questions[${rowNumber}][options][${optIndex}][status]"
                                                    class="form-select form-select-sm ms-2 option-status_id" disabled>
                                              <option value="9" ${opt.status_id === 9 ? 'selected' : ''}>Active</option>
                                              <option value="10" ${10 ? 'selected' : ''}>Inactive</option>
                                            </select>

                                            @can('SpaSetting-Delete')
                                              <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                                                  <i class="fas fa-trash"></i>
                                              </button>
                                            @endcan
                                        </div>
                                    `);
                                });

                                $optionsRow.show();
                                $newRow.find('.toggle-options').show();
                            }

                            $tbody.append($newRow);

                            // Initialize Select2 for this row
                            $newRow.find('.required-select, .answer-type').select2({
                                width: '100%',
                                minimumResultsForSearch: Infinity,
                                dropdownParent: $('#add_consent_modal .modal-content')
                            });
                            $newRow.find('.required-select, .status-type').select2({
                                width: '100%',
                                minimumResultsForSearch: Infinity,
                                dropdownParent: $('#add_consent_modal .modal-content')
                            });
                        });

                        // Enable delete buttons if more than one question
                        if (questions.length > 1) {
                            $('.delete-row').prop('disabled', false);
                        }
                    }
                  }
              },
              error: function(xhr) {
                  console.error('Error loading consent form:', xhr.responseText);
                  toastr.error('Failed to load consent form data');
                  $('#add_consent_modal').modal('hide');
              }
          });
         unblockUI(cardSection);

      }

      function editRange(rangeId) {
        blockUI(cardSection, 'Please Wait Initalizing Range...');
        $('#questionForm .is-invalid').removeClass('is-invalid');

        $('#banktitle').html('Edit Range');
          // $('#questionForm')[0].reset();
        $('.error-text-range').html('');
        // $('#rangeTableBody thead th').css('text-transform', 'none');
        update_ui_edit = rangeId;
        $('#savebutton_range').text('Update');
        $('#is_edit_range').val(1);

        $('#range_id').val(rangeId);

        if (window.matchMedia('(min-width: 768px)').matches) {
          $('#range_form').addClass('right-slide');
        } else {
          $('#range_form').removeClass('right-slide');
        }

        $('#range_form').modal('show');
          // $('#range_table_spa').html('<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>');
          // Add table-specific loading overlay
        // const loaderHtml = `
        //     <div id="tableLoader_range_edit" style="
        //         position: absolute;
        //         top: 0;
        //         left: 0;
        //         width: 100%;
        //         height: 100%;
        //         background: rgba(255, 255, 255, 1);
        //         display: flex;
        //         align-items: center;
        //         justify-content: center;
        //         z-index: 1000;
        //     ">
        //         <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        //             <span class="sr-only">Loading...</span>
        //         </div>
        //     </div>
        // `;
        // $('#range_table_main').append(loaderHtml);
          $('.status_range').select2({
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#formContainer_range')
          });

          $.ajax({
              url: `/range_show_information/${rangeId}`,
              method: 'GET',
              success: function(response) {

                  if (!response || !response.range) {
                      toastr.error('Invalid data received from server');
                      return;
                  }

                  const range = response.range;
                  const range_details = response.range_details || []; // ✅ DEFINE IT
                  const $tbody = $('#range_table_spa tbody');
                  $tbody.empty();
                      $('#range_name').val(range.name || '').prop('disabled', false);



                                      $('#description_range').val(range.description || '').prop('disabled', false);
                                      $('#status_range').val(range.status_id || '').prop('disabled', false).trigger('change');

                  // ✅ EDIT MODE: append existing rows
                  if (Array.isArray(range_details) && range_details.length) {
                    range_details.forEach((row, index) => {
                      $tbody.append(appendRangeRowEdit(row, index + 1));
                    });
                  } else {
                    // fallback: at least one empty row
                    addRangeRow();
                  }

                  // re-number rows after append
                  renumberRows();

              },
              error: function(xhr) {
                  console.error('Error loading range form:', xhr.responseText);
                  toastr.error('Failed to load range form data');
                  $('#range_form').modal('hide');
              }
          });

         unblockUI(cardSection);

      }

      $('#range_form').on('hidden.bs.modal', function () {
        $(this).removeClass('right-slide');
      });

      // function appendRangeRowEdit(rowData, index) {
      //           //  $('#tableLoader_range_edit').remove();

      //   const isDisabled = rowData.statuses_id === 10 ? 'disabled' : '';

      //   return `
      //     <tr data-id="${rowData.id}">
      //       <td style="font-weight:bold;width:3%;text-align:center;">${index}</td>

      //       <td style="width:21%;">
      //         <input type="number"
      //               name="ranges[from][]"
      //               class="from form-control"
      //               min="1"
      //               step="1"
      //               value="${rowData.from ?? ''}"
      //               ${isDisabled}>
      //       </td>

      //       <td style="width:21%;">
      //         <input type="number"
      //               name="ranges[to][]"
      //               class="to form-control"
      //               min="1"
      //               step="1"
      //               value="${rowData.to ?? ''}"
      //               ${isDisabled}>
      //       </td>

      //       <td style="width:21%;">
      //         <input type="number"
      //               name="ranges[commission][]"
      //               class="commission form-control"
      //               min="0"
      //               max="100"
      //               step="0.1"
      //               value="${rowData.commission ?? ''}"
      //               ${isDisabled}>
      //       </td>

      //       <td style="width:3%;text-align:center;">
      //         ${
      //           rowData.statuses_id === 10
      //             ? ''
      //             : `<button type="button"
      //                       class="btn btn-light btn-sm remove-tr"
      //                       title="Remove">
      //                 <i class="fa fa-times fa-lg text-danger"></i>
      //               </button>`
      //         }
      //       </td>

      //       <!-- hidden id for update -->
      //       <input type="hidden" name="ranges[id][]" value="${rowData.id}">
      //     </tr>
      //   `;
      //   //  $('#tableLoader_range').remove();
      // }
      function appendRangeRowEdit(rowData, index) {

          // Build the row HTML
          const $row = $(`
              <tr data-id="${rowData.id}">
                  <td style="font-weight:bold;width:3%;text-align:center;">${index}</td>

                  <td style="width:21%;">
                      <input type="number"
                            name="ranges[from][]"
                            class="from form-control"
                            min="1"
                            step="1"
                            value="${rowData.from ?? ''}">
                  </td>

                  <td style="width:21%;">
                      <input type="number"
                            name="ranges[to][]"
                            class="to form-control"
                            min="1"
                            step="1"
                            value="${rowData.to ?? ''}">
                  </td>

                  <td style="width:21%;">
                      <input type="number"
                            name="ranges[commission][]"
                            class="commission form-control"
                            min="0"
                            max="100"
                            step="0.1"
                            value="${rowData.commission ?? ''}">
                  </td>

                  <td style="width:15%;">
                      <select name="ranges[status][]"
                              class="form-select form-select-sm">
                          <option value="">-</option>
                          <option value="9" ${rowData.statuses_id == 9 ? 'selected' : ''}>Active</option>
                          <option value="10" ${rowData.statuses_id == 10 ? 'selected' : ''}>Inactive</option>
                      </select>
                  </td>

                  <td style="width:3%;text-align:center;">
                      @can('SpaSetting-Delete')
                        <button type="button"
                                class="btn btn-light btn-sm remove-tr"
                                title="Remove">
                            <i class="fa fa-times fa-lg text-danger"></i>
                        </button>
                      @endcan
                  </td>

                  <!-- hidden id for update -->
                  <input type="hidden" name="ranges[id][]" value="${rowData.id}">
              </tr>
          `);

          // Initialize Select2 for the status dropdown
          const $statusSelect = $row.find('select[name="ranges[status][]"]').select2({
              minimumResultsForSearch: -1,
              width: '100%',
              dropdownParent: $('#formContainer_range')
          });

          // Allow enabling/disabling inputs dynamically based on status
          $statusSelect.on('change', function() {
              const status = $(this).val();
              if (status == '10') {
                  // If Inactive selected → disable inputs
                var isedit_check=  $('#is_edit_range').val();
                  if(isedit_check == 1){
                    $row.find('input').prop('readonly', true);
                  }
                  else
                  {
                     $row.find('input').prop('disabled', true);
                  }
              } else {
                  // If Active selected → enable inputs
                  $row.find('input').prop('disabled', false);
              }
          });

          // Trigger initial state
          $statusSelect.trigger('change');

          return $row;
      }



        // Initialize toggle options functionality
        function initializeToggleOptions() {
            $(document).off('click', '.toggle-options').on('click', '.toggle-options', function() {
                const $questionRow = $(this).closest('.question-row');
                const $optionsRow = $questionRow.next('.options-row');
                const $icon = $(this).find('i');

                // Toggle the options row
                $optionsRow.toggle();

                // Toggle the icon
                if ($optionsRow.is(':visible')) {
                    $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                } else {
                    $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            });
        }
        function normalizeTitle(text) {
          // Remove prefix like "T.1 " or "T.12 " if present
          return text.replace(/^T\.\d+\s*/, '').trim();
        }

        function preview_concent(){

            $('#concet_form_modal').removeClass('right-slide');
            $('#concet_form_modal').modal('show');
            $('#concet_id_info').text('N/A');
            setStatusBadge('#status_display_concent', 'N/A');

          $.ajax({
              url: '/consent-data',
              type: 'GET',
              success: function(html) {
                  $('#consent-container').html(html);
              },
              error: function() {
                  $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
              }
          });


        }

        $('#concet_form_modal').on('hidden.bs.modal', function () {

          title='';

        });

        function preview_concent_info(){


          $('#concet_form_modal').addClass('right-slide');
          var title = $('#concent_title_parent').text();

          $('#concet_form_modal').modal('show');
          var client_id = $('#concet_id_edit').val();
          const currentStatus = $('#client_info_status').text().trim() || 'N/A';
          $('#concet_id_info').text(client_id ? `#${client_id}` : 'N/A');
          setStatusBadge('#status_display_concent', currentStatus);


        }
        var title='';
        $('#concet_form_modal').on('show.bs.modal', function () {

          title = $('#concent_title_parent').text().trim();

          console.log('Title to match:', title);
          if(title === '') {
            console.log('Title is empty, showing all sections');

            $('.consent-multi-section').show();
            $('.consent-single-section').show();
            // $('.consent-multi-section, .consent-single-section').removeAttr("style");
            // .css('display', '');

          }
          else{
            $('.consent-multi-section, .consent-single-section').hide();
          }


          $('.consent-multi-section').each(function () {
            var sectionTitle = normalizeTitle($(this).find('.consent-title').text());
            console.log('Multi-section normalized title:', sectionTitle);
            if (sectionTitle === title) {
              $(this).show();
            }
          });

          $('.consent-single-section').each(function () {
            var sectionTitle = normalizeTitle($(this).find('.consent-title').text());
            console.log('Single-section normalized title:', sectionTitle);
            if (sectionTitle === title) {
              $(this).show();
            }
          });
        });
      function get_log_parent(){
        $.ajax({
          url: '/parent-action',
          type: 'GET',
          dataType: 'json',
          success: function (response) {
            console.log(response); // Should log an array

            if (!Array.isArray(response)) {
              toastr.error('Expected an array of actions');
              return;
            }

            window.consentInfoActions = response || [];

            const $timeline = $('#pt_minilog');
            $timeline.empty(); // Clear previous timeline

            response.forEach(action => {
              const color = getStatusColor(action.status);
              const username = action.user_id ?? 'System';
              const time = action.time ?? '';
              const pagename = action.pagename ?? '';
              const status = action.status ?? 'N/A';

              const timelineItem = `
                <li class="timeline-item">
                  <span class="timeline-point ${color} timeline-point-indicator"></span>
                  <div class="timeline-header mb-sm-0 mb-0">
                    <h6 class="mb-0 ${color.replace('timeline-point-', 'text-')}">${status}</h6>
                    <span class="text-muted"><i class="fa-regular fa-user"></i> ${username}</span><br>
                    <span class="text-muted"><i class="fa-regular fa-clock"></i> ${time}</span><br>
                    <span class="text-muted"><i class="fa-regular fa-file-lines"></i> ${pagename}</span>
                  </div>
                </li>
              `;

              $timeline.append(timelineItem);
            });


          },
          error: function (xhr) {
            console.error(xhr.responseText);
            toastr.error('Failed to load actions');
          }
        });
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

      function viewActionRangeInformatoin() {
          const actions = window.rangeInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Range User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
              return;
          }

          setminilog(actions, '#universal-action-log-canvas');
      }

      function viewActionCommissionMonthInformatoin() {
          const actions = window.commissionMonthInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Commission Month User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
              return;
          }

          setminilog(actions, '#universal-action-log-canvas');
      }

      function viewActionTherapistRoleInformatoin() {
          const actions = window.therapistRoleInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Therapist Role User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
          } else {
              setminilog(actions, '#universal-action-log-canvas');
          }
      }

      function viewActionFloorInformatoin() {
          const actions = window.floorInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Floor User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
          } else {
              setminilog(actions, '#universal-action-log-canvas');
          }
      }

      function viewActionSpaRoomInformatoin() {
          const actions = window.spaRoomInfoActions || [];
          $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Room User Log Information');
          $("#action-log-universal-modal").modal('show');

          if (!actions.length) {
              $("#universal-action-log-canvas").html(
                  '<div class="text-center p-3 text-muted">No activity data found.</div>'
              );
          } else {
              setminilog(actions, '#universal-action-log-canvas');
          }
      }

      function getStatusColor(status) {
        switch ((status ?? '').toLowerCase()) {
          case 'draft': return 'timeline-point-warning';
          case 'waiting': return 'timeline-point-primary';
          case 'edited': return 'timeline-point-warning';
          case 'created': return 'timeline-point-secondary';
          case 'approved': return 'timeline-point-success';
          case 'rejected': return 'timeline-point-danger';
          default: return 'timeline-point-dark';
        }
      }
      document.addEventListener('DOMContentLoaded', function() {
          document.addEventListener('change', function(e) {
              const input = e.target.closest('.option-trigger');
              if (!input) return;

              // Handle Radio Buttons
              if (input.type === 'radio') {
                  const targetId = input.dataset.target;
                  if (!targetId) return;

                  // Hide all textareas in this radio group
                  document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
                      const otherId = radio.dataset.target;
                      if (otherId) document.getElementById(otherId).style.display = 'none';
                  });

                  // Show current radio's textarea
                  document.getElementById(targetId).style.display = 'block';
              }

              // Handle Checkboxes (only required ones)
              // else if (input.type === 'checkbox' && input.hasAttribute('data-required')) {
              //     const targetId = input.dataset.target;
              //     if (!targetId) return;

              //     const textareaContainer = document.getElementById(targetId);
              //     if (!textareaContainer) return;

              //     textareaContainer.style.display = input.checked ? 'block' : 'none';
              //     textareaContainer.querySelector('textarea').toggleAttribute('required', input.checked);
              // }
                  else if (input.type === 'checkbox' ) {
                  const targetId = input.dataset.target;
                  if (!targetId) return;

                  const textareaContainer = document.getElementById(targetId);
                  if (!textareaContainer) return;

                  textareaContainer.style.display = input.checked ? 'block' : 'none';
                  textareaContainer.querySelector('textarea').toggleAttribute('required', input.checked);
              }
          });

          // Initialize pre-selected options
          document.querySelectorAll('input[type="radio"].option-trigger:checked').forEach(radio => {
              const targetId = radio.dataset.target;
              if (targetId) document.getElementById(targetId).style.display = 'block';
          });

          // document.querySelectorAll('input[type="checkbox"].option-trigger[data-required]:checked').forEach(checkbox => {
          //     const targetId = checkbox.dataset.target;
          //     if (targetId) {
          //         document.getElementById(targetId).style.display = 'block';
          //         document.getElementById(targetId).querySelector('textarea').setAttribute('required', 'true');
          //     }
          // });
            document.querySelectorAll('input[type="checkbox"].option-trigger:checked').forEach(checkbox => {
              const targetId = checkbox.dataset.target;
              if (targetId) {
                  document.getElementById(targetId).style.display = 'block';
                  document.getElementById(targetId).querySelector('textarea').setAttribute('required', 'true');
              }
          });
      });

      document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('isEmployee');
        const userSelect = document.getElementById('users');
        const searchBox = document.getElementById('search_box');

        checkbox.addEventListener('change', function () {
          const isChecked = this.checked;
          userSelect.disabled = !isChecked;
          searchBox.style.display = isChecked ? 'block' : 'none';
        });
      });

  $('.addRanges').click(function () {
    $('#status').select2({
      minimumResultsForSearch: -1
    });
    j = 0;
    $('#range_name').val('');
    $('#description_range').val('');
    $('#status').val('Active');
    $('#range_table_spa tbody').empty();
    $('#range_id').val('');
    $('#is_edit_range').val('0');
    $('#status_range').val('9');

    $('#banktitle').html('Add Range');

    $('#savebutton_range').text('Save');
    $('#savebutton_range').prop('disabled', false);
    $('#name-error').html('');
    $('#description-error').html('');
    $('#status-error').html('');
    $('#range_form').modal('show');
  });

// Remove the class when closing the modal
$('#range_form').on('hidden.bs.modal', function () {
    $(this).removeClass('right-slide');
});


  // Use a unified add row function for range entries
$('#adds').off('click').on('click', function () {
  const $lastRow = $('#range_table_spa tbody tr:last');

  if ($lastRow.length && !isLastRangeRowValid($lastRow)) {
    notifyIncompleteRow($lastRow);
    return;
  }

  addRangeRow();
});

// Notify user about incomplete row
function notifyIncompleteRow($row) {
    const missingFields = [];

    // Remove previous highlight
    $row.removeClass('errorotable');
    $row.find('input, select').removeClass('border-danger').css('background-color', '');

    // Check input fields
    $row.find('input').each(function () {
        if (!$(this).val()) {
            missingFields.push('Field'); // or customize label
            $(this).addClass('border-danger').css('background-color', '#f8d7da');
        }
    });

    // Check status select (works with Select2 too)
    $row.find('select[name="ranges[status][]"]').each(function () {
        const val = $(this).val();
        if (!val || val === "") { // treat empty string as missing
            missingFields.push('Status');
            $(this).addClass('border-danger').css('background-color', '#f8d7da');
            // if using Select2, add class to the visible container too
            const select2Container = $(this).next('.select2-container');
            if (select2Container.length) {
                select2Container.find('.select2-selection').addClass('border-danger').css('background-color', '#f8d7da');
            }
        } else {
            $(this).removeClass('border-danger').css('background-color', '');
            const select2Container = $(this).next('.select2-container');
            if (select2Container.length) {
                select2Container.find('.select2-selection').removeClass('border-danger').css('background-color', '');
            }
        }
    });

    if (!missingFields.length) return; // nothing missing → exit

    // Show generic error
    toastr.error('Please fill the highlighted fields');

    // Focus first empty input or select
    const $firstMissing = $row.find('input, select').filter(function () {
        const val = $(this).val();
        return !val || val === "";
    }).first();

    if ($firstMissing.length) $firstMissing.focus();
}


// function notifyIncompleteRow($row) {
//   const rowIndex = $row.index() + 1;
//   const missingFields = [];

//   // Remove previous highlight
//   $row.removeClass('errorotable');

//   $row.find('input').each(function () {
//     const colName = $(this).attr('name');
//     const fieldLabel = colName.includes('from') ? 'From' :
//                        colName.includes('to') ? 'To' :
//                        colName.includes('commission') ? 'Commission' :
//                        'Field';

//     if (!$(this).val()) {
//       // Empty → highlight
//       missingFields.push(fieldLabel);
//       $(this).addClass('border-danger').css('background-color', '#f8d7da');
//     } else {
//       // Filled → remove highlight and reset background
//       $(this).removeClass('border-danger').css('background-color', '');
//     }
//   });

//   if (!missingFields.length) return; // nothing missing → exit

//   // Show generic error
//   toastr.error('Please fill the highlighted fields');

//   // Focus first empty input
//   $row.find('input').filter(function () {
//     return !$(this).val();
//   }).first().focus();
// }

// function notifyIncompleteRow($row) {
//   const rowIndex = $row.index() + 1;
//   const missingFields = [];

//   // Remove previous highlight
//   $row.removeClass('errorotable');

//   $row.find('input').each(function () {
//     const colName = $(this).attr('name');
//     const fieldLabel = colName.includes('from') ? 'From' :
//                        colName.includes('to') ? 'To' :
//                        colName.includes('commission') ? 'Commission' :
//                        'Field';

//     if (!$(this).val()) {
//       missingFields.push(fieldLabel);
//       $(this).addClass('border-danger').css('background-color', '#f8d7da');
//     } else {
//       $(this).removeClass('border-danger').css('background-color', '#f8d7da');
//     }
//   });

//   if (!missingFields.length) return;

//   // const msg = `Row ${rowIndex}: Please fill ${missingFields.join(', ')}`;


//   // toastr.error(msg);
//   toastr.error('Please fill the highlighted fields');
//   // $row.addClass('errorotable');

//   // Focus first empty input
//   $row.find('input').filter(function () {
//     return !$(this).val();
//   }).first().focus();
// }



  // Real-time input validation
  // $('#range_table_spa tbody').on('input', 'input', function () {
  //   const $row = $(this).closest('tr');
  //   const val = $(this).val();

  //   if (val) {
  //     $(this).removeClass('border-danger'); // remove red border
  //   }

  //   // If all inputs in the row are filled, remove row highlight
  //   let allFilled = true;
  //   $row.find('input').each(function () {
  //     if (!$(this).val()) allFilled = false;
  //   });

  //   if (allFilled) $row.removeClass('errorotable');
  // });
  $('#range_table_spa tbody').on('input change', 'input, select[name="ranges[status][]"]', function () {
    const $row = $(this).closest('tr');
    const val = $(this).val();

    // Remove red border on the current field if filled
    if (val && val !== "") {
        $(this).removeClass('border-danger').css('background-color', '');
        // If using Select2, also remove highlight from container
        const select2Container = $(this).next('.select2-container');
        if (select2Container.length) {
            select2Container.find('.select2-selection').removeClass('border-danger').css('background-color', '');
        }
    }

    // Check if all inputs AND status select are filled
    let allFilled = true;

    // Check inputs
    $row.find('input').each(function () {
        if (!$(this).val()) allFilled = false;
    });

    // Check status selects
    $row.find('select[name="ranges[status][]"]').each(function () {
        const val = $(this).val();
        if (!val || val === "") allFilled = false;
    });

    if (allFilled) $row.removeClass('errorotable');
});



// Check if row is valid
function isLastRangeRowValid($row) {
  let valid = true;
  $row.find('input').each(function () {
    if (!$(this).val()) valid = false;
  });
  return valid;
}



function addRangeRow() {
    const $tbody = $('#range_table_spa > tbody');
    const rowCount = $tbody.find('tr').length + 1;

    const lastRow = $tbody.find('tr:last');
    let lastToValue = null;
    if (lastRow.length) {
        const lastTo = lastRow.find('input.to').val();
        if (lastTo !== undefined && lastTo !== '') lastToValue = parseFloat(lastTo) + 1;
    }

    const newRow = `
    <tr>
        <td style="font-weight:bold;width:3%;text-align:center;">${rowCount}</td>
        <td style="width:21%;">
            <input type="number" name="ranges[from][]" class="from form-control" min="1" step="1" value="${lastToValue}" oninput="updateRangeTotals()"/>
        </td>
        <td style="width:21%;">
            <input type="number" name="ranges[to][]" class="to form-control" min="1" step="1" placeholder="To" oninput="updateRangeTotals()"/>
        </td>
        <td style="width:21%;">
            <input type="number" name="ranges[commission][]" class="commission form-control" min="0" max="100" step="0.1" placeholder="%" />
        </td>
        <td style="width:15%;">
            <select name="ranges[status][]" class="form-select form-select-sm">
                <option value='9'>Active</option>
                <option value='10'>Inactive</option>
            </select>
        </td>
        <td style="width:3%;text-align:center;">
            @can('SpaSetting-Delete')
              <button type="button" class="btn btn-light btn-sm remove-tr" title="Remove">
                  <i class="fa fa-times fa-lg text-danger"></i>
              </button>
            @endcan
        </td>
    </tr>
    `;

    $tbody.append(newRow);
        // Initialize Select2 for the new row
    $tbody.find('select[name="ranges[status][]"]').last().select2({
        minimumResultsForSearch: -1,
        width: '100%',
        dropdownParent: $('#formContainer_range')
    });
    renumberRows();
}


  $(document).on('click', '.remove-tr', function () {
    $(this).closest('tr').remove();
    renumberRows();
  });

  function renumberRows() {
    var ind;
    $('#range_table_spa > tbody tr').each(function (index, el) {
      $(this)
        .children('td')
        .first()
        .text((index += 1));
      $('#numberofItemsLbl').html(index);
      ind = index;
    });
    if (ind == 0) {
      $('.totalrownumber').hide();
    } else {
      $('.totalrownumber').hide();
    }
  }

  // Helper: format numbers to 2 decimals
  function formatNum(n) {
    return Number(n).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  // Show validation error for an input
  function showError(input, message) {
    const td = input.closest('td');
    td.addClass('bg-danger-subtle');
    input.css('background-color', '#f8d7da').focus();
    toastr.error(message, 'Validation Error');
  }

  // Validate a single range cell (from/to/commission)
  function validateRangeCell($input) {
    const $row = $input.closest('tr');
    const $from = $row.find('input.from');
    const $to = $row.find('input.to');
    const $percent = $row.find('input.commission');

    const fromVal = $from.val();
    const toVal = $to.val();
    const percentVal = $percent.val();

    // From < To
    if (($input.is($from) || $input.is($to)) && fromVal && toVal) {
      if (parseFloat(fromVal) >= parseFloat(toVal)) {
        $input.val('');
        showError($input, 'From must be less than To.');
        return;
      }
    }

    // Vertical validation vs previous row
    const $prev = $row.prev('tr');
    if ($prev.length) {
      const prevFrom = parseFloat($prev.find('input.from').val()) || 0;
      const prevTo = parseFloat($prev.find('input.to').val()) || 0;

      if ($input.is($from) && fromVal) {
        if (parseFloat(fromVal) <= prevFrom || parseFloat(fromVal) <= prevTo) {
          $input.val('');
          showError($input, 'From must be greater than previous range.');
          return;
        }
      }

      if ($input.is($to) && toVal) {
        if (parseFloat(toVal) <= prevTo) {
          $input.val('');
          showError($input, 'To must be greater than previous To.');
          return;
        }
      }
    }

    // Percentage uniqueness
    if ($input.is($percent) && percentVal) {
      let duplicate = false;
      $('#range_table_spa tbody tr').each(function () {
        const val = $(this).find('input.commission').val();
        if (val === percentVal && this !== $row[0]) duplicate = true;
      });
      if (duplicate) {
        $input.val('');
        showError($input, 'Percentage must be unique.');
      }
    }
  }

  // Clear visual errors on input
  $('#range_table_spa').on('input', 'input', function () {
    const $input = $(this);
    $input.closest('td').removeClass('bg-danger-subtle');
    $input.removeClass('is-invalid').css('background-color', '');
  });

  // Validate on blur / mouseleave
  $('#range_table_spa tbody').on('blur mouseleave', 'input', function () {
    validateRangeCell($(this));
  });


  // Validate and recompute totals on input
  function onRangeInput(el) {
    const $input = $(el);
    // validate this cell immediately
    validateRangeCell($input);
    // recompute totals if needed
    computeRangeTotals();
  }

  function computeRangeTotals() {
    const servicePrice = parseFloat($('#service_price_val_calc').val()) || 0;
    let totalFrom = 0, totalTo = 0, totalPercent = 0;
    let maxCommission = 0, maxRow = null;

    $('#range_table_spa tbody tr').each(function () {
      const $row = $(this);
      const from = parseFloat($row.find('input.from').val()) || 0;
      const to = parseFloat($row.find('input.to').val()) || 0;
      const percent = parseFloat($row.find('input.commission').val()) || 0;

      const earned = servicePrice * (percent / 100);

      totalFrom += from;
      totalTo += to;
      totalPercent += percent;
      if (earned > maxCommission) { maxCommission = earned; maxRow = $row; }
    });

    if ($('#totalfromQty').length) $('#totalfromQty').text(totalFrom);
    if ($('#totalToQty').length) $('#totalToQty').text(totalTo);
    if ($('#totalCommission_persent_range').length) $('#totalCommission_persent_range').text(totalPercent.toFixed(2) + ' %');

    $('#range_table_spa tbody tr').removeClass('table-success');
    if (maxRow) maxRow.addClass('table-success');
  }
// Save button
$('#savebutton_range').click(function () {
    const invalidRows = [];

    $('#range_table_spa tbody tr').each(function () {
      if (!isLastRangeRowValid($(this))) invalidRows.push($(this));
    });

    if (invalidRows.length) {
      invalidRows.forEach(row => notifyIncompleteRow(row));
      // toastr.error('Please complete all rows before saving.');
      return; // prevent submission
    }

    const $tbody = $('#range_table_spa > tbody');
    let hasError = false;
    $tbody.find('tr').removeClass('errorotable');

    $tbody.find('tr').each(function (index) {
        const $row = $(this);
        const fromVal = $row.find('input.from').val();
        const toVal = $row.find('input.to').val();
        const commissionVal = $row.find('input.commission').val();

        let emptyCols = [];
        if (!fromVal) emptyCols.push('From');
        if (!toVal) emptyCols.push('To');
        if (!commissionVal) emptyCols.push('Commission');

        if (emptyCols.length) {
            hasError = true;
            $row.addClass('errorotable');
            toastr.error(`Row ${index + 1}: Fill ${emptyCols.join(', ')}`);
            if (!fromVal) $row.find('input.from').focus();
            else if (!toVal) $row.find('input.to').focus();
            else $row.find('input.commission').focus();
            return false;
        }
    });

    if (hasError) return; // Stop AJAX if incomplete

    // If valid, send AJAX
    const is_edit = $('#is_edit_range').val();
    const registerForm = $('#range_register');
    const formData = registerForm.serialize();

    $.ajax({
        url: '/save_range',
        type: 'POST',
        data: formData,
        beforeSend: function () {
            const btnText = parseFloat(is_edit) === 0 ? 'Saving...' : 'Updating...';
            $('#savebutton_range').text(btnText).prop('disabled', true);
        },
        complete: function () {
            $('#savebutton_range').text(parseFloat(is_edit) === 0 ? 'Save' : 'Update').prop('disabled', false);
        },
        success: function (data) {
            if (data.errors) {
                for (let key in data.errors) {
                    $(`#${key}-error`).html(data.errors[key][0]);
                }
            } else if (data.emptyerror) {
                toastr.error('You must fill all From, To, and Commission values', 'Error');
            } else if (data.success) {
              //  range_info(id_info, raw_title_info, raw_statusid_info, raw_descriptionid_info,)

                toastr.success('Saved successfully', 'Success');
                if(is_edit == 1){

                  $.ajax({
                    url: `/range_show_information/${id_info}`,
                    method: 'GET',
                    success: function(response) {

                      const range = response.range;
                      console.log(range);
                        $('#range_name_parent').text('');
                        $('#range_description_info').text('');
                        $('#range_name_parent').text(range.name || '').prop('disabled', false);
                        $('#range_title_right').text(range.name || '').prop('disabled', false);

                        $('#range_description_info').text(range.description || '').prop('disabled', false);
                        setStatusBadge('#range_info_status', range.status);
                        range_info(id_info, range.name, range.status, range.description,)


                            },
                            error: function(xhr) {

                              console.error(xhr.responseText);
                            }

                  });


                }



                        closeRegisterModal();
                        $('#range_form').modal('hide');
                    }
        }
    });
});
function closeRegisterModal() {
    $('#range_name').val('');
    $('#description_range').val('');
    $('#status_range').val(9);
    $('#range_name-error').html('');
    $('#description_range-error').html('');
    $('#status_range-error').html('');
    $('#range_table_spa tbody').empty();
    $('#range_id').val('');
    $('#is_edit_range').val('0');
    $('.totalrownumber').hide();
    var rangeTable = $('#range_table_main').dataTable();
    rangeTable.fnDraw(false);
  }
  function rangeName_clear_error() {
    $('#range_name-error').html('');
  }
  function description_clear_error() {
    $('#description_range-error').html('');
  }

  function status_clear_error() {
    $('#status_range-error').html('');
  }
  </script>

@endsection
