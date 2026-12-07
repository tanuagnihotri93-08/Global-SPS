@extends('layouts.app')

@section('title', 'Solution Gallery | GLOBAL SPS')

@section('content')
<main class="solutions-page">
  <section class="product-gallery-banner" aria-labelledby="solutions-title">
    <img class="product-gallery-banner__image" src="{{ asset('assets/hp04.webp') }}" alt="Industrial production line for machine vision inspection" />
    <div class="product-gallery-banner__shade" aria-hidden="true"></div>
    <div class="container product-gallery-banner__content">
      <div class="eyebrow">GLOBAL SPS MACHINE VISION</div>
      <h1 id="solutions-title">Solution Gallery</h1>
      <div class="underline"></div>
      <p class="lead">Industrial Machine Vision Solutions for Inspection &amp; Quality Control</p>
    </div>
  </section>

  <section class="section" aria-label="Machine vision solutions">
    <div class="container">
      <div class="cards solutions-grid">
        <article class="card">
          <div class="visual"><img src="{{ asset('assets/hp01.webp') }}" alt="Vision camera measuring a manufactured component" loading="lazy" /></div>
          <div class="card-body"><h3>Measurement</h3><p>Automated vision measurement checks component dimensions and position to support consistent production quality.</p></div>
        </article>
        <article class="card">
          <div class="visual"><img src="{{ asset('assets/hp02.webp') }}" alt="Machine vision system inspecting printed batch and product codes" loading="lazy" /></div>
          <div class="card-body"><h3>Batchcode Inspection</h3><p>Read and verify batch codes, date markings and product identifiers on packaging and labels.</p></div>
        </article>
        <article class="card">
          <div class="visual"><img src="{{ asset('assets/hp03.webp') }}" alt="Camera based fill level inspection for containers" loading="lazy" /></div>
          <div class="card-body"><h3>Fill Level Inspection</h3><p>Inspect container fill levels on the production line and identify products that fall outside the expected range.</p></div>
        </article>
        <article class="card">
          <div class="visual"><img src="{{ asset('assets/hp06.webp') }}" alt="Vision inspection identifying cap position and defects" loading="lazy" /></div>
          <div class="card-body"><h3>Cap Inspection</h3><p>Check cap presence, fit and visible defects to help ensure containers are correctly closed.</p></div>
        </article>
        <article class="card">
          <div class="visual"><img src="{{ asset('assets/hp05.webp') }}" alt="Carton packaging line for automated packing inspection" loading="lazy" /></div>
          <div class="card-body"><h3>Packing Inspection</h3><p>Inspect packs and cartons for packaging errors, visible defects and required printed information.</p></div>
        </article>
        <article class="card">
          <div class="visual"><img src="{{ asset('assets/hp04.webp') }}" alt="Automated production line for presence and absence checks" loading="lazy" /></div>
          <div class="card-body"><h3>P/A Inspection</h3><p>Verify the presence or absence of selected components and features during manufacturing and packing.</p></div>
        </article>
      </div>
    </div>
  </section>

  <section class="section soft" aria-labelledby="pharma-solutions-title">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">PHARMACEUTICAL QUALITY</div><h2 id="pharma-solutions-title">Pharma Inspection Solutions</h2><div class="underline"></div></div>
        <p>Machine vision solutions support inspection across primary, secondary and tertiary pharmaceutical packaging, including code verification, fill-level checks, cap inspection and packaging quality.</p>
      </div>
      <div class="app-features">
        <article class="feature"><span class="symbol" aria-hidden="true">01</span><h3>Code Verification</h3><p>Inspect batch codes and printed identifiers on labels, cartons and product packaging.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">02</span><h3>Container Inspection</h3><p>Check fill levels, caps and visible container features as products move along the line.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">03</span><h3>Packaging Quality</h3><p>Identify packaging defects and incorrect packs to support consistent inspection workflows.</p></article>
      </div>
    </div>
  </section>

  <section class="section" aria-labelledby="industry-solutions-title">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">FLEXIBLE APPLICATIONS</div><h2 id="industry-solutions-title">Industry Wise Solutions</h2><div class="underline"></div></div>
        <p>Global SPS machine vision systems are tailored to the inspection needs of different production environments.</p>
      </div>
      <div class="app-features">
        <article class="feature"><span class="symbol" aria-hidden="true">&#9671;</span><h3>Pharmaceutical</h3><p>Code, container and packaging inspections for pharmaceutical production lines.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">&#9881;</span><h3>Food &amp; Beverage</h3><p>Vision checks for fill levels, closures, labels and packaged products.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">&#8599;</span><h3>Industrial Manufacturing</h3><p>Measurement and presence checks designed around product and process requirements.</p></article>
      </div>
    </div>
  </section>

  <section class="section soft" aria-labelledby="applications-title">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">INSPECTION USE CASES</div><h2 id="applications-title">Applications</h2><div class="underline"></div></div>
        <p>From component measurement to final pack verification, inspection points can be configured to suit the product, line speed and quality requirements.</p>
      </div>
      <div class="hero-tags" aria-label="Machine vision applications"><span>Dimensional measurement</span><span>OCR and code reading</span><span>Fill level checks</span><span>Cap verification</span><span>Packaging inspection</span><span>Presence / absence checks</span></div>
    </div>
  </section>

  <section class="section" aria-labelledby="tech-partners-title">
    <div class="container">
      <div class="heading-row">
        <div><div class="eyebrow">INTEGRATED TECHNOLOGY</div><h2 id="tech-partners-title">Tech Partners</h2><div class="underline"></div></div>
        <p>Global SPS works with established machine vision technology partners to bring together cameras, optics, lighting and control integration for application-specific inspection systems.</p>
      </div>
    </div>
  </section>

  <section class="cta">
    <div class="container cta-inner">
      <div><h2>Let’s Discuss Your Inspection Needs</h2><p>Talk to Global SPS about a machine vision solution for your production line.</p></div>
      <a class="btn light" href="{{ route('contact') }}">Contact Global SPS &rarr;</a>
    </div>
  </section>
</main>
@endsection
