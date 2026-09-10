<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Pelanggan\AddressController as PelangganAddressController;
use App\Http\Controllers\Pelanggan\OrderController as PelangganOrderController;
use App\Http\Controllers\Pelanggan\PaymentController as PelangganPaymentController;
use App\Http\Controllers\Pemilik\ActivityLogController as PemilikActivityLogController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    [PublicController::class, 'home']
)->name('home');

Route::get(
    '/about',
    [PublicController::class, 'about']
)->name('about');

Route::get(
    '/products',
    [PublicController::class, 'products']
)->name('products');

Route::get(
    '/products/{slug}',
    [PublicController::class, 'productDetail']
)->name('products.detail');

Route::get(
    '/gallery',
    [PublicController::class, 'gallery']
)->name('gallery');

Route::get(
    '/articles',
    [PublicController::class, 'articles']
)->name('articles');

Route::get(
    '/articles/{slug}',
    [PublicController::class, 'articleDetail']
)->name('articles.detail');

Route::get(
    '/contact',
    [PublicController::class, 'contact']
)->name('contact');

Route::get(
    '/help',
    [PublicController::class, 'help']
)->name('help');

Route::post(
    '/midtrans/notification',
    [MidtransWebhookController::class, 'handle']
)->name('midtrans.notification');

Route::middleware([
    'auth',
    'role:pelanggan',
])->group(function () {
    Route::get(
        '/cart',
        [CartController::class, 'index']
    )->name('cart.index');

    Route::post(
        '/cart/items',
        [CartController::class, 'store']
    )->name('cart.items.store');

    Route::patch(
        '/cart/items/{cartItem}',
        [CartController::class, 'update']
    )->name('cart.items.update');

    Route::delete(
        '/cart/items/{cartItem}',
        [CartController::class, 'destroy']
    )->name('cart.items.destroy');

    Route::delete(
        '/cart',
        [CartController::class, 'clear']
    )->name('cart.clear');

    Route::get(
        '/checkout',
        [CheckoutController::class, 'index']
    )->name('checkout.index');

    Route::post(
        '/checkout',
        [CheckoutController::class, 'store']
    )
        ->middleware('verified')
        ->name('checkout.store');
});

Route::get(
    '/language/{locale}',
    function (string $locale) {
        $supportedLocales = [
            'id',
            'en',
            'es',
            'de',
            'ja',
            'ar',
        ];

        abort_unless(
            in_array(
                $locale,
                $supportedLocales,
                true
            ),
            404
        );

        session([
            'locale' => $locale,
        ]);

        App::setLocale(
            $locale
        );

        $user = Auth::user();

        if ($user instanceof User) {
            $user->update([
                'locale' => $locale,
            ]);
        }

        return back();
    }
)->name('language.switch');

Route::get(
    '/dashboard',
    function () {
        $user = Auth::user();

        return match ($user?->role) {
            'admin' => redirect()->route(
                'admin.dashboard'
            ),

            'pemilik' => redirect()->route(
                'pemilik.dashboard'
            ),

            'pelanggan' => redirect()->route(
                'home'
            ),

            default => redirect()->route(
                'home'
            ),
        };
    }
)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware([
    'auth',
    'role:admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get(
            '/dashboard',
            function () {
                return view(
                    'admin.dashboard'
                );
            }
        )->name('dashboard');

        Route::resource(
            'products',
            AdminProductController::class
        )->except([
            'show',
        ]);

        Route::resource(
            'categories',
            AdminCategoryController::class
        )->except([
            'show',
        ]);

        Route::resource(
            'galleries',
            AdminGalleryController::class
        )->except([
            'show',
        ]);

        Route::resource(
            'articles',
            AdminArticleController::class
        )->except([
            'show',
        ]);

        Route::resource(
            'stocks',
            AdminStockController::class
        )->only([
            'index',
            'edit',
            'update',
        ]);

        Route::resource(
            'orders',
            AdminOrderController::class
        )->only([
            'index',
            'show',
            'update',
        ]);

        Route::patch(
            'orders/{order}/payment',
            [
                AdminOrderController::class,
                'updatePayment',
            ]
        )->name(
            'orders.payment.update'
        );

        Route::resource(
            'users',
            AdminUserController::class
        )->except([
            'show',
        ]);

        Route::get(
            'reports',
            [
                ReportController::class,
                'index',
            ]
        )->name(
            'reports.index'
        );

        Route::get(
            'reports/print',
            [
                ReportController::class,
                'print',
            ]
        )->name(
            'reports.print'
        );
    });

Route::middleware([
    'auth',
    'role:pemilik',
])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {
        Route::get(
            '/dashboard',
            [
                PemilikDashboardController::class,
                'index',
            ]
        )->name(
            'dashboard'
        );

        Route::get(
            '/reports',
            [
                ReportController::class,
                'index',
            ]
        )->name(
            'reports.index'
        );

        Route::get(
            '/reports/print',
            [
                ReportController::class,
                'print',
            ]
        )->name(
            'reports.print'
        );

        Route::get(
            '/activities',
            [
                PemilikActivityLogController::class,
                'index',
            ]
        )->name(
            'activities.index'
        );

        Route::get(
            '/activities/{activityLog}',
            [
                PemilikActivityLogController::class,
                'show',
            ]
        )->name(
            'activities.show'
        );
    });

Route::middleware([
    'auth',
    'role:pelanggan',
])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {
        Route::get(
            '/dashboard',
            function () {
                return redirect()->route(
                    'home'
                );
            }
        )->name(
            'dashboard'
        );

        Route::get(
            '/orders',
            [
                PelangganOrderController::class,
                'index',
            ]
        )->name(
            'orders.index'
        );

        Route::get(
            '/orders/{order}',
            [
                PelangganOrderController::class,
                'show',
            ]
        )->name(
            'orders.show'
        );

        Route::patch(
            '/orders/{order}/cancel',
            [
                PelangganOrderController::class,
                'cancel',
            ]
        )->name(
            'orders.cancel'
        );

        Route::post(
            '/orders/{order}/payment',
            [
                PelangganPaymentController::class,
                'store',
            ]
        )
            ->middleware('verified')
            ->name(
                'payments.store'
            );

        Route::get(
            '/addresses',
            [
                PelangganAddressController::class,
                'index',
            ]
        )->name(
            'addresses.index'
        );

        Route::post(
            '/addresses',
            [
                PelangganAddressController::class,
                'store',
            ]
        )->name(
            'addresses.store'
        );

        Route::patch(
            '/addresses/{address}',
            [
                PelangganAddressController::class,
                'update',
            ]
        )->name(
            'addresses.update'
        );

        Route::patch(
            '/addresses/{address}/default',
            [
                PelangganAddressController::class,
                'setDefault',
            ]
        )->name(
            'addresses.default'
        );

        Route::delete(
            '/addresses/{address}',
            [
                PelangganAddressController::class,
                'destroy',
            ]
        )->name(
            'addresses.destroy'
        );
    });

Route::middleware('auth')
    ->group(function () {
        Route::get(
            '/profile',
            [
                ProfileController::class,
                'edit',
            ]
        )->name(
            'profile.edit'
        );

        Route::patch(
            '/profile',
            [
                ProfileController::class,
                'update',
            ]
        )->name(
            'profile.update'
        );

        Route::delete(
            '/profile',
            [
                ProfileController::class,
                'destroy',
            ]
        )->name(
            'profile.destroy'
        );

        Route::get(
            '/notifications',
            [
                NotificationController::class,
                'index',
            ]
        )->name(
            'notifications.index'
        );

        Route::patch(
            '/notifications/read-all',
            [
                NotificationController::class,
                'markAllAsRead',
            ]
        )->name(
            'notifications.read-all'
        );

        Route::patch(
            '/notifications/{notification}/read',
            [
                NotificationController::class,
                'markAsRead',
            ]
        )->name(
            'notifications.read'
        );
    });

require __DIR__.'/auth.php';