<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EventController;

// This makes the homepage immediately redirect to our events board
Route::get('/', function () {
    return redirect('/events');
});

// This sets up all the standard routes for viewing and creating events
Route::resource('events', App\Http\Controllers\EventController::class)->middleware('auth');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
