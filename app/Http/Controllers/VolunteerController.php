<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\HoursLog;
use App\Models\Opportunity;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class VolunteerController extends Controller
{
    public function home()
    {
        $user          = Auth::user();
        $myShifts      = $user->assignedShifts()->withCount('volunteers')->orderBy('date')->get();
        $announcements = Announcement::latest()->take(3)->get();
        return view('volunteer.home', compact('user', 'myShifts', 'announcements'));
    }

    public function opportunities()
    {
        $user          = Auth::user();
        $opportunities = Opportunity::where('status', 'Active')->withCount('applicants')->get();
        $appliedIds    = $user->opportunityApplications()->pluck('opportunities.id')->toArray();
        return view('volunteer.opportunities', compact('opportunities', 'appliedIds'));
    }

    public function applyOpportunity(Request $request, Opportunity $opportunity)
    {
        $user = Auth::user();
        if ($user->opportunityApplications()->where('opportunity_id', $opportunity->id)->exists()) {
            $user->opportunityApplications()->detach($opportunity->id);
            return back()->with('info', 'Application withdrawn.');
        }
        $user->opportunityApplications()->attach($opportunity->id, [
            'status'  => 'Pending',
            'message' => $request->message,
        ]);
        return back()->with('success', 'Applied successfully! The mission creator will review your application.');
    }

    // ── My Missions ───────────────────────────────────────────────
    public function myMissions()
    {
        $user     = Auth::user();
        $missions = Opportunity::where('created_by', $user->id)->withCount('applicants')->latest()->get();
        return view('volunteer.my_missions', compact('missions'));
    }

    public function createMission()
    {
        return view('volunteer.create_mission');
    }

    public function storeMission(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'location'    => 'nullable|string|max:200',
            'date'        => 'nullable|string',
            'skill'       => 'nullable|string',
            'slots_needed'=> 'nullable|integer|min:1',
        ]);

        Opportunity::create(array_merge(
            $request->only('title','description','location','date','skill','slots_needed'),
            ['status' => 'Active', 'created_by' => Auth::id()]
        ));

        return redirect()->route('volunteer.my-missions')->with('success', 'Mission posted successfully!');
    }

    public function missionApplicants(Opportunity $opportunity)
    {
        $user = Auth::user();
        if ($opportunity->created_by !== $user->id) {
            abort(403);
        }
        $applicants = $opportunity->applicants()->withPivot('status','message')->get();
        return view('volunteer.mission_applicants', compact('opportunity', 'applicants'));
    }

    public function reviewApplicant(Request $request, Opportunity $opportunity, $applicantId)
    {
        $user = Auth::user();
        if ($opportunity->created_by !== $user->id) {
            abort(403);
        }
        $status = $request->action === 'approve' ? 'Approved' : 'Rejected';
        $opportunity->applicants()->updateExistingPivot($applicantId, ['status' => $status]);
        return back()->with('success', "Applicant {$status}.");
    }

    public function toggleMission(Opportunity $opportunity)
    {
        if ($opportunity->created_by !== Auth::id()) abort(403);
        $opportunity->update(['status' => $opportunity->status === 'Active' ? 'Closed' : 'Active']);
        return back()->with('success', 'Mission status updated.');
    }

    public function destroyMission(Opportunity $opportunity)
    {
        if ($opportunity->created_by !== Auth::id()) abort(403);
        $opportunity->delete();
        return redirect()->route('volunteer.my-missions')->with('success', 'Mission deleted.');
    }

    // ── Shifts ────────────────────────────────────────────────────
    public function shifts()
    {
        $user   = Auth::user();
        $shifts = Shift::withCount('volunteers')->orderBy('date')->get();
        $myIds  = $user->assignedShifts()->pluck('shifts.id')->toArray();
        return view('volunteer.shifts', compact('shifts', 'myIds'));
    }

    public function savePreferences(Request $request)
    {
        $user = Auth::user();
        $user->assignedShifts()->detach();
        foreach ($request->input('shifts', []) as $id) {
            $shift = Shift::find($id);
            if ($shift && $shift->volunteers()->count() < $shift->slots) {
                $shift->volunteers()->syncWithoutDetaching([$user->id]);
            }
        }
        return back()->with('success', 'Shift preferences saved.');
    }

    // ── Hours ─────────────────────────────────────────────────────
    public function hours()
    {
        $user    = Auth::user();
        $log     = HoursLog::where('volunteer_id', $user->id)->latest('logged_date')->get();
        $metrics = [
            'total'          => $user->hours,
            'admin_logged'   => $log->where('logged_by','admin')->count(),
            'self_submitted' => $log->where('logged_by','self')->count(),
            'shifts'         => $user->assignedShifts()->count(),
        ];
        return view('volunteer.hours', compact('user', 'log', 'metrics'));
    }

    public function selfSubmitHours(Request $request)
    {
        $request->validate(['activity'=>'required','hours'=>'required|numeric|min:0.5','logged_date'=>'required|date']);
        $user = Auth::user();
        $user->increment('hours', $request->hours);
        HoursLog::create(['volunteer_id'=>$user->id,'activity'=>$request->activity,'hours'=>$request->hours,'logged_date'=>$request->logged_date,'logged_by'=>'self']);
        return back()->with('success', "{$request->hours}h submitted.");
    }

    // ── Inbox ─────────────────────────────────────────────────────
    public function inbox()
    {
        $user          = Auth::user();
        $announcements = Announcement::latest()->get();
        $unreadIds = $announcements->filter(fn($a) => !$a->readBy->contains($user->id))->pluck('id');
        if ($unreadIds->isNotEmpty()) $user->readAnnouncements()->syncWithoutDetaching($unreadIds->toArray());
        return view('volunteer.inbox', compact('announcements'));
    }

    // ── Profile ───────────────────────────────────────────────────
    public function profile()
    {
        $user = Auth::user()->load('assignedShifts', 'hoursLog');
        return view('volunteer.profile', compact('user'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('volunteer.edit_profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'first_name'   => 'required|string|max:80',
            'last_name'    => 'required|string|max:80',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'phone'        => 'nullable|string|max:30',
            'skill'        => 'required|string',
            'profession'   => 'nullable|string|max:100',
            'availability' => 'required|string',
            'notes'        => 'nullable|string',
        ]);

        $data = $request->only('first_name','last_name','email','phone','skill','profession','availability','notes');

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('volunteer.profile')->with('success', 'Profile updated successfully!');
    }
}
