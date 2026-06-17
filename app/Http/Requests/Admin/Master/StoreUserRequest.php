<?php

namespace App\Http\Requests\Admin\Master;

use App\Http\Requests\BaseFormRequest;

class StoreUserRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'alpha_spaces'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash_only', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:active,inactive'],
            'role' => ['required', 'string', 'exists:roles,name'],
        ];
    }

    /**
     * Custom attributes for validation messages
     */
    protected function customAttributes(): array
    {
        return [
            'name' => 'Nama',
            'email' => 'Email',
            'username' => 'Username',
            'password' => 'Password',
            'phone' => 'Nomor Telepon',
            'status' => 'Status',
            'role' => 'Role',
        ];
    }
}
