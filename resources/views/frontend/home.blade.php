@extends('layouts.frontend')

@section('title', 'BookIt - Appointment Booking System')

@section('content')
<style>
.category-scroll {
    white-space: nowrap;
    padding: 10px 0;
}
.category-scroll .category-item {
    display: inline-block;
    text-align: center;
    background: #fff;
}

.business-scroll {
    white-space: nowrap;
    padding-bottom: 5px;
}
.business-scroll::-webkit-scrollbar {
    display: none; /* hide scrollbar for clean look */
}


</style>
   
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Book Appointments With Your Favorite Services</h1>
                    <p class="hero-subtitle">Find the best service providers near you and book appointments instantly</p>
                    <div class="hero-search">
                        <form action="{{ route('services') }}" method="GET">
    <div class="form-group d-flex">
        <input type="text" name="search" class="form-control" placeholder="Search for services..."
            value="{{ request('search') }}">
        <button type="submit" class="btn btn-main ms-2"><i class="fas fa-search"></i> Search</button>
    </div>
</form>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-img">
                      @if($setting && $setting->banner)
    <img src="{{ asset($setting->banner) }}" alt="Banner" class="img-fluid mt-3">
@endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section categories" id="services">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">Popular Categories</h2>
                <p class="section-subtitle">Book from our most popular service categories</p>
            </div>
            <div class="row">
                {{-- @foreach($categories as $category)
                    <div class="col-lg-3 col-md-6">
                        <div class="category-item">
                            <div class="category-icon">
                                <i class="{{ $category->icon }}"></i>
                            </div>
                            <h3>{{ $category->name }}</h3>
                            <p>{{ $category->services_count }} Services</p>
                            <a href="{{ route('services', ['category' => $category->slug]) }}" class="btn btn-link">View All <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                @endforeach --}}
            </div>

                       
<div class="row d-none d-md-flex">
    @foreach($allCategories as $category)
    <div class="col-lg-2 col-md-3">
            <a href="{{ $category->id ? route('category.show', $category->id) : '#' }}">
            <div class="category-item text-center p-3 border rounded">
                <div class="category-icon mb-2">
                    @if($category->image)
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="60" height="60">
                    @else
                        <i class="fas fa-folder fa-2x"></i>
                    @endif
                </div>
                <h3 class="mt-2">{{ $category->name }}</h3>
            </div>
        </a>
        </div>
    @endforeach
</div>

<!-- Mobile View -->
<div class="d-flex d-md-none overflow-auto category-scroll">
    @foreach($allCategories as $category)
    <div class="category-item text-center p-2 border rounded me-2 flex-shrink-0" style="width:100px;">
        <a href="{{ $category->id ? route('category.show', $category->id) : '#' }}">
        <div class="category-icon mb-1">
                @if($category->image)
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="40" height="40">
                @else
                    <i class="fas fa-folder fa-lg"></i>
                @endif
            </div>
            <small>{{ $category->name }}</small>
           </a>
        </div>
    @endforeach
</div>



        </div>

<div class="container">
    <div class="section-header text-center">
        <h2 class="section-title">Featured Services</h2>
        <p class="section-subtitle">Trusted professionals ready to serve you</p>
    </div>

    @foreach($categoriesWithBusiness as $category)
        <div class="category-section mb-5">
            <h2 class="mb-4">Top {{ $category->name }}</h2>

            <!-- Desktop / Laptop Grid -->
            <div class="row d-none d-md-flex">
                @foreach($category->businesses as $business)
                    <div class="col-6 col-sm-4 col-lg-3 mb-4">
                        <a href="{{ route('business.show', $business->id) }}" class="text-decoration-none text-dark">
                            <div class="business-card text-center p-3 border rounded shadow-sm">
                                <img src="{{ asset($business->logo ?? 'default.png') }}" 
                                    alt="{{ $business->business_name }}" 
                                    class="img-fluid rounded-circle mb-3"
                                    style="width: 90px; height: 90px; ">

                                <h6 class="fw-bold" style="font-size: 14px;">{{ $business->business_name }}</h6>
                                <p class="text-muted mb-0" style="font-size: 13px;">{{ $business->name }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Mobile Horizontal Scroll -->
            <div class="d-flex d-md-none overflow-auto business-scroll">
                @foreach($category->businesses as $business)
                    <a href="{{ route('business.show', $business->id) }}" class="text-decoration-none text-dark">
                        <div class="business-card text-center p-2 border rounded shadow-sm me-2 flex-shrink-0" style="width: 120px;">
                            <img src="{{ asset($business->logo ?? 'default.png') }}" 
                                alt="{{ $business->business_name }}" 
                                class="img-fluid rounded-circle mb-2"
                                style="width: 70px; height: 70px; ">

                            <h6 class="fw-bold" style="font-size: 13px;">{{ $business->business_name }}</h6>
                            <p class="text-muted mb-0" style="font-size: 12px;">{{ $business->name }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="map-section mt-3">
                <img src="{{ asset('/assets/images/map.png') }}" 
                     alt="Map" 
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>
    @endforeach
</div>






                         </div>

    </section>

    

    <!-- Include other sections (About, Features, Testimonials, CTA, Contact) -->
    @include('frontend.sections.about')
    @include('frontend.sections.features')
    @include('frontend.sections.testimonials')
    @include('frontend.sections.cta')
    @include('frontend.sections.contact')
@endsection