<form class="cms-product-form cms-module-form" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf @if($category->exists) @method('PUT') @endif
    @if($errors->any())<div class="cms-error-summary" role="alert">Please review the highlighted fields and try again.</div>@endif
    <div class="form-grid">
        <label>Category name <span class="cms-required">*</span><input name="name" value="{{ old('name', $category->name) }}" maxlength="120" required>@error('name')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label>Status <span class="cms-required">*</span><select name="is_active" required><option value="1" @selected((string)old('is_active', (int)$category->is_active) === '1')>Active</option><option value="0" @selected((string)old('is_active', (int)$category->is_active) === '0')>Inactive</option></select>@error('is_active')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
        <label class="full">Description<textarea name="description" rows="4" maxlength="2000">{{ old('description', $category->description) }}</textarea>@error('description')<span class="cms-field-error">{{ $message }}</span>@enderror</label>
    </div>
    <div class="actions cms-form-actions"><button class="cms-button cms-button-primary" type="submit">{{ $category->exists ? 'Save category' : 'Create category' }}</button><a class="cms-cancel-link" href="{{ route('admin.categories.index') }}">Cancel</a></div>
</form>
