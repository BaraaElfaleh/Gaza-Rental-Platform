<?php
use App\Http\Controllers\Admin\AddressController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Language switch
Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['ar', 'en']);

// Public pages
Route::get('/', function () {
    return view('public.home', ['sliders' => \App\Models\Slider::latest('id')->take(5)->get()]);
});
Route::view('/properties', 'public.properties.index');
Route::view('/properties/{id}', 'public.properties.show');
Route::view('/about', 'public.about');
Route::view('/contact', 'public.contact');
Route::view('/assistant', 'public.assistant');

// Authentication
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::view('/forgot-password', 'auth.forgot-password');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Tenant pages
Route::middleware(['auth', 'role:tenant'])->group(function () {
    Route::view('/tenant', 'tenant.dashboard');
    Route::view('/tenant/bookings', 'tenant.bookings');
    Route::view('/tenant/booking/{id}', 'tenant.booking-show');
    Route::view('/tenant/payments', 'tenant.payments');
    Route::view('/tenant/favorites', 'tenant.favorites');
    Route::view('/tenant/reviews', 'tenant.reviews');
    Route::view('/tenant/profile', 'tenant.profile');
});

// Landlord pages
Route::middleware(['auth', 'role:landlord'])->group(function () {
    Route::view('/landlord', 'landlord.dashboard');
    Route::view('/landlord/properties', 'landlord.properties.index');
    Route::view('/landlord/properties/create', 'landlord.properties.create');
    Route::view('/landlord/properties/{id}/edit', 'landlord.properties.edit');
    Route::view('/landlord/bookings', 'landlord.bookings');
    Route::view('/landlord/pricing', 'landlord.pricing');
    Route::view('/landlord/promotions', 'landlord.promotions');
    Route::view('/landlord/ads', 'landlord.ads');
    Route::view('/landlord/reviews', 'landlord.reviews');
    Route::view('/landlord/profile', 'landlord.profile');
});

// Admin pages
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::resource('cities', CityController::class)->except('show')->names('admin.cities');
        Route::resource('addresses', AddressController::class)->except('show')->names('admin.addresses');

        Route::resource('users', UserController::class)->only(['index', 'edit', 'update'])->names('admin.users');

        Route::resource('sliders', SliderController::class)->except('show')->names('admin.sliders');

        Route::view('/', 'admin.dashboard');
        foreach (['properties','bookings','payments','services','agents','contacts','reports','settings'] as $page) {
            Route::view('/'.$page, 'admin.'.$page);
        }
    });
});

