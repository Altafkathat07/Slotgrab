<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Business;
use App\Models\Setting;
use App\Models\User;
use App\Models\BusinessAvailability;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Mail\BookingConfirmationMail;
use App\Mail\NewBookingNotificationMail;
use Illuminate\Support\Facades\Mail;
use App\Models\AppointmentBooking;
use App\Models\BusinessVisit;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
public function index()
{
    // ✅ sab active categories (Popular Categories ke liye)
   $allCategories = Category::where('status', 'active')
    ->where('featured', 1)
    ->get();


    // ✅ sirf featured categories jisme approved + featured businesses hain -> limit 4
    $categoriesWithBusiness = Category::where('status', 'active')
        ->where('featured', 1) // <-- sirf featured categories
        ->whereHas('businesses', function($q) {
            $q->where('users.status', 'approved') // sirf approved
              ->where('users.featured', 1)        // sirf featured users
              ->where('users.role', 'business');  // sirf business role
        })
        ->with(['businesses' => function($q) {
            $q->where('users.status', 'approved')
              ->where('users.featured', 1)
              ->where('users.role', 'business');
        }])
        ->take(4)
        ->get();

    $setting = Setting::first();

    return view('frontend.home', compact('setting', 'allCategories', 'categoriesWithBusiness'));
}



public function show($id, Request $request)
{
    $today = Carbon::today();
    $maxDate = $today->copy()->addDays(7);

    // Agar GET me date ya POST me booking_date aaye to handle karo
    $selectedDate = $request->input('booking_date', $request->input('date', now()->toDateString()));

    // ✅ Ensure date is valid & within range
    $selectedDate = Carbon::parse($selectedDate);
    if ($selectedDate->lt($today)) {
        $selectedDate = $today;
    } elseif ($selectedDate->gt($maxDate)) {
        $selectedDate = $maxDate;
    }

    $business = Business::with('category', 'subCategory')->findOrFail($id);
    $dayOfWeek = strtolower($selectedDate->format('l')); // user-selected day

    // Business Visit Log
    BusinessVisit::create([
        'business_id' => $business->id,
        'ip_address'  => $request->ip(),
        'user_agent'  => $request->header('User-Agent'),
    ]);

    // ✅ Ab user-selected date ke hisaab se slots nikalenge
    $todayDate = $selectedDate->toDateString();
    $dayOfWeek = strtolower($selectedDate->format('l')); 

    $slotsData = BusinessAvailability::where('business_id', $id)
        ->where('day_of_week', $dayOfWeek)
        ->whereDate('date', $todayDate) 
        ->where('status', 1)
        ->orderBy('start_time', 'asc')
        ->get();

    // Booked slots
   // Booked slots (only pending/confirmed considered)
$bookedSlots = AppointmentBooking::where('business_id', $business->id)
    ->whereDate('booking_date', $selectedDate->toDateString())
    ->whereIn('status', ['pending', 'confirmed']) // ✅ sirf active slots
    ->pluck('slot')
    ->toArray();


    return view('frontend.show', [
        'business'      => $business,
        'slotsData'     => $slotsData,
        'selectedDate'  => $selectedDate->toDateString(),
        'bookedSlots'   => $bookedSlots,
    ]);
}









    public function services()
    {
        // Implement services listing with search and filtering
         $setting = Setting::first();
        return view('frontend.services', compact('setting'));
    }

    public function about()
    {
         $setting = Setting::first();
        return view('frontend.about', compact('setting'));
    }

    public function contact()
    {
         $setting = Setting::first();
        return view('frontend.contact', compact('setting'));
    }

public function store(Request $request)
{
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Please login to book an appointment.');
    }

    try {
        // ✅ Step 2: Validation
        $request->validate([
            'booking_date'       => 'required|date',
            'slot'               => 'required|string',
            'customer_name'      => 'required|string',
            'customer_email'     => 'required|email',
            'g-recaptcha-response' => 'required',
        ]);

        // ✅ Step 3: Captcha verify
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        if (empty($result['success']) || $result['success'] !== true) {
            return back()->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])->withInput();
        }

        // ✅ Step 3.5: Already booked check (by customer_email instead of user_id)
        $existingBooking = AppointmentBooking::where('customer_email', $request->customer_email)
            ->where('business_id', $request->business_id)
            ->where('booking_date', $request->booking_date)
            ->exists();

        if ($existingBooking) {
            return back()->with('error', 'You already have an appointment with this business on this day using this email.');
        }

        // ✅ Step 4: Create booking
        $booking = AppointmentBooking::create([
            'business_id'    => $request->business_id,
            'booking_date'   => $request->booking_date,
            'slot'           => $request->slot,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
        ]);

        // ✅ Step 5: Send emails
        Mail::to($booking->customer_email)->send(new BookingConfirmationMail($booking));
        Mail::to($booking->business->email)->send(new NewBookingNotificationMail($booking));

        return back()->with('success', 'Booking confirmed and emails sent!');

    } catch (\Illuminate\Database\QueryException $e) {
        Log::error('Booking DB Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        
        if ($e->errorInfo[1] == 1062) {
            return back()->with('error', 'You already have an appointment with this business on this day using this email.');
        }

        return back()->with('error', 'Database error occurred. Please try again later.');

    } catch (\Exception $e) {
        // Any other error
        Log::error('Booking General Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return back()->with('error', 'Something went wrong. Please try again later.');
    }
}


public function showCategoryBusiness(Request $request, $id)
{
    // Category with subcategories
    $category = Category::with('subcategories')->findOrFail($id);

    // URL se subcategory_id lena
    $subcategoryId = $request->query('subcategory_id');

    if ($subcategoryId) {
        // Specific subcategory ke businesses
        $businesses = Business::where('sub_category_id', $subcategoryId)
            ->where('status', 'approved')
            ->get();
    } else {
        // Category ki sari subcategories ke businesses
        $subIds = $category->subcategories->pluck('id')->toArray();

        $businesses = Business::whereIn('sub_category_id', $subIds)
            ->where('status', 'approved')
            ->get();
    }

    return view('frontend.category-detail', compact('category', 'businesses', 'subcategoryId'));
}




}