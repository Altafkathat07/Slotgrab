@extends('layouts.business')

@section('title', 'Business Profile')

@section('content')
<style>
    :root {
        --primary-color: #4f46e5;
        --border-color: #e5e7eb;
        --bg-light: #f9fafb;
        --text-dark: #111827;
        --text-light: #6b7280;
        --white: #ffffff;
        --danger-color: #ef4444;
    }
    .profile-wrapper {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }
    .profile-card {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        box-shadow: 0 1px 4px rgb(0 0 0 / 0.05);
        overflow: hidden;
    }
    .card-header {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        font-weight: 600;
        font-size: 1rem;
        color: var(--text-dark);
        background: var(--bg-light);
    }
    .card-body {
        padding: 1.5rem;
    }
    .form-group {
        margin-bottom: 1.2rem;
    }
    .form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.3rem;
        display: block;
    }
    .form-control {
        width: 100%;
        padding: 0.6rem;
        border: 1px solid var(--border-color);
        border-radius: 0.375rem;
        font-size: 0.9rem;
    }
    .btn-primary {
        background-color: var(--primary-color);
        color: #fff;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 0.375rem;
        font-weight: 500;
        cursor: pointer;
    }
    .btn-primary:hover {
        background-color: #3730a3;
    }
    .logo-preview, .banner-preview {
        max-width: 180px;
        max-height: 100px;
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        margin-top: 0.5rem;
        object-fit: cover;
    }
</style>

<div class="profile-wrapper">
    <!-- Banner Upload -->
    <div class="profile-card">
        <div class="card-header">Business Banner</div>
        <div class="card-body">
            <form action="{{ route('business.updateBanner') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Upload Banner</label>
                    <input type="file" name="banner" class="form-control" accept="image/*">
                    @if($business->banner)
                        <img src="{{ asset('storage/'.$business->banner) }}" class="banner-preview">
                    @endif
                </div>
                <button type="submit" class="btn-primary">Update Banner</button>
            </form>
        </div>
    </div>

    <!-- Personal Info -->
    <div class="profile-card">
        <div class="card-header">Business Information</div>
        <div class="card-body">
            <form action="{{ route('business.updateProfile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Business Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $business->name }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ $business->email }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ $business->phone }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" value="{{ $business->address }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Business Logo</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">
                    @if($business->logo)
                        <img src="{{ asset('storage/'.$business->logo) }}" class="logo-preview">
                    @endif
                </div>

                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
        </div>
    </div>

    <!-- Social Media -->
    <div class="profile-card">
        <div class="card-header">Social Media Accounts</div>
        <div class="card-body">
            <form action="{{ route('business.updateSocial') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Facebook</label>
                    <input type="url" name="facebook" class="form-control" value="{{ $business->facebook }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Instagram</label>
                    <input type="url" name="instagram" class="form-control" value="{{ $business->instagram }}">
                </div>
                <div class="form-group">
                    <label class="form-label">LinkedIn</label>
                    <input type="url" name="linkedin" class="form-control" value="{{ $business->linkedin }}">
                </div>
                <button type="submit" class="btn-primary">Update Social Links</button>
            </form>
        </div>
    </div>
</div>

@endsection
