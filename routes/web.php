<?php

use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use App\Models\Footer;
use App\Models\Header;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('home');
});

Route::prefix('/admin')->middleware(['auth'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

    Route::patch('menus/{menu}/restore', [MenuController::class, 'restore'])->name('admin.menus.restore');
    Route::delete('menus/{menu}/force-delete', [MenuController::class, 'forceDelete'])->name('admin.menus.force-delete');
    Route::resource('menus', MenuController::class)->names('admin.menus');
    Route::patch('hero/{hero}/restore', [HeroSectionController::class, 'restore'])->name('admin.hero.restore');
    Route::delete('hero/{hero}/force-delete', [HeroSectionController::class, 'forceDelete'])->name('admin.hero.force-delete');
    Route::resource('hero', HeroSectionController::class)->names('admin.hero');
    Route::patch('headers/{header}/restore', [HeaderController::class, 'restore'])->name('admin.headers.restore');
    Route::delete('headers/{header}/force-delete', [HeaderController::class, 'forceDelete'])->name('admin.headers.force-delete');
    Route::resource('headers', HeaderController::class)->names('admin.headers');
    Route::patch('footers/{footer}/restore', [FooterController::class, 'restore'])->name('admin.footers.restore');
    Route::delete('footers/{footer}/force-delete', [FooterController::class, 'forceDelete'])->name('admin.footers.force-delete');
    Route::resource('footers', FooterController::class)->names('admin.footers');
    Route::patch('contacts/{contact}/restore', [\App\Http\Controllers\ContactController::class, 'restore'])->name('admin.contacts.restore');
    Route::delete('contacts/{contact}/force-delete', [\App\Http\Controllers\ContactController::class, 'forceDelete'])->name('admin.contacts.force-delete');
    Route::resource('contacts', \App\Http\Controllers\ContactController::class)->names('admin.contacts');
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->names('admin.products');
    Route::patch('products/{product}/restore', [\App\Http\Controllers\Admin\ProductController::class, 'restore'])->name('admin.products.restore');
    Route::delete('products/{product}/force-delete', [\App\Http\Controllers\Admin\ProductController::class, 'forceDelete'])->name('admin.products.force-delete');
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->names('admin.categories');
    Route::patch('categories/{category}/restore', [\App\Http\Controllers\Admin\CategoryController::class, 'restore'])->name('admin.categories.restore');
    Route::delete('categories/{category}/force-delete', [\App\Http\Controllers\Admin\CategoryController::class, 'forceDelete'])->name('admin.categories.force-delete');
    Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class)->only(['index', 'show', 'destroy'])->names('admin.payments');
    Route::patch('payments/{payment}/restore', [\App\Http\Controllers\Admin\PaymentController::class, 'restore'])->name('admin.payments.restore');
    Route::patch('payments/{payment}/status', [\App\Http\Controllers\Admin\PaymentController::class, 'updateStatus'])->name('admin.payments.update-status');
    Route::patch('payments/{payment}/shipping', [\App\Http\Controllers\Admin\PaymentController::class, 'updateShipping'])->name('admin.orders.update-shipping');
    Route::get('orders', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('admin.orders.index');
    Route::get('orders/all', [\App\Http\Controllers\Admin\PaymentController::class, 'allOrders'])->name('admin.orders.all');
    Route::get('orders/pending', [\App\Http\Controllers\Admin\PaymentController::class, 'pending'])->name('admin.orders.pending');
    Route::get('orders/completed', [\App\Http\Controllers\Admin\PaymentController::class, 'completed'])->name('admin.orders.completed');
    Route::get('orders/failed', [\App\Http\Controllers\Admin\PaymentController::class, 'orderFailed'])->name('admin.orders.failed');
    Route::get('orders/refunded', [\App\Http\Controllers\Admin\PaymentController::class, 'refunded'])->name('admin.orders.refunded');
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\PaymentController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    Route::patch('orders/{order}/refund', [\App\Http\Controllers\Admin\PaymentController::class, 'refundOrder'])->name('admin.orders.refund');
    Route::delete('orders/{order}', [\App\Http\Controllers\Admin\PaymentController::class, 'destroyOrder'])->name('admin.orders.destroy');

    Route::get('setup', [\App\Http\Controllers\Admin\SetupController::class, 'index'])->name('admin.setup');

    Route::get('orders/{order}/pdf/invoice', [\App\Http\Controllers\Admin\PdfController::class, 'invoice'])->name('admin.pdf.invoice');
    Route::get('orders/{order}/pdf/warranty', [\App\Http\Controllers\Admin\PdfController::class, 'warranty'])->name('admin.pdf.warranty');
    Route::get('orders/{order}/pdf/challan', [\App\Http\Controllers\Admin\PdfController::class, 'challan'])->name('admin.pdf.challan');

});

Route::prefix('admin')->name('menu-items.')->group(function () {
    Route::patch('menus/{menu}/items/{item}/restore', [MenuItemController::class, 'restore'])->name('menus.items.restore');
    Route::resource('menus.items', MenuItemController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('home', [UserController::class, 'home'])->name('home');
    Route::get('about', [UserController::class, 'about'])->name('about');
    Route::get('contact', [UserController::class, 'contact'])->name('contact');
    Route::post('contact', [UserController::class, 'store'])->name('contact.store');
    Route::get('gallery', [UserController::class, 'gallery'])->name('gallery');
    Route::get('service', [UserController::class, 'service'])->name('support.service');
    Route::get('video', [UserController::class, 'video'])->name('video');
    Route::get('blog', [UserController::class, 'blog'])->name('blog');
    Route::get('blog-detail/{id}', [UserController::class, 'blogDetail'])->name('blog-detail');
    Route::get('products', [ProductController::class, 'index'])->name('products');
    Route::get('product-detail/{slug}', [ProductController::class, 'show'])->name('product-detail');
    Route::get('search', [ProductController::class, 'search'])->name('search');
});

Route::get('warranty', [UserController::class, 'warranty'])->name('support.warranty');
Route::post('warranty/check', [UserController::class, 'warranty'])->name('support.warranty.check');
Route::get('terms-and-conditions', [UserController::class, 'terms'])->name('terms');

Route::post('payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.create-order');
Route::post('payment/verify', [PaymentController::class, 'verifyPayment'])->name('payment.verify');
Route::get('payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');

Route::get('checkout/product/{id}', [App\Http\Controllers\CheckoutController::class, 'product'])->name('checkout.product');
Route::get('checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');

Route::get('invoice/{order}/download', [App\Http\Controllers\InvoiceController::class, 'download'])->name('invoice.download');
Route::get('invoice/{order}', [App\Http\Controllers\InvoiceController::class, 'show'])->name('invoice.show');

Route::get('checkout/cart', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'store'])->name('wishlist.toggle');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('my-orders', [UserController::class, 'orders'])->name('user.orders');
    Route::get('my-profile', [UserController::class, 'profile'])->name('user.profile');
});

Route::get('/auth/google', [App\Http\Controllers\Auth\GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\GoogleAuthController::class, 'callback']);

require __DIR__.'/auth.php';

// Wildcard route - must be LAST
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
