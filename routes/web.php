<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\VendorSettingsController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVendorController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Models\Product;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Debug
|--------------------------------------------------------------------------
*/
Route::get('/cart/debug', function () {
    dd(session()->get('cart'));
});

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $featuredProducts = Product::inRandomOrder()->take(3)->get();
    return view('welcome', compact('featuredProducts'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Kitchens
|--------------------------------------------------------------------------
*/
Route::get('/kitchens', [KitchenController::class, 'index'])->name('kitchens.index');
Route::get('/kitchens/{vendor}', [KitchenController::class, 'show'])->name('kitchens.show');

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
*/
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| Tracking
|--------------------------------------------------------------------------
*/
Route::get('/track', [TrackController::class, 'index'])->name('track.index');
Route::post('/track', [TrackController::class, 'search'])->name('track.search');

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product_id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::post('/cart/checkout', [OrderController::class, 'checkoutCart'])
    ->middleware('auth')
    ->name('cart.checkout');

/*
|--------------------------------------------------------------------------
| Orders (Customer)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [OrderController::class, 'my'])->name('order.my');
    Route::get('/order/receipt/{order}', [OrderController::class, 'receipt'])->name('order.receipt');
});

/*
|--------------------------------------------------------------------------
| Vendor Area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {

        Route::get('/dashboard', function () {

            $user = auth()->user();
            $vendor = $user->vendor;

            if (!$vendor) {
                return redirect()->route('vendor.settings')
                    ->with('error', 'Please complete your kitchen profile first.');
            }

            $newOrders = Order::whereHas('items.product', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            })->where('status', 'pending')->count();

            $cookingOrders = Order::whereHas('items.product', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            })->where('status', 'preparing')->count();

            return view('vendor.dashboard', compact('newOrders', 'cookingOrders'));
        })->name('dashboard');

        Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/accept', [VendorOrderController::class, 'accept'])->name('orders.accept');
        Route::post('/orders/{order}/ready', [VendorOrderController::class, 'ready'])->name('orders.ready');

        Route::get('/settings', function () {
            return view('vendor.settings');
        })->name('settings');

        Route::post('/settings', [VendorSettingsController::class, 'store'])->name('settings.store');

        Route::resource('products', VendorProductController::class);
    });

/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::post('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');

        // Vendors
        Route::get('/vendors', [AdminVendorController::class, 'index'])->name('vendors');
        Route::post('/vendors/{vendor}/approve', [AdminVendorController::class, 'approve'])->name('vendors.approve');
        Route::post('/vendors/{vendor}/suspend', [AdminVendorController::class, 'suspend'])->name('vendors.suspend');

        // Order
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');

        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
    });

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';