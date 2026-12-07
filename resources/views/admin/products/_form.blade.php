<form class="cms-product-form cms-module-form" method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" novalidate>
  @csrf
  @if ($product->exists)
    @method('PUT')
  @endif

  @if ($errors->any())
    <div class="cms-error-summary" role="alert">Please review the highlighted fields and try again.</div>
  @endif

  <div class="form-grid">
    <label>Category <span class="cms-required">*</span>
      <select name="category">
        <option value="">Select a category</option>
        @foreach ($categories as $categoryName)
          <option value="{{ $categoryName }}" @selected(old('category', $product->category) === $categoryName)>{{ $categoryName }}</option>
        @endforeach
      </select>
      @if ($categories->isEmpty())<span class="cms-help">Create an active category before adding products.</span>@endif
      @error('category')<span class="cms-field-error">{{ $message }}</span>@enderror
    </label>
    <label>Product name <span class="cms-required">*</span>
      <input type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Enter product name" />
      @error('name')<span class="cms-field-error">{{ $message }}</span>@enderror
    </label>
    <label class="full">Short description <span class="cms-required">*</span>
      <textarea name="short_description" rows="3" placeholder="A concise summary for product listings">{{ old('short_description', $product->short_description) }}</textarea>
      @error('short_description')<span class="cms-field-error">{{ $message }}</span>@enderror
    </label>
    <label class="full">Full description
      <textarea name="description" rows="7" placeholder="Product details, capabilities and applications">{{ old('description', $product->description) }}</textarea>
      @error('description')<span class="cms-field-error">{{ $message }}</span>@enderror
    </label>
    <label>Product image
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" />
      <span class="cms-help">JPG, PNG or WebP, up to 5 MB.</span>
      @error('image')<span class="cms-field-error">{{ $message }}</span>@enderror
    </label>
    <label>Status <span class="cms-required">*</span>
      <select name="status">
        <option value="draft" @selected(old('status', $product->status ?: 'draft') === 'draft')>Draft</option>
        <option value="published" @selected(old('status', $product->status ?: 'draft') === 'published')>Published</option>
      </select>
      @error('status')<span class="cms-field-error">{{ $message }}</span>@enderror
    </label>
  </div>

  @if ($product->image_path)
    <div class="cms-current-image"><img src="{{ asset('storage/'.$product->image_path) }}" alt="Current image for {{ $product->name }}" /><span>Current product image</span></div>
  @endif

  <div class="actions cms-form-actions"><button class="cms-button cms-button-primary" type="submit">{{ $product->exists ? 'Save changes' : 'Create product' }} <i class="bi bi-arrow-right" aria-hidden="true"></i></button><a class="cms-cancel-link" href="{{ route('admin.products.index') }}">Cancel</a></div>
</form>
