@extends('layout.app1')
@section('title')
	Commission
@endsection
@section('styles')
	<link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">

	{{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> --}}

<style>

table thead th,
table thead th * {
    text-transform: capitalize !important;
}

.commission-value-loading {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    min-height: 18px;
    color: transparent !important;
}

.commission-value-loading > * {
    visibility: hidden;
}

.commission-value-loading::after {
    content: "";
    position: absolute;
    width: 14px;
    height: 14px;
    border: 2px solid rgba(105, 108, 255, 0.22);
    border-top-color: #696cff;
    border-radius: 50%;
    animation: commissionValueSpin 0.65s linear infinite;
}

@keyframes commissionValueSpin {
    to {
        transform: rotate(360deg);
    }
}

#commmision_info_modal .modal-footer {
    gap: 16px;                    /* More breathing room between groups */
}

  #commmision_info_modal .modal-footer .d-flex.gap-2 {
    gap: 8px;                     /* Space between action buttons */
  }

  @media (max-width: 999.98px) {
    #commmision_info_modal {
      padding: 0.5rem !important;
    }

    #commmision_info_modal .modal-dialog {
      margin: 0 auto !important;
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      height: calc(100dvh - 1rem) !important;
      max-height: calc(100dvh - 1rem) !important;
      display: flex;
      align-items: stretch;
    }

    #commmision_info_modal .modal-content {
      width: 100%;
      height: 100% !important;
      min-height: 0 !important;
      max-height: 100% !important;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      border-radius: 0.5rem !important;
    }

    #commmision_info_modal .modal-header,
    #commmision_info_modal .modal-footer {
      flex: 0 0 auto;
    }

    #commmision_info_modal .modal-body {
      flex: 1 1 auto;
      min-height: 0 !important;
      height: auto !important;
      overflow-y: auto !important;
      overflow-x: hidden !important;
      padding: 0.75rem !important;
    }

    #commmision_info_modal .modal-header {
      position: relative;
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      justify-content: space-between;
      padding-right: 3.25rem;
    }

    #commmision_info_modal .modal-title {
      flex: 1 1 auto;
      min-width: 0;
      max-width: calc(100% - 8.5rem);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      line-height: 1.2;
      padding-right: 0.5rem;
      margin-bottom: 0;
    }

    #commmision_info_modal .modal-header .d-flex.align-items-center {
      width: auto;
      min-width: 0;
      max-width: 45%;
      align-items: center !important;
      justify-content: flex-end;
      margin-top: 0;
      margin-left: auto;
    }

    #commmision_info_modal #rangeStatusLabel {
      width: auto;
      min-width: 0;
      max-width: 100%;
      text-align: right;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    #commmision_info_modal .modal-header .close {
      position: absolute;
      top: 0.75rem;
      right: 1rem;
      margin: 0 !important;
      padding: 0.25rem 0.5rem !important;
      z-index: 2;
      opacity: 1;
    }

    #commmision_info_modal .card.row,
    #commmision_info_modal .header-info-row {
      margin-left: 0 !important;
      margin-right: 0 !important;
    }

    #commmision_info_modal #bi_commision_info > [class*="col-"] {
      margin-bottom: 0.75rem;
    }

    #commmision_info_modal #master_fullscreen_container {
      overflow-x: hidden;
    }
  }

@media (max-width: 768px) {
    #commmision_info_modal .modal-footer {
        gap: 12px;
        justify-content: center;
    }

    #commmision_info_modal .modal-footer button.btn-danger {
        margin-top: 8px;
    }

    #commmision_info_modal .modal-title,
    #commmision_info_modal #commision_info_status,
    #commmision_info_modal #mont_total_basic_information {
      font-size: 1rem !important;
    }

    #commmision_info_modal .modal-title {
      max-width: calc(100% - 7.5rem);
    }

    #commmision_info_modal .modal-header .d-flex.align-items-center {
      max-width: 42%;
    }

    #commmision_info_modal #emp_name_basic_information {
      font-size: 0.95rem !important;
    }

    #commmision_info_modal #commission_basic_info_header {
      display: grid !important;
      grid-template-columns: auto minmax(0, 1fr) auto;
      align-items: center !important;
      gap: 0.35rem;
      min-width: 0;
    }

    #commmision_info_modal #commission_basic_info_header .appointmentinfoheader {
      display: block;
      flex: 0 1 auto;
      min-width: 0;
      max-width: 100%;
      margin-bottom: 0 !important;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      font-size: 0.98rem !important;
      line-height: 1.15;
    }

    #commmision_info_modal #commission_basic_info_header #emp_name_basic_information {
      display: block;
      flex: 1 1 auto;
      min-width: 0;
      max-width: 100%;
      margin: 0 !important;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      text-align: center;
      font-size: 0.88rem !important;
      line-height: 1.15;
    }

    #commmision_info_modal #commission_basic_info_header #commisionInfoDetailsAccordionToggle {
      display: inline-flex;
      align-items: center;
      flex: 0 0 auto;
      white-space: nowrap;
      font-size: 0.8rem !important;
      line-height: 1.1;
      margin: 0 !important;
    }

    #commmision_info_modal table td,
    #commmision_info_modal table th,
    #commmision_info_modal .info_lbl {
      font-size: 0.92rem !important;
    }
}

@media (max-width: 480px) {
  #commmision_info_modal .modal-title {
    font-size: 0.95rem !important;
    max-width: calc(100% - 6.75rem);
  }

  #commmision_info_modal #commision_info_status {
    font-size: 0.95rem !important;
  }

  #commmision_info_modal .modal-header .d-flex.align-items-center {
    max-width: 38%;
  }

  #commmision_info_modal #commission_basic_info_header .appointmentinfoheader {
    font-size: 0.92rem !important;
  }

  #commmision_info_modal #commission_basic_info_header #emp_name_basic_information {
    font-size: 0.82rem !important;
  }

  #commmision_info_modal #commission_basic_info_header #commisionInfoDetailsAccordionToggle {
    font-size: 0.74rem !important;
  }
}

@media (max-width: 999.98px) {
  #action-log-universal-modal {
    padding: 0 !important;
  }

  #action-log-universal-modal .modal-dialog,
  #action-log-universal-modal .action_slide_modal {
    margin: 0 !important;
    width: 100vw !important;
    min-width: 100vw !important;
    max-width: 100vw !important;
    height: 100dvh !important;
    min-height: 100dvh !important;
    max-height: 100dvh !important;
  }

  #action-log-universal-modal .modal-content {
    width: 100% !important;
    height: 100dvh !important;
    min-height: 100dvh !important;
    max-height: 100dvh !important;
    border-radius: 0 !important;
    display: flex;
    flex-direction: column;
  }

  #action-log-universal-modal .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    height: auto !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    padding: 0.75rem !important;
  }

  #action-log-universal-modal .modal-footer {
    flex: 0 0 auto;
    position: sticky;
    bottom: 0;
    z-index: 3;
    background: #fff;
    border-top: 1px solid #dee2e6;
  }
}

@media (max-width: 767.98px) {
  #action-log-universal-modal .modal-header {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    padding-right: 3rem;
  }

  #action-log-universal-modal .modal-title,
  #action-log-universal-modal #action-log-title {
    flex: 1 1 auto;
    max-width: calc(100% - 2.25rem);
    white-space: normal;
    line-height: 1.2;
  }

  #action-log-universal-modal #action-log-status-lbl {
    width: 100%;
    padding-right: 0 !important;
    margin-top: 0.25rem;
    text-align: left !important;
  }

  #action-log-universal-modal .close {
    position: absolute;
    top: 0.75rem;
    right: 1rem;
    margin: 0 !important;
    padding: 0.25rem 0.5rem !important;
    z-index: 2;
    opacity: 1;
  }
}

@media (max-width: 999.98px) {
  #range_info {
    padding: 0.5rem !important;
  }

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

  #range_info .modal-content {
    width: 100%;
    height: 100% !important;
    min-height: 0 !important;
    max-height: 100% !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border-radius: 0.5rem !important;
  }

  #range_info .modal-header,
  #range_info .modal-footer {
    flex: 0 0 auto;
  }

  #range_info .modal-body {
    flex: 1 1 auto;
    min-height: 0 !important;
    height: auto !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    padding: 0.75rem !important;
  }

  #range_info #tableContainer_range {
    overflow-x: auto;
  }
}

@media (max-width: 767.98px) {
  #range_info {
    padding: 0 !important;
  }

  #range_info .modal-dialog {
    position: fixed !important;
    inset: 0 !important;
    top: 0 !important;
    right: 0 !important;
    left: 0 !important;
    margin: 0 !important;
    width: 100vw !important;
    min-width: 100vw !important;
    max-width: 100vw !important;
    height: 100dvh !important;
    min-height: 100dvh !important;
    max-height: 100dvh !important;
  }

  #range_info .modal-content {
    height: 100dvh !important;
    min-height: 100dvh !important;
    max-height: 100dvh !important;
    border: 0 !important;
    border-radius: 0 !important;
  }

  #range_info .modal-header {
    position: relative;
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: space-between;
    padding-right: 3.25rem;
  }

  #range_info .modal-title {
    flex: 1 1 auto;
    min-width: 0;
    max-width: calc(100% - 8.5rem);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.2;
    padding-right: 0.5rem;
  }

  #range_info .modal-header .d-flex.align-items-center {
    width: auto;
    min-width: 0;
    max-width: 45%;
    margin-top: 0;
    margin-left: auto;
    align-items: center !important;
    justify-content: flex-end;
  }

  #range_info #rangeStatusLabel {
    width: auto;
    min-width: 0;
    max-width: 100%;
    text-align: right !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  #range_info .modal-header .close {
    position: absolute;
    top: 0.75rem;
    right: 1rem;
    margin: 0 !important;
    padding: 0.25rem 0.5rem !important;
    z-index: 2;
    opacity: 1;
  }

  #range_info .modal-footer {
    position: sticky;
    bottom: 0;
    z-index: 3;
    background: #fff;
    border-top: 1px solid #dee2e6;
    flex-wrap: wrap;
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  #range_info .modal-title {
    font-size: 0.95rem !important;
    max-width: calc(100% - 7rem);
  }

  #range_info #rangeStatusLabel {
    font-size: 0.95rem !important;
  }

  #range_info .modal-header .d-flex.align-items-center {
    max-width: 38%;
  }

  #range_info #rangeDetailsTable th,
  #range_info #rangeDetailsTable td,
  #range_info #rangeDetailsHeaderTitle,
  #range_info #rangeAccordionToggle {
    font-size: 0.9rem !important;
  }
}

@media (max-width: 768px) {
  #floating_view_switcher {
    top: 13rem !important;
    right: 0.5rem !important;
    transform: none !important;
  }
}
  /* =========================================
   LARGE SCREENS (Laptops / Small Desktops)
   Resolution: ≤ 1528px width
   Examples:
   - 1366x768 (common laptop)
   - 1280x800
========================================= */
/* =========================================
   ≤ 1528px (Laptop / Medium screens)
========================================= */
 /* @media (max-width: 1528px) {
   .fit-content {
     zoom: 0.90;
   }
   #addServiceCommission.right-slide .modal-dialog {
     max-width: 850px;
   }
 } */

@media (min-width: 1400px) {
  /* .fit-content {
    zoom: 0.825;
  } */
  #addServiceCommission.right-slide .modal-dialog {
    max-width: 1300px;
    left:340px
  }
}
@media (min-width: 1260px) and (max-width: 1399px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 1200px;

      left:200px
  }
}
@media (min-width: 1200px) and (max-width: 1267px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 1200px;

      left:150px
  }
}
@media (min-width: 1199px) and (max-width: 1216px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 1200px;

      left:120px
  }
}
@media (min-width: 1000px) and (max-width: 1198px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 1200px;

      left:50px
  }
}
@media (min-width: 1000px) and (max-width: 1119px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 900px;

      left:10px
  }
}
@media (min-width: 768px) and (max-width: 999px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 700px;



      left:10px
  }
  .employee_commission_table_zoom{
    zoom: 0.8;
     font-size: 1rem;
  }
}

@media (min-width: 576px) and (max-width: 767px) {

  #addServiceCommission.right-slide .modal-dialog {
    max-width: 500px;



      left:10px
  }

}

@media (min-width: 500px) and (max-width: 576px) {


  /* .employee_commission_table_zoom{
    zoom: 0.8;
     font-size: 1rem;
  } */

}
@media (min-width: 470px) and (max-width: 500px) {


    /* .employee_commission_table_zoom{
    zoom: 0.8;
     font-size: 1rem;
  } */

}
@media (min-width: 100px) and (max-width: 470px) {


  
  /* .employee_commission_table_zoom{
    zoom: 0.8;
     font-size: 1rem;
  } */

}


/* @media (min-width: 992px) and (max-width: 1200px){
  #addServiceCommission.right-slide .modal-dialog {
    max-width: 1000px;
    left:150px
  }
}

@media (max-width: 991px) {
  #addServiceCommission.right-slide .modal-dialog {
    max-width: 92%;
    right: 15px;
  }
}

@media (max-width: 768px) {
  #addServiceCommission.right-slide .modal-dialog {
    max-width: 96%;
    right: 10px;
    top: 10px;
  }
} */


/* =========================================
   SMALL MOBILE DEVICES
   Resolution: ≤ 450px width
   Examples:
   - 360x800 (Android phones)
   - 375x667 (iPhone SE / older iPhones)
========================================= */
@media (max-width: 450px) {
  .fit-content .form_btn {
    zoom: 0.8;
  }
  #addServiceCommission.right-slide .modal-dialog {
    max-width: 100%;
    right: 0;
    top: 0;
  }
}


/* =========================================
   VERY SMALL MOBILE DEVICES
   Resolution: ≤ 370px width
   Examples:
   - Small Android phones
   - Older compact devices
========================================= */
@media (max-width: 370px) {
  .fit-content .form_btn {
    zoom: 0.75;
  }
}


/* =========================================
   EXTRA SMALL SCREENS (RARE)
   Resolution: ≤ 300px width
   Examples:
   - Very old phones
   - Embedded browser views
========================================= */
@media (max-width: 300px) {
  .fit-content .form_btn {
    zoom: 0.65;
  }
}


/* =========================================
   ULTRA SMALL / EDGE CASE DEVICES
   Resolution: ≤ 271px width
   Examples:
   - Legacy devices
   - Mini display containers / widgets
========================================= */
@media (max-width: 271px) {
  .fit-content .form_btn {
    zoom: 0.5;
  }
}
  #add_service_modal_title {
      white-space: nowrap;
      overflow: visible;
  }
  .status-tracker .badge {
      cursor: pointer;
      transition: all 0.2s;
  }
  .status-tracker .badge:hover {
      background-color: #e9ecef !important;
      transform: scale(1.05);
  }
      .current-match {
      outline: 2px solid #007bff;
      background-color: #e6f0ff !important;
  }
  .highlight {
      background-color: #FFEB3B !important;
      color: #000 !important;
      font-weight: bold;
      padding: 2px 4px;
      border-radius: 3px;
  }

  /* Prevent any row background override */
  .ticket-group-row.highlight,
  .no-hover.highlight,
  .data-row.highlight,
  .table-light.highlight {
      background-color: transparent !important;
      border: none !important;
  }
  .is-invalid {
      border: 1px solid #dc3545 !important;
      background-color: #ffe6e6 !important;
      background-image: none !important; /* removes exclamation icon */
  }

  select.is-invalid {
      border: 1px solid #dc3545 !important;
      background-color: #ffe6e6 !important;
  }
  .select2-selection.is-invalid {
      border: 1px solid #dc3545 !important;
      background-color: #ffe6e6 !important;
  }
  /* Styling for the label by default */
  /* Base styles for both */
  #full_screen_emp_name,
  #full_screen_date {
      display: none;
      width: 100%;
      text-align: center;
      font-weight: bold;
      background-color: white;
      color: #333;
      margin: 0;
      padding: 5px 0;
      z-index: 9999;
  }

  #full_screen_emp_name {
      font-size: 1rem;
  }

  #full_screen_date {
      font-size: 1rem;
      border-bottom: 2px solid #eee;
      margin-bottom: 10px;
  }

  /* Specific Fullscreen behavior */
  #master_fullscreen_container:fullscreen #full_screen_emp_name {
      display: block !important;
      position: sticky;
      top: 0; /* Sits at the very top */
  }

  #master_fullscreen_container:fullscreen #full_screen_date {
      display: block !important;
      position: sticky;
      top: 45px; /* Adjust this value based on the height of the name label */
  }
  /* Classic Focus Style */
  #commission_table_main tbody tr.classic-focus {
    background-color: #a8a8a84f !important;
    /* Very light blue tint */
    outline: 2px solid #fffefe00;
    /* Classic blue focus border */
    outline-offset: -2px;
    /* Keeps border inside the row */
    position: relative;
    z-index: 1;
    /* Ensures border shows over other cells */
  }

  /* Optional: remove default hover if it clashes */
  #commission_table_main tbody tr:hover {
    background-color: #f8f9fa;
  }

  /* The highlight color */
  .table-row-focus {
    background-color: rgba(0, 207, 232, 0.15) !important;

    outline: 2px solid #828687;
    transition: background-color 0.2s ease;
  }

  /* Optional: change cursor to pointer to show it's clickable */
  #commission_table_main tbody tr {
    cursor: pointer;
  }

  .ticket-group-row {
      cursor: pointer !important;
  }

  /* Target the row specifically when focused */
  .ticket-group-row:focus {
      outline: 2px solid #a8a8a84f !important; /* Add blue outline for better visibility */
      background-color: #a8a8a84f !important; /* Light blue background */
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.3) !important; /* Subtle shadow */
  }

  /* DataTables often applies backgrounds to cells (td), not just rows.
    This ensures the color fills the whole row. */
  .ticket-group-row:focus td {
      background-color: #a8a8a84f !important;
  }

  /* Ensure table-light doesn't override our focus styles */
  .ticket-group-row:focus.table-light {
      background-color: #a8a8a84f !important;
  }

  .modal-shake {
    animation: shake 0.4s;
  }

  .merged-date-toggle {
      display: grid;
      grid-template-columns: auto 1fr auto;
      align-items: center;
      width: 100%;
      cursor: pointer;
      gap: 8px;
  }

  .merged-date-left {
      display: inline-flex;
      align-items: center;
      white-space: nowrap;
  }

  .merged-date-summary {
      justify-self: center;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 6px;
  }

  .merged-date-right {
      display: inline-flex;
      align-items: center;
      justify-content: flex-end;
  }

  @keyframes shake {
    0% {
      transform: translateX(0);
    }

    25% {
      transform: translateX(-8px);
    }

    50% {
      transform: translateX(8px);
    }

    75% {
      transform: translateX(-8px);
    }

    100% {
      transform: translateX(0);
    }
  }

  .highlighted-text {
    background-color: #ffc107;
    color: #000;
    font-weight: bold;
    padding: 0 2px;
    border-radius: 2px;
  }


  .readonly-style+.select2 .select2-selection {
    background-color: #e9ecef !important;
    /* cursor: not-allowed !important; */
    opacity: 0.85;
  }

  .modal.right-slide .modal-dialog {
    position: fixed;
    right: 1px;
    top: 20px;
    margin: auto;
    width: 100%;
    max-width: 900px;
    min-width: 200px;
    /* Adjust as needed */
    transform: translateX(100%);
    transition: transform 0.3s ease-out;
  }

  .modal.right-slide.show .modal-dialog {
    transform: translateX(0);
  }

  #addServiceCommission.right-slide {
    padding-right: 0 !important;
    padding-left: 0 !important;
  }

  #addServiceCommission.right-slide .modal-dialog,
  #addServiceCommission.modal.right-slide .modal-dialog,
  #addServiceCommission.right-slide.modal.show .modal-dialog {
    top: var(--commission-overlay-top, 0) !important;
    right: var(--commission-overlay-right, 0) !important;
    left: auto !important;
    margin: 0 0 0 auto !important;
    width: var(--commission-overlay-width, min(1140px, 100vw)) !important;
    max-width: var(--commission-overlay-width, min(1140px, 100vw)) !important;
    height: var(--commission-overlay-height, 100dvh) !important;
    min-height: var(--commission-overlay-height, 100dvh) !important;
    max-height: var(--commission-overlay-height, 100dvh) !important;
  }

  #addServiceCommission.right-slide #commision_register,
  #addServiceCommission.right-slide .modal-content {
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    min-width: 100% !important;
    height: 100%;
    min-height: var(--commission-overlay-height, 100dvh);
    max-height: var(--commission-overlay-height, 100dvh);
  }

  #addServiceCommission.right-slide #commision_register {
    flex: 1 1 auto;
  }

  #addServiceCommission.right-slide .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
  }

  #addServiceCommission.right-slide .modal-footer {
    margin-top: auto;
    flex: 0 0 auto;
  }

  #amendServiceCommission.right-slide {
    padding-right: 0 !important;
    padding-left: 0 !important;
  }

  #amendServiceCommission.right-slide .modal-dialog,
  #amendServiceCommission.modal.right-slide .modal-dialog,
  #amendServiceCommission.right-slide.modal.show .modal-dialog {
    top: var(--commission-overlay-top, 0) !important;
    right: var(--commission-overlay-right, 0) !important;
    left: auto !important;
    margin: 0 0 0 auto !important;
    width: var(--commission-overlay-width, min(1100px, 100vw)) !important;
    max-width: var(--commission-overlay-width, min(1100px, 100vw)) !important;
    height: var(--commission-overlay-height, 100dvh) !important;
    min-height: var(--commission-overlay-height, 100dvh) !important;
    max-height: var(--commission-overlay-height, 100dvh) !important;
  }

  #amendServiceCommission.right-slide #commision_amend,
  #amendServiceCommission.right-slide .modal-content {
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    min-width: 100% !important;
    height: 100%;
    min-height: var(--commission-overlay-height, 100dvh);
    max-height: var(--commission-overlay-height, 100dvh);
  }

  #amendServiceCommission.right-slide #commision_amend {
    flex: 1 1 auto;
  }

  #amendServiceCommission.right-slide .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
  }

  #amendServiceCommission.right-slide .modal-footer {
    margin-top: auto;
    flex: 0 0 auto;
    position: sticky;
    bottom: 0;
    z-index: 3;
    background: #fff;
    border-top: 1px solid #dee2e6;
  }

  #addServiceCommission:not(.right-slide) .modal-dialog {
    position: relative;
    inset: auto;
    left: auto !important;
    right: auto !important;
    top: auto !important;
    margin: 1.75rem auto !important;
    display: block;
    width: calc(100% - 2rem);
    max-width: 1140px;
    transform: none !important;
  }

  #addServiceCommission:not(.right-slide) #commision_register {
    width: 100%;
    margin: 0 auto;
  }

  #amendServiceCommission:not(.right-slide) .modal-dialog {
    position: relative;
    inset: auto;
    left: auto !important;
    right: auto !important;
    top: auto !important;
    margin: 1.75rem auto !important;
    width: calc(100% - 2rem);
    max-width: 1100px;
    transform: none !important;
  }

  @media (max-width: 767.98px) {
    #addServiceCommission {
      padding-right: 0 !important;
      padding-left: 0 !important;
    }

    #addServiceCommission .modal-dialog,
    #addServiceCommission.right-slide .modal-dialog,
    #addServiceCommission.modal.right-slide .modal-dialog,
    #addServiceCommission.modal.show .modal-dialog {
      position: fixed !important;
      inset: 0 !important;
      top: 0 !important;
      right: 0 !important;
      left: 0 !important;
      margin: 0 !important;
      width: 100vw !important;
      min-width: 100vw !important;
      max-width: 100vw !important;
      height: 100dvh !important;
      min-height: 100dvh !important;
      max-height: 100dvh !important;
      transform: none !important;
    }

    #addServiceCommission.right-slide .modal-dialog,
    #addServiceCommission.modal.right-slide .modal-dialog,
    #addServiceCommission.right-slide.modal.show .modal-dialog {
      inset: auto !important;
      top: var(--commission-overlay-top, 0) !important;
      right: var(--commission-overlay-right, 0) !important;
      left: auto !important;
      margin: 0 0 0 auto !important;
      width: var(--commission-overlay-width, 100vw) !important;
      min-width: var(--commission-overlay-width, 100vw) !important;
      max-width: var(--commission-overlay-width, 100vw) !important;
      height: var(--commission-overlay-height, 100dvh) !important;
      min-height: var(--commission-overlay-height, 100dvh) !important;
      max-height: var(--commission-overlay-height, 100dvh) !important;
    }

    #addServiceCommission .modal-dialog-scrollable {
      height: 100dvh !important;
      max-height: 100dvh !important;
    }

  #addServiceCommission #commision_register {
      display: flex !important;
      flex-direction: column !important;
      width: 100% !important;
      min-width: 100% !important;
      height: 100% !important;
      min-height: 100dvh !important;
      max-height: 100dvh !important;
      margin: 0 !important;
    }

    #addServiceCommission .modal-content {
      display: flex !important;
      flex-direction: column !important;
      width: 100% !important;
      min-width: 100% !important;
      height: 100dvh !important;
      min-height: 100dvh !important;
      max-height: 100dvh !important;
      border: 0 !important;
      border-radius: 0 !important;
    }

    #addServiceCommission .modal-header {
      position: relative;
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      padding-top: 0.85rem;
      padding-right: 3.25rem;
      padding-bottom: 0.75rem;
      column-gap: 0.5rem;
    }

    #addServiceCommission #add_service_modal_title {
      flex: 1 1 auto;
      width: auto;
      min-width: 0;
      max-width: calc(100% - 9.5rem);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      line-height: 1.2;
      padding-right: 0.5rem;
      margin-bottom: 0;
    }

    #addServiceCommission #header_row {
      flex: 0 0 auto !important;
      width: auto !important;
      max-width: 7.5rem;
      min-width: 0;
      margin: 0;
      margin-left: auto;
      padding-right: 0.5rem;
    }

    #addServiceCommission #header_row > .row {
      width: auto !important;
      max-width: 100%;
      min-width: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      row-gap: 0.1rem;
    }

    #addServiceCommission #info_add_service_main,
    #addServiceCommission #statusdisplay_add {
      width: auto;
      max-width: 100%;
      text-align: right !important;
      margin-top: 0;
    
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      line-height: 1.15;
    }

    #addServiceCommission #info_add_service_main {
      display: inline-block;
      min-width: 0;
    }

    #addServiceCommission #statusdisplay {
      width: auto;
      max-width: 100%;
      text-align: right !important;
      margin-bottom: 0;
      padding-right: 1.5rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    #addServiceCommission #service_tiket_edit,
    #addServiceCommission #service_tiket_status_edit,
    #addServiceCommission #service_tiket_separator {
      white-space: nowrap;
    }

    #addServiceCommission .modal-header .close {
      position: absolute;
      top: 0.55rem;
      right: 0.75rem;
      margin: 0 !important;
      padding: 0.2rem 0.45rem !important;
      line-height: 1;
      z-index: 2;
      opacity: 1;
    }

  #addServiceCommission .modal-body {
      flex: 1 1 auto;
      min-height: 0;
      overflow-y: auto;
      overflow-x: hidden;
  }

  #addServiceCommission .modal-footer {
      margin-top: auto;
      flex: 0 0 auto;
  }

    #amendServiceCommission {
      padding-right: 0 !important;
      padding-left: 0 !important;
    }

    #amendServiceCommission .modal-dialog,
    #amendServiceCommission.right-slide .modal-dialog,
    #amendServiceCommission.modal.right-slide .modal-dialog,
    #amendServiceCommission.modal.show .modal-dialog {
      position: fixed !important;
      inset: 0 !important;
      top: 0 !important;
      right: 0 !important;
      left: 0 !important;
      margin: 0 !important;
      width: 100vw !important;
      min-width: 100vw !important;
      max-width: 100vw !important;
      height: 100dvh !important;
      min-height: 100dvh !important;
      max-height: 100dvh !important;
      transform: none !important;
    }

    #amendServiceCommission #commision_amend,
    #amendServiceCommission .modal-content {
      display: flex !important;
      flex-direction: column !important;
      width: 100% !important;
      min-width: 100% !important;
      height: 100dvh !important;
      min-height: 100dvh !important;
      max-height: 100dvh !important;
    }

    #amendServiceCommission #commision_amend {
      flex: 1 1 auto;
      margin: 0 !important;
    }

    #amendServiceCommission .modal-content {
      border: 0 !important;
      border-radius: 0 !important;
    }

    #amendServiceCommission .modal-header {
      position: relative;
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      padding-right: 3.25rem;
    }

    #amendServiceCommission .modal-header .close {
      position: absolute;
      top: 0.75rem;
      right: 1rem;
      margin: 0 !important;
      padding: 0.25rem 0.5rem !important;
      z-index: 2;
      opacity: 1;
    }

    #amendServiceCommission .modal-body {
      flex: 1 1 auto;
      min-height: 0;
      overflow-y: auto;
      overflow-x: hidden;
    }

    #amendServiceCommission .modal-footer {
      margin-top: auto;
      flex: 0 0 auto;
      position: sticky;
      bottom: 0;
      z-index: 3;
      background: #fff;
      border-top: 1px solid #dee2e6;
    }
  }

  @media (min-width: 768px) {
    #addServiceCommission #info_add_service_main {
      margin-right: .5rem !important;
    }
  }

  @media (max-width: 767.98px) {
    #addServiceCommission #employee_commission_table th {
      font-size: 0.9rem;
    }
  }

  #addServiceCommission #employee_commission_table {
    table-layout: fixed;
    width: 100%;
  }

  #addServiceCommission #employee_commission_table th,
  #addServiceCommission #employee_commission_table td {
    vertical-align: middle;
  }

  #addServiceCommission #employee_commission_table .form-control,
  #addServiceCommission #employee_commission_table .form-select,
  #addServiceCommission #employee_commission_table .select2-container {
    width: 100% !important;
  }

  #addServiceCommission #employee_commission_table th {
    white-space: nowrap;
    word-break: normal;
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.2;
    vertical-align: middle;
    padding: 0.55rem 0.5rem !important;
    text-transform: none;
  }

  .custom-tootip-add-commistion {
    position: absolute;
    background: #1a1a1a;
    color: #fff;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 10px;
    white-space: nowrap;
    z-index: 999999;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    pointer-events: none;
  }

  /* The Hook / Arrow */
  .tooltip-hook {
    position: absolute;
    top: -6px; /* Moves it to the top edge */
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 6px solid transparent;
    border-right: 6px solid transparent;
    border-bottom: 6px solid #1a1a1a; /* Matches tooltip background */
  }
  #flat_container,
  #range_container {
    transition: all 0.3s ease-in-out;
  }

  .stretching {
    transition: all 0.3s ease-in-out;
  }

  .zoomable {
    transition: transform 0.2s ease;
    transform-origin: top left;
  }

  .info_range_commition i {
    font-size: 1rem;
    /* adjust size */
    line-height: 1;
    /* prevent stretching */
    vertical-align: middle;
    color: #00cfe8;
    /* teal color */
    cursor: pointer;
  }

  /* Make the icon bigger and colored */
  .info_range_commition i {
    font-size: 1rem;
    /* increase size */
    color: #00cfe8;
    /* change color */
    cursor: pointer;
    /* pointer cursor */
    transition: transform 0.2s;
  }

  /* Optional hover effect */
  .info_range_commition i:hover {
    transform: scale(1.2);
    /* slight zoom on hover */
    color: #009bbf;
    /* slightly darker on hover */
  }

  /* Compact Calendar Styles */
  #eth-label {
    font-size: 0.95rem;
    font-weight: 600;
    text-align: center;
    margin-bottom: 4px;
    font-family: 'Segoe UI', sans-serif;
  }

  .eth-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    font-weight: 500;
    margin-bottom: 2px;
    font-size: 0.7rem;
    color: #555;
    text-align: center;
  }

  #eth-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
    padding: 4px;
    background: #f8f9fa;
    border-radius: 8px;
  }

  .eth-day {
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
    position: relative;
    background: #fff;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    transition: 0.12s;
  }

  .eth-day:hover:not(.empty) {
    background: #007bff;
    color: #fff;
  }

  .eth-day-main {
    font-weight: 600;
    font-size: 1rem;
  }

  .greg-day-small {
    font-size: 0.65rem;
    color: #555;
    margin-top: 2px;
  }

  .is-today {
    background: #ffe7d6;
    border: 1px solid #ff6b35;
    color: #ff3e00;
    font-weight: bold;
  }

  .is-selected {
    background: #007bff;
    color: #fff;
    font-weight: bold;
  }

  .eth-day.empty {
    background: transparent;
    cursor: default;
    box-shadow: none;
  }

  /* Container positioning */
  .eth-datepicker-container {
    position: relative;
    width: 100%;
    max-width: 300px;
    font-family: 'Segoe UI', sans-serif;
  }

  .eth-calendar-popup {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 8px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    width: 280px;
    z-index: 1000;
    padding: 15px;
  }

  /* Header & Nav */
  .eth-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
  }

  .eth-header b {
    font-size: 1.05rem;
    color: #2c3e50;
  }

  .eth-nav-btn {
    border: none;
    background: #f8f9fa;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s;
  }

  .eth-nav-btn:hover {
    background: #e9ecef;
  }

  .empty {
    cursor: default;
  }

  .eth-datepicker-wrapper {
    width: 100%;
    max-width: 300px;
  }

  /* The Floating Picker Card */
  .eth-calendar-popup {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 5px;
    background: #ffffff;
    border: 1px solid #e0e0e0;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    border-radius: 12px;
    padding: 12px;
    width: 340px;
    /* wider */
    z-index: 10050;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow: visible;
  }

  /* Selected small display inside picker */
  #picker-selected {
    padding: 6px 8px;
    border-radius: 8px;
    background: #f8f9fa;
  }

  #picker-greg-selected {
    color: #6c757d;
  }

  /* Header: Month & Navigation */
  .eth-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
  }

  .eth-header b {
    font-size: 1.1rem;
    color: #333;
  }

  .eth-header button {
    background: #f0f2f5;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    cursor: pointer;
    transition: 0.2s;
  }

  .eth-header button:hover {
    background: #e4e6e9;
  }

  /* Days of the Week Header */
  .eth-footer {
    margin-top: 12px;
    border-top: 1px solid #eee;
    padding-top: 8px;
    text-align: center;
  }

  .eth-footer button {
    background: none;
    border: none;
    color: #007bff;
    font-size: 0.85rem;
    cursor: pointer;
    font-weight: 600;
  }

  .highlight-column {
    background-color: rgba(255, 235, 59, 0.2) !important;
    /* Light yellow tint */
    border-left: 2px solid #fbc02d !important;
    border-right: 2px solid #fbc02d !important;
  }

  /* Fix Table Layout to respect widths */
  .custom-table {
    width: 100% !important;
    table-layout: fixed;
    /* Crucial for alignment */
    border-collapse: collapse;
  }

  .custom-table th,
  .custom-table td {
    overflow: hidden;
    text-overflow: ellipsis;
    /* Adds ... for long text */
    white-space: nowrap;
    /* Prevents wrapping from breaking height */
    word-wrap: break-word;
    font-size: 13px;
    padding: 8px !important;
  }

  /* Fullscreen Background Styling */
  #master_fullscreen_container:fullscreen,
  #flat_container:fullscreen,
  #range_container:fullscreen {
    background-color: #f8f9fa !important;
    padding: 20px !important;
    overflow-y: auto;
  }

  /* Hide some info in master fullscreen if needed */
  #master_fullscreen_container:fullscreen .header-info-row {
    margin-bottom: 20px;
  }

  /* Ensures the container looks good when full screen */
  #flat_container:fullscreen,
  #range_container:fullscreen {
    background-color: white;
    padding: 20px;
    overflow-y: auto;
    width: 100vw;
    height: 100vh;
  }

  /* Specifically for Safari/Chrome prefixes */
  #flat_container:-webkit-full-screen,
  #range_container:-webkit-full-screen {
    background-color: white;
    padding: 20px;
  }

  /* Fullscreen the whole commission modal content so footer actions remain visible */
  #commmision_info_modal .modal-content:fullscreen {
    width: 100vw;
    height: 100vh;
    max-width: none;
    margin: 0;
    border-radius: 0;
    display: flex;
    flex-direction: column;
    background: #f8f9fa;
  }

  #commmision_info_modal .modal-content:fullscreen .modal-body {
    flex: 1 1 auto;
    overflow-y: auto;
  }

  #commmision_info_modal .modal-content:fullscreen .modal-footer {
    position: sticky;
    bottom: 0;
    z-index: 6;
    background: #fff;
    border-top: 1px solid #dee2e6;
  }

  #commmision_info_modal .modal-content:-webkit-full-screen {
    width: 100vw;
    height: 100vh;
    max-width: none;
    margin: 0;
    border-radius: 0;
    display: flex;
    flex-direction: column;
    background: #f8f9fa;
  }

  #commmision_info_modal .modal-content:-webkit-full-screen .modal-body {
    flex: 1 1 auto;
    overflow-y: auto;
  }

  #commmision_info_modal .modal-content:-webkit-full-screen .modal-footer {
    position: sticky;
    bottom: 0;
    z-index: 6;
    background: #fff;
    border-top: 1px solid #dee2e6;
  }

  /* Optional: Make the icon change color on hover */
  .fa-expand-alt:hover {
    color: #007bff;
  }

  /* Highlight for the injected Ticket Header row */
  .highlight-data-group {
    background-color: #fff3cd !important;
    /* Yellow highlight */
    border-left: 5px solid #ffc107 !important;
    /* Gold side bar */
  }

  .highlight-data-group strong,
  .highlight-data-group span {
    color: #856404 !important;
    /* Darker text for visibility */
  }

  /* Ensure the child rows (the actual data) also look selected if needed */
  .highlight-data-group+tr {
    border-top: 2px solid #ffc107;
  }

  .highlight-target-row {
    background-color: #d1ecf1 !important;
    /* Light blue info color */
    border-left: 5px solid #0c5460 !important;
    /* Dark blue accent stripe */
    font-weight: bold;
  }

  .swal2-radio label {
    white-space: nowrap;
  }

  /* Highlights data rows when their group is selected */
  .selected-highlight {
    background-color: rgba(0, 123, 255, 0.1) !important;
    /* Light blue */
  }

  /* Ensure group headers stay clean */
  .no-hover:hover {
    background-color: inherit !important;
  }

  /* Keep tbody at a fixed height */
  .dataTables_scrollBody {
    min-height: 400px !important;
  }

  /* Align group checkboxes */
  .date-select,
  .    "Cannot perform bulk actions on mixed statuses. Please select tickets with the same status (e.g., all Pending or all Draft)." un select  the tikete occured when this happen,
  .row-select {
    cursor: pointer;
    vertical-align: middle;
  }

  /* Prevent text wrapping in flat/range commission tables */
  #flat_commison th,
  #flat_commison td,
  #range_commison th,
  #range_commison td,
  #merged_commison th,
  #merged_commison td {
    white-space: nowrap;
  }

  #merged_view .fset {
    position: relative;
  }

  #merged_view .merged-commission-legend {
    position: sticky;
    top: 0;
    z-index: 20;
    width: 100%;
    margin-bottom: 0;
    background: var(--bs-body-bg, #fff);
    border-bottom: 1px solid rgba(67, 89, 113, 0.16);
  }

  #merged_view #merged_table_wrap {
    position: relative;
    z-index: 1;
  }

  #commission_table_main th,
  #commission_table_main td {
    padding: 2px 4px;
    /* reduce padding */
    white-space: nowrap;
    /* prevent text from wrapping */
    text-align: center;
    /* optional: center text */
    font-size: 12px;
    /* smaller font to fit */
  }

  #commission_table_main th:first-child,
  #commission_table_main td:first-child {
    text-align: left;
    /* optional: # column left aligned */
  }

  #commission_table_main th:nth-child(2),
  #commission_table_main td:nth-child(2) {
    text-align: left;
    /* Employee name left aligned */
  }

  #commissionTableContainer,
  #commissionTableContainer .commission-table-shell,
  #commissionTableContainer .dataTables_wrapper,
  #commissionTableContainer .dataTables_scroll,
  #commissionTableContainer .dataTables_scrollHead,
  #commissionTableContainer .dataTables_scrollBody,
  #commissionTableContainer .dataTables_scrollFoot {
    margin-left: 0 !important;
    margin-right: 0 !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    box-sizing: border-box !important;
  }

  #commissionTableContainer {
    width: 100% !important;
    overflow-x: hidden !important;
  }

  #commissionTableContainer .commission-table-shell,
  #commissionTableContainer .dataTables_wrapper {
    width: 100% !important;
  }

  #commissionTableContainer .commission-table-shell {
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch;
  }

  #commissionTableContainer .dataTables_wrapper {
    overflow-x: visible !important;
    overflow-y: visible !important;
  }

  #commissionTableContainer .dataTables_scrollBody {
    overflow-x: auto !important;
  }

  #commission_table_main {
    width: max-content !important;
    min-width: 100% !important;
  }

  .dataTables_processing {
    display: none !important;
  }

  /* Center the processing indicator */
  .dataTables_processing {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1000;
    /* Ensure it appears above other elements */
    background-color: rgba(255, 255, 255, 0.8);
    /* Optional: Add background */
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: bold;
  }

  .dataTables_wrapper {
    overflow-x: auto;
  }

  .preserve-case th {
    text-transform: none !important;
  }

  .dataTables_wrapper .dataTables_filter {
    display: none;
    /* Hide default DataTable search */
  }

  .custom-col {
  padding: 0 2px;
    }

    /* Floating View Switcher */
  #floating_view_switcher {
      position: fixed;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      z-index: 1050;
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid #dee2e6;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      padding: 4px;
  }

  #floating_view_switcher .btn {
      padding: 8px;
      border-radius: 6px !important;
      margin-bottom: 2px;
  }

  #floating_view_switcher .btn.active {
      background-color: #007bff;
      border-color: #007bff;
  }

  @media (max-width: 767.98px) {
      #floating_view_switcher {
          top: 13rem !important;
          right: 0.5rem !important;
          transform: none !important;
      }
  }

  /* Tab Interface */
  .nav-pills .nav-link {
      border-radius: 0.375rem;
      transition: all 0.2s ease;
      padding: 10px 20px;
  }

  .nav-pills .nav-link.active {
      background-color: #007bff;
      color: white;
  }

  .nav-pills .nav-link:hover:not(.active) {
      background-color: #f8f9fa;
  }

  /* Tab Pane Styling */
  .tab-pane {
      padding: 15px 0;
  }

  /* Smooth content transition */
  .fset {
      transition: all 0.3s ease-in-out;
  }
  /* Commission Information Modal */
  #commmision_info_modal #commmission_infoLabel,
  #commmision_info_modal #rangeStatusLabel,
  #commmision_info_modal #commision_info_status,
  #commmision_info_modal #commision_title_right{

      font-size:16px !important;

      font-weight:700 !important;

      line-height:1.2 !important;

      vertical-align:middle !important;

  }
  /* Add Commission Modal */
  #addServiceCommission #add_service_modal_title,
  #addServiceCommission #statusdisplay,
  #addServiceCommission #statusdisplay_add,
  #addServiceCommission #service_tiket_edit,
  #addServiceCommission #service_tiket_status_edit,
  #addServiceCommission #service_tiket_separator{

      font-size:16px !important;

      font-weight:700 !important;

      line-height:1.2 !important;

      vertical-align:middle !important;

  }

  /* Action Log / Ticket History Modal */
  #action-log-universal-modal #action-log-title,
  #action-log-universal-modal #action-log-status-lbl{

      font-size:16px !important;

      font-weight:700 !important;

      line-height:1.2 !important;

      vertical-align:middle !important;

  } 

  /* range_infoModal */
  #range_info #range_infoLabel,
  #range_info #rangeStatusLabel,
  #range_info #range_info_status,
  #range_info #range_title_right {
      font-size: 16px !important;
      font-weight: 700 !important;
      line-height: 1.2 !important;
  }

  /* Amend Commission Modal */
  #amendServiceCommission #add_service_modal_title,
  #amendServiceCommission #statusdisplay,
  #amendServiceCommission #statusdisplay_add{

      font-size:16px !important;

      font-weight:700 !important;

      line-height:1.2 !important;

      vertical-align:middle !important;

  }  
</style>
@endsection
@section('content')
@can('Commission-View')
	<div class="modal fade" id="commmision_info_modal" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="commmission_infoLabel">Commission Information</h5>
					<div class="d-flex align-items-center">
						<div id="rangeStatusLabel">
							<span id="commision_info_status" class="text-secondary font-weight-bold"></span>
							<strong hidden>Title:</strong> <span hidden id="commision_title_right"
								class="text-secondary font-weight-bold"></span><br>

						</div>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
				</div>
				<div class="modal-body">
					<div class="card row ml-0 mr-0 mt-0 rounded-lg shadow-sm">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<div
								class="card-header d-flex justify-content-between align-items-center border-bottom pb-50 mb-1 cursor-pointer"
								id="commission_basic_info_header">
								<h5 class="font-weight-bolder appointmentinfoheader mb-0">
									<i class="fa-regular fa-circle-info"></i> Basic information
								</h5>
								<small style="font-weight: bold; font-size: 1.1em;" id="emp_name_basic_information"></small>

								<b id="commisionInfoDetailsAccordionToggle" class="cursor-pointer" data-toggle="collapse"
									data-target="#bi_commision_info" aria-expanded="true" aria-controls="commisionInfoDetailsAccordionToggle">
									COLLAPSE <i class="fas text-secondary toggle-icon fa-minus-circle"></i>
								</b>
							</div>
						</div>
						<div class="row show collapse ml-0 mr-0 mt-0" id="bi_commision_info">

							<div class="col-xl-3 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
								<table style="width:100%;">
									<tr>
										<td>Employe Name:</td>
										<td>
											<span id="commision_name_parent" class="text-secondary" style="font-weight: bold;"></span>
										</td>
									</tr>
                 <tr>
										<td>Employe Id:</td>
										<td>
											<span id="commision_id_parent" class="text-secondary" style="font-weight: bold;"></span>
										</td>
                 </tr>

										<td>Date :</td>
										<td>
											<span id="commision_date_info" class="text-secondary" style="font-weight: bold;"></span>
										</td>
									</tr>

									<tr>
										<td>Remark :</td>
										<td>
											<span id="commision_remark_info" class="text-secondary" style="font-weight: bold;"></span>
										</td>
									</tr>

								</table>

							</div>

              <div class="col-xl-9 col-lg-6 col-md-12 col-sm-12 col-12 mb-1">
                <div class="text-center font-weight-bold" id="mont_total_basic_information" style="font-size: 1.1em;">
                  Month Total
                </div>

                <div class="row">
              <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-1" style="text-align: right;">
                <table style="width: 100%; font-size: 12px;" class="rtable infoRecDiv" id="flat_pricing_tbl">
                  <tbody>
                    <tr>
                      <th colspan="2">Flat</th>
                    </tr>
                    <tr>
                      <td style="text-align: right;width:55%;">
                        <label id="flat_info_subtotal_lbl" class="info_lbl">Sub Total</label>
                      </td>
                      <td style="text-align: center;width:45%;">
                        <label id="flat_subtotal_serviceLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr class="vatpropinfo">
                      <td style="text-align: right;">
                        <label class="info_lbl" id="flat_info_tax_lbl">Tax (15%)</label>
                      </td>
                      <td style="text-align: center;">
                        <label id="flat_totalPriceAfterVat_serviceLbl" class="formattedNum info_lbl"
                          style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr class="vatpropinfo">
                      <td style="text-align: right;">
                        <label class="info_lbl">Grand Total</label>
                      </td>
                      <td style="text-align: center;">
                        <label id="flat_infograndtotalLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr>
                      <td style="text-align: right;">
                        <label class="info_lbl"> <label id="flat_sub_toptal_repica_lbl" class="info_lbl"
                            style="font-weight: bold;"></label> *(<label id="flat_infonumberofItemsLbl" class="info_lbl"
                            style="font-weight: bold;"></label>
                            <i class="fa-solid fa-circle-info info-icon-global-commition"
                              data-tooltip-text="Select Service"
                              data-tooltip-offset-x="-60"></i> /100) AVG Commision</label>
                      </td>
                      <td style="text-align: center;">
                        <label id="flat_commion_calc_Lbl" class="info_lbl" style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr>
                      <td style="text-align: right;">
                        <label class="info_lbl"> <label id="flat_sub_toptal_repica_cs_lbl" class="info_lbl"
                            style="font-weight: bold;"></label> *(<label id="flat_infonumberofItems_cs_Lbl" class="info_lbl"
                            style="font-weight: bold;"></label>/100)</label>

                        <label class="info_lbl">Custom Commision </label>
                      </td>
                      <td style="text-align: center;">
                        <label for="" id="flat_infoCommisonLbl" style="font-weight: bold;"></label>
                        {{-- <input type="text" class="form-control" id="flat_commion_custom_input"  style=" display: none;" > --}}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-1" style="text-align: right;">
                <table style="width: 100%; font-size: 12px;" class="rtable infoRecDiv" id="range_pricing_tbl">
                  <tbody>
                    <tr>
                      <th colspan="2">Range</th>
                    </tr>
                    <tr>
                      <td style="text-align: right;width:55%;">
                        <label id="range_info_subtotal_lbl" class="info_lbl">Sub Total</label>
                      </td>
                      <td style="text-align: center;width:45%;">
                        <label id="range_subtotal_serviceLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr class="vatpropinfo">
                      <td style="text-align: right;">
                        <label class="info_lbl" id="range_info_tax_lbl">Tax (15%)</label>
                      </td>
                      <td style="text-align: center;">
                        <label id="range_totalPriceAfterVat_serviceLbl" class="formattedNum info_lbl"
                          style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr class="vatpropinfo">
                      <td style="text-align: right;">
                        <label class="info_lbl">Grand Total</label>
                      </td>
                      <td style="text-align: center;">
                        <label id="range_infograndtotalLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                      </td>
                    </tr>
                    <tr>
                      <td style="text-align: right;">
                        <label class="info_lbl"><label id="range_sub_toptal_repica_lbl" class="info_lbl"
                            style="font-weight: bold;"></label></label>*( <label id="range_commion_calc_Lbl" class="info_lbl"
                          style="font-weight: bold;"></label>/100)AVG Commision</label>
                      </td>
                      <td style="text-align: center;">
                        <label id="range_infonumberofItemsLbl" class="info_lbl" style="font-weight: bold;"></label>
                        {{-- <a class="info_range_commition" id="info_range_commition" onclick="range_info()">
                          <i class="fa-solid fa-circle-info"></i>
                        </a> --}}
                        <a class="text-info" id="info_range_commition" onclick="range_info()" style="cursor:pointer; font-size: 1.2rem;">
                                            <i class="fa-regular fa-circle-info"></i>
                        </a>

                      </td>
                    </tr>
                    <tr>
                      <td style="text-align: right;">
                        <label class="info_lbl"><label id="range_sub_toptal_repica_cs_lbl" class="info_lbl"
                            style="font-weight: bold;"></label></label>*( <label id="range_infonumberofItems_cs_Lbl"
                          class="info_lbl" style="font-weight: bold;"></label>/100) Custom Commision</lable>

                      </td>
                      <td style="text-align: center;">
                        <label for="" id="range_infoCommisonLbl" style="font-weight: bold;"></label>
                        {{-- <input type="text" class="form-control" id="range_infoCommisonInput" style=" display: none;" > --}}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-1" style="text-align: right;">
                <table style="width: 100%; font-size: 12px;" class="rtable infoRecDiv" id="total_pricing_tbl">
                  <tbody>
                    <tr>
                      <th colspan="2">Total (Flat + Range)</th>
                    </tr>

                    <tr>
                      <td style="text-align:right;width:55%;">
                        <label class="info_lbl">Sub Total</label>
                      </td>
                      <td style="text-align:center;">
                        <label id="total_subtotalLbl" style="font-weight:bold;"></label>
                      </td>
                    </tr>

                    <tr>
                      <td style="text-align:right;">
                        <label class="info_lbl">Tax (15%)</label>
                      </td>
                      <td style="text-align:center;">
                        <label id="total_taxLbl" style="font-weight:bold;"></label>
                      </td>
                    </tr>

                    <tr>
                      <td style="text-align:right;">
                        <label class="info_lbl">Grand Total</label>
                      </td>
                      <td style="text-align:center;">
                        <label id="total_grandtotalLbl" style="font-weight:bold;"></label>
                      </td>
                    </tr>

                    <tr>
                      <td style="text-align:right;">
                        <label class="info_lbl">AVG Commission</label>
                      </td>
                      <td style="text-align:center;">
                        <label id="total_avg_commissionLbl" style="font-weight:bold;"></label>
                      </td>
                    </tr>

                    <tr>
                      <td style="text-align:right;">
                        <label class="info_lbl">Custom Commission</label>
                      </td>
                      <td style="text-align:center;">
                        <label id="total_custom_commissionLbl" style="font-weight:bold;"></label>
                      </td>
                    </tr>

                  </tbody>
                </table>
                <div class="row header-info-row d-flex justify-content-end flex-wrap ml-0 mr-0 mt-1 gap-2">
                  <div id="commissionInfoActionsDropdownGroup" class="btn-group dropup mr-1">
                    <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect"
                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
                    </button>
                    <ul class="dropdown-menu">
                      <li>
                        <a href="javascript:void(0)" id="amend_log_history" class="dropdown-item amend_log_history" title="View user log">
                          <i class="fa-solid fa-eye"></i> View User Log
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      @can('Commission-Amend')
                      <li>
                        <a href="javascript:void(0)" id="amendCommissionBtn" class="dropdown-item amend_commison"
                          data-bs-toggle="tooltip" data-bs-placement="left" title="Amend commission" style="display: none;">
                          <i class="fa-solid fa-file-pen"></i> Amend Commission
                        </a>
                      </li>
                      @endcan
                      @can('Commission-Approve')
                      <li>
                        <a href="javascript:void(0)" id="approveButton_master" class="dropdown-item approveButton_master"
                          data-action="approve" style="display: none;">
                          <i class="fa-solid fa-circle-check text-success"></i> Approve
                        </a>
                      </li>
                      <li>
                        <a href="javascript:void(0)" id="undoapproveButton_master" class="dropdown-item undoapproveButton_master text-danger"
                          data-action="undo_approve" style="display: none;">
                          <i class="fa-solid fa-rotate-left"></i> Undo Approval
                        </a>
                      </li>
                      @endcan
                      <li hidden>
                        <a href="javascript:void(0)" class="dropdown-item" onclick="toggleFullScreen('master_fullscreen_container')">
                          <i class="fas fa-expand-arrows-alt"></i> Fullscreen View
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
                </div>
              </div>

						</div>
					</div>

					<div id="master_fullscreen_container" class="bg-white fit-content">
            <div class="d-flex justify-content-between align-items-center mb-0 header-info-row">
                <label for="" id="full_screen_emp_name" class="fullscreen-header"></label>
                          <label for="" id="full_screen_date" class="fullscreen-header"></label>
            </div>


						<div class="d-flex justify-content-center mb-2">
							<input type="text" id="commission_global_search" class="form-control form-control-sm text-center"
								style="max-width: 400px;" placeholder="Search Range And Flat...">
                <span id="searchCount" class="ml-2 text-muted"></span>

						</div>

						<!-- Floating View Switcher -->
						<div id="floating_view_switcher" class="position-fixed d-none" style="top: 50%; right: 10px; transform: translateY(-50%); z-index: 1050;">
							<div class="btn-group-vertical" role="group">
								<button id="btn_split_view" class="btn btn-outline-secondary btn-sm waves-effect" title="Split View">
									<i class="fas fa-columns"></i>
								</button>
								<button id="btn_tab_view" class="btn btn-outline-secondary btn-sm" title="Tab View">
									<i class="fas fa-layer-group"></i>
								</button>
								<button id="btn_merged_view" class="btn btn-outline-secondary btn-sm waves-effect active" title="Flat + Range View">
									<i class="fas fa-object-group"></i>
								</button>
							</div>
						</div>

						<div class="row" id="split_view">

							<!-- Two side-by-side fieldsets -->
							<div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12" id="flat_container">
								<fieldset class="fset">
									<legend class="d-flex align-items-center justify-content-between">
                    <div class="row">
                      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        Flat
                      </div>
                      <div class="col-xl-3 col-lg-4 col-md-3 col-sm-3 col-3 mb-1">
                        <i class="fas fa-search-plus ml-1" style="cursor:pointer;" onclick="zoomIn('flat_container')"
                          title="Zoom In" hidden>
                        </i>
                        <i class="fas fa-search-minus ml-1" style="cursor:pointer;" onclick="zoomOut('flat_container')"
												  title="Zoom Out" hidden>
                        </i>
                        <i class="fas fa-arrows-alt-h stretch-btn mr-1" style="cursor:pointer;" data-toggle="tooltip"
                          title="Expand" onclick="toggleStretch('flat_container', this)">
                        </i>
                        <i class="fas fa-expand-alt" style="cursor:pointer;"
                          onclick="toggleFullScreen('master_fullscreen_container')">
                        </i>
                        <small id="flat_zoom_display" style="margin-left:5px; font-weight:bold;" hidden>100%</small>
                      </div>
                      <div class="col-xl-2 col-2 col-sm-2   col-lg-2 col-md-2 custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-dark border" style="padding: 2px 5px; font-weight: bold;">
                            Qty: <label class="mb-0" id="qty_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-2 col-2 col-sm-2  col-lg-2 col-md-2  custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-dark border" style="padding: 2px 5px; font-weight: bold;">
                            Pr: <label class="mb-0" id="price_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-2  col-2 col-sm-2 col-lg-2 col-md-2  custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-dark border" style="padding: 2px 5px; font-weight: bold;">
                            Cm: <label class="mb-0" id="cm_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-2  col-2 col-sm-2 col-lg-2 col-md-2  custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-dark border" style="padding: 2px 5px; font-weight: bold;">
                              Draft: <label class="mb-0" id="draft_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-3 col-1 col-sm-2 col-lg col-md-1  custom-col mb-1">
                      </div>
                      <div class="col-xl-2 col-3 col-sm-2 col-lg-2 col-md-3  custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-warning border" style="padding: 2px 5px; font-weight: bold;">
                              Pending: <label class="mb-0" id="pending_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-2  col-3 col-sm-2 col-lg-2 col-md-3  custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-primary border" style="padding: 2px 5px; font-weight: bold;">
                              Verified: <label class="mb-0" id="verified_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-2  col-3 col-sm- col-lg-2 col-md-3  custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-success border" style="padding: 2px 5px; font-weight: bold;">
                              Approved: <label class="mb-0" id="approved_flat">0</label>
                          </span>
                        </small>
                      </div>
                      <div class="col-xl-2 col-3 col-sm-2 col-lg-2  col-md-3 custom-col mb-1">
                        <small class="status-tracker d-flex">
                          <span class="badge badge-light text-danger border" style="padding: 2px 5px; font-weight: bold;">
                              Void: <label class="mb-0" id="void_flat">0</label>
                          </span>
                        </small>
                      </div>

                    </div>

										{{-- <small class="status-tracker d-flex" style="gap: 2px; font-size: 0.9rem;">
											<span class="badge badge-light text-dark border" style="padding: 2px 5px; font-weight: bold;">
												Qty: <label class="mb-0" id="qty_flat">0</label>
											</span>

											<span class="badge badge-light text-dark border" style="padding: 2px 5px; font-weight: bold;">
												Pr: <label class="mb-0" id="price_flat">0</label>
											</span>

										</span> --}}


                    <!-- Flat Legend -->

									</legend>

									<div class="table-responsive fit-content-screen table-scrollable zoomable mt-0 p-0">
										<table id="flat_commison" class="table-striped table-bordered preserve-case fit-content-screen" style="width: 100%">
											<thead class="table-light">
												<tr>
													<th style="width:3%">
														<input type="checkbox" id="selectAllFlat">
													</th>
													<th>#</th>
													<th>Date</th>
													<th>Service</th>
													<th>Therapist</th>
													<th>Ticket #</th>
													<th>Unit Price</th>
													<th>Commision %</th>
													<th>Commision Amount</th>

												</tr>
											</thead>
											<tbody>
											</tbody>
										</table>
									</div>

								</fieldset>
							</div>

							<div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12" id="range_container">
								<fieldset class="fset">

									<legend class="d-flex align-items-center justify-content-between ">
                     <div class="row">
                      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        Range
                      </div>

                     <div class="col-xl-4 col-lg-3 col-md-3 col-sm-3 col-3 mb-1">
											<i class="fas fa-search-plus ml-2" style="cursor:pointer;" onclick="zoomIn('range_container')"
												title="Zoom In" hidden></i>
											<i class="fas fa-search-minus ml-1" style="cursor:pointer;" onclick="zoomOut('range_container')"
												title="Zoom Out" hidden></i>
											<small id="range_zoom_display" style="margin-left:5px; font-weight:bold;" hidden>100%</small>
											<i class="fas fa-arrows-alt-h stretch-btn mr-1" style="cursor:pointer;" data-toggle="tooltip"
												title="Expand" onclick="toggleStretch('range_container', this)"></i>
											{{-- <i class="fas fa-expand-alt ml-1" onclick="toggleFullScreen('range_container')"></i> --}}
											<i class="fas fa-expand-alt" onclick="toggleFullScreen('master_fullscreen_container')"></i>

                     </div>

                     <div class="col-xl-2 col-3 col-sm-2   col-lg-2 col-md-2 custom-col mb-1">

                      <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">
                        <span class="badge badge-light text-dark border" style="padding: 5px 10px; font-weight: bold;">
                          Qty: <label class="mb-0" id="qty_range">0</label>
                        </span>
                      </small>
                     </div>
                     <div class="col-xl-2 col-3 col-sm-3  col-lg-2 col-md-2  custom-col mb-1">

                      <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">

                        <span class="badge badge-light text-dark border" style="padding: 5px 10px; font-weight: bold;">
                          Pr: <label class="mb-0" id="price_range">0</label>
                        </span>

                      </small>
                     </div>


                    <!-- Range Legend -->
                    <div class="col-xl-2  col-3 col-sm-3 col-lg-3 col-md-2  custom-col mb-1">

                      <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">
                          <span class="badge badge-light text-dark border" style="padding: 5px 10px; font-weight: bold;">
                              Draft: <label class="mb-0" id="draft_range">0</label>
                          </span>
                      </small>
                    </div>
                    <div class="col-xl-4 col-12 col-sm-1 col-lg-3 col-md-2  custom-col mb-1">
                    </div>
                    <div class="col-xl-2 col-3 col-sm-3 col-lg-2 col-md-3  custom-col mb-1">

                      <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">

                          <span class="badge badge-light text-warning border" style="padding: 5px 10px; font-weight: bold;">
                              Pending: <label class="mb-0" id="pending_range">0</label>
                          </span>
                      </small>
                    </div>
                    <div class="col-xl-2 col-3 col-sm-3 col-lg-2 col-md-3  custom-col mb-1">

                      <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">

                        <span class="badge badge-light text-primary border" style="padding: 5px 10px; font-weight: bold;">
                            Verified: <label class="mb-0" id="verified_range">0</label>
                        </span>
                      </small>
                    </div>
                  <div class="col-xl-2  col-3 col-sm-3 col-lg-2 col-md-3  custom-col mb-1">

                    <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">

                        <span class="badge badge-light text-success border" style="padding: 5px 10px; font-weight: bold;">
                            Approved: <label class="mb-0" id="approved_range">0</label>
                        </span>
                    </small>
                  </div>
                  <div class="col-xl-2 col-3 col-sm-3 col-lg-2  col-md-3 custom-col mb-1">

                    <small class="status-tracker d-flex" style="gap: 12px; font-size: 0.9rem;">

                        <span class="badge badge-light text-danger border" style="padding: 5px 10px; font-weight: bold;">
                            Void: <label class="mb-0" id="void_range">0</label>
                        </span>
                    </small>
                  </div>
                  </div>
									</legend>

									<div class="table-responsive table-scrollable zoomable fit-content-screen mt-0 p-0" id="therapistTable_div">

											<table id="range_commison" class="table-striped table-bordered preserve-case" style="width: 100%">
												<thead class="table-light">
													<tr>
														<th style="width:3%">
															<input type="checkbox" id="selectAllRange">
														</th>
														<th>#</th>
														<th>Date</th>
														<th>Service</th>
														<th>Therapist</th>
														<th>Ticket #</th>
														<th>Unit Price </th>
														<th>Commision %</th>
														<th class="d-none">Commision Amount</th>
													</tr>
												</thead>
												<tbody>
												</tbody>
											</table>



									</div>

								</fieldset>
							</div>

						</div>

						<!-- Tab View -->
						<div id="tab_view" class="d-none">
							<ul class="nav nav-tabs  justify-content-center" id="commissionTabs" role="tablist">
								<li class="nav-item" role="presentation">
									<a class="nav-link active" id="flat-tab" data-toggle="pill" data-target="#flat-tab-pane" type="button" role="tab" aria-controls="flat-tab-pane" aria-selected="true">
										 Flat
									</a>
								</li>
								<li class="nav-item" role="presentation">
									<a class="nav-link" id="range-tab" data-toggle="pill" data-target="#range-tab-pane" type="button" role="tab" aria-controls="#range-tab-pane" aria-selected="false">
										 Range
									</a>
								</li>
							</ul>
							<div class="tab-content" id="commissionTabContent">
								<div class="tab-pane fade show active" id="flat-tab-pane" role="tabpanel" aria-labelledby="flat-tab">
									<!-- Flat content will be moved here -->
								</div>
								<div class="tab-pane fade" id="range-tab-pane" role="tabpanel" aria-labelledby="range-tab">
									<!-- Range content will be moved here -->
								</div>
							</div>
						</div>

						<!-- Merged View -->
						<div id="merged_view" class="d-none">
							<fieldset class="fset">
                <legend class="merged-commission-legend d-flex align-items-center justify-content-between">
                  <div class="row w-100">
                    <div class="col-12 d-flex align-items-center justify-content-between">
                      <span></span>
                      <span class="font-weight-bold">Flat + Range Commision</span>
                      <i class="fas fa-expand-alt" style="cursor:pointer;"
                        title="Fullscreen Merged View"
                        onclick="toggleFullScreen('master_fullscreen_container')"></i>
                    </div>


                      {{-- <small class="status-tracker d-flex flex-wrap justify-content-center" style="gap: 15px;">
                        <span class="badge badge-light text-dark border" style="padding: 2px 6px; font-weight: bold;">Qty: <label class="mb-0" id="qty_merged">0</label></span>
                        <span class="badge badge-light text-dark border" style="padding: 2px 6px; font-weight: bold;">Pr: <label class="mb-0" id="price_merged">0.00</label></span>
                        <span class="badge badge-light text-dark border" style="padding: 2px 6px; font-weight: bold;">Cm: <label class="mb-0" id="cm_merged">0.00</label></span>
                        <span class="badge badge-light text-dark border" style="padding: 2px 6px; font-weight: bold;">Draft: <label class="mb-0" id="draft_merged">0</label></span>
                        <span class="badge badge-light text-warning border" style="padding: 2px 6px; font-weight: bold;">Pending: <label class="mb-0" id="pending_merged">0</label></span>
                        <span class="badge badge-light text-primary border" style="padding: 2px 6px; font-weight: bold;">Verified: <label class="mb-0" id="verified_merged">0</label></span>
                        <span class="badge badge-light text-success border" style="padding: 2px 6px; font-weight: bold;">Approved: <label class="mb-0" id="approved_merged">0</label></span>
                        <span class="badge badge-light text-danger border" style="padding: 2px 6px; font-weight: bold;">Void: <label class="mb-0" id="void_merged">0</label></span>
                      </small> --}}
                      <div class="col-12">
                            <div class="row justify-content-center align-items-center">

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-dark border" style="padding: 1px 3px; font-weight: bold;">
                                            Qty: <label class="mb-0" id="qty_merged">0</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-dark border" style="padding: 1px 3px; font-weight: bold;">
                                            Pr: <label class="mb-0" id="price_merged">0.00</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-dark border" style="padding: 1px 3px; font-weight: bold;">
                                            Cm: <label class="mb-0" id="cm_merged">0.00</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-dark border" style="padding: 1px 3px; font-weight: bold;">
                                            Draft: <label class="mb-0" id="draft_merged">0</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-warning border" style="padding: 1px 3px; font-weight: bold;">
                                            Pending: <label class="mb-0" id="pending_merged">0</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-primary border" style="padding: 1px 3px; font-weight: bold;">
                                            Verified: <label class="mb-0" id="verified_merged">0</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-success border" style="padding: 1px 3px; font-weight: bold;">
                                            Approved: <label class="mb-0" id="approved_merged">0</label>
                                        </span>
                                    </small>
                                </div>

                                <div class="col-xl-1 col-lg-3 col-md-3 col-sm-3 col-3 mb-1 text-center">
                                    <small class="status-tracker">
                                        <span class="badge badge-light text-danger border" style="padding: 1px 3px; font-weight: bold;">
                                            Void: <label class="mb-0" id="void_merged">0</label>
                                        </span>
                                    </small>
                                </div>
                            </div>

                      </div>








                  </div>
                </legend>
								<div class="table-responsive table-scrollable zoomable mt-0 p-0" id="merged_table_wrap">
									<table id="merged_commison" class="table-striped table-bordered preserve-case" style="width: 100%">
										<thead class="table-light">
											<tr>
												<th style="width:3%">Type</th>
												<th>#</th>
												<th>Date</th>
												<th>Service</th>
												<th>Therapist</th>
												<th>Ticket #</th>
												<th>Unit Price</th>
												<th>Commision %</th>
												<th>Commision Amount</th>
											</tr>
										</thead>
										<tbody>
										</tbody>
									</table>
								</div>
							</fieldset>
						</div>

					</div>

				</div>
        <div class="modal-footer px-2 d-flex flex-wrap gap-3 justify-content-between align-items-center">



						<input type="hidden" name="client_id_concent" id="client_id_concent" value="">
						<input type="hidden" name="consent_id" id="consent_id" value="">


					 <div class="card border-info shadow-sm" hidden>
						<div class="card-body p-0">
							<div class="row no-gutters commission-summary pl-1 pr-1 text-center">
								<!-- Summary will be injected here -->
							</div>
						</div>
				 	</div>

					<input type="text" class="form-control" id="range_id_edit" name="range_id_edit" style="display: none;">
          <!-- Left side: All action buttons -->
          <div class="d-flex flex-wrap gap-2">
                  {{-- <div class="dropdown">
                    <button class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" type="button" id="commissionActionsDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i> Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="commissionActionsDropdown">


                      <a  class="dropdown-item addServiceButton_info"
                              data-bs-toggle="tooltip" data-bs-placement="top"
                              title="Add New Service"
                      >
                          <i data-feather="plus" class="mr-1"></i>
                          <span class="d-none d-md-inline">Add</span>
                          <span class="d-inline d-md-none">Add</span>
                      </a>

                      <li><hr class="dropdown-divider"></li>
                      <a  id="backToDraftButton" class="dropdown-item mr-1" data-action="draft">
                        <span>
                        <i class="fa-solid fa-backward"></i>
                          Back to Draft
                        </span>
                      </a>
                      <a  id="voidButton" class="dropdown-item" data-action="void">
                        <i class="fa-solid fa-ban"></i>
                        Void
                      </a>

                      <a  id="undovoidButton" class="dropdown-item" data-action="undo_void">
                        <i class="fa fa-undo"></i>
                        Undo Void
                      </a>

                      <a  hidden id="approveButton" class="dropdown-item" data-action="approve">
                         <i class="fa-solid fa-forward"></i>
                          Approve
                      </a>

                      <a  id="VerifyButton" class="dropdown-item" data-action="verify">
                         <i class="fa-solid fa-forward"></i>
                          Verify
                      </a>

                      <a  id="pendingButton" class="dropdown-item" data-action="pending">
                       <i class="fa-solid fa-forward"></i>
                          Changing To Pending
                      </a>
                    </div>
                  </div> --}}

                  <div class="btn-group dropup">
                                        <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp; Actions</span>
                                        </button>
                <ul class="dropdown-menu" id="receiving_action_ul" style="" x-out-of-boundaries="">
                    @can('Commission-Add')
                    <li>
                      <a  class="dropdown-item addServiceButton_info"
                              data-bs-toggle="tooltip" data-bs-placement="top"
                              title="Add New Service"
                      >
                          <i data-feather="plus" class="mr-1"></i>
                          <span class="d-none d-md-inline">Add</span>
                          <span class="d-inline d-md-none">Add</span>
                      </a>
                    </li>
                    @endcan
                   
                    @can('Commission-Pending')
																			<li>
																					<a href="#" id="backToDraftButton" class="dropdown-item" data-action="draft" title="Change record to draft">
																							<i class="fa-solid fa-backward me-2"></i> 
																							Back to Draft
																					</a>
																			</li>
                    @endcan

                    @can('Commission-Void')
                    <li>
                        <a id="voidButton" class="dropdown-item" data-action="void" href="javascript:void(0)" title="Void record">
                        <span><i class="fa-solid fa-ban"></i> Void</span>
                        </a>
                    </li>

                    <li>
                      <a id="undovoidButton" class="dropdown-item" data-action="undo_void" href="javascript:void(0)" title="Undo void record">
                        <i class="fa fa-undo"></i> Undo Void
                      </a>
                    </li>
                    @endcan

																				<li><hr class="dropdown-divider"></li>  

                    @can('Commission-Approve')
                    <li>
                      <a hidden id="approveButton" class="dropdown-item" data-action="approve" href="javascript:void(0)" title="Approve record">
                        <i class="fa-solid fa-forward"></i> Approve
                      </a>
                    </li>
                    @endcan

                    @can('Commission-Verify')
                    <li>
                      <a id="VerifyButton" class="dropdown-item" data-action="verify" href="javascript:void(0)" title="Verify record">
                        <i class="fa-solid fa-forward"></i> Verify
                      </a>
                    </li>
                    @endcan

                    @can('Commission-Pending')
                    <li>
                      <a id="pendingButton" class="dropdown-item" data-action="pending" href="javascript:void(0)" title="Change record to pending">
                        <i class="fa-solid fa-forward"></i> Changing To Pending
                      </a>
                    </li>
                    @endcan
                  </ul>
                                    </div>

          </div>


          <button type="button" class="btn btn-danger ms-auto px-2" data-dismiss="modal">
              <i class="fas fa-times me-1"></i> Close
          </button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="addServiceCommission" tabindex="-1" role="dialog"		aria-labelledby="add_service_modal_title" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
			<form id="commision_register">
                               @csrf
    <div class="modal-content">
				<div class="modal-header" id="commision_header">
					<h5 class="modal-title" id="add_service_modal_title">Add Commision</h5>
					<div class="row w-100 dflex justify-content-end align-items-center" id="header_row">
						<div class="col text-end" id="statusdisplay"></div>
						<div class="row">
							<div style="text-align: right;" id="statusdisplay_add"></div>

							<div id="info_add_service_main  p-0 m-0" class="pt-html-label mr-2">
								<b id="service_tiket_edit" class="font-weight-bold"></b><span id="service_tiket_separator" style="color: #6e6b7b; font-weight: 400;">,</span>
								<b id="service_tiket_status_edit" class="font-weight-bold"></b>
							</div>

						</div>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close"
								onclick="close_commision_register_modal()">
								<span aria-hidden="true">×</span>
							</button>
					</div>
				</div>

					<div class="modal-body">
						<div class="row " id="formContainer_range">
							<div class="col-xl-5 col-lg-4 col-md-6 col-sm-6 col-12">
								<label strong style="font-size: 14px">Employee</label><label style="color: red; font-size: 16px">*</label>
								<div class="form-group">
									{{-- <input
                          type="text"
                          placeholder="Employee Name"
                          class="form-control"
                          name="employee_name"
                          id="employee_name"
                          onkeyup="employeeName_clear_error()"
                        /> --}}
									<select class="form-select select2" id="employee_name" name="employee_name">
										<option selected disabled value="">Select One</option>
										@foreach ($employees as $emp)
											<option value="{{ $emp->id }}">{{ $emp->fullname }} - {{ $emp->employee_id }}</option>
										@endforeach
									</select>
									<!-- Dropdown results -->
									<div id="employee_search_results" class="list-group position-absolute w-100 d-none"
										style="z-index:1055; max-height:200px; overflow-y:auto;">
									</div>
									<span class="text-danger">
										<strong id="employee_name-error" class="error-text-range"></strong>
									</span>
								</div>
							</div>

							<div class="col-xl-5 col-lg-4  col-md-6 col-sm-6 col-12 form-group eth-datepicker-wrapper">
								<label for="date"> Date (Ethiopian)<label style="color: red; font-size: 16px">*</label></label>
								<input type="text" class="form-control" name="date_eth" id="date_eth_visible" placeholder="DD/MM/YYYY"
									onclick="toggleEthPicker()" readonly style="cursor: pointer; background: #fff;" />
								<input type="hidden" name="date" id="date" />
								<span class="text-danger">
									<strong id="date-error" class="error-text-range"></strong>
								</span>
								<div id="eth-picker" class="eth-calendar-popup">
									<div class="eth-header">
										<button type="button" onclick="moveYear(-1)" title="Previous Year">&#171;</button>

										<div id="eth-label-year" style="font-size:1.1rem; font-weight:600; text-align:center; margin-bottom:8px;">

										</div>

										<button type="button" onclick="moveYear(1)" title="Next Year">&#187;</button>
									</div>
									<div class="eth-header">
										<button type="button" onclick="moveMonth(-1)" title="Previous Month">&#10094;</button>

										<div id="eth-label-month" style="font-size:1.1rem; font-weight:600; text-align:center; margin-bottom:8px;">

										</div>

										<button type="button" onclick="moveMonth(1)" title="Next Month">&#10095;</button>

									</div>

									<div id="eth-weekdays" class="eth-weekdays">
										<div>Sun</div>
										<div>Mon</div>
										<div>Tue</div>
										<div>Wed</div>
										<div>Thu</div>
										<div>Fri</div>
										<div>Sat</div>
									</div>

									<div id="eth-grid" class="eth-grid"></div>

									<div class="eth-footer">
										<div id="picker-selected"
											style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
											<div id="picker-eth-selected" style="font-weight:600;color:#333"></div>
											<div id="picker-greg-selected" class="text-muted small"></div>
										</div>
										<button type="button" onclick="setToday()">Today (ዛሬ)</button>
									</div>
								</div>

								<span class="text-danger">
									<strong id="date-error" class="error-text-range"></strong>
								</span>
								<!-- Gregorian date shown smaller -->
								<div id="greg-display" class="small text-muted mt-1"></div>
							</div>

							<div class="col-xl-2 col-lg-4 col-md-12 col-sm-12 col-12">
								<label strong style="font-size: 14px">Ticket Number</label><label style="color: red; font-size: 16px">*</label>
								<div class="form-group">
									<input type="text" class="form-control" name="tiket_number" id="tiket" />
									<span class="text-danger">
										<strong id="tiket-error" class="error-text-range"></strong>
									</span>
								</div>
							</div>
							<div class="col-xl-2 col-md-2 col-lg-4 col-md-6 col-sm-12 col-12" hidden>
								<label strong style="font-size: 14px">Status</label><label style="color: red; font-size: 16px">*</label>
								<div class="form-group">
									<div>
										<select class="select2 form-control employee_status" name="employee_status" id="employee_status"
											onchange="status_clear_error()">
											<option value='9'>Active</option>
											<option value='10'>Inactive</option>
										</select>
										<span class="text-danger">
											<strong id="employee_status-error" class="error-text-range"></strong>
										</span>
									</div>
								</div>
							</div>
							<div class="col-xl-12  col-lg-12 col-md-6 col-md-12 col-sm-12 col-12">
								<label strong style="font-size: 14px">Remark</label>
								<textarea type="text" placeholder="Write Description here..." class="form-control" rows="2"
								 name="remark_commission" id="remark_commission" onkeyup="remark_clear_error()"></textarea>
								<span class="text-danger">
									<strong id="remark_commission-error" class="error-text-range"></strong>
								</span>
							</div>

						</div>
						<div class="divider">
							<div class="divider-text">-</div>
						</div>
						<div class="row employee_commission_table_zoom">
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12  col-12">
								<div class="table-responsive ">
									<div class="table-scroll-wrapper">
											<table id="employee_commission_table" class="display   table-striped table-hover  table-bordered mb-0" >
												<colgroup>
													<col style="width: 5%;">
													<col style="width: 28%;">
													<col style="width: 17%;">
													<col style="width: 14%;">
													<col style="width: 14%;">
													<col style="width: 15%;">
													<col style="width: 7%;">
												</colgroup>
												<thead>
													<tr>
														<th >#</th>
														<th >Service <b style="color: red">*</b></th>
														<th>Therapist<b style="color: red">*</b></th>
														<th>Unit Price <b style="color: red">*</b>

														</th>
														<th>Commission %<b style="color: red">*</b></th>
														<th>Commission Amount</th>

														<th >Action</th>
													</tr>
												</thead>

												<tbody id="commissionTableBody"></tbody>


												<tfoot id="employee_commission_table_tfoot" hidden>
													<tr style="font-weight: bold; background: #f8f9fa;">
														<td colspan="3" style="text-align: right;">Total :</td>
														<td id="totalPrice">0.00</td>
														<td id="totalCommissionPercentage">0.00%</td>
														<td id="totalCommission">0.00</td>
														<td></td>
													</tr>
												</tfoot>

											</table>
									</div>


									<table style="width: 100%">
										<tr>
											<td colspan="2">
                        @canany(['Commission-Add', 'Commission-Edit'])
												<button type="button" name="adds_commision" id="adds_commision" class="btn btn-success btn-sm">
													<i class="fa fa-plus" aria-hidden="true"></i> Add New
												</button>
                        @endcanany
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
									<div class="row">
										<div class="col-xl-8 col-lg-6 col-md-3 col-sm-3 col-12" id="witholdingtablediv">

										</div>
										<div class="col-xl-4 col-lg-6 col-md-9 col-sm-9 col-12 mt-1" style="text-align: right;">
											<table style="width: 100%; font-size: 12px;" class="rtable infoRecDiv" id="receiving_pricing_tbl">
												<tbody>
													<tr>
														<td style="text-align: right;width:55%;">
															<label id="info_subtotal_lbl" class="info_lbl">Sub Total</label>
														</td>
														<td style="text-align: center;width:45%;">
															<label id="subtotal_serviceLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>

														</td>
													</tr>
													<tr class="vatpropinfo" style="">
														<td style="text-align: right;">
															<label class="info_lbl" id="info_tax_pricing_tbl">Tax (15%)</label>
														</td>
														<td style="text-align: center;">
															<label id="totalPriceAfterVat_serviceLbl_add" class="formattedNum info_lbl"
																style="font-weight: bold;"></label>

														</td>
													</tr>
													<tr class="vatpropinfo" style="">
														<td style="text-align: right;">
															<label class="info_lbl">Grand Total</label>
														</td>
														<td style="text-align: center;">
															<label id="infograndtotalLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>

														</td>
													</tr>

													<tr>
														<td style="text-align: right;">
															<label class="info_lbl">No. of Services</label>
														</td>
														<td style="text-align: center;">
															<label id="infonumberofItemsLbl" class="info_lbl" style="font-weight: bold;"></label>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<input type="hidden" name="commision_id" value="ID">

					</div>
					<div class="modal-footer d-flex justify-content-end">
						<input type="hidden" placeholder="" class="form-control" name="commision_id" id="commision_id"
							readonly="true" value="" />
						<input type="hidden" name="employee_id" id="selected_employee_id">

						<input type="hidden" placeholder="" class="form-control" name="is_edit_commision" id="is_edit_commision"
							readonly="true" />

              @canany(['Commission-Add', 'Commission-Edit'])
							<button id="savebutton_commission" type="button" class="btn btn-info">Save</button>
              @endcanany

							<button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">
								Close
							</button>

              </form>
					</div>

			</div>
		</div>
	</div>
	<div class="modal fade" id="amendServiceCommission" tabindex="-1" role="dialog"
		aria-labelledby="add_service_modal_title" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header" id="commision_header">
					<h5 class="modal-title" id="add_service_modal_title">Amend Commision</h5>
					<div class="row w-100 align-items-center" id="header_row">
						<div class="col text-end" id="statusdisplay"></div>
						<div class="row">
							<div style="text-align: right;" id="statusdisplay_add"></div>

							{{-- <div id="info_add_service_main" class="pt-html-label mr-2">
                                Code : <b id="service_code_edit"></b>

                              <br>Service  status : <b><span class="text-secondary" id="service_status_info_edit"></span></b>
                            </div> --}}
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"
								onclick="close_commision_register_modal()">
								<span aria-hidden="true">×</span>
							</button>
						</div>
					</div>
				</div>

				<form id="commision_amend">
					{{ csrf_field() }}
					<div class="modal-body">

						<div class="row">
							<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="text-align: right;">
								<table style="width: 100%; font-size: 12px;" class="rtable infoRecDiv" id="flat_pricing_tbl">
									<tbody>
										<tr>
											<th colspan="2">Flat</th>
										</tr>
										<tr>
											<td style="text-align: right;width:55%;">
												<label id="flat_info_subtotal_lbl" class="info_lbl">Sub Total</label>
											</td>
											<td style="text-align: center;width:45%;">
												<label id="flat_subtotal_serviceLbl_amd" class="formattedNum info_lbl_amend"
													style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr class="vatpropinfo">
											<td style="text-align: right;">
												<label class="info_lbl" id="flat_info_tax_lbl">Tax (15%)</label>
											</td>
											<td style="text-align: center;">
												<label id="flat_totalPriceAfterVat_serviceLbl_amend" class="formattedNum info_lbl"
													style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr class="vatpropinfo">
											<td style="text-align: right;">
												<label class="info_lbl">Grand Total</label>
											</td>
											<td style="text-align: center;">
												<label id="flat_infograndtotalLbl_amend" class="formattedNum info_lbl" style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr>
											<td style="text-align: right;">
												<label class="info_lbl"> <label id="flat_sub_toptal_repica_lbl_amend" class="info_lbl"
														style="font-weight: bold;"></label> *(<label id="flat_infonumberofItemsLbl_amend" class="info_lbl"
														style="font-weight: bold;"></label>
                               <i class="fa-solid fa-circle-info info-icon-global-commition"
                                  data-tooltip-text="Select Service"
                                  data-tooltip-offset-x="-60"></i>/100)</label> <label class="info_lbl">AVG Commision </label>
											</td>
											<td style="text-align: center;">
												<label id="flat_commion_calc_Lbl_amd" class="info_lbl" style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr>
											<td style="text-align: right;">
												<label class="info_lbl"> <label id="flat_sub_toptal_repica_lbl_amend_cs" class="info_lbl"
														style="font-weight: bold;"></label> *(<label id="flat_infonumberofItemsLbl_amend_cs" class="info_lbl"
														style="font-weight: bold;"></label>/100)</label>
												<label class="info_lbl">Custom Commision </label>
											</td>
											<td style="text-align: center;">
												<label for="" id="flat_infoCommisonLbl_amend" style="font-weight: bold;"></label>

											</td>
										</tr>
										<tr>
											<td style="text-align: right;">

												<label class="info_lbl">Custom Commision %</label>
											</td>
											<td style="text-align: center;">

												<input type="text" class="form-control" id="flat_commion_custom_input_amd">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="text-align: right;">
								<table style="width: 100%; font-size: 12px;" class="rtable infoRecDiv" id="range_pricing_tbl">
									<tbody>
										<tr>
											<th colspan="2">Range</th>
										</tr>
										<tr>
											<td style="text-align: right;width:55%;">
												<label id="range_info_subtotal_amend_lbl" class="info_lbl">Sub Total</label>
											</td>
											<td style="text-align: center;width:45%;">
												<label id="range_subtotal_service_amend_Lbl" class="formattedNum info_lbl"
													style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr class="vatpropinfo">
											<td style="text-align: right;">
												<label class="info_lbl" id="range_info_tax_amend_lbl">Tax (15%)</label>
											</td>
											<td style="text-align: center;">
												<label id="range_totalPriceAfterVat_service_amend_Lbl" class="formattedNum info_lbl"
													style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr class="vatpropinfo">
											<td style="text-align: right;">
												<label class="info_lbl">Grand Total</label>
											</td>
											<td style="text-align: center;">
												<label id="range_infograndtotal_amend_Lbl" class="formattedNum" style="font-weight: bold;"></label>
											</td>
										</tr>
										<tr>
											<td style="text-align: right;">
												<label class="info_lbl"><label id="range_sub_toptal_repica_amend_lbl" class="info_lbl"
														style="font-weight: bold;"></label></label>*( <label id="range_commion_calc_amend_Lbl" class="info_lbl"
													style="font-weight: bold;"></label>/100)
												<label class="info_lbl">AVG Commision </label>
											</td>
											<td style="text-align: center;">
												<label id="range_infonumberofItems_amend_Lbl" class="info_lbl" style="font-weight: bold;"></label>
                        <a class="text-info" id="info_range_commition_amend" onclick="range_info()" style="cursor:pointer; font-size: 1.2rem;">
                                            <i class="fa-regular fa-circle-info"></i>
                        </a>
											</td>
										</tr>
										<tr>
											<td style="text-align: right;">
												<label class="info_lbl"><label id="range_sub_toptal_repica_amend_lbl_cs" class="info_lbl"
														style="font-weight: bold;"></label></label>*( <label id="range_commion_calc_amend_Lbl_cs"
													class="info_lbl" style="font-weight: bold;"></label>/100)
												<label class="info_lbl">Custom Commision </label>
											</td>
											<td style="text-align: center;">
												<label for="" id="range_infoCommison_amend_Lbl" style="font-weight: bold;"></label>

											</td>
										</tr>
										<tr>
											<td style="text-align: right;">
												<label class="info_lbl">Custom Commision %</label>
											</td>
											<td style="text-align: center;">

												<input type="text" class="form-control" id="range_infoCommisonInput_amend">

											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-md-12" id="remark_container">
							<label class="form-label" for="remark">Remark</label>
							<textarea class="form-control" name="remark_amendent" id="remark_amendent"
							 placeholder="Enter additional details about the amendment" rows="3"></textarea>
							<div class="text-danger" id="remark_error"></div>
							@error('remark')
								<script>
									document.getElementById('remark_error').innerText = '{{ $message }}';
								</script>
							@enderror
						</div>
					</div>
					<div class="modal-footer">
            @can('Commission-Amend')
						<button id="amend_commission" type="button" class="btn btn-info">
							<i class="fa-solid fa-pen-to-square"></i> <span>Amend</span>
						</button>
            @endcan
						<button id="clear_commission" type="button" class="btn btn-info" hidden>
							<i class="fa-solid fa-trash"></i> <span>Clear</span>
						</button>

						<button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">
							Close
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="modal fade" id="range_info" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="range_infoLabel">Range Information</h5>
					<div class="d-flex align-items-center">
						<div id="rangeStatusLabel">
							{{-- <strong>Status:</strong>  --}}
							<span id="range_info_status" class="text-secondary font-weight-bold"></span>
							<strong hidden>Title:</strong> <span hidden id="range_title_right"
								class="text-secondary font-weight-bold"></span><br>

						</div>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
				</div>
				<div class="modal-body">

					<div class="row mt-0">
						<div class="col-md-12">
							<div class="card mb-1">
								<div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
									data-toggle="collapse"
									data-target="#DetailsCollapse_range"
									aria-expanded="true"
									aria-controls="DetailsCollapse_range">
									<span id="rangeDetailsHeaderTitle">Basic Information</span>
									<span id="rangeAccordionToggle" class="text-uppercase font-weight-bold">
										Collapse <i class="fas fa-minus-circle text-secondary"></i>
									</span>
								</div>
								<div id="DetailsCollapse_range" class="collapse show">
									<div class="card-body">
										<div class="row mb-0">
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 mb-1">
												<strong>Title:</strong>
												<span id="range_name_parent" class="text-secondary"></span>
											</div>
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 mb-1">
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
						<table id="rangeDetailsTable" class="table-striped table-bordered table-hover">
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
					<ul class="timeline d-none" id="range_minilog"></ul>
				</div>
				<div class="modal-footer d-flex justify-content-between align-items-center">
					<div id="rangeInfoActionsDropdownGroup" class="btn-group dropup mr-1">
						<button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn waves-effect"
							data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
	</div>

	<section id="responsive-datatable">
		<div class="app-content content">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<!-- Left: Title & Refresh Icon -->
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
							<h4 class="mb-0">Commission</h4>
						</div>
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 d-flex justify-content-end align-items-center gap-2">
							<button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm"
								onclick="refresh_service_table_main()" title="Refresh">
								<i class="fas fa-sync-alt"></i>
							</button>

              @can('Commission-Add')
							<button type="button" class="btn btn-gradient-info btn-sm addServiceButton header-prop"
								id="Add_service_btn_preview_concent" data-bs-toggle="tooltip" data-bs-placement="top"
								title="Add New Service">
								<i class="fas fa-plus"></i>
								<span class="header-text">Add</span>
							</button>
              @endcan
						</div>
					</div>
					<hr class="m-1">
						<div class="row">

										<!-- Approved -->
										<div class="col-xl col-lg col-md-4 col-sm-4 col-6 mb-1">
														<div class="stat-item h-100">
																		<div class="media align-items-center">

																						<div class="avatar bg-light-success mr-1">
																										<div class="avatar-content">
																														<i data-feather="users" class="avatar-icon"></i>
																										</div>
																						</div>

																						<div class="media-body">
																						<span class="font-weight-bolder d-block"
																														data-stat="approved_commissions">
																														{{ $approved_commissions }}
																										</span>

																										<p class="card-text font-small-3 mb-0">
																														Approved Commision
																										</p>
																						</div>

																		</div>
														</div>
										</div>


										<!-- Pending -->
										<div class="col-xl col-lg col-md-4 col-sm-4 col-6 mb-1">
														<div class="stat-item h-100">

																		<div class="media align-items-center">

																						<div class="avatar bg-light-secondary mr-1">
																										<div class="avatar-content">
																														<i data-feather="users" class="avatar-icon"></i>
																										</div>
																						</div>

																						<div class="media-body">

																						<span class="font-weight-bolder d-block"
																														data-stat="pending_commissions">
																														{{ $pending_commissions }}
																										</span>

																										<p class="card-text font-small-3 mb-0">
																														Pending Commision
																										</p>

																						</div>

																		</div>

														</div>
										</div>


										<!-- Verified -->
										<div class="col-xl col-lg col-md-4 col-sm-4 col-6 mb-1">

														<div class="stat-item h-100">

																		<div class="media align-items-center">

																						<div class="avatar bg-light-primary mr-1">
																										<div class="avatar-content">
																														<i data-feather="users" class="avatar-icon"></i>
																										</div>
																						</div>

																						<div class="media-body">

																						<span class="font-weight-bolder d-block"
																														data-stat="verified_commissions">
																														{{ $verified_commissions }}
																										</span>

																										<p class="card-text font-small-3 mb-0">
																														Verified Commision
																										</p>

																						</div>

																		</div>

														</div>
										</div>

										<!-- Draft -->
										<div class="col-xl col-lg col-md-4 col-sm-4 col-6 mb-1">

														<div class="stat-item h-100">

																		<div class="media align-items-center">

																						<div class="avatar bg-light-warning mr-1">
																										<div class="avatar-content">
																														<i data-feather="users" class="avatar-icon"></i>
																										</div>
																						</div>

																						<div class="media-body">

																						<span class="font-weight-bolder d-block"
																														data-stat="draft_commissions">
																														{{ $draft_commissions }}
																										</span>

																										<p class="card-text font-small-3 mb-0">
																														Draft Commision
																										</p>

																						</div>

																		</div>

														</div>
										</div>

										<!-- Total -->
										<div class="col-xl col-lg col-md-4 col-sm-4 col-6 mb-1">

														<div class="stat-item h-100">

																		<div class="media align-items-center">

																						<div class="avatar bg-light-danger mr-1">
																										<div class="avatar-content">
																														<i data-feather="users" class="avatar-icon"></i>
																										</div>
																						</div>

																						<div class="media-body">

																						<span class="font-weight-bolder d-block"
																														data-stat="total_commissions">
																														{{ $total_commissions }}
																										</span>

																										<p class="card-text font-small-3 mb-0">
																														Total Commision
																										</p>

																						</div>

																		</div>

														</div>

										</div>

						</div>
					<hr class="m-1">
					<div class="card-datatable px-0">

						<div class="container-fluid px-0">

							{{-- <!-- Month Navigation -->
    <div class="d-flex align-items-center justify-content-between mb-2">
        <button id="prevMonth" class="btn btn-sm btn-info">
            &lt; Previous
        </button>

        <span id="currentMonthDisplay"
              class="fw-semibold fs-5 text-center flex-grow-1">
            {{ $active_month->format('F Y') }}
        </span>

        <button id="nextMonth" class="btn btn-sm btn-info">
            Next &gt;
        </button>
    </div> --}}

							<!-- Filters Row -->
							<div class="row align-items-center">
								<div class="col-md-2">
									<input type="text" id="commissionSearch" class="form-control form-control"
										placeholder="Search employee...">
								</div>

								<div class="col-md-2">
									<select class="form-select form-select select2" id="selected_year_month" name="selected_year_month">
									</select>
								</div>
								<div class="col-md-3 d-flex align-items-center">
									<span id="custom_commission_month_label" class="small text-muted ml-1"></span>
								</div>
							</div>

							<!-- Table -->
							<div id="commissionTableContainer" class="mt-0">
								@include('partials.commission_table', [
									'employees' => $employees,
									'dates' => $dates,
									'commissionMap' => $commissionMap,
									'currentEthiopianFullDate' => $currentEthiopianFullDate,
									'active_month' => $active_month,
								])
							</div>

						</div>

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
	</section>
	@include('layout.universal-component')
@endcan
@endsection

@section('scripts')
	<script type="text/javascript">
		toastr.options = {
			closeButton: true,
			progressBar: true,
			positionClass: 'toast-top-center',
			timeOut: 3000,
			extendedTimeOut: 1000,
			preventDuplicates: true,
			newestOnTop: true,
			tapToDismiss: true,
			escapeHtml: false, // keep formatting
			maxOpened: 1, // keep one toast at a time
			rtl: false
		};
		const todayEthiopian = {
			year: {{ $currentEthiopianYear }},
			month: {{ $currentEthiopianMonth }},
			day: {{ $currentEthiopianDay }}
		};
		let currentYear = {{ $selectedYear ?? now()->year }};
		let currentMonth = {{ $selectedMonth ?? 1 }};
		const ethiopianToday = "{{ $currentEthiopianFullDate }}";
		let commissionMonthServerSettings = @json($commissionMonthSettings ?? ['option_visible' => true, 'use_custom' => false]);
		let commissionMonthRecords = @json($commissionMonthRecords ?? []);

		$('#ethiopian_today').val("{{ $currentEthiopianFullDate }}");
		const EthCal = {
			// Constant offset between Gregorian and Ethiopian calendars
			offset: 1723856,

			isLeap: function(year) {
				return (year % 4 === 3);
			},

			// A simple converter: Gregorian Date object -> Ethiopian String
			toEthiopic: function(date) {
				let timestamp = date.getTime();
				// Simple approximation for manual build
				// For a full scratch build, we calculate based on JDN (Julian Day Number)
				let jdn = (timestamp / 86400000) + 2440587.5;
				let r = Math.floor(jdn - 1723856);
				let n = 365 * 4 + 1;
				let year = 4 * Math.floor(r / n);
				r %= n;

				while (r >= 365) {
					r -= 365;
					year++;
					if (r === 0) break;
				}

				let month = Math.floor(r / 30) + 1;
				let day = Math.floor(r % 30) + 1;

				return {
					day,
					month,
					year
				};
			}
		};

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

		// Helper function to unblock UI
		function unblockUI(element) {
			element.unblock();
		}

		function initializeCommissionMainTable() {
			return $('#commission_table_main').DataTable({
				paging: true,
				searching: true,
				info: true,
				ordering: false,
				destroy: true,
				pageLength: 25,
				lengthMenu: [[25, 50, 100], ['25', '50', '100']],
				pagingType: 'simple',
				dom:
					"<'row'<'col-sm-12'tr>>" +
					"<'row align-items-center'<'col-4 col-md-4'l><'col-4 col-md-4 text-center'i><'col-4 col-md-4 d-flex justify-content-end'p>>",
				language: {
					info: 'Showing _START_ to _END_ of _TOTAL_ commissions',
					infoEmpty: 'Showing 0 to 0 of 0 commissions',
					lengthMenu: 'Show _MENU_ entries',
					paginate: {
						next: '<span class="dt-text">Next</span><i class="fa-solid fa-chevron-right dt-icon"></i>',
						previous: '<i class="fa-solid fa-chevron-left dt-icon"></i><span class="dt-text">Prev</span>'
					}
				}
			});
		}

		function getCommissionMonthSettingsFromStorage() {
			return Array.isArray(commissionMonthRecords) ? commissionMonthRecords : [];
		}

		function isCustomCommissionMonthEnabled() {
			return !!commissionMonthServerSettings.use_custom;
		}

		function isCommissionMonthOptionVisible() {
			return true;
		}

		function applyCommissionMonthOptionVisibility() {
			$('#custom_commission_month_label').removeClass('d-none');
		}

		applyCommissionMonthOptionVisibility();

		function getSelectedCommissionYear() {
			const selectedText = $('#selected_year_month option:selected').text().trim();
			const selectedYear = parseInt(selectedText.split(' ').pop(), 10);
			return selectedYear || currentYear || todayEthiopian.year;
		}

		function getActiveCustomCommissionMonth(year, month) {
			if (!isCustomCommissionMonthEnabled()) return null;

			const record = getCommissionMonthSettingsFromStorage().find(function(item) {
				return item.year && item.year.toString() === year.toString() && (item.status || 'Active') === 'Active';
			});

			if (!record || !Array.isArray(record.months)) return null;

			const monthConfig = record.months.find(function(item) {
				return parseInt(item.monthNumber, 10) === parseInt(month, 10) && (item.status || 'Active') === 'Active';
			});

			if (!monthConfig || !monthConfig.startDate || !monthConfig.endDate) return null;

			return {
				year: year,
				month: month,
				monthName: monthConfig.monthName || '',
				startDate: monthConfig.startDate,
				endDate: monthConfig.endDate,
				startDateGregorian: monthConfig.startDateGregorian || '',
				endDateGregorian: monthConfig.endDateGregorian || ''
			};
		}

		function getCommissionTableRequestData(year, month) {
			const data = { year: year, month: month };
			const customMonth = getActiveCustomCommissionMonth(year, month);

			if (customMonth) {
				data.use_custom_month = 1;
				data.custom_start_eth = customMonth.startDate;
				data.custom_end_eth = customMonth.endDate;
				data.custom_start_gregorian = customMonth.startDateGregorian;
				data.custom_end_gregorian = customMonth.endDateGregorian;
			}

			return data;
		}

		function loadCommissionSummary(year, month) {
			$.ajax({
				url: '/commission-summary',
				type: 'GET',
				data: getCommissionTableRequestData(year, month),
				success: function(response) {
					$('[data-stat="approved_commissions"]').text(response.approved_commissions ?? 0);
					$('[data-stat="pending_commissions"]').text(response.pending_commissions ?? 0);
					$('[data-stat="verified_commissions"]').text(response.verified_commissions ?? 0);
					$('[data-stat="draft_commissions"]').text(response.draft_commissions ?? 0);
					$('[data-stat="total_commissions"]').text(response.total_commissions ?? 0);
				},
				error: function() {
					toastr.error('Failed to load commission summary.');
				}
			});
		}

		function updateCustomCommissionMonthLabel(year, month) {
			const customMonth = getActiveCustomCommissionMonth(year, month);

			if (!customMonth) {
				$('#custom_commission_month_label').text('');
				return;
			}

			const monthLabel = customMonth.monthName ? ` (${customMonth.monthName})` : '';
			$('#custom_commission_month_label').text(`${customMonth.startDate} - ${customMonth.endDate}${monthLabel}`);
		}


		const dynamicHeight = Math.floor(window.innerHeight * 0.47) + "px";






		function highlightCurrentEthiopianDate() {
			// const ethiopianToday = $('#ethiopian_today').val(); // YYYY-MM-DD

			// Remove previous highlights
			$('#commission_table_main').find('td, th').removeClass('highlight-column');

			const table = $('#commission_table_main').DataTable();

			// Find the column index based on data-full-date
			let columnIndex = -1;
			$('#commission_table_main thead th').each(function(index) {
				const fullDate = $(this).attr('data-full-date'); // ✅ reliable

				if (fullDate === ethiopianToday) {
					columnIndex = index;
					return false; // stop loop
				}
			});

			if (columnIndex === -1) return; // not found

			// Highlight header
			$(table.column(columnIndex).header()).addClass('highlight-column');

			// Highlight all cells in that column
			table.column(columnIndex).nodes().to$().addClass('highlight-column');
		}

		let zoomLevels = {
			flat_container: 1,
			range_container: 1
		};

		// Debounce helper for DataTable adjustment
		let adjustTimeout = null;

		function triggerAdjust() {
			clearTimeout(adjustTimeout);
			adjustTimeout = setTimeout(runAdjust, 150);
		}

		// Zoom functions
		function zoomIn(id) {
			let el = document.querySelector(`#${id} .zoomable`);
			if (!el) return;

			zoomLevels[id] = Math.min(zoomLevels[id] + 0.1, 2);
			el.style.transform = `scale(${zoomLevels[id]})`;

			updateZoomDisplay(id);
			forceReflow(el);
			triggerAdjust();
		}

		function zoomOut(id) {
			let el = document.querySelector(`#${id} .zoomable`);
			if (!el) return;

			zoomLevels[id] = Math.max(zoomLevels[id] - 0.1, 0.5);
			el.style.transform = `scale(${zoomLevels[id]})`;

			updateZoomDisplay(id);
			forceReflow(el);
			triggerAdjust();
		}

		// Update the zoom percentage display
		function updateZoomDisplay(id) {
			let display = document.getElementById(`${id.replace('_container','')}_zoom_display`);
			if (display) {
				display.textContent = Math.round(zoomLevels[id] * 100) + '%';
			}
		}

		// Force reflow to help DataTables calculate width correctly
		function forceReflow(element) {
			element.style.display = 'none';
			element.offsetHeight;
			element.style.display = '';
		}
// Example Usage: handleLargeScreenZoom('#mySpecificModal');
function handleLargeScreenZoom(modalSelector) {
    var $modal = $(modalSelector);

    // Safety check: if the modal doesn't exist, exit
    if ($modal.length === 0) return;

    var width = $(window).outerWidth();

    // Default values
    var targetZoom = "1";
    var maxModalHeight = "90vh";
   alert(width);
    // Logic for Large Desktops & Tablets
    if (width >= 1910) {
        targetZoom = "0.8";
        maxModalHeight = "140vh";
    } else if (width >= 1600) {
        targetZoom = "0.9";
        maxModalHeight = "120vh";
    } else if ((width >= 1520 && width <= 1540)) {
        targetZoom = "0.8";
        maxModalHeight = "140vh";
    } else if (width >= 1400 || (width >= 900 && width < 1200)) {
        targetZoom = "0.92";
        maxModalHeight = "100vh";
    } else if (width >= 600 && width < 900) {
        targetZoom = "0.9";
        maxModalHeight = "100vh";
    } else if (width >= 360 && width < 600) {
        targetZoom = "0.85";
        maxModalHeight = "120vh";
    }

    // Apply styles ONLY to the children of the passed modal selector
    $modal.find('.modal-content').css({
        'zoom': targetZoom,
        'max-height': maxModalHeight,
        'overflow-y': 'auto',
        'transform': 'scale(1)',
        'transform-origin': 'top center'
    });

    $modal.find('.modal-dialog').css({
        'margin-top': '10px',
        'margin-bottom': '10px'
    });

    console.log(`Zoom applied to ${modalSelector}: ${targetZoom}`);

    // Adjust DataTables within THIS modal only
    if ($.fn.DataTable) {
        setTimeout(function() {
            $modal.find('table.dataTable').DataTable().columns.adjust();
        }, 400);
    }
}
var is_merged=0;
function getActiveCommissionViewScope() {
    if (!$('#merged_view').hasClass('d-none')) return $('#merged_view');
    if (!$('#tab_view').hasClass('d-none')) return $('#tab_view');
    return $('#split_view');
}

function getActiveTicketCheckboxes() {
    const $scope = getActiveCommissionViewScope();
    return $scope.find('.ticket-select');
}

function getActiveCheckedTicketCheckboxes() {
    return getActiveTicketCheckboxes().filter(':checked');
}

function refreshCommissionModalState() {
    updateActionButtons();
    updateGlobalSummary();
    calculatePricing('flat');
    calculatePricing('range');
    updateLegendStatusCounts('flat');
    updateLegendStatusCounts('range');
    updateLegendStatusCounts('merged');
    updateMergedLegend();
    checkAmendButtonVisibility();
}

function switchToSplitView() {
    is_merged=0;
    $('#tab_view').addClass('d-none');
    $('#merged_view').addClass('d-none');
    $('#split_view').removeClass('d-none');

    // Move content back
    $('#flat-tab-pane .fset').appendTo('#flat_container');
    $('#range-tab-pane .fset').appendTo('#range_container');

    // Restore original layout
    restoreOriginalLayout();

    // Adjust tables
    setTimeout(() => {
        if ($.fn.DataTable.isDataTable('#flat_commison')) {
            $('#flat_commison').DataTable().columns.adjust().draw(false);
        }
        if ($.fn.DataTable.isDataTable('#range_commison')) {
            $('#range_commison').DataTable().columns.adjust().draw(false);
        }
        refreshCommissionModalState();
    }, 250);

    $('#btn_split_view').addClass('active');
    $('#btn_tab_view').removeClass('active');
    $('#btn_merged_view').removeClass('active');
}
function switchToTabView() {
   is_merged=0;
    $('#split_view').addClass('d-none');
    $('#merged_view').addClass('d-none');
    $('#tab_view').removeClass('d-none');

    // Move content
    $('#flat_container .fset').appendTo('#flat-tab-pane');
    $('#range_container .fset').appendTo('#range-tab-pane');

    // Make inline - with extra delay and double call for stubborn Range
    setTimeout(() => {
        makeStatsInlineInTabView();
    }, 150);

    // Second attempt after tables render
    setTimeout(() => {
        makeStatsInlineInTabView();
    }, 400);

    // Adjust DataTables
    setTimeout(() => {
        if ($.fn.DataTable.isDataTable('#flat_commison')) {
            $('#flat_commison').DataTable().columns.adjust().draw(false);
        }
        if ($.fn.DataTable.isDataTable('#range_commison')) {
            $('#range_commison').DataTable().columns.adjust().draw(false);
        }
        refreshCommissionModalState();
    }, 300);

    $('#btn_tab_view').addClass('active');
    $('#btn_split_view').removeClass('active');
    $('#btn_merged_view').removeClass('active');
}
function switchToMergedView() {
   is_merged=1;
    $('#split_view').addClass('d-none');
    $('#tab_view').addClass('d-none');
    $('#merged_view').removeClass('d-none');

    // Always (re)initialize so merged view reflects latest selected employee/month
    if (Array.isArray(combinedCommissionData)) {
        initTable('#merged_commison', combinedCommissionData, getMergedTableHeight(), 'merged', global_employe_id || null);
        enableRowFocusHighlight('#merged_commison');
        setTimeout(() => {
            updateLegendStatusCounts('merged');
            updateMergedLegend();
            applyMergedFullscreenSizing();
        }, 150);
    }

    // Adjust DataTable
    setTimeout(() => {
        if ($.fn.DataTable.isDataTable('#merged_commison')) {
            $('#merged_commison').DataTable().columns.adjust().draw(false);
            applyMergedFullscreenSizing();
        }
        refreshCommissionModalState();
    }, 300);

    $('#btn_merged_view').addClass('active');
    $('#btn_split_view').removeClass('active');
    $('#btn_tab_view').removeClass('active');
}

function getMergedTableHeight() {
    const viewportHeight = window.innerHeight || document.documentElement.clientHeight || 900;
    if (document.fullscreenElement) {
        return `${Math.max(320, viewportHeight - 260)}px`;
    }
    return '450px';
}

function applyMergedFullscreenSizing() {
    if ($('#merged_view').hasClass('d-none')) return;
    if (!$.fn.DataTable.isDataTable('#merged_commison')) return;

    const dt = $('#merged_commison').DataTable();
    const targetHeight = getMergedTableHeight();
    const $scrollBody = $(dt.table().container()).find('.dataTables_scrollBody');

    $scrollBody.css({
        'height': targetHeight,
        'max-height': targetHeight
    });

    dt.columns.adjust().draw(false);
}
$(document).ready(function() {
    // Save original column classes for both Flat and Range
    saveOriginalColumnClasses();

    // If page starts in tab view (rare), apply inline
    if (!$('#tab_view').hasClass('d-none')) {
        setTimeout(makeStatsInlineInTabView, 200);
    }
});

function saveOriginalColumnClasses() {
    // Save for Flat
    $('#flat_container .row > div').each(function(index) {
        $(this).attr('data-original-classes', $(this).attr('class') || '');
    });

    // Save for Range
    $('#range_container .row > div').each(function(index) {
        $(this).attr('data-original-classes', $(this).attr('class') || '');
    });
}
function restoreOriginalLayout() {
    // Restore Flat
    $('#flat_container .row > div').each(function() {
        const original = $(this).attr('data-original-classes');
        if (original) {
            $(this).attr('class', original);
        }
    });

    // Restore Range
    $('#range_container .row > div').each(function() {
        const original = $(this).attr('data-original-classes');
        if (original) {
            $(this).attr('class', original);
        }
    });

    // Clean any leftover tab styles
    $('.status-tracker').css({ display: '', gap: '', 'flex-wrap': '' });
    $('.badge').css({ padding: '', 'font-size': '', margin: '' });
}

function makeStatsInlineInTabView() {
    // Target BOTH Flat and Range inside tab view
    const $legends = $('#flat-tab-pane legend .row, #range-tab-pane legend .row');

    $legends.each(function() {
        const $row = $(this);

        // Force all direct child divs to auto width (this is the key fix)
        $row.children('div').each(function() {
            $(this).removeClass('col-xl-1 col-xl-2 col-xl-3 col-xl-4 col-lg-1 col-lg-2 col-lg-3 col-lg-4 col-md-1 col-md-2 col-md-3 col-sm-1 col-sm-2 col-sm-3 col-1 col-2 col-3 col-12')
                   .addClass('col-auto mb-1 px-1');
        });

        // Make status trackers inline
        $row.find('.status-tracker').css({
            'display': 'inline-flex !important',
            'align-items': 'center',
            'gap': '4px',
            'flex-wrap': 'wrap'
        });

        // Make badges compact
        $row.find('.badge').css({
            'padding': '3px 7px',
            'font-size': '0.78rem',
            'white-space': 'nowrap',
            'margin': '1px'
        });
    });
}
// Event handlers
// Event handlers
$('#btn_split_view').on('click', function() {
    clearSearchInput();
    switchToSplitView();
});

$('#btn_tab_view').on('click', function() {
    clearSearchInput();
    switchToTabView();
});

$('#btn_merged_view').on('click', function() {
    clearSearchInput();
    switchToMergedView();
});

/**
 * Resets the search input and the counter text
 */
function clearSearchInput() {
    $('#commission_global_search').val(''); // Clears the text input
    $('#searchCount').text('');             // Clears the "X results found" text

    // Optional: If you are using a DataTables filter,
    // you might need to trigger a redraw:
    // table.search('').draw();
}
// Tab navigation events
$('#commissionTabs button').on('shown.bs.tab', function() {
    const target = $(this).data('target');
    setTimeout(() => {
        if (target === '#flat-tab-pane' && $.fn.DataTable.isDataTable('#flat_commison')) {
            $('#flat_commison').DataTable().columns.adjust();
        } else if (target === '#range-tab-pane' && $.fn.DataTable.isDataTable('#range_commison')) {
            $('#range_commison').DataTable().columns.adjust();
        }
    }, 300);
});

// Modal hidden event
$('#commmision_info_modal').on('hidden.bs.modal', function () {
    $('#floating_view_switcher').addClass('d-none');
    // Restore main table focus
    restoreMainTableFocus(global_employe_id || selectedEmployeeId);
    rebindMainTableEvents();
});
function handleLargeScreenZoom_commmision_info_modal(modalSelector) {
    var $modal = $(modalSelector);

    // Safety check
    if ($modal.length === 0) return;

    var width = $(window).outerWidth();

    // Default values
    let targetZoom = 1;
    let maxModalHeight = "90vh";

    // Improved logic for different screen sizes
    if (width >= 1920) {
        targetZoom = 0.85;
        maxModalHeight = "140vh";
    }
    else if (width >= 1600) {
        targetZoom = 0.92;
        maxModalHeight = "130vh";
    }
    else if (width >= 1400) {
        targetZoom = 0.95;
        maxModalHeight = "115vh";
    }
    else if (width >= 1200) {
          alert(width);
        targetZoom = 0.92;
        maxModalHeight = "95vh";
    }
    else if (width >= 900 && width < 1200) {
        targetZoom = 0.88;
        maxModalHeight = "100vh";
    }
    else if (width >= 600 && width < 900) {
        targetZoom = 0.90;
        maxModalHeight = "110vh";
    }
    else if (width >= 360) {
        targetZoom = 0.85;
        maxModalHeight = "120vh";
    }

    // Target the .fit-content-screen INSIDE the modal
    var $fitContent = $modal.find('.fit-content-screen');

    if ($fitContent.length === 0) {
        console.warn("No .fit-content-screen found inside modal:", modalSelector);
        return;
    }

    // Apply zoom + proper scaling
    $fitContent.css({
        'zoom': targetZoom,                    // For Chrome, Edge, etc.
        'transform': `scale(${targetZoom})`,   // Better cross-browser support
        'transform-origin': 'top center',
        'max-height': maxModalHeight,
        'overflow-y': 'auto',
        'width': '100%'                        // Important
    });

    // Optional: Adjust modal dialog margin if needed
    $modal.find('.modal-dialog').css({
        'margin-top': '10px',
        'margin-bottom': '10px'
    });

    console.log(`Zoom applied to ${modalSelector}: ${targetZoom} (width: ${width}px)`);

    // Re-adjust DataTables inside this modal only
    if ($.fn.DataTable) {
        setTimeout(() => {
            $fitContent.find('table.dataTable').each(function() {
                var table = $(this).DataTable();
                if (table) table.columns.adjust().draw(false);
            });
        }, 500);
    }
}
// function handleLargeScreenZoom(modalSelector) {
//     var $modal = $(modalSelector);
//     if ($modal.length === 0) return;

//     var width = $(window).outerWidth();
//     alert(width);
//     // remove all zoom classes first
//     $modal.removeClass('zoom-xl zoom-lg zoom-1520 zoom-md zoom-sm zoom-xs');

//     if (width >= 1910) {
//         $modal.addClass('zoom-xl');
//     }
//     else if (width >= 1600) {
//         $modal.addClass('zoom-lg');
//     }
//     else if (width >= 1520 && width <= 1540) {
//         $modal.addClass('zoom-1520');
//     }
//     else if ((width >= 1400 || (width >= 900 && width < 1200))) {
//         $modal.addClass('zoom-md');
//     }
//     else if (width >= 600 && width < 900) {
//         $modal.addClass('zoom-sm');
//     }
//     else if (width >= 360 && width < 600) {
//         $modal.addClass('zoom-xs');
//     }

//     // DataTables fix
//     if ($.fn.DataTable) {
//         setTimeout(function () {
//             $modal.find('table.dataTable').DataTable().columns.adjust();
//         }, 300);
//     }
// }
		// Stretch / Restore function
		function toggleStretch(id, icon) {
			let el = document.getElementById(id);
			if (!el) return;

			let isFull = el.classList.contains('col-xl-12');

			let flat = document.getElementById('flat_container');
			let range = document.getElementById('range_container');

			let otherEl = (id === 'flat_container') ? range : flat;
			let otherIcon = otherEl?.querySelector('.stretch-btn');

			if (!isFull) {
				// Reset other panel
				otherEl.classList.remove('col-xl-12', 'col-lg-12');
				otherEl.classList.add('col-xl-6', 'col-lg-6');
				otherEl.style.display = '';

				if (otherIcon) {
					otherIcon.classList.remove('fa-compress');
					otherIcon.classList.add('fa-arrows-alt-h');
					$(otherIcon).attr('title', 'Expand').tooltip();
				}

				// Expand current
				el.classList.remove('col-xl-6', 'col-lg-6');
				el.classList.add('col-xl-12', 'col-lg-12');
				otherEl.style.display = 'none';

				icon.classList.remove('fa-arrows-alt-h');
				icon.classList.add('fa-compress');
				$(icon).attr('title', 'Restore').tooltip();

			} else {
				[flat, range].forEach(e => {
					e.classList.remove('col-xl-12', 'col-lg-12');
					e.classList.add('col-xl-6', 'col-lg-6');
					e.style.display = '';
				});

				document.querySelectorAll('.stretch-btn').forEach(btn => {
					btn.classList.remove('fa-compress');
					btn.classList.add('fa-arrows-alt-h');
					$(btn).attr('title', 'Expand').tooltip();
				});
			}

			setTimeout(runAdjust, 250);
		}

		// DataTable adjustment
		function runAdjust() {
			['#flat_commison', '#range_commison'].forEach(selector => {
				if ($.fn.DataTable.isDataTable(selector)) {
					let tableEl = $(selector);
					let container = tableEl.closest('.table-responsive');

					let wasHidden = container.is(':hidden');
					if (wasHidden) container.css({
						display: 'block',
						visibility: 'hidden'
					});

					let table = tableEl.DataTable();
					table.columns.adjust();
					if (table.responsive) table.responsive.recalc();

					if (wasHidden) container.css({
						display: '',
						visibility: ''
					});
				}
			});
		}

		// Initialize Bootstrap 4 tooltips
		$(function() {
			$('[data-toggle="tooltip"]').tooltip();
		});

		$(window).on('resize', triggerAdjust);
		// CSS for shake animation (add this to your stylesheet)

		// Call this function **after your table is loaded**, including after AJAX reloads
		$(document).ready(function() {
      // ==================== LOAD COMMISSION TABLE ====================
      let currentRequest = null;   // To cancel previous requests

      function loadCommissionTable(year, month, retryCount = 0) {
          const maxRetries = 3;

          // Cancel any ongoing request
          if (currentRequest) {
              currentRequest.abort();
          }

          $('#commissionTableContainer').fadeTo(200, 0.4);

          currentRequest = $.ajax({
              url: '/commission_table',
              type: 'GET',
              data: getCommissionTableRequestData(year, month),

              success: function(html) {
                  currentRequest = null;

                  $('#commissionTableContainer').html(html);

                  // Destroy old DataTable if exists
                  if ($.fn.DataTable.isDataTable('#commission_table_main')) {
                      $('#commission_table_main').DataTable().destroy();
                  }

                  // Initialize new DataTable
                  let table = initializeCommissionMainTable();

                  highlightCurrentEthiopianDate();
                  initializeSearchHighlighting(table);
                  loadCommissionSummary(year, month);

                  $('#commissionTableContainer').fadeTo(200, 1);

                  // Update global variables
                  currentYear = year;
                  currentMonth = month;
                  updateCustomCommissionMonthLabel(year, month);
              },

              error: function(xhr, status) {
                  if (status === 'abort') return; // User changed month quickly

                  if (retryCount < maxRetries) {
                      console.warn(`Retrying load table... (${retryCount + 1}/${maxRetries})`);
                      setTimeout(() => loadCommissionTable(year, month, retryCount + 1), 1500);
                  } else {
                      $('#commissionTableContainer').fadeTo(200, 1);
                      toastr.error('Failed to load commission table. Please try again.');
                  }
              }
          });
      }

			// Function to update the toggle text and icon
			function updateAccordionToggle(isShown) {
				if (isShown) {
					$('#emp_name_basic_information').text('');
					$('#commisionInfoDetailsAccordionToggle').html(
						'COLLAPSE <i class="fas fa-minus-circle text-secondary toggle-icon"></i>');
				} else {
					var commision_name_parent = $('#commision_name_parent').text();
					$('#emp_name_basic_information').text("Name : " +commision_name_parent);

					$('#commisionInfoDetailsAccordionToggle').html(
						'+ Expand <i class="fas fa-plus-circle text-secondary toggle-icon"></i>');
				}
			}

			// Listen to collapse events
			$('#bi_commision_info')
				.on('hidden.bs.collapse', function() {
					updateAccordionToggle(false);
				})
				.on('shown.bs.collapse', function() {
					updateAccordionToggle(true);
				});

			// Make the entire card-header clickable
			$('.card-header.appointmentinfoheader, .card-header.cursor-pointer').on('click', function(e) {
				// Avoid double toggling if the user clicked the toggle itself
				if (!$(e.target).closest('#commisionInfoDetailsAccordionToggle').length) {
					$('#bi_commision_info').collapse('toggle');
				}
			});

			$('#employee_commission_table_tfoot').hide();
			blockUI(cardSection, 'Loading Please Wait...');
			var commissionTable = initializeCommissionMainTable();
			initializeSearchHighlighting(commissionTable);
			const select = $('#selected_year_month');

			// Fetch months dynamically
			$.ajax({
				url: '/months',
				type: 'GET',
				// If you are passing a year from a year-picker, add it here:
				// data: { year: $('#year_picker').val() },
				success: function(response) {
					// Access 'months' from the wrapper object we created in PHP
					const months = response.months;

					select.empty();
					select.append('<option disabled value="">Select One</option>');

					months.forEach(function(item) {
						// Use the 'is_current' flag directly from the backend
						const isSelected = item.is_current ? 'selected' : '';

						select.append(`
                        <option value="${item.month_number}" ${isSelected}>
                            ${item.month_name}
                        </option>
                    `);
					});

					// Initialize Select2
					select.select2({
						width: '100%',
						placeholder: "Select One"
					});


					// Trigger table load for the selected month
					const initialMonth = select.val();
					if (initialMonth) {
						// Note: Since this is Ethiopian, your load function might
						// need the month number and the year separately.

						currentYear = response.requested_year;
						loadCommissionTable(response.requested_year, initialMonth);
					}
				},
				error: function(xhr) {
					console.error(xhr.responseText);
					alert('Failed to load months.');
				}
			});



			select.on('change', function() {
				const month = parseInt($(this).val());
				const year = getSelectedCommissionYear();

				if (month) {
					loadCommissionTable(year, month);
				}
			});

			// Initialize search input for employee
			$('#commissionSearch').on('keyup', function() {
				$('#commission_table_main').DataTable().search(this.value).draw();
			});

			// Current month
			// let currentMonth = new Date('{{ $active_month->format('Y-m-01') }}');
			const today = new Date(); // For highlighting current day

			function formatMonth(date) {
				const options = {
					year: 'numeric',
					month: 'long'
				};
				return date.toLocaleDateString('en-US', options);
			}






			// Previous month
			$('#prevMonth').click(function() {
				let previousMonth = currentMonth - 1;
				let previousYear = currentYear;
				if (previousMonth < 1) {
					previousMonth = 13;
					previousYear--;
				}
				loadCommissionTable(previousYear, previousMonth);
			});

			// Next month
			$('#nextMonth').click(function() {
				let nextMonth = currentMonth + 1;
				let nextYear = currentYear;
				if (nextMonth > 13) {
					nextMonth = 1;
					nextYear++;
				}
				loadCommissionTable(nextYear, nextMonth);
			});

			$('.custom-search').html(
				'<input type="text" id="customSearchBox" class="form-control" placeholder="Search services..." style="max-width: 300px;">'
			);
			// ✅ Add custom search once, after initialization
			$('#service_table_main_wrapper .custom-search').html(`
                <input type="text" id="customSearchBox" class="form-control"
                      placeholder="Search services..." style="max-width: 300px;">
              `);
			let searchTimeout;
			$('#customSearchBox').on('keyup', function() {
				clearTimeout(searchTimeout);
				searchTimeout = setTimeout(() => {
					table.search(this.value).draw();
				}, 300);
			});
			// Initialize highlighting and search box after DataTable is ready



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
							$(this).replaceWith(this.childNodes);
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
			// Initialize Select2
			$('#service_type, #categories_id, #statuses_id').select2();

			// Clear errors on input/change
			$('#price, #remark, #ServiceName').on('input', function() {
				let fieldId = $(this).attr('id');
				$(`#${fieldId}_error`).text(''); // Clear field-specific error
				if ($('.text-danger:empty').length === $('.text-danger').length) {
					$('#statusdisplay').removeClass('error').text(
						''); // Clear general error if all field errors are gone
				}
			});

			$('#service_type, #categories_id, #statuses_id, #duration, #tolerance, #commission_type, #range_services_id')
				.on('change', function() {
					let fieldId = $(this).attr('id');
					$(`#${fieldId}_error`).text('');
					if ($('.text-danger:empty').length === $('.text-danger').length) {
						$('#statusdisplay').removeClass('error').text('');
					}
				});


			$('#commission_type').on('change', function() {

				let commissionType = $(this).val();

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
						success: function(response) {
							eaching = response.data;
							$('#range_services_id').empty().append(
								'<option value="">Select Range Service</option>');
							$.each(eaching, function(index, rangeService) {
								$('#range_services_id').append(
									$('<option></option>')
									.attr('value', rangeService.id)
									.text(rangeService.name)
								);
							});

						},
						error: function(xhr, status, error) {
							console.error("Failed to load service status:", error);
						}
					});

				}
			});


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
						$('#submit_client').prop('disabled', true).html(
							'<i class="fas fa-spinner fa-spin"></i> Saving...');
					},
					success: function(response) {
						$('#statusdisplay').text(response.message ||
							'Service added successfully!');
						$('#frm_service')[0].reset();
						refresh_service_table_main();
						toastr.success(response.message);
						var serviceTable = $('#commission_table_main').DataTable();
						serviceTable.ajax.reload(null, false);

						$('#service_type, #categories_id, #statuses_id, #duration, #tolerance')
							.trigger('change');
						$('#addServiceCommission').modal('hide');
						if (id_edit_refresh != null) {
							service_ingridents_terapist(id_edit_refresh);
						}
						unblockUI(cardSection);
					},
					error: function(xhr) {
						unblockUI(cardSection);
						$('#submit_client').prop('disabled', false).html(
							'<i class="fas fa-plus"></i> Save');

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
							$('#statusdisplay').addClass('error').html(
								'<b>An error occurred. Please try again.</b>');
						}
					},
					complete: function() {
						$('#submit_client').prop('disabled', false).html(
							'<i class="fas fa-plus"></i> Save');
					}
				});
			});



		});
		// Handle "Select All" checkbox for flat commission table
		$('#selectAllFlat').on('change', function() {
			const checked = this.checked;
			const $table = $('#flat_commison');

			// Select/deselect ALL checkboxes: Date headers, Ticket groups, and Individual rows
			$table.find('.date-select, .ticket-select, .row-select').prop('checked', checked);

			// Handle row highlighting for individual service rows
			$table.find('tbody tr').each(function() {
				const row = $(this);
				// Apply highlighting only to actual data rows (not the headers)
				if (!row.hasClass('dtrg-group') && !row.hasClass('table-dark') && !row.hasClass(
						'table-secondary')) {
					row.toggleClass('table-primary', checked);
				}
			});

			// Update summary and action buttons
			setTimeout(updateGlobalSummary, 50);
			if ($.fn.DataTable.isDataTable('#flat_commison')) {
				updateActionButtons();
			}
		});

		// Handle "Select All" checkbox for range commission table
		$('#selectAllRange').on('change', function() {
			const checked = this.checked;
			const $table = $('#range_commison');

			// Select/deselect ALL checkboxes: Date headers, Ticket groups, and Individual rows
			$table.find('.date-select, .ticket-select, .row-select').prop('checked', checked);

			// Handle row highlighting for individual service rows
			$table.find('tbody tr').each(function() {
				const row = $(this);
				// Apply highlighting only to actual data rows
				if (!row.hasClass('dtrg-group') && !row.hasClass('table-dark') && !row.hasClass(
						'table-secondary')) {
					row.toggleClass('table-primary', checked);
				}
			});

			// Update summary and action buttons
			setTimeout(updateGlobalSummary, 50);
			if ($.fn.DataTable.isDataTable('#range_commison')) {
				updateActionButtons();
			}
		});


		let table_flat, table_range;
		let combinedCommissionData = []; // Shared data source for merged view

		// Workflow mapping: which buttons are allowed for each status
		const workflow = {
			'Draft': ['approve'],
			'Active': ['backToDraft'],
			'Approved': ['verify'],
			'Verified': ['pending'],
			'Void': ['void'],
			'Return': ['pending'],
			'Inactive': ['void']
		};






		// Add targetDate to the parameters
function terapist_info(employeeId, targetDate = null, clickedElement = null) {
  // --- HIGHLIGHT MAIN TABLE (Classic Focus) ---
  $('#commission_table_main tbody tr').removeClass('classic-focus');
  $('td').removeClass('bg-warning text-white font-weight-bold');
  $('tr').removeClass('table-primary');

  // Highlight the correct row in the main commission table
  if (employeeId) {
      const $selectedRow = $(`#commission_table_main tbody tr[data-employee-id="${employeeId}"]`);
      if ($selectedRow.length) {
          $selectedRow.addClass('classic-focus');
      }
  }
  blockUI(cardSection, 'Loading Commission...');

  combinedCommissionData = []; // For merged view

  // --- HIGHLIGHT MAIN TABLE ---
  $('td').removeClass('bg-warning text-white font-weight-bold');
  $('tr').removeClass('table-primary');

  if (clickedElement) {
    $(clickedElement).closest('td').addClass('bg-warning text-white font-weight-bold');
    $(clickedElement).closest('tr').addClass('table-primary');
  }

  const modal = $('#commmision_info_modal');
  // $('#VerifyButton, #backToDraftButton, #approveButton,#voidButton, #pendingButton, #undovoidButton').hide();
    // handleLargeScreenZoom('#commmision_info_modal');
  // handleLargeScreenZoom_commmision_info_modal('#commmision_info_modal');
  global_employe_id = employeeId;
  global_month = currentMonth;
  const commissionInfoRequestData = getCommissionTableRequestData(getSelectedCommissionYear(), currentMonth);

  $.ajax({
    url: `/employee_commision_show_information/${employeeId}/${currentMonth}`,
    method: 'GET',
    data: commissionInfoRequestData,
    beforeSend: function() {
      blockUI(cardSection, 'Opening Commissions Please Wait...');
    },
    complete: function() {
      unblockUI(cardSection);
    },
    success: function(response) {
      if (response.status !== 'success') {
        toastr.error(response.message);
        unblockUI(modal);
        return;
      }

      setminilog(response.actions, '#commision_minilog');
      // var selectedMonth =  $('#selected_year_month').val();
      var selectedMonthText = $('#selected_year_month option:selected').text().trim();
      const statusMap = {
        Verified: 'text-primary',
        Pending: 'text-warning',
        Approved: 'text-success',
        Draft: 'text-secondary',
        Waiting: 'text-warning'
      };

      const statusClass = statusMap[response.generalStatus] || 'text-muted';

      $('#commision_info_status')
        .removeClass(Object.values(statusMap).join(' ') + ' text-muted')
        .addClass(statusClass)
        .html(`<b>${response.generalStatus || 'N/A'}</b>`);
      // Fill header info
      $('#commision_name_parent').text(response.employee.fullname);
      $('#commision_id_parent').text(response.employee.employee_id);

      const commissionMonthLabel = response.commissionMonthLabel || selectedMonthText;
      const commissionDateRangeLabel = response.commissionDateRangeLabel
        ? `${response.commissionDateRangeLabel} (${commissionMonthLabel})`
        : commissionMonthLabel;

      $('#full_screen_emp_name').text(response.employee.fullname);
      $('#full_screen_date').text('Date : ' + commissionDateRangeLabel);
      $('#commision_date_info').text(commissionDateRangeLabel);
      $('#commision_remark_info').text(response.employee.remark);

      // Prepare combined data for merged view
      combinedCommissionData = [];
      response.commision_details_flat.forEach(item => {
        combinedCommissionData.push({...item, type: 'Flat'});
      });
      response.commision_details_range.forEach(item => {
        combinedCommissionData.push({...item, type: 'Range'});
      });

      $('#commmision_info_modal').modal({
        backdrop: 'static',
        keyboard: false
      });
      $('#approveButton_master, #undoapproveButton_master, #amendCommissionBtn').hide();

      // Initialize View Switcher
      $('#floating_view_switcher').removeClass('d-none');
      $('#btn_merged_view').addClass('active');
      $('#btn_split_view, #btn_tab_view').removeClass('active');

      const initializeCommissionInfoDefaultView = function() {
        const h = "450px";
        initTable('#flat_commison', response.commision_details_flat, h, 'flat',
          employeeId);
        initTable('#range_commison', response.commision_details_range, h, 'range',
          employeeId);

        // Enable row focus & highlight
        enableRowFocusHighlight('#flat_commison');
        enableRowFocusHighlight('#range_commison');
        calculatePricing('flat');
        calculatePricing('range');
        updateLegendStatusCounts('flat');
        updateLegendStatusCounts('range');

        // Let the split tables finish their first draw, then activate merged view
        // through the same path as a user click.
        setTimeout(() => {
          $('#btn_merged_view').trigger('click');
        }, 120);

        // --- HIGHLIGHT DATA GROUP START ---
        if (targetDate) {
          setTimeout(() => {
              const $modalBody = $('#commmision_info_modal .modal-body');

              // 1. Force modal body to top first to reset calculations
              $modalBody.scrollTop(0);

              // 2. Clear and find matches
              $('.collapsible-item').removeClass('highlight-data-group');
              const $matchingRows = $('.collapsible-item').filter(function() {
                return $(this).find('.ticket-select').attr(
                  'data-date') === targetDate;
              });

              if ($matchingRows.length > 0) {
                $matchingRows.addClass('highlight-data-group');

                // 3. Precise Math:
                // Target Row's distance from document top MINUS Modal Body's distance from document top
                const $firstMatch = $matchingRows.first();
                const offsetTop = $firstMatch.offset().top - $modalBody
                  .offset().top;

                // // 4. Perform the scroll on the Modal Body ONLY
                // $modalBody.stop().animate({
                //     scrollTop: offsetTop - 20 // 20px buffer so it's not touching the top edge
                // }, 800);
              }
            },
            800
          ); // 800ms delay is safer to ensure DataTables has finished drawing its scroll container
        }
        // --- HIGHLIGHT DATA GROUP END ---

        // --- HIGHLIGHT DATA GROUP END ---
        checkAmendButtonVisibility();
        updateGlobalSummary();

        // ----------------------------
        // ADD CALCULATION HERE
        // ----------------------------

        // $('#summery_div-commison').html(summaryHtml); // (using your summary logic)

      };

      modal.off('shown.bs.modal.defaultMergedView');
      if (modal.hasClass('show')) {
        initializeCommissionInfoDefaultView();
      } else {
        modal.one('shown.bs.modal.defaultMergedView', initializeCommissionInfoDefaultView);
        modal.modal('show');
      }

		$('#btn_merged_view').trigger('click');
      // $('#addServiceCommission').modal({
      //     backdrop: 'static', // prevent outside click close
      //     keyboard: false     // prevent ESC key close
      // });
        // === FIX: Restore main table hover + focus styles after modal closes ===
        $('#commmision_info_modal').one('hidden.bs.modal', function () {
            // Re-apply focus class to the previously selected employee row
            restoreMainTableFocus(global_employe_id || selectedEmployeeId);

            // Re-bind hover and click events on the main table (safety)
            rebindMainTableEvents();
        });
    }
  });


}
function initTable(selector, data, dynamicHeight, tableType, employeeId, toCheck = []) {
   tableType = tableType.toLowerCase(); // ✅ ADD THIS LINE
  const $table = $(selector);
    const $tbody = $table.find('tbody');
    if ($table.length === 0) return null;

    const tableId = selector.replace('#', '');
    if ($.fn.DataTable.isDataTable($table)) {
        $table.DataTable().destroy();
    }
    $tbody.empty();

    // Sort data by date ascending (oldest first)
    data.sort((a, b) => {
        // 1. Sort by Date Ascending
        const dateA = new Date(a.date);
        const dateB = new Date(b.date);
        if (dateA > dateB) return 1;
        if (dateA < dateB) return -1;

        // 2. If dates are equal, sort by Ticket Number (as strings or numbers)
        const ticketA = String(a.tiket_number || '');
        const ticketB = String(b.tiket_number || '');
        return ticketA.localeCompare(ticketB);
    });

    // 1. PRE-CALCULATE TOTALS
    const ticketTotals = {};
    const dateTotals = {};

    data.forEach(r => {
        const dSafe = r.date.replace(/[^a-zA-Z0-9]/g, '');
        const tSafe = (r.tiket_number || 'none').replace(/[^a-zA-Z0-9]/g, '');
        const tKey = `${tableId}-${dSafe}-${tSafe}`;
        const dKey = `${tableId}-${dSafe}`;

        const price = parseFloat(r.price || 0);
        const comRate = parseFloat(r.commison || 0);
        const snapshotComm = r.approved_commission_amount !== undefined && r.approved_commission_amount !== null && r.approved_commission_amount !== ''
            ? parseFloat(r.approved_commission_amount)
            : null;

        let calcComm = 0;
        if (snapshotComm !== null && !Number.isNaN(snapshotComm)) {
            calcComm = snapshotComm;
        } else if (r.commission_type === 'Flat') {
            calcComm = (price * comRate) / 100;
        }

        if (!ticketTotals[tKey]) ticketTotals[tKey] = {
            price: 0,
            comm: 0,
            rateSum: 0,
            hasRange: false,
            serviceCount: 0 // Initialize service count
        };
        ticketTotals[tKey].price += price;
        ticketTotals[tKey].comm += calcComm;
        ticketTotals[tKey].rateSum += comRate;
        if (r.commission_type === 'Range' && (snapshotComm === null || Number.isNaN(snapshotComm))) ticketTotals[tKey].hasRange = true;

        if (!dateTotals[dKey]) dateTotals[dKey] = {

            price: 0,
            comm: 0,
            rateSum: 0,
            hasRange: false
        };
        dateTotals[dKey].price += price;
        dateTotals[dKey].comm += calcComm;
        dateTotals[dKey].rateSum += comRate;
        if (r.commission_type === 'Range' && (snapshotComm === null || Number.isNaN(snapshotComm))) dateTotals[dKey].hasRange = true;
        ticketTotals[tKey].serviceCount++; // Increment service count for each service in the ticket
    });

    // 2. INJECT INDIVIDUAL ROWS
    data.forEach((r, idx) => {
        const dSafe = r.date.replace(/[^a-zA-Z0-9]/g, '');
        const tSafe = (r.tiket_number || 'none').replace(/[^a-zA-Z0-9]/g, '');
        const tUID = `${tableId}-ticket-${dSafe}-${tSafe}`;
        const price = parseFloat(r.price || 0);
        const comRate = parseFloat(r.commison || 0);
        const snapshotComm = r.approved_commission_amount !== undefined && r.approved_commission_amount !== null && r.approved_commission_amount !== ''
            ? parseFloat(r.approved_commission_amount)
            : null;

        // Check if this row belongs to a ticket that should be kept checked
        const shouldBeChecked = toCheck.some(t => t.ticket == r.tiket_number && t.date == r.date);
        const checkedAttr = shouldBeChecked ? 'checked' : '';

        let commDisplay = "";
        let rawCommVal = 0;

        if (snapshotComm !== null && !Number.isNaN(snapshotComm)) {
            rawCommVal = snapshotComm;
            commDisplay = `<span class="badge badge-pill badge-light border text-secondary">${rawCommVal.toFixed(2)}</span>`;
        } else if (r.commission_type === 'Range') {
            commDisplay = `---`;
            rawCommVal = 0;
        } else {
            rawCommVal = ((price * comRate) / 100);
            commDisplay = `<span class="badge badge-pill badge-light border text-secondary">${rawCommVal.toFixed(2)}</span>`;
        }

        const tooltipText = r.commission_type === 'Range' ?
            'Service Unit Price − (Commission % / 100)' :
            'Service Unit Price − Ingredient (Commission % / 100)';

        // Logic to hide the commission column cell
        const hideStyle = (tableType === 'range') ? 'd-none' : '';

        $tbody.append(`
            <tr class="data-row collapsible-item ${tableId}-date-child-${dSafe} ${tUID}">
                <td style="border-left: none; border-bottom: none;">
                   <input type="checkbox" class="row-select" ${checkedAttr}
                   style="opacity: 0; position: absolute; z-index: -1;"
                   data-price="${price}"
                   data-comm="${rawCommVal}"
                   data-rate="${comRate}"
                   data-status="${r.com_status}">
                </td>
                <td>${idx + 1}</td>
                <td style="display:none">${r.date}</td>
                <td>${r.service_name}</td>
                <td> ${r.terapist_type}</td>
                <td style="display:none">${r.tiket_number || ''}</td>
                <td>
                  <i class="fa-solid fa-circle-info text-dark"
                    style="font-size:11px; cursor:pointer; margin-left:4px; position:relative;"
                    onmouseenter="this.children[0].style.visibility='visible'; this.children[0].style.opacity='1'; this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';"
                    onmouseleave="this.children[0].style.opacity='0'; this.children[1].style.opacity='0'; setTimeout(()=>{this.children[0].style.visibility='hidden'; this.children[1].style.visibility='hidden'},300);">
                    <span style="visibility:hidden; opacity:0; transition:all .3s; position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:8px; background:#1a1a1a; color:white; padding:10px 14px; border-radius:8px; font-size:13px; white-space:nowrap; z-index:9999; box-shadow:0 4px 15px rgba(0,0,0,0.4); pointer-events:none;">
                      ${tooltipText}
                    </span>
                    <span style="visibility:hidden; opacity:0; transition:all .3s; position:absolute; top:100%; left:50%; transform:translateX(-50%); margin-top:0; pointer-events:none; z-index:9999;">
                      <div style="width:0; height:0; border-left:8px solid transparent; border-right:8px solid transparent; border-bottom:8px solid #1a1a1a;"></div>
                    </span>
                  </i>
                  ${price.toFixed(2)}
                </td>
                <td>${r.commission_type === 'Range' ? 'Range' : comRate + '%'}</td>
                <td class="text-center ${hideStyle}">${commDisplay}</td>
            </tr>
        `);
    });

    return $table.DataTable({
        paging: false,
        searching: true,
        info: false,
        scrollY: dynamicHeight,
        scrollCollapse: true,
        autoWidth: false,
        columnDefs: [{
            targets: [2, 5],
            visible: false
        }],
        drawCallback: function() {
            $(this.api().table().header()).hide();
            const api = this.api();
            const rows = api.rows({ page: 'current' }).nodes();
            let lastDate = null,
                lastTicket = null;
            let ticketRowCounter = 1;

            api.column(2, { page: 'current' }).data().each(function(date, i) {
                const rowData = data[i];
                const ticket = rowData.tiket_number || 'No Ticket';
                const dSafe = date.replace(/[^a-zA-Z0-9]/g, '');
                const tSafe = ticket.replace(/[^a-zA-Z0-9]/g, '');
                const tKey = `${tableId}-${dSafe}-${tSafe}`;
                const tUID = `${tableId}-ticket-${dSafe}-${tSafe}`;
                const dateGroupClass = `${tableId}-date-child-${dSafe}`;

                const shouldBeChecked = toCheck.some(t => t.ticket == ticket && t.date == date);
                const checkedAttr = shouldBeChecked ? 'checked' : '';

                // --- DATE HEADER (STAYS THE SAME) ---
                // --- DATE HEADER ---
                if (lastDate !== date) {
                    const dT = dateTotals[`${tableId}-${dSafe}`];

                    // Calculate unique tickets for THIS date
                    const uniqueTicketsForDay = data.filter(d => d.date === date)
                        .map(d => d.tiket_number)
                        .filter((value, index, self) => self.indexOf(value) === index)
                        .length;

                    // Logic: Only show Commission Amount span if it's NOT a range table
                    const dailyCommSpan = (tableType !== 'range') ?
                        `<span class="badge badge-outline-dark" style="border: 1px solid #ffffff66; color:#000;">
                            Daily Commission Amount: ${dT.comm.toFixed(2)}
                        </span>` : '';

                    $(rows).eq(i).before(`
                        <tr class="no-hover">
                            <td colspan="10" class="py-1" style="color: #000;">
                                <input type="checkbox" class="date-select"  data-target-group="${dateGroupClass} " style="opacity:0;display:none; position:absolute; z-index:-1;">
                                <span class="toggle-date-group merged-date-toggle">
                                    <span class="merged-date-left">
                                        <i class="fa-solid fa-calendar-days mr-1"></i>
                                        <b>${date}</b>
                                    </span>

                                    <span class="merged-date-summary">
                                        <span class="badge badge-outline-dark" style="border: 1px solid #ffffff66; color:#000;">
                                            Daily Amount: ${dT.price.toFixed(2)}
                                        </span>

                                        ${dailyCommSpan}

                                        <span class="badge badge-outline-dark" style="border: 1px solid #ffffff66; color:#000;">
                                            Daily Tickets #: ${uniqueTicketsForDay}
                                        </span>
                                    </span>

                                    <span class="merged-date-right"><i class="fa-solid fa-chevron-down"></i></span>
                                </span>
                            </td>
                        </tr>
                    `);
                    lastDate = date;
                    lastTicket = null;
                }

                // --- TICKET HEADER (STAYS THE SAME) ---
                if (lastTicket !== ticket) {
                    ticketRowCounter = 1;
                    const successStatuses = ['Active', 'Reviewed', 'Confirmed', 'Submitted', 'Paid', 'Added', 'Created', 'Approved'];
                    const dangerStatuses = ['Void', 'Void(Draft)', 'Void(Verified)', 'Void(Confirmed)', 'Void(Approved)', 'Inactive','Void(Pending)'];
                    const warningStatuses = ['Updated','Pending' ,'Edited', 'Invoice Pending', 'Check-in, for Triage', 'Undo Checkin', 'Back to Verified'];
                    const primaryStatuses = ['In Progress', 'Verify', 'Assigned Physician, for Triage', 'Assigned Physician', 'Verified', 'for Treatment'];

                    const status = rowData.com_status || 'Pending';
                    let statusColor = 'text-secondary';
                    if (successStatuses.includes(status)) statusColor = 'text-success';
                    else if (dangerStatuses.includes(status)) statusColor = 'text-danger';
                    else if (warningStatuses.includes(status)) statusColor = 'text-warning';
                    else if (primaryStatuses.includes(status)) statusColor = 'text-primary';

                    const tT = ticketTotals[tKey];
                    const commSpanId = `comm-span-${tKey}`;
                    let ticketCommFinal;

                    if (is_merged == 1) {
                        // ✅ Merged view → always numeric (NO Range async)
                        ticketCommFinal = `<span>${(parseFloat(tT.comm) || 0).toFixed(2)}</span>`;
                    } else {
                        // ✅ Normal behavior
                        ticketCommFinal = tT.hasRange
                            ? `<span id="${commSpanId}" class="text-info">...</span>`
                            : `<span>${(parseFloat(tT.comm) || 0).toFixed(2)}</span>`;
                    }

                    if (tT.hasRange) {
                        setTimeout(() => {
                            get_commission_range_for_total(tT.price, rowData.service_id, commSpanId);
                        }, 0);
                    }

                    // Variable to hide the "Commission Amount" column header
                    const hideHeaderStyle = (tableType === 'range') ? 'd-none' : '';

                    $(rows).eq(i).before(`
                        <tr class="table-light no-hover collapsible-item ${dateGroupClass} ticket-group-row" tabindex="0">
                            <td colspan="10">
                                <div class="row">

                                  <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2">
                                    <input type="checkbox" class="ticket-select" ${checkedAttr} data-target-rows="${tUID}" data-ticket="${ticket}" data-date="${date}" data-status="${status}">

                                    <small><strong>Ticket: ${ticket}</strong></small>
                                  </div>
                                  <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2">
                                    <small>TP: <b>${tT.price.toFixed(2)}</b></small>
                                  </div>
                                  <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2">
                                    <small>Comm: <b>${ticketCommFinal}</b></small>
                                  </div>
                                  <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2">
                                    <small>Services: <b>${tT.serviceCount}</b></small>
                                  </div>
                                  <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2">
                                    <small><span class="font-weight-bold ${statusColor}"><b>${status}</b></span></small>
                                  </div>


                                  <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2" style="display:inline;">
                                    @can('Commission-Edit')
                                    <a class="edit-ticket-btn text-primary mr-1" data-ticket="${ticket}" data-date="${date}" style="cursor:pointer;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    @endcan
                                    <a class="action-log-ticket-btn text-info" data-ticket="${ticket}" data-date="${date}" style="cursor:pointer;">
                                        <i class="fa-regular fa-circle-info"></i>
                                    </a>

                                    <a href="javascript:void(0);" class="toggle-ticket text-secondary" data-target="${tUID}">
                                        &nbsp<i class="fa-solid fa-chevron-down"></i>
                                    </a>
                                  </div>
                                </div>




                                </div>
                            </td>
                        </tr>
                        <tr class="ticket-sub-header ${dateGroupClass} ${tUID}" style="background:#f8f9fa;">
                            <th style="width:3%"></th>
                            <th>#</th>
                            <th style="display:none">Date</th>
                            <th>Service</th>
                            <th>Therapist</th>
                            <th style="display:none">Ticket #</th>
                            <th>Unit Price</th>
                            <th>Commision %</th>
                            <th class="${hideHeaderStyle}">Commision Amount</th>
                        </tr>
                    `);
                    lastTicket = ticket;
                } else {
                    ticketRowCounter++;
                }
                $(rows).eq(i).find('td:eq(1)').text(ticketRowCounter);
            });

            updateLegendStatusCounts('flat');
            updateLegendStatusCounts('range');
            updateLegendStatusCounts('merged');
            updateMergedLegend();
            calculatePricing('flat');
            calculatePricing('range');
            checkAmendButtonVisibility();
            restoreMainTableFocus(selectedEmployeeId);
            // At the very end of drawCallback:
            setTimeout(() => {
                updateActionButtons();
            }, 100);
        }
    });

}


$(document).on('click', '.ticket-group-row', function(e) {
    e.stopPropagation();

    // Ignore clicks on checkbox, buttons, links, or icons
    if ($(e.target).is('input[type="checkbox"], button, a, i.fa')) {
        return;
    }

    const $row = $(this);
    const targetClass = $row.find('.ticket-select').data('target-rows');

    if (!targetClass) return;

    // === CRITICAL FIX: Scope to the current table only ===
    const $table = $row.closest('table');

    // Toggle only the service rows of THIS specific ticket
    $table.find(`.${targetClass}`).toggle();

    // Optional: Toggle chevron icon inside the ticket header
    const $icon = $row.find('.toggle-ticket i, .fa-chevron-down, .fa-chevron-up');
    if ($icon.length) {
        $icon.toggleClass('fa-chevron-down fa-chevron-up');
    }

    // Keep your focus styling
    $row.focus();
});


function updateLegendStatusCounts(tableType) {
    const tableConfig = {
        flat:   { prefix: '#flat_container',  tableId: '#flat_commison' },
        range:  { prefix: '#range_container', tableId: '#range_commison' },
        merged: { prefix: '#merged_view',     tableId: '#merged_commison' }
    };
    const cfg = tableConfig[tableType];
    if (!cfg) return;
    const prefix = cfg.prefix;
    const tableId = cfg.tableId;

    let counts = {
        'Draft': 0,
        'Pending': 0,
        'Verified': 0,
        'Approved': 0,
        'Void': 0
    };

    // Count tickets
    $(`${tableId} .ticket-select`).each(function() {
        let status = ($(this).data('status') || '').toString().trim();

        if (status === 'Void' ||
            status === 'Void(Draft)' ||
            status === 'Void(Verified)' ||
            status === 'Void(Confirmed)' ||
            status === 'Void(Approved)' ||
            status === 'Void(Pending)') {
            counts['Void']++;
        }
        else if (status === 'Draft' || status === 'Back to Draft') {
            counts['Draft']++;
        }
        else if (status === 'Pending') {
            counts['Pending']++;
        }
        else if (status === 'Verified' || status === 'Back to Verified') {
            counts['Verified']++;
        }
        else if (status === 'Approved' || status === 'Active' || status === 'Paid') {
            counts['Approved']++;
        }
    });

    // Update labels
    if (tableType === 'merged') {
        $('#draft_merged').text(counts['Draft']);
        $('#pending_merged').text(counts['Pending']);
        $('#verified_merged').text(counts['Verified']);
        $('#approved_merged').text(counts['Approved']);
        $('#void_merged').text(counts['Void']);
    } else {
        $(`${prefix} #draft_${tableType}`).text(counts['Draft']);
        $(`${prefix} #pending_${tableType}`).text(counts['Pending']);
        $(`${prefix} #verified_${tableType}`).text(counts['Verified']);
        $(`${prefix} #approved_${tableType}`).text(counts['Approved']);
        $(`${prefix} #void_${tableType}`).text(counts['Void']);
    }

    // === FIX: Only make Void red when there are actual Void tickets ===
    const $voidBadge = tableType === 'merged'
        ? $('#void_merged').closest('span.badge')
        : $(`${prefix} #void_${tableType}`).closest('span.badge');

    if (counts['Void'] >= 0) {
        $voidBadge.addClass('text-danger');        // Make text red
        $voidBadge.css('background-color', '');    // Remove any forced white if needed
    } else {
        $voidBadge.removeClass('text-danger');     // Remove red color
        // Optional: force normal light style when zero
        $voidBadge.css({
            'background-color': '#f8f9fa',
            'color': '#6c757d'
        });
    }
}

function updateMergedLegend() {
    const tableId = '#merged_commison';
    if ($(tableId).length === 0) return;

    let qty = 0;
    let totalPrice = 0;
    let totalCommission = 0;

    let counts = {
        'Draft': 0,
        'Pending': 0,
        'Verified': 0,
        'Approved': 0,
        'Void': 0
    };

    $(`${tableId} .row-select`).each(function() {
        const price = parseFloat($(this).data('price')) || 0;
        const rate = parseFloat($(this).data('rate')) || 0;
        const comm = parseFloat($(this).data('comm'));

        qty++;
        totalPrice += price;
        totalCommission += isNaN(comm) ? (price * rate / 100) : comm;
    });

    $(`${tableId} .ticket-select`).each(function() {
        let status = ($(this).data('status') || '').toString().trim();

        if (status === 'Void' ||
            status === 'Void(Draft)' ||
            status === 'Void(Verified)' ||
            status === 'Void(Confirmed)' ||
            status === 'Void(Approved)' ||
            status === 'Void(Pending)') {
            counts['Void']++;
        } else if (status === 'Draft' || status === 'Back to Draft') {
            counts['Draft']++;
        } else if (status === 'Pending') {
            counts['Pending']++;
        } else if (status === 'Verified' || status === 'Back to Verified') {
            counts['Verified']++;
        } else if (status === 'Approved' || status === 'Active' || status === 'Paid') {
            counts['Approved']++;
        }
    });

    $('#qty_merged').text(qty);
    $('#price_merged').text(totalPrice.toFixed(2));
    $('#cm_merged').text(totalCommission.toFixed(2));
    $('#draft_merged').text(counts['Draft']);
    $('#pending_merged').text(counts['Pending']);
    $('#verified_merged').text(counts['Verified']);
    $('#approved_merged').text(counts['Approved']);
    $('#void_merged').text(counts['Void']);
}
// Make Void badges clickable for bulk selection
$(document).on('click', '.badge:contains("Void:")', function() {
    let tableType = 'range';
    if ($(this).closest('#flat_container').length) {
        tableType = 'flat';
    } else if ($(this).closest('#merged_view').length) {
        tableType = 'merged';
    }
    const tableSelector =
        tableType === 'flat' ? '#flat_commison' :
        tableType === 'range' ? '#range_commison' : '#merged_commison';

    let allVoidSelected = true;

    $(`${tableSelector} .ticket-select`).each(function() {
        const status = ($(this).data('status') || '').toString().trim();
        if (status.startsWith('Void')) {
            if (!$(this).is(':checked')) allVoidSelected = false;
        }
    });

    const shouldCheck = !allVoidSelected;

    $(`${tableSelector} .ticket-select`).each(function() {
        const status = ($(this).data('status') || '').toString().trim();
        if (status.startsWith('Void')) {
            $(this).prop('checked', shouldCheck).trigger('change');
        }
    });

    setTimeout(() => {
        updateActionButtons();
        updateGlobalSummary();
        updateLegendStatusCounts('merged');
        updateMergedLegend();
    }, 50);
});
function checkAmendButtonVisibility() {

    const amendBtn = $('#amendCommissionBtn');
    const undoBtn = $('#undoapproveButton_master');
    const approveBtn = $('#approveButton_master');


    // Reset visibility first
    amendBtn.hide().removeClass('d-none');
    undoBtn.hide().removeClass('d-none');
    approveBtn.hide().removeClass('d-none');

    setTimeout(() => {
        const $allTickets = $('.ticket-select');
        if ($allTickets.length === 0) return;

        let statuses = [];
        $allTickets.each(function() {
            const status = ($(this).attr('data-status') || '').toLowerCase().trim();
            statuses.push(status);
        });

        const allApproved = statuses.length > 0 && statuses.every(s => s === 'approved');
        const allVerified = statuses.length > 0 && statuses.every(s => s === 'verified');


        if (allApproved) {
            // All tickets are Approved → Show Amend + Undo
            amendBtn.attr('style', 'display: inline-block !important');
            undoBtn.attr('style', 'display: inline-block !important');

            $('#commision_info_status')
                .removeClass('text-primary text-warning text-success text-secondary text-danger text-muted')
                .addClass('text-success')
                .html('<b>Approved</b>');

        }else if (allVerified) {
            // All tickets are Verified → Show Amend + Approve
            amendBtn.attr('style', 'display: inline-block !important');
            approveBtn.attr('style', 'display: inline-block !important');

            $('#commision_info_status')
                .removeClass('text-primary text-warning text-success text-secondary text-danger text-muted')
                .addClass('text-warning')
                .html('<b>Waiting</b>');
        }
         else {
            // Not all are Approved → Show Amend + Approve (Waiting state)
            amendBtn.attr('style', 'display: inline-block !important');
            approveBtn.attr('style', 'display: inline-block !important');

            $('#commision_info_status')
                .removeClass('text-warning text-success text-secondary text-danger text-muted')
                .addClass('text-warning')
                .html('<b>Waiting</b>');
        }

        if (typeof Waves !== 'undefined') {
            Waves.displayEffect();
        }
    }, 400);
}

		// ------------------------------
		// GLOBAL CALCULATION FUNCTION
		// ------------------------------
   var flat_am = 0, range_am = 0 ,flat_zero = null ,range_zero = null;

		function setCommissionValueLoading(prefix, isLoading) {
			const labelMap = {
				flat: '#flat_commion_calc_Lbl, #flat_infoCommisonLbl',
				range: '#range_infonumberofItemsLbl, #range_infoCommisonLbl'
			};

			$(labelMap[prefix] || '').toggleClass('commission-value-loading', isLoading);
		}

		function calculatePricing(prefix) {
			setCommissionValueLoading(prefix, true);

			let subtotal = 0;
			let sumCommissionRate = 0;
			let count = 0;
			const amendIcon = '<i class="fa-solid fa-check-double ms-2" style="color:green;"></i>';

			// Calculate subtotal and avg commission rate
			$(`#${prefix}_commison .ticket-select`).each(function() {
				let ticketStatus = ($(this).data('status') || '').toString().trim().toLowerCase();
				let status = ticketStatus;

				if (globale_authorization_status) {
					const globalStatus = globale_authorization_status.toString().trim().toLowerCase();
					if (globalStatus === 'verified' || globalStatus === 'approved') {
						status = globalStatus;
					}
				}

				if (status !== 'verified' && status !== 'approved'  && status !=='pending' && status !=='draft') return;

				const targetRows = $(this).data('target-rows');
				$(`.${targetRows}`).find('.row-select').each(function() {
					const price = parseFloat($(this).data('price')) || 0;
					const rate = parseFloat($(this).data('rate')) || 0;
					subtotal += price;
					sumCommissionRate += rate;
					count++;
				});
			});


			var avgCommissionRate = count > 0 ? sumCommissionRate / count : 0;
			var totalCommission = subtotal * (avgCommissionRate.toFixed(2) / 100);

      if(prefix === 'flat'){
        let subtotal = 0;
        let total_commission_dollars = 0;
        let count_for_weighted = 0;

        $('#flat_commison .ticket-select').each(function() {
            const targetRows = $(this).data('target-rows');

            $(`.${targetRows}`).find('.row-select').each(function() {
                const price = parseFloat($(this).data('price')) || 0;
                const rate = parseFloat($(this).data('rate')) || 0;

                // 1. Calculate row commission WITHOUT rounding yet
                const row_commission = price * (rate / 100);

                // 2. Add to running totals
                subtotal += price;
                total_commission_dollars += row_commission;
                count_for_weighted++;
            });
        });

        // 3. Derived Global Percentage (For display only)
        // Use this to show the rate, but NOT to calculate the total money
        const global_average_rate = subtotal > 0
            ? (total_commission_dollars / subtotal) * 100
            : 0;
        avgCommissionRate = Number(global_average_rate).toFixed(4); // Update the global variable for display in the UI
        totalCommission = Number(total_commission_dollars.toFixed(2)); // Update the global variable for display in the UI
        // 4. Output
        // This will now show your exact 4,022.19
        console.log("Exact Sum of Commissions:", total_commission_dollars.toFixed(2));
        console.log("Global Percentage (rounded):", global_average_rate.toFixed(4) + "%");

        // alert(
        //     "Total Items: " + count_for_weighted + "\n" +
        //     "Subtotal: " + subtotal.toFixed(2) + "\n" +
        //     "Exact Commission: " + total_commission_dollars.toFixed(2) + "\n" +
        //     "Effective Rate: " + global_average_rate.toFixed(2) + "%"
        // );
        function removeAllTooltips() {
          $('.custom-tootip-add-commistion').remove();
        }

        $('body').on('mouseenter', '.info-icon-global-commition', function() {
            removeAllTooltips();

            const displayComm = typeof total_commission_dollars !== 'undefined'
                ? total_commission_dollars.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})
                : "0.00";

            const displaySub = typeof subtotal !== 'undefined'
                ? subtotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})
                : "0.00";

            const displayRate = typeof global_average_rate !== 'undefined'
                ? global_average_rate.toFixed(4)
                : "0.00";

            const formulaText = `
                <div class="tooltip-hook"></div>
                <div style="margin-bottom: 2px;"><strong>Weighted Average Formula:</strong></div>
                <div style="margin-bottom: 4px; color: #bbb;">(Total Commission / Subtotal) × 100</div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span>(${displayComm} / ${displaySub}) × 100</span>
                    <i class="fa-solid fa-right-long" style="color: #4ade80; font-size: 10px;"></i>
                    <strong>${displayRate}%</strong>
                </div>
            `;

            const offsetX = parseInt($(this).attr('data-tooltip-offset-x')) || 0;
            const tooltip = $(`<div class="custom-tootip-add-commistion">${formulaText}</div>`);

            $('body').append(tooltip);

            const offset = $(this).offset();

            // Position the tooltip slightly lower to make room for the hook
            tooltip.css({
                top: offset.top + 30,
                left: offset.left - (tooltip.outerWidth() / 2) + 10 + offsetX,
                position: 'absolute'
            });
        });

        $('body').on('mouseleave', '.info-icon-global-commition', function() {
            removeAllTooltips();
        });
      }

      // alert(subtotal_weighted_commition);

			const vat = subtotal * 0.15;
			const grandTotal = subtotal + vat;

			// Update UI for totals
			$(`#${prefix}_subtotal_serviceLbl`).text(subtotal.toLocaleString(undefined, {
				minimumFractionDigits: 2
			}));
			$(`#${prefix}_sub_toptal_repica_cs_lbl`).text(subtotal.toLocaleString(undefined, {
				minimumFractionDigits: 2
			}));
			$(`#${prefix}_sub_toptal_repica_cs_lbl`).text(subtotal.toLocaleString(undefined, {
				minimumFractionDigits: 2
			}));
			$(`#${prefix}_sub_toptal_repica_lbl`).text(subtotal.toLocaleString(undefined, {
				minimumFractionDigits: 2
			}));
			$(`#${prefix}_totalPriceAfterVat_serviceLbl`).text(vat.toLocaleString(undefined, {
				minimumFractionDigits: 2
			}));
			$(`#${prefix}_infograndtotalLbl`).text(grandTotal.toLocaleString(undefined, {
				minimumFractionDigits: 2
			}));
      $(`#${prefix}_infonumberofItemsLbl`).text(avgCommissionRate + '%');
			$(`#${prefix}_infoCommisonLbl`).text(0 + '%');
			$(`#${prefix}_infonumberofItems_cs_Lbl`).text(avgCommissionRate + '%');
			$(`#${prefix}_commion_calc_Lbl`).text(totalCommission);

			// Fetch employee commission for selected month/year
			let empId = global_employe_id;
			let month = parseInt($('#selected_year_month').val(), 10);
			let selectedText = $('#selected_year_month option:selected').text().trim();
			let year = parseInt(selectedText.split(' ').pop(), 10);
			var res_flat_subtotal_ammend = 0,
				res_range_subtotal_ammend = 0;
			if (prefix === 'range') {
				$('#range_infonumberofItems_cs_Lbl').text('N/A');
			}
			if (prefix === 'flat') {
				$('#flat_infonumberofItems_cs_Lbl').text('N/A');
				$('#flat_infoCommisonLbl').text('N/A');
			}
			$.get(`/amend_commision_check/${empId}/${month}/${year}/${subtotal}`, function(res) {

				const commission = res.employees_commistions; // corrected property
				const range = res.range;


				if (commission && (commission.flat_commision_amend !== null || commission.range_commision_amend !==
						null)) {
					// Use existing commission values if they exist, with amend icon


					$('#flat_infonumberofItems_cs_Lbl').html(
						parseFloat(commission.flat_commision_amend || 'N/A').toLocaleString(undefined, {
							minimumFractionDigits: 2
						})
					);

					if (prefix == "flat") {
						res_flat_subtotal_ammend = subtotal * commission.flat_commision_amend;

            flat_am = commission.flat_commision_amend;

            if(flat_am == 0){
              flat_zero = true;
            }
						res_flat_subtotal_ammend = res_flat_subtotal_ammend / 100;
						console.log(res_flat_subtotal_ammend);

						$('#flat_infoCommisonLbl').html( Number(res_flat_subtotal_ammend.toFixed(2)) + amendIcon 	);


					}
					if (prefix == "range") {
						$('#range_infonumberofItems_cs_Lbl').html(
							parseFloat(commission.range_commision_amend || 'N/A').toLocaleString(undefined, {
								minimumFractionDigits: 2
							})
						);

            range_am = commission.range_commision_amend;
            if(range_am == 0){
              range_zero = true;

            }
						var res_range_subtotal_ammend = (subtotal * commission.range_commision_amend) / 100;

						$('#range_infoCommisonLbl').html( Number(res_range_subtotal_ammend.toFixed(2))+amendIcon 	);
						$('#info_range_commition_amend').hide();
						// $('#info_range_commition').hide();

					}
					if (prefix == "range" && range && range.commission !== null) {
						range_service_id_cs = range.range_services_id;

						$('#range_commion_calc_Lbl').html(range.commission.toLocaleString(undefined, {
							minimumFractionDigits: 2
						}));
						var res_range_subtotal = (subtotal * range.commission) / 100;

						$('#range_infonumberofItemsLbl').text(res_range_subtotal);
						$('#info_range_commition_amend').show();
						$('#info_range_commition').show();

					} else {
						// $('#range_infoCommisonLbl').text(Number(res_range_subtotal_ammend));
					}


				} else {
					let currentValue_range

					if (prefix == "range" && range && range.commission !== null) {
						range_service_id_cs = range.range_services_id;
						$('#range_commion_calc_Lbl').text(range.commission.toLocaleString(undefined, {
							minimumFractionDigits: 2
						}));
						var res_range_subtotal = (subtotal * range.commission) / 100;

						$('#range_infonumberofItemsLbl').text(res_range_subtotal);
						currentValue_range = $('#range_infonumberofItemsLbl').text();
						$('#range_infonumberofItemsLbl').html(currentValue_range + ' ' + amendIcon);
						$('#info_range_commition_amend').show();
						$('#info_range_commition').show();

					} else if (prefix == "range") {

						$('#range_infoCommisonLbl').text(Number(res_range_subtotal_ammend));
						$('#info_range_commition_amend').hide();
						// $('#info_range_commition').hide();
					}


					let currentValue_flat = $('#flat_commion_calc_Lbl').text();
					$('#flat_commion_calc_Lbl').html(currentValue_flat + ' ' + amendIcon);

					if (prefix === 'range') {
					}
					// No existing values → use calculated commission
					$(`#${prefix}_infoCommisonLbl`).text(0 + '%');
					$(`#${prefix}_infonumberofItems_cs_Lbl`).text(0 + '%');
          flat_am = 0;
          range_am = 0;
					if (prefix === 'flat') flat_am = 0;
					if (prefix === 'range') range_am = 0;

					if (prefix === 'range') {
						$('#range_infoCommisonLbl').text('N/A');
					}
					if (prefix === 'flat') {
						$('#flat_infonumberofItems_cs_Lbl').text('N/A');
						$('#flat_infoCommisonLbl').text('N/A');
					}

				}

				updateTotalSummary();
			}).always(function() {
				setCommissionValueLoading(prefix, false);
			});
		}



		function updateTotalSummary() {

			const flatSubtotal = parseFloat($('#flat_subtotal_serviceLbl').text().replace(/,/g, '')) || 0;
			const rangeSubtotal = parseFloat($('#range_subtotal_serviceLbl').text().replace(/,/g, '')) || 0;

			const flatTax = parseFloat($('#flat_totalPriceAfterVat_serviceLbl').text().replace(/,/g, '')) || 0;
			const rangeTax = parseFloat($('#range_totalPriceAfterVat_serviceLbl').text().replace(/,/g, '')) || 0;

			const flatGrand = parseFloat($('#flat_infograndtotalLbl').text().replace(/,/g, '')) || 0;
			const rangeGrand = parseFloat($('#range_infograndtotalLbl').text().replace(/,/g, '')) || 0;

			const flatAvg = parseFloat($('#flat_commion_calc_Lbl').text().replace(/,/g, '')) || 0;
			const rangeAvg = parseFloat($('#range_infonumberofItemsLbl').text()) || 0;


			const flatCustom = parseFloat($('#flat_infoCommisonLbl').text().replace(/,/g, '')) || 0;
			const rangeCustom = parseFloat($('#range_infoCommisonLbl').text().replace(/,/g, '')) || 0;

			// Totals
			const subtotalTotal = flatSubtotal + rangeSubtotal;
			const taxTotal = flatTax + rangeTax;
			const grandTotal = flatGrand + rangeGrand;

			const avgTotal = flatAvg + rangeAvg;
			const customTotal = flatCustom + rangeCustom;

			// Display
			$('#total_subtotalLbl').text(subtotalTotal.toFixed(2));
			$('#total_taxLbl').text(taxTotal.toFixed(2));
			$('#total_grandtotalLbl').text(grandTotal.toFixed(2));
			$('#total_avg_commissionLbl').text(avgTotal.toFixed(2));
			$('#total_custom_commissionLbl').text(customTotal.toFixed(2));
		}
		// Toggle individual Ticket details
		// Toggle individual Ticket details
$(document).on('click', '.toggle-ticket', function(e) {
    e.stopPropagation();

    const $icon = $(this).find('i');
    const targetClass = $(this).data('target');   // e.g. "flat-ticket-20260305-ABC123"

    // === KEY FIX: Scope to the SAME TABLE only ===
    const $table = $(this).closest('table');

    // Toggle only rows belonging to THIS ticket inside THIS table
    $table.find(`.${targetClass}`).toggle();

    // Toggle icon
    $icon.toggleClass('fa-chevron-down fa-chevron-up');
});

// ==================== FIXED DATE GROUP TOGGLE ====================
$(document).on('click', '.toggle-date-group', function(e) {
    e.stopImmediatePropagation();   // Important: stop other clicks

    const $icon = $(this).find('i.fa-chevron-down, i.fa-chevron-up');
    const $dateRow = $(this).closest('tr.no-hover');
    const targetGroupClass = $dateRow.find('.date-select').data('target-group');

    if (!targetGroupClass) {
        console.warn('No target-group found on date row');
        return;
    }

    const $table = $dateRow.closest('table');

    // Find ALL elements belonging to this date
    const $allDateChildren = $table.find('.' + targetGroupClass);

    const isVisible = $allDateChildren.first().is(':visible');

    if (isVisible) {
        // COLLAPSE
        $allDateChildren.hide();
        $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // EXPAND - show ticket group headers first
        $allDateChildren.filter('.ticket-group-row').show();
        $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');

        // Optional: Also show service rows (uncomment if you want full expand)
        // $allDateChildren.filter('.data-row, [class*="-ticket-"]').show();
    }
});
		// 3. Ticket Header Selection Logic
		$(document).on('click', '.ticket-select-void', function(e) {
			e.preventDefault();
			const $this = $(this);

			// 1. Find the checkbox in the same row group and check it
			// This ensures 'updateActionButtons' sees this ticket as the active target
			const $row = $this.closest('tr');
			const $checkbox = $row.find('.ticket-select');

			// Uncheck others if you only want to void THIS one,
			// or leave them if you want to allow bulk voiding.
			// $('.ticket-select').prop('checked', false); // Optional: clear others

			$checkbox.prop('checked', true).trigger('change');

			// 2. Trigger the global void button
			// We use a small timeout to ensure the 'change' logic finishes
			// and the button becomes enabled/visible before clicking.
			setTimeout(() => {
				const $voidBtn = $('#voidButton');
				if (!$voidBtn.is(':disabled') && $voidBtn.is(':visible')) {
					$voidBtn.trigger('click');
				} else {
					toastr.error("This ticket status cannot be voided.");
				}
			}, 100);
		});

		function highlightModalRows(targetDate) {

			// 1. Clear previous highlights in the modal
			$('.collapsible-item').removeClass('highlight-data-group');

			// 2. Loop through the group header rows we created in initTable
			$('.collapsible-item').each(function() {
				// Look for the checkbox inside this row which has the data-date
				const rowDate = $(this).find('.ticket-select').attr('data-date');

				if (rowDate === targetDate) {
					$(this).addClass('highlight-data-group');

					// 3. Smooth scroll the modal to this ticket group
					this.scrollIntoView({
						behavior: 'smooth',
						block: 'center'
					});
				}
			});
		}


// ==================== PRESERVE TICKET FOCUS ON MODAL OPEN ====================

let currentlyFocusedTicket = null;   // Global variable to remember focused ticket

// Helper function to save current focused ticket
function saveCurrentFocusedTicket() {
    currentlyFocusedTicket = null;

    // Find the currently highlighted ticket group row
    $('.ticket-group-row').each(function() {
        if ($(this).hasClass('table-primary') ||
            $(this).find('.ticket-select').is(':checked') ||
            $(this).is(':focus')) {

            currentlyFocusedTicket = {
                ticket: $(this).find('.ticket-select').data('ticket'),
                date: $(this).find('.ticket-select').data('date'),
                table: $(this).closest('table').attr('id')  // flat or range
            };
            return false; // stop after finding first focused one
        }
    });
}

// Helper function to restore focus after modal opens/closes
function restoreFocusedTicket() {
    if (!currentlyFocusedTicket) return;

    const { ticket, date, table } = currentlyFocusedTicket;
    const selector = table === 'flat_commison' ? '#flat_commison' : '#range_commison';

    // Find and highlight the ticket group row again
    $(`${selector} .ticket-select[data-ticket="${ticket}"][data-date="${date}"]`)
        .closest('.ticket-group-row')
        .addClass('table-primary')           // or your preferred focus class
        .focus();

    // Optional: also re-check the checkbox if it was checked
    $(`${selector} .ticket-select[data-ticket="${ticket}"][data-date="${date}"]`)
        .prop('checked', true);
}
$('#addServiceCommission').on('hidden.bs.modal', function() {
    setTimeout(restoreFocusedTicket, 300);
});
// ==================== UPDATED CLICK HANDLERS ====================

$(document).on('click', '.edit-ticket-btn', function(e) {
    e.stopPropagation();

    saveCurrentFocusedTicket();   // ← IMPORTANT: Save before opening modal

    const btn = $(this);
    const ticket = btn.data('ticket');
    const date = btn.data('date');

    editTicketDetails(global_employe_id, ticket, date);

    // Restore focus AFTER modal is shown
    $('#addServiceCommission').one('shown.bs.modal', function() {
        setTimeout(restoreFocusedTicket, 300);
    });
});
$(document).on('click', '.action-log-ticket-btn', function(e) {
    e.stopPropagation();

    saveCurrentFocusedTicket();   // ← IMPORTANT: Save before opening modal

    const btn = $(this);
    const ticket = btn.data('ticket');
    const date = btn.data('date');

    accions_commion(global_employe_id, ticket, date);

    // Restore focus AFTER modal is shown
    $('#action-log-universal-modal').one('shown.bs.modal', function() {
        setTimeout(restoreFocusedTicket, 300);
    });
});
// Restore focus when any relevant modal is closed
$('#addServiceCommission, #action-log-universal-modal, #amendServiceCommission').on('hidden.bs.modal', function() {
    setTimeout(() => {
        restoreFocusedTicket();
        updateActionButtons();
    }, 200);
});

		// $(document).on('click', '.edit-ticket-btn', function(e) {
		// 	e.stopPropagation();
		// 	const btn = $(this);
		// 	editTicketDetails(global_employe_id, btn.data('ticket'), btn.data('date'));

		// 	// editTicketDetails(btn.data('empid'), btn.data('ticket'), btn.data('date'));
		// });

		// $(document).on('click', '.action-log-ticket-btn', function(e) {
		// 	e.stopPropagation();
		// 	const btn = $(this);
		// 	let month = $('#selected_year_month').val();

		// 	accions_commion(global_employe_id, $(this).attr('data-ticket'), $(this).attr('data-date'));
		// });
		$(document).on('click', '.amend_log_history', function(e) {

			let month = $('#selected_year_month').val();
			let selectedText = $('#selected_year_month option:selected').text().trim();
			let year = selectedText.split(' ').pop(); // Extracts 2018 or similar

			// Call the dedicated amendment log function
			amendment_history_log(global_employe_id, month, year);
		});

		function accions_commion(empid, ticket, date) {
			$("#action-log-title").html(`<i class="fa-solid fa-history mr-2"></i> Ticket #${ticket} History`);
			$("#action-log-universal-modal").modal('show');

			$("#universal-action-log-canvas").html(
				'<div class="text-center p-3"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');

			$.ajax({
				url: '/commission/get-ticket-logs',
				method: 'GET',
				data: {
					ticket: ticket,
					date: date
				},
				success: function(response) {
					var lidata = '<ul class="timeline mt-3">'; // Opening the timeline list

					if (response.status === 'success' && response.logs.length > 0) {
						$.each(response.logs, function(key, value) {
							var classes = "info"; // Default
							var reasonbody = "";
              // Action Color Mapping (FIXED ORDER)
              if (value.action.includes("Void") || value.action == "Rejected") {
                  classes = "danger";

              } else if (value.action == "Approved" || value.action == "Approval (Bulk)" || value.action == "Approve") {
                  classes = "success";

              } else if (value.action == "Verified" || value.action == "Verify (Bulk)") {
                  classes = "primary";

              } else if (
                  value.action == "Created" ||
                  value.action == "Draft (Bulk)" ||
                  value.action == "Draft" ||
                  value.action.includes("Back to") ||
                  value.action == "Undo Void"
              ) {
                  classes = "secondary";

              } else if (
                  value.action == "Edited" ||
                  value.action == "Pending (Bulk)" ||
                  value.action == "Undo Approve (Bulk)" ||
                  value.action == "Change to Pending"
              ) {
                  classes = "warning";
              }
							// Reason Body Logic
							if (value.reason != null && value.reason != "") {
								reasonbody =
									`<br><span class="text-muted small"><b>Reason:</b> ${value.reason}</span>`;
							}

							// Append Timeline Item
							lidata += `
                        <li class="timeline-item">
                            <span class="timeline-point timeline-point-${classes} timeline-point-indicator"></span>
                            <div class="timeline-header mb-sm-0 mb-0">
                                <h6 class="mb-0 font-weight-bold">${value.action}</h6>
                                <span class="text-muted small"><i class="fa-regular fa-user mr-1"></i> ${value.user || 'Unknown'}</span>
                                ${reasonbody}
                                <br>
                                <span class="text-muted small"><i class="fa-regular fa-clock mr-1"></i> ${value.time}</span>
                            </div>
                        </li>`;
						});
						lidata += '</ul>';
					} else {
						lidata = '<div class="text-center p-3 text-muted">No activity data found.</div>';
					}

					$("#universal-action-log-canvas").empty().append(lidata);
				},
				error: function() {
					$("#universal-action-log-canvas").html(
						'<div class="alert alert-danger">Error retrieving log data.</div>');
				}
			});
		}
// === UNIVERSAL MODAL SHAKE ON hidePrevented ===
$('.modal').on('hidePrevented.bs.modal', function() {
    const $modalDialog = $(this).find('.modal-dialog');

    if ($modalDialog.length === 0) {
        // Fallback: try to find dialog in universal component structure
        const $universalDialog = $(this).find('.modal-content').closest('div[role="document"], .modal-dialog, .offcanvas');
        if ($universalDialog.length) {
            $universalDialog.addClass('modal-shake');
            setTimeout(() => $universalDialog.removeClass('modal-shake'), 600);
            return;
        }
    }

    // Standard Bootstrap modal
    $modalDialog.addClass('modal-shake');
    setTimeout(() => {
        $modalDialog.removeClass('modal-shake');
    }, 600);
});
function amendment_history_log(empid, month, year) {
    $("#action-log-title").html(`<i class="fa-solid fa-history mr-2"></i> Amendment History`);
    $("#action-log-universal-modal").modal('show');
    $("#universal-action-log-canvas").html(
        '<div class="text-center p-3"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
    );

    $.ajax({
        url: '/commission/get-amendment-logs',
        method: 'GET',
        data: { empid, month, year },
        success: function(response) {
            var lidata = '<ul class="timeline mt-3">';

            if (response.status === 'success' && response.logs.length > 0) {

                // Define a color map based on status names
            const statusColorMap = {
                'Pending': 'warning',
                'Verify (Bulk)': 'primary',
                'Verified': 'primary',
                'Confirmed': 'success',
                'Void(Pending)': 'danger',
                'Void(Verified)': 'danger',
                'Void(Confirmed)': 'danger',
                'Void(Approved)': 'danger',
                'Undo Approve (Bulk)': 'danger',
                'Return': 'info',
                'Active': 'success',
                'Inactive': 'secondary',
                'Draft': 'secondary',
                'Draft (Bulk)': 'secondary',
                'Void': 'danger',
                'Submitted': 'info',
                'Void(Draft)': 'danger',
                'Approved': 'success',
                'Approval (Bulk)': 'success',
                'Approval (ult)': 'success', // ✅ New status added
                'Undo': 'secondary',         // ✅ New status added
                'Undo Void': 'secondary',    // optional if you have undo void
                'Reverted': 'warning'        // optional for other undo/revert actions
            };

                $.each(response.logs, function(key, value) {
                    // Determine color based on action/status
                    let classes = statusColorMap[value.action] || 'info';

                    let reasonbody = value.reason ?
                        `<br><span class="text-muted small"><b>Details:</b> ${value.reason}</span>`
                        : "";

                    lidata += `
                    <li class="timeline-item">
                        <span class="timeline-point timeline-point-${classes} timeline-point-indicator"></span>
                        <div class="timeline-header">
                            <h6 class="mb-0 font-weight-bold">${value.action}</h6>
                            <span class="text-muted small"><i class="fa-regular fa-user mr-1"></i> ${value.user || 'System'}</span>
                            ${reasonbody}
                            <br>
                            <span class="text-muted small"><i class="fa-regular fa-clock mr-1"></i> ${value.time}</span>
                        </div>
                    </li>`;
                });
                lidata += '</ul>';
            } else {
                lidata = '<div class="text-center p-3 text-muted">No amendment history found.</div>';
            }

            $("#universal-action-log-canvas").empty().append(lidata);
        },
        error: function() {
            $("#universal-action-log-canvas").html(
                '<div class="alert alert-danger">Error retrieving data.</div>'
            );
        }
    });
}
		// Function for Date Selection Logic
		function handleDateSelection(empId, date, isChecked) {
			console.log(`Date Action: ${isChecked ? 'Selected' : 'Deselected'}`, {
				empId,
				date
			});
			// Add custom logic here (e.g., mass-approval preview)
		}

		// Listener for the Date Checkbox
		// $(document).on('change', '.date-select', function() {
		//     const group = $(this).data('target-group');
		//     const checked = $(this).is(':checked');
		//     $(`tr.${group}`).find('.ticket-select, .row-select').prop('checked', checked);
		//     setTimeout(updateGlobalSummary, 50);
		//        updateActionButtons();

		// });
		$(document).on('change', '.date-select', function() {

			const group = $(this).data('target-group');
			const isChecked = $(this).is(':checked');

			// 1. Check all items in the immediate group (standard behavior)
			const $targetRows = $(`tr.${group}`);
			$targetRows.find('.ticket-select, .row-select').prop('checked', isChecked);

			// 2. Cross-Table Synchronization Logic
			// Loop through each ticket-select in the group we just toggled
			$targetRows.find('.ticket-select').each(function() {
				const ticketNum = $(this).data('ticket');
				const ticketDate = $(this).data('date');

				if (ticketNum && ticketDate) {
					// Find every OTHER checkbox in the DOM that matches this ticket/date combo
					// and set it to the same checked state
					$(`.ticket-select[data-ticket="${ticketNum}"][data-date="${ticketDate}"]`)
						.prop('checked', isChecked);
				}
			});

			// 3. UI Updates
			setTimeout(updateGlobalSummary, 50);
			updateActionButtons();
		});

		$(document).on('change', '.row-select', function() {

			updateGlobalSummary();
		});


function toggleFullScreen(elementId) {

    let elem = document.getElementById(elementId);
    if (elementId === 'master_fullscreen_container') {
        const modalContent = document.querySelector('#commmision_info_modal .modal-content');
        if (modalContent) elem = modalContent;
    }
    let $empLabel = $('#full_screen_emp_name');
    let $dateLabel = $('#full_screen_date');

    if (!document.fullscreenElement) {
        // --- ENTERING FULLSCREEN ---
        var commision_name_parent = $('#commision_name_parent').text();

        // Ensure values are set before showing
        $empLabel.text("Name : " + commision_name_parent);
        // $dateLabel.text(typeof month !== 'undefined' ? full_screen_date : '');

        $empLabel.show();
        $dateLabel.show();

        if (elem.requestFullscreen) {
            elem.requestFullscreen();
        } else if (elem.webkitRequestFullscreen) {
            elem.webkitRequestFullscreen();
        }

        setTimeout(() => {
            if(typeof adjustTableColumns === "function") adjustTableColumns();
              $('.header-info-row').show();
        }, 300);

    } else {
        // --- EXITING FULLSCREEN ---
        if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }
}

// Global listener for exiting fullscreen (handles ESC key)
document.addEventListener('fullscreenchange', () => {
    if (!document.fullscreenElement) {
        $('.header-info-row').hide();
        $('#full_screen_emp_name').hide();
        $('#full_screen_date').hide();
    }
    applyMergedFullscreenSizing();
});

		function adjustTableColumns() {
      $('#full_screen_emp_name').hide(); // Show name only in fullscreen
        $('.header-info-row').hide();
			// If using DataTables library:
			if ($.fn.DataTable.isDataTable('#flat_commison')) {
				$('#flat_commison').DataTable().columns.adjust();
			}
			if ($.fn.DataTable.isDataTable('#range_commison')) {
				$('#range_commison').DataTable().columns.adjust();
			}
      if ($.fn.DataTable.isDataTable('#merged_commison')) {
        $('#merged_commison').DataTable().columns.adjust();
      }
      applyMergedFullscreenSizing();
		}

		// Watch for Escape key/Fullscreen exit to reset columns
		document.addEventListener('fullscreenchange', adjustTableColumns);
		document.addEventListener('webkitfullscreenchange', adjustTableColumns);

		function updateGlobalSummary() {
			let flat = {
				price: 0,
				comm: 0,
				rate: 0,
				count: 0
			};
			let range = {
				price: 0,
				count: 0,
				comm: 0
			}; // Added comm for range if needed

			// 1. Process Flat Table
			$('#flat_commison .row-select').each(function() {
				const $cb = $(this);
				flat.count++;
				flat.price += parseFloat($cb.attr('data-price')) || 0;
				flat.comm += parseFloat($cb.attr('data-comm')) || 0;
				flat.rate += parseFloat($cb.attr('data-rate')) || 0;
			});

			// 2. Process Range Table
			$('#range_commison .row-select').each(function() {
				const $cb = $(this);
				range.count++;
				range.price += parseFloat($cb.attr('data-price')) || 0;
				// If range has a commission value calculated elsewhere, pull it here
				range.comm += parseFloat($cb.attr('data-comm')) || 0;
			});
    let avgFlatRate = flat.count > 0 ? (flat.rate / flat.count) : 0;
    let avgRangeComm = range.count > 0 ? (range.comm / range.count) : 0;
			// 3. Update Legend Badges (The small labels in the fieldset)
			// Flat
			$('#qty_flat').text(flat.count);
			$('#price_flat').text(flat.price.toFixed(2));
			$('#cm_flat').text(avgFlatRate.toFixed(2));

			// Range
			$('#qty_range').text(range.count);
			$('#price_range').text(range.price.toFixed(2));
			// Note: If you add an id="cm_range" to your HTML later, you can update it here
			if ($('#cm_range').length) $('#cm_range').text(avgRangeComm.toFixed(2));

			// 4. Inject Bottom Summary HTML (Keep your existing layout)
			$('.commission-summary').html(`
        <div class="d-flex justify-content-around">
            <div class="text-info ml-1 mr-1 font-weight-bold">
                <i class="fa-solid fa-calculator"></i> FLAT
            </div>
            <span class="mr-1">Qty: <b>${flat.count}</b></span>
            <span class="mr-1">Pr: <b class="text-primary">${flat.price.toFixed(2)}</b></span>
            <span class="mr-1">%: <b class="text-warning">${flat.rate.toFixed(2)}</b></span>
            <span>Cm: <b class="text-success">${flat.comm.toFixed(2)}</b></span>
        </div>
        <div class="d-flex justify-content-around">
            <div class="text-secondary ml-1 mr-1 font-weight-bold">
                <i class="fa-solid fa-chart-bar"></i> RANGE
            </div>
            <span class="mr-1">Qty: <b>${range.count}</b></span>
            <span>Pr: <b class="text-primary">${range.price.toFixed(2)}</b></span>
        </div>
    `);
		}

		function shouldUseCommissionOverlaySlide() {
			return $('#commmision_info_modal').hasClass('show');
		}

		function syncAddServiceCommissionSlideState(forceOverlay = false) {
			const $modal = $('#addServiceCommission');
			const $dialog = $modal.find('.modal-dialog');
			const parentDialog = $('#commmision_info_modal .modal-dialog:visible').get(0);
			const canUseOverlaySlide = !!parentDialog;
			const storedForceOverlay = $modal.data('force-overlay-slide');
			const useOverlaySlide = !canUseOverlaySlide
				? false
				: forceOverlay === true
				? true
					: storedForceOverlay === false
					? false
					: storedForceOverlay === true || shouldUseCommissionOverlaySlide();

			if (useOverlaySlide) {
				const viewportWidth = window.innerWidth || document.documentElement.clientWidth;
				const parentRect = parentDialog ? parentDialog.getBoundingClientRect() : null;
				const overlayRight = parentRect ? Math.max(0, Math.round(viewportWidth - parentRect.right)) : 0;
				const overlayWidth = parentRect ? Math.round(parentRect.width) : viewportWidth;
				const overlayTop = parentRect ? Math.max(0, Math.round(parentRect.top)) : 0;
				const overlayHeight = parentRect ? Math.round(parentRect.height) : window.innerHeight;

				$modal.addClass('right-slide');
				$modal.css({
					'--commission-overlay-top': `${overlayTop}px`,
					'--commission-overlay-right': `${overlayRight}px`,
					'--commission-overlay-width': `${overlayWidth}px`,
					'--commission-overlay-height': `${overlayHeight}px`
				});
				$dialog.css({
					right: `${overlayRight}px`,
					left: 'auto',
					top: `${overlayTop}px`,
					margin: '0 0 0 auto',
					width: `${overlayWidth}px`,
					maxWidth: `${overlayWidth}px`,
					height: `${overlayHeight}px`,
					minHeight: `${overlayHeight}px`,
					maxHeight: `${overlayHeight}px`
				});
				return;
			}

			$modal.removeClass('right-slide');
			$modal.css({
				'--commission-overlay-top': '',
				'--commission-overlay-right': '',
				'--commission-overlay-width': '',
				'--commission-overlay-height': ''
			});
			$dialog.css({
				right: '',
				left: '',
				top: '',
				margin: '',
				width: '',
				maxWidth: '',
				height: '',
				minHeight: '',
				maxHeight: ''
			});
		}

		$('#addServiceCommission').on('show.bs.modal shown.bs.modal', function() {
			syncAddServiceCommissionSlideState();
		});

		$('#addServiceCommission').on('hidden.bs.modal', function() {
			$(this).removeData('force-overlay-slide');
			syncAddServiceCommissionSlideState(false);
		});

		function syncAmendServiceCommissionSlideState(forceOverlay = false) {
			const $modal = $('#amendServiceCommission');
			const $dialog = $modal.find('.modal-dialog');
			const parentDialog = $('#commmision_info_modal .modal-dialog:visible').get(0);
			const canUseOverlaySlide = !!parentDialog;
			const storedForceOverlay = $modal.data('force-overlay-slide');
			const useOverlaySlide = !canUseOverlaySlide
				? false
				: forceOverlay === true
				? true
					: storedForceOverlay === false
					? false
					: storedForceOverlay === true || shouldUseCommissionOverlaySlide();

			if (useOverlaySlide) {
				const viewportWidth = window.innerWidth || document.documentElement.clientWidth;
				const parentRect = parentDialog ? parentDialog.getBoundingClientRect() : null;
				const overlayRight = parentRect ? Math.max(0, Math.round(viewportWidth - parentRect.right)) : 0;
				const overlayWidth = parentRect ? Math.round(parentRect.width) : viewportWidth;
				const overlayTop = parentRect ? Math.max(0, Math.round(parentRect.top)) : 0;
				const overlayHeight = parentRect ? Math.round(parentRect.height) : window.innerHeight;

				$modal.addClass('right-slide');
				$modal.css({
					'--commission-overlay-top': `${overlayTop}px`,
					'--commission-overlay-right': `${overlayRight}px`,
					'--commission-overlay-width': `${overlayWidth}px`,
					'--commission-overlay-height': `${overlayHeight}px`
				});
				$dialog.css({
					right: `${overlayRight}px`,
					left: 'auto',
					top: `${overlayTop}px`,
					margin: '0 0 0 auto',
					width: `${overlayWidth}px`,
					maxWidth: `${overlayWidth}px`,
					height: `${overlayHeight}px`,
					minHeight: `${overlayHeight}px`,
					maxHeight: `${overlayHeight}px`
				});
				return;
			}

			$modal.removeClass('right-slide');
			$modal.css({
				'--commission-overlay-top': '',
				'--commission-overlay-right': '',
				'--commission-overlay-width': '',
				'--commission-overlay-height': ''
			});
			$dialog.css({
				right: '',
				left: '',
				top: '',
				margin: '',
				width: '',
				maxWidth: '',
				height: '',
				minHeight: '',
				maxHeight: ''
			});
		}

		let addServiceCommissionResizeFrame = null;
		function refreshAddServiceCommissionResponsiveState() {
			const $modal = $('#addServiceCommission');
			if (!$modal.hasClass('show')) return;

			if (addServiceCommissionResizeFrame) {
				cancelAnimationFrame(addServiceCommissionResizeFrame);
			}

			addServiceCommissionResizeFrame = requestAnimationFrame(() => {
				syncAddServiceCommissionSlideState();
				addServiceCommissionResizeFrame = null;
			});
		}

		$('#amendServiceCommission').on('show.bs.modal shown.bs.modal', function() {
			syncAmendServiceCommissionSlideState();
		});

		$('#amendServiceCommission').on('hidden.bs.modal', function() {
			$(this).removeData('force-overlay-slide');
			syncAmendServiceCommissionSlideState(false);
		});

		let amendServiceCommissionResizeFrame = null;
		function refreshAmendServiceCommissionResponsiveState() {
			const $modal = $('#amendServiceCommission');
			if (!$modal.hasClass('show')) return;

			if (amendServiceCommissionResizeFrame) {
				cancelAnimationFrame(amendServiceCommissionResizeFrame);
			}

			amendServiceCommissionResizeFrame = requestAnimationFrame(() => {
				syncAmendServiceCommissionSlideState();
				amendServiceCommissionResizeFrame = null;
			});
		}

		$(window).on('resize orientationchange', function() {
			refreshAddServiceCommissionResponsiveState();
			refreshAmendServiceCommissionResponsiveState();
		});

		function editTicketDetails(employeeId, ticketNumber, date) {


			// Reset table & totals
			$('#commissionTableBody').empty();
			$('#totalPrice').text('0.00');
			$('#totalCommissionPercentage').text('0.00%');
			$('#totalCommission').text('0.00');
			$('#subtotal_serviceLbl').text(null);
			$('#totalPriceAfterVat_serviceLbl_add').text(null);
			$('#infograndtotalLbl').text(null);
			$('#infonumberofItemsLbl').text(null);
      $('#date-error').text('');
      $('#tiket-error').text('');
      $('#employee_status-error').text('');
      $('#remark_commission-error').text('');
      $('#employee_name-error').text('');

			$.ajax({
				url: `/edit_range_flat/${employeeId}/${ticketNumber}/${date}`,
				method: 'GET',
				beforeSend: function() {
					blockUI(cardSection, 'Opening Please Wait...');
				},

				success: function(response) {
					if (response.status === 'success') {
						let employee = response.employee;
						let details = response.details;

						// 🔹 Switch modal to edit mode
						$('#addServiceCommission')
							.data('force-overlay-slide', shouldUseCommissionOverlaySlide())
							.addClass('edit-mode');
						syncAddServiceCommissionSlideState();
						$('#add_service_modal_title').text('Edit Commission');
						$('#is_edit_commision').val(1);
						$('#commision_id').val(employee.commision_id);
						$('#selected_employee_id').val(employeeId);

						$('#addServiceCommission').modal({
							backdrop: 'static', // prevent outside click close
							keyboard: false // prevent ESC key close
						});
						let empId = employee.emp_id;
						let empName = employee.fullname; // if available

						if ($('#employee_name option[value="' + empId + '"]').length === 0) {
							$('#employee_name').append(new Option(empName, empId, true, true));
						}

						$('#employee_name')
							.val(empId)
							.trigger('change.select2');

						$('#employee_name').on('select2:opening', function(e) {
							e.preventDefault(); // prevents dropdown from opening
						});

						let date = employee.date; // 2018-07-05

						if (date) {
							let parts = date.split('-'); // [2018,07,05]
							let formatted = parts[2] + '/' + parts[1] + '/' + parts[0]; // 05/07/2018
							$('#date_eth_visible').val(formatted);
							$('#date').val(formatted).trigger('change').trigger('input');

						}

						$('#tiket').val(ticketNumber);
						$('#info_add_service_main').show();

            const statusColorMap = {
                'Pending': 'warning',
                'Verify (Bulk)': 'primary',
                'Verified': 'primary',
                'Confirmed': 'success',
                'Void(Pending)': 'danger',
                'Void(Verified)': 'danger',
                'Void(Confirmed)': 'danger',
                'Void(Approved)': 'danger',
                'Void(Draft)': 'danger',
                'Void': 'danger',
                'Undo Approve (Bulk)': 'danger',
                'Undo': 'secondary',
                'Undo Void': 'secondary',
                'Return': 'info',
                'Submitted': 'info',
                'Active': 'success',
                'Approved': 'success',
                'Approval (Bulk)': 'success',
                'Approval (ult)': 'success',
                'Inactive': 'secondary',
                'Draft': 'secondary',
                'Draft (Bulk)': 'secondary',
                'Reverted': 'warning'
            };

            const status = (employee && employee.status) ? employee.status : 'N/A';
            const colorClass = statusColorMap[status] || 'secondary';

            $('#service_tiket_edit, #service_tiket_status_edit')
                .removeClass('text-warning text-primary text-success text-danger text-info text-secondary text-muted font-weight-bold')
                .addClass(`text-${colorClass} font-weight-bold`);

            $('#service_tiket_edit').text(ticketNumber);
            $('#service_tiket_status_edit').text(status);
            // $('#service_tiket_status_edit').html(employee.status).addClass(statusClass);

						$('#remark_commission').val(employee.remark);

						// 🔹 Fill table rows
						details.forEach(function(item) {
							let $row = addCommision();


							const $lastRow = $('#employee_commission_table tbody tr').last();
            						// Set service first
							$lastRow.find('select.service')
								.val(item.services_id)
								.trigger('change');



							setTimeout(() => {
								$.ajax({
									url: '/get-commission',
									method: 'POST',
									headers: {
										'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
											'content')
									},
									data: {
										service_id: item.services_id,
										therapist_type: item.terapist_type,
                    details_id: item.id
									},
									success: function(resp) {
										const $therapistSelect = $row.find(
											'.terapist_type');
										const $commissionInput = $row.find(
											'.commission');
										const $percentageInput = $row.find(
											'.commission_percetage');
										const $priceInput = $row.find('.price');
                      // alert(resp.service_price);
										if (resp.commission === 'Range') {
                      if(item.terapist_type === 'Type') {
                         $therapistSelect.prepend(
                              '<option class="appended-type" value="Type">Type</option>'
                          ).prop('readonly', true).addClass('readonly-style');
                          setTherapistToType($therapistSelect) ;
                      } else {
											$therapistSelect.html(
													'<option value="Range" selected>Range</option>'
													)
												.prop('disabled', true)
												.trigger('change.select2');
                      }

											$commissionInput.val('Range').prop(
												'readonly', true).addClass(
												'readonly-style');
											$percentageInput.val('Range').prop(
												'readonly', true).addClass(
												'readonly-style');


                      $priceInput.val(item.price);


										} else {
                      $therapistSelect.prop('disabled', false);

                      // 🔥 Reset options first (THIS IS THE KEY FIX)
                      $therapistSelect.empty();

                      // Add default options only once
                      $therapistSelect.append('<option value="">Select</option>');
                      $therapistSelect.append('<option value="Main">Main</option>');
                      $therapistSelect.append('<option value="Assistant">Assistant</option>');

                      // Add Type only if needed
                      if (item.terapist_type === 'Type') {
                          $therapistSelect.prepend(
                              '<option class="appended-type" value="Type">Type</option>'
                          );
                          setTherapistToType($therapistSelect) ;

                      }
                      // Set selected value
                      $therapistSelect.val(item.terapist_type).trigger('change.select2');

											// Select saved value
											$therapistSelect.val(item.terapist_type)
												.trigger('change.select2');

											// Fill commission and percentage values
											$commissionInput.val(resp.commission ||
												item.commison).removeAttr(
												'readonly').removeClass(
												'readonly-style');
											$percentageInput.val(resp
													.commission_percentage || item
													.commison).prop('readonly', true).addClass('readonly-style');

											// If Type, make inputs readonly & style
											if (item.terapist_type === 'Type') {
                        var commision_percentage_value = resp.service_price * (resp.commission / 100);

                        $percentageInput.val(commision_percentage_value.toFixed(2)).prop('readonly', true).addClass('readonly-style');
												// $commissionInput.addClass(
												// 	'readonly-style').prop(
												// 	'readonly', true);
												$therapistSelect.addClass(
													'readonly-style').prop(
													'readonly', true);
											}
                      $priceInput.val(item.price);
										}

                      // $priceInput.val(resp.service_price);

										calculateTotals();
									}
								});
							}, 200);


						});

						calculateTotals();
						$('#savebutton_commission').html('Update');
						$('#addServiceCommission').modal('show');

						unblockUI(cardSection);
					}
				},
				error: function(xhr) {
					console.error(xhr.responseText);
					unblockUI(cardSection);
				}
			});
		}


let lastClickedCheckbox = null;

$(document).on('change', '.ticket-select', function () {
    lastClickedCheckbox = this;
});
function updateActionButtons() {
    let selectedStatuses = [];
    let checkedBoxes = [];   // To remember which ones were checked

    getActiveCheckedTicketCheckboxes().each(function() {
        const status = ($(this).data('status') || '').toString().trim();
        if (status) {
            selectedStatuses.push(status);
            checkedBoxes.push(this);   // keep reference to the checkbox element
        }
    });

    const uniqueStatuses = [...new Set(selectedStatuses)];

    const $buttons = $('#VerifyButton, #backToDraftButton, #approveButton, #pendingButton, #undovoidButton, #voidButton');
    $buttons.hide().prop('disabled', true);

    // No selection → do nothing
    if (uniqueStatuses.length === 0) return;

    // === MIXED STATUSES HANDLING ===
    if (uniqueStatuses.length > 1) {
        toastr.error("Cannot perform bulk actions on mixed statuses. Please select tickets with the same status.");

        // CRITICAL FIX: Do NOT uncheck anything
        // Instead, uncheck ONLY the LAST one that caused the conflict
        if (checkedBoxes.length > 0) {
            const lastChecked = checkedBoxes[checkedBoxes.length - 1];
            $(lastChecked).prop('checked', false);
        }

        // Re-run update after unchecking the conflicting one
        setTimeout(() => {
            updateActionButtons();
        }, 50);

        return;
    }

    // === Single status → show proper buttons ===
    const currentStatus = uniqueStatuses[0];

    switch (currentStatus) {
        case 'Draft':
            $('#pendingButton, #voidButton').show().prop('disabled', false);
            break;

        case 'Pending':
            $('#backToDraftButton, #VerifyButton, #voidButton').show().prop('disabled', false);
            $('#backToDraftButton').text('Back to Draft');
            break;

        case 'Verified':
            $('#backToDraftButton, #voidButton').show().prop('disabled', false);
            $('#backToDraftButton').text('Back to Pending');
            break;

        case 'Approved':
            $('#voidButton').show().prop('disabled', false);
            break;

        case 'Void':
        case 'Void(Draft)':
        case 'Void(Verified)':
        case 'Void(Confirmed)':
        case 'Void(Approved)':
        case 'Void(Pending)':
            $('#undovoidButton').show().prop('disabled', false);
            break;

        case 'Active':
            $('#backToDraftButton, #voidButton').show().prop('disabled', false);
            break;
    }
}

		let globale_authorization_status = null; // store the last clicked status

		$(document).on('click','#backToDraftButton, #approveButton, #voidButton, #undovoidButton,#VerifyButton, #pendingButton',function() {

       const $btn = $(this);
				const action = $btn.data('action');

				const label = $btn.text().trim(); // Status label from button
				globale_autorization_status = label;

                const $checkedTickets = $('.ticket-select:checked');

                if ($checkedTickets.length === 0) {
                    toastr.error("No items selected.");
                    return;
                }

                const selectedTickets = [];
                $checkedTickets.each(function() {
                    selectedTickets.push({
                        ticket: $(this).attr('data-ticket'),
                        date: $(this).attr('data-date'),
                        status: $(this).attr('data-status')
                    });
                });

                // Setup Modal Content
                // $('#confirmationModalLabel').text(`Confirmation ${label}`);
                $('#confirm_reason').val(''); // Reset reason
                $('#confirm_reason-error').text('');

                // Update confirm button text to match status
                $('#confirmButton').text(label);

                // Show reason box for Void or Back to Draft
                if (action === 'void' || action === 'draft' || action === 'undo_void' ) {
                    $('#reason_box').show();
                } else {
                    $('#reason_box').hide();
                }

                // Unbind previous clicks and bind new one
                $('#confirmButton').off('click').on('click', function() {
                    const reason = $('#confirm_reason').val().trim();

                    if ($('#reason_box').is(':visible') && reason === "") {
                        $('#confirm_reason-error').text('Please enter a reason.');
                        return;
                    }

                    $('#confirmationModal').modal('hide');
                    performStatusUpdate(action, selectedTickets, reason);
                });

                $('#confirmationModal').modal('show');
            });

        function performStatusUpdate(action, tickets, reason = '') {
            blockUI(cardSection, 'Authorizing Please Wait...');

            const currentlyChecked = [];
            $('.ticket-select:checked').each(function() {
                currentlyChecked.push({
                    ticket: $(this).data('ticket'),
                    date: $(this).data('date')
                });
            });

        $.ajax({
        url: "/commission/update-status",
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            action: action,
            tickets: tickets,
            reason: reason
        },
        // beforeSend: function() {
        //     blockUI(cardSection, 'Authorizing Please Wait...');
        // },
        complete: function() {
            unblockUI(cardSection);
        },
        success: function(response) {
            toastr.success(response.message || 'Status updated successfully');
             refreshCommissionInfoStatus();

                reloadCommissionTable(global_month);
              
                // Reload data + refresh status label
                loadCommissionData(global_employe_id, global_month, currentlyChecked, function() {
                // After tables are rendered
                updateActionButtons();
                checkAmendButtonVisibility();
                calculatePricing('flat');
                calculatePricing('range');
                updateLegendStatusCounts('flat');
                updateLegendStatusCounts('range');



            });

            unblockUI(cardSection);
        },
        error: function(xhr) {
            let errorMsg = "An internal server error occurred.";
            if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMsg = xhr.responseJSON.error;
            }
            toastr.error(errorMsg);
            unblockUI(cardSection);
        }
    });
}
function refreshCommissionInfoStatus() {
    if (!global_employe_id || !global_month) {
        console.warn("refreshCommissionInfoStatus: Missing employee_id or month");
        return;
    }

    const commissionInfoRequestData = getCommissionTableRequestData(getSelectedCommissionYear(), global_month);

    $.ajax({
        url: `/employee_commision_show_information/${global_employe_id}/${global_month}`,
        method: 'GET',
        data: commissionInfoRequestData,
        success: function(response) {
            if (response.status === 'success' && response.generalStatus) {

                const statusMap = {
                    'Verified': 'text-primary',
                    'Pending':  'text-warning',
                    'Approved': 'text-success',
                    'Draft':    'text-secondary',
                    'Void':     'text-danger',
                    'Waiting':  'text-warning'
                };

                const statusClass = statusMap[response.generalStatus] || 'text-secondary';

                // Remove ALL possible status classes first
                $('#commision_info_status')
                    .removeClass('text-primary text-warning text-success text-secondary text-danger text-muted')
                    .addClass(statusClass)
                    .html(`<b>${response.generalStatus}</b>`);

                console.log(`Status updated to: ${response.generalStatus}`);
            } else {
                console.warn("No generalStatus returned from backend");
            }
        },
        error: function(xhr) {
            console.error("Failed to refresh status:", xhr.responseText || xhr.statusText);
        }
    });
}
let selectedEmployeeId = null;

$(document).on('click', '#commission_table_main tbody tr', function () {
    const $row = $(this);


    selectedEmployeeId = $row.data('employee-id');

    $('#commission_table_main tbody tr.classic-focus')
        .removeClass('classic-focus');

    $row.addClass('classic-focus');
});
function restoreMainTableFocus(employeeId) {
    if (!employeeId) return;

    $('#commission_table_main tbody tr').each(function () {
        const $row = $(this);

        if ($row.data('employee-id') == employeeId) {
            $('#commission_table_main tbody tr.classic-focus')
                .removeClass('classic-focus');

            $row.addClass('classic-focus');

            // optional: scroll
            $row[0].scrollIntoView({ block: 'center' });

            return false;
        }
    });
}
function loadCommissionData(employeeId, month, ticketsToKeepChecked = [], callback = null) {
    const commissionInfoRequestData = getCommissionTableRequestData(getSelectedCommissionYear(), month);
 
    $.ajax({
        url: `/employee_commision_show_information/${employeeId}/${month}`,
        method: 'GET',
        data: commissionInfoRequestData,
        success: function(response) {
            if (response.status === 'success') {
                // Keep merged view dataset in sync with latest loaded payload
                combinedCommissionData = [];
                (response.commision_details_flat || []).forEach(item => {
                    combinedCommissionData.push({...item, type: 'Flat'});
                });
                (response.commision_details_range || []).forEach(item => {
                    combinedCommissionData.push({...item, type: 'Range'});
                });

                initTable('#flat_commison', response.commision_details_flat, '450px', 'flat', employeeId, ticketsToKeepChecked);
                initTable('#range_commison', response.commision_details_range, '450px', 'range', employeeId, ticketsToKeepChecked);

                if (!$('#merged_view').hasClass('d-none')) {
                    initTable('#merged_commison', combinedCommissionData, '450px', 'merged', employeeId, ticketsToKeepChecked);
                    enableRowFocusHighlight('#merged_commison');
                    setTimeout(() => {
                        updateLegendStatusCounts('merged');
                        updateMergedLegend();
                    }, 150);
                }

                enableRowFocusHighlight('#flat_commison');
                enableRowFocusHighlight('#range_commison');

                // Wait a tiny bit for DataTables drawCallback to finish
                setTimeout(() => {
                    updateActionButtons();
                    checkAmendButtonVisibility();
                    calculatePricing('flat');
                    calculatePricing('range');
                    updateLegendStatusCounts('flat');
                    updateLegendStatusCounts('range');
                    // refreshCommissionInfoStatus();

                    // Execute the callback if provided
                    if (typeof callback === 'function') {
                        callback();
                    }
                }, 300);   // 300ms is usually enough for drawCallback
            } else {
                toastr.error(response.message || 'Failed to load data');
            }
        },
        error: function() {
            toastr.error("Error loading commission data");
        }
    });
}
		$(document).on('click', '.approveButton_master', function() {
			const $btn = $(this);
			const action = 'approve'; // Hardcode or use $btn.data('action')
			const label = $btn.text().trim();
			globale_autorization_status = label;

			// --- Step 1: Pass 'approve' to the highlight function ---
			highlightTicketsForMasterApprove(action);

			// --- Step 2: Find table with highlights ---
			let $activeTable = null;
			$('table').each(function() {
				if ($(this).find('.master-approve-highlight').length > 0) {
					$activeTable = $(this);
					return false;
				}
			});

			if (!$activeTable) {
				toastr.info("No verified tickets to approve.");
				return;
			}

			// --- Step 3: Setup Modal ---
			$('#confirm_reason').val('');
			$('#confirm_reason-error').text('');
			$('#confirmButton').text(label);
			$('#reason_box').hide(); // Approval usually doesn't need a reason box

			$('#confirmButton').off('click').on('click', function() {
				$('#confirmationModal').modal('hide');
				masterApproveRequest(15, ""); // 15 is typical for Approved
				setTimeout(() => $('.data-row, .collapsible-item').removeClass('master-approve-highlight'),
					2000);
			});
    setTimeout(() => {
        const $allTickets = getActiveTicketCheckboxes();
        if ($allTickets.length === 0) return;

            let statuses = [];
            $allTickets.each(function() {
                const status = ($(this).attr('data-status') || '').toLowerCase().trim();
                statuses.push(status);
            });

            const allApproved = statuses.length > 0 && statuses.every(s => s === 'approved');
            const allVerified = statuses.length > 0 && statuses.every(s => s === 'verified');


            if (allApproved) {
                toastr.warning("All tickets are already Approved. No Approval allowed.");
               $('#confirmationModal').modal('hide');


            }else if (allVerified) {
                $('#confirmationModal').modal('show');

            }
            else {
              toastr.warning("Tickets must be in 'Verified' status before approval can be initiated. Please review the ticket statuses.");


            }

            if (typeof Waves !== 'undefined') {
                Waves.displayEffect();
            }
        }, 400);

		});

		function highlightTicketsForMasterApprove(action) {
			// 1. Reset everything
			$('.data-row, .collapsible-item').removeClass('master-approve-highlight');
			$('.row-select, .ticket-select').prop('checked', false);

			// 2. Identify target
			const isApprove = (action === 'approve');

			// 3. Loop through rows
			$('.data-row').each(function() {
				const $row = $(this);
				const $checkbox = $row.find('.row-select');
				// Normalize status to lowercase
				const status = ($checkbox.attr('data-status') || '').toLowerCase().trim();

				let match = false;
				if (isApprove) {
					if (status === 'verified') match = true;
				} else {
					if (status === 'master approved' || status === 'approved') match = true;
				}

				if (match) {
					$checkbox.prop('checked', true);
					$row.addClass('master-approve-highlight');

					// 4. Check the Header (Ticket Group)
					// Use prevAll to find the collapsible-item header above this row
					const $header = $row.prevAll('.collapsible-item').first();
					if ($header.length) {
						$header.find('.ticket-select').prop('checked', true);
						$header.addClass('master-approve-highlight');
					}
				}
			});
		}

		function masterApproveRequest(targetStatus, reason) {

			const selectedTickets = [];

			$('.ticket-select:checked').each(function() {
				selectedTickets.push($(this).attr('data-ticket'));
			});

			if (selectedTickets.length === 0) {
				toastr.warning("No tickets selected.");
				return;
			}

			$.ajax({
				url: "/commission/master-approve",
				method: "POST",
				data: {
					...getCommissionTableRequestData(
						parseInt($('#selected_year_month option:selected').text().trim().split(' ').pop(), 10),
						parseInt($('#selected_year_month').val(), 10)
					),
					_token: $('meta[name="csrf-token"]').attr('content'),
					ticket_numbers: selectedTickets,
					employee_name: global_employe_id,
					month: parseInt($('#selected_year_month').val(), 10),
					year: parseInt($('#selected_year_month option:selected').text().trim().split(' ').pop(), 10),
					status_id: targetStatus, // NEW: dynamic status
					reason: reason
				},
				beforeSend: function() {
					blockUI(cardSection, 'Processing Tickets...');
				},
				success: function(response) {
					toastr.success(response.message);
					// Refresh UI
					loadCommissionData(global_employe_id, global_month);
					reloadCommissionTable(global_month);
					checkAmendButtonVisibility();
					unblockUI(cardSection);
				},
				error: function(xhr) {
					toastr.error(xhr.responseJSON?.error || "Server Error");
					unblockUI(cardSection);
				}
			});
		}
		$(document).on('click', '.undoapproveButton_master', function() {
			const $btn = $(this);
			const action = $btn.data('action'); // "undo_approve"
			const label = $btn.text().trim();

			globale_autorization_status = label;

			// Fix: Ensure targetStatus is 2 for undo, 15 for approve
			const targetStatus = (action === 'approve') ? 15 : 2;

			// --- CRITICAL STEP: Pass the action to the highlight function ---
			highlightTicketsForMasterApprove(action);

			// --- Check which table has the highlighted rows ---
			let $activeTable = null;
			$('table').each(function() {
				if ($(this).find('.master-approve-highlight').length > 0) {
					$activeTable = $(this);
					return false;
				}
			});

			if (!$activeTable) {
				toastr.error("No valid tickets found for this action.");
				return;
			}

			// Modal Setup
			$('#confirm_reason').val('');
			$('#confirm_reason-error').text('');
			$('#confirmButton').text(label);

			// Show reason box for undo_approve
			if (action === 'undo_approve' || action === 'void' || action === 'undo') {
				$('#reason_box').show();
			} else {
				$('#reason_box').hide();
			}

			$('#confirmButton').off('click').on('click', function() {
				const reason = $('#confirm_reason').val().trim();
				if ($('#reason_box').is(':visible') && reason === "") {
					$('#confirm_reason-error').text('Please enter a reason.');
					return;
				}
				$('#confirmationModal').modal('hide');

				// Execute Request
				masterApproveRequest(targetStatus, reason);

				setTimeout(() => $('.collapsible-item').removeClass('master-approve-highlight'), 2000);
			});

			$('#confirmationModal').modal('show');
		});

		function highlightTicketsForMasterApprove(action) {
			// 1. Reset: Remove all previous highlights and uncheck all boxes
			$('.data-row, .collapsible-item').removeClass('master-approve-highlight');
			$('.row-select, .ticket-select').prop('checked', false);

			// 2. Determine target status based on the button clicked
			// Logic: If action is 'approve', we look for 'Verified'.
			// Otherwise (undo), we look for 'Master Approved' or 'Approved'.
			const isApprove = (action === 'approve');

			// 3. Loop through individual data rows
			$('.data-row').each(function() {
				const $row = $(this);
				const $checkbox = $row.find('.row-select');
				const rawStatus = ($checkbox.attr('data-status') || '').trim();
				const status = rawStatus.toLowerCase();

				let shouldSelect = false;

				if (isApprove) {
					// Target: Verified
					if (status === 'verified') shouldSelect = true;
				} else {
					// Target: Master Approved / Approved (for Undo)
					if (status === 'master approved' || status === 'approved') shouldSelect = true;
				}

				if (shouldSelect) {
					// Check the hidden row checkbox and highlight the row
					$checkbox.prop('checked', true);
					$row.addClass('master-approve-highlight');

					// 4. Find the Ticket Header (parent group) and highlight/check it
					// 'prevAll' finds the header row sitting above this service row
					const $ticketHeader = $row.prevAll('.collapsible-item').first();

					if ($ticketHeader.length) {
						$ticketHeader.find('.ticket-select').prop('checked', true);
						$ticketHeader.addClass('master-approve-highlight');
					}
				}
			});
		}
		// 3. Ticket Header Selection Logic
		// $(document).on('change', '.ticket-select', function() {
		//     const $this = $(this);
		//     const target = $this.data('target-rows');
		//     const checked = $this.is(':checked');
		//     const $table = $this.closest('table');
		//     const dateGroup = $this.data('date-group');

		//     // 1. Sync all child checkboxes
		//     const $childRows = $(`tr.${target}`);
		//     $childRows.find('.row-select').prop('checked', checked);

		//     // 2. Visually highlight the child rows
		//     $childRows.toggleClass('table-primary', checked);

		//     // 3. Auto-uncheck date parent if this ticket is unchecked
		//     if (!checked) {
		//         $(`.date-select[data-target-group="${dateGroup}"]`).prop('checked', false);
		//     }

		//     // 4. Update the summary and buttons
		//     // Using a slight delay ensures DOM properties are fully set before calculating
		//     setTimeout(() => {
		//         updateGlobalSummary();
		//         if ($.fn.DataTable.isDataTable($table)) {
		//             updateActionButtons($table.DataTable());
		//         }
		//     }, 50);
		// });

		// 3. Global Cross-Table Ticket Header Selection Logic
		$(document).on('change', '.ticket-select', function() {
      // alert("Ticket header checkbox changed. Implementing cross-table sync logic.");
			const $this = $(this);
			const isChecked = $this.is(':checked');
			const ticketNum = $this.data('ticket');
			const date = $this.data('date');

			// Sync state across all tables for this ticket
			$(`.ticket-select[data-ticket="${ticketNum}"][data-date="${date}"]`).prop('checked', isChecked);

			// Create safe IDs for class matching (matching your initTable logic)
			const dSafe = String(date).replace(/[^a-zA-Z0-9]/g, '');
			const tSafe = String(ticketNum).replace(/[^a-zA-Z0-9]/g, '');

			// 1. Sync all Ticket Header Checkboxes in BOTH tables for this specific ticket
			$(`.ticket-select[data-ticket="${ticketNum}"][data-date="${date}"]`).prop('checked', isChecked);

			// 2. Target all data rows in BOTH tables.
			// We use a partial class selector [class*="..."] to find any row containing
			// the unique ticket identifier regardless of the table prefix.
			const $targetRows = $(`tr[class*="-ticket-${dSafe}-${tSafe}"]`);

			$targetRows.each(function() {
				const $row = $(this);
				const $rowCheckbox = $row.find('.row-select');

				// Update checkbox state
				$rowCheckbox.prop('checked', isChecked);

				// Visual highlighting
				// if (isChecked) {
				// 	$row.addClass('table-secondary');
				// } else {
				// 	$row.removeClass('table-secondary');
				// }
			});

			// 3. Handle Date Header sync (Auto-uncheck date parent if this ticket is unchecked)
			if (!isChecked) {
				// Find the date-group this ticket belongs to and uncheck its parent header
				const dateGroup = $this.closest('tr').attr('class').split(' ')
					.find(c => c.includes('-date-child-'));
				$(`.date-select[data-target-group="${dateGroup}"]`).prop('checked', false);
			}

			// 4. Trigger highlighting for the ticket-group-row
			const $ticketRow = $this.closest('.ticket-group-row');
			if ($ticketRow.length) {
				if (isChecked) {
					$ticketRow.focus();
				} else {
					$ticketRow.blur();
				}
			}

			setTimeout(() => {
				calculatePricing('flat');
				calculatePricing('range');
				updateLegendStatusCounts('flat');
				updateLegendStatusCounts('range');
				updateLegendStatusCounts('merged');
				updateMergedLegend();
				updateGlobalSummary();
				checkAmendButtonVisibility();

				// Call the updated action button logic once
				updateActionButtons();
			}, 50);
		});


		$('body').on('click', '.addServiceButton', function() {

			const $modal = $('#addServiceCommission');
			const $form = $('#commision_register');

			// -----------------------------
			// RESET MODAL & FORM
			// -----------------------------

			// Reset all input, textarea, and hidden values
			$form[0].reset();
			$('#commision_id, #selected_employee_id, #is_edit_commision').val('');

			// Clear validation errors
			$('.error-text-range').text('');
			$('.is-invalid').removeClass('is-invalid');

			// Reset Select2 dropdowns
			$form.find('select').each(function() {
				$(this).val(null).trigger('change'); // reset to first option
			});

			// Reset table rows and totals
			const $tbody = $('#employee_commission_table tbody');
			$tbody.empty();
			$('#employee_commission_table_tfoot').hide();
			$('#totalPrice').text('0.00');
			$('#totalCommissionPercentage').text('0.00%');
			$('#totalCommission').text('0.00');
			$('#numberofItemsLbl').text('0');

			// Reset modal title and buttons
			$('#add_service_modal_title').text('Add Commission');
			$('#savebutton_commission').text('Save');

      // $('#date_eth_visible').val('');
      $('#date-error').text('');
      $('#date').val(null);

			$modal.data('force-overlay-slide', false);

			// Main add stays centered
			$modal.removeClass('right-slide');
			syncAddServiceCommissionSlideState(false);

			// Hide or reset any additional elements
			$('#serviceAddModal_title, #info_add_service_main').hide();
			$('#range_services_id, #info_range').prop('disabled', true).val(null).trigger('change');
			$('#service_id').val(null);


			// Adjust DataTable if needed
			if ($.fn.DataTable.isDataTable('#therapistTable')) {
				const therapistTable = $('#therapistTable').DataTable();
				therapistTable.columns.adjust().draw();
			}
			$('#employee_status').val('9').trigger('change');
			$('#employee_name').prop('readonly', false);
			$('#subtotal_serviceLbl').text(null);
			$('#totalPriceAfterVat_serviceLbl_add').text(null);
			$('#infograndtotalLbl').text(null);
			$('#infonumberofItemsLbl').text(null);
			$('#employee_name').off('select2:opening');


			$('#addServiceCommission').modal({
				backdrop: 'static',
				keyboard: false
			});

			// Show the modal
			$modal.modal('show');

			// Reset form errors for service modal if it exists
			$('#service_type_error, #categories_id_error, #statuses_id_error, #ServiceName_error, #duration_error, #tolerance_error, #price_error, #remark_error, #commission_type_error, #range_services_id_error')
				.text('');

			// Reset status select specifically if needed
			const statusSelect = $form.find('#statuses_id');
			if (statusSelect.length) {
				statusSelect[0].selectedIndex = 1; // Active
				statusSelect.trigger('change');
			}
			global_employe_id = employeeId;
			global_month = currentMonth;
			// Reset editing ID tracker
			id_edit_refresh = null;

		});
		$('body').on('click', '.addServiceButton_info', function() {

			const $modal = $('#addServiceCommission');
			const $form = $('#commision_register');


			// -----------------------------
			// RESET MODAL & FORM
			// -----------------------------

			// Reset all input, textarea, and hidden values
			$form[0].reset();
			$('#commision_id, #selected_employee_id, #is_edit_commision').val('');
			// ADD THESE TWO LINES HERE:
			$('#date_eth_visible').val('');
			$('#date-error').text('');
			// Clear validation errors
			$('.error-text-range').text('');
			$('.is-invalid').removeClass('is-invalid');

			// Reset Select2 dropdowns
			$form.find('select').each(function() {
				$(this).val(null).trigger('change'); // reset to first option
			});

			// Reset table rows and totals
			const $tbody = $('#employee_commission_table tbody');
			$tbody.empty();
			$('#employee_commission_table_tfoot').hide();
			$('#totalPrice').text('0.00');
			$('#totalCommissionPercentage').text('0.00%');
			$('#totalCommission').text('0.00');
			$('#numberofItemsLbl').text('0');

			// Reset modal title and buttons
			$('#add_service_modal_title').text('Add Commission');
			$('#savebutton_commission').text('Save');

			$modal.data('force-overlay-slide', true);

			// Force right-slide for the Commission Information overlay Add action
			syncAddServiceCommissionSlideState(true);

			// Hide or reset any additional elements
			$('#serviceAddModal_title, #info_add_service_main').hide();
			$('#range_services_id, #info_range').prop('disabled', true).val(null).trigger('change');
			$('#service_id').val(null);


			// Adjust DataTable if needed
			if ($.fn.DataTable.isDataTable('#therapistTable')) {
				const therapistTable = $('#therapistTable').DataTable();
				therapistTable.columns.adjust().draw();
			}
			$('#employee_status').val('9').trigger('change');

			$('#subtotal_serviceLbl').text(null);
			$('#totalPriceAfterVat_serviceLbl_add').text(null);
			$('#infograndtotalLbl').text(null);
			$('#infonumberofItemsLbl').text(null);
			$('#employee_name').val(global_employe_id).trigger('change');
			$('#employee_name').on('select2:opening', function(e) {
				e.preventDefault(); // prevents dropdown from opening
			});
      $('#date').val(null);
			// Show the modal
			$modal.modal('show');

			// Reset form errors for service modal if it exists
			$('#service_type_error, #categories_id_error, #statuses_id_error, #ServiceName_error, #duration_error, #tolerance_error, #price_error, #remark_error, #commission_type_error, #range_services_id_error')
				.text('');

			// Reset status select specifically if needed
			const statusSelect = $form.find('#statuses_id');
			if (statusSelect.length) {
				statusSelect[0].selectedIndex = 1; // Active
				statusSelect.trigger('change');
			}
			global_employe_id = employeeId;
			global_month = currentMonth;
			// Reset editing ID tracker
			id_edit_refresh = null;


		});

		$('body').on('click', '.amend_commison', function() {

			var $btn = $(this);
			var $icon = $btn.find('i');
			var $span = $btn.find('span');

			// 1. GET RANGE DATA FROM MAIN LABELS
			var range_subtotal_serviceLbl = $('#range_subtotal_serviceLbl').text();
			var range_totalPriceAfterVat_serviceLbl = $('#range_totalPriceAfterVat_serviceLbl').text();
			var range_info_tax_lbl = $('#range_totalPriceAfterVat_serviceLbl').text();
			var range_infograndtotalLbl = $('#range_infograndtotalLbl').text();
			var range_infoCommisonLbl = $('#range_infoCommisonLbl').text();
			var range_infonumberofItemsLbl = $('#range_infonumberofItemsLbl').text();

			// 2. SET RANGE DATA TO AMEND MODAL LABELS
			// $('#range_subtotal_service_amend_Lbl').text(range_subtotal_serviceLbl);
      let value_range_sub = (range_subtotal_serviceLbl || 0).toString().replace(/,/g, '');
      $('#range_subtotal_service_amend_Lbl').text(Number(value_range_sub).toLocaleString(undefined, {minimumFractionDigits: 0,maximumFractionDigits: 2}));
			$('#range_totalPriceAfterVat_service_amend_Lbl').text(range_info_tax_lbl);
			$('#range_totalPriceAfterVat_service_amend_Lbl').text(range_totalPriceAfterVat_serviceLbl);
			$('#range_infograndtotal_amend_Lbl').text(range_infograndtotalLbl);
			$('#range_sub_toptal_repica_amend_lbl').text(range_subtotal_serviceLbl);

			$('#range_commion_calc_amend_Lbl').text(parseFloat(Number(range_infoCommisonLbl).toFixed(2)));
			$('#range_infoCommison_amend_Lbl').text(Number(range_infoCommisonLbl).toFixed(2));
			$('#range_infonumberofItems_amend_Lbl').text(Number(range_infonumberofItemsLbl).toFixed(2));
			$('#range_infoCommisonInput_amend').val(Number(range_infoCommisonLbl).toFixed(2));
			$('#range_sub_toptal_repica_amend_lbl_cs').text(Number(range_subtotal_serviceLbl).toFixed(2));
			$('#range_commion_calc_amend_Lbl_cs').text(0);

			// 3. GET FLAT DATA FROM MAIN LABELS
			var flat_subtotal_serviceLbl = $('#flat_subtotal_serviceLbl').text();
			var flat_totalPriceAfterVat_serviceLbl = $('#flat_totalPriceAfterVat_serviceLbl').text();
			var range_info_tax_lbl = $('#flat_totalPriceAfterVat_serviceLbl').text();
			var flat_infograndtotalLbl = $('#flat_infograndtotalLbl').text();
			var flat_infoCommisonLbl = $('#flat_infoCommisonLbl').text();
			var flat_commion_calc_Lbl = $('#flat_commion_calc_Lbl').text();

			// 4. SET FLAT DATA TO AMEND MODAL LABELS
			// $('#flat_subtotal_serviceLbl_amd').text(flat_subtotal_serviceLbl);
      // $('#flat_subtotal_serviceLbl_amd').text(
      //     Number(flat_subtotal_serviceLbl).toLocaleString(undefined, {
      //         minimumFractionDigits: 0,
      //         maximumFractionDigits: 2
      //     })
      // );
      let value_flat_sub = (flat_subtotal_serviceLbl || 0).toString().replace(/,/g, '');

      $('#flat_subtotal_serviceLbl_amd').text(
          Number(value_flat_sub).toLocaleString(undefined, {
              minimumFractionDigits: 0,
              maximumFractionDigits: 2
          })
      );
			$('#range_totalPriceAfterVat_service_amend_Lbl').text(range_info_tax_lbl);
			$('#flat_totalPriceAfterVat_serviceLbl_amend').text(flat_totalPriceAfterVat_serviceLbl);
			$('#flat_infograndtotalLbl_amend').text(flat_infograndtotalLbl);
			$('#flat_sub_toptal_repica_lbl_amend').text(flat_subtotal_serviceLbl);
			$('#flat_sub_toptal_repica_lbl_amend_cs').text(flat_subtotal_serviceLbl);
			$('#flat_infonumberofItemsLbl_amend').text(parseFloat(Number(flat_infoCommisonLbl).toFixed(2)));
			$('#flat_commion_calc_Lbl_amd').text(flat_commion_calc_Lbl);
			$('#flat_infoCommisonLbl_amend').text(0);

			// 5. DEFINE TABLE INPUT/LABEL REFERENCES
			var flatLbl = $('#flat_infoCommisonLbl');
			var flatInp = $('#flat_commion_custom_input');
			var $rangeLbl = $('#range_infoCommisonLbl');
			var $rangeInp = $('#range_infoCommisonInput');


			// 7. CALCULATE AND SYNC FLAT COMMISSION
			var comm_flat = 0;
			 comm_flat = $('#flat_infonumberofItemsLbl').text().trim();

			$('#flat_infonumberofItemsLbl_amend').text(comm_flat);

			// 8. SYNC FLAT CUSTOM COMMISSION (CS)
			let comm_flat_CS = 0;
			comm_flat_CS = $('#flat_infoCommisonLbl').text();
			$('#flat_infoCommisonLbl_amend').text(comm_flat_CS);

			// 9. SYNC RANGE COMMISSION CALCULATION
			let comm_range = 0;
			comm_range = $('#range_commion_calc_Lbl').text();
			$('#range_commion_calc_amend_Lbl').text(parseFloat(Number(comm_range).toFixed(2)));
			// 10. SYNC FLAT AMENDED VALUES (CS)
			let comm_flat_cs_amed = $('#flat_infonumberofItems_cs_Lbl').text().replace('%', '').trim();
      // alert(comm_flat_cs_amed);
			if (flat_am == 0) {

				  $('#flat_infonumberofItemsLbl_amend_cs').text('0.00%');
		    	$('#flat_commion_custom_input_amd').val(flat_zero ? 0 : '' );

			} else {

				let val = parseFloat(flat_am) || 0;

				$('#flat_infonumberofItemsLbl_amend_cs').text(parseFloat(Number(val.toFixed(2))) + '%');
        $('#flat_commion_custom_input_amd').val(parseFloat(Number(val.toFixed(2) )));

        }

			// 11. SYNC RANGE AMENDED VALUES (CS)
			let comm_range_cs_source = $('#range_infonumberofItems_cs_Lbl').text().replace('%', '').trim();

			if (range_am == 0) {

				$('#range_commion_calc_amend_Lbl_cs').text('0.00%');
				$('#range_infoCommisonInput_amend').val(range_zero ? 0 : '' );
			} else {
				let val = parseFloat(range_am) || 0;
				// Using Number() to strip .00 trailing zeros
				$('#range_commion_calc_amend_Lbl_cs').text(Number(val.toFixed(2)) + '%');
				$('#range_infoCommisonInput_amend').val(Number(val.toFixed(2)));
			}
      	// 12. FINAL MODAL DISPLAY
        setTimeout(() => {
            const $allTickets = $('.ticket-select');
            if ($allTickets.length === 0) return;

            let statuses = [];
            $allTickets.each(function() {
                const status = ($(this).attr('data-status') || '').toLowerCase().trim();
                statuses.push(status);
            });

            const allApproved = statuses.length > 0 && statuses.every(s => s === 'approved');
            const allVerified = statuses.length > 0 && statuses.every(s => s === 'verified');


            if (allApproved) {
                toastr.warning("All tickets are already Approved. No amendments allowed.");
                $('#amendServiceCommission').modal('hide');

            }else if (allVerified) {
                // All tickets are Verified → Show Amend + Approve
                // amendBtn.attr('style', 'display: inline-block !important');
                // approveBtn.attr('style', 'display: inline-block !important');
                $('#amendServiceCommission')
                    .data('force-overlay-slide', true)
                    .addClass('edit-mode');
                syncAmendServiceCommissionSlideState(true);
                $('#amendServiceCommission').modal({
                  backdrop: 'static',
                  keyboard: false
                });
                $('#amendServiceCommission').modal('show');
                $('#commision_info_status')
                    .removeClass('text-primary text-warning text-success text-secondary text-danger text-muted')
                    .addClass('text-warning')
                    .html('<b>Waiting</b>');
            }
            else {
              toastr.warning("Tickets must be in 'Verified' status to amend. Please review the ticket statuses.");


            }

            if (typeof Waves !== 'undefined') {
                Waves.displayEffect();
            }
        }, 400);



			// Trigger the calculation functions once to ensure all other dependent labels
			// (like the actual currency amounts) update immediately upon opening
			updateFlatCommission();
			updateRangeCommission();
		});
		// Function to clean and parse currency strings
		function parseCurrency(str) {
			return parseFloat(str.replace(/[^0-9.-]+/g, "")) || 0;
		}

function updateRangeCommission() {
  var inputElement = $('#range_infoCommisonInput_amend');
  var rawInput = inputElement.val().trim(); // Use the string value

  if (rawInput === "" || rawInput === ".") {
    $('#range_commion_calc_amend_Lbl_cs').text('N/A');
    return;
  }

  var subtotal = parseFloat($('#range_subtotal_service_amend_Lbl').text().replace(/,/g, '')) || 0;
  var percentage = parseFloat(rawInput);
  var avg_com = parseFloat($('#range_commion_calc_Lbl').text().replace('%', '').trim());
  const tolerance = 0.001;

  // --- IMPROVED VALIDATION ---
  if (Math.abs(avg_com - percentage) < tolerance) {
    inputElement.val('');
    $('#range_commion_calc_amend_Lbl_cs').text('N/A');
    toastr.error('Commission cannot be equal to average commission');
    return;
  }

  if (percentage < 0) {
    inputElement.val('');
    toastr.error('Commission cannot be less than zero');
    return;
  }

  var commission = (subtotal * percentage) / 100;
  $('#range_commion_calc_amend_Lbl_cs').text(percentage + '%');
  $('#range_infoCommison_amend_Lbl').text(commission.toFixed(2));
}

function updateFlatCommission() {
  var inputElement = $('#flat_commion_custom_input_amd');
  var rawInput = inputElement.val().trim();

  if (rawInput === "" || rawInput === ".") {
    $('#flat_infonumberofItemsLbl_amend_cs').text('N/A');
    return;
  }

  var subtotal = parseFloat($('#flat_subtotal_serviceLbl_amd').text().replace(/,/g, '')) || 0;
  var percentage = parseFloat(rawInput);
  var avg_com = parseFloat($('#flat_infonumberofItemsLbl').text().replace('%', '').trim());
  const tolerance = 0.001;

  // --- IMPROVED VALIDATION ---
  if (Math.abs(avg_com - percentage) < tolerance) {
    inputElement.val('');
    $('#flat_infonumberofItemsLbl_amend_cs').text('N/A');
    toastr.error('Commission cannot be equal to average commission');
    return;
  }

  if (percentage < 0) {
    inputElement.val('');
    toastr.error('Commission cannot be less than zero');
    return;
  }

  var commission = (subtotal * percentage) / 100;
  $('#flat_infoCommisonLbl_amend').text(commission.toFixed(2));
  $('#flat_infonumberofItemsLbl_amend_cs').text(percentage + '%');
}

		// Bind the event to the input
		$('#flat_commion_custom_input_amd').on('blur focusout mouseleave', function() {

			let val = $(this).val().replace(/%/g, ''); // remove %
			if (!/^\d*\.?\d*$/.test(val)) { // allow only numbers and dot
				val = val.replace(/[^0-9.]/g, '');
			}
			$(this).data('numeric', val); // store numeric value
			$(this).val(val);
			updateFlatCommission();

		});

		// Trigger when user tabs out or presses enter
		$('#flat_commion_custom_input_amd').on('keydown', function(e) {
			if (e.key === 'Tab' || e.key === 'Enter') {
				updateFlatCommission();
			}
		});

		// Function to update the Range Commission Label


		// Updated Event Listener
		$('#range_infoCommisonInput_amend').on('blur focusout mouseleave', function() {
			let val = $(this).val().replace(/%/g, '');

			// Allow only numbers and a single dot
			if (!/^\d*\.?\d*$/.test(val)) {
				val = val.replace(/[^0-9.]/g, '');
			}

			$(this).val(val); // Update input text first
			$(this).data('numeric', val);

			updateRangeCommission(); // Then calculate
		});

		// Also trigger when user tabs out or presses enter
		$('#range_infoCommisonInput_amend').on('keydown', function(e) {
			if (e.key === 'Tab' || e.key === 'Enter') {
				updateRangeCommission();
			}
		});

		function updateCalculationsWithCustomRate(prefix, customRate) {
			let subtotal = parseFloat($(`#${prefix}_subtotal_serviceLbl`).text().replace(/,/g, '')) || 0;

			// Formula: (Subtotal * CustomRate) / 100
			const totalCommission = (subtotal * customRate) / 100;

			// Update the Commission Calculation Label
			$(`#${prefix}_commion_calc_Lbl`).text(totalCommission.toLocaleString(undefined, {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			}));

			// Update the average rate display
			$(`#${prefix}_infonumberofItemsLbl`).text(customRate.toFixed(2) + '%');
		}



		const $wrapper = $('#employee_autocomplete_wrapper');
		const $dropdown = $('#employee_search_results');

		// Flag to track if mouse is over dropdown
		let isMouseOverDropdown = false;

		// // Mouse enters dropdown
		// $dropdown.on('mouseenter', function() {
		//     isMouseOverDropdown = true;
		// });

		// // Mouse leaves dropdown
		// $dropdown.on('mouseleave', function() {
		//     isMouseOverDropdown = false;
		//     setTimeout(() => {
		//         if (!document.activeElement.isEqualNode($('#employee_name')[0])) {
		//             $dropdown.addClass('d-none');
		//         }
		//     }, 150);
		// });

		let employeeSearchTimer;

		// $('#employee_name').on('input', function () {
		//     let keyword = $(this).val().trim();


		//     if (keyword.length === 0) {
		//         $('#employee_search_results').addClass('d-none').html('');
		//         return;
		//     }

		//     $.ajax({
		//         url: '/search-employee-autocomplete',
		//         type: 'GET',
		//         data: { q: keyword },
		//         success: function (res) {
		//             $('#employee_search_results')
		//                 .removeClass('d-none')
		//                 .html(res.html);
		//         }
		//     });
		// });

		function selectEmployee(id, name) {
			$('#employee_name').val(name);
			$('#selected_employee_id').val(id); // hidden input
			global_employe_id = id;

			$('#employee_search_results').addClass('d-none').html('');
		}
		$(document).on('click', function(e) {
			if (!$(e.target).closest('#employee_name, #employee_search_results').length) {
				$('#employee_search_results').addClass('d-none');
			}
		});
		// Hide dropdown on input blur if mouse not over it
		$('#employee_name').on('blur', function() {
			setTimeout(() => {
				if (!isMouseOverDropdown) {
					$dropdown.addClass('d-none');
				}
			}, 150);
		});


		function employeeName_clear_error() {
			$('#employee_name_error').text('');
		}

		function status_clear_error() {
			$('#employee_status_error').text('');
		}

		function remark_clear_error() {
			$('#employee_remark_error').text('');
		}

		function markRowInputInvalid($input) {
			$input.css({
				border: '1px solid red',
				background: '#ffe6e6'
			});
		}

		$('#adds_commision').off('click').on('click', function() {
			const $lastRow = $('#employee_commission_table tbody tr:last');

			if ($lastRow.length && !isLastCommisionRowValid($lastRow)) {
				notifyIncompleteRow($lastRow);
				return;
			}
			$('#employee_commission_table_tfoot').show();
			addCommision();
		});



		function addCommision() {
			const $tbody = $('#employee_commission_table > tbody');
			const rowCount = $tbody.find('tr').length + 1;

			const services = @json($services);
			let serviceOptions = '';
			services.forEach(service => {
				serviceOptions += `<option value="${service.id}">${service.service_name}</option>`;
			});
			$('#employee_commission_table_tfoot').show();

			const newRow = `
        <tr>
            <td style="font-weight:bold;width:3%;text-align:center;">${rowCount}</td>
            <td style="width:5%;">
                <select name="services[terapist][]" class="form-select form-select-sm service">
                    <option value="">Select Service</option>
                    ${serviceOptions}
                </select>
            </td>
            <td style="width:5%;">
                <select name="terapist[type][]" class="form-select form-select-sm terapist_type" disabled>
                    <option value="">Select</option>
                    <option value="Main">Main</option>
                    <option value="Assistant">Assistant</option>
                </select>
            </td>
            <td style="width:5%;">
                <input type="number" name="price[number][]" class="price form-control" placeholder="Price" />
            </td>
            <td style="width:5%;">
                <input type="text" name="commission[number][]" class="form-control commission" placeholder="Commission" />
            </td>
            <td style="width:5%;">
                <input type="text" name="commission[percentage][]" class="form-control commission_percetage" placeholder="Commission %" />
            </td>
            <td style="width:3%;text-align:center;">


                                              <!-- Tooltip box (BOTTOM) -->
                <i class="fa-solid fa-circle-info info-icon-add-commition"
                  data-tooltip-text="Select Service"
                  data-tooltip-offset-x="-60"></i>




                <button type="button" class="btn btn-light btn-sm remove-tr" title="Remove">
                    <i class="fa fa-times fa-lg text-danger"></i>
                </button>
            </td>
        </tr>
     `;

			$tbody.append(newRow);
			// Initialize Select2 for the new row
			$tbody.find('select.service').last().select2({
				minimumResultsForSearch: -1,
				width: '100%'
			});
			$tbody.find('select.terapist_type').last().select2({
				minimumResultsForSearch: -1,
				width: '100%'
			});

			renumberRows();

			$('.commission_percetage').attr('readonly', true).addClass('readonly-style');

			// Service change
			$tbody.find('select.service').last().on('change', function() {


				const serviceId = $(this).val();
				const $row = $(this).closest('tr');
						$row.find('input.commission_percetage').val('');

         $row.find('.price, .commission, .commission_percetage').removeClass('is-invalid');
				if (!serviceId) return;
				$.ajax({
					url: '/get-commission',
					method: 'POST',
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						service_id: serviceId
					},
					success: function(response) {
						const $therapistSelect = $row.find('select.terapist_type');


						const $commission = $row.find('input.commission');
						const $percentage = $row.find('input.commission_percetage');

						if (response.commission === 'Range') {

							$therapistSelect.html('<option value="Range" selected>Range</option>')
								.prop('disabled', true)
								.trigger('change.select2');
							$row.find('.info-icon-add-commition').attr('data-tooltip-text',
								"Service Unit Price − (Commission % / 100)");
							$row.data('service_range', 1);
							$commission.val('Range').attr('readonly', true).addClass('readonly-style');

							$percentage.val('Range').attr('readonly', true).addClass('readonly-style');

						} else {

							populateTherapistRoleOptions(
								$therapistSelect,
								response.therapist_roles || []
							);
              $therapistSelect.removeClass('readonly-style');
							$row.find('.info-icon-add-commition').attr('data-tooltip-text',
								"Service Unit Price − Ingredient (Commission % / 100)");
							$row.data('service_range', 0);
							$commission
								.val('')
								.removeAttr('readonly')
								.removeClass('readonly-style');

							$percentage
								.val('')
								.removeAttr('readonly')
								.removeClass('readonly-style');
							$percentage.attr('readonly', true).addClass('readonly-style');
						}

						if (response.commission === 'Range') {
							$row.find('input.commission').val(response.commission);
							$row.find('input.commission_percetage').val(response.commission_percentage);
						} else {
							$row.find('input.commission').val('');
							$row.find('input.commission_percetage').val('');
						}

						$row.find('input.price').val(response.service_price);

						calculateTotals();
					}
				});
			});

			// Therapist type change using delegated event on tbody
			$('#employee_commission_table tbody').on('change', 'select.terapist_type', function() {
				if ($(this).prop('disabled')) return;

				const $row = $(this).closest('tr');
				const serviceId = $row.find('select.service').val();
				const therapistType = $(this).val();
				if (!serviceId || !therapistType) return;

				$.ajax({
					url: '/get-commission',
					method: 'POST',
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						service_id: serviceId,
						therapist_type: therapistType
					},
					success: function(response) {
						if (response.commission === 'Range') return;



						$row.find('input.commission').val(response.commission);
						$row.find('input.price').val(response.service_price);
						$row.find('input.commission_percetage').val(response.commission_percentage)
							.addClass('readonly-style').prop('readonly', true);


						calculateTotals();
					}
				});
			});

			// calculateTotals();
			return $tbody.find('tr').last();
		}

		function populateTherapistRoleOptions($select, roles, selectedRole = '') {
			const normalizedRoles = [...new Set(
				(roles || [])
					.map(role => String(role || '').trim())
					.filter(Boolean)
			)];

			if (selectedRole && selectedRole !== 'Type' && !normalizedRoles.includes(selectedRole)) {
				normalizedRoles.push(selectedRole);
			}

			$select.empty().append($('<option>', {
				value: '',
				text: normalizedRoles.length ? 'Select' : 'No therapist roles'
			}));

			normalizedRoles.forEach(role => {
				$select.append($('<option>', {
					value: role,
					text: role
				}));
			});

			$select
				.prop('disabled', normalizedRoles.length === 0)
				.val(selectedRole || '')
				.trigger('change.select2');
		}

		var add_and_edit_com_tooltip = "...";
		$('body').on('mouseenter', '.info-icon-add-commition', function() {

			const text = $(this).attr('data-tooltip-text') || 'No info';
			const offsetX = parseInt($(this).attr('data-tooltip-offset-x')) || 0;

			const tooltip = $(`
        <div class="custom-tootip-add-commistion">
            ${text}
        </div>
    `);

			$('body').append(tooltip);

			const offset = $(this).offset();

			tooltip.css({
				top: offset.top + 25,
				left: offset.left - (tooltip.outerWidth() / 2) + 10 + offsetX,
				position: 'absolute'
			});

			$(this).data('tooltip', tooltip);
		});

		$('body').on('mouseleave', '.info-icon-add-commition', function() {
			$(this).data('tooltip').remove();
		});


		function renumberRows() {
			let rowCount = 0;
			$('#employee_commission_table > tbody tr').each(function(index) {
				$(this).children('td').first().text(index + 1); // Set row number
				rowCount = index + 1;
			});

			// Update number of items label if needed
			$('#numberofItemsLbl').html(rowCount);

			// Show or hide tfoot based on row count
			if (rowCount === 0) {
				$('#employee_commission_table tfoot').hide(); // use the actual <tfoot> selector
			} else {
				$('#employee_commission_table tfoot').show();
			}
		}

		function setRowTherapistToManualType($row) {
			const $therapist = $row.find('select.terapist_type');
			if (!$therapist.length || $row.data('service_range') == 1) return;

			$therapist.prop('disabled', false);
			$therapist.find('.appended-type').remove();
			$therapist.prepend('<option class="appended-type" value="Type">Type</option>');
			setTherapistToType($therapist);
		}

		// When user clears Commission using backspace
		// When typing in Commission → if empty, clear Commission %
		$('#employee_commission_table tbody').on('input', 'input.commission','input.price', function() {
			const $row = $(this).closest('tr');
			const value = $(this).val().trim();
			$row.find('input.commission_percetage').val('');
			if (value === '') {
				$row.find('input.commission_percetage').val('');
			}
			calculateTotals();
		});

		// When typing in Price → if empty, clear Commission + Commission %
		$('#employee_commission_table tbody').on('input', 'input.price', function() {

			const $row = $(this).closest('tr');
      $row.find('input.commission_percetage').attr('readonly', true).addClass('readonly-style');

			const value = $(this).val().trim();
			const service_range = $row.data('service_range');
		  const $therapist = $row.find('select.terapist_type');
			const $commission = $row.find('input.commission');
			const $percentage = $row.find('input.commission_percetage');
      const  $price = $row.find('input.price');
			if (value === '') {
				// ✅ Reset everything
				$commission.val('').removeAttr('readonly').removeClass('readonly-style');
				$percentage.val('').removeAttr('readonly').removeClass('readonly-style');
			} else {
				if (service_range == 1) {
					// ✅ RANGE MODE

         $therapist.prepend('<option class="appended-type" value="Type">Type</option>');
            $therapist.val('Type').trigger('change.select2');
            setTherapistToType($therapist);

					$commission
						.val('Range')
						.attr('readonly', true)
						.addClass('readonly-style');

					$percentage
						.val('Range')
						.attr('readonly', true)
						.addClass('readonly-style');
				} else {

					// ✅ NORMAL MODE
					$commission
						.val('')
						.removeAttr('readonly')
						.removeClass('readonly-style');

					// $percentage
					// 	.val('')
					// 	.removeAttr('readonly')
					// 	.removeClass('readonly-style');
          const service = $row.find('.service');
          if(service == null || service.val() == '') {
              toastr.error('Please select a service first');
              $percentage.val('').attr('readonly', true).addClass('readonly-style');
              $commission.val('').attr('readonly', true).addClass('readonly-style');

             $price.val('');// re-trigger price input to update

             return;
          }
		    	$percentage.val('').attr('readonly', true).addClass('readonly-style');
          if (value !== '') {
            // 👉 User typed

            $therapist.prop('disabled', false);

            // Remove old
            $therapist.find('.appended-type').remove();

            // Add + select
            $therapist.prepend('<option class="appended-type" value="Type">Type</option>');
            $therapist.val('Type').trigger('change.select2');
            setTherapistToType($therapist);
            // // 🔒 LOCK select2 (no open)
            // $therapist.on('select2:opening.readonly', function(e) {
            // 	e.preventDefault();
            // });

            $therapist.addClass('readonly-style');

          } else {
            // 👉 EMPTY → reset

            $therapist.find('.appended-type').remove();

            $therapist.html(`
                    <option value="">Select</option>
                    <option value="Main">Main</option>
                    <option value="Assistant">Assistant</option>
                `);

            // 🔓 UNLOCK select2
            $therapist.off('select2:opening.readonly');

            $therapist.removeClass('readonly-style');

            $therapist.val('').trigger('change.select2');
          }

				}
			}

			calculateTotals();
		});
		$(document).on('input', '.commission', function() {

			const $row = $(this).closest('tr');

			let price = parseFloat($row.find('.price').val()) || 0;
			let commission = parseFloat($(this).val()) || 0;
			const commissionValue = $(this).val().trim();

			if (commissionValue !== '' && commissionValue !== 'Range') {
				setRowTherapistToManualType($row);
			}

			if (price > 0) {
				let percentage = (commission / 100) * price;
				$row.find('.commission_percetage').val(percentage.toFixed(2));
			}

			calculateTotals();

		});
		// Listener for changes in the Range Table

		function get_commission_range_for_total(range_sum, serviceId, badgeId) {
			$.ajax({
				url: '/get-commission_range',
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: {
					service_id: serviceId,
					range_sum: range_sum
				},
				success: function(response) {
					const $badge = $(`#${badgeId}`);
					if (response.commission === 'Range') {
						$badge.text('Range').addClass('text-info');
					} else {
						const val = parseFloat(response.commission || 0).toFixed(2);
						$badge.text(val).removeClass('text-info');
					}

					// Re-trigger global summary since a daily total just changed
					if (typeof updateGlobalSummary === "function") updateGlobalSummary();
				},
				error: function() {
					$(`#${badgeId}`).text('Error').addClass('text-danger');
				}
			});
		}

		function calculateTotals() {
			let subtotal = 0;
			let totalCommissionAmount = 0;
			let rowCount = 0;
			let sumPercentage = 0;
			const vatRate = 0.15;

			$('#commissionTableBody tr').each(function() {
				let price = parseFloat($(this).find('input.price').val()) || 0;
				let commission = parseFloat($(this).find('input.commission').val()) || 0;
				let percentage = parseFloat($(this).find('input.commission_percetage').val()) || 0;

				subtotal += price;
				totalCommissionAmount += commission;
				sumPercentage += percentage;
				rowCount++;
			});

			// 1. Calculate Tax and Grand Total
			let vatAmount = subtotal * vatRate;
			let grandTotal = subtotal + vatAmount;

			// 2. Calculate Average Percentage
			let avgPercentage = rowCount > 0 ? (sumPercentage / rowCount) : 0;

			// 3. Update the UI - Matching your HTML table structure
			$('#subtotal_serviceLbl').text(subtotal.toFixed(2));

			// Display the Tax Amount (15% portion)
			$('#totalPriceAfterVat_serviceLbl_add').text(vatAmount.toFixed(2));

			// Display the Grand Total (Subtotal + Tax)
			$('#infograndtotalLbl').text(grandTotal.toFixed(2));

			// Update other tracking fields
			$('#totalPrice').text(subtotal.toFixed(2));
			$('#totalCommission').text(totalCommissionAmount.toFixed(2));
			$('#totalCommissionPercentage').text(avgPercentage.toFixed(2) + '%');

			// Update count of items
			$('#infonumberofItemsLbl').text(rowCount);
		}

		$('#employee_commission_table tbody').on('input', 'input.commission', function() {
			const $row = $(this).closest('tr');
			const $therapist = $row.find('select.terapist_type');
			const value = $(this).val().trim();
      const service = $row.find('.service');
      const $commission = $row.find('input.commission');
			const $percentage = $row.find('input.commission_percetage');
			if ($row.data('service_range') == 1) return;

			if (value !== '') {
				// 👉 User typed
        if(service == null || service.val() == '') {
              toastr.error('Please select a service first');
              $percentage.val('').attr('readonly', true).addClass('readonly-style');
              $commission.val('').attr('readonly', true).addClass('readonly-style');
             $price.val(''); // re-trigger price input to update

             return;
        }
				$therapist.prop('disabled', false);

				// Remove old
				$therapist.find('.appended-type').remove();

				// Add + select
        $therapist.prepend('<option class="appended-type" value="Type">Type</option>');
        $therapist.val('Type').trigger('change.select2');
                    setTherapistToType($therapist);


				// // 🔒 LOCK select2 (no open)
				// $therapist.on('select2:opening.readonly', function(e) {
				// 	e.preventDefault();
				// });

				$therapist.addClass('readonly-style');

			} else {
				// 👉 EMPTY → reset

				$therapist.find('.appended-type').remove();

				$therapist.html(`
                <option value="">Select</option>
                <option value="Main">Main</option>
                <option value="Assistant">Assistant</option>
            `);

				// 🔓 UNLOCK select2
				$therapist.off('select2:opening.readonly');

				$therapist.removeClass('readonly-style');

				$therapist.val('').trigger('change.select2');
			}
		});

		// 5. CRITICAL: Event Listeners for Live Updates
		$(document).on('input', 'input.price, input.commission, input.commission_percetage', function() {
			calculateTotals();
		});

		// Also recalculate when a row is removed
		$(document).on('click', '.remove-tr', function() {
			$(this).closest('tr').remove();
			calculateTotals();
		});
		$(document).on('input', '.price, .commission,.commission_percetage', function() {
			calculateTotals();
		});




		// Clear visual errors on input
		$('#employee_commission_table').on('input', 'input', function() {
			const $input = $(this);
			$input.closest('td').removeClass('bg-danger-subtle');
			$input.removeClass('is-invalid').css('background-color', '');
		});

		$('#employee_commission_table tbody').on('input change',
			'input, select[name="services[terapist][]"], select[name="service[status][]"]',
			function() {
				const $row = $(this).closest('tr');
				const val = $(this).val();

				// Remove red border on the current field if filled
				if (val && val !== "") {
					$(this).removeClass('border-danger').css('background-color', '');
					// If using Select2, also remove highlight from container
					const select2Container = $(this).next('.select2-container');
					if (select2Container.length) {
						select2Container.find('.select2-selection').removeClass('border-danger').css('background-color',
							'');
					}
				}

				// Check if all inputs AND status select are filled
				let allFilled = true;

				// Check inputs
				$row.find('input').each(function() {
					if (!$(this).val()) allFilled = false;
				});

				// Check status selects
				$row.find('select[name="service[status][]"]').each(function() {
					const val = $(this).val();
					if (!val || val === "") allFilled = false;
				});

				$row.find('select[name="services[terapist][]"]').each(function() {
					const val = $(this).val();
					if (!val || val === "") allFilled = false;
				});
				if (allFilled) $row.removeClass('errorotable');

			});
		$('#selected_year_month').on('change', function() {
			const selectedMonth = $(this).val();

			// Optional: update hidden field
			$('#active_month').val(selectedMonth);


		});

		function isLastCommisionRowValid($row) {
			let valid = true;
			$row.find('input').each(function() {
				if (!$(this).val()) valid = false;
			});
			return valid;
		}
		// Notify user about incomplete row
		function notifyIncompleteRow($row) {
			const missingFields = [];

			// Remove previous highlight
			$row.removeClass('errorotable');
			$row.find('input, select').removeClass('border-danger').css('background-color', '');

			// Check input fields
			$row.find('input').each(function() {
				if (!$(this).val()) {
					missingFields.push('Field'); // or customize label
					$(this).addClass('border-danger').css('background-color', '#f8d7da');
				}
			});

			// Check commision status select (works with Select2 too)
			$row.find('select[name="services[status][]"]').each(function() {
				const val = $(this).val();
				if (!val || val === "") { // treat empty string as missing
					missingFields.push('Status');
					$(this).addClass('border-danger').css('background-color', '#f8d7da');
					// if using Select2, add class to the visible container too
					const select2Container = $(this).next('.select2-container');
					if (select2Container.length) {
						select2Container.find('.select2-selection').addClass('border-danger').css('background-color',
							'#f8d7da');
					}
				} else {
					$(this).removeClass('border-danger').css('background-color', '');
					const select2Container = $(this).next('.select2-container');
					if (select2Container.length) {
						select2Container.find('.select2-selection').removeClass('border-danger').css(
							'background-color', '');
					}
				}
			});
			// Check terapist servcie select (works with Select2 too)

			$row.find('select[name="services[terapist][]"]').each(function() {
				const val = $(this).val();
				if (!val || val === "") { // treat empty string as missing
					missingFields.push('Therapist');
					$(this).addClass('border-danger').css('background-color', '#f8d7da');
					// if using Select2, add class to the visible container too
					const select2Container = $(this).next('.select2-container');
					if (select2Container.length) {
						select2Container.find('.select2-selection').addClass('border-danger').css('background-color',
							'#f8d7da');
					}
				} else {
					$(this).removeClass('border-danger').css('background-color', '');
					const select2Container = $(this).next('.select2-container');
					if (select2Container.length) {
						select2Container.find('.select2-selection').removeClass('border-danger').css(
							'background-color', '');
					}
				}
			});

			if (!missingFields.length) return; // nothing missing → exit

			// Show generic error
			toastr.error('Please fill the highlighted fields');

			// Focus first empty input or select
			const $firstMissing = $row.find('input, select').filter(function() {
				const val = $(this).val();
				return !val || val === "";
			}).first();

			if ($firstMissing.length) $firstMissing.focus();
		}



		$(document).on('click', '.remove-tr', function() {
			$(this).closest('tr').remove();
			renumberRows();
			calculateTotals();
		});

		$(document).on('click', '.remove-tr', function() {
			$(this).closest('tr').remove();
			renumberRows();
			calculateTotals();
		});

		// renderCalendar removed (consolidated lower in the file)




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

		// Save button
		function highlightField($el) {
			if (!$el || !$el.length) return;
			$el.addClass('border-danger').css('background-color', '#f8d7da');
			// Select2 container
			const $s2 = $el.next('.select2-container');
			if ($s2.length) $s2.find('.select2-selection').addClass('border-danger').css('background-color', '#f8d7da');
			try {
				$el.focus();
			} catch (e) {}
		}
function setTherapistToType($therapist) {
    $therapist.prop('disabled', false);
    $therapist.find('.appended-type').remove();
    $therapist.prepend('<option class="appended-type" value="Type">Type</option>');
    $therapist.val('Type').trigger('change.select2');
    $therapist.addClass('readonly-style');

    // Attach the hider
    $therapist.on('select2:open', function () {
        setTimeout(function() {
            // Hide "Type" and "Select" from the results list
            $('.select2-results__option').each(function () {
                const txt = $(this).text().trim();
                if (txt === "Type" || txt === "Select") {
                    $(this).css('display', 'none');
                }
            });
        }, 0);
    });
}

$('#savebutton_commission').off('click').on('click', function() {

    // === NEW: Save currently focused ticket before any operation ===
    saveCurrentFocusedTicket();

    // Clear previous errors
    $('.error-text-range').text('');
    $('.is-invalid').removeClass('is-invalid');

    const employeeName = $('#employee_name').val();
    const selectedEmployeeId = $('#employee_name').val();
    const dateVal = $('#date').val();

    const tiketVal = $('#tiket').val()?.trim();
    const employeeStatus = $('#employee_status').val();
    const remark = $('#remark_commission').val()?.trim();

    let hasTopError = false;
    let firstInvalid = null;

    // -------------------------
    // HEADER VALIDATION
    // -------------------------

    if (!employeeName) {
        $('#employee_name-error').text('Employee is required.');
        firstInvalid = firstInvalid || $('#employee_name');
        hasTopError = true;
    } else if (!selectedEmployeeId) {
        $('#employee_name-error').text('Please select employee from list.');
        firstInvalid = firstInvalid || $('#employee_name');
        hasTopError = true;
    }

    if (!dateVal) {
        $('#date-error').text('Date is required.');
        firstInvalid = firstInvalid || $('#date');
        hasTopError = true;
    }

    if (!tiketVal) {
        $('#tiket-error').text('Ticket # is required.');
        firstInvalid = firstInvalid || $('#tiket');
        hasTopError = true;
    }

    if (!employeeStatus) {
        $('#employee_status-error').text('Status is required.');
        firstInvalid = firstInvalid || $('#employee_status');
        hasTopError = true;
    }



    // -------------------------
    // ROW VALIDATION
    // -------------------------

    const $rows = $('#employee_commission_table tbody tr');

    if ($rows.length === 0) {
        toastr.error('Please add at least one service row.');
        return;
    }

    let rowError = false;

    $rows.each(function(index) {
        const $row = $(this);
        const $service = $row.find('.service');
        const $therapist = $row.find('.terapist_type');
        const $price = $row.find('.price');
        const $commission = $row.find('.commission');

        let hasError = false;

        // Clear old errors
        $row.find('input, select').removeClass('is-invalid');

        // Required validation
        if (!$service.val()) {
            $service.addClass('is-invalid');
            $service.next('.select2-container').find('.select2-selection')
                .addClass('is-invalid').css('background-color', '#ffe6e6');
            hasError = true;
        }

        if (!$therapist.prop('disabled') && !$therapist.val()) {
            $therapist.addClass('is-invalid');
             $therapist.next('.select2-container').find('.select2-selection')
                .addClass('is-invalid').css('background-color', '#ffe6e6');

            hasError = true;
        }

        if (!$price.val()) {
            $price.addClass('is-invalid');
            hasError = true;
        }

        if (!$commission.val() || ($commission.val() === 'Range' && $row.data('service_range') !== 1)) {
            $commission.addClass('is-invalid');
            hasError = true;
        }

        if (hasError) {
            toastr.error(`Row ${index + 1}: Please fill all required fields.`);
            $row.find('.is-invalid').first().focus();
            rowError = true;
            return false;
        }

        // Negative validation
        if (parseFloat($price.val()) < 0 || parseFloat($commission.val()) < 0) {
            $price.addClass('is-invalid');
            $commission.addClass('is-invalid');
            toastr.error(`Row ${index + 1}: Values cannot be negative.`);
            rowError = true;
            return false;
        }
    });
    if (hasTopError || rowError) {
        toastr.error('Please fill all required fields.');
        if (firstInvalid) firstInvalid.focus();
        return;
    }
    // if () return;

    // -------------------------
    // SUBMIT AJAX
    // -------------------------
    const isEdit = $('#is_edit_commision').val();
    const formData = $('#commision_register').serialize();

    $.ajax({
        url: '/save_commission',
        type: 'POST',
        data: formData,
        beforeSend() {
            blockUI(
                cardSection,
                isEdit == 1 ?
                'Updating commission information, please wait...' :
                'Saving commission information, please wait...'
            );

            $('#savebutton_commission')
                .prop('disabled', true)
                .text(isEdit == 1 ? 'Updating...' : 'Saving...');
        },
        complete() {
            $('#savebutton_commission')
                .prop('disabled', false)
                .text(isEdit == 1 ? 'Update' : 'Save');
            unblockUI(cardSection);
        },
        success(res) {

            $('#employee_name').off('select2:opening.readonly');
            $('#employee_name').prop('disabled', false);

            toastr.success(res.message || 'Saved successfully');
                 // Update the month dropdown (this was missing)
            $('#selected_year_month').val(res.month).trigger('change.select2');
            const newMonth = parseInt(res.month) || currentMonth;   // fallback

            currentMonth = newMonth;                     // ← Update global

            close_commision_register_modal();

            reloadCommissionTable(newMonth);



            // reloadCommissionTable(res.month);
            global_employe_id = employeeName;
            
            // === IMPORTANT: Restore focus after data is reloaded ===
            loadCommissionData(global_employe_id, currentMonth, [], function() {
                setTimeout(() => {
                    restoreFocusedTicket();
                    updateActionButtons();
                    checkAmendButtonVisibility();
                    calculatePricing('flat');
                    calculatePricing('range');
                }, 500);
            });

            $('#active_month').val(res.month);
            $('#commision_id').val('');
            $('#addServiceCommission').modal('hide');
            unblockUI(cardSection);
        },
        error(xhr) {
            $('.text-danger').text('');
            $('#savebutton_commission')
                .prop('disabled', false)
                .text(isEdit == 1 ? 'Update' : 'Save');

            if (xhr.status === 422 && xhr.responseJSON.errors) {
                const errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value) {
                    const field = key.replace(/\./g, '_');
                    $('#' + field + '-error').text(value[0]);
                    $('#' + field).addClass('is-invalid');
                });

                if (errors.tiket_number) {
                    toastr.error('Ticket Number already exists!');
                } else {
                    toastr.error('Please correct the highlighted errors.');
                }
            } else {
                toastr.error('Save failed. Please try again.');
            }
        }
    });
});
		// $('#savebutton_commission').off('click').on('click', function() {
    //   // === STEP 1: SAVE CURRENT FOCUSED TICKET BEFORE SAVING ===
    //   saveCurrentFocusedTicket();

		// 	// Clear previous errors
		// 	$('.error-text-range').text('');
		// 	$('.is-invalid').removeClass('is-invalid');

		// 	const employeeName = $('#employee_name').val();
		// 	const selectedEmployeeId = $('#employee_name').val();
		// 	const dateVal = $('#date').val();

		// 	const tiketVal = $('#tiket').val()?.trim();
		// 	const employeeStatus = $('#employee_status').val();
		// 	const remark = $('#remark_commission').val()?.trim();

		// 	let hasTopError = false;
		// 	let firstInvalid = null;

		// 	// -------------------------
		// 	// HEADER VALIDATION
		// 	// -------------------------

		// 	if (!employeeName) {
		// 		$('#employee_name-error').text('Employee is required.');
		// 		firstInvalid = firstInvalid || $('#employee_name');
		// 		hasTopError = true;
		// 	} else if (!selectedEmployeeId) {
		// 		$('#employee_name-error').text('Please select employee from list.');
		// 		firstInvalid = firstInvalid || $('#employee_name');
		// 		hasTopError = true;
		// 	}

		// 	if (!dateVal) {
		// 		$('#date-error').text('Date is required.');
		// 		firstInvalid = firstInvalid || $('#date');
		// 		hasTopError = true;
		// 	}

		// 	if (!tiketVal) {
		// 		$('#tiket-error').text('Ticket # is required.');
		// 		firstInvalid = firstInvalid || $('#tiket');
		// 		hasTopError = true;
		// 	}

		// 	if (!employeeStatus) {
		// 		$('#employee_status-error').text('Status is required.');
		// 		firstInvalid = firstInvalid || $('#employee_status');
		// 		hasTopError = true;
		// 	}

		// 	// if (!remark) {
		// 	//     $('#remark_commission-error').text('Remark is required.');
		// 	//     firstInvalid = firstInvalid || $('#remark_commission');
		// 	//     hasTopError = true;
		// 	// } else if (remark.length > 500) {
		// 	//     $('#remark_commission-error').text('Remark must be under 500 characters.');
		// 	//     firstInvalid = firstInvalid || $('#remark_commission');
		// 	//     hasTopError = true;
		// 	// }

		// 	if (hasTopError) {
		// 		toastr.error('Please fill all required fields.');
		// 		if (firstInvalid) firstInvalid.focus();

		// 		return;
		// 	}

		// 	// -------------------------
		// 	// ROW VALIDATION
		// 	// -------------------------

		// 	const $rows = $('#employee_commission_table tbody tr');

		// 	if ($rows.length === 0) {
		// 		toastr.error('Please add at least one service row.');
		// 		return;
		// 	}

		// 	let rowError = false;

    //   $rows.each(function(index) {

    //       const $row = $(this);

    //       const $service = $row.find('.service');
    //       const $therapist = $row.find('.terapist_type');
    //       const $price = $row.find('.price');
    //       const $commission = $row.find('.commission');

    //       let hasError = false;

    //       // Clear old errors
    //       $row.find('input, select').removeClass('is-invalid');

    //       // 🔴 Required validation
    //       if (!$service.val()) {
    //           $service.addClass('is-invalid');
    //           $service.next('.select2-container').find('.select2-selection')
    //               .addClass('is-invalid')
    //               .css('background-color', '#ffe6e6');
    //           hasError = true;
    //       }

    //       // only validate therapist if enabled
    //       if (!$therapist.prop('disabled') && !$therapist.val()) {
    //           $therapist.addClass('is-invalid');
    //           hasError = true;
    //       }

    //       if (!$price.val()) {
    //           $price.addClass('is-invalid');
    //           hasError = true;
    //       }

    //       if (!$commission.val() || ($commission.val() === 'Range' && $row.data('service_range') !== 1)) {
    //           $commission.addClass('is-invalid');
    //           hasError = true;
    //       }

    //       // 🔴 Stop if empty
    //       if (hasError) {

    //           if ($commission.val() === 'Range') {
    //               $commission.focus();


    //           } else {
    //               toastr.error(`Row ${index + 1}: Please fill all required fields.`);
    //             $row.find('.is-invalid').first().focus();


    //             rowError = true;
    //                        const $therapist = $row.find('select.terapist_type');

    //               // check if empty
    //               if (!$therapist.val()) {
    //                   hasError = true;

    //                   // add invalid class to original select
    //                   $therapist.addClass('is-invalid');

    //                   // ALSO add to select2 UI
    //                   $therapist.next('.select2-container')
    //                       .find('.select2-selection')
    //                       .addClass('is-invalid');
    //               }
    //             return false;
    //           }


    //       }

    //       // 🔴 Negative validation
    //       if (parseFloat($price.val()) < 0 || parseFloat($commission.val()) < 0) {
    //           $price.addClass('is-invalid');
    //           $commission.addClass('is-invalid');

    //           toastr.error(`Row ${index + 1}: Values cannot be negative.`);
    //           rowError = true;
    //           return false;
    //       }

    //   });
		// 	if (rowError) return;

		// 	// -------------------------
		// 	// SUBMIT AJAX
		// 	// -------------------------
		// 	const isEdit = $('#is_edit_commision').val();
		// 	const formData = $('#commision_register').serialize();

		// 	$.ajax({
		// 		url: '/save_commission',
		// 		type: 'POST',
		// 		data: formData,
		// 		beforeSend() {
		// 			blockUI(
		// 				cardSection,
		// 				isEdit == 1 ?
		// 				'Updating commission information, please wait...' :
		// 				'Saving commission information, please wait...'
		// 			);

		// 			$('#savebutton_commission')
		// 				.prop('disabled', true)
		// 				.text(isEdit == 1 ? 'Updating...' : 'Saving...');
		// 		},
		// 		complete() {
		// 			$('#savebutton_commission')
		// 				.prop('disabled', false)
		// 				.text(isEdit == 1 ? 'Update' : 'Save');
		// 			unblockUI(cardSection);
		// 		},
		// 		success(res) {

		// 			// remove readonly behavior
		// 			$('#employee_name').off('select2:opening.readonly');
		// 			// optionally allow user to change again
		// 			$('#employee_name').prop('disabled', false);
		// 			toastr.success(res.message || 'Saved successfully');

		// 			close_commision_register_modal();
		// 			reloadCommissionTable(res.month);
		// 			global_employe_id = employeeName;
		// 			loadCommissionData(global_employe_id, currentMonth);

		// 			$('#active_month').val(res.month);
		// 			$('#commision_id').val('');
		// 			$('#addServiceCommission').modal('hide');
		// 			unblockUI(cardSection);

		// 		},
		// 		error(xhr) {
		// 			// Clear any previous error messages first
		// 			$('.text-danger').text('');

		// 			// if(isEdit)
		// 			$('#savebutton_commission')
		// 				.prop('disabled', false)
		// 				.text(isEdit == 1 ? 'Update' : 'Save');
		// 			if (xhr.status === 422 && xhr.responseJSON.errors) {
		// 				const errors = xhr.responseJSON.errors;

		// 				$.each(errors, function(key, value) {
		// 					// key will be "tiket_number"
		// 					// field becomes "tiket_number"
		// 					const field = key.replace(/\./g, '_');

		// 					// This selects #tiket_number-error
		// 					$('#' + field + '-error').text(value[0]);

		// 					// Optional: Add an error class to the input for visual feedback
		// 					$('#' + field).addClass('is-invalid');
		// 				});
		// 				$('#commision_id').val('');

		// 				// Specific Toastr for duplication or general validation
		// 				if (errors.tiket_number) {
		// 					toastr.error('Ticket Number already exists!');
		// 				} else {
		// 					toastr.error('Please correct the highlighted errors.');
		// 				}
		// 			} else {
		// 				toastr.error('Save failed. Please try again.');
		// 			}
		// 		}
		// 	});

		// });
$(document).on('input change', '#employee_commission_table input, #employee_commission_table select', function () {
    const $el = $(this);

    // remove normal input error
    $el.removeClass('is-invalid');

    // remove row highlight (optional)
    $el.closest('tr').removeClass('table-danger');

    // ✅ if it's a Select2 element
    if ($el.hasClass('service') || $el.hasClass('terapist_type')) {
        $el.next('.select2-container')
            .find('.select2-selection')
            .removeClass('is-invalid')
            .css('background-color', '');
    }
});

// Listen for change on therapist type
$(document).on('change', '.terapist_type', function () {
    const $row = $(this).closest('tr');

    // Clear error styles for this select
    $(this).removeClass('is-invalid');
    if ($(this).next('.select2-container').length) {
        $(this).next('.select2-container')
            .find('.select2-selection')
            .removeClass('is-invalid')
            .css('background-color', '');
    }

    // Clear errors for price and commission in the same row
    $row.find('input.price, input.commission, input.commission_percetage')
        .removeClass('is-invalid')
        .closest('td').css('background-color', ''); // optional if you changed td bg

    // Clear row-level error highlight
    $row.removeClass('table-danger');
});
		function reloadCommissionTable(month = null) {

			const targetEmployee = selectedEmployeeId;
      const selectedMonth = month || currentMonth;
      const selectedYear = getSelectedCommissionYear();

			$('#commissionTableContainer').addClass('opacity-50');

			$.ajax({
				url: '/commission/table/partial',
				type: 'GET',
				data: getCommissionTableRequestData(selectedYear, selectedMonth),
				success: function(html) {
					$('#commissionTableContainer').html(html);
					if (targetEmployee) {
						restoreMainTableFocus(targetEmployee);
					}
					if (targetEmployee) {
						restoreMainTableFocus(targetEmployee);
					}
				},
				complete: function() {
					$('#commissionTableContainer').removeClass('opacity-50');
				},
				error: function() {
					toastr.error('Failed to reload commission table');
				}
			});
		}


		function close_commision_register_modal() {

			// Reset form fields
			$('#formContainer_range').find('input, textarea').val('');

			// Reset select (including Select2)
			$('#employee_status').val('9').trigger('change');

			// Clear all error messages
			$('.error-text-range').html('');

			// Remove validation styles
			$('#formContainer_range').find('.is-invalid').removeClass('is-invalid');

			// Clear dynamic table rows
			$('#employee_commission_table tbody').empty();

			// Reset hidden fields
			$('#commision_id').val('');
			$('#is_edit_commision').val(0);

			// Hide total row
			$('.totalrownumber').hide();
      $('#date').val(null);
			// Redraw DataTable safely
			if ($.fn.DataTable.isDataTable('#commission_table_main')) {
				$('#commission_table_main').DataTable().draw(false);
			}
		}


		// Employee name - remove error on typing
		$('#employee_name').on('keyup change', function() {
			$('#employee_name-error').text('');
		});

		// Date - remove error on change
		$('#date_eth_visible').on('click', function() {
			$('#date-error').text('');
		});

		// Ticket - remove error on typing
		$('#tiket').on('keyup change', function() {
			$('#tiket-error').text('');
		});

		// Status select (Select2 supported)
		$('#employee_status').on('change', function() {
			$('#employee_status-error').text('');
		});

		// Remark textarea
		$('#remark_commission').on('keyup change', function() {
			$('#remark_commission-error').text('');
		});

		function deleteRow(button) {
			const $row = $(button).closest('tr');
			const $table = $row.closest('table');
			const tableId = $table.attr('id');

			// Use the already-initialized instances
			let dt = null;

			if (tableId === "therapistTable") {
				dt = therapistTable;
			} else if (tableId === "rangeTable") {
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
					' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">' +
					value.action +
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

		setTimeout(() => {
			//  $('#tableLoader_range').remove();
			unblockUI(cardSection);
		}, 3000);
		// ============================================== Date Piker Ethiopian ==============================================//

		// const ethMonths = [
		//     "Meskerem","Tikimt","Hidar","Tahsas",
		//     "Tir","Yakatit","Magabit","Miyazia",
		//     "Ginbot","Sene","Hamle","Nehasse","Pagume"
		// ];

		const ethMonths = [
			"መስከረም",
			"ጥቅምት",
			"ህዳር",
			"ታህሳስ",
			"ጥር",
			"የካቲት",
			"መጋቢት",
			"ሚያዝያ",
			"ግንቦት",
			"ሰኔ",
			"ሐምሌ",
			"ነሐሴ",
			"ጳጉሜ"
		];



		let viewMonth = todayEthiopian.month;
		currentMonth = todayEthiopian.month;
		let viewYear = todayEthiopian.year;
		let selectedDay = todayEthiopian.day;



		function ethiopianToGregorian(ey, em, ed) {
			// Anchor: 1 Maskaram 1964 = September 12, 1971
			// We calculate total days elapsed from the anchor
			const daysSinceEpoch = ((ey - 1964) * 365) +
				(Math.floor(ey / 4) - Math.floor(1964 / 4)) +
				((em - 1) * 30) +
				(ed - 1);

			// Create anchor date
			const date = new Date(1971, 8, 12); // Sept 12, 1971 (Month 8 in JS is September)
			date.setDate(date.getDate() + daysSinceEpoch);

			return {
				year: date.getFullYear(),
				month: date.getMonth() + 1, // Convert back to 1-12
				day: date.getDate()
			};
		}

		// Result for 27 Yekatit 2018 (Month 6, Day 27)
		console.log(ethiopianToGregorian(2018, 6, 27));
		// Output: { year: 2026, month: 3, day: 6 }

		function updateGregorianDisplay(ey, em, ed) {
			const g = ethiopianToGregorian(ey, em, ed);
			const div = document.getElementById('greg-display');
			if (div) {
				div.innerText = `(${String(g.day).padStart(2,'0')}/` +
					`${String(g.month).padStart(2,'0')}/` +
					`${g.year})`;
			}
		}

		function updatePickerSelected(ey, em, ed) {
			const eg = ethiopianToGregorian(ey, em, ed);
			const ethEl = document.getElementById('picker-eth-selected');
			const gregEl = document.getElementById('picker-greg-selected');
			if (ethEl) ethEl.innerText = `${String(ed).padStart(2,'0')}/${String(em).padStart(2,'0')}/${ey}`;
			if (gregEl) gregEl.innerText =
				`(${String(eg.day).padStart(2,'0')}/${String(eg.month).padStart(2,'0')}/${eg.year})`;
			// update small greg-display under input as well
			updateGregorianDisplay(ey, em, ed);
		}

		function toggleEthPicker() {
			const picker = document.getElementById('eth-picker');

			// detach picker to body so it can escape modal overflow
			if (picker.parentElement !== document.body) {
				document.body.appendChild(picker);
			}

			if (picker.style.display === 'block') {
				picker.style.display = 'none';
				return;
			}

			// determine current selection from visible input if present
			const vis = document.getElementById('date_eth_visible');
			if (vis && vis.value) {
				const parts = vis.value.split('/').map(p => parseInt(p, 10));
				if (parts.length === 3 && !isNaN(parts[0]) && !isNaN(parts[1]) && !isNaN(parts[2])) {
					selectedDay = parts[0];
					viewMonth = parts[1];
					viewYear = parts[2];
				}
			} else {
				selectedDay = todayEthiopian.day;
				viewMonth = todayEthiopian.month;
				viewYear = todayEthiopian.year;
			}

			positionEthPicker();
			picker.style.display = 'block';
			renderCalendar();
			updatePickerSelected(viewYear, viewMonth, selectedDay);
		}

		function positionEthPicker() {
			const picker = document.getElementById('eth-picker');
			const input = document.getElementById('date_eth_visible') || document.getElementById('date');
			if (!picker || !input) return;

			const rect = input.getBoundingClientRect();
			picker.style.position = 'absolute';
			picker.style.top = (rect.bottom + window.scrollY) + 'px';
			picker.style.left = (rect.left + window.scrollX) + 'px';
			picker.style.zIndex = 10000; // ensure above modal
		}

		// reposition when window moves
		window.addEventListener('resize', positionEthPicker);
		window.addEventListener('scroll', positionEthPicker, true);
		const gregorianMonths = [
			"January", "February", "March", "April", "May", "June",
			"July", "August", "September", "October", "November", "December"
		];

		function renderCalendar() {

			const grid = document.getElementById('eth-grid');
			const label_year = document.getElementById('eth-label-year');
			const label_month = document.getElementById('eth-label-month');

			if (!grid) return;

			grid.innerHTML = '';
			const gFirst = ethiopianToGregorian(viewYear, viewMonth, 1);

			// Force the Date object to treat the month as (gFirst.month)
			// instead of (gFirst.month - 1) to correct the shift
			const gDateObj = new Date(gFirst.year, gFirst.month, gFirst.day);

			// Extract the name using the corrected object
			const gregMonthName = gDateObj.toLocaleString('en-US', {
				month: 'long'
			});

			// Update labels
			label_year.innerText = `${viewYear} — ${gFirst.year}`;
			label_month.innerText = `${ethMonths[viewMonth - 1]} — ${gregMonthName}`;


			// Pagume is 6 days if (year + 1) % 4 == 0 (Ethiopian Leap Year)
			const totalDays = (viewMonth === 13) ?
				(((viewYear + 1) % 4 === 0) ? 6 : 5) :
				30;

			// Use standard Date object to find the starting weekday of the month
			// month - 1 because JS Date months are 0-indexed
			const startWeekday = (new Date(gFirst.year, gFirst.month - 1, gFirst.day)).getDay();

			for (let i = 0; i < startWeekday; i++) {
				const empty = document.createElement('div');
				empty.className = 'eth-day empty';
				grid.appendChild(empty);
			}

			// for (let d = 1; d <= totalDays; d++) {
			//     const cell = document.createElement('div');
			//     cell.className = 'eth-day';
			//     const g = ethiopianToGregorian(viewYear, viewMonth, d);

			//     cell.innerHTML = `
		//         <div class="eth-day-main">${d}</div>
		//         <div class="greg-day-small">${g.day}</div>
		//     `;

			//     if (viewYear === todayEthiopian.year && viewMonth === todayEthiopian.month && d === todayEthiopian.day) {
			//         cell.classList.add('is-today');
			//     }
			//     if (d === selectedDay) {
			//         cell.classList.add('is-selected');
			//     }

			//     cell.onclick = function () {
			//         const formattedEth = `${String(d).padStart(2,'0')}/${String(viewMonth).padStart(2,'0')}/${viewYear}`;
			//         const formattedGreg = `${g.year}-${String(g.month).padStart(2,'0')}-${String(g.day).padStart(2,'0')}`;

			//         if(document.getElementById('date_eth_visible')) document.getElementById('date_eth_visible').value = formattedEth;
			//         if(document.getElementById('date')) document.getElementById('date').value = formattedGreg;

			//         selectedDay = d;
			//         updatePickerSelected(viewYear, viewMonth, d);
			//         document.getElementById('eth-picker').style.display = 'none';
			//     };

			//     grid.appendChild(cell);
			// }
			for (let d = 1; d <= totalDays; d++) {
				const cell = document.createElement('div');
				cell.className = 'eth-day';
				const g = ethiopianToGregorian(viewYear, viewMonth, d);

				// Check if this date is in the future
				const isFuture = (viewYear > todayEthiopian.year) ||
					(viewYear === todayEthiopian.year && viewMonth > todayEthiopian.month) ||
					(viewYear === todayEthiopian.year && viewMonth === todayEthiopian.month && d > todayEthiopian.day);

				cell.innerHTML = `
            <div class="eth-day-main">${d}</div>
            <div class="greg-day-small">${g.day}</div>
        `;

				if (viewYear === todayEthiopian.year && viewMonth === todayEthiopian.month && d === todayEthiopian.day) {
					cell.classList.add('is-today');
				}
				if (d === selectedDay) {
					cell.classList.add('is-selected');
				}

				if (isFuture) {
					cell.classList.add('disabled');
					cell.style.opacity = '0.4';
					cell.style.cursor = 'not-allowed';
					cell.onclick = null; // Disable selection
				} else {
					cell.onclick = function() {
						const formattedEth =
							`${String(d).padStart(2,'0')}/${String(viewMonth).padStart(2,'0')}/${viewYear}`;
						const formattedGreg =
							`${g.year}-${String(g.month).padStart(2,'0')}-${String(g.day).padStart(2,'0')}`;

						if (document.getElementById('date_eth_visible')) document.getElementById('date_eth_visible')
							.value = formattedEth;
						if (document.getElementById('date')) document.getElementById('date').value = formattedGreg;

						selectedDay = d;
						updatePickerSelected(viewYear, viewMonth, d);
						document.getElementById('eth-picker').style.display = 'none';
					};
				}

				grid.appendChild(cell);
			}
		}

		// function moveMonth(step) {
		//     viewMonth += step;

		//     if (viewMonth > 13) {
		//         viewMonth = 1;
		//         viewYear++;
		//     }
		//     if (viewMonth < 1) {
		//         viewMonth = 13;
		//         viewYear--;
		//     }

		//     renderCalendar();
		// }

		// function moveYear(step) {
		//     viewYear += step;
		//     renderCalendar();
		// }
		function moveMonth(step) {
			let nextMonth = viewMonth + step;
			let nextYear = viewYear;

			if (nextMonth > 13) {
				nextMonth = 1;
				nextYear++;
			}
			if (nextMonth < 1) {
				nextMonth = 13;
				nextYear--;
			}

			// Prevent moving to a future month/year
			if (nextYear > todayEthiopian.year || (nextYear === todayEthiopian.year && nextMonth > todayEthiopian.month)) {
				return;
			}

			viewMonth = nextMonth;
			viewYear = nextYear;
			renderCalendar();
		}

		function moveYear(step) {
			if (viewYear + step > todayEthiopian.year) return;
			viewYear += step;
			renderCalendar();
		}

		function setToday() {
			// reset calendar to Ethiopian current year/month/day
			viewMonth = todayEthiopian.month;
			viewYear = todayEthiopian.year;
			selectedDay = todayEthiopian.day;
			document.getElementById('date_eth_visible').value =
				`${String(todayEthiopian.day).padStart(2,'0')}/${String(todayEthiopian.month).padStart(2,'0')}/${todayEthiopian.year}`;
			const gsel = ethiopianToGregorian(todayEthiopian.year, todayEthiopian.month, todayEthiopian.day);
			document.getElementById('date').value =
				`${gsel.year}-${String(gsel.month).padStart(2,'0')}-${String(gsel.day).padStart(2,'0')}`;
			updatePickerSelected(todayEthiopian.year, todayEthiopian.month, todayEthiopian.day);
			document.getElementById('eth-picker').style.display = 'none';
		}

		function date_clear_error() {
			const err = document.getElementById('date-error');
			if (err) err.innerText = '';
		}

		// Close on outside click (works even when picker is moved to body)
		window.addEventListener('click', function(e) {
			const picker = document.getElementById('eth-picker');
			const input = document.getElementById('date_eth_visible') || document.getElementById('date');
			if (picker && picker.style.display === 'block') {
				if (!e.target.closest('.eth-datepicker-wrapper') && !picker.contains(e.target)) {
					picker.style.display = 'none';
				}
			}
		});
		// ============================================== Date Piker Ethiopian ==============================================//
		$(document).on('click', '#amend_commission', function() {

			let flat_commission = $('#flat_commion_custom_input_amd').val();
			let range_commission = $('#range_infoCommisonInput_amend').val();

			// Remove % symbol if present
			flat_commission = flat_commission ? flat_commission.replace('%', '') : null;
			range_commission = range_commission ? range_commission.replace('%', '') : null;

			let employee_id = global_employe_id;

			let month = $('#selected_year_month').val();
			let selectedText = $('#selected_year_month option:selected').text().trim();
			let year = selectedText.split(' ').pop();

			$.ajax({
				url: "{{ route('commission.amend') }}",
        beforeSend: function() {
          blockUI(cardSection, 'Amending commission information, please wait...');
        },
        complete: function() {
          unblockUI(cardSection);
        },
				type: "POST",
				data: {
					_token: "{{ csrf_token() }}",
					employee_id: employee_id,
					flat_commission: flat_commission,
					range_commission: range_commission,
					month: month,
					year: year
				},
				success: function(response) {
					if (response.success) {
						// Success message using Toastr
						toastr.success(response.message, 'Success');
						calculatePricing('flat');
						calculatePricing('range');

						$('#amendServiceCommission').modal('hide');
					}
				}
			});

		});
		$(document).on('click', '#clear_commission', function() {

			let employee_id = global_employe_id;

			let month = $('#selected_year_month').val();
			let selectedText = $('#selected_year_month option:selected').text().trim();
			let year = selectedText.split(' ').pop();

			$.ajax({
				url: "{{ route('clear.amend') }}",
				type: "GET",
				data: {
					employee_id: employee_id,
					month: month,
					year: year
				},
				success: function(response) {

					if (response.success) {

						Swal.fire({
							icon: 'success',
							title: 'Success',
							text: response.message
						});

						// Recalculate commissions
						calculatePricing('flat');
						calculatePricing('range');

						$('#amendServiceCommission').modal('hide');
					}
				}
			});

		});
		var range_service_id_cs = null;

		function range_info() {
			var id = range_service_id_cs;
			id_info = id;

			// check if nothing is selected
			if (!id) {
				// show toast message (Bootstrap 5 example)
				toastr.error('Please select a range before proceeding');
				return; // stop execution
			}

			blockUI(cardSection, 'Opening range information Please Wait...');


			$('#range_info').modal({
				backdrop: 'static',
				keyboard: false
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

					$('#range_info_status').removeClass(
						'text-success text-danger text-warning text-secondary font-weight-bold').text('');



					let statusClass = 'font-weight-bold';

					if (response.range.status === 'Active') {
						statusClass += ' text-success';
					} else if (response.range.status === 'Inactive') {
						statusClass += ' text-danger';
					} else if (response.range.status === 'Pending') {
						statusClass += ' text-danger';
					} else if (response.range.status === 'Void') {
						statusClass += ' text-danger';
					} else if (response.range.status === 'Draft') {
						statusClass += ' text-warning';
					} else {
						statusClass += ' text-secondary';
					}
					var lidata = "";
					$('#range_info_status')
						.removeClass() // optional: reset old classes
						.addClass(statusClass)
						.html(`<b>${response.range.status || 'N/A'}</b>`);

					// Set parent data
					$('#range_title_right').text(response.range.name || 'N/A');

					$('#range_name_parent').text(response.range.name || 'N/A');

					$('#range_description_info').text(response.range.description || 'N/A');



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
					beforeSend: function() {
						blockUI(cardSection, 'Opening Please Wait...');
					},
					complete: function() {
						unblockUI(cardSection);
					}
				},

				columns: [{
						data: null,
						render: (data, type, row, meta) => meta.row + 1
					},
					{
						data: 'from'
					},
					{
						data: 'to'
					},
					{
						data: 'commission'
					},
					{
						data: 'status',
						className: "text-center",
						render: function(data) {
							let color = '';
							switch (data) {
								case 'Active':
									color = 'text-success';
									break;
								case 'Pending':
									color = 'text-warning';
									break;
								case 'Verified':
									color = 'text-primary';
									break;
								case 'Submitted':
									color = 'text-success';
									break;
								case 'Draft':
									color = 'text-secondary';
									break;
								case 'Void':
								case 'Void(Pending)':
								case 'Void(Verified)':
								case 'Void(Draft)':
								case 'Void(Confirmed)':
								case 'Void(Approved)':
									color = 'text-danger';
									break;
								case 'Return':
									color = 'text-dark';
									break;
								case 'Inactive':
									color = 'text-danger';
									break;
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
				scrollY: '400px',
				scrollCollapse: true
			});



			// Inline editing for table rows
			$('#range_id_edit').val(id);

			const modal = $('#range_info');
			$('#range_info').addClass('right-slide');

			if (!modal.hasClass('show')) {
				modal.modal('show');
			}

			setTimeout(() => {
				//  $('#tableLoader_range').remove();
				unblockUI(cardSection);
			}, 3000);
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

		$('#DetailsCollapse_range')
			.on('show.bs.collapse', function() {
				$('#rangeAccordionToggle').html('Collapse <i class="fas fa-minus-circle text-secondary"></i>');
			})
			.on('hide.bs.collapse', function() {
				$('#rangeAccordionToggle').html('Expand <i class="fas fa-plus-circle text-secondary"></i>');
			});
		function enableRowFocusHighlight(tableSelector) {
			const $table = $(tableSelector);
			if (!$table.length) return;

			$table.off('.rowFocusHighlight');

			$table.on('click.rowFocusHighlight', 'tbody tr.data-row', function() {
				$table.find('tbody tr.data-row').removeClass('row-focused');
				$(this).addClass('row-focused');
			});

			$table.on('change.rowFocusHighlight', 'input.ticket-select', function() {
				const $ticketRow = $(this).closest('tr.ticket-group-row, tr.table-light');
				$ticketRow.toggleClass('checked-ticket', $(this).is(':checked'));
			});
		}
		// // Escape regex for safe highlighting
		// function escapeRegExp(string) {
		// 	return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
		// }

		// // Recursive function to highlight text nodes without breaking HTML tags
		// function highlightTextNode(node, regex) {
		// 	$(node).contents().each(function() {
		// 		if (this.nodeType === 3 && this.nodeValue.trim().length > 0) {
		// 			const text = this.nodeValue;

		// 			if (regex.test(text)) {
		// 				const newHtml = text.replace(regex, '<span class="highlighted-text">$1</span>');
		// 				$(this).replaceWith($('<span>').html(newHtml)); // ✅ FIXED
		// 			}
		// 		} else if (this.nodeType === 1 && !$(this).is('button, i, input, script, style')) {
		// 			highlightTextNode(this, regex);
		// 		}
		// 	});
		// }

		// // Hierarchy-aware search + highlight

		// $('#commission_global_search').on('keyup', function() {
		// 	const query = $(this).val().trim();
		// 	const lowerQuery = query.toLowerCase();

		// 	['#flat_commison', '#range_commison'].forEach(selector => {
		// 		const $table = $(selector);
		// 		const $rows = $table.find('tbody tr');

		// 		// 1. CLEAR PREVIOUS HIGHLIGHTS
		// 		// We do this to refresh the text nodes before re-highlighting
		// 		$table.find('span.highlighted-text').each(function() {
		// 			$(this).replaceWith(this.childNodes);
		// 		});

		// 		if (lowerQuery === "") {
		// 			$rows.show();
		// 			return;
		// 		}

		// 		const regex = new RegExp(`(${escapeRegExp(query)})`, 'gi');

		// 		// 2. FIRST PASS: Reset all to hidden
		// 		$rows.hide();

		// 		// 3. SECOND PASS: Identify matching Data Rows
		// 		$rows.each(function() {
		// 			const $row = $(this);
		// 			if ($row.hasClass('data-row')) {
		// 				// Search in service name, therapist type, price, etc.
		// 				const rowText = $row.text().toLowerCase();
		// 				// Also check the hidden ticket number cell (index 5)
		// 				const hiddenTicket = $row.find('td:eq(5)').text().toLowerCase();

		// 				if (rowText.includes(lowerQuery) || hiddenTicket.includes(lowerQuery)) {
		// 					$row.show();
		// 				}
		// 			}
		// 		});

		// 		// 4. THIRD PASS: Show Headers if they contain matches or have visible children
		// 		// We process backwards so Date Headers can see if Ticket Headers became visible
		// 		$($rows.get().reverse()).each(function() {
		// 			const $row = $(this);
		// 			const rowText = $row.text().toLowerCase();

		// 			if ($row.find('.ticket-select').length > 0) { // Ticket Header
		// 				const targetClass = $row.find('.ticket-select').data('target-rows');
		// 				const hasVisibleChildren = $table.find(`.${targetClass}`).filter(':visible')
		// 					.length > 0;

		// 				if (hasVisibleChildren || rowText.includes(lowerQuery)) {
		// 					$row.show();
		// 					// If the header itself matched, ensure all its children show too
		// 					if (rowText.includes(lowerQuery)) {
		// 						$table.find(`.${targetClass}`).show();
		// 					}
		// 				}
		// 			} else if ($row.find('.date-select').length > 0) { // Date Header
		// 				const dateGroupClass = $row.find('.date-select').data('target-group');
		// 				const hasVisibleChildren = $table.find(`.${dateGroupClass}`).filter(':visible')
		// 					.length > 0;

		// 				if (hasVisibleChildren || rowText.includes(lowerQuery)) {
		// 					$row.show();
		// 					// If the date matched (e.g. searching "2026-03"), show the whole day
		// 					if (rowText.includes(lowerQuery)) {
		// 						$table.find(`.${dateGroupClass}`).show();
		// 						// Also show the nested ticket rows for that date
		// 						$table.find(`.${dateGroupClass}`).each(function() {
		// 							const subTarget = $(this).find('.ticket-select').data(
		// 								'target-rows');
		// 							if (subTarget) $table.find(`.${subTarget}`).show();
		// 						});
		// 					}
		// 				}
		// 			}
		// 		});

		// 		// 5. HIGHLIGHT PASS (Only highlight visible rows)
		// 		$rows.filter(':visible').each(function() {
		// 			highlightTextNode(this, regex);
		// 		});

		// 		// 6. SCROLL TO FIRST MATCH
		// 		const $firstMatch = $rows.filter(':visible').first();
		// 		if ($firstMatch.length && query !== "") {
		// 			const $scrollContainer = $table.closest(
		// 				'.dataTables_scrollBody'); // DataTables specific container
		// 			if ($scrollContainer.length) {
		// 				const offsetTop = $firstMatch.position().top + $scrollContainer.scrollTop();
		// 				$scrollContainer.stop().animate({
		// 					scrollTop: offsetTop - 10
		// 				}, 200);
		// 			}
		// 		}
		// 	});
		// });
 // ====================== GLOBAL SEARCH - DATE GROUPS + NO STYLE BREAK ======================
$(document).ready(function() {
    let searchTimeout = null;

    $('#commission_global_search').on('input', function() {
        const searchTerm = $(this).val().trim();
        if (searchTimeout) clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            performGlobalSearch(searchTerm);
        }, 250);
    });
});
// Global variables for match navigation (optional)
let globalMatches = [];
let currentMatchIndex = -1;

function performGlobalSearch(searchTerm) {
    const $modalBody = $('#commmision_info_modal .modal-body');

    // 1️⃣ Clear previous highlights and current-match
    clearAllHighlights();
    $('.current-match').removeClass('current-match');
    globalMatches = [];
    currentMatchIndex = -1;

    // 2️⃣ If search is empty, reset table and scroll
    if (!searchTerm || searchTerm.trim().length < 1) {
        updateSearchCounter(0);

        // Reset scroll of modal to top
        if ($modalBody.length) {
            $modalBody.scrollTop(0);
        }

        // No collapse, keep table as it was by default
        return;
    }

    const term = searchTerm.toLowerCase();
    let firstMatch = null;

    const tables = ['#flat_commison', '#range_commison', '#merged_commison'];

    tables.forEach(selector => {
        const $table = $(selector);

        $table.find('tr').each(function() {
            const $row = $(this);

            if ($row.text().toLowerCase().includes(term)) {

                // Highlight match safely
                highlightTextInElement(this, term);

                // Expand parents safely
                if ($row.hasClass('data-row')) {
                    expandParentsOfDataRow($row);
                } else if ($row.hasClass('ticket-group-row')) {
                    autoExpandTicketGroup($row);
                } else if ($row.find('.toggle-date-group').length > 0) {
                    autoExpandDateGroup($row);
                }

                // Track matches for navigation
                globalMatches.push($row);

                // First visible match for scrolling
                if (!firstMatch && $row.is(':visible')) {
                    firstMatch = $row;
                    currentMatchIndex = 0;
                }
            }
        });
    });

    // Update counter label
    updateSearchCounter(globalMatches.length);

    // Scroll to first visible match after DOM expansion
    if (firstMatch) {
        setTimeout(() => {
            firstMatch[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
            firstMatch.addClass('current-match');
        }, 50);
    }
}

// --- Highlight text safely ---
function highlightTextInElement(element, term) {
    const regex = new RegExp(`(${escapeRegExp(term)})`, 'gi');

    $(element).find('*').contents().each(function() {
        if (this.nodeType === 3 && this.nodeValue.toLowerCase().includes(term)) {
            const replacement = this.nodeValue.replace(regex, '<span class="highlight">$1</span>');
            $(this).replaceWith(replacement);
        }
    });
}

// --- Expand helpers ---
function expandParentsOfDataRow($row) {
    const $ticketGroup = $row.prevAll('.ticket-group-row').first();
    if ($ticketGroup.length) autoExpandTicketGroup($ticketGroup);

    const dateClass = [...$row[0].classList].find(c => c.includes('-date-child-'));
    if (dateClass) {
        const $dateRow = $row.closest('table').find(`.no-hover:has(input[data-target-group="${dateClass}"])`);
        autoExpandDateGroup($dateRow);
    }
}

function autoExpandDateGroup($dateRow) {
    if (!$dateRow || !$dateRow.length) return;
    const target = $dateRow.find('.date-select').attr('data-target-group');
    if (target) {
        $(`.${target}`).removeClass('d-none');
        $dateRow.find('.fa-chevron-down').addClass('fa-chevron-up').removeClass('fa-chevron-down');
    }
}

function autoExpandTicketGroup($ticketRow) {
    if (!$ticketRow || !$ticketRow.length) return;
    const target = $ticketRow.find('.ticket-select').attr('data-target-rows');
    if (target) {
        $(`.${target}`).removeClass('d-none');
        $ticketRow.find('.toggle-ticket i').addClass('fa-chevron-up').removeClass('fa-chevron-down');
    }
}

// --- Utilities ---
function clearAllHighlights() {
    $('.highlight').each(function() {
        const parent = this.parentNode;
        $(this).replaceWith(this.childNodes);
        if (parent) parent.normalize();
    });
}

function escapeRegExp(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

// --- Search counter label ---
function updateSearchCounter(count) {
    if (count === 0) {
        $('#searchCount').text('');
    } else {
        $('#searchCount').text(`${currentMatchIndex + 1} of ${count}`);
    }
}
function focusMatch(index) {
    if (!globalMatches[index]) return;

    $('.current-match').removeClass('current-match');

    const $el = globalMatches[index];
    $el.addClass('current-match');

    scrollToElement($el);
}
function goToNextMatch() {
    if (globalMatches.length === 0) return;

    currentMatchIndex = (currentMatchIndex + 1) % globalMatches.length;
    focusMatch(currentMatchIndex);
}

function goToPrevMatch() {
    if (globalMatches.length === 0) return;

    currentMatchIndex =
        (currentMatchIndex - 1 + globalMatches.length) % globalMatches.length;

    focusMatch(currentMatchIndex);
}
$('#commission_global_search').on('keydown', function(e) {

    if (e.key === 'Enter') {
        e.preventDefault();

        if (e.shiftKey) {
            goToPrevMatch(); // Shift + Enter
        } else {
            goToNextMatch(); // Enter
        }
    }
});
function updateSearchCounter(count) {
    if (count === 0) {
        $('#searchCount').text('No results');
    } else {
        $('#searchCount').text(`${currentMatchIndex + 1} of ${count}`);
    }
}
updateSearchCounter(globalMatches.length);
// --- HELPER: SAFE HIGHLIGHTING ---
function highlightTextInElement(element, term) {
    const regex = new RegExp(`(${escapeRegExp(term)})`, 'gi');

    // Walk through all child nodes
    $(element).find('*').contents().each(function() {
        // nodeType 3 is a Text Node
        if (this.nodeType === 3 && this.nodeValue.toLowerCase().includes(term)) {
            const replacement = this.nodeValue.replace(regex, '<span class="highlight">$1</span>');
            $(this).replaceWith(replacement);
        }
    });
}

// --- HELPER: EXPANSION ---
function expandParentsOfDataRow($row) {
    // Expand Ticket Group
    const $ticketGroup = $row.prevAll('.ticket-group-row').first();
    if ($ticketGroup.length) autoExpandTicketGroup($ticketGroup);

    // Expand Date Group
    const dateClass = [...$row[0].classList].find(c => c.includes('-date-child-'));
    if (dateClass) {
        const $dateRow = $row.closest('table').find(`.no-hover:has(input[data-target-group="${dateClass}"])`);
        autoExpandDateGroup($dateRow);
    }
}

function autoExpandDateGroup($dateRow) {
    const target = $dateRow.find('.date-select').attr('data-target-group');
    if (target) {
        $(`.${target}`).removeClass('d-none');
        $dateRow.find('.fa-chevron-down').addClass('fa-chevron-up').removeClass('fa-chevron-down');
    }
}

function autoExpandTicketGroup($ticketRow) {
    const target = $ticketRow.find('.ticket-select').attr('data-target-rows');
    if (target) {
        $(`.${target}`).removeClass('d-none');
        $ticketRow.find('.toggle-ticket i').addClass('fa-chevron-up').removeClass('fa-chevron-down');
    }
}

// --- HELPER: UTILS ---
function clearAllHighlights() {
    $('.highlight').each(function() {
        const parent = this.parentNode;
        $(this).replaceWith(this.childNodes);
        if (parent) parent.normalize(); // Merges text nodes back together
    });
}

function scrollToElement($el) {
    const $container = $('#commmision_info_modal .modal-body');
    if (!$container.length) return;

    // Ensure it's visible before scrolling
    if ($el.hasClass('d-none')) {
        $el.removeClass('d-none');
    }

    setTimeout(() => {
        const containerTop = $container.offset().top;
        const elementTop = $el.offset().top;
        const currentScroll = $container.scrollTop();

        $container.stop().animate({
            scrollTop: (elementTop - containerTop) + currentScroll - 80
        }, 400);
    }, 30);
}

function escapeRegExp(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}
// ====================== LEGEND STATUS BULK SELECT (with Toggle) ======================

$(document).ready(function() {
    $(document).on('hidePrevented.bs.modal', '.modal', function() {

        let $target = $(this).find('.modal-dialog');

        // Special handling for your action-log-universal-modal (sidebar style)
        if ($(this).attr('id') === 'action-log-universal-modal' || $(this).hasClass('action_slide_modal')) {
            $target = $(this).find('.modal-dialog, .action_slide_modal, .modal-content');
        }

        // Final fallback
        if ($target.length === 0) {
            $target = $(this).find('.modal-content').first();
        }

        if ($target.length) {
            $target.addClass('modal-shake');

            // Remove class after animation
            setTimeout(() => {
                $target.removeClass('modal-shake');
            }, 700);
        }
    });
    $(document).on('click', '.status-tracker .badge', function() {
        const statusText = $(this).text().split(':')[0].trim();
        const $scope = $(this).closest('#flat_container, #range_container, #merged_view');
        const $scopedTickets = $scope.length ? $scope.find('.ticket-select') : $('.ticket-select');

        const statusMap = {
            'Draft': 'Draft',
            'Pending': 'Pending',
            'Verified': 'Verified',
            'Void(verified)': 'Void(Verified)',
        };

        const targetStatus = statusMap[statusText];

        // --- WARNING LOGIC ---
        if (!targetStatus) {
            const blockedStatuses = ['Approved', 'Void'];
            if (blockedStatuses.includes(statusText)) {
                toastr.warning(`Selection is only allowed for Draft, Pending and Verified statuses.`, 'Action Restricted');
            }
            return;
        }

        // --- NEW: DESELECT EVERYTHING FIRST ---
        // If any checkbox is already checked, we uncheck all before proceeding
        if ($('.ticket-select:checked').length > 0) {
            $('.ticket-select').prop('checked', false);
            $('.row-select').prop('checked', false); // Also clear individual row checkboxes
        }

        // --- SELECTION LOGIC ---
        let anyMatchFound = false;
        let matchCount = 0;

        $scopedTickets.each(function() {
            const ticketStatus = ($(this).data('status') || '').trim();

            if (ticketStatus === targetStatus) {
                anyMatchFound = true;
                $(this).prop('checked', true); // Since we cleared above, we always set to true
                matchCount++;

                // Handle nested row selections if applicable
                const targetRows = $(this).data('target-rows');
                if (targetRows) {
                    $(this).closest('table').find(`.${targetRows} .row-select`).prop('checked', true);
                }
            }
        });

        if (!anyMatchFound) {
            toastr.warning(`No items found with status: ${targetStatus}`);
            return;
        }

        // Update UI
        setTimeout(() => {
            updateActionButtons();
            updateGlobalSummary();
            calculatePricing('flat');
            calculatePricing('range');
            checkAmendButtonVisibility();

            if (matchCount > 0) {
                const itemLabel = matchCount === 1 ? 'item' : 'items';
                toastr.info(`Selected all ${matchCount} ${targetStatus} ${itemLabel}.`);
            }
        }, 50);
    });
});

	</script>
@endsection
