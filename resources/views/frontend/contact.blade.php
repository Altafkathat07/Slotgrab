@extends('layouts.frontend')

@section('title', 'Contact Us - BookIt')

@section('content')

<!-- Hero Section -->
<div class="position-relative text-center text-white" style="background: url('https://source.unsplash.com/1600x400/?contact,office') center/cover no-repeat; height: 350px;">
    <div class="d-flex flex-column justify-content-center align-items-center h-100" style="background: rgba(0,0,0,0.5);">
        <h1 class="fw-bold display-5">Contact Us</h1>
        <p class="lead">We’d love to hear from you! Get in touch today</p>
    </div>
</div>

<div class="container my-5">

    <!-- Contact Info Section -->
    <div class="row g-4 mb-5 text-center">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 p-4 contact-card h-100">
                <i class="fas fa-map-marker-alt fs-1 text-primary mb-3"></i>
                <h6 class="fw-bold">Our Office</h6>
                <p class="text-muted mb-0">123 Business Street, New York, USA</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 p-4 contact-card h-100">
                <i class="fas fa-envelope fs-1 text-success mb-3"></i>
                <h6 class="fw-bold">Email Us</h6>
                <p class="text-muted mb-0">support@bookit.com</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 p-4 contact-card h-100">
                <i class="fas fa-phone fs-1 text-danger mb-3"></i>
                <h6 class="fw-bold">Call Us</h6>
                <p class="text-muted mb-0">+1 (800) 123-4567</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 p-4 contact-card h-100">
                <i class="fas fa-headset fs-1 text-warning mb-3"></i>
                <h6 class="fw-bold">24/7 Support</h6>
                <p class="text-muted mb-0">Live Chat & Helpdesk</p>
            </div>
        </div>
    </div>

    <!-- Contact Form Section -->
    <div class="row g-5">
        <div class="col-md-6">
            <h3 class="fw-bold mb-3">Send Us a Message</h3>
            <p class="text-muted">Have a question or feedback? Fill the form below, and we’ll get back to you as soon as possible.</p>
            
            <form action="#" method="POST" class="shadow-sm p-4 rounded bg-light">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Your Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Enter your full name">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Subject</label>
                    <input type="text" class="form-control" name="subject" placeholder="Enter subject">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Message</label>
                    <textarea class="form-control" name="message" rows="4" placeholder="Write your message"></textarea>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Send Message</button>
            </form>
        </div>

        <!-- Google Map -->
        <div class="col-md-6">
            <h3 class="fw-bold mb-3">Our Location</h3>
            <p class="text-muted">Visit our office for a face-to-face meeting</p>
            <div class="rounded shadow-sm overflow-hidden" style="height:400px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.846679772084!2d-74.0060154845938!3d40.71277597933006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjAiTiA3NMKwMDAnMjIuMCJX!5e0!3m2!1sen!2sus!4v1676123123456!5m2!1sen!2sus" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

</div>

<style>
.contact-card {
    border-radius: 15px;
    transition: all 0.3s ease;
}
.contact-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.1);
}
</style>

@endsection
