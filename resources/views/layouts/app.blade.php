@php
  $unreadNotificationsCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
@endphp
<html lang="en" class="">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="TaskFlow – @yield('meta-desc','Your productivity workspace')"/>
  <title>@yield('title','Dashboard') – TaskFlow</title>
  {{-- Apply saved theme + font size BEFORE paint to avoid flash --}}
  <script>
    (function(){
      var t = localStorage.getItem('tf_theme') || 'dark';
      if(t === 'light') document.documentElement.classList.add('light');
      var fs = localStorage.getItem('tf_font_size');
      if(fs) document.documentElement.style.fontSize = fs + 'px';
    })();
  </script>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body class="min-h-screen flex"
      x-data="{sidebarOpen:true,quickAddOpen:false,quickAddStatus:'todo'}"
      @open-quick-add.window="quickAddOpen=true; quickAddStatus=$event.detail.status">

  {{-- ── SIDEBAR ─────────────────────────────────── --}}
  <aside id="app-sidebar" class="flex-shrink-0 flex flex-col" style="width:220px;min-height:100vh;border-right:1px solid var(--border);position:sticky;top:0;height:100vh;overflow-y:auto;background:var(--bg-surface);">

    {{-- Logo --}}
    <div class="flex items-center gap-2.5 px-4 py-4 border-b" style="border-color:rgba(255,255,255,0.06);">
      <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0"
           style="background:linear-gradient(135deg,#7B61FF,#7C9DFF);">
        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
      </div>
      <div>
        <div class="text-sm font-bold text-text-primary" style="letter-spacing:-0.01em;">TaskFlow</div>
        <div class="text-xs text-text-muted">Productivity Pro</div>
      </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 p-3 space-y-0.5">
      <p class="section-label px-2 mb-2 mt-1">Main</p>
      <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
        Dashboard
      </a>
      <a href="{{ route('tasks') }}" class="sidebar-item {{ request()->routeIs('tasks') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
        My Tasks
      </a>
      <a href="{{ route('calendar') }}" class="sidebar-item {{ request()->routeIs('calendar') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        Calendar
      </a>
      <a href="{{ route('reminders') }}" class="sidebar-item {{ request()->routeIs('reminders') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        Reminders
      </a>

      <div class="divider"></div>
      <p class="section-label px-2 mb-2">Insights</p>
      <a href="{{ route('analytics') }}" class="sidebar-item {{ request()->routeIs('analytics') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        Analytics
      </a>
      <a href="{{ route('notifications') }}" class="sidebar-item {{ request()->routeIs('notifications') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        Notifications
        @if($unreadNotificationsCount > 0)
        <span class="ml-auto text-xs px-1.5 py-0.5 rounded-full" style="background:rgba(124,157,255,0.2);color:#7C9DFF;font-size:0.65rem;font-weight:700;">{{ $unreadNotificationsCount }}</span>
        @endif
      </a>

      <div class="divider"></div>
      <p class="section-label px-2 mb-2">Config</p>
      <a href="{{ route('settings') }}" class="sidebar-item {{ request()->routeIs('settings') ? 'active' : '' }}">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Settings
      </a>

    </nav>

    {{-- Upgrade Banner --}}
    <div class="p-3 border-t" style="border-color:rgba(255,255,255,0.06);">
      <div class="rounded-xl p-3 mb-3" style="background:linear-gradient(135deg,rgba(123,97,255,0.15),rgba(124,157,255,0.1));border:1px solid rgba(124,157,255,0.2);">
        <div class="flex items-center gap-2 mb-1.5">
          <svg class="w-3.5 h-3.5 text-accent-violet" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          <span class="text-xs font-semibold text-text-primary">Upgrade to Pro</span>
        </div>
        <p class="text-xs text-text-muted mb-2">Unlock analytics, unlimited tasks & AI insights.</p>
        <a href="{{ route('settings', ['tab' => 'billing']) }}" class="w-full text-xs btn-primary py-1.5 px-3 block text-center">Upgrade Now</a>
      </div>

      {{-- User --}}
        <div class="flex items-center gap-2.5 px-1">
        @if(auth()->user()->profile_photo)
          <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="avatar"
               class="w-7 h-7 rounded-full object-cover flex-shrink-0"
               style="border:1px solid rgba(124,157,255,0.4);">
        @else
          <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0"
               style="background:linear-gradient(135deg,#7B61FF,#7C9DFF);color:white;">{{ auth()->check() ? substr(auth()->user()->first_name, 0, 1) : 'U' }}</div>
        @endif
        <div class="flex-1 min-w-0">
          <p class="text-xs font-semibold text-text-primary truncate">{{ auth()->user()->first_name ?? 'Guest' }} {{ auth()->user()->last_name ?? '' }}</p>
          <p class="text-[10px] text-text-muted truncate">{{ auth()->user()->role ?? 'User' }}</p>
        </div>
        @if(auth()->check())
        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 flex">
          @csrf
          <button type="submit" class="text-text-muted hover:text-text-primary transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          </button>
        </form>
        @endif
      </div>
    </div>
  </aside>

  {{-- ── MAIN CONTENT ──────────────────────────────── --}}
  <div class="flex-1 flex flex-col min-w-0">

    {{-- TOP NAV --}}
    <header class="topnav flex items-center px-6 gap-4">
      {{-- Search --}}
      <div class="flex-1 max-w-sm relative">
        <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#64748B;flex-shrink:0;pointer-events:none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input id="global-search" type="text" placeholder="Search tasks, projects…"
               class="input-field pl-9 py-2 text-xs h-9"
               style="background:var(--input-bg);border:1px solid var(--border);">
      </div>

      <div class="flex items-center gap-2 ml-auto">
        {{-- Quick Add --}}
        <button id="quick-add-btn" @click="quickAddOpen=true"
                class="btn-primary flex items-center gap-1.5 py-2 px-3 text-xs">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
          Quick Add
        </button>

        {{-- Theme toggle --}}
        <button type="button" id="theme-toggle-btn"
                onclick="window.toggleTheme()"
                class="w-9 h-9 rounded-lg flex items-center justify-center text-text-muted hover:text-text-primary transition-all"
                style="background:var(--input-bg);border:1px solid var(--border);" title="Toggle Theme">
          <svg id="theme-icon-moon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
          <svg id="theme-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </button>

        {{-- Notifications --}}
        <a href="{{ route('notifications') }}" class="relative w-9 h-9 rounded-lg flex items-center justify-center text-text-muted hover:text-text-primary transition-all"
           style="background:var(--input-bg);border:1px solid var(--border);">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          @if($unreadNotificationsCount > 0)
          <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full" style="background:#7C9DFF;"></span>
          @endif
        </a>

        {{-- Avatar & Dropdown --}}
        <div class="relative" x-data="{open:false}">
          @if(auth()->user()->profile_photo)
            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="avatar"
                 @click="open=!open"
                 class="w-8 h-8 rounded-full object-cover cursor-pointer"
                 style="border:2px solid rgba(124,157,255,0.3);">
          @else
            <div @click="open=!open" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold cursor-pointer"
                 style="background:linear-gradient(135deg,#7B61FF,#7C9DFF);color:white;">
              {{ auth()->check() ? substr(auth()->user()->first_name, 0, 1) : 'U' }}
            </div>
          @endif
          <div x-show="open" @click.away="open=false" x-cloak class="absolute right-0 mt-2 w-48 rounded-xl p-1 shadow-lg" style="background:var(--bg-surface);border:1px solid var(--border);z-index:50;">
            <div class="px-3 py-2 border-b" style="border-color:var(--border);">
              <p class="text-xs font-semibold text-text-primary truncate">{{ auth()->user()->first_name ?? 'User' }} {{ auth()->user()->last_name ?? '' }}</p>
              <p class="text-[10px] text-text-muted truncate">{{ auth()->user()->email ?? '' }}</p>
            </div>
            <div class="p-1">
              <a href="{{ route('settings') }}" class="dropdown-item">Settings</a>
              <form action="{{ route('logout') }}" method="POST" class="w-full m-0">
                @csrf
                <button type="submit" class="dropdown-item text-red-400 hover:text-red-500">Sign out</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </header>

    {{-- PAGE CONTENT --}}
    <main class="flex-1 overflow-auto p-6">
      @yield('content')
    </main>
  </div>

  {{-- ── QUICK ADD MODAL ──────────────────────────── --}}
  <div x-show="quickAddOpen" x-cloak class="modal-overlay" @click.self="quickAddOpen=false">
    <div class="modal-box" @click.stop>
      <div class="flex items-center justify-between mb-5">
        <h3 class="text-base font-semibold text-text-primary">Quick Add Task</h3>
        <button @click="quickAddOpen=false" class="text-text-muted hover:text-text-primary">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
      <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="status" :value="quickAddStatus">
        <div>
          <label class="block text-xs text-text-secondary mb-1.5">Task Title</label>
          <input type="text" name="title" required class="input-field" placeholder="What needs to be done?">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div class="relative">
            <label class="block text-xs text-text-secondary mb-1.5">Priority</label>
            <select name="priority" required class="input-field cursor-pointer">
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
            </select>
          </div>
          <div>
            <label class="block text-xs text-text-secondary mb-1.5">Due Date</label>
            <input type="date" name="due_date" class="input-field">
          </div>
        </div>
        <div>
          <label class="block text-xs text-text-secondary mb-1.5">Description</label>
          <textarea name="description" class="input-field" rows="2" placeholder="Optional details…"></textarea>
        </div>
        <div class="flex gap-3 pt-1">
          <button type="submit" class="btn-primary flex-1 py-2.5">Create Task</button>
          <button type="button" @click="quickAddOpen=false" class="btn-secondary px-4">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  @stack('scripts')
  @if(session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if(typeof showToast === 'function') {
        showToast("{{ session('success') }}", 'success');
      }
    });
  </script>
  @endif

  {{-- ── Theme Engine ──────────────────────────────────────────── --}}
  <script>
    // Sync icon on page load
    (function() {
      var isLight = document.documentElement.classList.contains('light');
      var moon = document.getElementById('theme-icon-moon');
      var sun  = document.getElementById('theme-icon-sun');
      if (moon && sun) {
        moon.classList.toggle('hidden', isLight);
        sun.classList.toggle('hidden', !isLight);
      }
    })();

    window.toggleTheme = function() {
      var isLight = document.documentElement.classList.toggle('light');
      localStorage.setItem('tf_theme', isLight ? 'light' : 'dark');

      // Swap moon/sun icon
      var moon = document.getElementById('theme-icon-moon');
      var sun  = document.getElementById('theme-icon-sun');
      if (moon && sun) {
        moon.classList.toggle('hidden', isLight);
        sun.classList.toggle('hidden', !isLight);
      }

      if (window.showToast) {
        showToast(isLight ? '☀️ Switched to Light mode' : '🌙 Switched to Dark mode', 'success');
      }

      // Sync the settings appearance cards if visible
      if (typeof window._syncThemeCards === 'function') window._syncThemeCards();

      // Persist to server
      fetch('{{ route("settings.preferences") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'X-HTTP-Method-Override': 'PUT'
        },
        body: JSON.stringify({ theme: isLight ? 'light' : 'dark' })
      });
    };
  </script>
</body>
</html>
