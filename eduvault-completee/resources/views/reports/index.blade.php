@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')

{{-- Stats --}}
<div class="stats-grid">
  <x-stat-card
    label="Total Students"
    :value="$totalStudents"
    :sub="$activeStudents . ' active'"
    color="blue"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>'
  />
  <x-stat-card
    label="Avg Attendance"
    :value="$avgAttendance . '%'"
    sub="School-wide"
    color="green"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><polyline points="9 16 11 18 15 14"/></svg>'
  />
  <x-stat-card
    label="School Avg Grade"
    :value="$avgGrade . '%'"
    sub="All subjects"
    color="amber"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'
  />
  <x-stat-card
    label="At Risk"
    :value="$atRisk->count()"
    sub="Grade < 70% or Att < 75%"
    color="red"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
  />
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start">

  <div>
    {{-- Top Performers --}}
    <div class="card" style="margin-bottom:20px">
      <div class="card-header">
        <div class="card-title">🏆 Top Performers</div>
        <a href="{{ route('grades.index') }}" class="btn btn-ghost btn-sm">View Grades →</a>
      </div>
      <div class="table-wrap">
        @if($topPerformers->isEmpty())
          <div class="empty-state"><p>No grade data yet.</p></div>
        @else
        <table aria-label="Top performing students">
          <thead>
            <tr>
              <th>Rank</th>
              <th>Student</th>
              <th>Avg Grade</th>
              <th>Attendance</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            @foreach($topPerformers as $i => $s)
            @php
              $rankColors = ['#f59e0b','#94a3b8','#cd7f32'];
              $rankColor  = $rankColors[$i] ?? 'var(--muted)';
              $avg = $s['avg'];
              $att = $s['att'];
            @endphp
            <tr>
              <td>
                <span style="font-weight:800;font-size:15px;color:{{ $rankColor }}">#{{ $i + 1 }}</span>
              </td>
              <td>
                <div class="student-cell">
                  <x-avatar :initials="substr($s['first_name'],0,1) . substr($s['last_name'],0,1)" :id="$s['id']" />
                  <div>
                    <a href="{{ route('students.show', $s['id']) }}"
                       class="student-name" style="color:inherit;text-decoration:none">
                      {{ e($s['first_name']) }} {{ e($s['last_name']) }}
                    </a>
                    <div class="student-meta">{{ $s['class'] }}</div>
                  </div>
                </div>
              </td>
              <td style="font-weight:700">{{ $avg }}%</td>
              <td>
                <x-badge color="{{ $att >= 90 ? 'green' : ($att >= 75 ? 'blue' : 'amber') }}">
                  {{ $att }}%
                </x-badge>
              </td>
              <td><x-grade-chip :score="$avg" /></td>
            </tr>
            @endforeach
          </tbody>
        </table>
        @endif
      </div>
    </div>

    {{-- At Risk --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">⚠️ Needs Attention</div>
      </div>
      <div class="table-wrap">
        @if($atRisk->isEmpty())
          <div class="empty-state">
            <div class="empty-state-icon">✅</div>
            <h3>All students are on track</h3>
            <p>No students are currently flagged as at-risk.</p>
          </div>
        @else
        <table aria-label="Students needing attention">
          <thead>
            <tr>
              <th>Student</th>
              <th>Issues</th>
              <th>Grade</th>
              <th>Attendance</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($atRisk as $student)
            @php
              $avg    = $student->average_grade;
              $att    = $student->attendance_percentage;
              $issues = [];
              if ($avg < 70) $issues[] = 'Low Grades';
              if ($att < 75) $issues[] = 'Poor Attendance';
            @endphp
            <tr>
              <td>
                <div class="student-cell">
                  <x-avatar :initials="$student->initials" :id="$student->id" />
                  <div>
                    <a href="{{ route('students.show', $student) }}"
                       class="student-name" style="color:inherit;text-decoration:none">
                      {{ e($student->full_name) }}
                    </a>
                    <div class="student-meta">{{ $student->class }}</div>
                  </div>
                </div>
              </td>
              <td>
                <div style="display:flex;gap:5px;flex-wrap:wrap">
                  @foreach($issues as $issue)
                    <x-badge color="red">{{ $issue }}</x-badge>
                  @endforeach
                </div>
              </td>
              <td><x-grade-chip :score="$avg" /></td>
              <td>
                <x-badge color="{{ $att >= 75 ? 'blue' : 'red' }}">{{ $att }}%</x-badge>
              </td>
              <td>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-outline btn-xs">Review</a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        @endif
      </div>
    </div>
  </div>

  {{-- Right: Class Breakdown --}}
  <div>
    <div class="card">
      <div class="card-header"><div class="card-title">Class Breakdown</div></div>
      <div class="card-body">
        @if($classBreakdown->isEmpty())
          <p style="color:var(--muted);font-size:13px">No data yet.</p>
        @else
        @foreach($classBreakdown as $row)
        <div style="margin-bottom:14px">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
            <span style="font-weight:600;font-size:13.5px">Class {{ $row->class }}</span>
            <span style="font-weight:700;font-size:13px">{{ $row->count }}</span>
          </div>
          <x-progress-bar
            :value="$totalStudents ? round($row->count / $totalStudents * 100) : 0"
            color="blue"
            :label="false"
          />
        </div>
        @endforeach
        <div style="padding-top:14px;border-top:1px solid var(--border);font-size:12px;color:var(--muted)">
          {{ $totalStudents }} total students across {{ $classBreakdown->count() }} classes
        </div>
        @endif
      </div>
    </div>
  </div>

</div>
@endsection
