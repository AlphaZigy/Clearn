<?php

namespace App\Http\Controllers;

use App\Models\Assesment;
use App\Models\Question;
use Illuminate\Http\Request;

class quizController extends Controller
{
    public function index(Request $request){

        $questions = Question::all();
        $assesments = Assesment::all();
        $key = $request;

        return view('quiz', [
            'questions'=>$questions, 
            'assesments'=>$assesments, 
            'key'=>$key,
        ]);
    }
}
