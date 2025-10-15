<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookBorrowController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\DashboardController;


// -----------------------------
// Authentication Routes
// -----------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // -----------------------------
    // Dashboard Routes
    // -----------------------------
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/dashboard', [DashboardController::class, 'store']);
    Route::put('/dashboard/{id}', [DashboardController::class, 'update']);
    Route::delete('/dashboard/{id}', [DashboardController::class, 'destroy']);

    // -----------------------------
    // Books Routes
    // -----------------------------
    Route::get('/books', [BooksController::class, 'index']);
    Route::post('/books', [BooksController::class, 'store']);
    Route::put('/books/{id}', [BooksController::class, 'update']);
    Route::delete('/books/{id}', [BooksController::class, 'destroy']);

    // -----------------------------
    // BookBorrow Routes
    // -----------------------------
    // Route::get('/bookborrow', [BookBorrowController::class, 'index']);
    // Route::post('/bookborrow', [BookBorrowController::class, 'store']);
    // Route::put('/bookborrow/{id}', [BookBorrowController::class, 'update']);
    // Route::delete('/bookborrow/{id}', [BookBorrowController::class, 'destroy']);
});

// -----------------------------
// Public Routes
// -----------------------------
Route::get('/about', function () {
    return response()->json([
        'message' => 'This is the About Page',
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    // Other protected routes...

    // Get all registered users
    Route::get('/users', [AuthController::class, 'allUsers']);
});

// get all users
Route::get('/users', [AuthController::class, 'allUsers']); // no middleware

// Update user data
Route::middleware('auth:sanctum')->put('/users/{id}', [AuthController::class, 'update']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::put('/users/{id}', [AuthController::class, 'update']);
// });

// Delete users
Route::middleware('auth:sanctum')->delete('/users/{id}', [AuthController::class, 'delete']);




