@extends('layouts.frontend')

@section('title', 'About Us - BookIt')

@section('content')

<!-- Hero Section -->
<div class="position-relative text-center text-white" style="background: url('https://source.unsplash.com/1600x400/?business,team') center/cover no-repeat; height: 400px;">
    <div class="d-flex flex-column justify-content-center align-items-center h-100" style="background: rgba(0,0,0,0.5);">
        <h1 class="fw-bold display-5">About Us</h1>
        <p class="lead">Discover our journey and how we connect customers with trusted businesses</p>
    </div>
</div>

<div class="container my-5">

    <!-- About Story -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <img src="https://source.unsplash.com/600x400/?service,work" class="img-fluid rounded shadow" alt="About BookIt">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Pursuit of Perfect Service</h2>
            <p class="text-muted">
                BookIt is your trusted platform for discovering and booking local services with ease. 
                From salons to fitness trainers, doctors to consultants — we bring professionals and customers together 
                on one seamless platform.
            </p>
            <div class="d-flex flex-wrap gap-4 mt-4">
                <div>
                    <i class="fas fa-check-circle text-primary fs-4"></i>
                    <p class="mb-0">Premium & Trusted Businesses</p>
                </div>
                <div>
                    <i class="fas fa-users text-success fs-4"></i>
                    <p class="mb-0">Qualified Professionals</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="text-center mb-5">
        <h3 class="fw-bold">Best Services We Offer</h3>
        <p class="text-muted">Choose from a wide range of categories</p>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 p-4 text-center business-card">
                <i class="fas fa-cut fs-1 text-primary mb-3"></i>
                <h6 class="fw-bold">Salon</h6>
                <p class="text-muted">Book haircut & styling services</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 p-4 text-center business-card">
                <i class="fas fa-spa fs-1 text-success mb-3"></i>
                <h6 class="fw-bold">Spa & Wellness</h6>
                <p class="text-muted">Relax with premium spa packages</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 p-4 text-center business-card">
                <i class="fas fa-stethoscope fs-1 text-danger mb-3"></i>
                <h6 class="fw-bold">Healthcare</h6>
                <p class="text-muted">Consult top doctors & clinics</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 p-4 text-center business-card">
                <i class="fas fa-dumbbell fs-1 text-warning mb-3"></i>
                <h6 class="fw-bold">Fitness</h6>
                <p class="text-muted">Personal trainers & gyms</p>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100 business-card">
                <h5 class="fw-bold"><i class="fas fa-bullseye text-primary me-2"></i> Our Mission</h5>
                <p class="text-muted">To connect people with trusted professionals and make booking services as simple as one click.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100 business-card">
                <h5 class="fw-bold"><i class="fas fa-eye text-success me-2"></i> Our Vision</h5>
                <p class="text-muted">To become the most reliable booking platform worldwide, helping businesses grow and customers get quality services.</p>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="text-center mb-5">
        <h3 class="fw-bold">Meet Our Experts</h3>
        <p class="text-muted">Our wellness & business specialists</p>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center business-card p-4">
                <img src="https://source.unsplash.com/100x100/?man,ceo" class="rounded-circle mb-3" style="width:100px; height:100px; object-fit:cover;">
                <h6 class="fw-bold mb-1">John Doe</h6>
                <p class="text-muted">Founder & CEO</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center business-card p-4">
                <img src="https://source.unsplash.com/100x100/?woman,marketing" class="rounded-circle mb-3" style="width:100px; height:100px; object-fit:cover;">
                <h6 class="fw-bold mb-1">Sarah Smith</h6>
                <p class="text-muted">Marketing Head</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center business-card p-4">
                <img src="https://source.unsplash.com/100x100/?man,doctor" class="rounded-circle mb-3" style="width:100px; height:100px; object-fit:cover;">
                <h6 class="fw-bold mb-1">David Lee</h6>
                <p class="text-muted">Wellness Expert</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center business-card p-4">
                <img src="https://source.unsplash.com/100x100/?woman,support" class="rounded-circle mb-3" style="width:100px; height:100px; object-fit:cover;">
                <h6 class="fw-bold mb-1">Emma Wilson</h6>
                <p class="text-muted">Support Manager</p>
            </div>
        </div>
    </div>

    <!-- Pricing / Plans -->
    <div class="text-center mb-5">
        <h3 class="fw-bold">Our Plans</h3>
        <p class="text-muted">Flexible plans for every business</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center p-4 business-card">
                <h5 class="fw-bold mb-3">Basic Plan</h5>
                <h2 class="fw-bold text-primary mb-3">$30 <small class="fs-6">/ per day</small></h2>
                <ul class="list-unstyled text-muted mb-4">
                    <li>✔ Basic service listing</li>
                    <li>✔ 1 business profile</li>
                    <li>✔ Email support</li>
                </ul>
                <a href="#" class="btn btn-primary rounded-pill">Purchase Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center p-4 business-card">
                <h5 class="fw-bold mb-3">Standard Plan</h5>
                <h2 class="fw-bold text-success mb-3">$40 <small class="fs-6">/ per day</small></h2>
                <ul class="list-unstyled text-muted mb-4">
                    <li>✔ Featured service listing</li>
                    <li>✔ 5 business profiles</li>
                    <li>✔ Priority support</li>
                </ul>
                <a href="#" class="btn btn-success rounded-pill">Purchase Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center p-4 business-card">
                <h5 class="fw-bold mb-3">Premium Plan</h5>
                <h2 class="fw-bold text-danger mb-3">$60 <small class="fs-6">/ per day</small></h2>
                <ul class="list-unstyled text-muted mb-4">
                    <li>✔ Premium service listing</li>
                    <li>✔ Unlimited businesses</li>
                    <li>✔ Dedicated manager</li>
                </ul>
                <a href="#" class="btn btn-danger rounded-pill">Purchase Now</a>
            </div>
        </div>
    </div>

</div>

<style>
.business-card {
    border-radius: 15px;
    transition: all 0.3s ease;
}
.business-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}
</style>

@endsection
