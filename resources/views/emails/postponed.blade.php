<!DOCTYPE html>
<html>
<head>
    <title>Booking Postponed</title>
</head>
<body>
    <h1>Hello, {{ $booking->customer_name }}!</h1>
    
    <p>This is to inform you that your booking has been **postponed**.</p>
    
    @if($reason)
        <p>Reason for postponement: **{{ $reason }}**</p>
    @endif
    
    <p>Your new booking details are:</p>
    <ul>
        <li>New Date: **{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}**</li>
        <li>New Slot: **{{ $booking->slot }}**</li>
    </ul>
    
    <p>We apologize for any inconvenience this may have caused. We look forward to seeing you at the new time.</p>
    
    <p>Sincerely,</p>
    <p>The {{ config('app.name') }} Team</p>
</body>
</html>