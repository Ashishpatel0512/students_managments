@extends('layouts.app')
@section('title', 'Edit ' . $student->full_name)
@section('page-title', 'Edit Student')

@section('topbar-actions')
<a href="{{ route('students.show', $student) }}" class="btn btn-outline btn-sm">← Cancel</a>
@endsection

@section('content')
<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="{{ route('students.index') }}">Students</a>
  <span>›</span>
  <a href="{{ route('students.show', $student) }}">{{ e($student->full_name) }}</a>
  <span>›</span>
  <span aria-current="page">Edit</span>
</nav>

<form method="POST" action="{{ route('students.update', $student) }}" novalidate>
@csrf
@method('PUT')

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

  <div>
    <div class="card" style="margin-bottom:20px">
      <div class="card-header"><div class="card-title">Personal Information</div></div>
      <div class="card-body">
        <div class="form-grid">

          <x-form-group label="First Name" name="first_name" :required="true">
            <input class="form-control @error('first_name') is-invalid @enderror"
              type="text" name="first_name"
              value="{{ old('first_name', $student->first_name) }}" required>
          </x-form-group>

          <x-form-group label="Last Name" name="last_name" :required="true">
            <input class="form-control @error('last_name') is-invalid @enderror"
              type="text" name="last_name"
              value="{{ old('last_name', $student->last_name) }}" required>
          </x-form-group>

          <x-form-group label="Roll Number" name="roll_number" :required="true">
            <input class="form-control @error('roll_number') is-invalid @enderror"
              type="text" name="roll_number"
              value="{{ old('roll_number', $student->roll_number) }}" required>
          </x-form-group>

          <x-form-group label="Class / Section" name="class" :required="true">
            <select class="form-select @error('class') is-invalid @enderror" name="class" required>
              @foreach($classes as $cls)
                <option value="{{ $cls }}" @selected(old('class', $student->class) === $cls)>Class {{ $cls }}</option>
              @endforeach
            </select>
          </x-form-group>

          <x-form-group label="Date of Birth" name="dob">
            <input class="form-control @error('dob') is-invalid @enderror"
              type="date" name="dob"
              value="{{ old('dob', $student->dob?->format('Y-m-d')) }}"
              max="{{ now()->subYears(5)->format('Y-m-d') }}">
          </x-form-group>

          <x-form-group label="Gender" name="gender" :required="true">
            <select class="form-select" name="gender" required>
              @foreach(['Male','Female','Other'] as $g)
                <option value="{{ $g }}" @selected(old('gender', $student->gender) === $g)>{{ $g }}</option>
              @endforeach
            </select>
          </x-form-group>

          <x-form-group label="Address" name="address" :full="true">
            <input class="form-control" type="text" name="address"
              value="{{ old('address', $student->address) }}"
              placeholder="Full address">
          </x-form-group>

        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:20px">
      <div class="card-header"><div class="card-title">Contact Information</div></div>
      <div class="card-body">
        <div class="form-grid">

          <x-form-group label="Email" name="email">
            <input class="form-control @error('email') is-invalid @enderror"
              type="email" name="email"
              value="{{ old('email', $student->email) }}"
              placeholder="student@school.edu">
          </x-form-group>

          <x-form-group label="Contact" name="contact">
            <input class="form-control @error('contact') is-invalid @enderror"
              type="tel" name="contact"
              value="{{ old('contact', $student->contact) }}"
              placeholder="+91 98765 43210">
          </x-form-group>

          <x-form-group label="Parent / Guardian Name" name="parent_name" :full="true">
            <input class="form-control" type="text" name="parent_name"
              value="{{ old('parent_name', $student->parent_name) }}">
          </x-form-group>

        </div>
      </div>
    </div>

    {{-- Inline grade editing --}}
    @if($student->grades->count())
    <div class="card">
      <div class="card-header">
        <div class="card-title">Grades</div>
        <span style="font-size:12px;color:var(--muted)">Changes save with the form</span>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Subject</th><th>Term</th><th>Score (0–100)</th><th>Grade</th></tr>
          </thead>
          <tbody>
            @foreach($student->grades as $grade)
            <tr>
              <td style="font-weight:600;color:var(--text2)">{{ $grade->subject }}</td>
              <td><x-badge color="gray">{{ $grade->term }}</x-badge></td>
              <td>
                @error('grades.' . $grade->id)
                  <div class="form-error" style="margin-bottom:4px">{{ $message }}</div>
                @enderror
                <input type="number"
                  name="grades[{{ $grade->id }}]"
                  value="{{ old('grades.' . $grade->id, $grade->score) }}"
                  min="0" max="100" step="0.5"
                  class="score-input"
                  aria-label="{{ $grade->subject }} score">
              </td>
              <td><x-grade-chip :score="$grade->score" /></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif
  </div>

  {{-- Sidebar --}}
  <div>
    <div class="card" style="margin-bottom:14px">
      <div class="card-header"><div class="card-title">Enrollment Status</div></div>
      <div class="card-body">
        <x-form-group label="Status" name="status" :required="true">
          <select class="form-select" name="status" required>
            @foreach(['Active','Inactive','On Leave'] as $st)
              <option value="{{ $st }}" @selected(old('status', $student->status) === $st)>{{ $st }}</option>
            @endforeach
          </select>
        </x-form-group>
        <div style="margin-top:12px;font-size:12px;color:var(--muted)">
          Enrolled: {{ $student->created_at->format('d M Y') }}<br>
          Last updated: {{ $student->updated_at->diffForHumans() }}
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <button type="submit" class="btn btn-primary" style="width:100%">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          Save Changes
        </button>
        <a href="{{ route('students.show', $student) }}" class="btn btn-outline" style="width:100%;margin-top:8px;justify-content:center">
          Cancel
        </a>
        <hr style="border:none;border-top:1px solid var(--border);margin:16px 0">
        <form method="POST" action="{{ route('students.destroy', $student) }}" id="delete-form">
          @csrf @method('DELETE')
          <button type="button" class="btn btn-ghost" style="width:100%;color:var(--danger);justify-content:center"
            onclick="confirmDelete(document.getElementById('delete-form'), '{{ e($student->full_name) }}')">
            Delete Student
          </button>
        </form>
      </div>
    </div>
  </div>

</div>
</form>
@endsection

@push('scripts')
<script>
  // Live grade label update
  document.querySelectorAll('.score-input').forEach(function(inp) {
    colorScore(inp);
    inp.addEventListener('input', function() { colorScore(this); });
  });
</script>
@endpush
