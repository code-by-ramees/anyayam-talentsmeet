<?php

namespace App\Http\Controllers\Stage;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isStageAdmin()) {
            return redirect()->route('stage.dashboard');
        }

        return view('stage.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->isStageAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput(['username' => $request->username])
                    ->withErrors(['username' => 'These credentials are not authorized for the Stage Admin Portal.']);
            }

            ActivityLog::record('stage_login', "Stage admin ({$user->username}) logged in.");

            $intended = session('url.intended');
            if ($intended && str_contains($intended, '/stage')) {
                return redirect()->intended(route('stage.dashboard'));
            }

            session()->forget('url.intended');
            return redirect()->route('stage.dashboard');
        }

        return back()
            ->withInput(['username' => $request->username])
            ->withErrors(['username' => 'Invalid stage admin username or password.']);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::record('stage_logout', "Stage admin ({$user->username}) logged out.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('stage.login')->with('info', 'You have been logged out from Stage Portal.');
    }

    public function showChangePassword()
    {
        return view('stage.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::record('stage_password_change', "Stage admin ({$user->username}) changed password.");

        return back()->with('success', 'Stage portal password updated successfully!');
    }
}
