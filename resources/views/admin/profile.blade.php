@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title fw-semibold mb-4">Edit Profile</h4>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}"
                                required>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <a href="{{ route('admin.password.form') }}" class="btn btn-outline-secondary">Change
                                Password</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection