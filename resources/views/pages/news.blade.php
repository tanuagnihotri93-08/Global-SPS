@extends('layouts.app')

@section('title', 'News & Updates | GLOBAL SPS')

@section('content')
<main class="news-page">
  <section class="product-gallery-banner" aria-labelledby="news-page-title">
    <img class="product-gallery-banner__image" src="{{ asset('assets/news-hero.png') }}" alt="Digital communications globe representing Global SPS news and updates" />
    <div class="product-gallery-banner__shade" aria-hidden="true"></div>
    <div class="container product-gallery-banner__content">
      <div class="eyebrow">GLOBAL SPS UPDATES</div>
      <h1 id="news-page-title">News &amp; Updates</h1>
      <div class="underline"></div>
      <p class="lead">“Enter Into World of Core Cutting Technologies”<br />Latest News &amp; Updates from Global SPS – India’s Leading CRGO Cut to Length Machine Manufacturer</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cards news-grid">
        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb013.webp') }}" alt="Global SPS amorphous core cutting machine" loading="lazy" /></div>
          <div class="card-body"><h3>Precision Cutting Solutions for Amorphous Cores</h3><p>Global SPS Amorphous Core Cutting Machines are designed to deliver high precision, reliable performance, and maximum productivity for transformer core manufacturing.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb014.webp') }}" alt="Global SPS Happy Dussehra greeting" loading="lazy" /></div>
          <div class="card-body"><h3>Happy Dussehra – Celebrating the Victory of Good Over Evil</h3><p>Global SPS wishes you a Happy Dussehra! May this auspicious occasion bring prosperity, success, and new opportunities for growth and innovation.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb011.webp') }}" alt="Global SPS World Environment Day 2026 greeting" loading="lazy" /></div>
          <div class="card-body"><h3>🌍 World Environment Day 2026 🌱</h3><p>World Environment Day reminds us that every effort counts. By adopting sustainable practices and caring for our environment, we can help build a cleaner and healthier future for generations to come. 🌱🌍</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb04.webp') }}" alt="Global SPS transformer core cutting machine installation" loading="lazy" /></div>
          <div class="card-body"><h3>New Installation Update – Vadodara, Gujarat</h3><p>We are proud to share another successful installation in Vadodara, Gujarat. Our Transformer Core Cutting Machine has been successfully commissioned and is now ready for efficient and precise operation.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb09.webp') }}" alt="Global SPS Happy International HR Day greeting" loading="lazy" /></div>
          <div class="card-body"><h3>Happy International HR Day</h3><p>At Global SPS, we believe employees are the foundation of every successful organization. On this HR Day, we appreciate the dedication of HR professionals who create a positive, supportive, and growth-driven workplace culture.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb010.webp') }}" alt="Global SPS Happy Eid Al-Adha greeting" loading="lazy" /></div>
          <div class="card-body"><h3>Happy Eid Al-Adha</h3><p>Global SPS wishes you and your family a blessed and joyful Eid Al-Adha. May this Festive occasion bring peace, prosperity, and happiness to all.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb06.webp') }}" alt="Global SPS team preparing an international machine shipment" loading="lazy" /></div>
          <div class="card-body"><h3>Successful First Export to Kenya 🌍</h3><p>Global SPS is delighted to share the successful export of our first machine to Kenya. This achievement highlights our dedication to delivering high-quality manufacturing solutions worldwide and expanding our global presence.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb08.webp') }}" alt="Global SPS innovative transformer core cutting machines" loading="lazy" /></div>
          <div class="card-body"><h3>Innovative CRGO Cutting Machines</h3><p>Advanced transformer core cutting solutions designed for precision, efficiency, and reliable industrial performance. Engineered with modern automation technology for high-quality CRGO processing.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb05.webp') }}" alt="Global SPS Operation Sindoor tribute graphic" loading="lazy" /></div>
          <div class="card-body"><h3>Operation Sindoor – A Triumph of Courage and Compassion</h3><p>The Global SPS family proudly celebrates the success of Operation Sindoor — a remarkable mission that brought our Indian daughters home safely. A salute to the unwavering spirit of our armed forces and the leadership that made it possible. Jai Hind!</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb2.webp') }}" alt="Global SPS automatic CRGO cut-to-length machine" loading="lazy" /></div>
          <div class="card-body"><h3>Step Lap CRGO Cut to Length Machine Manufacturer</h3><p>Proud to announce the successful installation of our latest ULTRA200-S-M-HP Automatic CRGO Cut to Length Machine. Precision, performance, and productivity — Global SPS continues to power progress across India’s transformer industry.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb3.webp') }}" alt="Global SPS CRGO mitre and step lap cutting line" loading="lazy" /></div>
          <div class="card-body"><h3>CRGO Mitre &amp; Step Lap Cutting Machine</h3><p>We’re excited to announce the successful installation of two advanced CRGO cut-to-length lines — the PRO450-S-H-2HP heavy-duty high-speed line and the PRO250-S-M-HP medium-profile line — Power. These state-of-the-art systems deliver unparalleled precision and throughput, empowering our customer to scale up transformer core production with confidence.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb012.webp') }}" alt="Global SPS transformer lamination cutting machine" loading="lazy" /></div>
          <div class="card-body"><h3>Transformer Lamination Cutting Machine</h3><p>Global SPS is pleased to announce the successful installation of the PRO250-S-M-HP automatic CRGO cut-to-length line. Engineered for exceptional accuracy and uptime, this medium-profile line will boost production capacity and deliver consistent sheet quality for transformer manufacturing.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb07.webp') }}" alt="Global SPS silicon steel cut-to-length line installation" loading="lazy" /></div>
          <div class="card-body"><h3>Silicon Steel Cut To Length Line</h3><p>We are proud to announce the successful installation of another CRGO Cut-to-Length Line for a valued customer in the Gujarat region. This customer, already operating one of our machines, has once again placed their trust in Global SPS by adding a second line to their facility. This chain of repeat orders is only possible because of the precision and accuracy that our machines consistently deliver. As a company fully committed to the Make in India initiative, every Global SPS machine is designed, engineered, and manufactured entirely in India—ensuring world-class quality with strong local support.</p></div>
        </article>

        <article class="card news-card">
          <div class="visual"><img src="{{ asset('assets/pb1.webp') }}" alt="Precisely cut CRGO material arranged in a seven-step lap" loading="lazy" /></div>
          <div class="card-body"><h3>Perfectly Cut CRGO Material with 7-Step Lap Precision</h3><p>This image showcases CRGO material processed on our CRGO Step Lap Cutting Machine, highlighting its unmatched accuracy and consistent performance. The material has been precisely cut to achieve a 7-step lap configuration, ensuring superior core assembly, reduced losses, and enhanced transformer efficiency. At Global SPS, we deliver cutting-edge solutions built entirely in India under the Make in India initiative—machines engineered for precision, reliability, and productivity.</p></div>
        </article>
      </div>
    </div>
  </section>
</main>
@endsection
