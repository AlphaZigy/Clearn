<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Login;
use App\Models\TimeSpent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TrackLogout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $now = Carbon::now();

            $loginRecord = Login::where('user_id', $user->id)
                ->whereDate('date', today())
                ->first();

            if ($loginRecord) {
                $loginRecord->logout_time = $now;
                $loginRecord->save();

                $loginRecord->time_spent = $loginRecord->logout_time->diffInMinutes($loginRecord->login_time);
                $loginRecord->save();
            }
        }

        Auth::logout();

        return $next($request);
    }
}

