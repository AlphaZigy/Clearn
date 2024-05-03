<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class tutorialsController extends Controller
{
    public function index()
    {
        $tutorials = Tutorial::all();
         $usersCount = DB::table('users')->count();
         $tutorialsCount = DB::table('tutorials_definition')->count();

        return view('tutorials', [
            'tutorials'=> $tutorials, 
            'userCount'=>$usersCount,
            'tutorialsCount'=>$tutorialsCount, 
        ]);
    }

    public function doTutorial(Request $request){

        $tutorials = $request;
        
        return view('doTutorial', ['tutorials'=>$tutorials]);
    }
}
