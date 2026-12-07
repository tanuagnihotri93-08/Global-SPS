@extends('admin.layouts.app')
@section('title', 'Edit User | GLOBAL SPS CMS')
@section('page-title', 'Edit user')
@section('admin-content')
<section class="cms-editor-heading"><div><p class="cms-eyebrow">ACCESS CONTROL</p><h2>Edit account</h2><p>Update {{ $user->name }}’s details, role and access status.</p></div><a class="cms-button cms-button-filter" href="{{ route('admin.users.show', $user) }}">Back to profile</a></section>
<form class="cms-product-form cms-module-form" method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT')
    @if($errors->any())<div class="cms-error-summary" role="alert">Please review the highlighted fields and try again.</div>@endif
    <div class="form-grid">
        <label>Name <span class="cms-required">*</span><input name="name" value="{{ old('name', $user->name) }}" required>@error('name')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Email <span class="cms-required">*</span><input type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Role <span class="cms-required">*</span><select name="role" required>@foreach($roles as $role)<option value="{{ $role }}" @selected(old('role', $user->getRoleNames()->first()) === $role)>{{ str($role)->title() }}</option>@endforeach</select>@error('role')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Account status <span class="cms-required">*</span><select name="is_active" required><option value="1" @selected((string)old('is_active', (int)$user->is_active) === '1')>Active</option><option value="0" @selected((string)old('is_active', (int)$user->is_active) === '0')>Inactive</option></select>@error('is_active')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
    </div>
    @error('account')<p class="cms-field-error" role="alert">{{ $message }}</p>@enderror
    <div class="actions cms-form-actions"><button class="cms-button cms-button-primary" type="submit">Save user</button><a class="cms-cancel-link" href="{{ route('admin.users.show', $user) }}">Cancel</a></div>
</form>
@endsection
