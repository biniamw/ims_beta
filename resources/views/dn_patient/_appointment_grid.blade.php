@php
    $scheds = 0;
    $checkins = 0;
    $compl = 0;
    $expd = 0;
    $maxApptCount = 4;

    // Assuming $row is passed to the Blade view from the controller
    $apptRows = collect($employee->nurseAppointments ?? [])->concat($employee->doctorAppointments ?? []);
    $totRows = $apptRows->count();
@endphp

<div class="row">
    <div class="col">
        <div class="row">
            @foreach($apptRows as $index => $item)
                @php
                    $apptNo = $item['appointment_no'];
                    // Assuming setColoredStatus, appointment_status, and appointment_type are available as Blade directives or helper functions
                    // For example, you might have a Blade directive @setColoredStatus($status, $map)
                    // $apptStatus = '<b>' . setColoredStatus($item['status'], $appointment_status[$item['status']]) . '</b>';
                    // $apptType = '<b>' . setColoredStatus($item['appointment_type'], $appointment_type[$item['appointment_type']]) . '</b>';
                    $apptStatus = '<b>' . config('dn_options.appointment_status.').$item['status'] . '</b>';
                    $apptType = '<b>' . config('dn_options.appointment_type.').$item['appointment_type'] . '</b>';

                    $f_name = $item['patient']['first_name'] ?? '';
                    $m_name = $item['patient']['middle_name'] ?? '';
                    $l_name = $item['patient']['last_name'] ?? '';
                    $fullName = implode(' ', array_filter([$f_name, $m_name, $l_name]));

                    $phone = '';
                    if (isset($item['patient'])) {
                        $phone = $item['patient']['phone_no1'] ?? ($item['patient']['phone_no2'] ?? '');
                    }

                    $qNo = ($item['queue'] ?? null) && $item['status'] != config('dn_constants.rescheduled_appointment_status')
                        ? $item['queue']['queue_no'] : 'N/A';
                    $qFor = $item['queue']['queue_for'] ?? null;
                    $queueFor = $qFor && $item['status'] != config('dn_constants.rescheduled_appointment_status')
                        ? config('dn_options.queue_for.').$qFor : 'N/A';
                @endphp

                <div class="col-md-3 col-lg-3 col-xl-3 col-xxl-2 @if($index > $maxApptCount - 1) more{{ $employee['id'] }} d-none @endif">
                    <a href="javascript:void(0)" data-id="{{ $item['id'] }}" class="appointmentInfoButton" title="View info">
                        <div class="card text-dark border-primary">
                            <div class="card-body" style="font-size: 10px; padding: 0.5rem !important;">
                                {{ $apptNo }}&nbsp;&nbsp;|&nbsp;&nbsp;
                                <u>{!! $apptStatus !!}</u>
                                <br/>
                                {{ $fullName }}<br/>
                                {{ $phone }}&nbsp;&nbsp;|&nbsp;&nbsp;
                                Q# <b style="font-weight: bold;">{{ $qNo }}</b>
                                <br>Queue for: <b style="font-weight: bold;">{{ $queueFor }}</b>
                                &nbsp;&nbsp;|&nbsp;&nbsp;
                                {!! $apptType !!}
                            </div>
                        </div>
                    </a>
                </div>

                @php
                    if ($item['status'] == config('dn_constants.scheduled_appointment_status') ||
                        $item['status'] == config('dn_constants.rescheduled_appointment_status')) {
                        $scheds++;
                    }
                    if ($item['status'] == config('dn_constants.checked_in_appointment_status')) {
                        $checkins++;
                    }
                    if ($item['status'] == config('dn_constants.completed_appointment_status')) {
                        $compl++;
                    }
                    if ($item['status'] == config('dn_constants.expired_appointment_status')) {
                        $expd++;
                    }
                @endphp
            @endforeach
        </div>
    </div>

    <div class="col-1 text-right" style="padding-left: 0px;">
        @if($totRows > $maxApptCount)
            <button type="button" id="more{{ $employee->id }}" class="btn btn-link btn-sm moreOrLessButton text-bold" data-id="{{ $employee->id }}">
                + more
            </button>
        @endif
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-6">
        <small>
            <b>{{ $scheds }}</b> re/Scheduled,
            <b>{{ $checkins }}</b> Checked-in,
            <b>{{ $compl }}</b> Completed,
            <b>{{ $expd }}</b> Expired
        </small>
    </div>
</div>
