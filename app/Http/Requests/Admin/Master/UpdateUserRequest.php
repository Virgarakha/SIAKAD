<?php

namespace App\Http\Requests\Admin\Master;

use App\Http\Requests\BaseFormRequest;

class UpdateUserRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => ['required', 'string', 'max:255', 'alpha_spaces'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
            'username' => ['required', 'string', 'max:255', 'alpha_dash_only', 'unique:users,username,' . $userId],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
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
