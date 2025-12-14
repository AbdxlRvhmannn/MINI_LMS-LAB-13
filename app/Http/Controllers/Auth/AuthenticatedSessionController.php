<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Carbon\Carbon;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate credentials
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {

            // Regenerate session to prevent fixation
            $request->session()->regenerate();

            $user = Auth::user();

            // Increment login counter
            $loginCounter = Session::get('login_counter', 0);
            $loginCounter++;

            // Create JSON data for user
            $userData = [
                'login_counter' => $loginCounter,
                'last_login_time' => Carbon::now()->toDateTimeString(),
                'username' => $user->name,
                'role' => $user->role ?? 'student', // Assuming you have role in users table
                'details' => [
                    'course' => 'CS',  // Example: dynamically get this if needed
                    'semester' => '6th',
                    'year' => 2025
                ]
            ];

            // Store JSON in session
            Session::put('user_json', json_encode($userData));
            Session::put('login_counter', $loginCounter);

            // Redirect to dashboard
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
