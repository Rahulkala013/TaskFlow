@extends('layouts.app')
@section('title','Notifications')
@section('content')

<div class="flex items-center justify-between mb-5">
  <div>
    <h1 class="text-lg font-bold text-text-primary" style="letter-spacing:-0.01em;">Notifications</h1>
    <p class="text-xs text-text-muted">{{ count(array_filter($notifications, fn($n)=>!$n['read'])) }} unread</p>
  </div>
  <div class="flex gap-2">
    {{-- Mark all read --}}
    <form action="{{ route('notifications.markAllRead') }}" method="POST">
      @csrf
      <button type="submit" class="btn-ghost text-xs py-2 px-4">Mark all read</button>
    </form>
    {{-- Clear all --}}
    <form action="{{ route('notifications.clearAll') }}" method="POST" onsubmit="return confirm('Clear all notifications?')">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn-ghost text-xs py-2 px-4">Clear all</button>
    </form>
  </div>
</div>

<div class="grid grid-cols-12 gap-5">
  <div class="col-span-8 space-y-2">
    @php
      $iconMap=['check'=>'M5 13l4 4L19 7','bell'=>'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9','user'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z','alert'=>'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z','mail'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','code'=>'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'];
      $colorMap=['green'=>['bg'=>'rgba(34,197,94,0.12)','c'=>'#22C55E'],'blue'=>['bg'=>'rgba(124,157,255,0.12)','c'=>'#7C9DFF'],'violet'=>['bg'=>'rgba(123,97,255,0.12)','c'=>'#7B61FF'],'orange'=>['bg'=>'rgba(245,158,11,0.12)','c'=>'#F59E0B'],'cyan'=>['bg'=>'rgba(79,209,255,0.12)','c'=>'#4FD1FF']];
      $shownUnread=false; $shownRead=false;
    @endphp

    @if(empty($notifications))
      <div class="card p-8 text-center text-text-muted text-sm">No notifications to show.</div>
    @else
      @foreach($notifications as $notif)
      @php $style=$colorMap[$notif['color']]??$colorMap['blue']; @endphp
      @if(!$notif['read'] && !$shownUnread) <p class="section-label px-1 pt-1 pb-1">Unread</p> @php $shownUnread=true; @endphp @endif
      @if($notif['read'] && !$shownRead) <p class="section-label px-1 pt-3 pb-1">Earlier</p> @php $shownRead=true; @endphp @endif
      <div class="notif-item {{ !$notif['read']?'unread':'' }}" style="{{ !$notif['read']?'background:rgba(124,157,255,0.03);':'' }}">
        <div class="flex items-start gap-3.5">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:{{ $style['bg'] }};">
            <svg class="w-4 h-4" style="color:{{ $style['c'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconMap[$notif['icon']]??$iconMap['bell'] }}"/></svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <p class="text-sm font-semibold text-text-primary">{{ $notif['title'] }}</p>
              <span class="text-xs text-text-muted flex-shrink-0">{{ $notif['time'] }}</span>
            </div>
            <p class="text-xs text-text-secondary mt-0.5 leading-relaxed">{{ $notif['desc'] }}</p>
          </div>
          @if(!$notif['read'])<span class="w-2 h-2 rounded-full flex-shrink-0 mt-1" style="background:#7C9DFF;"></span>@endif
        </div>
      </div>
      @endforeach
    @endif
  </div>

  <div class="col-span-4 space-y-4">
    <div class="card p-5">
      <h2 class="text-sm font-semibold text-text-primary mb-4">Preferences</h2>
      <div class="space-y-3.5">
        @foreach(['Task Reminders','Deadline Alerts','Team Updates','Email Digest','API Activity'] as $pref)
        <div class="flex items-center justify-between">
          <span class="text-xs text-text-secondary">{{ $pref }}</span>
          <button type="button" class="toggle {{ in_array($pref,['Task Reminders','Deadline Alerts','Email Digest'])?'on':'' }}"></button>
        </div>
        @endforeach
      </div>
    </div>
    <div class="card p-5">
      <h2 class="text-sm font-semibold text-text-primary mb-3">Summary</h2>
      <div class="space-y-2">
        @foreach([['Unread',count(array_filter($notifications,fn($n)=>!$n['read'])),'#7C9DFF'],['Total',count($notifications),'#94A3B8'],['This Week',count($notifications),'#22C55E']] as [$l,$v,$c])
        <div class="flex items-center justify-between p-2.5 rounded-lg" style="background:rgba(255,255,255,0.02);">
          <span class="text-xs text-text-secondary">{{ $l }}</span>
          <span class="text-sm font-bold" style="color:{{ $c }};">{{ $v }}</span>
        </div>
        @endforeach
      </div>
    </div>
    <div class="card-static p-4 rounded-xl">
      <p class="section-label mb-2">Laravel Concepts</p>
      <div class="flex flex-wrap gap-1.5">
        @foreach(['Notifications','Mail','Events','Listeners','Queues'] as $c)
        <span class="badge badge-blue">{{ $c }}</span>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
