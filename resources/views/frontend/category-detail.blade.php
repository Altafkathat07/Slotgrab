@extends('layouts.frontend')

@section('title', $category->name . ' - BookIt')

@section('content')

<div class="container my-5" style="padding-top: 80px;">
    <!-- Section Header -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">{{ $category->name }} Businesses</h2>
        <p class="text-muted">Browse trusted professionals in this category and book appointments instantly</p>
    </div>

    <!-- Business Search -->
    <div class="mb-4">
        <input type="text" id="businessSearch" class="form-control" placeholder="Search businesses...">
    </div>

    <!-- Subcategory Filter Pills (Horizontal Scroll) -->
    <div class="subcategory-filters mb-4">
        <a href="{{ route('category.show', $category->id) }}" 
           class="{{ !$subcategoryId ? 'active' : '' }}">
            All
        </a>
        @foreach($category->subcategories as $sub)
            <a href="{{ route('category.show', ['id' => $category->id, 'subcategory_id' => $sub->id]) }}" 
               class="{{ $subcategoryId == $sub->id ? 'active' : '' }}">
                {{ $sub->name }}
            </a>
        @endforeach
    </div>

    <!-- Business Cards -->
    <div class="row g-4" id="businessList">
        @forelse($businesses as $business)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 business-item">
                <a href="{{ route('business.show', $business->id) }}" class="text-decoration-none text-dark">
                    <div class="card business-card shadow-sm border-0 h-100 position-relative">
                        <!-- Banner Image -->
                        <div class="position-relative">
                            <img src="{{ asset($business->banner ?? 'default-banner.png') }}" 
                                 class="card-img-top" 
                                 style="height:150px; object-fit: cover;">
                            <!-- Favorite / Heart Icon -->
                            <span class="position-absolute top-2 end-2 bg-white rounded-circle p-2 shadow-sm">
                                <i class="fas fa-heart text-danger"></i>
                            </span>
                        </div>

                        <div class="card-body">
                            <!-- Business Logo Badge -->
                            <div class="position-absolute" style="top:110px; left:15px;">
                                <img src="{{ asset($business->logo ?? 'default.png') }}" 
                                     class="rounded-circle border border-white shadow-sm" 
                                     style="width:50px; height:50px; object-fit: cover;">
                            </div>

                            <div class="mt-4 pt-2 text-start">
                                <h5 class="fw-bold mb-1 business-name" style="font-size:16px;">
                                    {{ $business->business_name }}
                                </h5>
                                <p class="text-muted mb-1" style="font-size:14px;">{{ $business->name }}</p>
                                
                                <!-- Contact -->
                                <p class="text-muted mb-2" style="font-size:13px;">
                                    <i class="fas fa-mail"></i> {{ $business->email ?? '(000) 000-0000' }}
                                </p>

                                <!-- Address -->
                                <p class="text-muted mb-2" style="font-size:13px;">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $business->address ?? 'Address not available' }}
                                </p>

                                <!-- Ratings -->
                                <div>
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if($i <= $business->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">No businesses found in this subcategory.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
/* Business Card Hover Effect */
.business-card {
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.business-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.2);
}
.business-card .card-body {
    padding-top: 1rem;
}

/* Subcategory Filter Pills (Horizontal Scroll) */
.subcategory-filters {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    white-space: nowrap;
    padding-bottom: 10px;
    scrollbar-width: none; /* Firefox */
    justify-content: flex-start;
}
.subcategory-filters::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}
.subcategory-filters a {
    flex: 0 0 auto;
    border-radius: 50px;
    padding: 6px 15px;
    font-size: 14px;
    border: 1px solid #6c63ff;
    color: #6c63ff;
    background: #fff;
    transition: 0.3s;
    text-decoration: none;
}
.subcategory-filters a.active,
.subcategory-filters a:hover {
    background: #6c63ff;
    color: #fff;
}
</style>

<!-- JS for search filter -->
<script>
document.getElementById('businessSearch').addEventListener('keyup', function () {
    let searchText = this.value.toLowerCase();
    document.querySelectorAll('.business-item').forEach(function (item) {
        let name = item.querySelector('.business-name').textContent.toLowerCase();
        if (name.includes(searchText)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>

@endsection
