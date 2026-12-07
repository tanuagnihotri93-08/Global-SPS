<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand"><strong>{{ $publicSettings['company_name'] ?? 'GLOBAL SPS' }}</strong><span>{{ $publicSettings['phone'] ?? 'INDUSTRIAL AUTOMATION · TCT · MACHINE VISION' }}</span></div>
    <nav class="footer-links" aria-label="Footer navigation">
      <a href="{{ route('products') }}">Products</a>
      <a href="{{ route('corelink') }}">CoreLINK</a>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('contact') }}">Contact</a>
    </nav>
    <div class="footer-legal"><span>&copy; {{ date('Y') }} GLOBAL SPS</span><span>Transformer manufacturing &amp; inspection technologies</span></div>
  </div>
</footer>
