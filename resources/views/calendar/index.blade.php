@extends('layouts.app')
@section('title','Calendar')
@section('content')

<div class="grid grid-cols-12 gap-5">
  {{-- Main Calendar --}}
  <div class="col-span-8">
    <div class="card p-5" x-data="{ calView: 'month' }">
      {{-- Header --}}
      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
          {{-- Prev month --}}
          <a href="{{ route('calendar', ['year' => $prevYear, 'month' => $prevMonth]) }}"
             class="btn-ghost py-1.5 px-3 text-xs flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
          </a>
          <h1 class="text-base font-bold text-text-primary" style="letter-spacing:-0.01em;">{{ $month }} {{ $year }}</h1>
          {{-- Next month --}}
          <a href="{{ route('calendar', ['year' => $nextYear, 'month' => $nextMonth]) }}"
             class="btn-ghost py-1.5 px-3 text-xs flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" @click="calView='month'"
                  :class="calView==='month' ? 'btn-secondary' : 'btn-ghost'"
                  class="text-xs py-1.5 px-3">Month</button>
          <button type="button" @click="calView='week'"
                  :class="calView==='week' ? 'btn-secondary' : 'btn-ghost'"
                  class="text-xs py-1.5 px-3">Week</button>
          <div x-data="{ modalOpen: false }">
            <button @click="modalOpen = true" class="btn-primary text-xs py-1.5 px-3 flex items-center gap-1.5">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
              New Event
            </button>

            {{-- Modal --}}
            <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
              <div @click.away="modalOpen = false" class="card p-6 w-full max-w-md relative">
                <button @click="modalOpen = false" class="absolute top-4 right-4 text-text-muted hover:text-text-primary">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <h2 class="text-lg font-bold text-text-primary mb-4">Add New Event</h2>
                <form action="{{ route('calendar.store') }}" method="POST" class="space-y-4">
                  @csrf
                  <div><label class="block text-xs text-text-secondary mb-1">Event Title</label><input type="text" name="title" required class="input-field w-full"></div>
                  <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-xs text-text-secondary mb-1">Start Time</label><input type="datetime-local" name="start_time" required class="input-field w-full"></div>
                    <div><label class="block text-xs text-text-secondary mb-1">End Time</label><input type="datetime-local" name="end_time" class="input-field w-full"></div>
                  </div>
                  <div><label class="block text-xs text-text-secondary mb-1">Location</label><input type="text" name="location" class="input-field w-full"></div>
                  <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="modalOpen = false" class="btn-ghost text-xs py-2 px-4">Cancel</button>
                    <button type="submit" class="btn-primary text-xs py-2 px-4">Save Event</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Month view --}}
      <div x-show="calView==='month'">
        {{-- Day headers --}}
        <div class="grid grid-cols-7 mb-2">
          @foreach(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $dh)
          <div class="text-center text-xs font-medium text-text-muted py-2">{{ substr($dh,0,3) }}</div>
          @endforeach
        </div>

        {{-- Calendar grid --}}
        @php
          $eventsGrouped = collect($events)->groupBy('day')->toArray();
        @endphp
        <div class="grid grid-cols-7 gap-1">
          @for($i=0;$i<$startDay;$i++)
          <div class="min-h-20 rounded-lg p-1.5" style="background:rgba(255,255,255,0.01);">
            <span class="text-xs text-text-muted opacity-30">{{ 30-$startDay+$i+1 }}</span>
          </div>
          @endfor

          @for($d=1;$d<=$totalDays;$d++)
          @php $isToday=$d===$todayDay; $evs=$eventsGrouped[$d]??[]; @endphp
          <div class="min-h-20 rounded-lg p-1.5 transition-all cursor-pointer group"
               style="background:{{ $isToday?'rgba(124,157,255,0.08)':'rgba(255,255,255,0.01)' }};border:1px solid {{ $isToday?'rgba(124,157,255,0.3)':'rgba(255,255,255,0.04)' }};"
               onmouseover="this.style.background='rgba(255,255,255,0.04)'"
               onmouseout="this.style.background='{{ $isToday?'rgba(124,157,255,0.08)':'rgba(255,255,255,0.01)' }}'">
            <div class="flex items-center justify-between mb-1">
              <span class="text-xs font-{{ $isToday?'bold':'medium' }}"
                    style="color:{{ $isToday?'#7C9DFF':'#94A3B8' }};{{ $isToday?'background:rgba(124,157,255,0.2);padding:1px 5px;border-radius:4px;':'' }}">{{ $d }}</span>
            </div>
            @foreach($evs as $ev)
            <div class="rounded-md px-1.5 py-1 mt-1" style="background:rgba({{ $ev['cat']==='work'?'124,157,255':($ev['cat']==='design'?'123,97,255':'79,209,255') }},0.15);">
              <p class="text-xs font-medium truncate" style="color:{{ $ev['cat']==='work'?'#7C9DFF':($ev['cat']==='design'?'#7B61FF':'#4FD1FF') }};font-size:0.65rem;">{{ $ev['time'] }}</p>
              <p class="text-xs truncate" style="color:#F5F7FF;font-size:0.7rem;">{{ $ev['title'] }}</p>
            </div>
            @endforeach
          </div>
          @endfor

          @php $remaining = 42-$totalDays-$startDay; @endphp
          @for($i=1;$i<=$remaining;$i++)
          <div class="min-h-20 rounded-lg p-1.5" style="background:rgba(255,255,255,0.01);">
            <span class="text-xs text-text-muted opacity-30">{{ $i }}</span>
          </div>
          @endfor
        </div>
      </div>

      {{-- Week view (simplified) --}}
      <div x-show="calView==='week'" x-cloak>
        <div class="grid grid-cols-7 gap-2">
          @for($d=0;$d<7;$d++)
          @php $day = now()->startOfWeek()->addDays($d); @endphp
          <div class="rounded-xl p-3 text-center" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.06);">
            <p class="text-xs text-text-muted mb-1">{{ $day->format('D') }}</p>
            <p class="text-sm font-bold {{ $day->isToday() ? 'text-accent-blue' : 'text-text-primary' }}"
               style="{{ $day->isToday() ? 'background:rgba(124,157,255,0.2);border-radius:6px;padding:2px 6px;' : '' }}">
              {{ $day->day }}
            </p>
          </div>
          @endfor
        </div>
        <p class="text-xs text-text-muted text-center mt-6">Week view – click any day to see events.</p>
      </div>
    </div>
  </div>

  {{-- Right Sidebar --}}
  <div class="col-span-4 space-y-4">
    {{-- Upcoming events --}}
    <div class="card p-5">
      <h2 class="text-sm font-semibold text-text-primary mb-4">Upcoming Events</h2>
      <div class="space-y-3">
        @foreach($events as $ev)
        @php
          $colors=['work'=>['bg'=>'rgba(124,157,255,0.12)','c'=>'#7C9DFF'],'design'=>['bg'=>'rgba(123,97,255,0.12)','c'=>'#7B61FF'],'meeting'=>['bg'=>'rgba(79,209,255,0.12)','c'=>'#4FD1FF'],'health'=>['bg'=>'rgba(34,197,94,0.12)','c'=>'#22C55E']];
          $style = $colors[$ev['cat']] ?? $colors['work'];
        @endphp
        <div class="flex items-center gap-3 p-2.5 rounded-xl transition-all"
             style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.05);"
             onmouseover="this.style.borderColor='rgba(124,157,255,0.2)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
          <div class="w-9 h-9 rounded-xl flex flex-col items-center justify-center flex-shrink-0" style="background:{{ $style['bg'] }};">
            <span class="font-bold" style="font-size:0.75rem;color:{{ $style['c'] }};line-height:1;">{{ $ev['day'] }}</span>
            <span style="font-size:0.55rem;color:{{ $style['c'] }};text-transform:uppercase;">{{ $month }}</span>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold text-text-primary truncate">{{ $ev['title'] }}</p>
            <p class="text-xs text-text-muted">{{ $ev['time'] }}</p>
          </div>
          <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:{{ $style['c'] }};"></span>
        </div>
        @endforeach
      </div>
    </div>

    {{-- Category Legend --}}
    <div class="card p-5">
      <h2 class="text-sm font-semibold text-text-primary mb-3">Categories</h2>
      <div class="space-y-2">
        @foreach([['Work','#7C9DFF','rgba(124,157,255,0.12)'],['Design','#7B61FF','rgba(123,97,255,0.12)'],['Meetings','#4FD1FF','rgba(79,209,255,0.12)'],['Health','#22C55E','rgba(34,197,94,0.12)']] as [$label,$c,$bg])
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" checked class="w-3.5 h-3.5 rounded" style="accent-color:{{ $c }};">
          <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0" style="background:{{ $c }};"></span>
          <span class="text-xs text-text-secondary">{{ $label }}</span>
        </label>
        @endforeach
      </div>
    </div>

    {{-- Laravel concepts --}}
    <div class="card-static p-4 rounded-xl">
      <p class="section-label mb-2">Laravel Concepts</p>
      <div class="flex flex-wrap gap-1.5">
        @foreach(['Routing','Request Handling','Date Filtering','DB Relationships','Blade'] as $c)
        <span class="badge badge-blue">{{ $c }}</span>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
