<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Admin' }} – VolunteerHub</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body style="display:flex;min-height:100vh">

<nav class="admin-sidebar">
    <div class="asb-logo"><span class="lp-dot"></span>VolunteerHub</div>
    <div class="asb-org">{{ auth()->user()->organization ?? 'Admin' }}</div>

    <div class="asb-sec">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="anb {{ request()->routeIs('admin.dashboard') ? 'active':'' }}"><span class="ani">📊</span>Dashboard</a>

    <div class="asb-sec">Program</div>
    <a href="{{ route('admin.recruit') }}"      class="anb {{ request()->routeIs('admin.recruit') ? 'active':'' }}"><span class="ani">📣</span>Recruit</a>
    <a href="{{ route('admin.volunteers') }}"   class="anb {{ request()->routeIs('admin.volunteers') ? 'active':'' }}"><span class="ani">🗂️</span>Manage</a>
    <a href="{{ route('admin.applications') }}" class="anb {{ request()->routeIs('admin.applications') ? 'active':'' }}">
        <span class="ani">📬</span>Applications
        @php $pend = \App\Models\User::where('role','applicant')->where('status','Pending')->count() @endphp
        @if($pend > 0)<span class="anb-badge">{{ $pend }}</span>@endif
    </a>
    <a href="{{ route('admin.mobilize') }}" class="anb {{ request()->routeIs('admin.mobilize') ? 'active':'' }}"><span class="ani">📅</span>Mobilize</a>
    <a href="{{ route('admin.track') }}"    class="anb {{ request()->routeIs('admin.track') ? 'active':'' }}"><span class="ani">⏱️</span>Track</a>
    <a href="{{ route('admin.engage') }}"   class="anb {{ request()->routeIs('admin.engage') ? 'active':'' }}"><span class="ani">💬</span>Engage</a>

    <div class="asb-sec">Analytics</div>
    <a href="{{ route('admin.reports') }}"   class="anb {{ request()->routeIs('admin.reports') ? 'active':'' }}"><span class="ani">📋</span>Reports</a>
    <a href="{{ route('admin.donations') }}" class="anb {{ request()->routeIs('admin.donations') ? 'active':'' }}"><span class="ani">💚</span>Donations</a>

    <div class="asb-sec">Settings</div>
    <a href="{{ route('admin.admins') }}" class="anb {{ request()->routeIs('admin.admins') ? 'active':'' }}"><span class="ani">🔐</span>Admin Accounts</a>

    <div class="asb-foot">
        <div class="asb-user">
            <div class="asb-av">{{ strtoupper(substr(auth()->user()->first_name,0,1).substr(auth()->user()->last_name,0,1)) }}</div>
            <div>
                <div class="asb-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                <div class="asb-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="asb-out">← Sign out</button>
        </form>
    </div>
</nav>

<main class="admin-main" style="flex:1">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    {{ $slot }}
</main>

@include('layouts.modals')
@stack('scripts')
</body>
</html>
