@extends('layouts.app')
@section('title', 'Attendance')
@section('page-title', 'Attendance')

@section('content')

{{-- Controls --}}
<div class="filters-bar" style="flex-wrap:wrap;gap:10px">
  <form method="GET" action="{{ route('attendance.index') }}" style="display:flex;gap:10px;align-items:center">
    <label for="att-date" class="form-label" style="margin:0;white-space:nowrap">Date:</label>
    <input id="att-date" class="form-control" type="date"
           name="date" value="{{ $date->toDateString() }}"
           max="{{ now()->toDateString() }}"
           onchange="this.form.submit()"
           style="width:160px"
           aria-label="Select attendance date">
    <select class="form-select" name="class" onchange="this.form.submit()" aria-label="Filter by class" style="width:140px">
      <option value="">All Classes</option>
      @foreach($classes as $cls)
        <option value="{{ $cls }}" @selected(request('class') === $cls)>Class {{ $cls }}</option>
      @endforeach
    </select>
  </form>

  {{-- Bulk mark --}}
  <div style="margin-left:auto;display:flex;gap:8px">
    <form method="POST" action="{{ route('attendance.markAll') }}">
      @csrf
      <input type="hidden" name="date" value="{{ $date->toDateString() }}">
      <button type="submit" name="status" value="Present" class="btn btn-success btn-sm">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        All Present
      </button>
    </form>
    <form method="POST" action="{{ route('attendance.markAll') }}">
      @csrf
      <input type="hidden" name="date" value="{{ $date->toDateString() }}">
      <button type="submit" name="status" value="Absent" class="btn btn-danger btn-sm">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        All Absent
      </button>
    </form>
  </div>
</div>

{{-- Date summary bar --}}
<div style="display:flex;align-items:center;gap:12px;margin-bottom:18px">
  <div style="font-size:15px;font-weight:700">{{ $date->format('l, d F Y') }}</div>
  @php
    $totalPresent = $attendanceToday->where('status','Present')->count();
    $total = $students->count();
    $pctPresent = $total ? round($totalPresent / $total * 100) : 0;
  @endphp
  <x-badge color="{{ $pctPresent >= 90 ? 'green' : ($pctPresent >= 75 ? 'blue' : 'amber') }}">
    {{ $totalPresent }} / {{ $total }} Present ({{ $pctPresent }}%)
  </x-badge>
  @if($date->isToday())
    <x-badge color="blue">Today</x-badge>
  @elseif($date->isPast())
    <x-badge color="gray">Past Record</x-badge>
  @endif
</div>

{{-- Attendance Form --}}
<form method="POST" action="{{ route('attendance.store') }}" novalidate>
  @csrf
  <input type="hidden" name="date" value="{{ $date->toDateString() }}">

  @error('date')
    <x-alert type="error">{{ $message }}</x-alert>
  @enderror
  @error('attendance')
    <x-alert type="error">{{ $message }}</x-alert>
  @enderror

  <div class="card">
    <div class="card-header">
      <div class="card-title">
        Mark Attendance
        <span style="font-size:12px;font-weight:400;color:var(--muted);margin-left:8px">{{ $total }} students</span>
      </div>
      <button type="submit" class="btn btn-primary btn-sm">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
        Save Attendance
      </button>
    </div>

    <div class="table-wrap">
      @if($students->isEmpty())
        <div class="empty-state">
          <div class="empty-state-icon">📅</div>
          <h3>No active students</h3>
          <p><a href="{{ route('students.create') }}" style="color:var(--primary)">Add students</a> to start marking attendance.</p>
        </div>
      @else
      <table aria-label="Attendance sheet for {{ $date->format('d M Y') }}">
        <thead>
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>This Month</th>
            <th>Overall %</th>
            <th>Status</th>
            <th>Remarks</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $student)
          @php
            $rec      = $attendanceToday->get($student->id);
            $curStat  = $rec?->status ?? 'Present';
            $monthSum = $summary->get($student->id);
            $monthPct = $monthSum ? round($monthSum->present / $monthSum->total * 100) : null;
            $overall  = $student->attendance_percentage;
          @endphp
          <tr>
            <td>
              <div class="student-cell">
                <x-avatar :initials="$student->initials" :id="$student->id" />
                <div>
                  <div class="student-name">{{ e($student->full_name) }}</div>
                  <div class="student-meta">{{ $student->roll_number }}</div>
                </div>
              </div>
            </td>
            <td><x-badge color="blue">{{ $student->class }}</x-badge></td>
            <td>
              @if($monthSum)
                <x-badge color="{{ $monthPct >= 90 ? 'green' : ($monthPct >= 75 ? 'blue' : 'amber') }}">
                  {{ $monthPct }}%
                </x-badge>
                <span style="font-size:11px;color:var(--muted);margin-left:4px">
                  {{ $monthSum->present }}/{{ $monthSum->total }}d
                </span>
              @else
                <span style="color:var(--muted)">—</span>
              @endif
            </td>
            <td>
              @if($overall > 0)
                <x-progress-bar :value="$overall" />
              @else
                <span style="color:var(--muted)">No data</span>
              @endif
            </td>
            <td>
              {{-- Radio group styled as badge buttons --}}
              <div class="att-radio-group" style="display:flex;gap:5px" role="group" aria-label="Attendance status for {{ $student->full_name }}">
                @foreach(['Present','Absent','Late','Excused'] as $status)
                @php
                  $uid = 'att_' . $student->id . '_' . $status;
                  $colors = ['Present'=>'badge-green','Absent'=>'badge-red','Late'=>'badge-amber','Excused'=>'badge-teal'];
                  $isActive = $curStat === $status;
                @endphp
                <input type="radio"
                       id="{{ $uid }}"
                       name="attendance[{{ $student->id }}]"
                       value="{{ $status }}"
                       @checked($isActive)
                       style="position:absolute;opacity:0;width:0;height:0"
                       aria-label="{{ $status }}">
                <label for="{{ $uid }}" style="cursor:pointer">
                  <span class="badge status-lbl {{ $isActive ? $colors[$status] : 'badge-gray' }}"
                        style="{{ $isActive ? '' : 'opacity:0.4' }};transition:all 0.15s;user-select:none">
                    {{ $status }}
                  </span>
                </label>
                @endforeach
              </div>
            </td>
            <td>
              <input class="form-control"
                     type="text"
                     name="remarks[{{ $student->id }}]"
                     value="{{ e($rec?->remarks ?? '') }}"
                     placeholder="Optional note…"
                     style="min-width:130px;padding:5px 10px;font-size:12.5px"
                     aria-label="Remarks for {{ $student->full_name }}">
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
          Save for {{ $date->format('d M Y') }}
        </button>
      </div>
      @endif
    </div>
  </div>
</form>

@push('scripts')
<script>
  // Re-apply attendance radio styles on page load
  styleAttendanceRadios();
</script>
@endpush
@endsection
