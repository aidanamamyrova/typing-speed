<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Result;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('home'))->name('home');


Route::get('/faq', fn() => view('faq'))->name('faq');

/*
|--------------------------------------------------------------------------
| Training
|--------------------------------------------------------------------------
*/


Route::get('/training', function () {
    $results = [];
    if (Auth::check()) {
        $results = Result::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();
    }
    return view('training.dashboard', compact('results'));
})->name('training');
Route::get('/training/practice', fn() => view('training.practice'))->name('training.practice');
Route::get('/training/games', fn() => view('training.games'))->name('training.games');




/*
|--------------------------------------------------------------------------
| Auth (обычный логин/логаут)
|--------------------------------------------------------------------------
| ВАЖНО: POST login называем тоже 'login', чтобы route('login') работал
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']); // без name, будет 'login' по GET, а POST просто работает по /login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Route::get('/register', fn() => view('auth.register'))->name('register');

/*
|--------------------------------------------------------------------------
| Google OAuth
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// страница регистрации (GET)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// обработка регистрации (POST) ✅
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/profile/password', [ProfileController::class, 'passwordForm'])->name('profile.password');
    Route::post('/profile/password', [ProfileController::class, 'passwordUpdate'])->name('profile.password.update');
 Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout'); // если уже есть — не дублируй
});

Route::middleware('auth')->group(function () {
    Route::post('/results', [ResultController::class, 'store'])->name('results.store');
});

Route::get('/results/my', function () {
    abort_unless(Auth::check(), 401);

    return Result::where('user_id', Auth::id())
        ->orderByDesc('created_at')
        ->limit(200)
        ->get();
})->name('results.my');

Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

Route::get('/feedback', [FeedbackController::class, 'page'])->name('feedback.page');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

