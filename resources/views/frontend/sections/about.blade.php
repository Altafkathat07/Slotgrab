<section class="section about" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-img">
                            @if($setting && $setting->banner)
    <img src="{{ asset($setting->banner) }}" alt="Banner" class="img-fluid mt-3">
@endif
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <h2 class="section-title">About Our Platform</h2>
                    <p>BookIt connects customers with service providers, making appointment booking seamless and
                        efficient. Our platform helps businesses manage their appointments while providing customers
                        with easy access to services.</p>
                    <ul class="about-list">
                        <li><i class="fas fa-check-circle"></i> Easy appointment scheduling</li>
                        <li><i class="fas fa-check-circle"></i> Business management tools</li>
                        <li><i class="fas fa-check-circle"></i> Real-time availability</li>
                        <li><i class="fas fa-check-circle"></i> Secure payments</li>
                    </ul>
                    <a href="#" class="btn btn-main">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>