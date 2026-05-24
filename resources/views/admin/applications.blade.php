<x-layouts.admin title="Applications">

<div class="ph">
    <div><div class="ph-t">Applications</div><div class="ph-s">Review and approve volunteer applications.</div></div>
</div>

<div class="panel">
    <div class="phd"><span class="pt">All applications ({{ $applications->count() }})</span></div>
    <div class="tw">
        <table><thead><tr><th>Applicant</th><th>Skill</th><th>Availability</th><th>Preferred shifts</th><th>Notes</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($applications as $app)
            <tr>
                <td><div class="nc">
                    <div class="av av{{ ($loop->index%6)+1 }}">{{ strtoupper(substr($app->first_name,0,1).substr($app->last_name,0,1)) }}</div>
                    <div><div style="font-weight:500">{{ $app->first_name }} {{ $app->last_name }}</div><div style="font-size:.71rem;color:var(--muted)">{{ $app->email }}</div></div>
                </div></td>
                <td><span class="badge bb">{{ $app->skill }}</span></td>
                <td style="font-size:.77rem;color:var(--muted)">{{ $app->availability }}</td>
                <td style="font-size:.74rem;color:var(--muted)">{{ $app->preferredShifts->pluck('name')->join(', ') ?: '—' }}</td>
                <td style="font-size:.74rem;color:var(--muted);max-width:180px">{{ $app->notes ?: '—' }}</td>
                <td>
                    @if($app->status==='Pending')<span class="badge ba">Pending</span>
                    @elseif($app->status==='Approved' || $app->role==='volunteer')<span class="badge bg">Approved</span>
                    @else<span class="badge br">Rejected</span>@endif
                </td>
                <td>
                    <div style="display:flex;gap:5px">
                        @if($app->status==='Pending')
                        <form method="POST" action="{{ route('admin.applications.approve',$app) }}">@csrf @method('PATCH')
                            <button type="submit" class="btn btn-ap btn-xs">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.applications.reject',$app) }}">@csrf @method('PATCH')
                            <button type="submit" class="btn btn-rj btn-xs">Reject</button>
                        </form>
                        @else
                        <span style="font-size:.72rem;color:var(--muted)">Done</span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7"><div class="empty">No applications yet.</div></td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>

</x-layouts.admin>
