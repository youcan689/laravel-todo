<?php

use App\Http\Controllers\TodoController;

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('todos', TodoController::class)->except(['show', 'edit']);
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/', function () {
        return redirect()->route('todos.index');
    });
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
