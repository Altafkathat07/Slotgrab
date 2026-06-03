@extends('layouts.frontend')

@section('title', 'Verify Email - BookIt')

@section('content')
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
                            <h1 class="auth-title">Verify Your Email</h1>
                            <p class="auth-subtitle">We've sent a verification link to your email</p>
                        </div>

                        <div class="auth-body">
                            @if (session('resent'))
                                <div class="alert alert-success mb-4" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ __('A fresh verification link has been sent to your email address.') }}
                                </div>
                            @endif

                            <div class="verification-message mb-4">
                                <p>{{ __('Before proceeding, please check your email for a verification link.') }}</p>
                                <p>{{ __('If you did not receive the email') }}</p>
                            </div>

                            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 py-3">
                                    {{ __('Click here to request another') }}
                                </button>
                            </form>

                            <div class="auth-footer text-center mt-4">
                                <p class="auth-footer-text">Need help? <a href="{{ route('contact') }}"
                                        class="auth-footer-link">Contact support</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection