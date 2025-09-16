<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function handle($request, Closure $next)
    {
    $response = $next($request);

    if (Auth::check()) {
        $user = Auth::user();
        $now = Carbon::now();

        $loginRecord = Login::where('user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        if (!$loginRecord) {
            Login::create([
                'user_id' => $user->id,
                'date' => today(),
                'login_time' => $now,
                'logout_time' => $now,
                'time_spent' => 0
            ]);
        } 
        else {
            $loginRecord->login_time = $now;
            $loginRecord->save();
        }
    }
    return $response;
    }
}

