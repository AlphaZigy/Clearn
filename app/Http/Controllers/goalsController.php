<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\User;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;

class goalsController extends Controller
{
    public function createGoals(Request $request){
         $request->validate([
            'current-level' => 'required',
            'objectives' => 'required',
            'study-time' => 'required',
            'notification-time' => 'required',
            'start-date' => 'required'
        ]);

        $user = auth()->user();
        $goal = new Goal(); 

        $goal->user_reg_number = $user->registration_number;
        $goal->proficiency = $request->input('current-level');
        $goal->objectives = implode(',', $request->input('objectives'));
        $goal->studytime = $request->input('study-time');
        $goal->preferredtime = $request->input('notification-time');
        $goal->datestarted = $request->input('start-date');

        $goal->save();

        return view('/dashboard');
    }
       
}
