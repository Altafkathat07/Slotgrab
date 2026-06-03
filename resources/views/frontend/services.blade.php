@extends('layouts.frontend')

@section('title', 'Services - BookIt')

@section('content')

<div class="container my-5" style="padding-top: 80px;">
    <!-- Section Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Services {{ $search ? 'for "'.$search.'"' : '' }}</h2>
        <p class="text-muted">Browse trusted professionals and book appointments instantly</p>
    </div>

    <div class="row g-4">
        @forelse($businesses as $business)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <a href="{{ route('business.show', $business->id) }}" class="text-decoration-none text-dark">
                    <div class="card business-card shadow-sm border-0 h-100 position-relative">
                        
                        <!-- Banner Image -->
                        <div class="position-relative">
                            <img src="{{ asset($business->banner ?? 'default-banner.png') }}" 
                                 class="card-img-top" 
                                 style="height:150px; object-fit: cover;">
                            
                            <!-- Favorite / Heart Icon -->
                            <span class="position-absolute top-2 end-2 bg-white rounded-circle p-2 shadow-sm">
                                <i class="fas fa-heart text-danger"></i>
                            </span>
                        </div>

                        <div class="card-body">
                            <!-- Business Logo Badge -->
                            <div class="position-absolute" style="top:110px; left:15px;">
                                <img src="{{ asset($business->logo ?? 'default.png') }}" 
                                     class="rounded-circle border border-white shadow-sm" 
                                     style="width:50px; height:50px; object-fit: cover;">
                            </div>

                            <div class="mt-4 pt-2 text-start">
                                <h5 class="fw-bold mb-1" style="font-size:16px;">{{ $business->business_name }}</h5>
                                <p class="text-muted mb-1" style="font-size:14px;">{{ $business->name }}</p>
                                
                                <!-- Contact -->
                                <p class="text-muted mb-2" style="font-size:13px;">
                                    <i class="fas fa-envelope me-1"></i> {{ $business->email ?? '(000) 000-0000' }}
                                </p>

                                <!-- Address -->
                                <p class="text-muted mb-2" style="font-size:13px;">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $business->address ?? 'Address not available' }}
                                </p>

                                <!-- Ratings -->
                                <div>
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if($i <= ($business->rating ?? 0))
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">No services found.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $businesses->links() }}
    </div>
</div>

<style>
.business-card {
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.business-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.2);
}

.business-card .card-body {
    padding-top: 1rem;
}
</style>

@endsection
