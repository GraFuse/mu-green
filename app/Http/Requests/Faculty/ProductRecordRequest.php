<?php

namespace App\Http\Requests\Faculty;

use Illuminate\Foundation\Http\FormRequest;

class ProductRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'transport_method' => ['required', 'in:land,water,air,none'],
            'transport_distance_km' => ['nullable', 'numeric', 'min:0', 'required_unless:transport_method,none'],
            'ghg_production' => ['nullable', 'numeric', 'min:0'],
            'ghg_use' => ['nullable', 'numeric', 'min:0'],
            'ghg_disposal' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
