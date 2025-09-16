<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Goal;
use App\Models\User;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;

class goalsController extends Controller
{
    public function createGoals(Request $request)
    {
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

        return redirect(route('dashboard'));
    }

    public function srl_course(Request $request)
    {
        return view('srlLesson');
    }

    public function srl_lesson()
    {
        return view('srlVideo');
    }

    public function srl_quiz()
    {
        $questions = [
            [
                "question" => "The SMART goal framework emphasizes that goals should be all of the following EXCEPT:",
                "answers" => [
                    ["text" => "Specific", "correct" => false],
                    ["text" => "Measurable", "correct" => false],
                    ["text" => "Attainable", "correct" => true],
                    ["text" => "Time-bound", "correct" => false]
                ]
            ],
            [
                "question" => "Which of the following is an example of a SMART goal related to academics?",
                "answers" => [
                    ["text" => "Get good grades", "correct" => false],
                    ["text" => "Improve my writing skills by 20% within 3 months", "correct" => true],
                    ["text" => "Study more", "correct" => false],
                    ["text" => "Do well in school", "correct" => false]
                ]
            ],
            [
                "question" => "When breaking down a large goal into subgoals, it's important to:",
                "answers" => [
                    ["text" => "Focus on making the subgoals complex and challenging", "correct" => false],
                    ["text" => "Ensure each subgoal is independent of the others", "correct" => false],
                    ["text" => "Break down the goal into steps that are too large to complete quickly", "correct" => false],
                    ["text" => "Make subgoals specific and achievable", "correct" => true]
                ]
            ],
            [
                "question" => "Which of these is NOT a helpful strategy for overcoming obstacles when pursuing goals?",
                "answers" => [
                    ["text" => "Giving up easily at the first sign of difficulty", "correct" => true],
                    ["text" => "Seeking help from mentors or peers when needed", "correct" => false],
                    ["text" => "Developing a plan B in case of unforeseen circumstances", "correct" => false],
                    ["text" => "Using positive self-talk to stay motivated", "correct" => false]
                ]
            ],
            [
                "question" => "Self-monitoring progress towards goals can be done through:",
                "answers" => [
                    ["text" => "Regularly reflecting on your values and aspirations", "correct" => false],
                    ["text" => "Keeping a journal to track your progress", "correct" => true],
                    ["text" => "Waiting for the end of the goal timeframe to assess achievement", "correct" => false],
                    ["text" => "Ignoring setbacks and focusing only on successes", "correct" => false]
                ]
            ],
            [
                "question" => "The concept of 'growth mindset' encourages students to view challenges as:",
                "answers" => [
                    ["text" => "Insurmountable obstacles", "correct" => false],
                    ["text" => "Opportunities to learn and improve", "correct" => true],
                    ["text" => "Signs of weakness", "correct" => false],
                    ["text" => "Reasons to give up on their goals", "correct" => false]
                ]
            ],
            [
                "question" => "When rewarding yourself for progress towards goals, it's important to focus on:",
                "answers" => [
                    ["text" => "External rewards like gifts or money", "correct" => false],
                    ["text" => "The feeling of accomplishment and intrinsic motivation", "correct" => true],
                    ["text" => "Punishing yourself for setbacks", "correct" => false],
                    ["text" => "Comparing your progress to others", "correct" => false]
                ]
            ],
            [
                "question" => "Effective goal setting in a self-regulated learning course should consider a student's:",
                "answers" => [
                    ["text" => "Learning style only", "correct" => false],
                    ["text" => "Values, aspirations, and learning style", "correct" => true],
                    ["text" => "Test scores and grades", "correct" => false],
                    ["text" => "Availability of resources", "correct" => false]
                ]
            ],
            [
                "question" => "Which of the following is the BEST way to ensure a goal remains relevant over time?",
                "answers" => [
                    ["text" => "Choosing a goal based solely on external pressure", "correct" => false],
                    ["text" => "Regularly reflecting on whether the goal aligns with your values", "correct" => true],
                    ["text" => "Setting a very short deadline for achieving the goal", "correct" => false],
                    ["text" => "Making the goal extremely difficult", "correct" => false]
                ]
            ],
            [
                "question" => "Self-regulation involves all of the following EXCEPT:",
                "answers" => [
                    ["text" => "Procrastinating on important tasks", "correct" => true],
                    ["text" => "Setting and working towards goals", "correct" => false],
                    ["text" => "Managing your emotions effectively", "correct" => false],
                    ["text" => "Monitoring your progress and adapting strategies", "correct" => false]
                ]
            ]
        ];
        $quizEndTime = Carbon::now()->addMinutes(10);
        $key = 'SRL'; // Provide the actual key if necessary
        $ass_start = 0;
        $ass_range = 0;
        $ass_time = 10;

        return view('srlQuiz', [
            'quizEndTime' => $quizEndTime,
            'questions' => $questions,
            'key' => $key,
            'ass_start' => $ass_start,
            'ass_range' => $ass_range,
            'ass_time' => $ass_time
        ]);
    }

    public function submitQuiz(){
        
    }

    public function srlQuizResults(Request $request)
    {
        $questions = [
            [
                "question" => "The SMART goal framework emphasizes that goals should be all of the following EXCEPT:",
                "answers" => [
                    ["text" => "Specific", "correct" => false],
                    ["text" => "Measurable", "correct" => false],
                    ["text" => "Attainable", "correct" => true],
                    ["text" => "Time-bound", "correct" => false]
                ]
            ],
            [
                "question" => "Which of the following is an example of a SMART goal related to academics?",
                "answers" => [
                    ["text" => "Get good grades", "correct" => false],
                    ["text" => "Improve my writing skills by 20% within 3 months", "correct" => true],
                    ["text" => "Study more", "correct" => false],
                    ["text" => "Do well in school", "correct" => false]
                ]
            ],
            [
                "question" => "When breaking down a large goal into subgoals, it's important to:",
                "answers" => [
                    ["text" => "Focus on making the subgoals complex and challenging", "correct" => false],
                    ["text" => "Ensure each subgoal is independent of the others", "correct" => false],
                    ["text" => "Break down the goal into steps that are too large to complete quickly", "correct" => false],
                    ["text" => "Make subgoals specific and achievable", "correct" => true]
                ]
            ],
            [
                "question" => "Which of these is NOT a helpful strategy for overcoming obstacles when pursuing goals?",
                "answers" => [
                    ["text" => "Giving up easily at the first sign of difficulty", "correct" => true],
                    ["text" => "Seeking help from mentors or peers when needed", "correct" => false],
                    ["text" => "Developing a plan B in case of unforeseen circumstances", "correct" => false],
                    ["text" => "Using positive self-talk to stay motivated", "correct" => false]
                ]
            ],
            [
                "question" => "Self-monitoring progress towards goals can be done through:",
                "answers" => [
                    ["text" => "Regularly reflecting on your values and aspirations", "correct" => false],
                    ["text" => "Keeping a journal to track your progress", "correct" => true],
                    ["text" => "Waiting for the end of the goal timeframe to assess achievement", "correct" => false],
                    ["text" => "Ignoring setbacks and focusing only on successes", "correct" => false]
                ]
            ],
            [
                "question" => "The concept of 'growth mindset' encourages students to view challenges as:",
                "answers" => [
                    ["text" => "Insurmountable obstacles", "correct" => false],
                    ["text" => "Opportunities to learn and improve", "correct" => true],
                    ["text" => "Signs of weakness", "correct" => false],
                    ["text" => "Reasons to give up on their goals", "correct" => false]
                ]
            ],
            [
                "question" => "When rewarding yourself for progress towards goals, it's important to focus on:",
                "answers" => [
                    ["text" => "External rewards like gifts or money", "correct" => false],
                    ["text" => "The feeling of accomplishment and intrinsic motivation", "correct" => true],
                    ["text" => "Punishing yourself for setbacks", "correct" => false],
                    ["text" => "Comparing your progress to others", "correct" => false]
                ]
            ],
            [
                "question" => "Effective goal setting in a self-regulated learning course should consider a student's:",
                "answers" => [
                    ["text" => "Learning style only", "correct" => false],
                    ["text" => "Values, aspirations, and learning style", "correct" => true],
                    ["text" => "Test scores and grades", "correct" => false],
                    ["text" => "Availability of resources", "correct" => false]
                ]
            ],
            [
                "question" => "Which of the following is the BEST way to ensure a goal remains relevant over time?",
                "answers" => [
                    ["text" => "Choosing a goal based solely on external pressure", "correct" => false],
                    ["text" => "Regularly reflecting on whether the goal aligns with your values", "correct" => true],
                    ["text" => "Setting a very short deadline for achieving the goal", "correct" => false],
                    ["text" => "Making the goal extremely difficult", "correct" => false]
                ]
            ],
            [
                "question" => "Self-regulation involves all of the following EXCEPT:",
                "answers" => [
                    ["text" => "Procrastinating on important tasks", "correct" => true],
                    ["text" => "Setting and working towards goals", "correct" => false],
                    ["text" => "Managing your emotions effectively", "correct" => false],
                    ["text" => "Monitoring your progress and adapting strategies", "correct" => false]
                ]
            ]
        ];
        $score = 0;
        $totalQuestions = count($questions);
        $selectedAnswers = $request->input('answers');

        foreach ($questions as $index => $question) {
            foreach ($question['answers'] as $answer) {
                if ($answer['text'] == $selectedAnswers[$index] && $answer['correct']) {
                    $score++;
                }
            }
        }

        $percentage = ($score / $totalQuestions) * 100;

        return view('srlQuizResults', [
            'questions' => $questions,
            'selectedAnswers' => $selectedAnswers,
            'score' => $score,
            'percentage' => $percentage
        ]);
    }
}
