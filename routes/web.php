<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\goalsController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\quizController;
use App\Http\Controllers\tutorialsController;
use App\Http\Controllers\UploadController;

/*
|--------------------------------------------------------------------------
| System Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/goals', function () {
    return view('goals');
})->middleware(['auth', 'verified'])->name('goals');

Route::post('/submitGoals', [goalsController::class, 'createGoals'])->middleware(['auth', 'verified'])->name('submitGoals');

Route::get('/dashboard', function () {
    $usersCount = DB::table('users')->count();
    return view('dashboard', ['usersCount'=>$usersCount]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/tutorials', [tutorialsController::class, 'index'])->middleware(['auth', 'verified'])->name('tutorials');
Route::post('/doTutorial', [tutorialsController::class, 'doTutorial'])->middleware(['auth', 'verified'])->name('doTutorial');
Route::post('/quiz', [quizController::class, 'index'])->middleware(['auth', 'verified'])->name('quiz');


Route::get('/progress', fn()=>view('progress'))->middleware(['auth', 'verified'])->name('progress');
Route::get('/projects', fn()=>view('projects'))->middleware(['auth', 'verified'])->name('projects');
Route::get('/assesments', fn()=>view('assesments'))->middleware(['auth', 'verified'])->name('assesments');
Route::get('/livesessions', fn()=>view('livesessions'))->middleware(['auth', 'verified'])->name('livesessions');

Route::get('/lecturerDashboard',[LecturerController::class, 'index'])->middleware('can:access-lecturer-content');
Route::get('/upload', fn()=>view('upload'));
Route::post('/saveUpload', [UploadController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
