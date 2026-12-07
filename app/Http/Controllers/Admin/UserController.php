<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:active,inactive'],
            'role' => ['nullable', 'string', 'max:50'],
            'sort' => ['nullable', 'in:name,email,is_active,created_at'],
            'direction' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);

        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $users = User::query()
            ->with('roles')
            ->when($filters['q'] ?? null, fn ($query, string $q) => $query->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('is_active', $status === 'active'))
            ->when($filters['role'] ?? null, fn ($query, string $role) => $query->role($role))
            ->orderBy($sort, $direction)
            ->paginate((int) ($filters['per_page'] ?? 10))
            ->withQueryString();
        $roles = \Spatie\Permission\Models\Role::query()->orderBy('name')->pluck('name');

        return view('admin.users.index', compact('users', 'filters', 'roles'));
    }

    public function show(User $user): View
    {
        $user->load('roles');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $roles = \Spatie\Permission\Models\Role::query()->orderBy('name')->pluck('name');

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($user->is($request->user()) && (! $data['is_active'] || $data['role'] !== 'admin')) {
            return back()->withInput()->withErrors(['account' => 'You cannot deactivate yourself or remove your own admin role.']);
        }

        $wouldRemainActiveAdmin = $user->hasRole('admin') && (! $data['is_active'] || $data['role'] !== 'admin');
        if ($wouldRemainActiveAdmin && User::role('admin')->where('is_active', true)->count() <= 1) {
            return back()->withInput()->withErrors(['role' => 'The last active admin account must remain active with the admin role.']);
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => $data['is_active'],
        ]);
        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.show', $user)->with('status', 'User account updated successfully.');
    }
}
