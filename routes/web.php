<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\PresenceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('/');


//Admin Route
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', function () {
            return view('auth.admin.dashboard');
        })->name('admin.dashboard');
    });
});
//Product Route Admin
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::post('products/import', [App\Http\Controllers\Admin\ProductController::class, 'import'])->name('products.import');
});
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/admin/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
});



// Admin route to check online customers
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/online-customers', [PresenceController::class, 'onlineCustomers'])->name('admin.online.customers');
});

//Customer Route
Route::middleware('auth:customer')->group(function () {
    Route::post('/presence/online', [PresenceController::class, 'online'])->name('presence.online');
    Route::post('/presence/offline', [PresenceController::class, 'offline'])->name('presence.offline');
});
Route::prefix('customer')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'ShowLoginForm'])->name('customer.login');
    Route::get('/reg', function () {
        return view('auth.customer.register');
    })->name('customer.register');

    Route::post('/customer/register', [CustomerAuthController::class, 'register'])->name('customer.store');

    Route::post('login', [CustomerAuthController::class, 'login']);
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

    //DashBord Route
    Route::middleware('auth:customer')->group(function () {
        Route::get('/dashboard', function () {
            return view('auth.customer.dashboard');
        })->name('customer.dashboard');
    });
});

//Customer Route 
Route::middleware(['auth:customer'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('customer.orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('customer.orders.show');
    Route::get('/customer/products/list', [App\Http\Controllers\Customer\ProductController::class, 'index'])->name('customer.products.index');
});
