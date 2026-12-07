@extends('admin.layouts.app')
@section('title', 'Users | GLOBAL SPS CMS')
@section('page-title', 'Users')
@section('admin-content')
<section class="cms-dashboard-intro"><div><p class="cms-eyebrow">ACCESS CONTROL</p><h2>User management</h2><p>Review account access and role assignments for the CMS.</p></div></section>
<section class="cms-product-manager cms-module-manager">
    <form class="cms-module-filter cms-datatable-controls" method="GET" action="{{ route('admin.users.index') }}" data-datatable-controls>
        @if (request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
        @if (request('direction'))<input type="hidden" name="direction" value="{{ request('direction') }}">@endif
        <label class="cms-product-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search users" aria-label="Search users"></label>
        <label class="cms-category-filter"><span>Role</span><select name="role"><option value="">All roles</option>@foreach($roles as $role)<option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ str($role)->title() }}</option>@endforeach</select></label>
        <label class="cms-category-filter"><span>Status</span><select name="status"><option value="">All statuses</option><option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option><option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option></select></label>
        <label class="cms-category-filter cms-datatable-page-size"><span>Rows per page</span><select name="per_page" aria-label="Rows per page">@foreach ([10, 25, 50, 100] as $pageSize)<option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }}</option>@endforeach</select></label>
        <button class="cms-button cms-button-filter" type="submit">Filter</button>
        @if(request()->hasAny(['q','role','status']))<a class="cms-filter-reset" href="{{ route('admin.users.index') }}">Reset</a>@endif
    </form>
    <div class="cms-product-list-heading cms-datatable-summary"><div><h3>Accounts <span>{{ $users->total() }}</span></h3><p>Administrators, editors and registered users</p></div><p class="cms-datatable-records" role="status" aria-live="polite">Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} records</p></div>
    <div class="cms-table-wrap cms-datatable-wrap" data-datatable-wrap aria-busy="false"><div class="cms-datatable-loading" data-datatable-loading role="status" aria-live="polite" hidden><span class="cms-datatable-spinner" aria-hidden="true"></span>Updating results…</div><table class="cms-table cms-module-table cms-datatable" data-datatable-table><thead><tr>
        <th scope="col" aria-sort="{{ request('sort') === 'name' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => request('sort') === 'name' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">User <i class="bi {{ request('sort') === 'name' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
        <th scope="col">Role</th>
        <th scope="col" aria-sort="{{ request('sort') === 'is_active' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'is_active', 'direction' => request('sort') === 'is_active' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">Status <i class="bi {{ request('sort') === 'is_active' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
        <th scope="col" aria-sort="{{ request('sort', 'created_at') === 'created_at' ? (request('direction', 'desc') === 'asc' ? 'ascending' : 'descending') : 'none' }}"><a class="cms-datatable-sort" href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => request('sort', 'created_at') === 'created_at' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => null]) }}">Created <i class="bi {{ request('sort', 'created_at') === 'created_at' ? (request('direction', 'desc') === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i></a></th>
        <th scope="col">Actions</th></tr></thead><tbody>
    @forelse($users as $user)
        <tr><td><strong>{{ $user->name }}</strong><small class="cms-table-secondary">{{ $user->email }}</small></td><td>{{ $user->getRoleNames()->map(fn($role) => str($role)->title())->join(', ') ?: 'No role' }}</td><td><span class="cms-status {{ $user->is_active ? 'cms-status--published' : 'cms-status--draft' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td><td><time datetime="{{ $user->created_at->toDateString() }}">{{ $user->created_at->format('d M Y') }}</time></td><td><div class="cms-module-actions cms-datatable-actions"><a class="cms-datatable-action cms-datatable-action--view" href="{{ route('admin.users.show', $user) }}" aria-label="View {{ $user->name }}" title="View user"><i class="bi bi-eye" aria-hidden="true"></i></a><a class="cms-datatable-action cms-datatable-action--edit" href="{{ route('admin.users.edit', $user) }}" aria-label="Edit {{ $user->name }}" title="Edit user"><i class="bi bi-pencil-square" aria-hidden="true"></i></a></div></td></tr>
    @empty
        <tr><td colspan="5"><div class="cms-empty"><span>ACCESS CONTROL</span><h2>No users found</h2><p>Try changing your search or filters.</p></div></td></tr>
    @endforelse
    </tbody></table></div>
    @if($users->hasPages())<div class="cms-pagination cms-datatable-pagination" aria-label="User table pagination">{{ $users->links() }}</div>@endif
</section>
@endsection
