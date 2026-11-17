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

    // Quản lý khách hàng
    Route::get('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [\App\Http\Controllers\Admin\CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [\App\Http\Controllers\Admin\CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::post('/customers/{id}/restore', [\App\Http\Controllers\Admin\CustomerController::class, 'restore'])->name('customers.restore');

    // Quản lý xe
    Route::get('/vehicles', [\App\Http\Controllers\Admin\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [\App\Http\Controllers\Admin\VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [\App\Http\Controllers\Admin\VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [\App\Http\Controllers\Admin\VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/vehicles/{vehicle}/edit', [\App\Http\Controllers\Admin\VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [\App\Http\Controllers\Admin\VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [\App\Http\Controllers\Admin\VehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/{id}/restore', [\App\Http\Controllers\Admin\VehicleController::class, 'restore'])->name('vehicles.restore');
    Route::get('/vehicles/{vehicle}/transfer-owner', [\App\Http\Controllers\Admin\VehicleController::class, 'transferOwnerForm'])->name('vehicles.transfer-owner.form');
    Route::post('/vehicles/{vehicle}/transfer-owner', [\App\Http\Controllers\Admin\VehicleController::class, 'transferOwner'])->name('vehicles.transfer-owner');

    // Quản lý phiếu sửa chữa (repair orders)
    Route::get('/repair-orders', [\App\Http\Controllers\Admin\RepairOrderController::class, 'index'])->name('repair-orders.index');
    Route::get('/repair-orders/create', [\App\Http\Controllers\Admin\RepairOrderController::class, 'create'])->name('repair-orders.create');
    Route::post('/repair-orders', [\App\Http\Controllers\Admin\RepairOrderController::class, 'store'])->name('repair-orders.store');
    Route::get('/repair-orders/{repair_order}', [\App\Http\Controllers\Admin\RepairOrderController::class, 'show'])->name('repair-orders.show');
    Route::put('/repair-orders/{repair_order}', [\App\Http\Controllers\Admin\RepairOrderController::class, 'update'])->name('repair-orders.update');
    Route::post('/repair-orders/{repair_order}/status', [\App\Http\Controllers\Admin\RepairOrderController::class, 'changeStatus'])->name('repair-orders.status');
    Route::post('/repair-orders/{repair_order}/cancel', [\App\Http\Controllers\Admin\RepairOrderController::class, 'cancel'])->name('repair-orders.cancel');
    Route::post('/repair-orders/{repair_order}/assign', [\App\Http\Controllers\Admin\RepairOrderController::class, 'assign'])->name('repair-orders.assign');
});

// Khu vực Nhân viên (Staff)
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Khách hàng
    Route::get('/customers', [\App\Http\Controllers\Staff\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [\App\Http\Controllers\Staff\CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [\App\Http\Controllers\Staff\CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Staff\CustomerController::class, 'show'])->name('customers.show');

    // Xe
    Route::get('/vehicles', [\App\Http\Controllers\Staff\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [\App\Http\Controllers\Staff\VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [\App\Http\Controllers\Staff\VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [\App\Http\Controllers\Staff\VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/vehicles/{vehicle}/transfer-owner', [\App\Http\Controllers\Staff\VehicleController::class, 'transferOwnerForm'])->name('vehicles.transfer-owner.form');
    Route::post('/vehicles/{vehicle}/transfer-owner', [\App\Http\Controllers\Staff\VehicleController::class, 'transferOwner'])->name('vehicles.transfer-owner');

    // Phiếu sửa chữa & Hàng chờ tiếp nhận
    Route::get('/queue', [\App\Http\Controllers\Staff\RepairOrderController::class, 'queue'])->name('queue.index');
    Route::get('/intake', [\App\Http\Controllers\Staff\RepairOrderController::class, 'createIntake'])->name('intake.create');
    Route::post('/intake', [\App\Http\Controllers\Staff\RepairOrderController::class, 'storeIntake'])->name('intake.store');
    Route::get('/queue/{repair_order}/intake', [\App\Http\Controllers\Staff\RepairOrderController::class, 'editIntake'])->name('queue.intake');
    Route::put('/queue/{repair_order}/intake', [\App\Http\Controllers\Staff\RepairOrderController::class, 'updateIntake'])->name('queue.intake.save');
    Route::get('/my-orders', [\App\Http\Controllers\Staff\RepairOrderController::class, 'myOrders'])->name('my-orders.index');
    Route::get('/repair-orders', [\App\Http\Controllers\Staff\RepairOrderController::class, 'index'])->name('repair-orders.index');
    Route::get('/repair-orders/{repair_order}', [\App\Http\Controllers\Staff\RepairOrderController::class, 'show'])->name('repair-orders.show');
    Route::put('/repair-orders/{repair_order}', [\App\Http\Controllers\Staff\RepairOrderController::class, 'update'])->name('repair-orders.update');
    Route::post('/repair-orders/{repair_order}/status', [\App\Http\Controllers\Staff\RepairOrderController::class, 'changeStatus'])->name('repair-orders.status');
    Route::post('/repair-orders/{repair_order}/cancel', [\App\Http\Controllers\Staff\RepairOrderController::class, 'cancel'])->name('repair-orders.cancel');
    Route::post('/repair-orders/{repair_order}/claim', [\App\Http\Controllers\Staff\RepairOrderController::class, 'claim'])->name('repair-orders.claim');
});

// Khu vực Khách hàng (Customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    // Xe của khách hàng
    Route::get('/vehicles', [\App\Http\Controllers\Customer\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [\App\Http\Controllers\Customer\VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [\App\Http\Controllers\Customer\VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [\App\Http\Controllers\Customer\VehicleController::class, 'show'])->name('vehicles.show');

    // Phiếu sửa chữa & Gửi yêu cầu
    Route::get('/repair-orders', [\App\Http\Controllers\Customer\RepairOrderController::class, 'index'])->name('repair-orders.index');
    Route::get('/repair-orders/create', [\App\Http\Controllers\Customer\RepairOrderController::class, 'create'])->name('repair-orders.create');
    Route::post('/repair-orders', [\App\Http\Controllers\Customer\RepairOrderController::class, 'store'])->name('repair-orders.store');
    Route::get('/repair-orders/{repair_order}', [\App\Http\Controllers\Customer\RepairOrderController::class, 'show'])->name('repair-orders.show');
});
