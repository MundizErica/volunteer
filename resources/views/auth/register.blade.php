<x-layouts.app title="Register">
<div class="auth-page">
    <div class="auth-wrap">
        <a href="{{ route('landing') }}" class="auth-back">← Back to home</a>
        <div class="auth-logo"><span class="lp-dot"></span>VolunteerHub</div>
        <div class="auth-sub">Create your volunteer account.</div>

        <div class="auth-tabs">
            <a href="{{ route('login') }}" class="auth-tab">Sign in</a>
            <a href="{{ route('register') }}" class="auth-tab active">Register</a>
        </div>

        @if($errors->any())
            <div class="af-err" style="display:block">{{ $errors->first() }}</div>
        @endif

        <div class="reg-scroll">
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="af2">
                    <div class="af"><label>First name *</label><input type="text" name="first_name" placeholder="Maria" value="{{ old('first_name') }}" required></div>
                    <div class="af"><label>Last name *</label><input type="text" name="last_name" placeholder="Santos" value="{{ old('last_name') }}" required></div>
                </div>
                <div class="af"><label>Email address *</label><input type="email" name="email" placeholder="maria@email.com" value="{{ old('email') }}" required></div>
                <div class="af2">
                    <div class="af"><label>Phone (optional)</label><input type="text" name="phone" placeholder="+63 9XX XXX XXXX" value="{{ old('phone') }}"></div>
                    <div class="af"><label>Password * (min 6)</label><input type="password" name="password" placeholder="••••••••" required></div>
                </div>
                <div class="af2">
                    <div class="af"><label>Primary skill *</label>
                        <select name="skill" required>
                            <option value="">Select…</option>
                            @foreach(['Medical','Logistics','Teaching','IT','Communications','Cooking','Administration'] as $s)
                                <option value="{{ $s }}" {{ old('skill')===$s?'selected':'' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="af"><label>Availability *</label>
                        <select name="availability" required>
                            @foreach(['Weekdays','Weekends','Both','Flexible'] as $a)
                                <option value="{{ $a }}" {{ old('availability')===$a?'selected':'' }}>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="af"><label>Profession (optional)</label><input type="text" name="profession" placeholder="e.g. Nurse, Teacher, Engineer…" value="{{ old('profession') }}"></div>
                <div class="af"><label>Notes (optional)</label><textarea name="notes" placeholder="Tell us about yourself, your experience, or motivation…">{{ old('notes') }}</textarea></div>

                @if($shifts->count())
                <div class="af">
                    <label>Preferred shifts (optional)</label>
                    <div class="af-hint" style="margin-bottom:8px">Select shifts you're interested in joining.</div>
                    <div class="spl">
                        @foreach($shifts as $shift)
                        @php $full = $shift->volunteers_count >= $shift->slots @endphp
                        <label class="spi" style="{{ $full ? 'opacity:.45' : '' }}">
                            <input type="checkbox" name="preferred_shifts[]" value="{{ $shift->id }}" {{ $full ? 'disabled' : '' }}>
                            <div>
                                <div class="spi-n">{{ $shift->name }}</div>
                                <div class="spi-m">{{ $shift->date?->format('M d, Y') }}{{ $shift->location ? ' · '.$shift->location : '' }}{{ $full ? ' · Full' : '' }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <button type="submit" class="btn-auth">Create account</button>
                <div class="af-hint" style="margin-top:10px;text-align:center">Your account will be active immediately after registration.</div>
            </form>
        </div>
    </div>
</div>
</x-layouts.app>
