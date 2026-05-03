<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);

Route::get('/post/detail', [PostController::class, 'detail']);

Route::get('/old-url', [PostController::class, 'OldUrl']);

Route::get('/new-something-url', [PostController::class, 'NewUrl'])->name('new.url');