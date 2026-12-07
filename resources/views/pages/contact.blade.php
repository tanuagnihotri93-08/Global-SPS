@extends('layouts.app')

@section('title', 'Contact Global SPS')

@section('content')
<main>
  <section class="section">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">CONTACT GLOBAL SPS</div><h1>We're Ready, Let's Talk.</h1><div class="underline"></div></div>
        <p>Contact our team about transformer core cutting technologies, machine vision systems and industrial automation solutions.</p>
      </div>

      <div class="smarty-zone">
        <div>
          <div class="eyebrow">CONTACT INFO</div>
          <article class="feature">
            <h3>Address</h3>
            <p>{{ $publicSettings['address'] ?? '#590, Sector 82, JLPL Industrial Area, Mohali, Punjab, India, 160055' }}</p>
          </article>
          <article class="feature">
            <h3>Email Us</h3>
            <p>
              @if (!empty($publicSettings['contact_email']))
                <a href="mailto:{{ $publicSettings['contact_email'] }}">{{ $publicSettings['contact_email'] }}</a>
              @else
                <a href="mailto:info@global-sps.com">info@global-sps.com</a><br /><a href="mailto:marketing@global-sps.com">marketing@global-sps.com</a><br /><a href="mailto:marketing1@global-sps.com">marketing1@global-sps.com</a>
              @endif
            </p>
          </article>
          <article class="feature">
            <h3>Call Us</h3>
            <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $publicSettings['phone'] ?? '+919041021442') }}">{{ $publicSettings['phone'] ?? '+91 90410-21442' }}</a></p>
          </article>
        </div>

        <form class="form-panel" id="demo-form" action="{{ route('contact.submit') }}" method="POST" novalidate>
          @csrf
          <input type="text" name="website" value="" autocomplete="off" tabindex="-1" aria-hidden="true" style="position:absolute;left:-10000px">
          <div class="eyebrow">SEND AN INQUIRY</div>
          <h2>How Can We Help?</h2>
          <div class="form-grid">
            <label>Name<input name="name" value="{{ old('name') }}" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror />@error('name')<span class="form-field-error" id="contact-name-error">{{ $message }}</span>@enderror</label>
            <label>Company<input name="company" value="{{ old('company') }}" autocomplete="organization" @error('company') aria-invalid="true" aria-describedby="contact-company-error" @enderror />@error('company')<span class="form-field-error" id="contact-company-error">{{ $message }}</span>@enderror</label>
            <label>Phone<input name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror />@error('phone')<span class="form-field-error" id="contact-phone-error">{{ $message }}</span>@enderror</label>
            <label>Work email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror />@error('email')<span class="form-field-error" id="contact-email-error">{{ $message }}</span>@enderror</label>
            <label class="full">Your message<textarea name="message" rows="4" @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>@error('message')<span class="form-field-error" id="contact-message-error">{{ $message }}</span>@enderror</label>
          </div>
          <div class="actions"><button class="btn" type="submit">Submit inquiry</button></div>
          <p class="caption">Fields are checked securely by the server.</p>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection
