@extends('admin.layouts.app')
@section('title', 'My Profile | GLOBAL SPS CMS')
@section('page-title', 'My profile')
@section('admin-content')
<section class="cms-dashboard-intro"><div><p class="cms-eyebrow">ACCOUNT SETTINGS</p><h2>My profile</h2><p>Manage your admin contact details and account security.</p></div></section>
<div class="cms-profile-grid">
    <section class="cms-command-panel cms-profile-card">
        <div class="cms-profile-overview"><span class="cms-user-avatar cms-user-avatar-large">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><span class="cms-panel-kicker">ADMIN ACCOUNT</span><h3>{{ $user->name }}</h3><p>{{ $user->email }}</p></div></div>
        <dl class="cms-detail-list"><div><dt>Role</dt><dd>{{ $user->getRoleNames()->map(fn($role) => str($role)->title())->join(', ') ?: 'No role assigned' }}</dd></div><div><dt>Account created</dt><dd>{{ $user->created_at->format('d M Y') }}</dd></div><div><dt>Account status</dt><dd><span class="cms-status cms-status--published">Active</span></dd></div></dl>
    </section>
    <section class="cms-command-panel cms-profile-card">
        <header class="cms-command-panel-head"><div><span class="cms-panel-kicker">PROFILE INFORMATION</span><h3>Contact details</h3><p>Keep the name and email for this account current.</p></div></header>
        <form class="cms-profile-form" method="POST" action="{{ route('admin.profile.update') }}">@csrf @method('PATCH')
            @if($errors->any())<div class="cms-error-summary" role="alert">Please review the highlighted fields and try again.</div>@endif
            <label>Name <span class="cms-required">*</span><input name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>@error('name')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
            <label>Email <span class="cms-required">*</span><input type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>@error('email')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
            <button class="cms-button cms-button-primary" type="submit">Save profile</button>
        </form>
    </section>
    <section class="cms-command-panel cms-profile-card cms-password-card">
        <header class="cms-command-panel-head"><div><span class="cms-panel-kicker">ACCOUNT SECURITY</span><h3>Change password</h3><p>Use your current password to set a new one.</p></div></header>
        <form class="cms-profile-form" method="POST" action="{{ route('admin.profile.password') }}">@csrf @method('PUT')
            <label>Current password <span class="cms-required">*</span><input type="password" name="current_password" autocomplete="current-password" required>@error('current_password')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
            <label>New password <span class="cms-required">*</span><input type="password" name="password" autocomplete="new-password" required>@error('password')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
            <label>Confirm new password <span class="cms-required">*</span><input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            <button class="cms-button cms-button-primary" type="submit">Update password</button>
        </form>
    </section>
</div>
@endsection
