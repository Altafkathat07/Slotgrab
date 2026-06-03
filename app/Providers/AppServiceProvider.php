<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\AppointmentBooking;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ✅ Global Setting share
        View::share('setting', Setting::first());

        // ✅ New Bookings + Count share only for header-business.blade.php
        View::composer('layouts.partials.header-business', function ($view) {
            $newBookings = collect();   // default empty collection
            $newBookingsCount = 0;

            if (Auth::check() && Auth::user()->role === 'business') {
                $businessId = Auth::id();

                // Sirf aaj ki new bookings fetch
                $newBookings = AppointmentBooking::where('business_id', $businessId)
                    ->whereDate('created_at', Carbon::today())
                    ->latest()
                    ->take(5) // sirf last 5 dikhane ke liye
                    ->get();

                $newBookingsCount = $newBookings->count();
            }

            // Blade me dono variable bhej do
            $view->with(compact('newBookings', 'newBookingsCount'));
        });
    }
}
