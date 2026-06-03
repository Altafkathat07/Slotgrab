@extends('layouts.admin')

@section('title', 'Manage Business')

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
        <h4 class="card-title mb-4">Businesses</h4>

        <div class="mb-3 d-flex justify-content-between">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search business..."
                    value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>
        </div>

        <form action="{{ route('admin.businesses.updateFeatured') }}" method="POST">
            @csrf

            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Featured</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Category</th>
                        <th>Sub-Category</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($businesses as $business)
                    <tr>
                        <td>{{ $loop->iteration + ($businesses->currentPage() - 1) * $businesses->perPage() }}</td>
                         <td>
    <input type="checkbox" 
           name="featured[]" 
           value="{{ $business->id }}" 
           {{ $business->featured ? 'checked' : '' }}
           {{ $business->status !== 'approved' ? 'disabled' : '' }}> 
</td>

                        <td>{{ $business->name }}</td>
                        <td>
                            @if($business->logo)
                               <img src="{{ asset($business->logo) }}" alt="" width="40px" height="40px" style="border-radius: 50%;">
                            @endif
                        </td>
                         <td>{{ $business->category->name ?? '—' }}</td>
                           <td>{{ $business->subCategory->name ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $business->status === 'approved' ? 'success' : 'secondary' }}">
                                {{ ucfirst($business->status) }}
                            </span>
                        </td>
                       
                        <td>{{ $business->updated_at->diffForHumans() }}</td>
                       
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No businesses found</td></tr>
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
            {{ $businesses->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('input[name="featured[]"]');

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            // Business ki category row se find karo
            let row = this.closest("tr");
            let category = row.querySelector("td:nth-child(5)")?.innerText.trim(); 
            
            // Usi category ke saare checkboxes nikalo
            let sameCategoryCheckboxes = Array.from(document.querySelectorAll("tr"))
                .filter(r => r.querySelector("td:nth-child(5)")?.innerText.trim() === category)
                .map(r => r.querySelector('input[name="featured[]"]'))
                .filter(Boolean);

            // Count karo kitne selected hain
            let checkedCount = sameCategoryCheckboxes.filter(cb => cb.checked).length;

            if (checkedCount > 4) {
                this.checked = false; // undo last click
                Swal.fire({
                    icon: 'error',
                    title: 'Limit Exceeded',
                    text: `Category "${category}" me sirf 4 businesses hi featured ho sakte hain!`,
                });
            }
        });
    });
});
</script>

@endsection
