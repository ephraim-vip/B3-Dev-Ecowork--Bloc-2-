<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;




// Uniquement en environnement local ou de test
if (app()->environment(['local', 'testing'])) {
    Route::get('/__cypress__/csrf_token', function () {
        return response()->json(['token' => csrf_token()]);
    })->name('cypress.csrf_token');
}

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Expenses
    Route::resource('expenses', ExpenseController::class)->except(['show']);

    // Export
    Route::get('/export/csv', [ExportController::class, 'exportCsv'])->name('export.csv');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
