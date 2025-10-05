<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Petugas Routes
Route::middleware(['petugas'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('petugas.dashboard');

    Route::resource('/customers', CustomerController::class);
    Route::resource('/items', ItemController::class);
    Route::resource('/sales', SalesController::class);
});

// Manager Routes
Route::middleware(['manager'])->prefix('manager')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('manager.dashboard');
    Route::resource('/users', UserController::class);

    Route::get('transactions/report', [TransactionController::class, 'report'])->name('transactions.report');
    Route::get('transactions/report/pdf', [TransactionController::class, 'reportPdf'])->name('transactions.report.pdf');
    Route::resource('transactions', TransactionController::class);

    // Route::post('transactions/add-to-cart', [TransactionController::class, 'addToCart'])->name('transactions.addToCart');
    // Route::delete('transactions/remove-from-cart/{id}', [TransactionController::class, 'removeFromCart'])->name('transactions.removeFromCart');
});

// Route::middleware(['auth', 'manager'])->group(function () {
//     Route::get('/users', [UserController::class, 'index'])->name('users.index');
//     Route::post('/users', [UserController::class, 'store'])->name('users.store');
//     Route::get('/users/{level}/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
//     Route::put('/users/{level}/{id}', [UserController::class, 'update'])->name('users.update');
//     Route::delete('/users/{level}/{id}', [UserController::class, 'destroy'])->name('users.destroy');
// });
