<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Donation;
use App\Models\HoursLog;
use App\Models\Opportunity;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────────
    public function dashboard()
    {
        $totalDon = Donation::sum('amount');
        return view('admin.dashboard', [
            'total_volunteers'  => User::where('role', 'volunteer')->count(),
            'active_volunteers' => User::where('role', 'volunteer')->where('status', 'Active')->count(),
            'pending_apps'      => User::where('role', 'applicant')->where('status', 'Pending')->count(),
            'total_hours'       => User::where('role', 'volunteer')->sum('hours'),
            'total_donations'   => $totalDon,
            'pending_list'      => User::where('role', 'applicant')->where('status', 'Pending')->take(5)->get(),
            'upcoming_shifts'   => Shift::withCount('volunteers')->orderBy('date')->take(4)->get(),
            'recent_opps'       => Opportunity::withCount('applicants')->latest()->take(3)->get(),
            'recent_anns'       => Announcement::latest()->take(3)->get(),
            'recent_donations'  => Donation::latest()->take(5)->get(),
        ]);
    }

    // ── Volunteers ────────────────────────────────────────────────
    public function volunteers(Request $request)
    {
        $q = User::where('role', 'volunteer');
        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(fn($q2) => $q2->where('first_name','like',"%$s%")->orWhere('last_name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('skill','like',"%$s%"));
        }
        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('skill'))  $q->where('skill', $request->skill);

        return view('admin.volunteers', ['volunteers' => $q->withCount('assignedShifts')->get()]);
    }

    public function storeVolunteer(Request $request)
    {
        $request->validate(['first_name'=>'required','last_name'=>'required','email'=>'required|email|unique:users,email']);
        User::create([
            'first_name'=>$request->first_name,'last_name'=>$request->last_name,
            'email'=>$request->email,'phone'=>$request->phone,
            'password'=>Hash::make('changeme123'),'skill'=>$request->skill,
            'availability'=>$request->availability,'notes'=>$request->notes,
            'role'=>'volunteer','status'=>'Active','hours'=>0,
        ]);
        return back()->with('success', 'Volunteer added.');
    }

    public function updateVolunteerStatus(User $volunteer)
    {
        $cycle = ['Active'=>'Inactive','Inactive'=>'Pending','Pending'=>'Active'];
        $next  = $cycle[$volunteer->status] ?? 'Active';
        $volunteer->update(['status' => $next]);
        return back()->with('success', "Status set to {$next}.");
    }

    public function destroyVolunteer(User $volunteer)
    {
        $volunteer->assignedShifts()->detach();
        $volunteer->delete();
        return back()->with('success', 'Volunteer removed.');
    }

    // ── Applications ──────────────────────────────────────────────
    public function applications()
    {
        return view('admin.applications', [
            'applications' => User::where('role','applicant')->with('preferredShifts')->get(),
        ]);
    }

    public function approveApplication(User $application)
    {
        $application->update(['role'=>'volunteer','status'=>'Active']);
        foreach ($application->preferredShifts as $shift) {
            if ($shift->volunteers()->count() < $shift->slots) {
                $shift->volunteers()->syncWithoutDetaching([$application->id]);
            }
        }
        return back()->with('success', "{$application->first_name} approved as volunteer.");
    }

    public function rejectApplication(User $application)
    {
        $application->update(['status'=>'Rejected']);
        return back()->with('success', 'Application rejected.');
    }

    // ── Mobilize ──────────────────────────────────────────────────
    public function mobilize(Request $request)
    {
        $q = Shift::withCount('volunteers')->with('volunteers');
        if ($request->filled('skill')) $q->where('skill', $request->skill);
        return view('admin.mobilize', [
            'shifts'     => $q->orderBy('date')->get(),
            'volunteers' => User::where('role','volunteer')->where('status','Active')->get(),
        ]);
    }

    public function storeShift(Request $request)
    {
        $request->validate(['name'=>'required','date'=>'required|date']);
        Shift::create($request->only('name','date','time','location','slots','skill','description','group'));
        return back()->with('success', 'Shift created.');
    }

    public function assignShift(Request $request, Shift $shift)
    {
        $shift->volunteers()->sync($request->input('volunteers', []));
        return back()->with('success', 'Assignments saved.');
    }

    // ── Recruit ───────────────────────────────────────────────────
    public function recruit(Request $request)
    {
        $q = Opportunity::withCount('applicants');
        if ($request->filled('status')) $q->where('status', $request->status);
        return view('admin.recruit', ['opportunities' => $q->latest()->get()]);
    }

    public function storeOpportunity(Request $request)
    {
        $request->validate(['title'=>'required']);
        Opportunity::create(array_merge($request->only('title','description','location','date','skill','slots_needed'), ['status'=>'Active']));
        return back()->with('success', 'Opportunity posted.');
    }

    public function toggleOpportunity(Opportunity $opportunity)
    {
        $opportunity->update(['status' => $opportunity->status === 'Active' ? 'Closed' : 'Active']);
        return back()->with('success', 'Opportunity updated.');
    }

    public function destroyOpportunity(Opportunity $opportunity)
    {
        $opportunity->delete();
        return back()->with('success', 'Opportunity deleted.');
    }

    // ── Track ─────────────────────────────────────────────────────
    public function track()
    {
        $skillHours = User::where('role','volunteer')->selectRaw('skill, SUM(hours) as total')->groupBy('skill')->orderByDesc('total')->get();
        return view('admin.track', [
            'volunteers' => User::where('role','volunteer')->where('status','Active')->get(),
            'hoursLog'   => HoursLog::with('volunteer')->latest('logged_date')->get(),
            'topVols'    => User::where('role','volunteer')->orderByDesc('hours')->take(5)->get(),
            'skillHours' => $skillHours,
            'metrics'    => [
                'total_hours'       => User::where('role','volunteer')->sum('hours'),
                'active_volunteers' => User::where('role','volunteer')->where('status','Active')->count(),
                'log_entries'       => HoursLog::count(),
                'top_hours'         => User::where('role','volunteer')->max('hours') ?? 0,
            ],
        ]);
    }

    public function logHours(Request $request)
    {
        $request->validate(['volunteer_id'=>'required|exists:users,id','activity'=>'required','hours'=>'required|numeric|min:0.5','logged_date'=>'required|date']);
        User::findOrFail($request->volunteer_id)->increment('hours', $request->hours);
        HoursLog::create(['volunteer_id'=>$request->volunteer_id,'activity'=>$request->activity,'hours'=>$request->hours,'logged_date'=>$request->logged_date,'logged_by'=>'admin']);
        return back()->with('success', "{$request->hours}h logged.");
    }

    public function exportCSV()
    {
        $volunteers = User::where('role','volunteer')->get();
        $filename   = 'volunteers-' . now()->format('Y-m-d') . '.csv';
        return response()->stream(function () use ($volunteers) {
            $h = fopen('php://output', 'w');
            fputcsv($h, ['Name','Email','Skill','Availability','Hours','Status']);
            foreach ($volunteers as $v) fputcsv($h, [$v->first_name.' '.$v->last_name, $v->email, $v->skill, $v->availability, $v->hours, $v->status]);
            fclose($h);
        }, 200, ['Content-Type'=>'text/csv','Content-Disposition'=>"attachment; filename=\"{$filename}\""]);
    }

    // ── Engage ────────────────────────────────────────────────────
    public function engage()
    {
        return view('admin.engage', ['announcements' => Announcement::with('sender')->latest()->get()]);
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate(['title'=>'required','body'=>'required']);
        Announcement::create(['title'=>$request->title,'body'=>$request->body,'type'=>$request->type??'info','target'=>$request->target??'all','sent_by'=>Auth::id()]);
        return back()->with('success', 'Announcement sent.');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }

    // ── Reports ───────────────────────────────────────────────────
    public function reports()
    {
        return view('admin.reports', [
            'skillHours'      => User::where('role','volunteer')->selectRaw('skill, SUM(hours) as total')->groupBy('skill')->orderByDesc('total')->get(),
            'statusBreakdown' => User::where('role','volunteer')->selectRaw('status, COUNT(*) as count')->groupBy('status')->get(),
            'shifts'          => Shift::withCount('volunteers')->get(),
        ]);
    }

    // ── Donations ─────────────────────────────────────────────────
    public function donations()
    {
        $donations = Donation::latest()->get();
        return view('admin.donations', [
            'donations' => $donations,
            'metrics'   => [
                'total'   => $donations->sum('amount'),
                'count'   => $donations->count(),
                'average' => $donations->count() ? round($donations->avg('amount')) : 0,
                'today'   => Donation::whereDate('created_at', today())->sum('amount'),
            ],
        ]);
    }

    // ── Admin Accounts ────────────────────────────────────────────
    public function admins()
    {
        return view('admin.admins', ['admins' => User::where('role','admin')->get()]);
    }

    public function storeAdmin(Request $request)
    {
        $request->validate(['first_name'=>'required','last_name'=>'required','organization'=>'required','email'=>'required|email|unique:users,email','password'=>'required|min:6|confirmed']);
        User::create(['first_name'=>$request->first_name,'last_name'=>$request->last_name,'organization'=>$request->organization,'email'=>$request->email,'password'=>Hash::make($request->password),'role'=>'admin','status'=>'Active']);
        return back()->with('success', 'Admin account created.');
    }

    public function destroyAdmin(User $admin)
    {
        if ($admin->id === Auth::id()) return back()->withErrors(['error'=>'Cannot remove your own account.']);
        if (User::where('role','admin')->count() <= 1) return back()->withErrors(['error'=>'Cannot remove the last admin.']);
        $admin->delete();
        return back()->with('success', 'Admin removed.');
    }
}
