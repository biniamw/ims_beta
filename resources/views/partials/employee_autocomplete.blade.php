@forelse ($employees as $employee)
<a href="javascript:void(0)"
   class="list-group-item list-group-item-action"
   onclick="selectEmployee('{{ $employee->id }}', '{{ $employee->name }}')">
    <strong>{{ $employee->name }}</strong><br>
    <small class="text-muted">ID: {{ $employee->EmployeeID}}</small>
</a>
@empty
<div class="list-group-item text-muted">
    No employees found
</div>
@endforelse
