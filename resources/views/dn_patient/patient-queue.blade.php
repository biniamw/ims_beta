<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental Clinic Queue Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Apply Inter font family */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa; /* Light grey background for preview */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Card specific styles */
        .queue-card {
            background-color: #ffffff;
            border-radius: 0.75rem; /* Bootstrap's rounded-3 equivalent for larger radius */
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); /* Bootstrap's shadow-lg equivalent */
            padding: 30px;
            max-width: 400px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid #dee2e6; /* Bootstrap's border-light equivalent */
        }

        .clinic-header {
            border-bottom: 2px solid #0d6efd; /* Bootstrap primary blue accent line */
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .clinic-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: #212529; /* Bootstrap dark text */
        }

        .card-title-main { /* Renamed to avoid conflict with Bootstrap's .card-title */
            font-size: 1.5rem;
            font-weight: 600;
            color: #0d6efd; /* Bootstrap primary blue */
            margin-bottom: 25px;
        }

        .queue-number-section {
            background-color: #e0f2fe; /* Light blue background for queue number */
            border-radius: 0.5rem; /* Bootstrap's rounded-2 equivalent */
            padding: 15px 10px;
            margin-bottom: 25px;
            border: 1px dashed #6ea8fe; /* Dashed border (using a lighter primary blue) */
        }

        .queue-label {
            font-size: 0.9rem;
            color: #0c4180; /* Darker blue for label */
            font-weight: 500;
            margin-bottom: 5px;
        }

        .queue-value {
            font-size: 3rem; /* Custom larger font size */
            font-weight: 800; /* Custom bolder font weight */
            color: #0d6efd; /* Bootstrap primary blue */
            line-height: 1;
        }

        .info-grid-container {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Two columns */
            gap: 15px; /* Spacing between items */
            margin-bottom: 25px;
            text-align: left; /* Align info to the left */
        }

        .info-item {
            background-color: #f8f9fa; /* Bootstrap's very light background */
            border-radius: 0.375rem; /* Bootstrap's rounded-1 equivalent */
            padding: 12px 15px;
            border: 1px solid #e9ecef; /* Bootstrap's border-light equivalent */
        }

        .info-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: #6c757d; /* Bootstrap grey for labels */
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: #212529; /* Bootstrap dark text for values */
            word-wrap: break-word; /* Ensure long names wrap */
        }

        .patient-details {
            margin-bottom: 25px;
            background-color: #e3f2fd; /* Light blue for patient details */
            border-radius: 0.5rem;
            padding: 15px;
            border: 1px solid #b7dcfb; /* Slightly darker light blue border */
        }

        .patient-details .info-value {
            font-size: 1.1rem;
            color: #0a58ca; /* Darker blue */
        }

        .footer-text {
            font-size: 0.8rem;
            color: #6c757d; /* Bootstrap secondary text for footer */
            margin-top: 20px;
        }

        .print-button-container {
            margin-top: 30px;
            text-align: center;
        }

        /* Custom button style to maintain previous look */
        .print-button {
            background-color: #198754; /* Bootstrap success green */
            color: white;
            padding: 12px 25px;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3);
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .print-button:hover {
            background-color: #157347; /* Darker green on hover */
            transform: translateY(-2px);
        }

        /* --- Print Specific Styles --- */
        @media print {
            body {
                background-color: #ffffff !important; /* White background for printing */
                margin: 0;
                padding: 0;
                display: block; /* Remove flex behavior for print */
                font-size: 10pt; /* Adjust base font size for print */
            }

            .queue-card {
                box-shadow: none !important; /* No shadow on print */
                border: 1px solid #000 !important; /* Subtle black border for definition */
                margin: 15mm auto !important; /* Center on page with margins */
                padding: 20px !important;
                max-width: 100% !important; /* Allow card to take full width of printable area */
                width: 150mm !important; /* Fixed width for better consistency on paper */
                border-radius: 0 !important; /* No rounded corners on print for sharper look */
            }

            .clinic-header, .card-title-main, .queue-number-section, .info-grid-container, .patient-details, .footer-text {
                margin-bottom: 15px !important; /* Reduce margins for print */
            }

            .clinic-name {
                font-size: 1.5rem !important; /* Slightly smaller clinic name */
            }

            .card-title-main {
                font-size: 1.2rem !important; /* Slightly smaller card title */
            }

            .queue-value {
                font-size: 2.5rem !important; /* Smaller queue number for print */
            }

            .info-label, .info-value, .footer-text {
                color: #000000 !important; /* Ensure black text for print */
            }

            .info-item {
                background-color: #ffffff !important; /* White background for print */
                border: 1px solid #ccc !important; /* Lighter border for print */
            }

            .print-button-container {
                display: none !important; /* Hide the print button when printing */
            }
        }
    </style>
</head>
<body>

    <div class="queue-card">
        <div class="clinic-header">
            <h1 class="clinic-name">Dr. Emebet Speciality Dental Clinic</h1>
            <p class="text-secondary mb-0">Your Smile, Our Priority</p>
        </div>

        <h2 class="card-title-main">Patient Queue Card</h2>

        <div class="patient-details info-item">
            <p id="patient-name" class="info-value">John Doe</p>
            <p id="patient-id" class="info-value">P-001234</p>
        </div>

        <div class="info-grid-container">
            <div class="info-item">
                <p class="info-label">Patients Before You</p>
                <p id="patients-before-you" class="info-value">3</p>
            </div>
            <div class="info-item">
                <p class="info-label">Check-in Time</p>
                <p id="check-in-time" class="info-value">2025-06-23 <br> 10:30 AM</p>
            </div>
        </div>

        <div class="queue-number-section">
            <p class="queue-label">Queue Number</p>
            <p id="queue-no" class="queue-value">001</p>
        </div>

    </div>

    <div class="print-button-container">
        <button id="print-card-btn" class="print-button">Print Queue Card</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdhrToRsj9k0qE+SjLEOQ" crossorigin="anonymous"></script>
    <script>
        // Function to populate the card with dynamic data
        function populateQueueCard(data) {
            document.getElementById('queue-no').textContent = data.queueNo;
            document.getElementById('patients-before-you').textContent = data.patientsBeforeYou;
            document.getElementById('check-in-time').textContent = data.checkInTime;
            // document.getElementById('card-date').textContent = data.date;
            document.getElementById('patient-id').textContent = data.patientId;
            document.getElementById('patient-name').textContent = data.patientName;
        }

        // --- Example Usage ---
        // This is where you would get your actual data from your backend
        // For demonstration, we'll use static data:
        var sampleQueueData = {
            queueNo: 'A007',
            patientsBeforeYou: 2,
            checkInTime: '10:45 AM',
            // Use current date for demonstration
            date: new Date().toLocaleDateString('en-US', { year: 'numeric', month: '2-digit', day: '2-digit' }),
            patientId: 'PID-98765',
            patientName: 'Jane Smith'
        };

        @if (!empty($queue))
            const data = {
                queueNo: "{{ $queue->queue_no }}",
                patientsBeforeYou: "{{ $queue->queue_no }}",
                checkInTime: "{{ $queue->check_in_time }}",
                // Use current date for demonstration
                patientId: "{{ $queue->appointment->patient ? $queue->appointment->patient->patient_id : 'N/A'}}",
                patientName: "{{ $queue->appointment->patient ? $queue->appointment->patient->first_name .' '. $queue->appointment->patient->middle_name : 'N/A'}}",
            };
            sampleQueueData = data;
        @endif

        // Populate the card on page load
        window.onload = function() {
            populateQueueCard(sampleQueueData);

            // Add event listener for the print button
            const printButton = document.getElementById('print-card-btn');
            if (printButton) {
                printButton.addEventListener('click', () => {
                    window.print(); // Triggers the browser's print dialog
                });
            }
        };
    </script>
</body>
</html>
