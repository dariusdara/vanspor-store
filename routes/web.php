<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/magaza', [StoreController::class, 'shop'])->name('shop');
Route::get('/koleksiyon/{collection:slug}', [StoreController::class, 'collection'])->name('collection');
Route::get('/urun/{product:slug}', [StoreController::class, 'product'])->name('product');
Route::get('/demo-hakkinda', [StoreController::class, 'about'])->name('about');
Route::post('/bulten', [StoreController::class, 'newsletter'])->middleware('throttle:10,1')->name('newsletter');

Route::get('/sepet', [CartController::class, 'index'])->name('cart.index');
Route::post('/sepet', [CartController::class, 'add'])->middleware('throttle:60,1')->name('cart.add');
Route::patch('/sepet/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/sepet/{key}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/siparis', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/siparis', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/siparis/tamamlandi/{number}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::prefix('yonetim')->name('admin.')->group(function () {
    Route::get('giris', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('giris', [Admin\AuthController::class, 'login'])->middleware('throttle:20,1');

    Route::middleware('admin')->group(function () {
        Route::post('cikis', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('sifre', [Admin\AuthController::class, 'showPassword'])->name('password');
        Route::put('sifre', [Admin\AuthController::class, 'updatePassword'])->name('password.update');

        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('urunler', Admin\ProductController::class)->except('show')->parameters(['urunler' => 'product'])->names('products');
        Route::patch('urunler/{product}/yayin', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
        Route::resource('kategoriler', Admin\CategoryController::class)->except('show')->parameters(['kategoriler' => 'category'])->names('categories');
        Route::resource('koleksiyonlar', Admin\CollectionController::class)->except('show')->parameters(['koleksiyonlar' => 'collection'])->names('collections');
        Route::resource('bannerlar', Admin\BannerController::class)->except('show')->parameters(['bannerlar' => 'banner'])->names('banners');
        Route::patch('bannerlar/{banner}/{direction}', [Admin\BannerController::class, 'move'])->whereIn('direction', ['yukari', 'asagi'])->name('banners.move');
        Route::get('siparisler', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('siparisler/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('siparisler/{order}/durum', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('siparisler/{order}/iptal', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('ayarlar', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('ayarlar', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
