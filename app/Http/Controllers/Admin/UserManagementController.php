<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $users = User::query()
            ->with('roles')
            ->when($filter === 'admins', fn ($q) => $q->role(['Administrator', 'Pharmacy Owner']))
            ->when($filter === 'staff', fn ($q) => $q->role(['Pharmacist', 'Inventory Manager', 'Staff']))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $roles = Role::query()->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles', 'filter'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'designation' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'designation' => $data['designation'] ?? $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$data['role']]);
        $logger->log('user_created', 'users', $user, $user->email, null, ['role' => $data['role']]);

        return back()->with('success', "Staff account [{$user->email}] created.");
    }

    public function update(Request $request, User $user, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'designation' => ['nullable', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $previousRoles = $user->getRoleNames()->toArray();
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'designation' => $data['designation'] ?? $data['role'],
            'is_active' => $user->id === Auth::id() ? true : $request->boolean('is_active'),
        ];

        if (filled($data['password'] ?? null)) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        $user->syncRoles([$data['role']]);

        $logger->log('user_updated', 'users', $user, $user->email, ['roles' => $previousRoles], ['role' => $data['role'], 'is_active' => $user->is_active]);

        return back()->with('success', "User [{$user->email}] updated.");
    }

    public function destroy(User $user, ActivityLogger $logger): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete your own active account.']);
        }

        $user->update(['is_active' => false]);
        $user->delete();
        $logger->log('user_deleted', 'users', $user, $user->email);

        return back()->with('success', 'User deactivated and archived.');
    }

    public function roles(): View
    {
        $roles = Role::query()->with('permissions')->withCount('users')->orderBy('id')->get();
        $modules = PermissionCatalog::modules();

        return view('admin.users.roles', compact('roles', 'modules'));
    }

    public function updateRolePermissions(Request $request, Role $role, ActivityLogger $logger): RedirectResponse
    {
        $permissions = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string'],
        ])['permissions'] ?? [];

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        if ($role->name === 'Administrator') {
            $permissions = PermissionCatalog::allPermissions();
        }

        $prev = $role->permissions->pluck('name')->toArray();
        $role->syncPermissions($permissions);

        $logger->log('role_permissions_updated', 'users', null, $role->name, ['permissions' => $prev], ['permissions' => $permissions]);

        return back()->with('success', "Permissions updated for role [{$role->name}].");
    }

    public function permissions(): View
    {
        $roles = Role::query()->with('permissions')->orderBy('id')->get();
        $modules = PermissionCatalog::modules();

        return view('admin.users.permissions', compact('roles', 'modules'));
    }
}
