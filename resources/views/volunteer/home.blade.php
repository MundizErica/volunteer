<x-layouts.volunteer title="Home">

<div class="vp-hero">
    <div class="vp-ht">Welcome back, {{ auth()->user()->first_name }}!</div>
    <div class="vp-hs">{{ auth()->user()->role === 'applicant' ? 'Your application is pending admin review.' : 'Your volunteer portal — shifts, hours, inbox, and more.' }}</div>
</div>

@if(auth()->user()->role === 'applicant')
<div style="background:var(--gold-l);border:1px solid rgba(199,125,12,.2);border-radius:var(--rl);padding:1.25rem;margin-bottom:1.5rem;font-size:.85rem;color:#7a4800">
    ⏳ <strong>Application pending</strong> — an admin will review and approve your account. You'll have full access once approved.
</div>
@endif

<div class="donate-banner">
    <div><h4>Support our programs 💚</h4><p>Your optional donation helps fund supplies, training, and community outreach.</p></div>
    <a href="#" class="btn-donate" onclick="openMo('mo-donate');return false;">Donate →</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <div class="panel">
        <div class="phd"><span class="pt">My upcoming shifts</span><a href="{{ route('volunteer.shifts') }}" class="btn btn-sm">Browse more →</a></div>
        <div class="pb">
            @forelse($myShifts as $shift)
            @php $pct = $shift->slots>0 ? round($shift->volunteers_count/$shift->slots*100) : 0 @endphp
            <div class="sc" style="margin-bottom:10px">
                <div class="sc-n">{{ $shift->name }}</div>
                <div class="sc-m">📅 {{ $shift->date?->format('M d, Y') }}{{ $shift->time?' · '.$shift->time:'' }}<br>📍 {{ $shift->location?:'TBD' }}</div>
                <div class="pg"><div class="pgf" style="width:{{ $pct }}%"></div></div>
                <div class="sc-sl">{{ $shift->volunteers_count }}/{{ $shift->slots }} slots filled</div>
            </div>
            @empty
            <div class="empty">No shifts yet. <a href="{{ route('volunteer.shifts') }}" style="color:var(--green)">Browse shifts →</a></div>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Latest announcements</span><a href="{{ route('volunteer.inbox') }}" class="btn btn-sm">View all →</a></div>
        <div class="pb">
            @php $icons=['info'=>'aic-blue','event'=>'aic-sage','alert'=>'aic-amber','thanks'=>'aic-purple'];$emojis=['info'=>'ℹ️','event'=>'📅','alert'=>'⚠️','thanks'=>'🙏']; @endphp
            @forelse($announcements as $ann)
            <div class="ann-item">
                <div class="ann-ic {{ $icons[$ann->type]??'aic-blue' }}" style="width:28px;height:28px;font-size:.8rem">{{ $emojis[$ann->type]??'ℹ️' }}</div>
                <div><div style="font-size:.82rem;font-weight:500">{{ $ann->title }}</div><div style="font-size:.7rem;color:var(--muted);margin-top:2px">{{ $ann->created_at->format('M d, Y') }}</div></div>
            </div>
            @empty
            <div class="empty">No announcements yet.</div>
            @endforelse
        </div>
    </div>
</div>

</x-layouts.volunteer>
