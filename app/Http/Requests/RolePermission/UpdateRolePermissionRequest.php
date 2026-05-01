<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRolePermissionRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'role_id' => 'required|integer|exists:roles,id',
            'permissions' => 'required|array',
            'permissions.*' => 'string|exists:permissions,name',
        ];
    }
    public function messages() {
        return [
            'role_id.required' => 'Role ID is required.',
            'permissions.required' => 'Permissions are required.',
            'permissions.*.exists' => 'Permission not found.',
        ];
    }
    public function attributes() {
        return [
            'role_id' => 'Role ID',
            'permissions' => 'Permissions',
        ];
    }
}
