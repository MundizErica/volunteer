<x-layouts.app title="Sign In">
<div class="auth-page">
    <div class="auth-wrap">
        <a href="{{ route('landing') }}" class="auth-back">← Back to home</a>
        <div class="auth-logo"><span class="lp-dot"></span>VolunteerHub</div>
        <div class="auth-sub">Sign in to your account.</div>

        <div class="auth-tabs">
            <a href="{{ route('login') }}" class="auth-tab active">Sign in</a>
            <a href="{{ route('register') }}" class="auth-tab">Register</a>
        </div>

        @if($errors->any())
            <div class="af-err" style="display:block">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="af">
                <label>Email address</label>
                <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="af">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-auth">Sign in</button>
        </form>

        <div class="scl" style="margin-top:1.25rem">
            <strong>Demo credentials</strong><br>
            Admin: jane@volunteerhub.org / admin123<br>
            Volunteer: ana@email.com / ana123<br>
            Applicant: noel@email.com / noel123
        </div>
    </div>
</div>
</x-layouts.app>
