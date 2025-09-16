<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Goal;
use App\Models\Login;
use App\Models\Score;
use App\Models\Answer;
use App\Models\Progress;
use App\Models\Tutorial;
use Illuminate\Http\Request;
use App\Models\VideoProgress;
use App\Charts\SelfEvaluation;
use App\Models\InformationSeekingProgress;
use App\Models\NotesProgress;
use App\Models\Tutorial_definition;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
     public function calculateObjectiveProgress($objective, $completedTutorials){
        $completedTutorialCount = 0;
        $totalScore = 0;
        
        switch($objective){
            case 'data-types':
                foreach ($completedTutorials as $completedTutorial) {
                    if($completedTutorial->tutorial_key == 'Tutorial_4'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                     if($completedTutorial->tutorial_key == 'Tutorial_1'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                }
                break;
            case 'loops-conditionals':
                foreach ($completedTutorials as $completedTutorial) {
                    if ($completedTutorial->tutorial_key == 'Tutorial_6'){
                            $completedTutorialCount++;
                            $totalScore += $completedTutorial->percentage;
                        }
                    elseif($completedTutorial->tutorial_key == 'Tutorial_7'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                }
                break;
            case 'file-handling':
                foreach ($completedTutorials as $completedTutorial) {
                    if($completedTutorial->tutorial_key == 'Tutorial_2'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                    if($completedTutorial->tutorial_key == 'Tutorial_5'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                }
                break;
            case 'functions':
               foreach ($completedTutorials as $completedTutorial) {
                    if($completedTutorial->tutorial_key == 'Tutorial_8'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                     if($completedTutorial->tutorial_key == 'Tutorial_3'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                }
                break;
            case 'arrays_structures_strings':
                foreach ($completedTutorials as $completedTutorial) {
                    if ($completedTutorial->tutorial_key == 'Tutorial_9'){
                            $completedTutorialCount++;
                            $totalScore += $completedTutorial->percentage;
                        }
                    elseif($completedTutorial->tutorial_key == 'Tutorial_10'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                }
                break;
            case 'data_types':
                foreach ($completedTutorials as $completedTutorial) {
                    if($completedTutorial->tutorial_key == 'Tutorial_4'){
                        $completedTutorialCount++;
                        $totalScore += $completedTutorial->percentage;
                    }
                }
                break;
        }  

        if ($completedTutorialCount > 0) {
            $averageScore = $totalScore / $completedTutorialCount;
            return floor($averageScore);
        } 
        else {
            return 0;
        }
    }

     public function progress(){

        $inProgress = 0;
        
        $progress = Progress::where('registration_number', Auth::user()->registration_number)->first();
        // $scores = Score::where('registration_number', Auth::user()->registration_number)->first();
        $goals = Goal::where('user_reg_number', Auth::user()->registration_number)->first();
        $badges = Score::where('registration_number', Auth::user()->registration_number)->pluck('tutorial_key')->unique()->count();
        $completedTutorials = Score::where('registration_number',  Auth::user()->registration_number)->get();

        $scores = Score::where('registration_number', Auth::user()->registration_number)->get()->pluck('tutorial_key')->toArray();
        $videoCompleted = VideoProgress::where('user_id', Auth::user()->id)->get()->pluck('tutorial_key');

        $objectives = explode(',', $goals->objectives);
        $objectiveProgress = [];

        foreach ($objectives as $objective) {
            $Oprogress = $this->calculateObjectiveProgress($objective, $completedTutorials);
            $objectiveProgress[] = $Oprogress;
        }

        foreach ($videoCompleted as $tutorial) {
            if (!in_array($tutorial, $scores)) {
                $inProgress++;
            }
        }

        $loginTime = Login::where('user_id', Auth::user()->id)->pluck('login_time');
        $expectedLoginTime = Goal::where('user_reg_number', Auth::user()->registration_number)->first();

        return view('progress', [
            'progress'=>$progress, 
            'score'=>$scores,
            'goals'=>$goals,
            'badges'=>$badges,
            'inProgress' => $inProgress,
            'objectiveProgress' => $objectiveProgress,
            'objectivesArray' => $objectives,
            'objectiveCount' => count($objectives),
            'loginTime' => $loginTime,
            'expectedLoginTime' => $expectedLoginTime,

        ]);
    }
    

    public function getUserLogins(Request $request){
        $timeSpent = Login::where('user_id', Auth::user()->id)->pluck('time_spent');
        $loginTime = Login::where('user_id', Auth::user()->id)->pluck('login_time');
        $dates = Login::where('user_id', Auth::user()->id)->pluck('date');
        $studyTime = Goal::where('user_reg_number', Auth::user()->registration_number)->pluck('studytime');

        $punctuality = $loginTime->map(function ($lateness) {
            $expectedLoginTime = Goal::where('user_reg_number', Auth::user()->registration_number)->first();
            $preferredTime = Carbon::parse($expectedLoginTime->preferredtime); 
            $actualLoginTime = Carbon::parse($lateness)->format('H:i:s'); 
            return $actualLoginTime >= $preferredTime->format('H:i:s') ? 0 : 1; 
        })->toArray();
        

        $responseData = [
            'timeSpent' => $timeSpent,
            'dates' => $dates,
            'studyTime' => $studyTime,
            'punctuality' => $punctuality
        ];

        $jsonResponse = json_encode($responseData);

        return response()->json($jsonResponse);
    }

    public function updateNoteProgress(Request $request){
        $user = Auth::user();
        $userProgress = NotesProgress::where('user_id', $user->id)
        ->where('tutorial_key', $request->tutorial_key)
        ->first();

        if ($userProgress) {
            $userProgress->user_id = $user->id;
            $userProgress->tutorial_key = $request->tutorial_key;
            $userProgress->progress = $request->progress;
            $userProgress->save();
        } else {
            $userProgress = new NotesProgress();
            $userProgress->user_id = $user->id;
            $userProgress->tutorial_key = $request->tutorial_key;
            $userProgress->progress = $request->progress;
            $userProgress->save();
        }
        

        return response()->json(['message' => 'Progress Updated'], 200);
    }

    public function informationSeekingProgress(Request $request){
        $user = Auth::user();
        $userProgress = InformationSeekingProgress::where('user_id', $user->id)
        ->where('tutorial_key', $request->tutorial_key)
        ->first();

        if ($userProgress) {
            $userProgress->user_id = $user->id;
            $userProgress->tutorial_key = $request->tutorial_key;
            $userProgress->progress = $request->progress;
            $userProgress->save();
        } else {
            $userProgress = new InformationSeekingProgress();
            $userProgress->user_id = $user->id;
            $userProgress->tutorial_key = $request->tutorial_key;
            $userProgress->progress = $request->progress;
            $userProgress->save();
        }
        

        return response()->json(['message' => 'Progress Updated'], 200);
    }
}

