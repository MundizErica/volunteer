<x-layouts.volunteer title="Message Thread">
<style>
.msg-wrap{display:flex;flex-direction:column;gap:.5rem;padding:1rem 0;min-height:300px;max-height:520px;overflow-y:auto}
.msg-row{display:flex;align-items:flex-end;gap:.5rem}
.msg-row.mine{flex-direction:row-reverse}
.msg-bubble{max-width:68%;padding:.6rem .9rem;border-radius:14px;font-size:.845rem;line-height:1.55}
.msg-row.mine  .msg-bubble{background:var(--green-d);color:#fff;border-bottom-right-radius:4px}
.msg-row.theirs .msg-bubble{background:#f3f4f6;color:#111827;border-bottom-left-radius:4px}
.msg-time{font-size:.63rem;color:var(--muted);white-space:nowrap;margin-bottom:2px}
.msg-avatar{width:28px;height:28px;border-radius:50%;background:var(--green-mid);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;flex-shrink:0}
.reply-box{border-top:1px solid var(--border);padding-top:1rem;margin-top:.5rem;display:flex;gap:.5rem;align-items:flex-end}
.reply-box textarea{flex:1;padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;background:#fff;color:#111827;font-family:var(--font-b);font-size:.875rem;resize:none}
.reply-box textarea:focus{outline:none;border-color:var(--green-d)}
</style>
 
<div class="ph">
    <div>
        <div class="ph-t" style="display:flex;align-items:center;gap:.6rem">
            <div style="width:36px;height:36px;border-radius:50%;background:var(--green-mid);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700">{{ $user->initials }}</div>
            {{ $user->full_name }}
        </div>
        <div class="ph-s">{{ ucfirst($user->role) }}@if($user->skill) · {{ $user->skill }}@endif</div>
    </div>
    <a href="{{ route('volunteer.inbox') }}" class="btn btn-sm">← Back to inbox</a>
</div>
 
@if(session('success'))
<div style="margin-bottom:1rem;padding:.75rem 1rem;background:#d1fae5;border-radius:8px;color:#065f46;font-size:.875rem">{{ session('success') }}</div>
@endif
 
<div class="panel"><div class="pb">
    <div class="msg-wrap" id="msg-wrap">
        @forelse($messages as $msg)
        @php $mine = $msg->sender_id === auth()->id() @endphp
        <div class="msg-row {{ $mine ? 'mine' : 'theirs' }}">
            @if(!$mine)
            <div class="msg-avatar">{{ $msg->sender->initials }}</div>
            @endif
            <div>
                <div class="msg-bubble">{{ $msg->body }}</div>
                <div class="msg-time" style="{{ $mine ? 'text-align:right' : '' }}">{{ $msg->created_at->format('M d · g:i A') }}</div>
            </div>
        </div>
        @empty
        <div class="empty" style="padding:2rem;text-align:center">Start the conversation below.</div>
        @endforelse
    </div>
 
    <form method="POST" action="{{ route('volunteer.message.send') }}" class="reply-box">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $user->id }}">
        <textarea name="body" rows="2" placeholder="Write a message…" required onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.closest('form').submit()}"></textarea>
        <button type="submit" class="btn btn-p btn-sm" style="height:38px">Send</button>
    </form>
</div></div>
 
<script>
// Auto-scroll to bottom of messages
const wrap = document.getElementById('msg-wrap');
if (wrap) wrap.scrollTop = wrap.scrollHeight;
</script>
</x-layouts.volunteer>