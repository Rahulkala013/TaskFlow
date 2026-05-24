@extends('layouts.app')
@section('title','Reminders')
@section('content')

<div class="flex items-center justify-between mb-5">
  <div>
    <h1 class="text-lg font-bold text-text-primary" style="letter-spacing:-0.01em;">Reminders</h1>
    <p class="text-xs text-text-muted">Stay on top of your deadlines and scheduled tasks.</p>
  </div>
  <div x-data="{ modalOpen: false }">
    <button @click="modalOpen = true" class="btn-primary flex items-center gap-1.5 text-xs py-2 px-4">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
      New Reminder
    </button>

    {{-- Modal --}}
    <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
      <div @click.away="modalOpen = false" class="card p-6 w-full max-w-md relative">
        <button @click="modalOpen = false" class="absolute top-4 right-4 text-text-muted hover:text-text-primary">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <h2 class="text-lg font-bold text-text-primary mb-4">Add New Reminder</h2>
        <form action="{{ route('reminders.store') }}" method="POST" class="space-y-4">
          @csrf
          <div><label class="block text-xs text-text-secondary mb-1">Reminder Title</label><input type="text" name="title" required class="input-field w-full"></div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs text-text-secondary mb-1">Due Time</label><input type="datetime-local" name="due_time" required class="input-field w-full"></div>
            <div class="relative">
              <label class="block text-xs text-text-secondary mb-1">Priority</label>
              <select name="priority" required class="input-field w-full cursor-pointer">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
              </select>
            </div>
          </div>
          <div><label class="block text-xs text-text-secondary mb-1">Description</label><textarea name="description" class="input-field w-full" rows="2" placeholder="Optional details..."></textarea></div>
          <div class="flex justify-end gap-2 mt-4">
            <button type="button" @click="modalOpen = false" class="btn-ghost text-xs py-2 px-4">Cancel</button>
            <button type="submit" class="btn-primary text-xs py-2 px-4">Save Reminder</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="grid grid-cols-12 gap-5">
  <div class="col-span-8 space-y-3">

    {{-- Active reminders --}}
    <div class="card-static p-4 rounded-xl mb-1">
      <p class="section-label mb-3">Active ({{ count(array_filter($reminders, fn($r)=>!$r['done'])) }})</p>
      <div class="space-y-2.5">
        @foreach($reminders as $r)
        @if(!$r['done'])
        @php
          $typeIcons=['deadline'=>['path'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0','color'=>'#EF4444','bg'=>'rgba(239,68,68,0.12)'],
            'task'=>['path'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4','color'=>'#7C9DFF','bg'=>'rgba(124,157,255,0.12)'],
            'calendar'=>['path'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z','color'=>'#4FD1FF','bg'=>'rgba(79,209,255,0.12)'],
            'email'=>['path'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','color'=>'#22C55E','bg'=>'rgba(34,197,94,0.12)']];
          $ti = $typeIcons[$r['type']] ?? $typeIcons['task'];
          $prioBadge=['high'=>'badge-high','medium'=>'badge-medium','low'=>'badge-low'][$r['priority']];
        @endphp
        <div class="flex items-center gap-4 p-4 rounded-xl transition-all"
             style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.07);"
             onmouseover="this.style.borderColor='rgba(124,157,255,0.2)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.07)'">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:{{ $ti['bg'] }};">
            <svg class="w-5 h-5" style="color:{{ $ti['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $ti['path'] }}"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-text-primary">{{ $r['title'] }}</p>
            <p class="text-xs text-text-muted">{{ $r['desc'] }}</p>
          </div>
          <div class="text-right flex-shrink-0">
            <p class="text-xs font-medium" style="color:{{ $r['priority']==='high'?'#EF4444':'#94A3B8' }};">{{ $r['due'] }}</p>
            <span class="badge {{ $prioBadge }} mt-1">{{ strtoupper($r['priority']) }}</span>
          </div>
          <div class="flex items-center gap-1.5 flex-shrink-0">
            {{-- Mark done --}}
            <form action="{{ route('reminders.done', $r['id']) }}" method="POST" class="m-0 p-0">
              @csrf
              @method('PATCH')
              <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-accent-green transition-all hover:bg-green-500/10" title="Mark done">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              </button>
            </form>
            {{-- Delete --}}
            <form action="{{ route('reminders.destroy', $r['id']) }}" method="POST" class="m-0 p-0">
              @csrf
              @method('DELETE')
              <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-text-muted transition-all hover:text-red-400 hover:bg-red-500/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </form>
          </div>
        </div>
        @endif
        @endforeach
      </div>
    </div>

    {{-- Completed --}}
    <div class="card-static p-4 rounded-xl">
      <p class="section-label mb-3">Completed ({{ count(array_filter($reminders, fn($r)=>$r['done'])) }})</p>
      <div class="space-y-2">
        @foreach($reminders as $r)
        @if($r['done'])
        <div class="flex items-center gap-4 p-3.5 rounded-xl" style="background:rgba(255,255,255,0.01);border:1px solid rgba(255,255,255,0.04);opacity:0.6;">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:rgba(34,197,94,0.08);">
            <svg class="w-4 h-4 text-accent-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm text-text-secondary line-through">{{ $r['title'] }}</p>
            <p class="text-xs text-text-muted">{{ $r['due'] }}</p>
          </div>
          {{-- Delete completed reminder --}}
          <form action="{{ route('reminders.destroy', $r['id']) }}" method="POST" class="m-0 p-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-text-muted hover:text-red-400 transition-colors">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </form>
        </div>
        @endif
        @endforeach
      </div>
    </div>
  </div>

  {{-- Sidebar --}}
  <div class="col-span-4 space-y-4">
    {{-- Stats cards (real counts) --}}
    @php
      $pending  = count(array_filter($reminders, fn($r)=>!$r['done']));
      $done     = count(array_filter($reminders, fn($r)=>$r['done']));
      $overdue  = count(array_filter($reminders, fn($r)=>!$r['done'] && $r['raw_due'] && $r['raw_due']->isPast() && !$r['raw_due']->isToday()));
      $today    = count(array_filter($reminders, fn($r)=>!$r['done'] && $r['raw_due'] && $r['raw_due']->isToday()));
    @endphp
    <div class="grid grid-cols-2 gap-3">
      @foreach([['Pending',$pending,'#7C9DFF','rgba(124,157,255,0.1)'],['Overdue',$overdue,'#EF4444','rgba(239,68,68,0.1)'],['Today',$today,'#F59E0B','rgba(245,158,11,0.1)'],['Done',$done,'#22C55E','rgba(34,197,94,0.1)']] as [$l,$v,$c,$bg])
      <div class="card p-4 text-center">
        <p class="text-xl font-bold" style="color:{{ $c }};">{{ $v }}</p>
        <p class="text-xs text-text-muted mt-0.5">{{ $l }}</p>
      </div>
      @endforeach
    </div>

    {{-- Notification types --}}
    <div class="card p-5">
      <h2 class="text-sm font-semibold text-text-primary mb-4">Reminder Channels</h2>
      <div class="space-y-3">
        @foreach([['Email Reminders','#22C55E','Send digest emails for upcoming tasks'],['Calendar Alerts','#7C9DFF','Sync with Google Calendar'],['Push Notifications','#7B61FF','Browser & mobile alerts'],['SMS Alerts','#F59E0B','Text for high-priority items']] as [$label,$c,$desc])
        <div class="flex items-center justify-between p-3 rounded-xl" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.06);">
          <div class="flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full" style="background:{{ $c }};"></span>
            <div>
              <p class="text-xs font-medium text-text-primary">{{ $label }}</p>
              <p class="text-xs text-text-muted">{{ $desc }}</p>
            </div>
          </div>
          <button type="button" class="toggle on flex-shrink-0"></button>
        </div>
        @endforeach
      </div>
    </div>

    <div class="card-static p-4 rounded-xl">
      <p class="section-label mb-2">Laravel Concepts</p>
      <div class="flex flex-wrap gap-1.5">
        @foreach(['Mail Notifications','Sessions','Cookies','Queued Jobs','Scheduled Commands'] as $c)
        <span class="badge badge-blue">{{ $c }}</span>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
