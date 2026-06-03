<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessAvailability;
use App\Models\BlockedDate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
class AvailabilityController extends Controller
{
  public function index()
{
    $business_id = Auth::id();

    // Ab weekly template ke liye group karna hai
  $availabilities = BusinessAvailability::where('business_id', $business_id)
    ->select('day_of_week', 'start_time', 'end_time', 'slot_duration', 'status')
    ->groupBy('day_of_week', 'start_time', 'end_time', 'slot_duration', 'status')
    ->get()
    ->groupBy('day_of_week');


    $weekly_schedule = [];
    $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
    foreach ($days as $day) {
        $weekly_schedule[$day] = $availabilities->get($day, collect());
    }

    $blocked_dates = BlockedDate::where('business_id', $business_id)
        ->where('date', '>=', now()->toDateString())
        ->orderBy('date', 'asc')
        ->get();

    return view('business.time-slots.index', compact('weekly_schedule', 'blocked_dates'));
}


public function updateWeeklySchedule(Request $request)
{
     $request->validate([
        'g-recaptcha-response' => 'required',
        'schedule'             => 'array',
    ]);
    // 🔐 Step 1: Captcha verify with Google API
    $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret'   => env('RECAPTCHA_SECRET_KEY'),
        'response' => $request->input('g-recaptcha-response'),
        'remoteip' => $request->ip(),
    ]);

    $result = $response->json();

    if (empty($result['success']) || $result['success'] !== true) {
        return response()->json([
            'success' => false,
            'message' => 'Captcha verification failed. Please try again.'
        ], 422);
    }

    // ✅ Step 2: Proceed with schedule update
    $schedule = $request->input('schedule', []);
    $businessId = Auth::id();

    $startDate = now()->startOfDay();
    $endDate = now()->addYear()->endOfDay();

    BusinessAvailability::where('business_id', $businessId)
        ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
        ->delete();

    $currentDate = $startDate->copy();
    while ($currentDate->lte($endDate)) {
        $dayName = strtolower($currentDate->format('l')); // monday, tuesday...

        if (!empty($schedule[$dayName])) {
            foreach ($schedule[$dayName] as $slot) {
                if (!empty($slot['start']) && !empty($slot['end'])) {
                    BusinessAvailability::create([
                        'business_id'   => $businessId,
                        'day_of_week'   => $dayName,
                        'date'          => $currentDate->toDateString(),
                        'start_time'    => $slot['start'],
                        'end_time'      => $slot['end'],
                        'slot_duration' => (int) $request->input('slot_duration', 15),
                        'status'        => 1,
                    ]);
                }
            }
        }

        $currentDate->addDay(); // Next din
    }

    return response()->json([
        'success' => true,
        'message' => 'Yearly schedule updated successfully'
    ]);
}






    public function storeBlockedDate(Request $request)
    {
        $request->validate([
            'date_to_block' => 'required|date|after_or_equal:today',
        ]);

        BlockedDate::create([
            'business_id' => Auth::id(),
            'date' => $request->date_to_block,
        ]);

        return back()->with('success', 'Date has been blocked successfully.');
    }

public function toggleStatus($id)
{
    $slot = BusinessAvailability::findOrFail($id);
    $slot->status = $slot->status == 1 ? 0 : 1;
    $slot->save();

    return response()->json([
        'success' => true,
        'status' => $slot->status == 1 ? 'Active' : 'Blocked'
    ]);
}



    public function destroyBlockedDate($id)
    {
        $blockedDate = BlockedDate::where('business_id', Auth::id())->findOrFail($id);
        $blockedDate->delete();
        
        return back()->with('success', 'Date has been unblocked successfully.');
    }
}
