<!DOCTYPE html>
<html>
<head>
    <title>Booking Status Update</title>
</head>
<body>
    <h1>Hello, {{ $booking->customer_name }}!</h1>
    
    <p>This is an update regarding your booking for **{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}** at **{{ $booking->slot }}**.</p>
    
    <p>The status of your booking has been changed to: **{{ ucwords(str_replace('_', ' ', $booking->status)) }}**.</p>
    
    @if($reason)
        <p>Reason: **{{ $reason }}**</p>
    @endif
    
    <p>Thank you for your business. If you have any questions, please reply to this email.</p>
    
    <p>Sincerely,</p>
    <p>The {{ config('app.name') }} Team</p>
</body>
</html>