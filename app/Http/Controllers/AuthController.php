<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // បង្ហាញផ្ទាំង Login
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    // ដំណើរការផ្ទៀងផ្ទាត់ Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែល',
            'email.email' => 'ទម្រង់អ៊ីមែលមិនត្រឹមត្រូវ',
            'password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់',
        ]);

        // Rate Limiting Key: បន្សំរវាង Email និង IP Address ដើម្បីការពារ Brute Force
        $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "អ្នកបានព្យាយាម Login ខុសច្រើនដងពេក។ សូមរង់ចាំ {$seconds} វិនាទីសិន។",
            ]);
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate(); // ការពារ Session Fixation Attack

            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'គណនីរបស់អ្នកត្រូវបានផ្អាកដំណើរការ។',
                ])->onlyInput('email');
            }

            return $this->redirectBasedOnRole($user);
        }

        RateLimiter::hit($throttleKey);

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវឡើយ។',
        ])->onlyInput('email');
    }

    // ចាកចេញពីប្រព័ន្ធ
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'អ្នកបានចាកចេញពីប្រព័ន្ធដោយជោគជ័យ។');
    }

    // ជំនួយការ Redirect តាម Role (ការពារ Loop Redirect)
    protected function redirectBasedOnRole($user)
    {
        // សម្អាត intended URL ចាស់ដែលជាប់គាំងក្នុង Session ចោល
        session()->forget('url.intended');

        $roleName = $user->role?->name;

        // ប្រសិនបើជា Staff បញ្ជូនទៅកាន់ Staff Dashboard
        if ($roleName === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        // ប្រសិនបើជា Admin ឬ HR បញ្ជូនទៅកាន់ Attendance Dashboard
        return redirect()->route('admin.attendance.dashboard');
    }
}
