<x-layouts.admin title="Mobilize">

<div class="ph">
    <div><div class="ph-t">Mobilize</div><div class="ph-s">Schedule and staff your shifts.</div></div>
    <button class="btn btn-p btn-sm" onclick="openMo('mo-as')">+ New shift</button>
</div>

<div class="panel">
    <div class="phd">
        <span class="pt">All shifts ({{ $shifts->count() }})</span>
        <form method="GET">
            <select class="fsel" name="skill" onchange="this.form.submit()">
                <option value="">All skills</option>
                @foreach(['Medical','Logistics','Teaching','IT','Communications','Cooking','Administration'] as $s)
                    <option value="{{ $s }}" {{ request('skill')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="pb">
        @if($shifts->count())
        <div class="cg">
            @foreach($shifts as $shift)
            @php $pct = $shift->slots > 0 ? round($shift->volunteers_count/$shift->slots*100) : 0 @endphp
            <div class="sc">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
                    <div class="sc-n">{{ $shift->name }}</div>
                    @if($shift->skill)<span class="badge bb" style="font-size:.62rem">{{ $shift->skill }}</span>@endif
                </div>
                <div class="sc-m">
                    📅 {{ $shift->date?->format('M d, Y') }}{{ $shift->time ? ' · '.$shift->time : '' }}<br>
                    📍 {{ $shift->location ?: 'TBD' }}
                    @if($shift->group)<br>👥 {{ $shift->group }}@endif
                </div>
                <div class="pg"><div class="pgf" style="width:{{ $pct }}%"></div></div>
                <div style="display:flex;justify-content:space-between;font-size:.71rem;color:var(--muted);margin-top:4px;margin-bottom:10px">
                    <span>{{ $shift->volunteers_count }}/{{ $shift->slots }} slots filled</span>
                    <span>{{ $pct }}%</span>
                </div>
                <details>
                    <summary style="font-size:.79rem;cursor:pointer;color:var(--green);font-weight:500;margin-bottom:8px">Assign volunteers</summary>
                    <form method="POST" action="{{ route('admin.shifts.assign',$shift) }}" style="margin-top:8px">
                        @csrf @method('PATCH')
                        <div style="max-height:160px;overflow-y:auto;border:1px solid var(--border);border-radius:6px;padding:8px">
                            @foreach($volunteers as $v)
                            <label style="display:flex;align-items:center;gap:8px;padding:4px 0;cursor:pointer;font-size:.79rem">
                                <input type="checkbox" name="volunteers[]" value="{{ $v->id }}" style="accent-color:var(--green)"
                                    {{ $shift->volunteers->contains($v->id) ? 'checked' : '' }}>
                                {{ $v->first_name }} {{ $v->last_name }} <span style="color:var(--muted)">({{ $v->skill }})</span>
                            </label>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-s btn-xs" style="margin-top:8px;width:100%">Save assignments</button>
                    </form>
                </details>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty">No shifts yet. Create your first shift!</div>
        @endif
    </div>
</div>

</x-layouts.admin>
