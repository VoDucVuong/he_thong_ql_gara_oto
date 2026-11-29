<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PartController;
use App\Http\Controllers\Admin\RepairOrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\SymptomKnowledgeController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\AiConsultationController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Staff\CatalogController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

// Trang chủ chung
Route::get('/', function () {
    $services = Service::where('status', 'active')->take(6)->get();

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
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports.index');

    // Quản lý tài khoản nhân viên (staff)
    Route::get('/staffs', [AdminStaffController::class, 'index'])->name('staffs.index');
    Route::get('/staffs/create', [AdminStaffController::class, 'create'])->name('staffs.create');
    Route::post('/staffs', [AdminStaffController::class, 'store'])->name('staffs.store');
    Route::get('/staffs/{staff}/edit', [AdminStaffController::class, 'edit'])->name('staffs.edit');
    Route::put('/staffs/{staff}', [AdminStaffController::class, 'update'])->name('staffs.update');
    Route::patch('/staffs/{staff}/toggle-status', [AdminStaffController::class, 'toggleStatus'])->name('staffs.toggle');

    // Quản lý khách hàng
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::post('/customers/{id}/restore', [CustomerController::class, 'restore'])->name('customers.restore');

    // Quản lý xe
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/{id}/restore', [VehicleController::class, 'restore'])->name('vehicles.restore');
    Route::get('/vehicles/{vehicle}/transfer-owner', [VehicleController::class, 'transferOwnerForm'])->name('vehicles.transfer-owner.form');
    Route::post('/vehicles/{vehicle}/transfer-owner', [VehicleController::class, 'transferOwner'])->name('vehicles.transfer-owner');

    // Quản lý dịch vụ
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::post('/services/{id}/restore', [ServiceController::class, 'restore'])->name('services.restore');

    // Quản lý phụ tùng
    Route::get('/parts', [PartController::class, 'index'])->name('parts.index');
    Route::get('/parts/create', [PartController::class, 'create'])->name('parts.create');
    Route::post('/parts', [PartController::class, 'store'])->name('parts.store');
    Route::get('/parts/{part}/edit', [PartController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{part}', [PartController::class, 'update'])->name('parts.update');
    Route::delete('/parts/{part}', [PartController::class, 'destroy'])->name('parts.destroy');
    Route::post('/parts/{id}/restore', [PartController::class, 'restore'])->name('parts.restore');

    // Quản lý kho
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/import', [InventoryController::class, 'import'])->name('inventory.import');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');

    // Quản lý phiếu sửa chữa (repair orders)
    Route::get('/repair-orders', [RepairOrderController::class, 'index'])->name('repair-orders.index');
    Route::get('/repair-orders/create', [RepairOrderController::class, 'create'])->name('repair-orders.create');
    Route::post('/repair-orders', [RepairOrderController::class, 'store'])->name('repair-orders.store');
    Route::get('/repair-orders/{repair_order}', [RepairOrderController::class, 'show'])->name('repair-orders.show');
    Route::put('/repair-orders/{repair_order}', [RepairOrderController::class, 'update'])->name('repair-orders.update');
    Route::post('/repair-orders/{repair_order}/status', [RepairOrderController::class, 'changeStatus'])->name('repair-orders.status');
    Route::post('/repair-orders/{repair_order}/cancel', [RepairOrderController::class, 'cancel'])->name('repair-orders.cancel');
    Route::post('/repair-orders/{repair_order}/assign', [RepairOrderController::class, 'assign'])->name('repair-orders.assign');
    Route::post('/repair-orders/{repair_order}/services', [RepairOrderController::class, 'addService'])->name('repair-orders.services.add');
    Route::post('/repair-orders/{repair_order}/suggested-services', [RepairOrderController::class, 'addSuggestedServices'])->name('repair-orders.suggested-services.add');
    Route::delete('/repair-orders/{repair_order}/services/{order_service}', [RepairOrderController::class, 'removeService'])->name('repair-orders.services.remove');
    Route::post('/repair-orders/{repair_order}/parts', [RepairOrderController::class, 'addPart'])->name('repair-orders.parts.add');
    Route::delete('/repair-orders/{repair_order}/parts/{order_part}', [RepairOrderController::class, 'removePart'])->name('repair-orders.parts.remove');

    // Quản lý hóa đơn và thanh toán
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::post('/invoices/{invoice}/pay', [InvoiceController::class, 'pay'])->name('invoices.pay');
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

    // Quản lý Tri thức AI (symptom_knowledge_base & symptom_services)
    Route::get('/ai-knowledge', [SymptomKnowledgeController::class, 'index'])->name('ai-knowledge.index');
    Route::get('/ai-knowledge/create', [SymptomKnowledgeController::class, 'create'])->name('ai-knowledge.create');
    Route::post('/ai-knowledge', [SymptomKnowledgeController::class, 'store'])->name('ai-knowledge.store');
    Route::get('/ai-knowledge/{ai_knowledge}/edit', [SymptomKnowledgeController::class, 'edit'])->name('ai-knowledge.edit');
    Route::put('/ai-knowledge/{ai_knowledge}', [SymptomKnowledgeController::class, 'update'])->name('ai-knowledge.update');
    Route::delete('/ai-knowledge/{ai_knowledge}', [SymptomKnowledgeController::class, 'destroy'])->name('ai-knowledge.destroy');
});

// Khu vực Nhân viên (Staff)
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Khách hàng
    Route::get('/customers', [App\Http\Controllers\Staff\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [App\Http\Controllers\Staff\CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [App\Http\Controllers\Staff\CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [App\Http\Controllers\Staff\CustomerController::class, 'show'])->name('customers.show');

    // Xe
    Route::get('/vehicles', [App\Http\Controllers\Staff\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [App\Http\Controllers\Staff\VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [App\Http\Controllers\Staff\VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [App\Http\Controllers\Staff\VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/vehicles/{vehicle}/transfer-owner', [App\Http\Controllers\Staff\VehicleController::class, 'transferOwnerForm'])->name('vehicles.transfer-owner.form');
    Route::post('/vehicles/{vehicle}/transfer-owner', [App\Http\Controllers\Staff\VehicleController::class, 'transferOwner'])->name('vehicles.transfer-owner');

    // Danh mục dịch vụ và phụ tùng (tra cứu)
    Route::get('/services-parts', [CatalogController::class, 'index'])->name('services-parts.index');

    // Phiếu sửa chữa & Hàng chờ tiếp nhận
    Route::get('/queue', [App\Http\Controllers\Staff\RepairOrderController::class, 'queue'])->name('queue.index');
    Route::get('/intake', [App\Http\Controllers\Staff\RepairOrderController::class, 'createIntake'])->name('intake.create');
    Route::post('/intake', [App\Http\Controllers\Staff\RepairOrderController::class, 'storeIntake'])->name('intake.store');
    Route::get('/queue/{repair_order}/intake', [App\Http\Controllers\Staff\RepairOrderController::class, 'editIntake'])->name('queue.intake');
    Route::put('/queue/{repair_order}/intake', [App\Http\Controllers\Staff\RepairOrderController::class, 'updateIntake'])->name('queue.intake.save');
    Route::get('/my-orders', [App\Http\Controllers\Staff\RepairOrderController::class, 'myOrders'])->name('my-orders.index');
    Route::get('/repair-orders', [App\Http\Controllers\Staff\RepairOrderController::class, 'index'])->name('repair-orders.index');
    Route::get('/repair-orders/{repair_order}', [App\Http\Controllers\Staff\RepairOrderController::class, 'show'])->name('repair-orders.show');
    Route::put('/repair-orders/{repair_order}', [App\Http\Controllers\Staff\RepairOrderController::class, 'update'])->name('repair-orders.update');
    Route::post('/repair-orders/{repair_order}/status', [App\Http\Controllers\Staff\RepairOrderController::class, 'changeStatus'])->name('repair-orders.status');
    Route::post('/repair-orders/{repair_order}/cancel', [App\Http\Controllers\Staff\RepairOrderController::class, 'cancel'])->name('repair-orders.cancel');
    Route::post('/repair-orders/{repair_order}/claim', [App\Http\Controllers\Staff\RepairOrderController::class, 'claim'])->name('repair-orders.claim');
    Route::post('/repair-orders/{repair_order}/services', [App\Http\Controllers\Staff\RepairOrderController::class, 'addService'])->name('repair-orders.services.add');
    Route::post('/repair-orders/{repair_order}/suggested-services', [App\Http\Controllers\Staff\RepairOrderController::class, 'addSuggestedServices'])->name('repair-orders.suggested-services.add');
    Route::delete('/repair-orders/{repair_order}/services/{order_service}', [App\Http\Controllers\Staff\RepairOrderController::class, 'removeService'])->name('repair-orders.services.remove');
    Route::post('/repair-orders/{repair_order}/parts', [App\Http\Controllers\Staff\RepairOrderController::class, 'addPart'])->name('repair-orders.parts.add');
    Route::delete('/repair-orders/{repair_order}/parts/{order_part}', [App\Http\Controllers\Staff\RepairOrderController::class, 'removePart'])->name('repair-orders.parts.remove');

    // Hóa đơn & thanh toán
    Route::get('/invoices', [App\Http\Controllers\Staff\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [App\Http\Controllers\Staff\InvoiceController::class, 'show'])->name('invoices.show');
    Route::post('/invoices/{invoice}/pay', [App\Http\Controllers\Staff\InvoiceController::class, 'pay'])->name('invoices.pay');
    Route::get('/invoices/{invoice}/print', [App\Http\Controllers\Staff\InvoiceController::class, 'print'])->name('invoices.print');
});

// Khu vực Khách hàng (Customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    // Xe của khách hàng
    Route::get('/vehicles', [App\Http\Controllers\Customer\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [App\Http\Controllers\Customer\VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [App\Http\Controllers\Customer\VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [App\Http\Controllers\Customer\VehicleController::class, 'show'])->name('vehicles.show');

    // Phiếu sửa chữa & Gửi yêu cầu
    Route::get('/repair-orders', [App\Http\Controllers\Customer\RepairOrderController::class, 'index'])->name('repair-orders.index');
    Route::get('/repair-orders/create', [App\Http\Controllers\Customer\RepairOrderController::class, 'create'])->name('repair-orders.create');
    Route::post('/repair-orders', [App\Http\Controllers\Customer\RepairOrderController::class, 'store'])->name('repair-orders.store');
    Route::get('/repair-orders/{repair_order}', [App\Http\Controllers\Customer\RepairOrderController::class, 'show'])->name('repair-orders.show');

    // Hóa đơn của khách hàng
    Route::get('/invoices', [App\Http\Controllers\Customer\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [App\Http\Controllers\Customer\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/print', [App\Http\Controllers\Customer\InvoiceController::class, 'print'])->name('invoices.print');

    // Trợ lý AI tư vấn triệu chứng
    Route::get('/ai-assistant', [AiConsultationController::class, 'index'])->name('ai.index');
    Route::post('/ai-assistant', [AiConsultationController::class, 'consult'])->name('ai.consult');
    Route::get('/ai-assistant/{consultation}', [AiConsultationController::class, 'show'])->name('ai.show');
    Route::post('/ai-assistant/{consultation}/feedback', [AiConsultationController::class, 'feedback'])->name('ai.feedback');

    // Thông báo của khách hàng
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});
