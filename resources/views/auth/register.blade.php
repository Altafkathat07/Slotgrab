@extends('layouts.frontend')

@section('title', 'Register - BookIt')

@section('content')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <section class="auth-section pages-hero-section">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="auth-card">
                        <div class="auth-logo text-center mb-4">
                            <img src="http://vgo.firstbok.in/assets/settings/1755369877_logo_h5setting_202401100608011fs2 (1).png" alt="BookIt Logo"
                                class="auth-logo-img" style="max-width: 180px;">
                        </div>

                        <div class="auth-header text-center mb-4">
                            <h1 class="auth-title">Create Account</h1>
                            <p class="auth-subtitle">Join BookIt to book your favorite services</p>
                        </div>

                        <div class="auth-body">
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="form-group mb-4">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                        placeholder="Enter your full name">
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email"
                                        placeholder="Enter your email">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="new-password" placeholder="Create a password">
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="password-confirm" class="form-label">Confirm Password</label>
                                    <input id="password-confirm" type="password" class="form-control"
                                        name="password_confirmation" required autocomplete="new-password"
                                        placeholder="Confirm your password">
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


                                <div class="form-group mb-4">
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        Register
                                    </button>
                                </div>
                            </form>

                            <div class="divider-with-text my-4">
                                <span class="divider-text">or</span>
                            </div>

                  
                            <div class="auth-footer text-center">
                                <p class="auth-footer-text">Already have an account? <a href="{{ route('login') }}"
                                        class="auth-footer-link">Login</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection