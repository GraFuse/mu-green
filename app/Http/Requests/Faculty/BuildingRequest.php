<?php

namespace App\Http\Requests\Faculty;

use Illuminate\Foundation\Http\FormRequest;

class BuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'floors' => ['required', 'integer', 'min:1'],
            'ground_floor_area_sqm' => ['nullable', 'numeric', 'min:0'],
            'total_usable_area_sqm' => ['nullable', 'numeric', 'min:0'],
            'ac_area_sqm' => ['nullable', 'numeric', 'min:0'],
            'usage_notes' => ['nullable', 'string'],
            'smart_options' => ['nullable', 'array'],
            'smart_options.*' => ['string'],
        ];
    }
}
