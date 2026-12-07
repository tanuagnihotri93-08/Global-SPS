@extends('layouts.app')

@section('title', 'Customer dashboard | GLOBAL SPS')

@section('content')
<main class="portal-page">
  <div class="container">
    <section class="portal-welcome">
      <div>
        <span class="portal-kicker">GLOBAL SPS CUSTOMER PORTAL</span>
        <h1>Good to have you here, {{ auth()->user()->name }}.</h1>
        <p>Your space to explore equipment, connected solutions and support.</p>
      </div>
      <div class="portal-user-mark" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
    </section>

    <div class="portal-grid">
      <a class="portal-card portal-card-featured" href="{{ route('products') }}">
        <span class="portal-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5zM3 7.5l9 4.8 9-4.8M12 12.3V21" /></svg></span>
        <span class="portal-card-label">PRODUCTS &amp; EQUIPMENT</span>
        <strong>Explore our portfolio</strong>
        <span class="portal-card-copy">Find machinery and systems for each stage of transformer core processing.</span>
        <span class="portal-card-link">View products <span aria-hidden="true">&rarr;</span></span>
      </a>
      <a class="portal-card" href="{{ route('corelink') }}">
        <span class="portal-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 8.5a4 4 0 0 1 8 0v7a4 4 0 0 1-8 0zM5 11v2m14-2v2M12 4V2m-3 9h.01M15 9h.01M10 16h4" /></svg></span>
        <span class="portal-card-label">CONNECTED PRODUCTION</span>
        <strong>Discover CoreLINK</strong>
        <span class="portal-card-copy">Learn about connected machine intelligence and AI assistance.</span>
        <span class="portal-card-link">Explore CoreLINK <span aria-hidden="true">&rarr;</span></span>
      </a>
      <a class="portal-card" href="{{ route('home') }}#contact">
        <span class="portal-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16v14H4zM4 7l8 6 8-6" /></svg></span>
        <span class="portal-card-label">TALK TO OUR TEAM</span>
        <strong>Get in touch</strong>
        <span class="portal-card-copy">Connect with Global SPS about your equipment and process needs.</span>
        <span class="portal-card-link">Contact Global SPS <span aria-hidden="true">&rarr;</span></span>
      </a>
    </div>

    <section class="portal-account-strip">
      <div><span class="portal-account-dot"></span><div><strong>Signed in as {{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="portal-signout" type="submit">Sign out <span aria-hidden="true">&rarr;</span></button></form>
    </section>
  </div>
</main>
@endsection
