<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TipController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\NoteController;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

Route::get('/tips', [TipController::class, 'index'])->name('tips.index');

Route::get('/passwords', [PasswordController::class, 'index'])->name('passwords.index');

Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::patch('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

Route::get('/reservations', [App\Http\Controllers\ReservationController::class, 'index'])->name('reservations.index');
Route::post('/reservations', [App\Http\Controllers\ReservationController::class, 'store'])->name('reservations.store');
Route::patch('/reservations/{reservation}', [App\Http\Controllers\ReservationController::class, 'update'])->name('reservations.update');
Route::delete('/reservations/{reservation}', [App\Http\Controllers\ReservationController::class, 'destroy'])->name('reservations.destroy');

Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
Route::patch('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
Route::post('/notes/{note}/toggle-pin', [NoteController::class, 'togglePin'])->name('notes.togglePin');

Route::get('/events', [App\Http\Controllers\EventController::class, 'index'])->name('events.index');
Route::post('/events', [App\Http\Controllers\EventController::class, 'store'])->name('events.store');
Route::patch('/events/{event}', [App\Http\Controllers\EventController::class, 'update'])->name('events.update');
Route::delete('/events/{event}', [App\Http\Controllers\EventController::class, 'destroy'])->name('events.destroy');

Route::get('/recipes', [App\Http\Controllers\RecipeController::class, 'index'])->name('recipes.index');
Route::post('/recipes', [App\Http\Controllers\RecipeController::class, 'store'])->name('recipes.store');
Route::patch('/recipes/{recipe}', [App\Http\Controllers\RecipeController::class, 'update'])->name('recipes.update');
Route::delete('/recipes/{recipe}', [App\Http\Controllers\RecipeController::class, 'destroy'])->name('recipes.destroy');
Route::post('/recipes/{recipe}/toggle-public', [App\Http\Controllers\RecipeController::class, 'togglePublic'])->name('recipes.togglePublic');

Route::get('/stopwatch', [App\Http\Controllers\StopwatchController::class, 'index'])->name('stopwatch.index');
