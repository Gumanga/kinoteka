<?php

use App\Http\Controllers\CommunityController;
use Illuminate\Support\Facades\Route;

Route::controller(CommunityController::class)->group(function () {
    Route::match(['put', 'delete'], 'movies/{movie:slug}/rating', 'rating');
    Route::match(['post', 'delete'], 'movies/{movie:slug}/favorite', 'favorite');
    Route::post('movies/{movie:slug}/reviews', 'store');
    Route::match(['put', 'delete'], 'reviews/{review}', 'edit');
});
