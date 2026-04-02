<?php

namespace App\Http\Requests\Faculty;

use App\Enums\EnergyType;
use App\Enums\UsageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnergyRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'energy_type' => ['required', Rule::enum(EnergyType::class)],
            'source' => ['nullable', 'string', 'max:255'],
            'quantity_kwh' => ['nullable', 'numeric', 'min:0'],
            'usage_type' => ['required', Rule::enum(UsageType::class)],
            'building_ids' => ['nullable', 'array'],
            'building_ids.*' => ['integer', 'exists:buildings,id'],
        ];
    }
}
