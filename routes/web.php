<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- GRUPO 1: Usuários Logados e Ativos (Acessível por USER e ADMIN) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Geral
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil (Qualquer usuário logado pode editar o seu próprio)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::resource('tasks', TaskController::class);

    Route::get('/notifications', [TaskNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/push-subscriptions/public-key', [PushSubscriptionController::class, 'publicKey'])->name('push-subscriptions.public-key');
    Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
    Route::patch('/notifications/read-all', [TaskNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [TaskNotificationController::class, 'markAsRead'])->name('notifications.read');
});

require __DIR__.'/auth.php';
