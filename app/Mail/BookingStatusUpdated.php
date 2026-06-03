<?php

namespace App\Mail;

use App\Models\AppointmentBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $reason;

    public function __construct(AppointmentBooking $booking, $reason = null)
    {
        $this->booking = $booking;
        $this->reason = $reason;
    }

    public function build()
    {
        $subject = 'Your Booking Status Has Been Updated';
        if ($this->booking->status === 'completed') {
            $subject = 'Your Appointment Is Now Completed';
        } elseif ($this->booking->status === 'not_completed') {
            $subject = 'Update Regarding Your Appointment';
        }

        return $this->subject($subject)
                    ->markdown('emails.bookings.status_updated'); // Create this view
    }
}