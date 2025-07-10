<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateurController;

Route::get('/', function () {
    return view('welcome');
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
});

Route::post('/adminhome/add-user', [UtilisateurController::class, 'storeAdminUser'])->name('admin.adduser');
