<x-layouts.volunteer title="Mission Applicants">
<style>
.panel .af label{color:#374151;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em}
.panel .af input,.panel .af select,.panel .af textarea{background:#fff;color:#111827;border:1px solid #d1d5db;border-radius:6px}
.panel .af input:focus,.panel .af select:focus,.panel .af textarea:focus{border-color:#2D6A4F;outline:none;box-shadow:0 0 0 3px rgba(45,106,79,.1)}
.mission-ann-card{border:1px solid var(--border);border-radius:8px;padding:.85rem 1rem;margin-bottom:.6rem;background:#fafaf8}
</style>
 
<div class="ph">
    <div>
        <div class="ph-t">{{ $opportunity->title }}</div>
        <div class="ph-s">Review applicants and post mission announcements.</div>
    </div>
    <a href="{{ route('volunteer.my-missions') }}" class="btn btn-sm">← Back</a>
</div>
 
@if(session('success'))
<div style="margin-bottom:1rem;padding:.75rem 1rem;background:#d1fae5;border-radius:8px;color:#065f46;font-size:.875rem">{{ session('success') }}</div>
@endif
 
<div style="display:grid;grid-template-columns:1fr 380px;gap:1.25rem;align-items:start">
 
{{-- Left: Applicants --}}
<div class="panel"><div class="pb">
    <div style="font-weight:600;font-size:.83rem;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem">
        Applicants ({{ $applicants->count() }})
    </div>
    @forelse($applicants as $applicant)
    <div style="display:flex;align-items:center;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border)">
        <div style="display:flex;align-items:center;gap:.75rem">
            <div class="av av1" style="width:36px;height:36px;font-size:13px">{{ $applicant->initials }}</div>
            <div>
                <div style="font-weight:600;font-size:.875rem">{{ $applicant->full_name }}</div>
                <div style="font-size:.75rem;color:var(--muted)">
                    {{ $applicant->skill }}@if($applicant->profession) · {{ $applicant->profession }}@endif
                </div>
                @if($applicant->pivot->message)
                <div style="font-size:.75rem;color:var(--muted);margin-top:3px;font-style:italic">"{{ $applicant->pivot->message }}"</div>
                @endif
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:.4rem">
            @if($applicant->pivot->status === 'Pending')
            <form method="POST" action="{{ route('volunteer.my-missions.review', [$opportunity, $applicant->id]) }}">
                @csrf
                <button name="action" value="approve" class="btn btn-s btn-xs">Approve</button>
                <button name="action" value="reject"  class="btn btn-rj btn-xs">Reject</button>
            </form>
            @elseif($applicant->pivot->status === 'Approved')
                <span class="badge bg">✓ Approved</span>
            @else
                <span class="badge br">Rejected</span>
            @endif
        </div>
    </div>
    @empty
    <div class="empty">No applicants yet.</div>
    @endforelse
</div></div>
 
{{-- Right: Mission Announcements --}}
<div>
    {{-- Post new announcement --}}
    <div class="panel" style="margin-bottom:1rem"><div class="pb">
        <div style="font-weight:600;font-size:.83rem;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem">
            📢 Post Announcement
        </div>
        <p style="font-size:.78rem;color:var(--muted);margin-bottom:1rem;line-height:1.6">
            Only <strong>approved members</strong> of this mission will see your announcements in their inbox.
        </p>
        <form method="POST" action="{{ route('volunteer.my-missions.announce', $opportunity) }}">
            @csrf
            <div class="af"><label>Title *</label><input type="text" name="title" placeholder="e.g. Schedule Update" required></div>
            <div class="af"><label>Message *</label><textarea name="body" rows="3" placeholder="Write your update here…" required></textarea></div>
            <button type="submit" class="btn btn-p btn-sm" style="width:100%;margin-top:.5rem">Post to mission members</button>
        </form>
    </div></div>
 
    {{-- Past announcements --}}
    <div class="panel"><div class="pb">
        <div style="font-weight:600;font-size:.83rem;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem">
            Past Announcements ({{ $opportunity->missionAnnouncements->count() }})
        </div>
        @forelse($opportunity->missionAnnouncements()->latest()->get() as $ann)
        <div class="mission-ann-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div style="font-size:.84rem;font-weight:600">{{ $ann->title }}</div>
                <form method="POST" action="{{ route('volunteer.mission-announcements.destroy', $ann) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-rj btn-xs" style="font-size:.65rem;padding:2px 6px">✕</button>
                </form>
            </div>
            <div style="font-size:.79rem;color:var(--muted);margin-top:4px;line-height:1.6">{{ $ann->body }}</div>
            <div style="font-size:.68rem;color:var(--muted);margin-top:6px">{{ $ann->created_at->format('M d, Y · g:i A') }}</div>
        </div>
        @empty
        <div class="empty" style="font-size:.8rem">No announcements yet.</div>
        @endforelse
    </div></div>
</div>
 
</div>
</x-layouts.volunteer>
 