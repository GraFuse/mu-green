<?php

namespace App\Http\Requests\Faculty;

use App\Enums\UsageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcurementItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:procurement_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'purchased_by' => ['required', 'in:self,contractor'],
            'transport_method' => ['required', 'in:land,water,air,none'],
            'transport_distance_km' => ['nullable', 'numeric', 'min:0', 'required_unless:transport_method,none'],
            'usage_type' => ['required', Rule::enum(UsageType::class)],
        ];
    }
}
