<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Define all CRUD routes in one line
Route::resource('posts', PostController::class);

// Optional: Set the root route to posts index
Route::get('/', [PostController::class, 'index'])->name('posts.index');


