<x-layouts.admin title="Donations">

<div class="ph">
    <div><div class="ph-t">Donations</div><div class="ph-s">All voluntary contributions received.</div></div>
    <a href="{{ route('admin.donations.export') }}" class="btn btn-am btn-sm">⬇ Export CSV</a>
</div>

<div class="metrics" style="grid-template-columns:repeat(4,1fr)">
    <div class="mc g"><div class="mc-v">₱{{ number_format($metrics['total']) }}</div><div class="mc-l">Total raised</div></div>
    <div class="mc b"><div class="mc-v">{{ $metrics['count'] }}</div><div class="mc-l">Total donations</div></div>
    <div class="mc a"><div class="mc-v">₱{{ number_format($metrics['average']) }}</div><div class="mc-l">Average gift</div></div>
    <div class="mc p"><div class="mc-v">₱{{ number_format($metrics['today']) }}</div><div class="mc-l">Today</div></div>
</div>

<div class="panel">
    <div class="phd"><span class="pt">All donations</span></div>
    <div class="tw">
        <table><thead><tr><th>Donor</th><th>Amount</th><th>Message</th><th>Date</th><th>Source</th></tr></thead>
        <tbody>
            @forelse($donations as $d)
            <tr>
                <td style="font-weight:500">{{ $d->donor_name }}</td>
                <td><span style="font-family:var(--font-h);font-style:italic;color:var(--green-d);font-size:1rem">₱{{ number_format($d->amount) }}</span></td>
                <td style="font-size:.78rem;color:var(--muted);max-width:200px">{{ $d->message ?: '—' }}</td>
                <td style="color:var(--muted)">{{ $d->created_at->format('M d, Y') }}</td>
                <td><span class="badge {{ $d->source==='volunteer'?'bg':'bb' }}">{{ ucfirst($d->source) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5"><div class="empty">No donations yet.</div></td></tr>
            @endforelse
        </tbody></table>
    </div>
</div>

</x-layouts.admin>
