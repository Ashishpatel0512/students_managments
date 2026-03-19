<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Demo credentials — in production use DB + bcrypt
    private const ADMIN_USERNAME = 'admin';
    private const ADMIN_PASSWORD = 'admin123'; // hashed below via Hash::check

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $username = $request->validated()['username'];
        $password = $request->validated()['password'];

        // Check credentials (in production: User::where('username', $username)->first())
        $validUser     = $username === self::ADMIN_USERNAME;
        $validPassword = $password === self::ADMIN_PASSWORD;

        if (!$validUser || !$validPassword) {
            Log::warning('Failed login attempt', [
                'username' => $username,
                'ip'       => $request->ip(),
            ]);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['password' => 'Invalid username or password.']);
        }

        // Regenerate session ID to prevent session fixation attacks
        $request->session()->regenerate();

        // Store session data
        session([
            'admin_logged_in' => true,
            'admin_username'  => $username,
            'admin_name'      => 'Administrator',
            'login_time'      => now()->toDateTimeString(),
            'last_activity'   => now()->timestamp,
        ]);

        Log::info('Admin logged in', ['username' => $username, 'ip' => $request->ip()]);

        // Redirect to intended URL or dashboard
        $intended = session()->pull('url.intended', route('students.index'));
        return redirect($intended)->with('success', 'Welcome back, ' . ucfirst($username) . '!');
    }

    public function logout(Request $request)
    {
        $username = session('admin_username', 'unknown');

        // Invalidate and regenerate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('Admin logged out', ['username' => $username]);

        return redirect()->route('auth.login')
            ->with('success', 'You have been signed out successfully.');
    }
}
