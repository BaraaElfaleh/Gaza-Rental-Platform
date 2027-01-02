<?php
use App\Http\Controllers\Admin\AddressController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Slider;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Models\City;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Tenant\BookingController as TenantBookingController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Tenant\PaymentController as TenantPaymentController;

// Language switch
Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['ar', 'en']);

// Public pages
Route::get('/', function () {
    return view('public.home', [
        'sliders' => Slider::latest('id')->take(5)->get(),
        'properties' => Property::with('address.city', 'prices')->where('status', 'available')->latest('id')->take(4)->get(),
    ]);
});
Route::get('/properties', function (Request $request) {
    $query = Property::with('address.city', 'prices')->where('status', 'available');
    if ($q = $request->string('q')->trim()->value()) $query->where('title', 'like', "%{$q}%");
    if ($type = $request->query('type')) $query->where('property_type', $type);
    if ($city = $request->query('city')) $query->whereHas('address.city', fn ($c) => $c->where('code', $city));
    if ($period = $request->query('period')) $query->whereHas('prices', fn ($p) => $p->where('rental_period', $period));
    return view('public.properties.index', [
        'properties' => $query->latest('id')->paginate(9)->withQueryString(),
        'cities' => City::orderBy('city_name')->get(),
    ]);
});
Route::get('/properties/{id}', function (int $id) {
    return view('public.properties.show', [
        'property' => Property::with('address.city', 'prices')->where('status', 'available')->findOrFail($id),
    ]);
});
Route::view('/about', 'public.about');
Route::view('/contact', 'public.contact');
Route::view('/assistant', 'public.assistant');

// Authentication
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Own account, any role
Route::middleware('auth')->group(function () {
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'password']);
});

// Tenant pages
Route::middleware(['auth', 'role:tenant'])->group(function () {
    Route::view('/tenant', 'tenant.dashboard');
    Route::get('/tenant/bookings', [TenantBookingController::class, 'index']);
    Route::get('/tenant/properties/{id}/book', [TenantBookingController::class, 'create']);
    Route::post('/tenant/properties/{id}/book', [TenantBookingController::class, 'store']);
    Route::get('/tenant/booking/{id}', [TenantBookingController::class, 'show']);
    Route::get('/tenant/payments', [TenantPaymentController::class, 'index']);
    Route::view('/tenant/favorites', 'tenant.favorites');
    Route::view('/tenant/reviews', 'tenant.reviews');
    Route::get('/tenant/profile', [ProfileController::class, 'edit']);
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
    Route::get('/landlord/profile', [ProfileController::class, 'edit']);
});

// Admin pages
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::resource('cities', CityController::class)->except('show')->names('admin.cities');
        Route::resource('addresses', AddressController::class)->except('show')->names('admin.addresses');

        Route::resource('users', UserController::class)->only(['index', 'edit', 'update'])->names('admin.users');

        Route::resource('sliders', SliderController::class)->except('show')->names('admin.sliders');

        Route::resource('services', ServiceController::class)->names('admin.services');
        Route::resource('bookings', BookingController::class)->except(['create', 'store'])->names('admin.bookings');
        Route::resource('payments', PaymentController::class)->only(['index', 'show', 'edit', 'update'])->names('admin.payments');

        Route::view('/', 'admin.dashboard');
        foreach (['properties','agents','contacts','reports','settings'] as $page) {
            Route::view('/'.$page, 'admin.'.$page);
        }
        
    });
});
Route::view('/dash', 'layouts.dashboard');