<?php

use App\Http\Controllers\CreditTransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OverdueController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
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

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Protected Routes - Require Authentication
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer Management - Full CRUD
    Route::resource('customers', CustomerController::class);

    // Product Management - Full CRUD
    Route::resource('products', ProductController::class);

    // Credit Transaction Management
    Route::resource('transactions', CreditTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::post('transactions/{transaction}/cancel', [CreditTransactionController::class, 'cancel'])
        ->name('transactions.cancel');

    // Payment Management
    Route::get('transactions/{transaction}/payments', [PaymentController::class, 'index'])
        ->name('payments.index');
    Route::get('transactions/{transaction}/payments/create', [PaymentController::class, 'create'])
        ->name('payments.create');
    Route::post('payments', [PaymentController::class, 'store'])
        ->name('payments.store');

    // Overdue Management
    Route::get('overdues', [OverdueController::class, 'index'])
        ->name('overdues.index');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('payments', [ReportController::class, 'payments'])->name('payments');
        Route::get('export', [ReportController::class, 'export'])->name('export');
    });
});

// Authentication Routes
require __DIR__.'/auth.php';
