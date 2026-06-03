<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AppointmentBooking;
    use App\Models\BusinessVisit;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Mail;
class BusinessController extends Controller
{
    // public function dashboard()
    // {

    //     //  dd(Auth::user());
    //      $business = Auth::user();
    //     return view('business.dashboard', compact('business'));
    // }
    


public function dashboard()
{
    $businessId = Auth::user()->id; 
    $business   = Auth::user();

    // Visitors
    $totalVisitors = BusinessVisit::where('business_id', $businessId)->count();
    $todayVisitors = BusinessVisit::where('business_id', $businessId)
        ->whereDate('visited_at', Carbon::today())->count();
    $weekVisitors = BusinessVisit::where('business_id', $businessId)
        ->whereBetween('visited_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
        ->count();
    $monthVisitors = BusinessVisit::where('business_id', $businessId)
        ->whereMonth('visited_at', Carbon::now()->month)
        ->whereYear('visited_at', Carbon::now()->year)
        ->count();

    // Bookings
    $totalBookings = AppointmentBooking::where('business_id', $businessId)->count();
    $todayBookings = AppointmentBooking::where('business_id', $businessId)
        ->whereDate('booking_date', Carbon::today())->count();
    $weekBookings = AppointmentBooking::where('business_id', $businessId)
        ->whereBetween('booking_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
        ->count();
    $monthBookings = AppointmentBooking::where('business_id', $businessId)
        ->whereMonth('booking_date', Carbon::now()->month)
        ->whereYear('booking_date', Carbon::now()->year)
        ->count();

    // 🔹 New Bookings Count
    $newBookingsCount = AppointmentBooking::where('business_id', $businessId)
        ->whereDate('created_at', Carbon::today())
        ->count();

    // 🔹 New Bookings List (for notification dropdown)
    $newBookings = AppointmentBooking::where('business_id', $businessId)
        ->whereDate('created_at', Carbon::today())
        ->latest()
        ->take(10) // sirf latest 10 dikhane ke liye
        ->get();

    return view('business.dashboard', compact(
        'totalVisitors', 'todayVisitors', 'weekVisitors', 'monthVisitors',
        'totalBookings', 'todayBookings', 'weekBookings', 'monthBookings',
        'business', 'newBookingsCount', 'newBookings'
    ));
}





    public function profile()
    {
        return view('business.profile', ['user' => Auth::user()]);
    }
    
public function bookingSlots(Request $request)
{
    $businessId = Auth::id(); // current business ka id

    $query = AppointmentBooking::where('business_id', $businessId);

    // Status filter
    if ($request->filled('status') && $request->status != 'all') {
        $query->where('status', $request->status);
    }

    // Search filter (customer name/email)
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            $q->where('customer_name', 'like', "%{$searchTerm}%")
              ->orWhere('customer_email', 'like', "%{$searchTerm}%");
        });
    }

    // Date filter
    if ($request->filled('from_date')) {
        $query->whereDate('booking_date', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('booking_date', '<=', $request->to_date);
    }

    // Pagination: 10 records per page
    $bookedSlots = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

    return view('business.booking', compact('bookedSlots'));
}



public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,completed,not_completed,customer_not_arrived',
    ]);

    $booking = AppointmentBooking::findOrFail($id);
    $booking->status = $request->status;
    $booking->save();

    return back()->with('success', 'Booking status updated successfully!');
}






}