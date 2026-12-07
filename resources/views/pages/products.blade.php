@extends('layouts.app')

@section('title', 'Product Gallery | GLOBAL SPS')

@section('content')
<main>
  <section class="product-gallery-banner" aria-labelledby="product-gallery-title">
    <img class="product-gallery-banner__image" src="{{ asset('assets/image45.jpg') }}" alt="Global SPS transformer core cutting machinery in a production facility" />
    <div class="product-gallery-banner__shade" aria-hidden="true"></div>
    <div class="container product-gallery-banner__content">
      <div class="eyebrow">GLOBAL SPS PRODUCTS</div>
      <h1 id="product-gallery-title">Product Gallery</h1>
      <div class="underline"></div>
      <p class="lead">Explore Global SPS transformer core cutting machines, built for precise CRGO processing and lamination production.</p>
    </div>
  </section>

  <section class="section" id="portfolio">
    <div class="container">
      <div class="cards">
        @forelse ($products as $product)
          <article class="card">
            <div class="visual"><img src="{{ $product->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path) ? asset('storage/'.$product->image_path) : asset('assets/image16.png') }}" alt="{{ $product->name }}" /></div>
            <div class="card-body">
              <h3>{{ $product->name }}</h3>
              <p>{{ $product->short_description }}</p>
            </div>
          </article>
        @empty
          <article class="card">
            <div class="card-body">
              <p>No published products are currently available.</p>
            </div>
          </article>
        @endforelse
      </div>
      @if (($products instanceof \Illuminate\Contracts\Pagination\Paginator) && $products->hasPages())
        <div class="pagination">{{ $products->links() }}</div>
      @endif
    </div>
  </section>
</main>
@endsection
