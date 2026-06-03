<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<style>
    .notification {
    position: absolute;
    top: 8px;
    right: 8px;
    font-size: 12px;
    padding: 2px 6px;
    color: #fff;
}

#notificationDropdown + .dropdown-menu {
    z-index: 2000 !important;
}

.dropdown-menu-end[data-bs-popper]{
    left: 0;
}

</style>

<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>
   <li class="nav-item dropdown">
    <a class="nav-link nav-icon-hover" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="ti ti-bell-ringing"></i>
        @if($newBookingsCount > 0)
            <div class="notification bg-primary rounded-circle">
                {{ $newBookingsCount }}
            </div>
        @endif
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow-lg p-2" aria-labelledby="notificationDropdown" style="width: 350px ; max-height: 400px; overflow-y: auto;">
        <li class="d-flex justify-content-between align-items-center px-2">
            <span class="fw-bold">New Bookings</span>
            <a href="{{ route('business.booking') }}" class="small text-primary">View All</a>
        </li>
        <hr class="my-1">

        @forelse($newBookings as $booking)
            <li class="p-2 border-bottom">
                <div>
                    <div class="fw-bold">Booking #{{ $booking->id }}</div>
                    <small class="text-muted">{{ $booking->customer_name ?? 'Unknown' }} - {{ $booking->booking_date }}</small><br>
                    <a href="{{ route('business.booking') }}" class="small text-primary">View</a>
                </div>
            </li>
        @empty
            <li class="p-2 text-center text-muted">No new bookings today</li>
        @endforelse
    </ul>
</li>


        </ul>
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35"
                            class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                        <div class="message-body">
                            <a href="" class="d-flex align-items-center gap-2 dropdown-item">
                                <i class="ti ti-user fs-6"></i>
                                <p class="mb-0 fs-3">My Profile</p>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary mx-3 mt-2 d-block" style="width: -webkit-fill-available;">
                                    Logout
                                </button>
                                
                            </form>
                        </div>
                    </div>

                </li>
            </ul>
        </div>
    </nav>
</header>