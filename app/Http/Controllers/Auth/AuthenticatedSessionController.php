<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        return match ($user->role) {
            'super_admin' => redirect()->route('admin.dashboard'),

            'practice_teaching_coordinator' =>
                redirect()->route('coordinator.dashboard'),

            'student_teacher' =>
                redirect()->route('student.dashboard'),

            'supervising_teacher',
            'cooperating_teacher' =>
                redirect()->route('teacher.dashboard'),

            'campus_executive_director' =>
                redirect()->route('ced.dashboard'),

            'department_chairperson' =>
                redirect()->route('chairperson.dashboard'),

            'department_dean' =>
                redirect()->route('dean.dashboard'),

            default => abort(403),
        };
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