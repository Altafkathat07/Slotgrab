<?php

use Illuminate\Support\Facades\Route;

// Frontend Controllers
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Auth\BusinessRegisterController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\CategoryManagementController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\FeaturesBusiness;

// Business Controllers
use App\Http\Controllers\Business\BusinessController;
use App\Http\Controllers\Business\AvailabilityController;

// Customer Controllers
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\BookingController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Yahan par aapke application ke saare web routes define hote hain.
|
*/

//=======================================================================
// FRONTEND ROUTES (For Guests and All Users)
//=======================================================================
// Yeh woh routes hain jinhe koi bhi access kar sakta hai (login zaroori nahi).


    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

    // Business Registration
    Route::get('/business-register', [BusinessRegisterController::class, 'create'])->name('business.register');
    Route::post('/business-register', [BusinessRegisterController::class, 'store'])->name('business.store');
    Route::get('/get-subcategories/{category_id}', [BusinessRegisterController::class, 'getSubcategories'])->name('get.subcategories');

  
    Route::post('/booking/store', [HomeController::class, 'store'])->name('booking.store')->middleware('auth');;
    Route::get('/category/{id}', [HomeController::class, 'showCategoryBusiness'])->name('category.show');



//=======================================================================
// AUTHENTICATION ROUTES
//=======================================================================
// Yeh command login, register, password reset aur email verification ke saare routes bana deti hai.
Auth::routes(['verify' => true]);




//=======================================================================
// ADMIN ROUTES
//=======================================================================
// Yeh saare routes sirf 'admin' role wale users ke liye hain jinka email verified hai.
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AdminController::class, 'showChangePasswordForm'])->name('password.form');
    Route::put('/change-password', [AdminController::class, 'updatePassword'])->name('password.update');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/customers', [UserManagementController::class, 'customers'])->name('customers');
        Route::get('/businesses', [UserManagementController::class, 'businesses'])->name('businesses');
        Route::get('/business/{user}', [UserManagementController::class, 'showBusiness'])->name('business.show');
        Route::get('/business/{id}/details', [AdminController::class, 'businessDetails'])->name('business.details');
        Route::get('/customer/{user}', [UserManagementController::class, 'showCustomer'])->name('customer.show');
        Route::put('/{user}/update-status', [UserManagementController::class, 'updateStatus'])->name('updateStatus');
    });

    // Category Management
    Route::resource('categories', CategoryManagementController::class)->except(['show']);
    Route::resource('subcategories', SubCategoryController::class)->except(['show']);

    // Settings
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Featured Business & Category
    Route::get('/feature-business', [FeaturesBusiness::class, 'featureBusiness'])->name('feature');
    Route::post('/feature-business/update', [FeaturesBusiness::class, 'updateFeatured'])->name('businesses.updateFeatured');
    Route::get('/feature-category', [FeaturesBusiness::class, 'featureCategory'])->name('feature.category');
    Route::post('/feature-category/update', [FeaturesBusiness::class, 'updateFeaturedCategory'])->name('businesses.updateFeaturedCategory');
});


//=======================================================================
// BUSINESS ROUTES
//=======================================================================
// Yeh saare routes sirf 'business' role wale users ke liye hain jinka email verified hai.
Route::middleware(['auth', 'verified', 'role:business'])
    ->prefix('business')
    ->name('business.')
    ->group(function () {
    Route::get('/dashboard', [BusinessController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [BusinessController::class, 'profile'])->name('profile.index');
    Route::get('/users-booking', [BusinessController::class, 'bookingSlots'])->name('booking');
    Route::put('/booking/{id}/status', [BusinessController::class, 'updateStatus'])->name('booking.updateStatus');

    // Availability & Time Slots
    Route::get('/time-slots', [AvailabilityController::class, 'index'])->name('time-slots.index');
    Route::post('/time-slots', [AvailabilityController::class, 'store'])->name('time-slots.store');
    Route::delete('/time-slots/{id}', [AvailabilityController::class, 'destroy'])->name('time-slots.destroy');
    Route::post('/time-slots/update', [AvailabilityController::class, 'updateWeeklySchedule'])->name('time-slots.update');
    Route::post('/availability/status-toggle/{id}', [AvailabilityController::class, 'toggleStatus'])->name('availability.status.toggle');

    // Block/Unblock Dates
    Route::post('/time-slots/block-date', [AvailabilityController::class, 'storeBlockedDate'])->name('time-slots.block-date');
    Route::delete('/time-slots/unblock-date/{id}', [AvailabilityController::class, 'destroyBlockedDate'])->name('time-slots.unblock-date');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/business-slots/{id}', [HomeController::class, 'show'])->name('business.show');
        Route::get('/', [HomeController::class, 'index'])->name('home');
});


// Yeh saare routes sirf 'customer' role wale users ke liye hain jinka email verified hai.
Route::middleware(['auth', 'verified', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    
    
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
    Route::get('/businesses/{businessId}/slots', [BookingController::class, 'slots'])->name('business.slots');
    Route::post('/bookings', [BookingController::class, 'book'])->name('bookings.store');


    Route::get('profile', [CustomerController::class, 'profile'])->name('profile');
    Route::post('profile/update', [CustomerController::class, 'updateProfile'])->name('updateProfile');
    Route::post('profile/image', [CustomerController::class, 'updateProfileImage'])->name('updateProfileImage');
    Route::post('profile/password', [CustomerController::class, 'updatePassword'])->name('updatePassword');
    
    Route::post('/booking/{id}/cancel', [CustomerController::class, 'cancelBooking'])->name('booking.cancel');
Route::post('/booking/{id}/attend', [CustomerController::class, 'markAttended'])->name('booking.attend');

});



