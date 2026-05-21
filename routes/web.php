<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Agent\PropertyController as AgentPropertyController;
use App\Http\Controllers\Customer\PropertyController as CustomerPropertyController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyTransactionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

// THE NEW IMPORT: We bring the middleware directly into the routes
use App\Http\Middleware\CheckRole;

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); });

// ==========================================
// THE TRAFFIC CONTROLLER - Updated for customer role
// ==========================================
Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect()->route('login');

    $role = strtolower(trim(auth()->user()->role));

    if (in_array($role, ['admin', 'agent', 'client', 'customer'])) {
        return redirect()->route($role . '.dashboard');
    }
    return redirect('/'); // Fallback
})->middleware(['auth'])->name('dashboard');

// ==========================================
// 1. ADMIN ROUTES
// ==========================================
Route::middleware(['auth', CheckRole::class.':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/properties', [AdminPropertyController::class, 'index'])->name('properties.index');
    Route::get('/assigned-agents', [AdminPropertyController::class, 'assignedAgents'])->name('properties.assigned-agents');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/transactions', [UserController::class, 'viewAgentTransactions'])->name('users.transactions');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::patch('/users/{user}/promote-agent', [UserController::class, 'promoteToAgent'])->name('users.promote-agent');
    Route::patch('/users/{user}/promote-customer', [UserController::class, 'promoteToCustomer'])->name('users.promote-customer');
    Route::patch('/properties/{property}/assign', [AdminPropertyController::class, 'assignAgent'])->name('properties.assign');
    Route::delete('/properties/{property}/unassign', [AdminPropertyController::class, 'unassignAgent'])->name('properties.unassign');
});

// ==========================================
// 2. AGENT ROUTES
// ==========================================
Route::middleware(['auth', CheckRole::class.':agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [AgentPropertyController::class, 'dashboard'])->name('dashboard');
    Route::get('/transactions/history', [AgentPropertyController::class, 'transactionHistory'])->name('transactions.history');
    Route::resource('properties', AgentPropertyController::class)->except(['create', 'store', 'destroy']);
});

// ==========================================
// 3. CUSTOMER ROUTES - New!
// ==========================================
Route::middleware(['auth', CheckRole::class.':customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerPropertyController::class, 'dashboard'])->name('dashboard');
    Route::resource('properties', CustomerPropertyController::class)->except(['create', 'store']);
    Route::post('/properties/{property}/reserve', [CustomerPropertyController::class, 'reserve'])->name('properties.reserve');
    Route::patch('/reservations/{transaction}/schedule', [PropertyTransactionController::class, 'updateRequestSchedule'])->name('reservations.schedule');
    Route::patch('/reservations/{transaction}/cancel', [PropertyTransactionController::class, 'cancelRequest'])->name('reservations.cancel');
});


// ==========================================
// 4. CLIENT ROUTES (passive users)
// ==========================================
Route::middleware(['auth', CheckRole::class.':client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', function () { return view('client.dashboard'); })->name('dashboard');
    Route::post('/properties', [CustomerPropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [CustomerPropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [CustomerPropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [CustomerPropertyController::class, 'destroy'])->name('properties.destroy');
});

// ==========================================
// PUBLIC & SHARED ROUTES
// ==========================================
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/about', function () { return view('about'); })->name('about');

Route::middleware('auth')->group(function () {
    Route::post('/transactions/properties/{property}/start', [PropertyTransactionController::class, 'start'])->name('transactions.start');
    Route::patch('/transactions/{transaction}/accept-request', [PropertyTransactionController::class, 'acceptRequest'])->name('transactions.requests.accept');
    Route::patch('/transactions/{transaction}/decline-request', [PropertyTransactionController::class, 'declineRequest'])->name('transactions.requests.decline');
    Route::get('/transactions/{transaction}', [PropertyTransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transaction}/messages', [PropertyTransactionController::class, 'storeMessage'])->name('transactions.messages.store');
    Route::patch('/transactions/{transaction}', [PropertyTransactionController::class, 'update'])->name('transactions.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
