<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display all permissions.
     */
    public function index()
    {
        $permissions = Permission::latest()->paginate(10);

        return view('permission.index', compact('permissions'));
    }

    /**
     * Store a new permission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'description' => 'nullable|string|max:500',
        ]);

        Permission::create($validated);

        return redirect()
            ->route('permission.index')
            ->with('success', 'Permission created successfully.');
    }

    /**
     * Update a permission.
     */
    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
            'description' => 'nullable|string|max:500',
        ]);

        $permission->update($validated);

        return redirect()
            ->route('permission.index')
            ->with('success', 'Permission updated successfully.');
    }

    /**
     * Delete a permission.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()
            ->route('permission.index')
            ->with('success', 'Permission deleted successfully.');
    }
}