<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.index', [
            'stats' => [
                'total_volunteers' => User::where('role', 'volunteer')->count(),
                'total_hours'      => User::where('role', 'volunteer')->sum('hours'),
                'total_shifts'     => Shift::count(),
            ],
        ]);
    }
}
