<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostsController;

Route::get('/posts', [PostsController::class, 'getAllPosts']);

Route::get('/post-details/{id}', [PostsController::class, 'getPostsById']);

Route::post('/post', [PostsController::class, 'createPost']);

Route::post('/update/{id}', [PostsController::class, 'updatePost']);

Route::delete('/delete/{id}', [PostsController::class, 'deletePost']);

