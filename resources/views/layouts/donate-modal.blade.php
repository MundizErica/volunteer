<div class="mo-bg" id="mo-donate">
    <div class="mo">
        <h3>Make a donation ♡</h3>
        <p style="font-size:.83rem;color:var(--muted);margin-top:-.75rem;margin-bottom:1.25rem;line-height:1.6">Completely optional — every peso goes directly to community programs.</p>
        <form method="POST" action="{{ route('volunteer.donate') }}">
            @csrf
            <div class="fg">
                <label>Donating as</label>
                <input type="text" name="donor_name" value="{{ auth()->user()->first_name ?? '' }} {{ auth()->user()->last_name ?? '' }}" placeholder="Your name">
            </div>
            <div class="fg"><label>Amount (₱)</label>
                <div class="mo-amounts">
                    <button type="button" class="mo-da" onclick="moDa(this,100)">₱100</button>
                    <button type="button" class="mo-da sel" onclick="moDa(this,250)">₱250</button>
                    <button type="button" class="mo-da" onclick="moDa(this,500)">₱500</button>
                    <button type="button" class="mo-da" onclick="moDa(this,1000)">₱1,000</button>
                </div>
                <input type="number" name="amount" id="don-amt" placeholder="Or enter custom amount (₱)" min="1"
                    style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:var(--r);font-family:var(--font-b);font-size:.875rem;color:var(--ink)"
                    oninput="document.querySelectorAll('.mo-da').forEach(b=>b.classList.remove('sel'))">
            </div>
            <div class="fg"><label>Message (optional)</label><textarea name="message" placeholder="Leave a note of encouragement…"></textarea></div>
            <div style="background:var(--green-l);border:1px solid rgba(45,106,79,.2);border-radius:var(--r);padding:12px 14px;font-size:.78rem;color:var(--green-d);line-height:1.6;margin-bottom:1rem">
                💚 In production, connect to GCash, PayMaya, or your preferred payment gateway.
            </div>
            <div class="mo-btns">
                <button type="button" class="btn btn-sm" onclick="closeMo('mo-donate')">Maybe later</button>
                <button type="submit" class="btn btn-s btn-sm">Confirm donation</button>
            </div>
        </form>
        <div class="donate-note">Logged in as {{ auth()->user()->email ?? '' }} · Donations are voluntary</div>
    </div>
</div>
<script>
function moDa(btn,val){document.querySelectorAll('.mo-da').forEach(b=>b.classList.remove('sel'));btn.classList.add('sel');document.getElementById('don-amt').value=val;}
</script>
