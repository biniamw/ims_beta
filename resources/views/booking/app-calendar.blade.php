@extends('layout.app1')


@section('title', 'SPA Booking Calendar')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/fullcalendar/fullcalendar.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-calendar.css')}}" />
<style>
  /* Optional: style for visually disabled buttons */
  .fc-disabled {
    pointer-events: none !important;
    opacity: 0.5 !important;
    filter: grayscale(1);
  }

  .booking-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background-color: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
  }

  .booking-title {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .booking-title h2 {
    margin: 0;
    font-size: 1.5rem;
    color: #333;
  }

  .search-container {
    display: flex;
    align-items: center;
    background-color: white;
    border-radius: 4px;
    border: 1px solid #ddd;
    overflow: hidden;
  }

  .search-input {
    border: none;
    padding: 8px 12px;
    width: 200px;
    outline: none;
  }

  .search-button {
    background: none;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    color: #666;
  }

  .book-service-btn {
    background-color: #4a6baf;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background-color 0.2s;
  }

  .book-service-btn:hover {
    background-color: #3a5a9f;
  }

  .horizontal-list {
  display: flex;
  flex-wrap: nowrap;
  padding: 0;
  margin: 0;
  list-style: none;
  gap: 10px; /* replaces margin-right on li */
}





  </style>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/fullcalendar/fullcalendar.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
@endsection

@section('content')
<div class="card app-calendar-wrapper">
  <div class="row g-0">
    <!-- Calendar Sidebar -->
    {{-- Sidebar code can be uncommented if needed --}}
    <!-- /Calendar Sidebar -->

    <!-- Calendar & Modal -->
    <div class="col app-calendar-content">
      <div class="card shadow-none border-0">
        <div class="card-body pb-0">
          <!-- FullCalendar -->
          <div id="calendar"></div>
        </div>
      </div>
      <div class="app-overlay"></div>
      <!-- FullCalendar Offcanvas -->
      <div class="offcanvas offcanvas-end event-sidebar" tabindex="-1" id="addEventSidebar" aria-labelledby="addEventSidebarLabel">
        <div class="offcanvas-header my-1">
          <h5 class="offcanvas-title" id="addEventSidebarLabel">Add Booking</h5>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body pt-0">
          <form class="event-form pt-0" id="eventForm" onsubmit="return false">
            <div class="mb-3">
              <label class="form-label" for="eventTitle">Customer Name</label>
              <input type="text" class="form-control" id="eventTitle" name="eventTitle" placeholder="Customer Name" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventLabel">Booking Type</label>
              <select class="select2 select-event-label form-select" id="eventLabel" name="eventLabel">
                <option data-label="primary" value="Business" selected>Business</option>
                <option data-label="danger" value="Personal">Personal</option>
                <option data-label="warning" value="Family">Family</option>
                <option data-label="success" value="Holiday">Holiday</option>
                <option data-label="info" value="ETC">ETC</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventStartDate">Start Date</label>
              <input type="text" class="form-control" id="eventStartDate" name="eventStartDate" placeholder="Start Date" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventEndDate">End Date</label>
              <input type="text" class="form-control" id="eventEndDate" name="eventEndDate" placeholder="End Date" />
            </div>
            <div class="mb-3">
              <label class="switch">
                <input type="checkbox" class="switch-input allDay-switch" />
                <span class="switch-toggle-slider">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
                <span class="switch-label">All Day</span>
              </label>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventLocation">Location</label>
              <input type="text" class="form-control" id="eventLocation" name="eventLocation" placeholder="Room or Service" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventDescription">Notes</label>
              <textarea class="form-control" name="eventDescription" id="eventDescription"></textarea>
            </div>
            <div class="mb-3 d-flex justify-content-sm-between justify-content-start my-4">
              <div>
                <button type="submit" class="btn btn-primary btn-add-event me-sm-3 me-1">Add</button>
                <button type="reset" class="btn btn-label-secondary btn-cancel me-sm-0 me-1" data-bs-dismiss="offcanvas">Cancel</button>
              </div>
              <div><button class="btn btn-label-danger btn-delete-event d-none">Delete</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- /Calendar & Modal -->
  </div>
</div>
<!-- Booking Service Modal -->
<div class="modal fade" id="bookServiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Book Service</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Reserved Date Section -->
        <div class="mb-4">
          <h6 class="fw-bold">Reserved Date</h6>
          <p class="mb-0">2025-03-03</p>
          <hr>
        </div>

        <!-- Booking Type Section -->
        <div class="mb-4">
          <h6 class="fw-bold">Booking Type</h6>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="bookingType" id="walkIn" value="walk-in" checked>
            <label class="form-check-label" for="walkIn">Walk-in</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="bookingType" id="reservation" value="reservation">
            <label class="form-check-label" for="reservation">Reservation</label>
          </div>
          <hr>
        </div>

        <!-- Service Selection Table -->
        <div class="mb-4">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>CLIENT</th>
                  <th>CATEGORY</th>
                  <th>SERVICE</th>
                  <th>SELECTION MODE</th>
                  <th>THERAPIST</th>
                  <th>SERVICE TIME</th>
                  <th>ACTION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><input type="text" class="form-control form-control-sm" placeholder="Search"></td>
                  <td>
                    <select class="form-select form-select-sm">
                      <option>Select</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-select form-select-sm">
                      <option>Select</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-select form-select-sm">
                      <option>Select</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-select form-select-sm">
                      <option>Select</option>
                    </select>
                  </td>
                  <td>08:00am</td>
                  <td><button class="btn btn-sm btn-outline-danger">Remove</button></td>
                </tr>
              </tbody>
            </table>
          </div>

          <button class="btn btn-sm btn-primary mt-2">
            <i class="tf-icons ti ti-plus me-1"></i> Add Client
          </button>
          <hr>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="booking-header" id="booking-header" hidden>
<div class="col-xl-12 col-md-12 mb-4">
  <div class="nav-align-top mb-4">
    <!-- Top Action Bar -->
    <div class="d-flex justify-content-end mb-3">


          <!-- Booking Button -->
          <!-- Button to trigger modal -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookServiceModal">
          <i class="tf-icons ti ti-calendar-plus me-1"></i> Book Now
        </button>


    </div>

    <!-- Tab Navigation with Functional Search -->
    <div class="d-flex align-items-center mb-3 gap-2  mt-2">
      <!-- Tab Search -->
      <div class="position-relative flex-shrink-0 mb-3" style="width: 210px;">
        <input
          type="text"
          id="tabSearchInput"
          class="form-control ps-5"
          placeholder="Search tabs..."
          onkeyup="filterTabs()"
          style="padding-left: 2rem;"
        >
        <span class="position-absolute start-0 top-50 translate-middle-y ps-3">
          <i class="tf-icons ti ti-folders text-muted"></i>
        </span>
      </div>

      <!-- Scrollable Pills Container -->
      <div class="flex-grow-1" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <ul id="tabContainer" class="nav nav-pills mb-0 flex-nowrap" role="tablist" style="display: inline-flex; width: auto;">
          @foreach ($categories as $index => $item)
            <li class="nav-item tab-item" style="display: inline-block; flex: 0 0 auto;">
              <button
                type="button"
                class="nav-link d-flex align-items-center justify-content-center {{ $index === 0 ? 'active' : '' }}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-pills-justified-{{ $item['id'] }}"
                aria-controls="navs-pills-justified-{{ $item['id'] }}"
                aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                style="white-space: nowrap; height: 100%; padding: 0.5rem 1.25rem;"
              >
                {{-- <i class="tf-icons ti ti-{{ $item['icon'] ?? 'home' }} ti-xs me-1"></i> --}}
                <span class="tab-name">{{ $item['name'] }}</span>
                <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">{{ $item['count'] ?? '' }}</span>
              </button>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content">
      @foreach ($categories as $index => $item)
        <div
          class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
          id="navs-pills-justified-{{ $item['id'] }}"
          role="tabpanel"
        >
          <!-- Employee and Booking Search Container -->
          <div class="d-flex justify-content-between align-items-center mb-3" style="gap: 20px; flex-wrap: wrap;">

            <!-- Employee Search for this category -->
            <div class="position-relative" style="width: 300px;">
              <input
                type="text"
                class="form-control ps-5 employee-search"
                placeholder="Search {{ $item['name'] }} therapists..."
                data-category="{{ $item['id'] }}"
                style="padding-left: 2.5rem;"
              >
              <span class="position-absolute start-0 top-50 translate-middle-y ps-3">
                <i class="tf-icons ti ti-user-search text-muted"></i>
              </span>
            </div>

            <!-- Booking Search -->
            <div class="position-relative" style="width: 210px;">
              <input type="text" class="form-control ps-5" placeholder="Search bookings...">
              <span class="position-absolute start-0 top-50 translate-middle-y ps-3">
                <i class="tf-icons ti ti-search text-muted"></i>
              </span>
            </div>

          </div>


          <div class="border rounded p-3">
            <!-- Employee Time Slots Table -->
            <div class="schedule-container">
              <div class="schedule-scroll-wrapper">
                <table class="schedule-table" data-category="{{ $item['id'] }}">
                  <thead class="schedule-header">
                    <tr>
                      <th class="time-header">Time</th>
                      @foreach ($item['employees'] as $employee)
                      <th
                        class="employee-header"
                        data-employee-id="{{ $employee['id'] }}"
                        data-category="{{ $item['id'] }}"
                        data-employee-name="{{ $employee['name'] }}"
                        onclick="toggleEmployeeInfo(this)"
                      >
                        <div class="employee-header-content">
                          <div class="employee-name">
                            {{ $employee['name'] }}
                            <i class="dropdown-icon fas fa-chevron-down"></i>
                          </div>
                          <div class="employee-clock-in">
                            <small>{{ $employee['clock_in_time'] }}</small>
                          </div>
                        </div>

                        <!-- Employee Info Dropdown -->
                        <div class="employee-info-dropdown">
                          <div class="dropdown-content">
                            <h5>{{ $employee['name'] }}'s Work History</h5>
                            <div class="work-history">
                              <div class="history-item">
                                <span class="history-date">Today</span>
                                <span class="history-detail">8:00 AM - 5:00 PM</span>
                              </div>
                              <div class="history-item">
                                <span class="history-date">Yesterday</span>
                                <span class="history-detail">8:15 AM - 4:45 PM</span>
                              </div>
                              <div class="history-item">
                                <span class="history-date">May 20</span>
                                <span class="history-detail">Day Off</span>
                              </div>
                            </div>
                            <div class="employee-stats">
                              <div class="stat-item">
                                <span>This Week:</span>
                                <strong>32 hours</strong>
                              </div>
                              <div class="stat-item">
                                <span>Last Week:</span>
                                <strong>38 hours</strong>
                              </div>
                            </div>
                          </div>
                        </div>
                      </th>
                      @endforeach
                    </tr>
                  </thead>

                  <tbody class="schedule-body">
                    @php
                    $startTime = strtotime('08:00 AM');
                    $endTime = strtotime('08:00 AM +1 day');
                    $interval = 15 * 60;
                    @endphp

                    @for ($time = $startTime; $time <= $endTime; $time += $interval)
                      <tr>
                        <td class="time-slot-header">{{ date('h:i A', $time) }}</td>
                        @foreach ($item['employees'] as $employee)
                          @php
                            $isBooked = rand(0, 10) > 8;
                            $bookingClass = $isBooked ? 'booked' : 'available';
                            $bookingText = $isBooked ? 'Booked' : 'Available';
                          @endphp
                          <td
                            class="time-slot {{ $bookingClass }}"
                            data-time="{{ date('H:i', $time) }}"
                            data-employee-id="{{ $employee['id'] }}"
                            data-category="{{ $item['id'] }}"
                            data-employee-name="{{ $employee['name'] }}"
                          >
                            <span class="slot-content">{{ $bookingText }}</span>
                          </td>
                        @endforeach
                      </tr>
                    @endfor
                  </tbody>
                </table>
              </div>
            </div>

            <style>
              /* Existing CSS remains unchanged */
              .schedule-container {
                width: 100%;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                overflow: hidden;
              }

              .schedule-scroll-wrapper {
                width: 100%;
                overflow-x: auto;
                overflow-y: auto;
                max-height: 600px;
              }

              .schedule-table {
                min-width: max-content;
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
              }

              .schedule-header {
                position: sticky;
                top: 0;
                z-index: 2;
                background-color: #f8f9fa;
              }

              .schedule-header th {
                padding: 12px 8px;
                font-weight: 600;
                color: #495057;
                border-bottom: 2px solid #dee2e6;
                text-align: center;
                vertical-align: middle;
              }

              .time-header {
                position: sticky;
                left: 0;
                z-index: 3;
                min-width: 100px;
                background-color: #f8f9fa !important;
              }

              .employee-header {
                position: relative;
                min-width: 140px;
                cursor: pointer;
                transition: background-color 0.2s;
              }

              .employee-header:hover {
                background-color: #f0f0f0 !important;
              }

              .employee-header-content {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
              }

              .employee-name {
                font-weight: 600;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 120px;
                display: flex;
                align-items: center;
              }

              .dropdown-icon {
                margin-left: 5px;
                font-size: 0.8em;
                transition: transform 0.2s;
              }

              .employee-clock-in small {
                color: #6c757d;
                font-size: 0.8em;
              }

              .schedule-body td {
                padding: 10px 8px;
                text-align: center;
                vertical-align: middle;
                border: 1px solid #e9ecef;
                transition: all 0.2s ease;
              }

              .time-slot-header {
                position: sticky;
                left: 0;
                z-index: 1;
                background-color: white !important;
                font-weight: 600;
                color: #495057;
                text-align: right;
                padding-right: 15px !important;
              }

              .time-slot {
                cursor: pointer;
                position: relative;
              }

              .slot-content {
                display: inline-block;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 0.85em;
                font-weight: 500;
              }

              .available .slot-content {
                background-color: #e8f5e9;
                color: #2e7d32;
              }

              .booked .slot-content {
                background-color: #ffebee;
                color: #c62828;
              }

              .schedule-table tbody tr:hover {
                background-color: rgba(0, 0, 0, 0.015);
              }

              .time-slot:hover {
                transform: scale(1.02);
                box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1);
                z-index: 1;
              }

              .employee-info-dropdown {
                position: absolute;
                top: 100%;
                left: 0;
                width: 280px;
                background: white;
                border: 1px solid #ddd;
                border-radius: 4px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10;
                display: none;
                max-height: 300px;
                overflow-y: auto;
              }

              .employee-header.active .employee-info-dropdown {
                display: block;
              }

              .employee-header.active .dropdown-icon {
                transform: rotate(180deg);
              }

              .dropdown-content {
                padding: 12px;
              }

              .dropdown-content h5 {
                margin: 0 0 10px 0;
                color: #333;
                font-size: 1em;
                border-bottom: 1px solid #eee;
                padding-bottom: 8px;
              }

              .work-history {
                margin-bottom: 10px;
              }

              .history-item {
                display: flex;
                justify-content: space-between;
                padding: 6px 0;
                border-bottom: 1px solid #f5f5f5;
                font-size: 0.85em;
              }

              .history-date {
                font-weight: 600;
                color: #555;
              }

              .history-detail {
                color: #777;
              }

              .employee-stats {
                background: #f9f9f9;
                padding: 8px;
                border-radius: 4px;
                margin-top: 10px;
              }

              .stat-item {
                display: flex;
                justify-content: space-between;
                font-size: 0.85em;
                margin: 5px 0;
              }

              .stat-item span {
                color: #666;
              }

              .stat-item strong {
                color: #333;
              }

              .schedule-scroll-wrapper::-webkit-scrollbar {
                width: 8px;
                height: 8px;
              }

              .schedule-scroll-wrapper::-webkit-scrollbar-track {
                background: #f1f1f1;
              }

              .schedule-scroll-wrapper::-webkit-scrollbar-thumb {
                background: #c1c1c1;
                border-radius: 4px;
              }

              .schedule-scroll-wrapper::-webkit-scrollbar-thumb:hover {
                background: #a8a8a8;
              }
            </style>

            <script>
              // Store original column order for each table
              const originalOrders = {};

              // Initialize original order for each table on page load
              document.querySelectorAll('.schedule-table').forEach(table => {
                const categoryId = table.getAttribute('data-category');
                const headerRow = table.querySelector('thead tr');
                const employeeHeaders = Array.from(headerRow.querySelectorAll('.employee-header'));
                originalOrders[categoryId] = employeeHeaders.map(header => ({
                  id: header.getAttribute('data-employee-id'),
                  name: header.getAttribute('data-employee-name'),
                  element: header
                }));
              });

              function toggleEmployeeInfo(header) {
                // Close all other dropdowns first
                document.querySelectorAll('.employee-header').forEach(el => {
                  if (el !== header) {
                    el.classList.remove('active');
                  }
                });

                // Toggle current dropdown
                header.classList.toggle('active');
              }

              // Close dropdown when clicking elsewhere
              document.addEventListener('click', function(event) {
                if (!event.target.closest('.employee-header')) {
                  document.querySelectorAll('.employee-header').forEach(el => {
                    el.classList.remove('active');
                  });
                }
              });

              // Employee search functionality
              document.addEventListener('input', function(e) {
                if (e.target.classList.contains('employee-search')) {
                  const searchInput = e.target;
                  const categoryId = searchInput.getAttribute('data-category');
                  const searchTerm = searchInput.value.trim().toLowerCase();
                  const table = document.querySelector(`table.schedule-table[data-category="${categoryId}"]`);
                  const headerRow = table.querySelector('thead tr');
                  const bodyRows = table.querySelectorAll('tbody tr');
                  const timeHeader = headerRow.querySelector('.time-header');
                  const employeeHeaders = Array.from(headerRow.querySelectorAll('.employee-header'));

                  // Reset to original order if search is empty
                  if (!searchTerm) {
                    // Rebuild header row
                    headerRow.innerHTML = '';
                    headerRow.appendChild(timeHeader);
                    originalOrders[categoryId].forEach(order => {
                      headerRow.appendChild(order.element);
                    });

                    // Rebuild body rows
                    bodyRows.forEach(row => {
                      const timeCell = row.querySelector('.time-slot-header');
                      const cells = Array.from(row.querySelectorAll('.time-slot'));
                      row.innerHTML = '';
                      row.appendChild(timeCell);
                      originalOrders[categoryId].forEach(order => {
                        const matchingCell = cells.find(cell =>
                          cell.getAttribute('data-employee-id') === order.id
                        );
                        if (matchingCell) {
                          row.appendChild(matchingCell);
                        }
                      });
                    });
                    return;
                  }

                  // Find matching employee
                  const matchingHeader = employeeHeaders.find(header =>
                    header.getAttribute('data-employee-name').toLowerCase().includes(searchTerm)
                  );

                  if (matchingHeader) {
                    // Rebuild header row with matching employee first
                    headerRow.innerHTML = '';
                    headerRow.appendChild(timeHeader);
                    headerRow.appendChild(matchingHeader);
                    employeeHeaders.forEach(header => {
                      if (header !== matchingHeader) {
                        headerRow.appendChild(header);
                      }
                    });

                    // Rebuild body rows to match header order
                    bodyRows.forEach(row => {
                      const timeCell = row.querySelector('.time-slot-header');
                      const cells = Array.from(row.querySelectorAll('.time-slot'));
                      const matchingCell = cells.find(cell =>
                        cell.getAttribute('data-employee-name').toLowerCase().includes(searchTerm)
                      );

                      if (matchingCell) {
                        row.innerHTML = '';
                        row.appendChild(timeCell);
                        row.appendChild(matchingCell);
                        cells.forEach(cell => {
                          if (cell !== matchingCell) {
                            row.appendChild(cell);
                          }
                        });
                      }
                    });
                  }
                }
              });

              // Close dropdown when clicking elsewhere
              document.addEventListener('click', function(event) {
                if (!event.target.closest('.employee-header')) {
                  document.querySelectorAll('.employee-header').forEach(el => {
                    el.classList.remove('active');
                  });
                }
              });
            </script>

            <!-- Include Font Awesome for the chevron icon -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>


</div>

@endsection

@section('page-script')
  <script type="text/javascript">
    $(document).ready(function() {
      empty_timeGridDay_tab();


    });

    function empty_timeGridDay_tab() {
      // Empty elements individually
        $('.fc-view-harness').each(function() {
          $(this).empty();
        });

        $('.fc-view-harness-active').each(function() {
          $(this).empty();
        });

    }



    function empty_listMonth_tab() {
      // Empty elements individually
        $('.fc-listMonth-view').each(function() {
          $(this).empty();
        });
    }

    'use strict';

    // Set direction for calendar
    let direction = typeof isRtl !== 'undefined' && isRtl ? 'rtl' : 'ltr';

    // Color mapping for booking types
    const calendarsColor = {
      Business: 'primary',
      Holiday: 'success',
      Personal: 'danger',
      Family: 'warning',
      ETC: 'info'
    };

    document.addEventListener('DOMContentLoaded', function () {
      // =========================
      // SIDEBAR LOGIC
      // =========================

      // DOM Elements for sidebar
      const addEventSidebar = document.getElementById('addEventSidebar'),
        calendarEl = document.getElementById('calendar'),
        offcanvasTitle = document.querySelector('.offcanvas-title'),
        btnToggleSidebar = document.querySelector('.btn-toggle-sidebar'),
        btnSubmit = document.querySelector('button[type="submit"]'),
        btnDeleteEvent = document.querySelector('.btn-delete-event'),
        btnCancel = document.querySelector('.btn-cancel'),
        eventTitle = document.querySelector('#eventTitle'),
        eventStartDate = document.querySelector('#eventStartDate'),
        eventEndDate = document.querySelector('#eventEndDate'),
        eventLabel = $('#eventLabel'),
        eventLocation = document.querySelector('#eventLocation'),
        eventDescription = document.querySelector('#eventDescription'),
        allDaySwitch = document.querySelector('.allDay-switch'),
        selectAll = document.querySelector('.select-all'),
        filterInput = [].slice.call(document.querySelectorAll('.input-filter')),
        inlineCalendar = document.querySelector('.inline-calendar');

      let eventToUpdate,
        currentEvents = typeof events !== 'undefined' ? events : [],
        isFormValid = false,
        inlineCalInstance;

      // Initialize Select2 for booking type
      if (eventLabel.length) {
        function renderBadges(option) {
          if (!option.id) return option.text;
          return "<span class='badge badge-dot bg-" + $(option.element).data('label') + " me-2'></span>" + option.text;
        }
        eventLabel.wrap('<div class="position-relative"></div>').select2({
          placeholder: 'Select value',
          dropdownParent: eventLabel.parent(),
          templateResult: renderBadges,
          templateSelection: renderBadges,
          minimumResultsForSearch: -1,
          escapeMarkup: function (es) { return es; }
        });
      }

      // Initialize Flatpickr for start and end date
      let start, end;
      if (eventStartDate) {
        start = eventStartDate.flatpickr({
          enableTime: true,
          altFormat: 'Y-m-dTH:i:S'
        });
      }
      if (eventEndDate) {
        end = eventEndDate.flatpickr({
          enableTime: true,
          altFormat: 'Y-m-dTH:i:S'
        });
      }

      // Inline calendar in sidebar
      if (inlineCalendar) {
        inlineCalInstance = inlineCalendar.flatpickr({
          monthSelectorType: 'static',
          inline: true,
          onChange: function (date) {
            calendar.changeView(calendar.view.type, moment(date[0]).format('YYYY-MM-DD'));
          }
        });
      }

      // Utility: Reset form fields
      function resetValues() {
        eventEndDate.value = '';
        eventStartDate.value = '';
        eventTitle.value = '';
        eventLocation.value = '';
        allDaySwitch.checked = false;
        eventDescription.value = '';
        eventLabel.val('Business').trigger('change');
      }

      // Form validation
      const eventForm = document.getElementById('eventForm');
      FormValidation.formValidation(eventForm, {
        fields: {
          eventTitle: { validators: { notEmpty: { message: 'Please enter customer name' } } },
          eventStartDate: { validators: { notEmpty: { message: 'Please enter start date' } } },
          eventEndDate: { validators: { notEmpty: { message: 'Please enter end date' } } }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            eleValidClass: '',
            rowSelector: () => '.mb-3'
          }),
          submitButton: new FormValidation.plugins.SubmitButton(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        }
      })
      .on('core.form.valid', () => { isFormValid = true; })
      .on('core.form.invalid', () => { isFormValid = false; });

      // Add or Update Booking
      btnSubmit.addEventListener('click', function () {
        if (!isFormValid) return;
        if (btnSubmit.classList.contains('btn-add-event')) {
          // Add new booking
          let newEvent = {
            id: calendar.getEvents().length + 1,
            title: eventTitle.value,
            start: eventStartDate.value,
            end: eventEndDate.value,
            display: 'block',
            extendedProps: {
              location: eventLocation.value,
              calendar: eventLabel.val(),
              description: eventDescription.value
            },
            allDay: allDaySwitch.checked
          };
          currentEvents.push(newEvent);
          calendar.refetchEvents();
          bsAddEventSidebar.hide();
        } else {
          // Update booking
          let eventData = {
            id: eventToUpdate.id,
            title: eventTitle.value,
            start: eventStartDate.value,
            end: eventEndDate.value,
            display: 'block',
            extendedProps: {
              location: eventLocation.value,
              calendar: eventLabel.val(),
              description: eventDescription.value
            },
            allDay: allDaySwitch.checked
          };
          let idx = currentEvents.findIndex(el => el.id == eventData.id);
          if (idx !== -1) currentEvents[idx] = eventData;
          calendar.refetchEvents();
          bsAddEventSidebar.hide();
        }
      });

      // Delete Booking
      btnDeleteEvent.addEventListener('click', function () {
        currentEvents = currentEvents.filter(event => event.id != eventToUpdate.id);
        calendar.refetchEvents();
        bsAddEventSidebar.hide();
      });

      // Reset form on sidebar close
      addEventSidebar.addEventListener('hidden.bs.offcanvas', resetValues);

      // Sidebar toggle button
      if (btnToggleSidebar) {
        btnToggleSidebar.addEventListener('click', function () {
          if (offcanvasTitle) offcanvasTitle.innerHTML = 'Add Booking';
          btnSubmit.innerHTML = 'Add';
          btnSubmit.classList.remove('btn-update-event');
          btnSubmit.classList.add('btn-add-event');
          btnDeleteEvent.classList.add('d-none');
        });
      }

      // =========================
      // CALENDAR LOGIC
      // =========================

      // Utility: Get selected filters
      function selectedCalendars() {
        return [].slice.call(document.querySelectorAll('.input-filter:checked')).map(item => item.getAttribute('data-value'));
      }

      // Utility: Update sidebar toggle button for mobile
      function modifyToggler() {
        const fcSidebarToggleButton = document.querySelector('.fc-sidebarToggle-button');
        if (!fcSidebarToggleButton) return;
        fcSidebarToggleButton.classList.remove('fc-button-primary');
        fcSidebarToggleButton.classList.add('d-lg-none', 'd-inline-block', 'ps-0');
        while (fcSidebarToggleButton.firstChild) fcSidebarToggleButton.firstChild.remove();
        fcSidebarToggleButton.setAttribute('data-bs-toggle', 'sidebar');
        fcSidebarToggleButton.setAttribute('data-overlay', '');
        fcSidebarToggleButton.setAttribute('data-target', '#app-calendar-sidebar');
        fcSidebarToggleButton.insertAdjacentHTML('beforeend', '<i class="ti ti-menu-2 ti-sm"></i>');
      }

      // Fetch events for calendar (filtered)
      function fetchEvents(info, successCallback) {
        let calendars = selectedCalendars();
        let selectedEvents = currentEvents.filter(function (event) {
          return calendars.includes(event.extendedProps.calendar.toLowerCase());
        });
        successCallback(selectedEvents);
      }

      // Filter functionality
      if (selectAll) {
        selectAll.addEventListener('click', function (e) {
          document.querySelectorAll('.input-filter').forEach(c => (c.checked = e.currentTarget.checked));
          calendar.refetchEvents();
        });
      }
      if (filterInput) {
        filterInput.forEach(item => {
          item.addEventListener('click', function () {
            selectAll.checked = document.querySelectorAll('.input-filter:checked').length === document.querySelectorAll('.input-filter').length;
            calendar.refetchEvents();
          });
        });
      }

      // =========================
      // FULLCALENDAR INITIALIZATION
      // =========================
      var categories = @json($categories);


      let calendar = new Calendar(calendarEl, {
        initialView: 'timeGridDay', // Sets the default view to a day grid.
        events: fetchEvents, // Uses the fetchEvents function to load events dynamically.
        plugins: [dayGridPlugin, interactionPlugin, listPlugin, timegridPlugin], // Enables different calendar views and interactions.
        editable: true, // Allows events to be dragged and resized.
        dragScroll: true, // Enables scrolling while dragging events.
        dayMaxEvents: 2, // Limits the number of events shown per day (shows "+ more" if exceeded).
        eventResizableFromStart: true, // Allows resizing events from the start.
        customButtons: {
          datePicker: {
            text: '', // We'll inject the input here
            click: function() {} // No action needed, handled by Flatpickr
          },
          sidebarToggle: { text: 'Sidebar' } // Adds a custom sidebar toggle button.
        },
        headerToolbar: {
          start: 'sidebarToggle, datePicker, prev,next, title', // Date picker before prev button
          end: 'timeGridDay,listMonth'
        },
        buttonText: {
          timeGridWeek: 'Week',
          timeGridDay: 'Day',
          listMonth: 'List'
        },
        direction: direction, // Sets left-to-right or right-to-left layout.
        initialDate: new Date(), // Sets the calendar to show the current date on load.
        navLinks: true, // Allows clicking on day/week names to change views.
        eventClassNames: function ({ event: calendarEvent }) {
          // Adds a color class to each event based on its type.
          const colorName = calendarsColor[calendarEvent._def.extendedProps.calendar];
          return ['fc-event-' + colorName];
        },
        dateClick: function (info) {
          // When a date is clicked, open the booking sidebar for a new booking and reset the form.
          let date = moment(info.date).format('YYYY-MM-DD');
          resetValues();
          bsAddEventSidebar.show();
          if (offcanvasTitle) offcanvasTitle.innerHTML = 'Add Booking';
          btnSubmit.innerHTML = 'Add';
          btnSubmit.classList.remove('btn-update-event');
          btnSubmit.classList.add('btn-add-event');
          btnDeleteEvent.classList.add('d-none');
          eventStartDate.value = date;
          eventEndDate.value = date;
        },
        eventClick: function (info) {
          // When an event is clicked, open the sidebar for editing and fill the form with event data.
          eventToUpdate = info.event;
          bsAddEventSidebar.show();
          if (offcanvasTitle) offcanvasTitle.innerHTML = 'Update Booking';
          btnSubmit.innerHTML = 'Update';
          btnSubmit.classList.add('btn-update-event');
          btnSubmit.classList.remove('btn-add-event');
          btnDeleteEvent.classList.remove('d-none');
          eventTitle.value = eventToUpdate.title;
          start.setDate(eventToUpdate.start, true, 'Y-m-d');
          allDaySwitch.checked = !!eventToUpdate.allDay;
          end.setDate(eventToUpdate.end || eventToUpdate.start, true, 'Y-m-d');
          eventLabel.val(eventToUpdate.extendedProps.calendar).trigger('change');
          eventLocation.value = eventToUpdate.extendedProps.location || '';
          eventDescription.value = eventToUpdate.extendedProps.description || '';
        },
        datesSet: modifyToggler, // Calls modifyToggler() when the view changes.
        viewDidMount: function(arg) {
          modifyToggler();

          // Inject Flatpickr date picker into the custom button
          setTimeout(function() {
            let datePickerBtn = document.querySelector('.fc-datePicker-button');
            if (datePickerBtn) {
              datePickerBtn.classList.remove('fc-button-primary');
            }
            if (datePickerBtn && !datePickerBtn.querySelector('input')) {
              datePickerBtn.innerHTML = '<input type="text" id="fc-date-picker" class="form-control" style="width:120px;display:inline-block;" placeholder="Pick date">';
              flatpickr("#fc-date-picker", {
                dateFormat: "Y-m-d",
                defaultDate: calendar.getDate(),
                onChange: function(selectedDates) {
                  if (selectedDates[0]) {
                    calendar.gotoDate(selectedDates[0]);
                  }
                }
              });
            }

            // Always attach custom logic to timeGridDay button
            const dayBtn = document.querySelector('.fc-timeGridDay-button');
            if (dayBtn) {
              dayBtn.addEventListener('click', function (e) {
                // Let FullCalendar switch the view first, then append header
                setTimeout(function() {
                  if (calendar.view && calendar.view.type === 'timeGridDay') {
                    appendBookingHeaderToCalendar();

                  }
                }, 20);
              });
            }

            // If the current view is timeGridDay, append the booking header
            if (calendar.view && calendar.view.type === 'timeGridDay') {
              appendBookingHeaderToCalendar();
            }

          // Always attach custom logic to listMonth button
            const liist_Btn = document.querySelector('.fc-listMonth-button');
            if (liist_Btn) {
              liist_Btn.addEventListener('click', function (e) {
                // Let FullCalendar switch the view first, then append header
                setTimeout(function() {
                  if (calendar.view && calendar.view.type === 'listMonth') {
                    appendBookingHeaderToCalendar();
                  }
                }, 20);
              });
            }

            // If the current view is listMonth, append the booking header
            if (calendar.view && calendar.view.type === 'listMonth') {
              appendBookingHeaderToCalendar();
            }
          }, 10);
        }
      });

      // Render calendar
      calendar.render();
      modifyToggler();

      // Or call it on any other event

      // Optionally visually disable unwanted buttons (keep text, make unclickable)
      setTimeout(function() {
        const buttonsToDisable = [
          // Uncomment any of these to visually disable them
          // '.fc-timeGridWeek-button',
          // '.fc-timeGridDay-button',
          // '.fc-listMonth-button'
        ];
        buttonsToDisable.forEach(selector => {
          const btn = document.querySelector(selector);
          if (btn) {
            btn.classList.add('fc-disabled');
            btn.setAttribute('disabled', 'disabled');
            btn.style.pointerEvents = 'none';
            btn.style.opacity = '0.5';
          }
        });
      }, 0);

      function appendBookingHeaderToCalendar() {
        $('.fc-timeGridDay-view').each(function() {
          $(this).empty();
        });
        // Get the booking-header element
        const bookingHeader = document.getElementById('booking-header');
        if (bookingHeader) {
          // Remove the hidden attribute to show it
          bookingHeader.hidden = false;

          // Find the fc-view-harness container
          const fcViewHarness = document.querySelector('.fc-view-harness');
          if (fcViewHarness && !fcViewHarness.contains(bookingHeader)) {
            // Append booking-header into fc-view-harness
            fcViewHarness.appendChild(bookingHeader);
          }
        }
      }
    });

    function filterTabs() {
      const input = document.getElementById('tabSearchInput');
      const filter = input.value.toUpperCase();
      const tabContainer = document.getElementById('tabContainer');
      const tabs = tabContainer.getElementsByClassName('tab-item');

      for (let i = 0; i < tabs.length; i++) {
        const tabName = tabs[i].getElementsByClassName('tab-name')[0];
        const txtValue = tabName.textContent || tabName.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tabs[i].style.display = "inline-block";
        } else {
          tabs[i].style.display = "none";
        }
      }

      // Ensure at least one tab remains visible
      const visibleTabs = tabContainer.querySelectorAll('.tab-item[style*="display: inline-block"]');
      if (visibleTabs.length === 0) {
        for (let i = 0; i < tabs.length; i++) {
          tabs[i].style.display = "inline-block";
        }
      }
    }

  </script>

@endsection
