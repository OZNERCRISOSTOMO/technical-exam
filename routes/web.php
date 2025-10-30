<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TechnicalExamController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/shortest-word', [TechnicalExamController::class, 'shortestWord'])->name('shortest-word');
Route::post('/count-islands', [TechnicalExamController::class, 'countIslands'])->name('count-islands');
