<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of roles with pagination
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $roles = Role::with('permissions')
            ->paginate($perPage);

        $columns = [
            ['key' => 'id', 'label' => 'ID', 'type' => 'integer'],
            ['key' => 'name', 'label' => 'Name', 'type' => 'string'],
            ['key' => 'guard_name', 'label' => 'Guard Name', 'type' => 'string'],
            ['key' => 'created_at', 'label' => 'Created At', 'type' => 'datetime'],
            ['key' => 'updated_at', 'label' => 'Updated At', 'type' => 'datetime'],
            ['key' => 'permissions', 'label' => 'Permissions', 'type' => 'array'],
        ];

        return response()->json([
            'columns' => $columns,
            'data' => $roles->items(),
            'pagination' => [
                'current_page' => $roles->currentPage(),
                'last_page' => $roles->lastPage(),
                'per_page' => $roles->perPage(),
                'total' => $roles->total(),
                'from' => $roles->firstItem(),
                'to' => $roles->lastItem(),
            ]
        ]);
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
            'guard_name' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => $request->get('guard_name', 'api'),
        ]);

        // Assign permissions to role
        if ($request->has('permissions')) {
            $role->givePermissionTo($request->permissions);
        }

        $role->load('permissions');

        return response()->json([
            'message' => 'Role created successfully',
            'role' => $role
        ], 201);
    }

    /**
     * Display the specified role
     */
    public function show($id)
    {
        $role = Role::with('permissions')->find($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        return response()->json($role);
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:roles,name,' . $id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        // Update role data
        if ($request->has('name')) {
            $role->name = $request->name;
            $role->save();
        }

        // Sync permissions
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        $role->load('permissions');

        return response()->json([
            'message' => 'Role updated successfully',
            'role' => $role
        ]);
    }

    /**
     * Remove the specified role
     */
    public function destroy($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        // Prevent deletion of critical system roles
        if (in_array($role->name, ['admin', 'superadmin'])) {
            return response()->json([
                'message' => 'Cannot delete system roles'
            ], 403);
        }

        $role->delete();

        return response()->json([
            'message' => 'Role deleted successfully'
        ]);
    }
}
