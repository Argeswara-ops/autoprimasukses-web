<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CatalogManagerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomepageSettingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\SuggestPoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/katalog/{product}', [PublicController::class, 'showProduct'])->name('catalog.show');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware(['auth', \App\Http\Middleware\EnsureApprovedAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/homepage-settings', [HomepageSettingController::class, 'edit'])->name('homepage.edit');
    Route::put('/homepage-settings', [HomepageSettingController::class, 'update'])->name('homepage.update');

    Route::get('/catalog-manager', [CatalogManagerController::class, 'index'])->name('catalog_manager.index');
    Route::post('/catalog-manager/brands', [CatalogManagerController::class, 'storeBrand'])->name('catalog_manager.brands.store');
    Route::put('/catalog-manager/brands/{brand}', [CatalogManagerController::class, 'updateBrand'])->name('catalog_manager.brands.update');
    Route::delete('/catalog-manager/brands/{brand}', [CatalogManagerController::class, 'destroyBrand'])->name('catalog_manager.brands.destroy');
    Route::patch('/catalog-manager/products/{product}/image', [CatalogManagerController::class, 'updateProductImage'])->name('catalog_manager.products.image');

    Route::resource('products', ProductController::class);
    Route::get('products-stock-card', [ProductController::class, 'stockCardAll'])->name('products.stock_card_all');
    Route::get('products-export-excel', [ProductController::class, 'exportPriceListExcel'])->name('products.export_excel');
    Route::get('products/{product}/stock-card', [ProductController::class, 'stockCard'])->name('products.stock_card');
    Route::resource('customers', CustomerController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::get('invoices/{invoice}/receipt', [InvoiceController::class, 'receipt'])->name('invoices.receipt');
    Route::get('invoices/{invoice}/delivery-order', [InvoiceController::class, 'deliveryOrder'])->name('invoices.delivery_order');
    Route::patch('invoices/{invoice}/pay', [InvoiceController::class, 'markAsPaid'])->name('invoices.pay');

    Route::get('purchase-orders', [SuggestPoController::class, 'index'])->name('purchase_orders.index');
    Route::get('purchase-orders/suggest', [SuggestPoController::class, 'suggest'])->name('purchase_orders.suggest');
    Route::post('purchase-orders/calculate', [SuggestPoController::class, 'calculate'])->name('purchase_orders.calculate');
    Route::patch('purchase-orders/{purchaseOrder}/status', [SuggestPoController::class, 'status'])->name('purchase_orders.status');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read_all');
    Route::post('/notifications/dismiss', [NotificationController::class, 'dismiss'])->name('notifications.dismiss');
    Route::post('/notifications/dismiss-all', [NotificationController::class, 'dismissAll'])->name('notifications.dismiss_all');

    Route::get('/sales-report', [SalesReportController::class, 'index'])->name('sales_report.index');
    Route::get('/sales-report/export-excel', [SalesReportController::class, 'exportExcel'])->name('sales_report.export_excel');

    Route::middleware([\App\Http\Middleware\EnsureSuperAdmin::class])->group(function () {
        Route::resource('admin-users', AdminUserController::class)
            ->parameters(['admin-users' => 'adminUser'])
            ->names('admin_users')
            ->except(['show']);
        Route::patch('admin-users/{adminUser}/approve', [AdminUserController::class, 'approve'])->name('admin_users.approve');
        Route::patch('admin-users/{adminUser}/reject', [AdminUserController::class, 'reject'])->name('admin_users.reject');
    });
});

require __DIR__.'/auth.php';
