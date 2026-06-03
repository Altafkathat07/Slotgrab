@extends('layouts.frontend')

@section('title', 'Business Register - BookIt')

@section('content')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <section class="auth-section pages-hero-section">
        <div class="container mt-5">
            <div class="row justify-content-center">
                {{-- Width badi kar di (col-lg-8) --}}
                <div class="col-lg-8 col-md-10">
                    <div class="auth-card p-4 shadow-lg rounded-3">
                        <div class="auth-logo text-center mb-4">
                            <img src="http://vgo.firstbok.in/assets/settings/1755369877_logo_h5setting_202401100608011fs2 (1).png" alt="BookIt Logo"
                                class="auth-logo-img" style="max-width: 180px;">
                        </div>

                        <div class="auth-header text-center mb-4">
                            <h1 class="auth-title">Create Business Account</h1>
                        </div>

                        <div class="auth-body">
                            <form method="POST" action="{{ route('business.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    {{-- Full Name --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input id="name" type="text" 
                                            class="form-control @error('name') is-invalid @enderror"
                                            name="name" value="{{ old('name') }}" required autofocus
                                            placeholder="Enter your full name">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Business Name --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="business_name" class="form-label">Business Name</label>
                                        <input id="business_name" type="text" 
                                            class="form-control @error('business_name') is-invalid @enderror"
                                            name="business_name" value="{{ old('business_name') }}" required
                                            placeholder="Enter your business name">
                                        @error('business_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input id="email" type="email" 
                                            class="form-control @error('email') is-invalid @enderror"
                                            name="email" value="{{ old('email') }}" required
                                            placeholder="Enter your email">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Password --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <input id="password" type="password" 
                                            class="form-control @error('password') is-invalid @enderror"
                                            name="password" required placeholder="Create a password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="password-confirm" class="form-label">Confirm Password</label>
                                        <input id="password-confirm" type="password" class="form-control"
                                            name="password_confirmation" required placeholder="Confirm your password">
                                    </div>

                                    {{-- Category --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select id="category_id" name="category_id" 
                                            class="form-control @error('category_id') is-invalid @enderror" required>
                                            <option value="">-- Select Category --</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" 
                                                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Subcategory --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="subcategory_id" class="form-label">Sub Category</label>
                                        <select id="subcategory_id" name="subcategory_id" 
                                            class="form-control @error('subcategory_id') is-invalid @enderror">
                                            <option value="">-- Select Sub Category --</option>
                                            {{-- Yaha ajax se dynamic load hoga --}}
                                        </select>
                                        @error('subcategory_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Logo --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="logo" class="form-label">Business Logo</label>
                                        <input id="logo" type="file" class="form-control @error('logo') is-invalid @enderror" 
                                            name="logo">
                                        @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Profile Image --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="profile_image" class="form-label">Profile Image</label>
                                        <input id="profile_image" type="file" class="form-control @error('profile_image') is-invalid @enderror" 
                                            name="profile_image">
                                        @error('profile_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Banner --}}
                                    <div class="col-md-6 mb-4">
                                        <label for="banner" class="form-label">Business Banner</label>
                                        <input id="banner" type="file" class="form-control @error('banner') is-invalid @enderror" 
                                            name="banner">
                                        @error('banner')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                     
                                     <div class="col-md-6 mb-4">
                                        <label for="certificate" class="form-label">Shop licence </label>
                                        <input id="certificate" type="file" class="form-control @error('certificate') is-invalid @enderror" 
                                            name="certificate">
                                        @error('certificate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                   {{-- Address Input --}}
<div class="col-md-6 mb-4">
    <label for="address" class="form-label">Address</label>
    <input id="address" type="text" 
        class="form-control @error('address') is-invalid @enderror" 
        name="address" placeholder="Enter your address">
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Google Map --}}
<div class="col-md-12 mb-4">
    <label class="form-label">Select Location</label>
    <div id="map" style="width: 100%; height: 300px;"></div>
</div>

{{-- Hidden fields for lat & lng --}}
<input type="hidden" id="latitude" name="latitude">
<input type="hidden" id="longitude" name="longitude">



                                    {{-- About Us --}}
                                    <div class="col-md-12 mb-4">
                                        <label for="banner" class="form-label">
                                            About us </label>
                                       <textarea id="about_us" 
          class="form-control @error('about_us') is-invalid @enderror" 
          name="about_us" 
          rows="4">{{ old('about_us') }}</textarea>

@error('about_us')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror

                                    </div>
                                </div>
                                
                                <div class="form-group">
    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
    @if ($errors->has('g-recaptcha-response'))
        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
    @endif
</div>

@if ($errors->has('captcha'))
    <span class="text-danger">{{ $errors->first('captcha') }}</span>
@endif



                                {{-- Submit --}}
                                <div class="form-group mb-4">
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        Register Business
                                    </button>
                                </div>
                            </form>

                            <div class="divider-with-text my-4">
                                <span class="divider-text">or</span>
                            </div>

                            <div class="auth-footer text-center">
                                <p class="auth-footer-text">
                                    Already have an account? 
                                    <a href="{{ route('login') }}" class="auth-footer-link">Login</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
document.getElementById('category_id').addEventListener('change', function () {
    let categoryId = this.value;
    let subcategorySelect = document.getElementById('subcategory_id');
    subcategorySelect.innerHTML = '<option value="">Loading...</option>';

    if (categoryId) {
        fetch("{{ url('/get-subcategories') }}/" + categoryId)
            .then(response => response.json())
            .then(data => {
                subcategorySelect.innerHTML = '<option value="">-- Select Sub Category --</option>';
                data.forEach(sub => {
                    let option = document.createElement('option');
                    option.value = sub.id;
                    option.text = sub.name;
                    subcategorySelect.appendChild(option);
                });
            });
    } else {
        subcategorySelect.innerHTML = '<option value="">-- Select Sub Category --</option>';
    }
});
</script>
<script>
let map, marker, autocomplete;

function initMap() {
    // Hanumangarh center & bounds
    const hanumangarhCenter = { lat: 29.5814, lng: 74.3294 };
    const hanumangarhBounds = {
        north: 29.9,
        south: 29.2,
        east: 74.8,
        west: 73.9,
    };

    // Ganganagar center & bounds
    const ganganagarCenter = { lat: 29.9200, lng: 73.8800 }; 
    const ganganagarBounds = {
        north: 30.3,
        south: 29.6,
        east: 74.5,
        west: 73.3,
    };

    // ✅ Combined bounds (covering both districts)
    const combinedBounds = {
        north: Math.max(hanumangarhBounds.north, ganganagarBounds.north),
        south: Math.min(hanumangarhBounds.south, ganganagarBounds.south),
        east: Math.max(hanumangarhBounds.east, ganganagarBounds.east),
        west: Math.min(hanumangarhBounds.west, ganganagarBounds.west),
    };

    // Map default center = Hanumangarh
    map = new google.maps.Map(document.getElementById("map"), {
        center: hanumangarhCenter,
        zoom: 12,
        restriction: {
            latLngBounds: combinedBounds,
            strictBounds: true,
        },
    });

    marker = new google.maps.Marker({
        position: hanumangarhCenter,
        map: map,
        draggable: true,
    });

    // Autocomplete restrict to Hanumangarh + Ganganagar
    autocomplete = new google.maps.places.Autocomplete(
        document.getElementById("address"),
        {
            bounds: combinedBounds,
            strictBounds: true,
            componentRestrictions: { country: "in" }, // restrict to India
            fields: ["geometry", "name"],
        }
    );

    autocomplete.addListener("place_changed", function () {
        const place = autocomplete.getPlace();

        if (!place.geometry) {
            alert("No details available for input: '" + place.name + "'");
            return;
        }

        map.setCenter(place.geometry.location);
        map.setZoom(15);
        marker.setPosition(place.geometry.location);

        // Fill lat/lng hidden inputs
        document.getElementById("latitude").value = place.geometry.location.lat();
        document.getElementById("longitude").value = place.geometry.location.lng();
    });

    // Update lat/lng when marker is dragged
    marker.addListener("dragend", function () {
        const pos = marker.getPosition();
        document.getElementById("latitude").value = pos.lat();
        document.getElementById("longitude").value = pos.lng();
    });
}
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCxjLg5VwiQpGTBvYw080-_GW_OEHdz8oc&libraries=places&callback=initMap">
</script>



@endsection
