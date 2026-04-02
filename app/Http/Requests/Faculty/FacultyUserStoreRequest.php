<?php

namespace App\Http\Requests\Faculty;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class FacultyUserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === Role::FacultyStaff;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'is_active' => ['boolean'],
        ];
    }
}
