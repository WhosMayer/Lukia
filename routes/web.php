<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth', ['register' => false])->name('login');
    Route::view('/registro', 'auth', ['register' => true])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/recuperar', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/recuperar', [PasswordResetController::class, 'email'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/restablecer/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/restablecer', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
    Route::get('/panel', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/movimientos', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/movimientos/exportar', [TransactionController::class, 'export'])->name('transactions.export');
    Route::get('/presupuestos', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/presupuestos', [BudgetController::class, 'store'])->name('budgets.store');
    Route::delete('/presupuestos/{id}', [BudgetController::class, 'destroy'])->name('budgets.destroy');
    Route::get('/metas', [GoalController::class, 'index'])->name('goals.index');
    Route::post('/metas', [GoalController::class, 'store'])->name('goals.store');
    Route::patch('/metas/{id}', [GoalController::class, 'update'])->name('goals.update');
    Route::patch('/metas/{id}/aportes', [GoalController::class, 'contribute'])->name('goals.contribute');
    Route::delete('/metas/{id}', [GoalController::class, 'destroy'])->name('goals.destroy');
    Route::get('/recordatorios', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('/recordatorios', [ReminderController::class, 'store'])->name('reminders.store');
    Route::patch('/recordatorios/{id}', [ReminderController::class, 'update'])->name('reminders.update');
    Route::delete('/recordatorios/{id}', [ReminderController::class, 'destroy'])->name('reminders.destroy');
    Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categorias', [CategoryController::class, 'store'])->name('categories.store');
    Route::patch('/categorias/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorias/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/movimientos/nuevo', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/movimientos', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/movimientos/{id}/editar', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/movimientos/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/movimientos/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::get('/reportes', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/perfil/contrasena', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/asistente', [AssistantController::class, 'index'])->name('assistant.index');
    Route::post('/asistente', [AssistantController::class, 'chat'])->middleware('throttle:10,1')->name('assistant.chat');
    Route::post('/asistente/limpiar', [AssistantController::class, 'clear'])->name('assistant.clear');
});
