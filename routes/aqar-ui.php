<?php
use Illuminate\Support\Facades\Route;

// Language switch
Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['ar', 'en']);

// Public pages
Route::view('/', 'public.home');
Route::view('/properties', 'public.properties.index');
Route::view('/properties/{id}', 'public.properties.show');
Route::view('/about', 'public.about');
Route::view('/contact', 'public.contact');
Route::view('/assistant', 'public.assistant');
Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');
Route::view('/forgot-password', 'auth.forgot-password');

// Tenant demo pages
Route::view('/tenant', 'tenant.dashboard');
Route::view('/tenant/bookings', 'tenant.bookings');
Route::view('/tenant/booking/{id}', 'tenant.booking-show');
Route::view('/tenant/payments', 'tenant.payments');
Route::view('/tenant/favorites', 'tenant.favorites');
Route::view('/tenant/reviews', 'tenant.reviews');
Route::view('/tenant/profile', 'tenant.profile');

// Landlord demo pages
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

// Admin demo pages
Route::prefix('admin')->group(function () {
    Route::view('/', 'admin.dashboard');
    foreach (['properties','users','bookings','payments','cities','services','agents','contacts','reports','settings'] as $page) {
        Route::view('/'.$page, 'admin.'.$page);
    }
});
