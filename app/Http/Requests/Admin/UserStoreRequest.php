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
        return $this->user()?->role === Role::MuSuperAdmin;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', Rule::enum(Role::class)],
            'faculty_id' => [
                'nullable',
                'exists:faculties,id',
                Rule::requiredIf(fn () => ! in_array($this->input('role'), [Role::MuSuperAdmin->value, Role::MuExecutive->value], true)),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
