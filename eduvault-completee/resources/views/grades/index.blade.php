@extends('layouts.app')
@section('title', 'Grades')
@section('page-title', 'Grades')

@section('content')

<div data-tabs>
  <div class="tabs-nav" role="tablist" aria-label="Grade views">
    <button class="tab-btn active" role="tab" aria-selected="true"  aria-controls="tab-overview"      onclick="switchTab(this,'tab-overview')">Overview</button>
    <button class="tab-btn"        role="tab" aria-selected="false" aria-controls="tab-distribution"  onclick="switchTab(this,'tab-distribution')">Distribution</button>
  </div>

  {{-- Filters --}}
  <form method="GET" action="{{ route('grades.index') }}" class="filters-bar">
    <select class="form-select" name="term" onchange="this.form.submit()" aria-label="Filter by term" style="width:130px">
      @foreach($terms as $t)
        <option value="{{ $t }}" @selected(request('term','Term 1') == $t)>{{ $t }}</option>
      @endforeach
    </select>
    <select class="form-select" name="class" onchange="this.form.submit()" aria-label="Filter by class" style="width:130px">
      <option value="">All Classes</option>
      @foreach($classes as $cls)
        <option value="{{ $cls }}" @selected(request('class') === $cls)>Class {{ $cls }}</option>
      @endforeach
    </select>
    @if(request()->anyFilled(['class']))
      <a href="{{ route('grades.index', ['term' => request('term','Term 1')]) }}" class="btn btn-ghost btn-sm">Clear</a>
    @endif
  </form>

  {{-- Subject averages bar --}}
  @if($subjectAverages->count())
  <div class="card" style="margin-bottom:20px">
    <div class="card-header">
      <div class="card-title">Subject Averages — {{ request('term','Term 1') }}</div>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px">
        @foreach($subjectAverages as $subject => $avgScore)
        @php $avgScore = round($avgScore, 1); @endphp
        <div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px">
            <span style="font-weight:600;color:var(--text2)">{{ $subject }}</span>
            <span style="font-weight:700">{{ $avgScore }}%</span>
          </div>
          <x-progress-bar :value="$avgScore" :label="false" />
        </div>
        @endforeach
      </div>
    </div>
  </div>
  @endif

  {{-- TAB: Overview --}}
  <div class="tab-pane active" id="tab-overview" role="tabpanel">
    <div class="card">
      <div class="card-header">
        <div class="card-title">All Students · {{ request('term','Term 1') }}</div>
      </div>
      <div class="table-wrap">
        @if($students->isEmpty())
          <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <h3>No students found</h3>
            <p><a href="{{ route('students.create') }}" style="color:var(--primary)">Add students</a> to record grades.</p>
          </div>
        @else
        <table aria-label="Grade overview">
          <thead>
            <tr>
              <th>Student</th>
              <th>Class</th>
              @foreach($subjects as $sub)
                <th>{{ $sub }}</th>
              @endforeach
              <th>Average</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            @foreach($students as $student)
            @php
              $gradesBySubject = $student->grades->keyBy('subject');
              $termGrades = $student->grades->filter(fn($g) => $g->term === request('term','Term 1'));
              $termAvg = $termGrades->count() ? round($termGrades->avg('score'), 1) : 0;
            @endphp
            <tr>
              <td>
                <div class="student-cell">
                  <x-avatar :initials="$student->initials" :id="$student->id" size="sm" />
                  <div>
                    <a href="{{ route('students.show', $student) }}"
                       class="student-name" style="color:inherit;text-decoration:none">
                      {{ e($student->full_name) }}
                    </a>
                    <div class="student-meta">{{ $student->roll_number }}</div>
                  </div>
                </div>
              </td>
              <td><x-badge color="blue">{{ $student->class }}</x-badge></td>

              @foreach($subjects as $sub)
                @php $g = $gradesBySubject->get($sub); @endphp
                <td>
                  @if($g)
                    {{-- Inline PATCH form: saves on blur --}}
                    <form method="POST"
                          action="{{ route('grades.update', $g) }}"
                          class="grade-inline-form">
                      @csrf
                      @method('PATCH')
                      <input type="number"
                             name="score"
                             value="{{ $g->score }}"
                             min="0" max="100" step="0.5"
                             class="score-input"
                             aria-label="{{ $sub }} score for {{ $student->full_name }}"
                             title="{{ $sub }}: {{ $g->score }}%">
                    </form>
                  @else
                    <span style="color:var(--muted)">—</span>
                  @endif
                </td>
              @endforeach

              <td style="font-weight:700;font-size:14px">{{ $termAvg }}%</td>
              <td><x-grade-chip :score="$termAvg" /></td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <p style="padding:10px 16px;font-size:12px;color:var(--muted);border-top:1px solid var(--border)">
          💡 Click any score and press <kbd>Enter</kbd> or click away to save automatically.
        </p>
        @endif
      </div>
    </div>
  </div>

  {{-- TAB: Distribution --}}
  <div class="tab-pane" id="tab-distribution" role="tabpanel">
    <div class="card" style="max-width:560px">
      <div class="card-header"><div class="card-title">Grade Distribution — {{ request('term','Term 1') }}</div></div>
      <div class="card-body">
        @php $total = array_sum($distribution); @endphp
        @foreach($distribution as $label => $count)
        @php
          $pct = $total ? round($count / $total * 100) : 0;
          $barColors = ['A'=>'green','B'=>'blue','C'=>'blue','D'=>'amber','F'=>'red'];
          $col = $barColors[$label] ?? 'blue';
        @endphp
        <div class="dist-row">
          <div class="dist-label">
            <span style="font-weight:700">Grade {{ $label }}</span>
            <span>{{ $count }} {{ Str::plural('student', $count) }} ({{ $pct }}%)</span>
          </div>
          <x-progress-bar :value="$pct" color="{{ $col }}" :label="false" height="10px" />
        </div>
        @endforeach

        <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);font-size:13px;color:var(--muted)">
          Total: <strong style="color:var(--text)">{{ $total }}</strong> students
          @if($total > 0)
            &nbsp;·&nbsp; Pass rate: <strong style="color:var(--success)">{{ round(($distribution['A'] + $distribution['B'] + $distribution['C'] + $distribution['D']) / $total * 100) }}%</strong>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  // Re-apply score coloring after page loads (handles server-side repopulated values)
  document.querySelectorAll('.grade-inline-form .score-input').forEach(inp => colorScore(inp));
</script>
@endpush
