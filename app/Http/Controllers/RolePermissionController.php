<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolePermission\AssignRolePermission;
use App\Http\Requests\RolePermission\AssignRoleRequest;
use App\Http\Requests\RolePermission\CreatePermissionRequest;
use App\Http\Requests\RolePermission\CreateRoleRequest;
use App\Http\Requests\RolePermission\DeletePermissionRequest;
use App\Http\Requests\RolePermission\DeleteRoleRequest;
use App\Http\Requests\RolePermission\GetUserRolePermissionRequest;
use App\Http\Requests\RolePermission\RevokeRolePermissionRequest;
use App\Http\Requests\RolePermission\RevokeRoleRequest;
use App\Http\Requests\RolePermission\UpdateRolePermissionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    public function create_role(CreateRoleRequest $request){
      $data = $request->validated();
    try{
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }
        if (!$user->hasRole(['super admin'])) {
            return response()->json([
                'message' => 'Not allowed',
            ], 403);
        }
        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'api'
        ]);
        $role->givePermissionTo($data['permissions']);
        $role->load('permissions');
        return response()->json([
            'message' => 'Role created successfully',
            'role' => $role,
        ], 200);
    
    }catch(\Exception $e){
        Log::error("Error creating role: ".$e->getMessage());
        return response()->json([
            'message' => 'Error creating role',
            'error' => $e->getMessage(),
        ], 500);
    }
}
    public function delete_role(DeleteRoleRequest $request){
        $data = $request->validated();
        try{
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            if (!$user->hasRole(['super admin','admin'])) {
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            }
            $role = Role::findOrFail($data['id']);
            if($role->name == 'super admin'){
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            } 
            $role->delete();
            return response()->json([
                'message' => 'Role deleted successfully',
            ], 200);
        }catch(\Exception $e){
            Log::error("Error deleting role: ".$e->getMessage());
            return response()->json([
                'message' => 'Error deleting role',
                'error' => $e->getMessage(),
            ], 500);
        }
    } 
    public function assign_role(AssignRoleRequest $request){
        $data = $request->validated();
        try{
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            $targetUser = User::findOrFail($data['user_id']);
            
            $roles = $data['role'];
            if (empty($roles)) {
                $roles = ['user'];
            }
            // Prevent modifying a Super Admin unless the doer is a Super Admin
            if ($targetUser->hasRole('super admin') && !$user->hasRole('super admin')) {
                return response()->json([
                    'message' => 'Not allowed to modify Super Admin roles',
                ], 403);
            }

            // Protection: Only Super Admin can assign Super Admin role
            if (in_array('super admin', $roles)) {
                if (!$user->hasRole('super admin')) {
                    return response()->json([
                        'message' => 'Not allowed to assign Super Admin role',
                    ], 403);
                }
            }
            // syncRoles accepts string or array
            if($user->hasRole(['super admin','admin', 'Admin'])){
                $targetUser->syncRoles($roles);
            }
            return response()->json([
                'message' => 'Roles synced successfully',
                'user' => $targetUser,
            ], 200);
        }catch(\Exception $e){
            Log::error("Error assigning role: ".$e->getMessage());
            return response()->json([
                'message' => 'Error assigning role',
                'error' => $e->getMessage(),
            ], 500);
        }
    }   
    public function revoke_role(RevokeRoleRequest $request){
        $data = $request->validated();
        try{
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            if (!$user->hasRole(['super admin'])) {
                return response()->json([
                    'message' => 'You are not allowed to revoke roles',
                ], 403);
            }
            $targetUser = User::findOrFail($data['user_id']);
            if($targetUser->hasRole(['super admin'])){
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            }
            if($user->hasRole(['super admin','Admin'])){
                $targetUser->removeRole($data['role']);
            }
            
            // Fallback: If user has no roles left, assign 'user' role
            if ($targetUser->roles()->count() == 0) {
                $targetUser->assignRole('user');
            }

            return response()->json([
                'message' => 'Role revoked successfully',
            ], 200);
        }catch(\Exception $e){
            Log::error("Error revoking role: ".$e->getMessage());
            return response()->json([
                'message' => 'Error revoking role',
                'error' => $e->getMessage(),
            ], 500);
        }
    } 
    public function assign_role_permissions(AssignRolePermission $request){
        $data = $request->validated();
        try{
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            $role = Role::findOrFail($data['role_id']);
            if(!$user->hasRole(['super admin'])){
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            }
            $role->syncPermissions($data['permissions']);
            $role->refresh();
            $data = [
                'role' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ];
            return response()->json([
                'message' => 'Role permissions assigned successfully',
                'role' => $data,
            ], 200);
        }catch(\Exception $e){
            Log::error("Error assigning role permissions: ".$e->getMessage());
            return response()->json([
                'message' => 'Error assigning role permissions',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function updateRolePermissions(UpdateRolePermissionRequest $request){
        $data = $request->validated();
        try{
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
                }
                $role = Role::findOrFail($data['role_id']);
                if(!$user->hasRole(['super admin'])){
                    return response()->json([
                        'message' => 'Not allowed',
                    ], 403);
                }
                $role->syncPermissions($data['permissions']);
                $role->refresh();
                $data = [
                    'role' => $role->name,
                    'permissions' => $role->permissions->pluck('name'),
                ];
                return response()->json([
                    'message' => 'Role permissions updated successfully',
                    'role' => $data,
                ], 200);
            }catch(\Exception $e){
                Log::error("Error updating role permissions: ".$e->getMessage());
                return response()->json([
                    'message' => 'Error updating role permissions',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }
        public function revokeRolePermissions(RevokeRolePermissionRequest $request){
               $data = $request->validated();
            try{
                $user = Auth::user();
                if (!$user) {
                    return response()->json([
                        'message' => 'Unauthorized',
                    ], 401);
                }
                $role = Role::findOrFail($data['role_id']);
                if(!$user->hasRole(['super admin'])){
                    return response()->json([
                        'message' => 'Not allowed',
                    ], 403);
                }
                $role->revokePermissionTo($data['permissions']);

                $role->refresh();
                $data = [
                    'role' => $role->name,
                    'permissions' => $role->permissions->pluck('name'),
                ];
                return response()->json([
                    'message' => 'Role permissions revoked successfully',
                    'role' => $data,
                ], 200);
            }catch(\Exception $e){
                Log::error("Error revoking role permissions: ".$e->getMessage());
                return response()->json([
                    'message' => 'Error revoking role permissions',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }
        public function get_user_role_permissions(GetUserRolePermissionRequest $request){
                $data = $request->validated();
            try{
                $user = Auth::user();
                if (!$user) {
                    return response()->json([
                        'message' => 'Unauthorized',
                    ], 401);
                }
                if (!$user->hasRole(['super admin','Admin'])) {
                    return response()->json([
                        'message' => 'Not allowed',
                    ], 403);
                }
                $targetUser = User::findOrFail($data['user_id']);
                $data = [
                    'role' => $targetUser->getRoleNames(),
                    'permissions' => $targetUser->getAllPermissions()->pluck('name')->unique(),
                ];
                return response()->json([
                    'message' => 'Role permissions retrieved successfully',
                    'role' => $data,
                ], 200);
            }catch(\Exception $e){
                Log::error("Error retrieving role permissions: ".$e->getMessage());
                return response()->json([
                    'message' => 'Error retrieving role permissions',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }
        public function get_all_roles(){
        try{
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            if (!$user->hasRole(['super admin','Admin'])) {
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            }
            $roles = Role::with('permissions')->where('guard_name', 'api')
            ->get();
            return response()->json([
                'message' => 'Roles retrieved successfully',
                'role' => $roles,
            ], 200);
        }catch(\Exception $e){
            Log::error("Error retrieving roles: ".$e->getMessage());
            return response()->json([
                'message' => 'Error retrieving roles',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function get_all_permissions(){
            try{
                $user = Auth::user();
                if (!$user) {
                    return response()->json([
                        'message' => 'Unauthorized',
                    ], 401);
                }
                if (!$user->hasRole(['super admin','Admin'])) {
                    return response()->json([
                        'message' => 'Not allowed',
                    ], 403);
                }
                $permissions = Permission::all();
                return response()->json([
                    'message' => 'Permissions retrieved successfully',
                    'permissions' => $permissions,
                ], 200);
            }catch(\Exception $e){
                Log::error("Error retrieving permissions: ".$e->getMessage());
                return response()->json([
                    'message' => 'Error retrieving permissions',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }
    public function create_permission(CreatePermissionRequest $request)
    {
        $data = $request->validated();
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            if (!$user->hasRole(['super admin'])) {
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            }
            $permission = Permission::create(['name' => $data['name'], 'guard_name' => 'api']);
            return response()->json([
                'message' => 'Permission created successfully',
                'permission' => $permission,
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error creating permission: ".$e->getMessage());
            return response()->json([
                'message' => 'Error creating permission',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete_permission(DeletePermissionRequest $request)
    {
        $data = $request->validated();
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
            if (!$user->hasRole(['super admin'])) {
                return response()->json([
                    'message' => 'Not allowed',
                ], 403);
            }
            $permission = Permission::findOrFail($data['id']);
            $permission->delete();
            return response()->json([
                'message' => 'Permission deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error deleting permission: ".$e->getMessage());
            return response()->json([
                'message' => 'Error deleting permission',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}