@extends('layouts.app')
@section('title','My Tasks')
@section('content')

<div x-data="{ view: 'board' }">
<div class="flex items-center justify-between mb-5">
  <div>
    <h1 class="text-lg font-bold text-text-primary" style="letter-spacing:-0.01em;">{{ $project }}</h1>
    <p class="text-xs text-text-muted">Streamlining the onboarding experience for new users.</p>
  </div>
  <div class="flex items-center gap-2">
    <button type="button" @click="view = 'list'; showToast('List view coming soon!', 'info')" :class="view === 'list' ? 'btn-secondary' : 'btn-ghost'" class="flex items-center gap-1.5 text-xs py-2 px-3">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
      List
    </button>
    <button type="button" @click="view = 'board'" :class="view === 'board' ? 'btn-secondary' : 'btn-ghost'" class="flex items-center gap-1.5 text-xs py-2 px-3">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
      Board
    </button>
  </div>
</div>

{{-- Kanban Board --}}
<div class="grid grid-cols-4 gap-4" id="kanban-board" x-show="view === 'board'">
  @foreach($columns as $colKey => $col)
  @php
    $colColors = [
      'todo'=>'text-text-secondary',
      'in_progress'=>'text-accent-blue',
      'review'=>'text-accent-orange',
      'completed'=>'text-accent-green',
    ];
    $colDots = [
      'todo'=>'bg-text-muted',
      'in_progress'=>'bg-accent-blue',
      'review'=>'bg-accent-orange',
      'completed'=>'bg-accent-green',
    ];
  @endphp
  <div class="kanban-col flex flex-col" data-col="{{ $colKey }}" id="col-{{ $colKey }}">
    {{-- Column Header --}}
    <div class="flex items-center justify-between px-4 py-3.5 border-b" style="border-color:var(--border);">
      <div class="flex items-center gap-2">
        <div class="w-2 h-2 rounded-full {{ $colDots[$colKey] }}"></div>
        <span class="text-xs font-semibold {{ $colColors[$colKey] }}">{{ $col['label'] }}</span>
        <span class="text-xs px-1.5 py-0.5 rounded-full font-bold" style="background:var(--input-bg);color:var(--text-muted);">{{ $col['count'] }}</span>
      </div>
      <div class="flex items-center gap-1">
        {{-- + button opens the global Quick Add modal --}}
        <button type="button" @click="$dispatch('open-quick-add', { status: '{{ $colKey }}' })"
                class="w-6 h-6 rounded-md flex items-center justify-center text-text-muted hover:text-text-primary hover:bg-white/5 transition-all"
                title="Add task to {{ $col['label'] }}">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        </button>
      </div>
    </div>

    {{-- Task Cards --}}
    <div class="flex-1 p-3 space-y-2.5 task-drop-zone" data-col="{{ $colKey }}">
      @foreach($col['tasks'] as $task)
      @php
        $tagMap=['new'=>'badge-blue','low'=>'badge-low','medium'=>'badge-medium','done'=>'badge-done','high'=>'badge-high'];
        $prioColors=['high'=>'#EF4444','medium'=>'#F59E0B','low'=>'#22C55E'];
      @endphp
      <div class="task-card-drag p-3.5" draggable="true" data-task-id="{{ $task['id'] }}" data-col="{{ $colKey }}">
        <div class="flex items-start justify-between mb-2.5">
          <div class="flex gap-1.5 flex-wrap">
            @foreach($task['tags'] as $tag)
            <span class="badge {{ $tagMap[$tag] ?? 'badge-blue' }}">{{ strtoupper($tag) }}</span>
            @endforeach
          </div>
          <form action="{{ route('tasks.destroy', $task['id']) }}" method="POST" class="m-0 p-0 flex-shrink-0 ml-1">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-text-muted hover:text-red-400 transition-colors" title="Delete Task">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </form>
        </div>
        <h3 class="text-xs font-semibold text-text-primary mb-1 leading-snug">{{ $task['title'] }}</h3>
        <p class="text-xs text-text-muted leading-relaxed mb-3">{{ $task['desc'] }}</p>
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1 text-text-muted">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="text-xs">{{ $task['due'] }}</span>
          </div>
          <div class="flex -space-x-1.5">
            @foreach($task['assignees'] as $av)
            <div class="w-5 h-5 rounded-full flex items-center justify-center text-white border"
                 style="font-size:0.5rem;font-weight:700;background:linear-gradient(135deg,#7B61FF,#7C9DFF);border-color:var(--bg-card);">
              {{ $av[0] }}
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endforeach
</div>

{{-- Laravel Concepts --}}
<div class="mt-5 card-static p-4 rounded-xl">
  <p class="section-label mb-2">Laravel Concepts Demonstrated</p>
  <div class="flex flex-wrap gap-2">
    @foreach(['CRUD Operations','Resource Controllers','Eloquent ORM','Query Builder','Form Validation','Routing','Blade Loops'] as $c)
    <span class="badge badge-blue">{{ $c }}</span>
    @endforeach
  </div>
</div>

@endsection

@push('scripts')
<script>
// Drag & Drop Kanban
const cards = document.querySelectorAll('.task-card-drag');
const zones = document.querySelectorAll('.task-drop-zone');
let dragged = null;

cards.forEach(card => {
  card.addEventListener('dragstart', () => { dragged = card; setTimeout(() => card.classList.add('dragging'),0); });
  card.addEventListener('dragend', () => { card.classList.remove('dragging'); dragged = null; zones.forEach(z=>z.parentElement.classList.remove('drag-over')); });
});

zones.forEach(zone => {
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.parentElement.classList.add('drag-over'); });
  zone.addEventListener('dragleave', () => zone.parentElement.classList.remove('drag-over'));
  zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.parentElement.classList.remove('drag-over');
    if(dragged && dragged.parentElement !== zone) {
      zone.appendChild(dragged);
      const taskId = dragged.getAttribute('data-task-id');
      const newStatus = zone.getAttribute('data-col');
      
      // Update DB via AJAX
      fetch(`/tasks/${taskId}/status`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: newStatus })
      }).then(res => res.json()).then(data => {
        if(data.success && typeof showToast === 'function') {
           showToast('Task moved successfully!', 'success');
        }
      });
    }
  });
});
</script>
@endpush
