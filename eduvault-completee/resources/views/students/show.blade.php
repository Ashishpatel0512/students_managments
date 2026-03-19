@extends('layouts.app')
@section('title', $student->full_name)
@section('page-title', $student->full_name)

@section('topbar-actions')
<a href="{{ route('students.edit', $student) }}" class="btn btn-outline btn-sm">
  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
  Edit
</a>
@endsection

@section('content')
@php
  $avg = $student->average_grade;
  $att = $student->attendance_percentage;
  $gl  = $student->grade_label;
@endphp

<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="{{ route('students.index') }}">Students</a>
  <span>›</span>
  <span aria-current="page">{{ e($student->full_name) }}</span>
</nav>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

  {{-- LEFT --}}
  <div>
    {{-- Profile header --}}
    <div class="card" style="margin-bottom:20px">
      <div class="profile-header">
        <x-avatar :initials="$student->initials" :id="$student->id" size="lg" />
        <div>
          <div class="profile-name">{{ e($student->full_name) }}</div>
          <div class="profile-meta">
            {{ e($student->roll_number) }} · Class {{ $student->class }} · {{ $student->gender }}
          </div>
          <div class="profile-tags" style="margin-top:10px">
            @if($student->status === 'Active')
              <x-badge color="green">Active</x-badge>
            @elseif($student->status === 'On Leave')
              <x-badge color="amber">On Leave</x-badge>
            @else
              <x-badge color="gray">Inactive</x-badge>
            @endif
            <x-badge color="blue">{{ $student->class }}</x-badge>
            <x-badge color="gray">{{ $student->gender }}</x-badge>
          </div>
        </div>
      </div>

      {{-- Info grid --}}
      <div class="info-grid" role="list">
        <div class="info-cell" role="listitem">
          <div class="info-label">Email</div>
          <div class="info-value">
            @if($student->email)
              <a href="mailto:{{ $student->email }}" style="color:var(--primary)">{{ e($student->email) }}</a>
            @else — @endif
          </div>
        </div>
        <div class="info-cell" role="listitem">
          <div class="info-label">Contact</div>
          <div class="info-value">
            @if($student->contact)
              <a href="tel:{{ $student->contact }}" style="color:var(--primary)">{{ e($student->contact) }}</a>
            @else — @endif
          </div>
        </div>
        <div class="info-cell" role="listitem">
          <div class="info-label">Parent / Guardian</div>
          <div class="info-value">{{ e($student->parent_name) ?: '—' }}</div>
        </div>
        <div class="info-cell" role="listitem">
          <div class="info-label">Date of Birth</div>
          <div class="info-value">
            {{ $student->dob ? $student->dob->format('d M Y') . ' (' . $student->dob->age . ' yrs)' : '—' }}
          </div>
        </div>
        <div class="info-cell" style="grid-column:1/-1" role="listitem">
          <div class="info-label">Address</div>
          <div class="info-value">{{ e($student->address) ?: '—' }}</div>
        </div>
      </div>

      {{-- Performance metrics --}}
      <div class="perf-grid">
        <div class="perf-box">
          <div class="perf-value" style="color:var(--primary)">{{ $avg }}%</div>
          <div class="perf-label">Avg Grade</div>
        </div>
        <div class="perf-box">
          <div class="perf-value" style="color:{{ $att >= 75 ? 'var(--success)' : 'var(--danger)' }}">{{ $att }}%</div>
          <div class="perf-label">Attendance</div>
        </div>
        <div class="perf-box">
          <div class="perf-value" style="color:var(--warning)">{{ $gl }}</div>
          <div class="perf-label">Overall Grade</div>
        </div>
      </div>
    </div>

    {{-- Grades breakdown --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">Academic Performance</div>
        <a href="{{ route('grades.index') }}" class="btn btn-ghost btn-sm">View All Grades →</a>
      </div>
      @forelse($student->grades->sortBy('subject') as $grade)
        <div class="subject-row">
          <div class="subject-name">{{ $grade->subject }}</div>
          <div class="subject-bar">
            <x-progress-bar :value="$grade->score" :label="false" />
          </div>
          <div class="subject-score">{{ $grade->score }}%</div>
          <x-grade-chip :score="$grade->score" />
          <x-badge color="gray" style="margin-left:6px;font-size:11px">{{ $grade->term }}</x-badge>
        </div>
      @empty
        <div style="padding:20px;color:var(--muted);font-size:13px">No grade records yet.</div>
      @endforelse
    </div>
  </div>

  {{-- RIGHT --}}
  <div>
    {{-- Recent Attendance --}}
    <div class="card" style="margin-bottom:14px">
      <div class="card-header">
        <div class="card-title">Attendance</div>
        <a href="{{ route('attendance.index') }}" class="btn btn-ghost btn-sm">Mark →</a>
      </div>
      <div class="card-body">
        @if($student->attendance->isEmpty())
          <p style="color:var(--muted);font-size:13px">No attendance records yet.</p>
        @else
          <div style="display:flex;flex-wrap:wrap;gap:4px" role="list" aria-label="Recent attendance">
            @foreach($student->attendance->take(35) as $rec)
            @php
              $cls = match($rec->status) { 'Present'=>'att-P','Absent'=>'att-A','Late'=>'att-L',default=>'att-E' };
              $sym = match($rec->status) { 'Present'=>'P','Absent'=>'A','Late'=>'L',default=>'E' };
            @endphp
            <div class="att-dot {{ $cls }}"
              role="listitem"
              title="{{ $rec->date->format('d M Y') }}: {{ $rec->status }}">
              {{ $sym }}
            </div>
            @endforeach
          </div>
          <div style="margin-top:10px;font-size:11.5px;color:var(--muted)">
            Last {{ $student->attendance->count() }} records &nbsp;·&nbsp;
            <span style="color:var(--success)">P</span>=Present
            <span style="color:var(--danger);margin-left:4px">A</span>=Absent
            <span style="color:var(--warning);margin-left:4px">L</span>=Late
          </div>
        @endif
      </div>
    </div>

    {{-- Meta --}}
    <div class="card" style="margin-bottom:14px">
      <div class="card-body">
        <div style="font-size:12.5px;color:var(--muted);line-height:2">
          <div><strong style="color:var(--text2)">Enrolled:</strong> {{ $student->created_at->format('d M Y') }}</div>
          <div><strong style="color:var(--text2)">Last Updated:</strong> {{ $student->updated_at->diffForHumans() }}</div>
          <div><strong style="color:var(--text2)">Student ID:</strong> #{{ $student->id }}</div>
        </div>
      </div>
    </div>

    {{-- Actions --}}
    <div style="display:flex;flex-direction:column;gap:8px">
      <a href="{{ route('students.edit', $student) }}" class="btn btn-primary" style="justify-content:center">
        Edit Student
      </a>
      <a href="{{ route('students.index') }}" class="btn btn-outline" style="justify-content:center">
        ← All Students
      </a>
      <form method="POST" action="{{ route('students.destroy', $student) }}" id="profile-delete">
        @csrf @method('DELETE')
        <button type="button"
          class="btn btn-ghost"
          style="width:100%;color:var(--danger);justify-content:center"
          onclick="confirmDelete(document.getElementById('profile-delete'), '{{ e($student->full_name) }}')">
          Delete Student
        </button>
      </form>
    </div>
  </div>

</div>
@endsection
