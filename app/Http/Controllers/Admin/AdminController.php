<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\AppointmentBooking;
    use App\Models\BusinessVisit;
    use Carbon\Carbon;
use App\Models\Business;
    
class AdminController extends Controller
{
    //
public function dashboard()
{
    $year = request()->get('year', Carbon::now()->year); // default current year

    // Monthly Bookings data
    $monthlyBookings = AppointmentBooking::selectRaw('MONTH(booking_date) as month, COUNT(*) as total')
        ->whereYear('booking_date', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month');

    // Pure 12 months ka array banate hain
    $bookingsData = [];
    for ($m = 1; $m <= 12; $m++) {
        $bookingsData[] = $monthlyBookings[$m] ?? 0;
    }

    // Counts (for right cards)
    $totalBookings = AppointmentBooking::count();
    $monthBookings = AppointmentBooking::whereMonth('booking_date', Carbon::now()->month)
        ->whereYear('booking_date', Carbon::now()->year)
        ->count();
    $todayBookings = AppointmentBooking::whereDate('booking_date', Carbon::today())->count();

    return view('admin.dashboard', [
        'year' => $year,
        'bookingsData' => json_encode($bookingsData),
        'totalBookings' => $totalBookings,
        'monthBookings' => $monthBookings,
        'todayBookings' => $todayBookings,
    ]);
}

    public function profile()
    {
        $admin = auth()->user(); // current logged-in admin
        return view('admin.profile', compact('admin'));
    }



    public function updateProfile(Request $request)
    {
        $admin = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id
        ]);


        // ✅ Proceed to update
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];


        $admin->save();

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }
    public function showChangePasswordForm()
    {
        return view('admin.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }
    
public function businessDetails(Request $request, $id)
{
    // Find the business
    $business = Business::findOrFail($id);

    // Start bookings query
    $query = AppointmentBooking::where('business_id', $id);

    // Status filter
    if ($request->filled('status') && $request->status != 'all') {
        $query->where('status', $request->status);
    }

    // Search filter
    if ($request->filled('search')) {
        $query->where('customer_name', 'like', '%' . $request->search . '%');
    }

    // Date range filter
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    if ($request->filled('created_at')) {
        $query->whereDate('date', '<=', $request->end_date);
    }

    // Paginate
    $bookings = $query->latest()->paginate(10)->withQueryString();

    return view('admin.business-details', compact('business', 'bookings'));
}






}
