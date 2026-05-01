<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class RevokeRoleRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'role' => 'required|string',
            'user_id' => 'required|integer|exists:users,id',
        ];
    }
    public function messages() {
        return [
            'role.required' => 'Role is required.',
            'user_id.required' => 'User ID is required.',
            'user_id.exists' => 'User not found.',
        ];
    }
    public function attributes() {
        return [
            'role' => 'Role',
            'user_id' => 'User ID',
        ];
    }
}