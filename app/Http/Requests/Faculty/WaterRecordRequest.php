<?php

namespace App\Http\Requests\Faculty;

use App\Enums\UsageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WaterRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'water_source' => ['required', 'in:mwa,pwa,groundwater,rainwater,other'],
            'quantity_m3' => ['nullable', 'numeric', 'min:0'],
            'usage_type' => ['required', Rule::enum(UsageType::class)],
            'building_ids' => ['nullable', 'array'],
            'building_ids.*' => ['integer', 'exists:buildings,id'],
        ];
    }
}
