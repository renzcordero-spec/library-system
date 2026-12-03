<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookApiController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.attempt');

    // Forgot Password
    Route::get('/forgot-password', [
        AccountController::class, 'showForgotPassword'
    ])->name('password.request');

    Route::post('/forgot-password', [
        AccountController::class, 'sendResetLink'
    ])->middleware('throttle:5,1')
      ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [
        AccountController::class, 'showResetPassword'
    ])->name('password.reset');

    Route::post('/reset-password', [
        AccountController::class, 'resetPassword'
    ])->middleware('throttle:5,1')
      ->name('password.update');

});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Administrator Only Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->middleware('admin')
        ->group(function () {

            // Categories
            Route::resource('categories', CategoryController::class)
                ->except(['show']);

            // Register Librarian
            Route::get('/register', [
                AccountController::class, 'showRegister'
            ])->name('register');

            Route::post('/register', [
                AccountController::class, 'register'
            ])->name('register.store');

            // Manage Users
            Route::get('/accounts', [
                AccountController::class, 'index'
            ])->name('accounts.index');

            // Edit Librarian
            Route::get('/accounts/{user}/edit', [
                AccountController::class, 'edit'
            ])->name('accounts.edit');

            // Update Librarian
            Route::put('/accounts/{user}', [
                AccountController::class, 'update'
            ])->name('accounts.update');

            // Delete Librarian
            Route::delete('/accounts/{user}', [
                AccountController::class, 'destroy'
            ])->name('accounts.destroy');

            // Library Reports and Analytics
            Route::get('/reports', [
                ReportController::class, 'index'
            ])->name('reports.index');

        });

    /*
    |--------------------------------------------------------------------------
    | Open Library API Integration
    |--------------------------------------------------------------------------
    */

    Route::get('/books/isbn-lookup', [
        BookApiController::class, 'lookup'
    ])->middleware('throttle:20,1')
      ->name('books.lookup');

    /*
    |--------------------------------------------------------------------------
    | Administrator and Librarian Routes
    |--------------------------------------------------------------------------
    */

    // Books
    Route::resource('books', BookController::class)
        ->except(['show']);

    // Members
    Route::resource('borrowers', BorrowerController::class)
        ->except(['show']);

    // Borrowings
    Route::resource('borrowings', BorrowingController::class);

    // Return Book
    Route::patch(
        '/borrowings/{borrowing}/return',
        [BorrowingController::class, 'returnBook']
    )->name('borrowings.return');

    /*
    |--------------------------------------------------------------------------
    | My Profile and Account Security
    |--------------------------------------------------------------------------
    */

    // View Profile
    Route::get('/profile', [
        ProfileController::class, 'index'
    ])->name('profile.index');

    // Update Personal Information
    Route::put('/profile', [
        ProfileController::class, 'update'
    ])->middleware('throttle:5,1')
      ->name('profile.update');

    // Change Password
    Route::put('/profile/password', [
        ProfileController::class, 'changePassword'
    ])->middleware('throttle:5,1')
      ->name('profile.password');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        AuthController::class, 'logout'
    ])->name('logout');

});
