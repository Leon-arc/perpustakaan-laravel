<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Welcome/Landing Page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('welcome');

// Login route (GET) - show login page
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

// Register route (GET) - show register page
Route::get('/register', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.register');
})->name('register');

// Authentication Routes (POST only untuk login, dan register routes)
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.submit');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - All authenticated users can view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Books - All authenticated users can view
    Route::resource('books', BookController::class);

    // Admin Only Routes
    Route::middleware(['role:Admin'])->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        
        // Category Management
        Route::resource('categories', CategoryController::class);
    });

    // Admin & Pustakawan Routes
    Route::middleware(['role:Admin,Penjaga Perpustakaan'])->group(function () {
        // Borrowing Management
        Route::resource('borrowings', BorrowingController::class);
        Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
        
        // Reports
        Route::get('reports/borrowings', [BorrowingController::class, 'report'])->name('borrowings.report');
    });
});
