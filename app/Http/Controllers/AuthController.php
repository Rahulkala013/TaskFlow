<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller {

    public function login()         { return view('auth.login'); }
    public function register()      { return view('auth.register'); }
    public function forgotPassword(){ return view('auth.forgot-password'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users',
            'password'   => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        // Seed initial notifications for a rich user experience
        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\GeneralNotification::class,
            'data' => [
                'title' => 'System Check Completed',
                'desc'  => 'Your workspace environment was successfully synchronized with no errors.',
                'icon'  => 'check',
                'color' => 'green',
            ],
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\GeneralNotification::class,
            'data' => [
                'title' => 'Task Due: Review Project Scope',
                'desc'  => 'Your high priority task is due today. Make sure to update its status.',
                'icon'  => 'alert',
                'color' => 'orange',
            ],
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHours(2),
        ]);

        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\GeneralNotification::class,
            'data' => [
                'title' => 'Welcome to TaskFlow!',
                'desc'  => 'Get started by creating tasks, scheduling events, and setting reminders.',
                'icon'  => 'bell',
                'color' => 'blue',
            ],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Welcome to TaskFlow!');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Initialise notifications in database if user has none
            $user = Auth::user();
            if ($user->notifications()->count() === 0) {
                $user->notifications()->create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => \App\Notifications\GeneralNotification::class,
                    'data' => [
                        'title' => 'System Check Completed',
                        'desc'  => 'Your workspace environment was successfully synchronized with no errors.',
                        'icon'  => 'check',
                        'color' => 'green',
                    ],
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subDay(),
                ]);

                $user->notifications()->create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => \App\Notifications\GeneralNotification::class,
                    'data' => [
                        'title' => 'Task Due: Review Project Scope',
                        'desc'  => 'Your high priority task is due today. Make sure to update its status.',
                        'icon'  => 'alert',
                        'color' => 'orange',
                    ],
                    'created_at' => now()->subHours(2),
                    'updated_at' => now()->subHours(2),
                ]);

                $user->notifications()->create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => \App\Notifications\GeneralNotification::class,
                    'data' => [
                        'title' => 'Welcome to TaskFlow!',
                        'desc'  => 'Get started by creating tasks, scheduling events, and setting reminders.',
                        'icon'  => 'bell',
                        'color' => 'blue',
                    ],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return redirect()->intended('dashboard')->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
