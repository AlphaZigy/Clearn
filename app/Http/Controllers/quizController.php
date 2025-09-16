<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Score;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Assesment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class quizController extends Controller
{
    public function index(Request $request){

        $quizEndTime = Carbon::now()->addMinutes(10);
        $key = trim($request->input('tutorial_key'));
        $questions = Question::where('tutorial_key', $key)->get();

        return view('quiz', [
            'questions'=>$questions, 
            'key'=>$key,
            'quizEndTime' => $quizEndTime,
        ]);
    }

    public function grade(Request $request){
        $user = auth()->user();
        $tutorial_key = $request->input('tutorial_key');
        $questions = Question::where('tutorial_key', $tutorial_key);

        $mark = 0;
        $total = 0;

        foreach ($questions as $question) {
            $answer = $request->input($question->id);

            if ($answer == $question->correct_answer) {
                $mark++;
            }
            $total++;

            Answer::updateOrCreate(
                [
                    'registration_number' => $user->registration_number,
                    'tutorial_key' => $tutorial_key,
                    'question_id' => $question->id,
                    'answer' => $answer,
                ]
            );
        }

        $percentage = ($mark/$total)*100;

            Score::updateOrCreate(
                [
                    'tutorial_key'=> $request->tutorial_key,
                    'registration_number'=> $user->registration_number,
                ],
                [
                    'score' => $mark,
                    'total_mark'=> $total,
                    'percentage'=> $percentage,
                ]
            );

        $scores = Score::where('tutorial_key', $request->tutorial_key)->first();
        $selectedAnswers = Answer::where('tutorial_key', $request->tutorial_key)->get();

        return view('quizResults', [
            'scores' => $scores,
            'questions'=>$questions,
            'selectedAnswers'=>$selectedAnswers,
        ]);
    }
}
