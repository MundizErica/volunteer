<x-layouts.volunteer title="Inbox">
<style>
.tab-bar{display:flex;gap:2px;border-bottom:2px solid var(--border);margin-bottom:1.5rem}
.tab-btn{padding:9px 18px;font-size:.8rem;font-weight:600;cursor:pointer;background:none;border:none;border-bottom:2px solid transparent;margin-bottom:-2px;color:var(--muted);transition:.15s;letter-spacing:.02em}
.tab-btn.active{color:var(--green-d);border-bottom-color:var(--green-d)}
.tab-pane{display:none}.tab-pane.active{display:block}
.thread-item{display:flex;align-items:center;gap:.75rem;padding:.7rem 0;border-bottom:1px solid var(--border);cursor:pointer;text-decoration:none;color:inherit}
.thread-item:hover{background:var(--green-l);margin:0 -.5rem;padding:.7rem .5rem;border-radius:6px}
.thread-avatar{width:38px;height:38px;border-radius:50%;background:var(--green-mid);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0}
.thread-name{font-size:.875rem;font-weight:600}
.thread-preview{font-size:.75rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:320px}
.thread-time{font-size:.68rem;color:var(--muted);margin-left:auto;white-space:nowrap}
.unread-dot{width:8px;height:8px;background:var(--green-d);border-radius:50%;flex-shrink:0}
.ann-item{display:flex;gap:.75rem;padding:.85rem 0;border-bottom:1px solid var(--border)}
.ann-ic{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0}
.compose-box{background:var(--green-l);border:1px solid rgba(45,106,79,.15);border-radius:10px;padding:1.25rem;margin-bottom:1.5rem}
.compose-box label{color:#374151;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;display:block;margin-bottom:5px}
.compose-box select,.compose-box textarea{width:100%;padding:9px 12px;border:1px solid #d1d5db;border-radius:6px;background:#fff;color:#111827;font-family:var(--font-b);font-size:.875rem}
.compose-box select:focus,.compose-box textarea:focus{outline:none;border-color:var(--green-d)}
.mission-ann-card{border:1px solid var(--border);border-radius:10px;padding:1rem;margin-bottom:.75rem;background:#fff}
.mission-ann-meta{font-size:.72rem;color:var(--muted);margin-top:6px;display:flex;gap:.75rem;align-items:center}
.badge-mission{background:var(--green-l);color:var(--green-d);font-size:.68rem;padding:2px 8px;border-radius:20px;font-weight:600}
</style>
 
<div class="ph">
    <div><div class="ph-t">Inbox</div><div class="ph-s">Messages, mission updates, and announcements.</div></div>
    <button class="btn btn-p btn-sm" onclick="openCompose()">+ New Message</button>
</div>
 
{{-- Compose Modal --}}
<div class="mo-bg" id="mo-compose">
    <div class="mo">
        <h3>New Message</h3>
        <form method="POST" action="{{ route('volunteer.message.send') }}">
            @csrf
            <div style="margin-bottom:1rem">
                <label class="compose-box" style="padding:0;background:none;border:none">
                    <span style="color:#374151;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;display:block;margin-bottom:5px">To *</span>
                </label>
                <select name="receiver_id" required style="width:100%;padding:9px 12px;border:1px solid #d1d5db;border-radius:6px;background:#fff;color:#111827;font-family:var(--font-b);font-size:.875rem">
                    <option value="">Select a volunteer or admin…</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->full_name }} ({{ ucfirst($u->role) }})</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom:1rem">
                <label style="color:#374151;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;display:block;margin-bottom:5px">Message *</label>
                <textarea name="body" rows="4" placeholder="Write your message…" required style="width:100%;padding:9px 12px;border:1px solid #d1d5db;border-radius:6px;background:#fff;color:#111827;font-family:var(--font-b);font-size:.875rem"></textarea>
            </div>
            <div class="mo-btns">
                <button type="button" class="btn btn-sm" onclick="closeMo('mo-compose')">Cancel</button>
                <button type="submit" class="btn btn-s btn-sm">Send message</button>
            </div>
        </form>
    </div>
</div>
 
@if(session('success'))
<div style="margin-bottom:1rem;padding:.75rem 1rem;background:#d1fae5;border-radius:8px;color:#065f46;font-size:.875rem">{{ session('success') }}</div>
@endif
 
{{-- Tab bar --}}
<div class="tab-bar">
    <button class="tab-btn active" onclick="switchTab('messages',this)">
        💬 Messages
        @if($unreadMessages > 0)<span class="badge bg" style="font-size:.65rem;margin-left:4px">{{ $unreadMessages }}</span>@endif
    </button>
    <button class="tab-btn" onclick="switchTab('mission-ann',this)">🎯 Mission Updates <span class="badge bb" style="font-size:.65rem;margin-left:4px">{{ $missionAnnouncements->count() }}</span></button>
    <button class="tab-btn" onclick="switchTab('system-ann',this)">📢 System Announcements</button>
</div>
 
{{-- Tab: Messages --}}
<div id="tab-messages" class="tab-pane active">
    @forelse($threads as $thread)
    <a href="{{ route('volunteer.thread', $thread['other']->id) }}" class="thread-item">
        <div class="thread-avatar">{{ $thread['other']->initials }}</div>
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:.5rem">
                <div class="thread-name">{{ $thread['other']->full_name }}</div>
                @if($thread['unread'] > 0)<div class="unread-dot"></div>@endif
            </div>
            <div class="thread-preview">{{ $thread['latest']->body }}</div>
        </div>
        <div class="thread-time">{{ $thread['latest']->created_at->diffForHumans() }}</div>
    </a>
    @empty
    <div class="empty" style="padding:2rem">No messages yet. Click <strong>+ New Message</strong> to start a conversation.</div>
    @endforelse
</div>
 
{{-- Tab: Mission Announcements --}}
<div id="tab-mission-ann" class="tab-pane">
    @forelse($missionAnnouncements as $ann)
    <div class="mission-ann-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start">
            <div>
                <div style="font-size:.875rem;font-weight:600;color:var(--ink)">{{ $ann->title }}</div>
                <div style="font-size:.82rem;color:var(--muted);margin-top:4px;line-height:1.6">{{ $ann->body }}</div>
                <div class="mission-ann-meta">
                    <span class="badge-mission">🎯 {{ $ann->opportunity->title }}</span>
                    <span>by {{ $ann->author->full_name }}</span>
                    <span>{{ $ann->created_at->format('M d, Y · g:i A') }}</span>
                </div>
            </div>
            @if($ann->created_by === auth()->id())
            <form method="POST" action="{{ route('volunteer.mission-announcements.destroy', $ann) }}">
                @csrf @method('DELETE')
                <button class="btn btn-rj btn-xs" onclick="return confirm('Delete this announcement?')">✕</button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="empty" style="padding:2rem">No mission announcements yet. Mission creators can post updates to their approved members.</div>
    @endforelse
</div>
 
{{-- Tab: System Announcements --}}
<div id="tab-system-ann" class="tab-pane">
    @php $icons=['info'=>'aic-blue','event'=>'aic-sage','alert'=>'aic-amber','thanks'=>'aic-purple'];$emojis=['info'=>'ℹ️','event'=>'📅','alert'=>'⚠️','thanks'=>'🙏']; @endphp
    @forelse($announcements as $ann)
    <div class="ann-item">
        <div class="ann-ic {{ $icons[$ann->type]??'aic-blue' }}">{{ $emojis[$ann->type]??'ℹ️' }}</div>
        <div>
            <div style="font-size:.875rem;font-weight:600">{{ $ann->title }}</div>
            <div style="font-size:.79rem;color:var(--muted);line-height:1.6;margin-top:3px">{{ $ann->body }}</div>
            <div style="font-size:.69rem;color:var(--muted);margin-top:5px">{{ $ann->created_at->format('M d, Y') }}</div>
        </div>
    </div>
    @empty
    <div class="empty" style="padding:2rem">No system announcements.</div>
    @endforelse
</div>
 
<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}
function openCompose() { openMo('mo-compose'); }
</script>
</x-layouts.volunteer>