<x-layouts.app title="VolunteerHub – Volunteer Management">

<nav class="lp-nav">
    <span class="lp-logo"><span class="lp-dot"></span>VolunteerHub</span>
    <div class="lp-links">
        <a href="#features" class="lp-nav-link">Features</a>
        <a href="#impact" class="lp-nav-link">Impact</a>
        <a href="#donate" class="lp-nav-link">Donate</a>
        <a href="{{ route('login') }}" class="lp-cta">Get started</a>
    </div>
</nav>

<div class="lp-hero">
    <div class="hero-bg"><img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=1400&auto=format&fit=crop&q=60" alt=""></div>
    <div class="hero-in">
        <div class="hero-badge"><span></span>Volunteer management, reimagined</div>
        <h1 class="h1">Organize your<br><em>volunteer force</em><br>with ease</h1>
        <p class="hero-p">VolunteerHub helps nonprofits and community groups recruit, manage, mobilize, track, and engage volunteers — all in one place.</p>
        <div class="hero-btns">
            <a href="{{ route('register') }}" class="btn-hp">Get started free</a>
            <a href="#features" class="btn-ho">Learn more</a>
        </div>
        <div class="hero-stats">
            <div><div class="hs-num">{{ $stats['total_volunteers'] ?: '0' }}</div><div class="hs-lbl">Active volunteers</div></div>
            <div><div class="hs-num">{{ $stats['total_hours'] ?: '0' }}</div><div class="hs-lbl">Hours logged</div></div>
            <div><div class="hs-num">{{ $stats['total_shifts'] ?: '0' }}</div><div class="hs-lbl">Shifts created</div></div>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-card">
            <div style="font-size:.79rem;font-weight:600;margin-bottom:1rem;display:flex;justify-content:space-between;align-items:center">
                <span>Upcoming — Food Drive</span>
                <span style="font-size:.65rem;background:var(--green-l);color:var(--green-d);padding:3px 8px;border-radius:4px;font-weight:700">8 slots</span>
            </div>
            <div class="hc-vol-list">
                <div class="hc-vol"><img class="hc-av-img" src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=80&h=80&auto=format&fit=crop" alt=""><div><div class="hc-vname">Ana Reyes</div><div class="hc-vskill">Medical · Weekends</div></div></div>
                <div class="hc-vol"><img class="hc-av-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=80&h=80&auto=format&fit=crop" alt=""><div><div class="hc-vname">Marco Dela Cruz</div><div class="hc-vskill">Logistics · Both</div></div></div>
                <div class="hc-vol"><img class="hc-av-img" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=80&h=80&auto=format&fit=crop" alt=""><div><div class="hc-vname">Liza Santos</div><div class="hc-vskill">Teaching · Weekdays</div></div></div>
            </div>
        </div>
        <div class="hero-card">
            <div style="font-size:.79rem;font-weight:600;margin-bottom:1rem">Hours by skill</div>
            <div class="hc-prog-row"><div class="hc-prog-label">Medical</div><div class="hc-prog-track"><div class="hc-prog-fill" style="width:75%"></div></div><div class="hc-prog-val">42h</div></div>
            <div class="hc-prog-row"><div class="hc-prog-label">Logistics</div><div class="hc-prog-track"><div class="hc-prog-fill" style="width:50%"></div></div><div class="hc-prog-val">28h</div></div>
            <div class="hc-prog-row"><div class="hc-prog-label">Teaching</div><div class="hc-prog-track"><div class="hc-prog-fill" style="width:27%"></div></div><div class="hc-prog-val">15h</div></div>
        </div>
    </div>
</div>

<div class="lp-sec" id="features">
    <div class="eyebrow">What we offer</div>
    <h2 class="sec-t">Everything you need to <em>mobilize</em> your community</h2>
    <p class="sec-sub">From recruitment to reporting — built for nonprofits, community orgs, and local foundations.</p>
    <div class="feat-grid">
        <div class="fc"><div class="fi fi1">📣</div><h3>Recruit</h3><p>Post opportunities and accept applications with a streamlined onboarding flow.</p></div>
        <div class="fc"><div class="fi fi2">🗂️</div><h3>Manage</h3><p>A full volunteer directory with status, skills, availability, and detailed profiles.</p></div>
        <div class="fc"><div class="fi fi3">📅</div><h3>Mobilize</h3><p>Build shifts, assign volunteers, and track slot availability in real time.</p></div>
        <div class="fc"><div class="fi fi4">⏱️</div><h3>Track</h3><p>Log hours, export reports, and view impact through clear analytics.</p></div>
        <div class="fc"><div class="fi fi5">💬</div><h3>Engage</h3><p>Send targeted announcements to keep volunteers informed and motivated.</p></div>
    </div>
</div>

<div class="impact-strip" id="impact">
    <div class="impact-inner">
        <div><div class="impact-num">12,400+</div><div class="impact-lbl">Volunteers served</div></div>
        <div><div class="impact-num">80,000</div><div class="impact-lbl">Hours of service</div></div>
        <div><div class="impact-num">500+</div><div class="impact-lbl">Organizations</div></div>
        <div><div class="impact-num">2,800+</div><div class="impact-lbl">Families helped</div></div>
    </div>
</div>

<div class="donate-sec" id="donate">
    <div>
        <div class="eyebrow">Support the mission</div>
        <h2 class="sec-t">Every peso helps <em>communities</em> thrive</h2>
        <p class="sec-sub" style="margin-bottom:1rem">Your donation supports volunteer programs, training, and community outreach. Completely optional.</p>
        <div class="donate-amounts">
            <button class="da-btn sel">₱100</button>
            <button class="da-btn">₱250</button>
            <button class="da-btn">₱500</button>
            <button class="da-btn">₱1,000</button>
            <button class="da-btn">₱2,500</button>
            <button class="da-btn">Custom</button>
        </div>
        <div style="background:var(--green-l);border:1px solid rgba(45,106,79,.2);border-radius:var(--r);padding:14px 16px;margin:1rem 0;font-size:.83rem;color:var(--green-d);line-height:1.6">
            💚 Donations are exclusively available to registered volunteers. <strong>Create a free account</strong> to support the mission directly.
        </div>
        <a href="{{ route('register') }}" class="btn-hp" style="width:100%;text-align:center;display:block">Create account to donate ♡</a>
        <p style="font-size:.72rem;color:var(--muted);margin-top:10px;text-align:center">Registration is free. Every contribution goes directly to program costs.</p>
    </div>
    <div class="donate-impact">
        <div class="di-item"><div class="di-icon" style="background:var(--green-l)">🍱</div><div><div class="di-title">₱250 feeds a family</div><div class="di-desc">Covers food pack ingredients for one family at our community kitchen drives.</div></div></div>
        <div class="di-item"><div class="di-icon" style="background:var(--blue-l)">📚</div><div><div class="di-title">₱500 funds a tutoring session</div><div class="di-desc">Supports materials and venue for one literacy session for 10 children.</div></div></div>
        <div class="di-item"><div class="di-icon" style="background:var(--gold-l)">💊</div><div><div class="di-title">₱1,000 supplies a medical mission</div><div class="di-desc">Contributes to medicines and supplies for our free check-up events.</div></div></div>
    </div>
</div>

<div style="padding:0 3rem 6rem">
    <div class="cta-strip">
        <div><h2>Ready to mobilize your volunteers?</h2><p>Join hundreds of organizations already using VolunteerHub to make community work count.</p></div>
        <a href="{{ route('register') }}" class="btn-cw">Get started free →</a>
    </div>
</div>

<footer class="lp-foot">
    <span class="lp-logo" style="font-size:1rem"><span class="lp-dot"></span>VolunteerHub</span>
    <span>© {{ date('Y') }} VolunteerHub · Built for community · DB: vms_volunteerhub</span>
</footer>

{{-- Donation modal removed: donations now require a registered account --}}

@if(session('success'))
<div style="position:fixed;bottom:2rem;right:2rem;background:var(--green-d);color:var(--green-l);padding:10px 18px;border-radius:6px;font-size:.82rem;z-index:999;font-family:var(--font-b);font-weight:500">{{ session('success') }}</div>
@endif
@if(session('info'))
<div style="position:fixed;bottom:2rem;right:2rem;background:#1D5C8F;color:#fff;padding:10px 18px;border-radius:6px;font-size:.82rem;z-index:999;font-family:var(--font-b);font-weight:500">{{ session('info') }}</div>
@endif

<script>
function openMo(id){document.getElementById(id).classList.add('open');}
function closeMo(id){document.getElementById(id).classList.remove('open');}
document.addEventListener('DOMContentLoaded',function(){document.querySelectorAll('.mo-bg').forEach(el=>el.addEventListener('click',e=>{if(e.target===el)el.classList.remove('open');}));});
</script>

</x-layouts.app>
