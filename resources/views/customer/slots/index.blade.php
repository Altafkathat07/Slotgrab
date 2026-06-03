@extends('layouts.customer')

@section('title', 'Available Slots')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4>Available Slots for Business #{{ $businessId }}</h4>

            <form method="GET" class="mb-3">
                <input type="date" name="date" value="{{ $date }}" class="form-control w-auto d-inline-block">
                <button class="btn btn-outline-secondary">Show</button>
            </form>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

           <div class="row">
    @foreach($slots as $slot)
        <div class="col-md-3 mb-3">
            <div class="card {{ $slot->is_past ? 'bg-light' : '' }}">
                <div class="card-body text-center">
                    <p class="mb-1">
                        {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} -
                        {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                    </p>

                    @if($slot->is_booked)
                        <span class="badge bg-danger w-100">Booked</span>
                    @elseif($slot->is_past)
                        <span class="badge bg-secondary w-100">Expired</span>
                    @else
                        <form method="POST" action="{{ route('customer.bookings.store') }}">
                            @csrf
                            <input type="hidden" name="slot_id" value="{{ $slot->id }}">
                            <button class="btn btn-primary btn-sm w-100">Book</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>


        </div>
    </div>
@endsection