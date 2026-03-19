@extends('layouts.app')
@section('title', 'Students')
@section('page-title', 'Students')

@section('topbar-actions')
<a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
  Add Student
</a>
@endsection

@section('content')

{{-- STATS --}}
<div class="stats-grid">
  <x-stat-card
    label="Total Students"
    :value="$stats['total']"
    :sub="$stats['active'] . ' active'"
    color="blue"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
  />
  <x-stat-card
    label="Active Students"
    :value="$stats['active']"
    :sub="($stats['total'] - $stats['active']) . ' inactive / on leave'"
    color="green"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>'
  />
  <x-stat-card
    label="School Avg Grade"
    :value="$stats['avg_grade'] . '%'"
    sub="All subjects combined"
    color="amber"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'
  />
  <x-stat-card
    label="Classes"
    :value="count($classes)"
    sub="Active sections"
    color="teal"
    icon='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="3" x2="9" y2="21"/></svg>'
  />
</div>

{{-- FILTERS --}}
<form method="GET" action="{{ route('students.index') }}" class="filters-bar" role="search">
  <div class="search-bar">
    <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input
      class="form-control"
      type="search"
      name="search"
      value="{{ request('search') }}"
      placeholder="Search by name, roll, email…"
      aria-label="Search students">
  </div>

  <select class="form-select" name="class" onchange="this.form.submit()" aria-label="Filter by class">
    <option value="">All Classes</option>
    @foreach($classes as $cls)
      <option value="{{ $cls }}" @selected(request('class') === $cls)>Class {{ $cls }}</option>
    @endforeach
  </select>

  <select class="form-select" name="status" onchange="this.form.submit()" aria-label="Filter by status">
    <option value="">All Status</option>
    @foreach(['Active','Inactive','On Leave'] as $st)
      <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
    @endforeach
  </select>

  <select class="form-select" name="sort" onchange="this.form.submit()" aria-label="Sort by">
    <option value="first_name"  @selected(request('sort','first_name') === 'first_name')>Sort: Name</option>
    <option value="roll_number" @selected(request('sort') === 'roll_number')>Sort: Roll No</option>
    <option value="created_at"  @selected(request('sort') === 'created_at')>Sort: Newest</option>
  </select>

  <button class="btn btn-outline btn-sm" type="submit">Search</button>

  @if(request()->anyFilled(['search','class','status','sort']))
    <a href="{{ route('students.index') }}" class="btn btn-ghost btn-sm">Clear</a>
  @endif
</form>

{{-- TABLE --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">
      All Students
      <span style="font-weight:400;color:var(--muted);font-size:12px;margin-left:8px">
        {{ $students->total() }} {{ Str::plural('record', $students->total()) }}
      </span>
    </div>
  </div>

  <div class="table-wrap">
    @if($students->isEmpty())
      <div class="empty-state" role="status">
        <div class="empty-state-icon" aria-hidden="true">🎓</div>
        <h3>No students found</h3>
        <p>
          @if(request()->anyFilled(['search','class','status']))
            Try adjusting your search or filters.
          @else
            Get started by <a href="{{ route('students.create') }}" style="color:var(--primary)">adding your first student</a>.
          @endif
        </p>
      </div>
    @else
    <table aria-label="Students list">
      <thead>
        <tr>
          <th scope="col">
            <a href="{{ route('students.index', array_merge(request()->query(), ['sort'=>'first_name','dir'=> request('sort')==='first_name' && request('dir')!=='desc' ? 'desc' : 'asc'])) }}"
               style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
              Student
              @if(request('sort','first_name') === 'first_name')
                <span>{{ request('dir') === 'desc' ? '↓' : '↑' }}</span>
              @endif
            </a>
          </th>
          <th scope="col">Class</th>
          <th scope="col">Gender</th>
          <th scope="col">Avg Grade</th>
          <th scope="col">Attendance</th>
          <th scope="col">Status</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($students as $student)
        @php
          $avg = $student->average_grade;
          $att = $student->attendance_percentage;
        @endphp
        <tr>
          <td>
            <div class="student-cell">
              <x-avatar :initials="$student->initials" :id="$student->id" />
              <div>
                <div class="student-name">
                  <a href="{{ route('students.show', $student) }}" style="color:inherit;text-decoration:none">
                    {{ e($student->full_name) }}
                  </a>
                </div>
                <div class="student-meta">{{ e($student->roll_number) }}</div>
              </div>
            </div>
          </td>
          <td><x-badge color="blue">{{ $student->class }}</x-badge></td>
          <td style="color:var(--text2)">{{ $student->gender }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <x-grade-chip :score="$avg" />
              <span style="font-size:12px;color:var(--muted)">{{ $avg }}%</span>
            </div>
          </td>
          <td><x-progress-bar :value="$att" /></td>
          <td>
            @if($student->status === 'Active')
              <x-badge color="green">Active</x-badge>
            @elseif($student->status === 'On Leave')
              <x-badge color="amber">On Leave</x-badge>
            @else
              <x-badge color="gray">Inactive</x-badge>
            @endif
          </td>
          <td>
            <div class="action-strip">
              <a href="{{ route('students.show', $student) }}"
                 class="btn-icon" title="View profile" aria-label="View {{ $student->full_name }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </a>
              <a href="{{ route('students.edit', $student) }}"
                 class="btn-icon" title="Edit student" aria-label="Edit {{ $student->full_name }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </a>
              <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline" id="del-{{ $student->id }}">
                @csrf
                @method('DELETE')
                <button type="button"
                  class="btn-icon danger"
                  title="Delete student"
                  aria-label="Delete {{ $student->full_name }}"
                  onclick="confirmDelete(document.getElementById('del-{{ $student->id }}'), '{{ e($student->full_name) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    {{-- PAGINATION with query string preservation --}}
    @if($students->hasPages())
    <div class="pagination-wrap">
      <div class="pagination-info">
        Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} students
      </div>
      <nav class="pagination-links" aria-label="Pagination">
        {{-- Previous --}}
        @if($students->onFirstPage())
          <span class="page-link disabled" aria-disabled="true">‹ Prev</span>
        @else
          <a class="page-link" href="{{ $students->previousPageUrl() }}" aria-label="Previous page">‹ Prev</a>
        @endif

        {{-- Pages (show max 7 around current) --}}
        @foreach($students->getUrlRange(max(1, $students->currentPage()-3), min($students->lastPage(), $students->currentPage()+3)) as $page => $url)
          <a class="page-link {{ $page == $students->currentPage() ? 'active' : '' }}"
             href="{{ $url }}"
             aria-label="Page {{ $page }}"
             @if($page == $students->currentPage()) aria-current="page" @endif>
            {{ $page }}
          </a>
        @endforeach

        {{-- Next --}}
        @if($students->hasMorePages())
          <a class="page-link" href="{{ $students->nextPageUrl() }}" aria-label="Next page">Next ›</a>
        @else
          <span class="page-link disabled" aria-disabled="true">Next ›</span>
        @endif
      </nav>
    </div>
    @endif
    @endif
  </div>
</div>
@endsection
