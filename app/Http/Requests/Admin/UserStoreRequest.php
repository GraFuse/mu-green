<?php

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $facultyRoleValues = array_map(fn (Role $r) => $r->value, Role::facultyRoles());

        return [
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:users,email'],
            'password'   => ['required', Password::defaults()],
            'roles'      => ['required', 'array', 'min:1'],
            'roles.*'    => ['required', Rule::enum(Role::class)],
            'department_id' => [
                'nullable',
                'exists:departments,id',
                Rule::requiredIf(function () use ($facultyRoleValues) {
                    return (bool) array_intersect($this->input('roles', []), $facultyRoleValues);
                }),
            ],
            'is_active'  => ['sometimes', 'boolean'],
        ];
    }
}
