<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\PostTagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('authors', AuthorController::class);
    Route::apiResource('tags', TagController::class);
    Route::apiResource('posts', PostController::class);

    // Post-Tag relationships
    Route::post('/posts/{post}/tags/attach', [PostTagController::class, 'attach']);
    Route::post('/posts/{post}/tags/detach', [PostTagController::class, 'detach']);
    Route::post('/posts/{post}/tags/sync', [PostTagController::class, 'sync']);
});
