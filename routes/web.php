<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Module1\AuthenticationController;
use App\Http\Controllers\Module1\VendorController;
use App\Http\Controllers\Module2\DeliveryOrderController;
use App\Http\Controllers\Module3\InvoiceController;
use App\Http\Controllers\Shared\Admin\DashboardController;
use App\Http\Controllers\Shared\Admin\UserController;
use App\Http\Controllers\Shared\Admin\SystemConfigController;
use App\Http\Controllers\Shared\Admin\AuditLogController;
use App\Http\Controllers\Shared\Admin\ReviewerController;
use App\Http\Controllers\Shared\Admin\VendorManagementController;
use App\Http\Controllers\Shared\Admin\AdminInvoiceSettingsController;
use App\Http\Controllers\Shared\Admin\PurchaseOrderController as AdminPurchaseOrderController;
use App\Http\Controllers\Module4\Management\ManagementController;
use App\Http\Controllers\Module4\Reviewer\ReviewerPortalController;
use App\Http\Controllers\Module4\Finance\FinanceController;
use App\Http\Controllers\Shared\NotificationController;
use App\Http\Controllers\Shared\ProfileController;

// ── Shared authenticated routes (all roles) ────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/notifications',                [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count',   [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read',     [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/profile',               [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/photo',        [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo',      [ProfileController::class, 'removePhoto'])->name('profile.photo.remove');
});

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/login',  [AuthenticationController::class, 'showLoginPage'])->name('login')->middleware('guest');
    Route::post('/login', [AuthenticationController::class, 'login'])->name('login.submit');
    Route::post('/logout',[AuthenticationController::class, 'logout'])->name('logout');

    Route::get('/forgot-password',  [AuthenticationController::class, 'showForgotPasswordPage'])->name('forgot-password')->middleware('guest');
    Route::post('/forgot-password', [AuthenticationController::class, 'resetPassword'])->name('reset-password.submit');
});

// Convenience aliases used by some views
Route::get('/login',  [AuthenticationController::class, 'showLoginPage'])->name('login')->middleware('guest');
Route::post('/login', [AuthenticationController::class, 'login'])->name('login.submit');
Route::post('/logout',[AuthenticationController::class, 'logout'])->name('logout');

// Legacy redirects — PO/submission pages removed, redirect to dashboard
Route::middleware('auth')->get('/vendor/purchase-orders',         fn() => redirect()->route('vendor.dashboard'));
Route::middleware('auth')->get('/vendor/po-submissions',          fn() => redirect()->route('vendor.dashboard'));
Route::middleware('auth')->get('/vendor/po-submissions/create',   fn() => redirect()->route('vendor.dashboard'));
Route::middleware('auth')->get('/vendor/supporting-documents',    fn() => redirect()->route('vendor.dashboard'));

// ── Admin Portal ───────────────────────────────────────────────────
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User management
    Route::get('/users',           [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',    [UserController::class, 'create'])->name('users.create');
    Route::post('/users',          [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}',      [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}',   [UserController::class, 'destroy'])->name('users.destroy');

    // Vendor management
    Route::get('/vendors', [VendorManagementController::class, 'index'])->name('vendors.index');

    // System configuration
    Route::get('/config/invoice',      [SystemConfigController::class, 'invoice'])->name('config.invoice');
    Route::post('/config/invoice',     [SystemConfigController::class, 'saveInvoice'])->name('config.invoice.save');
    Route::get('/config/company',      [SystemConfigController::class, 'company'])->name('config.company');
    Route::post('/config/company',     [SystemConfigController::class, 'saveCompany'])->name('config.company.save');
    Route::get('/config/tax',          [SystemConfigController::class, 'tax'])->name('config.tax');
    Route::post('/config/tax',         [SystemConfigController::class, 'saveTax'])->name('config.tax.save');
    Route::get('/config/email',        [SystemConfigController::class, 'email'])->name('config.email');
    Route::post('/config/email',       [SystemConfigController::class, 'saveEmail'])->name('config.email.save');
    Route::get('/config/integrations',  fn() => redirect()->route('admin.dashboard'))->name('config.integrations');
    Route::post('/config/integrations', fn() => redirect()->route('admin.dashboard'))->name('config.integrations.save');

    // Audit logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs');

    // DO Reviewer (admin can also review DOs)
    Route::get('/delivery-orders',                           [ReviewerController::class, 'doIndex'])->name('do.index');
    Route::get('/delivery-orders/{id}',                      [ReviewerController::class, 'doShow'])->name('do.show');
    Route::post('/delivery-orders/{id}/review',              [ReviewerController::class, 'doReview'])->name('do.review');
    Route::post('/delivery-orders/{id}/assign-reviewer',     [ReviewerController::class, 'assignReviewer'])->name('do.assign-reviewer');

    // Invoice settings
    Route::get('/manage-invoice',                            [AdminInvoiceSettingsController::class, 'index'])->name('manage-invoice.index');
    Route::put('/manage-invoice',                            [AdminInvoiceSettingsController::class, 'update'])->name('manage-invoice.update');
    Route::post('/manage-invoice/invoices/{id}/assign-finance', [AdminInvoiceSettingsController::class, 'assignFinance'])->name('manage-invoice.assign-finance');

    // Purchase Orders
    Route::get('/purchase-orders',            [AdminPurchaseOrderController::class, 'index'])->name('purchase-orders.index');
    Route::get('/purchase-orders/create',     [AdminPurchaseOrderController::class, 'create'])->name('purchase-orders.create');
    Route::post('/purchase-orders',           [AdminPurchaseOrderController::class, 'store'])->name('purchase-orders.store');
    Route::get('/purchase-orders/{id}',       [AdminPurchaseOrderController::class, 'show'])->name('purchase-orders.show');
    Route::get('/purchase-orders/{id}/edit',  [AdminPurchaseOrderController::class, 'edit'])->name('purchase-orders.edit');
    Route::put('/purchase-orders/{id}',       [AdminPurchaseOrderController::class, 'update'])->name('purchase-orders.update');
    Route::get('/purchase-orders/{id}/print', [AdminPurchaseOrderController::class, 'printView'])->name('purchase-orders.print');
});

// ── Management Portal ──────────────────────────────────────────────
Route::middleware(['auth', 'role:management'])->prefix('management')->name('management.')->group(function () {
    Route::get('/dashboard',       [ManagementController::class, 'dashboard'])->name('dashboard');
    Route::get('/invoice-aging',   [ManagementController::class, 'invoiceAging'])->name('invoice-aging');
    Route::get('/invoice-summary', [ManagementController::class, 'invoiceSummary'])->name('invoice-summary');
});

// ── Legacy dashboard redirect ──────────────────────────────────────
Route::get('/dashboard', function () {
    return match (session('role')) {
        'admin'      => redirect()->route('admin.dashboard'),
        'reviewer'   => redirect()->route('reviewer.dashboard'),
        'finance'    => redirect()->route('finance.dashboard'),
        'management' => redirect()->route('management.dashboard'),
        default      => redirect()->route('vendor.dashboard'),
    };
})->name('dashboard')->middleware('auth');

// ── Vendor Portal ──────────────────────────────────────────────────
Route::middleware('auth')->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard',  [VendorController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile',    [VendorController::class, 'profile'])->name('profile');
    Route::get('/status',     [VendorController::class, 'status'])->name('status');
    Route::get('/restricted', [VendorController::class, 'restricted'])->name('restricted');

    // Module 2 — Delivery Orders
    Route::middleware('vendor.active')->prefix('delivery-orders')->name('do.')->group(function () {
        Route::get('/',              [DeliveryOrderController::class, 'index'])->name('index');
        Route::get('/create',        [DeliveryOrderController::class, 'create'])->name('create');
        Route::post('/',             [DeliveryOrderController::class, 'store'])->name('store');
        Route::get('/{id}',          [DeliveryOrderController::class, 'show'])->name('show');
        Route::get('/{id}/submit',   [DeliveryOrderController::class, 'submitForm'])->name('submit');
        Route::post('/{id}/submit',  [DeliveryOrderController::class, 'submitStore'])->name('submit.store');
        Route::get('/{id}/print',    [DeliveryOrderController::class, 'printDo'])->name('print');
    });

    // Module 3 — Invoices
    Route::middleware('vendor.active')->prefix('invoices')->name('invoice.')->group(function () {
        Route::get('/',         [InvoiceController::class, 'index'])->name('index');
        Route::get('/new',      [InvoiceController::class, 'newInvoice'])->name('new');
        Route::get('/create',   [InvoiceController::class, 'create'])->name('create');
        Route::post('/',        [InvoiceController::class, 'store'])->name('store');
        Route::get('/{id}',            [InvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/edit',       [InvoiceController::class, 'edit'])->name('edit');
        Route::post('/{id}/update',    [InvoiceController::class, 'update'])->name('update');
        Route::post('/{id}/submit',    [InvoiceController::class, 'submitDraft'])->name('submit-draft');
        Route::get('/{id}/pdf',        [InvoiceController::class, 'downloadPdf'])->name('pdf');
    });
});

// ── Secure file access (multi-role) ────────────────────────────────
Route::middleware('auth')->get('/documents/delivery-order/{id}/proof', [DeliveryOrderController::class, 'proof'])->name('do.proof');
Route::middleware('auth')->get('/invoices/{id}/pdf/preview',           [InvoiceController::class, 'previewPdf'])->name('invoice.pdf.preview');

// ── Reviewer Portal ────────────────────────────────────────────────
Route::middleware(['auth', 'role:reviewer'])->prefix('reviewer')->name('reviewer.')->group(function () {
    Route::get('/dashboard',               [ReviewerPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/do-reviews',              [ReviewerPortalController::class, 'doIndex'])->name('do.index');
    Route::get('/do-reviews/{id}',         [ReviewerPortalController::class, 'doShow'])->name('do.show');
    Route::post('/do-reviews/{id}/review', [ReviewerPortalController::class, 'doReview'])->name('do.review');
    Route::get('/history',                 [ReviewerPortalController::class, 'history'])->name('history');
});

// ── Finance Portal ─────────────────────────────────────────────────
Route::middleware(['auth', 'role:finance'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/dashboard',              [FinanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/invoices',               [FinanceController::class, 'invoices'])->name('invoices');
    Route::get('/invoices/{id}',          [FinanceController::class, 'show'])->name('invoice.show');
    Route::get('/invoices/{id}/pdf',      [FinanceController::class, 'downloadPdf'])->name('invoice.pdf');
    Route::post('/invoices/{id}/review',  [FinanceController::class, 'review'])->name('invoice.review');
    Route::get('/payments',               [FinanceController::class, 'payments'])->name('payments');
    Route::get('/history',                [FinanceController::class, 'history'])->name('history');
});
