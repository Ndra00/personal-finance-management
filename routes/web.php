<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\AccountController;
use Illuminate\Notifications\DatabaseNotification;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Semua masuk 1 grup ini biar rapi!)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transactions
    Route::get('/transactions/export-pdf', [TransactionController::class, 'exportPdf'])->name('transactions.export-pdf');
    Route::resource('transactions', TransactionController::class);
    
    // AJAX Categories
    Route::post('/categories/ajax-store', [TransactionController::class, 'storeAjax'])->name('categories.ajax.store');

    // Budgets
    Route::resource('budgets', App\Http\Controllers\BudgetController::class);
    //Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');
    //Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
    //Route::resource('accounts', App\Http\Controllers\AccountController::class);
    //Route::get('/budgets/{id}/edit', [App\Http\Controllers\BudgetController::class, 'edit'])->name('budgets.edit');
    //Route::put('/budgets/{id}', [App\Http\Controllers\BudgetController::class, 'update'])->name('budgets.update');


    // Accounts
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::delete('/accounts/{id}', [App\Http\Controllers\AccountController::class, 'destroy'])->name('accounts.destroy');

    // Notifications (Tandai sudah dibaca)
    Route::post('/notifications/{id}/read', function ($id) {
        $notification = DatabaseNotification::findOrFail($id);
        $notification->markAsRead();
        return back();
    })->name('notifications.read');

    // Route Sakti untuk matikan semua notif popup
    Route::post('/notif-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notif.read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

}); // <-- Penutup semua route yang butuh login

require __DIR__.'/auth.php';