<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display roles.
     */
    public function index()
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->latest()
            ->paginate(10);

        $permissions = Permission::orderBy('name')->get();

        return view('role.index', compact('roles', 'permissions'));
    }

    /**
     * Store a new role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string',
            'active' => 'nullable|boolean',
        ]);

        Role::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('role.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Update a role.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:1000',
            'active' => 'required|boolean',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'active' => $validated['active'],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()
            ->route('role.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Delete a role.
     */
    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return redirect()
                ->route('role.index')
                ->with('error', 'This role cannot be deleted because it is assigned to users.');
        }

        $role->delete();

        return redirect()
            ->route('role.index')
            ->with('success', 'Role deleted successfully.');
    }
}