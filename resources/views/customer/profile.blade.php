@extends('layouts.frontend')

@section('title', 'Customer Profile')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    body {
        background-color: #f4f7f6;
        font-family: 'Poppins', sans-serif;
    }

    .profile-banner {
        height: 220px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 0 0 12px 12px;
        position: relative;
    }

    .profile-pic {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 5px solid #fff;
        object-fit: cover;
        position: absolute;
        bottom: -70px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        font-weight: bold;
        color: #fff;
    }

    .profile-pic .camera-icon {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #0d6efd;
        color: #fff;
        border-radius: 50%;
        padding: 6px;
        font-size: 16px;
        cursor: pointer;
    }

    .profile-info {
        margin-top: 80px;
        text-align: center;
    }

    .profile-info h3 {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .profile-info p {
        color: #6c757d;
    }

    .profile-sidebar {
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .profile-sidebar .nav-link {
        color: #333;
        font-weight: 500;
        border-radius: 8px;
        padding: 10px;
        margin-bottom: 5px;
        cursor: pointer;
    }

    .profile-sidebar .nav-link.active {
        background-color: #0d6efd;
        color: #fff;
    }

    .content-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
</style>
@endpush

@section('content')
<div class="profile-banner">
    {{-- Profile Image --}}
    @if(!empty($user->profile_image))
        <img src="{{ asset($user->profile_image) }}" class="profile-pic" alt="Profile Picture">
    @else
        @php $initial = strtoupper(substr($user->name, 0, 1)); @endphp
        <div class="profile-pic" style="background:#6a11cb;">
            {{ $initial }}
            <!-- <i class="bi bi-camera-fill camera-icon"></i> -->
        </div>
    @endif
</div>

<div class="container mt-5">
    {{-- Profile Info --}}
    <div class="profile-info">
        <h3>{{ ucfirst($user->name) }}</h3>
        <p>{{ $user->role == 'customer' ? 'Customer' : ucfirst($user->role) }}</p>
    </div>

    <div class="row mt-4">
        {{-- Sidebar --}}
        <div class="col-md-3">
            <div class="profile-sidebar">
                <nav class="nav flex-column nav-pills" id="profileTabs">
                    <a class="nav-link active" data-bs-toggle="pill" href="#tab-info"> 
                        <i class="bi bi-person-fill"></i> Personal Info
                    </a>
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-security"> 
                        <i class="bi bi-shield-lock-fill"></i> Security
                    </a>
                    <a class="nav-link" data-bs-toggle="pill" href="#tab-bookings"> 
                        <i class="bi bi-calendar2-check-fill"></i> My Bookings ({{ $totalBookings }})
                    </a>
                </nav>
            </div>
        </div>

        {{-- Content --}}
        <div class="col-md-9 mb-5">
            <div class="tab-content">
                
                {{-- Personal Info --}}
                <div class="tab-pane fade show active" id="tab-info">
                    <div class="content-card">
                        <h5 class="mb-3">Personal Information</h5>
                      <form action="{{ route('customer.updateProfile') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control" value="{{ explode(' ', $user->name)[0] }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control" value="{{ explode(' ', $user->name)[1] ?? '' }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" value="{{ $user->address }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
                        </form>

                    </div>
                </div>

                {{-- Security --}}
                <div class="tab-pane fade" id="tab-security">
                    <div class="content-card">
                        <h5 class="mb-3">Update Password</h5>
                       <form action="{{ route('customer.updatePassword') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="new_password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Update Password</button>
                        </form>

                    </div>
                </div>

                {{-- My Bookings --}}
                <div class="tab-pane fade" id="tab-bookings">
                    <div class="content-card">
                        <h5 class="mb-3">My Bookings</h5>
                        @if($totalBookings > 0)
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Booking ID</th>
                                        <th>Booked Date</th>
                                        <th>Slots Booking Date</th>
                                        <th>Booking Slot</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                               <tbody>
    @foreach($bookings as $index => $booking)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $booking->id }}</td>
            <td>{{ $booking->created_at->format('d M Y') }}</td>
            <td>{{ $booking->booking_date }}</td>
             <td>{{ $booking->slot }}</td>
            <td>
                <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'cancelled' ? 'danger' : 'warning') }}">
                    {{ ucfirst($booking->status) }}
                </span>

                {{-- Cancel button --}}
                @php
                    $slotStart = \Carbon\Carbon::parse($booking->booking_date . ' ' . explode('-', $booking->slot)[0]);
                    $canCancel = now()->lt($slotStart->subMinutes(30)); // ✅ 30 min check
                @endphp

          
                {{-- Attended button --}}
               {{-- Attended button --}}
@if($booking->status == 'confirmed' && !$booking->attended)
    <form action="{{ route('customer.booking.attend', $booking->id) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm py-0 px-2 btn-info" style="height: 30px !important;">
            Mark Attended
        </button>
    </form>
@elseif($booking->attended)
    <span class="badge bg-primary">Attended</span>
@endif

                
               <form id="cancel-form-{{ $booking->id }}" 
      action="{{ route('customer.booking.cancel', $booking->id) }}" 
      method="POST" 
      class="d-inline">
    @csrf
    <button type="button" 
        class="btn btn-danger btn-sm py-0 px-2"
        onclick="confirmCancel({{ $booking->id }})"
        @if(!$canCancel || $booking->status == 'cancelled' || $booking->attended) disabled @endif>
        Cancel
    </button>
</form>


            </td>
        </tr>
    @endforeach
</tbody>

                                </tbody>
                            </table>
                        @else
                            <p>No bookings found.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmCancel(bookingId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to cancel this booking?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Cancel it',
        cancelButtonText: 'No, Keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('cancel-form-' + bookingId).submit();
        }
    });
}
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@endsection
