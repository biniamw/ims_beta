@extends('layouts.app1')
@section('title')
@endsection
@section('styles')
<link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
{{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> --}}

<style>

  /* Reset thead background and color */
  table#questionsTable thead,
  table#questionsTable thead tr,
  table#questionsTable thead th {
    background-color: transparent !important;
    color: inherit !important;
  }

  /* Remove background reset from tbody rows and cells */
  table#questionsTable tbody tr,
  table#questionsTable tbody td {
    color: inherit !important;
    /* no background-color here */
  }

  /* Optional: Add Bootstrap striped and hover manually */
  table#questionsTable tbody tr:nth-child(odd) {
    background-color: #f8f9fa; /* light gray for stripes */
  }

  table#questionsTable tbody tr:hover {
    background-color: #e9ecef; /* light hover color */
  }


  #concentDetailsTable thead {
    background-color: transparent !important;
  }

  #concentDetailsTable tbody {
    background-color: transparent !important;
  }




  .modal-body {
      overflow: visible !important;
  }
  .table-bordered, .table-bordered th, .table-bordered td {
      border: 1px solid #dee2e6 !important;
  }

        /* Lock body scroll */
    .modal-open-lock {
      overflow: hidden;
    }

  /*Concet  modal   */


      /* Right-to-left sliding styles for edit mode */
      #add_consent_modal.right-slide .modal-dialog {
        transform: translateX(100%); /* Start off-screen to the right */
        transition: transform 0.3s ease-out;
        margin: 0; /* Remove default margin */
        position: fixed;
        right: 0;
        top: 0;
        min-width: 1000px; Match default width or adjust as needed

        bottom: 0;
        height: 200vh; /* Full height of viewport */
      }

      #add_consent_modal.right-slide.show .modal-dialog {
        transform: translateX(0); /* Slide in to the left */
      }

      /* Ensure modal-dialog is a flex container in right-slide mode */
      #add_consent_modal.right-slide .modal-dialog {
        display: flex;
        flex-direction: column;
      }

      /* Modal content flexbox layout to pin footer to bottom */
      #add_consent_modal .modal-content {
        height: 100%; /* Full height of modal dialog */
        border: 0; /* Remove default border */
        border-radius: 0; /* Remove rounded corners for edge-to-edge look */
        display: flex; /* Make modal-content a flex container */
        flex-direction: column; /* Stack children vertically */

        overflow: hidden; /* Prevent internal overflow issues */
      }

      /* Modal body grows to fill available space */
      #add_consent_modal .modal-body {
        flex: 1 1 auto; /* Grow to fill available space */
        overflow-y: auto; /* Enable scrolling for body content */
        min-height: 0; /* Fix for flexbox height issues in some browsers */
      }

      /* Modal footer stays at the bottom */
      #add_consent_modal .modal-footer {
        flex-shrink: 0; /* Prevent footer from shrinking */
        border-top: 1px solid #dee2e6; /* Keep default border for separation */
      }

      /* Optional: Adjust modal backdrop */
      #add_consent_modal .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5); /* Adjust opacity as needed */
      }
    /* Start Concent style */
    /* Scoped styles for the modal with ID add_consent_modal */

    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-gray: #f8f9fa;
        --medium-gray: #e9ecef;
        --dark-gray: #495057;
        --text-color: #212529;
        --border-radius: 8px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        --hover-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --gradient: linear-gradient(135deg, #c097ed 0%, #819dcb 100%);
        --container-bg: rgba(255, 255, 255, 0.95);
      }


      .form-option-container {
          margin-bottom: 1rem;
          position: relative;

      }

      .option-description {
          max-height: 0;
          overflow: hidden;
          padding: 0 1rem;
          margin-top: 0;
          transition: all 0.3s ease;
          opacity: 0;
      }


      .option-description.active {
          max-height: 200px;
          margin-top: 0.75rem;
          opacity: 1;
          padding: 0 1rem 1rem;
      }


      .description-hint {
          font-size: 0.8rem;
          color: #6c757d;
          margin-top: 0.25rem;
      }

      .required-indicator {
          color: #e74c3c;
          margin-left: 0.25rem;
      }

      .form-option {
          display: flex;
          align-items: center;
          cursor: pointer;
      }

      .form-option:hover label {
          color: #3498db;
      }
      .form-option label {
          cursor: pointer;
          margin-left: 0.75rem;
          transition: all 0.2s ease;
      }

      .form-control:checked ~ .option-description,
      .form-control:checked + label + .option-description {
          max-height: 150px;
          margin-top: 0.5rem;
          opacity: 1;
      }
      /* Outer Container Enhancements */
      #consent-container {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        color: var(--text-color);
        min-width: 500px;
        margin: 0rem auto;
        padding: 3rem;
        background: var(--container-bg);
        border-radius: var(--border-radius);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(0, 0, 0, 0.12); /* More visible border */
        position: relative;
        overflow: hidden;
      }
      #consent-container::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: radial-gradient(circle at 1px 1px, rgba(0,0,0,0.03) 1px, transparent 0);
        background-size: 24px 24px;
        opacity: 0.3;
        z-index: -1;
      }

      /* Rest of your existing styles... */
      .consent-title {
        color: var(--primary-color);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        position: relative;
        display: inline-block;
      }


      .consent-title::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--secondary-color);
        border-radius: 3px;
        transition: width 0.3s ease;
      }

      .consent-description {
        color: var(--dark-gray);
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
      }

      .question-text {
        font-size: 1.10rem;
        /* font-weight: 600; */
        /* margin-bottom: 1.25rem; */
        color: var(--primary-color);
      }

      /* Enhanced Card Styles with Subtle Hover Effects */
      .consent-multi-section {
        background-color: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        margin-bottom: 2.5rem;
        transition: var(--transition);
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
      }

      .consent-multi-section:hover {
        transform: translateY(-3px);
        box-shadow: var(--hover-shadow);
        border-color: var(--secondary-color);
      }

      .consent-questions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.75rem;
      }

      .consent-question-card,
      .consent-single-section {
        background-color: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 1.5rem;
        transition: var(--transition);
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
      }

      /* New Hover Effect - Border Highlight */
      .consent-question-card::before,
      .consent-single-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
      }

      .consent-question-card:hover,
      .consent-single-section:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
        background-color: var(--hover-highlight);
      }

      .consent-question-card:hover::before,
      .consent-single-section:hover::before {
        transform: scaleX(1);
      }

      /* Keep original text colors */
      .consent-question-card:hover .question-text,
      .consent-single-section:hover .question-text,
      .consent-question-card:hover .consent-description,
      .consent-single-section:hover .consent-description {
        color: inherit;
      }

      /* Enhanced Form Elements */
      .form-control {
        margin-right: 0.75rem;
        cursor: pointer;
        transition: var(--transition);
      }

      .form-option {
        margin-bottom: 0.85rem;
        display: flex;
        align-items: center;
        transition: var(--transition);
      }

      .consent-question-card:hover .form-option,
      .consent-single-section:hover .form-option {
        transform: translateX(3px);
      }

      .form-option label {
        cursor: pointer;
        margin-left: 0.75rem;
        transition: var(--transition);
      }

      .text-response {
        width: 100%;
        padding: 0.85rem;
        border: 1px solid var(--medium-gray);
        border-radius: var(--border-radius);
        transition: var(--transition);
        background-color: white;
      }

      .text-response:focus {
        border-color: var(--secondary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        transform: scale(1.01);
      }

      /* Checkbox and Radio Custom Styling */
      input[type="checkbox"],
      input[type="radio"] {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        width: 18px;
        height: 18px;
        border: 2px solid var(--medium-gray);
        border-radius: 3px;
        outline: none;
        transition: var(--transition);
        position: relative;
        cursor: pointer;
      }

      input[type="radio"] {
        border-radius: 50%;
      }

      input[type="checkbox"]:checked,
      input[type="radio"]:checked {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
      }

      input[type="checkbox"]:checked::before {
        content: '✓';
        position: absolute;
        color: white;
        font-size: 12px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
      }

      input[type="radio"]:checked::before {
        content: '';
        position: absolute;
        width: 8px;
        height: 8px;
        background-color: white;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
      }

      /* Responsive Adjustments */
      @media (max-width: 768px) {
        #consent-container {
          padding: 1.5rem;
        }
        .consent-questions-grid {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 1rem; /* Optional: adds space between columns and rows */
        }


        .consent-title {
          font-size: 1.3rem;
        }

        .consent-multi-section,
        .consent-question-card,
        .consent-single-section {
          padding: 1.25rem;
        }
      }

      /* Animation for cards */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .consent-question-card,
      .consent-single-section {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
      }

      .consent-question-card:nth-child(1) { animation-delay: 0.1s; }
      .consent-question-card:nth-child(2) { animation-delay: 0.2s; }
      .consent-question-card:nth-child(3) { animation-delay: 0.3s; }
      .consent-single-section:nth-child(1) { animation-delay: 0.1s; }
      .consent-single-section:nth-child(2) { animation-delay: 0.2s; }
      .consent-single-section:nth-child(3) { animation-delay: 0.3s; }

        /* Option item styling */
      .option-item {
          /* color: rgb(13, 13, 14); */
          display: flex;
          align-items: center;
          gap: 10px;
          margin-bottom: 8px;
          padding: 8px;
          /* background: #5b127c; */
          border-radius: 4px;
          transition: all 0.2s;
      }

      /* .option-item:hover {
          background: #9309ee;
      } */

      /* Input and select styling */
      /* .option-item input,
      .option-item select {
          border: 1px solid #5e35a4;
          border-color: #5c02f7;
          color: rgb(22, 22, 148);
          padding: 6px 12px;
          border-radius: 4px;
          transition: all 0.2s;
      } */




      /* Invalid state styling */
      .is-invalid,
      .is-invalid:focus {
          border-color: #dc3545 !important;
      }

      .select2-container.is-invalid .select2-selection {
          border-color: #dc3545 !important;
      }

      /* Error message styling */
      .error-message-option {
          margin: 4px 0 8px 0;
      }

      .error-text {
          color: #dc3545;
          font-size: 0.8rem;
          padding: 6px 12px;
          background: #fff2f2;
          border-left: 3px solid #dc3545;
          border-radius: 0 4px 4px 0;
          display: inline-block;
      }

      /* Optional/Required tag styling */
      .option-required {
           /* background-color: rgb(124, 15, 179);
           color: rgb(124, 15, 179); */
          font-size: 0.8rem;
          padding: 6px 12px;
          /* background: #fefefe; */
          border-radius: 4px;
          /* border: 1px solid #ced4da; */
          cursor: pointer;
      }

      .option-status_id_option_active {
          color: #10e710;
          font-size: 0.8rem;

      }
      .option-status_id_option_inactive {
          color: #fd0000;
          font-size: 0.8rem;

      }
       /* Optional/status id tag styling */
      .option-status_id {
          color: #5e35a4;
          font-size: 0.8rem;
          padding: 6px 12px;
          background: #e9ecef;
          border-radius: 4px;
          border: 1px solid #5e35a4;
          cursor: pointer;
      }
      .option-status_id_option_active {
          color: #10e710;
          font-size: 0.8rem;

      }
      .option-status_id_option_inactive {
          color: #fd0000;
          font-size: 0.8rem;

      }

      /* Select2 customization */
      .select2-container .select2-selection {
          height: 38px;
          border: 1px solid #ced4da;
      }

      .select2-container--default .select2-selection--single .select2-selection__rendered {
          line-height: 36px;
      }
        /* Option item styling */
      .option-item {
          display: flex;
          align-items: center;
          gap: 10px;
          margin-bottom: 8px;
          padding: 8px;
          background: #f8f9fa;
          border-radius: 4px;
      }

      .option-item input {
          flex: 1;
          min-width: 200px;
      }

      .option-required {
          width: 100px;
      }
      /* .option-required option:hover {
        background-color: #7215dd; !important;
        color: #7215dd; !important;
      } */


      .option-status_id {
          width: 100px;
      }

      /* Error message styling */
      .error-message-option {
          margin-top: 4px;
          margin-bottom: 8px;
      }

      .error-text {
          color: #dc3545;
          font-size: 0.8rem;
          padding: 4px 8px;
          background: #fff2f2;
          border-left: 3px solid #dc3545;
          border-radius: 0 4px 4px 0;
      }

      /* Optional/Required tag styling */


      /* Invalid state */
      .is-invalid {
          border-color: #dc3545;
      }
      /* Error message styling */
      .error-message-container {
          position: relative;
          height: 0;
          overflow: visible;
      }

      .error-text {
          color: #dc3545;
          font-size: 0.75rem;
          margin-top: 2px;
          padding: 2px 5px;
          background: #fff2f2;
          border-left: 2px solid #dc3545;
          display: inline-block;
      }
      .error-text {
          display: block;
          margin-top: 4px;
      }

      .error-message-container + .error-message-container,
      .error-text + .error-text {
          display: none !important;
      }
      .error-message-option .error-text {
          display: block;
          margin-left: 0;
          width: 100%;
      }

      .error-message-global {
          color: #dc3545;


          background: #fff2f2;
          border-left: 3px solid #dc3545;
      }

      /* Fix alignment for form elements */
      .question-row td {
          vertical-align: top;
          padding-bottom: 0px;
      }

      .question-row .form-control,
      .question-row .form-select {
          margin-bottom: 1px;
      }

      /* Ensure select2 elements maintain alignment */
      .select2-container {
          margin-bottom: 2px !important;
      }
        /* Error message styling */
      .error-message-container {
          position: relative;
          height: 0;
          overflow: visible;
      }

      .error-text {
          color: #dc3545;
          font-size: 0.75rem;
          margin-top: 2px;
          padding: 2px 5px;
          background: #fff2f2;
          border-left: 2px solid #dc3545;
          display: inline-block;
      }

      .error-message-option .error-text {
          display: block;
          margin-left: 0;
          width: 100%;
      }

      .error-message-global {
          color: #dc3545;
          padding: 8px;
          margin-bottom: 15px;
          background: #fff2f2;
          border-left: 3px solid #dc3545;
      }

      /* Fix alignment for form elements */
      .question-row td {
          vertical-align: top;
          padding-bottom: 5px;
      }

      .question-row .form-control,
      .question-row .form-select {
          margin-bottom: 2px;
      }

      /* Ensure select2 elements maintain alignment */
      .select2-container {
          margin-bottom: 2px !important;
      }
      .error-message {
            display: block;
            margin-top: 4px;
            padding: 2px 8px;
            background-color: #fff2f2;
            border-radius: 4px;
            border-left: 3px solid #dc3545;
        }
        #formContainer {
          max-width: 1800px;
          margin: 0 auto;
          background-color: #f8f9fa;
          border-radius: 8px;
          box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .error-message-container {
            min-height: 20px; /* Reserve space for error message */
            position: relative;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            background: #fff2f2;
            padding: 2px 8px;
            border-radius: 4px;
            border-left: 3px solid #dc3545;
        }



        #questionsTable th {
          font-weight: 600;
          padding: 12px 8px;
        }

        #questionsTable td {
          padding: 12px 8px;
          vertical-align: middle;
        }

        #addOptionBtn {
          transition: all 0.2s ease;
        }

        #addOptionBtn:hover {
          transform: translateY(-1px);
        }

        .option-item {
          transition: all 0.2s ease;
          border-radius: 4px;
        }

        .option-item:hover {
          background-color: #f1f5fd;
        }

        .options-container {
          background-color: #f8fafc;
          border-radius: 6px;
          border-left: 3px solid #0d6efd;
        }

        .btn-action {
          width: 32px;
          height: 32px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          padding: 0;
          border-radius: 4px;
        }
      /*
        .option-required {
          min-width: 120px;
        } */

        .modal-lgx {
          max-width: 1200px; /* Customize to your preferred width */
        }

        /* Styles specific to #concentTable (likely a data table) */
        #concentTable tbody tr.selected {
          background-color: #e6f7ff !important;
        }

        #concentTable tbody tr {
          cursor: pointer;
        }

        #concentTable_wrapper div.dataTables_filter {
          text-align: right;
          padding-right: 1rem;
        }

        #concentTable_wrapper div.dataTables_processing {
          position: absolute;
          top: 50% !important;
          left: 50% !important;
          transform: translate(-50%, -50%);
          background: rgba(255, 255, 255, 0.9);
          padding: 12px 20px;
          border-radius: 6px;
          font-weight: 600;
          box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
          z-index: 1000;
        }

        /* General form and container styles, also applies to #tableContainer */
        #formContainer,
        #tableContainer {
          background-color: #fff;
          border-radius: 10px;
          padding: 10px;
          box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        #questionTextarea {
          resize: none;
        }

        #addOptionBtn {
          font-size: 0.9rem;
        }

        #formLayout {
          max-width: 100%;
        }

        .form-label {
          font-weight: 500;
          margin-bottom: 0.3rem;
        }

        .input-group-text i {
          width: 18px;
          height: 18px;
        }

        .remove-option-btn i {
          width: 16px;
          height: 16px;
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .spinner_page {
            width: 60px;
            height: 60px;
            border: 6px solid #f3f3f3;
            border-top: 6px solid #17a2b8;
            border-radius: 50%;
            animation: spin 1s infinite linear;
        }
</style>
@endsection
@section('content')
<div id="loadingOverlay" class="loading-overlay">
  <div class="spinner_page"></div>
  <p style="color: #fff; font-size: 18px; margin-top: 15px;">Please Wait</p>
</div>

<div class="modal fade" id="concet_form_modal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="min-width: 100vw; height: 100vh; margin: 0;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="serviceModalLabel">Concent Form Preview</h5>
        <div class="d-flex align-items-center ms-auto">
          <div class="me-3" id="client_id_info" style="text-align: right;"></div>
          <div class="me-3" id="statusdisplay" style="text-align: right;"></div>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
      </div>
      </div>

        @csrf
        <!-- Make modal-body scrollable -->
        <div class="modal-body" >
          <div id="consent-container" class="consent-container">
            {{-- Multi-question sections --}}
            @php $t = 1; @endphp
            @php $qu = 1; @endphp
            @foreach ($concent as $spa)
                @php $questions = $spa['questions']; @endphp
                @if(count($questions) > 1)
                    <section id="consent-multi-{{ $loop->index }}" class="consent-multi-section">
                        <header class="consent-header">
                            <h2 class="consent-title">T.{{ $t++ }}  {{ $spa['title'] }}</h2>
                            <p class="consent-description">{{ $spa['description'] }}</p>
                        </header>

                        <div class="consent-questions-grid">
                            @foreach ($questions as $qIndex => $q)
                                <article class="consent-question-card">
                                    <div class="question-content">
                                        <h3 class="question-text">Q.{{ $qu++ }} {{ $q['question'] }}</h3>

                                        @if ($q['type'] === 'checkbox')
                                            <div class="options-group">
                                                @foreach ($q['options'] as $i => $option)
                                                    <div class="form-option-container">
                                                        <div class="form-option">
                                                            <input type="checkbox" class="form-control"
                                                                name="details_{{ $spa['title'] }}_{{ $qIndex }}[]"
                                                                id="checkbox_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                                value="{{ $option['name'] }}">
                                                            <label for="checkbox_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                                {{ $option['name'] }}
                                                                @if($option['required'] == 'required')
                                                                <span class="required-indicator">*</span>
                                                                @endif
                                                            </label>
                                                        </div>
                                                        @if($option['required'] == 'required')
                                                            <div class="option-description">
                                                                <textarea class="form-control text-response"
                                                                    name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                                    placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                                    rows="3"></textarea>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>

                                        @elseif ($q['type'] === 'radio')
                                            <div class="options-group">
                                                @foreach ($q['options'] as $i => $option)
                                                    <div class="form-option-container">
                                                        <div class="form-option">
                                                            <input type="radio" class="form-control"
                                                                name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                                                id="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                                value="{{ $option['name'] }}">
                                                            <label for="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                                {{ $option['name'] }}
                                                                @if($option['required'] == 'required')
                                                                <span class="required-indicator">*</span>
                                                                @endif
                                                            </label>
                                                        </div>
                                                        @if($option['required'] == 'required')
                                                            <div class="option-description">
                                                                <textarea class="form-control text-response"
                                                                    name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc"
                                                                    placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                                    rows="3"></textarea>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>

                                        @else
                                            <textarea class="form-control text-response"
                                                name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                                placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach

            {{-- Single-question sections --}}
            <div id="single-question-container" class="consent-questions-grid">
                @foreach ($concent as $spa)
                    @php $questions = $spa['questions']; @endphp
                    @if(count($questions) === 1)
                        @php $q = $questions[0]; @endphp
                        <article id="consent-single-{{ $loop->index }}" class="consent-single-section">
                            <header class="consent-header">
                                <h2 class="consent-title">T.{{ $t++ }} {{ $spa['title'] }}</h2>
                                <p class="consent-description">{{ $spa['description'] }}</p>
                            </header>

                            <div class="question-content">
                                <h3 class="question-text">Q.{{ $qu++ }} {{ $q['question'] }}</h3>

                                @if ($q['type'] === 'checkbox')
                                    <div class="options-group">
                                        @foreach ($q['options'] as $i => $option)
                                            <div class="form-option-container">
                                                <div class="form-option">
                                                    <input type="checkbox" class="form-control"
                                                        name="details_{{ $spa['title'] }}_0[]"
                                                        id="checkbox_{{ $spa['title'] }}_0_{{ $i }}"
                                                        value="{{ $option['name'] }}">
                                                    <label for="checkbox_{{ $spa['title'] }}_0_{{ $i }}">
                                                        {{ $option['name'] }}
                                                        @if($option['required'] == 'required')
                                                        <span class="required-indicator">*</span>
                                                        @endif
                                                    </label>
                                                </div>
                                                @if($option['required'] == 'required')
                                                    <div class="option-description">
                                                        <textarea class="form-control text-response"
                                                            name="details_{{ $spa['title'] }}_0_desc[{{ $option['name'] }}]"
                                                            placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                            rows="3"></textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                @elseif ($q['type'] === 'radio')
                                    <div class="options-group">
                                        @foreach ($q['options'] as $i => $option)
                                            <div class="form-option-container">
                                                <div class="form-option">
                                                    <input type="radio" class="form-control"
                                                        name="details_{{ $spa['title'] }}_0"
                                                        id="radio_{{ $spa['title'] }}_0_{{ $i }}"
                                                        value="{{ $option['name'] }}">
                                                    <label for="radio_{{ $spa['title'] }}_0_{{ $i }}">
                                                        {{ $option['name'] }}
                                                        @if($option['required'] == 'required')
                                                        <span class="required-indicator">*</span>
                                                        @endif
                                                    </label>
                                                </div>
                                                @if($option['required'] == 'required')
                                                    <div class="option-description">
                                                        <textarea class="form-control text-response"
                                                            name="details_{{ $spa['title'] }}_0_desc"
                                                            placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                            rows="3"></textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                @else
                                    <textarea class="form-control text-response"
                                        name="details_{{ $spa['title'] }}_0"
                                        placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                                @endif
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
          </div>
        </div>
        <div class="modal-footer">

          <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger"> <i class="fa-regular fa-xmark"></i> Close</button>
        </div>

    </div>
  </div>
</div>

<div class="modal fade" id="concent_info" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="concent_infoLabel">Consent Information</h5>
        <div class="d-flex align-items-center">
          <div id="patientStatusLabel" class="mr-3">
            <strong>Title:</strong> <span id="concent_title_right" class="text-secondary font-weight-bold"></span><br>
            <strong>Status:</strong> <span id="client_info_status" class="text-secondary font-weight-bold"></span>
          </div>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
      </div>
      <div class="modal-body">

        <div id="parentInfo" class="row mb-1 mt-0 ml-0 mr-0">
          <div class="row col-md-10 mb-2">
            <div class="col-md-4">
              <strong>Title:</strong> <span id="concent_title_parent" class="text-secondary"></span>
            </div>
            <div class="col-md-6">
              <strong>Service Type:</strong> <span id="concent_type_info" class="text-secondary"></span>
            </div>
            <div class="col-md-2" style="border-left: 1px solid #dee2e6;">
              <strong>Actions</strong>

              <div  class="action-container" id="actiondiv" style="height: 10rem; overflow-y: auto;">
                <ul class="timeline" id="pt_minilog">
                  {{-- <li class="timeline-item">
                    <span class="timeline-point timeline-point-warning timeline-point timeline-point-indicator"></span>
                    <div class="timeline-header mb-sm-0 mb-0">
                      <h6 class="mb-0 text-warning">Edited</h6>
                      <span class="text-muted" id="concent_updated_by"><i class="fa-regular fa-user"></i>Adminstrator</span><br>
                      <span class="text-muted" id="concent_updated_at"><i class="fa-regular fa-clock"></i> 2025-07-05 @ 1:00:36 PM</span>
                    </div>
                  </li>
                  <li class="timeline-item">
                    <span class="timeline-point timeline-point-secondary timeline-point timeline-point-indicator"></span>
                    <div class="timeline-header mb-sm-0 mb-0">
                      <h6 class="mb-0 text-secondary"> Created</h6>
                      <span class="text-muted"><i class="fa-regular fa-user" id="concent_create_by"></i></span><br>
                      <span class="text-muted" id="concent_created_at"><i class="fa-regular fa-clock"></i></span>
                    </div>
                  </li> --}}
                </ul>
              </div>
            </div>
            <div class="col-md-12">
              <strong>Description:</strong> <span id="concent_description_info" class="text-secondary"></span>
            </div>
          </div>



          <style>
            .action-container {
              min-height: 180px;          /* Limits height — vertical scroll appears if needed */
              max-width: 100%;            /* Optional: control horizontal width */
              overflow-x: auto;           /* Enables horizontal scrolling */
              overflow-y: auto;           /* Enables vertical scrolling */
              padding: 5px;
              min-width: 400px;
              white-space: nowrap;        /* Forces horizontal scrolling on wide content */

              /* Remove scroll arrow buttons while keeping the scrollbar slider */
              scrollbar-width: thin;      /* Firefox - thin scrollbar */
              -ms-overflow-style: none;   /* IE and Edge - hide arrows */
            }

            .action-container::-webkit-scrollbar-button {
              display: none;              /* Chrome/Safari - removes the scrollbar arrow buttons */
            }



          .action-timeline {
            padding-left: 20px;
            position: relative;
          }

          .action-item {
            position: relative;
            margin-bottom: 15px;
          }

          .action-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
          }

          .action-status {
            font-weight: bold;
            color: #007bff;
          }

          .action-timestamp {
            color: #6c757d;
            font-size: 0.9em;
          }

          .action-reason {
            color: #6c757d;
            margin-top: 5px;
            font-size: 0.9em;
          }

          .action-item::before {
            content: '';
            position: absolute;
            top: 5px;
            left: -20px;
            width: 10px;
            height: 10px;
            background: #007bff;
            border-radius: 50%;
          }

          .action-item:nth-child(1)::before {
            background: #ff9800;
          }

          .action-item:nth-child(2)::before {
            background: #ff9800;
          }

          .action-item:nth-child(3)::before {
            background: #9c27b0;
          }

          .action-item:nth-child(4)::before {
            background: #4caf50;
          }

          .action-item:nth-child(5)::before {
            background: #4caf50;
          }

          .action-item::after {
            content: '';
            position: absolute;
            top: 15px;
            bottom: -15px;
            left: -16px;
            width: 2px;
            background: #007bff;
          }

          .action-item:last-child::after {
            display: none;
          }
          </style>

        </div>
        <div id="tableContainer" class="table-responsive">
          <table id="concentDetailsTable" class="table-striped table-bordered table-hover">
            <thead class="table-light sticky-top">
              <tr>
                <th>#</th>
                <th>Question</th>
                <th>Required</th>
                <th>Type</th>
                <th>Status</th>
                <th>Options Count</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button id="editParentBtn" class="btn btn-info"><i class="fa-solid fa-pen"></i> Edit</button>
        <input type="text" class="form-control" id="concet_id_edit" name="concet_id_edit" style="display: none;">
        <button type="button" class="btn btn-danger" data-dismiss="modal">
          <i class="fas fa-times me-1"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="add_consent_modal" tabindex="-1" role="dialog" aria-labelledby="add_consent_modal_title" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="add_consent_modal_title">Add Consent Form</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <form id="questionForm">
        <div class="modal-body">
            <div id="formContainer" class="container-fluid">
              <!-- Main SPA Info -->
              <div class="row mb-1">
                <div class="col-md-3 " id="service_div">
                  <label class="form-label fw-bold">Service Type <span class="text-danger">*</span></label>
                  <select name="service_type" id="service_type" class="form-select border border-primary">
                    <option value="" disabled selected>-Select-</option>
                    <option value="general">All</option>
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
                  </select>



                </div>
                <div class="col-md-3">
                  <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                  <input type="text" id="concent_title" name="title" class="form-control border-primary concent_title" >
                </div>
                <div class="col-md-3" id="description_div">
                  <label class="form-label fw-bold">Description </label>

                  <textarea id="concent_description" name="description" class="form-control border-primary" cols="4" rows="1"></textarea>
                </div>

                <div class="col-md-3 " id="status_div">
                  <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                  <select name="question_status" id="question_status" class="form-select border border-primary">
                    <option value="" disabled>select</option>
                    <option value="9" selected>Active</option>
                    <option value="10">Inactive</option>
                  </select>


                </div>


              </div>
              <div class="table-responsive" style="max-height: 405px; overflow-y: auto;" id="questionsTable_div">
                <table id="questionsTable" class="table table-striped table-hover">
                  <thead  style="top: 0; z-index: 1;">
                    <tr>
                      <th width="5%"># </th>
                      <th width="40%">Question <span class="text-danger">*</span></th>
                      <th width="15%">Required <span class="text-danger">*</span></th>
                      <th width="15%">Type <span class="text-danger">*</span></th>
                      <th width="15%">Status <span class="text-danger">*</span></th>
                      <th width="10%">Actions </th>

                    </tr>
                  </thead>

                  <tbody id="questionsTableBody">
                    <!-- Rows added dynamically -->
                  </tbody>
                </table>
              </div>


              <div class="text-start mt-1">
                <button id="addQuestionBtn" type="button" class="btn btn-success"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Create a new consent question">
                  <i class="fas fa-plus me-2"></i> Add Question
                </button>


              </div>
            </div>


        </div>
        <div class="modal-footer">
            <input type="hidden" name="consent_id" id="consent_id" value="">
            <input type="hidden" id="form_type" name="form_type" value="">
            <input type="hidden" id="question_id" name="question_id" value="">
            <button type="submit" class="btn btn-info" id="create_question_btn">
            <i class="fas fa-save me-1"></i> Save
          </button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">
            <i class="fas fa-times me-1"></i> Close
          </button>

        </div>
      </form>
    </div>
  </div>
</div>



<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Custom Styles -->
<style>
 /* conent view start */

  /* concet view end */
  #concent_info {
    --bs-modal-width: 90%;
    --bs-modal-max-width: 1200px;
  }

  #patientStatusLabel {
    font-size: 1.1rem;
    line-height: 1.5;
  }

  #parentInfo {
    box-shadow: var(--box-shadow);

    padding: 35px;
    border-radius: 5px;
    border: 1px solid #dee2e6;
  }

  #parentInfo .col-md-4 {
    margin-bottom: 10px;
  }



  #concentDetailsTable {
    width: 100%;

  }

  #concentDetailsTable th {
    background-color: #e6f0fa; /* Light blue background */
    color: #333; /* Darker text for contrast */
    text-align: center;
    font-weight: bold;
  }

  #concentDetailsTable td {
    vertical-align: middle;
    text-align: center;
  }



  #editParentBtn:hover {
    background-color: #0056b3;
    color: white;
  }

  #closeBtn:hover {
    background-color: #dc3545;
    color: white;
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function() {
      // Function to toggle description box
      function toggleDescription(input) {
          const container = input.closest('.form-option-container');
          if (!container) return;

          const description = container.querySelector('.option-description');
          if (!description) return;

          if (input.checked) {
              description.classList.add('active');

              // For radio buttons, hide other descriptions in the same group
              if (input.type === 'radio') {
                  const groupName = input.name;
                  document.querySelectorAll(`input[type="radio"][name="${groupName}"]`).forEach(radio => {
                      if (radio !== input) {
                          const otherContainer = radio.closest('.form-option-container');
                          const otherDesc = otherContainer?.querySelector('.option-description');
                          if (otherDesc) {
                              otherDesc.classList.remove('active');
                          }
                      }
                  });
              }
          } else {
              description.classList.remove('active');
          }
      }

      // Initialize all description boxes based on current selections
      function initDescriptionBoxes() {
          document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => {
              toggleDescription(input);
          });
      }

      // Set up event listeners for all option containers
      document.querySelectorAll('.form-option-container').forEach(container => {
          const input = container.querySelector('input[type="checkbox"], input[type="radio"]');
          const label = container.querySelector('label');

          if (input && label) {
              // Click on label or option container
              container.addEventListener('click', function(e) {
                  // Don't process clicks on the textarea itself
                  if (e.target.tagName === 'TEXTAREA') return;

                  // For checkboxes, toggle the checked state
                  if (input.type === 'checkbox') {
                      input.checked = !input.checked;
                  }

                  // Trigger change event
                  const event = new Event('change');
                  input.dispatchEvent(event);
              });

              // Handle input changes
              input.addEventListener('change', function() {
                  toggleDescription(this);
              });
          }
      });

      // Initialize on page load
      initDescriptionBoxes();

      // Form validation for required fields
      document.querySelector('form').addEventListener('submit', function(e) {
          let isValid = true;

          document.querySelectorAll('input[type="checkbox"]:checked, input[type="radio"]:checked').forEach(input => {
              const container = input.closest('.form-option-container');
              if (!container) return;

              const description = container.querySelector('.option-description');
              if (!description) return;

              const textarea = description.querySelector('textarea[required]');
              if (textarea && !textarea.value.trim()) {
                  isValid = false;
                  textarea.classList.add('error');
                  setTimeout(() => {
                      textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
                  }, 100);
              }
          });

          if (!isValid) {
              e.preventDefault();
              alert('Please fill out all required description fields.');
          }
      });
  });

</script>




<section id="responsive-datatable">
  <div class="app-content content">

      <input type="hidden" name="_token" value="7FuwbCZ8sEaunyqZAdfHe89t5lDLTcH7O78zhL51">

          <div class="row">
              <div class="col-12">
                  <div class="card">
                      <div class="card-header border-bottom">
                          <h3 class="card-title">General</h3>

                          <button type="submit" class="btn btn-gradient-info btn-sm" id="savechange">Save Changes</button>
                      </div>
                      <div class="card-datatable">
                          <div style="width:98%; margin-left:1%;">
                              <div class="col-xl-12 col-lg-12">
                                  <div class="card">
                                      <div class="card-body">
                                          <div class="nav-horizontal">
                                              <ul class="nav nav-tabs justify-content-center" role="tablist">
                                                  <li class="nav-item">
                                                      <a class="nav-link active" id="spa_tab" data-toggle="tab" aria-controls="registrytab" href="#registrytab" role="tab" aria-selected="true"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-align-justify"><line x1="21" y1="10" x2="3" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="21" y1="18" x2="3" y2="18"></line></svg>
                                                          Spa </a>
                                                  </li>

                                              </ul>
                                              <div class="tab-content">

                                                <div class="tab-pane active" id="spa_tab" role="tabpanel" aria-labelledby="tabregistry">
                                                  <div class="col-lg-12">

                                                      <div class="card">
                                                                                                                       <!-- Button row with proper alignment -->
                                                        {{-- <div class="d-flex justify-content-end mb-2">
                                                                <button onclick="preview_concent()"
                                                                class="btn btn-info btn-sm me-2"
                                                                id="Add_service_btn_preview_concent"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-placement="top"
                                                                title="Preview Consent Form"
                                                                style="background-color: #6f42c1; border-color: #6f42c1;">
                                                          <i class="fa-solid fa-presentation-screen"></i> &nbsp;Preview
                                                        </button> --}}

                                                        </div>                                           <!-- Table -->
                                                            <div class="card-datatable table-responsive p-1">
                                                              <table id="concentTable" class="table table-striped table-hover table-bordered">
                                                                <thead class="table-light text-center align-middle">
                                                                  <tr>
                                                                    <th class="text-truncate" style="max-width: 50px;">#</th>
                                                                    <th class="text-truncate" style="max-width: 120px;">Service</th>
                                                                    <th class="text-truncate" style="max-width: 150px;">Title</th>
                                                                    <th class="text-truncate" style="max-width: 250px;">Description</th>
                                                                    <th class="text-truncate" style="max-width: 100px;"># Questions</th>
                                                                    <th class="text-truncate" style="max-width: 100px;">Status</th>
                                                                    <th class="text-truncate" style="max-width: 100px;">Action</th>
                                                                  </tr>
                                                                </thead>

                                                              </table>
                                                            </div>
                                                      </div>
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
</section>
@endsection



@section('scripts')
<script type="text/javascript">

var update_ui_edit=null;





  $(document).ready(function() {
    $('#loadingOverlay').fadeOut();
      const dynamicHeight = Math.floor(window.innerHeight * 0.47) + "px";
      $('#add_consent_modal').on('show.bs.modal', function() {
            resetQuestionForm();
      });
      $('#service_type').select2().trigger('change');


      function initializeSearchHighlighting(table) {
        if (!$.fn.highlight) {
          $.fn.highlight = function(searchText) {
            console.log('Highlighting:', searchText); // Debug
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

        const highlightMatches = () => {
          const searchTerm = table.search();
          console.log('Highlighting matches for:', searchTerm); // Debug
          table.$('td, th').unhighlight();
          if (searchTerm.trim() !== '') {
            table.$('td').highlight(searchTerm);
          }
        };

        table
          .on('search.dt', highlightMatches)
          .on('draw.dt', highlightMatches)
          .on('page.dt', highlightMatches);
      }

      const table = $('#concentTable').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        responsive: true,
        scrollX: false,
        sort: true,
        scrollCollapse: false,
        pageLength: 50,
        lengthMenu: [[50, 100, 300], ['50 Rows', '100 Rows', '300 Rows']],
        fixedHeader: { header: true, headerOffset: 0 },
        scrollY: dynamicHeight,
        select: true,
        paging: true,
        searching: true,
        info: false,
        destroy: true,
        ajax: '/concent_show',
        pagingType: "simple",
        dom: "<'row mb-2 align-items-center'<'col-md-6 custom-search'><'col-md-6 d-flex justify-content-end text-end'B>>" +
                  "<'row'<'col-sm-12'tr>>" +
                  "<'row'<'col-md-6'i><'col-md-6'p>>",
        buttons: [
        {
          text: '<i class="fa-solid fa-presentation-screen"></i> &nbsp;Preview',
          className: 'btn btn-info btn-sm',
          attr: {
            id: 'Add_service_btn_preview_concent',
            'data-bs-toggle': 'tooltip',
            'data-bs-placement': 'top',
            'title': 'Preview Consent Form'
            // removed inline style for consistency
          },
          action: function (e, dt, node, config) {
            preview_concent(); // your custom preview function call
          }
        },
        {
          attr: {
            'data-bs-toggle': 'tooltip',
            'data-bs-placement': 'top',
            'title': 'Create a new consent'
          },
          text: '+ Add',
          className: 'btn btn-info btn-sm addbutton', // changed btn-sm for size match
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
            $('#question_status').select2().trigger('change');
            $('#question_status').val(9).trigger('change');
            $('#service_type').val('').trigger('change');
            $('#add_consent_modal').modal('show');
            $('#question_status').focus();
          }
        }
      ],

        language: {
          emptyTable: "No consent found",
          info: "Showing _START_ to _END_ of _TOTAL_ clients",
          infoEmpty: "Showing 0 to 0 of 0 clients",
          paginate: {
            first: "First",
            last: "Last",
            next: "Next",
            previous: "Previous"
          }
        },
        columns: [
          { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
          { data: 'service_type', name: 'Service' },
          { data: 'title', name: 'title' },
          { data: 'description', name: 'description' },
          { data: 'num_question', name: 'num_question' },

          {
              data: 'status',
              className: "text-center",
              render: function(data) {
                  let classNames = '';

                  if (data === 'Active') {
                      classNames += 'text-success';
                  } else if (data === 'Inactive') {
                      classNames += 'text-danger';
                  }


                  return `<span class="${classNames}" style="font-size: 13px;"><b>${data || 'N/A'}</b></span>`;
              }
          },
          {
            data: null,
            orderable: false,
            searchable: false,
            className: "text-center",
            render: function (data, type, row) {
              // Escape double quotes in title and status
              const escapedTitle = row.title ? row.title.replace(/"/g, '&quot;') : '';
              const escapedStatus = row.status ? row.status.replace(/"/g, '&quot;') : '';

              return `
                <a class="info_question" href="javascript:void(0)"
                  data-id="${row.id}"
                  title="View Details"
                  onclick="event.stopPropagation(); concent_info('${row.id}', '${escapedTitle}', '${escapedStatus}','${row.username}','${row.created_at}','${row.updated_at}', '${row.description}','${row.service_type}')">
                  <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                </a>`;
            }
          }

        ]
      });

      // Initialize highlighting and search box after DataTable is ready
      table.on('init.dt', function () {
        $('#concentTable_wrapper .custom-search').html('<input type="text" id="customSearchBox" class="form-control" placeholder="Search Clients..." style="max-width: 300px;">');
        let searchTimeout;
        $('#customSearchBox').on('keyup', function () {
          clearTimeout(searchTimeout);
          searchTimeout = setTimeout(() => {
            table.search(this.value).draw();
          }, 300);
        });
        initializeSearchHighlighting(table);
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

      toastr.options = {
          "closeButton": true,
          "progressBar": true,
          "positionClass": "toast-top-right",
          "timeOut": "3000"
      };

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
              <td class="d-flex gap-2">
                <button type="button" class="mt-1 btn btn-outline-secondary btn-action toggle-options"
                    ${!isActive ? 'disabled' : ''}>
                  <i class="fas fa-chevron-down"></i>
                </button>
                <button type="button" class="mt-1 btn btn-outline-danger btn-action delete-row"
                    ${isFirstRow ? 'disabled' : ''}>
                  <i class="fas fa-trash"></i>
                </button>
              </td>
            </tr>
            <tr class="options-row" style="display:none;" data-row="${rowNumber}">
              <td colspan="5">
                <div class="options-container p-1">
                  <h6 class="mb-1 fw-semibold text-muted">Options</h6>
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
    // Add new question
    // $('#addQuestion').on('click', function() {
    //     const rowCount = $('.question-row').length + 1;
    //     const $newRow = createQuestionRow(rowCount);
    //     $('#questionsTableBody').append($newRow);

    //     // Enable delete button for previous first row if it exists
    //     if (rowCount > 1) {
    //         $('.question-row').first().find('.delete-row').prop('disabled', false);
    //     }
    // });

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
                    <option value="optional">Optional</option>
                    <option value="required">Required</option>
                </select>
                <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                    <i class="fas fa-trash"></i>
                </button>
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
            title: $('#concent_title').val(),
            description: $('#concent_description').val(),
            question_status: $('#question_status').val(),
            service_type: $('#service_type').val(),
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
                title: $('#concent_title').val(),
                description: $('#concent_description').val(),
                status: $('#question_status').val(),
                service_type: $('#service_type').val(),
                questions: []
            };

            // Collect all questions
            $('.question-row').each(function(index) {
                const $row = $(this);
                const question = {
                    id: parseInt($row.data('question-id')) || null,
                    question: $row.find('.question-text').val(),
                    required: $row.find('.required-select').val(),
                    type: $row.find('.answer-type').val(),
                    status: $row.find('.status-type').val(),
                    options: []
                };

                // Get options if exists
                const $optionsRow = $row.next('.options-row');
                if ($optionsRow.length && $optionsRow.is(':visible')) {
                    $optionsRow.find('.option-item:not(.deleted)').each(function() {
                        const $option = $(this);
                        question.options.push({
                            id: $option.data('option-id') ? parseInt($option.data('option-id')) : null,
                            name: $option.find('input[type="text"]').val(),
                            required: $option.find('.option-required').val(),
                            status: $option.find('.option-status_id').val()

                        });
                    });
                }

                formData.questions.push(question);
            });

            url = '/concent_update';
            method = 'PUT';
        }
    }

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
        success: function(response) {
            if (response.success) {
                toastr.success(response.message);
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
                showValidationErrors(xhr.responseJSON.errors);
                toastr.error('Please correct the errors in the form');
            } else {
                toastr.error(xhr.responseJSON?.message || 'An error occurred');
            }
        }
    });
}

function update_ui(){
  $.ajax({
        url: `/concent_show_single/${update_ui_edit}`,
        method: 'GET',
        success: function(response) {
            if (!response || !response.concet || !response.question) {

                // toastr.error('Invalid data received from server');

                return;
            }






            // Set consent info (readonly)
            $('#concent_title_right').text(response.concet.title || '').prop('readonly', true);
            $('#concent_title_parent').text(response.concet.title || '').prop('readonly', true);
            $('#concent_description_info').text(response.concet.description || '').prop('readonly', true);



            let statusClass = 'font-weight-bold ';

            switch (response.concet.status) {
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

            $('#client_info_status')
              .removeClass('text-success text-danger text-warning text-secondary text-muted font-weight-bold')
              .addClass(statusClass)
              .html(`<b>${response.concet.status || 'N/A'}</b>`);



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
  function showValidationErrors(errors) {
    // First, completely clear all existing error messages
    $('.error-text, .error-message-container, .error-message-global').remove();
    $('.error-text, .error-message-container, .error-message-option, .error-message-global').remove();
    $('.is-invalid').removeClass('is-invalid');
    // Track which fields we've already shown errors for
    const handledFields = new Set();

    $.each(errors, function(key, messages) {
        // Skip if we've already handled this field
        if (handledFields.has(key)) return;
        handledFields.add(key);

        // Humanize the error message (show just one message per field)
        const humanizedMessage = messages[0] // Take just the first message
            .replace(/questions\.\d+\./g, '')
            .replace(/options\.\d+\./g, '')
            .replace(/name/g, 'option text')
            .replace(/field is required/g, 'is required');

        // Handle question array errors
        if (key.startsWith('questions.')) {
            const parts = key.split('.');
            const index = parts[1];
            const field = parts[2];

            // Handle nested options errors
            if (parts.length > 3 && parts[2] === 'options') {
                const optionIndex = parts[3];
                const optionField = parts[4];

                const $row = $(`.question-row`).eq(index);
                if ($row.length) {
                    const $optionsRow = $row.next('.options-row');
                    if ($optionsRow.length) {
                        const $optionItem = $optionsRow.find(`.option-item`).eq(optionIndex);
                        if ($optionItem.length) {
                            const $error = $(`
                                <div class="error-message-option">
                                    <div class="error-text">${humanizedMessage}</div>
                                </div>
                            `);
                            $optionItem.after($error);
                        }
                    }
                }
            }
            // Handle regular question fields
            else {
                const $row = $(`.question-row`).eq(index);
                if ($row.length) {
                    const $field = $row.find(`[name$="[${field}]"]`);
                    if ($field.length) {
                        const $errorContainer = $('<div>', {
                            class: 'error-message-container'
                        });

                        const $error = $('<div>', {
                            class: 'error-text',
                            text: humanizedMessage
                        });

                        if ($field.is('select')) {
                            $field.next('.select2-container').after($errorContainer.append($error));
                        } else {
                            $field.after($errorContainer.append($error));
                        }
                    }
                }
            }
        }
        // Handle regular fields (title, description ,status)
        else {
            const $field = $(`[name="${key}"]`);
            if ($field.length) {
                const $error = $('<div>', {
                    class: 'error-text',
                    text: humanizedMessage
                });

                if ($field.is('select')) {
                    $field.next('.select2-container').after($error);
                } else {
                    $field.after($error);
                }
            } else {
                // Show global error only once
                if (!$('.error-message-global').length) {
                    $('#formContainer').prepend(
                        $('<div>', {
                            class: 'error-message-global',
                            text: humanizedMessage
                        })
                    );
                }
            }
        }
    });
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
$('select').select2({
    width: '100%'
}).on('change', function() {
    $(this).removeClass('is-invalid');
    $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
    $(this).closest('.option-item').next('.error-message-option').remove();
});
  // Add option to question
  function addOption() {

    const $questionRow = $(this).closest('.options-container').closest('tr').prev('.question-row');
    const $optionsList = $questionRow.next('.options-row').find('.options-list');
    const optionIndex = $optionsList.find('.option-item').length + 1;
    const questionIndex = $questionRow.index() / 2 + 1; // Each question has 2 rows

    const optionHtml = `
      <div class="option-item d-flex align-items-center  p-1 bg-white">
        <input type="text" name="questions[${questionIndex}][options][${optionIndex}][name]"
              class="form-control form-control-sm" placeholder="Option ${optionIndex}" >
        <select name="questions[${questionIndex}][options][${optionIndex}][required]"
                class="form-select form-select-sm option-required">
          <option value="optional">Optional</option>
          <option value="required">Required</option>
        </select>
        <select name="questions[${questionIndex}][options][${optionIndex}][status]"
                class="form-select form-select-sm option-status_id">
          <option value="9" class="option-status_id_option_active">Active</option>
          <option value="10" class="option-status_id_option_inactive">Inactive</option>
        </select>

        <button class="btn btn-sm btn-outline-danger remove-option btn-action" type="button">
          <i class="fas fa-times"></i>
        </button>
      </div>
    `;

    $optionsList.append(optionHtml);
    const scrollContainer = $('#questionsTable_div');
    scrollContainer.scrollTop(scrollContainer[0].scrollHeight);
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


function concent_info(id, raw_title, raw_status, raw_create_by, raw_created_at, raw_updated_at, raw_description,raw_service_type) {
  $('#loadingOverlay').fadeIn();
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
  $('#client_info_status').removeClass('text-success text-danger text-warning text-secondary font-weight-bold').text('');

  // Set parent data
  $('#concent_title_right').text(raw_title || 'N/A');
  $('#concent_title_parent').text(raw_title || 'N/A');
  $('#concent_type_info').text(raw_service_type || 'N/A');
  $('#concent_description_info').text(raw_description || 'N/A');
  $('#concent_updated_by').text(raw_create_by || 'N/A');

  $('#concent_create_by').text(raw_create_by || 'N/A');
  $('#concent_create_by').text(raw_create_by || 'N/A');

  get_log_parent();
  let statusClass = 'font-weight-bold';

  if (raw_status === 'Active') {
    statusClass += ' text-success';
  } else if (raw_status === 'Inactive') {
    statusClass += ' text-danger';
  } else if (raw_status === 'Pending') {
    statusClass += ' text-danger';
  } else if (raw_status === 'Draft') {
    statusClass += ' text-warning';
  } else {
    statusClass += ' text-secondary';
  }
  var lidata = "";

  $('#client_info_status')
    .removeClass() // optional: reset old classes
    .addClass(statusClass)
    .html(`<b>${raw_status || 'N/A'}</b>`);


  // Clear and destroy any previous DataTable
  if ($.fn.DataTable.isDataTable('#concentDetailsTable')) {
    $('#concentDetailsTable').DataTable().clear().destroy();
    $('#concentDetailsTable tbody').off('click'); // Unbind click events
  }

  // Initialize DataTable
  const table = $('#concentDetailsTable').DataTable({
        ajax: {
          url: `/concent_show_single/${id}`,
          dataSrc: 'question',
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
              let classNames = 'fw-bold';
              if (data === 'Active') {
                classNames += ' text-success';
              } else if (data === 'Inactive') {
                classNames += ' text-danger';
              } else {
                classNames += ' text-muted';
              }
              return `<span class="${classNames}" style="font-size: 13px;"><b>${data || 'N/A'}</b></span>`;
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
            render: function(data, type, row) {
              return `<button class="btn btn-sm btn-info" onclick="editQuestion(${data})">
                        <i class="fa-solid fa-pen"></i>
                      </button>`;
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
        scrollY: '400px',
        scrollCollapse: true,
        initComplete: function(settings, json) {
          $('#loadingOverlay').fadeOut();
        }
      });


  // Inline editing for table rows
  $('#concet_id_edit').val(id);

  // Show the modal
  $('#concent_info').modal('show');
}

// Edit concent button (for parent data, if needed)
// Updated editConsent function
function editQuestion(questionId) {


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

            // Update UI elements
            $('#add_consent_modal_title').text('Edit Question');
            $('#create_question_btn').text('Update');
            $('#addQuestionBtn').hide();

            // Set form type and IDs
            $('#form_type').val('single');
            $('#question_id').val(question.id);

            // Set consent info (readonly)
            $('#service_type').val(concet.service_type || '').prop('disabled', true).trigger('change');
            $('#concent_title').val(concet.title || '').prop('disabled', true);
            $('#concent_description').val(concet.description || '').prop('disabled', true);
            $('#question_status').val(concet.status_id || '').prop('disabled', true).trigger('change');

            $('#consent_id').val(concet.id || '');

            // Create and populate single question row
            const $tbody = $('#questionsTableBody');
            $tbody.empty();

            const $newRow = createQuestionRow(1);
            $newRow.data('question-id', question.id);

            // Set question values
            if(question.status_id == 10) {
              $newRow.find('.question-text').val(question.question || '').prop('readonly', true);
              $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('disabled', true);
              $newRow.find('.answer-type').val(question.type || 'text').prop('disabled', true);
              $newRow.find('.status-type').val(question.status_id || '9').prop('disabled', true);
              $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('readonly', true);
              $newRow.find('.answer-type').val(question.type || 'text').prop('readonly', true);
              $newRow.find('.status-type').val(question.status_id || '9').prop('readonly', true); // Default to 'Active' if not set
            }
            else{
              $newRow.find('.question-text').val(question.question || '').prop('readonly', false);
              $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('readonly', false);
              $newRow.find('.answer-type').val(question.type || 'text').prop('readonly', false);
              $newRow.find('.status-type').val(question.status_id || '9').prop('readonly', false); // Default to 'Active' if not set
              $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('readonly', true);
              $newRow.find('.answer-type').val(question.type || 'text').prop('readonly', true);
              $newRow.find('.status-type').val(question.status_id || '9').prop('readonly', true); // Default to 'Active' if not set

            }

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
                                <option value="optional" ${opt.required !== 'required' ? 'selected' : ''}>Optional</option>
                                <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                            </select>
                            <select name="options[${optIndex}][status]"
                                    class="form-select form-select-sm ms-2 option-status_id">
                              <option value="9" ${opt.status_id === '9' ? 'selected' : ''}>Active</option>
                              <option value="10" ${opt.status_id === '10' ? 'selected' : ''}>Inactive</option>
                            </select>

                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                                <i class="fas fa-trash"></i>
                            </button>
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
});

$(document).on('hidden.bs.modal', '.modal', function () {
  // Check if there are still other modals open
  if ($('.modal.show').length === 0) {
    $('body').removeClass('modal-open-lock');
  }
});

function editParent(consentId) {

  update_ui_edit = consentId;
    // Show modal with loading state
    restoreDefaultLayout();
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

            if(concet.status_id == 9) {
                         // Set consent info (editable)
              $('#concent_title').val(concet.title || '').prop('disabled', false);
              $('#service_type').val(concet.service_type || '').prop('disabled', false).trigger('change');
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
                                          <option value="optional" ${opt.required !== 'required' ? 'selected' : ''}>Optional</option>
                                          <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                      </select>
                                      <select   name="questions[${rowNumber}][options][${optIndex}][status]"
                                              class="form-select form-select-sm ms-2 option-status_id">
                                        <option value="9" ${opt.status_id === '9' ? 'selected' : ''}>Active</option>
                                        <option value="10" ${opt.status_id === '10' ? 'selected' : ''}>Inactive</option>
                                      </select>

                                      <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                                          <i class="fas fa-trash"></i>
                                      </button>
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
              $('#service_type').val(concet.service_type || '').prop('disabled', false).trigger('change');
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
                                          <option value="optional" ${opt.required !== 'required' ? 'selected' : ''}>Optional</option>
                                          <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                      </select>
                                      <select name="questions[${rowNumber}][options][${optIndex}][status]"
                                              class="form-select form-select-sm ms-2 option-status_id" disabled>
                                        <option value="9" ${opt.status_id === '9' ? 'selected' : ''}>Active</option>
                                        <option value="10" ${10 ? 'selected' : ''}>Inactive</option>
                                      </select>

                                      <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
                                          <i class="fas fa-trash"></i>
                                      </button>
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

  function preview_concent(){
    const clientId = $('#clientIdInput').val();
    $('#client_id_concent').val(clientId);
    $('#concet_form_modal').modal('show');


  }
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





</script>

@endsection
