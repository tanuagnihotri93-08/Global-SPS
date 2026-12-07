@extends('admin.layouts.app')

@section('title', 'Admin Dashboard | GLOBAL SPS')
@section('page-title', 'Dashboard')

@section('admin-content')
<div class="gsp-dashboard">
    <section class="gsp-hero" aria-labelledby="gsp-dashboard-title">
        <div class="gsp-hero-copy">
            <div class="gsp-hero-eyebrow"><span class="gsp-live-dot"></span> GLOBAL SPS CONTROL CENTER</div>
            <h2 id="gsp-dashboard-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ auth()->user()->name }}</h2>
            <p>Here is today’s operational view across your product catalog and customer enquiries.</p>
        </div>
        <div class="gsp-hero-actions">
            <div class="gsp-date-lockup">
                <span>{{ now()->format('l') }}</span>
                <strong>{{ now()->format('d M Y') }}</strong>
            </div>
            <span class="gsp-hero-status {{ $allServicesReady ? '' : 'is-warning' }}"><i aria-hidden="true"></i> {{ $allServicesReady ? 'Systems operational' : 'System check needed' }}</span>
            @if (auth()->user()->can('manage products'))
                <a class="gsp-primary-action" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>New product</span></a>
            @endif
        </div>
        <div class="gsp-hero-mark" aria-hidden="true"><i class="bi bi-grid-3x3-gap"></i></div>
    </section>

    <section class="gsp-kpi-grid" aria-label="Content overview">
        <article class="gsp-kpi gsp-kpi-navy">
            <div class="gsp-kpi-heading"><span>Total products</span><span class="gsp-kpi-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span></div>
            <strong class="gsp-kpi-value">{{ $totalProducts }}</strong>
            <div class="gsp-kpi-footer"><span>{{ $categoryTotal }} {{ \Illuminate\Support\Str::plural('category', $categoryTotal) }}</span><a href="{{ route('admin.products.index') }}" aria-label="View products"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
        </article>
        <article class="gsp-kpi gsp-kpi-green">
            <div class="gsp-kpi-heading"><span>Published</span><span class="gsp-kpi-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span></div>
            <strong class="gsp-kpi-value">{{ $publishedProducts }}</strong>
            <div class="gsp-kpi-footer"><span>{{ $publishedShare }}% of catalog</span><a href="{{ route('admin.products.index', ['status' => 'published']) }}" aria-label="View published products"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
        </article>
        <article class="gsp-kpi gsp-kpi-white">
            <div class="gsp-kpi-heading"><span>Draft products</span><span class="gsp-kpi-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span></div>
            <strong class="gsp-kpi-value">{{ $draftProducts }}</strong>
            <div class="gsp-kpi-footer"><span>Awaiting publication</span><a href="{{ route('admin.products.index', ['status' => 'draft']) }}" aria-label="View draft products"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
        </article>
        @can('manage inquiries')
            <article class="gsp-kpi gsp-kpi-blue">
                <div class="gsp-kpi-heading"><span>New enquiries</span><span class="gsp-kpi-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span></div>
                <strong class="gsp-kpi-value">{{ $newEnquiries }}</strong>
                <div class="gsp-kpi-footer"><span>Needs follow-up</span><a href="{{ route('admin.enquiries.index') }}" aria-label="View enquiries"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
            </article>
        @endcan
    </section>

    <section class="gsp-main-grid">
        <article class="gsp-panel gsp-product-panel">
            <header class="gsp-panel-header">
                <div><span class="gsp-panel-kicker">CATALOG</span><h3>Recent product activity</h3></div>
                <a class="gsp-panel-link" href="{{ route('admin.products.index') }}">View catalog <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </header>
            @if ($recentProducts->isNotEmpty())
                <div class="gsp-table-wrap">
                    <table class="gsp-table">
                        <thead><tr><th>Product</th><th>Category</th><th>Status</th><th>Updated</th><th><span class="cms-sr-only">Action</span></th></tr></thead>
                        <tbody>
                        @foreach ($recentProducts as $product)
                            <tr>
                                <td>
                                    <div class="gsp-product-name">
                                        @if ($product->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path))
                                            <img class="gsp-product-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="" loading="lazy">
                                        @else
                                            <span class="gsp-product-monogram" aria-hidden="true">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                        @endif
                                        <strong>{{ $product->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $product->category }}</td>
                                <td><span class="gsp-status gsp-status-{{ $product->status }}"><i></i>{{ ucfirst($product->status) }}</span></td>
                                <td><time datetime="{{ $product->updated_at->toIso8601String() }}">{{ $product->updated_at->diffForHumans() }}</time></td>
                                <td>
                                    @can('manage products')
                                        <a class="gsp-row-action" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}" title="Edit product"><i class="bi bi-pencil-square" aria-hidden="true"></i></a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="gsp-empty"><i class="bi bi-box-seam" aria-hidden="true"></i><h4>No product activity yet</h4><p>Create the first catalog item to begin.</p><a class="gsp-secondary-action" href="{{ route('admin.products.create') }}">Create product</a></div>
            @endif
        </article>

        <aside class="gsp-side-stack">
            <article class="gsp-panel gsp-health">
                <header class="gsp-panel-header"><div><span class="gsp-panel-kicker">PUBLISHING</span><h3>Catalog health</h3></div></header>
                <div class="gsp-health-score">
                    <div class="gsp-ring" style="--health: {{ $publishedShare * 3.6 }}deg" role="img" aria-label="{{ $publishedShare }} percent published"><strong>{{ $publishedShare }}%</strong><span>published</span></div>
                </div>
                <div class="gsp-health-list">
                    <div><span><i class="gsp-dot-green"></i>Published</span><strong>{{ $publishedProducts }}</strong></div>
                    <div><span><i class="gsp-dot-slate"></i>Draft</span><strong>{{ $draftProducts }}</strong></div>
                </div>
            </article>

            <article class="gsp-panel gsp-quick">
                <header class="gsp-panel-header"><div><span class="gsp-panel-kicker">SHORTCUTS</span><h3>Quick actions</h3></div></header>
                <div class="gsp-action-list">
                    @if (auth()->user()->can('manage products'))
                        <a href="{{ route('admin.products.create') }}"><span class="gsp-action-icon gsp-action-blue"><i class="bi bi-plus-lg" aria-hidden="true"></i></span><span><strong>Add product</strong><small>Create a catalog entry</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                    @endif
                    @can('manage categories')
                        <a href="{{ route('admin.categories.index') }}"><span class="gsp-action-icon gsp-action-slate"><i class="bi bi-grid" aria-hidden="true"></i></span><span><strong>Manage categories</strong><small>Organize the product catalog</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                    @endcan
                    @can('manage inquiries')
                        <a href="{{ route('admin.enquiries.index') }}"><span class="gsp-action-icon gsp-action-green"><i class="bi bi-inbox" aria-hidden="true"></i></span><span><strong>Review enquiries</strong><small>{{ $newEnquiries }} currently new</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                    @endcan
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"><span class="gsp-action-icon gsp-action-slate"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></span><span><strong>Preview website</strong><small>Open public storefront</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                </div>
            </article>
        </aside>
    </section>

    <section class="gsp-insights-grid" aria-label="Workspace insights">
        <article class="gsp-panel gsp-activity-panel">
            <header class="gsp-panel-header">
                <div><span class="gsp-panel-kicker">WORKSPACE FEED</span><h3>Recent admin activity</h3></div>
                <span class="gsp-panel-caption">Latest updates</span>
            </header>
            @if ($recentActivity->isNotEmpty())
                <ol class="gsp-activity-list">
                    @foreach ($recentActivity as $activity)
                        <li>
                            <span class="gsp-activity-icon gsp-activity-icon-{{ $activity['tone'] }}" aria-hidden="true"><i class="bi {{ $activity['icon'] }}"></i></span>
                            <span class="gsp-activity-copy"><strong>{{ $activity['label'] }}</strong><small>{{ $activity['subject'] }}</small></span>
                            <time datetime="{{ $activity['occurred_at']->toIso8601String() }}">{{ $activity['occurred_at']->diffForHumans() }}</time>
                        </li>
                    @endforeach
                </ol>
            @else
                <div class="gsp-activity-empty"><i class="bi bi-clock-history" aria-hidden="true"></i><span>No recent activity to show.</span></div>
            @endif
        </article>

        <article class="gsp-panel gsp-system-panel">
            <header class="gsp-panel-header">
                <div><span class="gsp-panel-kicker">SERVICE HEALTH</span><h3>System overview</h3></div>
                <span class="gsp-system-summary {{ $allServicesReady ? '' : 'is-warning' }}"><i aria-hidden="true"></i> {{ $allServicesReady ? 'Operational' : 'Attention needed' }}</span>
            </header>
            <ul class="gsp-system-list">
                @foreach ($systemOverview as $service)
                    <li>
                        <span class="gsp-system-icon" aria-hidden="true"><i class="bi {{ $service['icon'] }}"></i></span>
                        <span class="gsp-system-copy"><strong>{{ $service['label'] }}</strong><small>{{ $service['detail'] }}</small></span>
                        <span class="gsp-system-status gsp-system-status-{{ $service['tone'] }}"><i aria-hidden="true"></i>{{ $service['status'] }}</span>
                    </li>
                @endforeach
            </ul>
        </article>
    </section>
</div>
@endsection
