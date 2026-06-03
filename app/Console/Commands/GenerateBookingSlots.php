<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BusinessAvailability;
use App\Models\BookingSlot;
use Carbon\Carbon;

class GenerateBookingSlots extends Command
{
    protected $signature = 'slots:generate {days=30}';
    protected $description = 'Generate booking slots from business availabilities for next N days';

    public function handle()
    {
        $days = (int) $this->argument('days');

        $availabilities = BusinessAvailability::all();
        $today = Carbon::today();

        foreach ($availabilities as $availability) {
            for ($i = 0; $i < $days; $i++) {
                $date = $today->copy()->addDays($i);
                if (strtolower($date->format('l')) !== strtolower($availability->day_of_week)) {
                    continue;
                }

                $start = Carbon::parse($availability->start_time);
                $end = Carbon::parse($availability->end_time);
                $duration = (int) $availability->slot_duration;

                while ($start->lt($end)) {
                    $slotEnd = $start->copy()->addMinutes($duration);
                    if ($slotEnd->gt($end))
                        break;

                    try {
                        BookingSlot::firstOrCreate([
                            'business_id' => $availability->business_id,
                            'date' => $date->format('Y-m-d'),
                            'start_time' => $start->format('H:i:s'),
                        ], [
                            'end_time' => $slotEnd->format('H:i:s'),
                            'is_booked' => false
                        ]);
                    } catch (\Exception $e) {
                        // unique constraint may throw - ignore duplicates
                    }

                    $start = $slotEnd;
                }
            }
        }

        $this->info("Slots generated for next {$days} days.");
    }
}
