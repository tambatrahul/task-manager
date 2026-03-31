<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('tasks.index'));

Route::prefix('tasks')->name('tasks.')->controller(TaskController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('{task}/edit', 'edit')->name('edit');
        Route::put('{task}', 'update')->name('update');
        Route::delete('{task}', 'destroy')->name('destroy');
        Route::post('reorder', 'reorder')->name('reorder');
    });

Route::prefix('projects')->name('projects.')->controller(ProjectController::class)
    ->group(function (): void {
        Route::post('/', 'store')->name('store');
    });