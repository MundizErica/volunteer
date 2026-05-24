<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) return $this->redirectByRole(Auth::user());
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->status === 'Inactive') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been deactivated. Contact the admin.']);
            }
            return $this->redirectByRole($user);
        }

        return back()->withErrors(['email' => 'Incorrect email or password.'])->withInput();
    }

    public function showRegister()
    {
        $shifts = Shift::withCount('volunteers')->get();
        return view('auth.register', compact('shifts'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name'   => 'required|string|max:80',
            'last_name'    => 'required|string|max:80',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'skill'        => 'required|string',
            'availability' => 'required|string',
        ]);

        $user = User::create([
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'phone'        => $request->phone,
            'skill'        => $request->skill,
            'profession'   => $request->profession,
            'availability' => $request->availability,
            'notes'        => $request->notes,
            'role'         => 'volunteer',
            'status'       => 'Active',
            'hours'        => 0,
        ]);

        if ($request->has('preferred_shifts')) {
            $user->preferredShifts()->sync($request->preferred_shifts);
        }

        Auth::login($user);
        return redirect()->route('volunteer.home')
            ->with('success', 'Welcome! Your account is ready.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }

    private function redirectByRole(User $user)
    {
        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('volunteer.home');
    }
}
