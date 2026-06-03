@extends('layouts.frontend')

@section('title', 'Login - BookIt')

@section('content')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <section class="auth-section pages-hero-section ">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="auth-card">
                        <div class="auth-logo text-center mb-4">
                           <img src="http://vgo.firstbok.in/assets/settings/1755369877_logo_h5setting_202401100608011fs2 (1).png" alt="BookIt Logo"
                                class="auth-logo-img" style="max-width: 180px;">
                        </div>

                        <div class="auth-header text-center mb-4">
                            <h1 class="auth-title">Welcome</h1>
                            <p class="auth-subtitle">Login to your BookIt account</p>
                        </div>

                        <div class="auth-body">
                            @if (session('status_message'))
                                <div class="alert alert-{{ session('status_type', 'info') }}">
                                    {{ session('status_message') }}
                                </div>
                            @endif

                            {{-- Keep this below for field-level validation errors --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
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
                                        required autocomplete="current-password" placeholder="Enter your password">
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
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


                                <div class="form-group mb-4 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">
                                            Remember Me
                                        </label>
                                    </div>

                                    @if (Route::has('password.request'))
                                        <a class="forgot-password" href="{{ route('password.request') }}">
                                            Forgot Password?
                                        </a>
                                    @endif
                                </div>

                                <div class="form-group mb-4">
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        Login
                                    </button>
                                </div>
                            </form>



                            <div class="auth-footer text-center">
                                <p class="auth-footer-text">Don't have an account? <a href="{{ route('register') }}"
                                        class="auth-footer-link">Sign up</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection