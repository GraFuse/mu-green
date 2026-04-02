<?php

namespace App\Http\Requests\Faculty;

use App\Enums\TravelType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TravelRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'travel_type' => ['required', Rule::enum(TravelType::class)],
            'origin' => ['nullable', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'vehicle_type' => ['required', 'in:car,bus,train,plane,boat,other'],
            'fuel_type' => ['required', 'in:gasoline,diesel,electric,ngv_lpg,other'],
            'traveler_count' => ['required', 'integer', 'min:1'],
        ];
    }
}
