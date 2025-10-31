<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::with('permissions')->paginate(15);
        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            // Group permissions by resource (extract resource from permission name)
            // e.g., "view users" -> group by "Users", "create sites" -> group by "Sites"
            $parts = explode(' ', $permission->name);
            return ucfirst($parts[1] ?? ($parts[0] ?? 'Other'));
        });
        
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,NULL,id,guard_name,web',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        // Handle permissions - filter out empty values and ensure they exist
        $permissionIds = [];
        if ($request->has('permissions') && is_array($request->permissions)) {
            $permissionIds = array_filter(array_map('intval', $request->permissions));
            // Verify all permission IDs exist
            $existingPermissions = Permission::whereIn('id', $permissionIds)->pluck('id')->toArray();
            $permissionIds = $existingPermissions;
        }
        
        if (!empty($permissionIds)) {
            $role->syncPermissions($permissionIds);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $role->load('permissions');
        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            // Group permissions by resource (extract resource from permission name)
            // e.g., "view users" -> group by "Users", "create sites" -> group by "Sites"
            $parts = explode(' ', $permission->name);
            return ucfirst($parts[1] ?? ($parts[0] ?? 'Other'));
        });
        
        $role->load('permissions');
        return view('roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id . ',id,guard_name,web',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
        ]);

        // Handle permissions - filter out empty values and ensure they exist
        $permissionIds = [];
        if ($request->has('permissions') && is_array($request->permissions)) {
            $permissionIds = array_filter(array_map('intval', $request->permissions));
            // Verify all permission IDs exist
            $existingPermissions = Permission::whereIn('id', $permissionIds)->pluck('id')->toArray();
            $permissionIds = $existingPermissions;
        }

        $role->syncPermissions($permissionIds);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        // Prevent deletion of default roles if needed
        if (in_array($role->name, ['super admin', 'manager', 'user'])) {
            return redirect()->route('roles.index')->with('error', 'Cannot delete default system roles.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
