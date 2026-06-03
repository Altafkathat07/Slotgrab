@extends('layouts.admin')

@section('title', 'Manage Sub-Categories')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Sub-Categories</h4>

        <div class="mb-3 d-flex justify-content-between">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search sub-category..."
                    value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>
            <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">Add Sub-Category</a>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Sub-Category Name</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subcategories as $subcategory)
                    <tr>
                        <td>{{ $loop->iteration + ($subcategories->currentPage() - 1) * $subcategories->perPage() }}</td>
                        <td>{{ $subcategory->category->name ?? '-' }}</td>
                        <td>{{ $subcategory->name }}</td>
                        <td>
                            @if($subcategory->image)
                                <img src="{{ asset($subcategory->image) }}" alt="" width="40" height="40" style="border-radius: 50%;">
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $subcategory->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($subcategory->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.subcategories.edit', $subcategory->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.subcategories.destroy', $subcategory->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No sub-categories found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $subcategories->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
