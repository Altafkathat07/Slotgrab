@extends('layouts.frontend')

@section('title', 'BookIt - Business Booking')

@push('styles')
{{-- Google Fonts - Poppins --}}
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* ----------------------------- */
    /* --- Global & Typography --- */
    /* ----------------------------- */
    body {
        background-color: #f4f7f6; /* Soothing light background */
        font-family: 'Poppins', sans-serif;
    }

    :root {
        --primary-color: #008374; /* Professional Teal/Green */
        --primary-hover: #006a5f;
        --secondary-text: #6c757d;
        --light-bg: #ffffff;
        --border-color: #dee2e6;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --success-color: #198754;
    }

    .page-container {
        margin-top: 100px !important;
        margin-bottom: 50px !important;
    }

    h1, h2, h3, h4, h5, h6 {
        font-weight: 600;
        color: #333;
    }

    /* ----------------------------- */
    /* --- Business Profile Card --- */
    /* ----------------------------- */
    .business-profile-card {
        background-color: var(--light-bg);
        border: none;
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        overflow: visible; /* Needed for the overlapping logo */
        position: sticky;
        top: 100px; /* Makes the card stick on scroll */
    }

    .business-profile-card .banner-container {
        position: relative;
    }
    
    .business-profile-card .banner-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 1rem 1rem 0 0;
    }

    .business-profile-card .profile-logo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--light-bg);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translate(-50%, 50%); /* Perfect centering and overlap */
    }

    .business-profile-card .card-body {
        padding: 1.5rem;
        padding-top: 80px; /* Space for the overlapping logo */
        text-align: center;
    }
    
    .business-profile-card .rating .bi {
        color: var(--warning-color);
        font-size: 1.1rem;
    }

    .info-grid {
        text-align: left;
        margin-top: 1.5rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }
    .info-item:hover {
        background-color: #f8f9fa;
    }

    .info-item i {
        font-size: 1.2rem;
        color: var(--primary-color);
        width: 25px;
        text-align: center;
    }
    
    .info-item span {
        color: var(--secondary-text);
        font-size: 0.95rem;
    }

    /* ------------------------- */
    /* --- Booking Form Card --- */
    /* ------------------------- */
    .booking-card {
        background-color: var(--light-bg);
        border: none;
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        padding: 2rem;
    }

    .form-label {
        font-weight: 500;
        color: #555;
        margin-bottom: 0.75rem;
    }

    .form-control-lg {
        border-radius: 0.75rem;
        padding: 0.9rem 1.2rem;
        border: 1px solid var(--border-color);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control-lg:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 131, 116, 0.2);
    }
    
    /* A modern, responsive grid for time slots */
    .slot-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 12px;
    }

    .slot-label {
        position: relative;
    }

    .slot-label input[type="radio"] {
        appearance: none;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        cursor: pointer;
    }

    .slot-time {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        border: 2px solid var(--border-color);
        border-radius: 0.75rem;
        font-weight: 500;
        text-align: center;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .slot-label:hover .slot-time {
        border-color: var(--primary-color);
        background-color: #e6f3f1;
    }
    
    /* --- Slot States --- */
    .slot-label input:checked + .slot-time {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
        box-shadow: 0 4px 12px rgba(0, 131, 116, 0.3);
        transform: translateY(-2px);
    }

    .slot-label.is-past .slot-time {
        background-color: #f8f9fa;
        color: #adb5bd;
        border-color: #e9ecef;
    }

    .slot-label.is-past {
        cursor: not-allowed;
        pointer-events: none;
    }
    
    .slot-label.is-booked .slot-time {
        background-color: #f1f3f5;
        color: #adb5bd;
        text-decoration: line-through;
        border-style: dashed;
    }

    .slot-label.is-booked {
       cursor: not-allowed;
       pointer-events: none;
    }

    /* --- Button --- */
    .btn-submit {
        background-color: var(--primary-color);
        color: white;
        font-weight: 600;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 131, 116, 0.2);
    }

    .btn-submit:hover {
        background-color: var(--primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 131, 116, 0.3);
    }
    
</style>
@endpush

@section('content')

<div class="container page-container">
    <div class="row g-4 g-lg-5 justify-content-center">
        
        <div class="col-lg-5 col-md-10">
            <div class="business-profile-card">
                <div class="banner-container">
                    <img src="{{ asset($business->banner ?? 'default-banner.png') }}" class="banner-img" alt="{{ $business->business_name }} Banner">
                    <img src="{{ asset($business->logo ?? 'default.png') }}" class="profile-logo" alt="{{ $business->business_name }} Logo">
                </div>

                <div class="card-body">
                    <h3 class="fw-bold text-dark mb-1">{{ $business->business_name }}</h3>
                    <p class="text-muted mb-3">Owned by <strong>{{ $business->name }}</strong></p>

                    <div class="rating mb-3">
                        @php $rating = $business->rating ?? 5; @endphp
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>

                    <p class="text-muted px-md-3">{{ $business->description ?? 'A barber is a professional who cuts, styles, and grooms hair and facial hair, primarily for male clients, using tools like scissors and clippers. Their duties extend to shampooing, conditioning, beard trimming, and fitting hairpieces. Barbers work in barbershops and hair salons, requiring skills such as attention to detail, customer service, and physical stamina, and they must maintain hygiene standards and follow state regulations for licensing.' }}</p>

                    <hr class="my-4">

                    <div class="info-grid">
                    <div class="info-item">
                        <i class="bi bi-envelope-fill"></i>
                        <span class="text-bold text-black">{{ $business->email ?? 'Email not available' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-tags-fill"></i>
                        <h5>{{ $business->category->name ?? 'Uncategorized' }}</h5>
                    </div>
                    
                    <div class="info-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>{{ $business->phone ?? '+ 0000 0000 00' }}</span>
                    </div>
                
                    {{-- YEH ADDRESS WALA PART HAI --}}
                    <div class="info-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>{{ $business->address ?? 'Address not provided' }}</span>
                    </div>
                    
                    {{-- AUR YEH MAP WALA --}}
                    @if($business->latitude && $business->longitude)
                        <div id="map" style="width: 100%; height: 250px; border-radius: 10px; margin-top:15px;"></div>
                    @endif
                </div>
                </div>
            </div>
        </div>

       <div class="col-lg-7 col-md-10">
            <div class="booking-card">
                <div class="text-center mb-4">
                    <h4 class="fw-bold mb-1"><i class="bi bi-calendar2-check-fill text-success me-2"></i>Book Your Appointment</h4>
                    <p class="text-muted">Choose your preferred date and time slot below.</p>
                </div>

                @if(auth()->check())

                <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                    @csrf
                    <input type="hidden" name="business_id" value="{{ $business->id }}">

                    <div class="mb-4">
                        <label class="form-label">📅 Select Date</label>
                        <input 
                            type="date" 
                            class="form-control form-control-lg" 
                            name="date" 
                            value="{{ $selectedDate }}" 
                            required 
                            min="{{ \Carbon\Carbon::now()->toDateString() }}"
                            max="{{ \Carbon\Carbon::now()->addDays(7)->toDateString() }}"
                            onchange="window.location='{{ url()->current() }}?date='+this.value"
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">⏰ Select Available Time Slot</label>
                        <div class="slot-grid">
                            @forelse($slotsData as $slotInfo)
                                @php
                                    $duration = $slotInfo->slot_duration; 
                                    $start = \Carbon\Carbon::parse($selectedDate . ' ' . $slotInfo->start_time, 'Asia/Kolkata');
                                    $end   = \Carbon\Carbon::parse($selectedDate . ' ' . $slotInfo->end_time, 'Asia/Kolkata');
                                @endphp

                                @while($start->lt($end))
                                    @php
                                        $slotEnd = $start->copy()->addMinutes($duration);
                                        if ($slotEnd->gt($end)) { $slotEnd = $end; }

                                        $isPast = false; 
                                        if (\Carbon\Carbon::parse($selectedDate)->isBefore(\Carbon\Carbon::today())) {
                                            $isPast = true;
                                        } 
                                        elseif (\Carbon\Carbon::parse($selectedDate)->isToday()) {
                                            $cutoffTime = \Carbon\Carbon::now('Asia/Kolkata')->addMinutes(30);
                                            if ($start->lt($cutoffTime)) {
                                                $isPast = true;
                                            }
                                        }
                                        
                                        $slotValue = $start->format('h:i A') . ' - ' . $slotEnd->format('h:i A');
                                        $isBooked = in_array($slotValue, $bookedSlots);

                                        $stateClass = '';
                                        if ($isPast) {
                                            $stateClass = 'is-past';
                                        } elseif ($isBooked) {
                                            $stateClass = 'is-booked';
                                        }
                                    @endphp

                                    <label class="slot-label {{ $stateClass }}">
                                        <input type="radio" name="slot" value="{{ $slotValue }}" {{ $isPast || $isBooked ? 'disabled' : '' }} required>
                                        <div class="slot-time">{{ $start->format('h:i A') }}</div>
                                    </label>
                                    
                                    @php $start = $slotEnd; @endphp
                                @endwhile
                            @empty
                                <div class="alert alert-warning text-center">
                                    No slots available for {{ \Carbon\Carbon::parse($selectedDate)->format('l, d M Y') }}. Please select another date.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <hr class="my-4">
                    
                    <h5 class="fw-bold mb-3">Your Details</h5>

                    <div class="mb-3">
                        <label class="form-label">Booking for:</label>
                        <div class="d-flex gap-3">
                             <div class="form-check">
                                <input class="form-check-input" type="radio" name="booking_for" id="bookingForMyself" value="myself" checked>
                                <label class="form-check-label" for="bookingForMyself">
                                    Myself
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="booking_for" id="bookingForOther" value="other">
                                <label class="form-check-label" for="bookingForOther">
                                    Someone Else
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            {{-- We add an ID and set the default value and readonly state --}}
                            <input type="text" id="customer_name_input" class="form-control form-control-lg" name="customer_name" value="{{ auth()->user()->name }}" required readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Your Email (for confirmation)</label>
                            {{-- Email is always readonly and tied to the logged-in user --}}
                            <input type="email" id="customer_email_input" class="form-control form-control-lg" name="customer_email" value="{{ auth()->user()->email }}" required readonly>
                        </div>
                    </div>
                    
                    {{-- This hidden field is necessary for the POST request --}}
                    <input type="hidden" name="booking_date" value="{{ $selectedDate }}">
                    
                              <div class="form-group">
    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
    @if ($errors->has('g-recaptcha-response'))
        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
    @endif
    @if ($errors->has('captcha'))
        <span class="text-danger">{{ $errors->first('captcha') }}</span>
    @endif
</div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-check-circle-fill me-2"></i> Confirm Booking
                        </button>
                    </div>
                </form>

                @else
                    {{-- If user is not logged in, show login button --}}
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="btn btn-submit">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login to Book
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
                                
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
    <script>
        Swal.fire({
            title: "Success!",
            text: "{{ session('success') }}",
            icon: "success",
            confirmButtonText: "Awesome!",
            confirmButtonColor: 'var(--primary-color)'
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            title: "Oops!",
            text: "{{ session('error') }}",
            icon: "error",
            confirmButtonText: "OK",
            confirmButtonColor: 'var(--danger-color)'
        });
    </script>
@endif

@if($business->latitude && $business->longitude)
<script>
function initMap() {
    const businessLocation = { 
        lat: parseFloat("{{ $business->latitude }}"), 
        lng: parseFloat("{{ $business->longitude }}") 
    };

    const map = new google.maps.Map(document.getElementById("map"), {
        center: businessLocation,
        zoom: 15,
    });

    const marker = new google.maps.Marker({
        position: businessLocation,
        map: map,
        title: "{{ $business->business_name }}"
    });

    // InfoWindow with Business Name + Address
    const infoWindow = new google.maps.InfoWindow({
        content: `<strong>{{ $business->business_name }}</strong><br>{{ $business->address }}`
    });

    marker.addListener("click", () => {
        infoWindow.open(map, marker);
    });
}
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCxjLg5VwiQpGTBvYw080-_GW_OEHdz8oc&callback=initMap">
</script>
@endif

@if(auth()->check())
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get the elements
    const bookingForMyselfRadio = document.getElementById('bookingForMyself');
    const bookingForOtherRadio = document.getElementById('bookingForOther');
    const nameInput = document.getElementById('customer_name_input');

    // Get the authenticated user's data from Blade
    const authUserName = "{{ auth()->user()->name }}";

    // Function to update the form fields based on radio selection
    function updateFormFields() {
        if (bookingForMyselfRadio.checked) {
            // If "Myself" is checked
            nameInput.value = authUserName; // Set name to auth user's name
            nameInput.readOnly = true;      // Make it non-editable
        } else {
            // If "Someone Else" is checked
            nameInput.value = '';                         // Clear the name field
            nameInput.readOnly = false;                   // Make it editable
            nameInput.placeholder = 'Enter person\'s name'; // Set a placeholder
            nameInput.focus();                            // Put the cursor in the name field
        }
    }

    // Add event listeners to the radio buttons
    bookingForMyselfRadio.addEventListener('change', updateFormFields);
    bookingForOtherRadio.addEventListener('change', updateFormFields);

    // Call the function once on page load to set the initial state
    updateFormFields();
});
</script>
@endif
@endsection