<?php

use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ProductController as ClientProductController;
use App\Http\Controllers\Client\PostController as ClientPostController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\ChatbotController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\OrderTrackingController;
use App\Http\Controllers\Client\ContactController;

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderItemController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\MenuController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

// =========================
// CLIENT
// =========================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/san-pham', [ClientProductController::class, 'index'])->name('product.index');
Route::get('/san-pham/tim-kiem', [ClientProductController::class, 'search'])->name('product.search');
Route::get('/tim-kiem/goi-y', [ClientProductController::class, 'suggest'])->name('search.suggest');
Route::get('/san-pham/danh-muc/{slug}', [ClientProductController::class, 'category'])->name('product.category');
Route::get('/san-pham/thuong-hieu/{slug}', [ClientProductController::class, 'brand'])->name('product.brand');
Route::get('/san-pham/{slug}', [ClientProductController::class, 'show'])->name('product.show');

Route::get('/bai-viet', [ClientPostController::class, 'index'])->name('client.post.index');
Route::get('/bai-viet/{slug}', [ClientPostController::class, 'show'])->name('client.post.show');
Route::get('/lien-he', [ContactController::class, 'index'])->name('client.contact.index');
Route::post('/lien-he', [ContactController::class, 'send'])->name('client.contact.send');

// cart theo đúng lab 12-B
Route::prefix('cart')->controller(CartController::class)->name('cart.')->group(function () {
    Route::get('/show', 'show')->name('show');
    Route::post('/add/{id}', 'addToCart')->name('add');
    Route::get('/remove/{id}', 'removeCart')->name('remove');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/save', 'save')->name('save');
    Route::post('/update/{id}', 'updateQuantity')->name('update');
});

Route::prefix('payment')->controller(PaymentController::class)->name('payment.')->group(function () {
    Route::get('/status/{orderCode}', 'status')->name('status');

    Route::post('/sepay/webhook', 'sepayWebhook')
        ->withoutMiddleware([ValidateCsrfToken::class])
        ->name('sepay.webhook');

    Route::get('/{orderCode}', 'show')->name('show');
});

Route::prefix('don-hang')->controller(OrderTrackingController::class)->name('client.order.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{orderCode}', 'show')->name('show');
});

// Auth người dùng
Route::controller(ClientAuthController::class)->group(function () {
    Route::get('/dang-nhap', 'showLogin')->name('client.login');
    Route::post('/dang-nhap', 'login')->name('client.login.post');

    Route::get('/dang-ky', 'showRegister')->name('client.register');
    Route::post('/dang-ky', 'register')->name('client.register.post');

    Route::get('/quen-mat-khau', 'showForgot')->name('client.forgot');
    Route::post('/quen-mat-khau', 'forgot')->name('client.forgot.post');

    Route::post('/dang-xuat', 'logout')->name('client.logout');

    Route::get('/auth/{provider}/redirect', 'redirectToProvider')
        ->whereIn('provider', ['google', 'facebook'])
        ->name('client.social.redirect');

    Route::get('/auth/{provider}/callback', 'handleProviderCallback')
        ->whereIn('provider', ['google', 'facebook'])
        ->name('client.social.callback');
});

Route::post('/chatbot/message', [ChatbotController::class, 'message'])->name('chatbot.message');
Route::post('/chatbot/order', [ChatbotController::class, 'order'])->name('chatbot.order');

// =========================
// ADMIN
// =========================
Route::prefix('admin')->name('ad.')->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.post');

        Route::get('/forgot', 'showForgot')->name('forgot');
        Route::post('/forgot', 'forgot')->name('forgot.post');
    });

    Route::middleware(['auth'])->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/change-password', [AuthController::class, 'showChangePassword'])
            ->name('change-password');

        Route::post('/change-password', [AuthController::class, 'changePassword'])
            ->name('change-password.post');

        Route::middleware('roles:1')->group(function () {
            Route::get('/customer', [CustomerController::class, 'index'])
                ->name('customer.index');
        });

        Route::prefix('banner')
            ->name('banner.')
            ->controller(BannerController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/destroy/{id}', 'destroy')->name('destroy');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });

        Route::prefix('category')
            ->name('cate.')
            ->controller(CategoryController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/destroy/{id}', 'destroy')->name('destroy');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });

        Route::prefix('brand')
            ->name('brand.')
            ->controller(BrandController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/destroy/{id}', 'destroy')->name('destroy');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });

        // đúng lab 10: product cho role 0 và 1
        Route::prefix('product')
            ->name('product.')
            ->controller(ProductController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index2')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/delete/{id}', 'destroy')->name('delete');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });

        Route::prefix('user')
            ->name('user.')
            ->controller(UserController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/destroy/{id}', 'destroy')->name('destroy');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });

        Route::prefix('post')
            ->name('post.')
            ->controller(PostController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/delete/{id}', 'destroy')->name('delete');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });

        Route::prefix('order')
            ->name('order.')
            ->controller(OrderController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/show/{id}', 'show')->name('show');
                Route::put('/update-status/{id}', 'updateStatus')->name('updateStatus');
            });

        Route::prefix('orderitem')
            ->name('orderitem.')
            ->controller(OrderItemController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
            });

        Route::prefix('topic')
            ->name('topic.')
            ->controller(TopicController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/delete/{id}', 'destroy')->name('destroy');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');

            });

        Route::prefix('menu')
            ->name('menu.')
            ->controller(MenuController::class)
            ->middleware('roles:1')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/store', 'store')->name('store');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/update/{id}', 'update')->name('update');
                Route::delete('/delete/{id}', 'destroy')->name('destroy');
                Route::get('/trash', 'trash')->name('trash');
                Route::patch('/restore/{id}', 'restore')->name('restore');
                Route::delete('/force-delete/{id}', 'forceDelete')->name('forceDelete');
            });
    });
});