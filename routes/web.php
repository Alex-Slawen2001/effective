<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::get('tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
Route::put('tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::patch('tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
Route::prefix('forms')->group(function () {
   Route::get('form_store',[TaskController::class,'getStore'])->name('tasks.getStore');
});
