<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClerkDashboardController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\DashboardModuleController;
use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\PrintingCompanyDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\AdminDesignCategoryManagementController;
use App\Http\Controllers\AdminProductManagementController;
use App\Http\Controllers\AdminUserManagementController;
use App\Http\Controllers\AdminHomepageSettingController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

Route::get('/', function () {
    $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
    return Inertia::render('Home', array_merge([
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ], $settings));
})->name('home');

Route::get('/products', [PublicPageController::class, 'products'])->name('products');
Route::get('/products/{category}', [PublicPageController::class, 'products'])->name('products.category');
Route::get('/product/{slug}', [PublicPageController::class, 'productDetails'])->name('product.details');
Route::get('/design-online', [PublicPageController::class, 'publicPage'])->defaults('page', 'design-online')->name('design.online');
Route::get('/for-printers', [PublicPageController::class, 'publicPage'])->defaults('page', 'for-printers')->name('for.printers');
Route::get('/how-it-works', [PublicPageController::class, 'publicPage'])->defaults('page', 'how-it-works')->name('how.it.works');
Route::get('/about', [PublicPageController::class, 'publicPage'])->defaults('page', 'about')->name('about');

Route::get('/order', fn () => Inertia::render('Order'))->name('order');

Route::get('/tracking', fn () => Inertia::render('Tracking'))->name('tracking');
Route::get('/portfolio', fn () => Inertia::render('Portfolio'))->name('portfolio');
Route::get('/contact', fn () => Inertia::render('Contact'))->name('contact');

Route::get('/dashboard', function () {
    $user = auth()->user();

    if (! $user->roles()->exists()) {
        Role::findOrCreate('customer');
        $user->assignRole('customer');
    }

    return match (true) {
        $user->hasRole('admin') => redirect()->route('admin.dashboard'),
        $user->hasRole('owner') => redirect()->route('owner.dashboard'),
        $user->hasRole('manager') => redirect()->route('manager.dashboard'),
        $user->hasRole('clerk') => redirect()->route('clerk.dashboard'),
        $user->hasRole('printing_company') => redirect()->route('printing-company.dashboard'),
        default => redirect()->route('customer.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/studio', [StudioController::class, 'index'])->name('studio');
    Route::post('/studio/save', [\App\Http\Controllers\SavedDesignController::class, 'store'])->name('studio.save');
    Route::post('/studio/cart', [\App\Http\Controllers\CartItemController::class, 'storeFromDesign'])->name('studio.cart');
    
    // Order Messaging
    Route::post('/orders/{order}/messages', [\App\Http\Controllers\SupportMessageController::class, 'store'])->name('orders.messages.store');
    Route::get('/orders/{order}/messages', [\App\Http\Controllers\SupportMessageController::class, 'getOrderMessages'])->name('orders.messages.index');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/homepage-settings', [AdminHomepageSettingController::class, 'index'])->name('homepage-settings');
        Route::put('/homepage-settings', [AdminHomepageSettingController::class, 'update'])->name('homepage-settings.update');
        Route::get('/product-management', [AdminProductManagementController::class, 'index'])->name('product-management');
        Route::post('/product-management/categories', [AdminProductManagementController::class, 'storeCategory'])->name('product-management.categories.store');
        Route::put('/product-management/categories/{category}', [AdminProductManagementController::class, 'updateCategory'])->name('product-management.categories.update');
        Route::delete('/product-management/categories/{category}', [AdminProductManagementController::class, 'destroyCategory'])->name('product-management.categories.destroy');
        Route::post('/product-management/products', [AdminProductManagementController::class, 'storeProduct'])->name('product-management.products.store');
        Route::put('/product-management/products/{product}', [AdminProductManagementController::class, 'updateProduct'])->name('product-management.products.update');
        Route::delete('/product-management/products/{product}', [AdminProductManagementController::class, 'destroyProduct'])->name('product-management.products.destroy');
        Route::get('/user-management', [AdminUserManagementController::class, 'index'])->name('user-management');
        Route::post('/user-management/users', [AdminUserManagementController::class, 'store'])->name('user-management.users.store');
        Route::put('/user-management/users/{user}', [AdminUserManagementController::class, 'update'])->name('user-management.users.update');
        Route::delete('/user-management/users/{user}', [AdminUserManagementController::class, 'destroy'])->name('user-management.users.destroy');
        Route::get('/design-category-management', [AdminDesignCategoryManagementController::class, 'index'])->name('design-category-management');
        Route::post('/design-category-management', [AdminDesignCategoryManagementController::class, 'store'])->name('design-category-management.store');
        Route::put('/design-category-management/{category}', [AdminDesignCategoryManagementController::class, 'update'])->name('design-category-management.update');
        Route::delete('/design-category-management/{category}', [AdminDesignCategoryManagementController::class, 'destroy'])->name('design-category-management.destroy');
        Route::get('/{module}', [DashboardModuleController::class, 'show'])->defaults('area', 'admin')->name('module');
    });

    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/{module}', [DashboardModuleController::class, 'show'])->defaults('area', 'owner')->name('module');
    });

    Route::middleware('role:manager')->prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/{module}', [DashboardModuleController::class, 'show'])->defaults('area', 'manager')->name('module');
    });

    Route::middleware('role:clerk')->prefix('clerk')->name('clerk.')->group(function () {
        Route::get('/dashboard', [ClerkDashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders/{order}', [\App\Http\Controllers\ClerkOrderReviewController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/approve', [\App\Http\Controllers\ClerkOrderReviewController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{order}/reject', [\App\Http\Controllers\ClerkOrderReviewController::class, 'reject'])->name('orders.reject');
        Route::get('/{module}', [DashboardModuleController::class, 'show'])->defaults('area', 'clerk')->name('module');
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/{module}', [DashboardModuleController::class, 'show'])->defaults('area', 'customer')->name('module');
    });

    Route::middleware('role:printing_company')->prefix('printing-company')->name('printing-company.')->group(function () {
        Route::get('/dashboard', [PrintingCompanyDashboardController::class, 'index'])->name('dashboard');
        Route::get('/{module}', [DashboardModuleController::class, 'show'])->defaults('area', 'printing-company')->name('module');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
