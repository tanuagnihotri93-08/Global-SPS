@extends('layouts.app')

@section('title', 'Auxiliary & Accessory Machines | GLOBAL SPS')

@section('content')
<main class="accessories-page">
  <section class="product-gallery-banner" aria-labelledby="accessories-title">
    <img class="product-gallery-banner__image" src="{{ asset('assets/image45.jpg') }}" alt="Global SPS transformer core manufacturing equipment on the factory floor" />
    <div class="product-gallery-banner__shade" aria-hidden="true"></div>
    <div class="container product-gallery-banner__content">
      <div class="eyebrow">GLOBAL SPS AUXILIARY EQUIPMENT</div>
      <h1 id="accessories-title">Auxiliary &amp; Accessory Machines</h1>
      <div class="underline"></div>
      <p class="lead">Precision Engineered Equipment for Efficient Transformer Core Manufacturing</p>
      <a class="btn light" href="{{ route('contact') }}">Contact Us <span aria-hidden="true">&rarr;</span></a>
    </div>
  </section>

  <section class="section" aria-labelledby="decoiler-title">
    <div class="container">
      <div class="heading-row accessories-heading">
        <div><div class="eyebrow">MATERIAL HANDLING</div><h2 id="decoiler-title">Decoiler Machine Solutions</h2><div class="underline"></div></div>
        <p>Reliable decoiler configurations support controlled coil handling and a steady material feed for transformer core production.</p>
      </div>
      <div class="cards accessories-decoiler-grid">
        <article class="card accessory-card">
          <div class="visual"><img src="{{ asset('assets/mn01.webp') }}" alt="Global SPS mechanical decoiler" loading="lazy" /></div>
          <div class="card-body">
            <div class="accessory-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="2"/><path d="M12 4V2m0 20v-2M4 12H2m20 0h-2M6.3 6.3 4.9 4.9m14.2 14.2-1.4-1.4m0-11.4 1.4-1.4M4.9 19.1l1.4-1.4"/></svg></div>
            <h3>Mechanical Decoilers</h3>
            <p>A practical coil support option for steady, controlled material unwinding.</p>
            <h4>Key highlights</h4>
            <ul class="accessory-points"><li>Mechanical operation</li><li>Stable coil support</li><li>Designed for production flow</li></ul>
          </div>
        </article>
        <article class="card accessory-card">
          <div class="visual"><img src="{{ asset('assets/mn01.webp') }}" alt="Global SPS decoiler equipment for hydraulic single-head operation" loading="lazy" /></div>
          <div class="card-body">
            <div class="accessory-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v10m0 0c-4-5-7-2-7 1a7 7 0 0 0 14 0c0-3-3-6-7-1Z"/><path d="M8 21h8"/></svg></div>
            <h3>Single Head Hydraulic Decoilers</h3>
            <p>Hydraulic coil handling designed to support convenient loading and operation.</p>
            <h4>Key highlights</h4>
            <ul class="accessory-points"><li>Single-head configuration</li><li>Hydraulic assistance</li><li>Streamlined coil changeover</li></ul>
          </div>
        </article>
        <article class="card accessory-card">
          <div class="visual"><img src="{{ asset('assets/mn01.webp') }}" alt="Global SPS decoiler equipment for hydraulic double-head operation" loading="lazy" /></div>
          <div class="card-body">
            <div class="accessory-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 7h5v10H5zM14 7h5v10h-5z"/><path d="M10 12h4m-2-2 2 2-2 2"/></svg></div>
            <h3>Double Head Hydraulic Decoilers</h3>
            <p>A dual-head arrangement for flexible coil handling in demanding workflows.</p>
            <h4>Key highlights</h4>
            <ul class="accessory-points"><li>Double-head configuration</li><li>Hydraulic operation</li><li>Flexible production handling</li></ul>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section soft" aria-labelledby="stacker-title">
    <div class="container equipment-showcase">
      <figure class="feature equipment-visual"><img src="{{ asset('assets/mn02.webp') }}" alt="Global SPS stacker unit for transformer core material" loading="lazy" /><figcaption>Engineered stacker units for organized core handling</figcaption></figure>
      <div class="equipment-copy">
        <div class="eyebrow">AUTOMATED STACKING</div>
        <h2 id="stacker-title">Stacker Units</h2>
        <div class="underline"></div>
        <p class="lead">Reliable stacking options help organize cut laminations and support a smooth production handoff.</p>
        <div class="stacker-options">
          <article class="feature stacker-card"><span class="symbol" aria-hidden="true">&#9671;</span><h3>Mechanical Roof Type Stacker</h3><p>Mechanical roof-style stacking for orderly handling of transformer core laminations.</p><div class="stacker-meta"><b>Benefits</b><span>Organized stacking · Practical handling</span><b>Applications</b><span>Core lamination collection and transfer</span></div></article>
          <article class="feature stacker-card"><span class="symbol" aria-hidden="true">&#9881;</span><h3>Hammer Type Stackers</h3><p>A hammer-type arrangement to help position and stack processed laminations.</p><div class="stacker-meta"><b>Benefits</b><span>Consistent placement · Production support</span><b>Applications</b><span>Automated transformer core cutting lines</span></div></article>
        </div>
      </div>
    </div>
  </section>

  <section class="section dim-checker-section" aria-labelledby="dim-checker-title">
    <div class="container equipment-showcase equipment-showcase--checker">
      <figure class="feature equipment-visual"><img src="{{ asset('assets/mn04.webp') }}" alt="Global SPS Core DIM Checker for automatic lamination measurement" loading="lazy" /><figcaption>Core DIM Checker for automated lamination inspection</figcaption></figure>
      <div class="equipment-copy">
        <div class="eyebrow">FEATURED QUALITY SYSTEM</div>
        <h2 id="dim-checker-title">Core DIM Checker</h2>
        <h3 class="equipment-subtitle">Automatic Lamination Quality Inspection System</h3>
        <p class="equipment-description">The Core DIM Checker automates dimensional inspection of transformer laminations. It helps teams review critical measurements consistently, identify out-of-spec parts earlier and keep inspection information ready for production quality checks.</p>
        <div class="checker-features">
          <div class="checker-feature"><span aria-hidden="true">✓</span>Automatic Measurement</div>
          <div class="checker-feature"><span aria-hidden="true">✓</span>Real-Time Inspection</div>
          <div class="checker-feature"><span aria-hidden="true">✓</span>Printable Reports</div>
          <div class="checker-feature"><span aria-hidden="true">✓</span>CTL Machine Synchronization</div>
          <div class="checker-feature"><span aria-hidden="true">✓</span>High Precision</div>
          <div class="checker-feature"><span aria-hidden="true">✓</span>Quality Assurance</div>
        </div>
        <div class="measurement-note"><h3>Why accurate measurement matters</h3><p>Consistent lamination dimensions help maintain core geometry and support dependable assembly. Better measurement visibility can also help manufacturers spot variation sooner and protect transformer performance and production quality.</p></div>
      </div>
    </div>
  </section>

  <section class="section productivity-inquiry-section" aria-labelledby="productivity-inquiry-title">
    <div class="container">
      <div class="heading-row productivity-inquiry-heading">
        <div><div class="eyebrow">TELL US WHAT YOU NEED</div><h2 id="productivity-inquiry-title">CTL Productivity Monitoring System</h2><div class="underline"></div></div>
        <p>Get the right automation solution for your transformer core processing requirements.</p>
      </div>

      <form class="form-panel productivity-inquiry-form" action="{{ route('spares.inquiry') }}" method="POST" novalidate aria-label="CTL Productivity Monitoring System inquiry">
        @csrf
        <input type="text" name="website" value="" autocomplete="off" tabindex="-1" aria-hidden="true" style="position:absolute;left:-10000px">
        <div class="form-grid">
          <label>Material to Cut
            <select name="material" @error('material') aria-invalid="true" aria-describedby="spares-material-error" @enderror>
              <option value="" {{ old('material') ? '' : 'selected' }}>Select material</option>
              <option value="CRGO" @selected(old('material') === 'CRGO')>CRGO</option>
              <option value="CRNO" @selected(old('material') === 'CRNO')>CRNO</option>
              <option value="Other" @selected(old('material') === 'Other')>Other</option>
            </select>
            @error('material')<span class="form-field-error" id="spares-material-error">{{ $message }}</span>@enderror
          </label>
          <label>Type of Machine Needed
            <select name="machine_type" @error('machine_type') aria-invalid="true" aria-describedby="spares-machine-type-error" @enderror>
              <option value="" {{ old('machine_type') ? '' : 'selected' }}>Select machine type</option>
              <option value="Mitre Core" @selected(old('machine_type') === 'Mitre Core')>Mitre Core</option>
              <option value="Rectangular" @selected(old('machine_type') === 'Rectangular')>Rectangular</option>
              <option value="Toroidal" @selected(old('machine_type') === 'Toroidal')>Toroidal</option>
              <option value="Wound Core" @selected(old('machine_type') === 'Wound Core')>Wound Core</option>
              <option value="Amorphous" @selected(old('machine_type') === 'Amorphous')>Amorphous</option>
              <option value="Other" @selected(old('machine_type') === 'Other')>Other</option>
            </select>
            @error('machine_type')<span class="form-field-error" id="spares-machine-type-error">{{ $message }}</span>@enderror
          </label>
          <label>Monthly Target Production in Tons
            <input type="number" name="monthly_target_tons" value="{{ old('monthly_target_tons') }}" placeholder="e.g. 25" @error('monthly_target_tons') aria-invalid="true" aria-describedby="spares-monthly-target-error" @enderror />
            @error('monthly_target_tons')<span class="form-field-error" id="spares-monthly-target-error">{{ $message }}</span>@enderror
          </label>
          <label>When is Machine Needed
            <select name="machine_timeline" @error('machine_timeline') aria-invalid="true" aria-describedby="spares-machine-timeline-error" @enderror>
              <option value="" {{ old('machine_timeline') ? '' : 'selected' }}>Select timeline</option>
              <option value="Immediate" @selected(old('machine_timeline') === 'Immediate')>Immediate</option>
              <option value="3 Months" @selected(old('machine_timeline') === '3 Months')>3 Months</option>
              <option value="6 Months" @selected(old('machine_timeline') === '6 Months')>6 Months</option>
              <option value="Other" @selected(old('machine_timeline') === 'Other')>Other</option>
            </select>
            @error('machine_timeline')<span class="form-field-error" id="spares-machine-timeline-error">{{ $message }}</span>@enderror
          </label>
          <label>First Name <span class="required-mark">*</span>
            <input type="text" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" placeholder="First name" @error('first_name') aria-invalid="true" aria-describedby="spares-first-name-error" @enderror />
            @error('first_name')<span class="form-field-error" id="spares-first-name-error">{{ $message }}</span>@enderror
          </label>
          <label>Last Name <span class="required-mark">*</span>
            <input type="text" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" placeholder="Last name" @error('last_name') aria-invalid="true" aria-describedby="spares-last-name-error" @enderror />
            @error('last_name')<span class="form-field-error" id="spares-last-name-error">{{ $message }}</span>@enderror
          </label>
          <label>Company Name
            <input type="text" name="company_name" value="{{ old('company_name') }}" autocomplete="organization" placeholder="Company name" @error('company_name') aria-invalid="true" aria-describedby="spares-company-name-error" @enderror />
            @error('company_name')<span class="form-field-error" id="spares-company-name-error">{{ $message }}</span>@enderror
          </label>
          <label>Company Address
            <input type="text" name="company_address" value="{{ old('company_address') }}" autocomplete="street-address" placeholder="Company address" @error('company_address') aria-invalid="true" aria-describedby="spares-company-address-error" @enderror />
            @error('company_address')<span class="form-field-error" id="spares-company-address-error">{{ $message }}</span>@enderror
          </label>
          <label>Email <span class="required-mark">*</span>
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="name@company.com" @error('email') aria-invalid="true" aria-describedby="spares-email-error" @enderror />
            @error('email')<span class="form-field-error" id="spares-email-error">{{ $message }}</span>@enderror
          </label>
          <label>Phone
            <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="Phone number" @error('phone') aria-invalid="true" aria-describedby="spares-phone-error" @enderror />
            @error('phone')<span class="form-field-error" id="spares-phone-error">{{ $message }}</span>@enderror
          </label>
          <label class="full">Inquiry Details
            <textarea name="inquiry_details" rows="5" placeholder="Tell us about your production requirements" @error('inquiry_details') aria-invalid="true" aria-describedby="spares-inquiry-details-error" @enderror>{{ old('inquiry_details') }}</textarea>
            @error('inquiry_details')<span class="form-field-error" id="spares-inquiry-details-error">{{ $message }}</span>@enderror
          </label>
        </div>
        <div class="actions inquiry-actions"><button class="btn" type="submit">Submit <span aria-hidden="true">&rarr;</span></button></div>
        <p class="caption">Fields are checked securely by the server.</p>
      </form>
    </div>
  </section>

  <section class="cta accessories-cta">
    <div class="container cta-inner">
      <div><h2>Need Auxiliary Equipment?</h2><p>Contact our engineering team to discuss the right configuration for your production line.</p></div>
      <a class="btn light" href="{{ route('contact') }}">Request Information <span aria-hidden="true">&rarr;</span></a>
    </div>
  </section>
</main>
@endsection
