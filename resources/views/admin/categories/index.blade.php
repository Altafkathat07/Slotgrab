@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000 // 2 seconds
        });
    </script>
@endif

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Categories</h4>

        <div class="mb-3 d-flex justify-content-between">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search category..."
                    value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Add Category</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        @if($category->image)
                           <img src="{{ asset($category->image) }}" alt="" width="40px" height="40px" style="border-radius: 50%;">

                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $category->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($category->status) }}
                        </span>
                    </td>
                    <td>{{ $category->updated_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No categories found</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $categories->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
