@extends('layouts.admin')

@section('title', 'Customer Users')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">Customer Users</h4>

            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by name/email..."
                        value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                </div>
            </form>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div> @endif

            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Updated At</th>
                        <th>Change Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $key => $user)
                        <tr>
                            <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                            <td>
                                <a href="{{ route('admin.users.customer.show', $user->id) }}">{{ $user->name }}</a>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->status === 'approved' ? 'success' : 'danger' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>{{ $user->updated_at->diffForHumans() }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.updateStatus', $user->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm d-inline-block w-auto"
                                        onchange="this.form.submit()">
                                        <option value="approved" {{ $user->status === 'approved' ? 'selected' : '' }}>Approved
                                        </option>
                                        <option value="rejected" {{ $user->status === 'rejected' ? 'selected' : '' }}>Rejected
                                        </option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $customers->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection