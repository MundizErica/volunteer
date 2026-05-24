<x-layouts.admin title="Reports">

<div class="ph">
    <div><div class="ph-t">Reports</div></div>
    <a href="{{ route('admin.hours.export') }}" class="btn btn-am btn-sm">⬇ Export volunteers CSV</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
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
            @empty <div class="empty">No data yet.</div>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Volunteer status breakdown</span></div>
        <div class="pb">
            @php $total = $statusBreakdown->sum('count') ?: 1 @endphp
            @foreach($statusBreakdown as $row)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f4f1eb">
                @if($row->status==='Active')<span class="badge bg">Active</span>
                @elseif($row->status==='Pending')<span class="badge ba">Pending</span>
                @else<span class="badge br">{{ $row->status }}</span>@endif
                <div style="text-align:right">
                    <div style="font-weight:600">{{ $row->count }}</div>
                    <div style="font-size:.71rem;color:var(--muted)">{{ round($row->count/$total*100) }}%</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Shift fill rates</span></div>
        <div class="pb">
            @forelse($shifts as $shift)
            @php $pct = $shift->slots > 0 ? round($shift->volunteers_count/$shift->slots*100) : 0 @endphp
            <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;font-size:.79rem;margin-bottom:3px">
                    <span style="font-weight:500">{{ $shift->name }}</span>
                    <span style="color:var(--muted)">{{ $shift->volunteers_count }}/{{ $shift->slots }} ({{ $pct }}%)</span>
                </div>
                <div class="pg"><div class="pgf" style="width:{{ $pct }}%"></div></div>
            </div>
            @empty <div class="empty">No shifts yet.</div>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="phd"><span class="pt">Summary</span></div>
        <div class="pb">
            @php
                $totalHours = \App\Models\User::where('role','volunteer')->sum('hours');
                $totalVols  = \App\Models\User::where('role','volunteer')->count();
                $avgHours   = $totalVols > 0 ? round($totalHours/$totalVols,1) : 0;
            @endphp
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div style="text-align:center;padding:1rem;background:var(--green-l);border-radius:var(--r)">
                    <div style="font-family:var(--font-h);font-size:1.8rem;font-style:italic;color:var(--green-d)">{{ $totalHours }}</div>
                    <div style="font-size:.72rem;color:var(--muted);margin-top:3px">Total hours</div>
                </div>
                <div style="text-align:center;padding:1rem;background:var(--blue-l);border-radius:var(--r)">
                    <div style="font-family:var(--font-h);font-size:1.8rem;font-style:italic;color:var(--blue)">{{ $avgHours }}</div>
                    <div style="font-size:.72rem;color:var(--muted);margin-top:3px">Avg hours/volunteer</div>
                </div>
            </div>
        </div>
    </div>
</div>

</x-layouts.admin>
