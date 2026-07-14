@extends('layout.app1')
@section('title')
    @lang('translation.calendar')
@endsection
@section('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">

<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">
<link href="{{ URL::asset('build/libs/dropzone/dropzone.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ URL::asset('build/libs/filepond/filepond.min.css') }}" type="text/css" />
<link rel="stylesheet" href="{{ URL::asset('build/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<!--datatable css-->
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<!--datatable responsive css-->
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<style>
        /* Animation for right-to-left opening */
        #booking-add-modal .modal-dialog {
            transform: translateX(100%);
            transition: transform 0.3s ease-out;
        }

        #booking-add-modal.show .modal-dialog {
            transform: translateX(0);
        }

        /* Optional: Add a slight shadow to the left edge */
        #booking-add-modal .modal-content {
            box-shadow: -4px 0 15px rgba(0, 0, 0, 0.1);
        }
        /* .card, .card-body {
            overflow: visible;
        } */
        .loading-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background-color: rgba(0, 0, 0, 0.5); /* Adjust opacity as needed */
                    z-index: 9999; /* Ensure it's above other elements */
                    display: flex;
                    justify-content: center;
                    align-items: center;
            }

            .spinner_page {
                    width: 50px;
                    height: 50px;
                    border: 5px solid #f3f3f3; /* Adjust border color */
                    border-top: 5px solid #565656; /* Adjust top border color */
                    border-radius: 50%;
                    animation: spin 1s infinite linear;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }


</style>
@endsection
@section('content')
    <div class="mb-2">
        <h4 class="mb-0">Calendar</h4>
        <small class="text-muted">Apps / Calendar</small>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card card-h-100">
                        <div class="card-body">
                            <button class="btn btn-primary w-100" id="btn-new-event"><i class="mdi mdi-plus"></i> Create New
                                Event</button>

                            <div id="external-events">
                                <br>
                                <p class="text-muted">Drag and drop your event or click in the calendar</p>
                                <div class="external-event fc-event bg-success-subtle text-success"
                                    data-class="bg-success-subtle">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>New Event Planning
                                </div>
                                <div class="external-event fc-event bg-info-subtle text-info" data-class="bg-info-subtle">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Meeting
                                </div>
                                <div class="external-event fc-event bg-warning-subtle text-warning"
                                    data-class="bg-warning-subtle">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Generating Reports
                                </div>
                                <div class="external-event fc-event bg-danger-subtle text-danger"
                                    data-class="bg-danger-subtle">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Create New theme
                                </div>
                            </div>

                        </div>
                    </div>
                    <div>
                        <h5 class="mb-1">Upcoming Events</h5>
                        <p class="text-muted">Don't miss scheduled events</p>
                        <div class="pe-2 me-n1 mb-3" data-simplebar style="height: 400px">
                            <div id="upcoming-event-list"></div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body bg-info-subtle">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i data-feather="calendar" class="text-info icon-dual-info"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fs-15">Welcome to your Calendar!</h6>
                                    <p class="text-muted mb-0">Event that applications book will appear here. Click on an
                                        event to see the details and manage applicants event.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end card-->
                </div> <!-- end col-->

                <div class="col-xl-9">
                    <div class="card card-h-100">
                        <div class="card-body">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div><!-- end col -->
            </div>
            <!--end row-->

            <div style='clear:both'></div>

            <!-- Add New Event MODAL -->
            <div class="modal fade" id="event-modal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0">
                        <div class="modal-header p-3 bg-info-subtle">
                            <h5 class="modal-title" id="modal-title">Event</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form class="needs-validation" name="event-form" id="form-event" novalidate>
                                <div class="text-end">
                                    <a href="#" class="btn btn-sm btn-soft-primary" id="edit-event-btn"
                                        data-id="edit-event" onclick="editEvent(this)" role="button">Edit</a>
                                </div>
                                <div class="event-details">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1 d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <i class="ri-calendar-event-line text-muted fs-16"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="d-block fw-semibold mb-0" id="event-start-date-tag"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-time-line text-muted fs-16"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"><span id="event-timepicker1-tag"></span> -
                                                <span id="event-timepicker2-tag"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-map-pin-line text-muted fs-16"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"> <span id="event-location-tag"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex mb-3">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-discuss-line text-muted fs-16"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="d-block text-muted mb-0" id="event-description-tag"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row event-form">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Type</label>
                                            <select class="form-select d-none" name="category" id="event-category" required>
                                                <option value="bg-danger-subtle">Danger</option>
                                                <option value="bg-success-subtle">Success</option>
                                                <option value="bg-primary-subtle">Primary</option>
                                                <option value="bg-info-subtle">Info</option>
                                                <option value="bg-dark-subtle">Dark</option>
                                                <option value="bg-warning-subtle">Warning</option>
                                            </select>
                                            <div class="invalid-feedback">Please select a valid event category</div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Event Name</label>
                                            <input class="form-control d-none" placeholder="Enter event name"
                                                type="text" name="title" id="event-title" required
                                                value="" />
                                            <div class="invalid-feedback">Please provide a valid event name</div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label>Event Date</label>
                                            <div class="input-group d-none">
                                                <input type="text" id="event-start-date"
                                                    class="form-control flatpickr flatpickr-input"
                                                    placeholder="Select date" readonly required>
                                                <span class="input-group-text"><i
                                                        class="ri-calendar-event-line"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-12" id="event-time">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Start Time</label>
                                                    <div class="input-group d-none">
                                                        <input id="timepicker1" type="text"
                                                            class="form-control flatpickr flatpickr-input"
                                                            placeholder="Select start time" readonly>
                                                        <span class="input-group-text"><i class="ri-time-line"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label class="form-label">End Time</label>
                                                    <div class="input-group d-none">
                                                        <input id="timepicker2" type="text"
                                                            class="form-control flatpickr flatpickr-input"
                                                            placeholder="Select end time" readonly>
                                                        <span class="input-group-text"><i class="ri-time-line"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="event-location">Location</label>
                                            <div>
                                                <input type="text" class="form-control d-none" name="event-location"
                                                    id="event-location" placeholder="Event location">
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <input type="hidden" id="eventid" name="eventid" value="" />
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control d-none" id="event-description" placeholder="Enter a description" rows="3"
                                                spellcheck="false"></textarea>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-soft-danger" id="btn-delete-event"><i
                                            class="ri-close-line align-bottom"></i> Delete</button>
                                    <button type="submit" class="btn btn-success" id="btn-save-event">Add Event</button>
                                </div>
                            </form>
                        </div>
                    </div> <!-- end modal-content-->
                </div> <!-- end modal dialog-->
            </div> <!-- end modal-->

            <div class="modal fade" id="booking-add-modal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-fullscreen" style="margin-left: auto; margin-right: 0; max-width: 420px; height: 100%;">
                    <div class="modal-content border-0 h-100 rounded-0" style="border-radius: 0 !important;">
                        <div class="modal-header p-3 bg-info-subtle">
                            <h5 class="modal-title" id="modal-title_booking">Add Booking</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                        </div>
                        <div class="modal-body p-4" style="overflow-y: auto;">
                            <form class="needs-validation" name="event-form" id="form-event" novalidate>
                                <div class="text-end">
                                    <a href="#" class="btn btn-sm btn-soft-primary d-none" id="edit-event-btn"
                                        data-id="edit-event" onclick="editEvent(this)" role="button">Edit</a>
                                </div>
                                <div class="event-details d-none">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1 d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <i class="ri-calendar-event-line text-muted fs-16"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="d-block fw-semibold mb-0" id="event-start-date-tag"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-time-line text-muted fs-16"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"><span id="event-timepicker1-tag"></span> -
                                                <span id="event-timepicker2-tag"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-map-pin-line text-muted fs-16"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="d-block fw-semibold mb-0"> <span id="event-location-tag"></span></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex mb-3">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="ri-discuss-line text-muted fs-16"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="d-block text-muted mb-0" id="event-description-tag"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row event-form">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Type</label>
                                            <select class="form-select" name="category" id="event-category" required>
                                                <option value="bg-danger-subtle">Danger</option>
                                                <option value="bg-success-subtle">Success</option>
                                                <option value="bg-primary-subtle">Primary</option>
                                                <option value="bg-info-subtle">Info</option>
                                                <option value="bg-dark-subtle">Dark</option>
                                                <option value="bg-warning-subtle">Warning</option>
                                            </select>
                                            <div class="invalid-feedback">Please select a valid event category</div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Event Name</label>
                                            <input class="form-control" placeholder="Enter event name"
                                                type="text" name="title" id="event-title" required
                                                value="" />
                                            <div class="invalid-feedback">Please provide a valid event name</div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label>Event Date</label>
                                            <div class="input-group">
                                                <input type="text" id="event-start-date"
                                                    class="form-control flatpickr flatpickr-input"
                                                    placeholder="Select date" readonly required>
                                                <span class="input-group-text"><i
                                                        class="ri-calendar-event-line"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12" id="event-time">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Start Time</label>
                                                    <div class="input-group">
                                                        <input id="timepicker1" type="text"
                                                            class="form-control flatpickr flatpickr-input"
                                                            placeholder="Select start time" readonly>
                                                        <span class="input-group-text"><i class="ri-time-line"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label class="form-label">End Time</label>
                                                    <div class="input-group">
                                                        <input id="timepicker2" type="text"
                                                            class="form-control flatpickr flatpickr-input"
                                                            placeholder="Select end time" readonly>
                                                        <span class="input-group-text"><i class="ri-time-line"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="event-location">Location</label>
                                            <div>
                                                <input type="text" class="form-control" name="event-location"
                                                    id="event-location" placeholder="Event location">
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" id="eventid" name="eventid" value="" />
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" id="event-description" placeholder="Enter a description" rows="3"
                                                spellcheck="false"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="hstack gap-2 justify-content-center">
                                    <button type="button" class="btn btn-soft-danger d-none" id="btn-delete-event"><i
                                            class="ri-close-line align-bottom"></i> Delete</button>
                                    <button type="submit" class="btn btn-success" id="btn-save-event">Add Event</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- end modal-->
        </div>
    </div> <!-- end row-->
@endsection
@section('scripts')
    <script src="{{ URL::asset('build/libs/fullcalendar/index.global.min.js') }}"></script>
    {{-- <script src="{{ URL::asset('build/js/pages/calendar.init.js') }}"></script> --}}
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    document.getElementById('booking-add-modal').addEventListener('shown.bs.modal', function () {
        // Trigger reflow to ensure smooth animation
        this.offsetHeight;
    });

$(document).ready(function() {
    // Create and append the button
    $('.fc-toolbar-chunk:first').append(
        '<button type="button" title="Book Service" class="add-booking-button fc-button fc-button-primary" style="background-color: #558CFF; color: white; border: none; border-radius: 6px; padding: 8px 16px; font-weight: 500; text-transform: uppercase; font-size: 0.875rem; letter-spacing: 0.5px; box-shadow: 0 2px 4px rgba(85, 140, 255, 0.3); transition: all 0.2s;">' +
        '<i class="ri-calendar-line" style="margin-right: 8px;"></i>Book Service' +
        '</button>'
    );

    // Add click handler
    $('.add-booking-button').on('click', function() {
        $('#booking-add-modal').modal('show'); // Assuming you want to open your modal
    });
});

    var start_date = document.getElementById("event-start-date");
    var timepicker1 = document.getElementById("timepicker1");
    var timepicker2 = document.getElementById("timepicker2");
    var date_range = null;
    var T_check = null;

    document.addEventListener("DOMContentLoaded", function () {
        flatPickrInit();
        var addEvent = new bootstrap.Modal(document.getElementById('event-modal'), {
            keyboard: false
        });
        document.getElementById('event-modal');
        var modalTitle = document.getElementById('modal-title');
        var formEvent = document.getElementById('form-event');
        var selectedEvent = null;
        var forms = document.getElementsByClassName('needs-validation');
        /* initialize the calendar */

        var date = new Date();
        var d = date.getDate();
        var m = date.getMonth();
        var y = date.getFullYear();
        var Draggable = FullCalendar.Draggable;
        var externalEventContainerEl = document.getElementById('external-events');
        var defaultEvents = [{
                id: 1,
                title: "World Braille Day",
                start: "2022-01-04",
                className: "bg-info-subtle",
                allDay: true

            },
            {
                id: 2,
                title: "World Leprosy Day",
                start: "2022-01-30",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 3,
                title: "International Mother Language Day",
                start: "2022-02-21",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 4,
                title: "International Women's Day",
                start: "2022-03-08",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 5,
                title: "World Thinking Day",
                start: "2022-02-22",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 6,
                title: "International Mother Language Day",
                start: "2022-03-21",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 7,
                title: "World Water Day",
                start: "2022-03-22",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 8,
                title: "World Health Day",
                start: "2022-04-07",
                className: "bg-info-subtle",
                allDay: true
            },


            {
                id: 9,
                title: "International Special Librarians Day",
                start: "2022-04-16",
                className: "bg-info-subtle",
                allDay: true
            },

            {
                id: 10,
                title: "Earth Day",
                start: "2022-04-22",
                className: "bg-info-subtle",
                allDay: true
            },
            {
                id: 153,
                title: 'All Day Event',
                start: new Date(y, m, 1),
                className: 'bg-primary-subtle',
                location: 'San Francisco, US',
                allDay: true,
                extendedProps: {
                    department: 'All Day Event'
                },
                description: 'An all-day event is an event that lasts an entire day or longer'
            },
            {
                id: 136,
                title: 'Visit Online Course',
                start: new Date(y, m, d - 5),
                end: new Date(y, m, d - 2),
                allDay: true,
                className: 'bg-warning-subtle',
                extendedProps: {
                    department: 'Long Event'
                },
                description: 'Long Term Event means an incident that last longer than 12 hours.'
            },
            {
                id: 999,
                title: 'Client Meeting with Alexis',
                start: new Date(y, m, d + 22, 20, 0),
                end: new Date(y, m, d + 24, 16, 0),
                allDay: true,
                className: 'bg-danger-subtle',
                location: 'California, US',
                extendedProps: {
                    department: 'Meeting with Alexis'
                },
                description: 'A meeting is a gathering of two or more people that has been convened for the purpose of achieving a common goal through verbal interaction, such as sharing information or reaching agreement.'
            },
            {
                id: 991,
                title: 'Repeating Event',
                start: new Date(y, m, d + 4, 16, 0),
                end: new Date(y, m, d + 9, 16, 0),
                allDay: true,
                className: 'bg-primary-subtle',
                location: 'Las Vegas, US',
                extendedProps: {
                    department: 'Repeating Event'
                },
                description: 'A recurring or repeating event is simply any event that you will occur more than once on your calendar. ',
            },
            {
                id: 112,
                title: 'Meeting With Designer',
                start: new Date(y, m, d, 12, 30),
                allDay: true,
                className: 'bg-success-subtle',
                location: 'Head Office, US',
                extendedProps: {
                    department: 'Meeting'
                },
                description: 'Tell how to boost website traffic'
            },
            {
                id: 113,
                title: 'Weekly Strategy Planning',
                start: new Date(y, m, d + 9),
                end: new Date(y, m, d + 11),
                allDay: true,
                className: 'bg-danger-subtle',
                location: 'Head Office, US',
                extendedProps: {
                    department: 'Lunch'
                },
                description: 'Strategies for Creating Your Weekly Schedule'
            },
            {
                id: 875,
                title: 'Birthday Party',
                start: new Date(y, m, d + 1, 19, 0),
                allDay: true,
                className: 'bg-success-subtle',
                location: 'Los Angeles, US',
                extendedProps: {
                    department: 'Birthday Party'
                },
                description: 'Family slumber party – Bring out the blankets and pillows and have a family slumber party! Play silly party games, share special snacks and wind down the fun with a special movie.'
            },
            {
                id: 783,
                title: 'Click for Google',
                start: new Date(y, m, 28),
                end: new Date(y, m, 29),
                allDay: true,
                url: 'http://google.com/',
                className: 'bg-dark-subtle',
            },
            {
                id: 456,
                title: 'Velzon Project Discussion with Team',
                start: new Date(y, m, d + 23, 20, 0),
                end: new Date(y, m, d + 24, 16, 0),
                allDay: true,
                className: 'bg-info-subtle',
                location: 'Head Office, US',
                extendedProps: {
                    department: 'Discussion'
                },
                description: 'Tell how to boost website traffic'
            },
        ];

        // init draggable
        new Draggable(externalEventContainerEl, {
            itemSelector: '.external-event',
            eventData: function (eventEl) {
                return {
                    id: Math.floor(Math.random() * 11000),
                    title: eventEl.innerText,
                    allDay: true,
                    start: new Date(),
                    className: eventEl.getAttribute('data-class')
                };
            }
        });

        var calendarEl = document.getElementById('calendar');

        function addNewEvent(info) {
            document.getElementById('form-event').reset();
            document.getElementById('btn-delete-event').setAttribute('hidden', true);
            addEvent.show();
            formEvent.classList.remove("was-validated");
            formEvent.reset();
            selectedEvent = null;
            modalTitle.innerText = 'Add Event';
            newEventData = info;
            document.getElementById("edit-event-btn").setAttribute("data-id", "new-event");
            document.getElementById('edit-event-btn').click();
            document.getElementById("edit-event-btn").setAttribute("hidden", true);
        }

        function getInitialView() {

            if (window.innerWidth >= 768 && window.innerWidth < 1200) {
                return 'timeGridWeek';
            } else if (window.innerWidth <= 768) {
                return 'listMonth';
            } else {
                return 'dayGridMonth';
            }
        }

        var eventCategoryChoice = new Choices("#event-category", {
            searchEnabled: false
        });

        var calendar = new FullCalendar.Calendar(calendarEl, {
            timeZone: 'local',
            editable: true,
            droppable: true,
            selectable: true,
            navLinks: true,
            initialView: getInitialView(),
            themeSystem: 'bootstrap',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },
            windowResize: function (view) {
                var newView = getInitialView();
                calendar.changeView(newView);

            },
            eventResize: function(info) {
                var indexOfSelectedEvent = defaultEvents.findIndex(function (x) {
                    return x.id == info.event.id
                });
                if (defaultEvents[indexOfSelectedEvent]) {
                    defaultEvents[indexOfSelectedEvent].title = info.event.title;
                    defaultEvents[indexOfSelectedEvent].start = info.event.start;
                    defaultEvents[indexOfSelectedEvent].end = (info.event.end) ? info.event.end : null;
                    defaultEvents[indexOfSelectedEvent].allDay = info.event.allDay;
                    defaultEvents[indexOfSelectedEvent].className = info.event.classNames[0];
                    defaultEvents[indexOfSelectedEvent].description = (info.event._def.extendedProps.description) ? info.event._def.extendedProps.description : '';
                    defaultEvents[indexOfSelectedEvent].location = (info.event._def.extendedProps.location) ? info.event._def.extendedProps.location : '';
                }
                upcomingEvent(defaultEvents);
            },
            eventClick: function (info) {
                document.getElementById("edit-event-btn").removeAttribute("hidden");
                document.getElementById('btn-save-event').setAttribute("hidden", true);
                document.getElementById("edit-event-btn").setAttribute("data-id", "edit-event");
                document.getElementById("edit-event-btn").innerHTML = "Edit";
                eventClicked();
                flatPickrInit();
                flatpicekrValueClear();
                addEvent.show();
                formEvent.reset();
                selectedEvent = info.event;

                // First Modal
                document.getElementById("modal-title").innerHTML = "";
                document.getElementById("event-location-tag").innerHTML = selectedEvent.extendedProps.location === undefined ? "No Location" : selectedEvent.extendedProps.location;
                document.getElementById("event-description-tag").innerHTML = selectedEvent.extendedProps.description === undefined ? "No Description" : selectedEvent.extendedProps.description;

                // Edit Modal
                document.getElementById("event-title").value = selectedEvent.title;
                document.getElementById("event-location").value = selectedEvent.extendedProps.location === undefined ? "No Location" : selectedEvent.extendedProps.location;
                document.getElementById("event-description").value = selectedEvent.extendedProps.description === undefined ? "No Description" : selectedEvent.extendedProps.description;
                document.getElementById("eventid").value = selectedEvent.id;

                if (selectedEvent.classNames[0]) {
                    eventCategoryChoice.destroy();
                    eventCategoryChoice = new Choices("#event-category", {
                        searchEnabled: false
                    });
                    eventCategoryChoice.setChoiceByValue(selectedEvent.classNames[0]);
                }
                var st_date = selectedEvent.start;
                var ed_date = selectedEvent.end;

                var date_r = function formatDate(date) {
                    var d = new Date(date),
                        month = '' + (d.getMonth() + 1),
                        day = '' + d.getDate(),
                        year = d.getFullYear();
                    if (month.length < 2)
                        month = '0' + month;
                    if (day.length < 2)
                        day = '0' + day;
                    return [year, month, day].join('-');
                };
                var updateDay = null
                if(ed_date != null){
                    var endUpdateDay = new Date(ed_date);
                    updateDay = endUpdateDay.setDate(endUpdateDay.getDate() - 1);
                }

                var r_date = ed_date == null ? (str_dt(st_date)) : (str_dt(st_date)) + ' to ' + (str_dt(updateDay));
                var er_date = ed_date == null ? (date_r(st_date)) : (date_r(st_date)) + ' to ' + (date_r(updateDay));

                flatpickr(start_date, {
                    defaultDate: er_date,
                    altInput: true,
                    altFormat: "j F Y",
                    dateFormat: "Y-m-d",
                    mode: ed_date !== null ? "range" : "range",
                    onChange: function (selectedDates, dateStr, instance) {
                        var date_range = dateStr;
                        var dates = date_range.split("to");
                        if (dates.length > 1) {
                            document.getElementById('event-time').setAttribute("hidden", true);
                        } else {
                            document.getElementById("timepicker1").parentNode.classList.remove("d-none");
                            document.getElementById("timepicker1").classList.replace("d-none", "d-block");
                            document.getElementById("timepicker2").parentNode.classList.remove("d-none");
                            document.getElementById("timepicker2").classList.replace("d-none", "d-block");
                            document.getElementById('event-time').removeAttribute("hidden");
                        }
                    },
                });
                document.getElementById("event-start-date-tag").innerHTML = r_date;

                var gt_time = getTime(selectedEvent.start);
                var ed_time = getTime(selectedEvent.end);

                if (gt_time == ed_time) {
                    document.getElementById('event-time').setAttribute("hidden", true);
                    flatpickr(document.getElementById("timepicker1"), {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                    });
                    flatpickr(document.getElementById("timepicker2"), {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                    });
                } else {
                    document.getElementById('event-time').removeAttribute("hidden");
                    flatpickr(document.getElementById("timepicker1"), {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                        defaultDate: gt_time
                    });

                    flatpickr(document.getElementById("timepicker2"), {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                        defaultDate: ed_time
                    });
                    document.getElementById("event-timepicker1-tag").innerHTML = tConvert(gt_time);
                    document.getElementById("event-timepicker2-tag").innerHTML = tConvert(ed_time);
                }
                newEventData = null;
                modalTitle.innerText = selectedEvent.title;

                // formEvent.classList.add("view-event");
                document.getElementById('btn-delete-event').removeAttribute('hidden');
            },
            dateClick: function (info) {
                addNewEvent(info);
            },
            events: defaultEvents,
            eventReceive: function (info) {
                var newid = parseInt(info.event.id);
                var newEvent = {
                    id: newid,
                    title: info.event.title,
                    start: info.event.start,
                    allDay: info.event.allDay,
                    className: info.event.classNames[0]
                };
                defaultEvents.push(newEvent);
                upcomingEvent(defaultEvents);
            },
            eventDrop: function (info) {
                var indexOfSelectedEvent = defaultEvents.findIndex(function (x) {
                    return x.id == info.event.id
                });
                if (defaultEvents[indexOfSelectedEvent]) {
                    defaultEvents[indexOfSelectedEvent].title = info.event.title;
                    defaultEvents[indexOfSelectedEvent].start = info.event.start;
                    defaultEvents[indexOfSelectedEvent].end = (info.event.end) ? info.event.end : null;
                    defaultEvents[indexOfSelectedEvent].allDay = info.event.allDay;
                    defaultEvents[indexOfSelectedEvent].className = info.event.classNames[0];
                    defaultEvents[indexOfSelectedEvent].description = (info.event._def.extendedProps.description) ? info.event._def.extendedProps.description : '';
                    defaultEvents[indexOfSelectedEvent].location = (info.event._def.extendedProps.location) ? info.event._def.extendedProps.location : '';
                }
                upcomingEvent(defaultEvents);
            }
        });

        calendar.render();

        var categories = @json($categories);


        document.querySelector('.fc-timeGridDay-button').addEventListener('click', function () {
            const dayViewContainer = document.querySelector('.fc-timeGridDay-view');
            dayViewContainer.classList.add('ps-4'); // Add padding
            dayViewContainer.innerHTML = '';
            const newContent = document.createElement('div');
            newContent.className = 'col-xxl-12';

            // Generate time slots for 24 hours with 15-minute intervals (24-hour format)
            const timeSlots = [];
            for (let hour = 0; hour < 24; hour++) {
                for (let minute = 0; minute < 60; minute += 15) {
                    const formattedHour = hour.toString().padStart(2, '0');
                    const formattedMinute = minute.toString().padStart(2, '0');
                    const time = `${formattedHour}:${formattedMinute}`;
                    timeSlots.push(time);
                }
            }

            // Generate tabs HTML from categories
            let tabsHtml = '';
            let tabContentHtml = '';

            categories.forEach((category, index) => {
                const isActive = index === 0 ? 'active' : '';
                const tabId = `category-tab-${category.id}`;
                const paneId = `category-pane-${category.id}`;

                // Tab headers
                tabsHtml += `
                    <li class="nav-item category-tab" role="presentation" data-name="${category.name.toLowerCase()}">
                        <button class="nav-link category-nav-link ${isActive}"
                                id="${tabId}"
                                data-bs-toggle="pill"
                                data-bs-target="#${paneId}"
                                type="button"
                                role="tab"
                                aria-controls="${paneId}"
                                aria-selected="${index === 0}">
                            ${category.name}
                        </button>
                    </li>
                `;

                // Generate service names (without descriptions) for the footer
                const serviceNames = category.services.map(service => service.name).join(', ');

                // Generate table header with employee names
                const employeeHeaders = category.employees.map(employee => `
                    <th class="text-center">${employee.name}</th>
                `).join('');

                // Generate table rows with time slots and employee cells
                let timeGridRows = '';
                timeSlots.forEach((time, slotIndex) => {
                    const employeeCells = category.employees.map((employee, empIndex) => `
                        <td class="text-center time-slot-cell"
                            data-time="${time}"
                            data-employee="${employee.name}"
                            data-employee-id="${empIndex}"
                            data-slot-index="${slotIndex}">
                            <!-- Empty initially -->
                        </td>
                    `).join('');

                    timeGridRows += `
                        <tr>
                            <td class="time-slot-label">${time}</td>
                            ${employeeCells}
                        </tr>
                    `;
                });

                // Tab content with only the table and service names in the footer
                tabContentHtml += `
                    <div class="tab-pane fade ${isActive ? 'show active' : ''}"
                        id="${paneId}"
                        role="tabpanel"
                        aria-labelledby="${tabId}">
                        <div class="p-3 d-flex flex-column" style="min-height: 100%;">
                            <div class="flex-grow-1">
                                <div class="time-grid-container">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="time-slot-label">Time</th>
                                                ${employeeHeaders}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${timeGridRows}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="mt-3 services-footer">
                                <h6 class="mb-1">Available Services:</h6>
                                <p class="text-muted mb-0">${serviceNames}</p>
                            </div>
                        </div>
                    </div>
                `;
            });

            // Append the content (modal is already in the HTML)
            newContent.innerHTML = `
                <div class="card">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column flex-md-row align-items-md-center p-3 gap-3">
                            <div class="search-container" style="flex: 0 0 250px;">
                                <input type="text" id="categorySearchInput" class="form-control" placeholder="Search categories..." />
                            </div>
                            <div class="nav-scroller flex-grow-1">
                                <ul class="nav nav-pills mb-0" id="categoriesTab" role="tablist">
                                    ${tabsHtml}
                                </ul>
                            </div>
                        </div>
                        <div class="tab-content p-3">
                            ${tabContentHtml}
                        </div>
                    </div>
                </div>
                <style>
                    /* Existing styles (unchanged, included for context) */
                    #categoriesTab .category-nav-link {
                        white-space: nowrap;
                        padding: 0.5rem 1rem;
                        border-radius: 0.25rem;
                        font-size: 0.875rem;
                        color: #558cff;
                        transition: all 0.2s ease;
                        height: 100%;
                        display: flex;
                        align-items: center;
                        background-color: #e6ecff;
                        margin: 0 4px;
                    }

                    #categoriesTab .category-nav-link:hover {
                        background-color: #3366ff;
                        color: #000;
                    }

                    #categoriesTab .category-nav-link.active {
                        background-color: #3366ff;
                        color: #fff;
                        font-weight: 500;
                    }

                    .nav-scroller {
                        position: relative;
                        overflow-x: auto;
                        overflow-y: hidden;
                        scrollbar-width: thin;
                        -webkit-overflow-scrolling: touch;
                        padding-bottom: 3px;
                    }
                    #categoriesTab.nav-pills {
                        display: inline-flex;
                        flex-wrap: nowrap;
                        white-space: nowrap;
                        align-items: center;
                        min-height: 38px;
                    }
                    #categoriesTab .nav-item {
                        display: inline-block;
                        float: none;
                        margin: 0 2px;
                    }
                    .tab-content {
                        background-color: #fff;
                        border-radius: 0.25rem;
                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                    }
                    .nav-scroller::-webkit-scrollbar {
                        height: 5px;
                    }
                    .nav-scroller::-webkit-scrollbar-track {
                        background: #f1f1f1;
                    }
                    .nav-scroller::-webkit-scrollbar-thumb {
                        background: #888;
                        border-radius: 10px;
                    }
                    .nav-scroller::-webkit-scrollbar-thumb:hover {
                        background: #555;
                    }
                    .search-container {
                        min-width: 200px;
                    }
                    @media (max-width: 767.98px) {
                        .d-flex.flex-md-row {
                            flex-direction: column;
                        }
                        .search-container {
                            width: 100%;
                            flex: 1 1 auto !important;
                        }
                        .nav-scroller {
                            width: 100%;
                        }
                    }

                    /* Updated styles for time grid table */
                    .time-grid-container {
                        position: relative;
                        max-height: 600px; /* Adjusted for better visibility; adjust as needed */
                        overflow-y: auto; /* Enable vertical scrolling */
                        overflow-x: auto; /* Enable horizontal scrolling for wide tables */
                        width: 100%; /* Ensure container takes full width */
                        box-sizing: border-box; /* Prevent padding issues */
                    }

                    .table {
                        margin-bottom: 0;
                        width: 100%;
                        table-layout: fixed; /* Ensure consistent column widths */
                        border-collapse: collapse; /* Prevent double borders */
                    }

                    .table thead {
                        position: sticky;
                        top: 0;
                        z-index: 10; /* Ensure header stays above content */
                        background-color: #e6ecff; /* Consistent background for sticky header */
                    }

                    .table thead th {
                        color: #3366ff;
                        font-weight: 500;
                        text-align: center;
                        vertical-align: middle;
                        white-space: nowrap;
                        padding: 8px; /* Consistent padding */
                    }

                    .time-slot-label {
                        width: 100px; /* Fixed width for time column */
                        background-color: #f8f9fa;
                        font-size: 0.875rem;
                        color: #555;
                        text-align: center;
                        vertical-align: middle;
                        position: sticky;
                        left: 0; /* Stick time column to the left */
                        z-index: 5; /* Below header but above cells */
                    }

                    .table thead th:first-child,
                    .table tbody td:first-child {
                        position: sticky;
                        left: 0;
                        z-index: 5; /* Ensure time column stays in place */
                        background-color: inherit; /* Match parent background */
                    }

                    .table tbody td {
                        height: 30px; /* Compact row height */
                        vertical-align: middle;
                        cursor: pointer;
                        padding: 4px; /* Reduced padding for compact cells */
                        text-align: center;
                    }

                    .table tbody td:hover {
                        background-color: #f0f0f0;
                    }

                    .employee-event {
                        font-size: 0.75rem; /* Smaller font for events */
                        line-height: 1.2;
                        display: inline-block;
                        min-width: 100px;
                        padding: 2px;
                    }

                    .table tbody {
                        display: block; /* Allow tbody to scroll */
                        max-height: 450px; /* Slightly less than container to account for header */
                        overflow-y: auto; /* Ensure tbody scrolls */
                    }

                    .table thead,
                    .table tbody tr {
                        display: table;
                        width: 100%;
                        table-layout: fixed; /* Consistent column widths */
                    }

                    /* Style for the services footer */
                    .services-footer {
                        border-top: 1px solid #ddd;
                        padding-top: 10px;
                        position: sticky;
                        bottom: 0;
                        background-color: #fff; /* Ensure footer is visible */
                        z-index: 2;
                    }

                    /* Scrollbar styling for consistency */
                    .time-grid-container::-webkit-scrollbar {
                        width: 8px;
                        height: 8px;
                    }

                    .time-grid-container::-webkit-scrollbar-track {
                        background: #f1f1f1;
                    }

                    .time-grid-container::-webkit-scrollbar-thumb {
                        background: #888;
                        border-radius: 4px;
                    }

                    .time-grid-container::-webkit-scrollbar-thumb:hover {
                        background: #555;
                    }
                    /* Existing styles */
                    #categoriesTab .category-nav-link {
                        white-space: nowrap;
                        padding: 0.5rem 1rem;
                        border-radius: 0.25rem;
                        font-size: 0.875rem;
                        color: #558cff;
                        transition: all 0.2s ease;
                        height: 100%;
                        display: flex;
                        align-items: center;
                        background-color: #e6ecff;
                        margin: 0 4px;
                    }

                    #categoriesTab .category-nav-link:hover {
                        background-color: #3366ff;
                        color: #000;
                    }

                    #categoriesTab .category-nav-link.active {
                        background-color: #3366ff;
                        color: #fff;
                        font-weight: 500;
                    }

                    .nav-scroller {
                        position: relative;
                        overflow-x: auto;
                        overflow-y: hidden;
                        scrollbar-width: thin;
                        -webkit-overflow-scrolling: touch;
                        padding-bottom: 3px;
                    }
                    #categoriesTab.nav-pills {
                        display: inline-flex;
                        flex-wrap: nowrap;
                        white-space: nowrap;
                        align-items: center;
                        min-height: 38px;
                    }
                    #categoriesTab .nav-item {
                        display: inline-block;
                        float: none;
                        margin: 0 2px;
                    }
                    .tab-content {
                        background-color: #fff;
                        border-radius: 0.25rem;
                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                    }
                    .nav-scroller::-webkit-scrollbar {
                        height: 5px;
                    }
                    .nav-scroller::-webkit-scrollbar-track {
                        background: #f1f1f1;
                    }
                    .nav-scroller::-webkit-scrollbar-thumb {
                        background: #888;
                        border-radius: 10px;
                    }
                    .nav-scroller::-webkit-scrollbar-thumb:hover {
                        background: #555;
                    }
                    .search-container {
                        min-width: 200px;
                    }
                    @media (max-width: 767.98px) {
                        .d-flex.flex-md-row {
                            flex-direction: column;
                        }
                        .search-container {
                            width: 100%;
                            flex: 1 1 auto !important;
                        }
                        .nav-scroller {
                            width: 100%;
                        }
                    }

                    /* Updated styles for time grid table */
                    .time-grid-container {
                        position: relative;
                        max-height: 800px; /* Increased height to accommodate more rows */
                        overflow: auto;
                    }
                    .table {
                        margin-bottom: 0;
                        width: 100%;
                    }
                    .table thead {
                        position: sticky;
                        top: 0;
                        z-index: 1;
                    }
                    .table thead th {
                        background-color: #e6ecff;
                        color: #3366ff;
                        font-weight: 500;
                        text-align: center;
                        vertical-align: middle;
                        white-space: nowrap;
                    }
                    .time-slot-label {
                        width: 100px;
                        background-color: #f8f9fa;
                        font-size: 0.875rem;
                        color: #555;
                        text-align: center;
                        vertical-align: middle;
                    }
                    .table thead th:first-child,
                    .table tbody td:first-child {
                        position: sticky;
                        left: 0;
                        z-index: 2;
                        background-color: inherit;
                    }
                    .table tbody td {
                        height: 30px; /* Reduced height to fit more rows */
                        vertical-align: middle;
                        cursor: pointer;
                    }
                    .table tbody td:hover {
                        background-color: #f0f0f0;
                    }
                    .employee-event {
                        font-size: 0.75rem; /* Smaller font size for events */
                        line-height: 1.2;
                        display: inline-block;
                        min-width: 100px;
                    }
                    .table tbody {
                        display: block;
                        overflow-y: auto;
                    }
                    .table thead, .table tbody tr {
                        display: table;
                        width: 100%;
                        table-layout: fixed;
                    }
                    /* Style for the services footer */
                    .services-footer {
                        border-top: 1px solid #ddd;
                        padding-top: 10px;
                    }
                </style>
            `;

            dayViewContainer.appendChild(newContent);

            // Filtering logic
            const searchInput = document.getElementById('categorySearchInput');
            searchInput.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase();
                const categoryTabs = document.querySelectorAll('.category-tab');

                categoryTabs.forEach(tab => {
                    const name = tab.getAttribute('data-name');
                    tab.style.display = name.includes(searchTerm) ? '' : 'none';
                });
            });

            // Add click event listeners to each time slot cell
            const timeSlotCells = document.querySelectorAll('.time-slot-cell');
            timeSlotCells.forEach(cell => {
                cell.addEventListener('click', function () {
                    const time = this.getAttribute('data-time');
                    const employee = this.getAttribute('data-employee');
                    const slotIndex = this.getAttribute('data-slot-index');

                    // Open the modal (referencing the existing modal in the HTML)
                    const modal = new bootstrap.Modal(document.getElementById('booking-add-modal'));
                    modal.show();

                    // Pre-fill modal fields
                    const modalTitle = document.getElementById('modal-title');
                    const startTimeInput = document.getElementById('timepicker1');
                    const endTimeInput = document.getElementById('timepicker2');
                    const eventTitleInput = document.getElementById('event-title');
                    const eventDateInput = document.getElementById('event-start-date');

                    modalTitle.textContent = `Add Event for ${employee}`;

                    // Convert 24-hour format to 12-hour format for the timepicker inputs
                    const [hour24, minute] = time.split(':').map(Number);
                    let hour12 = hour24 % 12;
                    if (hour12 === 0) hour12 = 12;
                    const period = hour24 < 12 ? 'AM' : 'PM';
                    const formattedTime = `${hour12}:${minute.toString().padStart(2, '0')} ${period}`;
                    startTimeInput.value = formattedTime;

                    // Calculate end time (15 minutes later)
                    let endHour24 = hour24;
                    let endMinute = minute + 15;
                    if (endMinute >= 60) {
                        endMinute -= 60;
                        endHour24 += 1;
                    }
                    let endHour12 = endHour24 % 12;
                    if (endHour12 === 0) endHour12 = 12;
                    const endPeriod = endHour24 < 12 ? 'AM' : 'PM';
                    const endFormattedTime = `${endHour12}:${endMinute.toString().padStart(2, '0')} ${endPeriod}`;
                    endTimeInput.value = endFormattedTime;

                    // Set event title to include employee name
                    eventTitleInput.value = `Event with ${employee}`;

                    // Set the date (using today's date; adjust as needed)
                    const today = new Date();
                    const formattedDate = `${today.getFullYear()}-${(today.getMonth() + 1).toString().padStart(2, '0')}-${today.getDate().toString().padStart(2, '0')}`;
                    eventDateInput.value = formattedDate;

                    // Handle form submission to add the event to the cell
                    const form = document.getElementById('form-event');
                    form.onsubmit = function (e) {
                        e.preventDefault();
                        const eventName = eventTitleInput.value;
                        const eventCategory = document.getElementById('event-category').value;
                        const eventLocation = document.getElementById('event-location').value;
                        const eventDescription = document.getElementById('event-description').value;

                        // Add the event to the clicked cell
                        cell.innerHTML = `
                            <div class="employee-event ${eventCategory} p-1 rounded">
                                <strong>${eventName}</strong><br>
                                ${eventDescription ? eventDescription : ''}
                            </div>
                        `;

                        // Close the modal
                        modal.hide();
                    };
                });
            });

            // Initialize Flatpickr for date and time inputs
            flatpickr('#event-start-date', {
                enableTime: false,
                dateFormat: 'Y-m-d',
            });

            flatpickr('#timepicker1', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'h:i K',
                defaultHour: 8,
            });

            flatpickr('#timepicker2', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'h:i K',
                defaultHour: 8,
                defaultMinute: 15,
            });
        });

        upcomingEvent(defaultEvents);
        /*Add new event*/
        // Form to add new event
        formEvent.addEventListener('submit', function (ev) {
            ev.preventDefault();
            var updatedTitle = document.getElementById("event-title").value;
            var updatedCategory = document.getElementById('event-category').value;
            var start_date = (document.getElementById("event-start-date").value).split("to");
            var updateStartDate = new Date(start_date[0].trim());

            var newdate = new Date(start_date[1]);
            newdate.setDate(newdate.getDate() + 1);

            var updateEndDate = (start_date[1]) ? newdate : '';

            var end_date = null;
            var event_location = document.getElementById("event-location").value;
            var eventDescription = document.getElementById("event-description").value;
            var eventid = document.getElementById("eventid").value;
            var all_day = false;
            if (start_date.length > 1) {
                var end_date = new Date(start_date[1]);
                end_date.setDate(end_date.getDate() + 1);
                start_date = new Date(start_date[0]);
                all_day = true;
            } else {
                var e_date = start_date;
                var start_time = (document.getElementById("timepicker1").value).trim();
                var end_time = (document.getElementById("timepicker2").value).trim();
                start_date = new Date(start_date + "T" + start_time);
                end_date = new Date(e_date + "T" + end_time);
            }
            var e_id = defaultEvents.length + 1;

            // validation
            if (forms[0].checkValidity() === false) {
                forms[0].classList.add('was-validated');
            } else {
                if (selectedEvent) {
                    selectedEvent.setProp("id", eventid);
                    selectedEvent.setProp("title", updatedTitle);
                    selectedEvent.setProp("classNames", [updatedCategory]);
                    selectedEvent.setStart(updateStartDate);
                    selectedEvent.setEnd(updateEndDate);
                    selectedEvent.setAllDay(all_day);
                    selectedEvent.setExtendedProp("description", eventDescription);
                    selectedEvent.setExtendedProp("location", event_location);
                    var indexOfSelectedEvent = defaultEvents.findIndex(function (x) {
                        return x.id == selectedEvent.id
                    });
                    if (defaultEvents[indexOfSelectedEvent]) {
                        defaultEvents[indexOfSelectedEvent].title = updatedTitle;
                        defaultEvents[indexOfSelectedEvent].start = updateStartDate;
                        defaultEvents[indexOfSelectedEvent].end = updateEndDate;
                        defaultEvents[indexOfSelectedEvent].allDay = all_day;
                        defaultEvents[indexOfSelectedEvent].className = updatedCategory;
                        defaultEvents[indexOfSelectedEvent].description = eventDescription;
                        defaultEvents[indexOfSelectedEvent].location = event_location;
                    }
                    calendar.render();
                    // default
                } else {
                    var newEvent = {
                        id: e_id,
                        title: updatedTitle,
                        start: start_date,
                        end: end_date,
                        allDay: all_day,
                        className: updatedCategory,
                        description: eventDescription,
                        location: event_location
                    };
                    calendar.addEvent(newEvent);
                    defaultEvents.push(newEvent);
                }
                addEvent.hide();
                upcomingEvent(defaultEvents);
            }
        });

        document.getElementById("btn-delete-event").addEventListener("click", function (e) {
            if (selectedEvent) {
                for (var i = 0; i < defaultEvents.length; i++) {
                    if (defaultEvents[i].id == selectedEvent.id) {
                        defaultEvents.splice(i, 1);
                        i--;
                    }
                }
                upcomingEvent(defaultEvents);
                selectedEvent.remove();
                selectedEvent = null;
                addEvent.hide();
            }
        });
        document.getElementById("btn-new-event").addEventListener("click", function (e) {
            flatpicekrValueClear();
            flatPickrInit();
            addNewEvent();
            document.getElementById("edit-event-btn").setAttribute("data-id", "new-event");
            document.getElementById('edit-event-btn').click();
            document.getElementById("edit-event-btn").setAttribute("hidden", true);
        });
    });


    function flatPickrInit() {
        var config = {
            enableTime: true,
            noCalendar: true,
        };
        var date_range = flatpickr(
            start_date, {
                enableTime: false,
                mode: "range",
                minDate: "today",
                onChange: function (selectedDates, dateStr, instance) {
                    var date_range = dateStr;
                    var dates = date_range.split("to");
                    if (dates.length > 1) {
                        document.getElementById('event-time').setAttribute("hidden", true);
                    } else {
                        document.getElementById("timepicker1").parentNode.classList.remove("d-none");
                        document.getElementById("timepicker1").classList.replace("d-none", "d-block");
                        document.getElementById("timepicker2").parentNode.classList.remove("d-none");
                        document.getElementById("timepicker2").classList.replace("d-none", "d-block");
                        document.getElementById('event-time').removeAttribute("hidden");
                    }
                },
            });
        flatpickr(timepicker1, config);
        flatpickr(timepicker2, config);

    }

    function flatpicekrValueClear() {
        start_date.flatpickr().clear();
        timepicker1.flatpickr().clear();
        timepicker2.flatpickr().clear();
    }


    function eventClicked() {
        document.getElementById('form-event').classList.add("view-event");
        document.getElementById("event-title").classList.replace("d-block", "d-none");
        document.getElementById("event-category").classList.replace("d-block", "d-none");
        document.getElementById("event-start-date").parentNode.classList.add("d-none");
        document.getElementById("event-start-date").classList.replace("d-block", "d-none");
        document.getElementById('event-time').setAttribute("hidden", true);
        document.getElementById("timepicker1").parentNode.classList.add("d-none");
        document.getElementById("timepicker1").classList.replace("d-block", "d-none");
        document.getElementById("timepicker2").parentNode.classList.add("d-none");
        document.getElementById("timepicker2").classList.replace("d-block", "d-none");
        document.getElementById("event-location").classList.replace("d-block", "d-none");
        document.getElementById("event-description").classList.replace("d-block", "d-none");
        document.getElementById("event-start-date-tag").classList.replace("d-none", "d-block");
        document.getElementById("event-timepicker1-tag").classList.replace("d-none", "d-block");
        document.getElementById("event-timepicker2-tag").classList.replace("d-none", "d-block");
        document.getElementById("event-location-tag").classList.replace("d-none", "d-block");
        document.getElementById("event-description-tag").classList.replace("d-none", "d-block");
        document.getElementById('btn-save-event').setAttribute("hidden", true);
    }

    function editEvent(data) {
        var data_id = data.getAttribute("data-id");
        if (data_id == 'new-event') {
            document.getElementById('modal-title').innerHTML = "";
            document.getElementById('modal-title').innerHTML = "Add Event";
            document.getElementById("btn-save-event").innerHTML = "Add Event";
            eventTyped();
        } else if (data_id == 'edit-event') {
            data.innerHTML = "Cancel";
            data.setAttribute("data-id", 'cancel-event');
            document.getElementById("btn-save-event").innerHTML = "Update Event";
            data.removeAttribute("hidden");
            eventTyped();
        } else {
            data.innerHTML = "Edit";
            data.setAttribute("data-id", 'edit-event');
            eventClicked();
        }
    }

    function eventTyped() {
        document.getElementById('form-event').classList.remove("view-event");
        document.getElementById("event-title").classList.replace("d-none", "d-block");
        document.getElementById("event-category").classList.replace("d-none", "d-block");
        document.getElementById("event-start-date").parentNode.classList.remove("d-none");
        document.getElementById("event-start-date").classList.replace("d-none", "d-block");
        document.getElementById("timepicker1").parentNode.classList.remove("d-none");
        document.getElementById("timepicker1").classList.replace("d-none", "d-block");
        document.getElementById("timepicker2").parentNode.classList.remove("d-none");
        document.getElementById("timepicker2").classList.replace("d-none", "d-block");
        document.getElementById("event-location").classList.replace("d-none", "d-block");
        document.getElementById("event-description").classList.replace("d-none", "d-block");
        document.getElementById("event-start-date-tag").classList.replace("d-block", "d-none");
        document.getElementById("event-timepicker1-tag").classList.replace("d-block", "d-none");
        document.getElementById("event-timepicker2-tag").classList.replace("d-block", "d-none");
        document.getElementById("event-location-tag").classList.replace("d-block", "d-none");
        document.getElementById("event-description-tag").classList.replace("d-block", "d-none");
        document.getElementById('btn-save-event').removeAttribute("hidden");
    }

    // upcoming Event
    function upcomingEvent(a) {
        a.sort(function (o1, o2) {
            return (new Date(o1.start)) - (new Date(o2.start));
        });
        document.getElementById("upcoming-event-list").innerHTML = null;
        Array.from(a).forEach(function (element) {
            var title = element.title;
            if (element.end) {
                endUpdatedDay = new Date(element.end);
                var updatedDay = endUpdatedDay.setDate(endUpdatedDay.getDate() - 1);
            }
            var e_dt = updatedDay ? updatedDay : undefined;
            if (e_dt == "Invalid Date" || e_dt == undefined) {
                e_dt = null;
            } else {
                const newDate = new Date(e_dt).toLocaleDateString('en', { year: 'numeric', month: 'numeric', day: 'numeric' });
                e_dt = new Date(newDate)
                .toLocaleDateString("en-GB", {
                    day: "numeric",
                    month: "short",
                    year: "numeric",
                })
                .split(" ")
                .join(" ");
            }
            var st_date = element.start ? str_dt(element.start) : null;
            var ed_date = updatedDay ? str_dt(updatedDay) : null;
            if (st_date === ed_date) {
                e_dt = null;
            }
            var startDate = element.start;
            if (startDate === "Invalid Date" || startDate === undefined) {
                startDate = null;
            } else {
                const newDate = new Date(startDate).toLocaleDateString('en', { year: 'numeric', month: 'numeric', day: 'numeric' });
                startDate = new Date(newDate)
                .toLocaleDateString("en-GB", {
                    day: "numeric",
                    month: "short",
                    year: "numeric",
                })
                .split(" ")
                .join(" ");
            }

            var end_dt = (e_dt) ? " to " + e_dt : '';
            var category = (element.className).split("-");
            var description = (element.description) ? element.description : "";
            var e_time_s = tConvert(getTime(element.start));
            var e_time_e = tConvert(getTime(updatedDay));
            if (e_time_s == e_time_e) {
                var e_time_s = "Full day event";
                var e_time_e = null;
            }
            var e_time_e = (e_time_e) ? " to " + e_time_e : "";

            u_event = "<div class='card mb-3'>\
                            <div class='card-body'>\
                                <div class='d-flex mb-3'>\
                                    <div class='flex-grow-1'><i class='mdi mdi-checkbox-blank-circle me-2 text-" + category[1] + "'></i><span class='fw-medium'>" + startDate + end_dt + " </span></div>\
                                    <div class='flex-shrink-0'><small class='badge bg-primary-subtle text-primary ms-auto'>" + e_time_s + e_time_e + "</small></div>\
                                </div>\
                                <h6 class='card-title fs-16'> " + title + "</h6>\
                                <p class='text-muted text-truncate-two-lines mb-0'> " + description + "</p>\
                            </div>\
                        </div>";
            document.getElementById("upcoming-event-list").innerHTML += u_event;
        });
    };

    function getTime(params) {
        params = new Date(params);
        if (params.getHours() != null) {
            var hour = params.getHours();
            var minute = (params.getMinutes()) ? params.getMinutes() : 0;
            return hour + ":" + minute;
        }
    }

    function tConvert(time) {
        var t = time.split(":");
        var hours = t[0];
        var minutes = t[1];
        var newformat = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        return (hours + ':' + minutes + ' ' + newformat);
    }

    var str_dt = function formatDate(date) {
        var monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        var d = new Date(date),
            month = '' + monthNames[(d.getMonth())],
            day = '' + d.getDate(),
            year = d.getFullYear();
        if (month.length < 2)
            month = '0' + month;
        if (day.length < 2)
            day = '0' + day;
        return [day + " " + month, year].join(',');
    };


</script>
@endsection
