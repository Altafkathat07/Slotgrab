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
            timer: 2000
        });
    </script>
@endif

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Categories</h4>

        <div class="mb-3 d-flex justify-content-between">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search Category..."
                       value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>
        </div>

        <form action="{{ route('admin.businesses.updateFeaturedCategory') }}" method="POST">
            @csrf

            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Featured</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Sub-Categories</th>
                        <th>Status</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>

                        <!-- ✅ Featured Checkbox -->
                        <td>
                            <input type="checkbox" 
                                   name="featured[]" 
                                   value="{{ $category->id }}" 
                                   {{ $category->featured ? 'checked' : '' }}
                                   {{ $category->status !== 'active' ? 'disabled' : '' }}>
                        </td>

                        <td>{{ $category->name }}</td>

                        <td>
                            @if($category->image)
                                <img src="{{ asset($category->image) }}" alt="" width="40px" height="40px" style="border-radius: 50%;">
                            @endif
                        </td>

                        <td>
                            @if($category->subCategories && $category->subCategories->count() > 0)
                                {{ $category->subCategories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            <span class="badge bg-{{ $category->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($category->status) }}
                            </span>
                        </td>

                        <td>{{ $category->updated_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No categories found</td></tr>
                    @endforelse
                </tbody>
            </table>

            <!-- ✅ Update Button -->
            <div class="mt-3">
                <button type="submit" class="btn btn-success">Update Featured</button>
            </div>
        </form>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $categories->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('input[name="featured[]"]');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            let checked = document.querySelectorAll('input[name="featured[]"]:checked').length;
            if (checked > 12) { // ✅ sirf 4 categories limit
                this.checked = false; 
                Swal.fire({
                    icon: 'error',
                    title: 'Limit Exceeded',
                    text: 'You can only select up to 4 categories as featured!',
                });
            }
        });
    });
});
</script>
@endsection
