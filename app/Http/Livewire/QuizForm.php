<?php

namespace App\Http\Livewire;

use App\Models\Choice;
use Livewire\Component;
use App\Models\Question;
use App\Models\Tutorial;
use Illuminate\Http\Request;

class QuizForm extends Component {
    public $key;
    public $tutorialKey;
    public $questions = [
        [
            'question_text' => '',
            'first_answer' => '',
            'second_answer' => '',
            'third_answer' => '',
            'fourth_answer' => '',
            'correct_answer' => '',
        ],
    ];

    public function addQuestion(){
        if (!empty($this->questions[count($this->questions) - 1])) {
            array_push($this->questions, [
                'question_text' => '',
                'first_answer' => '',
                'second_answer' => '',
                'third_answer' => '',
                'fourth_answer' => '',
                'correct_answer' => '',
            ]);
        }
    }
    public function mount($key){
        $this->tutorialKey = $key;
    }

    public function saveQuiz(){
        $validatedData = $this->validate([
            'questions.*.question_text' => 'required',
            'questions.*.first_answer' => 'required',
            'questions.*.second_answer' => 'required',
            'questions.*.third_answer' => 'required',
            'questions.*.fourth_answer' => 'required',
            'questions.*.correct_answer' => 'required',
        ]);

        foreach ($validatedData['questions'] as $question) {
            Question::create([
                'tutorial_key' => $this->tutorialKey,
                'question_text' => $question['question_text'],
                'first_answer' => $question['first_answer'],
                'second_answer' => $question['second_answer'],
                'third_answer' => $question['third_answer'],
                'fourth_answer' => $question['fourth_answer'],
                'correct_answer' => $question['correct_answer'],
            ]);
        }

        session()->flash('message', 'Questions saved successfully.');

        return redirect(route('managetutorials'));
    }

    public function render(){
        return view('livewire.quiz-form');
    }
}
