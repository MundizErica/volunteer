<x-layouts.volunteer title="Create Mission">
<style>
.panel .af label{color:#374151;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em}
.panel .af input,.panel .af select,.panel .af textarea{background:#fff;color:#111827;border:1px solid #d1d5db;border-radius:6px}
.panel .af input:focus,.panel .af select:focus,.panel .af textarea:focus{border-color:#2D6A4F;outline:none;box-shadow:0 0 0 3px rgba(45,106,79,.1)}
.panel .af input::placeholder,.panel .af textarea::placeholder{color:#9ca3af}
.panel .af select option{background:#fff;color:#111827}
</style>
 
<div class="ph"><div><div class="ph-t">Create a Mission</div><div class="ph-s">Post a volunteer opportunity for others to join.</div></div></div>
 
<div class="panel"><div class="pb">
    <form method="POST" action="{{ route('volunteer.my-missions.store') }}">
        @csrf
        @if($errors->any())
        <div style="background:#fee2e2;padding:.75rem 1rem;border-radius:8px;color:#991b1b;font-size:.875rem;margin-bottom:1rem">{{ $errors->first() }}</div>
        @endif
 
        <div class="af"><label>Mission title *</label><input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Beach Cleanup Drive" required></div>
        <div class="af"><label>Description</label><textarea name="description" rows="4" placeholder="Describe the mission, goals, and what volunteers will do…">{{ old('description') }}</textarea></div>
        <div class="af2">
            <div class="af"><label>Location</label><input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Davao City"></div>
            <div class="af"><label>Date</label><input type="text" name="date" value="{{ old('date') }}" placeholder="e.g. June 15, 2026"></div>
        </div>
        <div class="af2">
            <div class="af"><label>Skill needed</label>
                <select name="skill">
                    <option value="">Any skill</option>
                    @foreach(['Medical','Logistics','Teaching','IT','Communications','Cooking','Administration'] as $s)
                        <option value="{{ $s }}" {{ old('skill')===$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="af"><label>Slots needed</label><input type="number" name="slots_needed" value="{{ old('slots_needed', 10) }}" min="1"></div>
        </div>
 
        <div style="display:flex;gap:.75rem;margin-top:1.5rem">
            <button type="submit" class="btn btn-p">Post Mission</button>
            <a href="{{ route('volunteer.my-missions') }}" class="btn">Cancel</a>
        </div>
    </form>
</div></div>
</x-layouts.volunteer>