<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): RedirectResponse|View
    {
        if (Auth::check()) {
            $user = Auth::user();

            return $user->isStaff()
                ? redirect()->route('staff.dashboard')
                : redirect()->route('admin.attendance.dashboard');
        }

        return view('welcome');
    }
}
