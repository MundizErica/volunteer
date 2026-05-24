<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    /**
     * The public landing page donate button now redirects guests to register.
     * Logged-in users get the modal on the volunteer portal.
     */
    public function store(Request $request)
    {
        // Guests hit this from the landing page — send them to register
        if (!Auth::check()) {
            return redirect()->route('register')
                ->with('info', 'Please create an account to donate. It only takes a minute!');
        }
        return $this->saveDonation($request, 'public');
    }

    public function storeFromPortal(Request $request)
    {
        return $this->saveDonation($request, 'volunteer');
    }

    public function export()
    {
        $donations = Donation::latest()->get();
        $filename  = 'donations-' . now()->format('Y-m-d') . '.csv';
        $headers   = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($donations) {
            $h = fopen('php://output', 'w');
            fputcsv($h, ['Donor', 'Amount (₱)', 'Message', 'Date', 'Source']);
            foreach ($donations as $d) {
                fputcsv($h, [$d->donor_name, $d->amount, $d->message, $d->created_at->format('Y-m-d'), $d->source]);
            }
            fclose($h);
        }, 200, $headers);
    }

    private function saveDonation(Request $request, string $source)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);

        Donation::create([
            'donor_name' => $request->donor_name ?: (Auth::user()->first_name . ' ' . Auth::user()->last_name),
            'amount'     => $request->amount,
            'message'    => $request->message,
            'source'     => $source,
            'user_id'    => Auth::id(),
        ]);

        return back()->with('success', 'Thank you for your donation! 💚');
    }
}
