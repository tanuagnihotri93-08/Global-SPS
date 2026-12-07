<aside class="cms-sidebar" id="admin-sidebar" aria-label="Admin navigation">
    <a class="cms-sidebar-brand" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('assets/image2.png') }}" alt="Global SPS">
        <span>CONTENT WORKSPACE</span>
    </a>

    <div class="cms-sidebar-label">WORKSPACE</div>
    <nav class="cms-sidebar-nav">
        <a class="cms-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
            <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-speedometer2"></i></span><span>Dashboard</span>
        </a>
        <a class="cms-sidebar-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}">
            <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-box-seam"></i></span><span>Products</span>
        </a>
        <a class="cms-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">
            <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-grid"></i></span><span>Categories</span>
        </a>
        @can('manage inquiries')
            <a class="cms-sidebar-link {{ request()->routeIs('admin.enquiries.*') ? 'is-active' : '' }}" href="{{ route('admin.enquiries.index') }}">
                <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-inbox"></i></span><span>Enquiries</span>
            </a>
        @endcan
        @can('manage users')
            <a class="cms-sidebar-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">
                <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-people"></i></span><span>Users</span>
            </a>
        @endcan
        @can('manage settings')
            <a class="cms-sidebar-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}">
                <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-gear"></i></span><span>Settings</span>
            </a>
        @endcan
    </nav>

    <div class="cms-sidebar-bottom">
        <a class="cms-sidebar-link" href="{{ route('home') }}" target="_blank" rel="noopener">
            <span class="cms-nav-icon" aria-hidden="true"><i class="bi bi-box-arrow-up-right"></i></span><span>View website</span>
        </a>
        <a class="cms-sidebar-user {{ request()->routeIs('admin.profile*') ? 'is-active' : '' }}" href="{{ route('admin.profile') }}">
            <span class="cms-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="cms-sidebar-user-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->hasRole('admin') ? 'Administrator' : 'Editor' }}</small></span>
        </a>
    </div>
</aside>
