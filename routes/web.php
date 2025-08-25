<?php

use \App\Http\Livewire\AdminProductList;
use App\Livewire\CustomerWishlist;
use App\Livewire\AdminProductForm;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\Customer\Orders;
use App\Livewire\CustomerDashboard;
use App\Livewire\CustomerOrders;
use App\Livewire\CustomerProfile;
use App\Livewire\Home;
use App\Livewire\OrderConfirmation;
use App\Livewire\ProductDetail;
use App\Livewire\ProductList;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Profiler\Profile;



Route::get('/', Home::class)->name('Home');
Route::get('/products', ProductList::class)->name('products.index');
Route::get('/product/{slug}', ProductDetail::class)->name('product.details');
Route::get('/checkout', Checkout::class)->name('checkout');
Route::get('/admin/products', \App\Livewire\AdminProductList::class)->name('admin.products.index');
Route::get('/admin/orders', \App\Livewire\AdminOrderList::class)->name('admin.orders');
Route::get('/admin/users', \App\Livewire\AdminUserList::class)->name('admin.users');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/orders', CustomerOrders::class)->name('customer.orders');
    Route::get('/customer/profile', CustomerProfile::class)->name('customer.profile');
});


Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', CustomerDashboard::class)->name('customer.dashboard');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/wishlist', CustomerWishlist::class)->name('customer.wishlist');
});


Route::get('/customer/cart', Cart::class)->name('customer.cart');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', \App\Livewire\AdminDashboard::class)->name('admin.dashboard');
});

Route::prefix('admin')->group(function() {
    Route::get('/products/create', AdminProductForm::class)->name('admin.products.create');
    Route::get('/products/{product}/edit', AdminProductForm::class)->name('admin.products.edit');
});

Route::get('/order/confirmation/{order}', OrderConfirmation::class)
    ->name('order.confirmation')
    ->middleware('auth');


Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');


