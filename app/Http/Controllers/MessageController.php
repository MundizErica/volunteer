<?php
namespace App\Http\Controllers;
 
use App\Models\Message;
use App\Models\MissionAnnouncement;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
class MessageController extends Controller
{
    // ── Inbox (all tabs) ─────────────────────────────────────────
    public function inbox()
    {
        $user = Auth::user();
 
        // Direct message threads — group by the other person
        $threads = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender','receiver'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(function ($msg) use ($user) {
                return $msg->sender_id === $user->id
                    ? $msg->receiver_id
                    : $msg->sender_id;
            })
            ->map(function ($msgs) use ($user) {
                $latest  = $msgs->first();
                $otherId = $latest->sender_id === $user->id
                    ? $latest->receiver_id
                    : $latest->sender_id;
                $other   = $latest->sender_id === $user->id
                    ? $latest->receiver : $latest->sender;
                return [
                    'other'    => $other,
                    'latest'   => $latest,
                    'unread'   => $msgs->where('receiver_id', $user->id)->where('read', false)->count(),
                ];
            })->values();
 
        // System announcements
        $announcements = \App\Models\Announcement::latest()->get();
        $unreadIds = $announcements->filter(fn($a) => !$a->readBy->contains($user->id))->pluck('id');
        if ($unreadIds->isNotEmpty()) {
            $user->readAnnouncements()->syncWithoutDetaching($unreadIds->toArray());
        }
 
        // Mission announcements visible to this user:
        // 1. Missions the user CREATED
        // 2. Missions where user is an APPROVED member
        $myMissionIds = Opportunity::where('created_by', $user->id)->pluck('id');
        $approvedMissionIds = $user->opportunityApplications()
            ->wherePivot('status', 'Approved')
            ->pluck('opportunities.id');
        $visibleMissionIds = $myMissionIds->merge($approvedMissionIds)->unique();
 
        $missionAnnouncements = MissionAnnouncement::whereIn('opportunity_id', $visibleMissionIds)
            ->with(['opportunity','author'])
            ->orderByDesc('created_at')
            ->get();
 
        // All users for composing new message
        $users = User::where('id', '!=', $user->id)
            ->whereIn('role', ['volunteer','admin'])
            ->where('status', 'Active')
            ->orderBy('first_name')
            ->get();
 
        $unreadMessages = Message::where('receiver_id', $user->id)->where('read', false)->count();
 
        return view('volunteer.inbox', compact(
            'threads','announcements','missionAnnouncements','users','unreadMessages'
        ));
    }
 
    // ── Thread view ──────────────────────────────────────────────
    public function thread(User $user)
    {
        $me = Auth::user();
 
        // Mark received messages as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $me->id)
            ->where('read', false)
            ->update(['read' => true]);
 
        $messages = Message::where(function ($q) use ($me, $user) {
                $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
            })->orWhere(function ($q) use ($me, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
            })
            ->with(['sender','receiver'])
            ->orderBy('created_at')
            ->get();
 
        return view('volunteer.thread', compact('messages','user'));
    }
 
    // ── Send direct message ──────────────────────────────────────
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'required|string|max:2000',
        ]);
 
        Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ]);
 
        return redirect()->route('volunteer.thread', $request->receiver_id)
            ->with('success', 'Message sent!');
    }
 
    // ── Mission announcements ────────────────────────────────────
    public function storeMissionAnnouncement(Request $request, Opportunity $opportunity)
    {
        // Only the creator can post
        if ($opportunity->created_by !== Auth::id()) abort(403);
 
        $request->validate([
            'title' => 'required|string|max:200',
            'body'  => 'required|string',
        ]);
 
        MissionAnnouncement::create([
            'opportunity_id' => $opportunity->id,
            'created_by'     => Auth::id(),
            'title'          => $request->title,
            'body'           => $request->body,
        ]);
 
        return back()->with('success', 'Announcement posted to mission members!');
    }
 
    public function destroyMissionAnnouncement(MissionAnnouncement $announcement)
    {
        if ($announcement->created_by !== Auth::id()) abort(403);
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }
}