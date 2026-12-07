@extends('admin.layouts.app')
@section('title', 'User Profile | GLOBAL SPS CMS')
@section('page-title', 'User profile')
@section('admin-content')
<section class="cms-editor-heading"><div><p class="cms-eyebrow">ACCESS CONTROL</p><h2>User profile</h2><p>Account information and current access.</p></div><div class="cms-module-actions"><a class="cms-button cms-button-filter" href="{{ route('admin.users.index') }}">Back to users</a><a class="cms-button cms-button-primary" href="{{ route('admin.users.edit', $user) }}">Edit user</a></div></section>
<section class="cms-command-panel cms-user-detail-card"><div class="cms-user-detail-head"><span class="cms-user-avatar cms-user-avatar-large">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><h3>{{ $user->name }}</h3><p>{{ $user->email }}</p></div><span class="cms-status {{ $user->is_active ? 'cms-status--published' : 'cms-status--draft' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></div><dl class="cms-detail-list"><div><dt>Role</dt><dd>{{ $user->getRoleNames()->map(fn($role) => str($role)->title())->join(', ') ?: 'No role' }}</dd></div><div><dt>Account created</dt><dd>{{ $user->created_at->format('d M Y, H:i') }}</dd></div><div><dt>Last updated</dt><dd>{{ $user->updated_at->format('d M Y, H:i') }}</dd></div></dl></section>
@endsection
