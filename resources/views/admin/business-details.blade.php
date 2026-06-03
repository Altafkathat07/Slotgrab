@extends('layouts.admin')

@section('title', 'Business Details')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- Success Message Alert --}}
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif

<div class="card shadow-lg border-0 rounded-lg">
    {{-- Card Header --}}
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-briefcase-fill me-2"></i>Business Profile: {{ $business->name }}</h4>
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" type="button" id="businessActions" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-gear-fill me-1"></i> Actions
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="businessActions">
                <li><a class="dropdown-item" href="{{-- route('admin.business.edit', $business->id) --}}"><i class="bi bi-pencil-square me-2"></i>Edit Business</a></li>
                <li>
                    <form action="{{-- route('admin.business.status', $business->id) --}}" method="POST" class="dropdown-item">
                        @csrf
                        <button type="submit" class="btn btn-link text-decoration-none p-0 m-0 text-dark"><i class="bi bi-toggles me-2"></i>Toggle Status</button>
                    </form>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                     <form action="{{-- route('admin.business.destroy', $business->id) --}}" method="POST" onsubmit="return confirm('Are you sure you want to delete this business?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash-fill me-2"></i>Delete Business</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="card-body p-4">

        {{-- Tabs Navigation --}}
        <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking" type="button" role="tab" aria-controls="booking" aria-selected="true">
                    <i class="bi bi-calendar-check me-2"></i>Booking History
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="false">
                    <i class="bi bi-person-lines-fill me-2"></i>Business Details
                </button>
            </li>
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content" id="profileTabsContent">

            {{-- Booking History Tab --}}
            <div class="tab-pane fade show active" id="booking" role="tabpanel" aria-labelledby="booking-tab">

                <form action="{{ url()->current() }}" method="GET" id="filterForm">
                    <div class="row mb-3 g-3 justify-content-center">
                        {{-- Search --}}
                        <div class="col-md-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Search by customer name..." value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Start Date --}}
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-range"></i></span>
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                        </div>

                        {{-- End Date --}}
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-range"></i></span>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                        </div>

                         <div class="col-md-2 d-flex align-items-center">
                            <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-filter-circle"></i></span>
                                <select name="status" class="form-select">
                                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </div>

                        {{-- Apply Filter Button --}}
                       
                    </div>
                </form>

                {{-- Booking Table --}}
                @if($bookings->count() > 0)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-muted mb-0">
                            Showing <strong>{{ $bookings->firstItem() }}</strong> to <strong>{{ $bookings->lastItem() }}</strong> of <strong>{{ $bookings->total() }}</strong> entries
                        </p>
                    </div>

                    <div class="table-responsive">
                       <table class="table table-bordered table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Booking Date</th>
            <th>Time Slot</th>
            <th>Status</th>
            <th>Extra Info</th> {{-- ✅ naya column --}}
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $index => $booking)
            <tr>
                <td>{{ $bookings->firstItem() + $index }}</td>
                <td>{{ $booking->customer_name ?? 'N/A' }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('d M, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('h:i A') }}</td>

                {{-- Status --}}
                <td>
                    @php
                        $statusBadge = match($booking->status) {
                            'confirmed' => 'bg-success',
                            'pending'   => 'bg-warning',
                            'cancelled' => 'bg-danger',
                            default     => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $statusBadge }}">{{ ucfirst($booking->status) }}</span>
                </td>

                {{-- ✅ Extra Info Column --}}
                <td>
                    @if($booking->cancelled_at)
                        <span class="badge bg-danger">Cancelled by Customer</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $bookings->links() }}
                    </div>

                @else
                    <div class="text-center p-4 border rounded bg-light mt-4">
                        <i class="bi bi-cloud-drizzle-fill fs-3 text-primary"></i>
                        <h5 class="mt-2">No Bookings Found</h5>
                        <p class="text-muted">No records match your current search or filter criteria.</p>
                    </div>
                @endif
            </div>

            {{-- Business Details Tab --}}
            <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                <div class="row">
                    <div class="col-lg-8">
                        <h5 class="mb-3 text-primary">Key Information</h5>
                        <dl class="row">
                            <dt class="col-sm-3">Business Name</dt>
                            <dd class="col-sm-9">{{ $business->name }}</dd>

                            <dt class="col-sm-3">Email</dt>
                            <dd class="col-sm-9"><a href="mailto:{{ $business->email }}">{{ $business->email }}</a></dd>

                            <dt class="col-sm-3">Status</dt>
                            <dd class="col-sm-9">
                                @php
                                    $statusClass = match($business->status) {
                                        'approved' => 'bg-success',
                                        'pending' => 'bg-warning',
                                        'rejected' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ ucfirst($business->status) }}</span>
                            </dd>

                            <dt class="col-sm-3">Joined On</dt>
                            <dd class="col-sm-9">{{ $business->created_at->format('d F, Y') }}</dd>

                            <dt class="col-sm-3">Last Updated</dt>
                            <dd class="col-sm-9">{{ $business->updated_at->diffForHumans() }}</dd>

                            <dt class="col-sm-3">Address</dt>
                            <dd class="col-sm-9">{{ $business->address ?? 'N/A' }}</dd>
                        </dl>
                    </div>

                    <div class="col-lg-4 text-center">
                        <h6 class="text-muted mb-2">Business Certificate</h6>
                        @if(!empty($business->certificate) && file_exists(public_path($business->certificate)))
                            <a href="{{ asset($business->certificate) }}" target="_blank" title="Click to view full image">
                                <img src="{{ asset($business->certificate) }}"
                                     alt="Business Certificate"
                                     class="img-fluid rounded shadow-sm border"
                                     style="max-height: 250px;" />
                            </a>
                            <small class="d-block mt-2 text-muted">Click image to enlarge</small>
                        @else
                            <div class="alert alert-light text-center" role="alert">
                                <i class="bi bi-file-earmark-excel-fill"></i> No certificate uploaded.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- JS for filter button only --}}
<script>
$(document).ready(function() {
    // Only filter on Apply Filter button click
    $('#filterForm').on('submit', function() {
        return true;
    });
});
</script>

@endsection
