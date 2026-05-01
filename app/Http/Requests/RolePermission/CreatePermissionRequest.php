<?php
namespace App\Http\Requests\RolePermission;

use Illuminate\Foundation\Http\FormRequest;

class CreatePermissionRequest extends FormRequest{
    public function authorize() {
        return true;
    }
    public function rules() {
        return [
            'name' => 'required|string|unique:permissions,name',
        ];
    }
    public function messages() {
        return [
            'name.required' => 'Permission name is required.',
        ];
    }
    public function attributes() {
        return [
            'name' => 'Permission Name',
        ];
    }
}