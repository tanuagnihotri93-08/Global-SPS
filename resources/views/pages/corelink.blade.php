@extends('layouts.app')

@section('title', 'CoreLINK | GLOBAL SPS')

@section('content')
<main>
  <section class="app-hero">
    <div class="container hero-grid">
      <div>
        <div class="eyebrow">CONNECTED PRODUCTION</div>
        <h1>Meet CoreLINK + Smarty</h1>
        <div class="underline"></div>
        <p class="lead">A digital companion for connected machine intelligence and AI assistance across transformer core processing.</p>
        <div class="hero-tags"><span>Machine insights</span><span>Production visibility</span><span>AI assistance</span></div>
        <div class="actions"><a class="btn" href="#demo">Request a conversation</a><a class="btn outline" href="{{ route('products') }}">Explore equipment</a></div>
      </div>
      <div class="dashboard" aria-label="Illustrative CoreLINK dashboard preview">
        <div class="dash-head"><span>CORELINK OVERVIEW</span><span>PREVIEW</span></div>
        <div class="kpis"><div class="kpi"><strong>—</strong><span>Production data</span></div><div class="kpi"><strong>—</strong><span>Machine status</span></div><div class="kpi"><strong>—</strong><span>Shift summary</span></div></div>
        <div class="chart"><svg viewBox="0 0 480 140" role="img" aria-label="Illustrative production trend"><path d="M5 120 C45 112 48 75 90 86 S145 110 180 70 S230 61 260 78 S320 85 350 44 S405 55 475 15" fill="none" stroke="var(--blue)" stroke-width="4" stroke-linecap="round"/><path d="M5 120 C45 112 48 75 90 86 S145 110 180 70 S230 61 260 78 S320 85 350 44 S405 55 475 15 L475 140 L5 140Z" fill="var(--sky)" opacity=".65"/></svg></div>
        <p class="caption">Illustrative interface only. No live machine data is displayed.</p>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="heading-row"><div><div class="eyebrow">ONE CONNECTED VIEW</div><h2>Production Insight, Made Accessible</h2><div class="underline"></div></div><p>Bring machine information and practical assistance together in a clear interface for your team.</p></div>
      <div class="app-features">
        <article class="feature"><span class="symbol" aria-hidden="true">&#9671;</span><h3>Production visibility</h3><p>Review production trends using authorized shift and daily machine reports.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">&#9881;</span><h3>Operational context</h3><p>Summarize downtime by reason and duration when machine records are connected.</p></article>
        <article class="feature"><span class="symbol" aria-hidden="true">&#8599;</span><h3>AI assistance</h3><p>Ask questions about recurring alarms and compare approved machine logs.</p></article>
      </div>
    </div>
  </section>

  <section class="section soft">
    <div class="container smarty-zone">
      <div class="avatar" aria-hidden="true"><svg viewBox="0 0 240 240" xmlns="http://www.w3.org/2000/svg"><circle cx="120" cy="120" r="78" fill="#fff" stroke="#1761a7" stroke-width="5"/><path d="M83 107c0-21 16-37 37-37s37 16 37 37v43H83z" fill="#eaf5fd" stroke="#1761a7" stroke-width="5"/><circle cx="106" cy="112" r="5" fill="#092f56"/><circle cx="134" cy="112" r="5" fill="#092f56"/><path d="M105 130q15 12 30 0M120 70V54m-10 0h20" fill="none" stroke="#73bd25" stroke-width="5" stroke-linecap="round"/></svg></div>
      <div>
        <div class="eyebrow">INTRODUCING SMARTY</div><h2>Ask. Understand. Act.</h2><p>Explore illustrative questions that show how a connected assistant can help teams work with approved reports and machine logs.</p>
        <div class="chat">
          <div class="chat-header"><span>Smarty assistant</span><span>Demo preview</span></div>
          <div class="chat-main" id="chat-main"><div class="bubble bot">Choose a sample question to see an illustrative response.</div></div>
          <div class="chips"><button class="chip" data-question="production">Show production trends</button><button class="chip" data-question="downtime">Summarize downtime</button><button class="chip" data-question="alarms">Review recurring alarms</button></div>
        </div>
        <p class="caption">This demonstration uses sample responses only; it is not connected to live reports or machine data.</p>
      </div>
    </div>
  </section>

  <section class="section" id="demo">
    <div class="container">
      <div class="heading-row"><div><div class="eyebrow">START A CONVERSATION</div><h2>Explore CoreLINK for Your Operation</h2></div><p>Share your contact details and areas of interest.</p></div>
      <form class="form-panel" id="demo-form" action="{{ route('corelink.inquiry') }}" method="POST" novalidate>
        @csrf
        <input type="text" name="website" value="" autocomplete="off" tabindex="-1" aria-hidden="true" style="position:absolute;left:-10000px">
        <div class="form-grid">
          <label>Name<input name="name" value="{{ old('name') }}" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="corelink-name-error" @enderror />@error('name')<span class="form-field-error" id="corelink-name-error">{{ $message }}</span>@enderror</label>
          <label>Work email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="corelink-email-error" @enderror />@error('email')<span class="form-field-error" id="corelink-email-error">{{ $message }}</span>@enderror</label>
          <label class="full">What would you like to discuss?<textarea name="message" rows="4" @error('message') aria-invalid="true" aria-describedby="corelink-message-error" @enderror>{{ old('message') }}</textarea>@error('message')<span class="form-field-error" id="corelink-message-error">{{ $message }}</span>@enderror</label>
        </div>
        <div class="actions"><button class="btn" type="submit">Submit inquiry</button></div>
        <p class="caption">Fields are checked securely by the server.</p>
      </form>
    </div>
  </section>
</main>
@endsection
