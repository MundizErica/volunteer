<x-layouts.admin title="Dashboard">

<div class="ph">
    <div><div class="ph-t">Dashboard</div><div class="ph-s">Welcome back, {{ auth()->user()->first_name }}!</div></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button class="btn btn-p btn-sm" onclick="openMo('mo-av')">+ Add volunteer</button>
        <button class="btn btn-sm" onclick="openMo('mo-as')">+ New shift</button>
        <button class="btn btn-am btn-sm" onclick="openMo('mo-ann')">📢 Announce</button>
    </div>
</div>

<div class="metrics" style="grid-template-columns:repeat(5,1fr)">
    <div class="mc g"><div class="mc-v">{{ $total_volunteers }}</div><div class="mc-l">Total volunteers</div></div>
    <div class="mc b"><div class="mc-v">{{ $active_volunteers }}</div><div class="mc-l">Active</div></div>
    <div class="mc a"><div class="mc-v">{{ $pending_apps }}</div><div class="mc-l">Pending apps</div></div>
    <div class="mc r"><div class="mc-v">{{ $total_hours }}h</div><div class="mc-l">Hours logged</div></div>
    <div class="mc p"><div class="mc-v">₱{{ number_format($total_donations) }}</div><div class="mc-l">Donations</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
    <div class="panel">
        <div class="phd"><span class="pt">Pending applications</span><a href="{{ route('admin.applications') }}" class="btn btn-sm">View all →</a></div>
        <div class="tw"><table><thead><tr><th>Name</th><th>Skill</th><th>Actions</th></tr></thead><tbody>
            @forelse($pending_list as $app)
            <tr>
                <td><div class="nc">
                    <div class="av av{{ ($loop->index%6)+1 }}">{{ strtoupper(substr($app->first_name,0,1).substr($app->last_name,0,1)) }}</div>
                    <div><div style="font-weight:500">{{ $app->first_name }} {{ $app->last_name }}</div><div style="font-size:.71rem;color:var(--muted)">{{ $app->email }}</div></div>
                </div></td>
                <td><span class="badge bb">{{ $app->skill }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.applications.approve',$app) }}" style="display:inline">@csrf @method('PATCH')<button type="submit" class="btn btn-ap btn-xs">Approve</button></form>
                    <form method="POST" action="{{ route('admin.applications.reject',$app) }}" style="display:inline">@csrf @method('PATCH')<button type="submit" class="btn btn-rj btn-xs">Reject</button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3"><div class="empty">No pending applications 🎉</div></td></tr>
            @endforelse
        </tbody></table></div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Upcoming shifts</span><a href="{{ route('admin.mobilize') }}" class="btn btn-sm">View all →</a></div>
        <div style="padding:1.25rem">
            @forelse($upcoming_shifts as $shift)
            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;font-size:.81rem;margin-bottom:4px">
                    <span style="font-weight:500">{{ $shift->name }}</span>
                    <span style="color:var(--muted)">{{ $shift->volunteers_count }}/{{ $shift->slots }}</span>
                </div>
                <div class="pg"><div class="pgf" style="width:{{ $shift->slots>0 ? round($shift->volunteers_count/$shift->slots*100) : 0 }}%"></div></div>
                <div style="font-size:.7rem;color:var(--muted);margin-top:3px">{{ $shift->date?->format('M d, Y') }}</div>
            </div>
            @empty
            <div class="empty" style="padding:1rem">No shifts yet.</div>
            @endforelse
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <div class="panel">
        <div class="phd"><span class="pt">Open opportunities</span><a href="{{ route('admin.recruit') }}" class="btn btn-sm">View all →</a></div>
        <div style="padding:1.25rem">
            @forelse($recent_opps as $opp)
            <div style="padding:9px 0;border-bottom:1px solid #f4f1eb;display:flex;justify-content:space-between;align-items:center">
                <div><div style="font-size:.82rem;font-weight:500">{{ $opp->title }}</div><div style="font-size:.71rem;color:var(--muted)">{{ $opp->applicants_count }}/{{ $opp->slots_needed }} applied</div></div>
                <span class="badge bg">Active</span>
            </div>
            @empty
            <div class="empty" style="padding:1rem">No opportunities yet.</div>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Recent announcements</span><a href="{{ route('admin.engage') }}" class="btn btn-sm">View all →</a></div>
        <div style="padding:1.25rem">
            @php $icons=['info'=>'aic-blue','event'=>'aic-sage','alert'=>'aic-amber','thanks'=>'aic-purple'];$emojis=['info'=>'ℹ️','event'=>'📅','alert'=>'⚠️','thanks'=>'🙏']; @endphp
            @forelse($recent_anns as $ann)
            <div class="ann-item">
                <div class="ann-ic {{ $icons[$ann->type]??'aic-blue' }}" style="width:28px;height:28px;font-size:.8rem">{{ $emojis[$ann->type]??'ℹ️' }}</div>
                <div><div style="font-size:.82rem;font-weight:500">{{ $ann->title }}</div><div style="font-size:.7rem;color:var(--muted)">{{ $ann->created_at->format('M d, Y') }}</div></div>
            </div>
            @empty
            <div class="empty" style="padding:1rem">No announcements yet.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Donations Summary --}}
<div style="margin-top:1.5rem">
    <div class="panel">
        <div class="phd">
            <span class="pt">Donations summary</span>
            <a href="{{ route('admin.donations') }}" class="btn btn-sm">View all →</a>
        </div>
        <div style="padding:1.25rem">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.25rem">
                <div style="text-align:center;padding:.75rem;background:var(--green-l);border-radius:var(--r)">
                    <div style="font-family:var(--font-h);font-style:italic;font-size:1.35rem;color:var(--green-d)">₱{{ number_format($total_donations) }}</div>
                    <div style="font-size:.72rem;color:var(--muted);margin-top:3px">Total raised</div>
                </div>
                <div style="text-align:center;padding:.75rem;background:var(--blue-l);border-radius:var(--r)">
                    <div style="font-family:var(--font-h);font-style:italic;font-size:1.35rem;color:var(--blue)">{{ $recent_donations->count() }}</div>
                    <div style="font-size:.72rem;color:var(--muted);margin-top:3px">Total donations</div>
                </div>
                <div style="text-align:center;padding:.75rem;background:var(--gold-l);border-radius:var(--r)">
                    <div style="font-family:var(--font-h);font-style:italic;font-size:1.35rem;color:var(--amber)">₱{{ number_format($recent_donations->avg('amount') ?? 0) }}</div>
                    <div style="font-size:.72rem;color:var(--muted);margin-top:3px">Avg gift</div>
                </div>
            </div>
            <div style="font-size:.78rem;font-weight:600;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:.04em">Recent donations</div>
            @forelse($recent_donations as $d)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid var(--border)">
                <div>
                    <div style="font-size:.82rem;font-weight:500">{{ $d->donor_name }}</div>
                    <div style="font-size:.7rem;color:var(--muted)">{{ $d->created_at->format('M d, Y') }} · <span class="badge {{ $d->source==='volunteer'?'bg':'bb' }}" style="font-size:.65rem">{{ ucfirst($d->source) }}</span></div>
                </div>
                <span style="font-family:var(--font-h);font-style:italic;color:var(--green-d);font-size:1rem">₱{{ number_format($d->amount) }}</span>
            </div>
            @empty
            <div class="empty" style="padding:1rem">No donations yet.</div>
            @endforelse
        </div>
    </div>
</div>

</x-layouts.admin>
