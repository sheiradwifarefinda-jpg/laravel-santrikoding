<?php

use Illuminate\Support\Facades\Route;

// Route otomatis untuk CRUD Posts
Route::resource('/posts', \App\Http\Controllers\PostController::class);