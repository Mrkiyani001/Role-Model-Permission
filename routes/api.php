<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\RolePermissionController;

// User Auth Routes
Route::post('/register', [UserController::class, 'create']);
Route::post('/login', [UserController::class, 'login']);

// Protected Routes
Route::middleware('auth:api')->group(function () {
    Route::post('/user/update', [UserController::class, 'update']);
    
    // Roles Routes
    Route::prefix('roles')->group(function () {
        Route::get('/', [RolePermissionController::class, 'get_all_roles']);
        Route::post('/create', [RolePermissionController::class, 'create_role']);
        Route::delete('/delete', [RolePermissionController::class, 'delete_role']);
        Route::post('/assign', [RolePermissionController::class, 'assign_role']);
        Route::post('/revoke', [RolePermissionController::class, 'revoke_role']);
        
        // Role Permissions
        Route::post('/permissions/assign', [RolePermissionController::class, 'assign_role_permissions']);
        Route::post('/permissions/update', [RolePermissionController::class, 'updateRolePermissions']);
        Route::post('/permissions/revoke', [RolePermissionController::class, 'revokeRolePermissions']);
    });

    // Permissions Routes
    Route::prefix('permissions')->group(function () {
        Route::get('/', [RolePermissionController::class, 'get_all_permissions']);
        Route::post('/create', [RolePermissionController::class, 'create_permission']);
        Route::delete('/delete', [RolePermissionController::class, 'delete_permission']);
    });

    // User Roles & Permissions
    Route::post('/user/role-permissions', [RolePermissionController::class, 'get_user_role_permissions']);
});
