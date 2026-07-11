<div class="card-datatable commission-table-shell">
  <input type="hidden" id="active_month" value="{{ $active_month->format('Y-m') }}">
<input type="hidden" id="ethiopian_today" value="{{ $currentEthiopianFullDate }}">

    <table id="commission_table_main" class="table table-striped table-hover table-bordered preserve-case" width="100%">
        <thead>
            <tr>
                <th style="width:50px;">#</th>
                <th style="width:150px;">Employees</th>
                    @foreach ($dates as $d)
                        <th style="text-align:center;" data-full-date="{{ $d['full_date'] }}">
                            <div>{{ $d['day'] }}</div>
                            <div style="font-size:10px; color:#555;">{{ $d['month'] }}</div>
                        </th>
                    @endforeach
                <th style="width:100px;">Action</th>
            </tr>
        </thead>

<tbody>
    @foreach ($employees as $index => $employee)
       <tr data-employee-id="{{ $employee->id }}">
            <td>{{ $index + 1 }}</td>
            <td>{{ $employee->fullname }}</td>

            {{-- 1. Daily Status Cells --}}
            @foreach ($dates as $d)
                <td style="text-align:center; vertical-align: middle;" class="commission-cell">
                    @php
                        $status = $commissionMap[$employee->id][$d['full_date']] ?? null;
                    @endphp

                    @if ($status)
                        <a class="info_commision"
                           style="cursor:default;"
                           {{-- onclick="event.stopPropagation(); terapist_info('{{ $employee->id }}', '{{ $d['full_date'] }}')" --}}
                           >

                            @if($status === 'approved')
                                {{-- Status 15: Success Green --}}
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#28a745;" title="Approved"></i>

                            @elseif($status === 'verified')
                                {{-- Status 2: Purple --}}
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#7367f0;" title="Verified"></i>
                            @elseif($status === 'void')
                                {{-- Status 2: Purple --}}
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#f06767;" title="Verified"></i>
                            @elseif($status === 'draft')
                                {{-- Status 2: Purple --}}
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#828687;" title="Verified"></i>
                            @elseif($status === 'pending')
                                {{-- Status 1: Pending Yellow --}}
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#ff9f43;" title="Pending"></i>
                            @else
                                {{-- All others: Warning Orange (But using Check Icon as requested) --}}
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#ff9f43;" title="Pending/Warning"></i>
                            @endif
                        </a>
                    @endif
                </td>
            @endforeach {{-- End of Dates Loop --}}

            {{-- 2. General Action Column --}}
            <td style="text-align:center;">
              <a class="info_commision"
                href="javascript:void(0)"
                onclick="
                  event.stopPropagation();
                  /* Manually swap the focus class */
                  $('#commission_table_main tbody tr').removeClass('classic-focus');
                  $(this).closest('tr').addClass('classic-focus');
                  /* Call your existing function */
                  terapist_info('{{ $employee->id }}', '{{ $currentEthiopianFullDate }}');
                ">
                  <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
              </a>
            </td>
        </tr>
    @endforeach
</tbody>

    </table>
</div>
