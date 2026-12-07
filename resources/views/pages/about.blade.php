@extends('layouts.app')

@section('title', 'About Global SPS')

@section('content')
<main class="about-page">
  <section class="about-hero" aria-labelledby="about-page-title">
    <img class="about-hero__image" src="{{ asset('assets/team-photo.jpeg') }}" alt="Global SPS team gathered at the company facility" />
    <div class="about-hero__shade" aria-hidden="true"></div>
    <div class="container about-hero__content">
      <div class="eyebrow">ABOUT GLOBAL SPS</div>
      <h1 id="about-page-title">Welcome to Global SPS</h1>
      <div class="underline"></div>
      <p class="lead">At Global SPS, we develop industrial automation technologies with more than a decade of experience, helping manufacturing businesses improve efficiency, productivity and quality.</p>
    </div>
  </section>

  <section class="section soft" id="expertise">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">OUR EXPERTISE</div><h2>Automation Technologies for Industry</h2><div class="underline"></div></div>
        <p>Our work focuses on machine vision systems and cut-to-length machines for the transformer industry.</p>
      </div>
      <div class="smarty-zone">
        <article class="feature">
          <img class="about-expertise-img" src="{{ asset('assets/images/img121.webp') }}" alt="Machine vision sensor inspecting a manufactured part" />
          <h3>Machine Vision Solutions</h3>
          <p>Our vision systems help optimize manufacturing and inspection processes, improve quality control, and support informed production decisions.</p>
        </article>
        <article class="feature">
          <img class="about-expertise-img about-expertise-img--contain" src="{{ asset('assets/images/img122.webp') }}" alt="Global SPS automatic core cutting machine and transformer lamination examples" />
          <h3>Cut-to-Length Machines for Transformer Industry</h3>
          <p>We design cut-to-length machines for transformer manufacturers, enabling precise and efficient production of transformer core components.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section" id="strengths">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">OUR STRENGTHS</div><h2>Experience, Infrastructure &amp; Skilled Teams</h2><div class="underline"></div></div>
        <p>Industry knowledge, engineering resources and experienced people support solutions tailored to customer needs.</p>
      </div>
      <div class="app-features">
        <article class="feature"><span class="symbol" aria-hidden="true">&#9671;</span><h3>Decade-Long Experience</h3><p>More than ten years of industrial expertise inform our engineering approach and project delivery.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">&#9881;</span><h3>Comprehensive Infrastructure</h3><p>In-house mechanical design and development, electrical control-panel building, and software integration support end-to-end solutions.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">&#8599;</span><h3>Skilled Manpower</h3><p>Our machine-vision engineers and technical professionals develop customized, accurate and efficient systems.</p></article>
      </div>
    </div>
  </section>

  <section class="section soft about-commitment">
    <div class="container">
      <div class="eyebrow">OUR COMMITMENT</div>
      <h2>Helping Businesses Move Forward</h2>
      <p class="lead">We partner with businesses across industries to streamline processes, raise productivity and improve quality through thoughtfully engineered automation solutions.</p>
    </div>
  </section>

  <section class="cta about-cta">
    <div class="container cta-inner">
      <div><h2>Discover the Difference</h2><p>Explore how Global SPS expertise can support your manufacturing requirements.</p></div>
      <a class="btn light" href="{{ route('contact') }}">Contact Global SPS &rarr;</a>
    </div>
  </section>
</main>
@endsection
