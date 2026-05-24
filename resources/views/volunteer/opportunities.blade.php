<x-layouts.volunteer title="Opportunities">
<div class="ph"><div><div class="ph-t">Opportunities</div><div class="ph-s">Browse and apply to open volunteer missions.</div></div></div>
<div class="panel"><div class="phd"><span class="pt">Open opportunities ({{ $opportunities->count() }})</span></div>
<div class="pb"><div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem">
@forelse($opportunities as $opp)
@php $applied = in_array($opp->id, $appliedIds) @endphp
<div class="opp-card">
    <div style="display:flex;justify-content:space-between;margin-bottom:8px"><div style="font-size:.88rem;font-weight:600">{{ $opp->title }}</div><span class="badge bg">Active</span></div>
    <p style="font-size:.78rem;color:var(--muted);line-height:1.6;margin-bottom:10px">{{ $opp->description }}</p>
    <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px">
        @if($opp->skill)<span class="badge bb">{{ $opp->skill }}</span>@endif
        @if($opp->location)<span class="badge bgr">📍 {{ $opp->location }}</span>@endif
        @if($opp->date)<span class="badge bgr">📅 {{ $opp->date }}</span>@endif
    </div>
    <div style="font-size:.73rem;color:var(--muted);margin-bottom:10px">{{ $opp->applicants_count }}/{{ $opp->slots_needed }} applied</div>
    @if(!$applied)
    <form method="POST" action="{{ route('volunteer.opportunities.apply',$opp) }}">@csrf
        <input type="text" name="message" placeholder="Optional message to mission creator…" style="width:100%;margin-bottom:8px;font-size:.78rem">
        <button type="submit" class="btn btn-sm btn-s" style="width:100%">Apply</button>
    </form>
    @else
    <form method="POST" action="{{ route('volunteer.opportunities.apply',$opp) }}">@csrf
        <button type="submit" class="btn btn-sm btn-rj" style="width:100%">Withdraw Application</button>
    </form>
    @endif
</div>
@empty
<div class="empty">No open opportunities right now. Check back soon!</div>
@endforelse
</div></div></div>
</x-layouts.volunteer>
