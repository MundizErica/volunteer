<x-layouts.volunteer title="My Hours">
<div class="ph">
    <div><div class="ph-t">My Hours</div></div>
    <button class="btn btn-s btn-sm" onclick="openMo('mo-sh')">+ Self-submit hours</button>
</div>

<div class="metrics" style="grid-template-columns:repeat(4,1fr)">
    <div class="mc g"><div class="mc-v">{{ $metrics['total'] }}h</div><div class="mc-l">Total hours</div></div>
    <div class="mc b"><div class="mc-v">{{ $metrics['admin_logged'] }}</div><div class="mc-l">Admin-logged</div></div>
    <div class="mc a"><div class="mc-v">{{ $metrics['self_submitted'] }}</div><div class="mc-l">Self-submitted</div></div>
    <div class="mc p"><div class="mc-v">{{ $metrics['shifts'] }}</div><div class="mc-l">Shifts assigned</div></div>
</div>

<div class="panel">
    <div class="phd"><span class="pt">Hours log</span></div>
    <div class="tw">
        <table><thead><tr><th>Activity</th><th>Hours</th><th>Date</th><th>Logged by</th></tr></thead>
        <tbody>
            @forelse($log as $entry)
            <tr>
                <td>{{ $entry->activity }}</td>
                <td style="font-weight:500">{{ $entry->hours }}h</td>
                <td style="color:var(--muted)">{{ $entry->logged_date?->format('M d, Y') }}</td>
                <td><span class="badge {{ $entry->logged_by==='self'?'ba':'bg' }}">{{ $entry->logged_by==='self'?'Self-submitted':'Admin' }}</span></td>
            </tr>
            @empty
            <tr><td colspan="4"><div class="empty">No hours logged yet.</div></td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>

{{-- Self-submit modal --}}
<div class="mo-bg" id="mo-sh"><div class="mo">
    <h3>Self-Submit Hours</h3>
    <form method="POST" action="{{ route('volunteer.hours.store') }}">@csrf
        <div class="fg2">
            <div class="fg"><label>Activity *</label><input type="text" name="activity" placeholder="Food drive support" required></div>
            <div class="fg"><label>Hours *</label><input type="number" name="hours" min="0.5" step="0.5" value="2" required></div>
            <div class="fg"><label>Date *</label><input type="date" name="logged_date" value="{{ date('Y-m-d') }}" required></div>
        </div>
        <div class="mo-btns">
            <button type="button" class="btn btn-sm" onclick="closeMo('mo-sh')">Cancel</button>
            <button type="submit" class="btn btn-s btn-sm">Submit</button>
        </div>
    </form>
</div></div>
</x-layouts.volunteer>
