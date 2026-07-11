@extends('layout.app1')
@section('styles')
    <link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> --}}
    <style>
        #questionsTable_div {
            overflow: hidden;
            /* Container handles overflow */
            max-height: 400px;
            /* Adjust as needed */
        }

        #questionsTable {
            display: table;
            /* Preserve table layout */
            width: 100%;
            /* Ensure full width of container */
            border-collapse: collapse;
            /* Remove gaps */
            table-layout: fixed;
            /* Ensure consistent column widths */
        }

        #questionsTable thead {
            position: sticky;
            /* Freeze the header */
            top: 0;
            /* Stick to the top */
            z-index: 2;
            /* Increase z-index to ensure it stays above tbody */
        }

        #questionsTable thead th {
            padding: 8px;
            /* Consistent padding */
            border-bottom: 2px solid #dee2e6;
            /* Optional: Add border for separation */
            /* Remove inline width attributes; use CSS for consistency */
        }

        #questionsTable tbody {
            display: block;
            /* Enable independent scrolling */
            max-height: inherit;
            /* Inherit max-height from container */
            overflow-y: auto;
            /* Enable vertical scrolling only */
            overflow-x: hidden;
            /* Prevent horizontal scrolling */
        }

        #questionsTable tr {
            display: table;
            /* Ensure rows behave as table rows */
            width: 100%;
            /* Full width */
        }

        .error-message-option {
            margin-top: 10px;
            font-size: 0.875rem;
            display: block !important;
            /* Force display */
            clear: both;
            color: #dc3545;
            border: 1px solid red;
            /* Temporary highlight */
            background-color: #ffebee;
            /* Light red background for visibility */
            padding: 5px;
            width: 100%;
            Ensure it spans the item
        }

        .error-text.text-danger {
            padding: 2px 0;
            color: #dc3545 !important;
        }

        .option-item {
            position: relative;
            margin-bottom: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            min-height: 40px;
            /* Ensure enough space */
        }

        .option-item .form-control,
        .option-item .form-select,
        .option-item .select2-container {
            margin-right: 5px;
            margin-bottom: 5px;
            /* Space below each field */
        }

        /* ------------- */
        .error-message-option {
            margin-top: 10px;
            font-size: 0.875rem;
            display: block !important;
            /* Force display */
            clear: both;
            color: #dc3545;
            border: 1px solid red;
            /* Temporary highlight */
            background-color: #ffebee;
            /* Light red background for visibility */
            padding: 5px;
            width: 100%;
            Ensure it spans the item
        }

        .error-text.text-danger {
            padding: 2px 0;
            color: #dc3545 !important;
        }

        .option-item {
            position: relative;
            margin-bottom: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            min-height: 40px;
            /* Ensure enough space */
        }

        .option-item .form-control,
        .option-item .form-select,
        .option-item .select2-container {
            margin-right: 5px;
            margin-bottom: 5px;
            /* Space below each field */
        }

        /* Required indicator styling */
        .required-indicator {
            color: #dc3545;
            /* Bootstrap danger color */
            margin-left: 3px;
        }

        /* Textarea containers */
        .option-description {
            display: none;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        /* Radio textareas - always visible when selected */
        input[type="radio"].option-trigger:checked~.option-description {
            display: block;
        }

        /* Checkbox textareas - only for required */
        input[type="checkbox"].option-trigger:checked~.option-description {
            display: block;
        }

        /* input[type="checkbox"].option-trigger[data-required]:checked~.option-description {
                    display: block;
                } */

        /* Make required fields more noticeable */
        [data-required]+label {
            font-weight: 500;
        }

        .type-badge {
            font-size: 0.9em;
            padding: 4px 8px;
            border-radius: 4px;
            color: #333;
            margin-left: 8px;
            display: inline-block;
        }

        .type-badge:not(:has(br)) {
            white-space: nowrap;
        }

        .type-badge strong {
            font-weight: 700;
        }

        .action-container {
            min-height: 180px;
            max-width: 100%;
            min-width: 400px;
            padding: 5px;

            overflow-x: auto;
            overflow-y: auto;
            white-space: nowrap;

            scrollbar-width: thin;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        /* Chrome, Edge, Safari: hide scroll arrows */
        .action-container::-webkit-scrollbar-button {
            display: none;
        }

        /* Optional: style scrollbar itself (clean look) */
        .action-container::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        .action-container::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
        }

        .action-container::-webkit-scrollbar-track {
            background-color: #f0f0f0;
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
            background-color: #f8f9fa;
            /* light gray for stripes */
        }

        table#questionsTable tbody tr:hover {
            background-color: #e9ecef;
            /* light hover color */
        }

        #concentDetailsTable thead {
            background-color: transparent !important;
        }

        #concentDetailsTable tbody {
            background-color: transparent !important;
        }

        .table-bordered,
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6 !important;
        }

        /* Lock body scroll */
        .modal-open-lock {
            overflow: hidden;
        }

        /* Slide from right */
        .modal.right-slide .modal-dialog {
            position: fixed;
            right: 0;
            margin: auto;
            width: 100%;
            max-width: 1000px;
            /* Adjust as needed */
            height: 100%;
            transform: translateX(100%);
            transition: transform 0.3s ease-out;
        }

        .modal.right-slide.show .modal-dialog {
            transform: translateX(0);
        }

        /* Right-to-left sliding styles for edit mode */
        #add_consent_modal.right-slide .modal-dialog {
            transform: translateX(100%);
            /* Start off-screen to the right */
            transition: transform 0.3s ease-out;
            margin: 0;
            /* Remove default margin */
            position: fixed;
            right: 0;
            top: 0;
            min-width: 1400px;
            Match default width or adjust as needed bottom: 0;
            height: 200vh;
            /* Full height of viewport */
        }

        #add_consent_modal.right-slide.show .modal-dialog {
            transform: translateX(0);
            /* Slide in to the left */
        }

        /* Ensure modal-dialog is a flex container in right-slide mode */
        #add_consent_modal.right-slide .modal-dialog {
            display: flex;
            flex-direction: column;
        }

        /* Modal content flexbox layout to pin footer to bottom */
        #add_consent_modal .modal-content {
            height: 100%;
            /* Full height of modal dialog */
            border: 0;
            /* Remove default border */
            border-radius: 0;
            /* Remove rounded corners for edge-to-edge look */
            display: flex;
            /* Make modal-content a flex container */
            flex-direction: column;
            /* Stack children vertically */

            overflow: hidden;
            /* Prevent internal overflow issues */
        }

        #add_consent_modal .modal-body {
            overflow: visible !important;
        }

        /* Modal body grows to fill available space */
        #add_consent_modal .modal-body {
            flex: 1 1 auto;
            /* Grow to fill available space */
            overflow-y: auto;
            /* Enable scrolling for body content */
            min-height: 0;
            /* Fix for flexbox height issues in some browsers */
        }

        /* Modal footer stays at the bottom */
        #add_consent_modal .modal-footer {
            flex-shrink: 0;
            /* Prevent footer from shrinking */
            border-top: 1px solid #dee2e6;
            /* Keep default border for separation */
        }

        /* Optional: Adjust modal backdrop */
        #add_consent_modal .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
            /* Adjust opacity as needed */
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
            border: 1px solid rgba(0, 0, 0, 0.12);
            /* More visible border */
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
            background-image: radial-gradient(circle at 1px 1px, rgba(0, 0, 0, 0.03) 1px, transparent 0);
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
                gap: 1rem;
                /* Optional: adds space between columns and rows */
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

        .consent-question-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .consent-question-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .consent-question-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .consent-single-section:nth-child(1) {
            animation-delay: 0.1s;
        }

        .consent-single-section:nth-child(2) {
            animation-delay: 0.2s;
        }

        .consent-single-section:nth-child(3) {
            animation-delay: 0.3s;
        }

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
            min-width: 10px;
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

        .error-message-container+.error-message-container,
        .error-text+.error-text {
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .error-message-container {
            min-height: 20px;
            /* Reserve space for error message */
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
            max-width: 1200px;
            /* Customize to your preferred width */
        }

        /* Styles specific to #concentTable (likely a data table) */
        /* #concentTable tbody tr.selected {
                    background-color: #e6f7ff !important;
                } */

        /* #concentTable tbody tr {
                    cursor: pointer;
                } */

        /* #concentTable_wrapper div.dataTables_filter {
                    text-align: right;
                    padding-right: 1rem;
                } */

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
            background-color: #e6f0fa;
            /* Light blue background */
            color: #333;
            /* Darker text for contrast */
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
@endsection
@section('content')
    <div class="modal fade" id="concent_info" tabindex="-1" aria-labelledby="concent_infoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="concent_infoLabel">Med. Questionaire Information</h5>
                    <div class="d-flex align-items-center">
                        <div id="patientStatusLabel" class="mr-3">
                            {{-- <strong>Title:</strong> <span id="concent_title_right" class="text-secondary font-weight-bold"></span><br> --}}
                            <strong>Status:</strong> <span id="client_info_status"
                                class="text-secondary font-weight-bold"></span>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv">
                    <div class="row mb-1 mt-0 ml-0 mr-0">
                        <div class="col">
                            <div class="row">
                                <div class="col-md-2">
                                    <strong>Service Type:</strong> <br> <span id="concent_type_info"
                                        class="text-secondary"></span>
                                </div>
                                <div class="col-md-1">
                                    <strong>Language:</strong> <br> <span id="concent_language"
                                        class="text-secondary"></span>
                                </div>
                                <div class="col-md-2">
                                    <strong>Title:</strong> <br> <span id="concent_title_parent"
                                        class="text-secondary"></span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Description:</strong> <br> <span id="concent_description_info"
                                        class="text-secondary"></span>
                                </div>
                                <div class="col-3"
                                    style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Action</h6>
                                        </div>
                                        <div class="card-body scroll scrdiv">
                                            <ul class="timeline" id="mdq_minilog" style="height: 180px;">
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tableContainer" class="table-responsive">
                        <table id="concentDetailsTable" class="table-striped table-bordered table-hover">
                            <thead class="table-light sticky-top">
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
                <div class="modal-footer d-flex justify-content-between">
                    <div class="row">
                        <button id="editParentBtn" class="btn btn-info mr-1"><i class="fa-solid fa-pen"></i> Edit</button>
                        <button id="previeweQuestionBtn" onclick="preview_concent_info()" class="btn btn-info"><i
                                class="fa-solid fa-presentation-screen"></i> &nbsp;Preview</button>
                    </div>
                    <input type="text" class="form-control" id="concet_id_edit" name="concet_id_edit"
                        style="display: none;">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="concet_form_modal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalLabel">Med. Questionaire Form Preview</h5>
                    <div class="d-flex align-items-center ms-auto">
                        <div class="me-3" id="client_id_info" style="text-align: right;"></div>
                        <div class="me-3" id="statusdisplay" style="text-align: right;"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            onclick="close_concet_form_modal()"> <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body">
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
    <div class="modal fade" id="add_consent_modal" tabindex="-1" role="dialog"
        aria-labelledby="add_consent_modal_title" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <form id="questionForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="add_consent_modal_title">Add Med. Questionaire Form</h5>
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
                                <div class="col-md-2 text-center ">
                                    <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                                    <div class="d-flex align-items-center ml-4" id="service_or_category_container">
                                        <div class="form-check mr-2"> <!-- Changed ml-1 to me-3 for Bootstrap 5 spacing -->
                                            <input class="form-check-input" type="radio" name="selection_type"
                                                id="select_service"
                                                value="{{ config('dn_constants.service_med_quest_type') }}">
                                            <label class="form-check-label" for="select_service">Service</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="selection_type"
                                                id="select_category"
                                                value="{{ config('dn_constants.category_med_quest_type') }}">
                                            <label class="form-check-label" for="select_category">Category</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Service Type select -->
                                <div class="col-md-2" id="service_div">
                                    <label class="form-label fw-bold">Service Type <span
                                            class="text-danger">*</span></label>
                                    <select name="service_type" id="service_type"
                                        class="form-select border border-primary">
                                        <option value="" disabled selected>-Select-</option>
                                        <option selected disabled value="">Select One</option>
                                    </select>
                                    <div class="text-danger mt-1" id="selection_type_error"></div>
                                    @error('selection_type')
                                        <script>
                                            document.getElementById('selection_type_error').innerText = '{{ $message }}';
                                        </script>
                                    @enderror
                                </div>

                                <div class="col-md-1" id="language_div">
                                    <label class="form-label fw-bold">Language <span class="text-danger">*</span></label>
                                    <select name="question_language" id="question_language"
                                        class="form-select border border-primary">
                                        <option value="" disabled>select</option>
                                        @foreach (config('dn_options.med_quest_language') as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Title input -->
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                                    <input type="text" id="concent_title" name="title"
                                        class="form-control border-primary concent_title">
                                </div>

                                <!-- Description textarea -->
                                <div class="col-md-3" id="description_div"> <!-- Changed from col-md-5 to col-md-3 -->
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea id="concent_description" name="description" class="form-control border-primary" cols="4"
                                        rows="3"></textarea>
                                </div>

                                <!-- Status select -->
                                <div class="col-md-1" id="status_div">
                                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                    <select name="question_status" id="question_status"
                                        class="form-select border border-primary">
                                        <option value="" disabled>select</option>
                                        <option value="9" selected>Active</option>
                                        <option value="10">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive" style="max-height: 405px; overflow-y: auto;"
                                id="questionsTable_div">
                                <table id="questionsTable" class="table table-striped table-hover">
                                    <thead style="top: 0; z-index: 1;">
                                        <tr>
                                            <th width="5%"># </th>
                                            <th width="40%">Question <span class="text-danger">*</span></th>
                                            <th width="15%">Required <span class="text-danger">*</span></th>
                                            <th width="15%">Answering Mode <span class="text-danger">*</span></th>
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
                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="Create a new consent question">
                                    <i class="fas fa-plus me-2"></i> Add Question
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display:none">
                            <input type="text" id="consent_id" name="consent_id" value="">
                            <input type="text" id="form_type" name="form_type" value="">
                            <input type="text" id="question_id" name="question_id" value="">
                        </div>

                        <button type="submit" class="btn btn-info" id="create_question_btn">
                            <i class="fas fa-save me-1"></i> Save
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Close
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<div class="app-content content">
    <div class="row">
        <div class="col-12">
            <div class="card card-app-design">
                <div class="card-body">
                    <!-- Header Section -->
                    <div class="d-flex justify-content-between align-items-center">
                        <!-- Left: Navigation Tabs -->
                        <div class="d-flex align-items-center"></div>
                        <div class="d-flex align-items-center">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="homeIcon-tab" data-toggle="tab" href="#homeIcon"
                                        aria-controls="home" role="tab" aria-selected="true">
                                        <i data-feather="home"></i> Clinic
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- Right: Action Buttons -->
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-gradient-info btn-sm preview_concent mr-1">
                                <i data-feather='eye'></i>
                                <span class="d-none d-md-inline">Preview</span>
                                <span class="d-inline d-md-none">Preview</span>
                            </button>
                            <button type="button" class="btn btn-gradient-info btn-sm addbutton">
                                <i data-feather="plus"></i>
                                <span class="d-none d-md-inline">Add</span>
                                <span class="d-inline d-md-none">Add</span>
                            </button>
                        </div>
                    </div>
                    <!-- Main Content Tabs -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="homeIcon" aria-labelledby="homeIcon-tab" role="tabpanel">
                            <!-- Sub Navigation -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general"
                                        aria-controls="general" role="tab" aria-selected="true">
                                        General
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="configuration-tab" data-toggle="tab" href="#configuration"
                                        aria-controls="configuration" role="tab" aria-selected="false">
                                        Configuration
                                    </a>
                                </li>
                            </ul>
                            <hr class="m-0">
                            <!-- Sub Tab Content -->
                            <div class="tab-content">
                                <!-- General Tab -->
                                <div class="tab-pane active" id="general" aria-labelledby="general-tab" role="tabpanel">
                                    <div class="table-responsive">
                                        <table id="concentTable" class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Type</th>
                                                    <th>Language</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th># Questions</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- Configuration Tab -->
                                <div class="tab-pane" id="configuration" aria-labelledby="configuration-tab" role="tabpanel">
                                    <div class="configuration-content">
                                        <p>
                                            Here this is Config tab
                                        </p>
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
@endsection

@section('scripts')
    <script type="text/javascript">
        function initSignatureCanvas() {
            const canvas = document.getElementById('signatureCanvas');
            const ctx = canvas.getContext('2d');
            let drawing = false;
            let penColor = $('#colorPicker').val();
            // Update pen color on selection
            $('#colorPicker').on('change', function() {
                penColor = $(this).val();
                ctx.strokeStyle = penColor;
            });
            ctx.strokeStyle = penColor;
            ctx.lineWidth = 2;
            function getPosition(e) {
                const rect = canvas.getBoundingClientRect();
                const evt = e.originalEvent.touches ? e.originalEvent.touches[0] : e;
                return {
                    x: evt.clientX - rect.left,
                    y: evt.clientY - rect.top
                };
            }
            function startDrawing(e) {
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
                e.preventDefault();
            }
            function stopDrawing() {
                drawing = false;
            }
            // Event listeners
            $(canvas).on('mousedown touchstart', startDrawing);
            $(canvas).on('mousemove touchmove', draw);
            $(canvas).on('mouseup touchend mouseout', stopDrawing);
            // Clear button
            $('#clearBtn').click(function() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            });
        }
        let table = '';
        let dynamicHeight = 0;
        let gblIndex = 0;
        let concentdetailsIndex = 0;
        var med_quest_language = {
            @foreach (config('dn_options.med_quest_language') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };
        var update_ui_edit = null;
        let selectionType;
        $('input[name="selection_type"]').on('change', function() {
            selectionType = $(this).val();
            updateServiceTypeOptions(selectionType);
            $('#selection_type_error').text('');
            if ($('.text-danger:empty').length === $('.text-danger').length) {
                $('#statusdisplay').removeClass('error').text('');
            }
        });
        $('#service_type').select2();

        // Populate service_type based on radio button selection
        function updateServiceTypeOptions(selectionType) {

            let url = selectionType == {{ config('dn_constants.service_med_quest_type') }} ?
                '/med-questionaire_services_list_spa' :
                '/med-questionaire_category_list_spa';
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    $('#service_type').empty().append('<option selected disabled value="">Select One</option>');
                    let items = selectionType == {{ config('dn_constants.service_med_quest_type') }} ? data
                        .services : data.categories;
                    items.forEach(function(item) {
                        let value = selectionType ==
                            {{ config('dn_constants.service_med_quest_type') }} ? item.id : item.id;
                        let name = selectionType ==
                            {{ config('dn_constants.service_med_quest_type') }} ? item.name : item
                            .Name;
                        $('#service_type').append(`<option value="${value}">${name}</option>`);
                    });
                    $('#service_type').select2();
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
            let url = selectionType === 'service' ? '/med-questionaire_services_list_spa' : '/med-questionaire_category_list_spa';
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    $('#service_type').empty().append('<option selected disabled value="">Select One</option>');
                    let items = selectionType === 'service' ? data.services : data.categories;
                    items.forEach(function(item) {
                        let value = item.id;
                        let name = selectionType === 'service' ? item.name : item.Name;
                        $('#service_type').append(`<option value="${value}">${name}</option>`);
                    });
                    $('#service_type').select2();
                    // ✅ Set the value *after* options are ready
                    if (selectedValue) {
                        $('#service_type')
                            .val(selectedValue)
                            .prop('disabled', disable)
                            .trigger('change');
                    }
                    $('#select_service, #select_category').prop('disabled', true);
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

        function consentTableRefresh() {
            consentlist();
        }
        $(document).ready(function() {
            // $('#concentTable thead th').css('text-transform', 'none');
            // $('#questionsTable thead th').css('text-transform', 'none');
            $('#loadingOverlay').fadeOut();
            dynamicHeight = Math.floor(window.innerHeight * 0.47) + "px";
            consentlist();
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
            // Initialize highlighting and search box after DataTable is ready
            // table.on('init.dt', function() {
            //     $('#concentTable_wrapper .custom-search').html(
            //         '<input type="text" id="customSearchBox" class="form-control" placeholder="Search Clients..." style="max-width: 300px;">'
            //         );
            //     let searchTimeout;
            //     $('#customSearchBox').on('keyup', function() {
            //         clearTimeout(searchTimeout);
            //         searchTimeout = setTimeout(() => {
            //             table.search(this.value).draw();
            //         }, 300);
            //     });
            //     initializeSearchHighlighting(table);
            // });
            // Adjust table on window resize
            // $(window).on('resize', () => {
            //     table.columns.adjust().draw(false);
            // });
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
        $('body').on('click', '.preview_concent', function() {
            preview_concent();
        });
        $('body').on('click', '.addbutton', function() {
            setvaluestoemptyPT();
        });

        function setvaluestoemptyPT() {
            $('#add_consent_modal_title').text('Create Med. Questionaire Form');
            $('#create_question_btn').text('Save');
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
            $('#select_service, #select_category').prop('disabled', false);
            $('#questionForm')[0].reset();
            $('#consent_id').val(null);
            $('#concet_id_edit').val(null);
            $('#concent_title').prop('disabled', false);
            $('#concent_description').prop('disabled', false);
            $('#question_status').prop('disabled', false).trigger('change');
            $('#question_language').prop('disabled', false).trigger('change');
            $('#service_type').prop('disabled', false).trigger('change');
            $('#addQuestionBtn').show();
            $('#question_status').select2().trigger('change');
            $('#question_language').select2().trigger('change');
            $('#question_status').val(9).trigger('change');
            $('#service_type').val('').trigger('change');
            $('#add_consent_modal').modal('show');
            $('#question_status').focus();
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

        function setFocusOnConcentDetails(targetTable) {
            $($(targetTable + ' tbody > tr')[concentdetailsIndex]).addClass('selected');
        }

        function setFocus(targetTable) {
            $($(targetTable + ' tbody > tr')[gblIndex]).addClass('selected');
        }
        $('#concentTable tbody').on('click', 'tr', function() {
            $('#concentTable tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
        });

        $('#concentDetailsTable tbody').on('click', 'tr', function() {
            $('#concentDetailsTable tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            concentdetailsIndex = $(this).index();
        });

        function consentlist() {
            dynamicHeight = Math.floor(window.innerHeight * 0.47) + "px";
            table = $('#concentTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                fixedHeader: true,
                destroy: true,
                autoWidth: true,
                searchHighlight: true,
                scrollY: 'calc(100vh - 535px)', // This automatically adjusts to screen height
                scrollX: true,
                scrollCollapse: true, // Important for proper height management
                lengthMenu: [
                    [50, 100],
                    [50, 100]
                ],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: `<"row mt-75"
                    <"col-lg-12 col-xl-2"f>
                    <"col-lg-12 col-xl-10 pl-xl-75 pl-0 filters">
                    >t
                    "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4 d-flex justify-content-center'i><'col-sm-12 col-md-4 d-flex justify-content-end'p>>",
                `,
                ajax: {
                    url: "{{ url('med-questionaire_show') }}",
                    type: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocus('#concentTable');
                        table.settings()[0].oFeatures.bServerSide = false;
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'service_type',
                        name: 'service_type',

                    },
                    {
                        data: 'language',
                        name: 'language',
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'num_question',
                        name: 'num_question'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                    }
                ],
                columnDefs: [{
                        targets: 1,
                        render: function(data, type, row) {
                            // For display, format with HTML
                            let formatted = data.replace(/\b(service|category)\b/g, '<strong>$1</strong>');
                            if (formatted.includes('), <strong>service</strong>(')) {
                                formatted = formatted.replace('), <strong>service</strong>(',
                                    ')<br><strong>service</strong>(');
                            }
                            var className = data === 'n/a' ? 'type-na' : (data.includes('service') ?
                                'type-service' : '') + ' ' + (data.includes('category') ?
                                'type-category' : '');
                            return '<span class=" ' + className + '">' + formatted + '</span>';
                        }
                    },
                    {
                        targets: 4,
                        render: function(data, type, row) {
                            if (!data) return '<span class="text-muted">No description</span>';
                            if (type === 'display') {
                                // Truncate text and add tooltip for long descriptions
                                let truncated = data.length > 60 ? data.substr(0, 60) + '...' : data;
                                return `<div class="description-cell" data-bs-toggle="tooltip" data-bs-placement="top" title="${data.replace(/"/g, '&quot;')}">${truncated}</div>`;
                            }
                            return data;
                        }
                    },
                    {
                        targets: 6,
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
                        targets: 7,
                        render: function(data, type, row) {
                            const escapedTitle = row.title ? row.title.replace(/"/g, '&quot;') : '';
                            const escapedStatus = row.status ? row.status.replace(/"/g, '&quot;') : '';
                            return `<a class="info_question" href="javascript:void(0)"
                                data-id="${row.id}"
                                data-title="${escapedTitle}"
                                data-status="${escapedStatus}"
                                data-username="${row.username}"
                                data-created_at="${row.created_at}"
                                data-updated_at="${row.updated_at}"
                                data-description="${row.description}"
                                data-service_type="${row.service_type}"
                                data-language="${row.language}"
                                title="View Details">
                                <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                                </a>
                            `;
                        }
                    }
                ],
                initComplete: function() {

                },
            });
        }
        $(document).on("click", ".info_question", function() {
            concentdetailsIndex = 0;
            concent_info(
                $(this).data("id"),
                $(this).data("title"),
                $(this).data("status"),
                $(this).data("username"),
                $(this).data("created_at"),
                $(this).data("updated_at"),
                $(this).data("description"),
                $(this).data("service_type"),
                $(this).data("language")
            );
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
            <td colspan="4">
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

// Click event for manually adding an option item row
$(document).on('click', '.add-option-btn', function() {
    const $optionsList = $(this).siblings('.options-list');
    const $row = $(this).closest('.options-row');
    const rowNumber = $row.data('row');

    // Track running index sequentially to prevent array fragmentation bugs
    let nextOptionIndex = $optionsList.data('next-index');
    if (nextOptionIndex === undefined) {
        nextOptionIndex = $optionsList.children().length;
    }

    // Append using our unified layout template builder
    $optionsList.append(generateOptionHtml(rowNumber, nextOptionIndex));

    // Increment tracking data attribute block pointer values
    $optionsList.data('next-index', nextOptionIndex + 1);
});


        // Reusable helper function to generate option HTML cleanly
function generateOptionHtml(rowNumber, optionIndex) {
    return `
        <div class="option-item mb-1 d-flex align-items-center animate__animated animate__fadeIn">
            <input type="text"
                class="form-control form-control-sm"
                name="questions[${rowNumber}][options][${optionIndex}][name]"
                placeholder="Option text">

            <select name="questions[${rowNumber}][options][${optionIndex}][required]"
                    class="form-control form-control-sm ml-2 option-required w-auto">
                <option value="" disabled selected>Select</option>
                <option value="none">NV</option>
                <option value="optional">Optional</option>
                <option value="required">Required</option>
            </select>


                <div class="custom-control custom-checkbox custom-control-inline m-0">
                    <input type="checkbox"
                        class="custom-control-input"
                        name="questions[${rowNumber}][options][${optionIndex}][is_visible]"
                        value="1"
                        id="visible_${rowNumber}_${optionIndex}" checked />
                    <label class="custom-control-label small text-nowrap font-weight-bold"
                        for="visible_${rowNumber}_${optionIndex}"
                        style="cursor: pointer; padding-top: 2px;">
                        Visible
                    </label>
                </div>


            <button type="button" class="btn btn-sm btn-outline-danger ml-2 remove-option flex-shrink-0">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
}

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
                    const name = $(this).attr('name').replace(/questions\[\d+\]/,
                        `questions[${newRowNumber}]`);
                    $(this).attr('name', name);
                });

                // Update corresponding options row
                const $optionsRow = $(this).next('.options-row');
                if ($optionsRow.length) {
                    $optionsRow.data('row', newRowNumber);
                    $optionsRow.find('[name]').each(function() {
                        const name = $(this).attr('name').replace(/questions\[\d+\]/,
                            `questions[${newRowNumber}]`);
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
                    question_language: $('#question_language').val(),
                    service_type: $('#service_type').val(),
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
                            const isVisibleVal = $option.find('.custom-control-input').is(':checked') ? 1 : 0;
                            question.options.push({
                                name: $option.find('input[type="text"]').val(),
                                required: $option.find('.option-required').val(),
                                status: $option.find('.option-status_id').val(),
                                is_visible: isVisibleVal // 🌟 Appended right here into your object payload
                            });
                        });
                    }

                    formData.questions.push(question);
                });

                url = '/med-questions';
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
                            const isVisibleVal = $option.find('.custom-control-input').is(':checked') ? 1 : 0;
                            formData.options.push({
                                id: $option.data('option-id') ? parseInt($option.data('option-id')) : null,
                                name: $option.find('input[type="text"]').val(),
                                required: $option.find('.option-required').val(),
                                status: $option.find('.option-status_id').val(),
                                is_visible: isVisibleVal // 🌟 Appended right here into your object payload
                            });

                        });
                    }

                    // Determine endpoint and method
                    if (questionId && !isNaN(questionId)) {
                        url = `/med-questions/${questionId}`;
                        method = 'PUT';
                    } else {
                        url = '/med-questions';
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

                        // Skip disabled/readonly questions
                        if ($row.find('textarea').prop('readonly')) {
                            console.log(`Skipping readonly question at data-row=${questionIndex}`);
                            return;
                        }

                        // Log question for debugging
                        console.log(`Processing question at data-row=${questionIndex}`, question);

                        const $optionsRow = $row.next('.options-row');
                        if ($optionsRow.length) {
                            $optionsRow.find('.option-item:not(.deleted)').each(function(optIndex) {

                                const $option = $(this);
                                const isVisibleVal = $option.find('.custom-control-input').is(':checked') ? 1 : 0;
                                const name = $option.find('input[type="text"]').val() || '';
                                const optionRequired = $option.find('.option-required')
                                    .val(); // Submit as-is

                                // Log option for debugging
                                console.log(`Processing option ${optIndex} for question ${questionIndex}`, {
                                    name,
                                    optionRequired
                                });

                                // Ensure question.options is an array
                                if (!Array.isArray(question.options)) {
                                    console.error(
                                        `question.options is not an array for question ${questionIndex}`,
                                        question.options);
                                    question.options = [];
                                }

                                question.options.push({
                                    id: $option.data('option-id') ? parseInt($option.data(
                                        'option-id')) : null,
                                    name: name,
                                    required: optionRequired, // Keep user selection (including "")
                                    status: $option.find('.option-status_id').val() || '9',
                                    is_visible: isVisibleVal
                                });
                            });
                        } else {
                            console.log(`No options-row found for question at data-row=${questionIndex}`);
                        }

                        formData.questions.push(question);
                    });

                    console.log('Final formData:', JSON.stringify(formData, null, 2));

                    url = '/med-questionaire_update';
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
                beforeSend: function() {
                    // $('#create_question_btn').text('Saving ...');
                    $('#create_question_btn').prop("disabled", true);
                    $('#loadingOverlay').show();
                },
                complete: function() {
                    $('#loadingOverlay').fadeOut();
                    // $('#create_question_btn').text('Save');
                    $('#create_question_btn').prop("disabled", false);
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        // $('#create_question_btn').text('Save');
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

                        } else {
                            //  $('#create_question_btn').text('Save');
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
                        //   $('#create_question_btn').text('Save');
                        $('#create_question_btn').prop("disabled", false);
                        showValidationErrors(xhr.responseJSON.errors);
                        toastr.error('Please correct the errors in the form');
                    } else {
                        //   $('#create_question_btn').text('Save');
                        $('#create_question_btn').prop("disabled", false);
                        toastr.error(xhr.responseJSON?.message || 'An error occurred');
                    }
                }
            });

        }

        function update_ui() {
            $.ajax({
                url: '/med-questionaire-data/null/null',
                type: 'GET',
                success: function(html) {
                    $('#consent-container').html(html);
                },
                error: function() {
                    $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
                }
            });
            $.ajax({
                url: `/med-questionaire_show_single/${update_ui_edit}`,
                method: 'GET',
                success: function(response) {
                    if (!response || !response.concet || !response.question) {

                        // toastr.error('Invalid data received from server');

                        return;
                    }
                    // Set consent info (readonly)
                    $('#concent_title_right').text(response.concet.title || '').prop('readonly', true);
                    $('#concent_title_parent').text(response.concet.title || '').prop('readonly', true);
                    $('#concent_description_info').text(response.concet.description || '').prop('readonly',
                        true);
                    $('#concent_type_info').text(response.concet.service_type || '').prop('readonly', true);
                    $('#concent_language').text(med_quest_language[response.concet.language] || 'N/A').prop(
                        'readonly', true);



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
                        .removeClass(
                            'text-success text-danger text-warning text-secondary text-muted font-weight-bold')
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

        //   function showValidationErrors(errors) {
        //     // First, completely clear all existing error messages
        //     $('.error-text, .error-message-container, .error-message-global').remove();
        //     $('.error-text, .error-message-container, .error-message-option, .error-message-global').remove();
        //     $('.is-invalid').removeClass('is-invalid');
        //     // Track which fields we've already shown errors for
        //     const handledFields = new Set();

        //     $.each(errors, function(key, messages) {
        //         // Skip if we've already handled this field
        //         if (handledFields.has(key)) return;
        //         handledFields.add(key);

        //         // Humanize the error message (show just one message per field)
        //         const humanizedMessage = messages[0] // Take just the first message
        //             .replace(/questions\.\d+\./g, '')
        //             .replace(/options\.\d+\./g, '')
        //             .replace(/name/g, 'option text')
        //             .replace(/field is required/g, 'is required');

        //         // Handle question array errors
        //         if (key.startsWith('questions.')) {
        //             const parts = key.split('.');
        //             const index = parts[1];
        //             const field = parts[2];

        //             // Handle nested options errors
        //             if (parts.length > 3 && parts[2] === 'options') {
        //                 const optionIndex = parts[3];
        //                 const optionField = parts[4];

        //                 const $row = $(`.question-row`).eq(index);
        //                 if ($row.length) {
        //                     const $optionsRow = $row.next('.options-row');
        //                     if ($optionsRow.length) {
        //                         const $optionItem = $optionsRow.find(`.option-item`).eq(optionIndex);
        //                         if ($optionItem.length) {
        //                             const $error = $(`
    //                                 <div class="error-message-option">
    //                                     <div class="error-text">${humanizedMessage}</div>
    //                                 </div>
    //                             `);
        //                             $optionItem.after($error);
        //                         }
        //                     }
        //                 }
        //             }
        //             // Handle regular question fields
        //             else {
        //                 const $row = $(`.question-row`).eq(index);
        //                 if ($row.length) {
        //                     const $field = $row.find(`[name$="[${field}]"]`);
        //                     if ($field.length) {
        //                         const $errorContainer = $('<div>', {
        //                             class: 'error-message-container'
        //                         });

        //                         const $error = $('<div>', {
        //                             class: 'error-text',
        //                             text: humanizedMessage
        //                         });

        //                         if ($field.is('select')) {
        //                             $field.next('.select2-container').after($errorContainer.append($error));
        //                         } else {
        //                             $field.after($errorContainer.append($error));
        //                         }
        //                     }
        //                 }
        //             }
        //         }
        //         // Handle regular fields (title, description ,status)
        //         else {
        //             const $field = $(`[name="${key}"]`);
        //             if ($field.length) {
        //                 const $error = $('<div>', {
        //                     class: 'error-text',
        //                     text: humanizedMessage
        //                 });

        //                 if ($field.is('select')) {
        //                     $field.next('.select2-container').after($error);
        //                 } else {
        //                     $field.after($error);
        //                 }
        //             } else {
        //                 // Show global error only once
        //                 if (!$('.error-message-global').length) {
        //                     $('#formContainer').prepend(
        //                         $('<div>', {
        //                             class: 'error-message-global',
        //                             text: humanizedMessage
        //                         })
        //                     );
        //                 }
        //             }
        //         }
        //     });
        // }

        // function showValidationErrors(errors) {
        //     // Clear existing error messages
        //     $('.error-text, .error-message-container, .error-message-option, .error-message-global').remove();
        //     $('.is-invalid').removeClass('is-invalid');

        //     // Track handled fields
        //     const handledFields = new Set();

        //     // Get sorted rows to align with formData
        //     const $rows = $('.question-row').get().sort((a, b) => {
        //         return parseInt($(a).data('row')) - parseInt($(b).data('row'));
        //     });

        //     // Map data-row to formData index, accounting for readonly skips
        //     const rowToIndexMap = {};
        //     let formDataIndex = 0;
        //     $($rows).each(function(index) {
        //         const $row = $(this);
        //         if ($row.find('textarea').prop('readonly')) {
        //             return; // Skip readonly questions
        //         }
        //         rowToIndexMap[parseInt($row.data('row'))] = formDataIndex++;
        //     });

        //     $.each(errors, function(key, messages) {
        //         if (handledFields.has(key)) return;
        //         handledFields.add(key);

        //         // Humanize the error message
        //         const humanizedMessage = messages[0]
        //             .replace(/questions\.\d+\./g, '')
        //             .replace(/options\.\d+\./g, '')
        //             .replace(/name/g, 'option text')
        //             .replace(/field is required/g, 'is required');

        //         // Handle question array errors
        //         if (key.startsWith('questions.')) {
        //             const parts = key.split('.');
        //             const index = parseInt(parts[1]); // Error index (e.g., 0 for questions.0)
        //             const field = parts[2];

        //             // Find the question row by mapping error index to data-row
        //             const $row = $($rows).filter(function() {
        //                 if ($(this).find('textarea').prop('readonly')) return false;
        //                 const rowIndex = parseInt($(this).data('row'));
        //                 return rowToIndexMap[rowIndex] === index;
        //             });

        //             if ($row.length) {
        //                 // Handle nested options errors
        //                 if (parts.length > 3 && parts[2] === 'options') {
        //                     const optionIndex = parseInt(parts[3]);
        //                     const optionField = parts[4];
        //                     const $optionsRow = $row.next('.options-row');
        //                     if ($optionsRow.length) {
        //                         // Show options row to make errors visible
        //                         $optionsRow.show();
        //                         $row.find('.toggle-options i').removeClass('fa-chevron-down').addClass('fa-chevron-up');

        //                         const $optionItem = $optionsRow.find('.option-item').eq(optionIndex);
        //                         if ($optionItem.length) {
        //                             const $error = $(`
    //                                 <div class="error-message-option">
    //                                     <div class="error-text">${humanizedMessage}</div>
    //                                 </div>
    //                             `);
        //                             $optionItem.after($error);
        //                             $optionItem.find(`[name$="[${optionField}]"]`).addClass('is-invalid');
        //                         }
        //                     }
        //                 }
        //                 // Handle regular question fields
        //                 else {
        //                     const $field = $row.find(`[name$="[${field}]"]`);
        //                     if ($field.length) {
        //                         const $errorContainer = $('<div>', { class: 'error-message-container' });
        //                         const $error = $('<div>', { class: 'error-text', text: humanizedMessage });


        //                         if ($field.is('select')) {
        //                             $field.next('.select2-container').after($errorContainer.append($error));
        //                         } else {
        //                             $field.after($errorContainer.append($error));
        //                         }
        //                         $field.addClass('is-invalid');
        //                     }
        //                 }
        //             }
        //         }
        //         // Handle regular fields (title, description, status)
        //         else {
        //             const $field = $(`[name="${key}"]`);
        //             if ($field.length) {
        //                 const $error = $('<div>', { class: 'error-text', text: humanizedMessage });
        //                 if ($field.is('select')) {
        //                     $field.next('.select2-container').after($error);
        //                 } else {
        //                     $field.after($error);
        //                 }
        //                 $field.addClass('is-invalid');
        //             } else {
        //                 if (!$('.error-message-global').length) {
        //                     $('#formContainer').prepend(
        //                         $('<div>', { class: 'error-message-global', text: humanizedMessage })
        //                     );
        //                 }
        //             }
        //         }
        //     });
        // }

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
                                $row.find('.toggle-options i').removeClass('fa-chevron-down').addClass(
                                    'fa-chevron-up');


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
                                                console.warn(
                                                    'Select2 container not found, appending to option-item');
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
                                    console.log(
                                        `Error added for ${key} at option-item ${optionIndex} for question ${index}:`, {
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
                                const $errorContainer = $('<div>', {
                                    class: 'error-message-container'
                                });
                                const $error = $('<div>', {
                                    class: 'error-text text-danger',
                                    text: humanizedMessage
                                });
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
                        const $error = $('<div>', {
                            class: 'error-text text-danger',
                            text: humanizedMessage
                        });
                        if ($field.is('select')) {
                            $field.next('.select2-container').after($error);
                        } else {
                            $field.after($error);
                        }
                        $field.addClass('is-invalid');
                    } else {
                        if (!$('.error-message-global').length) {
                            $('#formContainer').prepend(
                                $('<div>', {
                                    class: 'error-message-global text-danger',
                                    text: humanizedMessage
                                })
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
        $('select').select2({
            width: '100%'
        }).on('change', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
            $(this).closest('.option-item').next('.error-message-option').remove();
        });

        // Add option to question
        //   function addOption() {

        //     const $questionRow = $(this).closest('.options-container').closest('tr').prev('.question-row');
        //     const $optionsList = $questionRow.next('.options-row').find('.options-list');
        //     const optionIndex = $optionsList.find('.option-item').length + 1;
        //     const questionIndex = $questionRow.index() / 2 + 1; // Each question has 2 rows

        //     const optionHtml = `
    //       <div class="option-item d-flex align-items-center  p-1 bg-white">
    //         <input type="text" name="questions[${questionIndex}][options][${optionIndex}][name]"
    //               class="form-control form-control-sm" placeholder="Option ${optionIndex}" >
    //         <select name="questions[${questionIndex}][options][${optionIndex}][required]"
    //                 class="form-select form-select-sm option-required">
    //           <option value="optional">Optional</option>
    //           <option value="required">Required</option>
    //         </select>
    //         <select name="questions[${questionIndex}][options][${optionIndex}][status]"
    //                 class="form-select form-select-sm option-status_id">
    //           <option value="9" class="option-status_id_option_active">Active</option>
    //           <option value="10" class="option-status_id_option_inactive">Inactive</option>
    //         </select>

    //         <button class="btn btn-sm btn-outline-danger remove-option btn-action" type="button">
    //           <i class="fas fa-times"></i>
    //         </button>
    //       </div>
    //     `;

        //     $optionsList.append(optionHtml);
        //     const scrollContainer = $('#questionsTable_div');
        //     scrollContainer.scrollTop(scrollContainer[0].scrollHeight);
        //   }

        // function addOption() {
        //     const $questionRow = $(this).closest('.options-container').closest('tr').prev('.question-row');
        //     const $optionsList = $questionRow.next('.options-row').find('.options-list');
        //     const optionIndex = $optionsList.find('.option-item').length; // Start at 0
        //     const questionIndex = parseInt($questionRow.data('row')); // Use data-row

        //     const optionHtml = `
    //       <div class="option-item mb-2 d-flex align-items-center" data-option-id="">
    //         <input type="text" class="form-control form-control-sm" name="questions[5][options][0][name]" placeholder="Option text">
    //         <select name="questions[5][options][0][required]" class="form-select form-select-sm ms-2 option-required">
    //           <option value="optional" selected>Optional</option>
    //           <option value="required">Required</option>
    //         </select>
    //         <select name="questions[5][options][0][status]" class="form-select form-select-sm ms-2 option-status_id">
    //           <option value="9" selected>Active</option>
    //           <option value="10">Inactive</option>
    //         </select>
    //         <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
    //           <i class="fas fa-trash"></i>
    //         </button>
    //       </div>
    //     `;

        //     $optionsList.append(optionHtml);
        //     const scrollContainer = $('#questionsTable_div');
        //     scrollContainer.scrollTop(scrollContainer[0].scrollHeight);

        //     // Reinitialize Select2 for new selects
        //     $('.option-required, .option-status_id').select2();
        // }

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
        <option value="none">None</option>
        <option value="optional">Optional</option>
        <option value="required">Required</option>
        </select>
        <select name="questions[${questionIndex}][options][${optionIndex}][status]" class="form-select form-select-sm ms-2 option-status_id">
        <option value="9" selected>Active</option>
        <option value="10">Inactive</option>
        </select>
        <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-option">
        <i class="fas fa-trash"></i>
        </button>
    </div>
    `;

            $optionsList.append(optionHtml);
            const scrollContainer = $('#questionsTable_div');
            scrollContainer.scrollTop(scrollContainer[0].scrollHeight);

            // Reinitialize Select2 for the new select
            const $newSelect = $optionsList.find('.option-required').last();
            if (!$newSelect.hasClass('select2-hidden-accessible')) {
                $newSelect.select2();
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
            } else {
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
        $('#add_consent_modal').on('hidden.bs.modal', function() {
            $('#consent_id').val('');
            $('#question_id').val('');
            $('#form_type').val('');

            // Optionally reset the submit button text too
            $('#create_question_btn').text('Save');
        });

        function addQuestion() {

            // $('#add_consent_modal_title').text('Create Med. Questionaire Form');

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


        function concent_info(id, raw_title, raw_status, raw_create_by, raw_created_at, raw_updated_at, raw_description,
            raw_service_type, language) {
            $.ajax({
                url: '/med-questionaire-data/null/null',
                type: 'GET',
                success: function(html) {
                    $('#consent-container').html(html);
                },
                error: function() {
                    $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
                }
            });
            $('#loadingOverlay').fadeIn();
            $('#concent_info').modal({
                backdrop: 'static',
                keyboard: false
            });
            // Clear previous state
            $('#concent_language').text('');
            //   --
            $('#concent_title_right').text('');
            $('#concent_title_parent').text('');
            $('#concent_description_info').text('');
            $('#concent_type_info').text('');
            $('#concent_create_by').text('');
            $('#concent_created_at').text('');
            $('#concent_updated_at').text('');
            $('#client_info_status').removeClass('text-success text-danger text-warning text-secondary font-weight-bold')
                .text('');

            // Set parent data
            $('#concent_title_right').text(raw_title || 'N/A');
            $('#concent_title_parent').text(raw_title || 'N/A');
            $('#concent_type_info').text(raw_service_type || 'N/A');
            $('#concent_language').text(language || 'N/A');
            $('#concent_description_info').text(raw_description || 'N/A');
            $('#concent_updated_by').text(raw_create_by || 'N/A');

            $('#concent_create_by').text(raw_create_by || 'N/A');
            $('#concent_create_by').text(raw_create_by || 'N/A');

            //   get_log_parent();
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
                //$('#concentDetailsTable tbody').off('click'); // Unbind click events
            }
            // Initialize DataTable
            const table = $('#concentDetailsTable').DataTable({
                ajax: {
                    url: `/med-questionaire_show_single/${id}`,
                    dataSrc: 'question',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocusOnConcentDetails('#concentDetailsTable');
                    },
                },
                columns: [{
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
                    }, // Row count
                    {
                        data: 'question'
                    },
                    {
                        data: 'required',
                        render: function(data, type, row) {
                            return data == 1 ? 'Yes' : 'No';
                        }
                    },
                    {
                        data: 'type'
                    },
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
                columnDefs: [{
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
                    setminilog(json.actions, '#mdq_minilog');
                }
            });
            // Inline editing for table rows
            $('#concet_id_edit').val(id);
            $('#concentDetailsTable tbody').on('click', '.toggle-info-btn', function() {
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
                        url: `/med-questionaire_question_option_info/${questionId}`,
                        method: 'GET',
                        success: function(response) {
                            const options = response.data;
                            if (!options || options.length === 0) {
                                row.child(
                                        '<div class="text-muted px-3 py-2">No options available</div>')
                                    .show();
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
                <th>Visibility</th>
                <th>Status</th>
                </tr>
                </thead>
                <tbody>
        `;

                            options.forEach((opt, index) => {
                                let status = opt.status || 'N/A';
                                let classNames = '';
                                if (status === 'Active') {
                                    classNames = 'text-success';
                                } else if (status === 'Inactive') {
                                    classNames = 'text-danger';
                                }
                                html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${opt.name || 'N/A'}</td>
                                    <td>${opt.required_text || 'No'}</td>
                                    <td>${opt.is_visible_text}</td>
                                    <td><span class="${classNames}" style="font-size: 13px;"><b>${status}</b></span></td>
                                </tr>
                                `;
                            });

                            html += '</tbody></table></div>';
                            // Replace loading with actual content
                            row.child(html).show();
                            $('#optionsTable thead th').css('text-transform', 'none');
                        },
                        error: function(xhr) {
                            row.child('<div class="text-danger px-3 py-2">Failed to load data</div>')
                                .show();
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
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
            $('#questionsTableBody').html(
                '<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>'
            );
            $.ajax({
                url: `/med-questionaire_question_option_edit_data/${questionId}`,
                method: 'GET',
                success: function(response) {
                    if (!response || !response.concet || !response.question) {
                        toastr.error('Invalid data received from server');
                        $('#add_consent_modal').modal('hide');
                        return;
                    }
                    const {
                        concet,
                        question,
                        options
                    } = response;
                    if (concet.service_type == {{ config('dn_constants.service_med_quest_type') }}) {
                        $('#select_service').prop('checked', true);
                        updateServiceTypeOptions_edit('service', concet.services_id, true);
                    }
                    if (concet.service_type == {{ config('dn_constants.category_med_quest_type') }}) {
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
                    $('#service_type').val(concet.service_type || '').prop('disabled', true).trigger('change');
                    $('#concent_title').val(concet.title || '').prop('disabled', true);
                    $('#concent_description').val(concet.description || '').prop('disabled', true);
                    $('#question_status').val(concet.status_id || '').prop('disabled', true).trigger('change');
                    $('#question_language').val(concet.language || '').prop('disabled', true).trigger('change');

                    $('#consent_id').val(concet.id || '');

                    // Create and populate single question row
                    const $tbody = $('#questionsTableBody');
                    $tbody.empty();
                    const $newRow = createQuestionRow(1);
                    $newRow.data('question-id', question.id);
                    // Set question values
                    if (question.status_id == 10) {
                        $newRow.find('.question-text').val(question.question || '').prop('readonly', true);
                        $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('disabled',
                            true);
                        $newRow.find('.answer-type').val(question.type || 'text').prop('disabled', true);
                        $newRow.find('.status-type').val(question.status_id || '9').prop('disabled', false);
                        $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('readonly',
                            true);
                        $newRow.find('.answer-type').val(question.type || 'text').prop('readonly', true);
                        $newRow.find('.status-type').val(question.status_id || '9').prop('readonly',
                            true); // Default to 'Active' if not set
                    } else {
                        $newRow.find('.question-text').val(question.question || '').prop('readonly', false);
                        $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('readonly',
                            false);
                        $newRow.find('.answer-type').val(question.type || 'text').prop('readonly', false);
                        $newRow.find('.status-type').val(question.status_id || '9').prop('disabled',
                            false); // Default to 'Active' if not set
                        $newRow.find('.required-select').val(question.required ? 'yes' : 'no').prop('readonly',
                            true);
                        $newRow.find('.answer-type').val(question.type || 'text').prop('readonly', true);
                        $newRow.find('.status-type').val(question.status_id || '9').prop('readonly',
                            true); // Default to 'Active' if not set
                    }
                    $newRow.find('.status-type').on('change', function() {
                        const newStatus = $(this).val();
                        const statusText = newStatus === '9' ? 'Active' : newStatus === '10' ?
                            'Inactive' : 'Unknown';
                        // Update all option status_id fields to match question status
                        const $optionsList = $newRow.next('.options-row').find('.options-list');
                        $optionsList.find('.option-status_id').val(newStatus).trigger('change');
                    });
                    // Handle options if question has them
                    if (question.type && ['radio', 'checkbox'].includes(question.type) && options && options.length > 0) {
                        const $optionsRow = $newRow.next('.options-row');
                        const $optionsList = $optionsRow.find('.options-list');
                        const rowNumber = $optionsRow.data('row') || 0; // Capture the parent question row identifier

                        $optionsList.empty();

                        options.forEach((opt, optIndex) => {
                            // Determine checked status dynamically based on incoming database property value
                            const isChecked = parseInt(opt.is_visible) === 1 ? 'checked' : '';

                            $optionsList.append(`
                                <div class="option-item mb-1 d-flex align-items-center animate__animated animate__fadeIn" data-option-id="${opt.id}">
                                    <div class="flex-grow-1">
                                        <input type="text" class="form-control form-control-sm"
                                            value="${opt.name || ''}"
                                            name="questions[${rowNumber}][options][${optIndex}][name]"
                                            placeholder="Option text">
                                    </div>

                                    <div class="ml-1">
                                        <select name="questions[${rowNumber}][options][${optIndex}][required]"
                                                class="form-control form-control-sm option-required w-auto"
                                                style="min-width: 100px; height: 31px;">
                                            <option value="none" ${opt.required === 'none' || opt.required === '2' ? 'selected' : ''}>NV</option>
                                            <option value="required" ${opt.required === 'required' || opt.required === '1' ? 'selected' : ''}>Required</option>
                                            <option value="optional" ${opt.required === 'optional' || opt.required === '0' ? 'selected' : ''}>Optional</option>
                                        </select>
                                    </div>

                                    <div class="custom-control custom-control-primary custom-checkbox">
                                            <input type="checkbox" name="questions[${rowNumber}][options][${optIndex}][is_visible]" class="custom-control-input" id="edit_visible_${rowNumber}_${optIndex}" ${isChecked}  />
                                            <label class="custom-control-label" for="edit_visible_${rowNumber}_${optIndex}">Visible</label>
                                    </div>

                                    <div class="ml-1">
                                        <select name="questions[${rowNumber}][options][${optIndex}][status]"
                                                class="form-control form-control-sm option-status_id w-auto"
                                                style="min-width: 100px; height: 31px;">
                                            <option value="9" ${opt.status_id == 9 ? 'selected' : ''}>Active</option>
                                            <option value="10" ${opt.status_id == 10 ? 'selected' : ''}>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="ml-1 flex-shrink-0">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-option">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            `);
                        });

                        // Sync structural counter so adding subsequent rows manually doesn't corrupt array indexes
                        $optionsList.data('next-index', options.length);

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
            const id = $(this).data('id') || $('#concet_id_edit')
                .val(); // Assume ID is set via data-id or hidden input
            if (!id) {
                toastr.error('No consent ID provided');
                return;
            }
            $('#add_consent_modal').addClass('right-slide');
            $('.error-text').remove();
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
        $(document).on('show.bs.modal', '.modal', function() {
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

        $(document).on('hidden.bs.modal', '.modal', function() {
            // Check if there are still other modals open
            if ($('.modal.show').length === 0) {
                $('body').removeClass('modal-open-lock');
            }
        });

        function editParent(consentId) {
            $('#questionsTable thead th').css('text-transform', 'none');
            update_ui_edit = consentId;
            // Show modal with loading state
            // restoreDefaultLayout();
            $('#add_consent_modal').modal('show');
            $('#questionsTableBody').html(
                '<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>'
            );
            $('.required-select, .status-type').select2({
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#formContainer')
            });

            $.ajax({
                url: `/med-questionaire_show_multipe/${consentId}`,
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
                    const {
                        concet,
                        questions = [],
                        options = []
                    } = response;
                    // Update UI elements
                    $('#add_consent_modal_title').text('Edit Med. Questionaire Form');
                    $('#create_question_btn').text('Update');
                    $('#addQuestionBtn').show();
                    // Set form type and IDs
                    $('#form_type').val('multiple');
                    $('#question_id').val('');
                    selectionType = concet.service_type;
                    if (concet.status_id == 9) {
                        // Set consent info (editable)
                        $('#concent_title').val(concet.title || '').prop('disabled', false);
                        if (concet.service_type == {{ config('dn_constants.service_med_quest_type') }}) {
                            $('#select_service').prop('checked', true);
                            updateServiceTypeOptions_edit('service', concet.services_id, false);
                        }
                        if (concet.service_type == {{ config('dn_constants.category_med_quest_type') }}) {
                            $('#select_category').prop('checked', true);
                            updateServiceTypeOptions_edit('category', concet.categories_id, false);
                        }
                        $('#concent_description').val(concet.description || '').prop('disabled', false);
                        $('#question_status').val(concet.status_id || '').prop('disabled', false).trigger(
                            'change');
                        $('#question_language').val(concet.language || '').prop('disabled', false).trigger(
                            'change');
                        $('#consent_id').val(concet.id || '');
                        // Group options by question ID with null checks
                        const optionsByQuestion = {};
                        if (Array.isArray(options)) {
                            const requiredMap = {
                                'required': 'required',
                                'none': 'none',
                                'optional': 'optional'
                            };
                            options.forEach(opt => {
                                if (!opt || !opt.concet_spa_questions_id) return;
                                if (!optionsByQuestion[opt.concet_spa_questions_id]) {
                                    optionsByQuestion[opt.concet_spa_questions_id] = [];
                                }
                                optionsByQuestion[opt.concet_spa_questions_id].push({
                                    id: opt.id || null,
                                    name: opt.name || '',
                                    required: requiredMap[opt.required] || 'optional', // default to optional if not found
                                    status_id: opt.status_id || '',
                                    'is_visible': opt.is_visible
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
                                if (q.status_id == 10) {
                                    $newRow.find('.question-text').val(q.question || '').prop(
                                        'readonly', true);
                                    $newRow.find('.required-select').val(q.required ? 'yes' : 'no')
                                        .prop('disabled', true);
                                    $newRow.find('.answer-type').val(q.type || 'text').prop('disabled',
                                        true);
                                    $newRow.find('.status-type').val(q.status_id || '9').prop(
                                        'disabled', true);
                                    $newRow.find('.required-select').val(q.required ? 'yes' : 'no')
                                        .prop('readonly', true);
                                    $newRow.find('.answer-type').val(q.type || 'text').prop('readonly',
                                        true);
                                    $newRow.find('.status-type').val(q.status_id || '9').prop(
                                        'readonly', true); // Default to 'Active' if not set
                                } else {
                                    $newRow.find('.question-text').val(q.question || '').prop(
                                        'readonly', false);
                                    $newRow.find('.required-select').val(q.required ? 'yes' : 'no')
                                        .prop('readonly', false);
                                    $newRow.find('.answer-type').val(q.type || 'text').prop('readonly',
                                        false);
                                    $newRow.find('.status-type').val(q.status_id || '9').prop(
                                        'readonly', false); // Default to 'Active' if not set
                                    $newRow.find('.required-select').val(q.required ? 'yes' : 'no')
                                        .prop('readonly', true);
                                    $newRow.find('.answer-type').val(q.type || 'text').prop('readonly',
                                        true);
                                    $newRow.find('.status-type').val(q.status_id || '9').prop(
                                        'readonly', true); // Default to 'Active' if not set

                                }
                                $newRow.find('.status-type').on('change', function() {
                                    const newStatus = $(this).val();
                                    const statusText = newStatus === '9' ? 'Active' :
                                        newStatus === '10' ? 'Inactive' : 'Unknown';
                                    // Update all option status_id fields to match question status
                                    const $optionsList = $newRow.next('.options-row').find(
                                        '.options-list');
                                    $optionsList.find('.option-status_id').val(newStatus)
                                        .trigger('change');
                                });

                                // Handle options if question has them
                                if (q.type && ['radio', 'checkbox'].includes(q.type)) {
                                    const $optionsRow = $newRow.next('.options-row');
                                    const $optionsList = $optionsRow.find('.options-list');
                                    $optionsList.empty();

                                    const questionOptions = optionsByQuestion[q.id] || [];
                                    questionOptions.forEach((opt, optIndex) => {
                                        const isChecked = parseInt(opt.is_visible) === 1 ? 'checked' : '';
                                        $optionsList.append(`
                                <div class="option-item mb-2 d-flex align-items-center" data-option-id="${opt.id || ''}">
                                    <input type="text" class="form-control form-control-sm"
                                            value="${opt.name || ''}"
                                            name="questions[${rowNumber}][options][${optIndex}][name]">
                                    <select name="questions[${rowNumber}][options][${optIndex}][required]"
                                            class="form-select form-select-sm ms-2 option-required">
                                        <option value="none" ${opt.required === 'none' ? 'selected' : ''}>NV</option>
                                        <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                        <option value="optional" ${opt.required === 'optional' ? 'selected' : ''}>Optional</option>
                                    </select>
                                    <div class="custom-control custom-control-primary custom-checkbox">
                                            <input type="checkbox" name="questions[${rowNumber}][options][${optIndex}][is_visible]" class="custom-control-input" id="edit_visible_${rowNumber}_${optIndex}" ${isChecked}  />
                                            <label class="custom-control-label" for="edit_visible_${rowNumber}_${optIndex}">Visible</label>
                                    </div>
                                    <select   name="questions[${rowNumber}][options][${optIndex}][status]"
                                            class="form-select form-select-sm ms-2 option-status_id">
                                        <option value="9" ${opt.status_id == 9 ? 'selected' : ''}>Active</option>
                                        <option value="10" ${opt.status_id == 10 ? 'selected' : ''}>Inactive</option>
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
                    if (concet.status_id == 10) {
                        if (concet.service_type == {{ config('dn_constants.service_med_quest_type') }}) {
                            $('#select_service').prop('checked', true);
                            updateServiceTypeOptions_edit('service', concet.services_id, true);
                        }
                        if (concet.service_type == {{ config('dn_constants.category_med_quest_type') }}) {
                            $('#select_category').prop('checked', true);
                            updateServiceTypeOptions_edit('category', concet.categories_id, true);
                        }
                        $('#concent_title').val(concet.title || '').prop('readonly', true);
                        $('#concent_description').val(concet.description || '').prop('readonly', true);
                        $('#question_status').val(concet.status_id || '').prop('disabled', false).trigger(
                            'change');
                        $('#question_language').val(concet.language || '').prop('disabled', true).trigger(
                            'change');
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
                                $newRow.find('.question-text').val(q.question || '').prop('readonly',
                                    true);
                                $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop(
                                    'disabled', true);
                                $newRow.find('.answer-type').val(q.type || 'text').prop('disabled',
                                    true);
                                $newRow.find('.status-type').val(q.status_id || '9').prop('disabled',
                                    true);
                                $newRow.find('.required-select').val(q.required ? 'yes' : 'no').prop(
                                    'readonly', true);
                                $newRow.find('.answer-type').val(q.type || 'text').prop('readonly',
                                    true);
                                $newRow.find('.status-type').val(10).prop('readonly',
                                    true); // Default to 'Active' if not set
                                // Handle options if question has them
                                if (q.type && ['radio', 'checkbox'].includes(q.type)) {
                                    const $optionsRow = $newRow.next('.options-row');
                                    const $optionsList = $optionsRow.find('.options-list');
                                    $optionsList.empty();
                                    const questionOptions = optionsByQuestion[q.id] || [];
                                    questionOptions.forEach((opt, optIndex) => {
                                        // alert(opt.status_id);
                                        $optionsList.append(`
                                <div class="option-item mb-2 d-flex align-items-center" data-option-id="${opt.id || ''}">
                                    <input type="text" class="form-control form-control-sm"
                                            value="${opt.name || ''}"
                                            name="questions[${rowNumber}][options][${optIndex}][name]" disabled>
                                    <select name="questions[${rowNumber}][options][${optIndex}][required]"
                                            class="form-select form-select-sm ms-2 option-required" disabled>
                                        <option value="none" ${opt.required === 'none' ? 'selected' : ''}>None</option>
                                        <option value="optional" ${opt.required === 'optional' ? 'selected' : ''}>Optional</option>
                                        <option value="required" ${opt.required === 'required' ? 'selected' : ''}>Required</option>
                                    </select>
                                    <select name="questions[${rowNumber}][options][${optIndex}][status]"
                                            class="form-select form-select-sm ms-2 option-status_id" disabled>
                                        <option value="9" ${opt.status_id === 9 ? 'selected' : ''}>Active</option>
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

        function normalizeTitle(text) {
            // Remove prefix like "T.1 " or "T.12 " if present
            return text.replace(/^T\.\d+\s*/, '').trim();
        }

        function preview_concent() {

            $('#concet_form_modal').removeClass('right-slide');
            $('#concet_form_modal').modal('show');

            $.ajax({
                url: '/med-questionaire-data/null/null',
                type: 'GET',
                success: function(html) {
                    $('#consent-container').html(html);
                },
                error: function() {
                    $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
                }
            });


        }

        $('#concet_form_modal').on('hidden.bs.modal', function() {

            title = '';

        });

        function preview_concent_info() {


            $('#concet_form_modal').addClass('right-slide');
            var title = $('#concent_title_parent').text();

            $('#concet_form_modal').modal('show');
            var client_id = $('#concet_id_edit').val();


        }
        var title = '';
        $('#concet_form_modal').on('show.bs.modal', function() {

            title = $('#concent_title_parent').text().trim();

            console.log('Title to match:', title);
            if (title === '') {
                console.log('Title is empty, showing all sections');

                $('.consent-multi-section').show();
                $('.consent-single-section').show();
                // $('.consent-multi-section, .consent-single-section').removeAttr("style");
                // .css('display', '');

            } else {
                $('.consent-multi-section, .consent-single-section').hide();
            }


            $('.consent-multi-section').each(function() {
                var sectionTitle = normalizeTitle($(this).find('.consent-title').text());
                console.log('Multi-section normalized title:', sectionTitle);
                if (sectionTitle === title) {
                    $(this).show();
                }
            });

            $('.consent-single-section').each(function() {
                var sectionTitle = normalizeTitle($(this).find('.consent-title').text());
                console.log('Single-section normalized title:', sectionTitle);
                if (sectionTitle === title) {
                    $(this).show();
                }
            });
        });

        function get_log_parent() {
            $.ajax({
                url: '/med-questionaire-parent-action',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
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
                error: function(xhr) {
                    console.error(xhr.responseText);
                    toastr.error('Failed to load actions');
                }
            });
        }

        function getStatusColor(status) {
            switch ((status ?? '').toLowerCase()) {
                case 'draft':
                    return 'timeline-point-warning';
                case 'waiting':
                    return 'timeline-point-primary';
                case 'edited':
                    return 'timeline-point-warning';
                case 'created':
                    return 'timeline-point-secondary';
                case 'approved':
                    return 'timeline-point-success';
                case 'rejected':
                    return 'timeline-point-danger';
                default:
                    return 'timeline-point-dark';
            }
        }
        // document.addEventListener('DOMContentLoaded', function() {
        //     document.addEventListener('change', function(e) {
        //         const input = e.target.closest('.option-trigger');
        //         if (!input) return;

        //         // Handle Radio Buttons
        //         if (input.type === 'radio') {
        //             const targetId = input.dataset.target;
        //             if (!targetId) return;

        //             // Hide all textareas in this radio group
        //             document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
        //                 const otherId = radio.dataset.target;
        //                 if (otherId) document.getElementById(otherId).style.display = 'none';
        //             });

        //             // Show current radio's textarea
        //             document.getElementById(targetId).style.display = 'block';
        //         }

        //         // Handle Checkboxes (only required ones)
        //         else if (input.type === 'checkbox' && input.hasAttribute('data-required')) {
        //             const targetId = input.dataset.target;
        //             if (!targetId) return;

        //             const textareaContainer = document.getElementById(targetId);
        //             if (!textareaContainer) return;

        //             textareaContainer.style.display = input.checked ? 'block' : 'none';
        //             textareaContainer.querySelector('textarea').toggleAttribute('required', input.checked);
        //         }
        //     });

        //     // Initialize pre-selected options
        //     document.querySelectorAll('input[type="radio"].option-trigger:checked').forEach(radio => {
        //         const targetId = radio.dataset.target;
        //         if (targetId) document.getElementById(targetId).style.display = 'block';
        //     });

        //     document.querySelectorAll('input[type="checkbox"].option-trigger[data-required]:checked').forEach(
        //         checkbox => {
        //             const targetId = checkbox.dataset.target;
        //             if (targetId) {
        //                 document.getElementById(targetId).style.display = 'block';
        //                 document.getElementById(targetId).querySelector('textarea').setAttribute('required',
        //                     'true');
        //             }
        //         });
        // });

        // --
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
                        icons = 'secondary timeline-point';
                        addedclass = 'text-secondary';
                        break;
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
                        addedclass = 'text-danger';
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
                    ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 ' +
                    addedclass + '">' + value.action +
                    '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                    '</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                    .time + '</span>' + reason + '</div></li>';
                reason = '';
            });
            $(targetPosition).append(list);
            setTimeout(function() {
                $(targetPosition).parent().scrollTop(0)
            }, 200);
        }

        // ------------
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
                else if (input.type === 'checkbox') {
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

            // document.querySelectorAll('input[type="checkbox"].option-trigger[data-required]:checked').forEach(
            //     checkbox => {
            //         const targetId = checkbox.dataset.target;
            //         if (targetId) {
            //             document.getElementById(targetId).style.display = 'block';
            //             document.getElementById(targetId).querySelector('textarea').setAttribute('required',
            //                 'true');
            //         }
            //     });
            document.querySelectorAll('input[type="checkbox"].option-trigger:checked').forEach(
                checkbox => {
                    const targetId = checkbox.dataset.target;
                    if (targetId) {
                        document.getElementById(targetId).style.display = 'block';
                        document.getElementById(targetId).querySelector('textarea').setAttribute('required',
                            'true');
                    }
                });
        });
    </script>
@endsection