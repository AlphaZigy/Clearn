<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Login;
use App\Models\Score;
use App\Models\Answer;
use App\Models\Progress;
use App\Models\Question;
use Illuminate\Http\Request;
use App\Models\NotesProgress;
use App\Models\VideoProgress;
use Illuminate\Support\Facades\DB;
use App\Models\Tutorial_definition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function index(){

        $vprogress = 0;
        $inProgress = 0;

        $usersCount = DB::table('users')->where('role', 'student')->count();
        $user_reg_numbers = Goal::get()->pluck('user_reg_number');
        $scores = Score::where('registration_number', Auth::user()->registration_number)->get()->pluck('tutorial_key')->toArray();
        $tutorials = Score::where('registration_number', Auth::user()->registration_number)->get()->pluck('tutorial_key');
        $tutorialNames = Tutorial_definition::whereIn('tutorial_key', $tutorials)->pluck('tutorial_definition')->toArray();
        $videoCompleted = VideoProgress::where('user_id', Auth::user()->id)->get()->pluck('tutorial_key');
        $isCompleted = Answer::where('registration_number', '=', Auth::user()->registration_number)->exists();

        foreach ($videoCompleted as $tutorial) {
            if (!in_array($tutorial, $scores)) {
                $inProgress++;
            }
        }

        $topics = DB::table('tutorial_definitions')->count();
        $videoProgress = VideoProgress::where('user_id', Auth::user()->id)->get();
        $quizProgress = Score::where('registration_number', Auth::user()->registration_number)->sum('score');
        $notesProgress = NotesProgress::where('user_id', Auth::user()->id)->sum('progress');
        $hasLogins = Login::where('user_id', Auth::user()->id);

        $quizTotalMarks = (DB::table('questions')->count())*100;
        $completedDuration = 0;
        $pausedDuration = 0;
        $playingDuration = 0;
        $total = 0;
        $totalDuration = /*Tutorial_definition::all()->sum('tutorial_time')*/60;

        if ($videoProgress) {
            foreach ($videoProgress as $videoProgres) {
                if ($videoProgres->status == 'completed') {
                    $completedDuration += $videoProgres->current_time;
                } elseif ($videoProgres->status == 'paused') {
                    $pausedDuration += $videoProgres->current_time;
                } else {
                    $playingDuration += $videoProgres->current_time;
                }
            }
            $total = $completedDuration + $pausedDuration + $playingDuration;
            $vprogress = 100*( $total/$totalDuration);
        }
       

        if ($quizProgress) {
            Progress::updateOrCreate(
                ['registration_number' => Auth::user()->registration_number],
                [
                    'quiz_progress' => ($quizProgress/$quizTotalMarks)*100, 
                    'video_progress' => $vprogress, 
                    'notes_progress' => $notesProgress/$topics, 
                    'info_seeking_progress' => 53.12
                ]
            );
        }

        if($user_reg_numbers->contains(Auth::user()->registration_number)){
            return view('dashboard', [
                'usersCount' => $usersCount,
                'tutorials' => $tutorials,
                'isCompleted' => $isCompleted,
                'inProgress' => $inProgress,
                'tutorialNames' => $tutorialNames,
                'hasLogins' => $hasLogins

            ]);
            } 
        else {
            return redirect(route('srl.indroduction'));
        }
    }
}

