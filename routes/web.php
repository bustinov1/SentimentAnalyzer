
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SentimentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StatisticsController;


Route::get('/', function () {
    return view('analyzer');
});

Route::post('/analyze', [SentimentController::class, 'analyze'])
    ->name('analyze');

Route::get('/reviews', [ReviewController::class, 'index'])
    ->name('reviews');

Route::get('/statistics', [StatisticsController::class, 'index'])
    ->name('statistics');