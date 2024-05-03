<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class LecturerController extends Controller
{
     public function index(User $user)
    {
        $users = User::where('role', 'student')->get();
        $usersCount = DB::table('users')->where('role', 'student')->count();

        if (Gate::allows('access-lecturer-content')) {
            return view('lecturerDashboard', ['users' => $users, 'usersCount'=>$usersCount]);
        }
    }
}

