<?php

use App\Http\Controllers\TicketController;
use App\Http\Controllers\TopicController;
use App\Models\Ticket;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});
Route::resource('tickets', TicketController::class)
    ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
Route::get('/topics/{topic}', [TopicController::class, 'show'])->name('topics.show');
Route::get('/queue.json', function () {
    return Ticket::with('topic')->waiting()->get();
});
