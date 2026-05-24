<x-layouts.volunteer title="My Missions">
<div class="ph">
    <div><div class="ph-t">My Missions</div><div class="ph-s">Missions you created and manage.</div></div>
    <a href="{{ route('volunteer.my-missions.create') }}" class="btn btn-p btn-sm">+ Create Mission</a>
</div>

@if(session('success'))
<div style="margin:0 1.5rem 1rem;padding:.75rem 1rem;background:#d1fae5;border-radius:8px;color:#065f46;font-size:.875rem">{{ session('success') }}</div>
@endif

<div class="panel"><div class="pb">
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem">
    @forelse($missions as $mission)
    <div class="opp-card">
        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
            <div style="font-size:.88rem;font-weight:600">{{ $mission->title }}</div>
            <span class="badge {{ $mission->status==='Active'?'bg':'bgr' }}">{{ $mission->status }}</span>
        </div>
        <p style="font-size:.78rem;color:var(--muted);line-height:1.6;margin-bottom:10px">{{ $mission->description ?: 'No description.' }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px">
            @if($mission->skill)<span class="badge bb">{{ $mission->skill }}</span>@endif
            @if($mission->location)<span class="badge bgr">📍 {{ $mission->location }}</span>@endif
            @if($mission->date)<span class="badge bgr">📅 {{ $mission->date }}</span>@endif
        </div>
        <div style="font-size:.73rem;color:var(--muted);margin-bottom:10px">{{ $mission->applicants_count }}/{{ $mission->slots_needed }} applicants</div>
        <div style="display:flex;gap:5px;flex-wrap:wrap">
            <a href="{{ route('volunteer.my-missions.applicants', $mission) }}" class="btn btn-s btn-xs">Review Applicants</a>
            <form method="POST" action="{{ route('volunteer.my-missions.toggle', $mission) }}">@csrf @method('PATCH')
                <button class="btn btn-xs">{{ $mission->status==='Active'?'Close':'Reopen' }}</button>
            </form>
            <form method="POST" action="{{ route('volunteer.my-missions.destroy', $mission) }}" onsubmit="return confirm('Delete this mission?')">@csrf @method('DELETE')
                <button class="btn btn-rj btn-xs">Delete</button>
            </form>
        </div>
    </div>
    @empty
    <div class="empty">You haven't created any missions yet. <a href="{{ route('volunteer.my-missions.create') }}">Create your first one!</a></div>
    @endforelse
    </div>
</div></div>
</x-layouts.volunteer>
