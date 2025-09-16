<?php

namespace App\Http\Controllers\Auth;

use App\Models\Goal;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Providers\RouteServiceProvider;
use App\Http\Requests\Auth\LoginRequest;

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
     * Handle an incoming authentication request..
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user_reg_numbers = Goal::get()->pluck('user_reg_number');

        /* Check the user's role and redirect accordingly */
            if ($request->user()->role == 'student') {
                if ($user_reg_numbers->contains($request->user()->registration_number)) {
                    return redirect('/dashboard');
                } else {
                    return redirect(route('srl.indroduction'));
                }
            } elseif ($request->user()->role == 'lecturer') {
                return redirect('/lecturerDashboard');
            } else {
                return redirect()->intended(RouteServiceProvider::HOME);
            }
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
