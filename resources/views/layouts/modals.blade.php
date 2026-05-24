{{-- ── Add Volunteer ─────────────────────────────────────────── --}}
<div class="mo-bg" id="mo-av"><div class="mo">
<h3>Add Volunteer</h3>
<form method="POST" action="{{ route('admin.volunteers.store') }}">@csrf
<div class="fg2">
    <div class="fg"><label>First name *</label><input type="text" name="first_name" placeholder="Maria" required></div>
    <div class="fg"><label>Last name *</label><input type="text" name="last_name" placeholder="Santos" required></div>
    <div class="fg"><label>Email *</label><input type="email" name="email" placeholder="maria@email.com" required></div>
    <div class="fg"><label>Phone</label><input type="text" name="phone" placeholder="+63 9XX XXX XXXX"></div>
    <div class="fg"><label>Skill</label>
        <select name="skill"><option>Medical</option><option>Logistics</option><option>Teaching</option><option>IT</option><option>Communications</option><option>Cooking</option><option>Administration</option></select>
    </div>
    <div class="fg"><label>Availability</label>
        <select name="availability"><option>Weekdays</option><option>Weekends</option><option>Both</option><option>Flexible</option></select>
    </div>
</div>
<div class="fg"><label>Notes</label><textarea name="notes" placeholder="Any additional info…"></textarea></div>
<div class="mo-btns"><button type="button" class="btn btn-sm" onclick="closeMo('mo-av')">Cancel</button><button type="submit" class="btn btn-s btn-sm">Add volunteer</button></div>
</form></div></div>

{{-- ── Create Shift ──────────────────────────────────────────── --}}
<div class="mo-bg" id="mo-as"><div class="mo">
<h3>Create Shift</h3>
<form method="POST" action="{{ route('admin.shifts.store') }}">@csrf
<div class="fg"><label>Shift name *</label><input type="text" name="name" placeholder="Community food drive" required></div>
<div class="fg2">
    <div class="fg"><label>Date *</label><input type="date" name="date" required></div>
    <div class="fg"><label>Time</label><input type="text" name="time" placeholder="8:00 AM – 12:00 PM"></div>
    <div class="fg"><label>Location</label><input type="text" name="location" placeholder="Barangay Hall, QC"></div>
    <div class="fg"><label>Slots</label><input type="number" name="slots" min="1" value="5"></div>
    <div class="fg"><label>Required skill</label>
        <select name="skill"><option value="">Any</option><option>Medical</option><option>Logistics</option><option>Teaching</option><option>IT</option><option>Communications</option><option>Cooking</option><option>Administration</option></select>
    </div>
    <div class="fg"><label>Group / Team</label><input type="text" name="group" placeholder="e.g. Team Alpha"></div>
</div>
<div class="fg"><label>Description</label><textarea name="description" placeholder="What will volunteers do?"></textarea></div>
<div class="mo-btns"><button type="button" class="btn btn-sm" onclick="closeMo('mo-as')">Cancel</button><button type="submit" class="btn btn-s btn-sm">Create shift</button></div>
</form></div></div>

{{-- ── Post Opportunity ──────────────────────────────────────── --}}
<div class="mo-bg" id="mo-opp"><div class="mo">
<h3>Post Opportunity</h3>
<form method="POST" action="{{ route('admin.opportunities.store') }}">@csrf
<div class="fg"><label>Title *</label><input type="text" name="title" placeholder="Medical volunteer needed" required></div>
<div class="fg"><label>Description</label><textarea name="description" style="height:90px" placeholder="Describe the role and responsibilities…"></textarea></div>
<div class="fg2">
    <div class="fg"><label>Location</label><input type="text" name="location" placeholder="Quezon City"></div>
    <div class="fg"><label>Date / Schedule</label><input type="text" name="date" placeholder="April 2026 · Ongoing"></div>
    <div class="fg"><label>Skill needed</label>
        <select name="skill"><option value="">Any</option><option>Medical</option><option>Logistics</option><option>Teaching</option><option>IT</option><option>Communications</option><option>Cooking</option><option>Administration</option></select>
    </div>
    <div class="fg"><label>Volunteers needed</label><input type="number" name="slots_needed" min="1" value="10"></div>
</div>
<div class="mo-btns"><button type="button" class="btn btn-sm" onclick="closeMo('mo-opp')">Cancel</button><button type="submit" class="btn btn-s btn-sm">Post opportunity</button></div>
</form></div></div>

{{-- ── New Announcement ──────────────────────────────────────── --}}
<div class="mo-bg" id="mo-ann"><div class="mo">
<h3>New Announcement</h3>
<form method="POST" action="{{ route('admin.announcements.store') }}">@csrf
<div class="fg"><label>Title *</label><input type="text" name="title" placeholder="Important update" required></div>
<div class="fg"><label>Message *</label><textarea name="body" style="height:110px" placeholder="Write your message here…" required></textarea></div>
<div class="fg2">
    <div class="fg"><label>Type</label>
        <select name="type"><option value="info">ℹ️ Info</option><option value="event">📅 Event</option><option value="alert">⚠️ Alert</option><option value="thanks">🙏 Thank you</option></select>
    </div>
    <div class="fg"><label>Send to</label>
        <select name="target"><option value="all">All volunteers</option><option value="active">Active only</option></select>
    </div>
</div>
<div class="mo-btns"><button type="button" class="btn btn-sm" onclick="closeMo('mo-ann')">Cancel</button><button type="submit" class="btn btn-s btn-sm">Send announcement</button></div>
</form></div></div>

{{-- ── Log Hours ─────────────────────────────────────────────── --}}
<div class="mo-bg" id="mo-lh"><div class="mo">
<h3>Log Hours</h3>
<form method="POST" action="{{ route('admin.hours.store') }}">@csrf
<div class="fg"><label>Volunteer *</label>
    <select name="volunteer_id">
        @foreach(\App\Models\User::where('role','volunteer')->where('status','Active')->orderBy('first_name')->get() as $v)
            <option value="{{ $v->id }}">{{ $v->first_name }} {{ $v->last_name }}</option>
        @endforeach
    </select>
</div>
<div class="fg2">
    <div class="fg"><label>Activity *</label><input type="text" name="activity" placeholder="Food drive support" required></div>
    <div class="fg"><label>Hours *</label><input type="number" name="hours" min="0.5" step="0.5" value="4" required></div>
    <div class="fg"><label>Date *</label><input type="date" name="logged_date" value="{{ date('Y-m-d') }}" required></div>
</div>
<div class="mo-btns"><button type="button" class="btn btn-sm" onclick="closeMo('mo-lh')">Cancel</button><button type="submit" class="btn btn-s btn-sm">Log hours</button></div>
</form></div></div>

{{-- ── Add Admin ─────────────────────────────────────────────── --}}
<div class="mo-bg" id="mo-add-admin"><div class="mo">
<h3>Add Admin Account</h3>
<p style="font-size:.83rem;color:var(--muted);margin-top:-.75rem;margin-bottom:1.25rem">New admins can sign in immediately after creation.</p>
<form method="POST" action="{{ route('admin.admins.store') }}">@csrf
<div class="fg2">
    <div class="fg"><label>First name *</label><input type="text" name="first_name" placeholder="Juan" required></div>
    <div class="fg"><label>Last name *</label><input type="text" name="last_name" placeholder="dela Cruz" required></div>
</div>
<div class="fg"><label>Organization *</label><input type="text" name="organization" placeholder="QC Community Foundation" required></div>
<div class="fg"><label>Email address *</label><input type="email" name="email" placeholder="juan@org.com" required></div>
<div class="fg2">
    <div class="fg"><label>Password *</label><input type="password" name="password" placeholder="Min. 6 characters" required></div>
    <div class="fg"><label>Confirm password *</label><input type="password" name="password_confirmation" placeholder="Repeat password" required></div>
</div>
<div class="mo-btns"><button type="button" class="btn btn-sm" onclick="closeMo('mo-add-admin')">Cancel</button><button type="submit" class="btn btn-s btn-sm">Create admin</button></div>
</form></div></div>

@include('layouts.donate-modal')

<script>
function openMo(id){document.getElementById(id).classList.add('open');}
function closeMo(id){document.getElementById(id).classList.remove('open');}
document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('.mo-bg').forEach(el=>el.addEventListener('click',e=>{if(e.target===el)el.classList.remove('open');}));
});
</script>
