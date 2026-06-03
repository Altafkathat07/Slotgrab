<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="./index.html" class="text-nowrap logo-img">
                <img src="../assets/images/logos/dark-logo.svg" width="180" alt="" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
            <!-- Home Section -->
            <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Home</span>
            </li>
            
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-layout-dashboard"></i>
                    </span>
                    <span class="hide-menu">Dashboard</span>
                </a>
            </li>
            
            <!-- User Management Section -->
            <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">User Management</span>
            </li>
            
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.users.customers') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-user"></i>
                    </span>
                    <span class="hide-menu">Customer Users</span>
                </a>
            </li>
            
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.users.businesses') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-building-store"></i>
                    </span>
                    <span class="hide-menu">Business Users</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.categories.index') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-category"></i>
                    </span>
                    <span class="hide-menu">Categories </span>
                </a>
            </li>
             <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.subcategories.index') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-list"></i>
                    </span>
                    <span class="hide-menu">Sub-Categories </span>
                </a>
            </li>

              <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.feature') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-diamond"></i>
                    </span>
                    <span class="hide-menu">Features Business </span>
                </a>
            </li>

            
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.feature.category') }}" aria-expanded="false">
                    <span>
                        <i class="ti ti-list"></i>
                    </span>
                    <span class="hide-menu">Features Categories </span>
                </a>
            </li>

             <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.settings.edit') }}" aria-expanded="false">
                    <span>
                         <i class="ti ti-settings"></i>
                    </span>
                    <span class="hide-menu">Setting</span>
                </a>
            </li>
            

            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>