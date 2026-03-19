<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
{{-- CSRF meta tag - required for JS-driven form submissions --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — {{ config('eduvault.institution.name', 'EduVault') }}</title>

{{-- Preconnect for font performance --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📚</text></svg>">
</head>
<body>

<div class="layout">

  {{-- ═══ SIDEBAR ═══ --}}
  <aside class="sidebar" id="sidebar" role="navigation" aria-label="Main navigation">

    {{-- Brand --}}
    <div class="sidebar-brand">
      <div class="brand-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 3L1 9L12 15L23 9L12 3Z" stroke-linejoin="round"/>
          <path d="M1 15L12 21L23 15" stroke-linejoin="round"/>
        </svg>
      </div>
      <span class="brand-name">EduVault</span>
    </div>

    {{-- Nav --}}
    <nav class="sidebar-nav">
      <div class="nav-group-label">Main</div>

      <a href="{{ route('students.index') }}"
         class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
         aria-current="{{ request()->routeIs('students.*') ? 'page' : 'false' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Students
      </a>

      <a href="{{ route('grades.index') }}"
         class="nav-link {{ request()->routeIs('grades.*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
        </svg>
        Grades
      </a>

      <a href="{{ route('attendance.index') }}"
         class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="4" width="18" height="18" rx="2"/>
          <line x1="16" y1="2" x2="16" y2="6"/>
          <line x1="8" y1="2" x2="8" y2="6"/>
          <line x1="3" y1="10" x2="21" y2="10"/>
          <polyline points="9 16 11 18 15 14"/>
        </svg>
        Attendance
      </a>

      <div class="nav-group-label" style="margin-top:16px">Analytics</div>

      <a href="{{ route('reports.index') }}"
         class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="18" height="18" rx="2"/>
          <line x1="3" y1="9" x2="21" y2="9"/>
          <line x1="3" y1="15" x2="21" y2="15"/>
          <line x1="9" y1="3" x2="9" y2="21"/>
        </svg>
        Reports
      </a>
    </nav>

    {{-- Footer: session info + logout --}}
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar" aria-hidden="true">
          {{ strtoupper(substr(session('admin_username', 'A'), 0, 1)) }}
        </div>
        <div style="flex:1;min-width:0">
          <div class="user-name">{{ session('admin_name', 'Administrator') }}</div>
          <div class="user-role">{{ session('admin_username') }}</div>
        </div>
        {{-- Logout --}}
        <form method="POST" action="{{ route('auth.logout') }}" style="display:inline">
          @csrf
          <button type="submit" class="btn-icon" title="Sign out" style="flex-shrink:0">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
              <polyline points="16 17 21 12 16 7"/>
              <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
          </button>
        </form>
      </div>
    </div>

  </aside>

  {{-- ═══ MAIN WRAP ═══ --}}
  <div class="main-wrap">

    {{-- ── TOPBAR ── --}}
    <header class="topbar" role="banner">
      <button class="menu-toggle"
              onclick="document.getElementById('sidebar').classList.toggle('open')"
              aria-label="Toggle navigation"
              aria-controls="sidebar">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="3" y1="6" x2="21" y2="6"/>
          <line x1="3" y1="12" x2="21" y2="12"/>
          <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
      <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
      <div class="topbar-right">
        <div class="topbar-date">{{ now()->format('D, d M Y') }}</div>
        @yield('topbar-actions')
      </div>
    </header>

    {{-- ── FLASH MESSAGES ── --}}
    <div class="flash-zone" aria-live="polite">
      @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
      @endif
      @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
      @endif
      @if(session('info'))
        <x-alert type="info">{{ session('info') }}</x-alert>
      @endif
      @if(session('warning'))
        <x-alert type="warning">{{ session('warning') }}</x-alert>
      @endif

      {{-- Validation summary (only shown if there are multiple errors and no field-level display) --}}
      @if($errors->any() && !$errors->has('username') && !$errors->has('password'))
        <x-alert type="error">
          Please fix the errors below:
          <ul style="margin:6px 0 0 16px;font-size:12.5px">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </x-alert>
      @endif
    </div>

    {{-- ── PAGE CONTENT ── --}}
    <main class="page-content" id="main-content" role="main">
      @yield('content')
    </main>

    {{-- ── FOOTER ── --}}
    <footer class="app-footer" role="contentinfo">
      <span>{{ config('eduvault.institution.name') }}</span>
      <span>·</span>
      <span>{{ config('eduvault.institution.academic_year') }}</span>
      <span>·</span>
      <span>EduVault v2.1</span>
    </footer>

  </div>{{-- /main-wrap --}}
</div>{{-- /layout --}}

{{-- Overlay to close sidebar on mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="document.getElementById('sidebar').classList.remove('open');this.classList.remove('active')"></div>

<script src="{{ asset('js/app.js') }}"></script>

{{-- Auto-dismiss flash messages after 5s --}}
<script>
  document.querySelectorAll('.flash-zone [role="alert"]').forEach(function(el) {
    setTimeout(function() {
      el.style.transition = 'opacity 0.4s';
      el.style.opacity = '0';
      setTimeout(function() { el.remove(); }, 400);
    }, 5000);
  });
</script>

@stack('scripts')
</body>
</html>
