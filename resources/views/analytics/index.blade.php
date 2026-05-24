@extends('layouts.app')
@section('title','Analytics')
@section('content')

<div class="card p-6 mb-5 relative overflow-hidden">
  <div class="absolute top-0 right-0 w-80 h-full pointer-events-none" style="background:radial-gradient(ellipse at 100% 50%,rgba(34,197,94,0.08) 0%,transparent 70%);"></div>
  <div class="grid grid-cols-12 gap-6 items-center">
    <div class="col-span-9">
      <p class="section-label mb-1">Performance Summary</p>
      <h1 class="text-xl font-bold text-text-primary mb-2" style="letter-spacing:-0.01em;">Overall Productivity Score: <span style="color:#7C9DFF;">{{ $score }}%</span></h1>
      <p class="text-sm text-text-secondary mb-4 max-w-xl">
        @if($total > 0)
          Your task completion rate is <span class="font-semibold" style="color:#7C9DFF;">{{ $score }}%</span>. Keep focusing on high-priority items to improve your score.
        @else
          No tasks yet. Create your first task to start tracking your productivity score.
        @endif
      </p>
      <div class="flex gap-2">
        <a href="{{ route('analytics.export') }}" class="btn-secondary text-xs py-2 px-4 inline-flex items-center justify-center">Download Report</a>
        <button type="button" onclick="document.getElementById('insights-section').scrollIntoView({behavior: 'smooth'})" class="btn-ghost text-xs py-2 px-4">View Insights</button>
      </div>
    </div>
    <div class="col-span-3 flex justify-center">
      <div class="relative w-28 h-28">
        <svg class="w-full h-full -rotate-90" viewBox="0 0 112 112">
          <circle cx="56" cy="56" r="46" fill="none" stroke="var(--border)" stroke-width="8"/>
          <circle cx="56" cy="56" r="46" fill="none" stroke="url(#scoreGrad)" stroke-width="8" stroke-linecap="round"
                  stroke-dasharray="{{ round(2*M_PI*46,2) }}" stroke-dashoffset="{{ round(2*M_PI*46*(1-$score/100),2) }}"/>
          <defs><linearGradient id="scoreGrad" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#22C55E"/><stop offset="100%" stop-color="#4FD1FF"/></linearGradient></defs>
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
          <span class="text-2xl font-bold text-text-primary">{{ $score }}</span>
          <span class="text-xs text-accent-green font-medium">{{ $scoreLabel }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="insights-section" class="grid grid-cols-12 gap-5 mb-5 pt-2">
  <div class="col-span-8 card p-5">
    <div class="flex items-center justify-between mb-4">
      <div><h2 class="text-sm font-semibold text-text-primary">Tasks Completed per Day</h2><p class="text-xs text-text-muted">Daily activity for the last 7 days</p></div>
      <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm" style="background:#7C9DFF;"></span><span class="text-xs text-text-muted">Completed</span></div>
    </div>
    <div style="height:180px;"><canvas id="analyticsBarChart"></canvas></div>
  </div>
  <div class="col-span-4 card p-5">
    <h2 class="text-sm font-semibold text-text-primary mb-4">Category Breakdown</h2>
    <div class="flex justify-center mb-4" style="height:140px;"><canvas id="categoryChart"></canvas></div>
    <div class="space-y-2">
      @foreach($categories as $cat)
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-sm" style="background:{{ $cat['color'] }};"></span><span class="text-xs text-text-secondary">{{ $cat['label'] }}</span></div>
        <span class="text-xs font-semibold text-text-primary">{{ $cat['val'] }}</span>
      </div>
      @endforeach
    </div>
  </div>
</div>

<div class="card p-5 mb-5">
  <div class="flex items-center justify-between mb-4">
    <h2 class="text-sm font-semibold text-text-primary">Activity Intensity</h2>
    <div class="flex items-center gap-1.5 text-xs text-text-muted">
      <span>Less</span>
      @foreach([20,40,60,80,100] as $op)
      <span class="w-3 h-3 rounded-sm" style="background:rgba(124,157,255,{{ $op/100 }});"></span>
      @endforeach
      <span>More</span>
    </div>
  </div>
  <div class="overflow-x-auto"><div class="flex gap-1" style="min-width:max-content;">
    <div class="flex flex-col gap-1 mr-2">
      @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dv)
      <div style="height:14px;font-size:0.6rem;color:#64748B;line-height:14px;width:28px;text-align:right;padding-right:4px;">{{ $dv }}</div>
      @endforeach
    </div>
    @for($w=0;$w<15;$w++)
    <div class="flex flex-col gap-1">
      @for($dv=0;$dv<7;$dv++)
      @php $lvl = $activity[$w][$dv]; @endphp
      <div class="heat-cell h{{ $lvl }}"></div>
      @endfor
    </div>
    @endfor
  </div></div>
</div>

<div class="card p-5 mb-5">
  <div class="flex items-center justify-between mb-4">
    <h2 class="text-sm font-semibold text-text-primary">Monthly Goals</h2>
    <button class="text-xs" style="color:#7C9DFF;">All Goals →</button>
  </div>
  <div class="space-y-5">
    @foreach($goals as $goal)
    @php $gradMap=['accent-blue'=>'linear-gradient(90deg,#7B61FF,#7C9DFF)','accent-green'=>'linear-gradient(90deg,#16a34a,#22C55E)','accent-violet'=>'linear-gradient(90deg,#6d28d9,#7B61FF)']; @endphp
    <div>
      <div class="flex items-center justify-between mb-1.5">
        <div><p class="text-xs font-semibold text-text-primary">{{ $goal['title'] }}</p><p class="text-xs text-text-muted">{{ $goal['sub'] }}</p></div>
        <span class="text-sm font-bold text-text-primary">{{ $goal['pct'] }}%</span>
      </div>
      <div class="h-1.5 rounded-full" style="background:var(--border);">
        <div class="h-full rounded-full" style="width:{{ $goal['pct'] }}%;background:{{ $gradMap[$goal['color']] }};"></div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<div class="card-static p-4 rounded-xl">
  <p class="section-label mb-2">Laravel Concepts Demonstrated</p>
  <div class="flex flex-wrap gap-2">
    @foreach(['REST API Rendering','JSON Responses','Controllers','Chart.js Integration','Blade Directives','Dynamic Data'] as $c)
    <span class="badge badge-violet">{{ $c }}</span>
    @endforeach
  </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
  const b=document.getElementById('analyticsBarChart');
  if(b){new Chart(b,{type:'bar',data:{labels:@json(array_column($barData,'day')),datasets:[{data:@json(array_column($barData,'val')),backgroundColor:(c)=>{const v=@json(array_column($barData,'val'));const mx=Math.max(...v,1);return c.dataIndex===3?'rgba(124,157,255,0.9)':`rgba(124,157,255,${0.25+v[c.dataIndex]/mx*0.55})`;},borderRadius:5,borderSkipped:false}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{backgroundColor:'rgba(13,19,32,0.95)',borderColor:'rgba(124,157,255,0.3)',borderWidth:1,titleColor:'#F5F7FF',bodyColor:'#94A3B8',padding:10,callbacks:{label:ctx=>` ${ctx.parsed.y} tasks completed`}}},scales:{x:{grid:{display:false},ticks:{color:'#64748B',font:{size:10}}},y:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'#64748B',font:{size:10},stepSize:1},border:{display:false}}}}});}
  const c=document.getElementById('categoryChart');
  if(c){new Chart(c,{type:'doughnut',data:{labels:@json(array_column($categories,'label')),datasets:[{data:@json(array_column($categories,'val')),backgroundColor:@json(array_column($categories,'color')),borderWidth:2,borderColor:'#121826'}]},options:{responsive:true,maintainAspectRatio:false,cutout:'70%',plugins:{legend:{display:false},tooltip:{backgroundColor:'rgba(13,19,32,0.95)',borderColor:'rgba(124,157,255,0.3)',borderWidth:1,titleColor:'#F5F7FF',bodyColor:'#94A3B8',padding:10}}}});}
});
</script>
@endpush
