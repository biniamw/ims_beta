<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Consent Kiosk</title>
  <link rel="apple-touch-icon" href="{{ asset('app-assets/images/ico/apple-icon-120.png') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('app-assets/images/ico/favicon.ico') }}">

  <!-- Standalone shell: this page has no Laravel session (the Consent
  Kiosk tablet is paired by bearer token, not a login), so unlike every
  other view here it cannot extend the shared authenticated layout — that
  layout assumes an authenticated user everywhere for the nav/header. This
  mirrors resources/views/store/kiosk.blade.php's approach for the same
  reason. Only the CSS/JS this page's own markup below actually uses is
  loaded. -->
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/fonts.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap-extended.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/colors.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/components.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('customcss/sweetalert2.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/toaster/toastr.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('customcss/consent.css') }}?v={{ @filemtime(public_path('customcss/consent.css')) }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('customcss/client.css') }}?v={{ @filemtime(public_path('customcss/client.css')) }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('customcss/extended-style.css') }}">
</head>
<body id="page-block">
<div id="screen-saver">
  <img id="screen-saver-image" src="" alt="Screen Saver Image">
  <div id="screen-saver-message">Tap or click to view the form</div>
</div>
<!-- Content -->


<style>
    /* Required indicator styling */
        .required-indicator {
            color: #dc3545; /* Bootstrap danger color */
            margin-left: 3px;
        }

        /* Textarea containers */
        .option-description {
            display: none;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        /* Radio textareas - always visible when selected */
        input[type="radio"].option-trigger:checked ~ .option-description {
            display: block;
        }

        /* Checkbox textareas - only for required */
        input[type="checkbox"].option-trigger[data-required]:checked ~ .option-description {
            display: block;
        }

        /* Make required fields more noticeable */
        [data-required] + label {
            font-weight: 500;
        }
      /* Required indicator styling */
    .required-indicator {
        color: #dc3545; /* Bootstrap danger color */
        margin-left: 3px;
    }



    /* Make required fields more noticeable */
    [data-required] + label {
        font-weight: 500;
    }
   /* Your existing CSS for the loyalty-status-box, with new positioning */
   .loyalty-status-box {
        position: absolute; /* Now absolute relative to .profile-section */
        bottom: 0px; /* Positions the bottom of the box at the bottom of the image */
        right: -10px; /* Moves the box 10px outside the right edge of the image for overlap */

        /* Keep other styles as before */
        /* background-color will be set dynamically by JS */
        color: #333;
        padding: 8px 12px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        font-weight: bold;
        font-size: 0.9em;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        white-space: nowrap;
      }

      /* Adjust the image style if needed, though it mostly stays the same */
      #clientPicture {
          width: 150px;
          height: 150px;
          border-radius: 50%;
          object-fit: cover;
          display: block; /* Ensures it doesn't leave gaps under itself if using inline-block parent */
      }
  .dt-button.btn-info {
    width: 110px; /* or your preferred width */
  }

  #screenSaverImage {
    transition: opacity 0.5s ease-in-out; /* Smoothly transition opacity over 0.5 seconds */
  }
  #signature_div {
    display: none; /* Hidden by default */
  }

  #div_submit {
    display: none; /* Hidden by default */
  }
  #consent-container {
    display: none; /* Hidden by default */
  }
  .pulse-animation {
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }
  .submit-button-container {
    /* position: fixed; */
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    /* z-index: 1000; Ensure it stays above other content */
    text-align: center;
  }

  .btn-info {
    background-color: #17a2b8; /* Bootstrap info color */
    border-color: #17a2b8;
    padding: 10px 30px;
    font-size: 1.25rem; /* Larger button text */
  }

  .btn-info:hover {
    background-color: #138496; /* Darker shade on hover */
    border-color: #117a8b;
  }
  /* Screen Saver Styles */
  #screen-saver {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: #000;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    cursor: pointer;
  }

  #screen-saver-image {
    max-width: 100%;
    max-height: 80%;
    object-fit: contain;
    transition: opacity 1s ease-in-out;
  }

  #screen-saver-message {
    color: white;
    margin-top: 20px;
    font-size: 1.5rem;
    text-align: center;
    padding: 0 20px;
  }

  #content-container {
    display: none; /* Hidden by default */
  }

  /* Enhanced Base Styles */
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
    max-width: 1600px;
    margin: 1.5rem auto;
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
    font-size: 1.15rem;
    font-weight: 600;
    margin-bottom: 1.25rem;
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
  /*
    .consent-questions-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 1.75rem;
    } */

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
</style>

<style>
        body {
          font-family: Arial, sans-serif;
          padding: 20px;
        }


        #signatureCanvas {
          border: 2px solid #ccc;
          width: 100%;
          max-width: 600px;
          height: 300px;
          touch-action: none;
          background-color: #fff;
        }

        .controls {
          margin-top: 10px;
        }

        .controls button, .controls select {
          padding: 10px 15px;
          margin-right: 10px;
        }

        #signatureImage {
          margin-top: 20px;
          display: none;
        }
        /* Base styles for all devices */
      .consent-container {
        width: 100%;
        padding: 1rem;
        margin: 0 auto;
      }

      .consent-multi-section,
      .consent-single-section {
        margin-bottom: 2rem;
        padding: 1rem;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }

      .consent-header {
        margin-bottom: 1.5rem;
      }

      .consent-title {
        font-size: 1.5rem;
        color: #333;
        margin-bottom: 0.5rem;
      }

      .consent-description {
        color: #666;
        font-size: 1rem;
      }

      /* Question card styling */
      .consent-question-card {
        padding: 1.25rem;
        background: #f9f9f9;
        border-radius: 6px;
        margin-bottom: 1rem;
        border: 1px solid #eee;
      }

      .question-text {
        font-size: 1.1rem;
        margin-bottom: 1rem;
        color: #444;
      }

      /* Form controls */
      .form-control {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 0.5rem;
      }

      .text-response {
        min-height: 100px;
      }

      .options-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
      }

      .form-option-container {
        margin-bottom: 0.5rem;
      }

      .form-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }

      .required-indicator {
        color: #e74c3c;
      }

      /* Responsive grid for questions */
      .consent-questions-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      /* Small devices (landscape phones, 576px and up) */
      @media (min-width: 576px) {
        .consent-container {
          padding: 1.5rem;
        }

        .consent-questions-grid {
          gap: 1.25rem;
        }

        .question-text {
          font-size: 1.15rem;
        }
      }

      /* Medium devices (tablets, 768px and up) */
      @media (min-width: 768px) {
        .consent-container {
          max-width: 720px;
          padding: 2rem;
        }

        .consent-questions-grid {
          grid-template-columns: repeat(2, 1fr);
        }

        .consent-title {
          font-size: 1.75rem;
        }

        .consent-question-card {
          padding: 1.5rem;
          }
        }

        /* Large devices (desktops, 992px and up) */
        @media (min-width: 992px) {
          .consent-container {
            max-width: 960px;
          }

          .consent-questions-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
          }

          .consent-title {
            font-size: 2rem;
          }
        }

        /* Extra large devices (large desktops, 1200px and up) */
        @media (min-width: 1200px) {
          .consent-container {
            max-width: 1140px;
          }

          .consent-questions-grid {
            gap: 2rem;
          }
        }

        /* Special cases for very small devices */
        @media (max-width: 400px) {
          .consent-title {
            font-size: 1.3rem;
          }

          .question-text {
            font-size: 1rem;
          }

          .consent-question-card {
            padding: 1rem;
          }
        }

        /* Signature area responsiveness */
        #signatureCanvas {
          width: 100%;
          height: auto;
          max-height: 300px;
        }

        @media (max-width: 768px) {
          #signatureCanvas {
            max-height: 200px;
          }

          .controls {
            flex-direction: column;
            align-items: flex-start;
          }
        }
</style>



<form id="consent-form">
  <div id="consent-container" class="consent-container">

      <div class="client-header-container mb-2" style="display: flex; flex-direction: column; min-width: 300px; background: #fff; border-bottom: 1px solid #dee2e6;">
        <!-- Top Center Client Service Info -->
        <div style="text-align: center; padding: 12px; background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
          <span id="client_service" class="fw-semibold text-dark" style="font-size: 1.1em;">Client Service Information</span>
        </div>

        <!-- Main Content Row -->
        <div style="display: flex;">
          <!-- Left Section - Profile Picture and Basic Info -->
          <div style="width: 350px; padding: 12px; display: flex; gap: 12px; border-right: 1px solid #dee2e6;">
            <!-- Profile Picture Section -->
            <div class="profile-section" style="flex-shrink: 0; position: relative;">
              <img id="clientPicture"
                  class="img-thumbnail clickable-image_client_form"
                  src="image/spa_placeholder_photo.png"
                  alt="Profile Picture"
                  style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto;">

              <div id="client_loyalty"
                  class="loyalty-status-box"
                  style="position: absolute; bottom: 5px; left: 50%; transform: translateX(-50%); background-color: #f0f0f0; color: #8B4513; padding: 2px 8px; border-radius: 10px; font-size: 0.75em; white-space: nowrap; border: 1px solid #dcdcdc; font-weight: bold;">
                N/A
              </div>
            </div>

            <!-- Basic Client Info Section -->
            <div style="flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
              <div style="font-size: 0.9em; color: #555;">
                <p style="margin: 0 0 8px 0;"><strong style="display: inline-block; width: 80px;">Client ID:</strong> <span id="clientId">N/A</span></p>
                <p style="margin: 0 0 8px 0;"><strong style="display: inline-block; width: 80px;">Name:</strong> <span id="clientName">N/A</span></p>
                <p style="margin: 0 0 8px 0;"><strong style="display: inline-block; width: 80px;">Gender:</strong> <span id="clientGender">N/A</span></p>
                <p style="margin: 0 0 8px 0;"><strong style="display: inline-block; width: 80px;">Age:</strong> <span id="clientAge">N/A</span></p>
              </div>
            </div>
          </div>

          <!-- Middle Section - Personal Details -->
          <div style="flex: 1; padding: 12px; min-width: 250px; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; justify-content: center;">
            <div style="font-size: 0.9em; color: #555; text-align: center;">
              <h6 style="margin: 0 0 12px 0; color: #495057; font-size: 0.95em;">Personal Details</h6>
              <p style="margin: 0 0 8px 0;"><strong>DoB:</strong> <span id="clientDob">N/A</span></p>
              <p style="margin: 0 0 8px 0;"><strong>Blood Type:</strong> <span id="clientBloodType">N/A</span></p>
              <p style="margin: 0 0 8px 0;">
                <i class="fa fa-envelope" style="margin-right: 8px; color: #6c757d;"></i>
                <strong>Email:</strong> <span id="clientEmail">N/A</span>
              </p>
            </div>
          </div>

          <!-- Right Section - Contact Information -->
          <div style="flex: 1; padding: 12px; min-width: 250px; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; justify-content: center;">
            <div style="font-size: 0.9em; color: #555; text-align: center;">
              <h6 style="margin: 0 0 12px 0; color: #495057; font-size: 0.95em;">Contact Information</h6>
              <p style="margin: 0 0 8px 0;">
                <i class="fa fa-map-marker" style="margin-right: 8px; color: #6c757d;"></i>
                <strong>Full Address:</strong> <span id="clientAddress">Arada Sub-City, Addis Ababa, Ethiopia</span>
              </p>
              <p style="margin: 0 0 8px 0;">
                <i class="fa fa-map" style="margin-right: 8px; color: #6c757d;"></i>
                <strong>Street Address:</strong> <span id="clientStreetAddress">N/A</span>
              </p>
              <p style="margin: 0 0 8px 0;">
                <i class="fa fa-id-card" style="margin-right: 8px; color: #6c757d;"></i>
                <strong>Identification:</strong> <span id="clientIdentificationId">N/A</span>
              </p>
            </div>
          </div>

          <!-- Emergency Contact Section -->
          <div style="flex: 0.5; padding: 12px; min-width: 200px; display: flex; flex-direction: column; justify-content: center;">
            <div style="background-color: #fff8f8; border: 1px solid #ffdddd; padding: 12px; border-radius: 5px; text-align: center;">
              <h6 style="color: #dc3545; margin: 0 0 12px 0; font-size: 0.95em; display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-exclamation-triangle" style="margin-right: 8px;"></i>Emergency Contact
              </h6>
              <div style="font-size: 0.9em; color: #555;">
                <p style="margin: 0 0 8px 0; display: flex; align-items: center; justify-content: center;">
                  <i class="fa fa-user" style="margin-right: 8px; color: #6c757d;"></i>
                  <span id="emergencyName">N/A</span>
                </p>
                <p style="margin: 0 0 8px 0; display: flex; align-items: center; justify-content: center;">
                  <i class="fa fa-phone" style="margin-right: 8px; color: #6c757d;"></i>
                  <span id="emergencyPhone">N/A</span>
                </p>
                <p style="margin: 0 0 0px 0; display: flex; align-items: center; justify-content: center;">
                  <i class="fa fa-home" style="margin-right: 8px; color: #6c757d;"></i>
                  <span id="emergencyAddress">N/A</span>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

            @php $t = 1; @endphp
            @php $qu = 1; @endphp
@foreach ($concent as $spa)
    @php $questions = $spa['questions']; @endphp
    @php
        $normalizedServiceType_Multi = strtolower(str_replace(' ', '-', $spa['service_type']));
    @endphp
    @if(count($questions) > 1)
        <section id="consent-multi-{{ $loop->index }}" class="consent-multi-section {{$normalizedServiceType_Multi}}">
            <!-- ... existing header code ... -->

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
                                            <input type="radio" class="form-control option-trigger"
                                                name="details[{{ $spa['title'] }}][{{ $qIndex }}]"
                                                id="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                value="{{ $option['name'] }}"
                                                @if($option['required'] == 'required')
                                                    data-target="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                    data-required="true"
                                                @endif>
                                            <label for="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                {{ $option['name'] }}
                                                @if($option['required'] == 'required')
                                                <span class="required-indicator">*</span>
                                                @endif
                                            </label>
                                        </div>
                                        @if($option['required'] == 'required')
                                            <div class="option-description" id="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}" style="display: none;">
                                                <textarea class="form-control text-response"
                                                    name="details[{{ $spa['title'] }}][{{ $qIndex }}_desc][{{ $option['name'] }}]"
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
                                            <input type="radio" class="form-control option-trigger"
                                                name="details[{{ $spa['title'] }}][{{ $qIndex }}]"
                                                id="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                value="{{ $option['name'] }}"
                                                data-target="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                            <label for="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                {{ $option['name'] }}
                                            </label>
                                        </div>
                                        {{-- Always include textarea for radios --}}
                                        <div class="option-description" id="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}" style="display: none;">
                                            <textarea class="form-control text-response"
                                                name="details[{{ $spa['title'] }}][{{ $qIndex }}_desc][{{ $option['name'] }}]"
                                                placeholder="Description for {{ $option['name'] }}..."
                                                rows="3"></textarea>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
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
        @php
           $normalizedServiceType_single = strtolower(str_replace(' ', '-', $spa['service_type']));
        @endphp
        @if(count($questions) === 1)
            @php $q = $questions[0]; @endphp
            <article id="consent-single-{{ $loop->index }}" class="consent-single-section {{$normalizedServiceType_single}}">
                <h2 class="consent-title">
                    T.{{ $t++ }} {{ $spa['title'] }}
                    <small class="text-muted d-block">{{ $spa['service_type'] }}</small>
                </h2>

                <div class="question-content">
                    <h3 class="question-text">Q.{{ $qu++ }} {{ $q['question'] }}</h3>

                    @if ($q['type'] === 'checkbox')
                        <div class="options-group">
                            @foreach ($q['options'] as $i => $option)
                            <div class="form-option-container">
                                <div class="form-option">
                                    <input type="radio" class="form-control option-trigger"
                                        name="details[{{ $spa['title'] }}][0]"
                                        id="radio_{{ $spa['title'] }}_0_{{ $i }}"
                                        value="{{ $option['name'] }}"
                                        @if($option['required'] == 'required')
                                            data-target="textarea_{{ $spa['title'] }}_0_{{ $i }}"
                                            data-required="true"
                                        @endif>
                                    <label for="radio_{{ $spa['title'] }}_0_{{ $i }}">
                                        {{ $option['name'] }}
                                        @if($option['required'] == 'required')
                                        <span class="required-indicator">*</span>
                                        @endif
                                    </label>
                                </div>
                                @if($option['required'] == 'required')
                                    <div class="option-description" id="textarea_{{ $spa['title'] }}_0_{{ $i }}" style="display: none;">
                                        <textarea class="form-control text-response"
                                            name="details[{{ $spa['title'] }}][0_desc][{{ $option['name'] }}]"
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
                                    <input type="radio" class="form-control option-trigger"
                                        name="details[{{ $spa['title'] }}][0]"
                                        id="radio_{{ $spa['title'] }}_0_{{ $i }}"
                                        value="{{ $option['name'] }}"
                                        data-target="textarea_{{ $spa['title'] }}_0_{{ $i }}">
                                    <label for="radio_{{ $spa['title'] }}_0_{{ $i }}">
                                        {{ $option['name'] }}
                                    </label>
                                </div>
                                {{-- Always include textarea for radios --}}
                                <div class="option-description" id="textarea_{{ $spa['title'] }}_0_{{ $i }}" style="display: none;">
                                    <textarea class="form-control text-response"
                                        name="details[{{ $spa['title'] }}][0_desc][{{ $option['name'] }}]"
                                        placeholder="Description for {{ $option['name'] }}..."
                                        rows="3"></textarea>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </article>
        @endif
    @endforeach
</div>
            <div class="container my-5">
              <div class="p-4 rounded-4 shadow-lg bg-white border border-light">

                <!-- Section Title -->
                <h5 class="fw-bold text-primary mb-3">Terms & Conditions</h5>
                <p class="text-muted small mb-4">
                  Please review our terms and conditions before receiving any services.
                </p>

                <!-- Terms List -->
                <div class="p-3 bg-light rounded-3 border" style="max-height: 250px; overflow-y: auto;">
                  <ol class="small text-secondary mb-0 ps-3">
                    @foreach ($terms as $t)
                      <li class="mb-2">
                        {{ $t->name }}
                      </li>
                    @endforeach
                  </ol>
                </div>

                <!-- Consent Checkbox -->
                <div class="form-check mt-4">
                  <input class="form-check-input border-primary" type="checkbox" id="spaConsentCheck" name="spaConsentCheck">
                  <label class="form-check-label small text-dark" for="spaConsentCheck">
                    I have read and agree to the spa's terms and conditions.
                  </label>
                </div>

                <!-- Representative Option -->
                <div class="form-check mt-3">
                  <input class="form-check-input border-primary" type="checkbox" id="representativeCheck" name="representativeCheck">
                  <label class="form-check-label small text-dark" for="representativeCheck">
                    I am signing on behalf of someone else (representative)
                  </label>
                </div>

                <!-- Representative Name Field (Hidden by Default) -->
                <div id="representativeNameField" class="mt-3 d-none">
                  <label class="form-label small fw-bold" for="representativeName">
                    If you are a representative, please enter your full name:
                  </label>
                  <input type="text" class="form-control form-control-sm" id="representativeName" name="representativeName" placeholder="Full name of representative">
                </div>

              </div>
            </div>

              <script>
                document.getElementById('representativeCheck').addEventListener('change', function() {
                  document.getElementById('representativeNameField').classList.toggle('d-none', !this.checked);
                });
              </script>


  </div>



    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-2 d-flex flex-column align-items-center signature_div" >
      <div class="card"  id="signature_div">
        <div class="card-header bg-light d-flex justify-content-center">
          <h5 class="card-title mb-0 text-center"><b>Signature</b> </h5>
        </div>
        <canvas id="signatureCanvas" width="600" height="300" style="border-color: rgba(191, 191, 191, 0.361)"></canvas>
        <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-2 mb-3" style="border-color: rgba(191, 191, 191, 0.361)">
          <div class="row" style="display:none" >
            <label for="colorPicker" class="mr-2"><strong>Pen Color:</strong></label>
            <select id="colorPicker" class="form-control w-auto mr-3" >
              <option value="#000000">Black</option>
              <option value="#ff0000">Red</option>
              <option value="#007bff" selected>Blue</option>
              <option value="#28a745">Green</option>
            </select>
          </div>
          <button type="button" id="clearBtn" class="btn btn-outline-secondary btn-sm mr-2">🧹 Clear</button>
        </div>
      </div>
    </div>
    <input type="hidden" name="client_id_concent" id="client_id_concent" value="">
    <input type="hidden" name="client_mode" id="client_mode" value="">
    <input type="hidden" name="signature_data" id="signature_data" />

    <input type="hidden" name="service_id_service" id="service_id_service" value="">
    <input type="hidden" name="category_id_catagory" id="category_id_catagory" />
    <input type="hidden" name="concet_id_client" id="concet_id_client" />
    <input type="hidden" name="device_info" id="device_info" value="">
    <input type="hidden" name="clientservice" id="clientservice" value="">
    <div class="col-12 submit-button-container mt-2" id="div_submit">
      <button type="submit" class="btn btn-info btn-lg">Submit</button>
    </div>
  </div>
</form>

  <script src="{{ asset('app-assets/vendors/js/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
  <script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
  <script src="{{ asset('app-assets/vendors/js/extensions/toastr.min.js') }}"></script>
  <script src="{{ asset('customjs/sweetalert2.all.min.js') }}"></script>

<script>
  // Kiosk pairing: capture ?token=... from the first load (the URL an
  // admin's QR code / bookmark link encodes) into localStorage, then send
  // it as X-Kiosk-Token on every request below — mirrors
  // resources/views/store/kiosk.blade.php's captureToken() pattern.
  (function () {
    const params = new URLSearchParams(window.location.search);
    const urlToken = params.get('token');
    if (urlToken) {
      localStorage.setItem('consent_kiosk_token', urlToken);
      params.delete('token');
      const cleanUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
      window.history.replaceState({}, document.title, cleanUrl);
    }
  })();

  $.ajaxSetup({
    beforeSend: function (xhr) {
      const kioskToken = localStorage.getItem('consent_kiosk_token');
      if (kioskToken) {
        xhr.setRequestHeader('X-Kiosk-Token', kioskToken);
      }
    }
  });
</script>

<script>

  let checkConsentInterval;
  let clientCount = 0;
  let deviceId;
  let imageInterval;
  let availableClients = [];
  let tablet_register = null;

  // Modified checkConsent function
  async function checkConsent() {
    try {
      const response = await $.ajax({
        url: `/check-consent/${deviceId}`,
        type: 'GET',
        dataType: 'json'
      });

      tablet_register = response.device ;
      availableClients = response.data || [];
      clientCount = availableClients.length;

      if (clientCount > 0) {
        $('#screen-saver-message').html(`
          <div>${clientCount} concent(s) waiting</div>
          <div class="mt-2">Tap to select client</div>
        `).addClass('pulse-animation');
      } else {
        $('#screen-saver-message').text('Waiting for concent...').removeClass('pulse-animation');
      }
    } catch (err) {
      console.error(err);
      toastr.error('Failed to check consent.');
    }
  }



  function handleScreenTap() {
      $('#content-container').hide();

      if (tablet_register === 0) {
          // Clear image interval and hide screen saver
          clearInterval(imageInterval);
          $('#screen-saver').hide();

          // Show yes/no confirmation for registration
          Swal.fire({
              title: 'Device Not Registered',
              text: 'This device is not registered. Would you like to register it now?',
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Yes, Register',
              cancelButtonText: 'No',
              customClass: {
                  confirmButton: 'btn btn-info',
                  cancelButton: 'btn btn-danger'
              }
          }).then((result) => {
              // Handle dismiss reasons: backdrop, close button, and cancel button
              if (
                  result.dismiss === Swal.DismissReason.backdrop ||
                  result.dismiss === Swal.DismissReason.close ||
                  result.dismiss === Swal.DismissReason.cancel
              ) {
                  location.reload();
                  return;
              }

              if (result.isConfirmed) {
                  const deviceId = getDeviceId(); // Get device ID early to display it
                  // Prompt for device name
                  const browser_name  = getBrowserName();
                  Swal.fire({
                      title: 'Register Device',
                      html: `
                        <input id="swal-input-device-name" class="swal2-input" placeholder="Device Name" required>
                        <input type="password" id="swal-input-device-code" class="swal2-input" placeholder="pass code ">
                        <p style="margin-top: 10px; font-size: 14px;">Device ID: ${deviceId}</p>
                      `,
                      showCancelButton: true,
                      confirmButtonText: 'Register',
                      cancelButtonText: 'Cancel',
                      customClass: {
                          confirmButton: 'btn btn-info',
                          cancelButton: 'btn btn-danger'
                      },
                      preConfirm: () => {
                          const deviceName = document.getElementById('swal-input-device-name').value;
                          if (!deviceName) {
                              Swal.showValidationMessage('Device name is required');
                              return false;
                          }
                          return deviceName;
                      }
                  }).then((result) => {
                      // Handle dismiss reasons: backdrop, close button, and cancel button
                      if (
                          result.dismiss === Swal.DismissReason.backdrop ||
                          result.dismiss === Swal.DismissReason.close ||
                          result.dismiss === Swal.DismissReason.cancel
                      ) {
                          location.reload();
                          return;
                      }

                      if (result.isConfirmed) {
                          const deviceName = result.value;
                          // Call registration API
                          registerDevice(deviceId, deviceName,browser_name);
                      }
                  });
              } else {
                  // User chose not to register (redundant due to dismiss handler, but kept for clarity)
                  toastr.error('Device registration is required to proceed');
              }
          });
      } else if (tablet_register === 1) {

          if (clientCount === 1) {
              // showClientForm(availableClients[0]);
              showClientSelection();
          } else if (clientCount > 1) {

              showClientSelection();
          } else {
              toastr.warning('No clients available yet');
          }
      }
  }

  // Provided function to get or generate device ID
  function getDeviceId() {
      let id = localStorage.getItem('device_id');
      if (!id) {
          id = 'dev-' + Math.random().toString(36).substr(2, 9);
          localStorage.setItem('device_id', id);
      }
      return id;
  }

  // Function to handle device registration
  function registerDevice(deviceId, deviceName, browser) {
      $.ajax({
          url: '/register_device',
          method: 'POST',
          data: {
              deviceId: deviceId,
              deviceName: deviceName,
              browser: browser // ✅ fixed key
          },
          success: function(response) {
              Swal.fire({
                  title: 'Success!',
                  html: `Device <b>${deviceName}</b> has been registered.<br><small>ID: ${deviceId}</small>`,
                  icon: 'success',
                  confirmButtonText: 'OK',
                  customClass: {
                      confirmButton: 'btn btn-info'
                  }
              }).then(() => {
                  location.reload(); // ✅ always reload after confirmation
              });
          },
          error: function(xhr) {
              const status = xhr.status;
              const serverMessage = xhr.responseJSON?.message || 'An unknown error occurred.';

              let friendlyMessage = '';

              if (status === 409) {
                  friendlyMessage = 'This device is already registered.';
              } else if (status === 500) {
                  friendlyMessage = 'A server error occurred. Please try again.';
              } else if (status === 0) {
                  friendlyMessage = 'Cannot reach server. Please check your internet connection.';
              } else {
                  friendlyMessage = serverMessage;
              }

              Swal.fire({
                  title: 'Registration Failed',
                  text: friendlyMessage,
                  icon: 'error',
                  confirmButtonText: 'OK',
                  customClass: {
                      confirmButton: 'btn btn-info'
                  }
              }).then(() => {
                  location.reload(); // ✅ reload after dismiss
              });
          }
      });
  }

  document.querySelectorAll('input[name="capture_mode"]').forEach(radio => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('.mode-option').forEach(label => {
        label.classList.remove('selected');
      });
      radio.closest('.mode-option').classList.add('selected');
    });
  });
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  // Show SweetAlert2 for multiple clients
  function showClientSelection() {
    // const options = availableClients.map(client =>
    //   `<option value="${client.id}"  data-service="${client.service_type}"  data-service-id="${client.services_id}"    data-category-id="${client.categories_id}"  data-concet-id="${client.concet_id}">${client.full_name} (${client.service_type})</option>`
    // ).join('');
    // console.log(options);

    Swal.fire({
        title: '<strong style="font-size: 1.6rem; color: #333; font-family: \'Arial\', sans-serif;">Select Consent</strong>',
        html: `
          <style>
            .mode-option {
              display: flex;
              align-items: center;
              font-size: 16px;
              font-weight: 600;
              color: #333;
              gap: 8px;
              padding: 10px 20px;
              border-radius: 10px;
              border: 2px solid transparent;
              cursor: pointer;
              transition: all 0.3s ease-in-out;
            }
            .mode-option input[type="radio"] {
              transform: scale(1.4);
              accent-color: #007bff;
              cursor: pointer;
            }
            .mode-option.selected {
              background-color: #e6f0ff;
              border-color: #007bff;
              box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
            }
          </style>

          <div style="text-align: center; margin-bottom: 20px;">
            <img src="spa/logo.png" alt="Logo" style="max-height: 80px; width: auto; margin-bottom: 15px;">
          </div>

          <div id="modeSelector" style="background-color: #f8f9fa; padding: 15px; border-radius: 10px; border: 1px solid #dee2e6; margin-bottom: 15px;">
              <!-- Description -->
          <p style="text-align: center; font-weight: 500; margin-bottom: 10px;">
            Please select your preferred capture mode:
          </p>
            <div style="display: flex; justify-content: center; gap: 40px;">
              <label class="mode-option">
                <input type="radio" name="capture_mode" value="self"> Self
              </label>
              <label class="mode-option">
                <input type="radio" name="capture_mode" value="assisted"> Assisted
              </label>
            </div>
          </div>

          <select id="clientSelect" class="form-select" style="
            padding: 12px 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1rem;
            font-family: 'Arial', sans-serif;
            background-color: #fff;
            width: 100%;
            text-align: center;
            display: block;
            margin: 0 auto;
          ">
            <option value="" disabled selected style="text-align: center;">- Select Service Type -</option>
            ${availableClients.map(client =>
              `<option value="${client.id}" data-service="${client.service_type}"   data-service-id="${client.services_id}"   data-category-id="${client.categories_id}" data-concet-id="${client.concet_id}" " style="text-align: center;">(${client.service_type}) ${client.full_name}
                </option>`
            ).join('')}
          </select>
        `,

        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: 'Select',
        cancelButtonText: 'Cancel',
        focusConfirm: false,
        backdrop: 'rgba(0, 0, 0, 0.3)',
        background: '#fff',
        width: 'min(90%, 500px)',
        padding: '2rem',
        customClass: {
          popup: 'swal2-popup-custom',
          confirmButton: 'btn btn-info mr-3',
          cancelButton: 'btn btn-danger',
          closeButton: 'btn btn-danger',
        },
        buttonsStyling: false,

        didOpen: () => {
          const $select = $('#clientSelect');

          // Enhance with Select2
          $select.select2({
            dropdownParent: $('.swal2-container'),
            width: '100%',
            placeholder: "Select Type...",
            dropdownCss: { 'text-align': 'center' },
            templateResult: function (data) {
              if (!data.id) return $('<span style="display: block; text-align: center;">').text(data.text);
              return $('<span style="display: block; text-align: center;">').text(data.text);
            }
          });

          // Highlight selected radio visually
          $('input[name="capture_mode"]').on('change', function () {
            $('.mode-option').removeClass('selected');
            $(this).closest('.mode-option').addClass('selected');
          });
        },

        preConfirm: () => {
          const selectedClientId = $('#clientSelect').val();
          const selectedCaptureMode = $('input[name="capture_mode"]:checked').val();

          if (!selectedClientId) {
            Swal.showValidationMessage('Please select a client.');
            return false;
          }

          if (!selectedCaptureMode) {
            Swal.showValidationMessage('Please select a capture mode.');
            return false;
          }

          // Find selected client from JS object
          const selectedOption = $('#clientSelect').find(':selected');
          const serviceType = selectedOption.data('service');
          const service_id = selectedOption.data('service-id');
          const category_id = selectedOption.data('category-id');
          const concet_id = selectedOption.data('concet-id');

          $('#service_id_service').val(service_id);
          $('#category_id_catagory').val(category_id);
          $('#concet_id_client').val(concet_id);


          const client = availableClients.find(c => c.id == selectedClientId);

          // Call your function here
          showClientForm(serviceType, client, selectedCaptureMode);
        },

      }).then((result) => {
        // Optional: handle when user closes/cancels the modal
        if (
          result.dismiss === Swal.DismissReason.backdrop ||
          result.dismiss === Swal.DismissReason.close ||
          result.dismiss === Swal.DismissReason.cancel
        ) {
          location.reload();
        }
      });



  }




  // Show form for selected client
  function showClientForm(serviceType, client , mode) {

    console.log(serviceType,client,mode);
    clearInterval(imageInterval);

    $('#screen-saver').hide();

    $('#client_name').html(`Client: <span class="text-secondary">${client.full_name}</span>`);
    $('#client_service').html(`Concet Type: <span class="text-secondary">${serviceType}</span>`);

    clinet_info(client.id);
    $('#client_id_concent').val(client.id);
    $('#device_info').val(deviceId);
    $('#clientservice').val(serviceType);
    $('#client_mode').val(mode);

    // Normalize service type (match Blade logic)
    // const normalizedServiceType = serviceType
    //   .toLowerCase()
    //   .replace(/\s+/g, '-')      // spaces → dashes
    //   .replace(/[^a-z0-9-_]/g, ''); // remove all chars except a–z, 0–9, - and _


    // Hide all
    $('.consent-multi-section').hide();
    $('.consent-container').show();
    $('#signature_div').show();
    $('#div_submit').show();
    // alert(normalizedServiceType)
    // Show only matching service type
    const normalizedServiceType = serviceType
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, "-"); // only keep letters/numbers, replace others with '-'

      if (normalizedServiceType === "general") {
          $(".consent-multi-section").show();
      } else {
       // Show only the matching sections
        // Hide all first
       $(".consent-multi-section, .consent-single-section").hide();
       $(`.${normalizedServiceType}`).show();
       $(`.${normalizedServiceType}`).show();
      }

    // $('#content-container').show();


    $('input[name="selected_client_id"]').val(client.id);
    toastr.success(`Showing form for ${client.full_name}`);
  }


  function clinet_info(id){

    $.ajax({
    url: `/spa_client_show/${id}`, // Laravel route
    method: 'GET',
    dataType: 'json',
    success: function (response) {

      // spa_client_show() returns one client via ->first(), not a
      // DataTables-style array — response.data is already the object
      // itself (same as clients.blade.php's own use of this endpoint).
      const client = response.data;
      // const clientLoyaltyStatus = client.LoyalityStatus || 'N/A';
      // const tierData = loyaltyTiers[clientLoyaltyStatus] || loyaltyTiers['N/A'];
      // const $loyaltyBox = $('#client_loyalty');
      // const boxContent = `${tierData.emoji ? tierData.emoji + '&nbsp;' : ''}${clientLoyaltyStatus}`;

      // Apply the content and styling
      // $loyaltyBox.html(boxContent);
      // $loyaltyBox.css('background-color', tierData.color);
      // $loyaltyBox.attr('title', tierData.title);
      // Populate the modal with client data (from previous integration)

      // $('#clientPicture').attr('src', client.Picture || '/image/missing_image.png');
      // $('#clientPicture1').attr('src', client.Picture || '/image/missing_image.png');
      // $('#clientPicture2').attr('src', client.Picture || '/image/missing_image.png');

      const genderIcons = {
          'Male': 'avatar_male.png',
          'Female': 'avatar_female.jpeg',
      };

      const gender = client.Gender || 'Other';
      const fallbackImage = genderIcons[gender] || 'missing_image.png';

      // Use actual client picture or fallback based on gender
      const profileImage = client.Picture || `/image/${fallbackImage}`;

      $('#clientPicture').attr('src', profileImage);
      $('#clientPicture1').attr('src', profileImage);
      $('#clientPicture2').attr('src', profileImage);

      $('#clientName').text(client.full_name || `${client.first_name} ${client.last_name}`);
      $('#clientId').text(client.MemberId || 'N/A');
      $('#client_id_info').text(client.MemberId || 'N/A');
      const status = client.Status || 'N/A';
      $('#client_info_status').text(status);

      // Apply Bootstrap text color based on status
      if (status === 'Active') {
          $('#client_info_status').removeClass('text-danger').addClass('text-success');
      } else if (status === 'Inactive') {
          $('#client_info_status').removeClass('text-success').addClass('text-danger');
      } else {
          $('#client_info_status').removeClass('text-success text-danger'); // Optional: clear classes for 'N/A' or other statuses
      }


      $('#clientGender').text(client.Gender || 'N/A');
      $('#clientDob').text(client.DOB || 'N/A');
      $('#clientAge').text(client.age || 'N/A');
      $('#clientPhone').text(client.phone || client.Mobile || 'N/A');
      $('#clientOccupation').text(client.occupation || 'N/A');
      $('#clientNationality').text(client.Nationality || 'N/A');
      $('#clientEmail').text(client.Email || 'N/A');
      $('#clientAddress').text(`${client.city_name || ''}, ${client.subcity_name || ''}, Ethiopia`);
      $('#clientStreetAddress').text(client.street_address || 'N/A');
      $('#clientTin').text(client.TinNumber || 'N/A');
      $('#clientRegistrationDate').text(client.registration_date || 'N/A');
      $('#clientIdentificationId').text(client.MemberId || 'N/A');


      $('#emergencyName').text(client.EmergencyName || 'N/A');
      $('#emergencyPhone').text(client.EmergencyMobile || 'N/A');
      $('#emergencyAddress').text(client.EmergencyLocation || 'N/A');

      $('#clientMedicalInfo').text(client.Memo || 'N/A');

      $('#client_loyality').text(client.Memo || 'N/A');

      $('#clientMaritalStatus').text(client.MaritalStatus || 'N/A');
      $('#clientReligion').text(client.Religion || 'N/A');

      // Populate Recreation Services Data (New Integration for Image 2)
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
            if (!response.length) {
              container.append('<p style="color: #888; font-style: italic;">No modules found for this client.</p>');
              return; // Exit early since no data
            }
            response.forEach(item => {
              // Determine badge colors based on status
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

              // Build card HTML using a placeholder for the icon
              const card = `
              <div  class="m-1"style="background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 15px; width: 250px; position: relative;">
                  <!-- Status Badge -->
                  <span style="background-color: ${badgeBg}; color: ${badgeColor}; padding: 5px 10px; border-radius: 5px; font-size: 0.8em; position: absolute; top: 15px; left: 15px;">
                      ${item.StatusName}
                  </span>

                  <!-- Icon and Full Name -->
                  <div style="text-align: right; margin-bottom: 10px;" class="icon-container">
                      ${item.icon}

                  </div>

                  <!-- Module Name and Registration Date -->
                  <h5 style="margin-bottom: 5px;">${item.module_name}</h5>
                  <p style="font-size: 0.9em; color: #555; margin-bottom: 5px;"> <!-- Added margin-bottom to create space before the button -->
                      Service Active Date: <span>${item.registration_date || 'N/A'}</span>
                  </p>

                  <!-- Info Button -->
                  <button onclick="info_recreation_services();" class="btn btn-info btn-sm" style="background-color: #a29bfe; border-color: #a29bfe; color: white;">Info</button>
              </div>
              `;

              container.append(card);
            });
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
  }
  // Helper function to get device ID
  function getDeviceId() {
    let id = localStorage.getItem('device_id');
    if (!id) {
      id = 'dev-' + Math.random().toString(36).substr(2, 9);
      localStorage.setItem('device_id', id);
    }
    return id;
  }

  function getBrowserName()
  {
    const userAgent = navigator.userAgent;
    let browserName = 'Unknown';

    if (userAgent.includes("Chrome") && !userAgent.includes("Edg") && !userAgent.includes("OPR")) {
      browserName = "Chrome";
    } else if (userAgent.includes("Firefox")) {
      browserName = "Firefox";
    } else if (userAgent.includes("Safari") && !userAgent.includes("Chrome")) {
      browserName = "Safari";
    } else if (userAgent.includes("Edg")) {
      browserName = "Edge";
    } else if (userAgent.includes("OPR") || userAgent.includes("Opera")) {
      browserName = "Opera";
    } else if (userAgent.includes("Trident") || userAgent.includes("MSIE")) {
      browserName = "Internet Explorer";
    }

    return browserName;  // ✅ Return only the name, e.g., "Edge"
  }



  // Reset notified clients when form is submitted or screen saver reactivates
  function resetNotifiedClients() {
    notifiedClients = [];
    clientCount = 0;
  }
  // Show the consent form
  function showConsentForm() {
      clearInterval(imageInterval);
      clearInterval(checkConsentInterval);
      $('#screen-saver').hide();
      $('#content-container').show();
      // toastr.warning('You are about to view the form. Please fill it out carefully.');
  }

  // Screen Saver Functionality
  function initScreenSaver() {
    const images = [
          'spa/1.jpg',
          'spa/2.jpg',
          'spa/3.jpg',
          'spa/4.jpg',
          'spa/5.jpg',
          'spa/6.png',
        ];
      let currentImageIndex = 0;
      const screenSaverImage = $('#screen-saver-image');

      // Initialize first image
      screenSaverImage.attr('src', images[currentImageIndex]);
      screenSaverImage.css('opacity', 1);

      // Change image every 5 seconds
      // Change image every 5 seconds
      imageInterval = setInterval(() => {
          // Fade out the current image
          screenSaverImage.css('opacity', 0);

          setTimeout(() => {
              // Change the image source after the fade-out completes
              currentImageIndex = (currentImageIndex + 1) % images.length;
              screenSaverImage.attr('src', images[currentImageIndex]);
              // Fade in the new image
              screenSaverImage.css('opacity', 1);
          }, 500); // Match the CSS transition duration (0.5s = 500ms)
      }, 5000); // Change image every 5 seconds

      // Handle screen saver click
      $('#screen-saver').on('click touchend', function() {
        if(tablet_register === 0)
        {

          $('#screen-saver-message').text('Register The Device First Please...').removeClass('pulse-animation');


        }

        if(tablet_register === 1)
        {
          if (clientCount > 0) {
              showConsentForm();
          } else {
              toastr.error('No client found. Please register first.');
          }
          return false;
        }
      });
  }

  // Signature Canvas Functionality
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

  // Initialize everything when DOM is ready
  $(document).ready(function() {
      // Initialize Toastr
      toastr.options = {
          closeButton: true,
          progressBar: true,
          positionClass: 'toast-top-right',
          timeOut: 3000,
          extendedTimeOut: 1000
      };

      // Get device ID
      deviceId = getDeviceId();
      console.log('Device ID:', deviceId);

      // Initialize components
      initScreenSaver();
      initSignatureCanvas();
      $('#screen-saver').on('click touchend', handleScreenTap);
      // Start checking for consent
      checkConsent();
      checkConsentInterval = setInterval(checkConsent, 3000);
  });

  document.getElementById('consent-form').addEventListener('submit', function (e) {
    const canvas = document.getElementById('signatureCanvas');
    const dataUrl = canvas.toDataURL(); // Base64 image (PNG)
    document.getElementById('signature_data').value = dataUrl;
  });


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

    $('#consent-form').on('submit', function(e) {
      e.preventDefault();

      let isValid = true;
      const errorMessages = [];
      const $form = $(this);

      // Validate required fields
      $('input[type="checkbox"]:checked, input[type="radio"]:checked').each(function() {
          const $container = $(this).closest('.form-option-container');
          const $description = $container.find('.option-description');
          const $textarea = $description.find('textarea[required]');

          if ($textarea.length && !$textarea.val().trim()) {
              isValid = false;
              $textarea.addClass('error');
              const optionName = $container.find('label').text().trim();
              errorMessages.push(`Please describe your selection for "${optionName}"`);

              if (errorMessages.length === 1) {
                  $('html, body').animate({
                      scrollTop: $textarea.offset().top - 100
                  }, 500);
              }
          }
      });

      if (!isValid) {
          Swal.fire({
              icon: 'error',
              title: 'Validation Error',
              text: 'Please fix the following errors:\n\n' + errorMessages.join('\n'),
              confirmButtonText: 'OK'
          });
          return false;
      }

      // Show loading indicator
      const $submitBtn = $form.find('button[type="submit"]');
      $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

      // Serialize form data
      const formData = $form.serialize();
      console.log('Form Data:', formData); // Debug form data

      // AJAX POST request
      $.ajax({
          url: '/consent_store',
          type: 'POST',
          data: formData,
          dataType: 'json',
          success: function(response) {
              if (response.success) {
                  Swal.fire({
                      icon: 'success',
                      title: 'Success',
                      text: 'Saved successfully!',
                      confirmButtonText: 'OK'
                  }).then(() => {
                    location.reload();

                  });
              } else {
                  Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: response.message,
                      confirmButtonText: 'OK'
                  });
              }
          },
          error: function(xhr) {
              let errorMsg = 'An error occurred while saving. Please try again.';
              let errorCode = null;

              if (xhr.responseJSON) {
                  if (xhr.responseJSON.message) {
                      errorMsg = xhr.responseJSON.message;
                  }
                  if (typeof xhr.responseJSON.error !== 'undefined') {
                      errorCode = xhr.responseJSON.error;
                  }
              }

              if (errorCode === 0) {
                  Swal.fire({
                      icon: 'warning',
                      title: 'No Consent Found',
                      text: "Please fill the consent form, there isn't any consent found.",
                      confirmButtonText: 'OK'
                  });
              } else {
                  Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: errorMsg,
                      confirmButtonText: 'OK'
                  });
              }
          },
          complete: function() {
              $submitBtn.prop('disabled', false).text('Submit Consent');
          }
      });
  });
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
        else if (input.type === 'checkbox' && input.hasAttribute('data-required')) {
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

    document.querySelectorAll('input[type="checkbox"].option-trigger[data-required]:checked').forEach(checkbox => {
        const targetId = checkbox.dataset.target;
        if (targetId) {
            document.getElementById(targetId).style.display = 'block';
            document.getElementById(targetId).querySelector('textarea').setAttribute('required', 'true');
        }
    });
});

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
        else if (input.type === 'checkbox' && input.hasAttribute('data-required')) {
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

    document.querySelectorAll('input[type="checkbox"].option-trigger[data-required]:checked').forEach(checkbox => {
        const targetId = checkbox.dataset.target;
        if (targetId) {
            document.getElementById(targetId).style.display = 'block';
            document.getElementById(targetId).querySelector('textarea').setAttribute('required', 'true');
        }
    });
});

</script>
</body>
</html>
