<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Models\Answer;
use App\Models\Tutorial;
use Illuminate\Http\Request;
use App\Models\VideoProgress;
use Illuminate\Support\Facades\DB;
use App\Models\Tutorial_definition;
use Illuminate\Support\Facades\Auth;


class tutorialsController extends Controller
{
    public function index()
    {
        $tutorials = Tutorial_definition::all();
         $usersCount = DB::table('users')->count();
         $tutorialsCount = DB::table('tutorial_definitions')->count();
        $completedTopics = Score::where('registration_number', Auth::user()->registration_number)->get()->pluck('tutorial_key');
        $uploadedTutorials = Tutorial_definition::all()->count();
         

        return view('tutorials', [
            'tutorials'=> $tutorials, 
            'userCount'=>$usersCount,
            'tutorialsCount'=>$tutorialsCount,
             'completedTopics' => $completedTopics,
             'uploadedTutorials' => $uploadedTutorials,
        ]);
    }

   public function doTutorial(Request $request){

        $user_id = auth()->user()->id;
        $tutorial_key = $request->key;
        $tutorials = $request;

        $progress = VideoProgress::where('user_id', $user_id)->where('tutorial_key', $tutorial_key)->orderByDesc('created_at')->first();
        $tutorial = Tutorial_definition::where('tutorial_key', $tutorial_key)->firstOrFail();
        $notes = htmlspecialchars_decode($tutorial->tutorial_document);

        $videoSource = '/uploads/' . $tutorials->tutorial_video;
        $color=null;
        $width=null;

        if ($progress) {
            switch ($progress->status) {
                case 'completed':
                    $width = '100%';
                    $color = '#0f0';
                    break;
                case 'paused':
                    $width = '40%';
                    $color = '#f00';
                    break;
                case 'playing':
                    $width = '50%';
                    $color = '#0f0';
                    break;
                default:
                    $width = '0%';
                    $color = '#f00';
                    break;
            }
        }

        return view('doTutorial', [
            'tutorials'=>$tutorials,
            'width'=>$width, 
            'color'=>$color, 
            'notes'=>$notes, 
            'videoSource'=>$videoSource
        ]);
    }
}