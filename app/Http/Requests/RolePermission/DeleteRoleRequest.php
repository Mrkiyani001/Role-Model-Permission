<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class DeleteRoleRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'id' => 'required|integer|exists:roles,id',
        ];
    }
    public function messages() {
        return [
            'id.required' => 'Role ID is required.',
            'id.exists' => 'Role not found.',
        ];
    }
    public function attributes() {
        return [
            'id' => 'Role ID',
        ];
    }
}