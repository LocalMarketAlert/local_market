<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http; // ضفنا دي هنا عشان الريكويست

Route::get('/', function () {
    $trendingProducts = \App\Models\Commodity::whereHas('prices', function ($q) {
        $q->where('status', 'approved');
    })
    ->with(['prices' => function ($q) {
        $q->where('status', 'approved');
    }])
    ->take(3)
    ->get()
    ->map(function ($product) {
        $avg = $product->prices->avg('price');
        $product->average_price = (int) round($avg);
        return $product;
    });

    $vendorCount = \App\Models\User::where('type', 'vendor')->count();
    $productCount = \App\Models\Commodity::count();
    $categoryCount = \App\Models\Category::count();

    return view('welcome', compact('trendingProducts', 'vendorCount', 'productCount', 'categoryCount'));
});


Route::middleware(['guest'])->group(function(){

    Route::get('/signup',[AuthController::class,'register'])->name('signup');
    Route::post('/save-user',[AuthController::class,'save'])->name('addUSER');
    
    // Registration OTP Verification
    Route::get('/verify-otp', function () {
        return view('auth.verify-otp');
    })->name('otp.verify.view');
    Route::post('/verify-otp', [AuthController::class, 'verifyRegistrationOtp'])->name('otp.verify.submit');

    // Forgot Password OTP flow
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password/send-otp', [AuthController::class, 'sendResetOtp'])->name('password.otp.send');
    Route::get('/verify-reset-otp', [AuthController::class, 'showVerifyResetOtp'])->name('password.verify');
    Route::post('/verify-reset-otp', [AuthController::class, 'verifyResetOtp']);
    Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('password.otp.reset');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');
    
    Route::get('/login',[AuthController::class,'login'])->name('login');
    Route::post('/login_user',[AuthController::class,'login_user'])->name('login.user');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/products', [ProductController::class, 'index'])->middleware('auth')->name('products');
Route::get('/products/{id}', [ProductController::class, 'show'])->middleware('auth')->name('products.show');
Route::post('/products/{id}/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->middleware('auth')->name('reviews.store');
Route::post('/products', [ProductController::class, 'store'])->middleware(['auth', 'active'])->name('products.store');
Route::put('/products/{id}', [ProductController::class, 'update'])->middleware(['auth', 'active'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->middleware(['auth', 'active'])->name('products.destroy');
Route::get('/api/products/search', [ProductController::class, 'searchProductNames'])->middleware('auth');
Route::get('/api/markets/search', [ProductController::class, 'searchMarketNames'])->middleware('auth');
Route::post('/prices', [App\Http\Controllers\PriceController::class, 'store'])->middleware(['auth', 'active'])->name('prices.store');
Route::get('/prices/create', [App\Http\Controllers\PriceController::class, 'create'])->middleware(['auth', 'active'])->name('prices.create');
Route::post('/categories', [CategoryController::class, 'store'])->middleware('auth')->name('categories.store');
Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->middleware('auth')->name('profile.update');
Route::get('/vendors', [App\Http\Controllers\VendorController::class, 'index'])->middleware('auth')->name('vendors');
Route::get('/product-offers', [App\Http\Controllers\CommodityController::class, 'index'])->middleware('auth')->name('product-offers.index');
Route::get('/commodities', function () {
    return redirect()->route('product-offers.index', [], 301);
});
Route::get('/favorites', [App\Http\Controllers\FavoriteController::class, 'index'])->middleware('auth')->name('favorites');
Route::post('/favorites/toggle', [App\Http\Controllers\FavoriteController::class, 'toggle'])->middleware('auth')->name('favorites.toggle');

Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->middleware('auth')->name('admin.dashboard');
Route::post('/admin/vendors/{id}/toggle', [App\Http\Controllers\AdminController::class, 'toggleVendorStatus'])->middleware('auth')->name('admin.vendors.toggle');
Route::delete('/admin/products/{id}', [App\Http\Controllers\AdminController::class, 'deleteProduct'])->middleware('auth')->name('admin.products.delete');
Route::post('/admin/products/{id}/price-range', [App\Http\Controllers\AdminController::class, 'updatePriceRange'])->middleware('auth')->name('admin.products.price-range');
Route::post('/admin/prices/{id}/approve', [App\Http\Controllers\AdminController::class, 'approvePrice'])->middleware('auth')->name('admin.prices.approve');
Route::post('/admin/prices/{id}/reject', [App\Http\Controllers\AdminController::class, 'rejectPrice'])->middleware('auth')->name('admin.prices.reject');
Route::post('/admin/alerts/mark-read', [App\Http\Controllers\AdminController::class, 'markAlertsAsRead'])->middleware('auth')->name('admin.alerts.markRead');

Route::post('/price-alerts', [App\Http\Controllers\PriceAlertController::class, 'store'])->middleware('auth')->name('price-alerts.store');
Route::delete('/price-alerts/{id}', [App\Http\Controllers\PriceAlertController::class, 'destroy'])->middleware('auth')->name('price-alerts.destroy');
Route::get('/price-alerts', [App\Http\Controllers\PriceAlertController::class, 'index'])->middleware('auth')->name('price-alerts.index');

Route::get('/profile/data', [App\Http\Controllers\ProfileController::class, 'show'])->middleware('auth')->name('profile.data');
Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->middleware('auth')->name('notifications.index');
Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->middleware('auth')->name('notifications.destroy');


// --- كود تجربة الربط مع n8n ---
Route::get('/test-n8n', function () {
    $response = Http::post('http://localhost:5678/webhook-test/b8ae1017-d1c2-4979-ad26-f0450364dac9', [
        'product_name' => 'بطيخ',
        'pending_reason' => 'new_product' 
    ]);

    return "تم إرسال الطلب إلى n8n بنجاح! روح بص على المسار دلوقتي.";
});