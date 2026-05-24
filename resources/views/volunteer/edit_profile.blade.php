<x-layouts.volunteer title="Edit Profile">
<style>
.panel .af label{color:#374151;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em}
.panel .af input,.panel .af select,.panel .af textarea{background:#fff;color:#111827;border:1px solid #d1d5db;border-radius:6px}
.panel .af input:focus,.panel .af select:focus,.panel .af textarea:focus{border-color:#2D6A4F;outline:none;box-shadow:0 0 0 3px rgba(45,106,79,.1)}
.panel .af input::placeholder,.panel .af textarea::placeholder{color:#9ca3af}
.panel .af select option{background:#fff;color:#111827}
.section-label{font-weight:600;font-size:.75rem;letter-spacing:.08em;text-transform:uppercase;color:#6b7280;margin:1.5rem 0 1rem;padding-bottom:.4rem;border-bottom:1px solid #f3f4f6}
</style>
 
<div class="ph"><div><div class="ph-t">Edit Profile</div><div class="ph-s">Update your personal information.</div></div></div>
 
@if(session('success'))
<div style="margin:0 0 1rem;padding:.75rem 1rem;background:#d1fae5;border-radius:8px;color:#065f46;font-size:.875rem">{{ session('success') }}</div>
@endif
 
<div class="panel"><div class="pb">
    <form method="POST" action="{{ route('volunteer.profile.update') }}">
        @csrf
        @if($errors->any())
        <div style="background:#fee2e2;padding:.75rem 1rem;border-radius:8px;color:#991b1b;font-size:.875rem;margin-bottom:1rem">{{ $errors->first() }}</div>
        @endif
 
        <div class="section-label">Personal Information</div>
        <div class="af2">
            <div class="af"><label>First name *</label><input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required></div>
            <div class="af"><label>Last name *</label><input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required></div>
        </div>
        <div class="af"><label>Email address *</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
        <div class="af"><label>Phone</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+63 9XX XXX XXXX"></div>
        <div class="af"><label>Profession</label><input type="text" name="profession" value="{{ old('profession', $user->profession) }}" placeholder="e.g. Nurse, Teacher, Engineer…"></div>
 
        <div class="section-label">Volunteer Details</div>
        <div class="af2">
            <div class="af"><label>Primary skill *</label>
                <select name="skill" required>
                    @foreach(['Medical','Logistics','Teaching','IT','Communications','Cooking','Administration'] as $s)
                        <option value="{{ $s }}" {{ (old('skill',$user->skill)===$s)?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="af"><label>Availability *</label>
                <select name="availability" required>
                    @foreach(['Weekdays','Weekends','Both','Flexible'] as $a)
                        <option value="{{ $a }}" {{ (old('availability',$user->availability)===$a)?'selected':'' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="af"><label>Notes</label><textarea name="notes" rows="3" placeholder="Tell us about yourself…">{{ old('notes', $user->notes) }}</textarea></div>
 
        <div class="section-label">Change Password <span style="font-weight:400;text-transform:none;letter-spacing:0;color:#9ca3af;font-size:.75rem">(leave blank to keep current)</span></div>
        <div class="af2">
            <div class="af"><label>New password</label><input type="password" name="password" placeholder="Min 6 characters"></div>
            <div class="af"><label>Confirm password</label><input type="password" name="password_confirmation" placeholder="Repeat new password"></div>
        </div>
 
        <div style="display:flex;gap:.75rem;margin-top:1.75rem">
            <button type="submit" class="btn btn-p">Save changes</button>
            <a href="{{ route('volunteer.profile') }}" class="btn">Cancel</a>
        </div>
    </form>
</div></div>
</x-layouts.volunteer>