<header class="cms-topbar">
    <div class="cms-topbar-title">
        <button class="cms-menu-toggle" id="admin-menu-toggle" type="button" aria-label="Open dashboard navigation" aria-controls="admin-sidebar" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <div><span class="cms-topbar-kicker">GLOBAL SPS / ADMIN</span><h1>@yield('page-title', 'Dashboard')</h1></div>
    </div>

    <div class="cms-topbar-tools">
        <label class="cms-search" aria-label="Search workspace">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" placeholder="Search workspace" autocomplete="off">
            <kbd>/</kbd>
        </label>
        <details class="cms-profile-menu">
            <summary>
                <span class="cms-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="cms-profile-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->hasRole('admin') ? 'Administrator' : 'Editor' }}</small></span>
                <i class="bi bi-chevron-down cms-profile-chevron" aria-hidden="true"></i>
            </summary>
            <div class="cms-profile-popover">
                <div class="cms-profile-email">{{ auth()->user()->email }}</div>
                <a class="cms-profile-popover-link" href="{{ route('admin.profile') }}"><span><i class="bi bi-person" aria-hidden="true"></i> Profile</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @can('manage settings')
                    <a class="cms-profile-popover-link" href="{{ route('admin.settings.edit') }}"><span><i class="bi bi-gear" aria-hidden="true"></i> Settings</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @endcan
                <form method="POST" action="{{ route('logout') }}" data-swal-confirm="Sign out of your admin workspace?">
                    @csrf
                    <button type="submit"><span><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sign out</span><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </form>
            </div>
        </details>
    </div>
</header>
