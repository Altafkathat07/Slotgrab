<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookingSlot;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // show slots for business by date
    public function slots(Request $request, $businessId)
    {
        $date = $request->query('date', date('Y-m-d'));
        $slots = BookingSlot::where('business_id', $businessId)
            ->where('date', $date)
            ->orderBy('start_time')
            ->get();

        return view('customer.slots.index', compact('slots', 'date', 'businessId'));
    }

    public function availableSlots(Request $request, $businessId)
{
    $date = $request->get('date', now()->toDateString());

    // Get slots for this business & date
    $slots = BusinessAvailability::where('business_id', $businessId)
        ->whereDate('date', $date)
        ->get()
        ->map(function ($slot) use ($date) {
            $slot->is_past = false;

            // Agar aaj ka din hai aur abhi ka time slot ke end_time se bada hai → past slot
            if ($date == now()->toDateString() && now()->gt(\Carbon\Carbon::parse($slot->end_time))) {
                $slot->is_past = true;
            }

            return $slot;
        });

    return view('customer.slots', compact('slots', 'date', 'businessId'));
}


    // book a slot
    public function book(Request $request)
    {
        $request->validate([
            'slot_id' => 'required|integer',
            'notes' => 'nullable|string|max:500'
        ]);

        $slotId = $request->slot_id;
        $userId = Auth::id();

        DB::beginTransaction();
        try {
            // re-check slot availability within transaction
            $slot = BookingSlot::where('id', $slotId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($slot->is_booked) {
                DB::rollBack();
                return back()->withErrors(['Slot already booked. Please choose another slot.']);
            }

            $slot->is_booked = true;
            $slot->booked_by = $userId;
            $slot->save();

            Booking::create([
                'booking_slot_id' => $slot->id,
                'customer_id' => $userId,
                'notes' => $request->notes,
            ]);

            DB::commit();
            return back()->with('success', 'Slot booked successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['Something went wrong: ' . $e->getMessage()]);
        }
    }
}

