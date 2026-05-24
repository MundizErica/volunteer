<x-layouts.admin title="Manage Volunteers">

<div class="ph">
    <div><div class="ph-t">Manage</div><div class="ph-s">{{ $volunteers->count() }} volunteer(s) shown</div></div>
    <button class="btn btn-p btn-sm" onclick="openMo('mo-av')">+ Add volunteer</button>
</div>

<div class="panel">
    <div class="phd">
        <form method="GET" action="{{ route('admin.volunteers') }}" class="ctrl" style="margin:0;width:100%">
            <div class="sw">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#706b58" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input class="si" name="search" placeholder="Search name, email or skill…" value="{{ request('search') }}">
            </div>
            <select class="fsel" name="status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach(['Active','Pending','Inactive'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
            <select class="fsel" name="skill" onchange="this.form.submit()">
                <option value="">All skills</option>
                @foreach(['Medical','Logistics','Teaching','IT','Communications','Cooking','Administration'] as $s)
                    <option value="{{ $s }}" {{ request('skill')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="tw">
        <table><thead><tr><th>Volunteer</th><th>Skill</th><th>Availability</th><th>Hours</th><th>Shifts</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($volunteers as $v)
            <tr>
                <td><div class="nc">
                    <div class="av av{{ ($loop->index%6)+1 }}">{{ strtoupper(substr($v->first_name,0,1).substr($v->last_name,0,1)) }}</div>
                    <div><div style="font-weight:500">{{ $v->first_name }} {{ $v->last_name }}</div><div style="font-size:.71rem;color:var(--muted)">{{ $v->email }}</div></div>
                </div></td>
                <td><span class="badge bb">{{ $v->skill }}</span></td>
                <td style="font-size:.77rem;color:var(--muted)">{{ $v->availability }}</td>
                <td style="font-weight:500">{{ $v->hours }}h</td>
                <td>{{ $v->assigned_shifts_count }}</td>
                <td>
                    @if($v->status==='Active')<span class="badge bg">Active</span>
                    @elseif($v->status==='Pending')<span class="badge ba">Pending</span>
                    @else<span class="badge br">{{ $v->status }}</span>@endif
                </td>
                <td>
                    <div style="display:flex;gap:5px">
                        <form method="POST" action="{{ route('admin.volunteers.status',$v) }}">@csrf @method('PATCH')
                            <button type="submit" class="btn btn-xs">Toggle</button>
                        </form>
                        <form method="POST" action="{{ route('admin.volunteers.destroy',$v) }}" onsubmit="return confirm('Remove {{ $v->first_name }}?')">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-rj btn-xs">Remove</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7"><div class="empty">No volunteers found.</div></td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>

</x-layouts.admin>
