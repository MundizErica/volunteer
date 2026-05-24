<x-layouts.volunteer title="Browse Shifts">
<div class="ph"><div><div class="ph-t">Browse Shifts</div><div class="ph-s">Select the shifts you want to join.</div></div></div>

<div class="panel"><div class="phd"><span class="pt">Available shifts</span></div>
<div class="pb">
<form method="POST" action="{{ route('volunteer.shifts.preferences') }}">@csrf
<div class="cg" style="grid-template-columns:repeat(auto-fill,minmax(210px,1fr))">
@forelse($shifts as $shift)
@php
    $pct  = $shift->slots>0 ? round($shift->volunteers_count/$shift->slots*100) : 0;
    $full = $shift->volunteers_count >= $shift->slots && !in_array($shift->id,$myIds);
    $sel  = in_array($shift->id,$myIds);
@endphp
<label class="sp-card {{ $sel?'sel':'' }} {{ $full?'full':'' }}">
    <input type="checkbox" name="shifts[]" value="{{ $shift->id }}" {{ $sel?'checked':'' }} {{ $full?'disabled':'' }} style="display:none">
    <div style="font-size:.86rem;font-weight:600;margin-bottom:4px">{{ $shift->name }}</div>
    <div style="font-size:.73rem;color:var(--muted);line-height:1.6;margin-bottom:8px">
        📅 {{ $shift->date?->format('M d, Y') }}{{ $shift->time?' · '.$shift->time:'' }}<br>
        📍 {{ $shift->location?:'TBD' }}
        @if($shift->skill)<br>🎯 {{ $shift->skill }}@endif
    </div>
    @if($full)<div style="font-size:.69rem;color:var(--red);font-weight:500">Slots full</div>@endif
    <div style="height:3px;background:var(--warm);border-radius:2px;margin-top:8px;overflow:hidden">
        <div style="height:100%;background:var(--green);border-radius:2px;width:{{ $pct }}%"></div>
    </div>
    <div style="font-size:.69rem;color:var(--muted);margin-top:4px">{{ $shift->volunteers_count }}/{{ $shift->slots }} slots</div>
</label>
@empty
<div class="empty">No shifts available yet.</div>
@endforelse
</div>
<div style="margin-top:1.25rem;text-align:right">
    <button type="submit" class="btn btn-s btn-sm">Save preferences</button>
</div>
</form>
</div></div>

@push('scripts')
<script>
document.querySelectorAll('.sp-card:not(.full)').forEach(card=>{
    card.addEventListener('click',function(e){
        if(e.target.tagName==='BUTTON'||e.target.tagName==='INPUT')return;
        const cb=this.querySelector('input[type=checkbox]');
        cb.checked=!cb.checked;
        this.classList.toggle('sel',cb.checked);
    });
});
</script>
@endpush
</x-layouts.volunteer>
