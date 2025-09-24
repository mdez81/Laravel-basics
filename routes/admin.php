<?php

use App\Http\Controllers\Admin\BlogController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::group(['prefix' => 'blog'], function () {
        Route::get('/', [BlogController::class, 'index'])->name('admin.blog.index');
        Route::get('datatable', [BlogController::class, 'datatable'])->name('admin.blog.datatable');
        Route::get('create', [BlogController::class, 'create'])
            ->name('admin.blog.create');
        Route::post('/', [BlogController::class, 'store'])
            ->name('admin.blog.store');
        Route::get('{post}/edit', [BlogController::class, 'edit'])->name('admin.blog.edit');
        Route::put('{post}', [BlogController::class, 'update'])->name('admin.blog.update');
        Route::delete('{post}', [BlogController::class, 'destroy'])->name('admin.blog.destroy');
    });
});