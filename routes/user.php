<?php

use App\Http\Controllers\User\BlogController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'user', 'middleware' => ['auth']], function () {
    Route::group(
        ['prefix' => 'blog'],
        function () {
            Route::get('/', [BlogController::class, 'index'])->name('user.blog.index');
            Route::get('datatable', [BlogController::class, 'datatable'])->name('user.blog.datatable');

            Route::get('create', [BlogController::class, 'create'])
                ->name('user.blog.create');
            Route::post('/', [BlogController::class, 'store'])
                ->name('user.blog.store');
            Route::get('{post}/edit', [BlogController::class, 'edit'])->name('user.blog.edit');
            Route::put('{post}', [BlogController::class, 'update'])->name('user.blog.update');

            Route::delete('/{id}', [BlogController::class, 'destroy'])->name('user.blog.destroy');
        }
    );

});
