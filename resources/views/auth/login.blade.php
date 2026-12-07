@extends('layouts.app')

@section('title', 'Sign in | GLOBAL SPS')

@section('content')
<main>
  <section class="auth-section">
    <div class="container">
      <div class="auth-grid">
        <aside class="auth-brand-panel">
          <div class="auth-brand-lockup">
            <img src="{{ asset('assets/image2.png') }}" alt="Global SPS" />
            <span>TRANSFORMER CORE<br />PROCESSING SOLUTIONS</span>
          </div>
          <div class="auth-brand-copy">
            <span class="auth-overline">GLOBAL SPS CUSTOMER PORTAL</span>
            <h1>Built around your production.</h1>
            <p>Access your account and stay connected with Global SPS products and support.</p>
            <ul class="auth-points">
              <li><span aria-hidden="true">&#10003;</span> Explore our processing solutions</li>
              <li><span aria-hidden="true">&#10003;</span> Keep your account details in one place</li>
              <li><span aria-hidden="true">&#10003;</span> Connect with our team</li>
            </ul>
          </div>
          <img class="auth-machine" src="{{ asset('assets/image25.png') }}" alt="Global SPS automated core processing equipment" />
          <div class="auth-panel-caption"><span></span> ENGINEERING THE COMPLETE CHAIN</div>
        </aside>

        <div class="auth-card">
          <div class="auth-card-heading">
            <div class="eyebrow">WELCOME BACK</div>
            <h2>Sign in to your account</h2>
            <p>Use your registered email and password to continue.</p>
          </div>

          @if ($errors->any())
            <div class="auth-alert" role="alert">Please correct the highlighted fields and try again.</div>
          @endif

          <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate>
            @csrf
            <label for="email">Email address</label>
            <input class="auth-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@company.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
            @error('email')<span class="auth-error" id="email-error">{{ $message }}</span>@enderror

            <label for="password">Password</label>
            <input class="auth-input" id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror />
            @error('password')<span class="auth-error" id="password-error">{{ $message }}</span>@enderror

            <label class="auth-remember"><input name="remember" type="checkbox" value="1" /> <span>Keep me signed in</span></label>
            <button class="btn auth-submit" type="submit" data-loading-label="Signing in…"><span data-submit-label>Sign in</span><span aria-hidden="true">&rarr;</span></button>
          </form>

          <div class="auth-card-footer"><span>New to Global SPS?</span><a href="{{ route('register') }}">Create an account</a></div>
          <p class="auth-security"><span aria-hidden="true">&#9679;</span> Your account is protected with secure sign-in.</p>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
