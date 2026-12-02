<?php

use App\Http\Controllers\TicketController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('tickets', TicketController::class)
    ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
Route::get('/topics/{topic}', [TopicController::class, 'show'])->name('topics.show');
