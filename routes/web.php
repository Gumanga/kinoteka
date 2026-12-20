<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaintextController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;
use App\Models\Movie;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/page/{url}', [MaintextController::class, 'show'])->name('pages.show');

require __DIR__.'/auth.php';
Route::middleware('auth')->group(function () {
    require __DIR__.'/community.php';
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
Route::get('/join/{movie:slug}', fn (Movie $movie) => redirect()->guest(route('login'))->with('url.intended', route('movies.show', $movie->slug)));
Route::view('/client', 'client');
Route::post('/feedback', function (FeedbackRequest $request) {
    Feedback::create($request->validated());

    return back()->with('notice', 'Спасибо! Сообщение получено.');
})->middleware('throttle:5,1');
