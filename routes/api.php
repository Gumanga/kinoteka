<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\MovieController;
use App\Http\Middleware\Active;
use App\Http\Resources\MovieResource;
use App\Models\Genre;
use App\Models\Maintext;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('pages', fn () => ['data' => Maintext::all(['id', 'url', 'title', 'body'])]);
Route::get('pages/{page}', fn (Maintext $page) => ['data' => $page->only('id', 'url', 'title', 'body')]);
Route::get('genres', fn () => ['data' => Genre::orderBy('name')->get(['id', 'slug', 'name'])]);
Route::get('movies', [MovieController::class, 'index']);
Route::get('movies/{movie:slug}', fn (Movie $movie) => new MovieResource($movie->load('genres')));
Route::get('movies/{movie:slug}/reviews', fn (Movie $movie) => $movie->reviews()->whereStatus('approved')->with('user:id,name')->latest()->paginate(12));
Route::middleware(['auth:sanctum', Active::class])->group(function () {
    require __DIR__.'/community.php';
    Route::get('profile', fn (Request $request) => ['data' => $request->user()]);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('favorites', fn (Request $request) => MovieResource::collection($request->user()->favorites()->with('genres')->paginate(12)));
    Route::middleware(Active::class.':admin')->group(function () {
        Route::post('pages', [PageController::class, 'store']);
        Route::put('pages/{page}', [PageController::class, 'update']);
        Route::delete('pages/{page}', [PageController::class, 'destroy']);
        $save = [FilmController::class, 'save'];
        Route::post('movies', $save);
        Route::put('movies/{movie:slug}', $save);
        Route::delete('movies/{movie:slug}', [FilmController::class, 'destroy']);
    });
});
