<?php

use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Footer;
use App\Models\Header;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::prefix('/admin')->middleware(['auth'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

    Route::resource('menus', MenuController::class);

    Route::resource('hero', HeroSectionController::class);

    Route::resource('headers', HeaderController::class);

    Route::resource('footers', FooterController::class);
    Route::resource('contacts', \App\Http\Controllers\ContactController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class)->only(['index', 'show', 'destroy']);
    Route::patch('payments/{payment}/status', [\App\Http\Controllers\Admin\PaymentController::class, 'updateStatus'])->name('payments.update-status');

});

Route::prefix('admin')->name('menu-items.')->group(function () {
    Route::resource('menus.items', MenuItemController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('home', [UserController::class, 'home'])->name('home');
    Route::get('about', [UserController::class, 'about'])->name('about');
    Route::get('contact', [UserController::class, 'contact'])->name('contact');
    Route::post('contact', [UserController::class, 'store'])->name('contact.store');
    Route::get('gallery', [UserController::class, 'gallery'])->name('gallery');
    Route::get('service', [UserController::class, 'service'])->name('support.service');
    Route::get('warranty', [UserController::class, 'warranty'])->name('support.warranty');
    Route::get('blog', [UserController::class, 'blog'])->name('blog');
    Route::get('blog-detail/{id}', [UserController::class, 'blogDetail'])->name('blog-detail');
    Route::get('products', [ProductController::class, 'index'])->name('products');
    Route::get('product-detail/{slug}', [ProductController::class, 'show'])->name('product-detail');
});

Route::post('payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.create-order');
Route::post('payment/verify', [PaymentController::class, 'verifyPayment'])->name('payment.verify');
Route::get('payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('{slug}', function ($slug) {
    $header = Header::isActive()->where('slug', $slug)->first();
    if ($header) {
        return view('pages.dynamic', compact('header'));
    }

    $footer = Footer::isActive()->where('slug', $slug)->first();
    if ($footer) {
        return view('pages.footer', compact('footer'));
    }

    abort(404);
});
