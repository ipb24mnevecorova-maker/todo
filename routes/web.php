<?php

use App\Http\Controllers\DiaryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoController;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/why', function () {
    return view('why');
});
Route::get('/todos', [ToDoController::class, 'index'])->name('todo.index')->middleware('auth');
Route::get('/diary', [DiaryController::class, 'index'])->name('diary.index')->middleware('auth');
Route::get('/todos/create', [ToDoController::class, 'create'])->name('todo.create')->middleware('auth');
Route::get('/diary/create', [DiaryController::class, 'create'])->name('diary.create')->middleware('auth');
Route::post('/todos', [ToDoController::class, 'store'])->name('todo.store')->middleware('auth');
Route::post('/diary', [DiaryController::class, 'store'])->name('diary.store')->middleware('auth');
Route::get('/diary/{diary}', [DiaryController::class, 'show'])->name('diary.show')->middleware('auth');
Route::get('/todos/{todo}', [ToDoController::class, 'show'])->name('todo.show')->middleware('auth');
Route::put('/todos/{todo}', [ToDoController::class, 'update'])->name('todo.update')->middleware('auth');
Route::put('/diary/{diary}', [DiaryController::class, 'update'])->name('diary.update')->middleware('auth');
Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit'])->name('todo.edit')->middleware('auth');
Route::get('/diary/{diary}/edit', [DiaryController::class, 'edit'])->name('diary.edit')->middleware('auth');
Route::delete('/todos/{todo}', [ToDoController::class, 'destroy'])->name('todo.destroy')->middleware('auth');
Route::delete('/diary/{diary}', [DiaryController::class, 'destroy'])->name('diary.destroy')->middleware('auth');
Route::post('/login', [App\Http\Controllers\SessionController::class, 'store'])->name('login')->middleware('guest');
Route::get('/login', [App\Http\Controllers\SessionController::class, 'create'])->name('login')->middleware('guest');
Route::post('/logout', [App\Http\Controllers\SessionController::class, 'destroy'])->name('logout')->middleware('auth');
Route::get('/register', [App\Http\Controllers\RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [App\Http\Controllers\RegisterController::class, 'store'])->name('register.store')->middleware('guest');
