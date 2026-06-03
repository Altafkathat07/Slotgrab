<!-- Header -->
<header class="header">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="{{ route('home') }}">
  <a class="navbar-brand" href="{{ route('home') }}">
    @if(request()->routeIs('home') && isset($setting) && $setting->logo)
        <img src="{{ asset($setting->logo) }}" alt="Site Logo" width="150">
    @endif
</a>

            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                            href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Contact</a>
                    </li>
                    @guest
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-main" href="{{ route('login') }}" id="loginBtn">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-main-2" href="{{ route('register') }}" id="signupBtn">Sign Up</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-main-2" href="{{ route('business.register') }}" id="signupBtn">Business Sign Up</a>
                        </li>
                    @endguest
                @auth
  <li class="nav-item dropdown ms-lg-3">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        {{ Auth::user()->name }}
    </a>
    <ul class="dropdown-menu">
        @php
            $role = Auth::user()->role;
        @endphp

        {{-- Dashboard sirf admin aur business ke liye --}}
        @if($role === 'admin' || $role === 'business')
            <li>
                <a class="dropdown-item" 
                   href="{{ $role === 'admin' ? route('admin.dashboard') : route('business.dashboard') }}">
                    Dashboard
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
        @endif

        {{-- Profile sirf customer ke liye --}}
        @if($role === 'customer')
            <li>
                <a class="dropdown-item" href="{{ route('customer.profile') }}">Profile</a>
            </li>
            <li><hr class="dropdown-divider"></li>
        @endif

        {{-- Logout --}}
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">Logout</button>
            </form>
        </li>
    </ul>
</li>

@endauth

                </ul>
            </div>
        </nav>
    </div>
</header>