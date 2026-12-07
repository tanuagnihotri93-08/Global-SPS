@extends('admin.layouts.app')
@section('title', 'Settings | GLOBAL SPS CMS')
@section('page-title', 'Settings')
@section('admin-content')
<section class="cms-dashboard-intro"><div><p class="cms-eyebrow">WORKSPACE CONFIGURATION</p><h2>Application settings</h2><p>Maintain company contact details, website metadata and social links.</p></div></section>
<form class="cms-product-form cms-module-form cms-settings-form" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
    @if($errors->any())<div class="cms-error-summary" role="alert">Please review the highlighted fields and try again.</div>@endif
    <section class="cms-settings-section"><div class="cms-settings-heading"><span class="cms-panel-kicker">GENERAL</span><h3>Company details</h3><p>Contact information shown in business communications.</p></div><div class="form-grid">
        <label>Company name <span class="cms-required">*</span><input name="company_name" value="{{ old('company_name', $settings['company_name'] ?? 'Global SPS') }}" required>@error('company_name')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Contact email<input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">@error('contact_email')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Phone<input name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}">@error('phone')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Company logo<input type="file" name="logo" accept="image/png,image/jpeg,image/webp">@if(!empty($settings['company_logo']))<span class="cms-current-image"><img src="{{ asset('storage/'.$settings['company_logo']) }}" alt="Current company logo"><span>Current logo</span></span>@endif @error('logo')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label class="full">Address<textarea name="address" rows="3">{{ old('address', $settings['address'] ?? '') }}</textarea>@error('address')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
    </div></section>
    <section class="cms-settings-section"><div class="cms-settings-heading"><span class="cms-panel-kicker">WEBSITE</span><h3>Search metadata</h3><p>Default title and description for search and sharing previews.</p></div><div class="form-grid">
        <label>Meta title<input name="meta_title" value="{{ old('meta_title', $settings['meta_title'] ?? '') }}">@error('meta_title')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label class="full">Meta description<textarea name="meta_description" rows="3">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>@error('meta_description')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
    </div></section>
    <section class="cms-settings-section"><div class="cms-settings-heading"><span class="cms-panel-kicker">SOCIAL LINKS</span><h3>Company profiles</h3><p>Optional public social profile URLs.</p></div><div class="form-grid">
        <label>Facebook URL<input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">@error('facebook_url')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>LinkedIn URL<input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}">@error('linkedin_url')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>YouTube URL<input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}">@error('youtube_url')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
    </div></section>
    <div class="actions cms-form-actions"><button class="cms-button cms-button-primary" type="submit">Save settings</button></div>
</form>
@endsection
