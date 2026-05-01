<?php
namespace App\Http\Requests\UserRequests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id' => 'required|exists:users,id',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $this->id,
            'password' => 'nullable|string|min:8|confirmed',
            'password_confirmation' => 'nullable|string|min:8',
            'job_title' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'role' => 'nullable|string|exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'User ID is required.',
            'id.exists' => 'User not found.',
            'role.required' => 'Role is required.',
            'permissions.required' => 'Permissions are required.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'Password must be at least 8 characters.',
            'permissions.*.exists' => 'Permission not found.',
        ];
    }

    public function attributes()
    {
        return [
            'job_title' => 'Job Title',
            'is_active' => 'Active Status',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}