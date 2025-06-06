<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrandProduct;
use App\Http\Controllers\CategoryProduct;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MailController;

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/Trang-chu', [HomeController::class, 'index'])->name('index');
Route::post('/Tim-kiem', [HomeController::class, 'search'])->name('search');
Route::get('/show-user', [HomeController::class, 'show_user'])->name('show_user');
Route::get('/login-user', [HomeController::class, 'login_user'])->name('login_user');
route::post('/login-cus', [HomeController::class, 'login_cus'])->name('login_cus');
Route::get('/history', [HomeController::class, 'history'])->name('history');
Route::get('/history/{order_id}', [HomeController::class, 'viewOrderHistoryDetail'])->name('view.order.history.detail');

// favorite
Route::post('/save-favorite', [FavoriteController::class, 'save_favorite'])->name('save_favorite');
Route::get('/show-favorite', [FavoriteController::class, 'show_favorite'])->name('show_favorite');
Route::get('/delete-favorite/{rowId}', [FavoriteController::class, 'delete_favorite'])->name('delete_favorite');
Route::post('/update-favorite', [FavoriteController::class, 'update_favorite'])->name('update_favorite');

// Danh muc san pham
Route::get('/Danh-muc-san-pham/{category_id}', [CategoryProduct::class, 'show_category_home'])->name('show_category_home');
Route::get('/Nha-xuat-ban/{brand_id}', [BrandProduct::class, 'show_brand_home'])->name('show_brand_home');
Route::get('/Chi-tiet-san-pham/{product_id}', [ProductController::class, 'details_product'])->name('details_product');

// Backend
Route::get('/Admin', [AdminController::class, 'index'])->name('index');
Route::get('/Dashboard', [AdminController::class, 'show_dashboard'])->name('admin.dashboard.revenue');
Route::post('/Admin-dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/Logout', [AdminController::class, 'logout']);
Route::get('/profile', [AdminController::class, 'profile'])->name('profile');

// Category Product
Route::get('/Add-category-product', [CategoryProduct::class, 'add_category_product'])->name('add_category_product');
Route::get('/All-category-product', [CategoryProduct::class, 'all_category_product'])->name('all_category_product');
Route::get('/edit-category-product/{category_product_id}', [CategoryProduct::class, 'edit_category_product'])->name('edit_category_product');
Route::get('/delete-category-product/{category_product_id}', [CategoryProduct::class, 'delete_category_product'])->name('delete_category_product');
Route::get('/unactive-category-product/{category_product_id}', [CategoryProduct::class, 'unactive_category_product'])->name('unactive_category_product');
Route::get('/active-category-product/{category_product_id}', [CategoryProduct::class, 'active_category_product'])->name('ative_category_product');
Route::post('/Save-category-product', [CategoryProduct::class, 'save_category_product']);
Route::post('/update-category-product/{category_product_id}', [CategoryProduct::class, 'update_category_product'])->name('update_category_product');

// Product
Route::get('/Add-product', [ProductController::class, 'add_product'])->name('add_product');
Route::get('/All-product', [ProductController::class, 'all_product'])->name('all_product');
Route::get('/edit-product/{product_id}', [ProductController::class, 'edit_product'])->name('edit_product');
Route::get('/delete-product/{product_id}', [ProductController::class, 'delete_product'])->name('delete_product');
Route::get('/unactive-product/{product_id}', [ProductController::class, 'unactive_product'])->name('unactive_product');
Route::get('/active-product/{product_id}', [ProductController::class, 'active_product'])->name('ative_product');
Route::post('/Save-product', [ProductController::class, 'save_product']);
Route::post('/update-product/{product_id}', [ProductController::class, 'update_product'])->name('update_product');
Route::get('/products', [HomeController::class, 'all_products']);

// Cart
Route::post('/save-cart', [CartController::class, 'save_cart'])->name('save_cart');
Route::get('/show-cart', [CartController::class, 'show_cart'])->name('show_cart');
Route::get('/delete-to-cart/{rowId}', [CartController::class, 'delete_to_cart'])->name('delete_to_cart');
Route::post('/update-cart', [CartController::class, 'update_cart'])->name('update_cart');

// Checkout
Route::get('/login-checkout', [CheckoutController::class, 'login_checkout'])->name('login_checkout');
Route::post('/add-customer', [CheckoutController::class, 'add_customer'])->name('add_customer');
Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/process-checkout', [CheckoutController::class, 'processCheckout'])->name('process_checkout_order');
Route::post('/save-shipping', [CheckoutController::class, 'save_shipping'])->name('save_shipping');
Route::get('/logout-checkout', [CheckoutController::class, 'logout'])->name('logout_checkout');
Route::post('/login-customer', [CheckoutController::class, 'login_customer'])->name('login_customer');
Route::post('/order-place', [CheckoutController::class, 'order_place'])->name('order_place');
Route::post('/momo_payment', [CheckoutController::class, 'momo_payment'])->name('momo_payment');
Route::post('/momo_ipn', 'CheckoutController@momoIpn')->name('momo.ipn');
Route::get('/order_success', 'CheckoutController@orderSuccess')->name('order.success');

// Order
Route::get('/Manage-order', [CheckoutController::class, 'manage_order'])->name('manage_order');
Route::get('/customer-detail/{customer_id}', [CheckoutController::class, 'showCustomerDetail']);
Route::get('/view-order/{order_id}', [CheckoutController::class, 'view_order'])->name('view.order');
Route::get('/delete-order/{order_id}', [CheckoutController::class, 'delete_order'])->name('delete_order');
Route::prefix('admin')->group(function () {
    Route::get('/order/detail/{order_id}', [CheckoutController::class, 'showOrderDetail'])->name('admin.order.detail');
    Route::post('/order/update-status/{order_id}', [CheckoutController::class, 'updateOrderStatus'])->name('admin.order.update_status');
});

// Send mail
Route::get('/send-mail', [MailController::class, 'send_mail'])->name('send_mail');
Route::get(('/forget-password'), [MailController::class, 'forget_password'])->name('forget_password');
Route::post('/recover-pass', [MailController::class, 'recover_pass'])->name('recover_pass');
Route::get('/update-new-pass', [MailController::class, 'update_new_pass'])->name('update_new_pass');
Route::post('/reset-new-pass', [MailController::class, 'reset_new_pass'])->name('reset_new_pass');

// Brand Product
Route::get('/Add-brand-product', [BrandProduct::class, 'add_brand_product'])->name('add_brand_product');
Route::get('/All-brand-product', [BrandProduct::class, 'all_brand_product'])->name('all_brand_product');
Route::get('/edit-brand-product/{brand_product_id}', [BrandProduct::class, 'edit_brand_product'])->name('edit_brand_product');
Route::get('/delete-brand-product/{brand_product_id}', [BrandProduct::class, 'delete_brand_product'])->name('delete_brand_product');
Route::get('/unactive-brand-product/{brand_product_id}', [BrandProduct::class, 'unactive_brand_product'])->name('unactive_brand_product');
Route::get('/active-brand-product/{brand_product_id}', [BrandProduct::class, 'active_brand_product'])->name('ative_brand_product');
Route::post('/Save-brand-product', [BrandProduct::class, 'save_brand_product']);
Route::post('/update-brand-product/{brand_product_id}', [BrandProduct::class, 'update_brand_product'])->name('update_brand_product');


