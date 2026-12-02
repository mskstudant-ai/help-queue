<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('tickets', TicketController::class)
    ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
