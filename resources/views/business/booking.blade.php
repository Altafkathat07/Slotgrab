@extends('layouts.business')
@section('title', 'My Bookings')
@section('content') 

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: "{{ session('error') }}",
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Customer Bookings</h4>

        {{-- Filters --}}
        <form id="filterForm" method="GET" action="{{ route('business.booking') }}">
            <div class="row mb-3 g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search by name/email" value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status')=='all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Completed</option>
                        <option value="not_completed" {{ request('status')=='not_completed' ? 'selected' : '' }}>Not Completed</option>
                        <option value="customer_not_arrived" {{ request('status')=='customer_not_arrived' ? 'selected' : '' }}>Customer Not Arrived</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('business.booking') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>

        {{-- Showing entries info --}}
        <div class="mb-2">
            <p class="text-muted">
                Showing <strong>{{ $bookedSlots->firstItem() }}</strong> to <strong>{{ $bookedSlots->lastItem() }}</strong> of <strong>{{ $bookedSlots->total() }}</strong> entries
            </p>
        </div>

        {{-- Bookings Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Customer Email</th>
                        <th>Booking Date</th>
                        <th>Slot</th>
                        <th>Status</th>
                        <th>Booked At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookedSlots as $key => $booking)
                    <tr>
                        <td>{{ $bookedSlots->firstItem() + $key }}</td>
                        <td>{{ $booking->customer_name }}</td>
                        <td>{{ $booking->customer_email }}</td>
                        <td>{{ ($booking->booking_date) }}</td>
                        <td>{{ $booking->slot }}</td>
                        <td>
    @php
        // If cancelled_at exists, override status
        if (!empty($booking->cancelled_at)) {
            $status = 'cancelled';
            $statusText = 'Cancelled by Customer';
        } else {
            $status = $booking->status;
            $statusText = match ($status) {
                'pending' => 'Pending',
                'completed' => 'Completed',
                'not_completed' => 'Not Completed',
                'customer_not_arrived' => 'Customer Not Arrived',
                'cancelled' => 'Cancelled',
                default => ucfirst(str_replace('_', ' ', $status)),
            };
        }

        // Button class based on status
        $btnClass = match ($status) {
            'pending' => 'btn-warning',
            'completed' => 'btn-success',
            'not_completed' => 'btn-danger',
            'customer_not_arrived' => 'btn-secondary',
            'cancelled' => 'btn-dark',
            default => 'btn-primary',
        };
    @endphp

  


    <button class="btn btn-sm {{ $btnClass }}">
        {{ $statusText }}
    </button>
</td>

                        <td>{{ $booking->created_at->format('d M Y') }}</td>

                        <td>
                            <form action="{{ route('business.booking.updateStatus', $booking->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="not_completed" {{ $booking->status == 'not_completed' ? 'selected' : '' }}>Not Completed</option>
                                    <option value="customer_not_arrived" {{ $booking->status == 'customer_not_arrived' ? 'selected' : '' }}>Customer Not Arrived</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3 d-flex justify-content-center">
            {{ $bookedSlots->links() }}
        </div>

    </div>
</div>
@endsection
