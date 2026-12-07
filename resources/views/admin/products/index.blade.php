@extends('admin.layouts.app')

@section('title', 'Products | GLOBAL SPS CMS')
@section('page-title', 'Products')

@section('admin-content')
<section class="cms-dashboard-intro cms-products-intro">
    <div>
        <p class="cms-eyebrow">CONTENT MANAGEMENT</p>
        <h2>Product catalog</h2>
        <p>Search, organize, and publish your product information.</p>
    </div>
    <a class="cms-button cms-button-primary" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add product</a>
</section>

<nav class="cms-product-tabs" aria-label="Product views">
    <a class="{{ !request('status') && request('tab') !== 'categories' && !request('trash') ? 'is-active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null, 'tab' => null, 'trash' => null, 'page' => null]) }}">All products <span>{{ $counts['all'] }}</span></a>
    <a class="{{ request('status') === 'published' ? 'is-active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'published', 'tab' => null, 'trash' => null, 'page' => null]) }}">Published <span>{{ $counts['published'] }}</span></a>
    <a class="{{ request('status') === 'draft' ? 'is-active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'draft', 'tab' => null, 'trash' => null, 'page' => null]) }}">Drafts <span>{{ $counts['draft'] }}</span></a>
    <a class="{{ request('trash') ? 'is-active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null, 'tab' => null, 'trash' => '1', 'page' => null]) }}">Trash <span>{{ $counts['trash'] }}</span></a>
    <a class="{{ request('tab') === 'categories' ? 'is-active' : '' }}" href="{{ request()->fullUrlWithQuery(['tab' => 'categories', 'trash' => null]) }}#product-category-filter">Categories <span>{{ $categoryCount }}</span></a>
</nav>

<section class="cms-product-manager">
    <form class="cms-product-filter cms-datatable-controls" method="GET" action="{{ route('admin.products.index') }}" id="product-category-filter" data-datatable-controls>
        @if (!empty($filters['status']))<input type="hidden" name="status" value="{{ $filters['status'] }}">@endif
        @if (request('tab') === 'categories')<input type="hidden" name="tab" value="categories">@endif
        @if ($showTrash)<input type="hidden" name="trash" value="1">@endif
        @if (request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
        @if (request('direction'))<input type="hidden" name="direction" value="{{ request('direction') }}">@endif
        <label class="cms-product-search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search products, categories..." aria-label="Search products">
        </label>
        <label class="cms-category-filter">
            <span>Category</span>
            <select name="category" aria-label="Filter by category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label class="cms-category-filter cms-datatable-page-size"><span>Rows per page</span><select name="per_page" aria-label="Rows per page">@foreach ([10, 25, 50, 100] as $pageSize)<option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }}</option>@endforeach</select></label>
        <button class="cms-button cms-button-filter cms-datatable-submit" type="submit">Apply filters</button>
        @if (request()->hasAny(['q', 'status', 'category']))
            <a class="cms-filter-reset" href="{{ route('admin.products.index', $showTrash ? ['trash' => 1] : []) }}">Reset</a>
        @endif
    </form>

    @if ($categories->isNotEmpty())
        <div class="cms-category-chips" aria-label="Filter by category">
            <span>Categories</span>
            <a class="{{ empty($filters['category']) ? 'is-selected' : '' }}" href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">All</a>
            @foreach ($categories as $category)
                <a class="{{ ($filters['category'] ?? '') === $category ? 'is-selected' : '' }}" href="{{ request()->fullUrlWithQuery(['category' => $category, 'page' => null]) }}">{{ $category }}</a>
            @endforeach
        </div>
    @endif

    <div class="cms-product-list-heading cms-datatable-summary">
        <div><h3>{{ $showTrash ? 'Deleted products' : 'Products' }} <span>{{ $products->total() }}</span></h3><p>Catalog items and publication status</p></div>
        <p class="cms-datatable-records" role="status" aria-live="polite">Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} records</p>
    </div>

    <div class="cms-table-wrap cms-product-table-wrap cms-datatable-wrap" data-datatable-wrap aria-busy="false">
        <div class="cms-datatable-loading" data-datatable-loading role="status" aria-live="polite" hidden><span class="cms-datatable-spinner" aria-hidden="true"></span>Updating results…</div>
        <table class="cms-table cms-product-table cms-datatable" data-datatable-table>
            <thead><tr>
                <th scope="col" aria-sort="{{ request('sort', 'updated_at') === 'name' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => request('sort') === 'name' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">Product <i class="bi {{ request('sort') === 'name' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
                <th scope="col" aria-sort="{{ request('sort') === 'category' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'category', 'direction' => request('sort') === 'category' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">Category <i class="bi {{ request('sort') === 'category' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
                <th scope="col" aria-sort="{{ request('sort') === 'status' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => request('sort') === 'status' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">Status <i class="bi {{ request('sort') === 'status' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
                <th scope="col" aria-sort="{{ request('sort', 'updated_at') === 'updated_at' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'updated_at', 'direction' => request('sort', 'updated_at') === 'updated_at' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">Updated <i class="bi {{ request('sort', 'updated_at') === 'updated_at' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
                <th scope="col">Actions</th>
            </tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="cms-product-cell">
                                @if ($product->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path))
                                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }} product preview" loading="lazy" />
                                @else
                                    <span class="cms-product-placeholder" aria-label="No product image">G</span>
                                @endif
                                <span><strong>{{ $product->name }}</strong><small>{{ $product->short_description }}</small></span>
                            </div>
                        </td>
                        <td><span class="cms-category-label">{{ $product->category }}</span></td>
                        <td><span class="cms-status cms-status--{{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                        <td><time datetime="{{ $product->updated_at->toDateString() }}">{{ $product->updated_at->format('d M Y') }}</time></td>
                        <td>
                            <div class="cms-row-actions">
                                @if ($showTrash)
                                    <form method="POST" action="{{ route('admin.products.restore', $product) }}" data-swal-confirm="Restore {{ $product->name }} to the product catalog?">
                                        @csrf @method('PATCH')
                                        <button class="cms-publish-toggle cms-datatable-action cms-datatable-action--restore" type="submit" aria-label="Restore {{ $product->name }}" title="Restore product"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i></button>
                                    </form>
                                @else
                                    <a class="cms-datatable-action cms-datatable-action--edit" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}" title="Edit product"><i class="bi bi-pencil-square" aria-hidden="true"></i></a>
                                    <form method="POST" action="{{ route('admin.products.publish', $product) }}" data-swal-confirm="{{ $product->status === 'published' ? 'Move '.$product->name.' back to drafts?' : 'Publish '.$product->name.' on the website?' }}">
                                        @csrf @method('PATCH')
                                        <button class="cms-publish-toggle cms-datatable-action cms-datatable-action--publish {{ $product->status === 'published' ? 'is-published' : '' }}" type="submit" aria-label="{{ $product->status === 'published' ? 'Unpublish' : 'Publish' }} {{ $product->name }}" title="{{ $product->status === 'published' ? 'Unpublish product' : 'Publish product' }}"><i class="bi {{ $product->status === 'published' ? 'bi-eye-slash' : 'bi-check2' }}" aria-hidden="true"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-swal-confirm="Move {{ $product->name }} to deleted items?">
                                        @csrf @method('DELETE')<button class="cms-delete-action cms-datatable-action cms-datatable-action--delete" type="submit" aria-label="Delete {{ $product->name }}" title="Move product to trash"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="cms-empty"><span>PRODUCT CATALOG</span><h2>{{ request()->hasAny(['q', 'status', 'category']) ? 'No matching products' : 'No products yet' }}</h2><p>{{ request()->hasAny(['q', 'status', 'category']) ? 'Try a different search or clear your filters.' : 'Add the first product to start managing the catalog.' }}</p>@if (request()->hasAny(['q', 'status', 'category']))<a class="cms-button cms-button-filter" href="{{ route('admin.products.index') }}">Clear filters</a>@else<a class="cms-button cms-button-primary" href="{{ route('admin.products.create') }}">Add product</a>@endif</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())<div class="cms-pagination cms-datatable-pagination" aria-label="Product table pagination">{{ $products->links() }}</div>@endif
</section>
@endsection
