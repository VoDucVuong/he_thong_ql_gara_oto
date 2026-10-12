<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use Illuminate\Support\Facades\Route;

// Trang chủ chung
Route::get('/', function () {
    $services = \App\Models\Service::where('status', 'active')->take(6)->get();
    return view('home', compact('services'));
})->name('home');

// Nhóm xác thực khách / chưa đăng nhập
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Nhóm dùng chung cho người dùng đã đăng nhập
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.update');
});

// Khu vực Quản trị viên (Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Quản lý tài khoản nhân viên (staff)
    Route::get('/staffs', [AdminStaffController::class, 'index'])->name('staffs.index');
    Route::get('/staffs/create', [AdminStaffController::class, 'create'])->name('staffs.create');
    Route::post('/staffs', [AdminStaffController::class, 'store'])->name('staffs.store');
    Route::get('/staffs/{staff}/edit', [AdminStaffController::class, 'edit'])->name('staffs.edit');
    Route::put('/staffs/{staff}', [AdminStaffController::class, 'update'])->name('staffs.update');
    Route::patch('/staffs/{staff}/toggle-status', [AdminStaffController::class, 'toggleStatus'])->name('staffs.toggle');
});

// Khu vực Nhân viên (Staff)
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
});

// Khu vực Khách hàng (Customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
});
