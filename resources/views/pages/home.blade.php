@extends('layouts.app')

@section('title', 'GLOBAL SPS')

@section('content')
<main>
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <div class="eyebrow">INDUSTRIAL AUTOMATION &middot; GLOBAL SPS</div>
        <h1>Precision Automation for Modern Manufacturing</h1>
        <div class="underline"></div>
        <p class="lead">Global SPS develops Transformer Core Cutting Technologies and Machine Vision Systems for manufacturing applications.</p>
        <div class="hero-tags" aria-label="Global SPS capabilities">
          <span>Transformer Core Cutting</span><span>Machine Vision</span><span>Industrial Automation</span>
        </div>
        <div class="actions">
          <a class="btn" href="{{ route('products') }}">Explore Our Products &rarr;</a>
          <a class="btn outline" href="{{ route('contact') }}">Contact Global SPS</a>
        </div>
      </div>
      <div class="hero-art">
        <img src="{{ asset('assets/image16.png') }}" alt="Global SPS automated transformer core cut-to-length production line" />
      </div>
    </div>
  </section>

  <section class="section" id="about-preview">
    <div class="container heading-row">
      <div>
        <div class="eyebrow">ABOUT GLOBAL SPS</div>
        <h2>Engineering Experience for Industry</h2>
        <div class="underline"></div>
      </div>
      <div>
        <p>With more than a decade in industrial automation, Global SPS focuses on transformer core cutting and machine vision solutions.</p>
        <a class="arrow" href="{{ route('about') }}">Learn about Global SPS &rarr;</a>
      </div>
    </div>
  </section>

  <section class="section soft" id="products-preview">
    <div class="container">
      <div class="heading-row">
        <div>
          <div class="eyebrow">OUR TECHNOLOGIES</div>
          <h2>Transformer Core Cutting &amp; Machine Vision</h2>
          <div class="underline"></div>
        </div>
        <p>Explore Global SPS technologies and related industrial automation solutions.</p>
      </div>
      <div class="cards">
        <a href="{{ route('products') }}#portfolio" class="card">
          <div class="visual"><img src="{{ asset('assets/image16.png') }}" alt="Transformer core cut-to-length production line" /></div>
          <div class="card-body"><h3>Core Cutting Technologies</h3><p>Automated machines for accurate CRGO transformer laminations.</p><span class="arrow">Explore machines &rarr;</span></div>
        </a>
        <a href="{{ route('solutions') }}" class="card">
          <div class="visual"><img src="{{ asset('assets/image31.png') }}" alt="Global SPS inspection equipment" /></div>
          <div class="card-body"><h3>Machine Vision Systems</h3><p>Automated inspection for manufacturing quality and process control.</p><span class="arrow">Explore systems &rarr;</span></div>
        </a>
        <a href="{{ route('spares') }}" class="card">
          <div class="visual"><img src="{{ asset('assets/image33.png') }}" alt="Global SPS coil handling equipment" /></div>
          <div class="card-body"><h3>Auxiliary Equipment</h3><p>Accessories and stackers that support core production workflows.</p><span class="arrow">Explore equipment &rarr;</span></div>
        </a>
        <a href="{{ route('products') }}#portfolio" class="card">
          <div class="visual"><img src="{{ asset('assets/image25.png') }}" alt="Global SPS automated core processing line" /></div>
          <div class="card-body"><h3>Industrial Automation</h3><p>Mechanical, electrical and software capabilities for integrated solutions.</p><span class="arrow">Discover solutions &rarr;</span></div>
        </a>
      </div>
      <div class="actions"><a class="btn" href="{{ route('products') }}">View All Technologies &rarr;</a></div>
    </div>
  </section>

  <section class="cta" id="contact">
    <div class="container cta-inner">
      <div><h2>Discuss Your Manufacturing Requirements.</h2><p>Contact Global SPS about core cutting, machine vision and automation.</p></div>
      <a class="btn light" href="{{ route('contact') }}">Contact Global SPS &rarr;</a>
    </div>
  </section>
</main>
@endsection
