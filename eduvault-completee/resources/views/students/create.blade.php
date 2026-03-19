@extends('layouts.app')
@section('title', 'Add Student')
@section('page-title', 'Add Student')

@section('topbar-actions')
<a href="{{ route('students.index') }}" class="btn btn-outline btn-sm">← Back</a>
@endsection

@section('content')
<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="{{ route('students.index') }}">Students</a>
  <span aria-hidden="true">›</span>
  <span aria-current="page">Add New Student</span>
</nav>

<form method="POST" action="{{ route('students.store') }}" novalidate>
@csrf

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

  <div>
    {{-- Personal Info --}}
    <div class="card" style="margin-bottom:20px">
      <div class="card-header"><div class="card-title">Personal Information</div></div>
      <div class="card-body">
        <div class="form-grid">

          <x-form-group label="First Name" name="first_name" :required="true">
            <input class="form-control @error('first_name') is-invalid @enderror"
              type="text" name="first_name" id="first_name"
              value="{{ old('first_name') }}"
              placeholder="e.g. Aarav"
              autocomplete="given-name" required>
          </x-form-group>

          <x-form-group label="Last Name" name="last_name" :required="true">
            <input class="form-control @error('last_name') is-invalid @enderror"
              type="text" name="last_name" id="last_name"
              value="{{ old('last_name') }}"
              placeholder="e.g. Shah"
              autocomplete="family-name" required>
          </x-form-group>

          <x-form-group label="Roll Number" name="roll_number" :required="true" hint="Must be unique, e.g. 2024-001">
            <input class="form-control @error('roll_number') is-invalid @enderror"
              type="text" name="roll_number" id="roll_number"
              value="{{ old('roll_number') }}"
              placeholder="2024-001" required>
          </x-form-group>

          <x-form-group label="Class / Section" name="class" :required="true">
            <select class="form-select @error('class') is-invalid @enderror"
              name="class" id="class" required>
              <option value="" disabled @selected(!old('class'))>Select class…</option>
              @foreach($classes as $cls)
                <option value="{{ $cls }}" @selected(old('class') === $cls)>Class {{ $cls }}</option>
              @endforeach
            </select>
          </x-form-group>

          <x-form-group label="Date of Birth" name="dob">
            <input class="form-control @error('dob') is-invalid @enderror"
              type="date" name="dob" id="dob"
              value="{{ old('dob') }}"
              max="{{ now()->subYears(5)->format('Y-m-d') }}">
          </x-form-group>

          <x-form-group label="Gender" name="gender" :required="true">
            <select class="form-select @error('gender') is-invalid @enderror"
              name="gender" id="gender" required>
              @foreach(['Male','Female','Other'] as $g)
                <option value="{{ $g }}" @selected(old('gender','Male') === $g)>{{ $g }}</option>
              @endforeach
            </select>
          </x-form-group>

          <x-form-group label="Address" name="address" :full="true">
            <input class="form-control @error('address') is-invalid @enderror"
              type="text" name="address" id="address"
              value="{{ old('address') }}"
              placeholder="Full residential address"
              autocomplete="street-address">
          </x-form-group>

        </div>
      </div>
    </div>

    {{-- Contact Info --}}
    <div class="card">
      <div class="card-header"><div class="card-title">Contact Information</div></div>
      <div class="card-body">
        <div class="form-grid">

          <x-form-group label="Student Email" name="email">
            <input class="form-control @error('email') is-invalid @enderror"
              type="email" name="email" id="email"
              value="{{ old('email') }}"
              placeholder="student@school.edu"
              autocomplete="email">
          </x-form-group>

          <x-form-group label="Contact Number" name="contact">
            <input class="form-control @error('contact') is-invalid @enderror"
              type="tel" name="contact" id="contact"
              value="{{ old('contact') }}"
              placeholder="+91 98765 43210"
              autocomplete="tel">
          </x-form-group>

          <x-form-group label="Parent / Guardian Name" name="parent_name" :full="true">
            <input class="form-control @error('parent_name') is-invalid @enderror"
              type="text" name="parent_name" id="parent_name"
              value="{{ old('parent_name') }}"
              placeholder="Full name of parent or guardian">
          </x-form-group>

        </div>
      </div>
    </div>
  </div>

  {{-- Sidebar: Status + Submit --}}
  <div>
    <div class="card" style="margin-bottom:14px">
      <div class="card-header"><div class="card-title">Enrollment</div></div>
      <div class="card-body">
        <x-form-group label="Status" name="status" :required="true">
          <select class="form-select" name="status" id="status" required>
            @foreach(['Active','Inactive','On Leave'] as $st)
              <option value="{{ $st }}" @selected(old('status','Active') === $st)>{{ $st }}</option>
            @endforeach
          </select>
        </x-form-group>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <p style="font-size:12.5px;color:var(--muted);line-height:1.6;margin-bottom:16px">
          Default grade entries (0%) will be created for all subjects. Update them in Grades after saving.
        </p>
        <button type="submit" class="btn btn-primary" style="width:100%">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          Save Student
        </button>
        <a href="{{ route('students.index') }}" class="btn btn-outline" style="width:100%;margin-top:8px;justify-content:center">
          Cancel
        </a>
      </div>
    </div>
  </div>

</div>
</form>
@endsection
