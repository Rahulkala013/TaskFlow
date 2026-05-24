@extends('layouts.app')
@section('title','Dashboard')
@section('content')

{{-- Welcome Hero + Stats --}}
<div class="grid grid-cols-12 gap-5">

  {{-- LEFT COLUMN --}}
  <div class="col-span-8 space-y-5">

    {{-- Hero Welcome Card --}}
    <div class="card p-6 relative overflow-hidden">
      <div class="absolute top-0 right-0 w-64 h-64 pointer-events-none" style="background:radial-gradient(ellipse at 100% 0%, rgba(124,157,255,0.12) 0%, transparent 70%);"></div>
      <p class="section-label mb-1">Good morning</p>
      <h1 class="text-2xl font-bold text-text-primary mb-1" style="letter-spacing:-0.02em;">Good morning, {{ $user['name'] }}.</h1>
      <p class="text-sm text-text-secondary mb-5">You have <span class="font-semibold" style="color:#7C9DFF;">{{ $stats['overdue'] }} task{{ $stats['overdue'] !== 1 ? 's' : '' }}</span> overdue. Your focus level is high!</p>

      {{-- Quick Stats --}}
      <div class="grid grid-cols-4 gap-4">
        @php
        $statItems = [
          ['label'=>'Total Tasks','val'=>$stats['total'],'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','color'=>'text-accent-blue','bg'=>'rgba(124,157,255,0.1)'],
          ['label'=>'Completed','val'=>$stats['completed'],'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0','color'=>'text-accent-green','bg'=>'rgba(34,197,94,0.1)'],
          ['label'=>'In Progress','val'=>$stats['in_progress'],'icon'=>'M13 10V3L4 14h7v7l9-11h-7z','color'=>'text-accent-violet','bg'=>'rgba(123,97,255,0.1)'],
          ['label'=>'Overdue','val'=>$stats['overdue'],'icon'=>'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z','color'=>'text-accent-red','bg'=>'rgba(239,68,68,0.1)'],
        ];
        @endphp
        @foreach($statItems as $s)
        <div class="rounded-xl p-4" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center mb-3" style="background:{{ $s['bg'] }};">
            <svg class="w-4 h-4 {{ $s['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $s['icon'] }}"/></svg>
          </div>
          <p class="text-xs text-text-muted mb-0.5">{{ $s['label'] }}</p>
          <p class="text-xl font-bold text-text-primary">{{ $s['val'] }}</p>
        </div>
        @endforeach
      </div>
    </div>

    {{-- Productivity Trend Chart --}}
    <div class="card p-5">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h2 class="text-sm font-semibold text-text-primary">Productivity Trend</h2>
          @php
            $trendText = match(request('trend')) {
              'last_week' => 'Tasks completed last week',
              'this_month' => 'Tasks completed this month',
              default => 'Tasks completed over the last 7 days'
            };
          @endphp
          <p class="text-xs text-text-muted">{{ $trendText }}</p>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="m-0">
          @if(request('cal_year')) <input type="hidden" name="cal_year" value="{{ request('cal_year') }}"> @endif
          @if(request('cal_month')) <input type="hidden" name="cal_month" value="{{ request('cal_month') }}"> @endif
          <select name="trend" class="btn-ghost text-xs py-1.5 px-3 rounded-lg border-0 outline-none cursor-pointer" style="background:rgba(255,255,255,0.04);" onchange="this.form.submit()">
            <option value="this_week" {{ request('trend') === 'this_week' ? 'selected' : '' }} class="bg-gray-800 text-white">This Week</option>
            <option value="last_week" {{ request('trend') === 'last_week' ? 'selected' : '' }} class="bg-gray-800 text-white">Last Week</option>
            <option value="this_month" {{ request('trend') === 'this_month' ? 'selected' : '' }} class="bg-gray-800 text-white">This Month</option>
          </select>
        </form>
      </div>
      <div style="height:160px;position:relative;">
        <canvas id="trendChart"></canvas>
      </div>
    </div>

    {{-- Upcoming Deadlines --}}
    <div class="card p-5">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-text-primary">Upcoming Deadlines</h2>
        <a href="{{ route('tasks') }}" class="text-xs" style="color:#7C9DFF;">View all →</a>
      </div>
      <div class="space-y-2.5">
        @forelse($deadlines as $dl)
        @php
          $prioMap = ['high'=>['class'=>'badge-high','label'=>'HIGH PRIORITY'],'medium'=>['class'=>'badge-medium','label'=>'MEDIUM'],'low'=>['class'=>'badge-low','label'=>'LOW']];
          $p = $prioMap[$dl['priority']];
        @endphp
        <div class="flex items-center gap-4 p-3.5 rounded-xl transition-all"
             style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.06);"
             onmouseover="this.style.borderColor='rgba(124,157,255,0.2)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.06)'">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:rgba(124,157,255,0.08);">
            <svg class="w-4 h-4 text-accent-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-text-primary truncate">{{ $dl['title'] }}</p>
            <p class="text-xs text-text-muted">{{ $dl['project'] }} · {{ $dl['due'] }}</p>
          </div>
          <span class="badge {{ $p['class'] }}">{{ $p['label'] }}</span>
        </div>
        @empty
        <div class="text-center py-6">
          <svg class="w-8 h-8 text-text-muted mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
          <p class="text-xs text-text-muted">No upcoming deadlines</p>
          <p class="text-xs text-text-muted opacity-60">Create tasks with due dates to see them here.</p>
        </div>
        @endforelse
      </div>
    </div>
  </div>

  {{-- RIGHT COLUMN --}}
  <div class="col-span-4 space-y-5">

    {{-- Daily Goal Ring --}}
    <div class="card p-5 text-center">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-text-primary">Daily Goal</h2>
        <span class="badge badge-done">ON TRACK</span>
      </div>
      <div class="flex items-center justify-center mb-4">
        <div class="relative w-32 h-32">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="50" fill="none" stroke="var(--border)" stroke-width="8"/>
            <circle cx="60" cy="60" r="50" fill="none" stroke="url(#goalGrad)" stroke-width="8"
                    stroke-linecap="round"
                    stroke-dasharray="{{ round(2 * M_PI * 50, 2) }}"
                    stroke-dashoffset="{{ round(2 * M_PI * 50 * (1 - $goal_pct/100), 2) }}"
                    class="progress-ring-circle"/>
            <defs>
              <linearGradient id="goalGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#7B61FF"/>
                <stop offset="100%" stop-color="#7C9DFF"/>
              </linearGradient>
            </defs>
          </svg>
          <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-2xl font-bold text-text-primary">{{ $goal_pct }}%</span>
            <span class="text-xs text-text-muted">Completed</span>
          </div>
        </div>
      </div>
      <p class="text-xs text-text-secondary leading-relaxed">Keep going, {{ $user['name'] }}! You're only 3 tasks away from your daily streak.</p>
    </div>

    {{-- Mini Calendar --}}
    <div class="card p-5">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-text-primary">{{ $calendar_month }}</h2>
        <div class="flex gap-1">
          <a href="{{ route('dashboard', ['cal_year' => $cal_prev_year, 'cal_month' => $cal_prev_month]) }}"
             class="w-6 h-6 rounded-md flex items-center justify-center text-text-muted hover:text-text-primary hover:bg-white/5 transition-all">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </a>
          <a href="{{ route('dashboard', ['cal_year' => $cal_next_year, 'cal_month' => $cal_next_month]) }}"
             class="w-6 h-6 rounded-md flex items-center justify-center text-text-muted hover:text-text-primary hover:bg-white/5 transition-all">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
      {{-- Day headers --}}
      <div class="grid grid-cols-7 mb-1">
        @foreach(['S','M','T','W','T','F','S'] as $d)
        <div class="text-center text-xs text-text-muted py-1">{{ $d }}</div>
        @endforeach
      </div>
      {{-- Days grid --}}
      <div class="grid grid-cols-7 gap-0.5">
        {{-- Padding for start --}}
        @for($i=0;$i<$cal_start_day;$i++)
        <div class="cal-day other-month">{{ 30 - $cal_start_day + $i + 1 }}</div>
        @endfor
        @for($d=1;$d<=$cal_total_days;$d++)
        <div class="cal-day {{ $d === $today_day ? 'today' : (in_array($d, $cal_event_days) ? 'has-event' : '') }}">{{ $d }}</div>
        @endfor
        @php $remaining = 42 - $cal_total_days - $cal_start_day; @endphp
        @for($i=1;$i<=$remaining;$i++)
        <div class="cal-day other-month">{{ $i }}</div>
        @endfor
      </div>
    </div>

    {{-- Workload --}}
    <div class="card p-5">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-text-primary">Workload</h2>
      </div>
      <div class="space-y-3.5">
        @forelse($workload as $w)
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs text-text-secondary">{{ $w['label'] }}</span>
            <span class="text-xs font-medium text-text-primary">{{ $w['pct'] }}%</span>
          </div>
          <div class="h-1.5 rounded-full" style="background:var(--border);">
            <div class="h-full rounded-full" style="width:{{ $w['pct'] }}%;background:linear-gradient(90deg,#7B61FF,#7C9DFF);"></div>
          </div>
        </div>
        @empty
        <p class="text-xs text-text-muted text-center py-3">No tasks yet — create some to see your workload.</p>
        @endforelse
      </div>
    </div>

  </div>
</div>

{{-- Laravel Concepts Bar --}}
<div class="mt-6 card-static p-4 rounded-xl">
  <p class="section-label mb-3">Laravel Concepts Demonstrated on this page</p>
  <div class="flex flex-wrap gap-2">
    @foreach(['MVC Architecture','Blade Templates','Controllers','View Data Binding','Session-based Personalization','Blade Components','Routing','Eloquent ORM'] as $c)
    <span class="badge badge-violet">{{ $c }}</span>
    @endforeach
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
  const ctx = document.getElementById('trendChart');
  if(!ctx) return;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: @json($trendLabels),
      datasets: [{
        data: @json($trendData),
        backgroundColor: (ctx) => {
          const i = ctx.dataIndex;
          const dataArray = @json($trendData);
          const max = Math.max(...dataArray, 1); // Avoid division by zero
          const v = dataArray[i];
          const alpha = 0.2 + (v/max)*0.65;
          return i === 4 ? 'rgba(124,157,255,0.85)' : `rgba(124,157,255,${alpha})`;
        },
        borderRadius: 5,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: {
        backgroundColor:'rgba(13,19,32,0.95)',
        borderColor:'rgba(124,157,255,0.3)',
        borderWidth:1,
        titleColor:'#F5F7FF',
        bodyColor:'#94A3B8',
        padding:10,
        callbacks:{ label: ctx => ` ${ctx.parsed.y} tasks completed` }
      }},
      scales: {
        x: { grid:{display:false}, ticks:{color:'#64748B',font:{size:11}} },
        y: { grid:{color:'rgba(255,255,255,0.04)'}, ticks:{color:'#64748B',font:{size:11}}, border:{display:false} }
      }
    }
  });

  // Dynamic welcome toast
  setTimeout(() => {
    if (window.showToast) {
      showToast('Welcome back, {{ $user['name'] }}! {{ $stats['due_today'] }} task{{ $stats['due_today'] !== 1 ? 's' : '' }} due today.', 'info');
    }
  }, 1200);
});
</script>
@endpush
