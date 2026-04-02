<?php

namespace App\Http\Requests\Faculty;

use App\Enums\WastePeriodType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WasteRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'waste_category_id' => ['required', 'exists:waste_categories,id'],
            'period_type' => ['required', Rule::enum(WastePeriodType::class)],
            'period_value' => ['nullable', 'string', 'max:100'],
            'quantity_kg' => ['nullable', 'numeric', 'min:0'],
            'management_method' => ['required', 'in:landfill,incineration,recycle,compost,other'],
            'building_id' => ['nullable', 'exists:buildings,id'],
        ];
    }
}
