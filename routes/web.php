<?php

use App\Http\Livewire\QuizForm;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\quizController;
use App\Http\Controllers\goalsController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\tutorialsController;
use App\Http\Controllers\SubmissionController;

/*
|--------------------------------------------------------------------------
| System Routes
|--------------------------------------------------------------------------
*/


Route::get('/', function () {return view('welcome');})->name('welcome');

Route::get('/srl/indroduction',fn()=>view('srlIndroduction'))->middleware(['auth', 'verified', 'can:access-student-content'])->name('srl.indroduction');
Route::get('/srl/indroduction/post',[goalsController::class, 'srl_course'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('srl.indroduction.post');
Route::post('/srl/quiz', [goalsController::class, 'srl_quiz'])->name('srl.quiz');
Route::post('/submit-quiz', [GoalsController::class, 'submitQuiz'])->name('submitsrlQuiz');
Route::post('/quiz-results', [GoalsController::class, 'srlQuizResults'])->name('srlquizResults');



Route::get('/goals', function(){return view('goals');})->middleware(['auth', 'verified'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('goals');
Route::post('/submitGoals', [goalsController::class, 'createGoals'])->name('submitGoals');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('dashboard');


Route::get('/tutorials', [tutorialsController::class, 'index'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('tutorials');
Route::post('/doTutorial', [tutorialsController::class, 'doTutorial'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('doTutorial');
Route::get('/quiz', [quizController::class, 'index'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('quiz');
Route::post('/quiz', [quizController::class, 'index'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('quiz');
Route::post('/quiz/submit', [quizController::class, 'grade'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('submit.quiz');
Route::post('/saveProgress', [VideoController::class, 'saveProgress'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('video.saveProgress');
Route::get('/progress', [ProgressController::class, 'progress'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('progress');
Route::get('/livesessions', fn()=>view('livesessions'))->middleware(['auth', 'verified', 'can:access-student-content'])->name('LiveSessions');
Route::get('/projects', [SubmissionController::class, 'showSubmissionForm'])->middleware(['auth', 'verified', 'can:access-student-content'])->name('projects');
Route::post('progres/notes', [ProgressController::class, 'updateNoteProgress'])->name('notes_progress');
Route::post('progres/info-seeking', [ProgressController::class, 'informationSeekingProgress'])->name('infoseeking_progress');

Route::middleware('auth')->group(function(){
    Route::get('/lecturerDashboard',[LecturerController::class, 'index'])->middleware(['auth', 'verified','can:access-lecturer-content'])->name('lecturerDashboard');
    Route::post('/upload', [UploadController::class, 'uploadView'])->middleware(['auth', 'verified','can:access-lecturer-content'])->name('upload');
    Route::post('/uploadpost', [UploadController::class, 'store'])->name('uploadpost');
    Route::get('/managetutorials', [UploadController::class, 'manageUploads'])->name('managetutorials');
    Route::get('/assessments', fn()=>view('assesments'))->middleware(['auth', 'verified'])->name('assessments');
    Route::get('/manageQuiz', fn()=>view('manageQuiz'))->middleware(['auth', 'verified'])->name('manageQuiz');
    Route::post('/submit-quiz', [QuizForm::class, 'saveQuiz'])->name('quiz.submit');
    Route::post('/student', [LecturerController::class, 'viewStudent'])->name('student');
    Route::get('/notes', [UploadController::class, 'notes'])->name('notes');
    Route::post('/notes/upload', [UploadController::class, 'uploadNotes'])->name('notes.upload');
    Route::post('/notes/save', [UploadController::class, 'save'])->name('notes.save');
    Route::post('/user/logins', [ProgressController::class, 'getUserLogins'])->name('user-logins');
    Route::post('/analytics', [LecturerController::class, 'getAnalytics'])->name('analytics');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessagesController::class, 'index'])->name('messages');
    Route::get('/messages/create', [MessagesController::class, 'create'])->name('messages.create');
    Route::post('/messages', [MessagesController::class, 'store'])->name('messages.store');
    Route::get('/messages/{id}', [MessagesController::class, 'show'])->name('messages.show');
    Route::put('/messages/{id}', [MessagesController::class, 'update'])->name('messages.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/submit-code', [SubmissionController::class, 'store'])->name('submit.code');

    Route::get('/lecturer/submissions', [SubmissionController::class, 'index'])->name('lecturer.submissions.index');
    Route::get('/lecturer/submissions/{submission}', [SubmissionController::class, 'show'])->name('lecturer.submissions.show');
    Route::put('/lecturer/submissions/{submission}', [SubmissionController::class, 'update'])->name('lecturer.submissions.update');
});


require __DIR__.'/auth.php';


