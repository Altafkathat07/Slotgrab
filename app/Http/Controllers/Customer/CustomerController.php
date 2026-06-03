<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\AppointmentBooking;
use App\Models\User;
use Carbon\Carbon;


class CustomerController extends Controller
{
    public function dashboard()
    {
        return view('customer.dashboard');
    }

    public function profile()
    {
        $user = Auth::user();
        
        // count total bookings for this customer
        $totalBookings = AppointmentBooking::where('customer_email', $user->email)->count();
        $bookings = AppointmentBooking::where('customer_email', $user->email)->latest()->get();

        return view('customer.profile', compact('user', 'totalBookings', 'bookings'));
    }

    /**
     * Update personal information
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'address'    => 'nullable|string|max:255',
        ]);

        $user->name = $request->first_name . ' ' . $request->last_name;
        $user->address = $request->address;
        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update profile image
     */
    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user = Auth::user();

        // delete old image if exists
        if ($user->profile_image && file_exists(public_path($user->profile_image))) {
            unlink(public_path($user->profile_image));
        }

        $file = $request->file('profile_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = 'uploads/profile/' . $filename;

        // move file to public/uploads/profile
        $file->move(public_path('uploads/profile'), $filename);

        $user->profile_image = $path;
        $user->save();

        return back()->with('success', 'Profile picture updated successfully.');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed', // confirmed => check with new_password_confirmation
        ]);

        $user = Auth::user();

        // Check old password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password does not match our records.']);
        }

        // Save new password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
    
    public function cancelBooking($id)
{
    $booking = AppointmentBooking::findOrFail($id);

    // User apni booking hi cancel kar sake
    if ($booking->customer_email !== Auth::user()->email) {
        abort(403, 'Unauthorized action.');
    }

    // Slot ka start time nikalna
    $slotStart = Carbon::parse($booking->booking_date . ' ' . explode('-', $booking->slot)[0]);

    // Abhi ka time
    $now = Carbon::now();

    // Cancel sirf slot ke start time se 10 min pehle tak hi allowed
    if ($now->gt($slotStart->subMinutes(10))) {
        return back()->with('error', 'Booking cannot be cancelled within 10 minutes of the slot.');
    }

    $booking->update([
        'status' => 'cancelled',
        'cancelled_at' => now(),
    ]);

    return back()->with('success', 'Booking cancelled successfully.');
}

public function markAttended($id)
{
    $booking = AppointmentBooking::findOrFail($id);

    if ($booking->customer_email !== Auth::user()->email) {
        abort(403, 'Unauthorized action.');
    }

    $booking->update(['attended' => true]);

    return back()->with('success', 'Booking marked as attended.');
}

}
