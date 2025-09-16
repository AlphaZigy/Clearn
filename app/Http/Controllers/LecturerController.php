<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Login;
use App\Models\User;
use App\Models\Score;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Tutorial_definition;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class LecturerController extends Controller {
     public function index(User $user){
        $users = User::where('role', 'student')->get();
        $usersCount = DB::table('users')->where('role', 'student')->count();
        $uploadedTutorials = Tutorial_definition::all()->count();
        $threads = Thread::forUser(Auth::id())->latest('updated_at')->get();
        $unreadMessages = 0;

        foreach ($threads as $thread) {
            $unreadMessages = $unreadMessages + $thread->userUnreadMessagesCount(Auth::id());
        }
        

        if (Gate::allows('access-lecturer-content')) {
            return view('lecturerDashboard', [
                'users' => $users, 
                'usersCount'=>$usersCount, 
                'uploadedTutorials'=>$uploadedTutorials,
                'unreadMessages' => $unreadMessages,
            ]);
        }
    }

    public function assesment(){
        $goals = Goal::all();
        
        $usersCount = DB::table('users')->where('role', 'student')->count();

        return view('assesments', [
            'usersCount'=>$usersCount, 
            'goals'=>$goals
        ]);
    }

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

    public function viewStudent(Request $request){
        $studentData = User::where('registration_number', $request->reg)->first();
        $scores = Progress::where('registration_number', $studentData->registration_number)->first();
        $tutorials = Tutorial_definition::all();
        $completedTutorials = Score::where('registration_number', $studentData->registration_number)->get();
        $goals = Goal::where('user_reg_number', $studentData->registration_number)->first();

        $objectiveProgress = [];
        $objectives = [];
        if ($goals) {
                $objectives = explode(',', $goals->objectives);

                foreach ($objectives as $objective) {
                    $progress = $this->calculateObjectiveProgress($objective, $completedTutorials);
                    $objectiveProgress[] = $progress;
                }
        }
        return view('student', [
            'studentData' => $studentData,
            'scores' => $scores,
            'tutorials' => $tutorials,
            'completedTutorials' => $completedTutorials,
            'goals' => $goals,
            'objectiveProgress' => $objectiveProgress,
            'objectivesArray' => $objectives,
            'objectiveCount' => count($objectives)
        ]);
    }

    public function getTopicProgress(){
       $topics = Tutorial_definition::all();
        $topicProgress = [];

        foreach($topics as $topic){
            $passed = DB::table('scores')
                ->join('users', 'scores.registration_number', '=', 'users.registration_number')
                ->where('scores.tutorial_key', $topic->tutorial_key)
                ->where('scores.percentage', '>=', 50)
                ->count();

            $topicProgress[] = [
                'topic' => $topic->tutorial_definition,
                'numberPassed' => $passed
            ];
        }

        return response()->json($topicProgress);
    }
   
    public function getAnalytics() {
        $maleStudents = User::where('gender', 'male')->get();
        $femaleStudents = User::where('gender', 'female')->get();
        $goals = Goal::all();
        $logins = Login::all();
        $progress = Progress::all();
        
        $malePreferredTimes = [];
        $femalePreferredTimes = [];
        $maleLogins = [];
        $femaleLogins = [];

        $maleVideoProgress = 0;
        $maleNotesProgrss = 0;
        $maleInfoSeekingProgress = 0;
        $maleQuizProgress = 0;
        $femaleVideoProgress = 0;
        $femaleNotesProgrss = 0;
        $femaleInfoSeekingProgress = 0;
        $femaleQuizProgress = 0;
        $maleCount = $femaleStudents->count();
        $femaleCount = $maleStudents->count();

        foreach ($goals as $goal) {
           foreach ($maleStudents as $male) {
            if($male->registration_number === $goal->user_reg_number){
                array_push($malePreferredTimes, $goal->preferredtime);
            }
           }

           foreach ($femaleStudents as $female) {
            if($female->registration_number === $goal->user_reg_number){
                 array_push($femalePreferredTimes, $goal->preferredtime);
            }
           }
        }

       foreach ($logins as $login) {
            foreach ($maleStudents as $male) {
                if($male->id === $login->user_id){
                    array_push($maleLogins, $login->login_time);
                }
            }

            foreach ($femaleStudents as $female) {
                if($female->id === $login->user_id){
                    array_push($femaleLogins, $login->login_time);
                }
            }
        }

        foreach ($progress as $item) {
            foreach($maleStudents as $male){
                if ($male->registration_number === $item->registration_number) {
                    $maleVideoProgress = $maleVideoProgress + $item->video_progress;
                    $maleNotesProgrss = $maleNotesProgrss + $item->notes_progress;
                    $maleInfoSeekingProgress = $maleInfoSeekingProgress + $item->info_seeking_progress;
                    $maleQuizProgress = $maleQuizProgress + $item->quiz_progress;
                }
            }
            foreach($femaleStudents as $female){
                if ($female->registration_number === $item->registration_number) {
                    $femaleVideoProgress = $femaleVideoProgress + $item->video_progress;
                    $femaleNotesProgrss = $femaleNotesProgrss + $item->notes_progress;
                    $femaleInfoSeekingProgress = $femaleInfoSeekingProgress + $item->info_seeking_progress;
                    $femaleQuizProgress = $femaleQuizProgress + $item->quiz_progress;
                }
            }
        }

        $topicProgress = $this->getTopicProgress();
        $analyticsData = [
            'malePreferredTimes' => $malePreferredTimes,
            'femalePreferredTimes' => $femalePreferredTimes,
            'maleLogins' => $maleLogins,
            'femaleLogins' => $femaleLogins,
            'femaleVideoProgress' => $femaleVideoProgress/$femaleCount,
            'femaleNotesProgrss' => $femaleNotesProgrss/$femaleCount,
            'femaleInfoSeekingProgress' => $femaleInfoSeekingProgress/$femaleCount,
            'femaleQuizProgress' => $femaleQuizProgress/$femaleCount,
            'maleVideoProgress' => $maleVideoProgress/$maleCount,
            'maleNotesProgrss' => $maleNotesProgrss/$maleCount,
            'maleInfoSeekingProgress' => $maleInfoSeekingProgress/$maleCount,
            'maleQuizProgress' => $maleQuizProgress/$maleCount,
            'topicProgress' => $topicProgress
        ];

        $jsonResponse = json_encode($analyticsData);
        
        return response()->json($jsonResponse);
    }
}




