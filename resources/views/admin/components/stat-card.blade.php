<article class="cms-stat-card">
    <div class="cms-stat-topline"><span>{{ $label }}</span><span class="cms-stat-icon cms-stat-icon--{{ $tone ?? 'blue' }}" aria-hidden="true">
        @switch($icon)
            @case('products')<i class="bi bi-box-seam"></i>@break
            @case('published')<i class="bi bi-check-circle"></i>@break
            @case('draft')<i class="bi bi-clock-history"></i>@break
            @case('enquiries')<i class="bi bi-envelope"></i>@break
        @endswitch
    </span></div>
    <strong class="cms-stat-value">{{ $value }}</strong>
    <span class="cms-stat-detail">{{ $detail }}</span>
</article>
