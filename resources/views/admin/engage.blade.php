<x-layouts.admin title="Engage">

<div class="ph">
    <div><div class="ph-t">Engage</div><div class="ph-s">Send announcements to your volunteers.</div></div>
    <button class="btn btn-p btn-sm" onclick="openMo('mo-ann')">+ New announcement</button>
</div>

<div class="panel">
    <div class="phd"><span class="pt">All announcements ({{ $announcements->count() }})</span></div>
    <div class="pb">
        @php $icons=['info'=>'aic-blue','event'=>'aic-sage','alert'=>'aic-amber','thanks'=>'aic-purple'];$emojis=['info'=>'ℹ️','event'=>'📅','alert'=>'⚠️','thanks'=>'🙏']; @endphp
        @forelse($announcements as $ann)
        <div class="ann-item">
            <div class="ann-ic {{ $icons[$ann->type]??'aic-blue' }}">{{ $emojis[$ann->type]??'ℹ️' }}</div>
            <div style="flex:1">
                <div style="font-size:.875rem;font-weight:600">{{ $ann->title }}</div>
                <div style="font-size:.79rem;color:var(--muted);margin-top:3px;line-height:1.6">{{ $ann->body }}</div>
                <div style="font-size:.69rem;color:var(--muted);margin-top:5px">
                    {{ $ann->created_at->format('M d, Y') }} ·
                    {{ $ann->target==='all' ? 'All volunteers' : 'Active only' }} ·
                    Sent by {{ $ann->sender?->first_name ?? 'Admin' }}
                </div>
            </div>
            <form method="POST" action="{{ route('admin.announcements.destroy',$ann) }}" onsubmit="return confirm('Delete this announcement?')">@csrf @method('DELETE')
                <button type="submit" class="btn btn-rj btn-xs">Delete</button>
            </form>
        </div>
        @empty
        <div class="empty">No announcements yet. Send your first one!</div>
        @endforelse
    </div>
</div>

</x-layouts.admin>
