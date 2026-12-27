<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // ១. ពិនិត្យមើលថាតើ User បាន Login ឬនៅ
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // ២. ពិនិត្យមើលថាតើគណនីត្រូវបានបិទ (Inactive) ឬទេ
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'គណនីរបស់អ្នកត្រូវបានផ្អាកដំណើរការ។ សូមទាក់ទង HR/Admin។',
            ]);
        }

        // ៣. បំបែក string ដែលមានខណ្ឌដោយក្បៀស (ឧ. 'staff,hr_admin,system_admin') ឱ្យទៅជា Array ពេញលេញ
        $allowedRoles = [];
        foreach ($roles as $role) {
            $allowedRoles = array_merge($allowedRoles, explode(',', $role));
        }

        // ៤. ពិនិត្យមើល Role របស់ User
        $userRole = $user->role?->name;

        if (! in_array($userRole, $allowedRoles)) {
            abort(403, 'អ្នកគ្មានសិទ្ធិចូលកាន់ទំព័រនេះឡើយ (Unauthorized Access)។');
        }

        return $next($request);
    }
}
