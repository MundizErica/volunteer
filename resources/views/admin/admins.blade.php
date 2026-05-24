<x-layouts.admin title="Admin Accounts">

<div class="ph">
    <div><div class="ph-t">Admin Accounts</div><div class="ph-s">Only existing admins can create new admin accounts.</div></div>
    <button class="btn btn-p btn-sm" onclick="openMo('mo-add-admin')">+ Add admin</button>
</div>

<div class="panel">
    <div class="phd"><span class="pt">All administrators ({{ $admins->count() }})</span></div>
    <div class="tw">
        <table><thead><tr><th>Name</th><th>Email</th><th>Organization</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($admins as $admin)
            <tr>
                <td><div class="nc">
                    <div class="asb-av">{{ strtoupper(substr($admin->first_name,0,1).substr($admin->last_name,0,1)) }}</div>
                    <div>
                        <div style="font-weight:500">{{ $admin->first_name }} {{ $admin->last_name }}</div>
                        @if($admin->id === auth()->id())<div style="font-size:.69rem;color:var(--green);font-weight:600">You</div>@endif
                    </div>
                </div></td>
                <td style="color:var(--muted);font-size:.82rem">{{ $admin->email }}</td>
                <td style="font-size:.82rem">{{ $admin->organization ?: '—' }}</td>
                <td>
                    @if($admin->id === auth()->id())
                        <span style="font-size:.72rem;color:var(--muted)">Current session</span>
                    @else
                        <form method="POST" action="{{ route('admin.admins.destroy',$admin) }}" onsubmit="return confirm('Remove {{ $admin->first_name }}?')">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-rj btn-xs">Remove</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4"><div class="empty">No admins found.</div></td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>

</x-layouts.admin>
