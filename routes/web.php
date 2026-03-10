<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\AdminTicketController;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [App\Http\Controllers\UtilisateurController::class, 'login']);

Route::get('/homeadmin', function () {
    return view('homeadmin');
});

Route::get('/adminhome', [UtilisateurController::class, 'adminHome'])->name('admin.home');

Route::get('/userhome', function () {
    return view('userhome');
})->name('user.home');

// Routes pour les tickets utilisateur
Route::get('/contact-admin', [App\Http\Controllers\TicketController::class, 'showContactForm'])->name('contact.admin');
Route::post('/ticket/store', [App\Http\Controllers\TicketController::class, 'store'])->name('ticket.store');

// Routes pour les notifications
Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unreadCount');

// Routes pour les tickets admin
Route::get('/admin/tickets', [App\Http\Controllers\AdminTicketController::class, 'index'])->name('admin.tickets.index');
Route::get('/admin/tickets/{id}', [App\Http\Controllers\AdminTicketController::class, 'show'])->name('admin.tickets.show');
Route::get('/admin/tickets/{id}/detail', [AdminTicketController::class, 'getDetail']);
Route::put('/admin/tickets/{id}/status', [App\Http\Controllers\AdminTicketController::class, 'updateStatus'])->name('admin.tickets.updateStatus');
Route::post('/admin/tickets/seen', function () {
    session(['tickets_seen' => true]);
    return response()->json(['success' => true]);
});

Route::post('/adminhome/add-user', [UtilisateurController::class, 'storeAdminUser'])->name('admin.adduser');

Route::delete('/adminhome/user/{id}', [UtilisateurController::class, 'destroy'])->name('admin.user.delete');

Route::get('/adminhome/user/{id}/edit', [UtilisateurController::class, 'edit'])->name('admin.user.edit');
Route::put('/adminhome/user/{id}', [UtilisateurController::class, 'update'])->name('admin.user.update');

Route::get('/adminhome/commande', [CommandeController::class, 'create'])->name('commande.create');
Route::post('/commande/store', [CommandeController::class, 'store'])->name('commande.store');

Route::post('/maintenance/store', [MaintenanceController::class, 'store'])->name('maintenance.store');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::post('/affectation/store', [AffectationController::class, 'store'])->name('affectation.store');

Route::get('/adminhome/affectation', [AffectationController::class, 'showAffectationForm'])->name('admin.affectation');


