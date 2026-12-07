<header class="nav">
  <div class="container nav-inner">
    <a class="brand" href="{{ route('home') }}">
      <img src="{{ !empty($publicSettings['company_logo']) ? asset('storage/'.$publicSettings['company_logo']) : asset('assets/image2.png') }}" alt="{{ $publicSettings['company_name'] ?? 'Global SPS' }} logo" />
      <small>TRANSFORMER CORE<br />PROCESSING SOLUTIONS</small>
    </a>
    <button class="menu" data-menu aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle navigation">&#9776; Menu</button>
    <nav class="links" id="primary-navigation" aria-label="Main navigation">
      <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
      <a class="{{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">Products</a>
      <a class="{{ request()->routeIs('solutions') ? 'active' : '' }}" href="{{ route('solutions') }}">Solutions</a>
      <a class="{{ request()->routeIs('spares') ? 'active' : '' }}" href="{{ route('spares') }}">Accessories</a>
      <a class="{{ request()->routeIs('corelink') ? 'active' : '' }}" href="{{ route('corelink') }}">CoreLINK App</a>
      <a href="{{ route('solutions') }}#applications-title">Machine Vision</a>
      <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
      <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
      <a class="{{ request()->routeIs('news') ? 'active' : '' }}" href="{{ route('news') }}">News &amp; Updates</a>
      @guest
        <a class="nav-account {{ request()->routeIs('login', 'admin.login') ? 'active' : '' }}" href="{{ route('admin.login') }}">Sign in</a>
      @else
        @if (auth()->user()->hasAnyRole(['admin', 'editor']))
          <a class="nav-account" href="{{ route('admin.dashboard') }}">{{ auth()->user()->hasRole('admin') ? 'Admin Dashboard' : 'Content Dashboard' }}</a>
        @else
          <a class="nav-account" href="{{ route('dashboard') }}">Dashboard</a>
        @endif
      @endguest
    </nav>
  </div>
</header>
