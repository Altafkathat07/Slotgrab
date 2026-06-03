@extends('layouts.admin')

@section('title', 'Business Profile')

@section('content')
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title fw-semibold mb-4">Business User Profile</h4>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <strong>Name:</strong> {{ $user->name }}
                        </li>
                        <li class="list-group-item">
                            <strong>Email:</strong> {{ $user->email }}
                        </li>
                        <li class="list-group-item">
                            <strong>Status:</strong>
                            <span
                                class="badge bg-{{ $user->status == 'approved' ? 'success' : ($user->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </li>
                        <li class="list-group-item">
                            <strong>Registered At:</strong> {{ $user->created_at->format('d M Y, h:i A') }}
                        </li>
                    </ul>

                    <form action="{{ route('admin.users.updateStatus', $user->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div class="d-flex align-items-center gap-3">
                            <label class="form-label mb-0">Update Status:</label>
                            <select name="status" class="form-select w-auto" onchange="this.form.submit()">
                                <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $user->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $user->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                    </form>

                    <div class="mt-4">
                        <a href="{{ route('admin.users.businesses') }}" class="btn btn-outline-secondary">← Back to Business
                            List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection