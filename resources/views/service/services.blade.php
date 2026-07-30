@extends('layout.app1')
@section('title')
@endsection
@section('styles')
<link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">

{{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> --}}

<style>
      /* Kiosk Items — its own right-slide implementation (transform/
         transition only, reusing Bootstrap's .modal/.fade show-hide and
         backdrop machinery), same recipe as booking.blade.php's
         .assignment-material-issue-slide-modal. Wider than that one since
         this carries a multi-column items table, not a short field list. */
      .service-kiosk-items-slide-modal .modal-dialog {
          position: fixed;
          top: 0;
          right: 0;
          bottom: 0;
          margin: 0;
          width: 640px;
          max-width: 100vw;
          height: 100vh;
          transform: translateX(100%);
          transition: transform 0.3s ease-out;
      }

      .service-kiosk-items-slide-modal.show .modal-dialog {
          transform: translateX(0);
      }

      .service-kiosk-items-slide-modal .modal-content {
          height: 100%;
          border-radius: 0;
          display: flex;
          flex-direction: column;
      }

      .service-kiosk-items-slide-modal .modal-body {
          flex: 1 1 auto;
          overflow-y: auto;
      }

      @media (max-width: 767.98px) {
          .service-kiosk-items-slide-modal .modal-dialog {
              width: 100vw;
          }
      }

      /* Add/Edit Kiosk Item — same right-slide recipe, narrower since it's
         just a short form, stacked on top of the wider Kiosk Items panel
         (both stay open; Bootstrap layers the modal + its own backdrop). */
      .service-kiosk-item-form-slide-modal .modal-dialog {
          position: fixed;
          top: 0;
          right: 0;
          bottom: 0;
          margin: 0;
          width: 420px;
          max-width: 100vw;
          height: 100vh;
          transform: translateX(100%);
          transition: transform 0.3s ease-out;
      }

      .service-kiosk-item-form-slide-modal.show .modal-dialog {
          transform: translateX(0);
      }

      .service-kiosk-item-form-slide-modal .modal-content {
          height: 100%;
          border-radius: 0;
          display: flex;
          flex-direction: column;
      }

      .service-kiosk-item-form-slide-modal .modal-body {
          flex: 1 1 auto;
          overflow-y: auto;
      }

      @media (max-width: 767.98px) {
          .service-kiosk-item-form-slide-modal .modal-dialog {
              width: 100vw;
          }
      }

      .mr-half{
          margin-right: 0.250rem !important;
      }

      /* Capitalize First Letter of Table Headers */
      .preserve-case { text-transform: none !important; }

      /* Use title case for every table header, including DataTables wrappers. */
      table thead th,
      table thead th * {
        text-transform: capitalize !important;
      }

      /* Ingredients/Therapist table headers: prevent all-caps and use first-letter caps */
      #ingredientsTable.preserve-case thead th,
      #therapistTable.preserve-case thead th {
        text-transform: capitalize !important;
      }

      /* Formula info icons: improve first-tap response on touch devices */
      i.fa-circle-info.text-dark[onclick] {
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
      }

      /* serviceAddModal header: keep title left and code/status block at right */
      #serviceAddModal #service_modal_header {
        display: flex !important;
        align-items: center !important;
      }

      #serviceAddModal #add_service_modal_title {
        flex: 1 1 auto;
        min-width: 0;
        margin: 0 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      #serviceAddModal #service_code_header_wrap {
        flex: 0 1 auto;
        white-space: nowrap;
        font-size: 0.9rem;
        line-height: 1.1;
        max-width: 44vw;
        overflow: hidden;
        text-overflow: ellipsis;
        text-align: left !important;
        margin-left: 0 !important;
      }

      #serviceAddModal #service_code_header_text,
      #serviceAddModal #service_status_header_text {
        white-space: nowrap;
        font-weight: 700 !important;
      }

      #serviceAddModal #service_status_header_text {
        font-weight: 700 !important;
      }

      #serviceAddModal #service_modal_footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
      }

      /* Add Service Select2: keep dropdown above modal content/footer */
      #serviceAddModal .select2-container {
        width: 100% !important;
      }

      #serviceAddModal .select2-dropdown {
        z-index: 20010 !important;
      }

      /* Service info header: always show "Code, Status" format on all media */
      #service_ingridents_terapist_info_modal #info_add_service {
        display: inline-flex !important;
        align-items: center !important;
        gap: 0 !important;
        white-space: nowrap !important;
      }

      #service_ingridents_terapist_info_modal #info_add_service .info-add-service-label,
      #service_ingridents_terapist_info_modal #info_add_service .info-add-service-break {
        display: none !important;
      }

      #service_ingridents_terapist_info_modal #info_add_service #service_code_info_main::after {
        content: ", ";
      }

      #service_ingridents_terapist_info_modal #info_add_service #service_code_info_main:empty::after {
        content: "";
      }

      /* Service info footer: keep compact single-row action layout */
      #service_ingridents_terapist_info_modal .edit_service_closebutton_service {
        padding: 0.6rem 0.8rem !important;
        min-height: 0 !important;
      }

      /* Service info modal: keep label/value columns compact with a small breathing gap */
      #service_ingridents_terapist_info_modal .service-kv-table {
        width: auto !important;
        table-layout: auto !important;
        margin-bottom: 0 !important;
      }

      #service_ingridents_terapist_info_modal .service-kv-table td {
        padding-top: 0.2rem !important;
        padding-bottom: 0.2rem !important;
        vertical-align: middle !important;
        line-height: 1.32 !important;
      }

      #service_ingridents_terapist_info_modal .service-kv-table td:first-child {
        width: 1% !important;
        white-space: nowrap !important;
        padding-right: 0.45rem !important;
      }

      #service_ingridents_terapist_info_modal .service-kv-table td:nth-child(2) {
        padding-left: 0.12rem !important;
      }

      /* Service info values: slightly reduce boldness from strong bold to medium */
      #service_ingridents_terapist_info_modal .service-kv-table td:nth-child(2) span {
        font-weight: 600 !important;
      }

      /* Basic Information cards: add light top gap + inner breathing space */
      #service_ingridents_terapist_info_modal #service_collapse_content .card.shadow-none.border.m-0 {
        margin-top: 0.4rem !important;
      }

      #service_ingridents_terapist_info_modal #service_collapse_content .card.shadow-none.border.m-0 .card-body {
        padding-top: 0.7rem !important;
        padding-bottom: 0.7rem !important;
      }

      @media (min-width: 768px) {
        #service_ingridents_terapist.service-components-physical-cover {
          z-index: 20020 !important;
        }

        body #service_ingridents_terapist.service-components-physical-cover .modal-dialog,
        #service_ingridents_terapist.service-components-physical-cover .modal-dialog,
        #service_ingridents_terapist.service-components-physical-cover .modal-dialog.modal-xl.modal-dialog-scrollable {
          position: fixed !important;
          top: var(--service-cover-top, 0px) !important;
          left: var(--service-cover-left, 0px) !important;
          margin: 0 !important;
          width: var(--service-cover-width, 100vw) !important;
          max-width: var(--service-cover-width, 100vw) !important;
          height: var(--service-cover-height, 100dvh) !important;
          min-height: var(--service-cover-height, 100dvh) !important;
          max-height: var(--service-cover-height, 100dvh) !important;
        }

        body #service_ingridents_terapist.service-components-physical-cover .modal-content,
        #service_ingridents_terapist.service-components-physical-cover .modal-content {
          width: 100% !important;
          height: var(--service-cover-height, 100dvh) !important;
          min-height: var(--service-cover-height, 100dvh) !important;
          max-height: var(--service-cover-height, 100dvh) !important;
          border-radius: 0 !important;
          overflow: hidden !important;
          background: #fff !important;
        }
      }

      /* XL screens: increase formula/readout size to use available right-side space */
      @media (min-width: 1200px) {
        #service_ingridents_terapist_info_modal .service_sum_formula_line {
          font-size: 1.18rem !important;
          line-height: 1.45 !important;
          gap: 0.35rem 0.55rem !important;
        }

        #service_ingridents_terapist_info_modal #piece_service_info,
        #service_ingridents_terapist_info_modal #totalCostDisplay_main_info_2_bottom,
        #service_ingridents_terapist_info_modal #ingredient_terapist_toatal {
          font-size: 1.2rem !important;
          font-weight: 700 !important;
        }

        #service_ingridents_terapist_info_modal .service_sum_formula_line .service-sum-op {
          font-size: 1.15em !important;
        }
      }

      @media (min-width: 300px) and (max-width: 576px) {
        #serviceAddModal #service_modal_header {
          zoom: 1;
          padding: 0.45rem 0.60rem !important;
        }

        #serviceAddModal #add_service_modal_title {
          font-size: 1.15rem !important;
          max-width: 36vw;
        }

        #serviceAddModal #service_code_header_wrap {
          font-size: 0.95rem !important;
          max-width: 48vw;
        }

        #serviceAddModal #statusdisplay_add {
          font-size: 0.9rem !important;
          margin-right: 0.35rem !important;
        }
      }

      @media (min-width: 576px) and (max-width: 768px) {
        #serviceAddModal #service_modal_header {
          zoom: 1;
        }

        #serviceAddModal #add_service_modal_title {
          font-size: 1.08rem !important;
        }

        #serviceAddModal #service_code_header_wrap {
          font-size: 0.96rem !important;
          max-width: 46vw;
        }
      }
      #service_table_main_wrapper,
          #ingredientsTable_wrapper,
          .dataTables_wrapper {
              overflow: visible !important; /* Removes the scroll capability */
              padding: 0 !important;
              margin: 0 !important;
          }

      /* Add/Edit Service Components: keep Ingredients and Commission tables inside their own panels */
      #service_ingridents_terapist .service_componet_table_zoom,
      #service_ingridents_terapist .service_componet_table_zoom > [class*="col-"],
      #service_ingridents_terapist .service_componet_table_zoom fieldset.fset {
        min-width: 0 !important;
      }

      #service_ingridents_terapist .service_componet_table_zoom > [class*="col-"] {
        overflow-x: hidden !important;
      }

      #service_ingridents_terapist .service_componet_table_zoom fieldset.fset {
        max-width: 100% !important;
        overflow-x: hidden !important;
        overflow-y: visible !important;
      }

      /* Edit Service Components: reduce fieldset padding only; keep legends unchanged */
      #service_ingridents_terapist .modal-body > fieldset.fset,
      #service_ingridents_terapist .service_componet_table_zoom fieldset.fset {
        padding: 0.45rem 0.55rem 0.55rem !important;
        margin-bottom: 0.55rem !important;
      }

      #service_ingridents_terapist #ingredientsTable_div,
      #service_ingridents_terapist #therapistTable_div,
      #service_ingridents_terapist #therapistDiv_table,
      #service_ingridents_terapist #rangeTable_div,
      #service_ingridents_terapist #ingredientsTable_wrapper,
      #service_ingridents_terapist #therapistTable_wrapper,
      #service_ingridents_terapist #rangeTable_wrapper {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        overflow-y: visible !important;
        -webkit-overflow-scrolling: touch;
        box-sizing: border-box !important;
      }

      #service_ingridents_terapist .table-no-scroll,
      #service_ingridents_terapist .table-no-scroll .dataTables_scrollBody,
      #service_table_main_wrapper.table-no-scroll,
      #service_table_main_wrapper.table-no-scroll .dataTables_scrollBody,
      #range_info .table-no-scroll,
      #range_info .table-no-scroll .dataTables_scrollBody {
        overflow-x: hidden !important;
        overflow-y: hidden !important;
      }

      #service_ingridents_terapist #ingredientsTable,
      #service_ingridents_terapist #therapistTable,
      #service_ingridents_terapist #rangeTable {
        margin-bottom: 0 !important;
      }

      #service_ingridents_terapist #rangeTable tbody tr.table-success > td {
        background-color: #d1e7dd !important;
      }

      #service_ingridents_terapist #ingredientsTable .ingredient-qty-cell {
        min-width: 90px !important;
        width: 90px !important;
      }

      #service_ingridents_terapist #ingredientsTable .ingredient-cost-cell {
        min-width: 100px !important;
        width: 100px !important;
      }

      #service_ingridents_terapist #ingredientsTable th {
        white-space: nowrap !important;
      }

      #service_ingridents_terapist #ingredientsTable th:nth-child(5),
      #service_ingridents_terapist #ingredientsTable td:nth-child(5) {
        min-width: 110px !important;
      }

      #service_ingridents_terapist #ingredientsTable th:nth-child(6),
      #service_ingridents_terapist #ingredientsTable td:nth-child(6) {
        display: none !important;
      }

      #service_ingridents_terapist #ingredientsTable th:nth-child(7),
      #service_ingridents_terapist #ingredientsTable td:nth-child(7) {
        min-width: 110px !important;
      }

      #service_ingridents_terapist #ingredientsTable .ingredient-number-input {
        min-width: 0 !important;
        width: 100% !important;
        max-width: 100%;
        box-sizing: border-box;
        font-variant-numeric: tabular-nums;
      }

      #service_ingridents_terapist #ingredientsTable th,
      #service_ingridents_terapist #ingredientsTable td,
      #service_ingridents_terapist #therapistTable th,
      #service_ingridents_terapist #therapistTable td,
      #service_ingridents_terapist #rangeTable th,
      #service_ingridents_terapist #rangeTable td {
        vertical-align: middle !important;
      }

      #service_table_main.dt-preload-hidden {
        visibility: hidden;
      }

      #service_table_main_wrapper > .row.mb-2.align-items-center {
          margin-bottom: 0.3rem !important;
      }

      /* Service Components (info modal): tighten gap between search/add toolbar and table */
      #main_servies_terapist_ingredient_wrapper > .row.align-items-center {
        margin-bottom: 0.2rem !important;
      }

      /* Child tables under service components: use first-letter caps for headers only */
      #main_servies_terapist_ingredient_wrapper .child-info table thead th {
        text-transform: capitalize !important;
      }

      #main_servies_terapist_ingredient_wrapper .child-info fieldset.fset {
        padding: 0.35rem 0.55rem 0.45rem !important;
        margin: 0.15rem 0 0.35rem !important;
      }

      #main_servies_terapist_ingredient_wrapper .child-info .table-responsive {
        margin-top: -0.1rem !important;
      }

      #main_servies_terapist_ingredient_wrapper .custom-search_info,
      #main_servies_terapist_ingredient_wrapper .add-btn-container {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
      }

      #service_table_main_wrapper .custom-search {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
        box-sizing: border-box !important;
        margin-bottom: 0.25rem !important;
        margin-top: 0.1rem !important;
      }

      #service_table_main_wrapper .service-inline-filters {
        margin-top: 0 !important;
        width: 100%;
      }

      #service_table_main_wrapper .service-inline-filters .service-filter-item {
        min-width: 0;
      }

      #service_table_main_wrapper .service-inline-filters .form-control,
      #service_table_main_wrapper .service-inline-filters .form-select {
        height: 38px !important;

        font-size: 0.95rem;

        border: 1px solid #b7bfcc !important;
        border-radius: 0.35rem !important;
        background: #fff !important;
        color: #3b4253 !important;
        box-shadow: none !important;
        width: 100% !important;
      }

      #service_table_main_wrapper .service-inline-filters .bootstrap-select {
        width: 100% !important;
        display: block !important;
        position: relative;
        z-index: 25;
      }

      #service_table_main_wrapper .service-inline-filters .bootstrap-select > .dropdown-toggle {
        height: 38px !important;
        border: 1px solid #b7bfcc !important;
        border-radius: 0.35rem !important;
        background: #fff !important;
        color: #3b4253 !important;
        font-size: 0.95rem !important;
      }

      #service_table_main_wrapper select.selectpicker,
      #service_table_main_wrapper .bootstrap-select > select {
        display: none !important;
      }

      #service_table_main_wrapper .bootstrap-select > .dropdown-toggle .check-mark,
      #service_table_main_wrapper .bootstrap-select > .dropdown-toggle .bs-ok-default {
        display: none !important;
      }

      #service_table_main_wrapper .bootstrap-select > .dropdown-toggle .filter-option-inner-inner {
        padding-left: 0 !important;
      }

      #service_table_main_wrapper .bootstrap-select .dropdown-menu {
        z-index: 3000 !important;
      }

      #service_table_main_wrapper .bootstrap-select .dropdown-menu {
        min-width: 100% !important;
      }

      @media (max-width: 768px) {
        #service_table_main_wrapper,
        #service_table_main_wrapper > .row,
        #service_table_main_wrapper .custom-search,
        #service_table_main_wrapper .service-inline-filters,
        #service_table_main_wrapper .service-filter-item,
        #service_table_main_wrapper .bootstrap-select {
          overflow: visible !important;
        }
      }

      @media (max-width: 576px) {
        #service_table_main_wrapper .service-filter-item {
          position: relative;
        }

        #service_table_main_wrapper .service-filter-item .bootstrap-select {
          position: relative !important;
        }

        #service_table_main_wrapper .service-filter-item .bootstrap-select .dropdown-menu {
          left: 0 !important;
          top: calc(100% + 2px) !important;
          bottom: auto !important;
          right: auto !important;
          width: 100% !important;
          min-width: 100% !important;
          max-width: 100% !important;
          transform: none !important;
          inset: auto auto auto 0 !important;
        }
      }


      /* STATUS BADGES */
      .status-badge {
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
      }


      /* Draft */
      .status-draft {
        background: #6c757d;
        color: #fff;
      }

      /* Pending */
      .status-pending {
        background: #f2994a;
        color: #fff;
        color: #fff;
      }


      /* Active */
      .status-active {
        background: #28c76f; /* green */
        color: #fff;
      }

      /* Inactive */
      .status-inactive {
        background: #ea5455; /* red */
        color: #fff;
      }

      .status-verified {
        background: #0d6efd;
        color: #fff;
      }

      .status-submitted {
        background: #20c997;
        color: #fff;
      }

      .status-void {
        background: #dc3545;
        color: #fff;
      }

      .status-return {
        background: #343a40;
        color: #fff;
      }

      .status-confirmed {
        background: #198754;
        color: #fff;
      }

      .status-cancelled,
      .status-canceled {
        background: #6c757d;
        color: #fff;
      }

      .status-expired {
        background: #fd7e14;
        color: #fff;
      }

      /* Consistent info-modal heading style */
      #range_info .modal-header .modal-title,
      #service_ingridents_terapist_info_modal .modal-header .modal-title,
      #service_ingridents_terapist .modal-header .modal-title {
        font-weight: 700;
        letter-spacing: 0.01rem;
        line-height: 1.2;
      }

      /* Range info header: keep title/status inline */
      #range_info #rangeStatusLabel {
        display: inline-flex;
        align-items: center;
        gap: 0;
        white-space: nowrap;
      }

      #range_info #rangeStatusLabel .header-status-break {
        display: none;
      }

      /* Edit Service Components: match info-card implementation */
      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-panel,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-panel {
        border: 1px solid #ebe9f1;
        border-radius: 0.5rem;
        background: transparent !important;
        box-shadow: 0 2px 8px rgba(34, 41, 47, 0.06);
        padding: 0;
      }

      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-section-title,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-section-title {
        position: relative;
        margin: 0;
        padding: 0.5rem 0.9rem;
        font-size: 0.92rem;
        line-height: 1.2;
        font-weight: 600;
        background: transparent !important;
      }

      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-section-title::after,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-section-title::after {
        content: "";
        position: absolute;
        left: 0.9rem;
        right: 0.9rem;
        bottom: 0;
        border-bottom: 1px solid #ebe9f1;
      }

      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-panel table,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-panel table {
        margin: 0;
        width: 100%;
        table-layout: auto;
      }

      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-panel-body,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-panel-body {
        padding: 0.75rem 0.9rem;
        background: transparent !important;
      }

      /* Add/Edit Service Components modal: mirror Service and Components Information modal cards */
      #service_ingridents_terapist .service-edit-card {
        border: 1px solid #ebe9f1;
        border-radius: 0.5rem;
        box-shadow: 0 2px 8px rgba(34, 41, 47, 0.06);
        background: #fff !important;
        overflow: hidden;
      }

      #service_ingridents_terapist .service-edit-card > .card-header {
        position: relative;
        border-bottom: 0 !important;
        padding: 0.5rem 0.9rem;
        background: transparent !important;
      }

      #service_ingridents_terapist .service-edit-card > .card-header::after {
        content: "";
        position: absolute;
        left: 0.9rem;
        right: 0.9rem;
        bottom: 0;
        border-bottom: 1px solid #ebe9f1;
      }

      #service_ingridents_terapist .service-edit-card > .card-header .card-title {
        margin: 0;
        font-size: 0.92rem;
        line-height: 1.2;
        font-weight: 600;
      }

      #service_ingridents_terapist .service-edit-card > .card-body {
        padding: 0.75rem 0.9rem;
      }

      #service_ingridents_terapist .service-edit-kv-table {
        width: 100%;
        table-layout: auto;
        margin-bottom: 0;
      }

      #service_ingridents_terapist .service-edit-kv-table td {
        padding-top: 0.2rem !important;
        padding-bottom: 0.2rem !important;
        vertical-align: middle !important;
        line-height: 1.32 !important;
      }

      #service_ingridents_terapist .service-edit-kv-table td:first-child {
        width: 1%;
        white-space: nowrap;
        padding-right: 0.6rem;
      }

      #service_ingridents_terapist .service-edit-kv-table td:last-child {
        width: auto;
        text-align: left;
      }

      #service_ingridents_terapist .service-edit-kv-table td:last-child label,
      #service_ingridents_terapist .service-edit-kv-table td:last-child span {
        margin-bottom: 0;
        font-weight: 600 !important;
      }

      #service_ingridents_terapist .service-edit-formula-block {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #ebe9f1;
      }

      #service_ingridents_terapist .service-edit-formula-block .service_sum_formula_line {
        justify-content: center;
        text-align: center;
      }

      @media (min-width: 1200px) {
        #service_ingridents_terapist .service-edit-formula-col {
          display: flex;
          align-items: center;
          justify-content: center;
          margin-bottom: 0 !important;
        }

        #service_ingridents_terapist .service-edit-formula-block {
          margin-top: 0;
          padding-top: 0;
          border-top: 0;
          width: 100%;
        }

        #service_ingridents_terapist .service-edit-formula-block .text-center {
          width: 100%;
        }
      }

      /* Remove large middle gap between label/value columns in Add/Edit Service Components info cards */
      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-panel table td:first-child,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-panel table td:first-child {
        width: 1%;
        white-space: nowrap;
        padding-right: 0.6rem;
        vertical-align: middle;
      }

      #service_ingridents_terapist #service_collapse_content_ingredet_terapist .service-edit-panel table td:last-child,
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-panel table td:last-child {
        width: auto;
        text-align: left;
        vertical-align: middle;
      }

      /* Add spacing under Active Service Component heading */
      #service_ingridents_terapist #service_terapist_ingredient_div .service-edit-section-title {
        margin-bottom: 0.25rem;
      }

      /* Range/Info action cards: underline with left-right gap */
      #range_info .card > .card-header {
        position: relative;
        border-bottom: 0 !important;
        padding: 0.5rem 0.9rem;
        font-size: 0.92rem;
        line-height: 1.2;
        font-weight: 600;
      }

      #range_info .card > .card-header::after {
        content: "";
        position: absolute;
        left: 0.9rem;
        right: 0.9rem;
        bottom: 0;
        border-bottom: 1px solid #ebe9f1;
      }

      /* Service and Components Information modal card headers */
      #service_ingridents_terapist_info_modal #service_collapse_content .card > .card-header {
        position: relative;
        border-bottom: 0 !important;
        padding: 0.5rem 0.9rem;
        font-size: 0.92rem;
        line-height: 1.2;
        font-weight: 600;
      }

      #service_ingridents_terapist_info_modal #service_collapse_content .card > .card-header::after {
        content: "";
        position: absolute;
        left: 0.9rem;
        right: 0.9rem;
        bottom: 0;
        border-bottom: 1px solid #ebe9f1;
      }

      /* Keep "Active Service Component Information" title on one line on phones */
      @media (max-width: 768px) {
        #service_ingridents_terapist_info_modal #service_collapse_content .col-xl-6.col-lg-6.col-md-12.col-sm-12.col-12.mb-1:last-child .card-header .card-title {
          white-space: nowrap !important;
          overflow: hidden !important;
          text-overflow: ellipsis !important;
          display: block !important;
          max-width: 100% !important;
        }
      }

      /* Reduce specific Active Service Component heading on very small screens */
      @media (max-width: 500px) {
        .service-active-components-header .card-title {
          font-size: 1.1rem !important;
          line-height: 1.1 !important;
        }
        .service-information-header .card-title {
          font-size: 1.1rem !important;
          line-height: 1.1 !important;
        }
        /* #header_service_ingridents_terapist_info_modal  {
          font-size: 1.1rem !important;
          line-height: 1. !important;
        }
          #service__modal_title_info  {
          font-size: 1.1rem !important;
          line-height: 1. !important;
        } */
      }

      /* Range info modal slide-in from right */
      #range_info.fade .modal-dialog.modal-slide-up {
        transform: translate3d(36px, 0, 0) !important;
        opacity: 0;
        transition: transform 0.28s ease-out, opacity 0.28s ease-out !important;
        will-change: transform, opacity;
      }

      #range_info.show .modal-dialog.modal-slide-up {
        transform: translate3d(0, 0, 0) !important;
        opacity: 1;
      }

      /* Hide formula helper labels across media */
      .formula-label-hide {
        display: none !important;
      }

      .vat-price-info {
        position: relative;
        cursor: pointer;
      }

      .vat-price-info .vat-price-tooltip {
        visibility: hidden;
        opacity: 0;
        position: absolute;
        bottom: calc(100% + 8px);
        left: 50%;
        transform: translateX(-50%);
        background: #1a1a1a;
        color: #fff;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.3;
        white-space: nowrap;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        transition: opacity .2s ease, visibility .2s ease;
        pointer-events: none;
      }

      .vat-price-info .vat-price-tooltip::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-top: 6px solid #1a1a1a;
      }

      .vat-price-info:hover .vat-price-tooltip,
      .vat-price-info:focus .vat-price-tooltip {
        visibility: visible;
        opacity: 1;
      }

      /* Formula helper popovers: hover on large devices, tap/click still works through JS */
      @media (min-width: 992px) {
        #service_ingridents_terapist_info_modal i.fa-circle-info.text-dark,
        #service_ingridents_terapist i.fa-circle-info.text-dark {
          font-size: 14px !important;
        }

        #service_ingridents_terapist_info_modal i.fa-circle-info.text-dark > span:first-child,
        #service_ingridents_terapist i.fa-circle-info.text-dark > span:first-child,
        #service_ingridents_terapist_info_modal .service-info-tooltip-content,
        #service_ingridents_terapist .service-info-tooltip-content {
          font-size: 14px !important;
          line-height: 1.5 !important;
          padding: 14px 18px !important;
          border-radius: 8px !important;
        }

        #service_ingridents_terapist_info_modal i.fa-circle-info.text-dark:hover > span,
        #service_ingridents_terapist i.fa-circle-info.text-dark:hover > span,
        #service_ingridents_terapist_info_modal i.fa-circle-info.text-dark:focus > span,
        #service_ingridents_terapist i.fa-circle-info.text-dark:focus > span {
          visibility: visible !important;
          opacity: 1 !important;
        }
      }

      @media (min-width: 992px) {
        #commionsadd_edit_service_componet_sum {
          font-size: 11px !important;
          line-height: 14px !important;
          width: 14px !important;
          height: 14px !important;
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          vertical-align: middle !important;
        }

        #commionsadd_edit_service_componet_sum > span:first-child {
          font-size: 11px !important;
          line-height: 1.5 !important;
        
        }
      }

      @media (max-width: 768px) {
        #service_ingridents_terapist_info_modal .service-info-tooltip-content {
          font-size: 11px !important;
          line-height: 1.35 !important;
          padding: 10px 12px !important;
        }

        #service_ingridents_terapist_info_modal #top_profit_main_info > span:first-child {
          font-size: 11px !important;
          line-height: 1.35 !important;
          padding: 10px 12px !important;
        }
      }

      /* Range info table header responsiveness */
      #range_info #rangeDetailsTable thead th {
        white-space: nowrap;
        font-size: 0.9rem;
        padding-top: 0.55rem !important;
        padding-bottom: 0.55rem !important;
        vertical-align: middle;
      }

      @media (max-width: 768px) {
        #range_info #rangeDetailsTable thead th {
          font-size: 0.82rem;
          padding-top: 0.45rem !important;
          padding-bottom: 0.45rem !important;
        }
      }

      @media (max-width: 576px) {
        #range_info #rangeDetailsTable thead th {
          font-size: 0.76rem;
          padding-top: 0.38rem !important;
          padding-bottom: 0.38rem !important;
        }
      }
      #responsive-datatable,
      #responsive-datatable .card,
      #responsive-datatable .card-body,
      #service_table_main_wrapper {
          margin: 0 !important;
              padding: 0.1rem !important; /* 🔥 exactly what you want */

      }

      @media (min-width: 1000px) and (max-width: 1200px) {
        body #service_ingridents_terapist.show .modal-dialog.modal-xl {
          max-width: 1200px !important;
          width: 1000px !important;
          min-width: 0 !important;
        }
      }
      @media (min-width: 1300px){
            #service_ingridents_terapist_info_modal .modal-body {
              height: auto !important;
              max-height: calc(200vh - 250px); /* header + footer space */
              min-height: calc(110vh - 250px); /* header + footer space */
              overflow-y: auto !important;
              overflow-x: hidden !important;
              padding-bottom: 10px;
            }

          .service_collapse_content{
              zoom: 0.92;
            
            }
            .service_info_table_zoom{
              zoom: 0.92;
            
            }
      }
      @media (min-width: 1000px) and (max-width: 1300px) {
          #service_ingridents_terapist_info_modal .modal-body {
              height: auto !important;
              max-height: calc(200vh - 250px); /* header + footer space */
              min-height: calc(110vh - 250px); /* header + footer space */
              overflow-y: auto !important;
              overflow-x: hidden !important;
              padding-bottom: 10px;
            }

            .service_main_table_zoom{
              zoom: 0.95;
              font-size: 1rem;
            }
            .service_componet_table_zoom{
              zoom: 0.9;
              font-size: 1rem;
            }
            .service_info_table_zoom{
              zoom: 0.8;
              font-size: 1rem;
            }
            .service_main_table_zoom{
              zoom: 0.9;
              font-size: 1rem;
            }
            /* .service_info_table_header_zoom{
              zoom: 0.9;
              font-size: 1rem;
            } */
            .service_collapse_content{
              zoom: 0.90;
            
            }
            .service_info_table_zoom{
              zoom: 0.90;
            
            }
      }

      @media (min-width: 768px) and (max-width: 999px) {
        
              body #service_ingridents_terapist.show .modal-dialog.modal-xl {
                max-width: 1100px !important;
                width: 700px !important;
                min-width: 0 !important;
              }

            #service_ingridents_terapist_info_modal #service_code_info_main,
            #service_ingridents_terapist_info_modal #service_status_add {
                font-size: 1.10rem !important;
          
                font-weight: 700 !important;
                display: inline-block !important;
                vertical-align: middle !important;
              }

            #service_ingridents_terapist_info_modal .modal-dialog {
              margin: 0 auto !important;
              max-height: calc(200vh - 250px); /* header + footer space */

              display: flex;
              align-items: center;
              max-width: 100%;
            }

            #service_ingridents_terapist_info_modal .modal-content {
              width: 100%;
              height: auto !important;          /* important: avoid forced tall modal */
              min-height: calc(90vh - 250px); /* header + footer space */

              max-height: calc(200vh - 250px); /* header + footer space */
              overflow: hidden;
              overflow-x: hidden !important;
            }

            /* Scroll inside body, not whole modal */
            #service_ingridents_terapist_info_modal .modal-body {
              height: auto !important;
              max-height: calc(200vh - 250px); /* header + footer space */
              min-height: calc(110vh - 250px); /* header + footer space */
              overflow-y: auto !important;
              overflow-x: hidden !important;
              padding-bottom: 10px;
            }
            .service_main_table_zoom{
              zoom: 0.92;
              font-size: 1rem;
            }
            .service_collapse_content{
              zoom: 0.90;
              font-size: 1rem;
            }
            .service_info_table_zoom{
              zoom: 0.90;
              font-size: 1rem;
            }

            .edit_service {
              zoom: 0.8;
            }
            .closebutton_service {
              zoom: 0.8;
            }
            .service_info_table_header_zoom{
              zoom: 0.9;
              font-size: 1rem;
            }

      }

      @media (min-width: 300px) and (max-width: 576px) {

            .scroll-top {
              position: fixed !important;
              right: 0.75rem !important;
              bottom: calc(4.25rem + env(safe-area-inset-bottom)) !important;
              margin-top: 0 !important;
              zoom: 0.65;
              z-index: 1045;
            }
              #service_ingridents_terapist_info_modal .modal-body {
                height: auto !important;
                max-height: calc(200vh - 250px); header + footer space
                min-height: calc(300vh - 250px); /* header + footer space */
                overflow-y: auto !important;
                overflow-x: hidden !important;
                padding-bottom: 10px;
              }
              .service_componet_table_zoom_add_service {
                zoom: 0.9;
                display: flex;
                justify-content: start;
              }
              #add_edit_service_componet_sum {
                font-size: 18px; /* increase as needed */
              }

              #tot_terapist_label {
                margin: 0;
                padding: 0;
              }
              #lbl_add_edit_service_componet_sum {
                display: none;
              }
              #lbl_service_com_tot {
                display: none;
              }
              #add_edit_service_componet_sum {
                display: inline !important;
              }
              body #service_ingridents_terapist.show .modal-dialog.modal-xl {
                  max-width: 1100px !important;
                  width: 360px !important;
                  min-width: 0 !important;
              }

              .service_info_table_header_zoom{
                  zoom: 0.9;
                  font-size: 1rem;
                }
              #service_ingridents_terapist .modal-body {
                height: auto !important;
                min-height: 0 !important;
                max-height: calc(100vh - 170px) !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                padding-bottom: 10px;
              }
              .statuses_id_container{
                zoom: 1;
                /* font-size: 0.7rem; */
              }
              .service_componet_table_zoom{
                zoom: 0.8;
                /* font-size: 0.7rem; */
              }
              .service_collapse_content_ingredet_terapist_zoom{
                zoom: 0.8;
              /* font-size: 0.7rem; */
              }
              .service_terapist_ingredient_div{
                zoom: 0.8;
              /* font-size: 0.7rem; */
              }

              .service-header-compact{
                zoom: 0.7;
                /* font-size: 0.7rem; */
              }
              /* #service_ingridents_terapist #add_servicemodal_title_modal {
                display: none !important;
              } */
              #service_ingridents_terapist #info_service_componet_info_top_right {
                display: inline-flex !important;
                align-items: center !important;
                gap: 0 !important;
                white-space: nowrap !important;
              }
              #service_ingridents_terapist #info_service_componet_info_top_right .info-component-label,
              #service_ingridents_terapist #info_service_componet_info_top_right .info-component-sep {
                display: inline !important;
              }
              #service_ingridents_terapist #info_service_componet_info_top_right .info-component-break {
                display: none !important;
              }


              .service-header {
                  display: flex !important;
                  flex-direction: row !important;   /* force side by side */
                  justify-content: space-between;
                  align-items: center;
                  flex-wrap: nowrap; /* prevent wrapping */
              }
              .header-right {
                  text-align: right;
                  zoom: 0.9;
                  font-size: 0.8rem;
              }
              .service_ingridents_terapist_title {
                  text-align: right;
                  zoom: 0.9;
                  font-size: 0.8rem;
              }
            #service_ingridents_terapist_info_modal #service_code_info_main,
            #service_ingridents_terapist_info_modal #service_status_add {
                font-size: 1.10rem !important;
                font-weight: 700 !important;
                display: inline-block !important;
                vertical-align: middle !important;
              }
              #service_ingridents_terapist_info_modal #info_add_service {
                display: inline-flex !important;
                align-items: center !important;
                gap: 0 !important;
                white-space: nowrap !important;
              }
              #service_ingridents_terapist_info_modal .header_service_ingridents_terapist_info_modal {
                position: relative !important;
                padding-right: 2.2rem !important; /* reserve space for close button */
              }
              #service_ingridents_terapist_info_modal .header_service_ingridents_terapist_info_modal > .close {
                position: absolute !important;
                top: 0 !important;
                right: 0 !important;
                margin: 0 !important;
                z-index: 2 !important;
              }
              #service_ingridents_terapist_info_modal .header_service_ingridents_terapist_info_modal .mr-1 {
                margin-right: 0 !important;
              }
              #service_ingridents_terapist_info_modal #info_add_service .info-add-service-label,
              #service_ingridents_terapist_info_modal #info_add_service .info-add-service-break {
                display: none !important;
              }
              #service_ingridents_terapist_info_modal #info_add_service #service_code_info_main::after {
                content: ", ";
              }
              #service_ingridents_terapist_info_modal #info_add_service #service_code_info_main:empty::after {
                content: "";
              }
              /* Keep modal centered with safe screen spacing */
              #service_ingridents_terapist_info_modal {
                padding: 10px !important;
              }

              #service_ingridents_terapist_info_modal .modal-dialog {
                margin: 0 auto !important;
                max-height: calc(200vh - 250px); /* header + footer space */

                display: flex;
                align-items: center;
                max-width: 100%;
              }

              #service_ingridents_terapist_info_modal .modal-content {
                width: 100%;
                height: auto !important;          /* important: avoid forced tall modal */
                min-height: calc(90vh - 250px); /* header + footer space */

                max-height: calc(200vh - 250px); /* header + footer space */
                overflow: hidden;
                overflow-x: hidden !important;
              }

              /* Scroll inside body, not whole modal */
              #service_ingridents_terapist_info_modal .modal-body {
                height: auto !important;
                max-height: calc(200vh - 250px); /* header + footer space */
                min-height: calc(110vh - 250px); /* header + footer space */
                overflow-y: auto !important;
                overflow-x: hidden !important;
                padding-bottom: 10px;
              }

                /* Info icon spacing */
                .info_question i {
                  margin-left: 8px;
                }
                /* Remove vertical scroll completely */

              /* ========================== */
            .service_main_table_zoom{
              zoom: 0.92;
              font-size: 1rem;
            }
            .service_collapse_content{
              zoom: 0.9;
              font-size: 1rem;
            }
            /* .header_service_ingridents_terapist_info_modal{
              zoom: 0.6;
              font-size: 1rem;
            }
            .header_service_ingridents_terapist_info_modal{
              zoom: 0.6;
              font-size: 1rem;
            }
            .service_ingridents_terapist_title{
              zoom: 0.6;
              font-size: 1rem;
            } */

            /* .edit_service {
              zoom: 0.8;
            }
            .closebutton_service {
              zoom: 0.8;
            } */

      }



      @media (min-width: 300px) and (max-width: 576px),(min-width: 576px) and (max-width: 768px) {


        #service_ingridents_terapist_info_modal,
        #service_ingridents_terapist,
        #range_info {
          padding: 0.5rem !important;
        }

        /* Restore compact Service Components info header sizing on small devices */
        #service_ingridents_terapist_info_modal .header_service_ingridents_terapist_info_modal {
          zoom: 0.9 !important;
          font-size: 0.8rem !important;
          line-height: 1.15 !important;
        }

        #service_ingridents_terapist_info_modal .service_ingridents_terapist_title {
          zoom: 0.9 !important;
          font-size: 0.95rem !important;
          font-weight: 700 !important;
          line-height: 1.15 !important;
        }

        #service_ingridents_terapist_info_modal #info_add_service {
          font-size: 0.8rem !important;
          line-height: 1.1 !important;
        }

        #service_ingridents_terapist_info_modal #service_code_info_main,
        #service_ingridents_terapist_info_modal #service_status_add {
          font-size: 0.9rem !important;
        }

        #service_ingridents_terapist_info_modal .modal-dialog,
        #service_ingridents_terapist .modal-dialog,
        #range_info .modal-dialog {
          margin: 0 auto !important;
          width: 100% !important;
          max-width: 100% !important;
          min-width: 0 !important;
          height: calc(100dvh - 1rem) !important;
          max-height: calc(100dvh - 1rem) !important;
          display: flex;
          align-items: stretch;
        }

        body #service_ingridents_terapist.show .modal-dialog.modal-xl,
        #service_ingridents_terapist .modal-dialog.modal-xl.modal-dialog-scrollable,
        #service_ingridents_terapist.modal .modal-dialog {
          width: 100% !important;
          max-width: 100% !important;
          min-width: 0 !important;
          margin-left: 0 !important;
          margin-right: 0 !important;
          height: calc(100dvh - 1rem) !important;
          max-height: calc(100dvh - 1rem) !important;
          transform: translateX(0) !important;
        }

        #service_ingridents_terapist_info_modal .modal-content,
        #service_ingridents_terapist .modal-content,
        #range_info .modal-content {
          width: 100%;
          height: 100% !important;
          min-height: 0 !important;
          max-height: 100% !important;
          display: flex;
          flex-direction: column;
          overflow: hidden;
        }

        #service_ingridents_terapist_info_modal .modal-header,
        #service_ingridents_terapist_info_modal .modal-footer,
        #service_ingridents_terapist .modal-header,
        #service_ingridents_terapist .modal-footer,
        #range_info .modal-header,
        #range_info .modal-footer {
          flex: 0 0 auto;
        }

        #service_ingridents_terapist_info_modal .modal-body,
        #service_ingridents_terapist .modal-body,
        #range_info .modal-body {
          flex: 1 1 auto;
          min-height: 0 !important;
          height: auto !important;
          max-height: none !important;
          overflow-y: auto !important;
          overflow-x: auto !important;
        }

        #service_ingridents_terapist .modal-body {
          padding: 0.75rem !important;
        }

        #range_info .modal-body {
          padding: 0.75rem !important;
        }

        #service_ingridents_terapist .fset {
          padding: 0.60rem !important;
          margin-bottom: 0.75rem !important;
        }

        #service_ingridents_terapist .fset legend {
          font-size: 0.95rem !important;
          padding: 0 0.5rem !important;
        }

        #service_ingridents_terapist .modal-body > fieldset.fset,
        #service_ingridents_terapist .service_componet_table_zoom fieldset.fset {
          padding: 0.45rem 0.55rem 0.55rem !important;
          margin-bottom: 0.55rem !important;
        }

        #service_ingridents_terapist .service_componet_table_zoom,
        #service_ingridents_terapist .service_collapse_content_ingredet_terapist_zoom,
        #service_ingridents_terapist .service_terapist_ingredient_div {
          zoom: 1 !important;
        }

        #service_ingridents_terapist .service-header-compact {
          zoom: 1 !important;
          display: flex !important;
          flex-direction: row !important;
          flex-wrap: nowrap !important;
          align-items: center !important;
          justify-content: space-between !important;
          gap: 0.35rem;
          padding: 0.45rem 0.60rem !important;
        }

        #service_ingridents_terapist #add_servicemodal_title_modal {
          flex: 1 1 auto;
          min-width: 0;
          margin: 0 !important;
          font-size: 0.95rem !important;
          line-height: 1.2;
          white-space: nowrap;
          overflow: hidden;
          text-overflow: ellipsis;
        }

        #service_ingridents_terapist .service-header-right {
          display: flex !important;
          flex-direction: row !important;
          flex-wrap: nowrap !important;
          align-items: center !important;
          justify-content: flex-end !important;
          gap: 0.20rem;
          min-width: 0;
          max-width: 72%;
          margin-left: auto;
          text-align: right !important;
        }

        #service_ingridents_terapist #info_service_componet_info_top_right {
          order: 1;
        }

        #service_ingridents_terapist #statusdisplay_add {
          order: 2;
        }

        #service_ingridents_terapist .service-header-right .close {
          order: 3;
          position: static !important;
          float: none !important;
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          width: 1.65rem;
          height: 1.65rem;
          margin: 0 0 0 0.25rem !important;
          padding: 0 !important;
          border-radius: 0.25rem;
          line-height: 1;
          flex: 0 0 auto;
        }

        #service_ingridents_terapist #statusdisplay_add {
          margin: 0 !important;
          white-space: nowrap;
          font-size: 0.76rem !important;
          line-height: 1.1;
          flex: 0 0 auto;
        }

        #service_ingridents_terapist #info_service_componet_info_top_right {
          display: inline-flex !important;
          align-items: center !important;
          gap: 0.15rem !important;
          white-space: nowrap !important;
          margin: 0 !important;
          min-width: 0;
          max-width: 100%;
          overflow: hidden;
          text-overflow: ellipsis;
          font-size: 0.76rem !important;
        }

        #service_ingridents_terapist #info_service_componet_info_top_right .info-component-label,
        #service_ingridents_terapist #info_service_componet_info_top_right .info-component-sep {
          display: inline !important;
        }

        #service_ingridents_terapist #info_service_componet_info_top_right .info-component-break {
          display: none !important;
        }

        #service_ingridents_terapist .service_terapist_ingredient_div,
        #service_ingridents_terapist .service_terapist_ingredient_div > .row,
        #service_ingridents_terapist .service_terapist_ingredient_div > .row > [class*="col-"],
        #service_ingridents_terapist .service_componet_table_zoom_add_service,
        #service_ingridents_terapist #tableFoot,
        #service_ingridents_terapist fieldset.fset {
          max-width: 100% !important;
          min-width: 0 !important;
          overflow-x: hidden !important;
          box-sizing: border-box !important;
        }
        #service_ingridents_terapist #ingredientsTable_div,
        #service_ingridents_terapist #therapistTable_div,
        #service_ingridents_terapist #therapistDiv_table,
        #service_ingridents_terapist #rangeTable_div {
          width: 100% !important;
          max-width: 100% !important;
          min-width: 0 !important;
          overflow-x: auto !important;
          overflow-y: hidden !important;
          -webkit-overflow-scrolling: touch;
        }

        #service_ingridents_terapist #ingredientsTable_div #ingredientsTable_wrapper {
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100% !important;
          overflow-x: auto !important;
        }

        @media (min-width: 768px) {
          #service_ingridents_terapist .table-scrollable,
          #service_ingridents_terapist #ingredientsTable_div,
          #service_ingridents_terapist #therapistTable_div,
          #service_ingridents_terapist #therapistDiv_table,
          #service_ingridents_terapist #rangeTable_div {
            overflow-x: auto !important;
          }
        }

        #service_ingridents_terapist #ingredientsTable {
          width: 100% !important;
          min-width: 0 !important;
        }

        #service_ingridents_terapist #therapistTable {
          min-width: 700px !important;
        }

        #service_ingridents_terapist #rangeTable {
          min-width: 560px !important;
        }

        #service_ingridents_terapist #ingredientsTable th,
        #service_ingridents_terapist #ingredientsTable td,
        #service_ingridents_terapist #therapistTable th,
        #service_ingridents_terapist #therapistTable td,
        #service_ingridents_terapist #rangeTable th,
        #service_ingridents_terapist #rangeTable td {
          white-space: nowrap;
        }

        #service_ingridents_terapist #ingredientsTable input,
        #service_ingridents_terapist #therapistTable input,
        #service_ingridents_terapist #rangeTable input,
        #service_ingridents_terapist #therapistTable select,
        #service_ingridents_terapist #rangeTable select {
          min-width: 72px;
          font-size: 0.82rem !important;
        }

        #service_ingridents_terapist #ingredientsTable .measurement-select:disabled,
        #service_ingridents_terapist #ingredientsTable .select2-container--disabled .select2-selection {
          background-color: #f3f4f6 !important;
          color: #6c757d !important;
          cursor: not-allowed !important;
          opacity: 1 !important;
          pointer-events: none !important;
        }

        #service_ingridents_terapist #ingredientsTable .select2-container--disabled .select2-selection__arrow {
          display: none !important;
        }

        #service_ingridents_terapist #ingredientsTable_div,
        #service_ingridents_terapist #ingredientsTable_wrapper {
          overflow-x: hidden !important;
        }

        #service_ingridents_terapist #ingredientsTable {
          table-layout: fixed !important;
          width: 100% !important;
        }

        #service_ingridents_terapist #ingredientsTable th:nth-child(1),
        #service_ingridents_terapist #ingredientsTable td:nth-child(1) {
          width: 42px !important;
        }

        #service_ingridents_terapist #ingredientsTable th:nth-child(2),
        #service_ingridents_terapist #ingredientsTable td:nth-child(2) {
          width: auto !important;
          min-width: 0 !important;
        }

        #service_ingridents_terapist #ingredientsTable th:nth-child(3),
        #service_ingridents_terapist #ingredientsTable td:nth-child(3) {
          width: 112px !important;
        }

        #service_ingridents_terapist #ingredientsTable th:nth-child(4),
        #service_ingridents_terapist #ingredientsTable td:nth-child(4) {
          width: 90px !important;
        }

        #service_ingridents_terapist #ingredientsTable th:nth-child(5),
        #service_ingridents_terapist #ingredientsTable td:nth-child(5) {
          width: 110px !important;
        }

        #service_ingridents_terapist #ingredientsTable th:nth-child(7),
        #service_ingridents_terapist #ingredientsTable td:nth-child(7) {
          width: 96px !important;
        }

        #service_ingridents_terapist .service_componet_table_zoom_add_service {
          zoom: 1 !important;
          font-size: 0.85rem !important;
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 0.35rem 0.50rem;
          margin-left: 0 !important;
          margin-right: 0 !important;
        }

        #service_ingridents_terapist .service_componet_table_zoom_add_service > [class*="col-"] {
          flex: 0 0 auto;
          width: auto;
          max-width: 100%;
          padding-left: 0;
          padding-right: 0;
        }

        #service_ingridents_terapist #lbl_service_com_tot {
          white-space: normal !important;
        }

        #service_ingridents_terapist .service_sum_formula_line {
          width: 100%;
          max-width: 100%;
          justify-content: center !important;
          align-items: center !important;
          gap: 0.20rem 0.35rem !important;
          font-size: 0.84rem !important;
          line-height: 1.3 !important;
          text-align: center;
        }

        #service_ingridents_terapist .service_sum_formula_line > span {
          display: inline-flex;
          align-items: center;
        }

        #service_ingridents_terapist .service_sum_formula_line .service-sum-token {
          white-space: nowrap;
          font-size: 0.80rem !important;
        }

        #service_ingridents_terapist .service_sum_formula_line .service-sum-token-wide {
          white-space: normal;
          display: inline-flex;
          flex-wrap: wrap;
          justify-content: center;
          text-align: center;
        }

        #service_ingridents_terapist .service_sum_formula_line .service-sum-op {
          margin-left: 0.10rem !important;
          margin-right: 0.10rem !important;
          flex: 0 0 auto;
        }

        #service_ingridents_terapist .service_sum_formula_line > span.fw-bold {
          margin-left: 0.10rem !important;
          margin-right: 0.10rem !important;
        }

        #service_ingridents_terapist #type_service_terapist_table_add,
        #service_ingridents_terapist #type_service_terapist_table_edit {
          white-space: normal;
        }

        #service_ingridents_terapist .service_sum_formula_line i {
          flex: 0 0 auto;
        }

        /* Keep Range modal above background modal on small devices */
        #range_info {
          z-index: 1085 !important;
        }

      }
      /* Final modal header text style */#serviceAddModal #add_service_modal_title,
        #serviceAddModal #statusdisplay_add,
        #serviceAddModal #service_code_header_text,
        #serviceAddModal #service_status_header_text,

        #range_info #range_infoLabel,
        #range_info #rangeStatusLabel,
        #range_info #range_info_status,

        #service_ingridents_terapist_info_modal #service_code_info_main,
        #service_ingridents_terapist_info_modal #service_status_add,

        #service_ingridents_terapist #add_servicemodal_title_modal,
        #service_ingridents_terapist #service_ref_info,
        #service_ingridents_terapist #ingredit_terapist_status_edt,
        #service_ingridents_terapist #statusdisplay_add,

        #action-log-title {
            font-size: 16px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
            vertical-align: middle !important;
        }

      /* Keep header layout flex */
      #serviceAddModal #service_modal_header {
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
      }
      /* Reduce Unit Cost tooltip only */
#fa-circle-info_range > span:first-child{
    visibility:hidden !important;
    opacity:0 !important;

    position:absolute;
  

    transform:translateX(50%);
    margin-top:6px;

  background:#1a1a1a; color:white;



    border-radius:6px !important;

    font-size:6px !important;
    font-weight:500 !important;

    line-height:1 !important;

    white-space:normal !important;

    /* width:auto !important; */
    min-width:450px !important;
    max-width:500px !important;

    text-align:center !important;

    z-index:9999 !important;

    box-shadow:0 2px 8px rgba(0,0,0,.25) !important;

    pointer-events:none !important;

    transition:all .2s ease !important;
}
/* Make main_servies_terapist_ingredient use same row focus as service_table_main */

#main_servies_terapist_ingredient tbody tr.selected td,
#main_servies_terapist_ingredient tbody tr.active td,
#main_servies_terapist_ingredient tbody tr.table-active td {

    background-color: inherit !important;
}

/* Copy DataTable selected row color */
#main_servies_terapist_ingredient tbody tr.selected,
#main_servies_terapist_ingredient tbody tr.active,
#main_servies_terapist_ingredient tbody tr.table-active {

    background-color: #f3f2f7 !important;

}

#main_servies_terapist_ingredient tbody tr.selected td,
#main_servies_terapist_ingredient tbody tr.active td,
#main_servies_terapist_ingredient tbody tr.table-active td {

    background-color: #e1e1e2 !important;
}

  </style>
@endsection
@section('content')
@can('Service-View')




  <form id="frm_service" method="POST" action="{{ route('services.store') }}">
      @csrf
      <div class="modal fade" id="serviceAddModal" tabindex="-1" role="dialog" aria-labelledby="add_service_modal_title" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">

            <div class="modal-content">
                  <div class="modal-header d-flex align-items-center justify-content-between" id="service_modal_header">
                      <h5 class="modal-title text-nowrap mb-0 flex-shrink-0" id="add_service_modal_title">
                          Add Service
                      </h5>

                      <div class="d-flex align-items-center ml-auto">
                          <div id="statusdisplay_add" class=""></div>
                          <div id="service_code_header_wrap" class="text-left" style="display:none;">
                              <span id="service_code_header_text" class="font-weight-bold text-primary"></span>
                              <span id="service_status_header_text" class="font-weight-bold"></span>
                          </div>

                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">×</span>
                          </button>
                      </div>
                  </div>
                  <div class="modal-body" id="service_modal_body">
                
                          <div class="row" id="service_form_row">
                              <div class="col-xl-6 col-md-6 col-lg-6 col-sm-6 col-12" id="service_type_container">
                                  <label class="form-label" for="service_type">Service Type
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <select class="form-select select2" id="service_type" name="service_type">
                                      <option selected disabled value="">Select One</option>
                                      <option value="salon">Salon </option>
                                      <option value="spa">Spa</option>
                                      <option value="gym">Gym</option>
                                      <option value="clinic">Clinic</option>
                                  </select>
                                  <div class="text-danger" id="service_type_error"></div>
                                  @error('service_type') <script>document.getElementById('service_type_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-xl-6 col-md-6 col-lg-6 col-sm-6 col-12" id="categories_id_container">
                                  <label class="form-label" for="categories_id">Service Category
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <select class="form-select select2" id="categories_id" name="categories_id">
                                      <option selected disabled value="">Select One</option>
                                      @foreach ($spa_categories as $cat)
                                          <option value="{{ $cat->id }}">{{ $cat->Name }}</option>
                                      @endforeach
                                  </select>
                                  <div class="text-danger" id="categories_id_error"></div>
                                  @error('categories_id') <script>document.getElementById('categories_id_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-xl-6 col-md-6 col-lg-6 col-sm-6 col-12" id="service_name_container">
                                  <label class="form-label" for="name">Service Name
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <input type="text" class="form-control" id="ServiceName" name="ServiceName" value="{{ old('name') }}">
                                  <div class="text-danger" id="ServiceName_error"></div>
                                  @error('ServiceName') <script>document.getElementById('ServiceName_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-xl-6 col-md-6 col-lg-6 col-sm-6 col-12" id="statuses_id_container">
                                  <label class="form-label" for="statuses_id">Status
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <select class="form-select select2" id="statuses_id" name="statuses_id">
                                    <option selected disabled value="">Select One</option>
                                    <option value="9" >Active</option>
                                      <option value="10">Inactive</option>
                                  </select>
                                  <div class="text-danger" id="statuses_id_error"></div>
                                  @error('statuses_id') <script>document.getElementById('statuses_id_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-md-3" id="duration_container">
                                  <label class="form-label" for="duration">Duration  Minutes
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <input type="number" id="duration" name="duration" class="form-control" min="1" max="1000" placeholder="Enter minutes">
                                  <div class="text-danger" id="duration_error"></div>
                                  @error('duration') <script>document.getElementById('duration_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-md-3" id="tolerance_container">
                                  <label class="form-label" for="tolerance">Tolerance Minutes
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <input type="number"  id="tolerance" name="tolerance" class="form-control"  min="1" max="1000" placeholder="Enter minutes">

                                  <div class="text-danger" id="tolerance_error"></div>
                                  @error('tolerance') <script>document.getElementById('tolerance_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-xl-3 col-md-6 col-lg-3 col-sm-6 col-12" id="price_container">
                                  <label class="form-label" for="price">Service Price Before VAT
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price') }}">
                                  <div class="text-danger" id="price_error"></div>
                                  @error('price') <script>document.getElementById('price_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-xl-3 col-md-6 col-lg-3 col-sm-6 col-12" id="price_after_vat_container">
                                  <label class="form-label" for="price_after_vat">After VAT 15%</label>
                                  <input type="number" step="0.01" class="form-control" id="price_after_vat" value="">
                                  {{-- <div class="form-text">VAT = 15%</div> --}}
                              </div>
                              <div  div class="col-xl-6 col-md-6 col-lg-6 col-sm-6 col-12" id="service_name_container">
                                  <label class="form-label" for="commission_type">Commision Type
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <select class="form-select select2" id="commission_type" name="commission_type">
                                    <option selected disabled value="">Select </option>
                                    <option value="0" >Flat</option>
                                      <option value="1">Range</option>
                                  </select>
                                  <div class="text-danger" id="commission_type_error"></div>
                                  @error('commission_type') <script>document.getElementById('commission_type_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                              <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-8" id="statuses_id_container">
                                  <label class="form-label" for="range_services_id">Range List</label>

                                <select class="form-select select2 flex-grow-1" id="range_services_id" name="range_services_id">
                                          <option selected disabled value="">Select One</option>
                                      </select>

                                  <div class="text-danger" id="range_services_id_error"></div>
                                  @error('range_services_id')
                                      <script>
                                          document.getElementById('range_services_id_error').innerText = '{{ $message }}';
                                      </script>
                                  @enderror
                              </div>
                              <div class="col-md-1 col-sm-1 col-1 d-flex align-items-center justify-content-start p-0">
                                  <a href="javascript:void(0)" class="info_range_icon" id="info_range" onclick="range_info()">
                                      <i class="fa-solid fa-circle-info"></i>
                                  </a>
                              </div>

                              <div class="col-md-12" id="remark_container">
                                  <label class="form-label" for="remark">Remark</label>
                                  <textarea class="form-control" name="remark" id="remark" placeholder="Enter additional details about the service" rows="3"></textarea>
                                  <div class="text-danger" id="remark_error"></div>
                                  @error('remark') <script>document.getElementById('remark_error').innerText = '{{ $message }}';</script> @enderror
                              </div>
                          </div>
                    
                  </div>
                  <div class="modal-footer justify-content-end" id="service_modal_footer">
                              <input type="hidden" name="service_id" id="service_id" value="">
                      @canany(['Service-Add', 'Service-Edit'])
                        <button type="submit" class="btn btn-info" id="submit_service"> Save</button>
                      @endcanany

                      <button type="button" class="btn btn-danger" id="closebutton_service" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                  </div>
              </div>
          </div>
      </div>
  </form>
  <div class="modal fade" id="range_info" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-slide-up">
      <div class="modal-content">
        <div class="modal-header" id="range_info_modal_header">
          <h5 class="modal-title" id="range_infoLabel">Range Information</h5>
          <div class="d-flex align-items-center">
            <div id="rangeStatusLabel" class="pt-html-label">
              <b><span id="range_info_status" class="text-secondary font-weight-bold">N/A</span></b>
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
                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <strong>Title:</strong>
                        <span id="range_name_parent" class="text-secondary"></span>
                      </div>
                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <strong>Description:</strong>
                        <span id="range_description_info" class="text-secondary"></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div id="tableContainer_range" class="table-responsive">
            <table id="rangeDetailsTable" class="display table-striped table-hover table-bordered">
              <thead class="table-light sticky-top">
                <tr>
                  <th class="text-nowrap">#</th>
                  <th class="text-nowrap">From</th>
                  <th class="text-nowrap">To</th>
                  <th class="text-nowrap">Commission %</th>
                  <th class="text-nowrap">Status</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
          <ul class="timeline d-none" id="range_minilog"></ul>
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
            </ul>
          </div>

          <input type="text" class="form-control" id="range_id_edit" name="range_id_edit" style="display: none;">
          <button type="button" class="btn btn-danger" data-dismiss="modal">
            <i class="fas fa-times me-1"></i> Close
          </button>
        </div>
      </div>
    </div>
  </div><div class="modal fade" id="service_ingridents_terapist_info_modal" tabindex="-1" aria-labelledby="xlModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl  modal-dialog-scrollable"> <!-- modal-xl here -->
      <div class="modal-content">
        <div class="modal-header service-header flex-column flex-sm-row service_info_table_header_zoom">

            <div class="header-left">
                <h4 class="modal-title service_ingridents_terapist_title"
                    id="service__modal_title_info">
                    Service and Components Information
                </h4>
            </div>

            <div class="header-right flex-column flex-sm-row header_service_ingridents_terapist_info_modal">
                    <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
              <div class="mr-1">
                <div id="statusdisplay_add_info"></div>

                <div id="info_add_service">
                    <span class="info-add-service-label">Service Code:</span> <b id="service_code_info_main"></b><br class="info-add-service-break">
                    <span class="info-add-service-label">Service Status:</span>
                    <b><span class="text-success" id="service_status_add"></span></b>
                </div>

              </div>


            </div>

        </div>

        <div class="modal-body">
            <section id="service_collapse_content_section">
              <div class="card row mb-1 mt-0 ml-0 mr-0 service_collapse_content">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                  <div class="card-header d-flex justify-content-between align-items-center cursor-pointer border-bottom py-50"
                      data-toggle="collapse" data-target="#service_collapse_content" aria-expanded="true" aria-controls="service_collapse_content">
                    <h5 class="mb-0 form_title receiving_header_info pl-0"><i class="far fa-info-circle"></i> <span id="serviceInfoHeaderTitle">Basic Information</span></h5>

                    <span id="serviceDetailsAccordionToggle"  class="cursor-pointer text-uppercase font-weight-bold mr-50 toggle-text-label tab-text"
                      style="white-space:nowrap; margin-left:0; margin-right:0 !important;">
                        Collapse   <i class="fas fa-minus-circle text-secondary"></i>
                  </span>
                  </div>
                </div> 

                <!-- The collapse element must have the matching ID -->
                <div id="service_collapse_content" class="mt-1 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 service_collapse_content collapse show">
                  <div class="row mb-1  ml-0 mr-0">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="row">

                            <!-- LEFT SIDE INFO: SERVICE -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-1">
                                <!-- Title -->
                                <div class="card shadow-none border m-0">        
                                  <div class="card-header d-flex justify-content-between align-items-center py-1 border-bottom service-information-header">
                                    <h6 class="card-title mb-0">
                                                    <i class="fas fa-share-alt"></i> Service Infromation
                                      </h6>
                                  </div>
                                  <div class="card-body">
                              
                                      <table class="service-kv-table" style="width:100%;">
                                          <tr>
                                              <td>Service Type</td>
                                              <td>
                                                  <span id="service_type_info" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>



                                          <tr>
                                              <td>Service Category</td>
                                              <td>
                                                  <span id="service_catagory" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>

                                          <tr>
                                              <td>Service Name</td>
                                              <td>
                                                  <span id="service_name" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>


                                          <tr>
                                              <td>Service Code</td>
                                              <td>
                                                  <span id="service_code_basic_info" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>


                                          <tr hidden>
                                              <td>Service</td>
                                              <td>
                                                  <span id="service_resource" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>

                                          <tr>
                                              <td>Duration Minutes</td>
                                              <td>
                                                  <span id="service_duration" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>

                                          <tr>
                                              <td>Tolerance Minutes</td>
                                              <td>
                                                  <span id="service_tolerance" class="text-secondary" style="font-weight: bold;"></span>
                                              </td>
                                          </tr>

                                          <tr>
                                              <td>
                                                  Service Price.BV
                                              </td>
                                              <td>
                                                  <span id="service_price" class="text-secondary" style="font-weight: bold;"></span>
                                                  <i class="fa-solid fa-circle-info text-dark ms-1 vat-price-info" tabindex="0">
                                                    <span class="vat-price-tooltip">With VAT: 0.00 (price x 1.15)</span>
                                                  </i>
                                              </td>
                                          </tr>
                                      </table>
                                  </div>    
                                </div>  
                            </div>

                            <!-- RIGHT SIDE INFO: ACTIVE SERVICE INGREDIENTS -->
                            <div class=" col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-1">
                              <div class="card shadow-none border m-0">        
                                  <div class="card-header d-flex justify-content-between align-items-center py-1 border-bottom service-active-components-header">
                                    <h4 class="card-title mb-0">
                                                    <i class="fas fa-share-alt"></i> Active Service Component Information
                                      </h4>
                                  </div>
                                  <div class="card-body">
                              

                                    <div class="row">
                                      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <table class="service-kv-table" style="width:100%;">
                                            <tr>
                                                <td>Service Component#</td>
                                                <td><span id="service_ref_m_info" class="text-secondary" style="font-weight: bold;"></span></td>
                                            </tr>
                                            <tr>
                                                <td>No. of Ingredient</td>
                                                <td><span id="service_ingredent_total_m_info" class="text-secondary" style="font-weight: bold;"></span></td>
                                            </tr>
                                            <tr>
                                                <td>No. of Therapist:</td>
                                                <td><span id="service_terapist_total_m_info" class="text-secondary" style="font-weight: bold;"></span></td>
                                            </tr>

                                            <tr>
                                                <td>Ingredients Total Cost</td>
                                                <td><span id="total_ingredient_cost" class="text-primary" style="font-weight: bold;"></span></td>
                                            </tr>


                                            <tr>
                                                <td>Commission Total Cost</td>
                                                <td><span id="total_terapist_cost" class="text-primary" style="font-weight: bold;"></span></td>
                                            </tr>


                                            {{-- <tr>
                                                <td>Commission Total Cost</td>
                                                <td>  <span id="totalCostDisplay_main_info" class="mx-0-5" style="font-weight: bold;"></span></td>
                                            </tr>                                       --}}


                                        </table>

                                      </div>
                                    </div>
                                    <div class="row">

                                        <!-- Employee Commission -->
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                              <label class="form_lbl">
                                                  Employee Commission Assigned to This Service
                                              </label>

                                                <div class="d-flex justify-content-center align-items-center flex-wrap">

                                                    <span class="badge badge-light text-warning border mx-25 mb-25">
                                                        Pending:
                                                        <span id="service_commission_pending_count">0</span>
                                                    </span>

                                                    <span class="badge badge-light text-secondary border mx-25 mb-25">
                                                        Draft:
                                                        <span id="service_commission_draft_count">0</span>
                                                    </span>

                                                    <span class="badge badge-light text-primary border mx-25 mb-25">
                                                        Verified:
                                                        <span id="service_commission_verified_count">0</span>
                                                    </span>

                                                </div>

                                            </div>
                                        </div>

                                        <!-- Total Cost -->
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <div class="d-flex justify-content-center align-items-center flex-wrap">

                                                <label class="form_lbl ">
                                                    Service Components Total Cost :
                                                </label>

                                                <span
                                                    id="totalCostDisplay_main_info"
                                                    class="font-weight-bold text-primary">
                                                </span>

                                            </div>
                                        </div>

                                    </div>
                                  </div>       
                              </div>  
                            </div>

                            <!-- PROFIT SECTION -->
                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12  mb-0 p-0 d-xl-flex align-items-xl-center justify-content-xl-center">
                                <div class="d-flex justify-content-center">
                                    <div class="text-center">



                                    <span id="profit_info"></span>

                                        <div class="d-flex justify-content-center align-items-center flex-wrap service_sum_formula_line">

                                            <!-- Service Price -->

                                                <span class="text-dark fw-semibold mx-0-5" hidden>(Service Price)</span>
                                                <span id="piece_service_info" class="text-primary" style="font-weight: bold;"></span>


                                            <!-- Minus sign -->
                                            <span class="fw-bold mx-0-5 service-sum-op">−</span>

                                            <!-- Ingredient  Cost -->

                                              <span id="totalCostDisplay_main_info_2_bottom" style="font-weight: bold;" class="text-primary mx-0-5"></span>
                                                {{-- (Ingredient Total Cost) --}}

                                            <span class="fw-bold mx-0-5 service-sum-op">=</span>
                                            {{-- (Result) --}}
                                            <span id="ingredient_terapist_toatal" class="fw-bold text-primary mx-0-5" style="font-weight: bold;"></span>

                                            <span class="fw-bold mx-0-5"> - </span>



                                            <span id="terapist_toatal" class="fw-bold text-primary mx-0-5" style="font-weight: bold;"></span>
                                            <!-- Type service -->
                                              {{-- (
                                              <span id="type_service_terapist_table" class="text-secondary"></span>
                                              ) --}}
                                            <span class="fw-bold mx-0-5"> = </span>

                                            <!-- Profit -->

                                                <span id="profit_main_info" class="text-success fw-bold mx-0-5" style="font-weight: bold;"></span>
                                                {{-- (Profit) --}}

                                            <i class="fa-solid fa-circle-info text-dark" id="top_profit_main_info"
                                                style="font-size:11px; cursor:pointer; margin:0 6px 2px 6px; position:relative;"
                                                onclick="
                                                  let t = this.children[0];
                                                  let a = this.children[1];

                                                  let show = t.style.visibility !== 'visible';

                                                  t.style.visibility = show ? 'visible' : 'hidden';
                                                  t.style.opacity = show ? '1' : '0';

                                                  a.style.visibility = show ? 'visible' : 'hidden';
                                                  a.style.opacity = show ? '1' : '0';
                                                ">

                                                <!-- Tooltip box (TOP) -->
                                                <span style="
                                                  visibility:hidden; opacity:0; transition:all .3s;
                                                  position:absolute;
                                                  bottom:100%; left:90%;
                                                  transform:translateX(-85%);
                                                  margin-bottom:8px;
                                                  background:#1a1a1a; color:white;
                                                  padding:10px 14px;
                                                  border-radius:8px;
                                                  font-size:11px;
                                                  white-space:nowrap;
                                                  z-index:9999;
                                                  box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                  pointer-events:none;
                                                ">
                                                  Service Price − Ingredient Cost = (Result) - Commision Cost = Profit
                                                </span>

                                                <!-- Arrow (pointing DOWN) -->
                                                <span style="
                                                  visibility:hidden; opacity:0; transition:all .3s;
                                                  position:absolute;
                                                  bottom:100%; left:50%;
                                                  transform:translateX(-50%);
                                                  pointer-events:none;
                                                  z-index:9999;
                                                ">
                                                  <div style="
                                                    width:0; height:0;
                                                    border-left:8px solid transparent;
                                                    border-right:8px solid transparent;
                                                    border-top:8px solid #1a1a1a;
                                                  "></div>
                                                </span>

                                            </i>

                                        </div>

                                        <!-- Optional remark text -->
                                        <p id="service_remark_info" class="text-secondary small mt-1 mb-0"></p>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <!-- Right Actions card -->
                    <div id="service_info_actions_card" class=" col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12" hidden>
                      <div class=" card shadow-none border m-0">
                        
                          <div class="card-header d-flex justify-content-between align-items-center py-1 border-bottom">
                            <h6 class="card-title mb-0">
                              <i class="fas fa-history"></i>  Actions
                            </h6>
                          </div>
                          <div class="card-body scroll scrdiv">
                            <ul class="timeline" id="service_minilog" style="height: 11rem;"></ul>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          @can('View-Service-Componet')
            <section id="service_collapse_content_section_ingredient_terapist">

              <fieldset class="fset mb-1 service_info_table_zoom">
                  <!-- Legend centered -->
                  <legend style="
                    text-align: center;
                    width: auto;
                    margin: 0 auto;
                    display: block;
                    border: 1px solid #ddd;
                    border-radius: 20px;
                    padding: 0 15px;
                    background: white;
                    font-weight: bold;
                  ">
                    service components
                  </legend>
                {{-- <div class="d-flex align-items-center justify-content-between">


                  <!-- Right side buttons -->
                  <div class="ms-auto d-flex col-md-12 d-flex justify-content-end ">

                    <button type="button" class="btn btn-sm btn-info" id="edit_service_info_btn"  onclick="add_service_information()">
                      <i class="fas fa-add"></i> Add
                    </button>
                  </div>
                </div> --}}

                      <div id="tableContainer">
                        <table id="main_servies_terapist_ingredient" class="display table-striped  table-bordered table-hover  preserve-case" width="100%">
                          <thead class="table-light sticky-top">
                            <tr>
                              <th>#</th>
                              <th>Service Component#</th>
                              <th>Ingredients</th>
                              <th>Terapist</th>
                              <th> Service TCost</th>
                              {{-- <th>User </th>
                              <th>Created Date</th> --}}
                              <th>Commision Type</th>
                              <th>Range Name</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>


              </fieldset>
            </section>
          @endcan

        </div>
        <div class="modal-footer edit_service_closebutton_service d-flex justify-content-between align-items-center">
            <input type="hidden" name="service_id" id="service_id" value="">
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
                @can('Service-Edit')
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" onclick="edit_service()">
                      <i class="fa-solid fa-pen"></i> Edit
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0)" class="dropdown-item" onclick="openServiceKioskItemsModal()" title="Choose which items are handed to the therapist">
                      <i class="fa-solid fa-box-open"></i> Treatment Package
                    </a>
                  </li>
                @endcan
              </ul>
            </div>
            <button id="closebutton_service"
                data-dismiss="modal"
                type="button"
                class="btn btn-danger closebutton_service">
                <i class="fa-regular fa-xmark"></i> Close
            </button>
        </div>
      </div>
    </div>
  </div>

  <!-- "Kiosk Items" — a treatment package's own item list (service_kiosk_items),
       entirely separate from the service's recipe/cost-ingredients edited
       via the full Edit modal below (ingredients_services/ingredients_terapists).
       Matches the same Basic Information + table + Add convention as the
       Spa Settings Room/Floor/Range management screens (breadcrumb-style
       header info, a bordered table, a top-right "Add" button). Lets staff
       mark which items are physically handed to the therapist at the
       kiosk (vs. purely internal mixing components) and add/edit items
       directly from this table. -->
  <div class="modal fade service-kiosk-items-slide-modal" id="service_kiosk_items_modal" tabindex="-1" aria-labelledby="service_kiosk_items_modal_title" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="service_kiosk_items_modal_title">Treatment Package</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="service_kiosk_items_content" style="display:none;">
            <div class="card mb-1">
              <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                   data-toggle="collapse"
                   data-target="#ServiceKioskItemsBasicInfoCollapse"
                   aria-expanded="true"
                   aria-controls="ServiceKioskItemsBasicInfoCollapse">
                <span>Basic Information</span>
                <span id="serviceKioskItemsBasicInfoToggle" class="text-uppercase font-weight-bold tab-text">
                  Collapse <i class="fas fa-minus-circle text-secondary"></i>
                </span>
              </div>
              <div id="ServiceKioskItemsBasicInfoCollapse" class="collapse show">
                <div class="card-body">
                  <div class="row mb-0">
                    <div class="col-6"><strong>Service:</strong> <span id="service_kiosk_items_service_name" class="text-secondary"></span></div>
                    <div class="col-6"><strong>Category:</strong> <span id="service_kiosk_items_category" class="text-secondary"></span></div>
                  </div>
                </div>
              </div>
            </div>

            <p class="text-muted small mb-1">
              Edit a row to mark it as an internal mixing component — it stays on this
              service's Treatment Package list but is never handed to the therapist at the kiosk.
            </p>
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="font-weight-bold">Items</span>
              <button type="button" class="btn btn-gradient-info btn-sm header-prop" id="service_kiosk_items_add_btn">
                <i class="fas fa-plus"></i><span class="header-text">&nbsp; Add</span>
              </button>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered table-hover table-sm mb-0">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Unit Cost</th>
                    <th class="text-center">Status</th>
                  </tr>
                </thead>
                <tbody id="service_kiosk_items_table_body"></tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <div id="serviceKioskItemsActionsDropdownGroup" class="btn-group dropup mr-1">
            <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
            </button>
            <ul class="dropdown-menu">
              <li>
                <a href="javascript:void(0)" class="dropdown-item" id="service_kiosk_items_edit_action">
                  <i class="fa-solid fa-pen"></i> Edit
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a href="javascript:void(0)" class="dropdown-item" id="service_kiosk_items_view_log_action">
                  <i class="fa-solid fa-history"></i> View User Log
                </a>
              </li>
            </ul>
          </div>
          <button type="button" class="btn btn-danger" data-dismiss="modal">
            <i class="fa-regular fa-xmark mr-50"></i> Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Add/Edit sub-modal for a single Kiosk Items row — opens on top of
       the still-visible Kiosk Items table (stacked, not hidden-and-
       reopened); closing it just refreshes that table's data in place. -->
  <div class="modal fade service-kiosk-item-form-slide-modal" id="service_kiosk_item_form_modal" tabindex="-1" aria-labelledby="service_kiosk_item_form_title" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="service_kiosk_item_form_title">Add Item</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="service_kiosk_item_form_item_id" value="">
          <div class="form-group">
            <label for="service_kiosk_item_form_regitem">Item</label>
            <select class="form-control" id="service_kiosk_item_form_regitem"></select>
          </div>
          <div class="form-group">
            <label for="service_kiosk_item_form_qty">Qty</label>
            <input type="number" min="0" step="any" class="form-control" id="service_kiosk_item_form_qty">
          </div>
          <div class="custom-control custom-checkbox mb-1">
            <input type="checkbox" class="custom-control-input" id="service_kiosk_item_form_issuable" checked>
            <label class="custom-control-label" for="service_kiosk_item_form_issuable">Issue to therapist at the kiosk</label>
          </div>
          <!-- Edit-only — a brand-new item is always Active on creation, so
               there's nothing to choose on Add (see openServiceKioskItemFormModal). -->
          <div class="form-group" id="service_kiosk_item_form_status_group">
            <label for="service_kiosk_item_form_status">Status</label>
            <select class="form-control" id="service_kiosk_item_form_status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="text-danger small" id="service_kiosk_item_form_error"></div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-info" id="service_kiosk_item_form_save_btn">
            <i class="fa-solid fa-check mr-50"></i> Save
          </button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">
            <i class="fa-regular fa-xmark mr-50"></i> Cancel
          </button>
        </div>
      </div>
    </div>
  </div>

  <form id="frm_add_service_information" method="POST" action="{{ route('services.store_service') }}">
      @csrf
    <div class="modal fade" id="service_ingridents_terapist" tabindex="-1" aria-labelledby="xlModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl  modal-dialog-scrollable"> <!-- modal-xl here -->
        <div class="modal-content">
              <div class="modal-header service-header-compact">

                  <h5 class="modal-title d-inline-block" id="add_servicemodal_title_modal">
                      Service Information
                  </h5>

                  <div class="service-header-right">
                      <button type="button"
                              class="close"
                              data-dismiss="modal"
                              onclick="open_modal_main()"
                              aria-label="Close">
                          <span aria-hidden="true">×</span>
                      </button>

                      <div style="text-align: right;" id="statusdisplay_add"></div>

                      <div id="info_service_componet_info_top_right" class="pt-html-label mr-2">
                          <b id="service_ref_info"></b><span class="info-component-sep">, </span>
                          <b><span class="text-secondary" id="ingredit_terapist_status_edt"></span></b>
                      </div>



                  </div>
              </div>


          <div class="modal-body">
                <section id="service_collapse_content_section_edit_components">
                  <div class="card mb-1 mt-0 service_collapse_content">
                    <div class="card-header d-flex align-items-center justify-content-between cursor-pointer border-bottom py-50 px-1"
                        data-toggle="collapse"
                        data-target="#serviceDetailsCollapseComponents"
                        aria-expanded="true"
                        aria-controls="serviceDetailsCollapseComponents">
                      <h5 class="mb-0 form_title receiving_header_info pl-0"><i class="far fa-info-circle"></i> <span id="serviceComponentsHeaderTitle">Basic Information</span></h5>
                      <span id="serviceDetailsComponentsAccordionToggle"
                            class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text"
                            style="white-space:nowrap; margin-left:0; margin-right:0 !important;">
                        Collapse <i class="fas fa-minus-circle text-secondary"></i>
                      </span>
                    </div>

                    <div id="serviceDetailsCollapseComponents" class="mt-1 collapse show">
                      <div id="service_collapse_content_ingredet_terapist" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 service_collapse_content_ingredet_terapist_zoom" style="display: none">
                        <div class="row">
                          <div class="col-12">
                            <div class="row">
                          <!-- LEFT SIDE INFO: SERVICE -->
                          <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
                            <div class="card shadow-none m-0 service-edit-card">
                              <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title"><i class="fas fa-share-alt"></i> Service Information</h6>
                              </div>
                              <div class="card-body">
                              <table class="service-edit-kv-table">
                                <tr>
                                  <td>
                                    <label class="form_lbl">Service Code</label>
                                  </td>
                                  <td>
                                    <label id="service_code_basic_info_add" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <label class="form_lbl">Service Type</label>
                                  </td>
                                  <td>
                                    <label id="service_type_info_add" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>

                                <tr>
                                  <td>
                                    <label class="form_lbl">Service Category</label>
                                  </td>
                                  <td>
                                    <label id="catgory_service_name_ingredet_terapist" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>

                                <tr>
                                  <td>
                                    <label class="form_lbl">Service Name</label>
                                  </td>
                                  <td>
                                    <label id="service_name_ingredet_terapist" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>

                                <tr>
                                  <td>
                                    <label class="form_lbl">Duration Minutes</label>
                                  </td>
                                  <td>
                                    <label id="service_duration_ingredet_terapist" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <label class="form_lbl">Tolerance Minutes</label>
                                  </td>
                                  <td>
                                    <label id="service_tolerance_ingredet_terapist" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <label class="form_lbl">
                                      Service Price
                                    </label>
                                  </td>
                                  <td>
                                    <label id="price_service_ingredet_terapist" class="fw-bold form_lbl" style="font-weight: bold;"></label>
                                    <i class="fa-solid fa-circle-info text-dark ms-1 vat-price-info" tabindex="0">
                                      <span class="vat-price-tooltip">With VAT: 0.00 (price x 1.15)</span>
                                    </i>
                                  </td>
                                </tr>
                              </table>
                              </div>
                            </div>
                          </div>
                        @can('View-Service-Componet')

                          <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
                            <div class="card shadow-none m-0 service-edit-card">
                              <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title"><i class="fas fa-share-alt"></i> Active Service Component Information</h6>
                              </div>
                              <div class="card-body">
                              <table class="service-edit-kv-table">
                                <tr>
                                  <td>
                                    <label class="form_lbl">Service Component#</label>
                                  </td>
                                  <td>
                                    <label id="service_ref_m_info_add" class="form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <label class="form_lbl">No. of Ingredient</label>
                                  </td>
                                  <td>
                                    <label id="service_ingredent_total_m_info_add" class="form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <label class="form_lbl" >Ingredient Total Cost</label>
                                  </td>
                                  <td>
                                    <label id="total_ingredient_cost_add" class="form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <label id="terapist_commuiton_type_number" class="form_lbl" >No. of Therapist</label>
                                  </td>
                                  <td>
                                    <label id="service_terapist_total_m_info_add" class="form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>

                                <tr>
                                  <td>
                                    <label class="form_lbl">Commission Total Cost</label>
                                  </td>
                                  <td>
                                    <label id="total_terapist_cost_add_info" class="form_lbl" style="font-weight: bold;"></label>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <span>Service Components Total Cost</span>
                                  </td>
                                  <td>
                                    <span id="totalCostDisplay_main_info_add" style="font-weight: bold;"></span>
                                  </td>
                                </tr>
                              </table>
                              </div>
                            </div>
                          </div>
                        @endcan

                          <!-- PROFIT SECTION -->
                          <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-0 p-0 service-edit-formula-col">
                            <div class="service-edit-formula-block">
                              <div class="d-flex justify-content-center">
                                  <div class="text-center">



                                      <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 service_sum_formula_line">

                                          <!-- Service Price -->

                                              <span class="text-dark fw-semibold mx-0-5 service-sum-token" hidden>(Service Price)</span>
                                              <span id="piece_service_info_add" class="text-primary"></span>


                                          <!-- Minus sign -->
                                          <span class="fw-bold mx-0-5 service-sum-op">−</span>

                                          <!-- Ingredient -->


                                              <span id="ingredient_cost_info_add" class="text-secondary service-sum-token"></span>


                                              <span id="totalCostDisplay_main_info_2_bottom_add" class="text-primary mx-0-5"></span>
                                              <span class="service-sum-token" hidden>(Ingredient Cost)</span>
                                            {{-- (Service Components Total Cost) --}}


                                          <!-- Equal sign -->
                                          <span class="fw-bold mx-0-5 service-sum-op">=</span>
                                          <span class="service-sum-token" hidden>(Result)</span>
                                          <span id="terapist_toatal_add" class="fw-bold text-primary mx-0-5"></span>
                                            <!-- Minus sign -->
                                          <span class="fw-bold mx-0-5 service-sum-op">−</span>
                                          <span id="terapist_toatal_commision_add" class="fw-bold text-primary mx-0-5"></span>

                                          <!-- E qual sign -->
                                          <span class="service-sum-token service-sum-token-wide" hidden>
                                            ( <span id="type_service_terapist_table_add" class="text-secondary mx-0-5"></span> )
                                          </span>
                                          <span class="fw-bold mx-0-5 service-sum-op">=</span>

                                          <!-- Profit -->


                                            <span id="profit_main_info_add" class="text-success fw-bold mx-0-5"></span>
                                            <span class="service-sum-token" hidden>(Profit)</span>

                                          <i class="fa-solid fa-circle-info text-dark"
                                              style="font-size:11px; cursor:pointer; margin:0 6px 2px 6px; position:relative;"
                                            onclick="
                                              let t = this.children[0];
                                              let a = this.children[1];

                                              let show = t.style.visibility !== 'visible';

                                              t.style.visibility = show ? 'visible' : 'hidden';
                                              t.style.opacity = show ? '1' : '0';

                                              a.style.visibility = show ? 'visible' : 'hidden';
                                              a.style.opacity = show ? '1' : '0';
                                            ">

                                              <!-- Tooltip box (TOP) -->
                                              <span id="profit_main_info_add_top" style="
                                                visibility:hidden; opacity:0; transition:all .3s;
                                                position:absolute;
                                                bottom:100%; left:50%;
                                                transform:translateX(-70%);
                                                margin-bottom:8px;
                                                background:#1a1a1a; color:white;
                                                padding:10px 14px;
                                                border-radius:8px;
                                                font-size:11px;
                                                white-space:nowrap;
                                                z-index:9999;
                                                box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                pointer-events:none;
                                              ">
                                                Service Price − Ingredient Cost = (Result) - Commision Cost  = Profit
                                              </span>

                                              <!-- Arrow (pointing DOWN) -->
                                              <span style="
                                                visibility:hidden; opacity:0; transition:all .3s;
                                                position:absolute;
                                                bottom:100%; left:50%;
                                                transform:translateX(-50%);
                                                pointer-events:none;
                                                z-index:9999;
                                              ">
                                                <div style="
                                                  width:0; height:0;
                                                  border-left:8px solid transparent;
                                                  border-right:8px solid transparent;
                                                  border-top:8px solid #1a1a1a;
                                                "></div>
                                              </span>

                                          </i>
                                      </div>

                                      <!-- Optional remark text -->
                                      <p id="service_remark_info_edit" class="text-secondary small mt-2"></p>

                                  </div>
                              </div>
                            </div>
                          </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>


              <div id="service_edit_components_collapse_card" class="card mb-1 mt-0 service_collapse_content_ingredet_terapist_zoom" style="display:none;">  

                <div class="card-header d-flex align-items-center justify-content-between cursor-pointer border-bottom py-50 px-1"
                      data-toggle="collapse"
                      data-target="#serviceDetailsCollapseComponentsBottom"
                      aria-expanded="true"
                      aria-controls="serviceDetailsCollapseComponentsBottom">
                  <h5 class="mb-0 form_title receiving_header_info pl-0"><i class="far fa-info-circle"></i> <span id="serviceComponentsBottomHeaderTitle">Basic Information</span></h5>
                  <span id="serviceDetailsComponentsAccordionToggle_bottom"
                        class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text"
                        style="white-space:nowrap; margin-left:0; margin-right:0 !important;">
                    Collapse <i class="fas fa-minus-circle text-secondary"></i>
                  </span>
                </div>

                <div id="serviceDetailsCollapseComponentsBottom" class="mt-1 collapse show">
                <div id="service_terapist_ingredient_div" class="col-md-12 service_terapist_ingredient_div " style="display: none">

                  <div class="row mb-1 mt-0 ml-0 mr-0">
                        <div class="col-12">
                          <div class="row">

                            <!-- LEFT SIDE INFO: SERVICE -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-1">
                              <div class="card shadow-none m-0 service-edit-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                  <h6 class="card-title"><i class="fas fa-share-alt"></i> Service Information</h6>
                                </div>
                                <div class="card-body">
                                <table class="service-edit-kv-table infotbl">
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Service Code</label>
                                    </td>
                                    <td>
                                      <span id="service_code_basic_info_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Service Type</label>
                                    </td>
                                    <td>
                                      <span id="service_type_info_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>

                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Service Category</label>
                                    </td>
                                    <td>
                                      <span id="service_catagory_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                                                  
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Service Name</label>
                                    </td>
                                    <td>
                                      <span id="service_name_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>

                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Duration Minutes</label>
                                    </td>
                                    <td>
                                      <span id="service_duration_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Tolerance Minutes</label>
                                    </td>
                                    <td>
                                      <span id="service_tolerance_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">
                                        Service Price.BV
                                      </label>
                                    </td>
                                    <td>
                                      <span id="service_price_edit" style="font-weight: bold;"></span>
                                      <i class="fa-solid fa-circle-info text-dark ms-1 vat-price-info" tabindex="0">
                                        <span class="vat-price-tooltip">With VAT: 0.00 (price x 1.15)</span>
                                      </i>
                                    </td>
                                  </tr>
                                </table>
                                </div>
                              </div>
                            </div>
                            <input type="hidden" id="service_price_val_calc">

                            <!-- RIGHT SIDE INFO: ACTIVE SERVICE INGREDIENTS -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-1">
                              <div class="card shadow-none m-0 service-edit-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                  <h6 class="card-title"><i class="fas fa-share-alt"></i> Active Service Component Information</h6>
                                </div>
                                <div class="card-body">
                                <table class="service-edit-kv-table infotbl">
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Service Component No.</label>
                                    </td>
                                    <td>
                                      <span id="service_ref_m_info_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">No. of Ingredient</label>
                                    </td>
                                    <td>
                                      <span id="service_ingredent_total_m_info_edit" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label id="terapist_commuiton_type_number_edit" class="frm_lbl">No. of Commission</label>
                                    </td>
                                    <td>
                                      <span id="service_terapist_total_m_info_sc" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label class="frm_lbl">Ingredient Total Cost</label>
                                    </td>
                                    <td>
                                      <span id="total_ingredient_cost_sc" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label id="terapist_commuiton_type_edit" class="frm_lbl">Commission Total Cost</label>
                                    </td>
                                    <td>
                                      <span id="total_terapist_cost_sc" style="font-weight: bold;"></span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td>
                                      <label>Service Components Total Cost </label>
                                    </td>
                                    <td>
                                      <span id="totalCostDisplay__sc" style="font-weight: bold;"></span>

                                    </td>
                                  </tr>
                                </table>
                                <div class="row">

                                      <div class="col-12">

                                              <div class="d-flex flex-column align-items-center text-center">

                                                  <label class="form_lbl mb-50">
                                                    Employee Commission Assigned to This Service
                                                  </label>

                                                  <div class="d-flex justify-content-center align-items-center flex-wrap">

                                                      <span class="badge badge-light text-warning border mx-25 mb-25">
                                                          Pending:
                                                          <span id="service_commission_pending_count_edit">0</span>
                                                      </span>

                                                      <span class="badge badge-light text-secondary border mx-25 mb-25">
                                                          Draft:
                                                          <span id="service_commission_draft_count_edit">0</span>
                                                      </span>

                                                      <span class="badge badge-light text-primary border mx-25 mb-25">
                                                          Verified:
                                                          <span id="service_commission_verified_count_edit">0</span>
                                                      </span>

                                                  </div>

                                              </div>

                                          </div>

                                      </div>
                                </div>
                              </div>
                            </div>

                            <!-- PROFIT SECTION -->
                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-0 p-0 service-edit-formula-col">
                            <div class="row">
                            
                              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 service-edit-formula-block">
                                <div class="d-flex justify-content-center">
                                    <div class="text-center">



                                        <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 service_sum_formula_line">

                                            <!-- Service Price -->

                                                <span class="text-dark fw-semibold mx-0-5" hidden>(Service Price)</span>
                                                <span id="piece_service_info_edit" class="text-primary" style="font-weight: bold;"></span>


                                            <!-- Minus sign -->
                                            <span class="fw-bold mx-0-5">−</span>

                                            <!-- Ingredient + Therapist Cost -->

                                                {{-- <span class="text-dark fw-semibold">Total Cost:</span> --}}

                                                <span hidden id="ingredient_cost_info_edit" class="text-secondary"></span>
                                                <span id="totalCostDisplay_main_info_2_bottom_edit" class="text-primary mx-0-5" style="font-weight: bold;"></span>

                                                {{-- (Ingredient Cost) --}}




                                            <!-- Equal sign -->
                                            <span class="fw-bold mx-0-5">=</span>
                                            {{-- (Result) --}}
                                            <span id="terapist_toatal_edit" class="fw-bold mx-0-5" style="font-weight: bold;"></span>
                                            <!-- Minus sign -->
                                            <span class="fw-bold mx-0-5 service-sum-op">−</span>

                                            <span id="terapist_toatal_commision_edit" class="fw-bold mx-0-5 text-primary" style="font-weight: bold;"></span>

                                            <!-- E qual sign -->
                                            {{-- (
                                              <span id="type_service_terapist_table_edit" class="text-secondary mx-0-5"></span>

                                            ) --}}
                                            <span class="fw-bold mx-0-5 service-sum-op">=</span>

                                            <!-- Profit -->
                                            <span id="profit_main_info_edit" class="text-success fw-bold mx-0-5" style="font-weight: bold;"></span>
                                            {{-- (Profit) --}}

                                            <i class="fa-solid fa-circle-info text-dark mx-0-5" id="top_add_edit_service_componet_sum"
                                                style="font-size:11px; cursor:pointer; margin:0 6px 2px 6px; position:relative;"
                                              onclick="
                                                  let t = this.children[0];
                                                  let a = this.children[1];

                                                  let show = t.style.visibility !== 'visible';

                                                  t.style.visibility = show ? 'visible' : 'hidden';
                                                  t.style.opacity = show ? '1' : '0';

                                                  a.style.visibility = show ? 'visible' : 'hidden';
                                                  a.style.opacity = show ? '1' : '0';
                                                ">

                                                <!-- Tooltip box (TOP) -->
                                                <span style="
                                                  visibility:hidden; opacity:0; transition:all .3s;
                                                  position:absolute;
                                                  bottom:100%; left:50%;
                                                  transform:translateX(-90%);
                                                  margin-bottom:8px;
                                                  background:#1a1a1a; color:white;
                                                  padding:10px 14px;
                                                  border-radius:8px;
                                                  font-size:11px;
                                                  white-space:nowrap;
                                                  z-index:9999;
                                                  box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                  pointer-events:none;
                                                ">
                                                  Service Price − Ingredient Cost = (Result) - Commission Cost = Profit
                                                </span>

                                                <!-- Arrow (pointing DOWN) -->
                                                <span style="
                                                  visibility:hidden; opacity:0; transition:all .3s;
                                                  position:absolute;
                                                  bottom:100%; left:50%;
                                                  transform:translateX(-50%);
                                                  pointer-events:none;
                                                  z-index:9999;
                                                ">
                                                  <div style="
                                                    width:0; height:0;
                                                    border-left:8px solid transparent;
                                                    border-right:8px solid transparent;
                                                    border-top:8px solid #1a1a1a;
                                                  "></div>
                                                </span>

                                            </i>
                                        </div>

                                        <!-- Optional remark text -->
                                        <p id="service_remark_info_edit" class="text-secondary small"></p>

                                    </div>
                                </div>
                              </div>
                              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                                <div class="statuses_id_container d-flex flex-column align-items-center mt-1"
                                  >



                                    <label class="form-label mb-50 text-center"
                                          for="statuses_id_service_componet">
                                        Status <span class="text_denger_custom">*</span>
                                    </label>

                                    <select class="form-select select2"
                                            id="statuses_id_service_componet"
                                            name="statuses_id_service_componet"
                                          >

                                        <option selected disabled value="">Select One</option>
                                        <option value="9">Active</option>
                                        <option value="10">Inactive</option>

                                    </select>

                                    <div class="text-danger text-center mt-50"
                                        id="statuses_id_service_componet-error">
                                    </div>

                                </div>
                              </div>
                            </div>  
                            </div>


                          </div>
                        </div>

                  </div>
                </div>
                </div>
              </div>
              <fieldset class="fset">
                <legend style="
                    text-align: center;
                    width: auto;
                    margin: 0 auto;
                    display: block;
                    border: 1px solid #ddd;
                    border-radius: 20px;
                    padding: 0 15px;
                    background: white;
                    font-weight: bold;
                  ">service components </legend>
                {{-- <div class="d-flex justify-content-end pb-1">

                  <div class="col-md-1 mb-0 statuses_id_container  flex-column flex-sm-row" id="statuses_id_container">
                      <label class="form-label" for="statuses_id">Status
                          <span class="text_denger_custom">*</span>
                      </label>
                      <select class="form-select select2" id="statuses_id_service_componet" name="statuses_id_service_componet">
                        <option selected disabled value="">Select One</option>
                        <option value="9" >Active</option>
                          <option value="10">Inactive</option>
                      </select>
                      <div class="text-danger" id="statuses_id_service_componet-error"></div>
                      @error('statuses_id') <script>document.getElementById('statuses_id_error').innerText = '{{ $message }}';</script> @enderror
                  </div>
                </div> --}}

                <div class="row service_componet_table_zoom">


                  <!-- Two side-by-side fieldsets -->
                  <div class="col-xl-6 col-lg-12 col-md-12" id="ingredients_panel_col">
                    <fieldset class="fset">
                      <legend>Ingrediants </legend>

                      <div id="ingredientsTable_div" >
                          <table id="ingredientsTable" class=" display table-striped table-bordered table-hover ingredientsTable  " style="width:100%;font-size:12px;">
                            <thead class="thead-light">
                              <tr>
                                <th>#</th>
                                <th>Item Name</th>
                                <th data-toggle="tooltip"
                                    data-placement="top"
                                    title="Unit of Measurement">
                                    UOM
                                </th>

                                <th data-toggle="tooltip"
                                    data-placement="top"
                                    title="Quantity">
                                    Qty.
                                </th>
                                <th>Unit Cost</th>
                                <th class="d-none">Unit Cost + VAT</th>
                                <th>Total Cost</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody id="ingredientsBody">
                              <!-- Rows will be added dynamically -->
                            </tbody>
                            <tfoot hidden>
                              <tr>
                                <th colspan="2" class="text-end">Total </th>
                                <th></th>
                                <th id="totalQty">0</th>
                                <th id="totalUnitCost">0</th>
                                <th id="totalUnitCostVat" class="d-none">0</th>
                                <th id="totalCost">0</th>
                                <th></th>
                              </tr>
                            </tfoot>
                          </table>
                      </div>

                      <div id="ingredientsFoot" class="ingredients-summary   rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                          <div>
                            @can('Service-Edit')
                              <button type="button" onclick="addIngredient()" class="btn btn-sm btn-outline-primary add-row">
                                <i class="fa fa-plus"></i> Add Ingredient
                              </button>
                            @endcan
                          </div>
                          <div class="text-end" id="subtotalCost_div">
                            <div class="fw-semibold">Ingredients Total Cost : <span id="subtotalCost" class="text-primary" style="font-weight:700;">0</span> </div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </div>

                  <div class="col-xl-6 col-lg-12 col-md-12" id="commission_panel_col">
                    <fieldset class="fset">
                      <legend>Commission </legend>


                      <div >
                        <div id="therapistDiv_table">
                          <table id="therapistTable" class="table display table-striped table-bordered table-hover therapistTable  preserve-case" style="width:100%;font-size:12px;">
                            <thead class="thead-light">
                            <tr>
                              <th>#</th>
                              <th>Therapist</th>
                              <th >Qty.</th>
                              <th>Commission%</th>
                              <th>
                                Unit Cost 
                                  <i class="fa-solid fa-circle-info text-dark"
                                                      style="font-size:11px; cursor:pointer; margin-left:4px; position:relative;"
                                                      onmouseenter="this.children[0].style.visibility='visible'; this.children[0].style.opacity='1'; this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';"
                                                      onmouseleave="this.children[0].style.opacity='0'; this.children[1].style.opacity='0'; setTimeout(()=>{this.children[0].style.visibility='hidden'; this.children[1].style.visibility='hidden'},300);">

                                                      <!-- Tooltip box (BOTTOM) -->
                                                      <span style="
                                                        visibility:hidden; opacity:0; transition:all .3s;
                                                        position:absolute;
                                                        top:100%; left:50%;
                                                        transform:translateX(-50%);
                                                        margin-top:8px;
                                                        background:#1a1a1a; color:white;
                                                        padding:10px 14px;
                                                        border-radius:8px;
                                                        font-size:16px;
                                                        white-space:nowrap;
                                                        z-index:9999;
                                                        box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                        pointer-events:none;
                                                      ">

                                                        Service Price − Ingredient (Commission % / 100)
                                                      </span>

                                                      <!-- Arrow (pointing UP) -->
                                                      <span style="
                                                        visibility:hidden; opacity:0; transition:all .3s;
                                                        position:absolute;
                                                        top:100%; left:50%;
                                                        transform:translateX(-50%);
                                                        margin-top:0;
                                                        pointer-events:none;
                                                        z-index:9999;
                                                      ">
                                                        <div style="
                                                          width:0; height:0;
                                                          border-left:8px solid transparent;
                                                          border-right:8px solid transparent;
                                                          border-bottom:8px solid #1a1a1a;
                                                        "></div>
                                                      </span>

                                                    </i>
                              </th>
                              <th>Total Cost
                                  <i class="fa-solid fa-circle-info text-dark"
                                                      style="font-size:11px; cursor:pointer; margin-left:4px; position:relative;"
                                                      onmouseenter="this.children[0].style.visibility='visible'; this.children[0].style.opacity='1'; this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';"
                                                      onmouseleave="this.children[0].style.opacity='0'; this.children[1].style.opacity='0'; setTimeout(()=>{this.children[0].style.visibility='hidden'; this.children[1].style.visibility='hidden'},300);">

                                                      <!-- Tooltip box (BOTTOM) -->
                                                      <span style="
                                                        visibility:hidden; opacity:0; transition:all .3s;
                                                        position:absolute;
                                                        top:100%; left:50%;
                                                        transform:translateX(-50%);
                                                        margin-top:8px;
                                                        background:#1a1a1a; color:white;
                                                        padding:10px 14px;
                                                        border-radius:8px;
                                                        font-size:13px;
                                                        white-space:nowrap;
                                                        z-index:9999;
                                                        box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                        pointer-events:none;
                                                      ">

                                                      Quantity * Unit Cost = Total Cost
                                                      </span>

                                                      <!-- Arrow (pointing UP) -->
                                                      <span style="
                                                        visibility:hidden; opacity:0; transition:all .3s;
                                                        position:absolute;
                                                        top:100%; left:50%;
                                                        transform:translateX(-50%);
                                                        margin-top:0;
                                                        pointer-events:none;
                                                        z-index:9999;
                                                      ">
                                                        <div style="
                                                          width:0; height:0;
                                                          border-left:8px solid transparent;
                                                          border-right:8px solid transparent;
                                                          border-bottom:8px solid #1a1a1a;
                                                        "></div>
                                                      </span>

                                                    </i>
                              </th>

                              <th>Action</th>
                            </tr>

                            </thead>
                            <tbody id="tableBody"></tbody>
                            <tfoot hidden>
                              <tr>
                                <th colspan="2" class="text-end">SUB TOTAL  </th>
                                <th id="totalTherapistQty">0</th>       <!-- Number of Therapists -->
                                <th id="totalCommissionPercent">0</th>  <!-- Commission (%) -->
                                <th id="totalCommissionCost">0</th>     <!-- Commission Cost -->
                                <th id="totalCommissionCost_only">0</th>     <!-- Commission Cost -->
                                <th ></th>
                              </tr>
                            </tfoot>

                          </table>

                        </div>


                        <div id="rangeTable_div">
                          <table id="rangeTable" class="table display table-striped table-bordered table-hover  rangeTable preserve-case" width="100%">
                            <thead class="thead-light">
                            <tr>
                              <th>#</th>
                              <th>From</th>
                              <th>To</th>
                              <th>Commission%</th>
                              <th>Unit Cost
                              
                                      
                                                   <i class="fa-solid fa-circle-info text-dark" id="fa-circle-info_range"
                                                      style="font-size:11px; cursor:pointer; margin-left:4px; position:relative;"
                                                      onmouseenter="this.children[0].style.visibility='visible'; this.children[0].style.opacity='1'; this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';"
                                                      onmouseleave="this.children[0].style.opacity='0'; this.children[1].style.opacity='0'; setTimeout(()=>{this.children[0].style.visibility='hidden'; this.children[1].style.visibility='hidden'},300);">

                                                      <!-- Tooltip box (BOTTOM) -->
                                                      <span style="
                                                        visibility:hidden; opacity:0; transition:all .3s;
                                                        position:absolute;
                                                     
                                                        transform:translateX(-90%);
                                                        margin-top:16px;
                                                        background:#1a1a1a; color:white;                                                       
                                                        border-radius:8px;
                                                    
                                                        white-space:nowrap;
                                                        z-index:9999;
                                                        box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                        pointer-events:none;
                                                      ">

                                                                                                      From or To * Commission% = Unit Cost

                                                      </span>

                                                      <!-- Arrow (pointing UP) -->
                                                      <span style="
                                                        visibility:hidden; opacity:0; transition:all .3s;
                                                        position:absolute;
                                                        top:100%; left:50%;
                                                        transform:translateX(-50%);
                                                        margin-top:0;
                                                        pointer-events:none;
                                                        z-index:9999;
                                                      ">
                                                        <div style="
                                                          width:0; height:0;
                                                          border-left:8px solid transparent;
                                                          border-right:8px solid transparent;
                                                          border-bottom:8px solid #1a1a1a;
                                                        "></div>
                                                      </span>

                                                    </i>                                          
                              </th>
                              <th>Action</th>
                            </tr>

                            </thead>
                            <tbody id="rangeTableBody"></tbody>
                            <tfoot class="d-none">
                              <tr>
                                <th colspan="1" class="text-end">TOTAL</th>
                                <th id="totalfromQty">0</th>
                                <th id="totalToQty">0</th>
                                <th id="totalCommission_persent_range">0</th>
                                <th id="totalCommissionCost_range">0</th>
                                <th></th>
                              </tr>
                            </tfoot>
                          </table>
                        </div>

                      </div>

                      <div id="tableFoot" class="therapist-summary rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                          <!-- Left controls -->
                          <div class="d-flex align-items-center gap-3">

                            @can('Service-Edit')
                              <button type="button" onclick="addRow()" id="addcommission_btn"
                                  class="btn btn-sm btn-outline-primary add-row">
                                <i class="fa fa-plus"></i> Add Commission
                              </button>
                            @endcan



                          </div>
                            <div class="  mb-1" id="rangeSwitch_div">
                              <label class="custom-switch">
                                  {{-- <input type="checkbox" id="rangeSwitch" onchange="addRange(this)"> --}}
                                  {{-- <span class="slider"></span> --}}
                                  <span class="switch-label" id="range_title" style="font-weight:700;">---</span>
                              </label>
                            </div>                        

                          <!-- Right summary -->
                          <div class="text-end" id="therapistSummary_div">
                            <div class="fw-semibold">
                            <label id="Therapist_Total_Cost_label">Commission Total Cost</label>  : <span id="totalCommission"  style="font-weight:700;">0</span>
                            </div>
                          </div>

                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div>
                <!-- Breakdown Row (Beautiful & Clear) -->
                <div class="row mb-1 mt-1 service_componet_table_zoom_add_service d-flex justify-content-center align-items-center">
                    <div class="d-inline-flex align-items-center justify-content-center flex-wrap fw-bold text-center">
                                <label id="lbl_add_edit_service_componet_sum" class="edit-service-components-hide" for="">(Total Ingredient)</label>
                                    <i hidden  id="add_edit_service_componet_sum"   class="fa-solid fa-circle-info text-dark add_edit_service_componet_sum"
                                          style="font-size:11px; cursor:pointer; margin:0 6px 2px 6px; position:relative;"
                                          onclick="
                                          let t = this.children[0];
                                          let a = this.children[1];

                                          let show = t.style.visibility !== 'visible';

                                          t.style.visibility = show ? 'visible' : 'hidden';
                                          t.style.opacity = show ? '1' : '0';

                                          a.style.visibility = show ? 'visible' : 'hidden';
                                          a.style.opacity = show ? '1' : '0' ";>

                                          <!-- Tooltip box (BOTTOM) -->
                                          <span style="
                                            visibility:hidden; opacity:0; transition:all .3s;
                                            position:absolute;
                                            top:100%; left:50%;
                                            transform:translateX(-4%);
                                            margin-top:8px;
                                            background:#1a1a1a; color:white;
                                            padding:10px 14px;
                                            border-radius:8px;
                                            font-size:10px;
                                            white-space:nowrap;
                                            z-index:9999;
                                            box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                            pointer-events:none;
                                          ">

                                            Total Ingredient + Total Terpaist = Service Components Total Cost
                                          </span>

                                          <!-- Arrow (pointing UP) -->
                                          <span style="
                                            visibility:hidden; opacity:0; transition:all .3s;
                                            position:absolute;
                                            top:100%; left:50%;
                                            transform:translateX(-50%);
                                            margin-top:0;
                                            pointer-events:none;
                                            z-index:9999;
                                          ">
                                            <div style="
                                              width:0; height:0;
                                              border-left:8px solid transparent;
                                              border-right:8px solid transparent;
                                              border-bottom:8px solid #1a1a1a;
                                            "></div>
                                          </span>

                                    </i>
                        <span id="tot_ingredient_edit" class="text-primary mx-0-5" style="font-weight: bold;">0</span>

                        <span class="fw-bold mx-0-2">+</span>

                        <span id="tot_terapist_edit" class="text-primary mx-0-2" style="font-weight: bold;">0</span>
                        <span class="mx-0-2 edit-service-components-hide">( <span id="tot_terapist_label" class="m-0"></span> )</span>
                    </div>



                    <div class="d-inline-flex align-items-center justify-content-center flex-wrap fw-bold text-center">
                      <span class="fw-bold mx-0-2">=</span>

                        <span id="totalCostDisplay" class="text-success mx-0-2" style="font-weight: bold;">0</span>
                        <span id="lbl_service_com_tot" class="text-muted ms-2 edit-service-components-hide" style="font-weight: bold;">(Service Components Total Cost)</span>
                        <i class="fa-solid fa-circle-info text-dark mx-0-5 "
                          id="bottom_add_edit_service_componet_sum"
                          style="font-size:11px; cursor:pointer; margin:0 6px 2px 6px; position:relative; display:inline-flex; align-items:center; vertical-align:middle;"
                          onclick="
                              let t = this.children[0];
                              let a = this.children[1];

                              let show = t.style.visibility !== 'visible';

                              t.style.visibility = show ? 'visible' : 'hidden';
                              t.style.opacity = show ? '1' : '0';

                              a.style.visibility = show ? 'visible' : 'hidden';
                              a.style.opacity = show ? '1' : '0';
                          ">

                          <span style="
                            visibility:hidden; opacity:0; transition:all .3s;
                            position:absolute;
                            bottom:100%; left:50%;
                            transform:translateX(-88%);
                            margin-bottom:8px;
                            background:#1a1a1a; color:white;
                            padding:10px 14px;
                            border-radius:8px;
                            font-size:13px;
                            white-space:nowrap;
                            z-index:9999;
                            box-shadow:0 4px 15px rgba(0,0,0,0.4);
                            pointer-events:none;
                          ">
                            Ingredients Total Cost + Commission Total Cost = Service Components Total Cost
                          </span>

                          <span style="
                            visibility:hidden; opacity:0; transition:all .3s;
                            position:absolute;
                            bottom:100%; left:50%;
                            transform:translateX(-50%);
                            pointer-events:none;
                            z-index:9999;
                          ">
                            <div style="
                              width:0; height:0;
                              border-left:8px solid transparent;
                              border-right:8px solid transparent;
                              border-top:8px solid #1a1a1a;
                            "></div>
                          </span>
                        </i>

                    </div>
                </div>

              </fieldset>
                        <input type="hidden" name="range_exist" id="range_exist" value="">


          </div>

          <div class="modal-footer">
            <input type="hidden" name="service_id_info" id="service_id_info" value="">
            <input type="hidden" name="service_terapist_ingredient_id_edit" id="service_terapist_ingredient_id_edit" value="">

                @canany(['Add-Service-Componet', 'Edit-Service-Componet'])
                  <button type="submit" class="btn btn-info" id="submit_terapist_ingredient">Save</button>
                @endcanany
              <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger" onclick="open_modal_main()"> <i class="fa-regular fa-xmark"></i> Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <section id="responsive-datatable">
    <div class="app-content content">
      <div class="card">
        <div class="card-body">
        <div class="row align-items-center mt-1 ml-1 mr-1">

            <!-- Left -->
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
                <h4 class="mb-0">
                    Services

                </h4>
            </div>

            <!-- Right -->
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 d-flex justify-content-end align-items-center gap-2">

              <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="refresh_service_table_main()"><i class="fas fa-sync-alt"></i></button>
            

              @can('Service-Add')
                <button type="button" class="btn btn-gradient-info btn-sm addServiceButton header-prop" id="Add_service_btn_preview_concent"><i class="fas fa-plus"></i><span class="header-text">&nbsp;Add</span></button>
              @endcan

            </div>

        </div>
        <hr >
        {{-- <hr class="m-1"> --}}
        <div class="row align-items-center ml-1 mr-1">

            <!-- Active Services -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 ">
                <div class="media">
                    <div class="avatar bg-light-success mr-1">
                        <div class="avatar-content">
                            <i data-feather="users" class="avatar-icon"></i>
                        </div>
                    </div>
                    <div class="media-body my-auto">
                        <span class="font-weight-bolder mb-0" data-stat="client_active">{{ $client_active }}</span>
                        <p class="card-text font-small-3 mb-0">Active Services</p>
                    </div>
                </div>
            </div>

            <!-- Inactive Services -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 ">
                <div class="media">
                    <div class="avatar bg-light-secondary mr-1">
                        <div class="avatar-content">
                            <i data-feather="users" class="avatar-icon"></i>
                        </div>
                    </div>
                    <div class="media-body my-auto">
                        <span class="font-weight-bolder mb-0" data-stat="client_inactive">{{ $client_inactive }}</span>
                        <p class="card-text font-small-3 mb-0">Inactive Services</p>
                    </div>
                </div>
            </div>

            <!-- Total Services -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 ">
                <div class="media">
                    <div class="avatar bg-light-danger mr-1">
                        <div class="avatar-content">
                            <i data-feather="users" class="avatar-icon"></i>
                        </div>
                    </div>
                    <div class="media-body my-auto">
                        <span class="font-weight-bolder mb-0" data-stat="clients_total">{{ $clients_total }}</span>
                        <p class="card-text font-small-3 mb-0">Total Services</p>
                    </div>
                </div>
            </div>

        </div>
        <hr >
        {{-- <hr class="m-1"> --}}
        <div class=" m-0 p-0 table-responsive service_main_table_zoom">
                          <table id="service_table_main" class="display mobile-dt table-striped table-hover table-bordered dt-preload-hidden" width="100%" >
                                                                      <thead>
                                                                        <tr>
                                                                          <th>#</th>
                                                                          <th>Service Code</th>
                                                                          <th>Service Name</th>
                                                                          <th>Price</th>
                                                                          <th>Duration</th>
                                                                          <th>Tolerance</th>
                                                                          <th>Service Components</th>
                                                                          <th>Status</th>
                                                                          <th>Action</th>

                                                                        </tr>
                                                                      </thead>
                                                                      <tbody>
                                                                      </tbody>

                          </table>
        </div>
      </div>
    </div>
    </div>


  </section>

  @include('layout.universal-component')

@endcan
@endsection



@section('scripts')
<script type="text/javascript">
        const therapistRoleSettings = @json(collect($therapist_roles ?? [])->pluck('name')->values());

        function getTherapistRoleValues() {
            const roles = Array.isArray(therapistRoleSettings)
                ? therapistRoleSettings.filter(function(role) { return !!role; })
                : [];

            return roles.length ? roles : ['Main', 'Assistant'];
        }

        let ingredientsTable;
        let therapistTable;
         let rangeTable;
        var piece_service_info,totalCostDisplay_main_info_2_bottom,profit_main_info;
        var is_checked_table_table ;
      function refresh_service_table_main() {

         var service_table_main=$('#service_table_main').DataTable();

        service_table_main.ajax.reload(null, false);
          $.ajax({
              url: '/service_status',
              type: 'GET',
              dataType: 'json',
              success: function (response) {

                  console.log(response);

                  $('[data-stat="client_active"]').text(response.service_active);
                  $('[data-stat="client_inactive"]').text(response.service_inactive);
                  $('[data-stat="clients_total"]').text(response.clients_total);

              },
              error: function (xhr, status, error) {
                  console.error("Failed to load service status:", error);
              }
          });

      }
function hideTooltipChildren(el) {
  if (!el || !el.children || el.children.length < 2) {
    return;
  }

  el.children[0].style.visibility = 'hidden';
  el.children[1].style.visibility = 'hidden';
  el.children[0].style.opacity = '0';
  el.children[1].style.opacity = '0';
}

function toggleTableScrollState(tableSelector, extraWrappers = []) {
  const $table = $(tableSelector);
  if (!$table.length) return;

  let rowCount = 0;

  if ($.fn.DataTable.isDataTable(tableSelector)) {
    rowCount = $table.DataTable().rows().count();
  } else {
    rowCount = $table.find('tbody tr').not('.dataTables_empty').length;
  }

  const shouldHideScroll = rowCount === 0;
  const wrapperSelectors = Array.isArray(extraWrappers) ? extraWrappers : [extraWrappers];
  const $autoWrapper = $table.closest('.dataTables_wrapper');

  wrapperSelectors.forEach(function (selector) {
    if (!selector) return;
    $(selector).toggleClass('table-no-scroll', shouldHideScroll);
  });

  if ($autoWrapper.length) {
    $autoWrapper.toggleClass('table-no-scroll', shouldHideScroll);
  }
}

document.addEventListener('click', function (e) {
  [
    'top_profit_main_info',
    'add_edit_service_componet_sum',
    'top_add_edit_service_componet_sum',
    'bottom_add_edit_service_componet_sum'
  ].forEach(function (id) {
    const el = document.getElementById(id);
    if (el && !el.contains(e.target)) {
      hideTooltipChildren(el);
    }
  });
});

// Touch-first support for formula info icons (open on first tap)
document.addEventListener('touchstart', function (e) {
  const icon = e.target.closest('i.fa-circle-info.text-dark[onclick]');
  if (!icon) return;
  e.preventDefault();
  icon.click();
}, { passive: false });

$(document).ready(function () {
    // Disable body scroll when any modal is shown
    $('.modal').on('show.bs.modal', function () {
        $('body').css('overflow', 'hidden');
    });

    // Enable body scroll when any modal is hidden
    $('.modal').on('hidden.bs.modal', function () {
        $('body').css('overflow', 'auto');
    });
        function toggleMobileView() {
            const isCardView =
                window.matchMedia("(min-width: 300px) and (max-width: 768px)").matches;

            const $wrapper = $('#service_table_main_wrapper');
            const $rows = $('#service_table_main tbody tr');

            if (isCardView) {
                $('#service_table_main thead').hide();
                $wrapper.find('.dataTables_scrollHead').hide();
                $wrapper.find('.dataTables_paginate').css('justify-content', 'flex-end');

                // 👉 LIGHT BORDER or REMOVE
                $rows.css({
                    'border': '1px solid #e0e0e0',   // light gray
                    'box-shadow': '0 1px 3px rgba(0,0,0,0.05)'
                });

                // OPTIONAL: remove completely
                // $rows.css('border', 'none');

            } else {
                $('#service_table_main thead').show();
                $wrapper.find('.dataTables_scrollHead').show();
                $wrapper.find('.dataTables_paginate').css('justify-content', '');

                // 👉 RESTORE DEFAULT BORDER
                $rows.css({
                    'border': '',
                    'box-shadow': ''
                });
            }
        }

        toggleMobileView();
        $(window).on('resize', toggleMobileView);
        // $('#range_title').text('Flat Commission');
        $('#Therapist_Total_Cost_label').text('Commission Total Cost');
        is_checked_table_table = false;
             $('#therapistTable').show();
               $('#therapistDiv_table').show();
        // $('#rangeTable').hide();
        initializeTherapistTotals();
          // Auto-refresh timer removed: status cards now update only on explicit refresh/actions.
        ingredientsTable = $('#ingredientsTable').DataTable({
            paging: false,          // remove pagination
            searching: false,       // remove search bar
            info: false,             // ✅ show "Showing X to Y of Z entries"
            lengthChange: false,     // ✅ show "Show X entries" dropdown
            autoWidth: false,
            scrollX: false,
            columnDefs: [
                { targets: 5, visible: false, searchable: false }
            ]
        });
        toggleTableScrollState('#ingredientsTable', ['#ingredientsTable_div']);
        $('#ingredientsTable').on('draw.dt', function () {
            toggleTableScrollState('#ingredientsTable', ['#ingredientsTable_div']);
        });

        therapistTable = $('#therapistTable').DataTable({
            paging: false,
            searching: false,
            info: false,             // show info
            lengthChange: false,     // show entries dropdown
            autoWidth: false,
            scrollX: false
        });
        toggleTableScrollState('#therapistTable', ['#therapistTable_div', '#therapistDiv_table']);
        $('#therapistTable').on('draw.dt', function () {
            toggleTableScrollState('#therapistTable', ['#therapistTable_div', '#therapistDiv_table']);
        });

        rangeTable = $('#rangeTable').DataTable({
            paging: false,
            searching: false,
            info: false,             // show info
            lengthChange: false,     // show entries dropdown
            autoWidth: false,
            scrollX: false
        });
        toggleTableScrollState('#rangeTable', ['#rangeTable_div']);
        $('#rangeTable').on('draw.dt', function () {
            toggleTableScrollState('#rangeTable', ['#rangeTable_div']);
        });

        // -----------------------------
        // Range table: readonly enforcer
        // - Uses delegated handlers so behavior survives DataTables redraws
        // - Prevents typing, pasting and mouse-wheel changes on number inputs
        // - Keeps inputs readonly (still submitted with the form)
        // -----------------------------
        function setRangeInputsReadOnly(state = true) {
            const $inputs = $('#rangeTable').find('input[type="number"]');
            if (state) {
                $inputs.prop('readonly', true).attr('aria-readonly', 'true');
            } else {
                $inputs.prop('readonly', false).removeAttr('aria-readonly');
            }
        }

        function enforceRangeReadOnly() {
            // re-apply readonly attribute (useful after draw())
            setRangeInputsReadOnly(true);
        }

        // Apply on every DataTable draw (covers row.add(), ajax reloads, paging, etc.)
        $('#rangeTable').on('draw.dt', function () {
            enforceRangeReadOnly();
            toggleTableScrollState('#rangeTable', ['#rangeTable_div']);
        });

        // Delegated event handlers (persist across redraws)
        // Block all key input / paste into range number inputs
        $(document).off('.rangeTableHandlers'); // remove previous namespaced handlers if any
        $(document).on('keydown.rangeTableHandlers paste.rangeTableHandlers', '#rangeTable input[type="number"]', function (e) {
            e.preventDefault();
        });

        // Prevent mouse wheel changes when a range input is focused (Chrome/Edge behaviour)
        $(document).on('wheel.rangeTableHandlers', '#rangeTable input[type="number"]:focus', function (e) {
            e.preventDefault();
        });

        // Run once now to cover the initially-rendered table
        enforceRangeReadOnly();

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
              const dynamicHeight = Math.floor(window.innerHeight * 0.5) + "px";

              function getCollapsedServiceHeaderText(codeSelector, nameSelector, separator = ' - ') {
                const serviceCode = $.trim($(codeSelector).text() || '');
                const serviceName = $.trim($(nameSelector).text() || '');

                if (serviceCode && serviceName) {
                  return `${serviceCode}${separator}${serviceName}`;
                }

                return serviceCode || serviceName || 'Information';
              }

              function getCollapsedServiceInfoHeaderText() {
                const parts = [
                  '#service_type_info',
                  '#service_catagory',
                  '#service_name'
                ]
                  .map(selector => $.trim($(selector).text() || ''))
                  .filter(Boolean);

                return parts.length ? parts.join(', ') : 'Information';
              }

              // Handle toggle events
                $('#service_collapse_content')
              .on('show.bs.collapse', function() {
                $('#serviceInfoHeaderTitle').text('Basic Information');
                $('#serviceDetailsAccordionToggle')
                  .html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
              })
              .on('hide.bs.collapse', function() {
                $('#serviceInfoHeaderTitle').text(
                  getCollapsedServiceInfoHeaderText()
                );
                $('#serviceDetailsAccordionToggle')
                  .html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
              });

              $('#serviceDetailsCollapseComponents')
              .on('show.bs.collapse', function() {
                $('#serviceComponentsHeaderTitle').text('Basic Information');
                $('#serviceDetailsComponentsAccordionToggle')
                  .html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
              })
              .on('hide.bs.collapse', function() {
                $('#serviceComponentsHeaderTitle').text(
                  getCollapsedServiceHeaderText('#service_code_basic_info_add', '#service_name_ingredet_terapist')
                );
                $('#serviceDetailsComponentsAccordionToggle')
                  .html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
              });

              $('#serviceDetailsCollapseComponentsBottom')
              .on('show.bs.collapse', function() {
                $('#serviceComponentsBottomHeaderTitle').text('Basic Information');
                $('#serviceDetailsComponentsAccordionToggle_bottom')
                  .html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
              })
              .on('hide.bs.collapse', function() {
                $('#serviceComponentsBottomHeaderTitle').text(
                  getCollapsedServiceHeaderText('#service_code_basic_info_edit', '#service_name_edit')
                );
                $('#serviceDetailsComponentsAccordionToggle_bottom')
                  .html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
              });

              // blockUI(cardSection, 'Loading Please Wait...');
              var table = $('#service_table_main').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                responsive: true,
                scrollX: true,
                scrollCollapse: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], ['10', '25', '50', '100']],
                fixedHeader: { header: true, headerOffset: 0 },
                scrollY: dynamicHeight,
                order: [[1, 'desc']],
                select: {
                  style: 'single',
                  info: false
                },
                paging: true,
                searching: true,
                info: true,
                destroy: true,
                searchHighlight: true,
                // ajax: '/service_list',
                ajax: {
                  url: `/service_list`,
                  type: 'GET',
                  data: function (d) {
                      d.filter_price_min = $('#filterPriceMin').val() || '';
                      d.filter_price_max = $('#filterPriceMax').val() || '';
                      const statusVals = ($('#filterServiceStatus').val() || []);
                      d.filter_status = statusVals.join(',');
                  },
                  beforeSend: function () {
                      blockUI(cardSection, 'Loading Please Wait...');
                  },
                  complete: function () {
                      unblockUI(cardSection);
                  }
                },
                pagingType: "simple",
                dom:
                  "<'row mb-2 align-items-center'<'col-12 custom-search'>>" +
                  "<'row'<'col-sm-12'tr>>" +
                  "<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
                language: {
                  emptyTable: "No Concent found",
                  info: "Showing _START_ to _END_ of _TOTAL_ services",
                  infoEmpty: "Showing 0 to 0 of 0 services",
                  paginate: {
                    next: '<span class="dt-text">Next</span><i class="fa-solid fa-chevron-right dt-icon"></i>',
                    previous: '<i class="fa-solid fa-chevron-left dt-icon"></i><span class="dt-text">Prev</span>'
                  }
                },
                columns: [
                  { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                  { data: 'code', name: 'services.code' },
                  { data: 'service_name', name: 'services.ServiceName' },
                  { data: 'price', name: 'services.price' },
                  { data: 'duration', name: 'services.duration' },
                  { data: 'tolerance', name: 'services.tolerance' },
                  { data: 'ingredients_terapists_count', name: 'ingredients_terapists_count' },
                  // { data: 'therapist_count', name: 'categories.name' },
                  { data: 'status',
                   name: 'statuses.StatusName' ,
                   searchable: true,
                    render: function(data, type, row) {
                         const rawStatus = data ?? row?.Status ?? row?.status;
                         const statusText = (rawStatus || 'N/A').toString().trim();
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
                      className: 'text-center',

                      render: function (data, type, row) {
                        const escapedTitle = row.title ? row.title.replace(/"/g, '&quot;') : '';
                        const escapedStatus = row.status ? row.status.replace(/"/g, '&quot;') : '';
                        return `
                          <a class="info_question" href="javascript:void(0)"
                            data-id="${row.id}"
                            title="View Details"
                            onclick="event.stopPropagation(); service_ingridents_terapist('${row.id}', this)">
                            <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                          </a>`;
                      }
                    }
                ],
                initComplete: function () {
                    const api = this.api();
                    api.columns.adjust();
                    if (api.fixedHeader && typeof api.fixedHeader.adjust === 'function') {
                        api.fixedHeader.adjust();
                    }
                    toggleTableScrollState('#service_table_main', ['#service_table_main_wrapper']);
                    requestAnimationFrame(function () {
                        $('#service_table_main').removeClass('dt-preload-hidden');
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

                    toggleTableScrollState('#service_table_main', ['#service_table_main_wrapper']);

                }
                });

                table.one('draw.dt', function () {
                    table.columns.adjust();
                    if (table.fixedHeader && typeof table.fixedHeader.adjust === 'function') {
                        table.fixedHeader.adjust();
                    }
                    toggleTableScrollState('#service_table_main', ['#service_table_main_wrapper']);
                    $('#service_table_main').removeClass('dt-preload-hidden');
                });
                // $('#service_table_main').on('init.dt', function () {
                //     toggleMobileView();
                // });
                // table.on('draw.dt', function () {
                //     toggleMobileView();
                // });
              function isServiceMainTouchView() {
                  return window.matchMedia("(min-width: 300px) and (max-width: 768px)").matches;
              }

              function resolveServiceMainRow(target) {
                  const $clickedRow = $(target).closest('tr');
                  return $clickedRow.hasClass('child') ? $clickedRow.prev('tr') : $clickedRow;
              }

              $(document)
                  .off('touchstart.serviceMainRowTap', '#service_table_main tbody tr')
                  .on('touchstart.serviceMainRowTap', '#service_table_main tbody tr', function () {
                      if (!isServiceMainTouchView()) return;

                      const $row = resolveServiceMainRow(this);
                      if (!$row.length) return;

                      $('#service_table_main tbody tr').removeClass('tap-row');
                      $row.addClass('tap-row');
                  });

              $(document)
                  .off('touchend.serviceMainRowTap touchcancel.serviceMainRowTap', '#service_table_main tbody tr')
                  .on('touchend.serviceMainRowTap touchcancel.serviceMainRowTap', '#service_table_main tbody tr', function () {
                      const $row = resolveServiceMainRow(this);
                      if ($row.length) {
                          $row.removeClass('tap-row');
                      }
                  });

              $(document)
                  .off('click.serviceMainRowTap', '#service_table_main tbody tr')
                  .on('click.serviceMainRowTap', '#service_table_main tbody tr', function (e) {
                      if ($(e.target).closest('a, button, input, select, textarea, label').length) return;

                      const $row = resolveServiceMainRow(this);
                      if (!$row.length) return;

                      const rowData = table.row($row[0]).data();
                      const fallbackId = $row.find('.info_question[data-id]').attr('data-id');
                      const rowId = (rowData && typeof rowData.id !== 'undefined') ? rowData.id : fallbackId;

                      if (typeof rowId !== 'undefined' && rowId !== null && rowId !== '') {
                          setActiveServiceMainRow(rowId, $row[0]);
                      }
                  });

              let resizeTimer;

              function adjustTable() {
                  table.columns.adjust().responsive.recalc().draw(false);
              }

              $(window).on('resize', function () {
                  clearTimeout(resizeTimer);
                  resizeTimer = setTimeout(adjustTable, 200);
              });
              setTimeout(function() {
                table.columns.adjust();
              }, 300);
              document.getElementById('tolerance').addEventListener('input', function () {
                  const value = this.value;

                  if (value !== "") {

                      if (value < 1 || value > 1000) {
                          Swal.fire({
                              icon: 'error',
                              title: 'Invalid Input',
                              text: 'Tolerance Minutes must be between 1 and 1000 minutes.',
                              confirmButtonColor: '#d33',
                          });

                          this.value = ''; // reset the field
                          this.focus();
                      }
                  }
              });
              document.getElementById('duration').addEventListener('input', function () {
                  const value = this.value;

                  if (value !== "") {

                      if (value < 1 || value > 1000) {
                          Swal.fire({
                              icon: 'error',
                              title: 'Invalid Input',
                              text: 'Duration must be between 1 and 1000 minutes.',
                              confirmButtonColor: '#d33',
                          });

                          this.value = ''; // reset the field
                          this.focus();
                      }
                  }
              });
              $("#service_table_main_wrapper .custom-search").html(`
                <div class="row  service-inline-filters">
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 service-filter-item">
                    <input type="text" id="customSearchBox" class="form-control" placeholder="Search here...">
                  </div>
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 service-filter-item">
                    <input type="number" id="filterPriceMin" class="form-control" min="0" step="0.01" placeholder="Price min">
                  </div>
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 service-filter-item">
                    <input type="number" id="filterPriceMax" class="form-control" min="0" step="0.01" placeholder="Price max">
                  </div>
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 service-filter-item">
                    <select id="filterServiceStatus"
                            class="selectpicker w-100 show-tick"
                            title="Status"
                            data-style="btn btn-outline-secondary waves-effect"
                            multiple
                            data-live-search="true"
                            data-actions-box="true"
                            data-none-selected-text="Status"
                            data-selected-text-format="count > 0"
                            data-count-selected-text="Status ({0})">
                      <option value="Active" selected>Active</option>
                      <option value="Inactive" selected>Inactive</option>
                    </select>
                  </div>
                </div>
              `);

              let serviceFilterTimeout;
              $(document).on("keyup input", "#customSearchBox", function () {
                clearTimeout(serviceFilterTimeout);
                const keyword = this.value;
                serviceFilterTimeout = setTimeout(function () {
                  table.search(keyword).draw();
                }, 300);
              });

              $(document).on("keyup input", "#filterPriceMin, #filterPriceMax", function () {
                clearTimeout(serviceFilterTimeout);
                serviceFilterTimeout = setTimeout(function () { table.draw(); }, 250);
              });

              if ($.fn.selectpicker) {
                if ($('#filterServiceStatus').hasClass('select2-hidden-accessible')) {
                  $('#filterServiceStatus').select2('destroy');
                }
                $('#filterServiceStatus').selectpicker({
                  liveSearch: true,
                  actionsBox: true
                });
                $('#filterServiceStatus').selectpicker('val', []);
                $('#filterServiceStatus').selectpicker('render');
                $('#filterServiceStatus').selectpicker('refresh');
              }

              $(document).on('changed.bs.select', '#filterServiceStatus', function () {
                table.draw();
              });

              initializeSearchHighlighting(table);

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
              // Initialize Select2 for Add Service modal with modal-aware dropdown parent
              $('#service_type, #categories_id, #statuses_id, #commission_type, #range_services_id').select2({
                  dropdownParent: $('#serviceAddModal'),
                  width: '100%'
              });

                // Initialize any pre-rendered therapist selects (modal-aware)
                $('.therapist-select').each(function() {
                  const $sel = $(this);
                  const $modalParent = $sel.closest('.modal');
                  $sel.select2({
                    width: '100%',
                    placeholder: "-- Select Role --",
                    allowClear: true,
                    dropdownParent: $modalParent.length ? $modalParent : $(document.body)
                  });
                });

              // Clear errors on input/change
              $('#price, #remark, #ServiceName').on('input', function() {
                  let fieldId = $(this).attr('id');
                  $(`#${fieldId}_error`).text(''); // Clear field-specific error
                  if ($('.text-danger:empty').length === $('.text-danger').length) {
                      $('#statusdisplay').removeClass('error').text(''); // Clear general error if all field errors are gone
                  }
              });

              $('#service_type, #categories_id, #statuses_id, #duration, #tolerance, #commission_type, #range_services_id').on('change', function() {
                  let fieldId = $(this).attr('id');
                  $(`#${fieldId}_error`).text('');
                  if ($('.text-danger:empty').length === $('.text-danger').length) {
                      $('#statusdisplay').removeClass('error').text('');
                  }
              });


              function updateRangeTitle(commissionType) {
                  const type = String(commissionType ?? '');

                  if (type === '1') {
                      $('#range_title').text('Range Commission');
                  } else if (type === '0') {
                      $('#range_title').text('Flat Commission');
                  } else {
                      $('#range_title').text('---');
                  }
              }

              $('#commission_type').on('change', function () {

                  let commissionType = $(this).val();
                  updateRangeTitle(commissionType);

                  if (commissionType === '0') {
                      $('#range_services_id')
                          .prop('disabled', true)
                          .val(null)
                          .trigger('change'); // important for Select2
                      $('#info_range')
                          .prop('disabled', true)
                          .val(null)
                          .trigger('change'); // important for Select2
                      $('#range_services_id').empty().append('<option value="">Select Range Service</option>');

                  }

                  if (commissionType === '1') {
                      $('#range_services_id')
                          .prop('disabled', false)
                          .trigger('change');
                     $('#info_range')
                          .prop('disabled', false)
                          .val(null)
                          .trigger('change'); // important for Select2
                           $.ajax({
                              url: '/get_range_service_list_spa',
                              type: 'GET',
                              dataType: 'json',
                              success: function (response) {
                                eaching=response.data;
                                  $('#range_services_id').empty().append('<option value="">Select Range Service</option>');
                                  $.each(eaching, function(index, rangeService) {
                                      $('#range_services_id').append(
                                          $('<option></option>')
                                              .attr('value', rangeService.id)
                                              .text(rangeService.name)
                                      );
                                  });

                              },
                              error: function (xhr, status, error) {
                                  console.error("Failed to load service status:", error);
                              }
                          });

                  }
              });

              updateRangeTitle($('#commission_type').val());


              // Handle form submission
              $('#frm_service').on('submit', function(e) {
                  e.preventDefault(); // Prevent default submission

                  // Clear previous error messages
                  $('#statusdisplay').removeClass('error').text('');
                  $('.text-danger').text('');

                  // Get form data
                  let formData = $(this).serialize();

                  // AJAX POST request
                  $.ajax({
                      url: '{{ route('services.store') }}',
                      type: 'POST',
                      data: formData,
                      headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
                      beforeSend: function() {
                         blockUI(cardSection, 'Saving  Please Wait...');
                          $('#submit_client').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                      },
                      success: function(response) {
                          $('#statusdisplay').text(response.message || 'Service added successfully!');
                          $('#frm_service')[0].reset();
                          refresh_service_table_main();
                            toastr.success(response.message);
                          var serviceTable = $('#service_table_main').DataTable();
                                  serviceTable.ajax.reload(null, false);

                          $('#service_type, #categories_id, #statuses_id, #duration, #tolerance').trigger('change');
                          $('#serviceAddModal').modal('hide');
                          unblockUI(cardSection);
                      },
                      error: function(xhr) {
                          unblockUI(cardSection);
                          $('#submit_client').prop('disabled', false).html('<i class="fas fa-plus"></i> Save');

                          // Clear previous errors
                          $('.field-error').html('').hide(); // Use html() to allow <b> tags
                          $('#statusdisplay').removeClass('error').html('');

                          if (xhr.status === 422) {
                              let errors = xhr.responseJSON.errors;
                              $.each(errors, function(field, messages) {
                                  // Show the first error message in bold for each field
                                  let errorEl = $(`#${field}_error`);
                                  if (errorEl.length) {
                                      errorEl.html(`<b>${messages[0]}</b>`).show();
                                  }
                              });

                              // $('#statusdisplay').addClass('error').html('<b>.</b>');
                                       toastr.options = {
                                          "closeButton": true,
                                          "progressBar": true,
                                          "positionClass": "toast-top-center",
                                          "timeOut": "3000"
                                      };

                                     toastr.error('Please Fill The ServiceForm');
                          } else {
                              $('#statusdisplay').addClass('error').html('<b>An error occurred. Please try again.</b>');
                          }
                      }
                      ,
                      complete: function() {
                          $('#submit_client').prop('disabled', false).html('<i class="fas fa-plus"></i> Save');
                      }
                  });
              });
		  setTimeout(() => {
				//  $('#tableLoader_range').remove();
				unblockUI(cardSection);
			}, 3000);

});

function highlightButton($btn) {
    $btn
        .addClass('btn-danger')
        .removeClass('btn-outline-primary')
        .css({
            boxShadow: '0 0 0 0.25rem rgba(220,53,69,.4)'
        })
        .one('click', function () {
            resetButton($(this));
        });
}

function resetButton($btn) {
    $btn
        .removeClass('btn-danger')
        .addClass('btn-outline-primary')
        .css({ boxShadow: '' });
}

function showToast(msg) {
    toastr.error(msg, 'Warning', {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-center",
        timeOut: 8000
    });
}

function resetAllActionButtons() {
    const buttons = [
        $('button[onclick="addIngredient()"]'),
        $('button[onclick="addRow()"]')
    ];

    buttons.forEach($btn => {
        if ($btn.length) {
            resetButton($btn);
        }
    });
}

$('#frm_add_service_information').on('submit', function(e) {

  e.preventDefault();


          // Configure toastr to center notifications for validation messages
          toastr.options = {
              "closeButton": true,
              "progressBar": true,
              "positionClass": "toast-top-center",
              "timeOut": "5000",
              "preventDuplicates": true
          };

          let formIsValid = true;
          // Collect validation messages (merge into single toast except the combined message)
          let validationMessages = [];
          const combinedMessage = 'Please fill in one of the following fields: Ingredient or Commission.';
          let combinedShown = false;

    /* =========================
       CHECK TABLE EXISTENCE FIRST
    ========================= */
    const ingredientBtn = $('button[onclick="addIngredient()"]');
    const commissionBtn = $('button[onclick="addRow()"]');

    const ingredientsExists = $.fn.DataTable.isDataTable('#ingredientsTable');
    const ingredientsCount = ingredientsExists
        ? $('#ingredientsTable').DataTable().rows().count()
        : $('#ingredientsTable tbody tr').length;

    // Only validate the active table (only one exists at a time)
    let activeTable = null;
    if (is_checked_table_table === true) {
        // Range table is active
        if ($.fn.DataTable.isDataTable('#rangeTable')) {
            activeTable = $('#rangeTable').DataTable();
        }
    } else {
        // Therapist table is active
        if ($.fn.DataTable.isDataTable('#therapistTable')) {
            activeTable = $('#therapistTable').DataTable();
        }
    }

    let commissionRowCount = activeTable ? activeTable.rows().count() : 0;

    const hasIngredients = ingredientsExists && ingredientsCount > 0;
    const hasCommission = activeTable && commissionRowCount > 0;

    // Track if we should show individual messages
    let showIndividualMessages = true;

    // If both tables are empty, show only the combined message
    if (!hasIngredients && !hasCommission) {
        formIsValid = false;
        showIndividualMessages = false; // Don't show individual messages

        highlightButton(
            ingredientBtn,
            'Click here to add at least one ingredient'
        );

        highlightButton(
            commissionBtn,
            'Click here to add commission details'
        );

        toastr.error(
          combinedMessage,
          'Incomplete Form'
        );
        combinedShown = true;
    }

    /* NOTE: Removed mutual-requirement validation so either Ingredients OR Commission
       may be present. Row-level validation below still enforces completeness of
       any existing rows in either table. */

    /* =========================
      INGREDIENT ROW VALIDATION
    ========================= */
    if (ingredientsExists && ingredientsCount > 0) {

        const ingredientTable = $('#ingredientsTable').DataTable();

        ingredientTable.rows().every(function (idx) {
            const $row = $(this.node());

            const selectVal = $row.find('select.ingredient-select').val();
            const customInput = $row.find('input.ingredient-input');
            const customName = customInput.length
                ? $.trim(customInput.val())
                : '';

            const $qtyInput = $row.find('input[type="number"]').eq(0);
            const $unitCostInput = $row.find('input[type="number"]').eq(1);

            const qty = parseFloat($qtyInput.val()) || 0;
            const unitCost = parseFloat($unitCostInput.val()) || 0;

            // ❌ invalid row
            if ((selectVal === '' && customName === '') || qty <= 0 || unitCost <= 0) {

                formIsValid = false;

                highlightButton(
                    ingredientBtn,
                    'Please complete the ingredient row'
                );

                // mark fields
                if (selectVal === '') {
                    $row.find('.select2-selection')
                        .css({ border: '1px solid red', background: '#ffe6e6' });
                }

                if (customInput.length && customName === '') {
                    markRowInputInvalid(customInput);
                }

                if (qty <= 0) {
                    markRowInputInvalid($qtyInput);
                }

                if (unitCost <= 0) {
                    markRowInputInvalid($unitCostInput);
                }

                validationMessages.push(`Please complete all fields in ingredient row ${idx + 1}.`);

                return false; // ⛔ stop loop
            }
        });
    }

    /* NOTE: Removed mutual-requirement validation so either Ingredients OR Commission
       may be present. Row-level validation below still enforces completeness of
       any existing rows in either table. */
    // -------------------------
    // 2️⃣ ROW-LEVEL CHECK (ONLY IF TABLE HAS ROWS)
    // -------------------------
    else if (activeTable && commissionRowCount > 0) {
        activeTable.rows().every(function () {
            const $row = $(this.node());

            // Therapist table
            if (is_checked_table_table === false && $row.find('select.therapist-select').length) {
                const $therapist = $row.find('select.therapist-select');
                const $qty = $row.find('td:eq(2) input.qty_flat');
                const $commission = $row.find('input.commission_terapist');

                if (!$therapist.val() || !$qty.val() || !$commission.val()) {
                    formIsValid = false;
                    highlightButton(commissionBtn, 'Please complete the current therapist row');

                    if (!$therapist.val()) markRowSelectInvalid($therapist);
                    if (!$qty.val()) markRowInputInvalid($qty);
                    if (!$commission.val()) markRowInputInvalid($commission);

                    validationMessages.push('Please complete all therapist commission fields.');

                    return false; // stop loop
                }
            }
            // Range table
            else if (is_checked_table_table === true) {
                const $from = $row.find('input.from');
                const $to = $row.find('input.to');
                const $commission = $row.find('input.commission');

                if (!$from.val() || !$to.val() || !$commission.val()) {
                    formIsValid = false;
                    highlightButton(commissionBtn, 'Please complete the current commission range');

                    if (!$from.val()) markRowInputInvalid($from);
                    if (!$to.val()) markRowInputInvalid($to);
                    if (!$commission.val()) markRowInputInvalid($commission);

                    validationMessages.push('Please complete all commission range fields.');

                    return false; // stop loop
                }
            }
        });
    }


    /* =========================
       FINAL SUBMIT
    ========================= */
    if (!formIsValid) {
      // If the combined "Ingredient or Commission" message was shown, skip merged messages
      if (!combinedShown && validationMessages.length > 0) {
        const uniqueMessages = Array.from(new Set(validationMessages));
        toastr.error(uniqueMessages.join(' \u2014 '), 'Validation Errors');
      }
      return false;
    }

    // -------------------------
    // 3) DUPLICATE INGREDIENT NAME CHECK (client-side)
    // - Prevent custom ingredient names that already exist in dropdown list
    // - Prevent duplicate custom names within the same submit
    // -------------------------
    const normalizeIngredientName = (val) =>
        (val || '').toString().trim().toLowerCase().replace(/\s+/g, ' ');

    const existingIngredientNames = new Set();
    $('#ingredientsTable tbody tr').each(function () {
        $(this).find('select.ingredient-select option').each(function () {
            const name = normalizeIngredientName($(this).text());
            if (name && name !== 'select') {
                existingIngredientNames.add(name);
            }
        });
    });

    const seenCustomNames = new Set();
    let hasDuplicateName = false;

    $('#ingredientsTable tbody tr').each(function (idx) {
        const $row = $(this);
        const $customInput = $row.find('input.ingredient-input');
        const customNameRaw = $customInput.is(':visible') ? $.trim($customInput.val()) : '';
        const customName = normalizeIngredientName(customNameRaw);

        if (!customName) return;

        if (existingIngredientNames.has(customName)) {
            hasDuplicateName = true;
            markRowInputInvalid($customInput);
            toastr.error(`Ingredient "${customNameRaw}" already exists. Please select it from the list.`, 'Duplicate Ingredient');
            return false;
        }

        if (seenCustomNames.has(customName)) {
            hasDuplicateName = true;
            markRowInputInvalid($customInput);
            toastr.error(`Ingredient "${customNameRaw}" is duplicated in the form.`, 'Duplicate Ingredient');
            return false;
        }

        seenCustomNames.add(customName);
    });

    if (hasDuplicateName) {
        return false;
    }


          var service_id = $('#service_id_info').val();


          // Gather ingredients
          let ingredients = [];

          $('#ingredientsTable tbody tr').each(function() {
              let row = $(this);

              let qty = parseFloat(row.find('input[type=number]').eq(0).val()) || 0;
              let unit_cost = parseFloat(row.find('input[type=number]').eq(1).val()) || 0;
              let hiddenId = row.find('input[name="ingredients_id_row[]"]').val() || null;

              let selectVal = row.find('select.ingredient-select').val();
              let customInput = row.find('input.ingredient-input');
              let customName = customInput.is(':visible') ? $.trim(customInput.val()) : '';

              let ingredientData = {
                  id: hiddenId,
                  regitems_id: customName ? null : (selectVal || null),           // from dropdown
                  custom_name: customName || null,          // ← THIS IS NEW & CRITICAL
                  qty: qty,
                  unit_cost: unit_cost,
                  total_cost: qty * unit_cost,
                  units: row.find('select.measurement-select').val(),
                  remark: null
              };

              ingredients.push(ingredientData);
          });

          let therapists = [];


          if (is_checked_table_table === true) {
              // ---------------------------
              // RANGE MODE (rangeTable)
              // ---------------------------
              $('#rangeTable tbody tr').each(function () {
                  let row = $(this);

                  let hiddenId_therapists = row.find('input[name="therapists_id_row[]"]').val() || null;

                  let fromVal = parseFloat(row.find('input.from').val()) || 0;
                  let toVal   = parseFloat(row.find('input.to').val()) || 0;
                  let commission = parseFloat(row.find('input[type=number]').eq(2).val()) || 0;
                  const commission_cost = parseNumericCellValue(row.find('td:eq(4)'));

                  therapists.push({
                      id: hiddenId_therapists,
                      qty_from: fromVal,
                      qty_to: toVal,
                      commission: commission,
                      total_commission: commission_cost,
                      grand_total: commission_cost
                  });
              });

          } else {
              // ---------------------------
              // NORMAL MODE (therapistTable)
              // ---------------------------
              $('#therapistTable tbody tr').each(function () {
                  let row = $(this);

                  let qty = parseFloat(row.find('input[type=number]').eq(0).val()) || 0;
                  let commission = parseFloat(row.find('input[type=number]').eq(1).val()) || 0;
                  const earned_per_role = parseNumericCellValue(row.find('td:eq(4)'));
                  const commission_cost = parseNumericCellValue(row.find('td:eq(5)'));

                  let hiddenId_therapists = row.find('input[name="therapists_id_row[]"]').val() || null;

                  therapists.push({
                      id: hiddenId_therapists,
                      employes_id: row.find('select.therapist-select').val(),
                      qty: qty,
                      commission: commission,
                      total_commission: earned_per_role,
                      grand_total: commission_cost
                  });
              });
          }



          $('#range_exist').val(is_checked_table_table === true ? 1 : 0);
          let formData = new FormData(this);
          formData.append('ingredients', JSON.stringify(ingredients));
          formData.append('therapists', JSON.stringify(therapists));


          $.ajax({
              url: $(this).attr('action'),
              type: 'POST',
              data: formData,
              processData: false,
              contentType: false,
              beforeSend: () => {
                  blockUI(cardSection, 'Saving Please Wait...');
              },
              complete: () => {
                  // Optional: you can keep this empty
              },
              success: function(res) {
                  if (res.success) {
                           hardResetTables();
                    $.ajax({
                        url: `/service_info/${id_edit_refresh}`,
                        method: 'GET',
                        success: function(response) {

                              $('#service_name, \
                              #service_duration, \
                              #service_tolerance, \
                              #service_catagory, \
                              #service_type_info, \
                              #service_code_basic_info, \
                              #service_code_info_main, \
                              #catgory_service_name, \
                              #price_service, \
                              #service_resource, \
                              #service_profit, \
                              #service_ref_m_info, \
                              #service_terapist_total_m_info, \
                              #service_ingredent_total_m_info, \
                              #ingredient_cost_info, \
                              #commission_total_cost_info, \
                              #piece_service_info, \
                              #profit_main_info, \
                              #service_price, \
                              #total_ingredient_cost, \
                              #total_terapist_cost, \
                              #total_ingredient_cost_sc, \
                              #total_terapist_cost_sc, \
                              #totalCostDisplay_main_info, \
                              #totalCostDisplay__sc, \
                              #totalCostDisplay_main_info_2_bottom'
                              ).text('N/A').prop('readonly', true).removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold');
                              // alert(response.active_resource.is_range );
                              const isRange = response.active_resource.is_range;


                              $('#type_service_terapist_table').text(
                                  isRange === 1
                                      ? 'Maximum Therapist Cost'
                                      : isRange === 0
                                          ? 'Commission Total Cost'
                                          : 'N/A'
                              );



                            // Set consent info (readonly)
                            $('#service_name').text(response.services.service_name || 'N/A').prop('readonly', true);

                            $('#service_duration').text(response.services.tolerance || '').prop('readonly', true);
                            $('#service_tolerance').text(response.services.tolerance || '').prop('readonly', true);
                            $('#service_catagory').text(response.services.category_name || '').prop('readonly', true);
                            $('#service_type_info').text(response.services.service_type || '').prop('readonly', true);
                            $('#service_code_basic_info').text(response.services.code || '').prop('readonly', true);
                            $('#service_code_info_main').text(response.services.code || '').prop('readonly', true);

                            $('#catgory_service_name').text(response.services.category_name || '').prop('readonly', true);
                            $('#price_service').text(response.services.price || '').prop('readonly', true);
                            $('#service_resource').text(response.summary || '').prop('readonly', true);
                            $('#service_profit').text(response.profit || 'N/A').prop('readonly', true);
                            window.serviceInfoActions = response.actions || [];
                            setminilog(window.serviceInfoActions, '#service_minilog');
                            setServiceCommissionStatusCounts(response.commission_status_counts || {});
                            $('#service_ref_m_info').text(response?.active_resource?.ref_number ?? 'N/A').prop('readonly', true);
                            $('#service_terapist_total_m_info').text(response.therapist_count || 'N/A').prop('readonly', true);
                            $('#service_ingredent_total_m_info').text(response.ingredient_count || 'N/A').prop('readonly', true);
                            $('#ingredient_cost_info').text(response.ingredient_price || 'N/A').prop('readonly', true);
                            $('#commission_total_cost_info').text(response.commission_service || 'N/A').prop('readonly', true);
                            // Convert to numbers safely
                            servicePrice   = parseFloat(response.piece_service) || 0;
                            const ingredientCost = parseFloat(response.ingredient_price) || 0;
                            const commissionTotal = Math.max(toNumber(response.commission_service), 0);
                            const service_p       = parseFloat(response.services?.price) || 0;
                            // alert(commissionRate);
                            // ===============================
                            // 1. Therapist (commission) cost
                            // ===============================

                            // Net service value (cannot be negative)
                            setServicePriceVatTooltip(servicePrice);
                            const netServiceValue = Math.max(servicePrice - ingredientCost, 0);
                            piece_service_info =   netServiceValue;
                            var tot_ing_terapist = servicePrice - ingredientCost;
                            // Backend returns saved commission total cost, not a percentage.
                            const therapistCost = commissionTotal;
                            // ===============================
                            // 2. Total cost
                            // ===============================
                            const totalServiceCost = ingredientCost + therapistCost;

                            // ===============================
                            // 3. Profit
                            // ===============================
                            const profit = servicePrice - totalServiceCost;

                            // ===============================
                            // 4. Format for display (ETB)
                            // ===============================
                            const formatETB = (value) => {
                                return new Intl.NumberFormat('en-ET', {
                                    style: 'currency',
                                    currency: 'ETB',
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }).format(value);
                            };

                            // ===============================
                            // 5. Update UI
                            // ===============================

                            $('#ingredient_terapist_toatal').text(
                                tot_ing_terapist
                                    ? tot_ing_terapist.toLocaleString('en-IN')
                                    : '0'
                            );

                            $('#terapist_toatal').text(
                                therapistCost
                                    ? therapistCost.toLocaleString('en-IN')
                                    : '0'
                            );
                            // Piece service info (your first request)
                            $('#piece_service_info')
                                .text(formatNum(servicePrice))
                                .prop('readonly', true);

                            // Ingredient Cost
                            $('#total_ingredient_cost, #total_ingredient_cost_sc')
                                .text(formatNum(ingredientCost))
                                .prop('readonly', true);

                            // Therapist Cost
                            $('#total_terapist_cost, #total_terapist_cost_sc')
                                .text(formatNum(therapistCost))
                                .prop('readonly', true);

                            // Total Service Cost
                            $('#totalCostDisplay_main_info, #totalCostDisplay__sc, #totalCostDisplay_main_info_2_bottom_edit, #totalCostDisplay_main_info_2_bottom')
                                .text(formatNum(totalServiceCost))
                                .prop('readonly', true);
                            $('#totalCostDisplay_main_info_2_bottom')
                                .text(formatNum(ingredientCost))
                                .prop('readonly', true);

                            // Profit
                            $('#profit_main_info')
                                .text(formatNum(profit))
                                .prop('readonly', true)
                                .removeClass('text-success text-danger')
                                .addClass(profit < 0 ? 'text-danger' : 'text-success');

                            // Service Price
                            $('#service_price')
                                .text(formatNum(servicePrice))
                                .prop('readonly', true);

                            // ===============================
                            // 6. Status color
                            // ===============================
                            const statusId = Number(response.services?.statuses_id ?? response.service?.statuses_id ?? 0);
                            const serviceStatus = (
                              response.services?.status ||
                              response.services_status ||
                              (statusId === 9 ? 'Active' : statusId === 10 ? 'Inactive' : statusId === 5 ? 'Pending' : '')
                            ) || 'N/A';
                            let statusClass = 'font-weight-bold ';

                            switch (serviceStatus) {
                                case 'Active':
                                    statusClass += 'text-success';
                                    break;
                                case 'Inactive':
                                    statusClass += 'text-danger';
                                    break;
                                case 'Pending':
                                    statusClass += 'text-warning';
                                    break;
                                case 'Draft':
                                    statusClass += 'text-secondary';
                                    break;
                                default:
                                    statusClass += 'text-muted';
                            }

                            $('#service_status_add, #service_code_info_main')
                                .removeClass('text-success text-danger text-warning text-secondary text-muted text-primary font-weight-bold')
                                .addClass(statusClass)
                                .css('font-weight', '700');

                            $('#service_status_add').html(`<b>${serviceStatus}</b>`);

                        },
                        error: function(xhr) {
                            console.error('Error loading question:', xhr.responseText);
                            toastr.error('Failed to load question data');
                            $('#service_ingridents_terapist_info_modal').modal('hide');
                        }
                    });


                    const main_servies_terapist_ingredient = $('#main_servies_terapist_ingredient').DataTable();
                    main_servies_terapist_ingredient.columns.adjust().draw();

                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true,
                        "positionClass": "toast-top-center",
                        "timeOut": "3000"
                    };

                    toastr.success( res.message || 'success');

                    // Swal.fire('Saved!', res.message, 'success');
                    reloadServiceTables();
                    $('#frm_add_service_information')[0].reset();
                    $('#ingredientsTable_div').hide();
                    $('#therapistTable_div').hide();
                    $('#subtotalCost_div').hide();
                    $('#therapistSummary_div').hide();
                    // $('#service_id_info').val(null);
                    $('#ingredientsBody').empty();
                    $('#service_ingridents_terapist').modal('hide');
                    rowCount = 0;
                    ingredientCount = 0;
                    $('#service_terapist_ingredient_id_edit').val(null);

                  }
                  else {
                      Swal.fire('Error', res.message, 'error');
                  }
              },
              error: function(xhr) {
                  const apiMessage =
                    xhr?.responseJSON?.message ||
                    xhr?.responseJSON?.errors?.ingredients?.[0] ||
                    xhr?.responseText ||
                    'Failed to save service components.';
                  toastr.error(apiMessage, 'Error');
              }
          });

          // Unblock UI after 3 seconds
          setTimeout(() => {
              unblockUI(cardSection);
          }, 2000);
      });

      // Helper function to block UI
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

      // ========== AFTER SAVE REFRESH BOTH ==========
      function reloadServiceTables() {
          var main_servies_terapist_ingredient=$('#main_servies_terapist_ingredient').DataTable();

        main_servies_terapist_ingredient.ajax.reload(null, false);

      }

      var previous_modal =null;
      var id_edit_refresh =null;
       var id_edit_refresh_post =null;
       var service_p =null;
       var reopenServiceInfoAfterServiceUpdate = false;
       var serviceInfoReturnId = null;

      $('#serviceAddModal').on('hidden.bs.modal', function () {
          if (!reopenServiceInfoAfterServiceUpdate || !serviceInfoReturnId) {
              return;
          }

          const serviceInfoIdToReopen = serviceInfoReturnId;
          reopenServiceInfoAfterServiceUpdate = false;
          serviceInfoReturnId = null;
          service_ingridents_terapist(serviceInfoIdToReopen);
      });

      // ---- "Kiosk Items" table (Actions > Kiosk Items) ----
      // Opens ON TOP of the Service and Components Information modal
      // (stacked, not hidden-and-reopened) — same stacking approach the
      // Add/Edit item form uses on top of this one, one level further out.
      // Which service's Kiosk Items table is currently open — needed by
      // the inline issuable-checkbox toggle and the Add/Edit item form,
      // both of which fire after the initial open.
      var currentKioskItemsServiceId = null;
      var currentKioskItemsRegitemsList = [];

      // The Add/Edit item form likewise opens on top of the Kiosk Items
      // table (both stay visible) rather than hiding it, so closing the
      // form just needs to refresh the table in place, not reopen anything.
      $('#service_kiosk_item_form_modal').on('hidden.bs.modal', function () {
          if (!currentKioskItemsServiceId) {
              return;
          }

          fetchAndRenderServiceKioskItems(currentKioskItemsServiceId);
      });

      $('#ServiceKioskItemsBasicInfoCollapse')
          .on('show.bs.collapse', function () {
              $('#serviceKioskItemsBasicInfoToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
          })
          .on('hide.bs.collapse', function () {
              $('#serviceKioskItemsBasicInfoToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
          });

      // Same status-badge/status-active/status-inactive classes the main
      // Services table's own Status column uses, for a consistent look.
      function kioskItemActiveBadge(isActive) {
          return isActive
              ? '<span class="status-badge status-active">Active</span>'
              : '<span class="status-badge status-inactive">Inactive</span>';
      }

      // Which row is currently selected — same click-to-select/then-act-via-
      // footer-Actions pattern the main services table uses
      // (setActiveServiceMainRow + its own Actions dropdown), rather than a
      // per-row action control. Reset on every re-render since row data is
      // rebuilt from scratch each fetch.
      var selectedKioskItem = null;

      // Rows are clickable (selects the row — see the delegated handler
      // below; Edit/View User Log act on the selection from the modal's
      // own footer Actions dropdown) instead of carrying their own per-row
      // action control. Status shows the Active/Inactive state read-only,
      // toggled from the Edit form itself.
      function renderServiceKioskItemsTable(items) {
          const $body = $('#service_kiosk_items_table_body');
          $body.empty();
          selectedKioskItem = null;

          if (!items.length) {
              $body.html('<tr><td colspan="6" class="text-center text-muted">No items on file.</td></tr>');
              return;
          }

          items.forEach(function (item, index) {
              const $row = $(
                  '<tr class="service-kiosk-item-row" style="cursor:pointer;">' +
                      '<td class="kiosk-item-row-number"></td>' +
                      '<td class="kiosk-item-row-name"></td>' +
                      '<td class="kiosk-item-row-qty"></td>' +
                      '<td class="kiosk-item-row-unit"></td>' +
                      '<td class="kiosk-item-row-unit-cost"></td>' +
                      '<td class="text-center kiosk-item-row-status"></td>' +
                  '</tr>'
              );

              $row.find('.kiosk-item-row-number').text(index + 1);
              $row.find('.kiosk-item-row-name').text(item.name);
              $row.find('.kiosk-item-row-qty').text(item.qty);
              $row.find('.kiosk-item-row-unit').text(item.unit || '');
              $row.find('.kiosk-item-row-unit-cost').text(item.unit_cost);
              $row.find('.kiosk-item-row-status').html(kioskItemActiveBadge(item.is_active !== false));
              $row.data('item', item);

              $body.append($row);
          });
      }

      // Fetches and (re)renders the Kiosk Items table content for a
      // service, without touching the modal's own show/hide state — used
      // both by the initial open below and to refresh in place after the
      // Add/Edit item form closes (it no longer hides this modal, so
      // there's nothing to "reopen", just data to refresh).
      function fetchAndRenderServiceKioskItems(serviceId) {
          $.ajax({
              url: `/service_kiosk_items/${serviceId}`,
              method: 'GET',
              success: function (response) {
                  currentKioskItemsRegitemsList = response.regitems_list || [];

                  const service = response.service || {};
                  $('#service_kiosk_items_service_name').text(service.service_name || 'N/A');
                  $('#service_kiosk_items_category').text(service.category_name || 'N/A');

                  // Kiosk Items is its own list now (service_kiosk_items),
                  // independent of the service's recipe — nothing to gate
                  // on, so this always renders (an empty list just shows
                  // the "No items on file." row, same as before).
                  renderServiceKioskItemsTable(response.items || []);
                  $('#service_kiosk_items_content').show();
              },
              error: function () {
                  if (typeof toastr !== 'undefined') {
                      toastr.error('Failed to load treatment package items.');
                  }
              }
          });
      }

      function openServiceKioskItemsModal() {
          const serviceId = $('#service_id_info').val();

          if (!serviceId) {
              return;
          }

          currentKioskItemsServiceId = serviceId;

          $('#ServiceKioskItemsBasicInfoCollapse').collapse('show');
          $('#serviceKioskItemsBasicInfoToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');

          fetchAndRenderServiceKioskItems(serviceId);
          $('#service_kiosk_items_modal').modal('show');
      }

      // View User Log now lives on the modal's own footer Actions dropdown
      // (matching the info modal's convention) rather than per row — reuses
      // the same whole-service log stream/viewer (window.serviceInfoActions
      // + the universal log modal); there's no separate per-item log today.
      $('#service_kiosk_items_edit_action').on('click', function (e) {
          e.preventDefault();

          if (!selectedKioskItem) {
              if (typeof toastr !== 'undefined') {
                  toastr.warning('Select an item from the table first.');
              }
              return;
          }

          openServiceKioskItemFormModal(selectedKioskItem);
      });

      $('#service_kiosk_items_view_log_action').on('click', function (e) {
          e.preventDefault();
          viewActionServiceInformatoin();
      });

      function kioskItemRegitemOptionText(value) {
          return String(value ?? '')
              .replace(/&/g, '&amp;')
              .replace(/"/g, '&quot;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;');
      }

      // Regitems runs into the thousands — one HTML string built and set
      // via a single .html() call instead of ~4000 individual jQuery
      // $('<option>')/.append() calls, which is what made opening Add/Edit
      // feel slow (especially over a production/cloud connection): that
      // loop was doing thousands of separate DOM insertions on every open.
      function populateServiceKioskItemRegitemSelect(selectedRegitemId) {
          const $select = $('#service_kiosk_item_form_regitem');
          const selected = selectedRegitemId ? String(selectedRegitemId) : '';

          // Blank placeholder first and always left selected on Add (no
          // selectedRegitemId) — without it, the browser defaults a plain
          // <select> to its first real <option> the instant options are
          // appended, silently "choosing" an item nobody picked.
          let html = '<option value="">Select item</option>';

          currentKioskItemsRegitemsList.forEach(function (regitem) {
              const value = String(regitem.id);
              html += `<option value="${kioskItemRegitemOptionText(value)}"${value === selected ? ' selected' : ''}>${kioskItemRegitemOptionText(regitem.name)}</option>`;
          });

          $select.html(html).val(selected);

          // select2 gives this a built-in search box (essential with
          // thousands of options — scrolling a plain native <select> to
          // find one by eye isn't workable) — initialized once and just
          // refreshed afterward, same convention refreshIngredientSelectOptions()
          // uses for the Edit Service form's own regitem picker. dropdownParent
          // is required here specifically because this select lives inside a
          // Bootstrap modal that's itself stacked on top of another modal
          // (the Treatment Package table) — without it, select2's dropdown
          // list renders detached from both and ends up clipped/hidden
          // behind them instead of opening on top where it's actually usable.
          if ($select.hasClass('select2-hidden-accessible')) {
              $select.trigger('change.select2');
          } else {
              $select.select2({
                  width: '100%',
                  placeholder: 'Select item',
                  dropdownParent: $('#service_kiosk_item_form_modal')
              });
          }
      }

      function openServiceKioskItemFormModal(item) {
          // Opens on top of the still-visible Kiosk Items table (Bootstrap
          // stacks the modal + its own backdrop) rather than hiding it.
          $('#service_kiosk_item_form_error').text('');

          if (item) {
              $('#service_kiosk_item_form_title').text('Edit Item');
              $('#service_kiosk_item_form_item_id').val(item.id);
              $('#service_kiosk_item_form_qty').val(item.qty);
              $('#service_kiosk_item_form_issuable').prop('checked', !!item.is_issuable_to_therapist);
              $('#service_kiosk_item_form_status').val(item.is_active === false ? 'inactive' : 'active');
              $('#service_kiosk_item_form_status_group').show();
          } else {
              $('#service_kiosk_item_form_title').text('Add Item');
              $('#service_kiosk_item_form_item_id').val('');
              $('#service_kiosk_item_form_qty').val('');
              $('#service_kiosk_item_form_issuable').prop('checked', true);
              $('#service_kiosk_item_form_status').val('active');
              // Nothing to choose yet — a brand-new item is always Active.
              $('#service_kiosk_item_form_status_group').hide();
          }

          // Modal shown first, regitem select populated right after —
          // select2's init/refresh over ~4000 regitems is the slow part,
          // and running it before modal('show') delayed the modal itself
          // from appearing at all (felt like it "wasn't opening right
          // away" compared to every other modal on this page). Deferred a
          // tick so the slide-in animation is already under way by the
          // time the (still relatively slow) select2 work happens.
          $('#service_kiosk_item_form_modal').modal('show');
          setTimeout(function () {
              populateServiceKioskItemRegitemSelect(item ? item.regitems_id : null);
          }, 0);
      }

      $('#service_kiosk_items_add_btn').on('click', function () {
          openServiceKioskItemFormModal(null);
      });

      // Click a row to select it (same convention as the main services
      // table's setActiveServiceMainRow) — Edit/View User Log then act on
      // the selection via the modal's own footer Actions dropdown below.
      $(document).on('click', '#service_kiosk_items_table_body .service-kiosk-item-row', function () {
          const item = $(this).data('item');
          if (!item) {
              return;
          }

          $('#service_kiosk_items_table_body tr').removeClass('active-row table-active');
          $(this).addClass('active-row table-active');
          selectedKioskItem = item;
      });

      $('#service_kiosk_item_form_save_btn').on('click', function () {
          const itemId = $('#service_kiosk_item_form_item_id').val();
          const regitemsId = $('#service_kiosk_item_form_regitem').val();
          const qty = $('#service_kiosk_item_form_qty').val();
          const isIssuable = $('#service_kiosk_item_form_issuable').is(':checked');
          const status = $('#service_kiosk_item_form_status').val() || 'active';

          if (!regitemsId || qty === '') {
              $('#service_kiosk_item_form_error').text('Item and qty are required.');
              return;
          }

          const $btn = $(this);
          $btn.prop('disabled', true);

          $.ajax({
              url: itemId
                  ? `/service_kiosk_items/${currentKioskItemsServiceId}/items/${itemId}`
                  : `/service_kiosk_items/${currentKioskItemsServiceId}/items`,
              method: itemId ? 'PUT' : 'POST',
              data: {
                  _token: '{{ csrf_token() }}',
                  regitems_id: regitemsId,
                  qty: qty,
                  // jQuery serializes a JS boolean as the literal string
                  // "true"/"false" over the wire — Laravel's `boolean`
                  // validation rule only accepts true/false/0/1/'0'/'1'
                  // (strict in_array check), so "true"/"false" always
                  // failed validation ("The given data was invalid.") no
                  // matter what else was filled in. 1/0 round-trip clean.
                  is_issuable_to_therapist: isIssuable ? 1 : 0,
                  status: status
              },
              success: function () {
                  if (typeof toastr !== 'undefined') {
                      toastr.success(itemId ? 'Item updated.' : 'Item added.');
                  }
                  $('#service_kiosk_item_form_modal').modal('hide');
              },
              error: function (xhr) {
                  $('#service_kiosk_item_form_error').text(
                      (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to save item.'
                  );
              },
              complete: function () {
                  $btn.prop('disabled', false);
              }
          });
      });

      function setActiveServiceMainRow(id, triggerEl = null) {
          const $table = $('#service_table_main');
          if (!$table.length) return;

          const hasDataTable = $.fn.DataTable.isDataTable('#service_table_main');
          const dataTable = hasDataTable ? $table.DataTable() : null;

          $('#service_table_main tbody tr').removeClass('active-row');

          if (dataTable) {
              try {
                  dataTable.rows({ selected: true }).deselect();
              } catch (error) {
                  // DataTables select extension may be unavailable in some contexts.
              }
          }

          let $targetRow = $();
          if (triggerEl) {
              const $clickedRow = $(triggerEl).closest('tr');
              $targetRow = $clickedRow.hasClass('child') ? $clickedRow.prev('tr') : $clickedRow;
          }

          if (!$targetRow.length && dataTable) {
              $targetRow = $('#service_table_main tbody tr').filter(function () {
                  const rowData = dataTable.row(this).data();
                  return rowData && String(rowData.id) === String(id);
              }).first();
          }

          if ($targetRow.length) {
              $targetRow.addClass('active-row');

              if (dataTable) {
                  try {
                      dataTable.row($targetRow).select();
                  } catch (error) {
                      // DataTables select extension may be unavailable in some contexts.
                  }
              }
          }
      }


      function service_ingridents_terapist(id, triggerEl = null) {
        setActiveServiceMainRow(id, triggerEl);
        resetAllActionButtons();
         id_edit_refresh = id;
        previous_modal =id;
                id_edit_refresh_post =id;
          var servicePrice;
            // Optionally hide summary above tables
          $('#service_terapist_ingredient_div').hide();
          $('#service_collapse_content_ingredet_terapist').hide();
                    $('service_ref_info').hide();

          $('#service_id_info').val(id);
          blockUI(cardSection, 'Loading Please Wait...');
          $('#service__modal_title_info').text('Service and Components Information');

          $('#ingredientsTable_div, #therapistTable_div, #subtotalCost_div, #therapistSummary_div').hide();
          $('#service_id_info').val(id);
            $('#service_terapist_ingredient_id_edit').val(0);
          if ($.fn.DataTable.isDataTable('#main_servies_terapist_ingredient')) {
            $('#main_servies_terapist_ingredient').DataTable().clear().destroy();
          }


          $.ajax({
              url: `/service_info/${id}`,
              method: 'GET',
              success: function(response) {

                    $('#service_name, \
                    #service_duration, \
                    #service_tolerance, \
                    #service_catagory, \
                    #service_type_info, \
                    #service_code_basic_info, \
                    #service_code_info_main, \
                    #catgory_service_name, \
                    #price_service, \
                    #service_resource, \
                    #service_profit, \
                    #service_ref_m_info, \
                    #service_terapist_total_m_info, \
                    #service_ingredent_total_m_info, \
                    #ingredient_cost_info, \
                    #commission_total_cost_info, \
                    #piece_service_info, \
                    #profit_main_info, \
                    #service_price, \
                    #total_ingredient_cost, \
                    #total_terapist_cost, \
                    #total_ingredient_cost_sc, \
                    #total_terapist_cost_sc, \
                    #totalCostDisplay_main_info, \
                    #totalCostDisplay__sc, \
                    #totalCostDisplay_main_info_2_bottom'
                    ).text('N/A').prop('readonly', true).removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold');
                    // alert(response.active_resource.is_range );
                    // const isRange = response.active_resource.is_range;
                    const isRange = response?.active_resource?.is_range ?? null;


                    $('#type_service_terapist_table').text(
                        isRange === 1
                            ? 'Maximum Therapist Cost'
                            : isRange === 0
                                ? 'Commission Total Cost'
                                : 'N/A'
                    );




                  // Set consent info (readonly)
                  $('#service_name').text(response.services.service_name || 'N/A').prop('readonly', true);

                  $('#service_duration').text(response.services.tolerance || '').prop('readonly', true);
                  $('#service_tolerance').text(response.services.tolerance || '').prop('readonly', true);
                  $('#service_catagory').text(response.services.category_name || '').prop('readonly', true);
                  $('#service_type_info').text(response.services.service_type || '').prop('readonly', true);
                  $('#service_code_basic_info').text(response.services.code || '').prop('readonly', true);
                  $('#service_code_info_main').text(response.services.code || '').prop('readonly', true);

                  $('#catgory_service_name').text(response.services.category_name || '').prop('readonly', true);
                  $('#price_service').text(response.services.price || '').prop('readonly', true);
                  $('#service_resource').text(response.summary || '').prop('readonly', true);
                  $('#service_profit').text(response.profit || 'N/A').prop('readonly', true);
                  window.serviceInfoActions = response.actions || [];
                  setminilog(window.serviceInfoActions, '#service_minilog');
                  setServiceCommissionStatusCounts(response.commission_status_counts || {});
                  $('#service_ref_m_info').text(response?.active_resource?.ref_number ?? 'N/A').prop('readonly', true);
                  $('#service_terapist_total_m_info').text(response.therapist_count || 'N/A').prop('readonly', true);
                  $('#service_ingredent_total_m_info').text(response.ingredient_count || 'N/A').prop('readonly', true);
                  $('#ingredient_cost_info').text(response.ingredient_price || 'N/A').prop('readonly', true);
                  $('#commission_total_cost_info').text(response.commission_service || 'N/A').prop('readonly', true);
                  // Convert to numbers safely
                   servicePrice   = parseFloat(response.piece_service) || 0;
                  const ingredientCost = parseFloat(response.ingredient_price) || 0;
                  const commissionTotal = Math.max(toNumber(response.commission_service), 0);
                  const service_p       = parseFloat(response.services?.price) || 0;
                  // alert(commissionRate);
                  // ===============================
                  // 1. Therapist (commission) cost
                  // ===============================

                  // Net service value (cannot be negative)
                  setServicePriceVatTooltip(servicePrice);
                  const netServiceValue = Math.max(servicePrice - ingredientCost, 0);
                  piece_service_info =   netServiceValue;
                   var tot_ing_terapist = servicePrice - ingredientCost;
                  // Backend returns saved commission total cost, not a percentage.
                  const therapistCost = commissionTotal;
                  // ===============================
                  // 2. Total cost
                  // ===============================
                  const totalServiceCost = ingredientCost + therapistCost;

                  // ===============================
                  // 3. Profit
                  // ===============================
                  const profit = servicePrice - totalServiceCost;

                  // ===============================
                  // 4. Format for display (ETB)
                  // ===============================
                  const formatETB = (value) => {
                      return new Intl.NumberFormat('en-ET', {
                          style: 'currency',
                          currency: 'ETB',
                          minimumFractionDigits: 2,
                          maximumFractionDigits: 2
                      }).format(value);
                  };

                  // ===============================
                  // 5. Update UI
                  // ===============================

                  $('#ingredient_terapist_toatal').text(
                      tot_ing_terapist
                          ? tot_ing_terapist.toLocaleString('en-IN')
                          : '0'
                  );

                  $('#terapist_toatal').text(
                      therapistCost
                          ? therapistCost.toLocaleString('en-IN')
                          : '0'
                  );
                  // Piece service info (your first request)
                  $('#piece_service_info')
                      .text(formatNum(servicePrice))
                      .prop('readonly', true);

                  // Ingredient Cost
                  $('#total_ingredient_cost, #total_ingredient_cost_sc')
                      .text(formatNum(ingredientCost))
                      .prop('readonly', true);

                  // Therapist Cost
                  $('#total_terapist_cost, #total_terapist_cost_sc')
                      .text(formatNum(therapistCost))
                      .prop('readonly', true);

                  // Total Service Cost
                  $('#totalCostDisplay_main_info, #totalCostDisplay__sc, #totalCostDisplay_main_info_2_bottom_edit, #totalCostDisplay_main_info_2_bottom')
                      .text(formatNum(totalServiceCost))
                      .prop('readonly', true);
                  $('#totalCostDisplay_main_info_2_bottom')
                      .text(formatNum(ingredientCost))
                      .prop('readonly', true);

                  // Profit
                  $('#profit_main_info')
                      .text(formatNum(profit))
                      .prop('readonly', true)
                      .removeClass('text-success text-danger')
                      .addClass(profit < 0 ? 'text-danger' : 'text-success');

                  // Service Price
                  $('#service_price')
                      .text(formatNum(servicePrice))
                      .prop('readonly', true);

                  // ===============================
                  // 6. Status color
                  // ===============================
                  const statusId = Number(response.services?.statuses_id ?? response.service?.statuses_id ?? 0);
                  const serviceStatus = (
                    response.services?.status ||
                    response.services_status ||
                    (statusId === 9 ? 'Active' : statusId === 10 ? 'Inactive' : statusId === 5 ? 'Pending' : '')
                  ) || 'N/A';
                  let statusClass = 'font-weight-bold ';

                  switch (serviceStatus) {
                      case 'Active':
                          statusClass += 'text-success';
                          break;
                      case 'Inactive':
                          statusClass += 'text-danger';
                          break;
                      case 'Pending':
                          statusClass += 'text-warning';
                          break;
                      case 'Draft':
                          statusClass += 'text-secondary';
                          break;
                      default:
                          statusClass += 'text-muted';
                  }

                  $('#service_status_add, #service_code_info_main')
                      .removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold')
                      .addClass(statusClass)
                      .css('font-weight', '700');

                  $('#service_status_add').html(`<b>${serviceStatus}</b>`);

                  unblockUI(cardSection);
                  $('#service_ingridents_terapist_info_modal').modal('show');
              },
              error: function(xhr) {
                  console.error('Error loading question:', xhr.responseText);
                  toastr.error('Failed to load question data');
                  unblockUI(cardSection);
                  $('#service_ingridents_terapist_info_modal').modal('hide');
              }
          });

          // The component table is permission-controlled. Main service information
          // must still open when the user cannot view service components.
          if (!$('#main_servies_terapist_ingredient').length) {
              return;
          }

          const dynamicHeight = Math.floor(window.innerHeight * 0.5) + "px";


       const table = $('#main_servies_terapist_ingredient').DataTable({
            processing: true,
            serverSide: true, // ✅ must be true for Yajra
            scrollY: dynamicHeight,
            searchHighlight: true,
            paging: false,
            searching: true,
            lengthChange: false,
            info: false,
            scrollX: true,
            autoWidth: false,
            scrollCollapse: true,
            responsive: true,
            language: {
                search: '',
                searchPlaceholder: "Search here"
            },
            dom: "<'row mb-0 align-items-center'<'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 custom-search_info'f><'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6'<'add-btn-container text-end '>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-md-4'l><'col-md-4 text-center'i><'col-md-4 d-flex justify-content-end'p>>",
            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="fa-solid fa-folder-plus"></i> Consent',
                    className: 'btn btn-info custom-consent-btn',
                    autoClose: true,
                    buttons: [
                        { text: '<i class="fa fa-plus mr-1"></i> Add Concent', className: 'dropdown-item', action: () => add_concent() },
                        { text: '<i class="fa fa-qrcode mr-1"></i> Send via QR Code', className: 'dropdown-item', action: () => send_concent_by('qrcode') },
                        { text: '<i class="fa-solid fa-tablet-screen-button mr-1"></i> Send Via Tablet', className: 'dropdown-item', action: () => send_concent_by('push') }
                    ]
                }
            ],
            ajax: {
                url: `/main_servies_terapist_ingredient_info/${id}`,
                type: 'GET'
            },
            columns: [
                { data: null, name: 'ingredients_terapists.id', render: (data, type, row, meta) => meta.row + 1 }, // index
                { data: 'ref_number', name: 'ingredients_terapists.ref_number' },
                { data: 'ingredient_count', name: 'ingredient_count' },
                { data: 'therapist_count', name: 'therapist_count' },
                {
                    data: 'total_service_cost',
                    name: 'total_service_cost',
                    render: function (data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return Number(data).toLocaleString(undefined, {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                        return data; // keep raw value for sorting
                    }
                },
                { data: 'range_or_flat', name: 'range_or_flat' },
                {
                    data: 'range_name',
                    name: 'range_services.name',
                    className: 'text-center',
                    render: function (data, type, row) {
                        return data || 'N/A';
                    }
                },
                { data: 'status', name: 'statuses.StatusName', className: "text-center", render: data => {
                    let classNames = 'fw-bold';
                    if (data === 'Active') classNames += ' text-success';
                    else if (data === 'Inactive') classNames += ' text-danger';
                    else classNames += ' text-muted';
                    return `<span class="${classNames}" style="font-size: 13px;"><b>${data || 'N/A'}</b></span>`;
                }},
                {
                  data: 'id',
                  name: 'ingredients_terapists.id',
                  render: function (data) {

                      let editButton = '';

                      @can('Edit-Service-Componet')
                    
                      editButton = `
                        <button class="btn btn-sm btn-outline-primary edit-btn me-1"
                                type="button"
                               onclick="edit_ingredients_terapist(${data}, this)">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                      `;
                      @endcan

                      return `
                        <div class="d-flex align-items-center">

                            ${editButton}

                            <button
                                class="btn btn-sm btn-outline-secondary toggle-info-btn"
                                type="button"
                                data-id="${data}">
                                <i class="fa-solid fa-plus"></i>
                            </button>

                        </div>
                      `;
                  }
                }
            ],
            columnDefs: [
                {
                    targets: [1, 2, 4], // only actual DB columns
                    createdCell: (td, cellData, rowData, row, col) => {
                        $(td).addClass('editable-cell')
                            .attr('data-id', rowData.id)
                            .attr('data-field', ['ref_number','ingredient_count','total_service_cost'][col-1]);
                    }
                },
                { targets: -1, orderable: false, searchable: false }
            ],



        });
        toggleTableScrollState('#main_servies_terapist_ingredient', ['#main_servies_terapist_ingredient_wrapper', '#tableContainer']);
        $('#main_servies_terapist_ingredient').on('draw.dt', function () {
            toggleTableScrollState('#main_servies_terapist_ingredient', ['#main_servies_terapist_ingredient_wrapper', '#tableContainer']);
        });

        let activeServiceComponentId = null;

        function resolveServiceComponentRow(target) {
            const $clickedRow = $(target).closest('tr');
            return $clickedRow.hasClass('child') ? $clickedRow.prev('tr') : $clickedRow;
        }

        window.setActiveServiceComponentRow = function(target) {
            const $row = resolveServiceComponentRow(target);
            const rowData = $row.length ? table.row($row[0]).data() : null;
            if (!$row.length || !rowData) return $row;

            activeServiceComponentId = rowData.id;
            $('#main_servies_terapist_ingredient tbody tr').removeClass('active-row selected table-active tap-row');
            $row.addClass('active-row selected table-active');
            return $row;
        };

        function restoreActiveServiceComponentRow() {
            if (activeServiceComponentId === null || typeof activeServiceComponentId === 'undefined') return;

            const $targetRow = $('#main_servies_terapist_ingredient tbody tr').filter(function () {
                const rowData = table.row(this).data();
                return rowData && String(rowData.id) === String(activeServiceComponentId);
            }).first();

            $('#main_servies_terapist_ingredient tbody tr').removeClass('active-row selected table-active tap-row');
            if ($targetRow.length) {
                $targetRow.addClass('active-row selected table-active');
            }
        }

        table.on('draw.dt.serviceComponentActive', restoreActiveServiceComponentRow);

        $('#main_servies_terapist_ingredient tbody')
            .off('click.serviceComponentRow')
            .on('click.serviceComponentRow', 'tr', function(e) {
                if ($(e.target).closest('button, a, input, select, textarea, label').length) return;
                window.setActiveServiceComponentRow(this);
            });

        $('#main_servies_terapist_ingredient')
            .off('mousedown.serviceComponentActionHighlight touchstart.serviceComponentActionHighlight click.serviceComponentActionHighlight', '.edit-btn, .toggle-info-btn')
            .on('mousedown.serviceComponentActionHighlight touchstart.serviceComponentActionHighlight click.serviceComponentActionHighlight', '.edit-btn, .toggle-info-btn', function() {
                window.setActiveServiceComponentRow(this);
            });
        let resizeTimer;

        function adjustTable() {
            table.columns.adjust().responsive.recalc().draw(false);
        }

        $(window).on('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(adjustTable, 200);
        });
        // ✅ Custom search input
        $('.custom-search_info').html('<input type="text" id="customSearchBox" class="form-control" placeholder="Search Components..." style="max-width: 300px;">');

        let searchTimeout;
        $('#customSearchBox').on('keyup', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                table.search(this.value).draw(); // triggers server-side search
            }, 300);
        });
        @can('Add-Service-Componet')
        $('.add-btn-container').html(`
                <div class="d-flex justify-content-end  ">
                    <button type="button"
                            class="btn btn-sm btn-info"
                            id="edit_service_info_btn"
                            onclick="add_service_information()">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </div>
            `);
        @else
        $('.add-btn-container').empty();
        @endcan

          // ✅ Unblock when data is loaded
          table.on('xhr', function() {
            unblockUI(cardSection);
          });

          table.on('xhr', function() {
              unblockUI(cardSection);
          });

          $('#service_ingridents_terapist_info_modal').on('shown.bs.modal', function () {
              table.columns.adjust();
          });

          table.on('draw', function() {
              $('#service_ingridents_terapist_info_modal').modal('show');
          });

          // ==================== Toggle child row with ingredients + therapists ====================
          $('#main_servies_terapist_ingredient')
            .off('click.serviceComponentToggle', '.toggle-info-btn')
            .on('click.serviceComponentToggle', '.toggle-info-btn', function(e) {
              e.preventDefault();
              e.stopPropagation();

              const tr = window.setActiveServiceComponentRow(this);
              const row = table.row(tr[0]);
              if (row.child.isShown()) {
                  // Close child row
                  row.child.hide();
                  tr.removeClass('shown');
                  $(this).find('i').removeClass('fa-minus').addClass('fa-plus');

              } else {
                  const serviceId = $(this).data('id');

                  // Fetch child data from the same route
                  $.ajax({
                      url: `/service-details/${serviceId}`,
                      beforeSend: function() {
                          blockUI(cardSection, 'opening  Please Wait...');

                      },
                      type: 'GET',
                      // Inside the toggle-info-btn click AJAX success
                      success: function(res) {

                            // Calculate totals
                            const totalIngredients = res.ingredients.reduce((sum, ing) => sum + parseFloat(ing.total_cost), 0);
                            const totalCommissions = res.therapists.reduce((sum, th) => sum + parseFloat(th.grand_total || th.total_commission || 0), 0);
                            const taxRate = 0.0115; // 1.15%
                            const totalWithoutTax = totalIngredients + totalCommissions;
                            const taxAmount = totalWithoutTax * taxRate;
                            const totalWithTax = totalWithoutTax + taxAmount;
                            const commissionBaseAmount = Math.max(
                              servicePrice - res.ingredients.reduce((sum, i) => sum + Number(i.total_cost), 0),
                              0
                            );
                          
                            const commissionInfoIcon = `
                                                <i class="fa-solid fa-circle-info text-dark"
                                                    style="font-size:11px; cursor:pointer; margin-left:4px; position:relative;"
                                                    onmouseenter="this.children[0].style.visibility='visible'; this.children[0].style.opacity='1'; this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';"
                                                    onmouseleave="this.children[0].style.opacity='0'; this.children[1].style.opacity='0'; setTimeout(()=>{this.children[0].style.visibility='hidden'; this.children[1].style.visibility='hidden'},300);">

                                                    <!-- Tooltip box (BOTTOM) -->
                                                    <span style="
                                                      visibility:hidden; opacity:0; transition:all .3s;
                                                      position:absolute;
                                                      top:100%; left:50%;
                                                      transform:translateX(-50%);
                                                      margin-top:8px;
                                                      background:#1a1a1a; color:white;
                                                      padding:10px 14px;
                                                      border-radius:8px;
                                                      font-size:13px;
                                                      white-space:nowrap;
                                                      z-index:9999;
                                                      box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                      pointer-events:none;
                                                    ">

                                                      Service Price − Ingredient (Commission % / 100)
                                                    </span>

                                                    <!-- Arrow (pointing UP) -->
                                                    <span style="
                                                      visibility:hidden; opacity:0; transition:all .3s;
                                                      position:absolute;
                                                      top:100%; left:50%;
                                                      transform:translateX(-50%);
                                                      margin-top:0;
                                                      pointer-events:none;
                                                      z-index:9999;
                                                    ">
                                                      <div style="
                                                        width:0; height:0;
                                                        border-left:8px solid transparent;
                                                        border-right:8px solid transparent;
                                                        border-bottom:8px solid #1a1a1a;
                                                      "></div>
                                                    </span>

                                                  </i>
                                                  `;

                            let html = `
                            <div class="child-info">
                                <div class="row g-2">
                                    <!-- Ingredients Table -->
                                    <div class="col-md-6">
                                      <fieldset class="fset border rounded"> <!-- slightly more padding -->
                                          <legend class="text-center" style="font-size:14px;">Ingredients</legend>
                                          <div class="table-responsive " style=" overflow-y:auto;">
                                            <table class="table table-sm table-bordered mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Item Name</th>
                                                        <th>UOM</th>
                                                        <th>Qty.</th>                                                    
                                                        <th>Unit Cost</th>
                                                        <th>Total Cost</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    ${res.ingredients.map((ing, idx) => `
                                                    <tr>
                                                        <td>${idx+1}</td>
                                                        <td>${ing.regitems_code ? ing.regitems_code + ', ' : ''}${ing.regitems_name}</td>
                                                        <td>${ing.units}</td>
                                                        <td class="text-end">${Number(ing.qty ?? 0)}</td>                                        
                                                        <td class="text-end">${Number(ing.unit_cost ?? 0)}</td>
                                                        <td class="text-end">${ing.total_cost}</td>
                                                    </tr>`).join('')}
                                                </tbody>

                                                <tfoot hidden>
                                                    <tr class="fw-bold bg-light">
                                                        <td colspan="2" class="text-end">TOTAL:</td>



                                                        <!-- No total for units -->
                                                        <td></td>
                                                                                                                <!-- Total Qty  -->
                                                        <td class="text-end">
                                                            ${res.ingredients.reduce((sum, item) => sum + Number(item.qty), 0)}
                                                        </td>

                                                        <!-- Total Unit Cost -->
                                                        <td class="text-end">
                                                            ${res.ingredients.reduce((sum, item) => sum + Number(item.unit_cost), 0).toFixed(2)}
                                                        </td>

                                                        <!-- Total Ingredient Cost -->
                                                        <td class="text-end">
                                                            ${res.ingredients.reduce((sum, item) => sum + Number(item.total_cost), 0).toFixed(2)}
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <div >
                                              <div class="d-flex justify-content-end fw-semibol">Ingredients Total Cost : <span ></span>
                                                ${res.ingredients.reduce((sum, item) => sum + Number(item.total_cost), 0).toFixed(2)} </div>
                                            </div>

                                          </div>
                                      </fieldset>
                                    </div>

                                    <div class="col-md-6">

                                      <fieldset class="fset border rounded">
                                        <legend class="text-center" style="font-size:14px;">Commission</legend>
                                        <div class="table-responsive" style="overflow-y:auto;">
                                          <table class="table table-sm table-bordered mb-0 text-end">
                                            <thead>
                                              <tr>
                                                <th>#</th>
                                                ${Number(res.services.is_range) !== 1 ? `<th class="text-start">Therapist</th>` : ``}
                                                ${
                                                  Number(res.services.is_range) === 1
                                                    ? `<th>From</th><th>To</th><th>Commission%</th><th>Unit Cost ${commissionInfoIcon}</th>`
                                                    : `<th>Qty.</th><th>Commission%</th><th>Unit Cost ${commissionInfoIcon}</th><th>Total Cost</th>`
                                                }
                                              </tr>
                                            </thead>

                                            <tbody>
                                              ${(() => {
                                                // Compute max commission first
                                                const maxCommission = Math.max(0, ...res.therapists.map(th => {
                                                  const isRange = Number(th.range_exist) === 1;
                                                  const percent = Number(th.commission) || 0;
                                                  const qty = Number(th.qty) || 0;
                                                  const unitCost = commissionBaseAmount * (percent / 100);
                                                  return isRange
                                                    ? commissionBaseAmount * (percent / 100)
                                                    : qty * unitCost;
                                                }));

                                                return res.therapists.map((th, idx) => {
                                                  const isRange = Number(th.range_exist) === 1;
                                                  const roleName = th.employe_name ?? '-';
                                                  const from = Number(th.qty) || 0;
                                                  const to = Number(th.to) || 0;
                                                  const percent = Number(th.commission) || 0;
                                                  const flatUnitCost = commissionBaseAmount * (percent / 100);
 
                                                  const commissionCost = isRange
                                                    ? commissionBaseAmount * (percent / 100)
                                                    : flatUnitCost;
                                                   const total_commutionCost = isRange ? commissionCost : commissionCost * from;
                                                  return `
                                                    <tr>
                                                      <td>${idx + 1}</td>
                                                      ${!isRange && Number(res.services.is_range) !== 1 ? `<td class="text-start">${roleName}</td>` : ``}
                                                      ${
                                                        isRange
                                                          ? `<td>${from}</td><td>${to}</td><td>${percent.toFixed(2)}%</td><td>${commissionCost.toFixed(2)}</td>`
                                                          : `<td>${from}</td><td>${percent.toFixed(2)}%</td><td>${commissionCost.toFixed(2)}</td><td>${total_commutionCost.toFixed(2)}</td>`
                                                      }
                                                    </tr>
                                                  `;
                                                }).join('');
                                              })()}
                                            </tbody>


                                                ${
                                                    Number(res.services.is_range) === 1
                                                      ? ''   // 👈 DO NOT SHOW tfoot
                                                      : `
                                                        <tfoot hidden>
                                                          <tr class="fw-bold bg-light">
                                                            <td colspan="1" class="text-end">TOTAL:</td>
                                                            <td>${res.therapists.reduce((sum, item) => sum + (parseFloat(item.qty) || 0), 0)}</td>
                                                            <td>${res.therapists.reduce((sum, item) => sum + (parseFloat(item.commission) || 0), 0).toFixed(2)}</td>
                                                            <td>${res.therapists.reduce((sum, item) =>
                                                              sum + (commissionBaseAmount * ((parseFloat(item.commission) || 0) / 100))
                                                            , 0).toFixed(2)}</td>
                                                            <td>${res.therapists.reduce((sum, item) => {
                                                              const qty = parseFloat(item.qty) || 0;
                                                              const percent = parseFloat(item.commission) || 0;
                                                              return sum + qty * (commissionBaseAmount * (percent / 100));
                                                            }, 0).toFixed(2)}</td>
                                                          </tr>
                                                        </tfoot>
                                                      `
                                                  }

                                          </table>

                                          <!-- Max Therapist Cost -->
                                          <div class="d-flex p-1 justify-content-between w-100 fw-semibold">
                                              <!-- Left side: Range / Flat -->
                                              <div>
                                                  ${ Number(res.services.is_range) === 1 ? 'Range Commission' : 'Flat Commission' }
                                              </div>

                                              <!-- Right side: Cost -->
                                              <div>
                                                  ${
                                                    Number(res.services.is_range) === 1
                                                      ? `
                                                        Maximum Commision Cost :
                                                        <span class="fw-bold ms-1">
                                                          ${
                                                            Math.max(
                                                              ...res.therapists
                                                                .filter(item => Number(item.range_exist) === 1)
                                                                .map(item => {
                                                                  const percent = parseFloat(item.commission) || 0;
                                                                  return commissionBaseAmount * (percent / 100);
                                                                })
                                                            ).toFixed(2)
                                                          }
                                                        </span>
                                                      `
                                                      : `
                                                        Commission Total Cost :
                                                        <span class="fw-bold ms-1">
                                                          ${
                                                            res.therapists.reduce((sum, item) => {
                                                              const qty = parseFloat(item.qty) || 0;
                                                              const percent = parseFloat(item.commission) || 0;
                                                              return sum + qty * (commissionBaseAmount * percent / 100);
                                                            }, 0).toFixed(2)
                                                          }
                                                        </span>
                                                      `
                                                  }
                                              </div>
                                          </div>

                                        </div>
                                      </fieldset>
                                   </div>
                                  </div>


                                    <!-- Cost Summary Table -->

                                </div>
                                <div class="col-md-12 mt-2">
                                    <div class="d-flex justify-content-center">
                                        <div class="text-center">
                                            <div class="d-flex justify-content-center align-items-center flex-wrap">

                                                <!-- Service Price -->
                                                <div>
                                                    <span class="text-dark fw-semibold mx-0-5 formula-label-hide">(Service Price)</span>
                                                    <span id="piece_service_child" class="text-primary " style="font-weight: bold;">
                                                        ${servicePrice.toFixed(2)}
                                                    </span>
                                                </div>

                                                <!-- Minus sign -->
                                                <span class="fw-bold mx-0-5">−</span>

                                                <!-- Component Cost -->
                                                <div class="d-flex align-items-center gap-1">
                                                    <span id="totalCostDisplay_main_info_2_child" class="text-primary" style="font-weight: bold;">
                                                      <span id="totalCostDisplay_main_info_2_child" class="text-primary mx-0-5" style="font-weight: bold;">
                                                              ${
                                                                (() => {
                                                                  const ingredientCost = res.ingredients.reduce((sum, item) => {
                                                                    return sum + (parseFloat(item.total_cost) || 0);
                                                                  }, 0);

                                                                  return ingredientCost.toFixed(2);
                                                                })()
                                                              }
                                                        </span>


                                                    </span>
                                                    <span class="formula-label-hide">(Ingredient Total Cost)</span>

                                                </div>

                                                <!-- Equal sign -->
                                                <span class="fw-bold mx-0-5">=</span>

                                                <!-- Profit -->
                                          <div class="d-flex align-items-center gap-1">
                                            <!-- Service Price minus total cost (calculated) -->
                                            <span class="fw-bold text-primary" style="font-weight: bold;">
                                              ${
                                                (() => {
                                                  const ingredientCost = res.ingredients.reduce((sum, item) => sum + (parseFloat(item.total_cost) || 0), 0);

                                                  const totalCost = ingredientCost; // therapist cost removed
                                                  return (parseFloat(servicePrice || 0) - totalCost).toFixed(2);
                                                })()
                                              }

                                            </span>

                                            <!-- Hyphen for visual subtraction only -->
                                            <span class="fw-bold mx-0-5"> - </span>

                                            <!-- Descriptive profit display with color -->
                                            <span id="profit_main_child" >
                                            ${
                                              (() => {
                                                const ingredientCost = res.ingredients.reduce((sum, item) => sum + (parseFloat(item.total_cost) || 0), 0);

                                                let therapistCost = 0;
                                                let label = '';
                                                if (Number(res.services.is_range) === 1) {
                                                  therapistCost = Math.max(
                                                    ...res.therapists
                                                      .filter(item => Number(item.range_exist) === 1)
                                                      .map(item => {
                                                        const percent = parseFloat(item.commission) || 0;
                                                        return commissionBaseAmount * (percent / 100);
                                                      })
                                                  );
                                                  label = '(Maximum Commision Cost)';
                                                } else {
                                                  therapistCost = res.therapists.reduce((sum, item) => {
                                                    const qty = parseFloat(item.qty) || 0;
                                                    const percent = parseFloat(item.commission) || 0;
                                                    return sum + qty * (commissionBaseAmount * (percent / 100));
                                                  }, 0);
                                                  label = '(Commision Total Cost)';
                                                }

                                                const totalCost = therapistCost + ingredientCost;
                                                const profit = parseFloat(servicePrice || 0) - totalCost;

                                                // Determine the color based on profit
                                                const profitClass = profit >= 0 ? 'text-success' : 'text-danger';

                                                // Return the display string with the class applied
                                                return `<span class="text-primary mx-0-5"  style="font-weight: bold;">${therapistCost.toFixed(2)}</span> = <span class="${profitClass} mx-0-5"> ${profit.toFixed(2)}</span> <span class="formula-label-hide">(Profit)</span></span>`;

                                                // In your HTML, apply the class like this:
                                                // <span class="fw-bold ${profitClass}">${therapistCost.toFixed(2)} ${label} = ${profit.toFixed(2)} (Profit)</span>

                                              })()
                                            }
                                            <i class="fa-solid fa-circle-info text-dark"
                                              style="font-size:11px; cursor:pointer; margin-left:6px; margin-bottom:2px; position:relative;"
                                              onmouseenter="this.children[0].style.visibility='visible'; this.children[0].style.opacity='1'; this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';"
                                              onmouseleave="this.children[0].style.opacity='0'; this.children[1].style.opacity='0'; setTimeout(()=>{this.children[0].style.visibility='hidden'; this.children[1].style.visibility='hidden'},300);">

                                              <!-- Tooltip box (TOP) -->
                                              <span class="service-info-tooltip-content" style="
                                                visibility:hidden; opacity:0; transition:all .3s;
                                                position:absolute;
                                                bottom:100%; left:50%;
                                                transform:translateX(-50%);
                                                margin-bottom:8px;
                                                background:#1a1a1a; color:white;
                                                padding:10px 14px;
                                                border-radius:8px;
                                                font-size:6px;
                                                white-space:nowrap;
                                                z-index:9999;
                                                box-shadow:0 4px 15px rgba(0,0,0,0.4);
                                                pointer-events:none;
                                              ">
                                                Service Price − Ingredient Cost = (Result) - Commision Cost   = Profit
                                              </span>

                                              <!-- Arrow (pointing DOWN) -->
                                              <span style="
                                                visibility:hidden; opacity:0; transition:all .3s;
                                                position:absolute;
                                                bottom:100%; left:50%;
                                                transform:translateX(-50%);
                                                pointer-events:none;
                                                z-index:9999;
                                              ">
                                                <div style="
                                                  width:0; height:0;
                                                  border-left:8px solid transparent;
                                                  border-right:8px solid transparent;
                                                  border-top:8px solid #1a1a1a;
                                                "></div>
                                              </span>

                                          </i>
                                          </span>

                                          </div>


                                            </div>

                                            <p id="service_remark_info" class="text-secondary small mt-2"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Breakdown Row -->
                                <div class="row mb-1 rounded" hidden>

                                    <div class="col-6 d-flex justify-content-end fw-bold text-end" style="white-space: nowrap; gap: 8px;">
                                        (Ingredient Total Cost)
                                        <span class="text-primary mx-0-5">$ ${(totalIngredients).toFixed(2)}</span> +
                                        (Commision  Total Cost)
                                        <span class="text-primary">$ ${(totalCommissions).toFixed(2)}</span> =
                                    </div>

                                    <div class="col-6 d-flex justify-content-start fw-bold text-start align-items-center gap-1">
                                        <span class="text-success fs-5">
                                            $ ${(totalIngredients + totalCommissions).toFixed(2)}
                                        </span>
                                        <span class="text-muted ms-2">(Service Components Total Cost)</span>

                                        <!-- Formula tooltip -->
                                        <i class="fa-solid fa-circle-info text-dark"
                                          style="font-size:12px; cursor:pointer;"
                                          title="Formula: Ingredient Total Cost + Commision  Total Cost">
                                        </i>
                                    </div>

                                </div>

                              </div>
                            </div>
                            `;

                            row.child(html).show();
                            tr.addClass('shown');
                            $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
                                            // $('#service_collapse_content').collapse('toggle');


                      }.bind(this)

                      ,
                      error: function(err) {
                          console.error(err);
                      }
                  });
                setTimeout(() => {
                    unblockUI(cardSection);
                }, 2000);
              }
          });

          const main_servies_terapist_ingredient = $('#main_servies_terapist_ingredient').DataTable(); // Make sure this is your DataTable instance




      }

      function clearServiceComponentsPhysicalCover() {
          const modalEl = document.getElementById('service_ingridents_terapist');
          if (!modalEl) return;

          modalEl.classList.remove('service-components-physical-cover');
          modalEl.style.removeProperty('z-index');
          modalEl.style.removeProperty('--service-cover-top');
          modalEl.style.removeProperty('--service-cover-left');
          modalEl.style.removeProperty('--service-cover-width');
          modalEl.style.removeProperty('--service-cover-height');
      }

      function applyServiceComponentsPhysicalCover() {
          const modalEl = document.getElementById('service_ingridents_terapist');
          const parentDialog = document.querySelector('#service_ingridents_terapist_info_modal .modal-dialog');
          const parentModal = document.getElementById('service_ingridents_terapist_info_modal');

          if (!modalEl || !parentDialog || !parentModal || !parentModal.classList.contains('show') || window.innerWidth < 768) {
              clearServiceComponentsPhysicalCover();
              return;
          }

          const rect = parentDialog.getBoundingClientRect();
          modalEl.style.setProperty('--service-cover-top', `${Math.max(0, rect.top)}px`);
          modalEl.style.setProperty('--service-cover-left', `${Math.max(0, rect.left)}px`);
          modalEl.style.setProperty('--service-cover-width', `${Math.max(0, rect.width)}px`);
          modalEl.style.setProperty('--service-cover-height', `${Math.max(0, rect.height)}px`);
          modalEl.style.setProperty('z-index', '20020', 'important');
          modalEl.classList.add('service-components-physical-cover');
      }

      $('#service_ingridents_terapist').on('shown.bs.modal', function () {
          applyServiceComponentsPhysicalCover();
      });

      $('#service_ingridents_terapist').on('hidden.bs.modal', function () {
          clearServiceComponentsPhysicalCover();

            if(selectedServiceRow){

                $('#main_servies_terapist_ingredient tbody tr')
                    .removeClass('selected');

                selectedServiceRow
                    .addClass('selected');

            }
      });

      $(window).on('resize.serviceComponentsCover', function () {
          if ($('#service_ingridents_terapist').hasClass('show')) {
              applyServiceComponentsPhysicalCover();
          }
      });



      function add_service_information() {
        // resetAllActionButtons();

          isadd = true;
          rowCount = 0;
            function addRangeNoParam() {
                const checkbox = document.getElementById('rangeSwitch');
                  const rangeCheckbox = checkbox || { checked: false };

                  // Check the checkbox
                  rangeCheckbox.checked = false; // or false to uncheck
                is_checked_table_table = false;
                  // Trigger the onchange event manually
                  if (checkbox) {
                    checkbox.dispatchEvent(new Event('change'));
                  }
                addRange(rangeCheckbox);
            }

            // Call manually anywhere
            addRangeNoParam();





          // $('#service_ingridents_terapist_info_modal').modal('hide');

          var id = $('#service_id_info').val();

          $('#submit_terapist_ingredient').html('Save');
          $('#service_collapse_content_section_edit_components').show();
          $('#service_edit_components_collapse_card').hide();
          toggleEditServiceComponentSummaryLabels(false);
          // Reset tables
          deleteAllIngredientsExceptHeader();
          deletetherapistTablesExceptHeader();

          // Reset counters
          rowCount = 0;
          ingredientCount = 0;

          // Update modal title
          $('#add_servicemodal_title_modal').text('Add Service Components');
          $('#statuses_id_service_componet').val(9).trigger('change');

          // Fetch service info
          $.ajax({
              url: `/service_info/${id}`,
              method: 'GET',
              success: function(response) {
                  var service = response.services;

                  // Populate service summary div
                  $('#service_code_basic_info_add').text(service.code || 'N/A');
                  $('#service_type_info_add').text(service.service_type || 'N/A');
                  $('#service_name_ingredet_terapist').text(service.service_name || 'N/A');
                  $('#service_duration_ingredet_terapist').text(service.duration || '');
                  $('#service_tolerance_ingredet_terapist').text(service.tolerance || '');
                  // $('#service_created_at_ingredet_terapist').text(service.created_at || '');
                  // $('#service_ref_m_info_add').text(response.active_resource.ref_number || 'N/A').prop('readonly', true);
                  $('#service_ref_m_info_add')
                      .text(response?.active_resource?.ref_number ?? 'N/A')
                      .prop('readonly', true);

                  $('#catgory_service_name_ingredet_terapist').text(service.category_name || '');
                  setServicePriceVatTooltip(service.price);
                  $('#price_service_ingredet_terapist').text(service.price || '');
                  $('#service_terapist_total_m_info_add').text(response.therapist_count || 'N/A').prop('readonly', true);

                  $('#service_ingredent_total_m_info_add').text(response.ingredient_count || 'N/A').prop('readonly', true);

                  $('#total_ingredient_cost_add').text(response.ingredient_price || 'N/A').prop('readonly', true);


                   $('#service_price_val_calc').text(response.piece_service);
                  $('#service_price_val_calc').val(response.piece_service);
                  $('#service_resource_ingredet_terapist').text(service.service_summary || '');
                  $('#service_profit_ingredet_terapist').text(response.profit || 'N/A');

                  // Populate totals for therapist & ingredients in tables
                  $('#service_terapist_total').text(service.therapist_count || 0);
                  $('#service_ingredent_total').text(service.ingredient_count || 0);


                  // Populate timeline/log
                  // setminilog(response.actions, '#service_minilog_ingredet_terapist');

                  // Upda te status badge (FIXED: use 'service.status' not 'services.status')
                  $('#therapistSummary_div').show();
                  // Show summary div and hide table div initially
                  $('#service_collapse_content_ingredet_terapist').show();
                  $('#service_terapist_ingredient_div').hide();
                  $('#service_collapse_content_section_edit_components').show();
                  $('#service_edit_components_collapse_card').hide();
                  $('#serviceDetailsCollapseComponents').collapse('show');
                  $('#serviceDetailsComponentsAccordionToggle')
                    .html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');

                  $('#info_service_componet_info_top_right').hide();
                  // Profit Secion
                  $('#piece_service_info_add').text(formatNum(service.price) || '');
                                var commissionTotal = Math.max(toNumber(response.commission_service), 0);
                  var servicePrice = parseFloat(response.piece_service) || 0;
                  var ingredientPrice = parseFloat(response.ingredient_price) || 0;

                  const netServiceValue = Math.max(servicePrice - ingredientPrice, 0);
                  const tot_terapist_cost = commissionTotal;

                  let ingCost = parseFloat(response.ingredient_price) || 0;

                   let totalServiceCost_add = ingCost + tot_terapist_cost;

                  var tot_ingredient_cost = ingredientPrice + tot_terapist_cost;
                  // Total ingredient cost
                  $('#totalCostDisplay_main_info_2_bottom_add')
                      .text(formatNumber(ingredientPrice));
                  $('#totalCostDisplay_main_info_add').text(
                        formatNum (totalServiceCost_add)
                  );
                  // Service - ingredient
                  var subtracted_vale_service_and_cost =
                      (parseFloat(servicePrice) || 0) - (parseFloat(ingredientPrice) || 0);

                  $('#terapist_toatal_add')
                      .text(formatNumber(subtracted_vale_service_and_cost));

                  // Therapist total commission
                  $('#terapist_toatal_commision_add')
                      .text(formatNumber(tot_terapist_cost));

                  // Commission total (service)
                  $('#commission_total_cost_info_add')
                      .text(formatNumber(response.commission_service));



                  // Profit calculation
                  var profit =
                      (parseFloat(subtracted_vale_service_and_cost) || 0) -
                      (parseFloat(tot_terapist_cost) || 0);

                 if(profit < 0) {
                      $('#profit_main_info_add')
                      .removeClass('text-success text-warning')
                      .addClass('text-danger')
                  } else if (profit === 0) {
                      $('#profit_main_info_add')
                      .removeClass('text-success text-danger')
                      .addClass('text-warning')
                  } else {
                      $('#profit_main_info_add')
                      .removeClass('text-danger text-warning')
                      .addClass('text-success')
                  }
                  $('#profit_main_info_add')
                      .text(formatNumber(profit));

                  const activeResourceIsRange = Number(response?.active_resource?.is_range) === 1;
                  const serviceHasRange = Number(service.commission_type) === 1 || !!service.range_services_id;

                  $('#type_service_terapist_table_add').text(
                      activeResourceIsRange || serviceHasRange
                          ? 'Maximum Commission Cost'
                          : 'Commission Total Cost'
                  );

                  $('#terapist_commuiton_type').text(
                      activeResourceIsRange || serviceHasRange
                          ? 'Commission Total Cost : '
                          : 'Commission Total Cost : '
                  );

                  $('#terapist_commuiton_type_number').text(
                      activeResourceIsRange || serviceHasRange
                          ? 'Number Of Commission : '
                          : 'Number Of Therapist : '
                  );

                  if (serviceHasRange) {
                     addRange({ checked: true });
                  } else {
                     addRange({ checked: false });
                  }
                 $('#total_terapist_cost_add_info').text(formatNumber(tot_terapist_cost));
                          $('#tot_terapist_edit').text(0);
                          $('#totalCostDisplay').text(0);
                          $('#totalCommission').text(0);
                          $('#tot_ingredient_edit').text(0);
                          $('#totalUnitCost_add').text(0);
                          $('#totalCost_add').text(0);
                          $('#subtotalCost_add').text(0);
                          $('#total_ingredient_cost_add').text(0);
                          $('#totalCostDisplay_main_info_2_bottom_add').text(0);
                          $('#terapist_toatal_add').text(0);
                          $('#terapist_toatal_commision_add').text(0);
                          $('#profit_main_info_add').text(service.price);
                          $('#commission_total_cost_info_add').text(0);
                          $('#total_ingredient_cost_add').text(0);
                          $('#total_terapist_cost_add').text(0);
                          $('#totalCostDisplay_main_info_add').text(0);
                          $('#total_terapist_cost_add_info').text(0);
                          $('#service_ingredent_total_m_info_add').text(0);
                          $('#service_terapist_total_m_info_add').text(0);



                  // Show modal
                  applyServiceComponentsPhysicalCover();
                  $('#service_ingridents_terapist').modal('show');


              },
              error: function(xhr) {
                  console.error('Error loading service info:', xhr.responseText);
                  toastr.error('Failed to load service data');
                  $('#service_ingridents_terapist').modal('hide');
              }
          });



      }

      function clearAllTables() {
          // Clear DataTables if initialized
          ['#ingredientsTable', '#rangeTable', '#therapistTable'].forEach(function(tableId) {
              if ($.fn.DataTable.isDataTable(tableId)) {
                  const dt = $(tableId).DataTable();
                  dt.clear().draw();  // Removes all rows
              } else {
                  // Just remove tbody rows if not a DataTable
                  $(tableId + ' tbody').empty();
              }
          });

          // Optional: hide tables if needed
          $('#ingredientsTable').closest('div').hide();
          $('#rangeTable').closest('div').hide();
          $('#therapistTable').closest('div').hide();

          // Reset row counters if you use a global rowCount variable
          rowCount = 0;

          // Debug check
          console.log('Ingredients rows:', $.fn.DataTable.isDataTable('#ingredientsTable') ? $('#ingredientsTable').DataTable().rows().count() : $('#ingredientsTable tbody tr').length);
          console.log('Range rows:', $.fn.DataTable.isDataTable('#rangeTable') ? $('#rangeTable').DataTable().rows().count() : $('#rangeTable tbody tr').length);
          console.log('Therapist rows:', $.fn.DataTable.isDataTable('#therapistTable') ? $('#therapistTable').DataTable().rows().count() : $('#therapistTable tbody tr').length);
      }
      function formatNumber(val, decimals = 2) {
          if (val === null || val === undefined || isNaN(val)) return 'N/A';
          return Number(val).toLocaleString(undefined, {
              minimumFractionDigits: decimals,
              maximumFractionDigits: decimals
          });
      }

      function deleteAllIngredientsExceptHeader() {
          if ($.fn.DataTable.isDataTable('#ingredientsTable')) {
              ingredientsTable.destroy(); // remove DataTable instance
          }

          // Keep only the header
          $('#ingredientsTable tbody').empty();

          // Reinitialize
          ingredientsTable = $('#ingredientsTable').DataTable({
              paging: false,          // remove pagination
              searching: false,       // remove search bar
              info: false,             // ✅ show "Showing X to Y of Z entries"
              lengthChange: false,     // ✅ show "Show X entries" dropdown
              autoWidth: false,
              scrollX: false,
              columnDefs: [
                  { targets: 5, visible: false, searchable: false }
              ]
          });
          // ingredientCount = 1;

          $('#ingredientsTable_div').hide();
          $('#subtotalCost_div').hide();


      }

      function deletetherapistTablesExceptHeader() {
          if ($.fn.DataTable.isDataTable('#therapistTable')) {
              therapistTable.destroy(); // remove the old DataTable instance
          }

          // Keep only the header
          $('#therapistTable tbody').empty();

          // Reinitialize DataTable
        therapistTable = $('#therapistTable').DataTable({
            paging: false,
            searching: false,
            info: false,             // show info
            lengthChange: false,     // show entries dropdown
            autoWidth: false,
            scrollX: false
        });

          // Reset counter and hide sections
          // rowCount = 1;
          $('#therapistTable_div').hide();
          $('#therapistSummary_div').hide();
      }

      $('body').on('click', '.addServiceButton', function () {

             $('#range_services_id')
                          .prop('disabled', true)
                          .val(null)
                          .trigger('change'); // important for Select2
                      $('#info_range')
                          .prop('disabled', true)
                          .val(null)
                          .trigger('change'); // important for Select2
         $('#service_id').val(null);
          $('#add_service_modal_title').text('Add Service');
          $('#service_code_header_text').text('');
          $('#service_status_header_text')
              .removeClass('text-success text-danger text-warning text-secondary text-muted')
              .text('');
          $('#service_code_header_wrap').hide();
          $('#serviceAddModal_title').hide();
             $('#info_add_service_main').hide();
         $('#submit_service').html('Save');
          $('#serviceAddModal').modal('show');
          therapistTable = $('#therapistTable').DataTable();
          therapistTable.columns.adjust().draw();
          // Get the form reference
          const $form = $('#frm_service');

        if (!$form.length) {
          console.error('Form with ID #frm_service not found');
          return;
        }
        $('#service_type_error, #categories_id_error, #statuses_id_error,#ServiceName_error,#duration_error,#tolerance_error,#price_error,#remark_error,#commission_type_error,#range_services_id_error').text('');

        // Reset form and clear validation errors
        $form[0].reset();
        $('#price_after_vat').val('');
                // Reset selects to index 0
        $form.find('select').each(function () {
            this.selectedIndex = 0;       // set to first option
            $(this).trigger('change');    // update Select2 if used
        });
          // Specifically set the status select to index 1
          const statusSelect = $form.find('#statuses_id');
          if (statusSelect.length) {
              statusSelect[0].selectedIndex = 1; // Active
              statusSelect.trigger('change');     // update Select2
          }
          id_edit_refresh = null;
          reopenServiceInfoAfterServiceUpdate = false;
          serviceInfoReturnId = null;



      });

      //  const dynamicHeight = Math.floor(window.innerHeight * 0.5) + "px";

      let rowCount = 1;
      let table;

      $(document).on('show.bs.modal', '.modal', function () {
        // $('body').addClass('modal-open-lock');
        if (this.id === 'service_ingridents_terapist') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }

      });
// CSS for shake animation (add this to your stylesheet)
const shakeCSS = `
@keyframes modal-shake {
  0%, 100% { transform: translateX(0); }
  20%, 60% { transform: translateX(-8px); }
  40%, 80% { transform: translateX(8px); }
}

.modal-dialog.shake {
  animation: modal-shake 0.3s;
}

`;
$('head').append('<style>' + shakeCSS + '</style>');

// JS to apply to all modals
$(document).on('show.bs.modal', '.modal', function () {
    const modal = $(this);
    const modalInstance = modal.data('bs.modal');

    if (modalInstance) {
        // Make modal static and disable ESC key
        modalInstance._config.backdrop = 'static';
        modalInstance._config.keyboard = false;
    }

    // Remove previous event to avoid multiple bindings
    $(document).on('mousedown', '.modal', function (e) {
        const $dialog = $(this).find('.modal-dialog');

        if (!$dialog[0].contains(e.target)) {
            $dialog.addClass('shake');
            setTimeout(() => $dialog.removeClass('shake'), 300);
        }
    });

});



var commissionRate_global = 0;
var ingredientCost_global = 0;
var isadd = false;

function updateIngredientsTotals() {

       const ingredientBtn = $('button[onclick="addIngredient()"]');
                resetButton(ingredientBtn);

  const table = $('#ingredientsTable').DataTable();

   if(isadd == false)
   {

    if(is_checked_table_table == true )
    {



      // ======================
      // Read ingredient and service values
      // ======================
      const ingredientGeneral = toNumber($('#tot_ingredient_edit').text());
      const servicePrice = toNumber($('#service_price_val_calc').val());
      const servicePriceOriginal = toNumber($('#service_price_val_calc').val());

      // ======================
      // Therapist / Commission
      // ======================
      let totalTherapistCost = 0;
      if (is_checked_table_table === true) {
          totalTherapistCost = toNumber($('#totalCommission').text());
      } else {
          totalTherapistCost = toNumber(
            document.getElementById('totalCommission').textContent
        );
      }
      // alert(totalTherapistCost);

      const therapistValue = toNumber($('#totalCommission').text());

      // ======================
      // Loop table rows to calculate totals
      // ======================
      let totalQty = 0;
      let totalUnitCost = 0;
      let totalCost = 0;

      table.rows().every(function () {
          const row = $(this.node());
          const qty = parseFloat(row.find('td:eq(3) input').val()) || 0;
          const unitCost = parseFloat(row.find('td:eq(4) input').val()) || 0;
          const rowTotal = qty * unitCost;
          const unitCostVat = unitCost * 1.15;

          this.cell(row, 5).data(unitCostVat.toFixed(2)); // Unit Cost + VAT
          this.cell(row, 6).data(rowTotal.toFixed(2)); // Total Cost

          totalQty += qty;
          totalUnitCost += unitCost;
          totalCost += rowTotal;
      });

      // ======================
      // Update ingredient totals in UI
      // ======================
      $('#totalQty').text(totalQty);
      $('#totalUnitCost').text(totalUnitCost.toFixed(2));
      $('#totalCost, #subtotalCost, #tot_ingredient_edit').text(formatNum(totalCost.toFixed(2)));

      // ======================
      // Update grand total
      // ======================
      const grandTotal = totalCost + totalTherapistCost;

      [
          '#total_ingredient_cost',
          '#total_ingredient_cost_sc',
          '#ingredient_cost_info_edit',
          '#commission_total_cost_info_edit',
          '#totalCostDisplay_main_info_add'
      ].forEach(id => {
          $(id).text(totalCost.toFixed(2)).addClass('text-primary');
      });

      $('#totalCostDisplay, #totalCostDisplay__sc')
          .text(formatNum(grandTotal.toFixed(2)))
          .addClass('text-primary');

      // ======================
      // Update therapist breakdown
      // ======================

      $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');

      $('#total_ingredient_cost, #total_ingredient_cost_sc').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');
      $('#commission_total_cost_info_edit').text(formatNum(totalTherapistCost.toFixed(2))).addClass('text-primary');
      $('#total_terapist_cost, #total_terapist_cost_sc').text(formatNum(totalTherapistCost.toFixed(2))).addClass('text-primary');

      // ======================
      // Profit calculation
      // ======================
      const subtractionIngredient = servicePriceOriginal - totalCost;
      let profitRange = subtractionIngredient - totalTherapistCost;
      let profit = profitRange;

      if (is_checked_table_table === true) {
          // When table is checked, we use therapistValue for profit
          profit = subtractionIngredient - therapistValue;

          $('#profit_main_info_edit')
              .text(formatNum(profit.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profit < 0 ? 'text-danger' : 'text-success');

          $('#terapist_toatal_edit').text(formatNum(subtractionIngredient)).prop('readonly', true);
          $('#ingredient_cost_info_edit').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');

      } else {
          // Default profit calculation
          $('#profit_main_info_edit')
              .text(formatNum(profitRange.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profitRange < 0 ? 'text-danger' : 'text-success');

          $('#terapist_toatal_edit').text(formatNum(subtractionIngredient)).prop('readonly', true);
          $('#ingredient_cost_info_edit').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');
      }
          updateTherapistTableTotals();

    }
    else{

      const table = $('#ingredientsTable').DataTable();

      // ======================
      // Read ingredient and service values
      // ======================
      const ingredientGeneral = toNumber($('#tot_ingredient_edit').text());
      const servicePrice = toNumber($('#service_price_val_calc').val());
      const servicePriceOriginal = toNumber($('#service_price_val_calc').val());

      // ======================
      // Therapist / Commission
      // ======================
      let totalTherapistCost = commissionRate_global;

      totalTherapistCost = commissionRate_global || 0;
      // alert(commissionRate);
      const therapistValue = toNumber($('#totalCommission').text());

      // ======================
      // Loop table rows to calculate totals
      // ======================
      let totalQty = 0;
      let totalUnitCost = 0;
      let totalCost = 0;

      table.rows().every(function () {
          const row = $(this.node());
          const qty = parseFloat(row.find('td:eq(3) input').val()) || 0;
          const unitCost = parseFloat(row.find('td:eq(4) input').val()) || 0;
          const rowTotal = qty * unitCost;
          const unitCostVat = unitCost * 1.15;

          this.cell(row, 5).data(unitCostVat.toFixed(2)); // Unit Cost + VAT
          this.cell(row, 6).data(rowTotal.toFixed(2)); // Total Cost

          totalQty += qty;
          totalUnitCost += unitCost;
          totalCost += rowTotal;
      });

      // ======================
      // Update ingredient totals in UI
      // ======================
      $('#totalQty').text(totalQty);
      $('#totalUnitCost').text(totalUnitCost.toFixed(2));
      $('#totalCost, #subtotalCost, #tot_ingredient_edit').text(formatNum(totalCost.toFixed(2)));

      // ======================
      // Update grand total
      // ======================
      const grandTotal = totalCost + totalTherapistCost;

      [
          '#total_ingredient_cost',
          '#total_ingredient_cost_sc',
          '#ingredient_cost_info_edit',
          '#commission_total_cost_info_edit',
          '#totalCostDisplay_main_info_add'
      ].forEach(id => {
          $(id).text(totalCost.toFixed(2)).addClass('text-primary');
      });

      $('#totalCostDisplay, #totalCostDisplay__sc')
          .text(formatNum(grandTotal.toFixed(2)))
          .addClass('text-primary');

      // ======================
      // Update therapist breakdown
      // ======================
      $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');

      $('#total_ingredient_cost, #total_ingredient_cost_sc').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');
      $('#commission_total_cost_info_edit').text(formatNum(totalTherapistCost.toFixed(2))).addClass('text-primary');
      $('#total_terapist_cost, #total_terapist_cost_sc').text(formatNum(totalTherapistCost.toFixed(2))).addClass('text-primary');

      // ======================
      // Profit calculation
      // ======================
      const subtractionIngredient = servicePriceOriginal - totalCost;
      let profitRange = subtractionIngredient - totalTherapistCost;
      let profit = profitRange;
      ingredientCost_global = totalCost;

      if (is_checked_table_table === true) {
          // When table is checked, we use therapistValue for profit
          profit = subtractionIngredient - therapistValue;

          $('#profit_main_info_edit')
              .text(formatNum(profit.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profit < 0 ? 'text-danger' : 'text-success');

          $('#terapist_toatal_edit').text(formatNum(subtractionIngredient)).prop('readonly', true);
          $('#ingredient_cost_info_edit').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');

      } else {

          // Default profit calculation
          $('#profit_main_info_edit')
              .text(formatNum(profitRange.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profitRange < 0 ? 'text-danger' : 'text-success');

          $('#terapist_toatal_edit').text(formatNum(subtractionIngredient)).prop('readonly', true);
          $('#ingredient_cost_info_edit').text(formatNum(totalCost.toFixed(2))).addClass('text-primary');
      }
    updateTherapistTableTotals();




    }
   }

   if(isadd == true)
   {
      const servicePrice = parseFloat($('#service_price_val_calc').val()) || 0;


    if(is_checked_table_table == false )
    {
        $('#terapist_commuiton_type_number').text( 'Number Of Therapist :');
        $('#terapist_commuiton_type').text('Commission Total Cost :' );
        $('#type_service_terapist_table_add').text('Commission Total Cost' );
          const table_ingredients = $('#ingredientsTable').DataTable();

          // ======================
          // Read ingredient and service values
          // ======================
          const ingredientGeneral = parseFloat($('#tot_ingredient_add').val()) || 0;
          // const servicePrice = parseFloat($('#service_price_val_calc').val()) || 0;
          const servicePriceOriginal = toNumber($('#service_price_val_calc').val());

          // ======================
          // Loop table rows to calculate totals
          // ======================
          let totalQty = 0;
          let totalUnitCost = 0;
          let totalCost = 0;

          table_ingredients.rows().every(function () {
              const row = $(this.node());
              const qty = parseFloat(row.find('td:eq(3) input').val()) || 0;
              const unitCost = parseFloat(row.find('td:eq(4) input').val()) || 0;
              const rowTotal = qty * unitCost;
              const unitCostVat = unitCost * 1.15;

              this.cell(row, 5).data(unitCostVat.toFixed(2)); // Unit Cost + VAT
              this.cell(row, 6).data(rowTotal.toFixed(2)); // Total Cost

              totalQty += qty;
              totalUnitCost += unitCost;
              totalCost += rowTotal;
          });
          $('#totalQty').text(totalQty);
          $('#totalUnitCost').text(totalUnitCost.toFixed(2));
          $('#totalCost').text(totalCost.toFixed(2));
          $('#subtotalCost').text(formatNum(totalCost.toFixed(2)));
          $('#tot_ingredient_edit').text(totalCost.toFixed(2));
          $('#total_ingredient_cost_add').text(totalCost.toFixed(2));
          $('#totalCostDisplay_main_info_2_bottom_add').text(formatNumber(totalCost.toFixed(2)));
          // ======================
          // Update ingredient totals in UI
          // ======================


          $('#totalUnitCost_add').text(totalUnitCost.toFixed(2));
          $('#terapist_toatal_add').text(formatNum((servicePriceOriginal - totalCost).toFixed(2))).prop('readonly', true);


          let totalQty_add_terapist = 0;
          let totalCommissionPercent_add_terapist = 0;
          let totalBaseCommission_add_terapist = 0;
          let totalPercentCommission_add_terapist = 0;
              var servicePrice_subtract = Math.max(servicePrice - totalCost, 0);

          $('#therapistTable tbody tr').each(function () {
              const row = $(this);

              const qty = parseFloat(row.find('td:eq(2) input').val()) || 0;
              const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

              const earnedCommission = servicePrice_subtract * (commissionPercent / 100);
              const baseAmount = qty * earnedCommission;

              row.find('td:eq(4)').text(earnedCommission.toFixed(2));
              row.find('td:eq(5)').text(baseAmount.toFixed(2));

              totalQty_add_terapist += qty;
              totalCommissionPercent_add_terapist += commissionPercent;
              totalBaseCommission_add_terapist += baseAmount;
              totalPercentCommission_add_terapist += earnedCommission;
          });
          $('#totalTherapistQty').text(totalQty_add_terapist);
          $('#totalCommissionPercent').text(totalCommissionPercent_add_terapist);
          $('#totalCommissionCost').text(totalPercentCommission_add_terapist.toFixed(2));
          $('#totalCommissionCost_only').text(totalBaseCommission_add_terapist.toFixed(2));
            commissionRate_global = totalBaseCommission_add_terapist;


          $('#tot_terapist_edit').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");
            sum_add_ing_terapist = totalCost + totalBaseCommission_add_terapist ;
          $('#totalCostDisplay').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
          $('#totalCommission').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");
          $('#terapist_toatal_commision_add').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");

          $('#total_terapist_cost_add_info').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");
          $('#totalCostDisplay_main_info_add').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
         var profit = parseFloat(servicePrice_subtract) - parseFloat(totalBaseCommission_add_terapist);

          $('#profit_main_info_add')
              .text(formatNum(profit.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profit < 0 ? 'text-danger' : 'text-success');


    }
    else
    {

        $('#terapist_commuiton_type_number').text( 'Number Of Commission :');
        $('#terapist_commuiton_type').text('Commission Total Cost :' );
          $('#type_service_terapist_table_add').text('Maximum Commission Cost' );
        const table_ingredients = $('#ingredientsTable').DataTable();

          // ======================
          // Read ingredient and service values
          // ======================
          // const ingredientGeneral = parseFloat($('#tot_ingredient_add').val()) || 0;
          const servicePrice = parseFloat($('#service_price_val_calc').val()) || 0;
          const servicePriceOriginal = toNumber($('#service_price_val_calc').val());

          // ======================
          // Loop table rows to calculate totals
          // ======================
          let totalQty = 0;
          let totalUnitCost = 0;
          let totalCost = 0;

          table_ingredients.rows().every(function () {
              const row = $(this.node());
              const qty = parseFloat(row.find('td:eq(3) input').val()) || 0;
              const unitCost = parseFloat(row.find('td:eq(4) input').val()) || 0;
              const rowTotal = qty * unitCost;
              const unitCostVat = unitCost * 1.15;

              this.cell(row, 5).data(unitCostVat.toFixed(2)); // Unit Cost + VAT
              this.cell(row, 6).data(rowTotal.toFixed(2)); // Total Cost
              totalQty += qty;
              totalUnitCost += unitCost;
              totalCost += rowTotal;
          });
          $('#totalQty').text(totalQty);
          $('#totalUnitCost').text(totalUnitCost.toFixed(2));
          $('#totalCost').text(totalCost.toFixed(2));
          $('#subtotalCost').text(formatNum(totalCost.toFixed(2)));
          $('#tot_ingredient_edit').text(totalCost.toFixed(2));
          $('#total_ingredient_cost_add').text(totalCost.toFixed(2));
          $('#totalCostDisplay_main_info_2_bottom_add').text(formatNumber(totalCost.toFixed(2)));
          // ======================
          // Update ingredient totals in UI
          // ======================


          $('#totalUnitCost_add').text(totalUnitCost.toFixed(2));
          $('#terapist_toatal_add').text(formatNum((servicePriceOriginal - totalCost).toFixed(2))).prop('readonly', true);



        let totalQty1_range = 0;
        let totalQty2_range = 0;
        let totalCommissionPercent_range = 0;
        let totalBaseCommission_range = 0;
        let totalPercentCommission_range = 0;

        let maxCommission_range = 0;
        let maxRow_range = 0;

        var servicePrice_subtract = Math.max(servicePrice - totalCost, 0);

        $('#rangeTable tbody tr').each(function () {
            const row = $(this);

            const qty1 = parseFloat(row.find('td:eq(1) input').val()) || 0;
            const qty2 = parseFloat(row.find('td:eq(2) input').val()) || 0;
            const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

            const baseAmount = servicePrice_subtract || 0;
            const earnedCommission = baseAmount * (commissionPercent / 100);

            row.find('td:eq(4)').text(earnedCommission.toFixed(2));

            totalQty1_range += qty1;
            totalQty2_range += qty2;
            totalCommissionPercent_range += commissionPercent;
            totalBaseCommission_range += baseAmount;
            totalPercentCommission_range += earnedCommission;

            // 🔥 Track the highest earned commission
            if (earnedCommission > maxCommission_range) {
                maxCommission_range = earnedCommission;
                maxRow_range = row;
            }
         });

          $('#totalfromQty').text(totalQty1_range);
          $('#totalToQty').text(totalQty2_range);


          $('#totalCommission_persent_range').text(totalCommissionPercent_range.toFixed(2) + ' %');
          $('#totalCommissionCost_range').text(totalPercentCommission_range.toFixed(2));
          // $('#totalCommission').text(totalPercentCommission.toFixed(2));

        $('#tot_terapist_edit').text(formatNum(totalPercentCommission_range.toFixed(2))).addClass("text-primary");
          sum_add_ing_terapist = totalCost + maxCommission_range ;
        $('#totalCostDisplay').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
        $('#totalCostDisplay_main_info_add').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
        $('#totalCommission').text(formatNum(maxCommission_range.toFixed(2))).addClass("text-primary");
        $('#total_terapist_cost_add_info').text(formatNum(maxCommission_range.toFixed(2))).addClass("text-primary");
        $('#terapist_toatal_commision_add').text(formatNum(maxCommission_range.toFixed(2))).addClass("text-primary");
        var profit = parseFloat(servicePrice_subtract) - parseFloat(maxCommission_range);

          $('#profit_main_info_add')
              .text(formatNum(profit.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profit < 0 ? 'text-danger' : 'text-success');
      }
   }




}

function updateTherapistTableTotals() {

  if(isadd == false)
  {
    if(is_checked_table_table == false )
    {
      // ----- Initialize totals -----
      var sumQuantity = 0;
      var sumCommissionRate = 0;
      var sumRowCommission = 0;
      var sumCommissionValue = 0;

      // ----- Calculate total ingredient cost -----
      let total_ingredient_cost = 0;
      let totalQty_ing = 0;
      let totalUnitCost = 0;
      let table_ingredients = $('#ingredientsTable').DataTable();

      table_ingredients.rows().every(function () {
          const $row_ing = $(this.node());
          const qty = parseFloat($row_ing.find('td:eq(3) input').val()) || 0;
          const unitCost = parseFloat($row_ing.find('td:eq(4) input').val()) || 0;
          const rowTotal = qty * unitCost;
          const unitCostVat = unitCost * 1.15;

          // Update cell in DataTable
          this.cell($row_ing, 5).data(unitCostVat.toFixed(2));
          this.cell($row_ing, 6).data(rowTotal.toFixed(2));

          totalQty_ing += qty;
          totalUnitCost += unitCost;
          total_ingredient_cost += rowTotal;
      });

      // ----- Calculate available service price after ingredients -----
      let servicePrice = Math.max(toNumber($('#service_price_val_calc').val()) - total_ingredient_cost, 0);

      // ----- Iterate all rows in therapistTable -----
      $('#therapistTable tbody tr').each(function () {
          const $row = $(this);

          const quantityValue = parseFloat($row.find('td:eq(2) input').val()) || 0;
          const commissionRate = parseFloat($row.find('td:eq(3) input').val()) || 0;

          const earnedCommission = servicePrice * (commissionRate / 100);
          const baseAmount = quantityValue * earnedCommission;

          // Update row cells
          $row.find('td:eq(4)').text(earnedCommission.toFixed(2));
          $row.find('td:eq(5)').text(baseAmount.toFixed(2));

          // Accumulate totals
          sumQuantity += quantityValue;
          sumCommissionRate += commissionRate;
          sumRowCommission += baseAmount;
          sumCommissionValue += earnedCommission;
      });

      // ----- Update totals in UI -----
      $('#totalTherapistQty').text(sumQuantity);
      $('#totalCommissionPercent').text(sumCommissionRate);
      $('#totalCommissionCost').text(sumCommissionValue.toFixed(2));
      $('#totalCommissionCost_only').text(sumRowCommission.toFixed(2));
      $('#tot_terapist_edit').text(formatNum(sumRowCommission.toFixed(2))).addClass("text-primary");
      $('#terapist_toatal_commision_edit, #commission_total_cost_info_edit').text(formatNum(sumRowCommission.toFixed(2))).addClass("text-primary");
      $('#totalCommission').text(formatNum(sumRowCommission.toFixed(2))).addClass("text-primary");
      $('#total_terapist_cost, #total_terapist_cost_sc').text(formatNum(sumRowCommission.toFixed(2))).addClass("text-primary");
      $('#total_ingredient_cost, #total_ingredient_cost_sc').text(formatNum(total_ingredient_cost.toFixed(2))).addClass("text-primary");
        $('#totalCostDisplay__sc').text(formatNum((total_ingredient_cost + sumRowCommission).toFixed(2))).addClass("text-primary");
      // Optional: Grand total including ingredients
      const grandTotal = total_ingredient_cost + sumRowCommission;
      $('#totalCostDisplay').text(formatNum(grandTotal.toFixed(2))).addClass("text-primary");
          const profitValue = toNumber($('#service_price_val_calc').val()) - total_ingredient_cost - sumRowCommission;
          $('#profit_main_info_edit')
                .text(formatNum(profitValue.toFixed(2)))
                .prop('readonly', true)
                .removeClass('text-success text-danger text-warning')
                .addClass(profitValue < 0 ? 'text-danger' : 'text-success');
    }
    else
    {



      const servicePrice = toNumber($('#service_price_val_calc').val());
      let total_ingredient_cost = 0;
      let totalQty_ing = 0;
      let totalUnitCost = 0;

      var table_ingredients = $('#ingredientsTable').DataTable();
      table_ingredients.rows().every(function () {
          const $row_ing = $(this.node());
          const qty = parseFloat($row_ing.find('td:eq(3) input').val()) || 0;
          const unitCost = parseFloat($row_ing.find('td:eq(4) input').val()) || 0;
          const rowTotal = qty * unitCost;
          const unitCostVat = unitCost * 1.15;

          // Update cell in DataTable
          this.cell($row_ing, 5).data(unitCostVat.toFixed(2));
          this.cell($row_ing, 6).data(rowTotal.toFixed(2));
          total_ingredient_cost += rowTotal;
          totalQty_ing += qty;
          totalUnitCost += unitCost;
      });


      let totalQty1 = 0;
      let totalQty2 = 0;
      let totalCommissionPercent = 0;
      let totalBaseCommission = 0;
      let totalPercentCommission = 0;

      let maxCommission = 0;
      let maxRow = null;

      $('#rangeTable tbody tr').each(function () {
          const row = $(this);

          const qty1 = parseFloat(row.find('td:eq(1) input').val()) || 0;
          const qty2 = parseFloat(row.find('td:eq(2) input').val()) || 0;
          const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

          const baseAmount = Math.max(servicePrice - total_ingredient_cost, 0);

          const earnedCommission = baseAmount * (commissionPercent / 100);

          row.find('td:eq(4)').text(earnedCommission.toFixed(2));

          totalQty1 += qty1;
          totalQty2 += qty2;
          totalCommissionPercent += commissionPercent;
          totalBaseCommission += baseAmount;
          totalPercentCommission += earnedCommission;

                  // 🔥 Track the highest earnedCommission
          if (earnedCommission > maxCommission) {
              maxCommission = earnedCommission;
              maxRow = row;
          }
      });

      $('#rangeTable tbody tr').removeClass('table-success');
      if (maxRow && maxCommission > 0) {
          maxRow.addClass('table-success');
      }

      $('#totalTherapistQty').text(totalQty1);
      $('#totalCommissionPercent').text(totalCommissionPercent);
      $('#totalCommissionCost').text(totalBaseCommission);
      $('#totalCommissionCost_only').text(totalPercentCommission);
      $('#tot_terapist_edit').text(formatNum(maxCommission.toFixed(2))).addClass("text-primary");
      $('#terapist_toatal_commision_edit, #commission_total_cost_info_edit').text(formatNum(maxCommission.toFixed(2))).addClass("text-primary");
      $('#totalCommission').text(formatNum(maxCommission.toFixed(2))).addClass("text-primary");
      $('#total_terapist_cost, #total_terapist_cost_sc').text(formatNum(maxCommission.toFixed(2))).addClass("text-primary");
        // let total_ingredient_cost = parseFloat($('#totalCostDisplay_main_info_2_bottom_edit').val()) || 0;
      $('#total_ingredient_cost, #total_ingredient_cost_sc').text(formatNum(total_ingredient_cost.toFixed(2))).addClass("text-primary");
      // $('#totalCostDisplay__sc').text(formatNum((total_ingredient_cost + maxCommission).toFixed(2))).addClass("text-primary");
      // Optional: Grand total including ingredients
      const grandTotal = total_ingredient_cost + maxCommission;
      $('#totalCostDisplay__sc').text(formatNum(grandTotal.toFixed(2))).addClass("text-primary");
      $('#totalCostDisplay').text(formatNum(grandTotal.toFixed(2))).addClass("text-primary");
          const profitValue = servicePrice - total_ingredient_cost - maxCommission;
          $('#profit_main_info_edit')
                .text(formatNum(profitValue.toFixed(2)))
                .prop('readonly', true)
                .removeClass('text-success text-danger text-warning')
                .addClass(profitValue < 0 ? 'text-danger' : 'text-success');



    }
  }




}


// Call this function whenever quantity or commission changes
// $(document).on('input change', '#therapistTable tbody input', function () {
//     updateTherapistTableTotals();
// });

function formatNum(n) {
    return toNumber(n).toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function toNumber(value) {
    if (value === null || value === undefined) {
        return 0;
    }

    const normalized = String(value).replace(/[^0-9.-]/g, '');
    const parsed = Number(normalized);

    return Number.isFinite(parsed) ? parsed : 0;
}

function setServiceCommissionStatusCounts(counts = {}) {
    $('#service_commission_pending_count').text(counts.pending || 0);
    $('#service_commission_draft_count').text(counts.draft || 0);
    $('#service_commission_verified_count').text(counts.verified || 0);
    $('#service_commission_pending_count_edit').text(counts.pending || 0);
    $('#service_commission_draft_count_edit').text(counts.draft || 0);
    $('#service_commission_verified_count_edit').text(counts.verified || 0);
}

function priceWithVat(value) {
    return toNumber(value) * 1.15;
}

function setServicePriceVatTooltip(value) {
    $('.vat-price-tooltip').text('With VAT: ' + formatNum(priceWithVat(value)) + ' (price x 1.15)');
}

let syncingServicePriceVat = false;

function syncServicePriceVat(source) {
    if (syncingServicePriceVat) {
        return;
    }

    syncingServicePriceVat = true;

    const beforeVat = $('#price');
    const afterVat = $('#price_after_vat');

    if (source === 'before') {
        const value = toNumber(beforeVat.val());
        afterVat.val(value ? (value * 1.15).toFixed(2) : '');
    } else {
        const value = toNumber(afterVat.val());
        beforeVat.val(value ? (value / 1.15).toFixed(2) : '');
    }

    syncingServicePriceVat = false;
}

$(document).on('input', '#price', function () {
    syncServicePriceVat('before');
});

$(document).on('input', '#price_after_vat', function () {
    syncServicePriceVat('after');
});


toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-center',
    timeOut: 4000,
    preventDuplicates: true
};

// Function to validate a single input cell
function validateRangeCell(input) {
    const row = input.closest('tr');

    const fromInput = row.find('.from');
    const toInput = row.find('.to');
    const percentInput = row.find('td:eq(3) input');

    const fromVal = fromInput.val();
    const toVal = toInput.val();
    const percentVal = percentInput.val();

    /* ===============================
       From < To
    =============================== */
    if ((input.is(fromInput) || input.is(toInput)) && fromVal && toVal) {
        if (parseFloat(fromVal) >= parseFloat(toVal)) {
            input.val('');
            showError(input, 'From must be less than To.');
            return;
        }
    }

    /* ===============================
       Vertical validation
    =============================== */
    const prevRow = row.prev('tr');
    if (prevRow.length) {
        const prevFrom = parseFloat(prevRow.find('.from').val()) || 0;
        const prevTo = parseFloat(prevRow.find('.to').val()) || 0;

        if (input.is(fromInput) && fromVal) {
            if (parseFloat(fromVal) <= prevFrom || parseFloat(fromVal) <= prevTo) {
                input.val('');
                showError(input, 'From must be greater than previous range.');
                return;
            }
        }

        if (input.is(toInput) && toVal) {
            if (parseFloat(toVal) <= prevTo) {
                input.val('');
                showError(input, 'To must be greater than previous To.');
                return;
            }
        }
    }

    /* ===============================
       Percentage unique
    =============================== */
    if (input.is(percentInput) && percentVal) {
        let duplicate = false;

        $('#rangeTable tbody tr').each(function () {
            const val = $(this).find('td:eq(3) input').val();
            if (val === percentVal && this !== row[0]) {
                duplicate = true;
            }
        });

        if (duplicate) {
            input.val('');
            showError(input, 'Percentage must be unique.');
        }
    }
}


function showError(input, message) {
    const td = input.closest('td');

    // Shade TD
    td.addClass('bg-danger-subtle');

    // Shade INPUT (background + border)
    input
        .addClass('is-invalid')
        .css('background-color', '#f8d7da') // Bootstrap danger bg
        .focus();

    toastr.error(message, 'Validation Error');
}

$('#rangeTable').on('input', 'input', function () {
    const input = $(this);
    const td = input.closest('td');

    td.removeClass('bg-danger-subtle');

    input
        .removeClass('is-invalid')
        .css('background-color', '');
});


// Trigger validation on blur or mouse leaving the input
$('#rangeTable tbody').on('blur mouseleave', 'input', function () {
    validateRangeCell($(this));
});





function updateTherapistTotals() {
  const table = $('#ingredientsTable').DataTable();

  const commissionBtn = $('button[onclick="addRow()"]');
            resetButton(commissionBtn);
    if(isadd == false)
    {
        updateTherapistTableTotals();
        return;
    }
    if(isadd == false)
    {
        let totalQty = 0;
        let totalCommissionPercent = 0;
        let totalBaseCommission = 0;
        let totalPercentCommission = 0;
        const servicePrice = toNumber($('#service_price_val_calc').val());
        const ingredient_genral = toNumber($('#tot_ingredient_edit').text());
        // alert(ingredient_genral);
          $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(ingredient_genral.toFixed(2))).addClass("text-primary");

        if(is_checked_table_table == true )
        {


          let totalQty1 = 0;
          let totalQty2 = 0;
          let totalCommissionPercent = 0;
          let totalBaseCommission = 0;
          let totalPercentCommission = 0;

          let maxCommission = 0;
          let maxRow = null;

          $('#rangeTable tbody tr').each(function () {
              const row = $(this);

              const qty1 = parseFloat(row.find('td:eq(1) input').val()) || 0;
              const qty2 = parseFloat(row.find('td:eq(2) input').val()) || 0;
              const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

              const baseAmount = Math.max(servicePrice - toNumber($('#total_ingredient_cost_sc').text()), 0);

              const earnedCommission = baseAmount * (commissionPercent / 100);

              row.find('td:eq(4)').text(earnedCommission.toFixed(2));

              totalQty1 += qty1;
              totalQty2 += qty2;

              // ✅ THIS is what you want
              totalCommissionPercent += commissionPercent;

              totalBaseCommission += baseAmount;
              totalPercentCommission += earnedCommission;
                      // 🔥 Track the highest earnedCommission
              if (earnedCommission > maxCommission) {
                  maxCommission = earnedCommission;
                  maxRow = row;
              }
          });
          $('#totalfromQty').text(totalQty1);
          $('#totalToQty').text(totalQty2);


          $('#totalCommission_persent_range').text(totalCommissionPercent.toFixed(2) + ' %');
          $('#totalCommissionCost_range').text(totalPercentCommission.toFixed(2));
          // $('#totalCommission').text(totalPercentCommission.toFixed(2));
          $('#totalCommission').text(maxCommission.toFixed(2));
          $('#tot_terapist_edit').text(formatNum(maxCommission.toFixed(2)));

          // ✅ Highlight the row with highest earnedCommission
          $('#rangeTable tbody tr').removeClass('table-success'); // remove previous highlight
          if (maxRow) {
              maxRow.addClass('table-success'); // add highlight to the max commission row
          }
              $('#terapist_toatal_commision_edit').text(formatNum(maxCommission)).addClass('text-primary');
              // $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(subtotalIngredients)).addClass('text-primary');

            // validateRangeTableOrder(); // ✅ Add this
            // commissionRate_global = maxCommission;
            updateIngredientsTotals();

        }
        else
        {

            //  alert(ingredientCost_global);
            ingredientCost_global = $('#subtotalCost').text() || 0;
            //  alert(ingredientCost_global);

            $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(ingredientCost_global)).addClass("text-primary");
              const servicePriceOriginal = toNumber($('#service_price_val_calc').val());

              $('#therapistTable tbody tr').each(function () {

                  const row = $(this);

                  const qty = parseFloat(row.find('td:eq(2) input').val()) || 0;
                  const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

                  // Correct calculation

                  const earnedCommission = Math.max(servicePrice - toNumber($('#total_ingredient_cost_sc').text()), 0) * (commissionPercent / 100);
                    const baseAmount = qty * earnedCommission;
                  row.find('td:eq(4)').text(earnedCommission.toFixed(2));
                  row.find('td:eq(5)').text(baseAmount.toFixed(2));

                  totalQty += qty;
                  totalCommissionPercent += commissionPercent;
                  totalBaseCommission += baseAmount;
                  totalPercentCommission += earnedCommission;
              });
              const table_ingredients = $('#ingredientsTable').DataTable();
              let totalQty_ing = 0;
              let totalUnitCost = 0;
              let totalCost_ing = 0;
              table_ingredients.rows().every(function () {
                  const row_ing = $(this.node());
                  const qty = parseFloat(row_ing.find('td:eq(3) input').val()) || 0;
                  const unitCost = parseFloat(row_ing.find('td:eq(4) input').val()) || 0;
                  const rowTotal = qty * unitCost;
                  const unitCostVat = unitCost * 1.15;

                  // Update cell in DataTable
                  this.cell(row_ing, 5).data(unitCostVat.toFixed(2));
                  this.cell(row_ing, 6).data(rowTotal.toFixed(2));
                  totalQty_ing += qty;
                  totalUnitCost += unitCost;
                  totalCost_ing += rowTotal;
              });
              // FOOTER UPDATES (blue)
              $('#totalTherapistQty').text(totalQty);
              $('#totalCommissionPercent').text(totalCommissionPercent);
              $('#totalCommissionCost').text(totalPercentCommission.toFixed(2));
              $('#totalCommissionCost_only').text(totalBaseCommission.toFixed(2));
                commissionRate_global = totalBaseCommission;
              $('#totalCommission').text(formatNum(totalBaseCommission.toFixed(2))).addClass('text-primary');

              // Ingredient total
              const ingredientTotal = toNumber($('#subtotalCost').text());
              // alert(totalCost_ing);

              const grandTotal = totalBaseCommission + totalCost_ing;

              $('#tot_terapist_edit').text(formatNum(totalBaseCommission)).addClass('text-primary');
              $('#totalCostDisplay').text(formatNum(grandTotal)).addClass('text-primary');

              $('#total_terapist_cost').text(formatNum(totalBaseCommission)).addClass('text-primary');
              $('#totalCostDisplay_main_info').text(formatNum(grandTotal)).addClass('text-primary');
              $('#totalCostDisplay_main_info_2_bottom').text(formatNum(totalCost_ing)).addClass('text-primary');

              const subtotalIngredients = toNumber($('#tot_ingredient_edit').text());
              const totalTherapistCost = totalBaseCommission;

              const grandTotal_edit = totalCost_ing + totalTherapistCost;

              var subtract_sp = servicePriceOriginal - totalCost_ing;

              $('#terapist_toatal_edit').text(formatNum(subtract_sp)).addClass('text-primary');
              $('#totalCostDisplay').text(formatNum(grandTotal_edit)).addClass('text-primary');
              $('#total_terapist_cost, #total_terapist_cost_sc').text(formatNum(totalBaseCommission)).addClass('text-primary');
              $('#total_ingredient_cost, #total_ingredient_cost_sc').text(formatNum(totalCost_ing)).addClass('text-primary');
              // $('#totalCostDisplay__sc').text(formatNum(grandTotal_edit)).addClass('text-primary');
              $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(totalCost_ing)).addClass('text-primary');
              $('#totalCostDisplay__sc').text(formatNum(totalCost_ing + totalBaseCommission)).addClass('text-primary');
              $('#ingredient_cost_info_edit').text(formatNum(totalCost_ing)).addClass('text-primary');
              $('#commission_total_cost_info_edit').text(formatNum(totalTherapistCost)).addClass('text-primary');

              // ===== PROFIT (only one NOT blue) =====
              const servicePrice_original = toNumber($('#piece_service_info_edit').text());
              const profit = subtract_sp - totalTherapistCost;


                  // alert(totalTherapistCost);
              $('#terapist_toatal_commision_edit').text(formatNum(totalBaseCommission)).addClass('text-primary');

              // if (profit < 0) {
              //     $('#profit_main_info_edit')
              //     .text(formatNum(profit)).addClass('text-danger');   // red
              // } else {
              //       $('#profit_main_info_edit')
              //     .text(formatNum(profit)).addClass('text-success');  // green
              // }
              console.log('Service Price Original:', servicePrice);

              console.log(servicePrice_original );
              console.log(totalCost_ing );
              console.log(totalTherapistCost);


              $('#profit_main_info_edit').text(formatNum(profit)).removeClass('text-success text-danger text-warning').addClass(profit < 0 ? 'text-danger' : 'text-success');
        }
    }
   

    if(isadd == true)
    {


      const servicePrice = toNumber($('#service_price_val_calc').val());

      let sum_add_ing_terapist = 0; // ✅ FIXED

      let totalQty_add = 0;
      let totalUnitCost_add = 0;
      let totalCost_add  = 0;
      table.rows().every(function () {
          const row_add = $(this.node());
          const qty_add = parseFloat(row_add.find('td:eq(3) input').val()) || 0;
          const unitCost_add = parseFloat(row_add.find('td:eq(4) input').val()) || 0;
          const rowTotal_add = qty_add * unitCost_add;
          const unitCostVat_add = unitCost_add * 1.15;

          this.cell(row_add, 5).data(unitCostVat_add.toFixed(2));
          this.cell(row_add, 6).data(rowTotal_add.toFixed(2));

          totalQty_add += qty_add;
          totalUnitCost_add += unitCost_add;
          totalCost_add += rowTotal_add;
      });


      $('#tot_ingredient_edit').text(formatNum(totalCost_add.toFixed(2))).addClass("text-primary");
      if(is_checked_table_table == true )
      {

          $('#type_service_terapist_table_add').text('Maximum Commission Cost' );


        let total_ingredient_cost = 0;
        let totalQty_ing = 0;
        let totalUnitCost = 0;

        var table_ingredients = $('#ingredientsTable').DataTable();
        table_ingredients.rows().every(function () {
            const $row_ing = $(this.node());
            const qty = parseFloat($row_ing.find('td:eq(3) input').val()) || 0;
            const unitCost = parseFloat($row_ing.find('td:eq(4) input').val()) || 0;
            const rowTotal = qty * unitCost;
            const unitCostVat = unitCost * 1.15;

            // Update cell in DataTable
            this.cell($row_ing, 5).data(unitCostVat.toFixed(2));
            this.cell($row_ing, 6).data(rowTotal.toFixed(2));
            total_ingredient_cost += rowTotal;
            totalQty_ing += qty;
            totalUnitCost += unitCost;
        });

        let totalQty1_range = 0;
        let totalQty2_range = 0;
        let totalCommissionPercent_range = 0;
        let totalBaseCommission_range = 0;
        let totalPercentCommission_range = 0;

        let maxCommission_range = 0;
        let maxRow_range = 0;
          var servicePrice_subtract = Math.max(servicePrice - totalUnitCost, 0);

        $('#rangeTable tbody tr').each(function () {
            const row = $(this);

            const qty1 = parseFloat(row.find('td:eq(1) input').val()) || 0;
            const qty2 = parseFloat(row.find('td:eq(2) input').val()) || 0;
            const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

            const baseAmount = servicePrice_subtract || 0;
            const earnedCommission = baseAmount * (commissionPercent / 100);

            row.find('td:eq(4)').text(earnedCommission.toFixed(2));

            totalQty1_range += qty1;
            totalQty2_range += qty2;
            totalCommissionPercent_range += commissionPercent;
            totalBaseCommission_range += baseAmount;
            totalPercentCommission_range += earnedCommission;

            // 🔥 Track the highest earned commission
            if (earnedCommission > maxCommission_range) {
                maxCommission_range = earnedCommission;
                maxRow_range = row;
            }
        });

          $('#totalfromQty').text(totalQty1_range);
          $('#totalToQty').text(totalQty2_range);


          $('#totalCommission_persent_range').text(totalCommissionPercent_range.toFixed(2) + ' %');
          $('#totalCommissionCost_range').text(totalPercentCommission_range.toFixed(2));
          // $('#totalCommission').text(totalPercentCommission.toFixed(2));

        $('#tot_terapist_edit').text(formatNum(totalPercentCommission_range.toFixed(2))).addClass("text-primary");
          sum_add_ing_terapist = totalCost_add + maxCommission_range ;
        $('#totalCostDisplay').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
        $('#totalCommission').text(formatNum(maxCommission_range.toFixed(2))).addClass("text-primary");
        $('#total_terapist_cost_add_info').text(formatNum(maxCommission_range.toFixed(2))).addClass("text-primary");
        $('#terapist_toatal_commision_add').text(formatNum(maxCommission_range.toFixed(2))).addClass("text-primary");


      }
      else{
        $('#type_service_terapist_table_add').text('Commission Total Cost' );

          let totalQty_add_terapist = 0;
          let totalCommissionPercent_add_terapist = 0;
          let totalBaseCommission_add_terapist = 0;
          let totalPercentCommission_add_terapist = 0;
          var servicePrice_subtract =  servicePrice -  totalCost_add;

          $('#therapistTable tbody tr').each(function () {
              const row = $(this);

              const qty = parseFloat(row.find('td:eq(2) input').val()) || 0;
              const commissionPercent = parseFloat(row.find('td:eq(3) input').val()) || 0;

              const earnedCommission = servicePrice_subtract * (commissionPercent / 100);
              const baseAmount = qty * earnedCommission;

              row.find('td:eq(4)').text(earnedCommission.toFixed(2));
              row.find('td:eq(5)').text(baseAmount.toFixed(2));

              totalQty_add_terapist += qty;
              totalCommissionPercent_add_terapist += commissionPercent;
              totalBaseCommission_add_terapist += baseAmount;
              totalPercentCommission_add_terapist += earnedCommission;
          });
          $('#totalTherapistQty').text(totalQty_add_terapist);
          $('#totalCommissionPercent').text(totalCommissionPercent_add_terapist);
          $('#totalCommissionCost').text(totalPercentCommission_add_terapist.toFixed(2));
          $('#totalCommissionCost_only').text(totalBaseCommission_add_terapist.toFixed(2));
            commissionRate_global = totalBaseCommission_add_terapist;


          $('#tot_terapist_edit').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");
            sum_add_ing_terapist = totalCost_add + totalBaseCommission_add_terapist ;
          $('#totalCostDisplay').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
          $('#totalCommission').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");
          $('#terapist_toatal_commision_add').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");

          $('#total_terapist_cost_add_info').text(formatNum(totalBaseCommission_add_terapist.toFixed(2))).addClass("text-primary");
          $('#totalCostDisplay_main_info_add').text(formatNum(sum_add_ing_terapist.toFixed(2))).addClass("text-primary");
             var profit ;
              profit= parseFloat(servicePrice_subtract) - parseFloat(totalBaseCommission_add_terapist);


          $('#profit_main_info_add')
              .text(formatNum(profit.toFixed(2)))
              .prop('readonly', true)
              .removeClass('text-success text-danger text-warning')
              .addClass(profit < 0 ? 'text-danger' : 'text-success');

      }



    }

    // updateTherapistTotals();
}







let therapistSelectIds = [];
// function addRow() {


//  $('#therapistTable_div').show();
//     rowCount++;

//     // Get the last "to" value from #rangeTable
//     let lastToValue = 1; // default starting value if table is empty
//     const lastRow = $('#rangeTable tbody tr:last');
//     if (lastRow.length > 0) {
//         const lastToInput = lastRow.find('input.to').val();
//         if (lastToInput !== '') {
//                lastToValue = parseFloat(lastToInput) + 1; // Add 1 to continue
//         }
//     }

//     var newRow;
//      $('#tot_terapist_label').text(is_checked_table_table ? 'Total Commision' : 'Total Therapist');

//     if (is_checked_table_table == true) {

//        $('#therapistTable').hide();

//          newRow = `
//             <tr>
//                 <td class="text-center align-middle" style="width: 40px; min-width: 40px; font-size: 0.9rem;">${rowCount}</td>

//                 <td class="p-0" style="width: 70px;">
//                     <input type="number" min="1" value="${lastToValue}"
//                           class="form-control form-control-sm text-end from"
//                           onkeyup="updateTherapistTotals()"
//                           style="width:100%">
//                 </td>

//                 <td class="p-0" style="width: 70px;">
//                     <input type="number" min="1" value=""
//                           class="form-control form-control-sm text-end to"
//                           onkeyup="updateTherapistTotals()"
//                           style="width:100%">
//                 </td>

//                 <td class="p-0">
//                     <input type="number" min="0" max="100" step="0.1" value=""
//                           class="form-control form-control-sm text-end commission"
//                           onkeyup="updateTherapistTotals()"
//                           style="width:100%">
//                 </td>

//                 <td class="text-end align-middle fw-bold">0.00</td>

//                 <td class="text-center align-middle">
//                     <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
//                         <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
//                     </button>
//                 </td>
//             </tr>
//         `;
//     } else {
//        $('#rangeTable_div').show();
//           $('#rangeTable').hide();
//         newRow = `
//             <tr>
//                 <td class="text-center align-middle" style="width: 40px; min-width: 40px; font-size: 0.9rem;">${rowCount}</td>

//                 <td class="p-0 text-center" style="width: 115px; min-width: 115px;">
//                     <select class="form-control form-control-sm select2 therapist-select"
//                             onkeyup="updateTherapistTotals()"
//                             style="width: 100px !important; max-width: 100px; font-size: 0.875rem;">
//                         <option value="">Select</option>
//                         <option value="Main">Main</option>
//                         <option value="Assistant">Asst</option>
//                     </select>
//                 </td>

//                 <td class="p-0" style="width: 70px;">
//                     <input type="number" min="1" value=""
//                           class="form-control form-control-sm text-end"
//                           onkeyup="updateTherapistTotals()"
//                           style="width:100%">
//                 </td>

//                 <td class="p-0" style="width: 100px;">
//                     <input type="number" min="0" max="100" step="0.1" value=""
//                           class="form-control form-control-sm text-end commission_terapist"
//                           onkeyup="updateTherapistTotals()"
//                           style="width:100%">
//                 </td>

//                 <td class="text-end align-middle fw-bold">0.00</td>
//                 <td class="text-end align-middle fw-bold">0.00</td>

//                 <td class="text-center align-middle">
//                     <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
//                         <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
//                     </button>
//                 </td>
//             </tr>
//         `;
//     }

//     // 🔥 THE ONLY FIX YOU NEED 🔥
//     let activeTable = is_checked_table_table ? rangeTable : therapistTable;

//     const addedRow = activeTable.row.add($(newRow)).draw(false).node();

//     $(addedRow).find('select.therapist-select').select2({
//         width: '100%',
//         placeholder: "-- Select Role --",
//         allowClear: true
//     });

//     updateTherapistTotals();
// }

function buildRangeRow(data = {}) {
    const rowNum = data.rowCount || '';
    const fromVal = data.from || '';
    const toVal = data.to || '';
    const commission = data.commission || '';

    return `
        <tr>
            <td class="text-center align-middle">${rowNum}</td>
            <td class="p-0"><input type="number" min="1" value="${fromVal}" class="form-control from" onkeyup="updateTherapistTotals()" style="width:100%"></td>
            <td class="p-0"><input type="number" min="1" value="${toVal}" class="form-control to" onkeyup="updateTherapistTotals()" style="width:100%"></td>
            <td class="p-0"><input type="number" min="0" max="100" step="0.1" value="${commission}" class="form-control commission" onkeyup="updateTherapistTotals()" style="width:100%"></td>
            <td class="text-end align-middle fw-bold">0.00</td>
            <td class="text-center align-middle">
                <button type="button" readonly onclick="" class="btn btn-sm btn-transparent">
                    <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                </button>
            </td>
        </tr>
    `;

}

function buildTherapistRoleOptions(selectedValue = '') {
    const selected = String(selectedValue || '').trim();
    const values = [''].concat(getTherapistRoleValues());

    if (selected && !values.includes(selected)) {
        values.push(selected);
    }

    return values.map(function (value) {
        const label = value || 'Select';
        const isSelected = value === selected ? ' selected' : '';
        return `<option value="${value}"${isSelected}>${label}</option>`;
    }).join('');
}

function addRow() {
    const ingredientBtn = $('button[onclick="addIngredient()"]');
    const commissionBtn = $('button[onclick="addRow()"]');
    resetButton(ingredientBtn);
    resetButton(commissionBtn);
    $('#therapistTable_div').show();

    const activeTable = is_checked_table_table ? rangeTable : therapistTable;
    let rowCount = activeTable.rows().count();

    // -------------------
    // 1️⃣ Validate previous rows (skip if first row)
    // -------------------
    if (rowCount > 0) {
        let isValid = true;

        activeTable.rows().every(function () {
            const $row = $(this.node());

            if (is_checked_table_table) {
                const $from = $row.find('input.from');
                const $to   = $row.find('input.to');
                const $commission = $row.find('input.commission');

                // Use input value if present; otherwise fall back to visible cell text (handles server-rendered rows)
                const fromVal = $from.length ? String($from.val()).trim() : String($row.find('td:eq(1)').text() || '').trim();
                const toVal = $to.length ? String($to.val()).trim() : String($row.find('td:eq(2)').text() || '').trim();
                const commissionVal = $commission.length ? String($commission.val()).trim() : String($row.find('td:eq(3)').text() || '').trim();

                // Helper to highlight a TD when the input is missing
                const highlightCell = ($el) => {
                    const $cell = $el && $el.length ? $el : null;
                    if ($cell && $cell.is('input')) {
                        markRowInputInvalid($cell);
                    } else if ($cell) {
                        $cell.closest('td').addClass('bg-danger-subtle').delay(3000).queue(function(next){ $(this).removeClass('bg-danger-subtle'); next(); });
                        showValidationToast();
                    }
                };

                if (!fromVal) { highlightCell($from.length ? $from : $row.find('td:eq(1)')); isValid = false; }
                if (!toVal) { highlightCell($to.length ? $to : $row.find('td:eq(2)')); isValid = false; }
                if (!commissionVal) { highlightCell($commission.length ? $commission : $row.find('td:eq(3)')); isValid = false; }

            } else {

                const $therapistSelect = $row.find('select.therapist-select');
                const $qtyInput = $row.find('td:eq(2) input.qty_flat');
                const $commissionInput = $row.find('input.commission_terapist');

                if (!$therapistSelect.val()) { markRowSelectInvalid($therapistSelect); isValid = false; }
                if (!$qtyInput.val()) { markRowInputInvalid($qtyInput); isValid = false; }
                if (!$commissionInput.val()) { markRowInputInvalid($commissionInput); isValid = false; }
            }
        });

        if (!isValid) return; // ⛔ Stop adding new row if invalid
    }

    // -------------------
    // 2️⃣ Increment row count
    // -------------------
    rowCount++;

    // -------------------
    // 3️⃣ Determine last "to" value for commission table
    // -------------------
    let lastToValue = 1;
    const lastRow = $('#rangeTable tbody tr:last');
    if (lastRow.length > 0) {
        const lastToInput = lastRow.find('input.to').val();
        if (lastToInput !== '') {
            lastToValue = parseFloat(lastToInput) + 1;
        }
    }

    $('#tot_terapist_label').text(is_checked_table_table ? 'Total Commission' : 'Total Therapist');
                  $('#service_terapist_total_m_info_add').text(rowCount|| 'N/A').prop('readonly', true);

    // -------------------
    // 4️⃣ Build new row
    // -------------------
    let newRow = '';
    if (is_checked_table_table) {
        var id = $('#service_id_info').val();

        // Ensure the range table is visible when adding a range row
        $('#rangeTable_div').show();
        $('#rangeTable').show();

        // Build a proper TR for the range (must match the <thead> column count/order)
        newRow = `
            <tr>
                <td class="text-center align-middle">${rowCount}</td>
                <td class="p-0"><input type="number" min="1" value="${lastToValue}" class="form-control from" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                <td class="p-0"><input type="number" min="1" value="" class="form-control to" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                <td class="p-0"><input type="number" min="0" max="100" step="0.1" value="" class="form-control commission" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                <td class="text-end align-middle fw-bold">0.00</td>
                <td class="text-center align-middle">
                    @can('Service-Delete')
                        <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
                            <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                        </button>
                    @endcan
                </td>
            </tr>
        `;

    } else {

        $('#therapistTable').show();
        $('#therapistDiv_table').show();
         $('#therapistSummary_div').show();
        $('#rangeTable_div').show();
        $('#rangeTable').hide();
        newRow = `
            <tr>
                <td class="text-center align-middle">${rowCount}</td>
                <td class="p-0 text-center">
                    <select class="form-control select2 therapist-select" style="width:100%" onkeyup="updateTherapistTotals()">
                        ${buildTherapistRoleOptions()}
                    </select>
                </td>
                <td class="p-0"><input type="number" min="1" class="form-control qty_flat" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                <td class="p-0"><input type="number" min="0" max="100" step="0.1" class="form-control commission_terapist" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                <td class="text-end align-middle fw-bold">0.00</td>
                <td class="text-end align-middle fw-bold">0.00</td>
                <td class="text-center align-middle">
                    @can('Service-Delete')
                        <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
                            <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                        </button>
                    @endcan
                </td>
            </tr>
        `;
    }

    // -------------------
    // 5️⃣ Add row to DataTable (with defensive fallbacks)
    // -------------------
    if (!newRow) {
        // If we're in RANGE mode, tolerate a missing template here because
        // rows may be created by addRange() (AJAX) or server-rendered HTML.
        // Create a default **range** row template instead of erroring.
        if (is_checked_table_table) {
            $('#rangeTable_div').show();
            $('#rangeTable').show();
            newRow = `
                <tr>
                    <td class="text-center align-middle">${rowCount}</td>
                    <td class="p-0"><input type="number" min="1" value="${lastToValue}" class="form-control from" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                    <td class="p-0"><input type="number" min="1" value="" class="form-control to" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                    <td class="p-0"><input type="number" min="0" max="100" step="0.1" value="" class="form-control commission" onkeyup="updateTherapistTotals()" style="width:100%"></td>
                    <td class="text-end align-middle fw-bold">0.00</td>
                    <td class="text-center align-middle">
                        @can('Service-Delete')
                            <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
                                <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            `;
        } else {
            console.error('addRow: attempted to add empty row for', is_checked_table_table ? '#rangeTable' : '#therapistTable');
            showToast('Unable to add row — missing template.');
            return;
        }
    }

    if (!activeTable || typeof activeTable.row !== 'function') {
        // Fallback: append directly to DOM and re-draw DataTable if possible
        const $tbody = (is_checked_table_table ? $('#rangeTable') : $('#therapistTable')).find('tbody');
        $tbody.append(newRow);
        if ($.fn.DataTable.isDataTable('#' + (is_checked_table_table ? 'rangeTable' : 'therapistTable'))) {
            $('#' + (is_checked_table_table ? 'rangeTable' : 'therapistTable')).DataTable().draw(false);
        }
        updateTherapistTotals();
        updateRowNumbers();
        return;
    }

    const addedRow = activeTable.row.add($(newRow)).draw(false).node();

    // initialize any select2 inside the newly added row (harmless if none)
    $(addedRow).find('select.therapist-select').each(function() {
      const $sel = $(this);
      const $modalParent = $sel.closest('.modal');
      $sel.select2({
        width: '100%',
        placeholder: "-- Select Role --",
        allowClear: true,
        dropdownParent: $modalParent.length ? $modalParent : $(document.body)
      });
    });

    updateTherapistTotals();
    updateRowNumbers();
    const tableBody = $(activeTable.table().body());
    const scrollContainer = tableBody.closest('.dataTables_scrollBody').length
        ? tableBody.closest('.dataTables_scrollBody')
        : tableBody.closest('.table-responsive, .scroll, .scrdiv');

    if (scrollContainer.length) {
        scrollContainer.animate(
            { scrollTop: scrollContainer[0].scrollHeight },
            300
        );
    }
}

// Mark input red background
// Highlight input (red background + border)
function markRowInputInvalid($input) {
    $input.css({
        'background-color': '#ffe6e6',
        'border': '1px solid #dc3545'
    }).one('input', function () {
        clearRowInputError($(this));
    });

    showValidationToast();
}

// Clear input highlight
function clearRowInputError($input) {
    $input.css({
        'background-color': '',
        'border': ''
    });
}

// Highlight select (red border for Select2)
function markRowSelectInvalid($select) {
    const $selection = $select.next('.select2-container').find('.select2-selection');
    $selection.css('border', '1px solid #dc3545');

    $select.one('change', function () {
        clearRowSelectError($(this));
    });

    showValidationToast();
}

// Clear select highlight
function clearRowSelectError($select) {
    $select.next('.select2-container').find('.select2-selection').css('border', '');
}

// ---------------------------
// Show Toastr notification
// ---------------------------
let validationToastShown = false; // Prevent multiple toasts stacking

function showValidationToast() {
    if (validationToastShown) return;

    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-center',
        timeOut: 4000,
        preventDuplicates: true
    };

    toastr.error('Please fill the highlighted fields');
    validationToastShown = true;

    // Reset after 4 seconds so next validation can show again
    setTimeout(() => {
        validationToastShown = false;
    }, 4000);
}



function hardResetTables() {
  // --- STOP checkbox logic (NO onchange) ---

      // ---- Therapist table ----
    if ($.fn.DataTable.isDataTable('#therapistTable')) {
        therapistTable.rows().every(function() {
            deleteRow($(this.node()).find('button')); // Call your deleteRow logic on each row
        });
    } else {
        $('#therapistTable tbody').empty(); // Force remove if not initialized
    }

    // ---- Range table ----
    if ($.fn.DataTable.isDataTable('#rangeTable')) {
        rangeTable.rows().every(function() {
            deleteRow($(this.node()).find('button')); // Call deleteRow on each row
        });
    } else {
        $('#rangeTable tbody').empty(); // Force remove if not initialized
    }

    // Reset counters
    rowCount = 0;

    // // Hide tables and summary divs
    // $('#therapistTable_div').hide();
    // $('#rangeTable_div').hide();
    // $('#therapistSummary_div').hide();
}


// $('#rangeSwitch').on('change', function() {
//     // hardResetTables();          // clear everything first
//     addRange(this);             // now apply the new mode
// });


function addRange(el) {

    initializeTherapistTotals();

    const isChecked = el.checked;
    is_checked_table_table = isChecked;
    rowCount = 0;


      hardResetTables();
    $('#therapistDiv_table').hide();
    $('#rangeTable_div').hide();

    if (isChecked) {
      $('#addcommission_btn').hide();
        // CLEAR OLD ROWS (important)
                  $('#rangeTableBody').empty();
                  let rowCount = 0;
      //  hardResetTables();
        // ===== RANGE MODE =====
        $('#Therapist_Total_Cost_label').text('Commision  Maximum Cost');
        $('#range_title').text('Range Commission');
        $('#range_exist').val(1);

        $('#therapistTable').hide();
        $('#therapistDiv_table').hide();

        $('#rangeTable').show();
        $('#rangeTable_div').show();
        rangeTable.column(5).visible(true, false);
         $('#therapistSummary_div').show();

          id = $('#service_id_info').val();
          $.ajax({
              url: `/ingredient_terapist_info/${id}`,
              type: 'GET',
              dataType: 'json',
              success: function (response) {

                  let rowCount = 1;

                  // CLEAR OLD ROWS (important)
                  $('#rangeTable').DataTable().clear().draw(false);

                  if (!response.data || response.data.length === 0) {
                      // No server ranges — render a single empty editable row (DataTables API)
                      // const empty = buildRangeRow({ rowCount: 1 });
                      // $('#rangeTable').DataTable().row.add($(empty)).draw(false);
                      // updateRowNumbers();
                      // updateTherapistTotals();
                      // return;
                        $('#Therapist_Total_Cost_label').text('Commision  Total Cost');
                        $('#range_title').text('Range Commission');
                        $('#range_exist').val(0);

                        $('#rangeTable').hide();
                            $('#rangeTable_div').hide();
                          $('#therapistTable').hide();
                      $('#therapistDiv_table').hide();

                                $('#rangeSwitch').prop('checked', false).trigger('change');
                        $('#therapistDiv_table').hide();
                        $('#rangeTable_div').hide();
                          toastr.error('Please select a range before adding or editing Service');
                          return; // stop further execution
                  }

                  // Populate using DataTables API (keeps internal cache in sync)
                  response.data.forEach(function (row) {
                      const newRow = buildRangeRow({
                          rowCount: rowCount,
                          from: row.from,
                          to: row.to,
                          commission: row.commission
                      });

                      $('#rangeTable').DataTable().row.add($(newRow)).draw(false);
                      updateTherapistTotals();
                      updateRowNumbers();
                      rowCount++;
                  });
              }
          });


    } else {
      $('#addcommission_btn').show();

        // ===== FLAT MODE =====
        $('#Therapist_Total_Cost_label').text('Commision  Total Cost');
        $('#range_title').text('Flat Commission');
        $('#range_exist').val(0);

        $('#rangeTable').hide();
        $('#rangeTable_div').hide();
        rangeTable.column(5).visible(true, false);

        $('#therapistTable').show();
        $('#therapistDiv_table').show();
         $('#therapistSummary_div').show();
    }
}



function initializeTherapistTotals() {
    const zero = formatNum(0);
  $('#therapistSummary_div').show();
    // Table footer totals
    $('#totalTherapistQty').text(0);
    $('#totalCommissionPercent').text(0);
    $('#totalCommissionCost').text(zero);
    $('#totalCommissionCost_only').text(zero);

    $('#totalCommission').text(zero).addClass('text-primary');

    // Ingredient total
    $('#tot_terapist_edit').text(zero).addClass('text-primary');
    $('#totalCostDisplay').text(zero).addClass('text-primary');
    $('#total_terapist_cost').text(zero).addClass('text-primary');
    $('#totalCostDisplay_main_info').text(zero).addClass('text-primary');
    $('#totalCostDisplay_main_info_2_bottom').text(zero).addClass('text-primary');

    $('#total_terapist_cost, #total_terapist_cost_sc').text(zero).addClass('text-primary');
    $('#total_ingredient_cost, #total_ingredient_cost_sc').text(zero).addClass('text-primary');
    $('#totalCostDisplay__sc').text(zero).addClass('text-primary');
    $('#totalCostDisplay_main_info_2_bottom_edit').text(zero).addClass('text-primary');

    $('#ingredient_cost_info_edit').text(zero).addClass('text-primary');
    $('#commission_total_cost_info_edit').text(zero).addClass('text-primary');

    // PROFIT
    $('#profit_main_info_edit').text(zero).prop('readonly', true)
        .removeClass('text-success text-danger');
}







      function deleteRow(button) {
          const $row = $(button).closest('tr');
          const $table = $row.closest('table');
          const tableId = $table.attr('id');

          // Use the already-initialized instances
          let dt = null;

          if (tableId === "therapistTable") {
              dt = therapistTable;
          }
          else if (tableId === "rangeTable") {
              dt = rangeTable;
          }

          if (!dt) return;

          dt.row($row).remove().draw(false);

          rowCount = Math.max(0, rowCount - 1);
          updateRowNumbers();
          updateTherapistTotals();

          if (dt.data().count() === 0) {
              $('#therapistTable_div').hide();
              $('#therapistSummary_div').hide();
          } else {
              $('#therapistSummary_div').show();
          }
      }

      function updateRowNumbers() {

          let table = null;

          // detect active table by visibility
          if ($('#therapistTable').is(':visible') && $.fn.DataTable.isDataTable('#therapistTable')) {
              table = $('#therapistTable').DataTable();
          }
          else if ($('#rangeTable').is(':visible') && $.fn.DataTable.isDataTable('#rangeTable')) {
              table = $('#rangeTable').DataTable();
          }
          else {
              // no active table → exit safely
              return;
          }

          // now renumber safely
          table.rows().every(function (rowIdx) {
              const row = this.node();
              $(row).find('td:eq(0)').text(rowIdx + 1);
          });
      }




        // function updateTotals() {
        //     let totalPercent = 0;

        //     // Fixed price value (as your code uses)
        //     const servicePrice = 1;

        //     therapistTable.rows().every(function () {
        //         const row = $(this.node());
        //         const numTherapists = parseFloat(row.find('td:eq(2) input').val()) || 0;
        //         const commission = parseFloat(row.find('td:eq(3) input').val()) || 0;

        //         const totalCommission = numTherapists * commission;

        //         row.find('td:eq(4)').text(formatNum(totalCommission.toFixed(1)));
        //         totalPercent += totalCommission;
        //     });

        //     $('#totalPercent').text(totalPercent.toFixed(1));

        //     const totalCommissionValue = ((totalPercent / 100) * servicePrice).toFixed(2);
        //     $('#totalCommission').text(formatNum(totalCommissionValue));

        //     // Summary
        //     $('#commissionsQty').text(therapistTable.rows().count());
        //     $('#commissionsCost').text(formatNum(totalCommissionValue));
        // }







        let ingredientCount = 1;

        // No longer embedded into the page load itself (previously a
        // server-rendered block built from a ~4000-row regitems query
        // index() ran on every /services request, even though nothing
        // here needs it until the Edit Service modal's Ingredients tab is
        // actually opened) — fetched here instead, in the background,
        // right after the rest of the page has already rendered. Starts
        // empty; any ingredient select already on screen by the time this
        // resolves gets refreshed with the real options via
        // refreshIngredientSelectOptions().
        let serviceIngredientOptionsSource = [];

        $.get("{{ url('/service_regitem_options') }}")
            .done(function (response) {
                serviceIngredientOptionsSource = response.options || [];

                if (typeof refreshIngredientSelectOptions === 'function') {
                    refreshIngredientSelectOptions();
                }
            })
            .fail(function () {
                console.error('Failed to load regitem options for the Ingredients tab.');
            });

        function escapeOptionAttr(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function escapeOptionText(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function parseNumericCellValue($cell) {
            if (!$cell || !$cell.length) {
                return 0;
            }

            const $input = $cell.find('input').first();
            if ($input.length) {
                const parsedInput = parseFloat(String($input.val() || '').replace(/,/g, '').trim());
                if (!Number.isNaN(parsedInput)) {
                    return parsedInput;
                }
            }

            const parsedText = parseFloat(String($cell.text() || '').replace(/,/g, '').trim());
            return Number.isNaN(parsedText) ? 0 : parsedText;
        }

        function getSelectedIngredientIds($excludeSelect = null) {
            const selected = new Set();

            $('#ingredientsTable select.ingredient-select').each(function () {
                if ($excludeSelect && this === $excludeSelect[0]) {
                    return;
                }

                const value = String($(this).val() || '').trim();
                if (value) {
                    selected.add(value);
                }
            });

            return selected;
        }

        function buildIngredientOptions(selectedValue = '', fallbackOption = null) {
            const selected = String(selectedValue || '').trim();
            const usedIds = getSelectedIngredientIds();

            if (selected) {
                usedIds.delete(selected);
            }

            let html = '<option value="">-- --</option>';
            let selectedExists = false;

            serviceIngredientOptionsSource.forEach(function (item) {
                if (usedIds.has(item.id)) {
                    return;
                }

                const isSelected = item.id === selected;
                selectedExists = selectedExists || isSelected;
                html += `<option value="${escapeOptionAttr(item.id)}"
                                data-item-code="${escapeOptionAttr(item.code)}"
                                data-item-sku-number="${escapeOptionAttr(item.sku)}"
                                data-uom-id="${escapeOptionAttr(item.uomId)}"
                                data-uom-name="${escapeOptionAttr(item.uomName)}"${isSelected ? ' selected' : ''}>${escapeOptionText(item.text)}</option>`;
            });

            if (selected && !selectedExists && fallbackOption) {
                html += fallbackOption;
            }

            return html;
        }

        function refreshIngredientSelectOptions() {
            $('#ingredientsTable select.ingredient-select').each(function () {
                const $select = $(this);
                const selected = String($select.val() || '').trim();
                const selectedOption = selected ? $select.find(`option[value="${selected.replace(/"/g, '\\"')}"]`).first() : $();
                const fallbackOption = selectedOption.length ? selectedOption.prop('outerHTML') : null;

                $select.html(buildIngredientOptions(selected, fallbackOption));
                $select.val(selected);

                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.trigger('change.select2');
                }
            });
        }

        function resizeIngredientNumberInput(input) {
            if (!input) {
                return;
            }

            input.style.width = '100%';

            const cell = input.closest('td');
            if (cell) {
                cell.style.width = '';
                cell.style.minWidth = '';
            }

            if ($.fn.DataTable.isDataTable('#ingredientsTable')) {
                $('#ingredientsTable').DataTable().columns.adjust();
            }
        }

        function resizeIngredientNumberInputs(scope = document) {
            $(scope).find('.ingredient-number-input').each(function () {
                resizeIngredientNumberInput(this);
            });
        }


        function addIngredient() {
          const ingredientBtn = $('button[onclick="addIngredient()"]');
          const commissionBtn = $('button[onclick="addRow()"]');
          resetButton(ingredientBtn);
          resetButton(commissionBtn);
            $('#ingredientsTable_div').show();
            $('#subtotalCost_div').show();

            const existingRows = ingredientsTable.rows().count();


            let isValid = true;

            // ✅ SKIP validation for the FIRST row
            if (existingRows > 0) {

                $('#ingredientsTable tbody tr').each(function () {
                    const $row = $(this);

                    const $ingredientSelect = $row.find('.ingredient-select');
                    const $ingredientInput  = $row.find('.ingredient-input');
                    const $measurementSelect = $row.find('.measurement-select');

                    const $qtyInput  = $row.find('td:eq(3) input');
                    const $costInput = $row.find('td:eq(4) input');

                    // --- Ingredient (select OR input)
                    const hasSelectValue = $ingredientSelect.val() && $ingredientSelect.val() !== '';

                    let hasInputValue = false;
                    if ($ingredientInput.length && !$ingredientInput.hasClass('d-none')) {
                        const inputVal = $ingredientInput.val();
                        hasInputValue = typeof inputVal === 'string' && inputVal.trim() !== '';
                    }

                    if (!hasSelectValue && !hasInputValue) {
                        markSelectInvalid($ingredientSelect);
                        markInputInvalid($ingredientInput);
                        isValid = false;
                    }

                    // --- Quantity
                    if (!$qtyInput.val()) {
                        markInputInvalid($qtyInput);
                        isValid = false;
                    }

                    // --- Cost
                    if (!$costInput.val()) {
                        markInputInvalid($costInput);
                        isValid = false;
                    }

                    // --- Measurement
                    if (!$measurementSelect.val()) {
                        markSelectInvalid($measurementSelect);
                        isValid = false;
                    }
                });

                // ⛔ Stop ONLY after first row exists
                if (!isValid) {
                    return;
                }
            }

            // ✅ FIRST ROW ALWAYS ALLOWED
            ingredientCount++;
                  $('#service_ingredent_total_m_info_add').text(ingredientCount|| 'N/A').prop('readonly', true);

            const newRow = `
                <tr>
                    <td class="text-center align-middle">${ingredientCount}</td>

                    <td class="p-0" style="min-width: 260px; position:relative;">
                        <select class="form-control select2 ingredient-select w-100"
                                onchange="handleIngredientChange(this)"
                                style="width:100% !important;">
                            ${buildIngredientOptions()}
                        </select>

                        <input type="text"
                              class="form-control ingredient-input d-none"
                              placeholder="Type custom ingredient..."
                              oninput="updateIngredientsTotals()">

                        <div style="position:absolute; top:10px; right:3px; display:flex; gap:4px;" hidden>
                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm toggle-input-btn"
                                    style="padding:2px 6px; font-size:11px;"
                                    onclick="toggleIngredientInput(this)">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>

                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm save-input-btn"
                                    style="padding:2px 6px; font-size:11px;"
                                    onclick="toggleIngredientInput(this)">
                                T
                            </button>
                        </div>
                    </td>

                    <td class="p-0" style="min-width: 110px;">
                        <select class="form-control select2 measurement-select w-100"
                                onchange="updateIngredientsTotals()"
                                style="width:100% !important;"
                                disabled>
                            <option value="">-- --</option>
                            @foreach ($uoms as $uom)
                                <option value="{{ $uom->Name }}" data-uom-id="{{ $uom->id }}">{{ $uom->Name }}</option>
                            @endforeach
                        </select>
                    </td>

                    <td class="p-0 ingredient-qty-cell">
                        <input type="number" min="0" class="form-control text-end ingredient-number-input"
                              oninput="resizeIngredientNumberInput(this); updateIngredientsTotals()"
                              onkeyup="updateIngredientsTotals()">
                    </td>

                    <td class="p-0 ingredient-cost-cell">
                        <input type="number" min="0" step="any" class="form-control text-end ingredient-number-input"
                              oninput="resizeIngredientNumberInput(this); updateIngredientsTotals()"
                              onkeyup="updateIngredientsTotals()">
                    </td>

                    <td class="text-end align-middle d-none">0.00</td>
                    <td class="text-end align-middle">0.00</td>
                    <td class="text-center align-middle">
                        @can('Service-Delete')
                            <button type="button" onclick="deleteIngredient(this)"
                                    class="btn btn-sm btn-transparent">
                                <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            `;

            const addedRow = ingredientsTable.row.add($(newRow)).draw(false).node();

            const $ingredientSelect = $(addedRow).find('select.ingredient-select');
            const $measurementSelect = $(addedRow).find('select.measurement-select');
            const $ingredientInput = $(addedRow).find('input.ingredient-input');
            $(addedRow).find('.ingredient-number-input').prop('readonly', false).prop('disabled', false);
            const $tButton = $(addedRow).find('.toggle-input-btn');
            const $sButton = $(addedRow).find('.save-input-btn');
            resizeIngredientNumberInputs(addedRow);

            // Initialize Select2
            const $modalParent = $ingredientSelect.closest('.modal');
            $ingredientSelect.select2({
                width: '100%',
                placeholder: "-- Select --",
                allowClear: true,
                dropdownParent: $modalParent.length ? $modalParent : $(document.body)
            }).on('select2:open', function() {
                // Highlight T button when select is focused/open
                $tButton.css({ backgroundColor: '#e7f1ff', borderColor: '#0d6efd', color: '#0d6efd' });
                $sButton.css({ backgroundColor: '', borderColor: '', color: '' });
            }).on('select2:close', function() {
                // Reset highlight when select closes
                $tButton.css({ backgroundColor: '', borderColor: '', color: '' });
            });
            refreshIngredientSelectOptions();
            $measurementSelect.select2({
                width: '100%',
                placeholder: "-- Select --",
                allowClear: true,
                dropdownParent: $modalParent.length ? $modalParent : $(document.body)
            });

            // Input focus highlight
            $ingredientInput.on('focus', function() {
                $sButton.css({ backgroundColor: '#e7f1ff', borderColor: '#0d6efd', color: '#0d6efd' });
                $tButton.css({ backgroundColor: '', borderColor: '', color: '' });
            }).on('blur', function() {
                $sButton.css({ backgroundColor: '', borderColor: '', color: '' });
            });

            // Focus the select by default when adding new ingredient
            $ingredientSelect.select2('open');

            updateIngredientsTotals();
            // -------------------
            // 🔽 Scroll to bottom after adding ingredient row
            // -------------------
            const tableBody = $(ingredientsTable.table().body());
            const scrollContainer = tableBody.closest('.dataTables_scrollBody').length
                ? tableBody.closest('.dataTables_scrollBody')
                : tableBody.closest('.table-responsive, .scroll, .scrdiv');

            if (scrollContainer.length) {
                scrollContainer.animate(
                    { scrollTop: scrollContainer[0].scrollHeight },
                    300
                );
            }

        }


      // Input validation
      // ---------------------------
      let ingredientToastShown = false; // Separate variable for ingredient table

      function markInputInvalid($input) {
          $input.css({
              'background-color': '#ffe6e6',
              'border': '1px solid #dc3545'
          }).one('input', function () {
              clearInputError($(this));
          });

          showIngredientToast();
      }

      function clearInputError($input) {
          $input.css({
              'background-color': '',
              'border': ''
          });
      }

      // ---------------------------
      // Select validation (Select2 compatible)
      // ---------------------------
      function markSelectInvalid($select) {
          const $selection = $select.next('.select2-container').find('.select2-selection');
          $selection.css('border', '1px solid #dc3545');

          $select.one('change', function () {
              clearSelectError($(this));
          });

          showIngredientToast();
      }

      function clearSelectError($select) {
          $select.next('.select2-container').find('.select2-selection').css('border', '');
      }

      // ---------------------------
      // Toastr for ingredient table
      // ---------------------------
      function showIngredientToast() {
          if (ingredientToastShown) return;

          toastr.options = {
              closeButton: true,
              progressBar: true,
              positionClass: 'toast-top-center',
              timeOut: 4000,
              preventDuplicates: true
          };

          toastr.error('Please fill the highlighted fields');
          ingredientToastShown = true;

          // Reset after 4 seconds so next validation can show again
          setTimeout(() => {
              ingredientToastShown = false;
          }, 4000);
      }



        function deleteIngredient(button) {
          ingredientCount
            const row = $(button).closest('tr');
            ingredientsTable.row(row).remove().draw();
            refreshIngredientSelectOptions();
              // ✅ Check if the DataTable is empty
            if (ingredientsTable.data().count() === 0) {

                $('#ingredientsTable_div').hide();
                 $('#subtotalCost_div').hide();
            } else {
                 $('#ingredientsTable_div').show();
                 $('#subtotalCost_div').show();
            }
            ingredientCount--;
            // updateIngredientsTotal();
             updateIngredientsTotals();

        }

        function getIngredientsData() {
            let ingredients = [];

            $('#ingredientsTable tbody tr').each(function() {
                let row = $(this);

                let ingredientSelect = row.find('.ingredient-select');
                let ingredientInput = row.find('.ingredient-input');
                let qty = row.find('input[type="number"]').eq(0).val() || 0;
                unitCost = row.find('input[type="number"]').eq(1).val() || 0;
                units = row.find('.measurement-select').val();
                id = row.data('ingredient-id') || row.find('input[name="ingredients_id_row[]"]').first().val() || null;

                let ingredientData = {
                    id: id,
                    qty: parseFloat(qty) || 0,
                    unit_cost: parseFloat(unitCost) || 0,
                    units: units,
                    total_cost: (parseFloat(qty) || 0) * (parseFloat(unitCost) || 0),
                };

                // Priority: if custom input is visible and has value → use custom name
                if (ingredientInput.is(':visible') && ingredientInput.val().trim() !== '') {
                    ingredientData.custom_name = ingredientInput.val().trim();
                    ingredientData.regitems_id = null; // important!
                }
                // Otherwise: use selected option from dropdown
                else if (ingredientSelect.val() && ingredientSelect.val() !== '') {
                    ingredientData.regitems_id = ingredientSelect.val();
                    // Optionally get text: ingredientSelect.find('option:selected').text()
                }

                ingredients.push(ingredientData);
            });

            return ingredients;
        }

          function toggleIngredientInput(btn) {
                   const ingredientBtn = $('button[onclick="addIngredient()"]');
                resetButton(ingredientBtn);
              const td = btn.closest("td");

              const select = td.querySelector(".ingredient-select");
              const input = td.querySelector(".ingredient-input");

              const tButton = td.querySelector(".toggle-input-btn"); // T
              const sButton = td.querySelector(".save-input-btn");   // S

              const select2Container = $(select).next('.select2');
              const selectVisible = select2Container.is(":visible");

              // Always show both buttons
              tButton.classList.remove("d-none");
              sButton.classList.remove("d-none");

              // Reset highlight on both buttons
              tButton.style.backgroundColor = "";
              tButton.style.borderColor = "";
              tButton.style.color = "";

              sButton.style.backgroundColor = "";
              sButton.style.borderColor = "";
              sButton.style.color = "";

              // Reset field highlight
              if (select) select.style.borderColor = "";
              if (input) input.style.borderColor = "";

              if (btn === tButton) {
                  // ---- T button clicked → focus select ----
                  select2Container.show();
                  input.classList.add("d-none");

                  // Highlight T button
                  tButton.style.backgroundColor = "#e7f1ff";
                  tButton.style.borderColor = "#0d6efd";
                  tButton.style.color = "#0d6efd";

                  // Field highlight
                  if (select) select.style.borderColor = "#0d6efd";

                  // Open Select2 dropdown
                  $(select).select2('open');

              } else if (btn === sButton) {
                  // ---- S button clicked → focus input ----
                  select2Container.hide();
                  input.classList.remove("d-none");

                  // Highlight S button
                  sButton.style.backgroundColor = "#e7f1ff";
                  sButton.style.borderColor = "#0d6efd";
                  sButton.style.color = "#0d6efd";

                  // Field highlight
                  if (input) input.style.borderColor = "#0d6efd";

                  // Focus input
                  input.focus();
              }

              updateIngredientsTotals();
          }

          $(document).on('input', '.ingredient-input', function () {
              const td = this.closest('td');

              const tButton = td.querySelector('.toggle-input-btn');
              const sButton = td.querySelector('.save-input-btn');

              if (!tButton || !sButton) {
                  return;
              }

              // reset T
              tButton.style.backgroundColor = "";
              tButton.style.borderColor = "";
              tButton.style.color = "";

              // highlight S
              sButton.style.backgroundColor = "#e7f1ff";
              sButton.style.borderColor = "#0d6efd";
              sButton.style.color = "#0d6efd";

              this.style.borderColor = "#0d6efd";
          });
          $(document).on('select2:select', '.ingredient-select', function () {
              const ingredientBtn = $('button[onclick="addIngredient()"]');
              resetButton(ingredientBtn);
              setMeasurementFromIngredient(this);
              refreshIngredientSelectOptions();
              const td = this.closest('td');

              const tButton = td.querySelector('.toggle-input-btn');
              const sButton = td.querySelector('.save-input-btn');

              if (!tButton || !sButton) {
                  return;
              }

              // reset S
              sButton.style.backgroundColor = "";
              sButton.style.borderColor = "";
              sButton.style.color = "";

              // highlight T
              tButton.style.backgroundColor = "#e7f1ff";
              tButton.style.borderColor = "#0d6efd";
              tButton.style.color = "#0d6efd";

              this.style.borderColor = "#0d6efd";
          });

          $(document).on('select2:clear', '.ingredient-select', function () {
              refreshIngredientSelectOptions();
          });

       $(document).on('select2:select', '.therapist-select', function () {
          const commissionBtn = $('button[onclick="addRow()"]');

          resetButton(commissionBtn);


        });

        function handleIngredientChange(selectEl) {
            // If the user selects nothing → keep default
            // If you want to trigger totals update:
            setMeasurementFromIngredient(selectEl);
            updateIngredientsTotals();
        }

        function setMeasurementFromIngredient(selectEl) {
            const $option = $(selectEl).find('option:selected');
            const uomName = ($option.data('uom-name') || '').toString();
            const uomId = ($option.data('uom-id') || '').toString();

            if (!uomName) {
                return;
            }

            const $measurementSelect = $(selectEl).closest('tr').find('select.measurement-select');
            if (!$measurementSelect.length) {
                return;
            }

            const hasOption = $measurementSelect.find('option').filter(function () {
                return $(this).val() === uomName;
            }).length > 0;

            if (!hasOption) {
                $measurementSelect.append(
                    $('<option>', { value: uomName, text: uomName }).attr('data-uom-id', uomId)
                );
            }

            $measurementSelect.val(uomName).trigger('change');
        }

        function updateIngredientsTotal() {
            let subtotal = 0;
            let totalQty = 0;

            ingredientsTable.rows().every(function () {
                const row = $(this.node());
                const qty = parseFloat(row.find('td:eq(2) input').val()) || 0;
                const unitCost = parseFloat(row.find('td:eq(4) input').val()) || 0;
                const totalCost = qty * unitCost;

                row.find('td:eq(5)').text(totalCost.toFixed(2));

                subtotal += totalCost;
                totalQty += qty;
            });

            $('#subtotalCost').text(formatNum(subtotal.toFixed(2)));

            // Update summary table
            $('#ingredientsQty').text(totalQty);
            $('#ingredientsCost').text(subtotal.toFixed(2));

            // 🔥 Update combined total (Ingredients + Therapist)
            updateTherapistTotals();
        }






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
                          icons = 'primary timeline-point';
                          addedclass = 'text-primary';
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
                  $(targetPosition).parent().scrollTop(0)
              }, 200);
          }

          function viewActionServiceInformatoin() {
              const actions = window.serviceInfoActions || [];
              $("#action-log-title").html('<i class="fa-solid fa-history mr-2"></i> Service User Log Information');
              $("#action-log-universal-modal").modal('show');

              if (!actions.length) {
                  $("#universal-action-log-canvas").html(
                      '<div class="text-center p-3 text-muted">No activity data found.</div>'
                  );
                  return;
              }

              setminilog(actions, '#universal-action-log-canvas');
          }

          function toggleEditServiceComponentSummaryLabels(isEditMode) {
              $('.edit-service-components-hide').toggle(!isEditMode);
          }


    function edit_ingredients_terapist(id, btn){

          selectedServiceRow =   $(btn).closest('tr');

         selectedServiceRow.addClass('selected');
             resetAllActionButtons();

            isadd = false;
              // $('#service_ingridents_terapist_info_modal').modal('hide');
              // Correct selector for hiding
              $('#service_collapse_content_ingredet_terapist').hide();
                            $('#info_service_componet_info_top_right').show();

              $('rangeSwitch_div').hide();

              $('#service_terapist_ingredient_div').show();
              $('#serviceDetailsCollapseComponentsBottom').collapse('show');
              $('#serviceDetailsComponentsAccordionToggle_bottom')
                .html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
              $('#service_terapist_ingredient_id_edit').val(id);
              rowCount = 1;
              ingredientCount = 1;

              blockUI(cardSection, 'Loading Please Wait...');

              $('#ingredientsTable_div, #subtotalCost_div').show();
              $('#therapistTable_div').show();
              $('#therapistSummary_div').show();

              $.ajax({
                  url: `/ingredients_terapist_info/${id}`,
                  method: 'GET',
                  success: function(response) {

                      const ingredients = response.ingredients || [];
                      const therapists = response.therapists || [];
                      const servicePrice = parseFloat(response.services.price || 0);



                          rowCount = 0;

                            $('#submit_terapist_ingredient').html('Update');

                            if (Number(response.services.is_range) === 1) {
                                $('#rangeSwitch').prop('checked', true).trigger('change');
                            } else {
                                $('#rangeSwitch').prop('checked', false).trigger('change');

                                // $('#therapistTable').show();
                                $('#therapistTable_div').show();
                            }

                            $('#service_collapse_content_section_edit_components').hide();
                            $('#service_edit_components_collapse_card').show();
                            toggleEditServiceComponentSummaryLabels(true);
                            // alert(response.services.is_range);
                            $('#add_servicemodal_title_modal').text('Edit Service Components');
                            // Set consent info (readonly)
                            $('#service_name_edit').text(response.services.service_name || 'N/A').prop('readonly', true);
                            $('#service_ref_info').text(response.services.ref_number || 'N/A').prop('readonly', true);
                            $('#service_code_basic_info_edit').text(response.services.code || '').prop('readonly', true);

                            $('#service_duration_edit').text(response.services.tolerance || '').prop('readonly', true);
                            $('#service_tolerance_edit').text(response.services.tolerance || '').prop('readonly', true);
                            $('#service_catagory_edit').text(response.services.category_name || '').prop('readonly', true);
                            $('#service_type_info_edit').text(response.services.service_type || '').prop('readonly', true);
                            $('#statuses_id_service_componet').val(response.services.status_id).trigger('change');
                            $('#catgory_service_name_edit').text(response.services.category_name || '').prop('readonly', true);
                            $('#price_service_edit').text(response.services.price || '').prop('readonly', true);
                            $('#service_resource_edit').text(response.summary || '').prop('readonly', true);
                            $('#service_profit_edit').text(response.profit || 'N/A').prop('readonly', true);
                            setServiceCommissionStatusCounts(response.commission_status_counts || {});

                            $('#service_ref_m_info_edit').text(response?.active_resource?.ref_number ?? 'N/A').prop('readonly', true);
                            $('#service_terapist_total_m_info_edit').text(response.terapists_count || 'N/A').prop('readonly', true);
                            $('#service_ingredent_total_m_info_edit').text(response.ingredeints_count || 'N/A').prop('readonly', true);
                            $('#ingredient_cost_info_edit').text(response.ingredient_price || 'N/A').prop('readonly', true);

                            setServicePriceVatTooltip(response.piece_service);
                            $('#piece_service_info_edit').text(formatNum(response.piece_service) || 'N/A').prop('readonly', true);
                            $('#service_price_edit').text(response.piece_service || 'N/A').prop('readonly', true);
                            $('#service_price_val_calc').val(response.piece_service);
                            $('#service_terapist_total_m_info_sc').text(response.terapists_count || 'N/A').prop('readonly', true);

                                 var rawProfit = response.profit || response.profit_edit || response.profit_main || '';

                                var commissionTotal = Math.max(toNumber(response.commission_service), 0);

                          var price = toNumber(response.services.price);
                          const ingredientCost = toNumber(response.ingredient_price);
                          const netServiceValue = Math.max(price - ingredientCost, 0);
                          const tot_terapist_cost = commissionTotal;
                          $('#service_price_val_calc').val(price);
                          let totalServiceCost =parseFloat(response.ingredient_price || 0) + parseFloat(tot_terapist_cost || 0);

                          var total_sp_ing_edit = price - ingredientCost;
                          let pro_edit =parseFloat(total_sp_ing_edit || 0) - parseFloat(tot_terapist_cost || 0);

                          $('#terapist_toatal_edit').text(formatNum(total_sp_ing_edit) || 'N/A').prop('readonly', true);
                          $('#terapist_toatal_commision_edit').text(formatNum(tot_terapist_cost) || 'N/A').prop('readonly', true);
                          $('#total_terapist_cost, #total_terapist_cost_sc').text(formatNum(tot_terapist_cost) || 'N/A').prop('readonly', true);

                          // alert(pro_edit);
                           $('#profit_main_info_edit')
                             .text(formatNum(pro_edit) || 'N/A')
                             .removeClass('text-success text-danger')
                             .addClass(pro_edit < 0 ? 'text-danger' : 'text-success');
                          $('#commission_total_cost_info_edit').text(tot_terapist_cost || 'N/A').prop('readonly', true);
                            let statusClass = 'font-weight-bold ';
                          // console.log('Service Status:',  response.services_status); // Debug log
                          switch ( response.services_status) {
                              case 'Active': statusClass += 'text-success'; break;
                              case 'Inactive': statusClass += 'text-danger'; break;
                              case 'Pending': statusClass += 'text-warning'; break;
                              case 'Draft': statusClass += 'text-secondary'; break;
                              default: statusClass += 'text-muted';
                          }

                          var subtracted_vale_service_and_cost =
                          (parseFloat(servicePrice) || 0) - (parseFloat(ingredientCost) || 0);

                         $('#tot_terapist_label').text(response.active_resource.is_range ? 'Total Commission' : 'Total Therapist');
                         $('#type_service_terapist_table_edit').text(response.active_resource.is_range ? 'Maximum Commision Cost' : 'Commision  Total Cost');
                         $('#terapist_commuiton_type_edit').text(response.active_resource.is_range ? 'Commision Total Cost  ' : 'Commission Total Cost ');
                         $('#terapist_commuiton_type_number_edit').text(response.active_resource.is_range ? 'Number Of Commision ' : 'Number Of Therapist  ');
                         $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(ingredientCost.toFixed(2))).addClass("text-primary");
                         $('#terapist_toatal_edit').text(total_sp_ing_edit.toFixed(2)).addClass("text-primary");

                          $('#ingredit_terapist_status_edt')
                              .removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold')
                              .addClass(statusClass)
                              .html(`<b>${ response.services_status || 'N/A'}</b>`);

                          $('#service_ref_info, #service_code_info_main')
                              .removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold')
                              .addClass(statusClass)
                              .css('font-weight', '700');

                          // Clear old rows
                          ingredientsTable.clear().draw();
                          therapistTable.clear().draw();
                          rangeTable.clear().draw();
                          $('#ingredientsTable tbody, #therapistTable tbody, #rangeTable tbody').empty();
                            setminilog(response.actions, '#service_minilog_ingredent_service');
                          // ---- INGREDIENTS ----
                          let subtotal = 0;
                        ingredients.forEach(ingredient => {
                                const totalCost = parseFloat(ingredient.total_cost || 0);
                          // Inside ingredients.forEach(ingredient => { ... })
                          const isCustom = !ingredient.regitems_id && ingredient.regitems_name;
                          const ingredientUom = ingredient.uom_name || ingredient.units || '';
                          const ingredientSelectedValue = isCustom ? '' : String(ingredient.regitems_id || '');
                          const ingredientFallbackOption = ingredientSelectedValue
                            ? `<option value="${escapeOptionAttr(ingredientSelectedValue)}" selected data-item-code="${escapeOptionAttr(ingredient.regitems_code || '')}" data-item-sku-number="${escapeOptionAttr(ingredient.regitems_sku_number || '')}" data-uom-id="${escapeOptionAttr(ingredient.MeasurementId || '')}" data-uom-name="${escapeOptionAttr(ingredientUom)}">${escapeOptionText((ingredient.regitems_code ? ingredient.regitems_code + ', ' : '') + (ingredient.regitems_name || '') + (ingredient.regitems_sku_number ? ', ' + ingredient.regitems_sku_number : ''))}</option>`
                            : null;
                          const vat_unit_cost = (parseFloat(String(ingredient.unit_cost || 0).replace(/,/g, '')) || 0) * 1.15;
                          
                            const ingredientRow = `
                                <tr>
                                    <td class="text-center align-middle">${ingredientCount++}</td>

                                    <!-- INGREDIENT: wide -->

                                    <td class="p-0" style="min-width: 260px; position:relative;">

                                        <!-- SELECT (shown by default) -->
                                        <select class="form-control form-control-sm select2 ingredient-select w-100"
                                                onchange="handleIngredientChange(this)"
                                                style="width:100% !important;">
                                            ${buildIngredientOptions(ingredientSelectedValue, ingredientFallbackOption)}

                                        </select>

                                        <!-- TEXT INPUT (for custom ingredients) -->
                                        <input type="text"
                                              class="form-control form-control-sm ingredient-input ${isCustom ? '' : 'd-none'}"
                                              placeholder="Type custom ingredient..."
                                              value="${isCustom ? ingredient.regitems_name : ''}"
                                              oninput="updateIngredientsTotals()">
                                            <div style="position:absolute; top:10px; right:3px; display:flex; gap:4px; z-index:10;" hidden>
                                                <!-- Back to Select Button (magnifying glass) -->
                                                <button type="button"
                                                        class="btn btn-outline-secondary btn-sm toggle-input-btn"
                                                        style="padding:2px 6px; font-size:11px;"
                                                        onclick="toggleIngredientInput(this)">
                                                    <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                              <!-- Switch to Text Input Button "T" -->
                                                <button type="button"
                                                        class="btn btn-outline-secondary btn-sm save-input-btn"
                                                        style="padding:2px 6px; font-size:11px;"
                                                        onclick="toggleIngredientInput(this)">
                                                    T
                                                </button>


                                            </div>


                                        <!-- Hidden ID -->
                                        <input type="hidden" name="ingredients_id_row[]" value="${ingredient.id}">
                                    </td>
                                    <!-- UOM: comfortable -->
                                    <td class="p-0" style="min-width: 110px;">
                                        <select class="form-control form-control-sm select2 measurement-select w-100"
                                                onchange="updateIngredientsTotals()"
                                                style="width:100% !important;"
                                                disabled>
                                            <option value="${ingredientUom}" selected>${ingredientUom}</option>
                                            @foreach ($uoms as $uom)
                                                <option value="{{ $uom->Name }}" data-uom-id="{{ $uom->id }}">{{ $uom->Name }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <!-- QTY: narrow -->
                                    <td class="p-0 ingredient-qty-cell">
                                        <input type="number" class="form-control form-control-sm text-end ingredient-number-input"
                                              min="0" value="${Number(ingredient.qty ?? 0)}"
                                              oninput="resizeIngredientNumberInput(this); updateIngredientsTotals()"
                                              onkeyup="updateIngredientsTotals()">
                                    </td>

                                    <!-- UCOST: narrow -->
                                    <td class="p-0 ingredient-cost-cell">
                                        <input type="number" class="form-control form-control-sm text-end ingredient-number-input"
                                              min="0" step="any" value="${Number(ingredient.unit_cost ?? 0)}"
                                              oninput="resizeIngredientNumberInput(this); updateIngredientsTotals()"
                                              onkeyup="updateIngredientsTotals()">
                                    </td>

                                    <!-- Unit Cost + Vat -->
                                    <td class="text-end align-middle fw-bold d-none">${vat_unit_cost.toFixed(2)}</td>


                                    <!-- TCOST -->
                                    <td class="text-end align-middle fw-bold">${(ingredient.qty * ingredient.unit_cost).toFixed(2)}</td>

                                    <!-- Delete button -->
                                    <td class="text-center align-middle">
                                      @can('Service-Delete')
                                          <button type="button" onclick="deleteIngredient(this)"
                                                  class="btn btn-sm btn-transparent">
                                              <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                                          </button>
                                      @endcan
                                    </td>

                                    <!-- Hidden ID -->
                                    <td style="display:none;">
                                        <input type="hidden" name="ingredients_id_row[]" value="${ingredient.id}">
                                    </td>
                                </tr>
                            `;
                            // Add to DataTable and get the row node
                            const addedRow = ingredientsTable.row.add($(ingredientRow)).draw(false).node();

                            $(addedRow).attr('data-ingredient-id', ingredient.id).data('ingredient-id', ingredient.id);
                            $(addedRow).find('td:last').hide();
                            $(addedRow).find('.ingredient-number-input').prop('readonly', false).prop('disabled', false);

                              // Initialize Select2 on the newly added selects
                              const ingSelect = $(addedRow).find('select.ingredient-select');
                              const measSelect = $(addedRow).find('select.measurement-select');
                              const modalParent = ingSelect.closest('.modal');
                              resizeIngredientNumberInputs(addedRow);

                              ingSelect.select2({
                                width: '100%',
                                dropdownParent: modalParent.length ? modalParent : $(document.body)
                              });
                              measSelect.select2({
                                width: '100%',
                                dropdownParent: modalParent.length ? modalParent : $(document.body)
                              });

                              const ingInput = $(addedRow).find('.ingredient-input')[0];

                              const tBtn = $(addedRow).find('.toggle-input-btn')[0];
                              const sBtn = $(addedRow).find('.save-input-btn')[0];

                              /* ---------- 1. INITIALIZE HIGHLIGHT ON EDIT ---------- */
                              if (isCustom) {
                                  // INPUT MODE
                                  sBtn.style.backgroundColor = "#e7f1ff";
                                  sBtn.style.borderColor = "#0d6efd";
                                  sBtn.style.color = "#0d6efd";

                                  tBtn.style.backgroundColor = "";
                                  tBtn.style.borderColor = "";
                                  tBtn.style.color = "";

                                  $(ingSelect).next('.select2').hide();
                                  ingInput.classList.remove("d-none");

                              } else {
                                  // SELECT MODE → Highlight only SEARCH button
                                  tBtn.style.backgroundColor = "#e7f1ff";
                                  tBtn.style.borderColor = "#0d6efd";
                                  tBtn.style.color = "#0d6efd";

                                  sBtn.style.backgroundColor = "";
                                  sBtn.style.borderColor = "";
                                  sBtn.style.color = "";

                                  $(ingSelect).next('.select2').show();
                                  ingInput.classList.add("d-none");
                              }

                              /* ---------- 2. HIGHLIGHT ON SELECT2 EVENTS ---------- */
                              ingSelect.on('select2:open select2:select', function () {

                                  const td = $(this).closest("td")[0]; // native td element
                                  const tButton = td.querySelector(".toggle-input-btn");
                                  const sButton = td.querySelector(".save-input-btn");
                                  const input = td.querySelector(".ingredient-input");

                                  if (!tButton || !sButton || !input) {
                                      return;
                                  }

                                  // Always show select and hide input
                                  $(this).next('.select2').show();
                                  input.classList.add('d-none');

                                  // ✅ Highlight SEARCH button only
                                  tButton.style.backgroundColor = "#e7f1ff";
                                  tButton.style.borderColor = "#0d6efd";
                                  tButton.style.color = "#0d6efd";

                                  // Reset TYPE button
                                  sButton.style.backgroundColor = "";
                                  sButton.style.borderColor = "";
                                  sButton.style.color = "";
                              });
                        });

                        refreshIngredientSelectOptions();



                        // $('#subtotalCost').text(subtotal.toFixed(2));

                        // ---- THERAPISTS ----
                        let totalPercent = 0;
                        let totalCommission = 0;
                     
                      if(response.services.is_range == 0)
                      {   
                         $('#rangeTable').hide();
                         $('#rangeTable_div').hide();
                         $('#therapistTable').show();
                         $('#therapistDiv_table').show();
                         $('#rangeSwitch').prop('checked', false).trigger('change');
                         $('#range_title').text('Flat Commission');
                         $('#addcommission_btn').show();
                         $('#range_exist').val(0);
                            is_checked_table_table = false;
                         rangeTable.column(5).visible(true, false);
                             rowCount = rowCount + 1;
                        therapists.forEach(t => {
                            const therapistOptions = buildTherapistRoleOptions(t.employes_id || t.employe_name || '');
                            const therapistQty = toNumber(t.qty || 1);
                            const therapistCommissionPercent = toNumber(t.commission || 0);
                            const therapistUnitCommission = netServiceValue * (therapistCommissionPercent / 100);
                            const therapistTotalCommission = therapistQty * therapistUnitCommission;
                            const therapistRow = `
                                                  <tr>
                                                      <td class="text-center align-middle" style="width: 40px; min-width: 40px; font-size: 0.9rem;">${rowCount++}</td>

                                                      <!-- Therapist – reduced width but still clean -->
                                                      <td  class="p-0 text-center" style="width: 115px; min-width: 115px;">
                                                          <select class="form-control form-control-sm select2 therapist-select"
                                                              onkeyup="updateTherapistTotals()"
                                                              style="width: 100px !important; max-width: 100px; font-size: 0.875rem;">
                                                              ${therapistOptions}
                                                          </select>
                                                      </td>

                                                      <!-- QTY – super narrow -->
                                                      <td class="p-0" style="width: 70px;">
                                                          <input type="number" name="therapists_qty[]"
                                                                min="1" value="${therapistQty || 1}"
                                                                class="form-control form-control-sm text-end qty_flat"
                                                                onkeyup="updateTherapistTotals()"
                                                                style="width:100%">
                                                      </td>

                                                      <!-- Commission % – compact -->
                                                      <td class="p-0" style="width: 100px;">
                                                          <input type="number" name="therapists_commission[]"
                                                                min="0" max="100" step="0.1"
                                                                value="${therapistCommissionPercent}"
                                                                class="form-control form-control-sm text-end commission_terapist"
                                                                onkeyup="updateTherapistTotals()"
                                                                style="width:100%">
                                                      </td>

                                                      <!-- Total Commission -->
                                                      <td class="text-end align-middle fw-bold">
                                                          ${therapistUnitCommission.toFixed(2)}
                                                      </td>
                                                      <td class="text-end align-middle fw-bold">
                                                          ${therapistTotalCommission.toFixed(2)}
                                                      </td>

                                                      <!-- Delete -->
                                                      <td class="text-center align-middle">
                                                          @can('Service-Delete')
                                                              <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
                                                                  <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                                                              </button>
                                                          @endcan
                                                      </td>

                                                      <!-- Hidden ID -->
                                                      <td style="display:none;">
                                                          <input type="hidden" name="therapists_id_row[]" value="${t.id || ''}">
                                                      </td>
                                                  </tr>`;

                            const addedRow = therapistTable.row.add($(therapistRow)).draw(false).node();
                            $(addedRow).find('td:last').hide();

                            $(addedRow).find('select.therapist-select').each(function() {
                              const $sel = $(this);
                              const $modalParent = $sel.closest('.modal');
                              $sel.select2({
                                width: '100%',
                                dropdownParent: $modalParent.length ? $modalParent : $(document.body)
                              });
                            });
                        });
                      }

                      if(response.services.is_range == 1)
                      {
                        rangeTable.clear().draw();
                        $('#rangeTable tbody').empty();
                        $('#rangeTable').show();
                        $('#rangeTable_div').show();
                        $('#therapistTable').hide();
                        $('#therapistDiv_table').hide();
                        $('#addcommission_btn').hide();
                        $('#rangeSwitch').prop('checked', true);
                        $('#range_exist').val(1);
                        is_checked_table_table = true;
                        rangeTable.column(5).visible(false, false);

                        // function addRangeNoParam() {
                        //       const checkbox = document.getElementById('rangeSwitch');
                        //         const rangeCheckbox = document.getElementById('rangeSwitch');

                        //         // Check the checkbox
                        //         rangeCheckbox.checked = true; // or false to uncheck
                        //       is_checked_table_table = true;
                        //         // Trigger the onchange event manually
                        //         rangeCheckbox.dispatchEvent(new Event('change'));
                        //       addRange(checkbox);
                        // }

                        // // Call manually anywhere
                        // addRangeNoParam();

                        therapists.forEach(t => {
                            rowCount = rowCount + 1;
                            const rangeCommissionPercent = toNumber(t.commission || 0);
                            const rangeCommissionTotal = netServiceValue * (rangeCommissionPercent / 100);
                            const therapistRow = `
                                                  <tr>
                                                      <td class="text-center align-middle" style="width: 40px; min-width: 40px; font-size: 0.9rem;">${rowCount}</td>


                                                      <!-- QTY – super narrow -->
                                                      <td class="p-0" style="width: 70px;">

                                                          <input type="number" min="1"  value="${t.qty || 1}"
                                                                                  class="form-control form-control-sm text-end from"
                                                                                  onkeyup="updateTherapistTotals()"
                                                                                  style="width:100%">
                                                      </td>
                                                      <td class="p-0" style="width: 70px;">
                                                          <input type="number" min="1" value="${t.to || 0}"
                                                                class="form-control form-control-sm text-end to"
                                                                onkeyup="updateTherapistTotals()"
                                                                style="width:100%">
                                                      </td>

                                                      <!-- Commission % – compact -->
                                                      <td class="p-0">
                                                          <input type="number" min="0" max="100" step="0.1" value="${rangeCommissionPercent}"
                                                                class="form-control form-control-sm text-end commission"
                                                                onkeyup="updateTherapistTotals()"
                                                                style="width:100%">
                                                      </td>

                                                      <!-- Total Commission -->
                                                    <td class="text-end align-middle fw-bold">${rangeCommissionTotal.toFixed(2)}</td>
                                                      <!-- Delete -->
                                                      <td class="text-center align-middle">
                                                          @can('Service-Delete')
                                                              <button type="button" onclick="deleteRow(this)" class="btn btn-sm btn-transparent">
                                                                  <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                                                              </button>
                                                          @endcan
                                                      </td>

                                                      <!-- Hidden ID -->
                                                      <td style="display:none;">
                                                          <input type="hidden" name="therapists_id_row[]" value="${t.id || ''}">
                                                      </td>
                                                  </tr>`;

                            const addedRow = rangeTable.row.add($(therapistRow)).draw(false).node();
                            $(addedRow).find('td:last').hide();

                            $(addedRow).find('select.therapist-select').each(function() {
                              const $sel = $(this);
                              const $modalParent = $sel.closest('.modal');
                              $sel.select2({
                                width: '100%',
                                dropdownParent: $modalParent.length ? $modalParent : $(document.body)
                              });
                            });
                        });
                        updateTherapistTotals();
                        updateRowNumbers();
                         $('#range_title').text('Range Commission');
                        $('#therapistTable_div').show();
                        $('#therapistSummary_div').show();

                      }



                      // $('#totalPercent').text(totalPercent.toFixed(2));
                      // $('#servicePrice').text(servicePrice.toFixed(2));
                      // $('#totalCommission').text(formatNum(totalCommission.toFixed(2)));



                      // ---- Show modal first ----
                      applyServiceComponentsPhysicalCover();
                      $('#service_ingridents_terapist').modal('show');
                    updateIngredientsTotals();
                    updateTherapistTableTotals();

                      // ---- Adjust columns AFTER modal is fully visible ----
                      $('#service_ingridents_terapist').on('shown.bs.modal', function () {
                          ingredientsTable.columns.adjust().draw();
                          therapistTable.columns.adjust().draw();
                      });

                      // Adjust counters
                      rowCount = rowCount - 1;
                      ingredientCount = ingredientCount - 1;

                  const subtotalIngredients = parseFloat(response.ingredient_price) || 0;
                  const totalTherapistCost = toNumber($('#total_terapist_cost_sc').text());

                  const grandTotal = subtotalIngredients + totalTherapistCost;


                $('#totalCostDisplay').text(formatNum(grandTotal.toFixed(2)));
                $('#totalCostDisplay__sc').text(grandTotal.toFixed(2));


                $('#totalCostDisplay_main_info_2_bottom_edit').text(formatNum(subtotalIngredients.toFixed(2)));

                  $('#total_ingredient_cost, #total_ingredient_cost_sc').text(formatNum(response.ingredient_price));
                  $('#terapist_toatal_edit').text(total_sp_ing_edit.toFixed(2)).addClass("text-primary");
                  const totalTherapistCost_after_update = toNumber($('#total_terapist_cost_sc').text());


                  const subtracted_value_service_and_cost = (parseFloat(price) || 0) - (parseFloat(grandTotal) || 0);

                  $('#profit_main_info_edit').text(formatNum(subtracted_value_service_and_cost.toFixed(2)));
                  if (subtracted_value_service_and_cost < 0) {
                      $('#profit_main_info_edit').removeClass('text-success').addClass('text-danger');
                  } else {
                      $('#profit_main_info_edit').removeClass('text-danger').addClass('text-success');
                  }
                        // alert(totalCommission);
                      setTimeout(() => {
                          unblockUI(cardSection);
                      }, 2000);

                  },
                  error: function(xhr) {
                      console.error('Error loading data:', xhr.responseText);
                      toastr.error('Failed to load ingredients and therapist data');
                      unblockUI(cardSection);
                  }
              });

              isadd = false;
          }


      function edit_service() {
            const $form = $('#frm_service');
              $form[0].reset();
              $('#price_after_vat').val('');
         if (!$form.length) {
          console.error('Form with ID #frm_service not found');
          return;
        }
        $('#service_type_error, #categories_id_error, #statuses_id_error,#ServiceName_error,#duration_error,#tolerance_error,#price_error,#remark_error').text('');

                        // Reset selects to index 0
          $form.find('select').each(function () {
              this.selectedIndex = 0;       // set to first option
              $(this).trigger('change');    // update Select2 if used
          });
          // Specifically set the status select to index 1
          const statusSelect = $form.find('#statuses_id');
          if (statusSelect.length) {
              statusSelect[0].selectedIndex = 1; // Active
              statusSelect.trigger('change');     // update Select2
          }
            $('rangeSwitch_div').hide();
              var service_id = $('#service_id_info').val();
              reopenServiceInfoAfterServiceUpdate = $('#service_ingridents_terapist_info_modal').hasClass('show');
              serviceInfoReturnId = service_id;
              $('#service_id').val(service_id); // Set service_id in the edit form
              blockUI(cardSection, 'Loading Please Wait...');
               $('#add_service_modal_title').text('Edit Service');
              $('#service_code_header_text').text('');
              $('#service_status_header_text')
                  .removeClass('text-success text-danger text-warning text-secondary text-muted')
                  .text('');
              $('#service_code_header_wrap').hide();
              $.ajax({
                  url: `/edit_service/${service_id}`,
                  method: 'GET',
                  success: function(response) {
                      // Populate form fields
                      $('#service_type').val(response.service.service_type).trigger('change');
                      $('#categories_id').val(response.service.categories_id).trigger('change');
                      $('#statuses_id').val(response.service.statuses_id).trigger('change');
                      $('#duration').val(response.service.duration);
                      $('#tolerance').val(response.service.tolerance);
                      $('#commission_type').val(response.service.commission_type).trigger('change');
                      if(Number(response.service.commission_type) === 1){

                            $.ajax({
                              url: '/get_range_service_list_spa',
                              type: 'GET',
                              dataType: 'json',
                              success: function (response) {
                                eaching=response.data;
                                  $('#range_services_id').empty().append('<option value="">Select Range Service</option>');
                                  $.each(eaching, function(index, rangeService) {
                                      $('#range_services_id').append(
                                          $('<option></option>')
                                              .attr('value', rangeService.id)
                                              .text(rangeService.name)
                                      );
                                  });

                              },
                              error: function (xhr, status, error) {
                                  console.error("Failed to load service status:", error);
                              }
                          });
                            $('#range_services_id')
                              .prop('disabled', false)                        .trigger('change'); // important for Select2
                            $('#rangeSwitch_div').show();

                      } else {
                         $('#range_services_id')
                          .prop('disabled', true)
                          .val(null)
                          .trigger('change'); // important for Select2
                          $('#rangeSwitch_div').hide();
                      }


                      $('#ServiceName').val(response.service.ServiceName);
                      $('#price').val(response.service.price);
                      syncServicePriceVat('before');
                      $('#service_summary').val(response.service.service_summary || '');
                      $('#remark').val(response.service.remark || '');
                     $('#service_code_edit').text(response.service.code);
                      $('#ServiceName').val(response.service.ServiceName);
                        $('#info_add_service_main').show();
                        //  let statusClass = 'font-weight-bold ';
                          // console.log('Service Status:',  response.services_status); // Debug log
                     let statusClass = '';
                    let statusText = '';

                    switch (response.service.statuses_id) {
                        case 9:
                            statusClass = 'text-success';
                            statusText = 'Active';
                            break;
                        case 10:
                            statusClass = 'text-danger';
                            statusText = 'Inactive';
                            break;
                        case 5:
                            statusClass = 'text-warning';
                            statusText = 'Pending';
                            break;
                        default:
                            statusClass = 'text-muted';
                            statusText = 'N/A';
                    }

                    $('#service_status_info_edit')
                        .removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold')
                        .addClass(statusClass)
                        .html(`<b>${statusText}</b>`);

                    const codeText = response.service.code || '';
                    $('#service_code_header_text')
                        .removeClass('text-primary text-success text-danger text-warning text-secondary text-muted font-weight-bold')
                        .addClass(statusClass)
                        .addClass('font-weight-bold')
                        .css('font-weight', '700')
                        .text(codeText);
                    $('#service_status_header_text')
                        .removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold')
                        .addClass(statusClass)
                        .addClass('font-weight-bold')
                        .css('font-weight', '700')
                        .text(statusText ? `, ${statusText}` : '');

                    if (codeText || statusText) {
                        $('#service_code_header_wrap').show();
                    } else {
                        $('#service_code_header_wrap').hide();
                    }

                      $('#serviceAddModalTitle').text('Edit Service');
                      $('#submit_service').text('Update');

                      setTimeout(() => {
                          unblockUI(cardSection);
                            $('#range_services_id').val(response.service.range_services_id).trigger('change');

                      }, 500);
                  },
                  error: function(xhr) {
                      console.error('Error fetching service data:', xhr.responseText);
                      toastr.error('Failed to fetch service data');
                      unblockUI(cardSection);
                  }
              });

              // Hide other modals if open
              $('#service_ingridents_terapist_info_modal').modal('hide');
              $('#serviceAddModal').modal('show'); // Show the edit modal
              $('#submit_service').show();
          }

          function open_modal_main() {
                hardResetTables();
                        $('#therapistTable_div').show();
                      $('#rangeSwitch').prop('checked', false);
                          is_checked_table_table = false;

                rowCount = 0;
              service_ingridents_terapist(previous_modal);

          }

    function range_info()
      {
        var id = $('#range_services_id').val();
        id_info=id;
        const modal = $('#range_info');

        // check if nothing is selected
        if (!id) {
            // show toast message (Bootstrap 5 example)
            toastr.error('Please select a range before proceeding');
            return; // stop execution
        }

        blockUI(cardSection, 'Opening range information Please Wait...');


        modal.modal({
          backdrop: 'static',
          keyboard: false,
          show: false
        });
        // Clear previous state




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




            $.ajax({
              url: `/range_show_information/${id}`,
              method: 'GET',
              success: function(response) {

                  console.log();

        $('#range_name_parent').text('');
        $('#range_description_info').text('');

        $('#range_info_status, #range_title_right')
          .removeClass('text-success text-danger text-warning text-secondary font-weight-bold')
          .text('');



        let statusClass = 'font-weight-bold';

        if (response.range.status === 'Active') {
          statusClass += ' text-success';
        } else if (response.range.status === 'Inactive') {
          statusClass += ' text-danger';
        } else if (response.range.status === 'Pending') {
          statusClass += ' text-danger';
        }
        else if (response.range.status === 'Void') {
          statusClass += ' text-danger';
        } else if (response.range.status === 'Draft') {
          statusClass += ' text-warning';
        } else {
          statusClass += ' text-secondary';
        }
        var lidata = "";
        $('#range_info_status')
          .removeClass('text-success text-danger text-warning text-secondary font-weight-bold')
          .addClass(statusClass)
          .html(`<b>${response.range.status || 'N/A'}</b>`);

        $('#range_title_right')
          .removeClass('text-success text-danger text-warning text-secondary font-weight-bold')
          .addClass(statusClass)
          .css('font-weight', '700');

        // Set parent data
        $('#range_title_right').text(response.range.name || 'N/A');

        $('#range_name_parent').text(response.range.name  || 'N/A');

        $('#range_description_info').text(response.range.description  || 'N/A');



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
                      let color = '';
                      switch (data) {
                        case 'Active': color = 'text-success'; break;
                        case 'Pending': color = 'text-warning'; break;
                        case 'Verified': color = 'text-primary'; break;
                        case 'Submitted': color = 'text-success'; break;
                        case 'Draft': color = 'text-secondary'; break;
                        case 'Void':
                        case 'Void(Pending)':
                        case 'Void(Verified)':
                        case 'Void(Draft)':
                        case 'Void(Confirmed)': color = 'text-danger'; break;
                        case 'Return': color = 'text-dark'; break;
                        case 'Inactive': color = 'text-danger'; break;
                      }
                      return `<span class="fw-bold ${color}" style="font-size: 14px; font-weight: 700;">${data || 'N/A'}</span>`;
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
        toggleTableScrollState('#rangeDetailsTable', ['#tableContainer_range']);
        $('#rangeDetailsTable').off('draw.dt.rangeScrollState').on('draw.dt.rangeScrollState', function () {
          toggleTableScrollState('#rangeDetailsTable', ['#tableContainer_range']);
        });



        // Inline editing for table rows
        $('#range_id_edit').val(id);

        modal.off('shown.bs.modal.rangeDetailsFix').on('shown.bs.modal.rangeDetailsFix', function () {
          table.columns.adjust().draw(false);

          const $container = $(table.table().container());
          const $scrollBody = $container.find('.dataTables_scrollBody');
          const $scrollHead = $container.find('.dataTables_scrollHead');

          $scrollBody.off('scroll.rangeDetailsFix').on('scroll.rangeDetailsFix', function () {
            $scrollHead.scrollLeft(this.scrollLeft);
          });
        });

        modal.modal('show');

        setTimeout(() => {
          //  $('#tableLoader_range').remove();
            unblockUI(cardSection);
        }, 3000);
      }

      $('#DetailsCollapse_range')
        .on('show.bs.collapse', function() {
          $('#rangeAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
        })
        .on('hide.bs.collapse', function() {
          $('#rangeAccordionToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
        });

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

</script>

@endsection
