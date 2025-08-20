<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Enums\PermissionGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.checker:view_role')->only(['index', 'show']);
        $this->middleware('auth.checker:create_role')->only(['create', 'store']);
        $this->middleware('auth.checker:edit_role')->only(['edit', 'update']);
        $this->middleware('auth.checker:delete_role')->only(['destroy']);
    }

    public function index()
    {
        $roles = Role::orderBy('id', 'desc')->paginate(10);

        $groupedRoles = $roles->getCollection()->groupBy(function ($role) {
            return $role->created_at->format('F Y');
        });

        return view('roles.index', [
            'roles' => $roles,
            'groupedRoles' => $groupedRoles,
        ]);
    }

    public function create()
    {
        $permissionsGroupedByInt = Permission::all()->groupBy('permission_group');

        $permissions = $permissionsGroupedByInt->mapWithKeys(function ($permissions, $key) {
            $groupLabel = PermissionGroup::tryFrom((int)$key)?->label() ?? "Unknown Group";
            return [$groupLabel => $permissions];
        });

        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|max:255|unique:roles,role_name',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,id',
        ]);

        DB::beginTransaction();
        try {
            $role = Role::create([
                'role_name' => $request->role_name,
            ]);

            foreach ($request->permissions as $permissionId) {
                RolePermission::create([
                    'role_id' => $role->id,
                    'permission_id' => $permissionId,
                ]);
            }

            DB::commit();
            return redirect()->route('role.index')->with('success', 'Role created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create role. ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);

        $permissionsGroupedByInt = Permission::all()->groupBy('permission_group');
        $permissions = $permissionsGroupedByInt->mapWithKeys(function ($permissions, $key) {
            $groupLabel = PermissionGroup::tryFrom((int)$key)?->label() ?? "Unknown Group";
            return [$groupLabel => $permissions];
        });

        $rolePermissionIds = RolePermission::where('role_id', $role->id)->pluck('permission_id')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'rolePermissionIds'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role_name' => 'required|string|max:255|unique:roles,role_name,' . $id,
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,id',
        ]);

        DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);
            $role->update([
                'role_name' => $request->role_name,
            ]);

            // Sync permissions
            RolePermission::where('role_id', $role->id)->delete();

            foreach ($request->permissions as $permissionId) {
                RolePermission::create([
                    'role_id' => $role->id,
                    'permission_id' => $permissionId,
                ]);
            }

            DB::commit();
            return redirect()->route('role.index')->with('success', 'Role updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update role. ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $role = Role::findOrFail($id);
        return view('roles.show', compact('role'));
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);
            RolePermission::where('role_id', $role->id)->delete();
            $role->delete();
            DB::commit();

            return redirect()->route('role.index')->with('success', 'Role deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to delete role. ' . $e->getMessage()]);
        }
    }
}
