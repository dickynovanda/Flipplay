<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

Route::apiResource('books', BookController::class);
Route::apiResource('members', MemberController::class)->only(['index', 'show']);

Route::middleware('auth:api')->group(function () {
    Route::post('members/{member}/borrow-book', [MemberController::class, 'borrowBook']);
    Route::patch('members/{member}/return-book/{book}', [MemberController::class, 'returnBook']);
    Route::middleware('role:creator')->group(function () {
        Route::apiResource('media', MediaController::class)
            ->except(['index', 'show'])
            ->parameters(['media' => 'media']);
    });

    Route::get('my-ratings', [RatingController::class, 'index']);
    Route::post('media/{media}/ratings', [RatingController::class, 'store']);
    Route::patch('ratings/{rating}', [RatingController::class, 'update']);
    Route::delete('ratings/{rating}', [RatingController::class, 'destroy']);

    Route::get('users/{user}', [CollectionController::class, 'show']);
    Route::post('users/{user}/collection/{media}', [CollectionController::class, 'store']);
    Route::delete('users/{user}/collection/{media}', [CollectionController::class, 'destroy']);
});
