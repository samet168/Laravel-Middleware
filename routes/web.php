<?php

use App\Http\Controllers\admin\AdminAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardCotroller;
use Illuminate\Support\Facades\Auth;



Route::prefix('/user')->group(function () {

    Route::middleware('guest:user')->group(function () {
        Route::get('/', [AuthController::class, 'login'])->name('auth.login.show');
        Route::post('/login', [AuthController::class, 'loginProcess'])->name('auth.login.process');
        Route::get('/login', [AuthController::class, 'login'])->name('auth.login'); 
        Route::get('/register', [AuthController::class, 'register'])->name('auth.register.show');
        Route::post('/register', [AuthController::class, 'registerProcess'])->name('auth.register.process');
       
    });//guest អនុញ្ញាតអោយប្រើ ទោះមិនមានបានឆ្លងកាត់ content refresh ក៏ប្រើបាន

    Route::middleware('auth:user')->group(function () {
         Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/teacher', [DashboardCotroller::class, 'teacherDashboard'])->name('teacher.dashboard');
        Route::get('/student', [DashboardCotroller::class, 'studentDashboard'])->name('student.dashboard');
        Route::get('/dashboard', [DashboardCotroller::class, 'dashboard'])->name('dashboard');

    });  // auth ដល់តែឆ្លងកាត់ login  
});

// Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::prefix('/admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        
        Route::get('/', [AdminAuthController::class, 'login'])->name('auth.login.show');
        Route::POst('/login', [AdminAuthController::class, 'loginProcess'])->name('auth.login.process');
    });//guest អនុញ្ញាតអោយប្រើ ទោះមិនមានបានឆ្លងកាត់ content refresh ក៏ប្រើបាន

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardCotroller::class, 'dashboard'])->name('dashboard');
        Route::get('/logout', [AdminAuthController::class, 'logout'])->name('auth.logout');

    });  // auth ដល់តែឆ្លងកាត់ login
});
