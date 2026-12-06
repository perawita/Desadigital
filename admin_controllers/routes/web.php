<?php

use App\Http\Controllers\Api\InstansiTenantController;
use App\Http\Controllers\Api\PublicRegistrationController;
use App\Http\Controllers\Api\UserRegistrationController;
use App\Http\Controllers\Web\AdminWebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Repositori ini didedikasikan untuk Portal Super Admin & Backend API.
| Form login ditiadakan di Laravel; akses halaman Admin hanya menerima JWT valid dari /api/v1/login.
*/
Route::redirect('/', '/admin')->name('landing');
Route::view('/logout', 'auth.logout')->name('logout.page');
Route::post('/register-village', [PublicRegistrationController::class, 'store'])->name('register-village');
Route::post('/register-user', [UserRegistrationController::class, 'register'])->name('register-user');
Route::post('/register', [UserRegistrationController::class, 'register'])->name('register');
Route::post('/tambah-instansi', [InstansiTenantController::class, 'store'])->name('tambah-instansi');
Route::post('/instansi', [InstansiTenantController::class, 'store'])->name('instansi');
Route::put('/users/{id}/password', [\App\Http\Controllers\Api\UserPasswordController::class, 'update'])->name('users.password');
Route::put('/user/password', [\App\Http\Controllers\Api\UserPasswordController::class, 'update'])->name('user.password');
Route::put('/users/password', [\App\Http\Controllers\Api\UserPasswordController::class, 'update']);
Route::put('/tambah-password', [\App\Http\Controllers\Api\UserPasswordController::class, 'update']);

// Super Admin Web Portal (Wajib memiliki kredensial dari /api/v1/login)
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminWebController::class, 'index'])->name('dashboard');
    Route::get('/{tab}', [AdminWebController::class, 'index'])->name('tab');
});
