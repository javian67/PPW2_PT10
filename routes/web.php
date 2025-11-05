<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->middleware('auth')->name('user.dashboard');

Route::get('/hello', function () {
    return "Halo, ini halaman percobaan route!";
});

use App\Http\Controllers\JobController;

Route::get('/jobs', [JobController::class, 'index']);

Route::get('/admin', function () {
    return "Halaman Admin";
})->middleware(['auth', 'isAdmin']);

Route::get('/profile', function () {
    return "Ini adalah Halaman Profil Anda.";
})->middleware(['auth']);


// Route /admin/jobs hanya bisa diakses oleh user dengan role 'admin'
Route::get('/admin/jobs', function () {
    return "Halaman Pengelolaan Lowongan Kerja Khusus Admin.";
})->middleware(['auth', 'isAdmin']);


Route::resource('jobs',
JobController::class)->middleware(['auth', 'isAdmin']);