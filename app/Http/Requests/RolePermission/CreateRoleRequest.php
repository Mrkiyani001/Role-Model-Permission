<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class CreateRoleRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'name' => 'required|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ];
    }
    public function messages() {
        return [
            'permissions.required' => 'Permissions are required.',
            'permissions.*.exists' => 'Permission not found.',
        ];
    }
    public function attributes() {
        return [
            'name' => 'Role Name',
            'permissions' => 'Permissions',
        ];
    }
}