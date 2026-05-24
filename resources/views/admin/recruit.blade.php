<x-layouts.admin title="Recruit">

<div class="ph">
    <div><div class="ph-t">Recruit</div><div class="ph-s">Post and manage volunteer opportunities.</div></div>
    <button class="btn btn-p btn-sm" onclick="openMo('mo-opp')">+ Post opportunity</button>
</div>

<div class="panel">
    <div class="phd">
        <span class="pt">All opportunities ({{ $opportunities->count() }})</span>
        <form method="GET">
            <select class="fsel" name="status" onchange="this.form.submit()">
                <option value="">All</option>
                <option value="Active" {{ request('status')==='Active'?'selected':'' }}>Active</option>
                <option value="Closed" {{ request('status')==='Closed'?'selected':'' }}>Closed</option>
            </select>
        </form>
    </div>
    <div class="pb">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem">
            @forelse($opportunities as $opp)
            <div class="opp-card">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                    <div style="font-size:.88rem;font-weight:600">{{ $opp->title }}</div>
                    <span class="badge {{ $opp->status==='Active'?'bg':'bgr' }}">{{ $opp->status }}</span>
                </div>
                <p style="font-size:.78rem;color:var(--muted);line-height:1.6;margin-bottom:10px">{{ $opp->description }}</p>
                <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px">
                    @if($opp->skill)<span class="badge bb">{{ $opp->skill }}</span>@endif
                    @if($opp->location)<span class="badge bgr">📍 {{ $opp->location }}</span>@endif
                    @if($opp->date)<span class="badge bgr">📅 {{ $opp->date }}</span>@endif
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:.73rem;color:var(--muted)">{{ $opp->applicants_count }}/{{ $opp->slots_needed }} applied</span>
                    <div style="display:flex;gap:5px">
                        <form method="POST" action="{{ route('admin.opportunities.toggle',$opp) }}">@csrf @method('PATCH')
                            <button type="submit" class="btn btn-xs">{{ $opp->status==='Active'?'Close':'Reopen' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.opportunities.destroy',$opp) }}" onsubmit="return confirm('Delete this opportunity?')">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-rj btn-xs">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty">No opportunities yet. Post your first one!</div>
            @endforelse
        </div>
    </div>
</div>

</x-layouts.admin>
