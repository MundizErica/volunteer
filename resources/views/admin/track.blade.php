<x-layouts.admin title="Track">

<div class="ph">
    <div><div class="ph-t">Track</div><div class="ph-s">Monitor volunteer hours and activity.</div></div>
    <div style="display:flex;gap:8px">
        <button class="btn btn-p btn-sm" onclick="openMo('mo-lh')">+ Log hours</button>
        <a href="{{ route('admin.hours.export') }}" class="btn btn-am btn-sm">⬇ Export CSV</a>
    </div>
</div>

<div class="metrics" style="grid-template-columns:repeat(4,1fr)">
    <div class="mc g"><div class="mc-v">{{ $metrics['total_hours'] }}h</div><div class="mc-l">Total hours</div></div>
    <div class="mc b"><div class="mc-v">{{ $metrics['active_volunteers'] }}</div><div class="mc-l">Active volunteers</div></div>
    <div class="mc a"><div class="mc-v">{{ $metrics['log_entries'] }}</div><div class="mc-l">Log entries</div></div>
    <div class="mc p"><div class="mc-v">{{ $metrics['top_hours'] }}h</div><div class="mc-l">Top volunteer</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
    <div class="panel">
        <div class="phd"><span class="pt">Hours by skill</span></div>
        <div class="pb">
            @php $max = $skillHours->max('total') ?: 1 @endphp
            @forelse($skillHours as $row)
            <div class="hr-row">
                <div class="hr-lbl">{{ $row->skill }}</div>
                <div class="hr-track"><div class="hr-fill" style="width:{{ round($row->total/$max*100) }}%"></div></div>
                <div class="hr-val">{{ $row->total }}h</div>
            </div>
            @empty
            <div class="empty">No hours logged yet.</div>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Top volunteers</span></div>
        <div class="pb">
            @forelse($topVols as $i => $v)
            <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f4f1eb">
                <div style="font-size:.75rem;font-weight:700;color:var(--muted);width:18px">{{ $i+1 }}</div>
                <div class="av av{{ ($i%6)+1 }}" style="width:28px;height:28px;font-size:9px">{{ strtoupper(substr($v->first_name,0,1).substr($v->last_name,0,1)) }}</div>
                <div style="flex:1;font-size:.82rem;font-weight:500">{{ $v->first_name }} {{ $v->last_name }}</div>
                <div style="font-weight:600;font-size:.82rem;color:var(--green-d)">{{ $v->hours }}h</div>
            </div>
            @empty
            <div class="empty">No hours yet.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="panel">
    <div class="phd"><span class="pt">Hours log</span></div>
    <div class="tw">
        <table><thead><tr><th>Volunteer</th><th>Activity</th><th>Hours</th><th>Date</th><th>Logged by</th></tr></thead>
        <tbody>
            @forelse($hoursLog as $log)
            <tr>
                <td><div class="nc">
                    @if($log->volunteer)
                    <div class="av av1" style="width:24px;height:24px;font-size:8px">{{ strtoupper(substr($log->volunteer->first_name,0,1).substr($log->volunteer->last_name,0,1)) }}</div>
                    <span>{{ $log->volunteer->first_name }} {{ $log->volunteer->last_name }}</span>
                    @else<span style="color:var(--muted)">Unknown</span>@endif
                </div></td>
                <td>{{ $log->activity }}</td>
                <td style="font-weight:500">{{ $log->hours }}h</td>
                <td style="color:var(--muted)">{{ $log->logged_date?->format('M d, Y') }}</td>
                <td><span class="badge {{ $log->logged_by==='self'?'ba':'bg' }}">{{ $log->logged_by==='self'?'Self-submitted':'Admin' }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5"><div class="empty">No hours logged yet.</div></td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>

</x-layouts.admin>
