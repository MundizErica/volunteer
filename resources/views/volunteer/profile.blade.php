<x-layouts.volunteer title="My Profile">
<div class="ph">
    <div><div class="ph-t">My Profile</div></div>
    <a href="{{ route('volunteer.profile.edit') }}" class="btn btn-p btn-sm">Edit Profile</a>
</div>

<div class="panel"><div class="pb">
    <div style="display:flex;align-items:center;gap:1.25rem;margin-bottom:1.75rem">
        <div class="av av1" style="width:52px;height:52px;font-size:16px">{{ strtoupper(substr($user->first_name,0,1).substr($user->last_name,0,1)) }}</div>
        <div>
            <div style="font-family:var(--font-h);font-size:1.5rem;font-style:italic">{{ $user->first_name }} {{ $user->last_name }}</div>
            <div style="font-size:.81rem;color:var(--muted)">{{ $user->email }}</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:140px 1fr;gap:9px 16px;font-size:.875rem">
        <span style="color:var(--muted)">Phone</span><span>{{ $user->phone ?: '—' }}</span>
        <span style="color:var(--muted)">Skill</span><span><span class="badge bb">{{ $user->skill }}</span></span>
        @if($user->profession)
        <span style="color:var(--muted)">Profession</span><span>{{ $user->profession }}</span>
        @endif
        <span style="color:var(--muted)">Availability</span><span>{{ $user->availability }}</span>
        <span style="color:var(--muted)">Total hours</span><span style="font-weight:600;color:var(--green-d)">{{ $user->hours }}h</span>
        <span style="color:var(--muted)">Status</span>
        <span>@if($user->status==='Active')<span class="badge bg">Active</span>@elseif($user->status==='Pending')<span class="badge ba">Pending</span>@else<span class="badge br">{{ $user->status }}</span>@endif</span>
        @if($user->notes)<span style="color:var(--muted)">Notes</span><span>{{ $user->notes }}</span>@endif
    </div>

    @if($user->assignedShifts->count())
    <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
        <div style="font-weight:600;font-size:.83rem;margin-bottom:10px">Assigned shifts ({{ $user->assignedShifts->count() }})</div>
        @foreach($user->assignedShifts as $shift)
        <div style="font-size:.79rem;padding:6px 0;border-bottom:1px solid #f4f1eb;display:flex;justify-content:space-between">
            <span>{{ $shift->name }}</span>
            <span style="color:var(--muted)">{{ $shift->date?->format('M d, Y') }}</span>
        </div>
        @endforeach
    </div>
    @endif
</div></div>
</x-layouts.volunteer>
