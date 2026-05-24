<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Volunteer Portal' }} – VolunteerHub</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body style="display:flex;min-height:100vh">

<nav class="vol-sidebar">
    <div class="vsb-logo"><span class="lp-dot"></span>VolunteerHub</div>
    <div class="vsb-sub">Volunteer Portal</div>

    <div class="vsb-sec">My Portal</div>
    <a href="{{ route('volunteer.home') }}"          class="vnb {{ request()->routeIs('volunteer.home') ? 'active':'' }}"><span class="vni">🏠</span>Home</a>
    <a href="{{ route('volunteer.opportunities') }}" class="vnb {{ request()->routeIs('volunteer.opportunities') ? 'active':'' }}"><span class="vni">📣</span>Opportunities</a>
    <a href="{{ route('volunteer.my-missions') }}"   class="vnb {{ request()->routeIs('volunteer.my-missions*') ? 'active':'' }}"><span class="vni">🎯</span>My Missions</a>
    <a href="{{ route('volunteer.shifts') }}"        class="vnb {{ request()->routeIs('volunteer.shifts') ? 'active':'' }}"><span class="vni">📅</span>Browse Shifts</a>
    <a href="{{ route('volunteer.hours') }}"         class="vnb {{ request()->routeIs('volunteer.hours') ? 'active':'' }}"><span class="vni">⏱️</span>My Hours</a>
    <a href="{{ route('volunteer.inbox') }}"         class="vnb {{ request()->routeIs('volunteer.inbox') ? 'active':'' }}">
        <span class="vni">💬</span>Inbox
        @php $unread = \App\Models\Announcement::whereDoesntHave('readBy',fn($q)=>$q->where('user_id',auth()->id()))->count() @endphp
        @if($unread > 0)<span class="vnb-badge">{{ $unread }}</span>@endif
    </a>
    <a href="{{ route('volunteer.profile') }}" class="vnb {{ request()->routeIs('volunteer.profile') ? 'active':'' }}"><span class="vni">👤</span>My Profile</a>
    <a href="#" class="vnb" onclick="openMo('mo-donate');return false;"><span class="vni">💚</span>Donate</a>

    <div class="vsb-foot">
        <div class="vsb-user">
            <div class="vsb-av">{{ strtoupper(substr(auth()->user()->first_name,0,1).substr(auth()->user()->last_name,0,1)) }}</div>
            <div>
                <div class="vsb-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                <div class="vsb-role">{{ auth()->user()->role === 'applicant' ? 'Applicant – Pending' : 'Active volunteer' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="vsb-out">← Sign out</button>
        </form>
    </div>
</nav>

<main class="vol-main" style="flex:1">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('info'))<div class="alert" style="background:var(--blue-l);color:var(--blue);border:1px solid rgba(29,92,143,.2)">{{ session('info') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    {{ $slot }}
</main>

@include('layouts.donate-modal')
@stack('scripts')
<script>
function openMo(id){document.getElementById(id).classList.add('open');}
function closeMo(id){document.getElementById(id).classList.remove('open');}
document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('.mo-bg').forEach(el=>el.addEventListener('click',e=>{if(e.target===el)el.classList.remove('open');}));
});
</script>
</body>
</html>
