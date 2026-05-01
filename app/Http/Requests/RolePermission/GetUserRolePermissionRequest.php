<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class GetUserRolePermissionRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'user_id' => 'required|integer|exists:users,id',
        ];
    }
    public function messages() {
        return [
            'user_id.required' => 'User ID is required.',
            'user_id.exists' => 'User not found.',
        ];
    }
    public function attributes() {
        return [
            'user_id' => 'User ID',
        ];
    }
}