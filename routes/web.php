<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\VendorStoreController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', function (string $locale) {
    $available = config('app.available_locales', ['en', 'ar']);

    abort_unless(in_array($locale, $available, true), 404);

    session(['locale' => $locale]);

    return back();
})->name('locale.switch');

Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/products/{product}', [StoreController::class, 'show'])->name('store.products.show');
Route::get('/stores', [VendorStoreController::class, 'index'])->name('store.stores.index');
Route::get('/stores/{store:slug}', [VendorStoreController::class, 'show'])->name('store.stores.show');

Route::get('/cart', [CartController::class, 'index'])->name('store.cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('store.cart.add');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('store.cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('store.cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('store.cart.clear');
Route::post('/payments/chargily/webhook', [PaymentController::class, 'webhook'])->name('payments.chargily.webhook');
Route::get('/payments/mock/{order}', [PaymentController::class, 'mockShow'])->middleware('auth')->name('payments.mock.show');
Route::post('/payments/mock/{order}', [PaymentController::class, 'mockProcess'])->middleware('auth')->name('payments.mock.process');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/payment-details', [PaymentProfileController::class, 'edit'])->name('payment-profile.edit');
    Route::put('/payment-details', [PaymentProfileController::class, 'update'])->name('payment-profile.update');

    Route::post('/orders', [OrderController::class, 'store'])->name('store.orders.store');
    Route::get('/my-orders', [OrderController::class, 'index'])->name('store.orders.index');
    Route::get('/orders/{order}/payment/success', [PaymentController::class, 'success'])->name('store.payments.success');
    Route::get('/orders/{order}/payment/failure', [PaymentController::class, 'failure'])->name('store.payments.failure');
    Route::post('/orders/{order}/payment/retry', [PaymentController::class, 'retry'])->name('store.payments.retry');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('stores', AdminStoreController::class);
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('permissions', PermissionController::class)->except(['show']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/approve-seller', [AdminUserController::class, 'approveSeller'])->name('users.approve-seller');
    Route::patch('/users/{user}/reject-seller', [AdminUserController::class, 'rejectSeller'])->name('users.reject-seller');

    Route::prefix('products/{product}')->name('products.')->group(function (): void {
        Route::get('/images', [ProductImageController::class, 'index'])->name('images.index');
        Route::post('/images', [ProductImageController::class, 'store'])->name('images.store');
        Route::put('/images/{image}', [ProductImageController::class, 'update'])->name('images.update');
        Route::delete('/images/{image}', [ProductImageController::class, 'destroy'])->name('images.destroy');

        Route::get('/variants', [ProductVariantController::class, 'index'])->name('variants.index');
        Route::post('/variants', [ProductVariantController::class, 'store'])->name('variants.store');
        Route::put('/variants/{variant}', [ProductVariantController::class, 'update'])->name('variants.update');
        Route::delete('/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('variants.destroy');
    });
});

Route::middleware(['auth', 'verified', 'role:seller|admin'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', SellerDashboardController::class)->name('dashboard');
    Route::get('/store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');
    Route::put('/store', [SellerStoreController::class, 'update'])->name('store.update');
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.update-status');
});

require __DIR__ . '/auth.php';
