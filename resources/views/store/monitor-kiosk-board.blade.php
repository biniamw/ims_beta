@php
    $statusClass = function ($statusName) {
        $slug = \Illuminate\Support\Str::slug($statusName ?: 'Booked');
        return [
            'booked' => 'booked',
            'confirmed' => 'confirmed',
            'checked-in' => 'checked-in',
            'waiting-for-therapist' => 'waiting-therapist',
            'waiting-therapist' => 'waiting-therapist',
            'in-service' => 'in-service',
            'service-completed' => 'service-completed',
            'ready-for-payment' => 'ready-payment',
            'ready-payment' => 'ready-payment',
            'invoice-generated' => 'invoice-generated',
            'partially-paid' => 'partially-paid',
            'paid' => 'paid',
            'closed' => 'closed',
            'cancelled' => 'cancelled',
            'no-show' => 'no-show',
        ][$slug] ?? 'booked';
    };

    $selectionLabel = function ($mode) {
        return $mode === 'assignment' ? 'A' : ($mode === 'request' ? 'R' : 'N/A');
    };

    $colStyle = function ($categoryId) use ($styles) {
        $s = $styles[$categoryId % count($styles)];
        return 'background:' . $s['bg'] . ';border-color:' . $s['border'] . ';';
    };

    $bothFrontdeskSections = $showSpa && $showSalon;
@endphp

{{-- ================= FRONTDESK PANE ================= --}}
<div class="monitor-pane" id="monitor-pane-frontdesk">
    @if(!$showSpa && !$showSalon)
        <div class="monitor-empty">No sections enabled for this device.</div>
    @endif

    @if($bothFrontdeskSections)
        <div class="monitor-category-tabs" data-tab-group="frontdesk">
            <button type="button" class="monitor-category-tab" data-section="spa">Spa</button>
            <button type="button" class="monitor-category-tab" data-section="salon">Salon</button>
        </div>
    @endif

    @if($showSpa)
        <div class="monitor-grid-section" data-section="spa">
            <h2 class="monitor-section-title">Spa</h2>
            <div class="monitor-grid-shell">
                <table class="monitor-grid-table">
                    <thead>
                        <tr>
                            <th class="monitor-time-cell">Time</th>
                            @foreach($catagories_spa as $category)
                                <th style="{{ $colStyle($category->id) }}">{{ $category->Name ?? $category->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($timeline as $slot)
                            <tr>
                                <td class="monitor-time-cell">{{ $slot['time'] }}</td>
                                @foreach($catagories_spa as $category)
                                    <td style="{{ $colStyle($category->id) }}">
                                        @php $events = $bookingGrid->get($slot['key'] . '_' . $category->id, collect()); @endphp
                                        @foreach($events->unique('booking_id') as $event)
                                            @php $slug = $statusClass($event['status_name'] ?? 'Booked'); @endphp
                                            <div class="monitor-booking-card {{ $slug }}">
                                                <div class="header-line">
                                                    <span class="code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                    <span class="status-text {{ $slug }}">{{ $event['status_name'] ?? 'Booked' }}</span>
                                                </div>
                                                <span class="client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                <div class="meta-line">
                                                    <span>{{ $event['service_name'] ?? '' }}</span>
                                                    <span>{{ $event['display_time'] ?? '' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($showSalon)
        <div class="monitor-grid-section" data-section="salon">
            <h2 class="monitor-section-title">Salon</h2>
            <div class="monitor-grid-shell">
                <table class="monitor-grid-table">
                    <thead>
                        <tr>
                            <th class="monitor-time-cell">Time</th>
                            @foreach($catagories_salon as $category)
                                <th style="{{ $colStyle($category->id) }}">{{ $category->Name ?? $category->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($timeline as $slot)
                            <tr>
                                <td class="monitor-time-cell">{{ $slot['time'] }}</td>
                                @foreach($catagories_salon as $category)
                                    <td style="{{ $colStyle($category->id) }}">
                                        @php $events = $bookingGrid->get($slot['key'] . '_' . $category->id, collect()); @endphp
                                        @foreach($events->unique('booking_id') as $event)
                                            @php $slug = $statusClass($event['status_name'] ?? 'Booked'); @endphp
                                            <div class="monitor-booking-card {{ $slug }}">
                                                <div class="header-line">
                                                    <span class="code">{{ $event['booking_code'] ?? 'Booking' }}</span>
                                                    <span class="status-text {{ $slug }}">{{ $event['status_name'] ?? 'Booked' }}</span>
                                                </div>
                                                <span class="client-name">{{ $event['client_name'] ?? 'Client' }}</span>
                                                <div class="meta-line">
                                                    <span>{{ $event['service_name'] ?? '' }}</span>
                                                    <span>{{ $event['display_time'] ?? '' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

{{-- ================= ASSIGNMENT PANE ================= --}}
<div class="monitor-pane" id="monitor-pane-assignment">
    <h2 class="monitor-section-title">Customer Assignment — {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</h2>
    @if($assignmentCustomers->isEmpty())
        <div class="monitor-empty">No confirmed/checked-in bookings for this date.</div>
    @else
        <table class="monitor-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Service</th>
                    <th>Time</th>
                    <th>Ticket</th>
                    <th>Therapist</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignmentCustomers as $row)
                    <tr>
                        <td>{{ $row->is_child ? '' : $row->parent_row_number }}</td>
                        <td>{{ $row->is_child ? 'Same client' : ($row->booking_code_display ?: '—') }}</td>
                        <td>{{ $row->type_label }}</td>
                        <td>{{ $row->service_name ?: 'N/A' }}</td>
                        <td>{{ $row->service_time ? \Carbon\Carbon::parse($row->service_time)->format('g:i A') : 'N/A' }}</td>
                        <td>{{ $row->ticket_no ?: 'N/A' }}</td>
                        <td>
                            @if($row->therapist_name)
                                <span class="monitor-avatar-dot">{{ strtoupper(substr($row->therapist_name, 0, 1)) }}</span>{{ $row->therapist_name }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td><span class="monitor-status-badge {{ $statusClass($row->status_name ?: 'Booked') }}">{{ $row->status_name ?: 'Booked' }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- ================= THERAPIST PANE ================= --}}
<div class="monitor-pane" id="monitor-pane-therapist">
    @if($showSpa && $showSalon)
        <div class="monitor-category-tabs" data-tab-group="therapist">
            <button type="button" class="monitor-category-tab" data-section="spa">Spa</button>
            <button type="button" class="monitor-category-tab" data-section="salon">Salon</button>
        </div>
    @endif

    @if($showSpa)
        <div class="monitor-grid-section" data-section="spa">
            <h2 class="monitor-section-title">Therapist Timing — Spa</h2>
            @if($therapistTimingSpa->isEmpty())
                <div class="monitor-empty">No Spa therapists found.</div>
            @else
                <table class="monitor-table">
                    <thead>
                        <tr>
                            <th>Therapist</th>
                            <th>Category</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                            <th>Status</th>
                            <th>Services Today</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($therapistTimingSpa as $row)
                            <tr>
                                <td><span class="monitor-avatar-dot">{{ strtoupper(substr($row->fullname ?? 'T', 0, 1)) }}</span>{{ $row->fullname }}</td>
                                <td>{{ $row->category_group_name }}</td>
                                <td>{{ $row->punch_in_time ? \Carbon\Carbon::parse($row->punch_in_time)->format('g:i A') : '-' }}</td>
                                <td>{{ $row->punch_out_time ? \Carbon\Carbon::parse($row->punch_out_time)->format('g:i A') : '-' }}</td>
                                <td><span class="monitor-status-badge {{ $row->selection_mode === 'assignment' ? 'in-service' : ($row->selection_mode === 'request' ? 'confirmed' : 'booked') }}">{{ $selectionLabel($row->selection_mode) }}</span></td>
                                <td>{{ $row->service_count > 0 ? $row->service_count : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif

    @if($showSalon)
        <div class="monitor-grid-section" data-section="salon">
            <h2 class="monitor-section-title">Therapist Timing — Salon</h2>
            @if($therapistTimingSalon->isEmpty())
                <div class="monitor-empty">No Salon therapists found.</div>
            @else
                <table class="monitor-table">
                    <thead>
                        <tr>
                            <th>Therapist</th>
                            <th>Category</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                            <th>Status</th>
                            <th>Services Today</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($therapistTimingSalon as $row)
                            <tr>
                                <td><span class="monitor-avatar-dot">{{ strtoupper(substr($row->fullname ?? 'T', 0, 1)) }}</span>{{ $row->fullname }}</td>
                                <td>{{ $row->category_group_name }}</td>
                                <td>{{ $row->punch_in_time ? \Carbon\Carbon::parse($row->punch_in_time)->format('g:i A') : '-' }}</td>
                                <td>{{ $row->punch_out_time ? \Carbon\Carbon::parse($row->punch_out_time)->format('g:i A') : '-' }}</td>
                                <td><span class="monitor-status-badge {{ $row->selection_mode === 'assignment' ? 'in-service' : ($row->selection_mode === 'request' ? 'confirmed' : 'booked') }}">{{ $selectionLabel($row->selection_mode) }}</span></td>
                                <td>{{ $row->service_count > 0 ? $row->service_count : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif
</div>
