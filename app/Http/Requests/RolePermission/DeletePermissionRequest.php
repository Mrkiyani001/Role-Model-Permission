<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class DeletePermissionRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'id' => 'required|integer|exists:permissions,id',
        ];
    }
    public function messages() {
        return [
            'id.required' => 'Permission ID is required.',
            'id.exists' => 'Permission not found.',
        ];
    }
    public function attributes() {
        return [
            'id' => 'Permission ID',
        ];
    }
}