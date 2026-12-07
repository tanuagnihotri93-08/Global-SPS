@extends('layouts.app')

@section('title', 'Create account | GLOBAL SPS')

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
            <span class="auth-overline">A BETTER WAY TO STAY CONNECTED</span>
            <h1>Your work.<br />Your SPS account.</h1>
            <p>Create your account to access the Global SPS customer portal.</p>
            <div class="auth-brand-rule"><span></span><span></span><span></span></div>
            <p class="auth-brand-note">Precision equipment and integrated solutions for transformer core processing.</p>
          </div>
          <img class="auth-machine" src="{{ asset('assets/image16.png') }}" alt="Global SPS transformer core processing line" />
          <div class="auth-panel-caption"><span></span> GLOBAL SPS &middot; INDUSTRIAL AUTOMATION</div>
        </aside>

        <div class="auth-card">
          <div class="auth-card-heading">
            <div class="eyebrow">CREATE YOUR ACCOUNT</div>
            <h2>Get started</h2>
            <p>Enter your details to set up your account.</p>
          </div>

          @if ($errors->any())
            <div class="auth-alert" role="alert">Please correct the highlighted fields and try again.</div>
          @endif

          <form method="POST" action="{{ route('register') }}" class="auth-form" novalidate>
            @csrf
            <label for="name">Full name</label>
            <input class="auth-input" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Your name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror />
            @error('name')<span class="auth-error" id="name-error">{{ $message }}</span>@enderror

            <label for="email">Work email</label>
            <input class="auth-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@company.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
            @error('email')<span class="auth-error" id="email-error">{{ $message }}</span>@enderror

            <div class="auth-form-columns">
              <div><label for="password">Password</label><input class="auth-input" id="password" name="password" type="password" autocomplete="new-password" placeholder="Create password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror /></div>
              <div><label for="password_confirmation">Confirm password</label><input class="auth-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repeat password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror /></div>
            </div>
            @error('password')<span class="auth-error" id="password-error">{{ $message }}</span>@enderror

            <button class="btn auth-submit" type="submit" data-loading-label="Creating account…"><span data-submit-label>Create account</span><span aria-hidden="true">&rarr;</span></button>
          </form>

          <div class="auth-card-footer"><span>Already have an account?</span><a href="{{ route('login') }}">Sign in</a></div>
          <p class="auth-security"><span aria-hidden="true">&#9679;</span> Your information is handled securely.</p>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
